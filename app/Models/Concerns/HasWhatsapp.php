<?php

namespace App\Models\Concerns;

trait HasWhatsapp
{
    /** Numero au format wa.me ; un numero local (05...) recoit l'indicatif des Emirats. */
    public function whatsappUrl(?string $text = null): string
    {
        $digits = self::phoneDigits($this->phone);

        return "https://wa.me/$digits".($text ? '?text='.rawurlencode($text) : '');
    }

    public static function phoneDigits(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return match (true) {
            str_starts_with($digits, '00') => substr($digits, 2),
            str_starts_with($digits, '0') => '971'.substr($digits, 1),
            default => $digits,
        };
    }
}
