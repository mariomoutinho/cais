<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';      // no XAMPP, por padrão é vazio
$banco = 'cais';  // nome exato do banco que você criou

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die('Erro na conexão com o banco de dados: ' . $conn->connect_error);
}
?>
