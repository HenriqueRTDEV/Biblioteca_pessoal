<?php require __DIR__ . '/protege.php';
require __DIR__ . '/conexao.php';
$confirmado = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_input($confirmado ? INPUT_POST : INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    voltar('Código inválido.');
}
$livro = buscarLivro($conexao, $id);
// A primeira visita apenas exibe a confirmação.
if ($confirmado) {
    $stmt = mysqli_prepare($conexao, 'UPDATE livros SET ativo = 0 WHERE id = ? AND ativo = 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    voltar('Livro inativado.');
}
cabecalho('Inativar livro');
?>
<main class="painel">
    <b>Meu acervo</b>
    <h1>Inativar livro?</h1>
    <p>“<?= escapar($livro['titulo']) ?>” sairá da lista. O registro continuará no banco.</p>
    <form class="linha" method="post" action="livro_inativar.php">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <a href="livro_listar.php">Cancelar</a><button class="vermelho">Sim, inativar</button>
    </form>
</main>
</body>
</html>
