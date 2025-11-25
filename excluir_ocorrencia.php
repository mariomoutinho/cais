<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$ocorrenciaId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pacienteId   = isset($_GET['paciente_id']) ? (int) $_GET['paciente_id'] : 0;
$return       = $_GET['return'] ?? 'perfil';

if ($ocorrenciaId <= 0 || $pacienteId <= 0) {
  echo "Dados inválidos.";
  exit;
}

$sql = "DELETE FROM ocorrencias WHERE id = ? AND paciente_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $ocorrenciaId, $pacienteId);
$stmt->execute();

if ($return === 'todas') {
    header('Location: ocorrencias_paciente.php?id=' . $pacienteId);
} else {
    header('Location: perfil_paciente.php?id=' . $pacienteId);
}
exit;
