// js/perfil_paciente.js
document.addEventListener('DOMContentLoaded', function () {
  // Apenas confirmação ao apagar ocorrências
  const linksExcluir = document.querySelectorAll('.js-excluir-ocorrencia');

  linksExcluir.forEach((link) => {
    link.addEventListener('click', function (e) {
      const ok = confirm('Tem certeza que deseja excluir esta ocorrência?');
      if (!ok) {
        e.preventDefault();
      }
    });
  });
});
