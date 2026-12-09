<?php

namespace App\Models;

use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Modelo de usuario personalizado (tabla "usuarios").
 * Se registra como proveedor de autenticación en config/auth.php.
 */
class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory;

    public const ADMINISTRADOR = 'administrador';
    public const GERENTE = 'gerente';
    public const CLIENTE = 'cliente';

    protected $table = 'usuarios';

    protected $fillable = ['name', 'username', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function esAdministrador(): bool
    {
        return $this->role === self::ADMINISTRADOR;
    }

    public function esGerente(): bool
    {
        return $this->role === self::GERENTE;
    }

    public function esCliente(): bool
    {
        return $this->role === self::CLIENTE;
    }

    /** hasMany: productos que vende este usuario. */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'usuario_id');
    }

    /** hasMany: compras que realizó este usuario. */
    public function compras(): HasMany
    {
        return $this->hasMany(Venta::class, 'comprador_id');
    }

    /** hasManyThrough: ventas de los productos de este vendedor (usuario -> productos -> ventas). */
    public function ventasComoVendedor(): HasManyThrough
    {
        return $this->hasManyThrough(Venta::class, Producto::class, 'usuario_id', 'producto_id');
    }

    public function codigos2fa(): HasMany
    {
        return $this->hasMany(Codigo2fa::class, 'usuario_id');
    }
}
