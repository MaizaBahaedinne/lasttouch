@extends('site.layout')

@section('content')
    <section class="wrap py-14 lg:py-20">
        @include('site.partials.breadcrumbs', ['class' => 'mb-5'])
        <h1 class="h1">{{ App\Support\Seo::meta()[0] }}</h1>
        <div class="mt-10 max-w-prose space-y-8">
            @foreach (__('seo.privacy_text') as [$heading, $text])
                <div><h2 class="text-xl font-bold">{{ $heading }}</h2><p class="mt-2 text-lg">{{ str_replace(':email', config('company.email'), $text) }}</p></div>
            @endforeach
        </div>
    </section>
@endsection
