@extends('layouts.app')
@section('titulo', 'Editar categoría')
@section('contenido')
<div class="card">
    <h2>Editar categoría</h2>
    <form method="POST" action="{{ route('categorias.update', $categoria) }}">
        @csrf @method('PUT')
        @include('categorias._form')
        <p><button class="btn">Actualizar</button> <a href="{{ route('categorias.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
