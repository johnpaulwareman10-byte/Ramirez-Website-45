<?php

use Illuminate\Http\Request;

// 1. Record the start time for performance profiling
define('LARAVEL_START', microtime(true));

// 2. Check if the site is in "Maintenance Mode" (php artisan down)
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// 3. Register the Composer Autoloader to load all your classes and packages
require __DIR__.'/../vendor/autoload.php';

// 4. Bootstrap the Laravel application and handle the incoming web request
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
