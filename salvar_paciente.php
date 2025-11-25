<?php
session_start();
require 'conexao.php';
function limpar_digitos($str) {
    return preg_replace('/\D/', '', $str);
}

function formatar_cpf($cpf) {
    $cpf = limpar_digitos($cpf);
    if (strlen($cpf) !== 11) {
        return $cpf; // se não tiver 11 dígitos, deixa como veio
    }
    return substr($cpf, 0, 3) . '.' .
           substr($cpf, 3, 3) . '.' .
           substr($cpf, 6, 3) . '-' .
           substr($cpf, 9, 2);
}

function formatar_telefone($tel) {
    $tel = limpar_digitos($tel);

    // 10 dígitos: (DD) XXXX-XXXX
    if (strlen($tel) === 10) {
        $ddd    = substr($tel, 0, 2);
        $parte1 = substr($tel, 2, 4);
        $parte2 = substr($tel, 6, 4);
        return "($ddd) $parte1-$parte2";
    }

    // 11 dígitos (celular): (DD) 9XXXX-XXXX
    if (strlen($tel) === 11) {
        $ddd    = substr($tel, 0, 2);
        $parte1 = substr($tel, 2, 5);
        $parte2 = substr($tel, 7, 4);
        return "($ddd) $parte1-$parte2";
    }

    // qualquer outro formato, devolve como veio
    return $tel;
}

// Garante que só usuário logado pode cadastrar paciente
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

// Pega os dados do formulário
$nome              = trim($_POST['nome'] ?? '');
$documento         = trim($_POST['documento'] ?? '');
$data_nascimento   = $_POST['data_nascimento'] ?? null;
$contato           = trim($_POST['contato'] ?? ''); 
// formata CPF e telefone antes de salvar
if ($documento !== '') {
    $documento = formatar_cpf($documento);
}

if ($contato !== '') {
    $contato = formatar_telefone($contato);
}

$observacoes_gerais = trim($_POST['observacoes_gerais'] ?? '');

// Validação simples
if ($nome === '') {
    echo 'O nome é obrigatório. <a href="index.php">Voltar</a>';
    exit;
}

// Se a data vier vazia, manda como NULL pro banco
if ($data_nascimento === '') {
    $data_nascimento = null;
}

// Prepara o INSERT
$sql = "INSERT INTO pacientes
        (nome, documento, data_nascimento, contato, observacoes_gerais)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssss",
    $nome,
    $documento,
    $data_nascimento,
    $contato,
    $observacoes_gerais
);

if ($stmt->execute()) {
    // ID do paciente que acabou de ser inserido
    $paciente_id = $conn->insert_id;

    // Redireciona direto para o perfil do paciente
    header('Location: perfil_paciente.php?id=' . $paciente_id);
    exit;
} else {
    echo 'Erro ao salvar paciente: ' . $conn->error . '<br>';
    echo '<a href="index.php">Voltar</a>';
}




