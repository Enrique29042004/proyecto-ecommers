<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Venta;

class VentaPolicy
{
    /** Ver una venta: gerente todas; cliente solo las suyas (como comprador o vendedor). */
    public function view(Usuario $actor, Venta $venta): bool
    {
        return $actor->esGerente() || $this->participa($actor, $venta);
    }

    /**
     * Política más compleja del proyecto: ver el ticket (boucher) del pago.
     *  - Gerente: todos los tickets.
     *  - Cliente: solo si participa en la venta (comprador o dueño del producto).
     *  - Administrador: ninguno.
     *  - Además la venta debe tener un ticket cargado.
     */
    public function verTicket(Usuario $actor, Venta $venta): bool
    {
        if ($venta->ticket_path === null) {
            return false;
        }

        return $actor->esGerente() || ($actor->esCliente() && $this->participa($actor, $venta));
    }

    /** Validar: solo gerente y solo ventas pendientes. */
    public function validar(Usuario $actor, Venta $venta): bool
    {
        return $actor->esGerente() && ! $venta->estaValidada();
    }

    private function participa(Usuario $actor, Venta $venta): bool
    {
        return $actor->esCliente()
            && ($venta->comprador_id === $actor->id
                || $venta->producto->usuario_id === $actor->id);
    }
}
