<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use App\Models\User;

try {
    $admin = User::where('email', 'admin@petcare.com')->first();
    $token = $admin->createToken('test')->plainTextToken;
    
    // Crear una request falsa con el usuario
    $request = Request::create('/api/admin/estadisticas', 'GET');
    $request->setUserResolver(fn() => $admin);
    
    $controller = new AdminController();
    $response = $controller->estadisticas();
    
    echo "✓ Respuesta de estadisticas:\n";
    echo $response->getContent() . "\n\n";
    
    // Ahora probar citasAdmin
    $response2 = $controller->citasAdmin();
    echo "✓ Respuesta de citas:\n";
    echo $response2->getContent() . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}
