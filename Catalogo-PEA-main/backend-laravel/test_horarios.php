<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\Cita;

// Mostrar todas las citas
echo "=== TODAS LAS CITAS EN LA BD ===\n";
$citas = Cita::all();
echo "Total de citas: " . count($citas) . "\n\n";

foreach ($citas as $cita) {
    echo "ID: {$cita->id} | Fecha: {$cita->fecha} | Hora: {$cita->hora} | Veterinario: {$cita->veterinario} | User: {$cita->user_id}\n";
}

// Agrupar por fecha y veterinario
echo "\n=== CITAS AGRUPADAS POR FECHA Y VETERINARIO ===\n";
$citasAgrupadas = Cita::all()->groupBy(function($cita) {
    return $cita->fecha . ' - ' . $cita->veterinario;
});

foreach ($citasAgrupadas as $grupo => $citasGrupo) {
    echo "\n$grupo:\n";
    foreach ($citasGrupo as $cita) {
        echo "  Hora: {$cita->hora} | Mascota: {$cita->mascota_id} | Motivo: {$cita->motivo}\n";
    }
}
