@extends('layouts.app')
@section('titulo', 'Nuevo usuario')
@section('contenido')
<div class="card">
    <h2>Nuevo usuario</h2>
    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf
        @include('usuarios._form')
        <p><button class="btn">Guardar</button> <a href="{{ route('usuarios.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
