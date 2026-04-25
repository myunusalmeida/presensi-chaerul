<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Carbon::setLocale('id');

        // Share $pengaturan ke semua view (sidebar, layout, dll)
        View::composer('*', function ($view) {
            $view->with('pengaturanApp', Pengaturan::first());
        });
    }
}
