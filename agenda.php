<?php
session_start();
require 'conexao.php';

// Se não estiver logado, manda pro login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$usuarioLogadoId = (int) $_SESSION['usuario_id'];

// ID do convivente vindo por GET
$pacienteId = isset($_GET['paciente_id']) ? (int) $_GET['paciente_id'] : 0;
if ($pacienteId <= 0) {
    echo "ID de convivente inválido.";
    exit;
}

// Busca dados básicos do convivente
$sqlPac = "SELECT id, nome FROM pacientes WHERE id = ?";
$stmtPac = $conn->prepare($sqlPac);
$stmtPac->bind_param('i', $pacienteId);
$stmtPac->execute();
$resPac = $stmtPac->get_result();
$paciente = $resPac->fetch_assoc();

if (!$paciente) {
    echo "Convivente não encontrado.";
    exit;
}

/**
 * AGENDAMENTOS DESTE CONVIVENTE
 */
$sqlAg = "SELECT a.id,
                 a.data,
                 a.hora,
                 a.tipo,
                 a.descricao,
                 a.status,
                 u.nome AS profissional
          FROM agendamentos a
          LEFT JOIN usuarios u ON u.id = a.usuario_id
          WHERE a.paciente_id = ?
          ORDER BY a.data DESC, a.hora DESC
          LIMIT 20";

$stmtAg = $conn->prepare($sqlAg);
if (!$stmtAg) {
    die('Erro ao preparar consulta de agendamentos do convivente: ' . $conn->error);
}

$stmtAg->bind_param('i', $pacienteId);
$stmtAg->execute();
$listaAgendamentos = $stmtAg->get_result();

/**
 * TODAS AS MARCAÇÕES DO USUÁRIO LOGADO (MINHA AGENDA)
 */
$sqlAgUsuario = "SELECT a.id,
                        a.data,
                        a.hora,
                        a.tipo,
                        a.descricao,
                        a.status,
                        p.nome AS paciente
                 FROM agendamentos a
                 LEFT JOIN pacientes p ON p.id = a.paciente_id
                 WHERE a.usuario_id = ?
                 ORDER BY a.data DESC, a.hora DESC
                 LIMIT 50";

$stmtAgUsuario = $conn->prepare($sqlAgUsuario);
if (!$stmtAgUsuario) {
    die('Erro ao preparar consulta de agendamentos do usuário: ' . $conn->error);
}

$stmtAgUsuario->bind_param('i', $usuarioLogadoId);
$stmtAgUsuario->execute();
$listaAgUsuario = $stmtAgUsuario->get_result();

/**
 * CALENDÁRIO: organizar marcações do usuário logado por data
 */

// Mês/ano atuais (pode depois receber por GET se quiser navegar)
$ano = isset($_GET['ano']) ? (int) $_GET['ano'] : (int) date('Y');
$mes = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('n');

// Garante valores válidos
if ($mes < 1 || $mes > 12) {
    $mes = (int) date('n');
}
if ($ano < 2000 || $ano > 2100) {
    $ano = (int) date('Y');
}

$primeiroDiaMes = sprintf('%04d-%02d-01', $ano, $mes);
$ultimoDiaMes   = date('Y-m-t', strtotime($primeiroDiaMes));

// Buscar agendamentos do usuário logado dentro desse mês
$sqlCal = "SELECT a.id,
                  a.data,
                  a.hora,
                  a.tipo,
                  a.status,
                  p.nome AS paciente
           FROM agendamentos a
           LEFT JOIN pacientes p ON p.id = a.paciente_id
           WHERE a.usuario_id = ?
             AND a.data BETWEEN ? AND ?
           ORDER BY a.data, a.hora";

$stmtCal = $conn->prepare($sqlCal);
if (!$stmtCal) {
    die('Erro ao preparar consulta de calendário: ' . $conn->error);
}
$stmtCal->bind_param('iss', $usuarioLogadoId, $primeiroDiaMes, $ultimoDiaMes);
$stmtCal->execute();
$resCal = $stmtCal->get_result();

