@if ($errors->any())
    <div class="err-box"><strong>Corrige los siguientes errores:</strong>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<label for="nombre">Nombre</label>
<input id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}">
@error('nombre')<div class="error">{{ $message }}</div>@enderror

<label for="descripcion">Descripción</label>
<textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
@error('descripcion')<div class="error">{{ $message }}</div>@enderror

<label for="precio">Precio</label>
<input id="precio" name="precio" value="{{ old('precio', $producto->precio ?? '') }}">
@error('precio')<div class="error">{{ $message }}</div>@enderror

<label for="stock">Stock</label>
<input id="stock" name="stock" value="{{ old('stock', $producto->stock ?? '') }}">
@error('stock')<div class="error">{{ $message }}</div>@enderror

<label>Categorías</label>
@php($sel = old('categorias', isset($producto) ? $producto->categorias->pluck('id')->all() : []))
@foreach ($categorias as $c)
    <label style="font-weight:normal">
        <input type="checkbox" name="categorias[]" value="{{ $c->id }}" @checked(in_array($c->id, $sel))> {{ $c->nombre }}
    </label>
@endforeach
@error('categorias')<div class="error">{{ $message }}</div>@enderror
@error('categorias.*')<div class="error">{{ $message }}</div>@enderror

<label for="imagenes">Imágenes (múltiples, JPG/PNG/WEBP, máx. 2 MB c/u)</label>
<input id="imagenes" name="imagenes[]" type="file" multiple accept="image/*">
@error('imagenes')<div class="error">{{ $message }}</div>@enderror
@foreach ($errors->get('imagenes.*') as $msgs)
    @foreach ($msgs as $m)<div class="error">{{ $m }}</div>@endforeach
@endforeach
