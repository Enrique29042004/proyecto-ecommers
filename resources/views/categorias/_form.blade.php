@if ($errors->any())
    <div class="err-box"><strong>Corrige los siguientes errores:</strong>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
<label for="nombre">Nombre</label>
<input id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}">
@error('nombre')<div class="error">{{ $message }}</div>@enderror

<label for="descripcion">Descripción</label>
<input id="descripcion" name="descripcion" value="{{ old('descripcion', $categoria->descripcion ?? '') }}">
@error('descripcion')<div class="error">{{ $message }}</div>@enderror
