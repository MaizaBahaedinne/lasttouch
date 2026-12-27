<?php

namespace App\Filament\Resources\Payments;

use App\Enums\PaymentMethod;
use App\Filament\Resources\Payments\Pages\ManagePayments;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.billing');
    }

    public static function getModelLabel(): string
    {
        return __('crm.payment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('crm.payments');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('paid_on', 'desc')
            ->columns([
                TextColumn::make('paid_on')->label(__('crm.date'))->date('d/m/Y')->sortable(),
                TextColumn::make('invoice.number')->label(ucfirst(__('crm.invoice')))->searchable(),
                TextColumn::make('invoice.client.name')->label(ucfirst(__('crm.client')))->searchable(),
                TextColumn::make('method')->label(__('crm.method'))->badge(),
                TextColumn::make('reference')->label(__('crm.reference'))->searchable()->toggleable(),
                TextColumn::make('user.name')->label(__('crm.entered_by'))->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('amount')->label(__('crm.amount'))->money('AED')->sortable()->summarize(Sum::make()->money('AED')->label(__('crm.total'))),
            ])
            ->filters([SelectFilter::make('method')->label(__('crm.method'))->options(PaymentMethod::class)])
            ->recordActions([DeleteAction::make()->modalDescription(__('crm.delete_payment_hint'))]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePayments::route('/')];
    }
}
