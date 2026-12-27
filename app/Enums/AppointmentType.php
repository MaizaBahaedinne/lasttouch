<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AppointmentType: string implements HasColor, HasLabel
{
    case Visit = 'visit';
    case Work = 'work';
    case Maintenance = 'maintenance';
    case Other = 'other';

    public function getLabel(): string
    {
        return __('crm.appointment_types.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Visit => 'info',
            self::Work => 'primary',
            self::Maintenance => 'success',
            self::Other => 'gray',
        };
    }
}
