<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\Pages\ListClients;
use App\Filament\Resources\Clients\RelationManagers\AppointmentsRelationManager;
use App\Filament\Resources\Clients\RelationManagers\InvoicesRelationManager;
use App\Filament\Resources\Clients\RelationManagers\LeadsRelationManager;
use App\Filament\Resources\Clients\RelationManagers\QuotesRelationManager;
use App\Models\Client;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.clients');
    }

    public static function getModelLabel(): string
    {
        return __('crm.client');
    }

    public static function getPluralModelLabel(): string
    {
        return __('crm.clients');
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'contact', 'phone', 'email'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label(__('crm.client_name'))->required()->maxLength(200),
            TextInput::make('contact')->label(__('crm.contact'))->maxLength(200),
            TextInput::make('phone')->label(__('admin.phone'))->tel()->maxLength(40),
            TextInput::make('email')->label(__('admin.email'))->email()->maxLength(200),
            TextInput::make('area')->label(__('admin.area'))->maxLength(200),
            Select::make('locale')->label(__('admin.client_language'))->options(config('company.locales'))->default('en')->required(),
            Textarea::make('address')->label(__('crm.address'))->rows(2)->maxLength(500),
            TextInput::make('trn')->label(__('crm.client_trn'))->regex('/^\d{15}$/')->helperText(__('crm.trn_hint')),
            Textarea::make('note')->label(__('admin.note'))->rows(2)->maxLength(3000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')->label(__('crm.client_name'))->searchable()->sortable()->description(fn (Client $record) => $record->contact),
                TextColumn::make('phone')->label(__('admin.phone'))->searchable()->copyable(),
                TextColumn::make('email')->label(__('admin.email'))->searchable()->toggleable(),
                TextColumn::make('area')->label(__('admin.area'))->searchable()->toggleable(),
                TextColumn::make('quotes_count')->label(__('crm.quotes'))->counts('quotes'),
                TextColumn::make('invoices_count')->label(__('crm.invoices'))->counts('invoices'),
            ])
            ->recordActions([
                Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->visible(fn (Client $record) => filled($record->phone))
                    ->url(fn (Client $record) => $record->whatsappUrl(), shouldOpenInNewTab: true),
                EditAction::make()->label(__('crm.open')),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [QuotesRelationManager::class, InvoicesRelationManager::class, AppointmentsRelationManager::class, LeadsRelationManager::class];
    }

    public static function getPages(): array
    {
        return ['index' => ListClients::route('/'), 'edit' => EditClient::route('/{record}')];
    }
}
