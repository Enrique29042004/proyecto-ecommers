@extends('layouts.app')
@section('titulo', 'Editar usuario')
@section('contenido')
<div class="card">
    <h2>Editar usuario</h2>
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
        @csrf @method('PUT')
        @include('usuarios._form')
        <p><button class="btn">Actualizar</button> <a href="{{ route('usuarios.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
