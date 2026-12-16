<?php require __DIR__ . '/protege.php';
require __DIR__ . '/conexao.php';
$busca = is_string($_GET['busca'] ?? null) ? trim($_GET['busca']) : '';
// LOCATE procura o texto literal, inclusive caracteres como % e _.
$sql = 'SELECT l.*, g.nome AS genero FROM livros l
        JOIN generos g ON g.id = l.genero_id
        WHERE l.ativo = 1 AND LOCATE(?, l.titulo) > 0
        ORDER BY l.titulo, l.id';
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 's', $busca);
mysqli_stmt_execute($stmt);
$livros = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
$total = mysqli_num_rows($livros);
cabecalho('Meu acervo');
?>
<main>
    <div class="linha">
        <div><b>Biblioteca pessoal</b><h1>Meu acervo</h1></div>
        <a class="botao" href="livro_form.php">+ Novo livro</a>
    </div>
    <?php if (!empty($_SESSION['aviso'])): ?>
        <p role="status"><?= escapar($_SESSION['aviso']) ?></p>
    <?php endif; unset($_SESSION['aviso']); ?>
    <section>
        <form class="linha filtro" method="get">
            <input type="search" name="busca" aria-label="Buscar por título" placeholder="Buscar por título" value="<?= escapar($busca) ?>">
            <button>Filtrar</button>
            <?php if ($busca !== ''): ?><a href="livro_listar.php">Limpar</a><?php endif; ?>
            <span><?= $total ?> <?= $total === 1 ? 'livro' : 'livros' ?></span>
        </form>
        <?php if (!$total): ?>
            <p class="vazio"><?= $busca !== '' ? 'Nenhum resultado para essa busca.' : 'Nenhum cadastro ativo. Adicione um novo livro.' ?></p>
        <?php else: ?>
        <table>
            <thead><tr><th>Livro</th><th>Gênero</th><th>Páginas</th><th>Entrada</th><th>Ações</th></tr></thead>
            <tbody>
            <?php while ($livro = mysqli_fetch_assoc($livros)): ?>
                <tr>
                    <td><strong><?= escapar($livro['titulo']) ?></strong><div><?= escapar($livro['autor']) ?></div></td>
                    <td><em><?= escapar($livro['genero']) ?></em></td>
                    <td data-label="Páginas"><?= $livro['paginas'] ?></td>
                    <td data-label="Entrada"><?= date('d/m/Y', strtotime($livro['entrada'])) ?></td>
                    <td><a href="livro_form.php?id=<?= $livro['id'] ?>">Editar</a>
                        <a class="perigo" href="livro_inativar.php?id=<?= $livro['id'] ?>">Inativar</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
