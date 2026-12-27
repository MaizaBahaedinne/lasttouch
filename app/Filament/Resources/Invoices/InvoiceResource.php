<?php

namespace App\Filament\Resources\Invoices;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Invoices\Pages\ManageInvoices;
use App\Filament\Support\Billing;
use App\Models\Invoice;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.billing');
    }

    public static function getModelLabel(): string
    {
        return __('crm.invoice');
    }

    public static function getPluralModelLabel(): string
    {
        return __('crm.invoices');
    }

    public static function getNavigationBadge(): ?string
    {
        return Invoice::overdue()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Billing::clientSelect()->required()->createOptionForm(fn (Schema $schema) => ClientResource::form($schema)),
            TextInput::make('title')->label(__('crm.subject'))->required()->maxLength(200),
            DatePicker::make('due_on')->label(__('crm.due_on'))->helperText(__('crm.due_hint')),
            ...Billing::fields(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $unpaid = fn (Invoice $record) => in_array($record->status, [InvoiceStatus::Issued, InvoiceStatus::Partial], true);

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('number')->label(__('crm.number'))->searchable()->sortable()->placeholder(__('crm.no_number')),
                TextColumn::make('client.name')->label(ucfirst(__('crm.client')))->searchable()->description(fn (Invoice $record) => $record->title),
                TextColumn::make('due_on')->label(__('crm.due_on'))->date('d/m/Y')->sortable()
                    ->color(fn (Invoice $record) => $record->isOverdue() ? 'danger' : null)
                    ->description(fn (Invoice $record) => $record->isOverdue() ? __('crm.overdue') : null),
                TextColumn::make('total')->label(__('crm.total'))->money('AED')->sortable(),
                TextColumn::make('paid')->label(__('crm.paid'))->money('AED'),
                TextColumn::make('status')->label(__('admin.status'))->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.status'))->options(InvoiceStatus::class),
                Filter::make('overdue')->label(__('crm.overdue'))->query(fn (Builder $query) => $query->overdue()),
            ])
            ->recordActions([
                Action::make('issue')->label(__('crm.issue'))->icon(Heroicon::OutlinedCheckBadge)->color('success')
                    ->visible(fn (Invoice $record) => $record->isEditable())
                    ->requiresConfirmation()->modalDescription(__('crm.issue_hint'))
                    ->action(function (Invoice $record) {
                        try {
                            $record->issue();
                            Notification::make()->success()->title(__('crm.issued', ['number' => $record->number]))->send();
                        } catch (ValidationException $e) {
                            Notification::make()->danger()->title($e->getMessage())->send();
                        }
                    }),
                Action::make('pay')->label(__('crm.add_payment'))->icon(Heroicon::OutlinedPlusCircle)->color('success')
                    ->visible($unpaid)
                    ->schema([
                        TextInput::make('amount')->label(__('crm.amount'))->numeric()->required()->prefix('AED')->minValue(0.01)
                            ->maxValue(fn (Invoice $record) => $record->balance())->default(fn (Invoice $record) => $record->balance()),
                        DatePicker::make('paid_on')->label(__('crm.date'))->required()->default(fn () => today())->maxDate(fn () => today()),
                        Select::make('method')->label(__('crm.method'))->options(PaymentMethod::class)->default(PaymentMethod::Transfer)->required(),
                        TextInput::make('reference')->label(__('crm.reference'))->maxLength(200),
                    ])
                    ->action(function (Invoice $record, array $data) {
                        $record->addPayment($data);
                        Notification::make()->success()->title(__('crm.saved'))->send();
                    }),
                ActionGroup::make([
                    Billing::pdf(),
                    Billing::whatsapp(),
                    Billing::email(),
                    Action::make('cancel')->label(__('crm.cancel_invoice'))->icon(Heroicon::OutlinedNoSymbol)->color('danger')
                        ->visible(fn (Invoice $record) => auth()->user()->isAdmin() && $record->status === InvoiceStatus::Issued)
                        ->requiresConfirmation()->modalDescription(__('crm.cancel_hint'))->action(fn (Invoice $record) => $record->cancel()),
                    EditAction::make()->modalWidth('5xl'),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInvoices::route('/')];
    }
}
