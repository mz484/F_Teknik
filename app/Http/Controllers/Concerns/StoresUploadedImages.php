<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait StoresUploadedImages
{
    /**
     * Simpan gambar pada disk yang ditentukan konfigurasi aplikasi.
     */
    protected function storeImage(?UploadedFile $image, string $directory, ?string $currentPath = null): ?string
    {
        if ($image === null) {
            return $currentPath;
        }

        $disk = config('filesystems.default');

        if ($currentPath) {
            Storage::disk($disk)->delete($currentPath);
        }

        return $image->store($directory, $disk);
    }

    protected function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
