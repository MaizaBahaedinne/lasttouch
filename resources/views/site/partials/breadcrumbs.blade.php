{{-- $class (facultatif). Meme fil que dans la fiche schema.org. --}}
<nav class="{{ $class ?? '' }} text-sm" aria-label="{{ __('seo.breadcrumb') }}">
    <ol class="flex flex-wrap gap-x-2">
        @foreach (App\Support\Seo::breadcrumbs() as [$name, $url])
            <li>@if ($loop->last)<span aria-current="page">{{ $name }}</span>@else<a href="{{ $url }}" class="underline underline-offset-4">{{ $name }}</a> <span class="ms-1" aria-hidden="true">/</span>@endif</li>
        @endforeach
    </ol>
</nav>
