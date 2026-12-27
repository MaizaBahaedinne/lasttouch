<?php

namespace App\Filament\Resources\Quotes\Pages;

use App\Filament\Resources\Quotes\QuoteResource;
use App\Filament\Support\Billing;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Schema;

class ManageQuotes extends ManageRecords
{
    protected static string $resource = QuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->modalWidth('5xl')
            ->mountUsing(function (Schema $schema, array $arguments) {
                $schema->fill();
                $schema->fillPartially(Billing::prefill($arguments), array_keys(Billing::prefill($arguments)));
            })];
    }
}
