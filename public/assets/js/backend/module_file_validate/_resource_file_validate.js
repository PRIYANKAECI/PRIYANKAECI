// ================= CONFIG =================
const allowedExtensions = ["jpg","jpeg","png","pdf"];
const allowedMime = ["image/jpeg","image/png","application/pdf"];
const forbiddenWords = ["xss", "injected", "script", "alert"];
const maxFiles = 1;
const maxSize = 5 * 1024 * 1024;

const fileInput = document.getElementById("attachment");
const filePreview = document.getElementById("resource-parent");
let selectedFiles = [];

// ================= HELPERS =================

function isValidFileName(fileName) {
    // Invalid characters: \ / : * ? " < > | and empty or only spaces
    const invalidPattern = /[\\\/:*?"<>|]/;
    return ( typeof fileName === "string" && fileName.trim().length > 0 && !invalidPattern.test(fileName) );
}

function containsForbiddenWords(fileName) {
    const lowerFileName = fileName.toLowerCase();
    return forbiddenWords.some(word => lowerFileName.includes(word));
}

function checkForDoubleExtenstion(name){
    const dotParts = name.split('.');
    if (dotParts.length > 2) { return true; }
}

function getExtension(name){
    return name.split(".").pop().toLowerCase();
}

function fileAlreadySelected(newFile){
    return selectedFiles.some(file =>
        file.name===newFile.name &&
        file.size===newFile.size &&
        file.lastModified===newFile.lastModified
    );
}

// ================= MAGIC NUMBER VALIDATION =================
function readMagicNumber(file){
    return new Promise(resolve=>{
        const reader = new FileReader();
        reader.onload = e=>{
            const arr = new Uint8Array(e.target.result).subarray(0,8);
            let header = "";
            arr.forEach(b=>header += b.toString(16));
            resolve(header);
        };
        reader.readAsArrayBuffer(file.slice(0,8));
    });
}

function validateSignature(header, mime){
    if(mime==="application/pdf") return header.startsWith("25504446");
    if(mime==="image/jpeg") return header.startsWith("ffd8");
    if(mime==="image/png") return header.startsWith("89504e47");
    return false;
}

// ================= PREVIEW =================
function previewFile(file){
    const previewItem = document.createElement("div");
    previewItem.className="preview-item";

    if(file.type.startsWith("image/")){
        const img=document.createElement("img");
        const url=URL.createObjectURL(file);
        img.src=url;
        img.onload=()=>URL.revokeObjectURL(url);
        previewItem.appendChild(img);
    }else{
        previewItem.innerHTML='<i class="fas fa-regular fa-file-pdf csp_css_20"></i>';
    }

    const link=document.createElement("a");
    link.href=URL.createObjectURL(file);
    link.target="_blank";
    link.className="a_doc_view_btn";
    link.innerHTML='<i class="fas fa-solid fa-eye"></i>';
    previewItem.appendChild(link);

    filePreview.appendChild(previewItem);
}

// ================= MAIN =================
fileInput.addEventListener('change', async (event) => {
    const f = event.target.files;
    if (!f || f.length === 0) return;
    let verdicts = []; let score = []; let errors = []; let err = [];
    for (const file of f) {
        const report = await scFDPinBrowser(file, { verbose: false }); // report.verdict --- clean-looking / suspicious and report.score --- 0 / 5
        //console.log(' ===== ' + JSON.stringify(report));
        verdicts.push(report.verdict);
        score.push(report.score);
        errors.push(report.errors);
        err = errors.flat();
    }
    //console.log(verdicts.length + ' ===== ' + JSON.stringify(verdicts) + ' ===== ' + JSON.stringify(errors));

    let verdictError = ''; let errorMessage = '';
    if ( ( verdicts.length > 0 && jQuery.inArray("suspicious", verdicts)!==-1 ) || ( err.length > 0 ) ){
        verdictError += `The uploaded file may contain malicious content.`;
        errorMessage += `The uploaded file may contain malicious content.`;
        $('#errorMessage').html(verdictError);
        this.value = '';
        $('#resource-parent').html('');
        return false;
    } else { $('#errorMessage').html(''); }

    const files = Array.from(event.target.files);
    const suspiciousPatterns =
            [
                '<?php', '?>', 'phpinfo(', 'eval(', 'system(', 'shell_exec(', 'passthru(', 'exec(',
                'base64_decode(', 'gzuncompress(', 'assert(', 'preg_replace(/.*e.*)', 'file_put_contents(',
                'fopen(', 'fwrite(', 'move_uploaded_file(', 'unlink(', 'require', 'require_once',
                'include', 'include_once', 'curl_exec(', 'curl_multi_exec(', 'proc_open(',
                '<script', '</script>', 'javascript:', 'onerror=', 'onload=', 'alert(', 'prompt(',
                'confirm(', 'setTimeout(', 'setInterval(', 'document.cookie', 'document.write(',
                'window.location', 'localStorage', 'sessionStorage', 'Function(', 'fetch(', 'XMLHttpRequest',
                'ActiveXObject', '$.get(', '$.post(', '$.ajax(', 'append(', 'html(', 'attr(', 'val(',
                'select', 'insert', 'update', 'delete', 'drop', 'alter', 'truncate', 'create', 'union',
                'sleep(', '#', '--', '/*', '*/', ';--', 'or 1=1', 'information_schema', 'load_file(',
                '/JS', '/JavaScript', '/AA', '/OpenAction', '/AcroForm', '/RichMedia', '/Launch', '/EmbeddedFile',
                '/URI', '/SubmitForm', '/GoToE', '/Action', '/GoToR', '/ObjStm', '/Annot', '/XFA',
                '&lt', '&gt', '%3c', '%3e', '%00', 'data:text/html', 'iframe', 'object', 'embed',
                'src=', 'href=javascript:', '<img', 'onmouseover', 'onclick=', 'onfocus=', 'onmouseenter',
                'unescape(', 'escape(', 'decodeURIComponent(', 'atob(', 'btoa(', 'String.fromCharCode(',
                'charCodeAt(', 'constructor(', 'new Function', 'document.body', 'console.log('
            ];
    files.forEach(file => {
        if ( selectedFiles.length >= maxFiles ) { errorMessage+="Max files reached<br>"; $('#resource-parent').html(''); return; }
        if ( file.size > maxSize ) { errorMessage += `File "${file.name}" exceeds the size limit of 5MB.<br>`; $('#resource-parent').html(''); return; }
        if ( !file.type.startsWith('image/') && file.type !== 'application/pdf' ) { errorMessage += `Invalid file type: "${file.name}"<br>`; $('#resource-parent').html(''); return; }
        if ( fileAlreadySelected(file) ) { errorMessage += `File "${file.name}" is already selected.<br>`; $('#resource-parent').html(''); return; }
        //if ( isValidFileName(file.name) ) { errorMessage += `Invalid file name. Please avoid using special characters`; $('#resource-parent').html(''); return; }
        if ( containsForbiddenWords(file.name) ) { errorMessage += `Invalid File Name!! The uploaded file contains malicious content.`; $('#resource-parent').html(''); return; }
        if ( checkForDoubleExtenstion(file.name) ) { errorMessage += `Double extension detected. File "${file.name}" has a double extension. This may be unsafe.`; $('#resource-parent').html(''); return; }

        const   reader = new FileReader();
                reader.onload = function (e) {
                    const content = e.target.result.toLowerCase().trim();
                    const tokens = content.split(/[\s,;()"'`]+/).filter(Boolean);
                    const isMalicious = tokens.some(token => suspiciousPatterns.includes(token));
                    if (isMalicious) { errorMessage += `File "${file.name}" may contain malicious content.`; return; }
                };
                reader.readAsText(file);

        const ext=getExtension(file.name);
        if(!allowedExtensions.includes(ext)){ errorMessage+=`Invalid extension "${file.name}"<br>`; $('#resource-parent').html(''); return; }
        if(!allowedMime.includes(file.type)){ errorMessage+=`Invalid MIME "${file.name}"<br>`; $('#resource-parent').html(''); return; }

        // passed all checks
        selectedFiles.push(file);
        //previewFile(file);
    });

    jQuery('#ifHasAttachment').val(selectedFiles.length);
    if (errorMessage) { $('#errorMessage').html(errorMessage); $('#resource-parent').html(''); } else { $('#errorMessage').html(''); }
    this.value = '';
});
