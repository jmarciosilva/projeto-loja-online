<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0; padding:0; background:#f5f7fa; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fa; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#002A5C; padding:20px 24px;">
                            <p style="margin:0; color:#ffffff; font-size:18px; font-weight:bold;">{{ $storeName }}</p>
                            <p style="margin:4px 0 0; color:#dbe4f0; font-size:13px;">Resposta da nossa equipe</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <div style="font-size:15px; line-height:1.6;">{!! nl2br(e($body)) !!}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px; background:#f9fafb; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280; line-height:1.5;">
                            Para continuar a conversa, basta responder este e-mail.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
