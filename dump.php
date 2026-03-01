<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

foreach (app('router')->getRoutes() as $route) {
    if (strpos($route->uri(), 'admin/users') !== false) {
        echo implode('|', $route->methods()) . ' ' . $route->uri() . " -> " . $route->getActionName() . "\n";
    }
}
