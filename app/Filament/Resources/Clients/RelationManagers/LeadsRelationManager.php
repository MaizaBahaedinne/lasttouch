<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Filament\Resources\Leads\LeadResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class LeadsRelationManager extends RelationManager
{
    protected static string $relationship = 'leads';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return str(__('admin.leads'))->ucfirst();
    }

    public function form(Schema $schema): Schema
    {
        return LeadResource::form($schema);
    }

    public function table(Table $table): Table
    {
        return LeadResource::table($table);
    }
}
