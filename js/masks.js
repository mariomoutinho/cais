// js/masks.js

// Remove tudo que não for número
function somenteNumeros(valor) {
  if (!valor) return '';
  return valor.replace(/\D+/g, '');
}

// Formata CPF enquanto digita
function formatarCpf(valor) {
  let v = somenteNumeros(valor).slice(0, 11); // máximo 11 dígitos

  if (v.length > 9) {
    return v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
  }
  if (v.length > 6) {
    return v.replace(/(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
  }
  if (v.length > 3) {
    return v.replace(/(\d{3})(\d{0,3})/, '$1.$2');
  }
  return v;
}

// Formata telefone (fixo ou celular) enquanto digita
function formatarTelefone(valor) {
  let v = somenteNumeros(valor).slice(0, 11); // máx 11 dígitos (DDD + 9 + 4)

  if (v.length <= 2) {
    return '(' + v;
  }
  if (v.length <= 6) {
    return v.replace(/(\d{2})(\d{0,4})/, '($1) $2');
  }
  if (v.length <= 10) {
    // fixo: (81) 3333-4444
    return v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
  }
  // celular: (81) 9 9999-9999
  return v.replace(/(\d{2})(\d{1})(\d{4})(\d{0,4})/, '($1) $2 $3-$4');
}

// Só pra ter certeza que o arquivo carregou
console.log('masks.js carregado');

// Espera o DOM ficar pronto e registra um listener global
document.addEventListener('DOMContentLoaded', function () {
  // usa captura (true) pra gente pegar o evento mesmo se outro script
  // der stopPropagation na fase de bolha
  document.addEventListener('input', function (e) {
    const alvo = e.target;
    if (!(alvo instanceof HTMLInputElement || alvo instanceof HTMLTextAreaElement)) {
      return;
    }

    // Campo de CPF
    if (alvo.classList.contains('js-cpf')) {
      const valorFormatado = formatarCpf(alvo.value);
      alvo.value = valorFormatado;
    }

    // Campo de telefone
    if (alvo.classList.contains('js-telefone')) {
      const valorFormatado = formatarTelefone(alvo.value);
      alvo.value = valorFormatado;
    }
  }, true);
});
