<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\AdminController;
use App\Models\User;
use Illuminate\Http\Request;

try {
    // Crear admin
    $admin = User::where('email', 'admin@petcare.com')->first();
    
    if (!$admin) {
        echo "❌ Admin no encontrado\n";
        exit;
    }
    
    // Crear request simulado
    $request = new Request();
    $request->setUserResolver(fn() => $admin);
    
    // Llamar directamente al método
    $controller = new AdminController();
    $response = $controller->veterinariosAdmin();
    
    echo "✓ Respuesta correcta:\n";
    echo $response->getContent() . "\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
    echo "Stack:\n";
    echo $e->getTraceAsString();
}
