<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    /**
     * Trusted proxies from config (env TRUSTED_PROXIES, comma separated IPs
     * or CIDRs, or "*"). The website forwards X-Forwarded-For through its
     * own server proxy; trusting it lets $request->ip() see the visitor.
     * When unset, nothing changes: no proxy is trusted, as before.
     *
     * @return array<int, string>|string|null
     */
    protected function proxies()
    {
        $configured = config('ads.trusted_proxies');
        if (is_string($configured) && trim($configured) !== '') {
            $configured = trim($configured);
            if ($configured === '*' || $configured === '**') {
                return $configured;
            }

            return array_values(array_filter(array_map('trim', explode(',', $configured))));
        }

        return $this->proxies;
    }

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
