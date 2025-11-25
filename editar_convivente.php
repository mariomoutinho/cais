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

// Se veio POST, atualizar dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pacienteId = (int) ($_POST['id'] ?? 0);

    $nome        = trim($_POST['nome'] ?? '');
    $documento   = preg_replace('/\D+/', '', $_POST['documento'] ?? '');
    $contato     = preg_replace('/\D+/', '', $_POST['contato'] ?? '');
    $dataNasc    = $_POST['data_nascimento'] ?? null;
    $observacoes = trim($_POST['observacoes_gerais'] ?? '');

    if ($pacienteId <= 0 || $nome === '') {
        echo "Dados inválidos.";
        exit;
    }

    $sqlUp = "UPDATE pacientes
              SET nome = ?, documento = ?, data_nascimento = ?, contato = ?, observacoes_gerais = ?
              WHERE id = ?";

    $stmtUp = $conn->prepare($sqlUp);
    $stmtUp->bind_param(
        'sssssi',
        $nome,
        $documento,
        $dataNasc,
        $contato,
        $observacoes,
        $pacienteId
    );
    $stmtUp->execute();

    header('Location: perfil_paciente.php?id=' . $pacienteId);
    exit;
}

// Busca dados atuais do convivente
$sqlPac = "SELECT id, nome, documento, data_nascimento, contato, observacoes_gerais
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

// Helpers de formatação
function formatarCpf($cpf) {
    $cpfNum = preg_replace('/\D+/', '', $cpf ?? '');
    if (strlen($cpfNum) !== 11) {
        return $cpf;
    }
    return substr($cpfNum, 0, 3) . '.' .
           substr($cpfNum, 3, 3) . '.' .
           substr($cpfNum, 6, 3) . '-' .
           substr($cpfNum, 9, 2);
}

function formatarTelefone($tel) {
    $t = preg_replace('/\D+/', '', $tel ?? '');
    if (strlen($t) < 10) return $tel;
    if (strlen($t) === 10) {
        return sprintf('(%s) %s-%s',
            substr($t,0,2),
            substr($t,2,4),
            substr($t,6));
    }
    return sprintf('(%s) %s%s-%s',
        substr($t,0,2),
        substr($t,2,1),
        substr($t,3,4),
        substr($t,7));
}

$cpfFormatado   = formatarCpf($paciente['documento']);
$telFormatado   = formatarTelefone($paciente['contato']);
$dataNascValue  = $paciente['data_nascimento']; // já está em formato YYYY-MM-DD no banco
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar convivente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS do header e do restante da página -->
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/styles.css">

  <!-- JS para incluir header.html e máscaras de CPF/telefone -->
  <script src="js/include.js" defer></script>
  <script src="js/masks.js" defer></script>
</head>
<body>

  <!-- Header padrão -->
  <?php include 'header.php'; ?>

  <main class="layout">
    <section class="card">
      <h2>Editar convivente</h2>

      <form class="form" method="POST">
        <input type="hidden" name="id" value="<?php echo $pacienteId; ?>">

        <div class="form__grupo">
          <label for="nome">Nome completo</label>
          <input
            type="text"
            id="nome"
            name="nome"
            value="<?php echo htmlspecialchars($paciente['nome']); ?>"
            required
          >
        </div>

        <div class="form__linha">
          <div class="form__grupo">
            <label for="cpf">CPF</label>
            <input
               type="text"
  id="cpf"
  name="documento"
  class="js-cpf"
  maxlength="14"
  value="<?php echo htmlspecialchars($paciente['documento'] ?? ''); ?>"
            >
          </div>

          <div class="form__grupo">
            <label for="data_nascimento">Data de nascimento</label>
            <input
              type="date"
              id="data_nascimento"
              name="data_nascimento"
              value="<?php echo htmlspecialchars($dataNascValue ?? ''); ?>"
            >
          </div>
        </div>

        <div class="form__grupo">
          <label for="contato">Contato</label>
          <input
            type="text"
  id="contato"
  name="contato"
  class="js-telefone"
  maxlength="15"
  value="<?php echo htmlspecialchars($paciente['contato'] ?? ''); ?>"
          >
        </div>

        <div class="form__grupo">
          <label for="observacoes_gerais">Observações gerais</label>
          <textarea
            id="observacoes_gerais"
            name="observacoes_gerais"
            rows="4"
          ><?php echo htmlspecialchars($paciente['observacoes_gerais'] ?? ''); ?></textarea>
        </div>

        <div style="margin-top:16px; display:flex; gap:12px; flex-wrap:wrap;">
          <button type="submit" class="btn btn--primario">
            Salvar alterações
          </button>

          <a href="perfil_paciente.php?id=<?php echo $pacienteId; ?>" class="btn btn--primario" style="background:#6b7280;">
            Cancelar
          </a>
        </div>
      </form>
    </section>
  </main>

</body>
</html>
