<?php

namespace App\Filament\Resources\Quotes;

use App\Enums\QuoteStatus;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Quotes\Pages\ManageQuotes;
use App\Filament\Support\Billing;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Quote;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.billing');
    }

    public static function getModelLabel(): string
    {
        return __('crm.quote');
    }

    public static function getPluralModelLabel(): string
    {
        return __('crm.quotes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Hidden::make('lead_id'),
            Billing::clientSelect()->required()->createOptionForm(fn (Schema $schema) => ClientResource::form($schema)),
            TextInput::make('title')->label(__('crm.subject'))->required()->maxLength(200),
            DatePicker::make('issued_on')->label(__('crm.date'))->required()->default(fn () => today()),
            DatePicker::make('valid_until')->label(__('crm.valid_until'))->required()->afterOrEqual('issued_on')
                ->default(fn () => today()->addDays((int) Setting::get('quote_days'))),
            ...Billing::fields(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $sent = fn (Quote $record) => $record->status === QuoteStatus::Draft && $record->update(['status' => QuoteStatus::Sent]);
        $open = fn (Quote $record) => $record->isEditable();

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('number')->label(__('crm.number'))->searchable()->sortable(),
                TextColumn::make('client.name')->label(ucfirst(__('crm.client')))->searchable()->description(fn (Quote $record) => $record->title),
                TextColumn::make('valid_until')->label(__('crm.valid_until'))->date('d/m/Y')->sortable()
                    ->color(fn (Quote $record) => $record->isEditable() && $record->valid_until->lt(today()) ? 'danger' : null),
                TextColumn::make('total')->label(__('crm.total'))->money('AED')->sortable(),
                TextColumn::make('status')->label(__('admin.status'))->badge(),
            ])
            ->filters([SelectFilter::make('status')->label(__('admin.status'))->options(QuoteStatus::class)])
            ->recordActions([
                Billing::pdf(),
                Action::make('invoice')->label(__('crm.make_invoice'))->icon(Heroicon::OutlinedBanknotes)->color('success')
                    ->visible(fn (Quote $record) => $record->status === QuoteStatus::Accepted && $record->leftToInvoice() > 0)
                    ->modalDescription(fn (Quote $record) => __('crm.left', ['amount' => 'AED '.number_format($record->leftToInvoice() / 100, 2)]))
                    ->schema([
                        Radio::make('kind')->hiddenLabel()->options(['balance' => __('crm.invoice_rest'), 'percent' => __('crm.invoice_percent')])
                            ->default('balance')->required()->live(),
                        TextInput::make('percent')->label('%')->numeric()->minValue(1)->maxValue(100)->default(50)
                            ->visible(fn (Get $get) => $get('kind') === 'percent')->required(),
                    ])
                    ->action(function (Quote $record, array $data) {
                        try {
                            $record->makeInvoice($data['kind'] === 'percent' ? (float) $data['percent'] : null);
                        } catch (ValidationException $e) {
                            Notification::make()->danger()->title($e->getMessage())->send();

                            return;
                        }
                        Notification::make()->success()->title(__('crm.invoice_created'))->send();

                        return redirect(InvoiceResource::getUrl());
                    }),
                ActionGroup::make([
                    Billing::whatsapp(),
                    Billing::email($sent),
                    Action::make('sent')->label(__('crm.mark_sent'))->icon(Heroicon::OutlinedPaperAirplane)
                        ->visible(fn (Quote $record) => $record->status === QuoteStatus::Draft)->action($sent),
                    Action::make('accept')->label(__('crm.mark_accepted'))->icon(Heroicon::OutlinedCheckCircle)->color('success')
                        ->visible($open)->requiresConfirmation()->modalDescription(__('crm.accept_hint'))->action(fn (Quote $record) => $record->accept()),
                    Action::make('decline')->label(__('crm.mark_declined'))->icon(Heroicon::OutlinedXCircle)->color('danger')
                        ->visible($open)->requiresConfirmation()->action(fn (Quote $record) => $record->update(['status' => QuoteStatus::Declined])),
                    EditAction::make()->modalWidth('5xl'),
                    DeleteAction::make(),
                ]),
            ]);
    }

    /** Lien qui ouvre directement un nouveau devis pour ce client. */
    public static function createUrl(Client $client, ?Lead $lead = null): string
    {
        return self::getUrl('index', ['action' => 'create', 'actionArguments' => array_filter(['client' => $client->id, 'lead' => $lead?->id])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageQuotes::route('/')];
    }
}
