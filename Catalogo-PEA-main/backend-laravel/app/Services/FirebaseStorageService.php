<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

/**
 * Servicio de almacenamiento de archivos
 * Las imágenes se suben a Firebase Storage desde el frontend
 * El backend recibe la URL de Firebase y la almacena en la base de datos
 */
class FirebaseStorageService
{
    /**
     * Subir archivo a almacenamiento local
     * Las imágenes se guardan en public/uploads/
     */
    public function uploadFile(UploadedFile $file, string $folder = 'mascotas'): ?string
    {
        try {
            // Generar nombre único
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Ruta del directorio
            $publicPath = public_path('uploads/' . $folder);

            // Crear directorio si no existe
            if (!is_dir($publicPath)) {
                mkdir($publicPath, 0755, true);
            }

            // Guardar archivo
            $file->move($publicPath, $fileName);

            // URL accesible - usar APP_URL del .env
            $baseUrl = env('APP_URL', 'http://127.0.0.1:8000');
            $publicUrl = $baseUrl . '/uploads/' . $folder . '/' . $fileName;

            \Log::info('✓ Foto guardada exitosamente: ' . $publicUrl);
            
            return $publicUrl;
        } catch (\Exception $e) {
            \Log::error('✗ Error al guardar foto: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Eliminar archivo
     */
    public function deleteFile($path): bool
    {
        try {
            if (!$path) {
                return false;
            }

            // Limpiar la URL
            $cleanPath = $path;
            $baseUrl = env('APP_URL', 'http://127.0.0.1:8000');
            
            if (strpos($path, 'http') === 0) {
                $cleanPath = str_replace($baseUrl . '/', '', $path);
            }

            $fullPath = public_path($cleanPath);
            
            if (file_exists($fullPath)) {
                unlink($fullPath);
                \Log::info('✓ Foto eliminada: ' . $cleanPath);
                return true;
            }
            
            \Log::warning('⚠ Archivo no encontrado: ' . $fullPath);
            return false;
        } catch (\Exception $e) {
            \Log::error('✗ Error al eliminar foto: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener configuración Firebase para el cliente
     */
    public static function getFirebaseConfig(): array
    {
        return [
            'apiKey' => env('FIREBASE_API_KEY', 'AIzaSyAeijTCxaMWXujDvzxPV9uQfPGBud1-Q'),
            'projectId' => env('FIREBASE_PROJECT_ID', 'veterinaria-585fe'),
            'storageBucket' => env('FIREBASE_STORAGE_BUCKET', 'veterinaria-585fe.firebasestorage.app'),
        ];
    }
}
