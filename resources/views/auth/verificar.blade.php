@extends('layouts.app')
@section('titulo', 'Verificación en dos pasos')
@section('contenido')
<div class="card" style="max-width:420px;margin:40px auto">
    <h2>Verificación en dos pasos</h2>
    <p>Ingresa el código de 6 dígitos que enviamos a tu correo.</p>
    <form method="POST" action="{{ route('2fa.verificar') }}">
        @csrf
        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus>
        @error('codigo')<div class="error">{{ $message }}</div>@enderror
        <p><button class="btn">Verificar</button> <a href="{{ route('login') }}">Volver</a></p>
    </form>
</div>
@endsection
