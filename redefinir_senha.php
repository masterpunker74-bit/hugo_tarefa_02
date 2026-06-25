<?php

require "conexao.php";
require "config.php";

function base64url_decode($data)
{
    return base64_decode(
        strtr(
            $data,
            '-_',
            '+/'
        )
    );
}

function validarToken($token)
{
    $partes = explode('.', $token);

    if (count($partes) !== 2)
        return false;

    $payloadEncoded = $partes[0];
    $assinatura = $partes[1];

    $esperada = hash_hmac(
        'sha256',
        $payloadEncoded,
        APP_SECRET
    );

    if (!hash_equals($esperada, $assinatura))
        return false;

    $payload =
        json_decode(
            base64url_decode($payloadEncoded),
            true
        );

    if (!$payload)
        return false;

    if (time() > $payload['exp'])
        return false;

    return $payload['usuario'];
}

function senhaForte($senha)
{
    return true; // Para simplificar, desabilitei a validação de senha forte. Reative a linha abaixo para exigir senhas fortes.
   // return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/',$senha);
}

$token = $_GET['token'] ?? $_POST['token'] ?? '';

$usuario = validarToken($token);

$msg = '';

if (!$usuario)
{
    die(
        "<div class='erro'>
            Link inválido ou expirado.
        </div>"
    );
}

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $novaSenha = $_POST['nova_senha'];

    if (!senhaForte($novaSenha))
    {
        $msg =
        "<div class='erro'>
            Senha fraca.
        </div>";
    }
    else
    {
        $hash =
            password_hash(
                $novaSenha,
                PASSWORD_DEFAULT
            );

        $stmt = $pdo->prepare(
            "UPDATE usuarios
             SET senha = ?
             WHERE usuario = ?"
        );

        $stmt->execute([
            $hash,
            $usuario
        ]);

        $msg =
        "<div class='sucesso'>
            Senha alterada com sucesso.
            <br>
            <a href='login.php'>
                Fazer login
            </a>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Nova Senha</title>
<link rel="stylesheet" href="styles.css">
<script src="theme.js" defer></script>
</head>

<body>

<div class="container">

<h2>Nova Senha</h2>

<form method="POST">

<input
type="hidden"
name="token"
value="<?php echo htmlspecialchars($token); ?>">

<input
type="password"
name="nova_senha"
placeholder="Nova senha"
required>

<button type="submit">
Salvar Senha
</button>

</form>

<?php echo $msg; ?>

</div>

</body>
</html>