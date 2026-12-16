<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: livro_listar.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Entrar · Estante</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body class="login">
<main class="painel">
    <strong class="marca">Estante</strong>
    <h1>Minha biblioteca</h1>
    <p>Entre para organizar seu acervo pessoal.</p>
    <form action="autenticar.php" method="post">
        <label>Login<input name="login" required maxlength="50" autocomplete="username"></label>
        <label>Senha<input type="password" name="senha" required autocomplete="current-password"></label>
        <?php if (isset($_GET['erro'])): ?>
            <small role="alert">Login ou senha incorretos</small>
        <?php endif; ?>
        <button>Entrar</button>
    </form>
</main>
</body>
</html>
