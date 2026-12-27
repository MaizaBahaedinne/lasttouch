{{-- Reponses visibles sans clic : lisibles par les visiteurs, Google et les assistants IA. --}}
<section>
    <div class="wrap grid gap-10 py-16 lg:grid-cols-[1fr_1.8fr] lg:py-24">
        <h2 class="h2">{{ __('seo.faq') }}</h2>
        <dl>
            @foreach (App\Support\Seo::questions() as [$question, $answer])
                <div class="border-t border-main/25 py-6 first:border-0 first:pt-0"><dt class="text-xl font-bold">{{ $question }}</dt><dd class="mt-2 max-w-prose text-lg">{{ $answer }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>
