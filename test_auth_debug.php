<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate a request to http://localhost:8000/career/students/3
$request = Illuminate\Http\Request::create('http://localhost:8000/career/students/3', 'GET');

echo "Testing authentication and middleware:\n";
echo "URL: " . $request->url() . "\n";

// Test route matching
$router = app('router');
$route = $router->getRoutes()->match($request);

if ($route) {
    echo "\n✅ Route matched: " . $route->getName() . "\n";
    echo "Route middleware: " . json_encode($route->gatherMiddleware()) . "\n";
    
    // Check if the route requires authentication
    $middleware = $route->gatherMiddleware();
    if (in_array('auth', $middleware)) {
        echo "⚠️  Route requires authentication\n";
        
        // Check if there are any users in the system
        $userCount = App\Models\User::count();
        echo "Total users in system: {$userCount}\n";
        
        if ($userCount > 0) {
            $user = App\Models\User::first();
            echo "Sample user: {$user->name} ({$user->email})\n";
        }
    }
    
    // Test the middleware chain
    echo "\nTesting middleware chain:\n";
    
    // Create a mock user for testing
    $user = App\Models\User::first();
    if ($user) {
        // Simulate authentication
        auth()->login($user);
        echo "✅ User authenticated: {$user->name}\n";
        
        // Test tenant middleware
        $tenant = App\Models\Landlord\Tenant::where('domain', 'career')->first();
        if ($tenant) {
            echo "✅ Tenant found: {$tenant->name}\n";
            $tenant->makeCurrent();
            echo "✅ Tenant context set\n";
            
            // Test if student exists
            $student = App\Models\Tenant\Student::find(3);
            if ($student) {
                echo "✅ Student found: {$student->first_name} {$student->last_name}\n";
            } else {
                echo "❌ Student not found\n";
            }
        }
    } else {
        echo "❌ No users found in system\n";
    }
} else {
    echo "\n❌ No route matched\n";
}






