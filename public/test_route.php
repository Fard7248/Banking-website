<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/', 'GET');
try {
    $route = $app->make('router')->getRoutes()->match($request);
    echo "Matched Route: " . $route->uri() . "\n";
    echo "Allowed Methods: " . implode(', ', $route->methods()) . "\n";
    echo "Action Name: " . $route->getActionName() . "\n";
} catch (\Exception $e) {
    echo "Exception: " . get_class($e) . " - " . $e->getMessage() . "\n";
    
    // If it's MethodNotAllowed, let's see what IS allowed for that route loop
    if ($e instanceof \Symfony\Component\Routing\Exception\MethodNotAllowedException || $e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
        $routes = $app->make('router')->getRoutes()->get('HEAD');
        foreach ($routes as $r) {
            if ($r->uri() === '/') {
                echo "\nFound HEAD route on /:\n";
                echo "Action: " . $r->getActionName() . "\n";
            }
        }
    }
}
