<?php

require "conexao.php";
require "config.php";
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function base64url_encode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function gerarTokenReset($usuario, $expira = 1800)
{
    $payload = [
        'usuario' => $usuario,
        'exp' => time() + $expira
    ];

    $payloadEncoded = base64url_encode(json_encode($payload));

    $assinatura = hash_hmac(
        'sha256',
        $payloadEncoded,
        APP_SECRET
    );

    return $payloadEncoded . '.' . $assinatura;
}

function enviarEmailReset($email, $link, &$erro = null)
{
    if (empty(SMTP_USER) || empty(SMTP_PASS))
    {
        $erro = 'SMTP_USER e SMTP_PASS não estão configurados.';
        error_log('E-mail de recuperação não enviado: ' . $erro);
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->Timeout    = 10;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom(SMTP_FROM ?: SMTP_USER, SMTP_FROM_NAME);
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de senha';
        $mail->Body    = "
            <h2>Recuperação de senha</h2>
            <p>Recebemos uma solicitação para redefinir sua senha.</p>
            <p><a href='$link'>Clique aqui para redefinir sua senha</a></p>
            <p>Este link expira em 30 minutos.</p>
        ";

        return $mail->send();
    } catch (Exception $e)
    {
        $erro = $e->getMessage();
        error_log('Erro ao enviar e-mail de recuperação via SMTP: ' . $erro);
        return false;
    }
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $usuario = strtolower(trim($_POST['usuario'] ?? ''));
    $emailDestino = $usuario;

    if (!filter_var($usuario, FILTER_VALIDATE_EMAIL))
    {
        $msg = "<div class='erro'>Informe um e-mail válido.</div>";
    }
    else
    {
        $stmt = $pdo->prepare(
            'SELECT usuario FROM usuarios WHERE LOWER(usuario) = LOWER(?)'
        );

        $stmt->execute([$emailDestino]);

        if ($stmt->fetch())
        {
            $token = gerarTokenReset($emailDestino);
            $link = APP_URL . '/redefinir_senha.php?token=' . urlencode($token);

            $erroEnvio = '';

            if (enviarEmailReset($emailDestino, $link, $erroEnvio))
            {
                $msg = "
                    <div class='sucesso' style='background:#e8f7ed; color:#1f5d3a; border:1px solid #8ad3a0; padding:16px; border-radius:8px; text-align:center; margin-top:12px;'>
                        <div style='font-size:22px; margin-bottom:8px;'>✅</div>
                        <strong>E-mail enviado com sucesso!</strong>
                        <p style='margin:8px 0 12px;'>Verifique sua caixa de entrada e também a pasta de spam.</p>
                        <a href='login.php' style='display:inline-block; background:#1f5d3a; color:#fff; text-decoration:none; padding:10px 16px; border-radius:6px;'>Voltar para o login</a>
                    </div>
                ";
            }
            else
            {
                $msg = "
                    <div class='erro'>
                        Não foi possível enviar o e-mail.<br>
                        <small>Detalhe: " . htmlspecialchars($erroEnvio, ENT_QUOTES, 'UTF-8') . "</small>
                    </div>
                ";
            }
        }
        else
        {
            $msg = "<div class='erro'>E-mail não encontrado.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
    <link rel="stylesheet" href="styles.css">
    <script src="theme.js" defer></script>
</head>
<body>
    <div class="container">
        <h2>Recuperação de Senha</h2>

        <form method="POST" onsubmit="const btn=document.getElementById('btnEnviar'); btn.disabled=true; btn.textContent='Enviando...';">
            <input
                type="email"
                name="usuario"
                placeholder="Seu e-mail cadastrado"
                required>

            <button type="submit" id="btnEnviar">Enviar Link</button>
        </form>

        <?php echo $msg; ?>

        <p class="links-rodape">
            <a href="login.php">Voltar ao Login</a>
        </p>
    </div>
</body>
</html>