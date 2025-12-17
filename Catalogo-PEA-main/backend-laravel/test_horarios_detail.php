<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\Cita;

// Simular los datos
$fecha = '2025-12-18';
$veterinario = 'Dr. García';

echo "Buscando citas para:\n";
echo "Fecha: $fecha\n";
echo "Veterinario: $veterinario\n\n";

$citas = Cita::where('fecha', $fecha)
    ->where('veterinario', $veterinario)
    ->get();

echo "Citas encontradas: " . count($citas) . "\n";

if (count($citas) > 0) {
    echo "\nHoras en BD (raw):\n";
    $horasRaw = $citas->pluck('hora')->toArray();
    foreach ($horasRaw as $hora) {
        echo "  $hora (tipo: " . gettype($hora) . ")\n";
    }
    
    echo "\nHoras formateadas (HH:MM):\n";
    $horasFormatted = $citas->pluck('hora')->map(function($hora) {
        return substr($hora, 0, 5);
    })->toArray();
    foreach ($horasFormatted as $hora) {
        echo "  $hora\n";
    }
    
    // Horarios disponibles
    $horarios = [
        '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'
    ];
    
    echo "\nHorarios disponibles (después de filtrar):\n";
    $disponibles = array_values(array_diff($horarios, $horasFormatted));
    foreach ($disponibles as $hora) {
        echo "  $hora\n";
    }
}
