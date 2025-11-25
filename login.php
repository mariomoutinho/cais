<?php
session_start();
require 'conexao.php';

// 1) Pega os dados do formulário
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

if ($email === '' || $senha === '') {
    echo 'Preencha e-mail e senha. <a href="login.html">Voltar</a>';
    exit;
}

// 2) Busca o usuário pelo e-mail
$sql = "SELECT id, nome, email, senha_hash, tipo, ativo
        FROM usuarios
        WHERE email = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {
    echo 'Usuário não encontrado. <a href="login.html">Voltar</a>';
    exit;
}

$usuario = $resultado->fetch_assoc();

// 3) Verifica se está ativo
if ((int)$usuario['ativo'] !== 1) {
    echo 'Usuário inativo. <a href="login.html">Voltar</a>';
    exit;
}

// 4) Valida a senha
// Por enquanto: comparação simples (porque no banco está "123456" cru)
if ($senha !== $usuario['senha_hash']) {
    echo 'Senha incorreta. <a href="login.html">Voltar</a>';
    exit;
}

/*
// Quando quiser usar senha com hash (mais seguro), troca esse bloco por:

if (!password_verify($senha, $usuario['senha_hash'])) {
    echo 'Senha incorreta. <a href="login.html">Voltar</a>';
    exit;
}
*/

// 5) Login OK → grava dados na sessão
$_SESSION['usuario_id']   = $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];  // <-- usado no header
$_SESSION['usuario_tipo'] = $usuario['tipo'];

// 6) Redireciona para o painel
header('Location: index.php');
exit;
