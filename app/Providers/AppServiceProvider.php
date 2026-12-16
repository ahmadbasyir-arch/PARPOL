<?php

namespace App\Providers;

use App\Models\Parpol;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        $request = request();
        $host = $request->getHost();
        $forwardedProto = strtolower(trim(explode(',', (string) $request->header('X-Forwarded-Proto'))[0]));

        if (
            str_contains($host, 'devtunnels.ms')
            || str_contains($host, 'pinggy.link')
            || str_contains($host, 'lhr.life')
            || $forwardedProto === 'https'
        ) {
            URL::forceScheme('https');
        }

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
