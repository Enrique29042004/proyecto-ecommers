<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;

class CategoriaController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Categoria::class);

        return view('categorias.index', [
            'categorias' => Categoria::withCount('productos')->orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Categoria::class);

        return view('categorias.create');
    }

    public function store(CategoriaRequest $request): RedirectResponse
    {
        $this->authorize('create', Categoria::class);
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')->with('status', 'Categoría creada.');
    }

    public function edit(Categoria $categoria)
    {
        $this->authorize('update', $categoria);

        return view('categorias.edit', compact('categoria'));
    }

    /** Editar categoría (verbo HTTP PUT/PATCH). */
    public function update(CategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $this->authorize('update', $categoria);
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')->with('status', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $this->authorize('delete', $categoria);
        $categoria->delete();

        return redirect()->route('categorias.index')->with('status', 'Categoría eliminada.');
    }
}
