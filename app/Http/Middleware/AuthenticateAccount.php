<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        return current_account() ? $next($request) : redirect('/session/new');
    }
}
