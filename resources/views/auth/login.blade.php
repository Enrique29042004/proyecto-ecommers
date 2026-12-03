@extends('layouts.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<div class="card" style="max-width:420px;margin:40px auto">
    <h2>Iniciar sesión</h2>
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <label for="username">Usuario</label>
        <input id="username" name="username" value="{{ old('username') }}" autofocus>
        @error('username')<div class="error">{{ $message }}</div>@enderror

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password">
        @error('password')<div class="error">{{ $message }}</div>@enderror

        <p><button class="btn">Continuar</button></p>
    </form>
</div>
@endsection
