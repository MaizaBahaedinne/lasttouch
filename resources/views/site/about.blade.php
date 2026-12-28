@extends('site.layout')

@section('title', __('site.menu.about'))
@section('description', __('site.about.title'))

@section('content')
    <section class="wrap grid items-center gap-10 py-14 lg:min-h-[34rem] lg:grid-cols-[1.4fr_1fr] lg:py-20">
        <div>
            @include('site.partials.breadcrumbs', ['class' => 'mb-5'])
            <h1 class="h1">@foreach (explode(' ', __('site.about.title')) as $word)<span class="word inline-block" style="--i:{{ $loop->index }}">{{ $word }}</span> @endforeach</h1>
            <div class="mt-6 max-w-prose space-y-4 text-lg"><p>{{ __('site.about.text') }}</p><p>{{ __('site.about.why') }}</p></div>
        </div>
        <div class="mx-auto h-64 lg:h-96">@include('site.motion.mark')</div>
    </section>
    @include('site.partials.partners')
    <section class="bg-cream">
        <div class="wrap py-14 lg:py-20">
            <h2 class="h2" data-reveal="title">{{ __('site.about.facts') }}</h2>
            <dl class="mt-8 grid gap-x-10 md:grid-cols-[1fr_2.5fr] [&>*]:py-4 [&>dd]:border-main/30 md:[&>dd]:border-t [&>dt]:border-t [&>dt]:border-main/30 [&>dt]:font-bold">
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
