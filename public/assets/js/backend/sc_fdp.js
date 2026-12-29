async function scFDPinBrowser(file, opts = { verbose:false }) { //alert('i am here');
  // Basic patterns (heuristic)
  const PDF_TOKEN_PATTERNS = [
    /\/JavaScript\b/i,
    /\/JS\b/i,
    /\/OpenAction\b/i,
    /\/AA\b/i,
    /\/Launch\b/i,
    /\/URI\b/i,
    /\/EmbeddedFiles\b/i,
    /\/RichMedia\b/i,
    /\/AcroForm\b/i,
    /\/Names\b/i,
    /\/Annot\b/i
  ];

  const SUSPICIOUS_EXT = ['.exe','.scr','.pif','.js','.vbs','.bat','.cmd','.jar','.ps1','.msi','.php'];

  const URL_REGEX = /\b(?:https?|ftp):\/\/[^\s)"'<>{}]+/ig;

  const SUSPICIOUS_JS_KEYWORDS = [
    'eval\\s*\\(', 'unescape\\s*\\(', 'fromCharCode', 'String.fromCharCode', 'document.write',
    'this.getAnnots', 'Collab.getVersion', 'app.launchURL', 'util.printf', 'app.execMenuItem',
    'console\\.', 'setInterval\\s*\\(', 'setTimeout\\s*\\(', '<?php', 'http://', 'https://', 'blob', 'php', 'phpinfo', 'embed', 'iframe', 'xml'
  ];
  const SUSPICIOUS_JS_REGEX = new RegExp(SUSPICIOUS_JS_KEYWORDS.join('|'), 'i');

  // Helper: read file as ArrayBuffer
  function readArrayBuffer(file){
    return new Promise((resolve, reject) => {
      const fr = new FileReader();
      fr.onerror = () => reject(new Error('File read error'));
      fr.onload = () => resolve(fr.result);
      fr.readAsArrayBuffer(file);
    });
  }

  // convert ArrayBuffer -> latin1-style string for raw token scanning
  function arrayBufferToLatin1String(ab) {
    const bytes = new Uint8Array(ab);
    // chunking to avoid call stack issues on large files
    const CHUNK = 0x8000;
    let result = '';
    for (let i = 0; i < bytes.length; i += CHUNK) {
      result += String.fromCharCode.apply(null, bytes.subarray(i, i + CHUNK));
    }
    return result;
  }

  // raw token search in raw bytes
  function rawTokenScan(buffer) {
    const text = arrayBufferToLatin1String(buffer);
    const found = [];
    for (const re of PDF_TOKEN_PATTERNS) {
      if (re.test(text)) found.push(re.source.replace('\\b',''));
    }
    return { found, rawTextSnippet: text.slice(0, 2000) }; // keep small snippet if needed
  }

  // Try to extract attachments using PDF.js (getAttachments) if available.
  async function getAttachmentsWithPdfjs(pdfDoc) {
    try {
      if (typeof pdfDoc.getAttachments === 'function') {
        const atts = await pdfDoc.getAttachments();
        // getAttachments returns { filename: { content, contentType } } in many builds
        if (!atts) return [];
        const out = [];
        for (const [name, info] of Object.entries(atts)) {
          out.push({
            filename: name,
            contentType: info.contentType || null,
            length: info.content ? info.content.length : null
          });
        }
        return out;
      } else {
        // older/newer builds may have different APIs or none
        return [];
      }
    } catch (e) {
      // fail gracefully
      return [];
    }
  }

  // extract all text from PDF using PDF.js
  async function extractText(pdfDoc) {
    const numPages = pdfDoc.numPages || pdfDoc._pdfInfo?.numPages || 0;
    let fullText = '';
    for (let p=1; p<=numPages; p++) {
      try {
        const page = await pdfDoc.getPage(p);
        const content = await page.getTextContent();
        // content.items is array of text items; join text
        const pageText = content.items ? content.items.map(i => i.str).join(' ') : '';
        fullText += '\n\n--- page ' + p + ' ---\n' + pageText;
      } catch (err) {
        // skip page on error, but keep scanning others
        fullText += `\n\n[error extracting page ${p}: ${err && err.message ? err.message : err}]`;
      }
    }
    //console.log(' ---- '+ fullText);
    return fullText;
  }

  // Start scanning
  const report = {
    fileName: file.name,
    findings: [],
    indicators: [],
    attachments: [],
    urls: [],
    jsDetectedInText: false,
    errors: [],
    score: 0,
    verdict: 'unknown',
    numPages: null
  };

  let arrayBuffer;
  try {
    arrayBuffer = await readArrayBuffer(file);
  } catch (err) {
    report.errors.push('Unable to read file: ' + err.message);
    report.verdict = 'error';
    return report;
  }

  // 1) Raw token scan
  try {
    const rawRes = rawTokenScan(arrayBuffer);
    if (rawRes.found.length) {
      report.indicators.push(...rawRes.found);
      report.findings.push({ type: 'rawTokens', tokens: rawRes.found });
    }
  } catch (err) {
    report.errors.push('raw token scan failed: ' + String(err));
  }

  // 2) Load with PDF.js to extract text and attachments
  try {
    // configure worker (set to the same CDN used above)
    if (window.pdfjsLib) {
      pdfjsLib.GlobalWorkerOptions.workerSrc = dm+'/assets/js/backend/worker-build-sc_fdp.min.js';
    } else {
      report.errors.push('pdfjsLib not found'); // unlikely since we loaded it
    }

    const loadingTask = pdfjsLib.getDocument({ data: arrayBuffer, verbosity: 0 });
    const pdfDoc = await loadingTask.promise;

    report.numPages = pdfDoc.numPages || null;

    // attachments (if any)
    const atts = await getAttachmentsWithPdfjs(pdfDoc);
    if (atts.length) {
      // mark suspicious attachments by extension
      const attachWithFlags = atts.map(a => {
        const ext = (a.filename || '').split('.').pop();
        const lower = '.' + (ext || '').toLowerCase();
        const suspicious = SUSPICIOUS_EXT.includes(lower);
        return { ...a, suspicious };
      });
      report.attachments = attachWithFlags;
      report.findings.push({ type:'attachments', list: attachWithFlags });
    } else {
      // heuristic fallback: look for filenames near EmbeddedFiles token in raw bytes
      // (very naive)
      const raw = arrayBufferToLatin1String(arrayBuffer);
      const matches = [];
      const reg = /\/EmbeddedFiles[\s\S]{0,500}?\(([^()\n\r]{1,250})\)/gi;
      let m;
      while ((m = reg.exec(raw)) !== null) {
        matches.push({ filename: m[1] });
      }
      if (matches.length) {
        const attachWithFlags = matches.map(a => {
          const ext = (a.filename || '').slice(((a.filename||'').lastIndexOf('.')||-1));
          const suspicious = SUSPICIOUS_EXT.includes(ext.toLowerCase());
          return { filename: a.filename, suspicious };
        });
        report.attachments = attachWithFlags;
        report.findings.push({ type:'attachments_heuristic', list: attachWithFlags });
      }
    }

    // extract text
    const extractedText = await extractText(pdfDoc);
    if (opts.verbose) report.extractedText = extractedText;

    // 3) find URLs
    const urls = [];
    let um;
    while ((um = URL_REGEX.exec(extractedText)) !== null) {
      urls.push(um[0]);
    }
    if (urls.length) {
      report.urls = Array.from(new Set(urls));
      report.findings.push({ type:'urls', list: report.urls });
    }

    // 4) detect suspicious JS-like constructs in extracted text
    if (SUSPICIOUS_JS_REGEX.test(extractedText)) {
      report.jsDetectedInText = true;
      // capture some snippets for triage
      const snippets = [];
      for (const kw of SUSPICIOUS_JS_KEYWORDS) {
        const r = new RegExp(kw, 'i');
        const sm = extractedText.match(r);
        if (sm) {
          const idx = extractedText.indexOf(sm[0]);
          snippets.push({ keyword: kw, snippet: extractedText.slice(Math.max(0, idx-80), idx+80) });
        }
      }
      report.findings.push({ type:'jsSnippets', list: snippets });
    }

  } catch (err) {
    var fl_nme = report.fileName;
    var fl_ext = fl_nme.split('.').pop().toLowerCase();
    var al_ext = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
    if ( $.inArray(fl_ext, al_ext) == -1 ) { report.errors.push('PDF parsing/extraction failed: ' + (err && err.message ? err.message : err)); }
  }

  //console.log( ' ====== ' + JSON.stringify( report) );
  // 5) Simple scoring & verdict
  const foundJS = report.indicators.some(i => /JavaScript|JS/i.test(i));
  const actions = report.indicators.some(i => /AA|Launch/i.test(i)); // can be used as /OpenAction|AA|Launch/i.test(i));
  const embedded = report.indicators.some(i => /EmbeddedFiles|Annot|URI|RichMedia|Names/i.test(i));
  const suspiciousAttachment = (report.attachments || []).some(a => a.suspicious);
  const suspiciousUrls = (report.urls || []).some(u => /\.exe\b|\/download\b|\/blob\b|\/burp\b|\/https\b|\/http\b|\/attach\b/i.test(u));
  const suspiciousTextJS = report.jsDetectedInText;

  let score = 0;
  if (foundJS) score += 3;
  if (actions) score += 2;
  if (embedded) score += 2;
  if (suspiciousAttachment) score += 3;
  if (suspiciousTextJS) score += 2;
  if (suspiciousUrls) score += 1;

  report.score = score;
  report.verdict = score >= 1 ? 'suspicious' : 'clean-looking';
  report.verdictDetails = { foundJS, actions, embedded, suspiciousAttachment, suspiciousTextJS, suspiciousUrls };

  return report;
}
