<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // es una clase de Laravel que administra la presentación de los enlaces de paginación.

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void // boot es un método que Laravel ejecuta cuando inicia este proveedor de servicios.
    {
        Paginator::useBootstrapFive(); // le indica que genere los enlaces utilizando las clases CSS de Bootstrap 5.
    }
}
