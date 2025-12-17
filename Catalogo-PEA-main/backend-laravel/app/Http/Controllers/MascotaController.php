<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Services\FirebaseStorageService;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    private $firebaseStorage;

    public function __construct()
    {
        $this->firebaseStorage = new FirebaseStorageService();
    }

    // Obtener todas las mascotas del usuario autenticado
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json(['message' => 'No autenticado'], 401);
            }
            
            $mascotas = Mascota::where('user_id', $user->id)->get();
            \Log::info('Mascotas loaded for user ' . $user->id . ': ' . count($mascotas));
            
            return response()->json($mascotas);
        } catch (\Exception $e) {
            \Log::error('Error loading mascotas: ' . $e->getMessage());
            return response()->json(['message' => 'Error al cargar mascotas', 'error' => $e->getMessage()], 500);
        }
    }

    // Obtener una mascota específica
    public function show($id)
    {
        $mascota = Mascota::find($id);
        
        if (!$mascota) {
            return response()->json(['message' => 'Mascota no encontrada'], 404);
        }

        return response()->json($mascota);
    }

    // Crear nueva mascota
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'especie' => 'required|string|max:100',
            'raza' => 'required|string|max:100',
            'edad' => 'required|numeric|min:0',
            'peso' => 'nullable|numeric|min:0',
            'fotoUrl' => 'nullable|url', // URL de Firebase
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'notas' => 'nullable|string'
        ]);

        $fotoUrl = null;
        
        // Usar URL de Firebase si viene del frontend
        if ($request->has('fotoUrl') && $request->fotoUrl) {
            $fotoUrl = $request->fotoUrl;
            \Log::info('✓ Usando URL de Firebase: ' . $fotoUrl);
        }
        // Fallback: Subir la imagen si no viene URL de Firebase
        elseif ($request->hasFile('foto')) {
            $fotoUrl = $this->firebaseStorage->uploadFile($request->file('foto'), 'mascotas');
            if (!$fotoUrl) {
                return response()->json(['message' => 'Error al subir la foto', 'error' => 'Upload failed'], 400);
            }
        }

        $mascota = Mascota::create([
            'user_id' => $request->user()->id,
            'nombre' => $validated['nombre'],
            'especie' => $validated['especie'],
            'raza' => $validated['raza'],
            'edad' => $validated['edad'],
            'peso' => $validated['peso'] ?? null,
            'foto' => $fotoUrl,
            'notas' => $validated['notas'] ?? null
        ]);

        return response()->json(['message' => 'Mascota creada exitosamente', 'data' => $mascota], 201);
    }

    // Actualizar mascota
    public function update(Request $request, $id)
    {
        try {
            $mascota = Mascota::find($id);

            if (!$mascota) {
                return response()->json(['message' => 'Mascota no encontrada'], 404);
            }

            // Verificar que el usuario sea propietario
            if ($mascota->user_id != $request->user()->id) {
                return response()->json(['message' => 'No autorizado'], 403);
            }

            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:255',
                'especie' => 'sometimes|string|max:100',
                'raza' => 'sometimes|string|max:100',
                'edad' => 'sometimes|numeric|min:0',
                'peso' => 'nullable|numeric|min:0',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'notas' => 'nullable|string'
            ]);

            // Si hay nueva foto, subirla a Firebase
            if ($request->hasFile('foto')) {
                $fotoUrl = $this->firebaseStorage->uploadFile($request->file('foto'), 'mascotas');
                if ($fotoUrl) {
                    $validated['foto'] = $fotoUrl;
                }
            }

            $mascota->update($validated);
            \Log::info('Mascota updated: ' . $id . ' by user ' . $request->user()->id);

            return response()->json(['message' => 'Mascota actualizada', 'data' => $mascota]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error updating mascota: ' . json_encode($e->errors()));
            return response()->json(['message' => 'Error de validación', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error updating mascota: ' . $e->getMessage());
            return response()->json(['message' => 'Error al actualizar mascota', 'error' => $e->getMessage()], 500);
        }
    }

    // Eliminar mascota
    public function destroy(Request $request, $id)
    {
        try {
            $mascota = Mascota::find($id);

            if (!$mascota) {
                return response()->json(['message' => 'Mascota no encontrada'], 404);
            }

            // Verificar que el usuario sea propietario
            if ($mascota->user_id != $request->user()->id) {
                return response()->json(['message' => 'No autorizado'], 403);
            }

            // Eliminar foto local si existe
            if ($mascota->foto && strpos($mascota->foto, '/uploads/') !== false) {
                $fotoPath = public_path(str_replace('/', DIRECTORY_SEPARATOR, $mascota->foto));
                if (file_exists($fotoPath)) {
                    @unlink($fotoPath);
                }
            }

            $mascota->delete();
            \Log::info('Mascota deleted: ' . $id . ' by user ' . $request->user()->id);

            return response()->json(['message' => 'Mascota eliminada exitosamente']);
        } catch (\Exception $e) {
            \Log::error('Error deleting mascota: ' . $e->getMessage());
            return response()->json(['message' => 'Error al eliminar mascota', 'error' => $e->getMessage()], 500);
        }
    }
}
