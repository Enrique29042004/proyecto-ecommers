<?php

namespace App\Http\Controllers;

use App\Http\Requests\VentaRequest;
use App\Mail\VentaValidadaCompradorMail;
use App\Mail\VentaValidadaVendedorMail;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class VentaController extends Controller
{
    /**
     * Listado: se filtra con la Policy (Gate::allows('view')), sin if por rol:
     * el gerente ve todas y el cliente solo las suyas porque así lo decide VentaPolicy::view.
     */
    public function index()
    {
        $ventas = Venta::with(['producto.vendedor', 'comprador'])
            ->latest()->get()
            ->filter(fn (Venta $venta) => Gate::allows('view', $venta));

        return view('ventas.index', compact('ventas'));
    }

    public function show(Venta $venta)
    {
        $this->authorize('view', $venta);
        $venta->load(['producto.vendedor', 'comprador', 'validador']);

        return view('ventas.show', compact('venta'));
    }

    public function create(Producto $producto)
    {
        $this->authorize('comprar', $producto);

        return view('ventas.create', compact('producto'));
    }

    /** Comprar: el ticket (boucher) se guarda en el disco PRIVADO. */
    public function store(VentaRequest $request, Producto $producto): RedirectResponse
    {
        $this->authorize('comprar', $producto);

        $ticket = $request->file('ticket')->store('tickets', 'privado');

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'comprador_id' => $request->user()->id,
            'cantidad' => $request->validated('cantidad'),
            'total' => $producto->precio * $request->validated('cantidad'),
            'ticket_path' => $ticket,
        ]);

        return redirect()->route('ventas.show', $venta)
            ->with('status', 'Compra registrada. Un gerente validará tu pago.');
    }

    /** Validar venta: solo gerente (VentaPolicy::validar). Envía los dos correos. */
    public function validar(Venta $venta): RedirectResponse
    {
        $this->authorize('validar', $venta);

        DB::transaction(function () use ($venta) {
            $venta->update([
                'estado' => Venta::VALIDADA,
                'validada_por' => auth()->id(),
                'validada_en' => now(),
            ]);
            $venta->producto->decrement('stock', $venta->cantidad);
        });

        $venta->load('producto.vendedor', 'comprador');

        Mail::to($venta->producto->vendedor->email)->send(new VentaValidadaVendedorMail($venta));
        Mail::to($venta->comprador->email)->send(new VentaValidadaCompradorMail($venta));

        return back()->with('status', 'Venta validada y correos enviados.');
    }

    /** Visualización PRIVADA: el archivo nunca es una URL pública; pasa por la Policy. */
    public function ticket(Venta $venta)
    {
        $this->authorize('verTicket', $venta);

        return Storage::disk('privado')->response($venta->ticket_path);
    }
}
