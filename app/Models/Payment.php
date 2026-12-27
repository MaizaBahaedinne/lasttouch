<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invoice_id', 'user_id', 'paid_on', 'amount', 'method', 'reference'])]
class Payment extends Model
{
    protected function casts(): array
    {
        return ['paid_on' => 'date', 'amount' => 'decimal:2', 'method' => PaymentMethod::class];
    }

    protected static function booted(): void
    {
        static::saved(fn (Payment $payment) => $payment->invoice()->first()->refreshPaid());
        static::deleted(fn (Payment $payment) => $payment->invoice()->first()->refreshPaid());
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
