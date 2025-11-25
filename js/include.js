// js/include.js
document.addEventListener('DOMContentLoaded', function () {
  const includes = document.querySelectorAll('[data-include]');

  includes.forEach(function (el) {
    const url = el.getAttribute('data-include');
    if (!url) return;

    fetch(url)
      .then(function (resp) {
        if (!resp.ok) throw new Error('Erro ao carregar ' + url);
        return resp.text();
      })
      .then(function (html) {
        el.outerHTML = html;

        // Depois de injetar o HTML, aplicar máscaras se a função existir
        if (window.initMasksIfNeeded) {
          window.initMasksIfNeeded();
        }
      })
      .catch(function (err) {
        console.error(err);
        el.innerHTML = '<p style="color:red;">Erro ao carregar componente.</p>';
      });
  });

  // Se por algum motivo já existir formulário na página raiz
  if (window.initMasksIfNeeded) {
    window.initMasksIfNeeded();
  }
});
