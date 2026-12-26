@extends('prototypes.base')
@section('name', "2, l'appartement")
@section('fonts', 'readex-pro:400,600,700')
@php
    $spots = ['air_conditioning' => [22, 13], 'ceilings' => [46, 24], 'wallpaper' => [15, 45], 'electrical' => [53.5, 47], 'carpentry' => [44, 60], 'plaster' => [60.5, 34], 'tiling' => [90, 42], 'plumbing' => [74, 58], 'electromechanical' => [92.9, 79]];
@endphp
@section('css')
body{font-family:"Readex Pro",sans-serif;background:#fff;color:#1c2340}
.intro{padding-block:34px 26px;display:grid;grid-template-columns:1.3fr 1fr;gap:20px 50px;align-items:end}.intro p{font-size:18px;margin-bottom:18px}
.main{background:#1c2340;border-color:#1c2340;color:#fff}.main:hover{background:#e4472b;border-color:#e4472b}.btn{border-radius:10px}
.stage{background:#ffc83d;overflow-x:auto}.scene{position:relative;max-width:1440px;min-width:920px;margin:auto}.scene svg{width:100%;height:auto}
.scene button{position:absolute;width:44px;height:44px;margin:-22px;border-radius:50%;border:4px solid #fff;background:#e4472b;cursor:pointer;box-shadow:0 3px 0 #1c234055;transition:transform .15s;padding:0;color:#fff;font:700 22px/1 system-ui}
.scene button:hover{transform:scale(1.12)}.scene button[aria-pressed=true]{background:#1c2340;transform:scale(1.25)}
.panel{background:#1c2340;color:#fff;padding-block:28px;display:grid;grid-template-columns:1fr 1.3fr auto;gap:12px 40px;align-items:center;min-height:130px}.panel h2{font-size:26px}
.panel .btn{background:#ffc83d;border-color:#ffc83d;color:#1c2340}
.all{padding-block:70px}.all ul{margin-top:28px;display:flex;flex-wrap:wrap;gap:10px}.all button{font:inherit;color:inherit;font-weight:600;padding:12px 20px;border:2px solid #1c2340;border-radius:99px;background:#fff;cursor:pointer;text-align:start}.all button:hover,.all button[aria-pressed=true]{background:#1c2340;color:#fff}
.work{background:#bfe6e4;padding-block:70px}.ph{margin-top:30px;display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.ph div{height:240px;background:#fff;border-radius:16px;display:grid;place-items:center;padding:16px}
.how{padding-block:70px}.how ol{margin-top:30px;display:grid;grid-template-columns:repeat(4,1fr);gap:30px;counter-reset:n}.how li{counter-increment:n}.how li::before{content:counter(n);display:grid;place-items:center;width:46px;height:46px;border-radius:50%;background:#e4472b;color:#fff;font-weight:700;font-size:20px;margin-bottom:14px}
.quote{background:#ffc83d;padding-block:70px;display:grid;grid-template-columns:1fr 1.4fr;gap:50px}.quote p{margin:16px 0}.quote input,.quote select,.quote textarea{border-radius:10px;border-color:#1c2340}
.foot{background:#1c2340;color:#fff;padding-block:34px;display:grid;gap:6px;justify-items:start;font-size:14px}
@media(max-width:860px){.intro,.panel,.quote,.ph{grid-template-columns:1fr}.panel{justify-items:start}.how ol{grid-template-columns:1fr 1fr}.ph div{height:150px}}
@media(max-width:480px){.how ol{grid-template-columns:1fr}}
@endsection
@section('body')
@include('prototypes.nav')
<section class="intro w"><h1>Touchez ce qu'il faut réparer, poser ou refaire</h1><div><p>Une seule entreprise pour toutes les pièces de votre logement ou bureau à Dubaï.</p><div class="row"><a class="btn main" href="#devis">Demander un devis</a><a class="btn" href="{{ $wa }}">WhatsApp</a></div></div></section>
<div class="stage" id="services" tabindex="0" aria-label="Appartement en coupe"><div class="scene">
<svg viewBox="0 0 1200 560" aria-hidden="true">
<rect width="1200" height="560" fill="#ffc83d"/><path d="M0 560V430h60v-90h50v60h40v160zM1200 560V380h-40v-70h-34v250z" fill="#f0ad1c"/>
<rect x="70" y="30" width="1080" height="500" fill="#1c2340"/><rect x="86" y="46" width="1048" height="74" fill="#39436e"/>
{{-- gaine de climatisation --}}<rect x="86" y="62" width="620" height="36" fill="#c9d3dc"/><rect x="86" y="62" width="620" height="10" fill="#eef3f6"/><g fill="#8d9bab">@foreach (range(150, 670, 65) as $x)<rect x="{{ $x }}" y="58" width="7" height="44"/>@endforeach<rect x="236" y="98" width="58" height="30"/></g>
{{-- salon --}}<rect x="86" y="128" width="604" height="352" fill="#f7e6d0"/><rect x="86" y="128" width="190" height="352" fill="#2f8f8b"/>
<g fill="#8fd0c6">@foreach (range(0, 6) as $r)@foreach (range(0, 3) as $c)<path d="M{{ 104 + $c * 46 + ($r % 2) * 20 }} {{ 160 + $r * 48 }}q12-22 0-28q-12 6 0 28"/>@endforeach @endforeach</g>
<rect x="86" y="128" width="1048" height="12" fill="#fff"/><rect x="240" y="124" width="50" height="14" fill="#8d9bab"/>
<rect x="86" y="480" width="604" height="34" fill="#b86b35"/><g stroke="#8c4a20" stroke-width="3">@foreach (range(140, 680, 90) as $x)<path d="M{{ $x }} 480l-22 34"/>@endforeach</g>
<path d="M400 140v64" stroke="#1c2340" stroke-width="4"/><path d="M362 236q4-34 38-34t38 34z" fill="#e4472b"/><path d="M362 236h76l70 244H292z" fill="#fff" opacity=".35"/>
<path d="M130 480v-70q0-22 22-22h180q22 0 22 22v70z" fill="#e4472b"/><path d="M116 480v-44q0-14 16-14t16 14v14h188v-14q0-14 16-14t16 14v44z" fill="#b8321a"/>
<rect x="476" y="250" width="106" height="230" fill="#a35a2a"/><rect x="484" y="258" width="90" height="222" fill="#cf8447"/><g fill="#b46c35"><rect x="496" y="272" width="66" height="84"/><rect x="496" y="372" width="66" height="92"/></g><circle cx="562" cy="366" r="5" fill="#ffc83d"/>
<rect x="626" y="246" width="34" height="42" rx="4" fill="#fff" stroke="#c9b79c" stroke-width="3"/><rect x="638" y="258" width="10" height="18" fill="#c9b79c"/>
{{-- cloison --}}<rect x="690" y="128" width="26" height="386" fill="#fff"/><path d="M690 128h36v90l-14 26 8 20-16 30-14-4z" fill="#e3d3bd"/>
{{-- salle de bain --}}<rect x="716" y="140" width="418" height="374" fill="#d3efee"/><g stroke="#fff" stroke-width="4">@foreach (range(764, 1100, 48) as $x)<path d="M{{ $x }} 140V480"/>@endforeach @foreach (range(188, 476, 48) as $y)<path d="M716 {{ $y }}h418"/>@endforeach</g>
<rect x="716" y="480" width="418" height="34" fill="#5aa9a8"/><rect x="840" y="190" width="100" height="120" rx="50" fill="#fff"/><rect x="850" y="200" width="80" height="100" rx="40" fill="#a9d9e8"/>
<path d="M820 350h140q-4 50-50 50h-40q-46 0-50-50z" fill="#fff"/><path d="M890 350v-24q0-10 18-10v10" fill="none" stroke="#8d9bab" stroke-width="8"/><path d="M890 400v40q0 16 16 16t16-16V480" fill="none" stroke="#8d9bab" stroke-width="10"/><path d="M984 480v-44h112v44z" fill="#fff"/><path d="M984 436h112v10H984z" fill="#c9d3dc"/>
<rect x="1096" y="404" width="38" height="76" fill="#39436e"/><circle cx="1115" cy="442" r="13" fill="#ffc83d"/><path d="M1115 404V140" stroke="#e4472b" stroke-width="7"/>
</svg>
@foreach ($spots as $s => [$x, $y])<button type="button" data-s="{{ $s }}" style="left:{{ $x }}%;top:{{ $y }}%" aria-label="{{ __("site.services.$s") }}" title="{{ __("site.services.$s") }}">+</button>@endforeach
</div></div>
<div class="panel w" role="status"><h2 id="pt">{{ __('site.services.plumbing') }}</h2><p id="pd">{{ $desc['plumbing'] }}</p><a class="btn" href="#devis">Devis pour ce service</a></div>
<section class="all w"><h2>Ou choisissez dans la liste</h2><ul>@foreach (config('company.services') as $s)<li><button type="button" data-s="{{ $s }}">{{ __("site.services.$s") }}</button></li>@endforeach</ul></section>
<section class="work w" id="realisations"><h2>Chantiers récents</h2><div class="ph"><div>Photo à venir</div><div>Photo à venir</div><div>Photo à venir</div></div></section>
<section class="how w" id="methode"><h2>Comment ça se passe</h2><ol>@foreach ($steps as [$t, $d])<li><h3>{{ $t }}</h3><p>{{ $d }}</p></li>@endforeach</ol></section>
<section class="quote w" id="devis"><div><h2>Votre demande</h2><p>Le service touché dans l'appartement est déjà sélectionné ici.</p><a class="btn" href="{{ $tel }}">{{ config('company.phone_display') }}</a></div>@include('prototypes.form')</section>
@include('prototypes.foot')
@endsection
@section('js')
<script>
{
const data = @json(collect($desc)->map(fn ($d, $s) => ['t' => __("site.services.$s"), 'd' => $d]));
const all = document.querySelectorAll('[data-s]');
const show = s => {
    all.forEach(b => b.setAttribute('aria-pressed', b.dataset.s === s));
    document.getElementById('pt').textContent = data[s].t;
    document.getElementById('pd').textContent = data[s].d;
    document.getElementById('service').value = s;
};
all.forEach(b => b.addEventListener('click', () => { show(b.dataset.s); if (b.closest('.all')) document.querySelector('.panel').scrollIntoView({ block: 'center' }); }));
show('plumbing');
}
</script>
@endsection
