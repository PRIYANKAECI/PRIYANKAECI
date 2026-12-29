<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Illuminate\Http\RedirectResponse;
use DOMDocument;
use DOMXPath;

class AddNonceAndCSP {

    public function handle(Request $request, Closure $next) {

        /** @var SymfonyResponse $response */
        $response = $next($request);

        // ------------------------------------------------------------
        // Completely skip CAPTCHA responses (they are NOT HTML)
        // ------------------------------------------------------------
        if (str_contains($request->path(), 'captcha')) { return $response; }

        $nonce = bin2hex(random_bytes(16));
        if ($response instanceof RedirectResponse) { return $this->attachCspHeader($response, $nonce, []); }

        $contentType = $response->headers->get('Content-Type') ?: '';
        if (stripos($contentType, 'text/html') === false) { return $this->attachCspHeader($response, $nonce, []); }

        $html = $response->getContent();
        if (trim($html) === '') { return $this->attachCspHeader($response, $nonce, []); }

        // ------------------------------------------------------------------
        // Decode HTML entities before processing (&lt;p&gt; → <p>)
        // ------------------------------------------------------------------
        $html = html_entity_decode($html, ENT_QUOTES, 'UTF-8');

        // ------------------------------------------------------------------
        // Convert <p>CAPTCHA_URL</p> → <img src="CAPTCHA_URL">
        // ------------------------------------------------------------------
        $html = preg_replace_callback(
            '/<p>\s*(http:\/\/127\.0\.0\.1:8000\/captcha\/[a-zA-Z0-9\/\?\=\-\_]+)\s*<\/p>/i',
            function ($m) { $url = trim($m[1]); return '<img src="' . $url . '" alt="captcha">'; }, $html
        );

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $loaded = $dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        if (!$loaded) { return $this->attachCspHeader($response, $nonce, []); }

        $xpath = new DOMXPath($dom);

        // ----------------------------------------------------
        // Nonce for <script> + <style>
        // ----------------------------------------------------
        foreach ($xpath->query('//script') as $script) { $script->setAttribute('nonce', $nonce); }

        foreach ($xpath->query('//style') as $style) { $style->setAttribute('nonce', $nonce); }

        // ----------------------------------------------------
        // Nonce for external stylesheet links
        // ----------------------------------------------------
        foreach ($xpath->query('//link[@rel="stylesheet"]') as $link) { $link->setAttribute('nonce', $nonce); }

        // ----------------------------------------------------
        // Move inline styles into <style> block
        // ----------------------------------------------------
        $styleRules = [];
        foreach ($xpath->query('//*[@style]') as $node) {
            $classes = $node->getAttribute('class') ?: '';
            if (
                strpos($classes, 'select2') !== false ||
                strpos($classes, 'select2-container') !== false ||
                strpos($classes, 'select2-selection') !== false ||
                strpos($classes, 'select2-results') !== false
            ) { continue; }
            //
            $rules = $node->getAttribute('style');
            if (trim($rules) === '') { $node->removeAttribute('style'); continue; }
            //
            $cspId = 'csp-' . bin2hex(random_bytes(6));
            $node->setAttribute('data-csp-id', $cspId);
            $node->removeAttribute('style');
            $styleRules[] = sprintf('[data-csp-id="%s"]{%s}', $cspId, $rules);
        }

        // ----------------------------------------------------
        // Extract inline JS event handlers
        // ----------------------------------------------------
        $handlerList = [];
        foreach ($xpath->query('//*') as $el) {
            foreach ($el->attributes as $attr) {
                $attrName = strtolower($attr->name);
                if (!str_starts_with($attrName, 'on')) { continue; }
                $event = substr($attrName, 2);
                $js = $attr->value;
                if (!$el->hasAttribute('data-csp-id')) { $el->setAttribute('data-csp-id', 'csp-' . bin2hex(random_bytes(6))); }
                //
                $id = $el->getAttribute('data-csp-id');
                $el->removeAttribute($attrName);
                $handlerList[] = [ 'event' => $event, 'selector' => '[data-csp-id="' . $id . '"]', 'js' => $js, ];
            }
        }
        foreach ($xpath->query('//*') as $node) {
            // ensure we have a DOMElement (DOMXPath returns DOMNode)
            if (! $node instanceof \DOMElement) {
                continue;
            }
            // copy attributes because we'll remove attributes while iterating
            foreach (iterator_to_array($node->attributes) as $attr) {
                $attrName = strtolower($attr->name);
                if (! str_starts_with($attrName, 'on')) {
                    continue;
                }
                $event = substr($attrName, 2);
                $js = $attr->value;

                if (! $node->hasAttribute('data-csp-id')) {
                    $node->setAttribute('data-csp-id', 'csp-' . bin2hex(random_bytes(6)));
                }

                $id = $node->getAttribute('data-csp-id');
                $node->removeAttribute($attrName);
                $handlerList[] = [
                    'event'    => $event,
                    'selector' => '[data-csp-id="' . $id . '"]',
                    'js'       => $js,
                ];
            }
        }

        // ----------------------------------------------------
        // Append <style> block
        // ----------------------------------------------------
        if (!empty($styleRules)) {
            $head = $dom->getElementsByTagName('head')->item(0);
            if (!$head) { $head = $dom->createElement('head'); $dom->insertBefore($head, $dom->firstChild); }
            $styleNode = $dom->createElement('style', implode("\n", $styleRules));
            $styleNode->setAttribute('nonce', $nonce);
            $head->appendChild($styleNode);
        }

        // ----------------------------------------------------
        // Re-bind the extracted event handlers with nonce
        // ----------------------------------------------------
        if (!empty($handlerList)) {
            $jsParts = [];
            foreach ($handlerList as $h) {
                $event    = $h['event'];
                $selector = addslashes($h['selector']);
                $handler  = $h['js'];

                $jsParts[] = <<<JS
                (function bind(){
                    function attach(){
                        var target = document.querySelector('{$selector}');
                        if (!target) return setTimeout(attach, 50);
                        try { target.addEventListener('{$event}', function(e){ try { {$handler} } catch(x){} }); } catch(e){}
                        if (window.jQuery) {
                            var \$el = jQuery(target);
                            \$el.on('{$event}', function(e){ try { {$handler} } catch(x){} });
                            if (\$el.hasClass('select2-hidden-accessible')) {
                                \$el.on('select2:select select2:unselect select2:clear', function(e){ try { {$handler} } catch(x){} });
                            }
                        }
                    }
                    attach();
                })();
                JS;
            }

            $finalJs = implode("\n", $jsParts);
            $body = $dom->getElementsByTagName('body')->item(0) ?: $dom->documentElement;
            $scriptNode = $dom->createElement('script', $finalJs);
            $scriptNode->setAttribute('nonce', $nonce);
            $body->appendChild($scriptNode);
        }

        // ----------------------------------------------------
        // Save the updated HTML
        // ----------------------------------------------------
        $response->setContent($dom->saveHTML());

        // ------------------------------------------------------------------------------
        // SweetAlert2 (if required) & jquerySparkline (if required)  inline style hashes
        // ------------------------------------------------------------------------------
        $customJsHashes = [ '47DEQpj8HBSa+/TImW+5JCeuQeRkm5NMpJWZG3hSuFU=', '6wRdeNJzEHNIsDAMAdKbdVLWIqu8b6+Bs+xVNZqplQw=', 'tFH5KRmizb/+eruMkSeYor+UVhiMbPUtVTRTEMsQopc=', 'c+Y2snZ1snyX5SBRelihbnvpivZVYS9ztnkOG8uqz1s=', 'CwE3Bg0VYQOIdNAkbB/Btdkhul49qZuwgNCMPgNY5zw=', 'MZKTI0Eg1N13tshpFaVW65co/LeICXq4hyVx6GWVlK0=', 'LpfmXS+4ZtL2uPRZgkoR29Ghbxcfime/CsD/4w5VujE=', 'YJO/M9OgDKEBRKGqp4Zd07dzlagbB+qmKgThG52u/Mk=', 'WMm2rxgrdLbPiNOT3khywmfmX3KBQRnomQ+oL369Sik=', 'OTeu7NEHDo6qutIWo0F2TmYrDhsKWCzrUgGoxxHGJ8o=', 'qDJKNd88NGGctFny1Tlh9qb4haupqkXZgFdgML5iM6c=', 'VJk8poT0aZ7cgtqBETrtHQ50XTJbZAOh2WI1W8LG7Xc=', 'GAi+Ldn91z47rA1xHn5FobkYa4/KDRa32atszLdYEOg=', 'R5Xn4FecL0VHeCqaMPR1eWy6vnuGTSBNMaZGq3dBJ1U=', 'QIjW/+aUzfg58HcITJNHkkCTGmLovNUIQbL+Zq2TsIE=', 'xi81YMp56iAWHUiWx/x0en0PNzBa193Qdrk7WjMsCQE=', 'biLFinpqYMtWHmXfkA1BPeCY0/fNt46SAZ+BBk5YUog=', 'e+a84c5ZOvAGld9/f9nwxMkpV0vupQPmRQHCvZoSbJ0=', 'CwMnzoLd8wXpb8df+sbK9Mh9NVJ06BN1sACCZYKJDGo=', 'l/QlSFhwIIZQ3YTcBv7wHRffDL8ktvE8OdSj1rVG1aA=' ];
        return $this->attachCspHeader($response, $nonce, $customJsHashes);

    }

