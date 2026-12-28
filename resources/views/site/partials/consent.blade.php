@php($tags = App\Support\Seo::googleTags())
@if (array_filter($tags))
    <div data-consent data-analytics="{{ $tags['analytics'] }}" data-manager="{{ $tags['manager'] }}" hidden role="region" aria-label="{{ __('seo.cookies') }}" class="on-dark fixed inset-x-0 bottom-0 z-40 border-t border-ivory/20 bg-deep text-ivory">
        <div class="wrap flex flex-col gap-4 py-5 md:flex-row md:items-center md:justify-between">
            <p>{{ __('seo.cookie_text') }} <a href="{{ route('privacy') }}" class="underline underline-offset-4">{{ __('seo.privacy') }}</a></p>
            <div class="flex shrink-0 gap-3">
                <button type="button" data-choice="no" class="btn btn-line px-5 py-2.5">{{ __('seo.refuse') }}</button>
                <button type="button" data-choice="yes" class="btn btn-line px-5 py-2.5">{{ __('seo.accept') }}</button>
            </div>
        </div>
    </div>
@endif
