<?php

namespace App\View\Composers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class SiteSettingComposer
{
    /*
    ==================================================
    Har view me $globalSiteSetting variable available
    kar deta hai — navbar, layout, footer, sabme.
    ==================================================
    */
    public function compose(View $view): void
    {
        $view->with('globalSiteSetting', SiteSetting::current());
    }
}