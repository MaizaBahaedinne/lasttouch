<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\QuoteStatus;
use App\Models\Concerns\Billable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable(['client_id', 'lead_id', 'title', 'status', 'issued_on', 'valid_until', 'items', 'discount', 'subtotal', 'vat', 'total', 'note'])]
class Quote extends Model
{
    use Billable;

    protected $attributes = ['status' => 'draft', 'discount' => 0, 'items' => '[]'];

    protected function casts(): array
    {
        return [
            'status' => QuoteStatus::class, 'items' => 'array', 'issued_on' => 'date', 'valid_until' => 'date',
            'discount' => 'decimal:2', 'subtotal' => 'decimal:2', 'vat' => 'decimal:2', 'total' => 'decimal:2', 'vat_rate' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Quote $quote) {
            $quote->number = Setting::nextNumber('QUO');
            $quote->issued_on ??= today();
            $quote->valid_until ??= today()->addDays((int) Setting::get('quote_days'));
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /** Un devis accepte ou refuse ne change plus : ses montants restent ceux vus par le client. */
    public function isEditable(): bool
    {
        return in_array($this->getOriginal('status') ?? QuoteStatus::Draft, [QuoteStatus::Draft, QuoteStatus::Sent], true)
            && in_array($this->status, [QuoteStatus::Draft, QuoteStatus::Sent], true);
    }

    public function locale(): string
    {
        return $this->client->locale;
    }

    public function accept(): void
    {
        $this->update(['status' => QuoteStatus::Accepted]);
        $this->lead?->update(['status' => LeadStatus::Won]);
    }

    /** Reste a facturer hors TVA, en centimes (les factures annulees ne comptent pas). */
    public function leftToInvoice(): int
    {
        return $this->netCents() - $this->invoices()->where('status', '!=', InvoiceStatus::Cancelled)->get()->sum->netCents();
    }

    /** Cree un brouillon : un pourcentage du devis (acompte), ou tout ce qui reste. */
    public function makeInvoice(?float $percent = null): Invoice
    {
        return DB::transaction(function () use ($percent) {
            self::whereKey($this->id)->lockForUpdate()->first();
            $left = $this->leftToInvoice();
            $amount = $percent === null ? $left : (int) round($this->netCents() * $percent / 100);
            if ($amount <= 0 || $amount > $left) {
                throw ValidationException::withMessages(['percent' => __('crm.too_much')]);
            }

            $whole = $percent === null && $left === $this->netCents();
            $line = fn (string $key) => __("document.$key", ['percent' => (float) $percent, 'number' => $this->number, 'title' => $this->title], $this->client->locale === 'ar' ? 'ar' : 'en');

            return $this->invoices()->create([
                'client_id' => $this->client_id,
                'title' => $this->title,
                'items' => $whole ? $this->items
                    : [['description' => $line($percent === null ? 'balance_line' : 'deposit_line'), 'quantity' => 1, 'price' => $amount / 100]],
                'discount' => $whole ? $this->discount : 0,
            ]);
        });
    }
}
