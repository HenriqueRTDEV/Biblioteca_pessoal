<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token']))) {
    http_response_code(403);
    exit('Formulário expirado. Volte à lista e tente novamente.');
}

function escapar($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function voltar($aviso = '') {
    $_SESSION['aviso'] = $aviso;
    header('Location: livro_listar.php');
    exit;
}

// Reutilizado pela edição e pela confirmação de inativação.
function buscarLivro($conexao, $id) {
    $stmt = mysqli_prepare($conexao, 'SELECT * FROM livros WHERE id = ? AND ativo = 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $livro = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$livro) {
        voltar('Livro indisponível.');
    }
    return $livro;
}

function cabecalho($titulo) {
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . escapar($titulo) . ' · Estante</title><link rel="stylesheet" href="estilo.css"></head>
    <body><header><nav><a class="marca" href="livro_listar.php">Estante</a>
    <span>' . escapar($_SESSION['nome']) . '</span><a href="sair.php">Sair</a></nav></header>';
}
