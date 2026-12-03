<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
| Archivo de rutas personalizado (cargado en bootstrap/app.php con el middleware web + auth).
| Autorización: DashboardController usa UsuarioPolicy::verDashboard (solo administrador).
*/
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
