@extends('layouts.app')
@section('titulo', 'Editar producto')
@section('contenido')
<div class="card">
    <h2>Editar producto</h2>

    <div class="galeria">
        @foreach ($producto->imagenes as $img)
            <div>
                <img src="{{ $img->url() }}" alt="">
                <form method="POST" action="{{ route('productos.imagenes.destroy', [$producto, $img]) }}">
                    @csrf @method('DELETE') <button class="btn rojo" style="width:100%">Quitar</button>
                </form>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('productos.update', $producto) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('productos._form')
        <p><button class="btn">Actualizar</button> <a href="{{ route('productos.index') }}">Cancelar</a></p>
    </form>
</div>
@endsection
