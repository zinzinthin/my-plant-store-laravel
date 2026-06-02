<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public function upload(
        UploadedFile $file,
        string $directory,
        ?string $oldPath = null
    ): string {

        $filename = Str::slug(
            pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
        );

        $extension = $file->getClientOriginalExtension();

        $imageName = time() . '_' . uniqid() . '_' . $filename . '.' . $extension;

        $path = $file->storeAs($directory, $imageName, 'public');

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }

    public function delete(string $path): void
    {
        Storage::disk('public')->delete($path);
    }
}