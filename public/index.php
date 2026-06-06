<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Fix permission file upload — cegah 403 Forbidden di Hostinger.
// Default umask Hostinger menghasilkan file 600 (owner-only read).
// umask(0022) memastikan semua file yang ditulis PHP menjadi 644 secara permanen.
umask(0022);

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
