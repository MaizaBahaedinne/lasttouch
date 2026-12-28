{{-- $project ; facultatifs : $class, $rail (bande de l'accueil), $first (premiere photo de la page) --}}
@php
    // La photo remplit son cadre : une photo large doit etre demandee plus grande que le cadre.
    $ratio = $project->width ? round($project->width / $project->height, 2) : 1;
    $sizes = ($rail ?? false)
        ? "(min-width: 1024px) max(34rem, calc(64vh * $ratio)), max(78vw, calc(26rem * $ratio))"
        : implode(', ', array_map(fn ($rule) => $rule[0].round($rule[1] * max(1, $ratio / .75)).'vw', [['(min-width: 1024px) ', 31], ['(min-width: 640px) ', 48], ['', 92]]));
@endphp
<figure class="{{ $class ?? '' }}">
    <a href="{{ $project->photoUrl() }}" data-photo="{{ $project->id }}" data-reveal="tile" class="group relative block h-full overflow-hidden rounded-tr-tile bg-cream">
        <img src="{{ $project->photoUrl() }}" alt="{{ $project->localTitle() }}" @if ($project->width) srcset="{{ $project->srcset() }}" sizes="{{ $sizes }}" width="{{ $project->width }}" height="{{ $project->height }}" @endif @if ($first ?? false) fetchpriority="high" @else loading="lazy" @endif class="h-full w-full object-cover transition-transform duration-1000 ease-out group-hover:scale-108">
        <figcaption class="absolute inset-x-0 bottom-0 bg-main/95 px-5 py-4 text-ivory transition-colors duration-300 group-hover:bg-deep">
            <span class="font-semibold">{{ $project->localTitle() }}</span>
            @if ($project->in_progress)<span class="block text-sm text-accent">{{ __('site.home.in_progress') }}</span>@endif
        </figcaption>
    </a>
</figure>
