<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyDocusealWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('docuseal.webhook_secret');

        abort_if($secret === '' || ! hash_equals($secret, (string) $request->header('X-Webhook-Secret')), 401);

        return $next($request);
    }
}
