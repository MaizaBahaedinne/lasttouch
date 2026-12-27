{{-- $project, $class (facultatif) --}}
<figure class="{{ $class ?? '' }}">
    <a href="{{ $project->photoUrl() }}" data-photo data-reveal="tile" class="group relative block h-full overflow-hidden rounded-tr-tile bg-cream">
        <img src="{{ $project->photoUrl() }}" alt="{{ $project->localTitle() }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-1000 ease-out group-hover:scale-108">
        <figcaption class="absolute inset-x-0 bottom-0 bg-main/95 px-5 py-4 text-ivory transition-colors duration-300 group-hover:bg-deep">
            <span class="font-semibold">{{ $project->localTitle() }}</span>
            @if ($project->in_progress)<span class="block text-sm text-accent">{{ __('site.home.in_progress') }}</span>@endif
        </figcaption>
    </a>
</figure>
