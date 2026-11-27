<?php

use App\Exceptions\DocusealApiError;
use App\Http\Middleware\AuthenticateAccount;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->remove([TrimStrings::class, ConvertEmptyStringsToNull::class]);
        $middleware->trustProxies(at: '*');
        $middleware->alias(['account' => AuthenticateAccount::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (DocusealApiError $e) {
            Log::error('DocuSeal request failed: '.$e->getMessage());
        })->stop();

        $exceptions->render(function (DocusealApiError $e) {
            return redirect_back_or('/')->with('alert', 'We could not reach the document service. Please try again.');
        });

        $exceptions->render(function (HttpException $e) {
            if ($e->getStatusCode() === 419) {
                return redirect_back_or('/session/new')->with('alert', 'This page has expired. Please try again.');
            }
        });

        $exceptions->render(function (NotFoundHttpException $e) {
            if ($e->getPrevious() instanceof ModelNotFoundException) {
                return response()->view('not_found.show', status: 404);
            }
        });
    })->create();
