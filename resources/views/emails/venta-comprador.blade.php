<div style="font-family:Arial,sans-serif">
    <h2>Tu compra fue validada</h2>
    <p>Hola {{ $venta->comprador->name }}, validamos tu compra #{{ $venta->id }}:
       <strong>{{ $venta->producto->nombre }}</strong> × {{ $venta->cantidad }}.</p>

    <h3>Datos del vendedor</h3>
    <p>Correo del vendedor: <strong>{{ $venta->producto->vendedor->email }}</strong></p>

    <p><strong>Instrucciones:</strong> escribe un correo al vendedor a esa dirección para coordinar la entrega
       de tu producto. Incluye tu nombre y el número de venta #{{ $venta->id }}.</p>
</div>
