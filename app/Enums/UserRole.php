<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasLabel
{
    case Admin = 'admin';
    case Office = 'office';
    case Technician = 'technician';

    public function getLabel(): string
    {
        return __('admin.roles.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'primary',
            self::Office => 'info',
            self::Technician => 'gray',
        };
    }
}
