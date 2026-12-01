<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;

class HelpersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        //
    }

    public function register(): void
    {
        require app_path('Helpers/ViewFunctions.php');
    }
}
