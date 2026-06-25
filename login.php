<?php
require "conexao.php";
session_start();

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = strtolower(trim($_POST["usuario"] ?? ""));
    $senha = $_POST["senha"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE LOWER(usuario) = LOWER(?)");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($senha, $user["senha"])) {
            $_SESSION["usuario_logado"] = $user["usuario"];
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "<div class='erro'>Palavra-chave incorreta. O ritual falhou!</div>";
        }
    } else {
        $msg = "<div class='erro'>Este espírito não foi localizado no plano de dados.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Acesso - Login</title>
    <link rel="stylesheet" href="styles.css">
    <script src="theme.js" defer></script>
</head>
<body>
<div class="container">
    <h2>Acesso ao Santuário</h2>
    <form method="POST" action="login.php">
        <input type="email" name="usuario" placeholder="Seu Gmail cadastrado" required>
        <input type="password" name="senha" placeholder="Palavra-chave" required>
        <button type="submit">Adentrar</button>
    </form>
    
    <?php echo $msg; ?>
    
    <p class="links-rodape">
        <a href="cadastro.php">Requerer iniciação</a><br>
        <a href="recuperar.php">Esqueceu o pacto? Restaurar senha</a>
    </p>
</div>
</body>
</html>