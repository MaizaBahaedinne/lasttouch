<x-filament-panels::page>
    <style>
        .plan-bar { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
        .plan-bar h2 { font-size: 1.125rem; font-weight: 600; margin-inline-start: auto; }
        .plan { display: grid; gap: .75rem; }
        .plan-day { border: 1px solid color-mix(in srgb, currentColor 15%, transparent); border-radius: .75rem; padding: .75rem; min-width: 0; }
        .plan-day.today { border-color: #e8772e; box-shadow: inset 0 0 0 1px #e8772e; }
        .plan-head { display: flex; justify-content: space-between; align-items: center; font-weight: 600; margin-bottom: .5rem; }
        .plan-add { width: 2rem; height: 2rem; border-radius: .5rem; font-size: 1.25rem; line-height: 1; cursor: pointer; }
        .plan-add:hover { background: color-mix(in srgb, currentColor 10%, transparent); }
        .plan-item { display: block; width: 100%; text-align: start; font-size: .875rem; line-height: 1.35; padding: .5rem .625rem; margin-top: .375rem; border-radius: .5rem; background: #0f2f24; color: #fbf7ee; overflow-wrap: anywhere; }
        button.plan-item { cursor: pointer; }
        button.plan-item:hover { background: #23513f; }
        .plan-item.work { background: #e8772e; color: #0f2f24; }
        button.plan-item.work:hover { background: #ef9a5d; }
        .plan-item.done { opacity: .6; }
        .plan-item.cancelled { opacity: .5; text-decoration: line-through; }
        .plan-item.outside { background: transparent; color: inherit; border: 1px dashed color-mix(in srgb, currentColor 45%, transparent); }
        .plan-item strong { display: block; }
        @media (min-width: 80rem) { .plan { grid-template-columns: repeat(7, minmax(0, 1fr)); } .plan-day { min-height: 24rem; } }
        @media (max-width: 80rem) { .plan-day { min-height: 0; } }
    </style>

    <div class="plan-bar">
        <x-filament::button color="gray" wire:click="move(-1)">{{ __('crm.previous') }}</x-filament::button>
        <x-filament::button color="gray" wire:click="move(0)">{{ __('crm.today') }}</x-filament::button>
        <x-filament::button color="gray" wire:click="move(1)">{{ __('crm.next') }}</x-filament::button>
        <h2>{{ $from->isoFormat('D MMMM') }} - {{ $from->addDays(6)->isoFormat('D MMMM YYYY') }}</h2>
    </div>

    @if ($failed)<p role="status">{{ __('crm.calendar_down') }}</p>@endif

    <div class="plan">
        @foreach ($days as $day)
            <section class="plan-day {{ $day['date']->isToday() ? 'today' : '' }}" wire:key="{{ $day['date']->toDateString() }}">
                <div class="plan-head">
                    <h3>{{ $day['date']->isoFormat('ddd D') }}</h3>
                    @can('create', App\Models\Appointment::class)
                        <button type="button" class="plan-add" aria-label="{{ __('crm.new_appointment') }}, {{ $day['date']->isoFormat('dddd D MMMM') }}" wire:click="mountAction('create', { day: '{{ $day['date']->toDateString() }}' })">+</button>
                    @endcan
                </div>
                @foreach ($day['external'] as $event)
                    <div class="plan-item outside"><strong>{{ $event['all_day'] ? __('crm.all_day') : $event['starts_at']->format('H:i').' - '.$event['ends_at']->format('H:i') }}</strong>{{ $event['title'] }}</div>
                @endforeach
                @foreach ($day['appointments'] as $a)
                    <button type="button" class="plan-item {{ $a->type->value }} {{ $a->status->value }}" wire:key="a{{ $a->id }}-{{ $day['date']->toDateString() }}" wire:click="mountAction('open', { id: {{ $a->id }} })">
                        <strong>{{ $a->starts_at->format('H:i') }} - {{ $a->ends_at->format('H:i') }}</strong>
                        {{ $a->title }}@if ($a->client)<br>{{ $a->client->name }}@endif
                        @if ($a->user && auth()->user()->managesOffice())<br>{{ $a->user->name }}@endif
                    </button>
                @endforeach
            </section>
        @endforeach
    </div>
    @if (auth()->user()->managesOffice() && app(App\Support\Calendar::class)->enabled())<p style="font-size:.875rem">{{ __('crm.calendar_legend') }}</p>@endif
</x-filament-panels::page>
