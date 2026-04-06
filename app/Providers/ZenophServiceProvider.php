<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ZenophServiceProvider extends ServiceProvider
{
    public function register()
    {
        $autoloaderPath = base_path('Zenoph/Notify/AutoLoader.php');
        
        if (file_exists($autoloaderPath)) {
            require_once $autoloaderPath;
        }
    }

    public function boot()
    {
        //
    }
}