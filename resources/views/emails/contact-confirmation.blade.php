<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recebemos sua mensagem</title>
</head>
<body style="margin:0; padding:0; background:#f5f7fa; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fa; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#002A5C; padding:20px 24px;">
                            <p style="margin:0; color:#ffffff; font-size:18px; font-weight:bold;">UAU NetShopping</p>
                            <p style="margin:4px 0 0; color:#dbe4f0; font-size:13px;">Variedade que surpreende!</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:bold;">Olá, {{ $senderName }}!</p>
                            <p style="margin:0 0 16px; font-size:15px; line-height:1.6;">
                                Recebemos a sua mensagem pelo formulário de contato. Responderemos pelo e-mail que você informou.
                            </p>

                            <p style="margin:24px 0 8px; font-size:14px; font-weight:bold; color:#374151;">Assunto</p>
                            <p style="margin:0 0 16px; font-size:14px;">{{ $subjectLine }}</p>

                            <p style="margin:0 0 8px; font-size:14px; font-weight:bold; color:#374151;">Cópia da sua mensagem</p>
                            <div style="margin:0; padding:16px; background:#f9fafb; border-left:4px solid #CC4400; font-size:14px; line-height:1.6;">{!! nl2br(e($body)) !!}</div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 24px; background:#f9fafb; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280; line-height:1.5;">
                            Se você não enviou esta mensagem, pode ignorar este e-mail.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
