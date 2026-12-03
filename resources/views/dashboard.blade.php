@extends('layouts.app')
@section('titulo', 'Dashboard')
@section('contenido')
<h2>Dashboard general</h2>

<div class="stats">
    <div class="card"><div>Total de usuarios</div><div class="stat">{{ $totalUsuarios }}</div></div>
    <div class="card"><div>Total de vendedores</div><div class="stat">{{ $totalVendedores }}</div></div>
    <div class="card"><div>Total de compradores</div><div class="stat">{{ $totalCompradores }}</div></div>
</div>

<div class="card">
    <h3>Producto más vendido</h3>
    @if ($productoMasVendido)
        <p><strong>{{ $productoMasVendido->nombre }}</strong> — {{ (int) $productoMasVendido->unidades_vendidas }} unidades
           (vendedor: {{ $productoMasVendido->vendedor->name }})</p>
    @else
        <p>Sin ventas validadas.</p>
    @endif
</div>

<div class="card">
    <h3>Productos por categoría</h3>
    <table>
        <tr><th>Categoría</th><th>Productos</th></tr>
        @foreach ($productosPorCategoria as $c)
            <tr><td>{{ $c->nombre }}</td><td>{{ $c->productos_count }}</td></tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h3>Comprador más frecuente por categoría</h3>
    <table>
        <tr><th>Categoría</th><th>Comprador</th><th>Compras</th></tr>
        @foreach ($compradorPorCategoria as $fila)
            <tr><td>{{ $fila['categoria'] }}</td><td>{{ $fila['comprador'] ?? '—' }}</td><td>{{ $fila['compras'] }}</td></tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h3>Ventas por vendedor (hasManyThrough)</h3>
    <table>
        <tr><th>Vendedor</th><th>Ventas</th></tr>
        @foreach ($ventasPorVendedor as $v)
            <tr><td>{{ $v->name }}</td><td>{{ $v->ventas_como_vendedor_count }}</td></tr>
        @endforeach
    </table>
</div>
@endsection
