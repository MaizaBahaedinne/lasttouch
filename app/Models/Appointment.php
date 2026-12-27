<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Support\Calendar;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Rendez-vous ou intervention, copie dans l'agenda de la boite mail apres chaque changement. */
#[Fillable(['client_id', 'user_id', 'title', 'type', 'status', 'starts_at', 'ends_at', 'address', 'note'])]
class Appointment extends Model
{
    protected $attributes = ['type' => 'visit', 'status' => 'planned'];

    protected function casts(): array
    {
        return [
            'type' => AppointmentType::class, 'status' => AppointmentStatus::class,
            'starts_at' => 'datetime', 'ends_at' => 'datetime', 'synced_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (Appointment $appointment) => $appointment->uid ??= (string) Str::uuid());
        // Apres l'envoi de la page : un agenda lent ou en panne ne bloque personne.
        static::saved(fn (Appointment $appointment) => defer(fn () => app(Calendar::class)->sync($appointment))->always());
        static::deleted(fn (Appointment $appointment) => defer(fn () => rescue(fn () => app(Calendar::class)->delete($appointment->uid)))->always());
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Un technicien ne voit que ses propres rendez-vous. */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->when(! $user->managesOffice(), fn (Builder $q) => $q->where('user_id', $user->id));
    }

    /** Autre rendez-vous prevu de la meme personne a la meme heure. */
    public function conflict(): ?self
    {
        if (! $this->user_id || $this->status !== AppointmentStatus::Planned) {
            return null;
        }

        return self::where('user_id', $this->user_id)->whereKeyNot($this->id)->where('status', AppointmentStatus::Planned)
            ->where('starts_at', '<', $this->ends_at)->where('ends_at', '>', $this->starts_at)->first();
    }

    public function mapUrl(): ?string
    {
        return $this->address ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->address) : null;
    }
}
