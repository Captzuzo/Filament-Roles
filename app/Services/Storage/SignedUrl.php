<?php

namespace App\Services\Storage;

use Illuminate\Support\Facades\Storage;

class SignedUrl
{
    /**
     * Return a temporary URL for a stored file. Supports S3 and local disk.
     */
    public static function temporaryUrl(string $path, int $seconds = 3600, string $disk = null): string
    {
        $disk = $disk ?: config('filesystems.default', 'public');

        // S3-compatible
        if (preg_match('/s3|s3-/', $disk) || Storage::disk($disk)->getDriver()::class === \League\Flysystem\AwsS3V3\AwsS3V3Adapter::class) {
            return Storage::disk($disk)->temporaryUrl($path, now()->addSeconds($seconds));
        }

        // Local: create a signed route (developer should map to a controller if needed)
        // We'll return a plain asset URL in dev — production must use S3 or implement signed route.
        return asset('storage/' . ltrim($path, '/'));
    }
}
