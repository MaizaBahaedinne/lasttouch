<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use App\Models\Client;
use App\Support\Calendar;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Url;
use Throwable;

/** Semaine de travail : rendez-vous du site et, pour le bureau, ceux de l'agenda de la boite mail. */
class Planning extends Page
{
    protected string $view = 'filament.planning';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 1;

    #[Url]
    public ?string $week = null;

    public static function getNavigationGroup(): string
    {
        return __('crm.groups.planning');
    }

    public static function getNavigationLabel(): string
    {
        return __('crm.week_view');
    }

    public function getTitle(): string
    {
        return __('crm.week_view');
    }

    public static function createUrl(Client $client): string
    {
        return self::getUrl(['action' => 'create', 'actionArguments' => ['client' => $client->id]]);
    }

    public function monday(): CarbonImmutable
    {
        try {
            $day = $this->week ? CarbonImmutable::createFromFormat('!Y-m-d', $this->week) : CarbonImmutable::today();
        } catch (Throwable) {
            $day = CarbonImmutable::today();
        }

        return $day->startOfWeek(CarbonImmutable::MONDAY);
    }

    public function move(int $weeks): void
    {
        $this->week = $weeks ? $this->monday()->addWeeks($weeks)->toDateString() : null;
    }

    protected function getViewData(): array
    {
        $from = $this->monday();
        $to = $from->addWeek();
        $appointments = Appointment::visibleTo(auth()->user())->with(['client', 'user'])
            ->where('starts_at', '<', $to)->where('ends_at', '>', $from)->orderBy('starts_at')->get();

        [$external, $failed] = [[], false];
        if (auth()->user()->managesOffice()) {
            try {
                $external = Cache::remember('caldav-'.$from->toDateString(), 120, fn () => array_map(
                    fn (array $e) => [...$e, 'starts_at' => $e['starts_at']->toIso8601String(), 'ends_at' => $e['ends_at']->toIso8601String()],
                    app(Calendar::class)->external($from, $to),
                ));
            } catch (Throwable $e) {
                report($e);
                $failed = true;
            }
        }
        $external = array_map(fn (array $e) => [...$e, 'starts_at' => CarbonImmutable::parse($e['starts_at']), 'ends_at' => CarbonImmutable::parse($e['ends_at'])], $external);

        return [
            'from' => $from, 'failed' => $failed,
            'days' => collect(range(0, 6))->map(function (int $n) use ($from, $appointments, $external) {
                $day = $from->addDays($n);
                $in = fn ($event) => $event['starts_at'] < $day->addDay() && ($event['ends_at'] > $day || $event['starts_at'] == $day);

                return ['date' => $day, 'appointments' => $appointments->filter($in), 'external' => array_filter($external, $in)];
            }),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [$this->createAction()];
    }

    public function createAction(): Action
    {
        return CreateAction::make()->model(Appointment::class)->authorize(fn () => auth()->user()->can('create', Appointment::class))->label(__('crm.new_appointment'))->createAnother(false)
            ->schema(fn (Schema $schema) => AppointmentResource::form($schema))
            ->mountUsing(function (Schema $schema, array $arguments) {
                $schema->fill();
                $values = [];
                if (isset($arguments['day'])) {
                    $start = CarbonImmutable::parse($arguments['day'])->setTime(9, 0);
                    $values = ['starts_at' => $start->format('Y-m-d H:i:s'), 'ends_at' => $start->addHour()->format('Y-m-d H:i:s')];
                }
                if (isset($arguments['client']) && ($client = Client::find($arguments['client']))) {
                    $values += ['client_id' => $client->id, 'address' => AppointmentResource::address($client)];
                }
                $schema->fillPartially($values, array_keys($values));
            })
            ->after(fn (Appointment $record) => AppointmentResource::warnConflict($record));
    }

    /** Ouvre un rendez-vous : modifiable par le bureau, en lecture pour un technicien. */
    public function openAction(): Action
    {
        $record = fn (array $arguments) => Appointment::visibleTo(auth()->user())->find($arguments['id'] ?? null);
        $office = fn () => auth()->user()->managesOffice();

        return Action::make('open')
            ->record($record)
            ->modalHeading(fn (?Appointment $record) => $record?->title)
            ->fillForm(fn (Appointment $record) => $record->attributesToArray())
            ->schema(fn (Schema $schema) => AppointmentResource::form($schema)->disabled(! $office()))
            ->modalSubmitAction(fn (Action $action) => $office() ? $action->label(__('crm.save')) : false)
            ->extraModalFooterActions(fn (?Appointment $record) => $record ? [
                AppointmentResource::doneAction()->record($record)->cancelParentActions(),
                Action::make('map')->label(__('crm.map'))->icon(Heroicon::OutlinedMapPin)->color('gray')
                    ->visible((bool) $record->mapUrl())->url($record->mapUrl(), shouldOpenInNewTab: true),
                Action::make('message')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftRight)->color('gray')
                    ->visible(filled($record->client?->phone))
                    ->url($record->client?->whatsappUrl(__('document.appointment_text', [
                        'name' => $record->client->contact ?: $record->client->name, 'title' => $record->title,
                        'date' => $record->starts_at->locale($record->client->locale)->isoFormat('dddd D MMMM'), 'time' => $record->starts_at->format('H:i'),
                    ], $record->client->locale)), shouldOpenInNewTab: true),
                DeleteAction::make('remove')->record($record)->authorize(fn () => auth()->user()->can('delete', $record))->cancelParentActions(),
            ] : [])
            ->action(function (Appointment $record, array $data) use ($office) {
                abort_unless($office(), 403);
                $record->update($data);
                AppointmentResource::warnConflict($record);
                Notification::make()->success()->title(__('crm.saved'))->send();
            });
    }
}
