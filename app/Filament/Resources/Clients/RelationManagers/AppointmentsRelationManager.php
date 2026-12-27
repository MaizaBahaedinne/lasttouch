<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Filament\Resources\Appointments\AppointmentResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return str(__('crm.appointments'))->ucfirst();
    }

    public function form(Schema $schema): Schema
    {
        return AppointmentResource::form($schema);
    }

    public function table(Table $table): Table
    {
        return AppointmentResource::table($table);
    }
}
