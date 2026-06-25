<?php
require "conexao.php";
session_start();

// Verifica se o espírito está logado
if (!isset($_SESSION["usuario_logado"])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario_logado"];
$msg = "";
$edit_id = null;
$busca = trim($_GET["busca"] ?? "");
$filtro = $_GET["filtro"] ?? "todos";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["novo_registro"])) {
        $titulo = trim($_POST["titulo"] ?? "");
        $conteudo = trim($_POST["conteudo"] ?? "");

        if (!empty($titulo) && !empty($conteudo)) {
            $stmt = $pdo->prepare(
                "INSERT INTO grimorio (id, usuario_fk, titulo, conteudo) " .
                "SELECT COALESCE(MAX(id), 0) + 1, ?, ?, ? FROM grimorio"
            );
            if ($stmt->execute([$usuario, $titulo, $conteudo])) {
                $msg = "<div class='sucesso'>Conhecimento gravado na eternidade.</div>";
            } else {
                $msg = "<div class='erro'>Forças ocultas impediram o registro.</div>";
            }
        } else {
            $msg = "<div class='erro'>Título e conteúdo não podem ficar vazios.</div>";
        }
    } elseif (isset($_POST["apagar_registro"]) && isset($_POST["id"])) {
        $id = (int) ($_POST["id"] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM grimorio WHERE id = ? AND usuario_fk = ?");
        if ($stmt->execute([$id, $usuario])) {
            $msg = "<div class='sucesso'>Anotação apagada do grimório.</div>";
        } else {
            $msg = "<div class='erro'>Não foi possível apagar essa anotação.</div>";
        }
    } elseif (isset($_POST["selecionar_edicao"]) && isset($_POST["id"])) {
        $edit_id = (int) ($_POST["id"] ?? 0);
    } elseif (isset($_POST["editar_registro"]) && isset($_POST["id"], $_POST["titulo"], $_POST["conteudo"])) {
        $id = (int) ($_POST["id"] ?? 0);
        $titulo = trim($_POST["titulo"] ?? "");
        $conteudo = trim($_POST["conteudo"] ?? "");

        if (!empty($titulo) && !empty($conteudo)) {
            $stmt = $pdo->prepare("UPDATE grimorio SET titulo = ?, conteudo = ? WHERE id = ? AND usuario_fk = ?");
            if ($stmt->execute([$titulo, $conteudo, $id, $usuario])) {
                $msg = "<div class='sucesso'>Anotação atualizada com sucesso.</div>";
            } else {
                $msg = "<div class='erro'>Não foi possível salvar as alterações.</div>";
            }
        } else {
            $msg = "<div class='erro'>Título e conteúdo não podem ficar vazios.</div>";
        }
    } elseif (isset($_POST["cancelar_edicao"])) {
        $edit_id = null;
    } elseif (isset($_POST["ocultar_todas"])) {
        $stmt = $pdo->prepare("UPDATE grimorio SET conteudo = CONCAT('[oculta] ', conteudo) WHERE usuario_fk = ?");
        $stmt->execute([$usuario]);
    }
}

$query = "SELECT id, titulo, conteudo, data_registro FROM grimorio WHERE usuario_fk = ?";
$params = [$usuario];

if (!empty($busca)) {
    if ($filtro === "titulo") {
        $query .= " AND titulo LIKE ?";
        $params[] = "%$busca%";
    } elseif ($filtro === "conteudo") {
        $query .= " AND conteudo LIKE ?";
        $params[] = "%$busca%";
    } else {
        $query .= " AND (titulo LIKE ? OR conteudo LIKE ?)";
        $params[] = "%$busca%";
        $params[] = "%$busca%";
    }
}

$query .= " ORDER BY data_registro DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$registros = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Santuário - Painel</title>
    <link rel="stylesheet" href="styles2.css">
    <script src="theme.js" defer></script>
