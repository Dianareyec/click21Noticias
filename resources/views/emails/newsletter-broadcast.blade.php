<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $newsletterSubject }} — Click 21 Noticias</title>
</head>
<body style="margin:0;padding:0;background-color:#fff8f4;color:#1d211e;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fff8f4;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border:1px solid #efd8ca;">
                    <tr>
                        <td style="padding:28px 32px;border-bottom:1px solid #efd8ca;">
                            <span style="display:inline-block;padding:4px 8px;background-color:#c24708;color:#ffffff;font-weight:700;font-size:13px;letter-spacing:0.06em;">CLICK 21</span>
                            <span style="display:inline-block;margin-left:8px;color:#7a6558;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;">BOLETÍN EDITORIAL</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 18px;font-family:Georgia,serif;font-size:26px;line-height:1.2;font-weight:400;color:#1d211e;">
                                {{ $newsletterSubject }}
                            </h1>
                            <div style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#4a3d35;">
                                {!! nl2br(e($introMessage)) !!}
                            </div>

                            @if($articles->isNotEmpty())
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:8px;border-top:1px solid #efd8ca;">
                                    @foreach($articles as $article)
                                        <tr>
                                            <td style="padding:18px 0;border-bottom:1px solid #f4e5dc;">
                                                @if($article->category)
                                                    <p style="margin:0 0 4px;color:#c24708;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">
                                                        {{ $article->category->name }}
                                                    </p>
                                                @endif
                                                <h2 style="margin:0 0 6px;font-family:Georgia,serif;font-size:19px;line-height:1.3;font-weight:400;">
                                                    <a href="{{ route('news.article', $article->slug) }}" style="color:#1d211e;text-decoration:none;">
                                                        {{ $article->title }}
                                                    </a>
                                                </h2>
                                                @if($article->excerpt)
                                                    <p style="margin:0 0 10px;font-size:14px;line-height:1.55;color:#5c4d44;">
                                                        {{ $article->excerpt }}
                                                    </p>
                                                @endif
                                                <a href="{{ route('news.article', $article->slug) }}" style="color:#c24708;font-size:13px;font-weight:700;text-decoration:none;">
                                                    Leer historia →
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            <div style="margin-top:26px;">
                                <a href="{{ route('home') }}" style="display:inline-block;padding:12px 22px;background-color:#c24708;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;">
                                    Ver más en Click 21
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background-color:#fff5ef;border-top:1px solid #efd8ca;font-size:12px;line-height:1.6;color:#7a6558;">
                            Recibes este boletín porque te suscribiste en Click 21 Noticias.
                            @if($unsubscribeUrl)
                                Si deseas dejar de recibirlo, puedes
                                <a href="{{ $unsubscribeUrl }}" style="color:#c24708;text-decoration:underline;">darte de baja aquí</a>.
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
