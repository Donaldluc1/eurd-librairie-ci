<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Utiliser Bootstrap pour la pagination
        Paginator::useBootstrap();
        
        // Partager le nombre d'articles dans le panier
        view()->composer('*', function ($view) {
            if (session()->has('session_id')) {
                $cartCount = \App\Models\Cart::where('session_id', session()->getId())->sum('quantity');
                $view->with('cartCount', $cartCount);
            }
        });
    }
}
