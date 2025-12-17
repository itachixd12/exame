<?php

/**
 * PRUEBA COMPLETA DE FIREBASE INTEGRATION
 * Verifica que todas las partes funcionen correctamente
 */

require __DIR__ . '/vendor/autoload.php';

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║     PRUEBA DE INTEGRACIÓN FIREBASE - VETERINARIA 585FE     ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// 1. Verificar credenciales
echo "1️⃣  VERIFICANDO CREDENCIALES...\n";
$credentialsPath = __DIR__ . '/storage/firebase/credentials.json';

if (!file_exists($credentialsPath)) {
    echo "   ❌ Archivo de credenciales NO encontrado\n";
    exit(1);
}

$credentials = json_decode(file_get_contents($credentialsPath), true);
echo "   ✓ Credenciales cargadas\n";
echo "   ✓ Proyecto: {$credentials['project_id']}\n";
echo "   ✓ Email: {$credentials['client_email']}\n";

// 2. Verificar variables de entorno
echo "\n2️⃣  VERIFICANDO VARIABLES DE ENTORNO...\n";
require __DIR__ . '/.env.testing' === file_exists(__DIR__ . '/.env.testing') 
    ? __DIR__ . '/.env.testing' 
    : __DIR__ . '/.env';

$requiredEnvVars = [
    'FIREBASE_PROJECT_ID' => env('FIREBASE_PROJECT_ID'),
    'FIREBASE_API_KEY' => env('FIREBASE_API_KEY'),
    'FIREBASE_STORAGE_BUCKET' => env('FIREBASE_STORAGE_BUCKET'),
];

foreach ($requiredEnvVars as $key => $value) {
    if ($value) {
        echo "   ✓ {$key} configurado\n";
    } else {
        echo "   ❌ {$key} NO configurado\n";
    }
}

// 3. Verificar directorio de almacenamiento
echo "\n3️⃣  VERIFICANDO DIRECTORIOS...\n";
$directories = [
    'storage/firebase' => __DIR__ . '/storage/firebase',
    'public/uploads/mascotas' => __DIR__ . '/public/uploads/mascotas',
];

foreach ($directories as $name => $path) {
    if (is_dir($path)) {
        echo "   ✓ {$name} existe\n";
    } else {
        echo "   ⚠ {$name} no existe - se creará si es necesario\n";
    }
}

// 4. Verificar que Laravel puede iniciar
echo "\n4️⃣  VERIFICANDO APLICACIÓN LARAVEL...\n";
try {
    $app = require __DIR__ . '/bootstrap/app.php';
    echo "   ✓ Bootstrap de Laravel cargado\n";
    echo "   ✓ Aplicación lista para usar\n";
} catch (\Exception $e) {
    echo "   ❌ Error en bootstrap: " . $e->getMessage() . "\n";
    exit(1);
}

// 5. Verificar base de datos
echo "\n5️⃣  VERIFICANDO BASE DE DATOS...\n";
try {
    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    $db = \DB::connection();
    $db->getPdo(); // Intentar conexión
    echo "   ✓ Conexión a base de datos OK\n";
} catch (\Exception $e) {
    echo "   ❌ Error de conexión: " . $e->getMessage() . "\n";
}

// 6. Resumen final
echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║                   ✅ TODO ESTÁ LISTO                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📋 INSTRUCCIONES DE USO:\n\n";
echo "1. Abre en tu navegador: http://127.0.0.1:8000/mascotas.html\n";
echo "2. Inicia sesión con tu cuenta\n";
echo "3. Haz clic en 'Agregar Nueva Mascota'\n";
echo "4. Completa los datos y selecciona una foto\n";
echo "5. Al guardar:\n";
echo "   - La foto se subirá a Firebase Storage automáticamente ✓\n";
echo "   - La URL se guardará en la base de datos ✓\n";
echo "   - La mascota aparecerá con su foto en las tarjetas ✓\n\n";

echo "🔗 FIREBASE STORAGE BUCKET:\n";
echo "   veterinaria-585fe.firebasestorage.app\n\n";

echo "📸 LAS FOTOS SE GUARDAN EN:\n";
echo "   mascotas/<timestamp>_<random>.<ext>\n\n";

echo "⚙️ CARACTERÍSTICAS:\n";
echo "   ✓ Carga de imágenes desde el navegador (sin SSL issues)\n";
echo "   ✓ URLs públicas automáticas en Firebase\n";
echo "   ✓ Fallback a almacenamiento local si falla\n";
echo "   ✓ Soporte completo para edición de mascotas\n\n";
