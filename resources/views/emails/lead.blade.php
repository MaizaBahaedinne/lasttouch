@extends('emails.layout')
@section('content')
<h1 style="font-size:22px;margin:0 0 16px">{{ __('crm.mail.lead_title') }}</h1>
<table role="presentation" cellpadding="0" cellspacing="0">
@foreach (array_filter([
    'admin.name' => $lead->name, 'admin.phone' => $lead->phone,
    'admin.service' => $lead->service ? __("site.services.$lead->service") : null, 'admin.area' => $lead->area,
    'admin.photos' => count($lead->photos ?? []) ?: null,
]) as $label => $value)
<tr><td style="padding:4px 16px 4px 0"><strong>{{ __($label) }}</strong></td><td style="padding:4px 0"><bdi>{{ $value }}</bdi></td></tr>
@endforeach
</table>
<p style="white-space:pre-line;margin:16px 0 24px">{{ $lead->message }}</p>
<a href="{{ $lead->whatsappUrl() }}" style="display:inline-block;background:#e8772e;color:#0f2f24;font-weight:bold;text-decoration:none;padding:12px 20px">WhatsApp</a>
&nbsp; <a href="{{ url('/admin/leads') }}" style="display:inline-block;color:#0f2f24;font-weight:bold;padding:12px 0">{{ __('crm.mail.lead_open') }}</a>
@endsection
