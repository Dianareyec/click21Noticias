<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenido al boletín — Click 21 Noticias</title>
</head>
<body style="margin:0;padding:0;background-color:#fff8f4;color:#1d211e;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fff8f4;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border:1px solid #efd8ca;">
                    <tr>
                        <td style="padding:28px 32px;border-bottom:1px solid #efd8ca;">
                            <span style="display:inline-block;padding:4px 8px;background-color:#c24708;color:#ffffff;font-weight:700;font-size:13px;letter-spacing:0.06em;">CLICK 21</span>
                            <span style="display:inline-block;margin-left:8px;color:#7a6558;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;">NOTICIAS · CULTURA · CIUDAD</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 10px;color:#c24708;font-size:12px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;">EL PULSO LOCAL</p>
                            <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:28px;line-height:1.2;font-weight:400;color:#1d211e;">
                                ¡Gracias por sumarte a Click 21!
                            </h1>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.65;color:#4a3d35;">
                                Confirmamos que tu correo <strong>{{ $subscriber->email }}</strong> ya forma parte de nuestro boletín.
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.65;color:#4a3d35;">
                                Pronto recibirás nuestras historias locales, crónicas culturales y lo más relevante de la ciudad, contado desde cerca.
                            </p>
                            <a href="{{ route('home') }}" style="display:inline-block;padding:12px 22px;background-color:#c24708;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;">
                                Visitar Click 21 Noticias
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background-color:#fff5ef;border-top:1px solid #efd8ca;font-size:12px;line-height:1.6;color:#7a6558;">
                            Recibes este correo porque te suscribiste en Click 21 Noticias.
                            Si ya no deseas recibir el boletín, puedes
                            <a href="{{ $unsubscribeUrl }}" style="color:#c24708;text-decoration:underline;">darte de baja aquí</a>.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
