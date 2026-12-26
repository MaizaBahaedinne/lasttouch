<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LeadStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Contacted = 'contacted';
    case Visit = 'visit';
    case Won = 'won';
    case Lost = 'lost';

    public function getLabel(): string
    {
        return __('admin.lead_statuses.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'danger',
            self::Contacted => 'warning',
            self::Visit => 'info',
            self::Won => 'success',
            self::Lost => 'gray',
        };
    }
}
