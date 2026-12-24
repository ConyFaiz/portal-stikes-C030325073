<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesMedia
{
    private function uploadImage(?UploadedFile $file, string $folder): ?string
    {
        if (! $file) {
            return null;
        }

        return Storage::disk(config('filesystems.media'))->putFile($folder, $file) ?: null;
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk(config('filesystems.media'))->delete($path);
        }
    }
}
