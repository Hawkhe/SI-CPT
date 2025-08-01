<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\TiposProyecto; 
use App\Models\Carrera;
use Illuminate\Pagination\Paginator;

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
            $tiposProyecto = TiposProyecto::all(); 
            $view->with('tiposProyecto', $tiposProyecto); 
        });
        View::composer('*', function ($view) {
            $view->with('carreras', Carrera::all());
        });
    }

}
