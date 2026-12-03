<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;

/**
 * Dashboard del administrador. Todas las consultas usan relaciones Eloquent
 * (sin SQL directo ni DB::raw).
 */
class DashboardController extends Controller
{
    public function index()
    {
        $this->authorize('verDashboard', Usuario::class);

        // Totales
        $totalUsuarios = Usuario::count();
        $totalVendedores = Usuario::has('productos')->count();   // hasMany productos
        $totalCompradores = Usuario::has('compras')->count();    // hasMany compras

        // Productos por categoría: belongsToMany + withCount
        $productosPorCategoria = Categoria::withCount('productos')->orderByDesc('productos_count')->get();

        // Producto más vendido (ventas validadas): hasMany + withCount con filtro
        $productoMasVendido = Producto::with('vendedor')
            ->withSum(['ventas as unidades_vendidas' => fn ($q) => $q->where('estado', 'validada')], 'cantidad')
            ->orderByDesc('unidades_vendidas')
            ->first();

        // Comprador más frecuente por categoría:
        // categoria -> productos (belongsToMany) -> ventas (hasMany) -> comprador (belongsTo)
        $compradorPorCategoria = Categoria::with('productos.ventas.comprador')->get()
            ->map(function (Categoria $categoria) {
                $ventas = $categoria->productos->flatMap->ventas;
                $top = $ventas->groupBy('comprador_id')->sortByDesc(fn ($grupo) => $grupo->count())->first();

                return [
                    'categoria' => $categoria->nombre,
                    'comprador' => $top?->first()->comprador->name,
                    'compras' => $top?->count() ?? 0,
                ];
            });

        // hasManyThrough: ventas recibidas por cada vendedor (usuario -> productos -> ventas)
        $ventasPorVendedor = Usuario::has('productos')->withCount('ventasComoVendedor')
            ->orderByDesc('ventas_como_vendedor_count')->get();

        return view('dashboard', compact(
            'totalUsuarios', 'totalVendedores', 'totalCompradores',
            'productosPorCategoria', 'productoMasVendido',
            'compradorPorCategoria', 'ventasPorVendedor'
        ));
    }
}
