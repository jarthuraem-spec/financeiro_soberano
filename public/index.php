<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// DEBUG — remove após diagnóstico
error_log('[FS] METHOD=' . ($_SERVER['REQUEST_METHOD'] ?? '?')
    . ' URI='    . ($_SERVER['REQUEST_URI']   ?? '?')
    . ' REDIR='  . ($_SERVER['REDIRECT_URL']  ?? '-')
    . ' RDSTAT=' . ($_SERVER['REDIRECT_STATUS'] ?? '-'));

// Corrige REQUEST_URI quando o Apache faz redirect interno para index.php.
if (isset($_SERVER['REDIRECT_URL'])) {
    $uri = $_SERVER['REDIRECT_URL'];
    if (!empty($_SERVER['QUERY_STRING'])) {
        $uri .= '?' . $_SERVER['QUERY_STRING'];
    }
    $_SERVER['REQUEST_URI'] = $uri;
} elseif (isset($_SERVER['REQUEST_URI']) && preg_match('#(.*)/index\.php(/.*)?(\?.*)?$#', $_SERVER['REQUEST_URI'], $m)) {
    $_SERVER['REQUEST_URI'] = ($m[1] ?: '') . ($m[2] ?? '') . ($m[3] ?? '');
    if ($_SERVER['REQUEST_URI'] === '' || $_SERVER['REQUEST_URI'][0] !== '/') {
        $_SERVER['REQUEST_URI'] = '/' . $_SERVER['REQUEST_URI'];
    }
}

/*
|--------------------------------------------------------------------------
| Check If Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is maintenance / demo mode via the "down" command we
| will require this file so that any prerendered template can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists(__DIR__.'/../storage/framework/maintenance.php')) {
    require __DIR__.'/../storage/framework/maintenance.php';
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = tap($kernel->handle(
    $request = Request::capture()
))->send();

$kernel->terminate($request, $response);
