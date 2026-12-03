<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Codigo2fa extends Model
{
    public const MINUTOS_VIGENCIA = 5;

    protected $table = 'codigos_2fa';

    protected $fillable = ['usuario_id', 'codigo', 'expira_en', 'usado'];

    protected function casts(): array
    {
        return ['expira_en' => 'datetime', 'usado' => 'boolean'];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /** Genera un código numérico de 6 dígitos (con ceros a la izquierda) usando un generador criptográfico. */
    public static function generar(Usuario $usuario): self
    {
        // Invalida códigos anteriores todavía pendientes
        $usuario->codigos2fa()->where('usado', false)->update(['usado' => true]);

        return $usuario->codigos2fa()->create([
            'codigo' => str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'expira_en' => now()->addMinutes(self::MINUTOS_VIGENCIA),
        ]);
    }

    public function expirado(): bool
    {
        return $this->expira_en->isPast();
    }
}
