//Função para aceitar somente números nos inputs na tela de Cadastro de Insumos nos respectivos campos Tabela, Grupo e Código.
$('#numero-tabela-insumo').keypress(function (e) {
  var keyCode = (e.keyCode ? e.keyCode : e.which);
  if (!(keyCode > 47 && keyCode < 58)) {
    e.preventDefault();
  }
});

$('#numero-do-grupo').keypress(function (e) {
  var keyCode = (e.keyCode ? e.keyCode : e.which);
  if (!(keyCode > 47 && keyCode < 58)) {
    e.preventDefault();
  }
});

//bloqueando caracteres especiais no campo Código do Insumo menos o Hífen(-)
const codigoInsumoB = document.querySelector("#codigo-insumo-formulario");
if (codigoInsumoB != null) {
  codigoInsumoB.addEventListener("keypress", function (e) {
    if (!checkChar(e)) {
      e.preventDefault();
    }
  });
}

function checkChar(e) {
  const char = String.fromCharCode(e.keyCode);
  const pattern = '^[a-zA-Z0-9-Zàèìòùáéíóúâêîôûãõ\b]+$';
  // const pattern = '[a-zA-Z0-9]';

  if (char.match(pattern)) {
    console.log(char);
    return true;
  }
}

// função que seta o campo dentro da MODAL(número da tabela) para aceitar somente números.
$('#numero-tabela-insumo').keypress(function (e) {
  var keyCode = (e.keyCode ? e.keyCode : e.which);
  if (!(keyCode > 47 && keyCode < 58)) {
    e.preventDefault();
  }
});

// função que seta o campo dentro da MODAL(número do Grupo Principal) para aceitar somente números.
$('#numero-do-grupo').keypress(function (e) {
  var keyCode = (e.keyCode ? e.keyCode : e.which);
  if (!(keyCode > 47 && keyCode < 58)) {
    e.preventDefault();
  }
});

// função para bloquear a opção de marcar mais de um checkbox definida por click do input do tipo checbox
function selecionarCheckbox(checkbox) {
  var checkboxes = document.getElementsByTagName("input");
  for (var i = 0; i < checkboxes.length; i++) {
    if (checkboxes[i].type == "checkbox" && checkboxes[i] != checkbox) {
      checkboxes[i].checked = false;
    }
  }
};