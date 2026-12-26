<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Convertit une photo en WebP : plus legere, et sans les donnees GPS du telephone. */
class SitePhoto
{
    private const MAX_SIDE = 1920;

    public static function store(string $contents): string
    {
        $image = @imagecreatefromstring($contents) ?: throw new \InvalidArgumentException('Unreadable image');
        imagepalettetotruecolor($image);

        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($contents)) ?: [];
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        $image = $angle ? imagerotate($image, $angle, 0) : $image;

        $ratio = self::MAX_SIDE / max(imagesx($image), imagesy($image));
        if ($ratio < 1) {
            $image = imagescale($image, (int) round(imagesx($image) * $ratio), (int) round(imagesy($image) * $ratio));
        }

        ob_start();
        imagewebp($image, null, 82);
        $path = 'projects/'.Str::ulid().'.webp';
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }
}
