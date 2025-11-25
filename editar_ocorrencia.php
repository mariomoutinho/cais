 <?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioLogadoId = (int) $_SESSION['usuario_id'];

$ocorrenciaId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pacienteId   = isset($_GET['paciente_id']) ? (int) $_GET['paciente_id'] : 0;
$return       = $_GET['return'] ?? 'perfil'; // perfil ou todas

if ($ocorrenciaId <= 0) {
    echo "ID de ocorrência inválido.";
    exit;
}

// Se POST → atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ocorrenciaId = (int) ($_POST['ocorrencia_id'] ?? 0);
    $pacienteId   = (int) ($_POST['paciente_id'] ?? 0);
    $return       = $_POST['return'] ?? 'perfil';

    $dataOcorrencia     = $_POST['data_ocorrencia'] ?? '';
    $tipoOcorrencia     = trim($_POST['tipo_ocorrencia'] ?? '');
    $descricaoDetalhada = trim($_POST['descricao_detalhada'] ?? '');

    if ($ocorrenciaId <= 0 || $pacienteId <= 0) {
        echo "Dados inválidos.";
        exit;
    }

    $sqlUp = "UPDATE ocorrencias
              SET data_ocorrencia = ?, tipo_ocorrencia = ?, descricao_detalhada = ?
              WHERE id = ?";

    $stmtUp = $conn->prepare($sqlUp);
    $stmtUp->bind_param('sssi', $dataOcorrencia, $tipoOcorrencia, $descricaoDetalhada, $ocorrenciaId);
    $stmtUp->execute();

    if ($return === 'todas') {
        header('Location: ocorrencias_paciente.php?id=' . $pacienteId);
    } else {
        header('Location: perfil_paciente.php?id=' . $pacienteId);
    }
    exit;
}

// Busca ocorrência + paciente
$sql = "SELECT o.id,
               o.paciente_id,
               o.data_ocorrencia,
               o.tipo_ocorrencia,
               o.descricao_detalhada,
               p.nome AS nome_paciente
        FROM ocorrencias o
        JOIN pacientes p ON p.id = o.paciente_id
        WHERE o.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $ocorrenciaId);
$stmt->execute();
$res = $stmt->get_result();
$oc = $res->fetch_assoc();

if (!$oc) {
    echo "Ocorrência não encontrada.";
    exit;
}

$pacienteId = (int) $oc['paciente_id'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar ocorrência</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/styles.css">
  <script src="js/include.js" defer></script>
</head>
<body>

  <div data-include="components/header.html"></div>

  <main class="layout">
    <section class="card">
      <h2>Editar ocorrência</h2>

      <p><strong>Convivente:</strong> <?php echo htmlspecialchars($oc['nome_paciente']); ?></p>

      <form class="form" method="POST">
        <input type="hidden" name="ocorrencia_id" value="<?php echo $ocorrenciaId; ?>">
        <input type="hidden" name="paciente_id" value="<?php echo $pacienteId; ?>">
        <input type="hidden" name="return" value="<?php echo htmlspecialchars($return); ?>">

        <div class="form__linha">
          <div class="form__grupo">
            <label for="data_ocorrencia">Data</label>
            <input
              type="date"
              id="data_ocorrencia"
              name="data_ocorrencia"
              value="<?php echo htmlspecialchars($oc['data_ocorrencia']); ?>"
              required
            >
          </div>

          <div class="form__grupo">
            <label for="tipo_ocorrencia">Tipo de ocorrência</label>
            <input
              type="text"
              id="tipo_ocorrencia"
              name="tipo_ocorrencia"
              value="<?php echo htmlspecialchars($oc['tipo_ocorrencia']); ?>"
              required
            >
          </div>
        </div>

        <div class="form__grupo">
          <label for="descricao_detalhada">Descrição detalhada</label>
          <textarea
            id="descricao_detalhada"
            name="descricao_detalhada"
            rows="4"
            required
          ><?php echo htmlspecialchars($oc['descricao_detalhada']); ?></textarea>
        </div>

        <div style="margin-top:16px; display:flex; gap:12px; flex-wrap:wrap;">
          <button type="submit" class="btn btn--primario">
            Salvar alterações
          </button>

          <?php if ($return === 'todas'): ?>
            <a href="ocorrencias_paciente.php?id=<?php echo $pacienteId; ?>" class="btn btn--primario" style="background:#6b7280;">
              Cancelar
            </a>
          <?php else: ?>
            <a href="perfil_paciente.php?id=<?php echo $pacienteId; ?>" class="btn btn--primario" style="background:#6b7280;">
              Cancelar
            </a>
          <?php endif; ?>
        </div>
      </form>
    </section>
  </main>

</body>
</html>
