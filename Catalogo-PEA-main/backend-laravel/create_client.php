<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Crear usuario cliente si no existe
    $user = User::firstOrCreate(
        ['email' => 'cliente@petcare.com'],
        [
            'name' => 'Cliente PetCare',
            'password' => Hash::make('cliente123'),
            'rol' => 'cliente'
        ]
    );

    if ($user->wasRecentlyCreated) {
        echo "✓ Usuario cliente creado exitosamente!\n";
    } else {
        echo "✓ Usuario cliente ya existe\n";
    }
    
    echo "Email: cliente@petcare.com\n";
    echo "Contraseña: cliente123\n";
    echo "Rol: cliente\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
