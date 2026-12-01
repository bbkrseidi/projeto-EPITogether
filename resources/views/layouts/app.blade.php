<!doctype html>
<html lang="pt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>EpiTogether</title>
<style>body{font-family:system-ui,sans-serif;max-width:720px;margin:1rem auto;padding:0 1rem}nav a{margin-right:.8rem}label{display:block;margin:.6rem 0 .2rem}input,select,textarea{width:100%;padding:.4rem;box-sizing:border-box}button{margin-top:.8rem;padding:.5rem 1rem}.erro{color:#b00}.ok{color:#070}table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #ddd;padding:.3rem;text-align:left}.sos{background:#c00;color:#fff;border:0;padding:.6rem 1rem;text-decoration:none;display:inline-block}</style>
</head><body>
<nav>@auth<a href="{{ route('inicio') }}">Início</a><a href="{{ route('perfil') }}">Perfil</a>
<form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button>Sair</button></form>@endauth</nav>
@if(session('status'))<p class="ok">{{ session('status') }}</p>@endif
@if($errors->any())<ul class="erro">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
@yield('conteudo')
</body></html>
