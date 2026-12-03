<div style="font-family:Arial,sans-serif">
    <h2>Hola {{ $usuario->name }}</h2>
    <p>Tu código de verificación es:</p>
    <p style="font-size:32px;letter-spacing:6px;font-weight:bold">{{ $codigo->codigo }}</p>
    <p>Vence a las {{ $codigo->expira_en->format('H:i') }} (en {{ App\Models\Codigo2fa::MINUTOS_VIGENCIA }} minutos).
       Si no intentaste iniciar sesión, ignora este mensaje.</p>
</div>
