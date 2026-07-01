<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Admin\CmsPage;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Category;
use App\Models\Admin\FooterSection;
use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Cache;
use App\Models\Admin\Country;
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
        /*
        =====================================
        FOOTER CMS PAGES
        =====================================
        */
        /*
        =====================================
        FOOTER CMS PAGES
        =====================================
        */
      /*


=====================================
FOOTER SECTIONS WITH PAGES
=====================================
*/

Paginator::useBootstrapFive();
$footerSections = FooterSection::with([

    'pages' => function($q){

        $q->where('status',1);

    }

])->get();

View::share(
    'footerSections',
    $footerSections
);
        /*
        =====================================
        GLOBAL CATEGORIES (FIX ADDED)
        =====================================
        */
        $categories = Cache::remember('global_categories', 3600, function () {
            return Category::select('id', 'name', 'slug')
                ->where('status', 1)
                ->get();
        });

         $countries = Cache::remember(
            'global_countries',
            3600,
            function(){

                return Country::select(
                    'id',
                    'name'
                )->get();

            }
        );

        View::share(
            'countries',
            $countries
        );

        View::share('categories', $categories);
    }
}
