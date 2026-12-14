<?php

namespace App\Providers;

use App\Models\Filiale;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Filiāļu saraksts un darba filiāle katrai lapai (galvenē)
        View::composer(['layouts.app', 'katalogs', 'eksemplari'], function ($view) {
            static $filiales;
            $view->with('visasFiliales', $filiales ??= Filiale::orderBy('id')->get())
                ->with('darbaFiliale', session('filiale_id'));
        });
    }
}
