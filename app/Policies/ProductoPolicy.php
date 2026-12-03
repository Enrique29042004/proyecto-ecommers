<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\Usuario;

class ProductoPolicy
{
    /** Todos los autenticados pueden ver el catálogo. */
    public function viewAny(Usuario $actor): bool
    {
        return true;
    }

    public function view(Usuario $actor, Producto $producto): bool
    {
        return true;
    }

    /** Solo clientes publican productos. */
    public function create(Usuario $actor): bool
    {
        return $actor->esCliente();
    }

    /** Un cliente solo edita sus propios productos. */
    public function update(Usuario $actor, Producto $producto): bool
    {
        return $actor->esCliente() && $producto->usuario_id === $actor->id;
    }

    public function delete(Usuario $actor, Producto $producto): bool
    {
        return $this->update($actor, $producto);
    }

    /** Comprar: cliente y producto de OTRO cliente, con stock. */
    public function comprar(Usuario $actor, Producto $producto): bool
    {
        return $actor->esCliente()
            && $producto->usuario_id !== $actor->id
            && $producto->stock > 0;
    }
}
