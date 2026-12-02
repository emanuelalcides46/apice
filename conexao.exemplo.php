
<?php
// Exemplo de conexão com o banco de dados do ÁPICE.
// Copie este arquivo e renomeie a cópia para conexao.php.

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "ápice_db";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro na conexão com o banco de dados.");
}

$conexao->set_charset("utf8mb4");
?>

