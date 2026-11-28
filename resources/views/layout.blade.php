<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name') }} - barber shop booking</title>
<style>
:root{--bg:#f4efe6;--ink:#1f1a14;--muted:#6f6659;--card:#fffdf8;--line:#e2d8c6;--acc:#1f3d36;--acc2:#c28a3b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font-family:system-ui,-apple-system,'Segoe UI',sans-serif;line-height:1.45}
header{background:var(--acc);color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center}
header a{color:#fff;text-decoration:none}header .logo{font-weight:700;font-size:1.2rem;letter-spacing:.02em}header nav a{opacity:.8;margin-left:16px;font-size:.9rem}
main{max-width:860px;margin:24px auto;padding:0 16px}
h1{margin:0 0 4px;font-size:1.6rem}.sub{color:var(--muted);margin:0 0 20px}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px;margin-bottom:16px}
.services{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:10px}
.svc{display:block;border:1.5px solid var(--line);border-radius:12px;padding:12px;text-decoration:none;color:inherit;background:#fff}
.svc.on{border-color:var(--acc);box-shadow:0 0 0 2px #1f3d3622}.svc b{display:block}.svc span{color:var(--muted);font-size:.85rem}
.slots{display:flex;flex-wrap:wrap;gap:8px}
.slot input{display:none}.slot span{display:inline-block;padding:8px 14px;border:1.5px solid var(--line);border-radius:999px;background:#fff;cursor:pointer}
.slot input:checked+span{background:var(--acc);color:#fff;border-color:var(--acc)}
label.f{display:block;margin:10px 0 4px;font-size:.85rem;color:var(--muted)}
input[type=text],input[type=date],input[type=password]{width:100%;padding:10px;border:1px solid var(--line);border-radius:8px;font:inherit;background:#fff}
button,.btn{display:inline-block;background:var(--acc);color:#fff;border:0;border-radius:10px;padding:11px 20px;font:inherit;font-weight:600;cursor:pointer;text-decoration:none}
button.ghost{background:none;color:#a33;border:1px solid #e0b3b3;padding:5px 12px;font-weight:500}
.err{color:#a33;font-size:.9rem;margin:6px 0}.muted{color:var(--muted)}
table{width:100%;border-collapse:collapse}td,th{padding:9px 6px;border-bottom:1px solid var(--line);text-align:left;font-size:.92rem}
.pill{padding:2px 10px;border-radius:999px;font-size:.78rem;background:#dff0e6;color:#1d5a37}.pill.cancelled{background:#f3dada;color:#8a2a2a}
.row{display:flex;gap:12px;flex-wrap:wrap;align-items:end}.row>div{flex:1;min-width:160px}
</style>
</head>
<body>
<header><a class="logo" href="{{ route('book') }}">{{ config('app.name') }}</a><nav><a href="{{ route('book') }}">Book</a><a href="{{ route('admin') }}">Shop admin</a></nav></header>
<main>@yield('content')</main>
</body>
</html>
