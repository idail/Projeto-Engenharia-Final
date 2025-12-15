$(document).ready(function (e) {
  $("#cep-endereco").mask("99.999-999");
  $("#cpf-responsavel").mask("999.999.999-99");
  $("#telefone-responsavel").mask("(99) 99999-9999");
  $("#celular-responsavel").mask("(99) 99999-9999");
  $("#cnpj").mask("99.999.999/9999-99");

  $("#exibi-mensagem-erro-inserir-obra").hide();
  $("#exibi-mensagem-obra-quando-inserida").hide();

  const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

  $("#email-responsavel").on("input", function () {
    const email = $(this).val();
    if (emailRegex.test(email)) {
      //$('#emailError').hide(); // E-mail válido
      console.log("valido");
    } else {
      //$('#emailError').show(); // E-mail inválido
      console.log("nao valido");
    }
  });

  let url_obra = window.location.href;

  if(url_obra === "https://idailneto.com.br/engenharia/visao/template/cadastros_obra")
  {
    $.ajax({
      url: "../../API/ObraAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_obra: "BuscarCodigoObraCadastro",
      },
      success: function (retorno_obra) {
        debugger;
  
        if (retorno_obra === 0) {
          let codigo_inicial_exibicao = retorno_obra + 1;
          $("#codigo-obra").val(codigo_inicial_exibicao);
        } else {
          let codigo_exibicao = retorno_obra + 1;
          $("#codigo-obra").val(codigo_exibicao);
        }
      },
      error: function (xhr, status, error) {},
    });
  }
});

$(document).on("click", "#cadastrar-obra", function (e) {
  e.preventDefault();

  debugger;

  // Obter todos os inputs
  const inputs = {
    nomeObra: $("#nome-obra"),
    nomeComercialObra: $("#nome-comercial-obra"),
    dataCadastroObra: $("#data-cadastro-obra"),
    tipoRegistroObra: $("#tipo-registro-obra"),
    enderecoObra: $("#endereco-obra"),
    numeroObra: $("#numero-obra"),
    enderecoFiscal:$("#endereco-fiscal"),
    numeroEnderecoFiscal:$("#numero-endereco-fiscal"),
    complementoObra: $("#complemento-obra"),
    bairroObra: $("#bairro-obra"),
    municipioObra: $("#municipio-obra"),
    cepEnderecoObra: $("#cep-endereco"),
    contatoResponsavelObra: $("#contato-responsavel"),
    cpfResponsavelObra: $("#cpf-responsavel"),
    telefoneResponsavelObra: $("#telefone-responsavel"),
    celularResponsavelObra: $("#celular-responsavel"),
    emailResponsavelObra: $("#email-responsavel"),
    cnpjObra: $("#cnpj"),
    inscricaoEstadualObra: $("#inscricao-estadual"),
    observacaoObra: $("#observacao"),
  };

  let hasError = false;

  // Validação dos campos
  for (const key in inputs) {
    const input = inputs[key];
    if (input.val().trim() === "") {
      const fieldName = getFieldName(key);
      const formGroup = input.closest(".form-group");
      formGroup.addClass("error").removeClass("success");
      formGroup.find("small").text(`${fieldName} não pode estar em branco`);
      hasError = true;
    } else {
      const formGroup = input.closest(".form-group");
      formGroup.removeClass("error").addClass("success");
      formGroup.find("small").text("");
    }

    // Validação específica para o campo 'observacaoObra'
    if (key === "observacaoObra" && input.val().trim() === "") {
      const formGroup = input.closest(".form-group");
      formGroup.addClass("error").removeClass("success");
    }
  }

  if (hasError) return;

  // Submissão do formulário via AJAX
  $.ajax({
    url: "../../API/ObraAPI.php",
    type: "post",
    dataType: "json",
    data: {
      valor_nomeObra: inputs.nomeObra.val(),
      valor_nomeComercialObra: inputs.nomeComercialObra.val(),
      valor_dataCadastroObra: inputs.dataCadastroObra.val(),
      valor_tipoRegistroObra: inputs.tipoRegistroObra.val(),
      valor_enderecoObra: inputs.enderecoObra.val(),
      valor_numeroObra: inputs.numeroObra.val(),
      valor_enderecoFiscal:inputs.enderecoFiscal.val(),
      valor_numeroenderecoFiscal:inputs.numeroEnderecoFiscal.val(),
      valor_complementoObra: inputs.complementoObra.val(),
      valor_bairroObra: inputs.bairroObra.val(),
      valor_municipioObra: inputs.municipioObra.val(),
      valor_cepEnderecoObra: inputs.cepEnderecoObra.val(),
      valor_contatoResponsavelObra: inputs.contatoResponsavelObra.val(),
      valor_cpfResponsavelObra: inputs.cpfResponsavelObra.val(),
      valor_telefoneResponsavelObra: inputs.telefoneResponsavelObra.val(),
      valor_celularResponsavelObra: inputs.celularResponsavelObra.val(),
      valor_emailResponsavelObra: inputs.emailResponsavelObra.val(),
      valor_cnpjObra: inputs.cnpjObra.val(),
      valor_inscricaoEstadualObra: inputs.inscricaoEstadualObra.val(),
      valor_observacaoObra: inputs.observacaoObra.val(),
      processo_obras: "inserir_obras",
    },
    success: function (retorno_obras) {

      debugger;
      if(retorno_obras === "Obra já cadastrada")
      {
        $("#mensagem-erro-ao-inserir-obra").html("Obra já cadastrada");
        $("#exibi-mensagem-erro-inserir-obra").show();
        $("#exibi-mensagem-erro-inserir-obra").fadeOut(4000);
      }else if(retorno_obras > 0)
      {
        $("#mensagem-obra-inserida").html("Obra cadastrada com sucesso");
        $("#exibi-mensagem-obra-quando-inserida").show();
        $("#exibi-mensagem-obra-quando-inserida").fadeOut(4000);
      }else{
        $("#mensagem-erro-ao-inserir-obra").html(retorno_obras);
        $("#exibi-mensagem-erro-inserir-obra").show();
        $("#exibi-mensagem-erro-inserir-obra").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#mensagem-erro-ao-inserir-obra")
        .html("Falha ao inserir obra: " + error)
        .show()
        .fadeOut(4000);
    },
  });

  // Função para obter o nome do campo
  function getFieldName(fieldId) {
    const fieldNames = {
      nomeObra: "Nome da Obra",
      nomeComercialObra: "Nome Comercial",
      dataCadastroObra: "Data de Cadastro",
      tipoRegistroObra: "Tipo de Registro",
      enderecoObra: "Endereço",
      numeroObra: "Número",
      enderecoFiscal:"Endereço Fiscal",
      numeroEnderecoFiscal:"Número endereço fiscal",
      complementoObra: "Complemento",
      bairroObra: "Bairro",
      municipioObra: "Município",
      cepEnderecoObra: "CEP",
      contatoResponsavelObra: "Contato do Responsável",
      cpfResponsavelObra: "CPF do Responsável",
      telefoneResponsavelObra: "Telefone do Responsável",
      celularResponsavelObra: "Celular do Responsável",
      emailResponsavelObra: "Email do Responsável",
      cnpjObra: "CNPJ",
      inscricaoEstadualObra: "Inscrição Estadual",
      observacaoObra: "Observação",
    };

    return fieldNames[fieldId] || fieldId;
  }
});