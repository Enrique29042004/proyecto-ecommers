@extends('layouts.app')
@section('titulo', $producto->nombre)
@section('contenido')
<div class="card">
    <h2>{{ $producto->nombre }}</h2>
    <div class="galeria">
        @foreach ($producto->imagenes as $img)
            <img src="{{ $img->url() }}" alt="{{ $producto->nombre }}">
        @endforeach
    </div>
    <p>{{ $producto->descripcion }}</p>
    <p><strong>${{ number_format($producto->precio, 2) }}</strong> · Stock: {{ $producto->stock }}</p>
    <p>Categorías: {{ $producto->categorias->pluck('nombre')->join(', ') }}</p>
    <p>Vendedor: {{ $producto->vendedor->name }}</p>

    @can('comprar', $producto)
        <a class="btn verde" href="{{ route('ventas.create', $producto) }}">Comprar</a>
    @endcan
    @can('update', $producto)
        <a class="btn gris" href="{{ route('productos.edit', $producto) }}">Editar</a>
    @endcan
    <a href="{{ route('productos.index') }}">Volver</a>
</div>
@endsection
