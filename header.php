<?php
// Garante sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se você já guarda o nome do usuário na sessão, usa aqui.
// Se ainda não guarda, deixa 'Profissional' provisoriamente.
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Profissional';
?>
<header class="header">
  <div class="header__inner">

    <!-- Lado esquerdo: logo + título (AGORA É LINK) -->
    <a href="index.php#cadastro-convivente" class="header__left">
      <div class="header__logo">
        <img src="img/logo-cais.png" alt="Logo CAIS" style="max-width: 28px; max-height: 28px;">
      </div>

      <div>
        <h1 class="header__title">CAIS</h1>
        <p class="header__subtitle">Painel de Acompanhamento Clínico</p>
      </div>
    </a>

    <!-- Lado direito: saudação + sair -->
    <div class="header__right">
      <span class="header__user">
        Olá, <?php echo htmlspecialchars($nomeUsuario); ?>
      </span>

      <form action="logout.php" method="POST" style="margin: 0;">
        <button type="submit" class="header__logout-btn">Sair</button>
      </form>
    </div>

  </div>
</header>
