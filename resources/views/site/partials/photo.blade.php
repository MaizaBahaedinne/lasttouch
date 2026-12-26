{{-- $project, $class (facultatif) --}}
<figure class="relative overflow-hidden bg-ink {{ $class ?? '' }}">
    <a href="{{ $project->photoUrl() }}" class="block h-full">
        <img src="{{ $project->photoUrl() }}" alt="{{ $project->localTitle() }}" loading="lazy" class="h-full w-full object-cover">
        <figcaption class="absolute inset-x-0 bottom-0 bg-ink/90 px-4 py-3 text-sm text-white">
            <span class="font-semibold">{{ $project->localTitle() }}</span>
            @if ($project->in_progress)<span class="block text-[#f0a27c]">{{ __('site.home.in_progress') }}</span>@endif
        </figcaption>
    </a>
</figure>
