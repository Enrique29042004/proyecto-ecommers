<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;

class UsuarioController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Usuario::class);

        return view('usuarios.index', ['usuarios' => Usuario::orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        $this->authorize('create', Usuario::class);

        return view('usuarios.create');
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $this->authorize('create', Usuario::class);
        Usuario::create($request->validated());

        return redirect()->route('usuarios.index')->with('status', 'Usuario creado.');
    }

    public function edit(Usuario $usuario)
    {
        $this->authorize('update', $usuario);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(UsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $this->authorize('update', $usuario);

        $datos = $request->validated();
        if (empty($datos['password'])) {
            unset($datos['password']);
        }
        // Un gerente no puede ascender a nadie: solo el administrador cambia roles
        if (! $request->user()->esAdministrador()) {
            unset($datos['role']);
        }
        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('status', 'Usuario actualizado.');
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        $this->authorize('delete', $usuario);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('status', 'Usuario eliminado.');
    }
}
