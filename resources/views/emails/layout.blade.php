@php($dir = in_array(app()->getLocale(), config('company.rtl_locales')) ? 'rtl' : 'ltr')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $dir }}">
<body style="margin:0;background:#e4e9ee;font-family:Arial,sans-serif;font-size:16px;line-height:1.5;color:#12406e">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" dir="{{ $dir }}" style="max-width:600px;background:#f7f9fb">
<tr><td style="background:#12406e;padding:16px 24px"><img src="{{ asset('brand/png/logo-white-500.png') }}" alt="{{ config('company.name') }}" width="200" style="display:block"></td></tr>
<tr><td style="padding:28px 24px;text-align:{{ $dir === 'rtl' ? 'right' : 'left' }}">@yield('content')</td></tr>
<tr><td style="padding:16px 24px;border-top:1px solid #d0d8df;font-size:13px">{{ config('company.legal_name') }}<br>{{ __('site.address') }}<br><bdi dir="ltr">{{ config('company.phone_display') }}</bdi></td></tr>
</table></td></tr></table>
</body>
</html>
