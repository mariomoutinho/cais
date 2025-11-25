<?php
session_start();
require 'conexao.php';
require 'formatacao.php';
// Se não estiver logado, manda para o login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioLogadoId = (int) $_SESSION['usuario_id'];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "ID de convivente inválido.";
    exit;
}

// Busca convivente no banco
$sql = "SELECT id, nome, documento, data_nascimento, contato, observacoes_gerais
        FROM pacientes
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$paciente = $result->fetch_assoc();

if (!$paciente) {
    echo "Convivente não encontrado.";
    exit;
}

// Formata data de nascimento (se houver)
$dataNascFormatada = '';
if (!empty($paciente['data_nascimento']) && $paciente['data_nascimento'] !== '0000-00-00') {
    $dataObj = new DateTime($paciente['data_nascimento']);
    $dataNascFormatada = $dataObj->format('d/m/Y');
}

// Busca as ÚLTIMAS 5 ocorrências desse convivente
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
          LIMIT 5";

$stmtOc = $conn->prepare($sqlOc);
$stmtOc->bind_param('i', $id);
$stmtOc->execute();
$listaOcorrencias = $stmtOc->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Perfil do convivente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS -->
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/styles.css">

  <!-- JS globais -->
  <script src="js/include.js" defer></script>

  <!-- JS específico desta página (SOAP + excluir) -->
  <script src="js/perfil_paciente.js" defer></script>
</head>
<body>

  <?php include 'header.php'; ?>

  <main class="layout">
    <!-- CARD PERFIL -->
    <section class="card">
      <h2>Perfil do convivente</h2>

      <p>
        <strong>Nome:</strong> <?php echo htmlspecialchars($paciente['nome']); ?></p>
      <p>
        <strong>CPF:</strong> <?php echo htmlspecialchars(formatarCpf($paciente['documento'] ?? '' )); ?>
      </p>
      <p>
        <strong>Data de nascimento:</strong> <?php echo $dataNascFormatada ?: '—'; ?></p>
      <p>
        <strong>Contato:</strong><?php echo htmlspecialchars(formatarTelefone($paciente['contato'] ?? '' )); ?>
      </p>     
      <p>
        <strong>Observações:</strong> <?php echo nl2br(htmlspecialchars($paciente['observacoes_gerais'] ?? '')); ?>
      </p>

      <div style="margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
  <a href="index.php#cadastro-convivente" class="btn btn--primario">
    Voltar para lista / cadastro
  </a>

  <a
    href="editar_convivente.php?id=<?php echo $paciente['id']; ?>"
    class="btn btn--primario"
    style="background:#10b981;"
  >
    Editar dados do convivente
  </a>

  <a
    href="agenda.php?paciente_id=<?php echo $paciente['id']; ?>"
    class="btn btn--primario"
    style="background:#4f46e5;"
  >
    Agenda / Agendar atendimento
  </a>
</div>

    </section>

    <!-- CARD REGISTRO DE OCORRÊNCIAS -->
    <section class="card">
      <h2>Registro de ocorrências</h2>

      <form class="form" action="salvar_ocorrencia.php" method="POST">
  <!-- MUITO IMPORTANTE: id do convivente -->
  <input type="hidden" name="paciente_id" value="<?php echo $paciente['id']; ?>">

  <div class="form__linha">
    <div class="form__grupo">
      <label for="data_ocorrencia">Data</label>
      <input
        type="date"
        id="data_ocorrencia"
        name="data_ocorrencia"
        required
      >
    </div>

    <div class="form__grupo">
      <label for="tipo_ocorrencia">Tipo de ocorrência</label>
      <select id="tipo_ocorrencia" name="tipo_ocorrencia" required>
        <option value="">Selecione...</option>
        <option value="Crise emocional">Crise emocional</option>
        <option value="Uso de substância">Uso de substância</option>
        <option value="Contato com família">Contato com família</option>
        <option value="Encaminhamento">Encaminhamento</option>
        <option value="Atendimento individual">Atendimento individual</option>
        <option value="Grupo / oficina">Grupo / oficina</option>
        <option value="Intercorrência clínica">Intercorrência clínica</option>
        <option value="Outro">Outro</option>
      </select>
    </div>
  </div>

  <div class="form__grupo">
    <label for="descricao">Descrição detalhada</label>
    <textarea
      id="descricao"
      name="descricao"
      rows="5"
      placeholder="Descreva o que aconteceu, contexto, desfecho e encaminhamentos."
      required
    ></textarea>
  </div>

  <button type="submit" class="btn btn--primario">
    Registrar ocorrência
  </button>
</form>

      </form>

      <!-- LISTA DAS ÚLTIMAS 5 OCORRÊNCIAS -->
      <div style="margin-top: 24px;">
        <h3>Ocorrências registradas (últimas 5)</h3>

        <?php if ($listaOcorrencias->num_rows === 0): ?>
          <p>Nenhuma ocorrência registrada para este convivente.</p>
        <?php else: ?>
          <div class="lista-ocorrencias-container">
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
                      href="editar_ocorrencia.php?id=<?php echo $oc['id']; ?>&return=perfil&paciente_id=<?php echo $paciente['id']; ?>"
                      class="btn btn--link btn--acao"
                    >
                      Editar
                    </a>

                    <!-- sem onclick, apenas classe para o JS usar -->
                    <a
                      href="excluir_ocorrencia.php?id=<?php echo $oc['id']; ?>&paciente_id=<?php echo $paciente['id']; ?>&return=perfil"
                      class="btn btn--link btn--acao btn--acao-excluir js-excluir-ocorrencia"
                    >
                      Apagar
                    </a>
                  </div>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>

          <div style="margin-top: 12px;">
            <a
              href="ocorrencias_paciente.php?id=<?php echo $paciente['id']; ?>"
              class="btn btn--primario"
              style="background:#4b5563;"
            >
              Ver todas as ocorrências
            </a>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Modal SOAP (só HTML) -->
  <!-- Modal SOAP com IA -->

    </div>
  </div>
</div>


</body>
</html>
