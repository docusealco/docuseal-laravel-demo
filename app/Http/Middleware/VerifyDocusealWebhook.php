<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyDocusealWebhook
{
    private const int SIGNATURE_TOLERANCE_SECONDS = 300;

    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('docuseal.webhook_secret');
        $hmacSecret = config('docuseal.webhook_hmac_secret');

        abort_if(filled($secret) && ! hash_equals($secret, (string) $request->header('X-Webhook-Secret')), 401);

        abort_if(filled($hmacSecret) && ! $this->hasValidSignature($request, $hmacSecret), 401);

        return $next($request);
    }

    private function hasValidSignature(Request $request, string $hmacSecret): bool
    {
        [$timestamp, $signature] = array_pad(explode('.', (string) $request->header('X-Docuseal-Signature'), 2), 2, null);

        if (! ctype_digit((string) $timestamp) || blank($signature)) {
            return false;
        }

        if (abs(now()->timestamp - (int) $timestamp) > self::SIGNATURE_TOLERANCE_SECONDS) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$timestamp}.{$request->getContent()}", $hmacSecret);

        return hash_equals($expected, $signature);
    }
}
