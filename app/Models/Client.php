<?php

namespace App\Models;

use App\Models\Concerns\HasWhatsapp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'contact', 'phone', 'email', 'trn', 'area', 'address', 'locale', 'note'])]
class Client extends Model
{
    use HasWhatsapp;

    protected $attributes = ['locale' => 'en'];

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function hasHistory(): bool
    {
        return $this->quotes()->exists() || $this->invoices()->exists() || $this->appointments()->exists();
    }
}
