<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Available Tenants:\n";
$tenants = App\Models\Landlord\Tenant::all(['id', 'name', 'domain']);
foreach($tenants as $tenant) {
    echo "ID: {$tenant->id} - Name: {$tenant->name} - Domain: {$tenant->domain}\n";
}

echo "\nTesting middleware logic:\n";
echo "URL: http://localhost:8000/career/students/3\n";
echo "Route parameter 'domain': career\n";
echo "Request host: localhost:8000\n";

// Simulate the middleware logic
$domain = 'career'; // This comes from route parameter
$host = 'localhost:8000';

echo "\nMiddleware logic:\n";
echo "Domain from route: {$domain}\n";
echo "Host from request: {$host}\n";

// This is the problematic logic from TenantMiddleware
if ($domain === 'localhost' || str_contains($domain, '127.0.0.1')) {
    $domain = 'localhost';
    echo "Domain overridden to: {$domain}\n";
} else {
    echo "Domain kept as: {$domain}\n";
}

// Check if tenant exists
$tenant = App\Models\Landlord\Tenant::where('domain', $domain)->first();
if ($tenant) {
    echo "✅ Tenant found: {$tenant->name}\n";
} else {
    echo "❌ No tenant found for domain: {$domain}\n";
}






