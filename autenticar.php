<?php
session_start();
require __DIR__ . '/conexao.php';

$login = is_string($_POST['login'] ?? null) ? trim($_POST['login']) : '';
$senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
$stmt = mysqli_prepare($conexao, 'SELECT id, nome, senha FROM usuarios WHERE login = ? AND ativo = 1');
mysqli_stmt_bind_param($stmt, 's', $login);
mysqli_stmt_execute($stmt);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$usuario || !password_verify($senha, $usuario['senha'])) {
    header('Location: index.php?erro=1');
    exit;
}
// Renova o identificador e protege os formulários da sessão.
session_regenerate_id(true);
$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['nome'] = $usuario['nome'];
$_SESSION['token'] = bin2hex(random_bytes(32));
header('Location: livro_listar.php');
exit;
