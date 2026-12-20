<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Handles secure image uploads and cleanup on the public disk.
 */
class UploadService
{
    private const DIRECTORY = 'uploads';

    /**
     * Store a validated image file under storage/app/public/uploads with a random filename.
     */
    public function storeImage(UploadedFile $file): string
    {
        $imageInfo = @getimagesize($file->getRealPath());
        if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
            throw new RuntimeException('The uploaded file is corrupt or not a valid image.');
        }

        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new RuntimeException('Only JPG, PNG, and WEBP image files are accepted.'),
        };

        $filename = Str::random(32) . '.' . $extension;
        $stored = Storage::disk('public')->putFileAs(self::DIRECTORY, $file, $filename);

        if (! $stored) {
            throw new RuntimeException('Failed to save the uploaded image.');
        }

        return $filename;
    }

    /**
     * Safely remove a previously uploaded file (never deletes demo sample images).
     */
    public function delete(?string $filename): void
    {
        if (! $filename || str_starts_with($filename, 'sample_')) {
            return;
        }

        Storage::disk('public')->delete(self::DIRECTORY . '/' . basename($filename));
    }
}
