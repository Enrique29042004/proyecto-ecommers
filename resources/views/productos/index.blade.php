@extends('layouts.app')
@section('titulo', 'Productos')
@section('contenido')
<div style="display:flex;justify-content:space-between;align-items:center">
    <h2>Productos</h2>
    @can('create', App\Models\Producto::class)
        <a class="btn" href="{{ route('productos.create') }}">Nuevo producto</a>
    @endcan
</div>

<div class="grid">
@forelse ($productos as $producto)
    <div class="card">
        @if ($producto->imagenes->first())
            <img src="{{ $producto->imagenes->first()->url() }}" alt="{{ $producto->nombre }}">
        @endif
        <h4><a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a></h4>
        <p>${{ number_format($producto->precio, 2) }} · Stock {{ $producto->stock }}</p>
        <p><small>{{ $producto->categorias->pluck('nombre')->join(', ') }} · {{ $producto->vendedor->name }}</small></p>
        @can('update', $producto)
            <a class="btn gris" href="{{ route('productos.edit', $producto) }}">Editar</a>
            <form class="inline" method="POST" action="{{ route('productos.destroy', $producto) }}"
                  onsubmit="return confirm('¿Eliminar producto?')">
                @csrf @method('DELETE') <button class="btn rojo">Eliminar</button>
            </form>
        @endcan
        @can('comprar', $producto)
            <a class="btn verde" href="{{ route('ventas.create', $producto) }}">Comprar</a>
        @endcan
    </div>
@empty
    <p>No hay productos.</p>
@endforelse
</div>
{{ $productos->links() }}
@endsection
