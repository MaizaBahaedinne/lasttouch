<?php

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Filament\Resources\Quotes\QuoteResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class QuotesRelationManager extends RelationManager
{
    protected static string $relationship = 'quotes';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return str(__('crm.quotes'))->ucfirst();
    }

    public function form(Schema $schema): Schema
    {
        return QuoteResource::form($schema);
    }

    public function table(Table $table): Table
    {
        return QuoteResource::table($table);
    }
}
