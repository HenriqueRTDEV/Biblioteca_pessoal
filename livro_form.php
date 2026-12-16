<?php require __DIR__ . '/protege.php';
require __DIR__ . '/conexao.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || ($id !== null && $id < 1)) {
    voltar('Código inválido.');
}
$livro = $id ? buscarLivro($conexao, $id) : [
    'titulo'=>'', 'autor'=>'', 'paginas'=>'', 'entrada'=>'', 'genero_id'=>''
];
$erros = [];
// Após uma validação malsucedida, recuperar os valores digitados.
if (isset($_SESSION['form']) && $_SESSION['form']['id'] === $id) {
    $livro = $_SESSION['form']['dados'];
    $erros = $_SESSION['form']['erros'];
}
unset($_SESSION['form']);
$generos = mysqli_query($conexao, 'SELECT id, nome FROM generos ORDER BY nome');
$titulo = $id ? 'Editar livro' : 'Novo livro';
cabecalho($titulo);
?>
<main class="painel">
    <a href="livro_listar.php">← Meu acervo</a>
    <h1><?= $titulo ?></h1>
    <form action="livro_salvar.php" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
        <label>Título
            <input name="titulo" maxlength="150" required value="<?= escapar($livro['titulo']) ?>">
            <small><?= $erros['titulo'] ?? '' ?></small>
        </label>
        <label>Autor
            <input name="autor" maxlength="100" required value="<?= escapar($livro['autor']) ?>">
            <small><?= $erros['autor'] ?? '' ?></small>
        </label>
        <label>Gênero
            <select name="genero_id" required>
                <option value="">Selecione um gênero</option>
                <?php while ($genero = mysqli_fetch_assoc($generos)): ?>
                    <option value="<?= $genero['id'] ?>" <?= (string)$livro['genero_id'] === (string)$genero['id'] ? 'selected' : '' ?>><?= escapar($genero['nome']) ?></option>
                <?php endwhile; ?>
            </select>
            <small><?= $erros['genero_id'] ?? '' ?></small>
        </label>
        <label>Número de páginas
            <input type="number" name="paginas" min="1" max="99999" required value="<?= escapar($livro['paginas']) ?>">
            <small><?= $erros['paginas'] ?? '' ?></small>
        </label>
        <label>Data de entrada
            <input type="date" name="entrada" min="1000-01-01" max="9999-12-31" required value="<?= escapar($livro['entrada']) ?>">
            <small><?= $erros['entrada'] ?? '' ?></small>
        </label>
        <div class="linha"><a href="livro_listar.php">Cancelar</a><button>Salvar livro</button></div>
    </form>
</main>
</body>
</html>
