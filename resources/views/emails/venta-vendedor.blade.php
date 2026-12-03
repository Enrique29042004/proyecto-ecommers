<div style="font-family:Arial,sans-serif">
    <h2>¡Tu producto fue vendido!</h2>
    <p>Hola {{ $venta->producto->vendedor->name }}, la venta #{{ $venta->id }} fue validada.</p>

    <h3>Producto vendido</h3>
    <ul>
        <li>Producto: <strong>{{ $venta->producto->nombre }}</strong></li>
        <li>Cantidad: {{ $venta->cantidad }}</li>
        <li>Total: ${{ number_format($venta->total, 2) }}</li>
    </ul>

    <h3>Datos del comprador</h3>
    <ul>
        <li>Nombre: {{ $venta->comprador->name }}</li>
        <li>Usuario: {{ $venta->comprador->username }}</li>
        <li>Correo: {{ $venta->comprador->email }}</li>
    </ul>
</div>
