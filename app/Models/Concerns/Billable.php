<?php

namespace App\Models\Concerns;

use App\Models\Quote;
use App\Models\Setting;
use Illuminate\Support\Facades\URL;

/** Lignes, remise, TVA et totaux, communs aux devis et aux factures. Calculs en centimes (fils). */
trait Billable
{
    protected static function bootBillable(): void
    {
        static::saving(function (self $document) {
            if ($document->isEditable()) {
                $document->vat_rate = Setting::vatRate();
                $document->fill(self::totals($document->items ?? [], $document->discount, $document->vat_rate));
            }
        });
    }

    /** @return array{discount: float, subtotal: float, vat: float, total: float} */
    public static function totals(array $items, mixed $discount, mixed $rate): array
    {
        $subtotal = array_sum(array_map(self::lineCents(...), $items));
        $discount = min(max(0, self::cents($discount)), $subtotal);
        $vat = (int) round(($subtotal - $discount) * (float) $rate / 100);

        return [
            'subtotal' => $subtotal / 100, 'discount' => $discount / 100,
            'vat' => $vat / 100, 'total' => ($subtotal - $discount + $vat) / 100,
        ];
    }

    public static function lineCents(array $item): int
    {
        return (int) round((float) ($item['quantity'] ?? 0) * self::cents($item['price'] ?? 0));
    }

    public static function cents(mixed $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    /** Montant hors TVA, remise deduite, en centimes. */
    public function netCents(): int
    {
        return self::cents($this->subtotal) - self::cents($this->discount);
    }

    /** Lien prive vers le PDF : lisible sans compte, impossible a deviner, valable un temps limite. */
    public function pdfUrl(int $days = 1): string
    {
        return URL::temporarySignedRoute('document', now()->addDays($days), [
            'type' => $this instanceof Quote ? 'quote' : 'invoice', 'id' => $this->id,
        ]);
    }
}
