<?php

namespace App\Filament\Support;

use App\Mail\DocumentMail;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Throwable;

/** Champs et boutons communs aux devis et aux factures. */
class Billing
{
    public static function clientSelect(): Select
    {
        return Select::make('client_id')->label(ucfirst(__('crm.client')))->relationship('client', 'name')
            ->searchable(['name', 'phone', 'contact'])->preload();
    }

    public static function fields(): array
    {
        return [
            Repeater::make('items')->label(__('crm.items'))->columnSpanFull()->minItems(1)->defaultItems(1)->reorderable()
                ->addActionLabel(__('crm.add_item'))
                ->table([
                    TableColumn::make(__('crm.description')),
                    TableColumn::make(__('crm.quantity'))->width('110px'),
                    TableColumn::make(__('crm.price'))->width('150px'),
                ])
                ->schema([
                    Textarea::make('description')->required()->maxLength(500)->rows(1)->autosize(),
                    TextInput::make('quantity')->numeric()->required()->minValue(0.01)->maxValue(100000)->default(1)->live(onBlur: true),
                    TextInput::make('price')->numeric()->required()->minValue(0)->maxValue(9999999)->live(onBlur: true),
                ]),
            TextInput::make('discount')->label(__('crm.discount'))->numeric()->minValue(0)->default(0)->prefix('AED')->live(onBlur: true)
                ->dehydrateStateUsing(fn ($state) => $state ?: 0),
            TextEntry::make('totals')->label(__('crm.total'))->state(function (Get $get) {
                $rate = Setting::vatRate();
                $t = Quote::totals($get('items') ?? [], $get('discount'), $rate);
                $money = fn (float $v) => 'AED '.number_format($v, 2);

                return new HtmlString(e(__('crm.subtotal').': '.$money($t['subtotal'] - $t['discount'])).'<br>'
                    .e($rate ? __('crm.vat')." $rate %: ".$money($t['vat']) : __('crm.no_vat')).'<br><strong>'.e(__('crm.total').': '.$money($t['total'])).'</strong>');
            }),
            Textarea::make('note')->label(__('crm.document_note'))->rows(2)->maxLength(2000)->columnSpanFull(),
        ];
    }

    public static function pdf(): Action
    {
        return Action::make('pdf')->label('PDF')->icon(Heroicon::OutlinedDocumentArrowDown)
            ->url(fn (Quote|Invoice $record) => $record->pdfUrl(), shouldOpenInNewTab: true);
    }

    /** Ouvre WhatsApp avec un message pret et un lien vers le PDF, valable 60 jours. */
    public static function whatsapp(): Action
    {
        return Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)
            ->visible(fn (Quote|Invoice $record) => filled($record->number) && filled($record->client->phone))
            ->url(fn (Quote|Invoice $record) => $record->client->whatsappUrl(__('document.mail.'.self::kind($record).'_text', [
                'name' => $record->client->contact ?: $record->client->name, 'number' => $record->number,
                'total' => 'AED '.number_format((float) $record->total, 2),
            ], $record->client->locale)."\n".$record->pdfUrl(60)), shouldOpenInNewTab: true);
    }

    public static function email(?callable $after = null): Action
    {
        return Action::make('email')->label(__('crm.send_email'))->icon(Heroicon::OutlinedEnvelope)
            ->visible(fn (Quote|Invoice $record) => filled($record->number))
            ->schema([TextInput::make('email')->label(__('admin.email'))->email()->required()->default(fn (Quote|Invoice $record) => $record->client->email)])
            ->modalSubmitActionLabel(__('crm.send'))
            ->action(function (Quote|Invoice $record, array $data) use ($after) {
                if (config('mail.default') === 'log') {
                    Notification::make()->danger()->title(__('crm.mail_off'))->persistent()->send();

                    return;
                }
                try {
                    Mail::to($data['email'])->send(new DocumentMail($record));
                } catch (Throwable $e) {
                    report($e);
                    Notification::make()->danger()->title(__('crm.mail_failed'))->persistent()->send();

                    return;
                }
                $after && $after($record);
                Notification::make()->success()->title(__('crm.mail_sent', ['email' => $data['email']]))->send();
            });
    }

    private static function kind(Quote|Invoice $record): string
    {
        return $record instanceof Quote ? 'quote' : 'invoice';
    }

    /** @return array<string, mixed> valeurs de depart quand on arrive depuis une fiche client */
    public static function prefill(array $arguments): array
    {
        $client = isset($arguments['client']) ? Client::find($arguments['client']) : null;

        return $client ? ['client_id' => $client->id, 'lead_id' => $arguments['lead'] ?? null] : [];
    }
}
