<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BARBERLINK | Recupera tu contraseña</title>
</head>
<body style="margin:0; padding:24px; background:#0b0f19; font-family: Arial, Helvetica, sans-serif;">

    {{-- 60% oscuro · 30% superficie · 10% dorado --}}
    <div style="max-width:520px; margin:auto; background:#111827; border:1px solid rgba(212,175,55,.25); border-radius:12px; padding:28px; text-align:center;">

        <div style="font-size:30px;">💈</div>
        <h1 style="color:#d4af37; letter-spacing:3px; font-size:18px; margin:8px 0 20px; text-transform:uppercase;">
            BarberLink
        </h1>

        <p style="color:#e5e7eb; font-size:14px;">
            ¡Hola, {{ $nombre }}! Recibimos una solicitud para restablecer tu contraseña.
        </p>

        <a href="{{ $url }}"
           style="display:inline-block; background:#d4af37; color:#111827; font-weight:bold; text-decoration:none; padding:12px 26px; border-radius:6px; margin:16px 0;">
            Restablecer contraseña
        </a>

        <p style="color:#9ca3af; font-size:12px;">
            Si el botón no funciona, copia y pega este enlace completo en tu navegador:
        </p>
        <p style="color:#9ca3af; font-size:11px; word-break:break-all;">{{ $url }}</p>

        <p style="color:#9ca3af; font-size:11px;">
            El enlace expira en 60 minutos. Si no fuiste tú, ignora este correo.
        </p>
    </div>

</body>
</html>