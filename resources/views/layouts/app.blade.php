<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Tienda') · Mini E-commerce</title>
    <style>
        :root { --azul:#1f4e8c; --gris:#f3f4f6; --borde:#d1d5db; --rojo:#b91c1c; --verde:#15803d; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin:0; background:var(--gris); color:#111827; }
        nav { background:var(--azul); padding:12px 24px; display:flex; gap:16px; align-items:center; flex-wrap:wrap; }
        nav a, nav button { color:#fff; text-decoration:none; background:none; border:0; font:inherit; cursor:pointer; }
        nav .sp { flex:1; }
        main { max-width:1000px; margin:24px auto; padding:0 16px; }
        .card { background:#fff; border:1px solid var(--borde); border-radius:8px; padding:20px; margin-bottom:16px; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:8px; border-bottom:1px solid var(--borde); font-size:14px; }
        label { display:block; margin:12px 0 4px; font-weight:600; }
        input, textarea, select { width:100%; padding:8px; border:1px solid var(--borde); border-radius:6px; font:inherit; }
        input[type=checkbox] { width:auto; }
        .btn { display:inline-block; background:var(--azul); color:#fff; padding:8px 14px; border-radius:6px; border:0; cursor:pointer; text-decoration:none; font-size:14px; }
        .btn.rojo { background:var(--rojo); } .btn.verde { background:var(--verde); } .btn.gris { background:#6b7280; }
        .error { color:var(--rojo); font-size:13px; margin-top:4px; }
        .ok { background:#dcfce7; border:1px solid #86efac; padding:10px; border-radius:6px; margin-bottom:16px; }
        .err-box { background:#fee2e2; border:1px solid #fca5a5; padding:10px; border-radius:6px; margin-bottom:16px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:16px; }
        .grid img, .galeria img { width:100%; height:150px; object-fit:cover; border-radius:6px; }
        .galeria { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:10px; }
        .badge { padding:2px 8px; border-radius:99px; font-size:12px; background:#e5e7eb; }
        .badge.validada { background:#dcfce7; } .badge.pendiente { background:#fef3c7; }
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .stat { font-size:32px; font-weight:700; }
        form.inline { display:inline; }
    </style>
</head>
<body>
@auth
<nav>
    <strong style="color:#fff">Mini E-commerce</strong>
    <a href="{{ route('productos.index') }}">Productos</a>
    @can('viewAny', App\Models\Categoria::class)
        <a href="{{ route('categorias.index') }}">Categorías</a>
    @endcan
    <a href="{{ route('ventas.index') }}">Ventas</a>
    @can('viewAny', App\Models\Usuario::class)
        <a href="{{ route('usuarios.index') }}">Usuarios</a>
    @endcan
    @can('verDashboard', App\Models\Usuario::class)
        <a href="{{ route('dashboard') }}">Dashboard</a>
    @endcan
    <span class="sp"></span>
    <span style="color:#fff">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
    <form method="POST" action="{{ route('logout') }}" class="inline">@csrf <button>Salir</button></form>
</nav>
@endauth
<main>
    @if (session('status'))<div class="ok">{{ session('status') }}</div>@endif
    @yield('contenido')
</main>
</body>
</html>
