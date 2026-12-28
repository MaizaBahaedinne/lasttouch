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
    $day = fn ($date) => $date ? $ltr($date->format('d/m/Y')) : '-';
    $partly = $invoice && (float) $document->paid;
@endphp
<style>
    @page { margin: 16mm 16mm 27mm 16mm; footer: html_foot; }
    body { font-size: 9pt; color: #12406e; line-height: {{ $rtl ? 1.7 : 1.5 }}; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; text-align: {{ $start }}; padding: 0; font-weight: normal; line-height: {{ $rtl ? 1.75 : 1.55 }}; }
    .num { text-align: {{ $end }}; white-space: nowrap; }
    .label { color: #5a6875; font-size: 8pt; padding-bottom: 1mm; }
    .strong { font-weight: bold; }
    .big { font-size: 14pt; font-weight: bold; }
    .items th { color: #5a6875; font-size: 8pt; border-bottom: .5mm solid #12406e; padding: 0 0 2.5mm 0; }
    .items td { border-bottom: .15mm solid #d0d8df; padding: 3mm 0; }
    .totals td { padding: 1.4mm 5mm; }
    .totals .due td { background: #0a2542; color: #f7f9fb; padding: 4.5mm 5mm; vertical-align: middle; }
    .totals .after td { padding-top: 3mm; }
    .foot td { font-size: 7.5pt; color: #5a6875; padding-top: 3mm; }
</style>
{{-- Bandeau de la premiere page, bord a bord. Le motif reprend la derniere piece du logo. --}}
<div style="position:absolute;top:0;left:0;width:210mm;height:50mm">
    <img src="{{ resource_path('images/document-band'.($rtl ? '-rtl' : '').'.svg') }}" style="width:210mm;height:50mm">
</div>
<div style="position:absolute;top:14mm;{{ $start }}:13.4mm;width:70mm;text-align:{{ $start }}"><img src="{{ public_path('brand/png/logo-white-1000.png') }}" style="width:66mm"></div>
<div style="position:absolute;top:12mm;{{ $end }}:16mm;width:95mm;text-align:{{ $end }};color:#f7f9fb">
    <div style="font-size:24pt;font-weight:bold;line-height:1.3">{{ $title }}</div>
    <div style="font-size:11pt;color:#d0d8df">@if ($draft){{ __('document.draft') }}@else{{ $ltr($document->number) }}@endif</div>
    @if ($cancelled)<div style="font-size:12pt;font-weight:bold">{{ __('document.cancelled') }}</div>@endif
</div>
<div style="height:44mm"></div>
<table><tr>
    <td style="width:52%;padding-{{ $end }}:8mm">
        <div class="label">{{ __('document.to') }}</div>
        <div class="big">{{ $client['name'] }}</div>
        @foreach (['contact', 'address', 'area', 'phone', 'email'] as $field)@if (filled($client[$field]))<div>{{ in_array($field, ['phone', 'email']) ? $ltr($client[$field]) : $client[$field] }}</div>@endif @endforeach
        @if (filled($client['trn']))<div class="strong">{{ $ltr('TRN '.$client['trn']) }}</div>@endif
    </td>
    <td>
        <div class="label">{{ __('document.from') }}</div>
        <div class="strong">{{ $rtl ? config('company.legal_name_ar') : config('company.legal_name') }}</div>
        <div>{{ $rtl ? $ltr(config('company.legal_name')) : config('company.legal_name_ar') }}</div>
        <div>{{ __('site.address') }}</div>
        <div>{{ __('site.license') }} {{ $ltr(config('company.license_number')) }}</div>
        @if ($trn)<div class="strong">{{ $ltr("TRN $trn") }}</div>@endif
    </td>
</tr></table>
<div style="height:8mm"></div>
<table><tr>
    <td style="width:52%;padding-{{ $end }}:8mm"><div class="label">{{ __('document.subject') }}</div><div class="strong">{{ $document->title }}</div></td>
    <td style="width:24%"><div class="label">{{ __('document.date') }}</div><div class="strong">{{ $day($document->issued_on ?? today()) }}</div></td>
    <td><div class="label">{{ __($invoice ? 'document.due_on' : 'document.valid_until') }}</div><div class="strong">{{ $day($invoice ? $document->due_on : $document->valid_until) }}</div></td>
</tr></table>
<div style="height:10mm"></div>
<table class="items" repeat_header="1">
    <thead><tr><th style="width:52%">{{ __('document.description') }}</th><th class="num" style="width:12%">{{ __('document.quantity') }}</th><th class="num" style="width:18%">{{ __('document.price') }} (AED)</th><th class="num" style="width:18%">{{ __('document.amount') }} (AED)</th></tr></thead>
    <tbody>
        @foreach ($document->items as $item)
            @php([$first, $rest] = array_pad(preg_split('/\R/u', (string) $item['description'], 2), 2, ''))
            <tr><td><span class="strong">{{ $first }}</span>@if (filled($rest))<br>{!! nl2br(e($rest)) !!}@endif</td><td class="num">{{ $ltr(rtrim(rtrim(number_format((float) $item['quantity'], 2), '0'), '.')) }}</td><td class="num">{{ $money($item['price']) }}</td><td class="num strong">{{ $money($document::lineCents($item) / 100) }}</td></tr>
        @endforeach
    </tbody>
</table>
<div style="height:7mm"></div>
<table style="page-break-inside:avoid"><tr>
    <td style="width:50%;padding-{{ $end }}:10mm">
        @if ($invoice && $bank)<div class="label">{{ __('document.bank') }}</div><div>{!! nl2br(e($bank)) !!}</div><br>@endif
        @if ($document->note)<div class="label">{{ __('document.note') }}</div><div>{!! nl2br(e($document->note)) !!}</div><br>@endif
        @if ($settings['terms'] && ! $invoice)<div class="label">{{ __('document.terms') }}</div><div>{!! nl2br(e($settings['terms'])) !!}</div>@endif
    </td>
    <td>
        <table class="totals">
            <tr><td>{{ __('document.subtotal') }}</td><td class="num">{{ $money($document->subtotal) }}</td></tr>
            @if ((float) $document->discount)<tr><td>{{ __('document.discount') }}</td><td class="num">{{ $ltr('-'.number_format((float) $document->discount, 2)) }}</td></tr>@endif
            @if ($vat)
                @if ((float) $document->discount)<tr><td>{{ __('document.net') }}</td><td class="num">{{ $money($document->netCents() / 100) }}</td></tr>@endif
                <tr><td>{{ __('document.vat') }} {{ $ltr(rtrim(rtrim(number_format($vat, 2), '0'), '.').'%') }}</td><td class="num">{{ $money($document->vat) }}</td></tr>
            @endif
            <tr><td colspan="2" style="padding:0;height:2mm"></td></tr>
            <tr class="due"><td>{{ __('document.total') }} (AED)</td><td class="num" style="font-size:15pt;font-weight:bold">{{ $money($document->total) }}</td></tr>
            @if ($partly)
                <tr class="after"><td>{{ __('document.paid') }}</td><td class="num">{{ $money($document->paid) }}</td></tr>
                <tr><td class="strong">{{ __('document.balance') }}</td><td class="num strong">{{ $money($document->balance()) }}</td></tr>
            @endif
        </table>
    </td>
</tr>
@unless ($invoice)<tr><td></td><td class="label" style="height:32mm;padding-top:8mm;border-bottom:.3mm solid #12406e">{{ __('document.signature') }}</td></tr>@endunless
</table>
<htmlpagefooter name="foot"><table class="foot" style="border-top:.15mm solid #9fadba"><tr>
    <td style="width:82%">{{ $ltr(config('company.phone_display')) }} &nbsp;&nbsp;|&nbsp;&nbsp; {{ $ltr(config('company.email')) }} &nbsp;&nbsp;|&nbsp;&nbsp; {{ $ltr(parse_url(config('app.url'), PHP_URL_HOST)) }}</td>
    <td class="num">{PAGENO} / {nbpg}</td>
</tr></table></htmlpagefooter>
