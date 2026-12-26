<address class="space-y-3 not-italic">
    <p>{{ __('site.address') }}</p>
    <p><a class="underline underline-offset-4" href="tel:{{ config('company.phone') }}"><bdi dir="ltr">{{ config('company.phone_display') }}</bdi></a></p>
    <p><a class="underline underline-offset-4" href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}">WhatsApp</a></p>
    <p><a class="break-all underline underline-offset-4" href="mailto:{{ config('company.email') }}"><bdi>{{ config('company.email') }}</bdi></a></p>
</address>