    /* ----------------------------------------------------------
     * Attaching CSP HEADERS (no unsafe-inline, no unsafe-hashes)
     * ------------------------------------------------------- */
    protected function attachCspHeader(SymfonyResponse $response, string $nonce, array $styleHashes, bool $reportOnly = false) {
        $hashString = '';
        if (!empty($styleHashes)) { $hashString = ' ' . implode(' ', array_map(fn($h) => "'sha256-{$h}'", $styleHashes)); }
        $policy =
            "default-src 'self'; "
            . "script-src 'self' 'nonce-{$nonce}'; "
            . "style-src 'self' 'nonce-{$nonce}' {$hashString} https://fonts.googleapis.com https://cdn.jsdelivr.net; "
            . "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net; "
            . "img-src 'self' data: blob: https://encore.eci.gov.in https://i.ytimg.com https://img.youtube.com; "
            . "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com; "
            . "media-src 'self' https://www.eci.gov.in; "
            . "object-src 'none'; "
            . "connect-src 'self' c.go-mpulse.net https://trial-eum-clientnsv4-s.akamaihd.net; "
            . "base-uri 'self'; "
            . "form-action 'self'; "
            . "frame-ancestors 'self'; ";
        //
        if ($reportOnly) { $response->headers->set('Content-Security-Policy-Report-Only', $policy); }
        else { $response->headers->set('Content-Security-Policy', $policy); }
        //
        return $response;
    }
}
