@extends('emails.layout')
@section('content')
<p style="margin:0 0 20px">{{ __("document.mail.{$kind}_text", ['name' => $document->client->contact ?: $document->client->name, 'number' => $document->number, 'total' => 'AED '.number_format((float) $document->total, 2)]) }}</p>
<p style="margin:0 0 20px">{{ __('document.mail.attached') }}</p>
<p style="margin:0">{{ config('company.name') }}</p>
@endsection
