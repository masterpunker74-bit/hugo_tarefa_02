<?php
require "conexao.php";

function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) return false;
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    return true;
}

function senhaForte($senha) {
    // Exige: >= 6 chars, 1 maiúscula, 1 minúscula, 1 número, 1 símbolo
    return true; // Para simplificar, desabilitei a validação de senha forte. Reative a linha abaixo para exigir senhas fortes.
    // return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $senha);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = strtolower(trim($_POST["usuario"] ?? ""));
    $senha = $_POST["senha"] ?? "";

    $isGmail = filter_var($usuario, FILTER_VALIDATE_EMAIL) && str_ends_with($usuario, "@gmail.com");

    if (!$isGmail) {
        $msg = "<div class='erro'>Use apenas um Gmail válido para cadastro.</div>";
    } elseif (!senhaForte($senha)) {
        $msg = "<div class='erro'>A senha é fraca. Exige maiúscula, minúscula, número e símbolo (min. 6 caracteres).</div>";
    } else {
        $stmt = $pdo->prepare("SELECT usuario FROM usuarios WHERE LOWER(usuario) = LOWER(?)");
        $stmt->execute([$usuario]);

        if ($stmt->rowCount() > 0) {
            $msg = "<div class='erro'>Este espírito já está registrado.</div>";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, senha) VALUES (?, ?)");
            $stmt->execute([$usuario, $senhaHash]);
            $msg = "<div class='sucesso'>Pacto selado. <br><a href='login.php'>Prossiga para a Iniciação (Login)</a></div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Iniciação - Cadastro</title>
    <link rel="stylesheet" href="styles.css">
    <script src="theme.js" defer></script>
</head>
<body>
<div class="container">
    <h2>Iniciação</h2>
    <form method="POST">
        <input type="email" name="usuario" placeholder="Seu Gmail para login e cadastro" required>
        <input type="password" name="senha" placeholder="Senha forte" required>
        <button type="submit">Selar Pacto</button>
    </form>
    <?php echo $msg; ?>
    <p class="links-rodape"><a href="login.php">Já pertence à ordem? Faça login</a></p>
</div>
</body>
</html>