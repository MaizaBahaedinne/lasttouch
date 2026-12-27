<?php

namespace App\Filament\Resources\Leads;

use App\Enums\LeadStatus;
use App\Filament\Pages\Planning;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Leads\Pages\ManageLeads;
use App\Filament\Resources\Quotes\QuoteResource;
use App\Models\Lead;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.clients');
    }

    public static function getModelLabel(): string
    {
        return __('admin.lead');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.leads');
    }

    public static function getNavigationBadge(): ?string
    {
        return Lead::where('status', LeadStatus::New)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label(__('admin.name'))->required()->maxLength(120),
            TextInput::make('phone')->label(__('admin.phone'))->tel()->required()->maxLength(40),
            Select::make('service')->label(__('admin.service'))->options(self::services()),
            TextInput::make('area')->label(__('admin.area'))->maxLength(120),
            Textarea::make('message')->label(__('admin.message'))->rows(4)->maxLength(3000)->columnSpanFull(),
            FileUpload::make('photos')->label(__('admin.photos'))->image()->multiple()->maxFiles(5)->maxSize(8192)
                ->disk('local')->directory('leads')->visibility('private')->openable()
                ->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1600')
                ->automaticallyResizeImagesToHeight('1600')->automaticallyUpscaleImagesWhenResizing(false)
                ->columnSpanFull(),
            Select::make('status')->label(__('admin.status'))->options(LeadStatus::class)
                ->default(LeadStatus::New)->required(),
            Select::make('locale')->label(__('admin.client_language'))->options(config('company.locales'))
                ->default('en')->required(),
            Textarea::make('note')->label(__('admin.note'))->rows(3)->maxLength(3000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('created_at')->label(__('admin.received'))->since()->sortable(),
                TextColumn::make('name')->label(__('admin.name'))->searchable(),
                TextColumn::make('phone')->label(__('admin.phone'))->searchable()->copyable(),
                TextColumn::make('service')->label(__('admin.service'))
                    ->formatStateUsing(fn (string $state): string => __("site.services.$state")),
                TextColumn::make('area')->label(__('admin.area'))->toggleable(),
                TextColumn::make('status')->label(__('admin.status'))->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.status'))->options(LeadStatus::class),
                SelectFilter::make('service')->label(__('admin.service'))->options(self::services()),
            ])
            ->recordActions([
                Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->url(fn (Lead $record): string => $record->whatsappUrl(), shouldOpenInNewTab: true),
                ActionGroup::make([
                    Action::make('client')->label(__('crm.open_client'))->icon(Heroicon::OutlinedUser)
                        ->action(fn (Lead $record) => redirect(ClientResource::getUrl('edit', ['record' => $record->toClient()]))),
                    Action::make('quote')->label(__('crm.new_quote'))->icon(Heroicon::OutlinedDocumentText)
                        ->action(fn (Lead $record) => redirect(QuoteResource::createUrl($record->toClient(), $record))),
                    Action::make('appointment')->label(__('crm.new_appointment'))->icon(Heroicon::OutlinedCalendarDays)
                        ->action(function (Lead $record) {
                            $client = $record->toClient();
                            $record->update(['status' => LeadStatus::Visit]);

                            return redirect(Planning::createUrl($client));
                        }),
                ])->label(__('crm.next_step'))->icon(Heroicon::OutlinedArrowRightCircle)->button()->size('sm'),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    /** @return array<string, string> */
    public static function services(): array
    {
        return collect(config('company.services'))->mapWithKeys(fn ($s) => [$s => __("site.services.$s")])->all();
    }

    public static function getPages(): array
    {
        return ['index' => ManageLeads::route('/')];
    }
}
