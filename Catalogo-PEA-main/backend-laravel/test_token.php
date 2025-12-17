<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Laravel\Sanctum\Sanctum;

try {
    $admin = User::where('email', 'admin@petcare.com')->first();
    
    if (!$admin) {
        echo "❌ Usuario admin no encontrado\n";
        exit;
    }
    
    // Crear un token
    $token = $admin->createToken('test')->plainTextToken;
    
    echo "✓ Token generado: $token\n";
    echo "✓ Usuario: " . $admin->email . " (Rol: " . $admin->rol . ")\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
