<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    public const PENDIENTE = 'pendiente';
    public const VALIDADA = 'validada';

    protected $table = 'ventas';

    protected $fillable = [
        'producto_id', 'comprador_id', 'cantidad', 'total',
        'estado', 'ticket_path', 'validada_por', 'validada_en',
    ];

    protected function casts(): array
    {
        return ['validada_en' => 'datetime'];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function comprador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'comprador_id');
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'validada_por');
    }

    public function estaValidada(): bool
    {
        return $this->estado === self::VALIDADA;
    }
}
