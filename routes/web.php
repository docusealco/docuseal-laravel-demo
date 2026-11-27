<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\DocumentAuditLogsController;
use App\Http\Controllers\DocumentDownloadsController;
use App\Http\Controllers\DocumentsController;
use App\Http\Controllers\DocusealWebhooksController;
use App\Http\Controllers\EventDocumentsController;
use App\Http\Controllers\EventFieldsController;
use App\Http\Controllers\EventShareController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\SignController;
use App\Http\Controllers\SignDownloadsController;
use App\Http\Controllers\TemplatePreviewsController;
use App\Http\Controllers\TemplatesController;
use Illuminate\Support\Facades\Route;

Route::get('/session/new', [SessionsController::class, 'new']);
Route::post('/session', [SessionsController::class, 'create']);

Route::get('/accounts/new', [AccountsController::class, 'new']);
Route::post('/accounts', [AccountsController::class, 'create']);

Route::get('/join/{slug}', [JoinController::class, 'show']);
Route::match(['put', 'patch'], '/join/{slug}', [JoinController::class, 'update']);

Route::get('/sign/{slug}', [SignController::class, 'show']);
Route::get('/sign/{slug}/download', [SignDownloadsController::class, 'show']);

Route::post('/docuseal_webhooks', [DocusealWebhooksController::class, 'create'])->withoutMiddleware('web');

Route::middleware('account')->group(function () {
    Route::get('/', [EventsController::class, 'index']);

    Route::delete('/session', [SessionsController::class, 'destroy']);

    Route::get('/events', [EventsController::class, 'index']);
    Route::post('/events', [EventsController::class, 'create']);
    Route::get('/events/new', [EventsController::class, 'new']);
    Route::get('/events/{id}/edit', [EventsController::class, 'edit']);
    Route::get('/events/{id}', [EventsController::class, 'show']);
    Route::match(['put', 'patch'], '/events/{id}', [EventsController::class, 'update']);
    Route::delete('/events/{id}', [EventsController::class, 'destroy']);

    Route::get('/events/{event_id}/documents', [EventDocumentsController::class, 'show']);
    Route::match(['put', 'patch'], '/events/{event_id}/documents', [EventDocumentsController::class, 'update']);
    Route::get('/events/{event_id}/fields', [EventFieldsController::class, 'show']);
    Route::get('/events/{event_id}/share', [EventShareController::class, 'show']);

    Route::get('/templates', [TemplatesController::class, 'index']);
    Route::post('/templates', [TemplatesController::class, 'create']);
    Route::get('/templates/new', [TemplatesController::class, 'new']);
    Route::get('/templates/{id}/edit', [TemplatesController::class, 'edit']);
    Route::get('/templates/{id}', [TemplatesController::class, 'show']);
    Route::match(['put', 'patch'], '/templates/{id}', [TemplatesController::class, 'update']);
    Route::delete('/templates/{id}', [TemplatesController::class, 'destroy']);
    Route::get('/templates/{template_id}/preview', [TemplatePreviewsController::class, 'show']);

    Route::get('/documents', [DocumentsController::class, 'index']);
    Route::post('/documents', [DocumentsController::class, 'create']);
    Route::get('/documents/new', [DocumentsController::class, 'new']);
    Route::get('/documents/{id}/edit', [DocumentsController::class, 'edit']);
    Route::get('/documents/{id}', [DocumentsController::class, 'show']);
    Route::match(['put', 'patch'], '/documents/{id}', [DocumentsController::class, 'update']);
    Route::delete('/documents/{id}', [DocumentsController::class, 'destroy']);
    Route::get('/documents/{document_id}/download', [DocumentDownloadsController::class, 'show']);
    Route::get('/documents/{document_id}/audit_log', [DocumentAuditLogsController::class, 'show']);
});
