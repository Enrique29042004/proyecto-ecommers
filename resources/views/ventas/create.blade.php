@extends('layouts.app')
@section('titulo', 'Comprar')
@section('contenido')
<div class="card">
    <h2>Comprar: {{ $producto->nombre }}</h2>
    <p>Precio ${{ number_format($producto->precio, 2) }} · Disponibles: {{ $producto->stock }}</p>

    <form method="POST" action="{{ route('ventas.store', $producto) }}" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
            <div class="err-box"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <label for="cantidad">Cantidad</label>
        <input id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}">
        @error('cantidad')<div class="error">{{ $message }}</div>@enderror

        <label for="ticket">Comprobante de pago (JPG, PNG o PDF, máx. 4 MB)</label>
        <input id="ticket" name="ticket" type="file">
        @error('ticket')<div class="error">{{ $message }}</div>@enderror

        <p><button class="btn verde">Registrar compra</button> <a href="{{ route('productos.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
