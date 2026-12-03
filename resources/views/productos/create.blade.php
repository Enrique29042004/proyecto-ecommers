@extends('layouts.app')
@section('titulo', 'Nuevo producto')
@section('contenido')
<div class="card">
    <h2>Nuevo producto</h2>
    <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
        @csrf
        @include('productos._form')
        <p><button class="btn">Guardar</button> <a href="{{ route('productos.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
