<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Prototype @yield('name')</title>
<link rel="stylesheet" href="https://fonts.bunny.net/css?family=@yield('fonts')&display=swap">
<style>
*{box-sizing:border-box;min-width:0}html{scroll-behavior:smooth}
body{margin:0;font-size:16px;line-height:1.6;overflow-x:clip}
h1,h2,h3,p,ul,ol{margin:0;padding:0}ul,ol{list-style:none}a{color:inherit}svg{display:block}
h1,h2{line-height:1.1;text-wrap:balance}h1{font-size:clamp(34px,4.6vw,60px)}h2{font-size:clamp(27px,3.2vw,42px)}h3{font-size:19px;line-height:1.3}
.w{padding-inline:max(20px,calc((100vw - 1200px)/2))}
.btn{display:inline-block;padding:13px 24px;font:inherit;font-weight:600;text-decoration:none;border:2px solid;cursor:pointer}
.row{display:flex;flex-wrap:wrap;gap:12px}
.top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px 28px;padding-block:14px}
.top b{font-size:19px}.top nav{display:flex;flex-wrap:wrap;gap:0 22px}.top nav a{padding:10px 0;text-decoration:none;font-size:15px}.top nav a:hover{text-decoration:underline;text-underline-offset:6px}
form{display:grid;grid-template-columns:1fr 1fr;gap:18px}form .f{grid-column:1/-1}
label{display:grid;gap:6px;font-weight:600;font-size:15px}
input,select,textarea{font:inherit;font-weight:400;font-size:16px;width:100%;padding:12px;border:1px solid;border-radius:0;background:#fff;color:#111}
:focus-visible{outline:3px solid currentColor;outline-offset:3px}
.pick{position:sticky;top:0;z-index:9;display:flex;gap:4px 18px;flex-wrap:wrap;background:#111;color:#fff;font:14px/1.4 system-ui;padding:9px 20px}.pick a[aria-current]{font-weight:700;text-decoration:none}
@media(max-width:640px){form{grid-template-columns:1fr}.pick span{display:none}}
@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}
@yield('css')
</style>
</head>
<body>
<div class="pick"><span>Prototypes :</span>
@foreach (['mur' => '1. Le mur ouvert', 'appartement' => "2. L'appartement", 'matieres' => '3. Les matières'] as $k => $v)
<a href="/prototypes/{{ $k }}" @if (request()->is("prototypes/$k")) aria-current="page" @endif>{{ $v }}</a>
@endforeach
</div>
@yield('body')
<script>
document.querySelector('form')?.addEventListener('submit', e => { e.preventDefault(); document.getElementById('sent').textContent = "Prototype : rien n'est envoyé pour l'instant."; });
</script>
@yield('js')
</body>
</html>
