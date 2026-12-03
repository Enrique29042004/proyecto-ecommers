<?php

namespace App\Policies;

use App\Models\Usuario;

class UsuarioPolicy
{
    /** Listar usuarios: administrador y gerente. */
    public function viewAny(Usuario $actor): bool
    {
        return $actor->esAdministrador() || $actor->esGerente();
    }

    public function create(Usuario $actor): bool
    {
        return $actor->esAdministrador();
    }

    /**
     * Política más compleja de usuarios:
     *  - Administrador: edita a cualquiera.
     *  - Gerente: solo edita clientes (nunca gerentes ni administradores).
     *  - Cliente: nadie.
     */
    public function update(Usuario $actor, Usuario $objetivo): bool
    {
        return match (true) {
            $actor->esAdministrador() => true,
            $actor->esGerente() => $objetivo->esCliente(),
            default => false,
        };
    }

    /** Eliminar: solo administrador, y no a sí mismo. */
    public function delete(Usuario $actor, Usuario $objetivo): bool
    {
        return $actor->esAdministrador() && $actor->id !== $objetivo->id;
    }

    public function verDashboard(Usuario $actor): bool
    {
        return $actor->esAdministrador();
    }
}
