<?php
// Suppress deprecation warnings for PHP 8.1+ compatibility with Laravel 5.4
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
// Prevent deprecation warnings from being converted to exceptions
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Suppress deprecation and strict warnings
    if ($errno === E_DEPRECATED || $errno === E_STRICT) {
        return true; // Suppress the error
    }
    return false; // Let other errors through
}, E_ALL);

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Register The Composer Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader
| for our application. We just need to utilize it! We'll require it
| into the script here so that we do not have to worry about the
| loading of any our classes "manually". Feels great to relax.
|
*/

require __DIR__.'/../vendor/autoload.php';
