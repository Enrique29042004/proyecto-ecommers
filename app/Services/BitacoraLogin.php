<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Psr\Log\LoggerInterface;

/**
 * Bitácora de intentos de login. Escribe en storage/logs/login.log
 * usando un canal "single" construido al vuelo con Log::build().
 */
class BitacoraLogin
{
    private static function canal(): LoggerInterface
    {
        return Log::build([
            'driver' => 'single',
            'path' => storage_path('logs/login.log'),
            'level' => 'info',
        ]);
    }

    public static function exitoso(int $usuarioId, string $username, string $ip): void
    {
        self::canal()->info('LOGIN CORRECTO', compact('usuarioId', 'username', 'ip'));
    }

    public static function usuarioNoEncontrado(string $username, string $ip): void
    {
        self::canal()->warning('LOGIN FALLIDO: usuario no encontrado', compact('username', 'ip'));
    }

    public static function passwordIncorrecto(int $usuarioId, string $username, string $ip): void
    {
        self::canal()->warning('LOGIN FALLIDO: contraseña incorrecta', compact('usuarioId', 'username', 'ip'));
    }

    public static function tokenInvalido(int $usuarioId, string $ip): void
    {
        self::canal()->warning('LOGIN FALLIDO: token 2FA inválido', compact('usuarioId', 'ip'));
    }

    public static function tokenExpirado(int $usuarioId, string $ip): void
    {
        self::canal()->warning('LOGIN FALLIDO: token 2FA expirado', compact('usuarioId', 'ip'));
    }
}
