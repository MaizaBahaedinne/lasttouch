@extends('prototypes.base')
@section('name', '3, les matières')
@section('fonts', 'reem-kufi:500,700|almarai:400,700')
@section('css')
body{font-family:Almarai,sans-serif;background:#efc9bb;color:#43121f}h1,h2,h3,.top b{font-family:"Reem Kufi",sans-serif;word-spacing:.14em}
.hero{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);min-height:660px}
.hero .t{padding:50px 44px 50px max(20px,calc((100vw - 1200px)/2));align-self:center}.hero p{font-size:19px;margin:20px 0 28px}
.main{background:#43121f;border-color:#43121f;color:#fff}.main:hover{background:#8c2438;border-color:#8c2438}.btn{border-radius:99px}
.mos{display:grid;grid-template-columns:repeat(3,1fr);grid-auto-rows:minmax(200px,1fr)}
.mos a{position:relative;overflow:hidden;text-decoration:none;display:flex;align-items:end}.mos svg{position:absolute;inset:0;width:100%;height:100%;transition:transform .35s}.mos a:hover svg{transform:scale(1.08)}
.mos span{position:relative;background:#fff;color:#43121f;padding:7px 12px;font-weight:700;font-size:14px;line-height:1.35}.mos a:focus-visible{outline-offset:-6px;z-index:1}
.list{background:#fff;padding-block:80px}.list ul{margin-top:34px}.list li{display:grid;grid-template-columns:1.1fr 1fr;gap:4px 40px;padding-block:22px;border-top:1px solid #43121f40;scroll-margin-top:60px;align-items:baseline}.list h3{font-size:clamp(22px,2.4vw,30px)}.list li:target{background:linear-gradient(90deg,#efc9bb,#fff)}
.work{background:#43121f;color:#fff;padding-block:80px}.ph{margin-top:34px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;align-items:end}.ph div{height:300px;background:#8c2438;border-radius:200px 200px 0 0;display:grid;place-items:center;padding:20px;text-align:center}.ph div:nth-child(2){height:380px;background:#c9654a}
.how{padding-block:80px}.how ol{margin-top:34px;display:grid;grid-template-columns:1fr 1fr;gap:34px 60px}.how h3{font-size:24px}
.quote{background:#fff;padding-block:80px;display:grid;grid-template-columns:1fr 1.4fr;gap:50px}.quote p{margin:16px 0}.quote input,.quote select,.quote textarea{border-width:0 0 2px;border-color:#43121f;background:#fbf0ec}
.foot{padding-block:36px;display:grid;gap:6px;justify-items:start;font-size:14px}
@media(max-width:960px){.hero,.quote{grid-template-columns:1fr}.hero .t{padding:30px 20px}.mos{grid-auto-rows:150px}}
@media(max-width:640px){.mos span{font-size:12px;padding:5px 7px}.list li,.how ol,.ph{grid-template-columns:1fr}.ph div,.ph div:nth-child(2){height:220px}}
@endsection
@php
    $short = ['air_conditioning' => 'Climatisation', 'electromechanical' => 'Équipements', 'plumbing' => 'Plomberie', 'electrical' => 'Électricité', 'tiling' => 'Carrelage', 'carpentry' => 'Bois et parquet', 'wallpaper' => 'Papier peint', 'ceilings' => 'Faux plafonds', 'plaster' => 'Plâtre'];
@endphp
@section('body')
@include('prototypes.nav')
<section class="hero"><div class="t"><h1>Neuf métiers, une même exigence de finition</h1><p>Installation, maintenance et aménagement intérieur à Dubaï.</p><div class="row"><a class="btn main" href="#devis">Demander un devis</a><a class="btn" href="{{ $wa }}">WhatsApp</a></div></div>
<div class="mos">
@foreach (['tiling', 'plumbing', 'wallpaper', 'air_conditioning', 'carpentry', 'electrical', 'plaster', 'electromechanical', 'ceilings'] as $s)
<a href="#{{ $s }}"><svg viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
@switch($s)
@case('tiling')<rect width="200" height="200" fill="#f7efe6"/>@foreach ([0, 100] as $x)@foreach ([0, 100] as $y)<g transform="translate({{ $x }} {{ $y }})"><path d="M50 4L64 36L96 50L64 64L50 96L36 64L4 50L36 36Z" fill="#1f6f78"/><path d="M50 30L70 50L50 70L30 50Z" fill="#f2b84b"/><path d="M0 0h24L0 24zM100 0v24L76 0zM0 100V76l24 24zM100 100H76l24-24z" fill="#8c2438"/></g>@endforeach @endforeach @break
@case('plumbing')<rect width="200" height="200" fill="#f4dccf"/>@foreach ([20, 82, 144] as $x)<rect x="{{ $x }}" width="38" height="200" fill="#a9512f"/><rect x="{{ $x + 6 }}" width="11" height="200" fill="#eda37d"/><rect x="{{ $x - 6 }}" y="{{ $x * 0.6 + 24 }}" width="50" height="26" fill="#7d3519"/><rect x="{{ $x + 2 }}" y="{{ $x * 0.6 + 24 }}" width="13" height="26" fill="#d9784d"/>@endforeach @break
@case('wallpaper')<rect width="200" height="200" fill="#24483f"/>@foreach (range(0, 3) as $r)@foreach (range(0, 3) as $c)<g transform="translate({{ $c * 60 + ($r % 2) * 30 - 6 }} {{ $r * 56 + 8 }})"><path d="M10 44Q-12 20 10 0Q32 20 10 44" fill="#8fb98f"/><path d="M10 44Q14 22 34 20Q34 42 10 44M10 44Q6 22 -14 20Q-14 42 10 44" fill="#e8a08e"/></g>@endforeach @endforeach @break
@case('air_conditioning')<rect width="200" height="200" fill="#b9cbd3"/>@foreach (range(0, 190, 32) as $y)<path d="M0 {{ $y }}h200v13H0z" fill="#eef4f6"/><path d="M0 {{ $y + 13 }}h200v7H0z" fill="#6d8792"/>@endforeach @break
@case('carpentry')<rect width="200" height="200" fill="#8a4b22"/>@foreach (range(-1, 5) as $i)@foreach ([0, 100] as $x)<path d="M{{ $x }} {{ $i * 42 + 48 }}l50-48v38l-50 48z" fill="{{ $i % 2 ? '#c98346' : '#b56f35' }}"/><path d="M{{ $x + 50 }} {{ $i * 42 }}l50 48v38l-50-48z" fill="{{ $i % 2 ? '#d99a5b' : '#c58145' }}"/>@endforeach @endforeach @break
@case('electrical')<rect width="200" height="200" fill="#f2b84b"/><g fill="none" stroke-width="14"><path d="M-10 40C80 40 60 150 210 150" stroke="#8c2438"/><path d="M-10 66C70 66 50 176 210 176" stroke="#24483f"/><path d="M-10 14C90 14 70 124 210 124" stroke="#fff"/></g>@break
@case('plaster')<rect width="200" height="200" fill="#f3e9e2"/><g fill="none" stroke="#dccabf" stroke-width="16">@foreach ([40, 85, 130] as $r)<path d="M{{ 200 - $r }} 200A{{ $r }} {{ $r }} 0 0 1 200 {{ 200 - $r }}"/><path d="M{{ $r }} 0A{{ $r }} {{ $r }} 0 0 1 0 {{ $r }}"/>@endforeach</g>@break
@case('electromechanical')<rect width="200" height="200" fill="#43121f"/><circle cx="100" cy="92" r="74" fill="#c9654a"/><g transform="translate(100 92)" fill="#efc9bb">@foreach (range(0, 300, 60) as $a)<path transform="rotate({{ $a }})" d="M0 0Q34 -20 22 -64Q-10 -58 0 0"/>@endforeach</g><circle cx="100" cy="92" r="15" fill="#43121f"/>@break
@case('ceilings')<rect width="200" height="200" fill="#d8cfe0"/><path d="M0 0L60 70H140L200 0z" fill="#fff"/><path d="M0 0L60 70V200H0zM200 0L140 70V200h60z" fill="#b9aac6"/><path d="M34 8h132L128 52H72z" fill="#f7d98f"/><path d="M60 70h80v130H60z" fill="#e8e1ee"/>@break
@endswitch
</svg><span>{{ $short[$s] }}</span></a>
@endforeach
</div></section>
<section class="list w" id="services"><h2>Nos services</h2><ul>@foreach (config('company.services') as $s)<li id="{{ $s }}"><h3>{{ __("site.services.$s") }}</h3><p>{{ $desc[$s] }}</p></li>@endforeach</ul></section>
<section class="work w" id="realisations"><h2>Réalisations</h2><div class="ph"><div>Photo à venir</div><div>Photo à venir</div><div>Photo à venir</div></div></section>
<section class="how w" id="methode"><h2>Notre façon de travailler</h2><ol>@foreach ($steps as [$t, $d])<li><h3>{{ $t }}</h3><p>{{ $d }}</p></li>@endforeach</ol></section>
<section class="quote w" id="devis"><div><h2>Demander un devis</h2><p>Décrivez vos travaux, même en quelques mots.</p><a class="btn" href="{{ $tel }}">{{ config('company.phone_display') }}</a></div>@include('prototypes.form')</section>
@include('prototypes.foot')
@endsection