</head>
<body>
<div class="container dashboard">
    <header class="header-dashboard">
        <div class="topo-pesquisa">
            <form method="GET" class="filtro-pesquisa">
                <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Pesquisar no grimório..." autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                <div class="filtro-wrapper">
                    <button type="button" class="btn-filtro" aria-label="Abrir filtro">%</button>
                    <div class="menu-filtro">
                        <button type="submit" name="filtro" value="todos" class="opcao-filtro">Todos</button>
                        <button type="submit" name="filtro" value="titulo" class="opcao-filtro">Título</button>
                        <button type="submit" name="filtro" value="conteudo" class="opcao-filtro">Conteúdo</button>
                    </div>
                </div>
                <button type="submit" class="btn-buscar">Buscar</button>
            </form>
        </div>
        <div class="ascii-ritual" aria-hidden="true">
            <pre><?php echo ("⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢰⣿⣿⡂⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢰⣾⡯⣿⣾⢿⢷⠂⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠠⡀⣝⣿⣷⡇⣠⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠫⢿⡁⢸⠟⠝⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⢠⣷⣯⡀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣴⡿⣿⢯⣿⡿⣿⣤⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠻⡃⡌⣻⡏⡀⢸⠋⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠁⣺⣿⣿⡅⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢴⡿⡿⣷⣿⠆⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢳⡷⣿⠏⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢤⡀⣴⣻⣳⡄⣠⠄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡀⠉⣳⢿⣷⡏⠉⢠⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⣄⡀⠀⠀⢀⡴⢶⣦⡔⢲⣤⡶⠾⣷⣾⣿⣣⣹⣿⣶⡿⠶⣦⣤⢖⣤⣴⠶⣄⣀⠀⠀⢀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠳⣤⡴⠟⠉⠉⠑⠉⠛⠟⠉⠳⠋⣿⣿⣮⣻⣿⡟⠻⠛⠉⠛⠛⠙⠝⠋⠙⢿⣍⣯⠛⠓⠶⣦⣄⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠘⣩⠿⡽⣥⢏⡉⠂⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⠙⢿⣷⣄⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠼⠃⠀⣹⣇⠀⠣⣄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠙⢿⣿⣷⣤⡀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡠⠫⢶⣦⣜⣟⣿⣡⣶⠶⠱⠄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⠛⢿⣿⣷⡀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠎⠁⠀⠀⠉⢙⣿⣽⣋⠁⠀⠀⠒⠄⠀⠀⠀⠀⠀⠀⠀⠀⣀⡀⠒⢄⠀⢀⠞⠁⠀⠈⣿⣿⣿⣦⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠎⠀⠀⠈⠀⣠⣾⣿⣿⣿⡍⠑⢮⡁⠘⠀⠀⠀⠀⠀⠀⠀⢀⣼⣿⣿⣿⣾⣷⣧⣄⡀⠀⠀⢹⣿⣿⣿⣷⡀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⢀⠆⢀⠀⢀⡴⠋⠉⢻⣿⣯⡛⠁⠀⠙⡄⠀⠀⠀⠀⠀⠀⠀⣸⣿⣿⣿⣿⣿⣿⣿⣿⣿⣶⣄⠀⢿⣿⣿⣿⣷⡀⠀
⠀⠀⠀⠀⠀⠀⠀⡸⠀⡸⠀⡼⠀⠀⠐⣿⡗⣟⣷⠀⠀⢀⠇⠀⢤⣶⣤⡈⢦⡀⠼⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡇⠈⣿⣿⣿⣿⣇⠀
⠀⠀⠀⠀⠀⠀⢰⣇⢠⠇⠀⡇⠀⠀⠀⢙⣾⣽⠁⠀⢠⠞⠀⣼⣿⣿⣿⣿⡄⠹⣄⣈⠛⣿⣿⣿⣿⣿⣿⣿⣿⣿⣧⡀⣿⣿⣿⣿⣿⠀
⠀⠀⠀⠀⠀⠀⣼⣿⠏⠀⢠⣇⣀⠀⣰⣿⢿⣿⣷⠖⠋⠀⢀⣿⣿⣿⣿⣿⣿⠀⣿⡏⢀⠈⠻⢿⣿⣿⣿⣿⣿⣿⣿⡇⢸⣿⣿⣿⣿⡇
⠀⠀⠀⠀⠀⠀⢿⣿⠀⠀⠖⣛⣹⠛⠛⠛⠋⠀⠀⠂⠀⠀⢸⣿⣿⣿⣿⣿⣿⣷⠘⣇⠀⠁⠠⠤⢅⡀⠉⣉⣛⣋⡉⢀⣿⣿⣿⣿⣿⡁
⠀⠀⠀⠀⠀⠀⢸⡏⠀⠀⠈⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿⣿⡿⠻⣿⣿⣿⠇⡈⣄⠀⠀⠀⠀⠈⠑⠾⠿⣿⣿⣿⣿⡟⣿⣿⣿⠀
⠀⠀⠀⠀⠀⠀⣿⠃⠀⠀⠀⠀⠱⡀⠀⠀⠀⠀⠀⠉⠀⠀⠀⠛⠛⠁⠀⡈⠛⡅⠀⡇⢸⣟⠂⠀⠀⠀⠀⠀⠀⠀⠋⠛⢋⣼⣿⣿⣿⠀
⠀⠀⠀⠀⠀⡼⠃⠀⠀⠀⠀⠀⠔⠁⠀⠀⠀⠀⠐⡏⠀⠀⠀⠀⡇⠀⠀⣧⠀⢢⠀⢱⠸⣿⣯⣠⠀⠀⠀⠀⠀⣀⣴⣠⣺⣿⣿⣿⣿⠀
⠀⠀⠀⠀⢠⠃⢀⣀⠤⠐⢉⣩⣉⠁⠀⠀⠀⠀⡜⢀⣄⣀⠦⡘⠛⢂⠜⠛⢧⠞⠳⢘⡀⢹⣿⣷⠀⠀⢀⡀⣊⡁⠈⠙⣿⣿⣿⣿⣿⠀
⠀⠀⠀⠀⣸⠐⢁⣴⢶⣶⣿⣿⣿⣿⣄⠉⢆⠀⣑⡜⠉⣟⣀⣤⣀⣤⠦⠤⢼⣅⣨⢸⢸⣿⣿⣿⣇⣠⣤⣿⣥⣾⣷⣶⣌⠉⠙⢻⡇⠀
⠀⠀⠀⠀⠙⠷⣾⠣⣿⣿⡿⢿⣿⢻⣿⣷⡜⠀⡛⢿⣾⡟⠁⠀⠀⠀⠀⠀⠀⠀⠉⠑⠙⣶⠙⣿⣿⣏⣿⠟⣿⣿⣿⣿⣿⣧⠀⢸⡇⠀
⠀⠀⠀⠀⠀⠀⠀⢳⣿⣿⡆⠘⣿⢨⣿⣿⡗⢰⠿⠶⡿⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣹⢉⣹⣿⣿⡿⢰⣿⡇⣼⣿⣿⡿⠀⢴⠅⠀
⠀⠀⠀⠀⠀⠀⠀⠀⢳⡀⠀⠘⣿⠘⣿⣿⣿⠸⡀⣠⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣿⠖⢊⡝⡿⠃⢸⣿⠀⣿⣿⣿⣷⡆⡇⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠈⣧⠀⢸⣿⠀⣿⣷⢻⣻⣾⡷⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠙⠒⠚⠋⠁⠀⣿⡇⢠⣿⣿⣿⡿⠀⣇⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⣸⠀⢨⣿⡇⣽⣿⠟⣷⣿⡏⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⣿⠁⢸⣿⣿⣿⠇⢀⡎⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⡀⢸⠀⠀⣿⡏⣿⡿⠷⠻⣽⡇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⣿⠀⣾⣿⣿⠟⠀⣿⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⢼⣼⡆⢀⡙⢷⣿⣷⡞⣾⣻⣧⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣾⡏⠐⣿⡟⠁⠀⣼⡿⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠸⣿⡇⠀⠘⢾⣿⣯⠗⢿⣻⡿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣼⣿⠃⠀⣿⣷⣾⣿⡿⠃⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⣏⠂⠀⠀⠹⢷⣿⠿⣿⣧⡤⢶⢲⣦⣤⠤⢤⡠⢄⣀⣀⣤⢤⡦⡴⡆⠀⣿⡃⠄⢀⣻⣿⣿⠁⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠸⣖⠀⠀⠀⢀⠉⡀⢈⠀⢻⡉⢹⠁⡷⠀⠸⠀⠘⡀⢻⡄⢸⣇⣿⡅⢀⣿⠋⠀⠸⣿⣿⠇⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣦⣆⠀⠀⠈⠐⠄⠘⠉⠉⢻⠞⠒⣾⠲⡴⠒⠾⠓⢺⠙⠉⡿⣿⣶⣾⡿⠂⠀⠐⣿⡿⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⠙⢆⠀⠀⠀⠀⡀⠀⠀⠘⠀⠀⠈⠀⠇⠀⢘⠀⠚⠀⠀⠇⢻⣿⣿⡧⠀⠀⠀⣿⡇⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⣷⡄⠀⠀⠁⠐⠶⠆⠐⠀⠀⠀⠒⣀⣠⣆⣀⠀⢤⣠⣾⡿⠉⠀⠀⣀⣠⡟⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⣧⣧⠀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠊⠙⢿⣿⣿⡿⠿⡿⣯⣶⠆⢠⠌⠉⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⣿⣕⠶⣪⣷⡄⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⡠⠖⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢈⣿⣟⢪⣹⡟⣿⠓⠛⠒⠒⠖⠛⠛⠛⠛⠛⠛⠛⠛⠋⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⣿⣏⢳⢣⢿⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿⣿⡞⣾⢾⣟⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣿⣾⡅⡟⣾⡇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢻⣿⠰⣿⣽⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⡿⡇⡇⡿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠈⣿⡷⣗⡇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣻⡇⣿⠇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⣇⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⣏⡟⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠘⣿⡇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢻⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢸⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀"); ?>
        </div>
        <h2>Santuário Interno</h2>
        <p>Bem-vindo, espírito <strong><?php echo htmlspecialchars($usuario); ?></strong>.</p>
        <a href="logout.php" class="btn-logout">Romper Conexão (Logout)</a>
    </header>

    <?php echo $msg; ?>

    <section class="novo-registro">
        <h3>Registrar Conhecimento</h3>
        <form method="POST">
            <input type="hidden" name="novo_registro" value="1">
            <input type="text" name="titulo" placeholder="Título do Rito ou Desejo" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
            <textarea name="conteudo" placeholder="Descreva os detalhes sombrios..." rows="4" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"></textarea>
            <button type="submit">Gravar no Grimório</button>
        </form>
    </section>

    <section class="registros-antigos">
        <div class="registros-header">
            <h3>Seu Grimório Pessoal</h3>
            <div class="registros-actions">
                <button type="button" class="btn-ocultar-todas" data-toggle-all>Ocultar todas</button>
                <button type="button" class="btn-mostra-ocultas" data-show-hidden>Mostrar ocultas</button>
            </div>
        </div>
        <?php if (count($registros) > 0): ?>
            <?php foreach ($registros as $reg): ?>
                <div class="card-registro" data-card>
                    <?php if ($edit_id === (int) $reg['id']): ?>
                        <form method="POST" class="form-edicao">
                            <input type="hidden" name="editar_registro" value="1">
                            <input type="hidden" name="id" value="<?php echo (int) $reg['id']; ?>">
                            <input type="text" name="titulo" value="<?php echo htmlspecialchars($reg['titulo']); ?>" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                            <textarea name="conteudo" rows="4" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"><?php echo htmlspecialchars($reg['conteudo']); ?></textarea>
                            <div class="acoes-edicao">
                                <button type="submit">Salvar</button>
                                <button type="submit" name="cancelar_edicao" value="1" class="btn-cancelar">Cancelar</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="card-header-row">
                            <h4><?php echo htmlspecialchars($reg['titulo']); ?></h4>
                            <div class="card-actions">
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="selecionar_edicao" value="1">
                                    <input type="hidden" name="id" value="<?php echo (int) $reg['id']; ?>">
                                    <button type="submit" class="btn-action btn-edit">Editar</button>
                                </form>
                                <form method="POST" class="inline-form" onsubmit="return confirm('Deseja realmente apagar esta anotação?');">
                                    <input type="hidden" name="apagar_registro" value="1">
                                    <input type="hidden" name="id" value="<?php echo (int) $reg['id']; ?>">
                                    <button type="submit" class="btn-action btn-delete">Apagar</button>
                                </form>
                                <button type="button" class="btn-toggle" data-toggle-card>Ocultar</button>
                            </div>
                        </div>
                        <div class="card-content">
                            <p><?php echo nl2br(htmlspecialchars($reg['conteudo'])); ?></p>
                        </div>
                        <small>Gravado em: <?php echo date('d/m/Y H:i', strtotime($reg['data_registro'])); ?></small>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Seu grimório está vazio ou não encontrou resultados.</p>
        <?php endif; ?>
    </section>
</div>
<script>
    function atualizarCard(card, shouldHide) {
        const content = card.querySelector('.card-content');
        const button = card.querySelector('[data-toggle-card]');
        card.classList.toggle('is-hidden', shouldHide);
        if (content) {
            content.style.display = shouldHide ? 'none' : '';
        }
        if (button) {
            button.textContent = shouldHide ? 'Mostrar' : 'Ocultar';
        }
    }

    document.querySelectorAll('[data-toggle-card]').forEach(function(button) {
        button.addEventListener('click', function() {
            const card = button.closest('[data-card]');
            if (!card) return;
            const shouldHide = !card.classList.contains('is-hidden');
            atualizarCard(card, shouldHide);
        });
    });

    const toggleAllButton = document.querySelector('[data-toggle-all]');
    if (toggleAllButton) {
        toggleAllButton.addEventListener('click', function() {
            const cards = document.querySelectorAll('[data-card]');
            const shouldHide = !document.body.dataset.allHidden;
            cards.forEach(function(card) {
                atualizarCard(card, shouldHide);
            });
            document.body.dataset.allHidden = shouldHide ? '1' : '';
            toggleAllButton.textContent = shouldHide ? 'Mostrar todas' : 'Ocultar todas';
        });
    }

    const showHiddenButton = document.querySelector('[data-show-hidden]');
    if (showHiddenButton) {
        showHiddenButton.addEventListener('click', function() {
            const cards = document.querySelectorAll('[data-card]');
            const isShowingHiddenOnly = document.body.dataset.viewMode === 'hidden';

            cards.forEach(function(card) {
                const isHidden = card.classList.contains('is-hidden');
                if (isShowingHiddenOnly) {
                    card.style.display = 'block';
                } else {
                    card.style.display = isHidden ? 'block' : 'none';
                }
            });

            document.body.dataset.viewMode = isShowingHiddenOnly ? 'all' : 'hidden';
            showHiddenButton.textContent = isShowingHiddenOnly ? 'Mostrar ocultas' : 'Mostrar todas';
        });
    }

    document.querySelector('.btn-filtro')?.addEventListener('click', function() {
        document.querySelector('.menu-filtro')?.classList.toggle('show');
    });

    const overlay = document.createElement('div');
    overlay.className = 'ambient-overlay';
    document.body.appendChild(overlay);

    document.addEventListener('mousemove', function(event) {
        const x = (event.clientX / window.innerWidth) * 100;
        const y = (event.clientY / window.innerHeight) * 100;
        document.documentElement.style.setProperty('--mouse-x', x + '%');
        document.documentElement.style.setProperty('--mouse-y', y + '%');
    });

    setInterval(function() {
        const cards = document.querySelectorAll('[data-card]');
        if (!cards.length) return;
        const randomCard = cards[Math.floor(Math.random() * cards.length)];
        if (!randomCard.classList.contains('is-hidden')) {
            randomCard.classList.add('flicker-card');
            setTimeout(function() {
                randomCard.classList.remove('flicker-card');
            }, 400);
        }
    }, 5500);
</script>
</body>
</html>