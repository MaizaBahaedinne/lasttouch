<?php

namespace App\Support;

use App\Models\Setting;

/** Pages officielles de l'entreprise, gerees dans /admin : icones du pied de page et fiche Google. */
class Social
{
    /** Nom affiche et adresses acceptees : un lien ne peut pas mener vers un autre site. */
    public const NETWORKS = [
        'facebook' => ['Facebook', 'facebook\.com|fb\.com'],
        'instagram' => ['Instagram', 'instagram\.com'],
        'tiktok' => ['TikTok', 'tiktok\.com'],
        'youtube' => ['YouTube', 'youtube\.com|youtu\.be'],
        'linkedin' => ['LinkedIn', 'linkedin\.com'],
        'x' => ['X', 'x\.com|twitter\.com'],
        'google' => ['Google Maps', 'google\.[a-z]{2,3}(\.[a-z]{2})?|goo\.gl|g\.page|share\.google'],
    ];

    public static function pattern(string $network): string
    {
        return '~^https://([a-z0-9-]+\.)*('.self::NETWORKS[$network][1].')/\S+$~i';
    }

    /** @return array<string, string> reseau => adresse, seulement les liens remplis */
    public static function links(): array
    {
        $settings = Setting::all();
        $links = array_map(fn (string $network) => $settings["social_$network"], array_combine(array_keys(self::NETWORKS), array_keys(self::NETWORKS)));

        return array_filter($links, filled(...));
    }
}
