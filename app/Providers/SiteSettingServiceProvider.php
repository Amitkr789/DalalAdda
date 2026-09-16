<?php

namespace App\Providers;

use App\View\Composers\SiteSettingComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SiteSettingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', SiteSettingComposer::class);
    }
}