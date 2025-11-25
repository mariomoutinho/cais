<?php
session_start();
require 'conexao.php';

// Se não estiver logado, manda para o login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

// termo de busca vindo da URL (GET)
$buscaNome = trim($_GET['q'] ?? '');

// Se tiver busca, filtra; se não tiver, não carrega lista (fica só null)
$listaPacientes = null;

if ($buscaNome !== '') {
    $sqlPacientes = "SELECT id, nome, documento, contato, data_nascimento
                     FROM pacientes
                     WHERE nome LIKE ?
                     ORDER BY nome ASC";

    $stmt = $conn->prepare($sqlPacientes);
    $like = '%' . $buscaNome . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $listaPacientes = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Painel CAIS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/styles.css">
  <script src="js/masks.js" defer></script>
  <script src="js/include.js" defer></script>
  
  
  
</head>
<body>

  <!-- Header padrão -->
  <?php include 'header.php'; ?>

  <main class="layout">
    <!-- Card de cadastro de convivente (paciente) -->
    <div id="cadastro-convivente" data-include="components/paciente.html"></div>

    <!-- Card com busca e resultados de conviventes -->
    <section class="card card--lista-pacientes">
      <h2>Conviventes cadastrados</h2>

      <!-- Barra de busca -->
      <form method="GET" class="busca-convivente" autocomplete="off">
        <label for="busca_nome">Buscar por nome</label>

        <div class="busca-convivente__linha">
          <input
            type="text"
            id="busca_nome"
            name="q"
            placeholder="Digite o nome do convivente"
            value="<?php echo htmlspecialchars($buscaNome ?? '', ENT_QUOTES, 'UTF-8'); ?>"
          >
          <button type="submit" class="btn btn--primario">
            Buscar
          </button>
        </div>

        <!-- Sugestões flutuantes enquanto digita -->
        <div id="busca-sugestoes" class="busca-convivente__sugestoes"></div>
      </form>

      <?php if ($buscaNome === ''): ?>
        <!-- Antes de buscar não mostra lista nenhuma -->
        <p>Digite o nome de um convivente para ver os resultados.</p>

      <?php else: ?>
        <?php if ($listaPacientes === null || $listaPacientes->num_rows === 0): ?>
          <p>Nenhum convivente encontrado.</p>
        <?php else: ?>
          <div class="tabela-pacientes-container">
            <table class="tabela-pacientes">
              <thead>
                <tr>
                  <th>Nome</th>
                  <th>CPF</th>
                  <th>Contato</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($p = $listaPacientes->fetch_assoc()): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($p['nome']); ?></td>
                    <td><?php echo htmlspecialchars($p['documento'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($p['contato'] ?? ''); ?></td>
                    <td>
                      <a
                        href="perfil_paciente.php?id=<?php echo $p['id']; ?>"
                        class="btn btn--link"
                      >
                        Ver perfil
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </section>
  </main>

  <!-- JS do auto-complete flutuante -->
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('busca_nome');
    const box   = document.getElementById('busca-sugestoes');
    let timeoutId = null;

    if (!input || !box) return;

    input.addEventListener('input', function () {
      const termo = input.value.trim();

      // cancela requisição anterior (debounce)
      if (timeoutId) clearTimeout(timeoutId);

      if (termo.length < 1) {
        box.innerHTML = '';
        box.classList.remove('visivel');
        return;
      }

      timeoutId = setTimeout(() => {
        fetch('buscar_conviventes.php?q=' + encodeURIComponent(termo))
          .then(r => r.json())
          .then(dados => {
  if (!Array.isArray(dados) || dados.length === 0) {
    box.innerHTML = '<div class="sugestao-vazia">Nenhum convivente encontrado…</div>';
    box.classList.add('visivel');
    return;
  }

  box.innerHTML = dados.map(item => `
  <a href="perfil_paciente.php?id=${item.id}" class="sugestao-item">
    <div class="sugestao-nome">
      ${item.nome}
    </div>

    <div class="sugestao-linha">
      <span class="sugestao-label">CPF:</span>
      <span class="sugestao-valor">${item.documento || '—'}</span>
    </div>

    <div class="sugestao-linha">
      <span class="sugestao-label">Contato:</span>
      <span class="sugestao-valor">${item.contato || '—'}</span>
    </div>

    <div class="sugestao-linha">
      <span class="sugestao-label">Nascimento:</span>
      <span class="sugestao-valor">${item.nascimento || '—'}</span>
    </div>

    <div class="sugestao-linha">
      <span class="sugestao-label">Idade:</span>
      <span class="sugestao-valor">${item.idade ?? '—'}</span>
    </div>
  </a>
`).join('');


  box.classList.add('visivel');
})

          .catch(err => {
            console.error(err);
            box.innerHTML = '<div class="sugestao-vazia">Erro ao buscar conviventes.</div>';
            box.classList.add('visivel');
          });
      }, 300); // espera 300ms depois da última tecla
    });

    // clique no dropdown
    box.addEventListener('click', function (e) {
      // Botão "+ Cadastrar convivente"
      const btnCadastro = e.target.closest('.btn-cadastrar-convivente');
      if (btnCadastro) {
        const alvo = document.getElementById('cadastro-convivente');
        if (alvo) {
          alvo.scrollIntoView({ behavior: 'smooth' });
        }
        box.classList.remove('visivel');
        return;
      }

      // Clique em uma sugestão
      const btn = e.target.closest('.sugestao-item');
      if (!btn) return;
      const id = btn.dataset.id;
      if (!id) return;
      window.location.href = 'perfil_paciente.php?id=' + id;
    });

    // clicar fora → esconde a caixinha
    document.addEventListener('click', function (e) {
      if (!box.contains(e.target) && e.target !== input) {
        box.classList.remove('visivel');
      }
    });
  });
  </script>
</body>
</html>
