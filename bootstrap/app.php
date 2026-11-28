<?php

use Docuseal\ApiException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('events.index'));
        $middleware->validateCsrfTokens(except: ['docuseal-webhooks']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(fn (ApiException $e) => back()->with('error', $e->getStatusCode() === 422
            ? json_decode($e->getResponseBody(), true)['error'] ?? 'DocuSeal could not process this document.'
            : 'We could not reach the document service. Please try again.'));

        $exceptions->respond(fn (Response $response) => $response->getStatusCode() === 419
            ? redirect()->back(fallback: route('login'))->with('error', 'This page has expired. Please try again.')
            : $response);
    })->create();
