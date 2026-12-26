@extends('site.layout')

@section('title', __('site.menu.about'))
@section('description', __('site.about.title'))

@section('content')
    <section class="wrap py-14 lg:py-20">
        <h1 class="h1 max-w-3xl">{{ __('site.about.title') }}</h1>
        <div class="mt-6 max-w-prose space-y-4 text-lg"><p>{{ __('site.about.text') }}</p><p>{{ __('site.about.why') }}</p></div>
    </section>
    <section class="bg-plaster">
        <div class="wrap py-14 lg:py-20">
            <h2 class="h2">{{ __('site.about.facts') }}</h2>
            <dl class="mt-8 grid gap-x-10 md:grid-cols-[1fr_2.5fr] [&>*]:py-4 [&>dd]:border-ink/20 md:[&>dd]:border-t [&>dt]:border-t [&>dt]:border-ink/20 [&>dt]:font-bold">
                <dt>{{ __('site.about.legal') }}</dt>
                <dd><p lang="en"><bdi>{{ config('company.legal_name') }}</bdi></p><p lang="ar"><bdi>{{ config('company.legal_name_ar') }}</bdi></p></dd>
                <dt>{{ __('site.license') }}</dt>
                <dd><bdi>{{ config('company.license_number') }}</bdi></dd>
                <dt>{{ __('site.about.office') }}</dt>
                <dd>{{ __('site.address') }}</dd>
                <dt>{{ __('site.about.activities') }}</dt>
                <dd><ul class="space-y-1">@foreach (config('company.services') as $s)<li>{{ __("site.services.$s") }}</li>@endforeach</ul></dd>
            </dl>
            <a href="{{ route('contact') }}#quote" class="btn btn-main mt-8">{{ __('site.menu.quote') }}</a>
        </div>
    </section>
@endsection
