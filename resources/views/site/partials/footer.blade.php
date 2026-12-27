<footer class="border-t border-ivory/25 bg-olive text-ivory on-dark">
    <div class="wrap grid gap-10 py-14 md:grid-cols-[1.3fr_1fr_1.3fr]">
        <div>
            <img src="{{ asset('brand/logo-white.svg').'?v=2' }}" alt="{{ config('company.name') }}" width="199" height="56" class="-ms-2 h-14 w-auto" loading="lazy">
            <p class="mt-4 max-w-xs">{{ __('site.intro') }}</p>
        </div>
        <ul>
            @foreach (['home', 'projects', 'about', 'contact'] as $link)
                <li><a class="block py-1.5 hover:underline hover:underline-offset-4" href="{{ route($link) }}">{{ $link === 'home' ? config('company.name') : __("site.menu.$link") }}</a></li>
            @endforeach
        </ul>
        @include('site.partials.address')
    </div>
    <div class="border-t border-ivory/25">
        <div class="wrap flex flex-col items-start gap-1.5 py-6 text-sm">
            <p lang="ar" dir="rtl">{{ config('company.legal_name_ar') }}</p>
            <p lang="en" dir="ltr">{{ config('company.legal_name') }}</p>
            <button type="button" hidden data-motion-toggle data-pause="{{ __('site.motion.pause') }}" data-play="{{ __('site.motion.play') }}" class="order-last mt-3 underline underline-offset-4"></button>
            <p>{{ __('site.license') }} <bdi>{{ config('company.license_number') }}</bdi></p>
        </div>
    </div>
</footer>
