<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"></head>
<body style="margin:0; background:#0b0f19; font-family:Arial,sans-serif; padding:24px;">
    <div style="max-width:520px; margin:auto; background:#111827; border:1px solid rgba(212,175,55,.25); border-radius:12px; padding:28px; text-align:center;">
        <div style="font-size:30px;">💈</div>
        <h1 style="color:#d4af37; letter-spacing:3px; font-size:18px; margin:8px 0 20px;">BARBERLINK</h1>
        <p style="color:#e5e7eb; font-size:14px;">¡Hola, {{ $nombre }}! Tu código de acceso es:</p>

        <div style="font-size:34px; font-weight:800; letter-spacing:10px; color:#d4af37; margin:20px 0;">
            {{ $codigo }}
        </div>

        <p style="color:#9ca3af; font-size:12px;">
            Este código expira en 10 minutos y sirve una sola vez.<br>
            Si no fuiste tú, ignora este correo.
        </p>
    </div>
</body>
</html>