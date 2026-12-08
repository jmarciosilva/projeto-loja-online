<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contato pelo site</title>
</head>
<body style="margin:0; padding:0; background:#f5f7fa; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fa; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">
                    {{-- Cabeçalho: cor primária da marca. E-mails não leem variáveis CSS, então a cor é fixa aqui. --}}
                    <tr>
                        <td style="background:#002A5C; padding:20px 24px;">
                            <p style="margin:0; color:#ffffff; font-size:18px; font-weight:bold;">UAU NetShopping</p>
                            <p style="margin:4px 0 0; color:#dbe4f0; font-size:13px;">Nova mensagem pelo formulário de contato</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 16px; font-size:15px; line-height:1.5;">
                                Você recebeu uma mensagem de <strong>{{ $senderName }}</strong>. Use o botão abaixo para responder diretamente a essa pessoa.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                                <tr>
                                    <td style="padding:10px 12px; background:#f9fafb; border:1px solid #e5e7eb; width:120px; font-weight:bold; color:#374151;">Nome</td>
                                    <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $senderName }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; background:#f9fafb; border:1px solid #e5e7eb; font-weight:bold; color:#374151;">E-mail</td>
                                    <td style="padding:10px 12px; border:1px solid #e5e7eb;"><a href="mailto:{{ $senderEmail }}" style="color:#002A5C;">{{ $senderEmail }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; background:#f9fafb; border:1px solid #e5e7eb; font-weight:bold; color:#374151;">Assunto</td>
                                    <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $subjectLine }}</td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 8px; font-size:14px; font-weight:bold; color:#374151;">Mensagem</p>
                            {{-- `e()` escapa o texto do visitante antes de inserir as quebras de linha. --}}
                            <div style="margin:0; padding:16px; background:#f9fafb; border-left:4px solid #CC4400; font-size:15px; line-height:1.6; color:#1f2937;">{!! nl2br(e($body)) !!}</div>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                <tr>
                                    <td style="background:#CC4400; border-radius:8px;">
                                        <a href="mailto:{{ $senderEmail }}?subject={{ rawurlencode('Re: '.$subjectLine) }}" style="display:inline-block; padding:12px 22px; color:#ffffff; font-size:14px; font-weight:bold; text-decoration:none;">Responder a {{ $senderName }}</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 24px; background:#f9fafb; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280; line-height:1.5;">
                            Esta mensagem foi enviada pelo formulário da página de contato. A resposta vai direto para o e-mail do visitante.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
