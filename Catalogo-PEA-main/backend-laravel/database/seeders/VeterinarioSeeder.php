<?php

namespace Database\Seeders;

use App\Models\Veterinario;
use Illuminate\Database\Seeder;

class VeterinarioSeeder extends Seeder
{
    public function run(): void
    {
        Veterinario::create([
            'nombre' => 'Dr. Juan García',
            'email' => 'juan.garcia@petcare.com',
            'telefono' => '+593 99 000 0001',
            'especialidad' => 'Medicina General',
            'horario' => 'Lun-Vie 08:00-17:00',
            'foto' => null
        ]);

        Veterinario::create([
            'nombre' => 'Dra. María López',
            'email' => 'maria.lopez@petcare.com',
            'telefono' => '+593 99 000 0002',
            'especialidad' => 'Cirugía Veterinaria',
            'horario' => 'Lun-Sab 09:00-18:00',
            'foto' => null
        ]);

        Veterinario::create([
            'nombre' => 'Dr. Carlos Rodríguez',
            'email' => 'carlos.rodriguez@petcare.com',
            'telefono' => '+593 99 000 0003',
            'especialidad' => 'Medicina Interna',
            'horario' => 'Lun-Vie 08:30-17:30',
            'foto' => null
        ]);

        Veterinario::create([
            'nombre' => 'Dra. Ana Martínez',
            'email' => 'ana.martinez@petcare.com',
            'telefono' => '+593 99 000 0004',
            'especialidad' => 'Odontología Veterinaria',
            'horario' => 'Lun-Dom 10:00-19:00',
            'foto' => null
        ]);
    }
}
