<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app.server.name')) ?></title>
</head>

<body
    style="margin:0;padding:0;background-color:#f8fafc;font-family:Arial,Helvetica,sans-serif;-webkit-font-smoothing:antialiased;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc;padding:40px 0;">

        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="background-color:#ffffff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 1px 3px 0 rgba(0,0,0,0.05);">

                    <tr>
                        <td align="center"
                            style="padding:40px 30px;background-color:#ffffff;border-bottom:1px solid #f1f5f9;border-top-left-radius:8px;border-top-right-radius:8px;">

                            <img src="<?= e(src('images/logo.png')) ?>" alt="<?= e(config('app.server.name')) ?>" width="200"
                                style="display:block;margin-bottom:20px;">

                            <h1 style="margin:0;color:#0f172a;font-size:24px;font-weight:700;letter-spacing:-0.025em;">
                                Recuperação de Senha - <?= e(config('app.server.name')) ?>
                            </h1>

                            <p style="margin:6px 0 0;color:#64748b;font-size:14px;">
                                <?= e(config('app.server.name')) ?>
                            </p>

                        </td>
                    </tr>

                    <tr>
                        <td style="padding:40px 35px;background-color:#ffffff;">

                            <p style="margin:0 0 16px;color:#334155;font-size:16px;line-height:1.6;">
                                Olá <strong><?= e($memb_name) ?></strong>,
                            </p>

                            <p style="margin:0 0 16px;color:#475569;font-size:15px;line-height:1.6;">
                                Você solicitou a recuperação de senha para a sua conta no sistema.
                            </p>

                            <p style="margin:0 0 24px;color:#475569;font-size:15px;line-height:1.6;">
                                Utilize as credenciais abaixo para acessar o sistema:
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#f1f5f9;border:1px solid #e2e8f0;border-radius:6px;margin-bottom:24px;">

                                <tr>
                                    <td style="padding:20px 24px;">

                                        <p
                                            style="margin:0 0 6px;color:#64748b;font-size:12px;font-weight:700;letter-spacing:0.05em;">
                                            Usuário:
                                        </p>

                                        <p
                                            style="margin:0 0 20px;color:#0f172a;font-size:16px;font-weight:700;font-family:monospace;">
                                            <?= e($memb___id) ?>
                                        </p>

                                        <p
                                            style="margin:0 0 6px;color:#64748b;font-size:12px;font-weight:700;letter-spacing:0.05em;">
                                            Senha:
                                        </p>

                                        <p
                                            style="margin:0;color:#16a34a;font-size:16px;font-weight:700;font-family:monospace;">
                                            <?= e($memb__pwd) ?>
                                        </p>

                                    </td>
                                </tr>

                            </table>

                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#fef2f2;border:1px solid #fee2e2;border-radius:6px;">

                                <tr>
                                    <td style="padding:16px 20px;">

                                        <p style="margin:0;color:#991b1b;font-size:14px;line-height:1.5;">
                                            Se você não solicitou a recuperação de senha, por favor, ignore este email.
                                        </p>

                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <tr>
                        <td align="center"
                            style="padding:32px 30px;background-color:#f8fafc;border-top:1px solid #f1f5f9;border-bottom-left-radius:8px;border-bottom-right-radius:8px;">

                            <p style="margin:0 0 8px;color:#94a3b8;font-size:12px;font-weight:600;">
                                © <?= e(date('Y')) ?> <?= e(config('app.server.name')) ?>
                            </p>

                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                Todos os direitos reservados.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>

</html>