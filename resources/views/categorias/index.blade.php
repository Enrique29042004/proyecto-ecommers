@extends('layouts.app')
@section('titulo', 'Categorías')
@section('contenido')
<div style="display:flex;justify-content:space-between;align-items:center">
    <h2>Categorías</h2>
    @can('create', App\Models\Categoria::class)
        <a class="btn" href="{{ route('categorias.create') }}">Nueva categoría</a>
    @endcan
</div>
<div class="card">
<table>
    <tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th></th></tr>
    @foreach ($categorias as $c)
    <tr>
        <td>{{ $c->nombre }}</td><td>{{ $c->descripcion }}</td><td>{{ $c->productos_count }}</td>
        <td>
            @can('update', $c)<a class="btn gris" href="{{ route('categorias.edit', $c) }}">Editar</a>@endcan
            @can('delete', $c)
            <form class="inline" method="POST" action="{{ route('categorias.destroy', $c) }}" onsubmit="return confirm('¿Eliminar?')">
                @csrf @method('DELETE') <button class="btn rojo">Eliminar</button>
            </form>
            @endcan
        </td>
    </tr>
    @endforeach
</table>
</div>
@endsection
