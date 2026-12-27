<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Models\Concerns\Billable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

/** Brouillon modifiable ; une fois validee, la facture a un numero et ne change plus. */
#[Fillable(['client_id', 'quote_id', 'title', 'due_on', 'items', 'discount', 'subtotal', 'vat', 'total', 'note'])]
class Invoice extends Model
{
    use Billable;

    protected $attributes = ['status' => 'draft', 'discount' => 0, 'paid' => 0, 'items' => '[]'];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class, 'items' => 'array', 'snapshot' => 'array', 'issued_on' => 'date', 'due_on' => 'date',
            'discount' => 'decimal:2', 'subtotal' => 'decimal:2', 'vat' => 'decimal:2', 'total' => 'decimal:2',
            'vat_rate' => 'decimal:2', 'paid' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Invoice $invoice) {
            if ($invoice->getOriginal('status') !== InvoiceStatus::Draft
                && array_diff(array_keys($invoice->getDirty()), ['status', 'paid', 'updated_at'])) {
                throw new LogicException('An issued invoice cannot be changed.');
            }
        });
        static::deleting(function (Invoice $invoice) {
            if ($invoice->status !== InvoiceStatus::Draft) {
                throw new LogicException('An issued invoice cannot be deleted.');
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeUnpaid(Builder $query): void
    {
        $query->whereIn('status', [InvoiceStatus::Issued, InvoiceStatus::Partial]);
    }

    public function scopeOverdue(Builder $query): void
    {
        $query->unpaid()->whereDate('due_on', '<', today());
    }

    public function isEditable(): bool
    {
        return $this->status === InvoiceStatus::Draft;
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, [InvoiceStatus::Issued, InvoiceStatus::Partial], true) && $this->due_on?->lt(today());
    }

    /** Anglais ou arabe seulement : ce sont les langues des factures aux Emirats. */
    public function locale(): string
    {
        return $this->client->locale === 'ar' ? 'ar' : 'en';
    }

    public function balance(): float
    {
        return (self::cents($this->total) - self::cents($this->paid)) / 100;
    }

    public function issue(): void
    {
        DB::transaction(function () {
            $this->setRawAttributes(self::whereKey($this->id)->lockForUpdate()->firstOrFail()->getAttributes(), true);
            if ($this->status !== InvoiceStatus::Draft) {
                return;
            }
            $this->save(); // recalcule avec le taux de TVA du jour
            if (self::cents($this->total) <= 0) {
                throw ValidationException::withMessages(['items' => __('crm.empty_invoice')]);
            }
            $settings = Setting::all();
            $this->forceFill([
                'number' => Setting::nextNumber('INV'),
                'status' => InvoiceStatus::Issued,
                'issued_on' => today(),
                'due_on' => $this->due_on?->gte(today()) ? $this->due_on : today()->addDays((int) $settings['due_days']),
                'vat_rate' => $this->vat_rate,
                // Copie figee : changer la fiche du client ou la banque ne modifie pas une ancienne facture.
                'snapshot' => [
                    'client' => $this->client->only(['name', 'contact', 'phone', 'email', 'trn', 'area', 'address']),
                    'trn' => $settings['trn'], 'bank' => $settings['bank'],
                ],
            ])->save();
        });
    }

    public function cancel(): void
    {
        if ($this->payments()->exists() || $this->status !== InvoiceStatus::Issued) {
            throw new LogicException('Only an unpaid issued invoice can be cancelled.');
        }
        $this->forceFill(['status' => InvoiceStatus::Cancelled])->save();
    }

    public function addPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $invoice = self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            if (! in_array($invoice->status, [InvoiceStatus::Issued, InvoiceStatus::Partial], true)
                || self::cents($data['amount']) <= 0 || self::cents($data['amount']) > self::cents($invoice->balance())) {
                throw ValidationException::withMessages(['amount' => __('crm.too_much')]);
            }

            return $invoice->payments()->create([...$data, 'user_id' => auth()->id()]);
        });
    }

    public function refreshPaid(): void
    {
        $paid = self::cents($this->payments()->sum('amount'));
        $this->forceFill([
            'paid' => $paid / 100,
            'status' => match (true) {
                $paid >= self::cents($this->total) => InvoiceStatus::Paid,
                $paid > 0 => InvoiceStatus::Partial,
                default => InvoiceStatus::Issued,
            },
        ])->save();
    }
}
