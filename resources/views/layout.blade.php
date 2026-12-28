<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Arsip Surat</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--tinta:#14213d;--map:#f2b134;--stempel:#c8402f;--kertas:#eef1f7;--garis:#d8deea}
*{box-sizing:border-box}
body{margin:0;font-family:Figtree,sans-serif;background:var(--kertas);color:var(--tinta)}
h1,h2,.angka,.merek{font-family:'Bricolage Grotesque',sans-serif;margin:0 0 14px}
a{color:var(--tinta);font-weight:600}
nav{background:var(--tinta);padding:14px 24px;display:flex;gap:20px;align-items:center;flex-wrap:wrap}
nav a,.merek{color:#fff;text-decoration:none;margin:0}
.merek{font-size:20px;margin-right:auto}
main{max-width:1040px;margin:30px auto;padding:0 16px}
.btn,button{background:var(--map);color:var(--tinta);border:0;border-radius:8px;padding:10px 18px;font:600 15px Figtree,sans-serif;cursor:pointer;text-decoration:none;display:inline-block}
.merah{background:var(--stempel);color:#fff;padding:6px 12px}
input,select{width:100%;padding:10px;margin:5px 0 12px;border:1px solid var(--garis);border-radius:8px;font:inherit}
input[type=checkbox]{width:auto}
.kartu{background:#fff;border:1px solid var(--garis);border-radius:0 14px 14px 14px;padding:20px}
.map{margin-top:26px;position:relative}
.map::before{content:"";position:absolute;top:-13px;left:-1px;width:90px;height:13px;border-radius:10px 10px 0 0;background:var(--map)}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px}
.angka{font-size:46px;display:block;margin:0}
.grafik{display:flex;gap:14px;height:170px;align-items:flex-end;text-align:center}
.grafik div{flex:1}.grafik i{display:block;background:var(--tinta);border-radius:6px 6px 0 0;min-height:3px}
.filter{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;align-items:center}
.tabel{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:11px 8px;border-bottom:1px solid var(--garis)}
td form{display:inline}
.cap{border:2px solid var(--stempel);color:var(--stempel);border-radius:6px;padding:2px 8px;font-weight:600;display:inline-block;transform:rotate(-4deg)}
.cap.masuk{border-color:#1f7a5c;color:#1f7a5c}
.sempit{max-width:440px;margin:50px auto}
.ok{color:#1f7a5c}.err{color:var(--stempel)}
</style>
</head>
<body>
@auth
<nav>
  <span class="merek">Arsip Surat</span>
  <a href="{{ route('dashboard') }}">Dashboard</a>
  <a href="{{ route('letters.index') }}">Daftar surat</a>
  <a href="{{ route('letters.create') }}">Arsipkan surat</a>
  <form method="post" action="{{ route('logout') }}">@csrf <button>Keluar</button></form>
</nav>
@endauth
<main>
  @if (session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
  @foreach ($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
  @yield('isi')
</main>
</body>
</html>
