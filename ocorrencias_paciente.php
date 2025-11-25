<?php
session_start();
require 'conexao.php';

// Se não estiver logado, manda pro login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioLogadoId = (int) $_SESSION['usuario_id'];

// ID do convivente
$pacienteId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($pacienteId <= 0) {
    echo "ID de convivente inválido.";
    exit;
}

// Busca dados do convivente
$sqlPac = "SELECT id, nome, documento
           FROM pacientes
           WHERE id = ?";
$stmtPac = $conn->prepare($sqlPac);
$stmtPac->bind_param('i', $pacienteId);
$stmtPac->execute();
$resPac = $stmtPac->get_result();
$paciente = $resPac->fetch_assoc();

if (!$paciente) {
    echo "Convivente não encontrado.";
    exit;
}

// Paginação: quantos por página?
$perPageAllowed = [10, 30, 50];
$perPage = isset($_GET['per_page']) ? (int) $_GET['per_page'] : 10;
if (!in_array($perPage, $perPageAllowed)) {
    $perPage = 10;
}

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Total de ocorrências
$sqlCount = "SELECT COUNT(*) AS total FROM ocorrencias WHERE paciente_id = ?";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->bind_param('i', $pacienteId);
$stmtCount->execute();
$resCount = $stmtCount->get_result()->fetch_assoc();
$totalOcorrencias = (int) $resCount['total'];

$totalPages = max(1, ceil($totalOcorrencias / $perPage));

// Busca ocorrências desta página
$sqlOc = "SELECT o.id,
                 o.data_ocorrencia,
                 o.tipo_ocorrencia,
                 o.descricao_detalhada,
                 o.criado_em,
                 u.nome AS profissional
          FROM ocorrencias o
          LEFT JOIN usuarios u ON u.id = o.usuario_id
          WHERE o.paciente_id = ?
          ORDER BY o.data_ocorrencia DESC, o.id DESC
          LIMIT ? OFFSET ?";

$stmtOc = $conn->prepare($sqlOc);
$stmtOc->bind_param('iii', $pacienteId, $perPage, $offset);
$stmtOc->execute();
$listaOcorrencias = $stmtOc->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Ocorrências - <?php echo htmlspecialchars($paciente['nome']); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS -->
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/styles.css">

  <!-- script que inclui o header.html -->
  <script src="js/include.js" defer></script>
</head>
<body>

  <!-- Header padrão -->
  <?php include 'header.php'; ?>


  <main class="layout">
    <section class="card">
      <h2>Ocorrências do convivente</h2>

      <p><strong>Nome:</strong> <?php echo htmlspecialchars($paciente['nome']); ?></p>
      <p><strong>CPF:</strong> <?php echo htmlspecialchars($paciente['documento'] ?? ''); ?></p>

      <!-- Controles de quantidade por página -->
      <div style="margin-top: 16px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <span>Mostrar:</span>
        <?php foreach ($perPageAllowed as $opt): ?>
          <a
            href="ocorrencias_paciente.php?id=<?php echo $pacienteId; ?>&per_page=<?php echo $opt; ?>&page=1"
            class="btn btn--link"
            style="<?php echo $perPage === $opt ? 'font-weight:700;text-decoration:underline;' : ''; ?>"
          >
            <?php echo $opt; ?> por página
          </a>
        <?php endforeach; ?>
      </div>

      <div style="margin-top: 16px;">
        <?php if ($totalOcorrencias === 0): ?>
          <p>Nenhuma ocorrência registrada para este convivente.</p>
        <?php else: ?>
          <ul class="lista-ocorrencias">
            <?php while ($oc = $listaOcorrencias->fetch_assoc()): ?>
              <?php
                $dataOc = '';
                if (!empty($oc['data_ocorrencia']) && $oc['data_ocorrencia'] !== '0000-00-00') {
                    $dataObj = new DateTime($oc['data_ocorrencia']);
                    $dataOc = $dataObj->format('d/m/Y');
                }
              ?>
              <li class="lista-ocorrencias__item">
                <div class="lista-ocorrencias__cabecalho">
                  <span class="lista-ocorrencias__data"><?php echo $dataOc ?: 'Data não informada'; ?></span>
                  <span class="lista-ocorrencias__tipo"><?php echo htmlspecialchars($oc['tipo_ocorrencia']); ?></span>
                  <?php if (!empty($oc['profissional'])): ?>
                    <span class="lista-ocorrencias__profissional">
                      Profissional: <?php echo htmlspecialchars($oc['profissional']); ?>
                    </span>
                  <?php endif; ?>
                </div>

                <p class="lista-ocorrencias__descricao">
                  <?php echo nl2br(htmlspecialchars($oc['descricao_detalhada'])); ?>
                </p>

                <div class="lista-ocorrencias__acoes">
                  <a
                    href="editar_ocorrencia.php?id=<?php echo $oc['id']; ?>&return=todas&paciente_id=<?php echo $pacienteId; ?>"
                    class="btn btn--link btn--acao"
                  >
                    Editar
                  </a>
                  <a
                    href="excluir_ocorrencia.php?id=<?php echo $oc['id']; ?>&paciente_id=<?php echo $pacienteId; ?>&return=todas"
                    class="btn btn--link btn--acao btn--acao-excluir"
                    onclick="return confirm('Tem certeza que deseja excluir esta ocorrência?');"
                  >
                    Apagar
                  </a>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>

          <!-- Paginação -->
          <div style="margin-top: 16px; display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <span>Página <?php echo $page; ?> de <?php echo $totalPages; ?></span>

            <?php if ($page > 1): ?>
              <a
                href="ocorrencias_paciente.php?id=<?php echo $pacienteId; ?>&per_page=<?php echo $perPage; ?>&page=<?php echo $page - 1; ?>"
                class="btn btn--link"
              >
                « Anterior
              </a>
            <?php endif; ?>

            <?php if ($page < $totalPages): ?>
              <a
                href="ocorrencias_paciente.php?id=<?php echo $pacienteId; ?>&per_page=<?php echo $perPage; ?>&page=<?php echo $page + 1; ?>"
                class="btn btn--link"
              >
                Próxima »
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div style="margin-top: 24px;">
        <a href="perfil_paciente.php?id=<?php echo $pacienteId; ?>" class="btn btn--primario">
          Voltar ao perfil
        </a>
      </div>
    </section>
  </main>

</body>
</html>
