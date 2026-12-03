<?php

namespace App\Providers;

use App\Models\Parpol;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $req = request();
            if ($req && $req->attributes->has('globalTotalParpol')) {
                $total = $req->attributes->get('globalTotalParpol');
            } else {
                try {
                    $total = Schema::hasTable('parpols') ? Parpol::count() : 20;
                } catch (\Throwable $e) {
                    $total = 20;
                }
                if ($req) {
                    $req->attributes->set('globalTotalParpol', $total);
                }
            }
            $view->with('globalTotalParpol', $total);
        });
    }
}
