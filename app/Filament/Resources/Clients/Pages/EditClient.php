<?php

namespace App\Filament\Resources\Clients\Pages;

use App\Filament\Pages\Planning;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Quotes\QuoteResource;
use App\Models\Client;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

/** Fiche client : coordonnees, puis devis, factures, rendez-vous et demandes. */
class EditClient extends EditRecord
{
    protected static string $resource = ClientResource::class;

    public function getTitle(): string
    {
        return $this->getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('quote')->label(__('crm.new_quote'))->icon(Heroicon::OutlinedDocumentText)
                ->url(fn (Client $record) => QuoteResource::createUrl($record)),
            Action::make('appointment')->label(__('crm.new_appointment'))->icon(Heroicon::OutlinedCalendarDays)
                ->url(fn (Client $record) => Planning::createUrl($record)),
            Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)->color('gray')
                ->visible(fn (Client $record) => filled($record->phone))
                ->url(fn (Client $record) => $record->whatsappUrl(), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }
}
