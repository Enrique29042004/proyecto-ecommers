@extends('layouts.app')
@section('titulo', 'Usuarios')
@section('contenido')
<div style="display:flex;justify-content:space-between;align-items:center">
    <h2>Usuarios</h2>
    @can('create', App\Models\Usuario::class)
        <a class="btn" href="{{ route('usuarios.create') }}">Nuevo usuario</a>
    @endcan
</div>
<div class="card">
<table>
    <tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th></th></tr>
    @foreach ($usuarios as $u)
    <tr>
        <td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td>
        <td>
            @can('update', $u)<a class="btn gris" href="{{ route('usuarios.edit', $u) }}">Editar</a>@endcan
            @can('delete', $u)
            <form class="inline" method="POST" action="{{ route('usuarios.destroy', $u) }}" onsubmit="return confirm('¿Eliminar usuario?')">
                @csrf @method('DELETE') <button class="btn rojo">Eliminar</button>
            </form>
            @endcan
        </td>
    </tr>
    @endforeach
</table>
</div>
@endsection
