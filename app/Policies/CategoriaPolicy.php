<?php

namespace App\Policies;

use App\Models\Categoria;
use App\Models\Usuario;

/** CRUD completo de categorías para clientes. */
class CategoriaPolicy
{
    public function viewAny(Usuario $actor): bool
    {
        return $actor->esCliente();
    }

    public function create(Usuario $actor): bool
    {
        return $actor->esCliente();
    }

    public function update(Usuario $actor, Categoria $categoria): bool
    {
        return $actor->esCliente();
    }

    public function delete(Usuario $actor, Categoria $categoria): bool
    {
        return $actor->esCliente();
    }
}
