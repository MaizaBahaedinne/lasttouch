<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageInvoices extends ManageRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('settings')->label(__('crm.settings'))->icon(Heroicon::OutlinedCog6Tooth)->color('gray')
                ->visible(fn () => auth()->user()->isAdmin())
                ->fillForm(fn () => Setting::all())
                ->schema([
                    TextInput::make('trn')->label(__('crm.our_trn'))->regex('/^\d{15}$/')->helperText(__('crm.our_trn_hint')),
                    Textarea::make('bank')->label(__('crm.bank'))->rows(4)->maxLength(600)->helperText(__('crm.bank_hint')),
                    Textarea::make('terms')->label(__('crm.terms'))->rows(3)->maxLength(1500),
                    TextInput::make('quote_days')->label(__('crm.quote_days'))->integer()->required()->minValue(1)->maxValue(365),
                    TextInput::make('due_days')->label(__('crm.due_days'))->integer()->required()->minValue(0)->maxValue(365),
                ])
                ->action(function (array $data) {
                    Setting::put($data);
                    Notification::make()->success()->title(__('crm.saved'))->send();
                }),
            CreateAction::make()->modalWidth('5xl'),
        ];
    }
}
