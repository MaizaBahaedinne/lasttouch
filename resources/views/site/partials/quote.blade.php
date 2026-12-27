<section id="quote" class="on-dark bg-main text-ivory">
    <div class="wrap grid gap-10 py-16 lg:grid-cols-[1fr_1.4fr] lg:py-20">
        <div>
            <h2 class="h2" data-reveal="title">{{ __('site.form.title') }}</h2>
            <p class="mt-4 mb-8 text-lg">{{ __('site.form.text') }}</p>
            @include('site.partials.address')
        </div>
        @if (session('sent'))
            <div role="status" data-lead-sent class="self-start rounded-tr-tile bg-ivory p-8 text-main on-light">
                <p class="text-xl font-bold">{{ __('site.form.sent_title') }}</p>
                <p class="mt-2">{{ __('site.form.sent') }}</p>
                <a class="btn btn-line mt-6" href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}">{{ __('site.whatsapp') }}</a>
            </div>
        @else
            @php
                $selected = old('service', $service ?? '');
                $bad = fn (string $f) => $errors->has($f) || $errors->has("$f.*");
                $attrs = fn (string $f) => new Illuminate\Support\HtmlString($bad($f) ? "aria-invalid=\"true\" aria-describedby=\"$f-error\"" : '');
            @endphp
            <form id="quote-form" method="post" action="{{ route('quote') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
                @csrf
                @if ($errors->any())<p role="alert" class="bg-white p-4 font-semibold text-[#b3261e] sm:col-span-2">{{ __('site.form.error') }}</p>@endif
                @foreach (['name' => ['text', 'name', 120, true], 'phone' => ['tel', 'tel', 25, true], 'area' => ['text', 'address-level2', 120, false]] as $f => [$type, $auto, $max, $required])
                    <div @class(['order-2' => $f === 'area'])>
                        <label for="{{ $f }}" class="mb-2 block font-semibold">{{ __("site.form.$f") }}</label>
                        <input id="{{ $f }}" name="{{ $f }}" type="{{ $type }}" autocomplete="{{ $auto }}" maxlength="{{ $max }}" value="{{ old($f) }}" class="field" @if ($type === 'tel') dir="ltr" @endif @required($required) {{ $attrs($f) }}>
                        @include('site.partials.error')
                    </div>
                @endforeach
                <div class="order-1">
                    <label for="service" class="mb-2 block font-semibold">{{ __('site.form.service') }}</label>
                    <select id="service" name="service" class="field">
                        <option value="">{{ __('site.form.choose') }}</option>
                        @foreach (config('company.services') as $s)
                            <option value="{{ $s }}" @selected($s === $selected)>{{ __("site.services.$s") }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="order-3 sm:col-span-2">
                    <label for="message" class="mb-2 block font-semibold">{{ __('site.form.message') }}</label>
                    <textarea id="message" name="message" rows="4" maxlength="3000" class="field" required {{ $attrs('message') }}>{{ old('message') }}</textarea>
                    @include('site.partials.error', ['f' => 'message'])
                </div>
                <div class="order-3 sm:col-span-2">
                    <label for="photos" class="mb-2 block font-semibold">{{ __('site.form.photos') }}</label>
                    <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="field file:me-4 file:border-0 file:bg-accent file:px-4 file:py-2 file:font-semibold file:text-main" {{ $attrs('photos') }}>
                    @include('site.partials.error', ['f' => 'photos'])
                </div>
                <div class="hidden" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="order-4 sm:col-span-2">
                    <button class="btn btn-main w-full disabled:opacity-70 sm:w-auto" data-sending="{{ __('site.form.sending') }}">{{ __('site.form.send') }}</button>
                    <p class="mt-4 text-sm">{{ __('site.form.privacy') }}</p>
                </div>
            </form>
        @endif
    </div>
</section>
