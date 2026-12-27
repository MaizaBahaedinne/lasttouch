<?php

namespace App\Filament\Resources\Appointments;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Filament\Resources\Appointments\Pages\ManageAppointments;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Support\Billing;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\User;
use App\Support\Calendar;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.planning');
    }

    public static function getModelLabel(): string
    {
        return __('crm.appointment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('crm.appointments');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Billing::clientSelect()->createOptionForm(fn (Schema $schema) => ClientResource::form($schema))->live()
                ->afterStateUpdated(fn (Set $set, Get $get, $state) => $get('address') || $set('address', self::address(Client::find($state)))),
            TextInput::make('title')->label(__('crm.subject'))->required()->maxLength(200),
            Select::make('type')->label(__('crm.type'))->options(AppointmentType::class)->default(AppointmentType::Visit)->required(),
            Select::make('user_id')->label(__('crm.assigned'))->options(fn () => User::where('is_active', true)->orderBy('name')->pluck('name', 'id')),
            DateTimePicker::make('starts_at')->label(__('crm.starts_at'))->seconds(false)->minutesStep(15)->required()->live()
                ->default(fn () => now()->addHour()->startOfHour())
                ->afterStateUpdated(fn (Set $set, $state) => $state && $set('ends_at', Carbon::parse($state)->addHour()->format('Y-m-d H:i:s'))),
            DateTimePicker::make('ends_at')->label(__('crm.ends_at'))->seconds(false)->minutesStep(15)->required()->after('starts_at')
                ->default(fn () => now()->addHours(2)->startOfHour()),
            TextInput::make('address')->label(__('crm.address'))->maxLength(500),
            Select::make('status')->label(__('admin.status'))->options(AppointmentStatus::class)->default(AppointmentStatus::Planned)->required(),
            Textarea::make('note')->label(__('admin.note'))->rows(3)->maxLength(3000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('starts_at')->label(__('crm.starts_at'))->dateTime('D d/m/Y H:i')->sortable(),
                TextColumn::make('title')->label(__('crm.subject'))->searchable()->description(fn (Appointment $record) => $record->client?->name)->wrap(),
                TextColumn::make('user.name')->label(__('crm.assigned'))->placeholder('-'),
                TextColumn::make('type')->label(__('crm.type'))->badge(),
                TextColumn::make('status')->label(__('admin.status'))->badge(),
                IconColumn::make('synced_at')->label(__('crm.calendar'))->boolean()->state(fn (Appointment $record) => (bool) $record->synced_at)
                    ->tooltip(fn (Appointment $record) => $record->sync_error)
                    ->visible(fn () => app(Calendar::class)->enabled() && auth()->user()->managesOffice()),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.status'))->options(AppointmentStatus::class),
                SelectFilter::make('user_id')->label(__('crm.assigned'))->relationship('user', 'name')->visible(fn () => auth()->user()->managesOffice()),
            ])
            ->recordActions([
                self::doneAction(),
                EditAction::make()->after(fn (Appointment $record) => self::warnConflict($record)),
                DeleteAction::make(),
            ]);
    }

    public static function doneAction(): Action
    {
        return Action::make('done')->label(__('crm.mark_done'))->icon(Heroicon::OutlinedCheckCircle)->color('success')
            ->visible(fn (Appointment $record) => $record->status === AppointmentStatus::Planned && auth()->user()->can('view', $record))
            ->action(fn (Appointment $record) => $record->update(['status' => AppointmentStatus::Done]));
    }

    public static function warnConflict(Appointment $record): void
    {
        if ($other = $record->conflict()) {
            Notification::make()->warning()->persistent()->title(__('crm.conflict', [
                'name' => $record->user->name, 'title' => $other->title, 'time' => $other->starts_at->format('d/m H:i'),
            ]))->send();
        }
    }

    public static function address(?Client $client): ?string
    {
        return $client ? (implode(', ', array_filter([$client->address, $client->area])) ?: null) : null;
    }

    public static function getPages(): array
    {
        return ['index' => ManageAppointments::route('/')];
    }
}
