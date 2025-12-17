<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Mascota;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    // Obtener citas del usuario autenticado
    public function index(Request $request)
    {
        try {
            $citas = Cita::where('user_id', $request->user()->id)
                ->with([
                    'mascota',
                    'veterinario' => function ($query) {
                        $query->select('id', 'nombre', 'email', 'telefono', 'especialidad');
                    },
                    'servicio' => function ($query) {
                        $query->select('id', 'nombre', 'descripcion', 'precio');
                    }
                ])
                ->select('*')
                ->orderBy('fecha', 'desc')
                ->get()
                ->map(function ($cita) {
                    // Incluir nombre del veterinario como propiedad adicional
                    if ($cita->veterinario && is_object($cita->veterinario)) {
                        $cita->veterinario_nombre = $cita->veterinario->nombre;
                    } else if ($cita->veterinario) {
                        $cita->veterinario_nombre = $cita->veterinario;
                    }
                    
                    // Incluir nombre del servicio
                    if ($cita->servicio && is_object($cita->servicio)) {
                        $cita->servicio_nombre = $cita->servicio->nombre;
                    } else if ($cita->servicio) {
                        $cita->servicio_nombre = $cita->servicio; // Por si es string
                    }
                    
                    // Incluir nombre de la mascota
                    if ($cita->mascota && is_object($cita->mascota)) {
                        $cita->mascota_nombre = $cita->mascota->nombre;
                    }
                    
                    return $cita;
                });

            return response()->json($citas);
        } catch (\Exception $e) {
            \Log::error('Error in CitaController index: ' . $e->getMessage());
            return response()->json(['message' => 'Error al cargar citas', 'error' => $e->getMessage()], 500);
        }
    }

    // Obtener una cita específica
    public function show($id)
    {
        try {
            $cita = Cita::with([
                'mascota',
                'veterinario' => function ($query) {
                    $query->select('id', 'nombre', 'email', 'telefono', 'especialidad');
                },
                'servicio' => function ($query) {
                    $query->select('id', 'nombre', 'descripcion', 'precio');
                }
            ])->find($id);

            if (!$cita) {
                return response()->json(['message' => 'Cita no encontrada'], 404);
            }

            // Agregar nombres adicionales
            if ($cita->veterinario && is_object($cita->veterinario)) {
                $cita->veterinario_nombre = $cita->veterinario->nombre;
            }
            if ($cita->servicio && is_object($cita->servicio)) {
                $cita->servicio_nombre = $cita->servicio->nombre;
            }
            if ($cita->mascota && is_object($cita->mascota)) {
                $cita->mascota_nombre = $cita->mascota->nombre;
            }

            return response()->json($cita);
        } catch (\Exception $e) {
            \Log::error('Error in CitaController show: ' . $e->getMessage());
            return response()->json(['message' => 'Error al cargar cita', 'error' => $e->getMessage()], 500);
        }
    }

    // Crear nueva cita
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'servicio' => 'required|string',
            'veterinario' => 'nullable|string',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string',
            'notas' => 'nullable|string'
        ]);

        // Verificar que la mascota pertenece al usuario
        $mascota = Mascota::find($validated['mascota_id']);
        if ($mascota->user_id != $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        // Obtener la especie de la mascota
        $especie = $mascota->especie;

        $cita = Cita::create([
            'user_id' => $request->user()->id,
            'mascota_id' => $validated['mascota_id'],
            'especie' => $especie,
            'servicio' => $validated['servicio'],
            'veterinario' => $validated['veterinario'],
            'fecha' => $validated['fecha'],
            'hora' => $validated['hora'],
            'motivo' => $validated['motivo'],
            'notas' => $validated['notas'],
            'status' => 'Próxima'
        ]);

        return response()->json([
            'message' => 'Cita agendada correctamente',
            'cita' => $cita
        ], 201);
    }

    // Actualizar cita
    public function update(Request $request, $id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        if ($cita->user_id != $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'fecha' => 'sometimes|date|after:today',
            'hora' => 'sometimes|date_format:H:i',
            'motivo' => 'sometimes|string',
            'notas' => 'nullable|string'
        ]);

        $cita->update($validated);

        return response()->json(['message' => 'Cita actualizada', 'data' => $cita]);
    }

    // Cancelar cita
    public function destroy(Request $request, $id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        if ($cita->user_id != $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $cita->delete();

        return response()->json(['message' => 'Cita cancelada']);
    }

    // Obtener horarios ocupados para una fecha y veterinario específicos
    public function horariosOcupados(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'veterinario' => 'nullable|string'
        ]);

        $query = Cita::where('fecha', $validated['fecha']);
        
        if ($validated['veterinario']) {
            $query->where('veterinario', $validated['veterinario']);
        }

        // Extraer las horas y convertirlas al formato HH:MM (ignorar segundos)
        $citasOcupadas = $query->pluck('hora')->map(function($hora) {
            return substr($hora, 0, 5); // Tomar solo HH:MM de HH:MM:SS
        })->toArray();

        return response()->json([
            'horariosOcupados' => $citasOcupadas,
            'horariosDisponibles' => $this->getHorariosDisponibles($citasOcupadas)
        ]);
    }

    // Generar lista de horarios disponibles
    private function getHorariosDisponibles($horariosOcupados)
    {
        $horarios = [
            '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
            '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'
        ];

        return array_values(array_diff($horarios, $horariosOcupados));
    }}