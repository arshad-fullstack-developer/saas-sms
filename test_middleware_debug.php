<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate a request to http://localhost:8000/career/students/3
$request = Illuminate\Http\Request::create('http://localhost:8000/career/students/3', 'GET');

echo "Testing request simulation:\n";
echo "URL: " . $request->url() . "\n";
echo "Host: " . $request->getHost() . "\n";
echo "Path: " . $request->getPathInfo() . "\n";

// Test route matching
$router = app('router');
$route = $router->getRoutes()->match($request);

if ($route) {
    echo "\n✅ Route matched: " . $route->getName() . "\n";
    echo "Route URI: " . $route->uri() . "\n";
    echo "Route parameters: " . json_encode($route->parameters()) . "\n";
    
    // Check if domain parameter is captured
    $domain = $route->parameter('domain');
    echo "Domain parameter: " . ($domain ?? 'NULL') . "\n";
} else {
    echo "\n❌ No route matched\n";
}

// Test the middleware logic
echo "\nTesting middleware logic:\n";
$domain = $route ? $route->parameter('domain') : null;
$host = $request->getHost();

echo "Domain from route: " . ($domain ?? 'NULL') . "\n";
echo "Host from request: {$host}\n";

// This is the logic from TenantMiddleware line 21
$finalDomain = $domain ?? $host;
echo "Final domain (route param OR host): {$finalDomain}\n";

// Check the problematic logic from lines 24-26
if ($finalDomain === 'localhost' || str_contains($finalDomain, '127.0.0.1')) {
    $finalDomain = 'localhost';
    echo "Domain overridden to: {$finalDomain}\n";
} else {
    echo "Domain kept as: {$finalDomain}\n";
}

// Check if tenant exists
$tenant = App\Models\Landlord\Tenant::where('domain', $finalDomain)->first();
if ($tenant) {
    echo "✅ Tenant found: {$tenant->name}\n";
} else {
    echo "❌ No tenant found for domain: {$finalDomain}\n";
}






