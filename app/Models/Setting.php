<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/** Reglages modifies dans /admin (TRN, banque, delais, reseaux sociaux) et numerotation. */
class Setting
{
    public const DEFAULTS = ['trn' => null, 'bank' => null, 'terms' => null, 'quote_days' => 30, 'due_days' => 14,
        'social_facebook' => null, 'social_instagram' => null, 'social_tiktok' => null, 'social_youtube' => null,
        'social_linkedin' => null, 'social_x' => null, 'social_google' => null];

    public static function all(): array
    {
        return [...self::DEFAULTS, ...array_filter(DB::table('settings')->pluck('value', 'name')->all(), filled(...))];
    }

    public static function get(string $name): mixed
    {
        return self::all()[$name];
    }

    public static function put(array $values): void
    {
        foreach (array_intersect_key($values, self::DEFAULTS) as $name => $value) {
            DB::table('settings')->updateOrInsert(['name' => $name], ['value' => $value]);
        }
    }

    /** Sans numero fiscal (TRN), l'entreprise n'a pas le droit de facturer la TVA. */
    public static function vatRate(): float
    {
        return self::get('trn') ? (float) config('company.vat_rate') : 0;
    }

    /** Numero suivant, sans trou ni doublon meme si deux personnes valident en meme temps. */
    public static function nextNumber(string $series): string
    {
        return DB::transaction(function () use ($series) {
            $name = $series.'-'.now()->year;
            DB::table('counters')->insertOrIgnore(['name' => $name, 'value' => 0]);
            $value = DB::table('counters')->where('name', $name)->lockForUpdate()->value('value') + 1;
            DB::table('counters')->where('name', $name)->update(['value' => $value]);

            return sprintf('%s-%04d', $name, $value);
        });
    }
}
