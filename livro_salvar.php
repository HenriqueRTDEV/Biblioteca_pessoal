<?php require __DIR__ . '/protege.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    voltar();
}
require __DIR__ . '/conexao.php';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id !== null) {
    if (!$id || $id < 1) {
        voltar('Código inválido.');
    }
    buscarLivro($conexao, $id);
}
$dados = [];
foreach (['titulo','autor','paginas','entrada','genero_id'] as $campo) {
    $dados[$campo] = is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
}
$erros = [];
if (!preg_match('/^.{1,150}$/uD', $dados['titulo'])) {
    $erros['titulo'] = 'Informe um título com até 150 caracteres.';
}
if (!preg_match('/^.{1,100}$/uD', $dados['autor'])) {
    $erros['autor'] = 'Informe um autor com até 100 caracteres.';
}
// Páginas são contadas em unidades inteiras.
if (!preg_match('/^[1-9][0-9]{0,4}$/D', $dados['paginas'])) {
    $erros['paginas'] = 'Informe um inteiro de 1 a 99999.';
}
if (!preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $dados['entrada'], $data)
    || !checkdate($data[2], $data[3], $data[1])) {
    $erros['entrada'] = 'Informe uma data válida.';
}
// A lista enviada pelo navegador precisa corresponder ao catálogo do banco.
$permitidos = mysqli_query($conexao, 'SELECT id FROM generos');
$ids = array_column(mysqli_fetch_all($permitidos, MYSQLI_ASSOC), 'id');
if (!in_array($dados['genero_id'], array_map('strval', $ids), true)) {
    $erros['genero_id'] = 'Escolha um gênero da lista.';
}
if ($erros) {
    $_SESSION['form'] = compact('id', 'dados', 'erros');
    header('Location: livro_form.php' . ($id ? '?id=' . $id : ''));
    exit;
}
if ($id === null) {
    $stmt = mysqli_prepare($conexao, 'INSERT INTO livros (titulo,autor,paginas,entrada,genero_id) VALUES (?,?,?,?,?)');
    mysqli_stmt_bind_param($stmt, 'ssisi', $dados['titulo'], $dados['autor'], $dados['paginas'], $dados['entrada'], $dados['genero_id']);
} else {
    $stmt = mysqli_prepare($conexao, 'UPDATE livros SET titulo=?, autor=?, paginas=?, entrada=?, genero_id=? WHERE id=? AND ativo=1');
    mysqli_stmt_bind_param($stmt, 'ssisii', $dados['titulo'], $dados['autor'], $dados['paginas'], $dados['entrada'], $dados['genero_id'], $id);
}
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
voltar($id ? 'Livro atualizado.' : 'Livro cadastrado.');
