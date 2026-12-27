@php
    $rtl = in_array(app()->getLocale(), config('company.rtl_locales'));
    [$start, $end] = $rtl ? ['right', 'left'] : ['left', 'right'];
    $settings = App\Models\Setting::all();
    $frozen = $invoice ? ($document->snapshot ?? []) : [];
    $client = $frozen['client'] ?? $document->client->only(['name', 'contact', 'phone', 'email', 'trn', 'area', 'address']);
    $trn = $frozen ? $frozen['trn'] : $settings['trn'];
    $bank = $frozen ? $frozen['bank'] : $settings['bank'];
    $vat = (float) $document->vat_rate;
    $ltr = fn ($text) => new Illuminate\Support\HtmlString('<span dir="ltr">'.e($text).'</span>');
    $money = fn ($amount) => $ltr(number_format((float) $amount, 2));
    $draft = $invoice && ! $document->number;
    $cancelled = $invoice && $document->status === App\Enums\InvoiceStatus::Cancelled;
    $title = __($invoice ? ($vat ? 'document.tax_invoice' : 'document.invoice') : 'document.quote');
@endphp
<style>
    body { font-size: 9.5pt; color: #0f2f24; line-height: {{ $rtl ? 1.7 : 1.45 }}; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; text-align: {{ $start }}; padding: 0; }
    h1 { font-size: 20pt; margin: 0; }
    .num { text-align: {{ $end }}; white-space: nowrap; }
    .items th { background: #0f2f24; color: #fbf7ee; padding: 2.5mm 3mm; }
    .items td { border-bottom: .2mm solid #d9d2c4; padding: 2.5mm 3mm; }
    .totals td { padding: 1.3mm 3mm; }
    .due td { background: #e8772e; font-weight: bold; font-size: 11.5pt; padding: 2.5mm 3mm; }
    .label { font-weight: bold; }
    .stamp { color: #b9581d; font-weight: bold; font-size: 12pt; }
</style>
<table><tr>
    <td style="width:52%"><img src="{{ public_path('brand/png/logo-1000.png') }}" style="width:62mm"></td>
    <td class="num"><h1>{{ $title }}</h1>
        @if ($draft)<div class="stamp">{{ __('document.draft') }}</div>@else<div dir="ltr">{{ $document->number }}</div>@endif
        @if ($cancelled)<div class="stamp">{{ __('document.cancelled') }}</div>@endif
    </td>
</tr></table>
<br>
<table><tr>
    <td style="width:52%">
        <div class="label">{{ __('document.from') }}</div>
        {{ config('company.legal_name') }}<br>{{ config('company.legal_name_ar') }}<br>{{ __('site.address') }}<br>
        <span dir="ltr">{{ config('company.phone_display') }}</span><br>{{ config('company.email') }}<br>{{ __('site.license') }} {{ config('company.license_number') }}
        @if ($trn)<br><span class="label">{{ $ltr("TRN $trn") }}</span>@endif
    </td>
    <td>
        <div class="label">{{ __('document.to') }}</div>
        {{ $client['name'] }}
        @foreach (['contact', 'address', 'area', 'phone', 'email'] as $field)@if (filled($client[$field]))<br>{{ in_array($field, ['phone', 'email']) ? $ltr($client[$field]) : $client[$field] }}@endif @endforeach
        @if (filled($client['trn']))<br><span class="label">{{ $ltr('TRN '.$client['trn']) }}</span>@endif
    </td>
</tr></table>
<br>
<table><tr>
    <td style="width:52%"><span class="label">{{ __('document.subject') }}</span><br>{{ $document->title }}</td>
    <td><span class="label">{{ __('document.date') }}</span><br>{{ ($document->issued_on ?? today())->format('d/m/Y') }}</td>
    <td><span class="label">{{ __($invoice ? 'document.due_on' : 'document.valid_until') }}</span><br>{{ ($invoice ? $document->due_on : $document->valid_until)?->format('d/m/Y') ?? '-' }}</td>
</tr></table>
<br>
<table class="items" repeat_header="1">
    <thead><tr><th style="width:50%">{{ __('document.description') }}</th><th class="num">{{ __('document.quantity') }}</th><th class="num">{{ __('document.price') }} (AED)</th><th class="num">{{ __('document.amount') }} (AED)</th></tr></thead>
    <tbody>
        @foreach ($document->items as $item)
            <tr><td>{!! nl2br(e($item['description'])) !!}</td><td class="num">{{ rtrim(rtrim(number_format((float) $item['quantity'], 2), '0'), '.') }}</td><td class="num">{{ $money($item['price']) }}</td><td class="num">{{ $money($document::lineCents($item) / 100) }}</td></tr>
        @endforeach
    </tbody>
</table>
<br>
<table style="page-break-inside:avoid"><tr>
    <td style="width:50%">
        @if ($document->note)<div class="label">{{ __('document.note') }}</div>{!! nl2br(e($document->note)) !!}<br><br>@endif
        @if ($invoice && $bank)<div class="label">{{ __('document.bank') }}</div>{!! nl2br(e($bank)) !!}<br><br>@endif
        @if ($settings['terms'] && ! $invoice)<div class="label">{{ __('document.terms') }}</div>{!! nl2br(e($settings['terms'])) !!}@endif
    </td>
    <td>
        <table class="totals">
            <tr><td>{{ __('document.subtotal') }}</td><td class="num">{{ $money($document->subtotal) }}</td></tr>
            @if ((float) $document->discount)<tr><td>{{ __('document.discount') }}</td><td class="num">{{ $ltr('-'.number_format((float) $document->discount, 2)) }}</td></tr>@endif
            @if ($vat)
                <tr><td>{{ __('document.net') }}</td><td class="num">{{ $money($document->netCents() / 100) }}</td></tr>
                <tr><td>{{ __('document.vat') }} {{ $ltr(rtrim(rtrim(number_format($vat, 2), '0'), '.').'%') }}</td><td class="num">{{ $money($document->vat) }}</td></tr>
            @endif
            <tr class="due"><td>{{ __('document.total') }} (AED)</td><td class="num">{{ $money($document->total) }}</td></tr>
            @if ($invoice && (float) $document->paid)
                <tr><td>{{ __('document.paid') }}</td><td class="num">{{ $money($document->paid) }}</td></tr>
                <tr><td class="label">{{ __('document.balance') }}</td><td class="num label">{{ $money($document->balance()) }}</td></tr>
            @endif
        </table>
    </td>
</tr></table>
@unless ($invoice)
    <br><br><table style="page-break-inside:avoid"><tr><td style="width:52%"></td><td class="label" style="height:24mm;border-bottom:.2mm solid #0f2f24">{{ __('document.signature') }}</td></tr></table>
@endunless
<htmlpagefooter name="foot"><table style="font-size:8pt;border-top:.2mm solid #d9d2c4"><tr><td style="padding-top:2mm">{{ config('company.name') }} | {{ parse_url(config('app.url'), PHP_URL_HOST) }}</td><td class="num" style="padding-top:2mm">{PAGENO} / {nbpg}</td></tr></table></htmlpagefooter>
<sethtmlpagefooter name="foot" value="on" />
