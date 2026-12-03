@extends('layouts.app')
@section('titulo', 'Venta #'.$venta->id)
@section('contenido')
<div class="card">
    <h2>Venta #{{ $venta->id }} <span class="badge {{ $venta->estado }}">{{ $venta->estado }}</span></h2>
    <p>Producto: <strong>{{ $venta->producto->nombre }}</strong> × {{ $venta->cantidad }} = ${{ number_format($venta->total, 2) }}</p>
    <p>Comprador: {{ $venta->comprador->name }} ({{ $venta->comprador->email }})</p>
    <p>Vendedor: {{ $venta->producto->vendedor->name }}</p>
    @if ($venta->validador)<p>Validada por {{ $venta->validador->name }} el {{ $venta->validada_en->format('d/m/Y H:i') }}</p>@endif

    @can('verTicket', $venta)
        <a class="btn gris" href="{{ route('ventas.ticket', $venta) }}" target="_blank">Ver ticket</a>
    @endcan
    @can('validar', $venta)
        <form class="inline" method="POST" action="{{ route('ventas.validar', $venta) }}">
            @csrf @method('PATCH') <button class="btn verde">Validar venta</button>
        </form>
    @endcan
    <a href="{{ route('ventas.index') }}">Volver</a>
</div>
@endsection
