{{-- Points forts et partenaires (accueil et page A propos). Logos : config/company.php. --}}
<section class="border-t border-main/15">
    <div class="wrap py-16 lg:py-24">
        <h2 class="h2" data-reveal="title">{{ __('site.trust.title') }}</h2>
        <ul class="mt-10 grid gap-x-10 gap-y-8 md:grid-cols-3">
            @foreach (__('site.trust.points') as [$title, $text])
                <li class="border-t-4 border-main pt-5"><h3 class="text-xl font-bold">{{ $title }}</h3><p class="mt-2">{{ $text }}</p></li>
            @endforeach
        </ul>
        <h2 class="mt-16 text-2xl font-bold lg:mt-20 lg:text-3xl">{{ __('site.trust.partners') }}</h2>
    </div>
    {{-- Les copies servent seulement au defilement : cachees aux lecteurs d'ecran et sans animation. --}}
    <div class="partners -mt-8 pb-16 lg:-mt-14 lg:pb-24">
        <div class="partners-track">
            @foreach (range(1, 4) as $copy)
                <ul @if ($copy > 1) aria-hidden="true" @endif>
                    @foreach (config('company.partners') as $partner => $name)
                        <li><img src="{{ asset("brand/partners/$partner.svg") }}" alt="{{ $copy === 1 ? $name : '' }}" width="180" height="40" loading="lazy" decoding="async"><p>{{ __("site.trust.roles.$partner") }}</p></li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</section>
