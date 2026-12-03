@if ($errors->any())
    <div class="err-box"><strong>Corrige los siguientes errores:</strong>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
<label for="name">Nombre</label>
<input id="name" name="name" value="{{ old('name', $usuario->name ?? '') }}">
<label for="username">Usuario</label>
<input id="username" name="username" value="{{ old('username', $usuario->username ?? '') }}">
<label for="email">Correo</label>
<input id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}">
<label for="password">Contraseña @isset($usuario)(dejar vacío para no cambiar)@endisset</label>
<input id="password" name="password" type="password">
@can('create', App\Models\Usuario::class)
<label for="role">Rol</label>
<select id="role" name="role">
    @foreach (['administrador', 'gerente', 'cliente'] as $r)
        <option value="{{ $r }}" @selected(old('role', $usuario->role ?? 'cliente') === $r)>{{ $r }}</option>
    @endforeach
</select>
@else
<input type="hidden" name="role" value="{{ $usuario->role }}">
@endcan
