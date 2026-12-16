<?php
// Configuração local padrão do XAMPP.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conexao = mysqli_connect('127.0.0.1', 'root', '', '', 3306);
    mysqli_set_charset($conexao, 'utf8mb4');

    // Executa apenas o script local de instalação na primeira conexão.
    $base = mysqli_query($conexao, "SELECT 1 FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='estante_uc12'");
    if (!mysqli_num_rows($base)) {
        $sql = file_get_contents(__DIR__ . '/banco_livro.sql');
        mysqli_multi_query($conexao, $sql);
        while (mysqli_more_results($conexao)) {
            mysqli_next_result($conexao);
        }
    }
    mysqli_select_db($conexao, 'estante_uc12');
} catch (mysqli_sql_exception $erro) {
    http_response_code(503);
    exit('Confira se o MySQL do XAMPP está ligado e revise os dados em conexao.php.');
}
