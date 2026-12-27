<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Models\Concerns\HasWhatsapp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** Demande de devis. Les photos du client restent sur le disque prive. */
#[Fillable(['client_id', 'name', 'phone', 'service', 'area', 'message', 'photos', 'locale', 'status', 'note'])]
class Lead extends Model
{
    use HasWhatsapp;

    protected $attributes = ['status' => 'new', 'locale' => 'en'];

    protected function casts(): array
    {
        return ['photos' => 'array', 'status' => LeadStatus::class];
    }

    protected static function booted(): void
    {
        static::deleted(fn (Lead $lead) => Storage::disk('local')->delete($lead->photos ?? []));
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** Fiche client de cette demande : reprise si le numero est deja connu, sinon creee. */
    public function toClient(): Client
    {
        $client = $this->client ?? Client::all()->first(fn (Client $c) => filled($c->phone) && Client::phoneDigits($c->phone) === Client::phoneDigits($this->phone))
            ?? Client::create($this->only(['name', 'phone', 'area', 'locale']));
        $this->update(['client_id' => $client->id, 'status' => $this->status === LeadStatus::New ? LeadStatus::Contacted : $this->status]);

        return $client;
    }
}
