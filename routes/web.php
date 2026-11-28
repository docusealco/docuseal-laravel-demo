<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DocumentAuditLogController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\DocusealWebhookController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventDocumentController;
use App\Http\Controllers\EventFieldsController;
use App\Http\Controllers\EventShareController;
use App\Http\Controllers\EventTemplateController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SignController;
use App\Http\Controllers\SignDownloadController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TemplateDocumentController;
use App\Http\Controllers\TemplatePreviewController;
use App\Http\Middleware\VerifyDocusealWebhook;
use Illuminate\Support\Facades\Route;

Route::get('/login', [SessionController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login.store');

Route::get('/register', [AccountController::class, 'create'])->name('register');
Route::post('/register', [AccountController::class, 'store'])->name('register.store');

Route::get('/join/{event:slug}', [JoinController::class, 'show'])->whereAlphaNumeric('event')->can('join', 'event')->name('join.show');
Route::post('/join/{event:slug}', [JoinController::class, 'store'])->whereAlphaNumeric('event')->can('join', 'event')->name('join.store');

Route::get('/sign/{submitter:slug}', SignController::class)->name('sign.show');
Route::get('/sign/{submitter:slug}/download', SignDownloadController::class)->name('sign.download');

Route::post('/docuseal-webhooks', DocusealWebhookController::class)
    ->middleware(VerifyDocusealWebhook::class)
    ->name('docuseal.webhook');

Route::middleware('auth')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('events.index');

    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::resource('events', EventController::class)
        ->except('index')
        ->middlewareFor('show', 'can:view,event')
        ->middlewareFor(['edit', 'update'], 'can:update,event')
        ->middlewareFor('destroy', 'can:delete,event');

    Route::middleware('can:update,event')->group(function () {
        Route::get('/events/{event}/documents', [EventDocumentController::class, 'edit'])->name('events.documents.edit');
        Route::patch('/events/{event}/documents', [EventDocumentController::class, 'update'])->name('events.documents.update');
        Route::post('/events/{event}/templates', [EventTemplateController::class, 'store'])->name('events.templates.store');
        Route::get('/events/{event}/fields', EventFieldsController::class)->name('events.fields');
        Route::get('/events/{event}/share', EventShareController::class)->name('events.share');
    });

    Route::resource('templates', TemplateController::class)
        ->middlewareFor('show', 'can:view,template')
        ->middlewareFor(['edit', 'update'], 'can:update,template')
        ->middlewareFor('destroy', 'can:delete,template');

    Route::middleware('can:view,template')->group(function () {
        Route::get('/templates/{template}/preview', TemplatePreviewController::class)->name('templates.preview');
        Route::get('/templates/{template}/documents/create', [TemplateDocumentController::class, 'create'])->name('templates.documents.create');
        Route::post('/templates/{template}/documents', [TemplateDocumentController::class, 'store'])->name('templates.documents.store');
    });

    Route::resource('documents', DocumentController::class)
        ->middlewareFor('show', 'can:view,document')
        ->middlewareFor(['edit', 'update'], 'can:update,document')
        ->middlewareFor('destroy', 'can:delete,document');

    Route::middleware('can:view,document')->group(function () {
        Route::get('/documents/{document}/download', DocumentDownloadController::class)->name('documents.download');
        Route::get('/documents/{document}/audit-log', DocumentAuditLogController::class)->name('documents.audit-log');
    });
});
