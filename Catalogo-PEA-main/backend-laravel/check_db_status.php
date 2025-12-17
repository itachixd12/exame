<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $veterinarios = DB::table('veterinarios')->count();
    $servicios = DB::table('servicios')->count();
    $citas = DB::table('citas')->count();
    $usuarios = DB::table('users')->count();
    
    echo "✓ Base de datos conectada\n";
    echo "Veterinarios: $veterinarios\n";
    echo "Servicios: $servicios\n";
    echo "Citas: $citas\n";
    echo "Usuarios: $usuarios\n";
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
