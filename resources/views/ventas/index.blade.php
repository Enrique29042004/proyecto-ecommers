@extends('layouts.app')
@section('titulo', 'Ventas')
@section('contenido')
<h2>Ventas</h2>
<div class="card">
<table>
    <tr><th>#</th><th>Producto</th><th>Comprador</th><th>Vendedor</th><th>Cant.</th><th>Total</th><th>Estado</th><th></th></tr>
    @forelse ($ventas as $v)
    <tr>
        <td>{{ $v->id }}</td>
        <td>{{ $v->producto->nombre }}</td>
        <td>{{ $v->comprador->name }}</td>
        <td>{{ $v->producto->vendedor->name }}</td>
        <td>{{ $v->cantidad }}</td>
        <td>${{ number_format($v->total, 2) }}</td>
        <td><span class="badge {{ $v->estado }}">{{ $v->estado }}</span></td>
        <td>
            <a class="btn gris" href="{{ route('ventas.show', $v) }}">Ver</a>
            @can('verTicket', $v)
                <a class="btn gris" href="{{ route('ventas.ticket', $v) }}" target="_blank">Ticket</a>
            @endcan
            @can('validar', $v)
                <form class="inline" method="POST" action="{{ route('ventas.validar', $v) }}">
                    @csrf @method('PATCH') <button class="btn verde">Validar</button>
                </form>
            @endcan
        </td>
    </tr>
    @empty
    <tr><td colspan="8">No hay ventas visibles para ti.</td></tr>
    @endforelse
</table>
</div>
@endsection
