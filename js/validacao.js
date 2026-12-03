
document.querySelectorAll('form[data-validar]').forEach(function (form) {

  function mostrarErro(campo, mensagem) {
    limparErro(campo);
    campo.classList.add('invalido');
    var span = document.createElement('span');
    span.className = 'msg-erro';
    span.textContent = mensagem;
    campo.insertAdjacentElement('afterend', span);
  }

  function limparErro(campo) {
    campo.classList.remove('invalido');
    var prox = campo.nextElementSibling;
    if (prox && prox.classList.contains('msg-erro')) { prox.remove(); }
  }

  function mensagemPara(campo) {
    var v = campo.validity;
    if (v.valueMissing) { return 'Preencha este campo.'; }
    if (v.typeMismatch) { return 'Informe um e-mail válido.'; }
    if (v.tooShort) { return 'Use pelo menos ' + campo.minLength + ' caracteres.'; }
    if (v.rangeUnderflow) { return 'O valor mínimo é ' + campo.min + '.'; }
    if (v.rangeOverflow) { return 'O valor máximo é ' + campo.max + '.'; }
    return 'Valor inválido.';
  }

  form.addEventListener('submit', function (ev) {
    var ok = true;

    form.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), select').forEach(function (campo) {
      limparErro(campo);
      if (!campo.checkValidity()) { mostrarErro(campo, mensagemPara(campo)); ok = false; }
    });


    form.querySelectorAll('fieldset[data-min-check]').forEach(function (grupo) {
      var minimo = parseInt(grupo.getAttribute('data-min-check'), 10);
      var marcados = grupo.querySelectorAll('input[type=checkbox]:checked').length;
      var antigo = grupo.querySelector('.msg-erro');
      if (antigo) { antigo.remove(); }
      if (marcados < minimo) {
        var span = document.createElement('span');
        span.className = 'msg-erro';
        span.textContent = 'Escolha pelo menos ' + minimo + ' opção.';
        grupo.appendChild(span);
        ok = false;
      }
    });

    if (!ok) { ev.preventDefault(); }
  });
});
