@extends('layouts.app')
@section('titulo', 'Nueva categoría')
@section('contenido')
<div class="card">
    <h2>Nueva categoría</h2>
    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf
        @include('categorias._form')
        <p><button class="btn">Guardar</button> <a href="{{ route('categorias.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
