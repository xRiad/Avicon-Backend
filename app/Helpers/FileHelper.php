<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class FileHelper
{
    /**
     * Təhlükəsiz fayl silmə
     */
    public static function safeDelete($filePath, $disk = 'public')
    {
        if (!empty($filePath) && is_string($filePath)) {
            try {
                if (Storage::disk($disk)->exists($filePath)) {
                    Storage::disk($disk)->delete($filePath);
                }
            } catch (\Exception $e) {
                // Log xətanı amma proqramı dayandırma
                \Log::error('File deletion error: ' . $e->getMessage(), [
                    'file_path' => $filePath,
                    'disk' => $disk
                ]);
            }
        }
    }

    /**
     * Çoxlu faylları təhlükəsiz silmə
     */
    public static function safeDeleteMultiple($filePaths, $disk = 'public')
    {
        if (is_array($filePaths)) {
            foreach ($filePaths as $filePath) {
                self::safeDelete($filePath, $disk);
            }
        }
    }
}
