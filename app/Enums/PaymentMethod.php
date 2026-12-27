<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasColor, HasLabel
{
    case Transfer = 'transfer';
    case Cash = 'cash';
    case Card = 'card';
    case Cheque = 'cheque';

    public function getLabel(): string
    {
        return __('crm.payment_methods.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Transfer => 'info',
            self::Cash => 'success',
            self::Card => 'primary',
            self::Cheque => 'gray',
        };
    }
}
