<!-- Haydgi Oliveira Resende -->

<?php
//arquivo de conexão com o banco de dados

$host = "localhost";     
$dbname = "empresa";     
$user = "root";          
$pass = "fatec";              

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $pass);
    // tratar exceções em erros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conexão realizada";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
    exit;
}