// Organizar por data
$eventosPorData = [];
while ($row = $resCal->fetch_assoc()) {
    $dataKey = $row['data']; // formato YYYY-MM-DD
    if (!isset($eventosPorData[$dataKey])) {
        $eventosPorData[$dataKey] = [];
    }
    $eventosPorData[$dataKey][] = $row;
}

// Infos auxiliares pro calendário
$timestampPrimeiroDia = strtotime($primeiroDiaMes);
$diaSemanaPrimeiro    = (int) date('N', $timestampPrimeiroDia); // 1 = segunda, 7 = domingo
$totalDiasMes         = (int) date('t', $timestampPrimeiroDia);

// Nome do mês (em português simples)
$nomesMes = [
    1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
    5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
    9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
];
$nomeMesAtual = $nomesMes[$mes] . ' de ' . $ano;

// Navegação simples de mês anterior/próximo
$mesAnterior = $mes - 1;
$anoAnterior = $ano;
if ($mesAnterior < 1) {
    $mesAnterior = 12;
    $anoAnterior--;
}

$mesProximo = $mes + 1;
$anoProximo = $ano;
if ($mesProximo > 12) {
    $mesProximo = 1;
    $anoProximo++;
}

// Link base mantendo o paciente_id
$baseLinkAgenda = 'agenda.php?paciente_id=' . $pacienteId;
$linkMesAnterior = $baseLinkAgenda . '&ano=' . $anoAnterior . '&mes=' . $mesAnterior;
$linkMesProximo  = $baseLinkAgenda . '&ano=' . $anoProximo . '&mes=' . $mesProximo;

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Agenda do convivente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

  <?php include 'header.php'; ?>

  <main class="layout">
    <!-- CARD 1: Agenda deste convivente -->
    <section class="card">
      <h2>Agenda do convivente</h2>

      <p>
        Convivente:
        <strong><?php echo htmlspecialchars($paciente['nome']); ?></strong>
      </p>

      <!-- Formulário de novo agendamento -->
      <form class="form" action="salvar_agendamento.php" method="POST">
        <input type="hidden" name="paciente_id" value="<?php echo $paciente['id']; ?>">

        <div class="form__linha">
          <div class="form__grupo">
            <label for="data">Data</label>
            <input type="date" id="data" name="data" required>
          </div>

          <div class="form__grupo">
            <label for="hora">Horário</label>
            <input type="time" id="hora" name="hora" required>
          </div>
        </div>

        <div class="form__grupo">
          <label for="tipo">Tipo de atividade</label>
          <select id="tipo" name="tipo" required>
            <option value="">Selecione...</option>
            <option value="Consulta individual">Consulta individual</option>
            <option value="Encaminhamento">Encaminhamento</option>
            <option value="Grupo / oficina">Grupo / oficina</option>
            <option value="Atividade de articulação">Atividade de articulação</option>
            <option value="Visita domiciliar">Visita domiciliar</option>
            <option value="Outro">Outro</option>
          </select>
        </div>

        <div class="form__grupo">
          <label for="descricao">Descrição / Observações</label>
          <textarea
            id="descricao"
            name="descricao"
            rows="4"
            placeholder="Descreva o objetivo, local, participantes, combinações, etc."
          ></textarea>
        </div>

        <button type="submit" class="btn btn--primario">
          Salvar agendamento
        </button>
      </form>

      <!-- Lista de agendamentos deste convivente -->
      <div style="margin-top: 24px;">
        <h3>Agendamentos deste convivente</h3>

        <?php if ($listaAgendamentos->num_rows === 0): ?>
          <p class="text-muted">Nenhum agendamento registrado para este convivente.</p>
        <?php else: ?>
          <div class="lista-ocorrencias-container">
            <ul class="lista-ocorrencias">
              <?php while ($ag = $listaAgendamentos->fetch_assoc()): ?>
                <?php
                  $dataBr = '';
                  if (!empty($ag['data']) && $ag['data'] !== '0000-00-00') {
                    $dataObj = new DateTime($ag['data']);
                    $dataBr = $dataObj->format('d/m/Y');
                  }
                  $hora = substr($ag['hora'] ?? '', 0, 5);
                ?>
                <li class="lista-ocorrencias__item">
                  <div class="lista-ocorrencias__cabecalho">
                    <span class="lista-ocorrencias__data">
                      <?php echo $dataBr ?: 'Data não informada'; ?> às <?php echo $hora ?: '--:--'; ?>
                    </span>
                    <span class="lista-ocorrencias__tipo">
                      <?php echo htmlspecialchars($ag['tipo']); ?>
                    </span>
                    <?php if (!empty($ag['profissional'])): ?>
                      <span class="lista-ocorrencias__profissional">
                        Profissional: <?php echo htmlspecialchars($ag['profissional']); ?>
                      </span>
                    <?php endif; ?>
                    <span class="lista-ocorrencias__tipo">
                      Status: <?php echo htmlspecialchars($ag['status']); ?>
                    </span>
                  </div>

                  <p class="lista-ocorrencias__descricao">
                    <?php echo nl2br(htmlspecialchars($ag['descricao'] ?? '')); ?>
                  </p>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>

      <div style="margin-top: 16px;">
        <a
          href="perfil_paciente.php?id=<?php echo $paciente['id']; ?>"
          class="btn btn--primario"
          style="background:#4b5563;"
        >
          Voltar para o perfil do convivente
        </a>
      </div>
    </section>

        <!-- CARD 2: Calendário das marcações do usuário logado -->
    <section class="card">
      <div class="calendar__header">
        <h2>Minha agenda no mês</h2>
        <div class="calendar__month-nav">
          <a href="<?php echo htmlspecialchars($linkMesAnterior); ?>" class="calendar__nav-btn">&laquo;</a>
          <span class="calendar__month-label"><?php echo htmlspecialchars($nomeMesAtual); ?></span>
          <a href="<?php echo htmlspecialchars($linkMesProximo); ?>" class="calendar__nav-btn">&raquo;</a>
        </div>
      </div>

      <p class="text-muted">
        Dias com marcações aparecem destacados. Passe o mouse sobre o dia para ver os detalhes.
      </p>

      <div class="calendar">
        <div class="calendar__weekdays">
          <div>Seg</div>
          <div>Ter</div>
          <div>Qua</div>
          <div>Qui</div>
          <div>Sex</div>
          <div>Sab</div>
          <div>Dom</div>
        </div>

        <div class="calendar__grid">
          <?php
          // Espaços em branco antes do primeiro dia (segunda = 1)
          for ($i = 1; $i < $diaSemanaPrimeiro; $i++): ?>
            <div class="calendar__day calendar__day--empty"></div>
          <?php endfor; ?>

          <?php
          for ($dia = 1; $dia <= $totalDiasMes; $dia++):
              $dataAtual = sprintf('%04d-%02d-%02d', $ano, $mes, $dia);
              $temEventos = isset($eventosPorData[$dataAtual]);
          ?>
            <div class="calendar__day <?php echo $temEventos ? 'calendar__day--has-event' : ''; ?>">
              <span class="calendar__day-number"><?php echo $dia; ?></span>

              <?php if ($temEventos): ?>
                <span class="calendar__dot"></span>

                <div class="calendar__tooltip">
                  <div class="calendar__tooltip-title">
                    <?php
                      $dataObjDia = new DateTime($dataAtual);
                      echo $dataObjDia->format('d/m/Y');
                    ?>
                  </div>
                  <?php foreach ($eventosPorData[$dataAtual] as $ev): ?>
                    <div class="calendar__tooltip-item">
                      <div class="calendar__tooltip-line">
                        <strong><?php echo substr($ev['hora'], 0, 5); ?></strong>
                        &mdash;
                        <?php echo htmlspecialchars($ev['tipo']); ?>
                      </div>
                      <div class="calendar__tooltip-line">
                        Convivente: <?php echo htmlspecialchars($ev['paciente'] ?? '—'); ?>
                      </div>
                      <div class="calendar__tooltip-line">
                        Status: <?php echo htmlspecialchars($ev['status']); ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    </section>

  </main>

</body>
</html>
