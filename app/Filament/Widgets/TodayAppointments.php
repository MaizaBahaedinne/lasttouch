<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Pages\Planning;
use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Prochains rendez-vous (7 jours) : tous pour le bureau, les siens pour un technicien. */
class TodayAppointments extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('crm.next_appointments'))
            ->query(Appointment::visibleTo(auth()->user())->with(['client', 'user'])->where('status', AppointmentStatus::Planned)
                ->whereBetween('ends_at', [today(), today()->addDays(8)]))
            ->defaultSort('starts_at')
            ->paginated(false)
            ->emptyStateHeading(__('crm.nothing_planned'))
            ->headerActions([Action::make('planning')->label(__('crm.week_view'))->url(Planning::getUrl())])
            ->columns([
                TextColumn::make('starts_at')->label(__('crm.starts_at'))->dateTime('D d/m H:i'),
                TextColumn::make('title')->label(__('crm.subject'))->description(fn (Appointment $record) => $record->client?->name)->wrap(),
                TextColumn::make('address')->label(__('crm.address'))->wrap()->url(fn (Appointment $record) => $record->mapUrl(), shouldOpenInNewTab: true),
                TextColumn::make('client.phone')->label(__('admin.phone'))->url(fn (?string $state) => $state ? "tel:$state" : null),
                TextColumn::make('user.name')->label(__('crm.assigned')),
            ])
            ->recordActions([AppointmentResource::doneAction()]);
    }
}
