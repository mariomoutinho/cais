<?php
session_start();
require 'conexao.php';

// Garante que o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];

// Pega dados vindos da form
$pacienteId      = isset($_POST['paciente_id']) ? (int) $_POST['paciente_id'] : 0;
$dataOcorrencia  = isset($_POST['data_ocorrencia']) ? trim($_POST['data_ocorrencia']) : '';
$tipoOcorrencia  = isset($_POST['tipo_ocorrencia']) ? trim($_POST['tipo_ocorrencia']) : '';
$descricao       = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';

// Validação bem simples
if ($pacienteId <= 0 || $dataOcorrencia === '' || $tipoOcorrencia === '' || $descricao === '') {
    echo "Dados inválidos. <a href=\"javascript:history.back()\">Voltar</a>";
    exit;
}

// Insere na tabela ocorrencias
$sql = "INSERT INTO ocorrencias
        (paciente_id, usuario_id, data_ocorrencia, tipo_ocorrencia, descricao_detalhada, criado_em)
        VALUES (?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Erro ao preparar statement: " . $conn->error);
}

$stmt->bind_param('iisss',
    $pacienteId,
    $usuarioId,
    $dataOcorrencia,
    $tipoOcorrencia,
    $descricao
);

if ($stmt->execute()) {
    // Volta para o perfil do convivente
    header("Location: perfil_paciente.php?id=" . $pacienteId);
    exit;
} else {
    echo "Erro ao salvar ocorrência: " . $stmt->error;
}
