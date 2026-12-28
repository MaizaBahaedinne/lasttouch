<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Convertit une photo en WebP : plus legere, et sans les donnees GPS du telephone. */
class SitePhoto
{
    private const MAX_SIDE = 1920;

    /** Largeurs preparees pour les telephones et tablettes, en plus de l'original. */
    private const WIDTHS = [480, 680, 1080];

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

        $path = 'projects/'.Str::ulid().'.webp';
        self::write($path, $image, 82);

        return $path;
    }

    /**
     * Cree les petites versions a cote de l'original.
     *
     * @return array{0: int, 1: int}|null largeur et hauteur de l'original
     */
    public static function variants(string $path): ?array
    {
        $contents = Storage::disk('public')->get($path);
        $image = $contents ? @imagecreatefromstring($contents) : false;
        if (! $image) {
            return null;
        }
        [$width, $height] = [imagesx($image), imagesy($image)];
        foreach (self::widths($width) as $small) {
            self::write(self::variant($path, $small), imagescale($image, $small, (int) round($height * $small / $width)), 62);
        }

        return [$width, $height];
    }

    public static function srcset(string $path, int $width): string
    {
        $sources = array_map(fn (int $small) => asset('storage/'.self::variant($path, $small))." {$small}w", self::widths($width));

        return implode(', ', [...$sources, asset("storage/$path")." {$width}w"]);
    }

    public static function delete(string $path): void
    {
        Storage::disk('public')->delete([$path, ...array_map(fn (int $width) => self::variant($path, $width), self::WIDTHS)]);
    }

    /** @return list<int> */
    private static function widths(int $width): array
    {
        return array_values(array_filter(self::WIDTHS, fn (int $small) => $small < $width));
    }

    private static function variant(string $path, int $width): string
    {
        return preg_replace('~\.\w+$~', "-$width.webp", $path);
    }

    private static function write(string $path, GdImage $image, int $quality): void
    {
        ob_start();
        imagewebp($image, null, $quality);
        Storage::disk('public')->put($path, ob_get_clean());
    }
}
