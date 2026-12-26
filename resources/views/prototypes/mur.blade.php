@extends('prototypes.base')
@section('name', '1, le mur ouvert')
@section('fonts', 'alexandria:400,600,700')
@section('css')
body{font-family:Alexandria,sans-serif;background:#10312f;color:#fff}
.hero{position:relative;overflow:hidden;min-height:620px;display:grid;align-items:center}
.hero>svg{position:absolute;inset:0;width:100%;height:100%}
.hero .t{position:relative;padding-block:60px;max-width:600px;box-sizing:content-box}
.hero p{font-size:19px;margin:20px 0 30px;max-width:30em}
.main{background:#b4552d;border-color:#b4552d;color:#fff}.main:hover{background:#d9784d;border-color:#d9784d;color:#10312f}
.behind{padding-block:80px 150px}
.pipe{margin-top:44px;position:relative;display:grid;gap:44px;padding-inline-start:86px}
.pipe::before{content:"";position:absolute;inset-block:0 -160px;inset-inline-start:18px;width:28px;background:linear-gradient(90deg,#7d3519 0 25%,#d9784d 25% 48%,#a04a26 48%)}
.pipe li{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:6px 40px;padding-block:14px}
.pipe li::before{content:"";position:absolute;inset-inline-start:-78px;top:14px;width:48px;height:30px;background:linear-gradient(90deg,#a04a26 0 20%,#f0a27c 20% 45%,#d9784d 45%)}
.pipe h3{font-size:24px}
.seen{background:#e9ece8;color:#10312f;margin-top:-70px;position:relative;padding-block:130px 80px;clip-path:polygon(0 50px,9% 8px,21% 58px,34% 14px,47% 66px,61% 20px,74% 60px,88% 6px,100% 44px,100% 100%,0 100%)}
.tiles{margin-top:40px;display:grid;grid-template-columns:repeat(3,1fr);gap:8px;background:#bcc4bd;padding:8px}
.tiles li{background:#fff;padding:28px 26px;min-height:210px;display:flex;flex-direction:column;justify-content:space-between;gap:20px}
.tiles .last{background:#b4552d;color:#fff;transform:rotate(-3deg) translate(8px,-6px);box-shadow:-10px 12px 0 #8f9a93}
.tiles .last a{font-weight:600}
.work{background:#fff;color:#10312f;padding-block:80px}
.ph{margin-top:36px;display:grid;grid-template-columns:2fr 1fr 1fr;gap:8px}.ph div{height:300px;display:grid;align-content:end;padding:18px;background:#cfd5cf}.ph div:first-child{background:linear-gradient(100deg,#10312f 50%,#e9ece8 50%)}.ph div:first-child span{color:#fff}
.how{background:#e9ece8;color:#10312f;padding-block:80px}.how ol{margin-top:36px;display:grid;grid-template-columns:repeat(4,1fr);gap:32px}.how li{border-top:6px solid #b4552d;padding-top:18px}
.quote{padding-block:80px;display:grid;grid-template-columns:1fr 1.4fr;gap:50px}.quote p{margin:18px 0}
.foot{background:#0a2220;padding-block:36px;display:grid;gap:6px;justify-items:start;font-size:14px}
@media(max-width:860px){.hero .t{padding-block:50px 330px}.hero>svg{top:auto;height:300px}.pipe li,.quote{grid-template-columns:1fr}.pipe{padding-inline-start:74px}.tiles,.how ol{grid-template-columns:1fr 1fr}.ph{grid-template-columns:1fr}.ph div{height:200px}}
@media(max-width:520px){.tiles,.how ol{grid-template-columns:1fr}.tiles li{min-height:0}}
@endsection
@section('body')
@include('prototypes.nav')
<section class="hero">
<svg viewBox="0 0 1440 620" preserveAspectRatio="xMaxYMid slice" role="img" aria-label="{{ __('site.illustration') }}">
<rect width="1440" height="620" fill="#10312f"/>
<g fill="none" stroke-linejoin="round"><path d="M720 0V160q0 40 40 40H1100M650 620V480q0-40 40-40H1100" stroke="#7d3519" stroke-width="30"/><path d="M714 0V160q0 46 46 46" stroke="#d9784d" stroke-width="8"/><path d="M690 434H1100M760 194H1100" stroke="#d9784d" stroke-width="8"/><path d="M820 0V100H1100M740 320H1100M860 620V530H1100" stroke="#6f8f8b" stroke-width="10"/></g>
<g fill="#d9784d"><rect x="694" y="80" width="52" height="28"/><rect x="820" y="414" width="28" height="52"/><rect x="840" y="174" width="28" height="52"/></g>
<rect x="780" y="290" width="76" height="60" fill="#e9ece8"/><circle cx="804" cy="320" r="6" fill="#10312f"/><circle cx="832" cy="320" r="6" fill="#10312f"/>
<path d="M930 0L890 100L965 200L905 320L985 420L925 520L970 620H1440V0Z" fill="#0a2220"/>
<path d="M948 0L908 100L983 200L923 320L1003 420L943 520L988 620H1440V0Z" fill="#cfd5cf"/>
<g fill="#fff">@foreach (range(0, 4) as $r)@foreach (range(0, 3) as $c)@continue($r === 3 && $c === 0)<rect x="{{ 1016 + $c * 126 }}" y="{{ $r * 126 - 2 }}" width="119" height="119"/>@endforeach @endforeach</g>
<g transform="rotate(-9 1060 430)"><rect x="1002" y="386" width="119" height="119" fill="#8f9a93"/><rect x="990" y="370" width="119" height="119" fill="#b4552d"/><path d="M990 370h119l-119 119z" fill="#c96a40"/></g>
</svg>
<div class="w"><div class="t"><h1>De la tuyauterie au dernier carreau</h1><p>Installation, maintenance et finitions intérieures à Dubaï, par une seule entreprise.</p><div class="row"><a class="btn main" href="#devis">Demander un devis</a><a class="btn" href="{{ $wa }}">WhatsApp</a></div></div></div>
</section>
<section class="behind w" id="services"><h2>Ce qui se passe derrière le mur</h2>
<ul class="pipe">@foreach (['plumbing', 'electrical', 'air_conditioning', 'electromechanical'] as $s)<li><h3>{{ __("site.services.$s") }}</h3><p>{{ $desc[$s] }}</p></li>@endforeach</ul></section>
<section class="seen w"><h2>Ce que vous voyez chaque jour</h2>
<ul class="tiles">@foreach (['plaster', 'ceilings', 'tiling', 'carpentry', 'wallpaper'] as $s)<li><h3>{{ __("site.services.$s") }}</h3><p>{{ $desc[$s] }}</p></li>@endforeach<li class="last"><h3>Plusieurs travaux à la fois ?</h3><a href="#devis">Un seul devis pour l'ensemble</a></li></ul></section>
<section class="work w" id="realisations"><h2>Avant, après</h2><div class="ph"><div><span>Photo à venir</span></div><div>Photo à venir</div><div>Photo à venir</div></div></section>
<section class="how w" id="methode"><h2>Du premier message aux finitions</h2><ol>@foreach ($steps as [$t, $d])<li><h3>{{ $t }}</h3><p>{{ $d }}</p></li>@endforeach</ol></section>
<section class="quote w" id="devis"><div><h2>Parlez-nous de vos travaux</h2><p>Une photo du problème nous aide à préparer la visite.</p><a class="btn" href="{{ $tel }}">{{ config('company.phone_display') }}</a></div>@include('prototypes.form')</section>
@include('prototypes.foot')
@endsection
