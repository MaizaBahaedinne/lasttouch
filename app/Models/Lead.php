<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Demande de devis. Les photos du client restent sur le disque prive. */
#[Fillable(['name', 'phone', 'service', 'area', 'message', 'photos', 'locale', 'status', 'note'])]
class Lead extends Model
{
    protected $attributes = ['status' => 'new', 'locale' => 'en'];

    protected function casts(): array
    {
        return ['photos' => 'array', 'status' => LeadStatus::class];
    }

    protected static function booted(): void
    {
        static::deleted(fn (Lead $lead) => Storage::disk('local')->delete($lead->photos ?? []));
    }

    /** Numero au format wa.me ; un numero local (05...) recoit l'indicatif des Emirats. */
    public function whatsappUrl(): string
    {
        $digits = preg_replace('/\D/', '', $this->phone);

        $digits = match (true) {
            str_starts_with($digits, '00') => substr($digits, 2),
            str_starts_with($digits, '0') => '971'.substr($digits, 1),
            default => $digits,
        };

        return "https://wa.me/$digits";
    }
}
