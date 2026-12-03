<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoImagen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Producto::class);

        $productos = Producto::with(['vendedor', 'categorias', 'imagenes'])->latest()->paginate(12);

        return view('productos.index', compact('productos'));
    }

    public function show(Producto $producto)
    {
        $this->authorize('view', $producto);
        $producto->load(['vendedor', 'categorias', 'imagenes']);

        return view('productos.show', compact('producto'));
    }

    public function create()
    {
        $this->authorize('create', Producto::class);

        return view('productos.create', ['categorias' => Categoria::orderBy('nombre')->get()]);
    }

    /** Agregar producto: datos validados por ProductoRequest; imágenes al disco PÚBLICO. */
    public function store(ProductoRequest $request): RedirectResponse
    {
        $this->authorize('create', Producto::class);

        $producto = $request->user()->productos()->create($request->safe()->only([
            'nombre', 'descripcion', 'precio', 'stock',
        ]));

        $producto->categorias()->sync($request->validated('categorias'));
        $this->guardarImagenes($request, $producto);

        return redirect()->route('productos.show', $producto)->with('status', 'Producto creado.');
    }

    public function edit(Producto $producto)
    {
        $this->authorize('update', $producto);

        return view('productos.edit', [
            'producto' => $producto->load('imagenes', 'categorias'),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $this->authorize('update', $producto);

        $producto->update($request->safe()->only(['nombre', 'descripcion', 'precio', 'stock']));
        $producto->categorias()->sync($request->validated('categorias'));
        $this->guardarImagenes($request, $producto);

        return redirect()->route('productos.show', $producto)->with('status', 'Producto actualizado.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $this->authorize('delete', $producto);

        Storage::disk('public')->deleteDirectory("productos/{$producto->id}");
        $producto->delete();

        return redirect()->route('productos.index')->with('status', 'Producto eliminado.');
    }

    public function destroyImagen(Producto $producto, ProductoImagen $imagen): RedirectResponse
    {
        $this->authorize('update', $producto);
        abort_unless($imagen->producto_id === $producto->id, 404);

        Storage::disk('public')->delete($imagen->ruta);
        $imagen->delete();

        return back()->with('status', 'Imagen eliminada.');
    }

    /** Guardado en disco público: storage/app/public/productos/{id}/... */
    private function guardarImagenes(ProductoRequest $request, Producto $producto): void
    {
        foreach ($request->file('imagenes', []) as $archivo) {
            $ruta = $archivo->store("productos/{$producto->id}", 'public');
            $producto->imagenes()->create(['ruta' => $ruta]);
        }
    }
}
