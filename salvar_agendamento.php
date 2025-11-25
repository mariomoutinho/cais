<?php
session_start();
require 'conexao.php';

// Se não estiver logado, manda pro login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioLogadoId = (int) $_SESSION['usuario_id'];

$pacienteId = isset($_POST['paciente_id']) ? (int) $_POST['paciente_id'] : 0;
$data       = trim($_POST['data'] ?? '');
$hora       = trim($_POST['hora'] ?? '');
$tipo       = trim($_POST['tipo'] ?? '');
$descricao  = trim($_POST['descricao'] ?? '');

if ($pacienteId <= 0 || $data === '' || $hora === '' || $tipo === '') {
    echo "Dados de agendamento inválidos.";
    exit;
}

$sql = "INSERT INTO agendamentos (paciente_id, usuario_id, data, hora, tipo, descricao)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    'iissss',
    $pacienteId,
    $usuarioLogadoId,
    $data,
    $hora,
    $tipo,
    $descricao
);
$stmt->execute();

// Volta para a agenda do convivente
header('Location: agenda.php?paciente_id=' . $pacienteId);
exit;
