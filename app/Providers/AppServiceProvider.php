<?php

namespace App\Providers;

use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::unguard();

        Paginator::defaultSimpleView('pagination.simple');

        Gate::defaultDenialResponse(Response::denyAsNotFound());

        Route::pattern('event', '[0-9]{1,18}');
        Route::pattern('template', '[0-9]{1,18}');
        Route::pattern('document', '[0-9]{1,18}');
    }
}
