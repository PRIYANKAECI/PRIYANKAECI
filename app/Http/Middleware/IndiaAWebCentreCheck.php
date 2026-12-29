<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IndiaAWebCentreCheck
{
    /**
     * Suspicious fragments we do not want to see in route/referer values.
     *
     * @var string[]
     */
    protected array $blockedFragments = [
        'script',
        '<script>',
        '<',
        '>',
        'select',
        'from',
        'alert',
        'console',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->fullUrl();
        $referer = $request->headers->get('referer');

        if (
            ($referer && !$this->isValidReferer($referer))
            || $this->containsBlockedFragment($route)
            || $this->containsBlockedFragment((string) $referer)
        ) {
            error_log('Invalid referer attempt: ' . $referer);
            abort(400, 'Bad Request!!');
        }

        return $next($request);
    }

    protected function containsBlockedFragment(string $value): bool
    {
        foreach ($this->blockedFragments as $fragment) {
            if (stripos($value, $fragment) !== false) {
                return true;
            }
        }

        return false;
    }

    protected function isValidReferer(string $referer): bool
    {
        $parsedUrl = parse_url($referer);

        if (!isset($parsedUrl['scheme']) || !in_array($parsedUrl['scheme'], ['http', 'https'], true)) {
            return false;
        }

        $host = $parsedUrl['host'] ?? null;

        if (!$host) {
            return false;
        }

        $allowedHosts = array_merge(
            (array) config('iawc.allowed_referer_hosts', []),
            (array) config('iawc.iawc_allowed_referer_hosts', [])
        );

        $normalizedAllowedHosts = array_unique(array_filter(array_map(function ($allowedHost) {
            $parsedAllowedHost = parse_url($allowedHost, PHP_URL_HOST);

            return $parsedAllowedHost ?: $allowedHost;
        }, $allowedHosts)));

        return in_array($host, $normalizedAllowedHosts, true);
    }
}
