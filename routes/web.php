<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

// ---- Autenticación manual con 2FA ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/verificar', [LoginController::class, 'showVerificar'])->name('2fa.form');
    Route::post('/verificar', [LoginController::class, 'verificar'])->middleware('throttle:10,1')->name('2fa.verificar');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Área autenticada ----
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/productos');

    Route::resource('productos', ProductoController::class);
    Route::delete('productos/{producto}/imagenes/{imagen}', [ProductoController::class, 'destroyImagen'])
        ->name('productos.imagenes.destroy');

    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('usuarios', UsuarioController::class)->except('show');

    Route::get('productos/{producto}/comprar', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('productos/{producto}/comprar', [VentaController::class, 'store'])->name('ventas.store');
    Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');
    Route::patch('ventas/{venta}/validar', [VentaController::class, 'validar'])->name('ventas.validar');
    Route::get('ventas/{venta}/ticket', [VentaController::class, 'ticket'])->name('ventas.ticket');
});
