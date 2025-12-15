//var recebe_registro_insumos_alteracao = "";
let recebe_codigo_insumos_alteracao;
let url_atual_insumos;
$(document).ready(function (e) {
  //e ocultado a div para exibir mensagens de informações para preencher os campos caso os campos estejam vazios e para exibir informação de tabela registrada com sucesso, e colocado dentro do document.ready
  // devido o document.ready ser executado quando o html ser carregado com isso ocultado o elemento
  // $("#exibi-mensagem-insumo-quando-inserido").hide();
  $("#exibi-mensagem-erro-inserir-insumo").hide();
  // $("#informacoes-preco-detalhes").show();
  $("#filtro-data-cadastro-insumo").hide();
  $("#insumo-excluido").hide();
  $("#falha-excluir-insumo").hide();

  //mensagens para grupos de insumos
  $("#exibi-oculta-mensagens-grupo-insumos").hide();
  $("#exibi-oculta-mensagens-grupo-insumos-s").hide();
  $("#mensagem-grupo-p-inserido").hide();
  $("#mensagem-grupo-s-inserido").hide();

  //mensagens para grupos principais
  $("#exibi-mensagem-erro-inserir-grupo-insumos-p").hide();
  $("#exibi-mensagem-erro-inserir-grupo-insumos-s").hide();
  $("#exibi-mensagem-falha-busca-grupos-insumos").hide();
  $("#exibi-mensagem-erro-buscar-grupo-insumos-p").hide();

  //mensagens para tabelas
  $("#exibi-oculta-mensagem-tabelas").hide();
  $("#exibi-oculta-mensagem-tabela-inserida").hide();
  $("#exibi-mensagem-falha-registrar-tabela").hide();
  $("#mensagem-falha-busca-tabelas-insumo").hide(); 8

  //mensagens para preços
  $("#exibi-mensagem-ao-popular-precos").hide();
  $("#exibi-mensagem-falha-ao-inserir-precos").hide();
  $("#exibi-mensagem-falha-ao-buscar-precos").hide();
  $("#exibi-mensagem-preencher-campo-preco").hide();

  // //mensagens para cadastro de insumos
  $("#exibi-mensagem-insumo-quando-inserido").hide();
  // $("#exibi-mensagem-insumo-validar-campos").hide();
  $("#informacoes-preco-detalhes").hide();

  //mensagens para alterar insumos
  $("#exibi-mensagem-insumo-quando-alterado").hide();
  $("#exibi-mensagem-erro-buscar-insumo-alteracao").hide();

  //mensagens para cadastro de unidade de medida.
  $("#mensagem-umi-insumo-inserido").hide();
  $("#mensagem-falha-inserir-umi").hide();
  $("#mensagem-falha-ao-buscar-unidade-medida-insumo").hide();

  $("#exibi-mensagem-falha-ao-buscar-insumo").hide();
  $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo").hide();

  debugger;

  url_atual_insumos = window.location.href;

  var texto_codigo_insumos_alteracao = "codigo_insumo_alteracao=";

  var indice_busca_codigo_insumos_alteracao = url_atual_insumos.indexOf(
    texto_codigo_insumos_alteracao
  );

  recebe_codigo_insumos_alteracao = url_atual_insumos.substring(
    indice_busca_codigo_insumos_alteracao + 24
  );

  if (
    url_atual_insumos ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_insumos&codigo_insumo_alteracao=" +
    recebe_codigo_insumos_alteracao
  ) {
    debugger;
    $("#informacoes-preco-detalhes").show();

    if (recebe_codigo_insumos_alteracao != "") {
      $.ajax({
        url: "../../API/InsumosAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_insumos: "BuscarInsumosAlteracao",
          valor_codigo_busca_insumos_alteracao: recebe_codigo_insumos_alteracao,
        },
        success: function (retorno_insumos) {
          debugger;

          if (retorno_insumos !== "") {
            console.log(retorno_insumos);
            //remove icones de adicionar na tela de consulta insumos.
            let icone = $("[class='icon-plus']");
            icone.removeClass("icon-plus").addClass("");

            //altera os atributos dos campos do formulario
            var elemento_botao_insumo = $("[name='botao_cadastrar']");
            $(elemento_botao_insumo).attr("id", "botao-alterar-insumo");
            $("#botao-alterar-insumo").html("Editar");

            let elemento_botao_selecionar_tabela_insumo = $("[name='selecao_tabela_insumo']");
            $(elemento_botao_selecionar_tabela_insumo).attr("id", "selecione-tabela-edicao")

            var elemento_abrir_modal_tabela = $("[name='exibe_modal_tabela']");
            $(elemento_abrir_modal_tabela).attr(
              "id",
              "abrir_modal_tabela_edicao"
            );

            var elemento_cancelar_edicao = $(
              "[name='botao-limpar-formulario']"
            );
            $(elemento_cancelar_edicao).attr("id", "botao-cancelar-edicao");
            $("#botao-cancelar-edicao").html("Cancelar");

            var elemento_abrir_modal_grupoinsumo = $(
              "[name='exibe_modal_grupoinsumo']"
            );
            $(elemento_abrir_modal_grupoinsumo).attr(
              "id",
              "abrir_modal_grupoinsumo_edicao"
            );

            var elemento_abrir_modal_unidademedida = $(
              "[name='exibe_modal_unidademedida']"
            );
            $(elemento_abrir_modal_unidademedida).attr(
              "id",
              "abrir_modal_unidademedida_edicao"
            );

            var elemento_abrir_modal_cadastra_tabela = $(
              "[name='modal-cadastrar-tabela']"
            );
            $(elemento_abrir_modal_cadastra_tabela).attr(
              "id",
              "abrir-modal-cadastrar-tabela-edicao"
            );

            var elemento_abrir_modal_cadastrar_grupo_principais = $(
              "[name='modal_cadastrar_grupos']"
            );
            $(elemento_abrir_modal_cadastrar_grupo_principais).attr(
              "id",
              "abrir-modal-cadastrar-grupos-principais-edicao"
            );

            var elemento_abrir_modal_cadastrar_unidade_medida = $(
              "[name='modal_cadastrar_umedida']"
            );
            $(elemento_abrir_modal_cadastrar_unidade_medida).attr(
              "id",
              "abrir-modal-cadastrar-umedida-edicao"
            );

            let elemento_input_numero_tabela = $("[name='numero_tb']");
            $(elemento_input_numero_tabela).attr("id", "numero-tb-edicao-insumo");

            let elemento_input_nome_tabela = $("[name='nome_tabela']");
            $(elemento_input_nome_tabela).attr("id", "nome-tb-edicao-insumo");

            let elemento_input_descricao_insumo = $(
              "[name='descricao_insumo']"
            );
            $(elemento_input_descricao_insumo).attr(
              "id",
              "descricao-insumo-edicao"
            );

            let elemento_input_sinonimo_insumo = $("[name='sinonimo_insumo']");
            $(elemento_input_sinonimo_insumo).attr(
              "id",
              "sinonimo-insumo-edicao"
            );

            let recebe_elemento_selecionar_grupo_insumo = $("[name='seleciona_grupo_insumo']");
            $(recebe_elemento_selecionar_grupo_insumo).attr("id", "selecao-grupo-edicao");

            let elemento_input_grupo_insumo = $("[name='numero_grupo_insumo']");
            $(elemento_input_grupo_insumo).attr(
              "id",
              "numero-grupo-insumo-edicao"
            );

            let elemento_input_nome_grupo_insumo = $(
              "[name='nome_grupo_insumo']"
            );
            $(elemento_input_nome_grupo_insumo).attr(
              "id",
              "nome-grupo-insumo-edicao"
            );

            let recebe_elemento_selecionar_unidade_medida_insumo = $("[name='selecao_um_insumo']");
            $(recebe_elemento_selecionar_unidade_medida_insumo).attr("id", "selecao-um-edicao");

            let elemento_input_unidade_medida = $("[name='sigla_um']");
            $(elemento_input_unidade_medida).attr("id", "sigla-um-insumo-edicao");

            let elemento_input_descricao_unidade_medida = $(
              "[name='descricao_um']"
            );
            $(elemento_input_descricao_unidade_medida).attr(
              "id",
              "descricao-um-insumo-edicao"
            );

            let elemento_input_codigo_insumo_formulario = $(
              "[name='codigo_insumo_formulario']"
            );

            let elemento_input_preco_insumo = $("[name='preco_insumo']");
            $(elemento_input_preco_insumo).attr("id", "preco-insumo-edicao");

            let elemento_input_tipo_do_insumo = $("[name='tipo_do_insumo']");
            $(elemento_input_tipo_do_insumo).attr("id", "tipo-do-insumo-edicao");

            $(elemento_input_codigo_insumo_formulario).attr(
              "id",
              "codigo-insumo-formulario-edicao"
            );

            $("#codigo-insumo-formulario-edicao").attr("disabled", true);

            $("#numero-tb-edicao-insumo").val(retorno_insumos.codigo_tabela_insumos);
            $("#nome-tb-edicao-insumo").val(retorno_insumos.nome_tabela_insumos);
            $("#descricao-insumo-edicao").val(retorno_insumos.descricao_insumo);
            $("#sinonimo-insumo-edicao").val(retorno_insumos.sinonimo_insumo);
            $("#numero-grupo-insumo-edicao").val(retorno_insumos.grupo_insumo);
            $("#nome-grupo-insumo-edicao").val(retorno_insumos.tipo_insumo);
            $("#sigla-um-insumo-edicao").val(
              retorno_insumos.sigla_unidade_medida_insumo
            );
            $("#descricao-um-insumo-edicao").val(
              retorno_insumos.descricao_unidade_medida
            );

            function formatarParaReal4Casas(valor) {
              return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL',
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
              }).format(valor);
            }

            let precoRaw = parseFloat(retorno_insumos.preco_insumo) || 0;
            let valorFormatado = formatarParaReal4Casas(precoRaw);


            $("#preco-insumo-edicao")
              .val(valorFormatado);

            $("#tipo-do-insumo-edicao").val(retorno_insumos.tipo_do_insumo);

            $(document).ready(function () {
              $(document).on('focus', '#preco-insumo-edicao', function () {
                if (!$(this).data('maskMoneyInitialized')) {
                  $(this).maskMoney({
                    prefix: 'R$ ',
                    thousands: '.',
                    decimal: ',',
                    precision: 4,
                    allowZero: true,
                    allowNegative: false
                  });
                  $(this).data('maskMoneyInitialized', true);
                  $(this).trigger('mask.maskMoney');
                }
              });
            });



            // let precoFormatado = parseFloat(retorno_insumos.preco_insumo)
            //   .toFixed(4) // Mantém 4 casas decimais
            //   .replace(".", ","); // Converte para o formato brasileiro

            // $("#preco-insumo-edicao").val("R$" + precoFormatado);

            // $("#preco-insumo-edicao").maskMoney({
            //   prefix: "R$ ",
            //   thousands: ".",
            //   decimal: ",",
            //   precision: 4,
            //   allowZero: true,
            // });

            $("#codigo-insumo-alteracao").val(retorno_insumos.codigo_insumo);

            $("#codigo-insumo-formulario-edicao").val(
              retorno_insumos.codigo_insumos_formulario
            );

            $("#exibicao-numero-tabela-detalhes").val(
              retorno_insumos.codigo_tabela_insumos
            );
            $("#exibicao-nome-tabela-detalhes").val(
              retorno_insumos.nome_tabela_insumos
            );
            $("#exibicao-codigo-formulario-detalhes").val(
              retorno_insumos.codigo_insumos_formulario
            );
            $("#exibicao-nome-insumo-detalhes").val(
              retorno_insumos.descricao_insumo
            );
            $("#exibicao-sigla-um-detalhes").val(
              retorno_insumos.sigla_unidade_medida_insumo
            );
            $("#exibicao-um-detalhes").val(
              retorno_insumos.descricao_unidade_medida
            );

            $("#exibicao-numero-tabela-precos").val(
              retorno_insumos.codigo_tabela_insumos
            );
            $("#exibicao-nome-tabela-precos").val(
              retorno_insumos.nome_tabela_insumos
            );
            $("#exibicao-codigo-formulario-precos").val(
              retorno_insumos.codigo_insumos_formulario
            );
            $("#exibicao-nome-insumo-precos").val(
              retorno_insumos.descricao_insumo
            );
            $("#exibicao-sigla-um-precos").val(
              retorno_insumos.sigla_unidade_medida_insumo
            );
            $("#exibicao-um-precos").val(
              retorno_insumos.descricao_unidade_medida
            );
          } else {
            $("#mensagem-erro-buscar-insumo-alteracao").html(
              "Falha ao buscar insumo para alteração"
            );
            $("#exibi-mensagem-erro-buscar-insumo-alteracao").show();
            $("#exibi-mensagem-erro-buscar-insumo-alteracao").fadeOut(4000);
          }
        },
        error: function (xhr, status, error) {
          $("#mensagem-erro-buscar-insumo-alteracao").html(
            "Falha ao buscar insumo para alteração:" + error
          );
          $("#exibi-mensagem-erro-buscar-insumo-alteracao").show();
          $("#exibi-mensagem-erro-buscar-insumo-alteracao").fadeOut(4000);
        },
      });
    } else {
      $("#mensagem-erro-buscar-insumo-alteracao").html(
        "Falha ao buscar insumo para alteração, codigo insumo vazio"
      );
      $("#exibi-mensagem-erro-buscar-insumo-alteracao").show();
      $("#exibi-mensagem-erro-buscar-insumo-alteracao").fadeOut(4000);
    }

    // if (recebe_codigo_insumos_alteracao != "") {
    //   $.ajax({
    //     url: "http://localhost/Projeto-Controle-Engenharia/API/InsumosAPI.php",
    //     type: "get",
    //     dataType: "json",
    //     data: {
    //       processo_insumos: "BuscarInsumosAlteracao",
    //       valor_codigo_busca_insumos_alteracao: recebe_codigo_insumos_alteracao,
    //     },
    //     success: function (retorno_insumos) {
    //       debugger;

    //     },
    //     error: function (xhr, status, error) {
    //       console.log(error);
    //     },
    //   });
    // }

    // $(document).on("click", "#botao-alterar-insumo", function (e) {
    //   e.preventDefault();
    //   debugger;
    //   alert("clicou para editar insumo");
    // });
  } else if (
    url_atual_insumos ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_insumos"
  ) {
    debugger;

    chama_modal_grupos_insumos_principais_secundarios();

    chama_modal_cadastro_grupo_insumos_principais();

    chama_modal_add_unidade_medida();

    chama_modal_unidade_medida();

    chama_modal_tabela();

    chama_modal_cadastro_tabela();

    $("#preco-insumo").maskMoney({
      prefix: "R$ ",
      thousands: ".",
      decimal: ",",
      precision: 4,
    });
  } else if (
    url_atual_insumos ===
    "https://idailneto.com.br/engenharia/visao/template/consulta_insumos"
  ) {
    $("#registros-insumos").html(
      "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
    );

    chama_modal_tabela();

    chama_modal_grupos_insumos();
  }else if(url_atual_insumos === "https://idailneto.com.br/engenharia/visao/template/insumos_orcamento")
  {
    $("#informacoes-preco-detalhes-reserva").hide();
  }
});

$(document).on("click", "#botao-alterar-insumo", function (e) {
  e.preventDefault();
  debugger;

  let recebeNumeroTabelaEdicao = $("#numero-tb-edicao-insumo").val();
  let recebeNomeTabelaEdicao = $("#nome-tb-edicao-insumo").val();
  let recebeDescricaoEdicao = $("#descricao-insumo-edicao").val();
  let recebeSinonimoEdicao = $("#sinonimo-insumo-edicao").val();
  let recebeNumeroGrupoEdicao = $("#numero-grupo-insumo-edicao").val();
  let recebeNomeGrupoEdicao = $("#nome-grupo-insumo-edicao").val();
  let recebeSiglaUMEdicao = $("#sigla-um-insumo-edicao").val();
  let recebeDescricaoUMEdicao = $("#descricao-um-insumo-edicao").val();
  let recebeCodigoInsumoFormularioEdicao = $(
    "#codigo-insumo-formulario-edicao"
  ).val();
  let recebeCodigoInsumoAlteracao = $("#codigo-insumo-alteracao").val();

  let recebePrecoInsumoEdicao = $("#preco-insumo-edicao").val();

  let recebeTipoDoInsumoEdicao = $("#tipo-do-insumo-edicao").val();

  if (recebeNumeroTabelaEdicao === "") {
    let recebeCampoNumeroTabelaEdicao =
      document.getElementById("numero-tb-edicao-insumo");
    exibirCorErrro(recebeCampoNumeroTabelaEdicao);
  } else if (recebeNomeTabelaEdicao === "") {
    let recebeCampoNomeTabelaEdicao =
      document.getElementById("nome-tb-edicao-insumo");
    exibirCorErrro(recebeCampoNomeTabelaEdicao);
  } else if (recebeDescricaoEdicao === "") {
    let recebeCampoDescricaoEdicao = document.getElementById(
      "descricao-insumo-edicao"
    );
    exibirCorErrro(recebeCampoDescricaoEdicao);
  } else if (recebeSinonimoEdicao === "") {
    let recebeCampoSinonimoEdicao = document.getElementById(
      "sinonimo-insumo-edicao"
    );
    exibirCorErrro(recebeCampoSinonimoEdicao);
  } else if (recebeNumeroGrupoEdicao === "") {
    let recebeCampoNumeroGrupoEdicao = document.getElementById(
      "numero-grupo-insumo-edicao"
    );
    exibirCorErrro(recebeCampoNumeroGrupoEdicao);
  } else if (recebeNomeGrupoEdicao === "") {
    let recebeCampoNomeGrupoEdicao = document.getElementById(
      "nome-grupo-insumo-edicao"
    );
    exibirCorErrro(recebeCampoNomeGrupoEdicao);
  } else if (recebeSiglaUMEdicao === "") {
    let recebeCampoSiglaUMEdicao = document.getElementById("sigla-um-insumo-edicao");
    exibirCorErrro(recebeCampoSiglaUMEdicao);
  } else if (recebeDescricaoUMEdicao === "") {
    let recebeCampoDescricaoUMEdicao = document.getElementById(
      "descricao-um-insumo-edicao"
    );
    exibirCorErrro(recebeCampoDescricaoUMEdicao);
  } else if (recebeCodigoInsumoFormularioEdicao === "") {
    let recebeCampoCodigoInsumoFormularioEdicao = document.getElementById(
      "codigo-insumo-formulario-edicao"
    );
    exibirCorErrro(recebeCampoCodigoInsumoFormularioEdicao);
  } else if (recebePrecoInsumoEdicao === "") {
    let recebeCampoPrecoInsumoEdicao = document.getElementById(
      "preco-insumo-edicao"
    );
    exibirCorErrro(recebeCampoPrecoInsumoEdicao);
  } else if (recebeTipoDoInsumoEdicao === "selecione") {
    let recebeSelectTipoDoInsumo = document.getElementById("tipo-do-insumo-edicao");
    exibirCorErroSelectTipodoInsumo(recebeSelectTipoDoInsumo);
  } else {
    let recebePrecoInsumoCortado = recebePrecoInsumoEdicao.split("R$");

    let recebePrecoInsumoNumerico = recebePrecoInsumoCortado[1];

    let recebePrecoInsumoNumericoFinal = recebePrecoInsumoNumerico.replace(
      /,/g,
      "."
    );

    //let recebePUSCFinalNumerico = recebePUSC;

    let precoInsumoString = recebePrecoInsumoNumericoFinal.replace(
      /\.(?=[^.]*$)/,
      "TEMP"
    );

    // Remover todos os outros pontos
    precoInsumoString = precoInsumoString.replace(/\./g, "");

    // Substituir o caractere temporário pelo ponto decimal
    let precoInsumoDecimal = precoInsumoString.replace("TEMP", ".");

    // Converter para número decimal
    precoInsumoDecimal = parseFloat(precoInsumoDecimal);

    let recebePrecoInsumoDecimalAlteracao =
      ajustarParaDecimal15_4(precoInsumoDecimal);

    $.ajax({
      url: "../../API/InsumosAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_NumeroTabelaInsumosAlteracao: recebeNumeroTabelaEdicao,
        valor_NomeTabelaInsumosAlteracao: recebeNomeTabelaEdicao,
        valor_CodigoInsumosFormularioAlteracao:
          recebeCodigoInsumoFormularioEdicao,
        valor_DescricaoInsumosAlteraca: recebeDescricaoEdicao,
        valor_SinonimosInsumosAlteracao: recebeSinonimoEdicao,
        valor_NumeroGruposInsumosAlteracao: recebeNumeroGrupoEdicao,
        valor_NomeGrupoInsumosAlteracao: recebeNomeGrupoEdicao,
        valor_SiglaUMInsumosAlteracao: recebeSiglaUMEdicao,
        valor_DescricaoUMInsumusAlteracao: recebeDescricaoUMEdicao,
        valor_PrecoInsumoAlteracao: recebePrecoInsumoDecimalAlteracao,
        valor_TipoDoInsumoAlteracao: recebeTipoDoInsumoEdicao,
        valor_CodigoInsumosAlteracao: recebeCodigoInsumoAlteracao,
        processo_insumos: "alterar_insumos",
        metodo_http: "PUT",
      },
      success: function (retorno) {
        debugger;

        if (retorno) {
          $("#mensagem-insumo-alterado").html("Insumo alterado com sucesso");
          $("#exibi-mensagem-insumo-quando-alterado").show();
          $("#exibi-mensagem-insumo-quando-alterado").fadeOut(4000);

          let recebeCampoNumeroTabelaEdicao =
            document.getElementById("numero-tb-edicao-insumo");
          exibirCorSucesso(recebeCampoNumeroTabelaEdicao);

          let recebeCampoNomeTabelaEdicao =
            document.getElementById("nome-tb-edicao-insumo");
          exibirCorSucesso(recebeCampoNomeTabelaEdicao);

          let recebeCampoDescricaoEdicao = document.getElementById(
            "descricao-insumo-edicao"
          );
          exibirCorSucesso(recebeCampoDescricaoEdicao);

          let recebeCampoSinonimoEdicao = document.getElementById(
            "sinonimo-insumo-edicao"
          );
          exibirCorSucesso(recebeCampoSinonimoEdicao);

          let recebeCampoNumeroGrupoEdicao = document.getElementById(
            "numero-grupo-insumo-edicao"
          );
          exibirCorSucesso(recebeCampoNumeroGrupoEdicao);

          let recebeCampoNomeGrupoEdicao = document.getElementById(
            "nome-grupo-insumo-edicao"
          );
          exibirCorSucesso(recebeCampoNomeGrupoEdicao);

          let recebeCampoSiglaUMEdicao =
            document.getElementById("sigla-um-insumo-edicao");
          exibirCorSucesso(recebeCampoSiglaUMEdicao);

          let recebeCampoDescricaoUMEdicao = document.getElementById(
            "descricao-um-insumo-edicao"
          );
          exibirCorSucesso(recebeCampoDescricaoUMEdicao);

          let recebeCampoPrecoInsumoEdicao = document.getElementById(
            "preco-insumo-edicao"
          );

          exibirCorSucesso(recebeCampoPrecoInsumoEdicao);

          let recebeSelectTipoDoInsumo = document.getElementById("tipo-do-insumo-edicao");
          exibirCorSucessoSelectTipodoInsumo(recebeSelectTipoDoInsumo);

        } else {
          let recebeCampoCodigoInsumoFormularioEdicao = document.getElementById(
            "codigo-insumo-formulario-edicao"
          );
          exibirCorSucesso(recebeCampoCodigoInsumoFormularioEdicao);
        }

        setTimeout(function () {
          $("#exibicao-numero-tabela-detalhes").val(recebeNumeroTabelaEdicao);
          $("#exibicao-nome-tabela-detalhes").val(recebeNomeTabelaEdicao);
          $("#exibicao-codigo-formulario-detalhes").val(
            recebeCodigoInsumoFormularioEdicao
          );
          $("#exibicao-nome-insumo-detalhes").val(recebeDescricaoEdicao);
          $("#exibicao-sigla-um-detalhes").val(recebeSiglaUMEdicao);
          $("#exibicao-um-detalhes").val(recebeDescricaoUMEdicao);
          $("#exibicao-numero-tabela-precos").val(recebeNumeroTabelaEdicao);
          $("#exibicao-nome-tabela-precos").val(recebeNomeTabelaEdicao);
          $("#exibicao-codigo-formulario-precos").val(
            recebeCodigoInsumoFormularioEdicao
          );
          $("#exibicao-nome-insumo-precos").val(recebeDescricaoEdicao);
          $("#exibicao-sigla-um-precos").val(recebeSiglaUMEdicao);
          $("#exibicao-um-precos").val(recebeDescricaoUMEdicao);
          $("#informacoes-preco-detalhes").show();
        }, 2000);
      },
      error: function (xhr, status, error) {
        $("#mensagem-erro-ao-inserir-insumo").html(
          "Falha ao alterar insumo:" + error
        );
        $("#exibi-mensagem-erro-inserir-insumo").show();
        $("#exibi-mensagem-erro-inserir-insumo").fadeOut(4000);
      },
    });
  }
});

function exibirCorSucessoSelectTipodoInsumo(input) {
  const formGroup = input.closest(".form-group");
  if (formGroup) {
    formGroup.classList.remove("error");
    formGroup.classList.add("success");

    if (input.tagName.toLowerCase() === "select") {
      input.style.borderColor = "#28a745";
      input.style.boxShadow = "0 0 0 0.2rem rgba(40, 167, 69, 0.25)";
    } else {
      input.style.borderColor = ""; // limpa se quiser deixar o input padrão
      input.style.boxShadow = "";
    }
  }
}

function exibirCorErroSelectTipodoInsumo(input) {
  const formGroup = input.closest(".form-group");
  if (formGroup) {
    formGroup.classList.remove("success");
    formGroup.classList.add("error");

    if (input.tagName.toLowerCase() === "select") {
      input.style.borderColor = "#dc3545";
      input.style.boxShadow = "0 0 0 0.2rem rgba(220, 53, 69, 0.25)";
    } else {
      input.style.borderColor = "";
      input.style.boxShadow = "";
    }
  }
}

function exibirCorSucesso(input) {
  //selecionando a classe do form-group por input e feito mach utilizando a função input.closest
  const formGroup = input.closest(".form-group");
  // adicionando classe success no html que destacas os campos para a cor verde casso sejam peenchidos.
  formGroup.className = "form-group success";
}

function exibirCorErrro(input) {
  debugger;
  //selecionando a classe do form-group por input e feito mach utilizando a função input.closest
  const formGroup = input.closest(".form-group");
  // const small = formGroup.querySelector("small");
  // small.innerText = message;
  // adicionando classe no html que destacas os campos para a cor vermelha caso os campos não estejam preenchidos
  formGroup.className = "form-group error";
}

$(document).on("click", "#botao-cancelar-edicao", function (e) {
  e.preventDefault();
  window.location.href =
    "https://www.idailneto.com.br/visao/template/consulta_insumos";
});

function chama_modal_grupos_insumos() {
  $("#exibe-modal-grupos").click(function (e) {
    //ao clicar no icone para chamar a modal grupos insumos e chamada a modal

    $("#filtro-grupos").prop("disabled", true);
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroGPI: "todos",
        valor_BuscaGPI: "todos",
        processo_grupo_insumos: "BuscarGIPS",
      },
      success: function (retorno) {
        debugger;
        console.log("Registros:" + retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-grupos-insumos").html("");
        //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
        let recebe_tabela_grupos = document.querySelector(
          "#exibi-grupos-insumos"
        );
        //e declarada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno

        if (retorno.length > 0) {
          let coluna_grupo_principal = "";
          let coluna_grupo_secundario = "";
          for (let indice = 0; indice < retorno.length; indice++) {
            //e declarada a variavel coluna_grupo_principal que ira receber a montagem html de linhas e colunas para registros principais
            coluna_grupo_principal =
              "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='valor-grupo-insumo' onclick='selecionarCheckbox(this)' value='" +
              retorno[indice]["NGP"] +
              "-" +
              retorno[indice]["NomeGP"] +
              "'></td><td><b>" +
              retorno[indice]["NGP"] +
              "</b></td><td><b>" +
              retorno[indice]["NomeGP"] +
              "</b></td><td></td></tr>";
            //e declarada a variavel coluna_grupo_secundario que ira receber a montagem html de linhas e colunas para registros secundarios
            coluna_grupo_secundario =
              "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='valor-grupo-insumo' onclick='selecionarCheckbox(this)' value='" +
              retorno[indice]["NGS"] +
              "-" +
              retorno[indice]["NomeGS"] +
              "'></td><td>" +
              retorno[indice]["NGS"] +
              "</td><td>" +
              retorno[indice]["NomeGS"] +
              "</td></tr>";

            //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
            recebe_tabela_grupos += coluna_grupo_principal;
            recebe_tabela_grupos += coluna_grupo_secundario;
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-grupos-insumos").append(recebe_tabela_grupos);
        } else {
          $("#exibi-grupos-insumos").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
        }

        //com o seletor e efetuado a chamada da modal de grupos
        $("#modal-grupos-insumos").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-busca-grupos-insumos").html("Falha ao buscar grupos:" + error);
        $("#exibi-mensagem-falha-busca-grupos-insumos").show();
        $("#exibi-mensagem-falha-busca-grupos-insumos").fadeOut(4000);
      },
    });
  });
}

function chama_modal_cadastro_grupo_insumos_principais() {
  $("#modal-cadastrar-grupos").click(function (e) {
    debugger;
    //a div da aba de grupos secundarios e ocultada
    $("#tab-gs").hide();
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: { processo_grupo_insumos: "buscar_gp_insumos_totais" },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
        if (retorno != null && retorno != 0 && retorno.length > 0) {
          console.log(retorno);
          //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
          var selectlist = $("#lista-gp");

          //e limpo as informações do select list
          selectlist.empty();

          //e adicionado pelo append uma opcao no caso selecione
          //selectlist.append("<option>").val(retorno[valor].codigo_grupo_principal).text(retorno[valor].nome_grupo_principal);

          //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
          options = "";

          options +=
            '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

          //selectlist.append(new Option("Selecione"), 0);
          //e feito um laco de repetição para percorrer os valores da variavel retorno e ir adicionando os valores na lista

          $.each(retorno, function (valor) {
            options +=
              '<option value="' +
              retorno[valor].codigo_grupo_principal +
              '">' +
              retorno[valor].nome_grupo_principal +
              "</option>";
            //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
          });

          selectlist.append(options);
          //e exibida a aba de grupos secundarios
          $("#tab-gs").show();
        }
        //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
        else {
          //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
          var selectlist = $("#lista_gp");
          //e limpo as informações do select list
          selectlist.empty();
          //e adicionado pelo append uma opcao no caso selecione
          //selectlist.append(new Option("Selecione"), 0);

          //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
          var options = "";

          options +=
            '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

          selectlist.append(options);

          //e exibida a aba de grupos secundarios
          $("#tab-gs").hide();
        }
        $("#modal-add-grupos").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-buscar-grupo-insumos-p").html("Falha ao buscar grupos principais:" + error);
        $("#exibi-mensagem-erro-buscar-grupo-insumos-p").show();
        $("#exibi-mensagem-erro-buscar-grupo-insumos-p").fadeOut(4000);
      },
    });
  });
}

// $(document).on("click","#filtrar-insumos-consulta",function(e){
//   e.preventDefault();

//   debugger;

//   console.log("entrou na consulta");
// });

function chama_modal_grupos_insumos_principais_secundarios() {
  $("#exibe-modal-grupos").click(function (e) {
    //ao clicar no icone para chamar a modal grupos insumos e chamada a modal
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", true);
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroGPI: "todos",
        valor_BuscaGPI: "todos",
        processo_grupo_insumos: "BuscarGIPS",
      },
      success: function (retorno) {
        debugger;
        console.log("Registros:" + retorno);

        if (retorno.length > 0) {
          //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
          $("#exibi-grupos-insumos").html("");
          //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
          let recebe_tabela_grupos = document.querySelector(
            "#exibi-grupos-insumos"
          );
          //e declarada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno

          let coluna_grupo_principal = "";
          let coluna_grupo_secundario = "";

          let recebeGrupoPrincipaisExibidos = Array();
          let recebeGrupoPrincipalExibido = "";
          for (let indice = 0; indice < retorno.length; indice++) {
            recebeGrupoPrincipalExibido = retorno[indice]["NomeGP"];

            if (
              !recebeGrupoPrincipaisExibidos.includes(
                recebeGrupoPrincipalExibido
              )
            ) {
              coluna_grupo_principal =
                "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='' value='" +
                retorno[indice]["NGP"] +
                "-" +
                retorno[indice]["NomeGP"] +
                "'></td><td><b>" +
                retorno[indice]["NGP"] +
                "</b></td><td><b>" +
                retorno[indice]["NomeGP"] +
                "</b></td><td></td></tr>";
              recebe_tabela_grupos += coluna_grupo_principal;

              recebeGrupoPrincipaisExibidos.push(recebeGrupoPrincipalExibido);
            }

            //e declarada a variavel coluna_grupo_secundario que ira receber a montagem html de linhas e colunas para registros secundarios
            coluna_grupo_secundario =
              "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='' value='" +
              retorno[indice]["NGS"] +
              "-" +
              retorno[indice]["NomeGS"] +
              "'></td><td>" +
              retorno[indice]["NGS"] +
              "</td><td>" +
              retorno[indice]["NomeGS"] +
              "</td></tr>";

            //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
            recebe_tabela_grupos += coluna_grupo_secundario;
            //$("#exibi-grupos-insumos").append(recebe_tabela_grupos);
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-grupos-insumos").append(recebe_tabela_grupos);
        } else {
          $("#exibi-grupos-insumos").html(
            "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
          );
        }

        //com o seletor e efetuado a chamada da modal de grupos
        $("#modal-grupos-insumos").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-busca-grupos-insumos").html("Falha ao buscar grupos de insumos:" + error);
        $("#exibi-mensagem-falha-busca-grupos-insumos").show();
        $("#exibi-mensagem-falha-busca-grupos-insumos").fadeOut(4000);
      },
    });
  });
}

function verificaCheckBoxGrupos(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_grupo_insumo']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_grupo_insumo']", function () {
  verificaCheckBoxGrupos(this);
});

$("#limpar-filtro-grupos").click(function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-grupos").val("");
  let recebe_elemento_select_pesquisa_grupo_insumo = document.querySelector(
    "#filtro-selecionado-grupos"
  );

  recebe_elemento_select_pesquisa_grupo_insumo.selectedIndex = 0;
});

//########## - UNIDADE DE MEDIDA - ##########

// $(document).on("click", "#exibe-modal-umedida", function (e) {
//   e.preventDefault();

//   debugger;

//   //efetuado requisição ajax ao arquivo no servidor para processamento de informações
//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaAPI.php",
//     type: "GET",
//     dataType: "json",
//     data: {
//       valor_FiltroUnidadeM: "todos",
//       valor_BuscaUnidadeM: "todos",
//       processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
//     },
//     success: function (retorno) {
//       //debugger;
//       console.log(retorno);
//       //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
//       $("#exibi-umi-insumos").html("");
//       //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
//       let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

//       //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
//       if ((retorno != null) & (retorno.length > 0)) {
//         //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
//         for (let indice = 0; indice < retorno.length; indice++) {
//           //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
//           recebe_tabela_um.innerHTML +=
//             "<tr>" +
//             "<td><input type='checkbox' name='valor_um_insumos' id='valor-UM' value='" +
//             retorno[indice].sigla_unidade_medida +
//             "-" +
//             retorno[indice].descricao_unidade_medida +
//             "'><td>" +
//             retorno[indice].sigla_unidade_medida +
//             "</td><td>" +
//             retorno[indice].descricao_unidade_medida +
//             "</td></td>" +
//             "</tr>";
//         }
//         //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
//         $("#exibi-umi-insumos").append(recebe_tabela_um);
//       } else {
//         //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
//         $("#exibi-umi-insumos").append("Nenhum registro encontrado");
//       }
//       //com o seletor e informado para exibir a modal unidade medida
//       $("#modal-unidade-medida").modal("show");
//     },
//     error: function (xhr, status, error) {
//       console.log(status, error);
//     },
//   });
// });

// function chama_modal_unidade_medida() {
//   $("#exibe-modal-umedida").click(function (e) {
//     //efetuado requisição ajax ao arquivo no servidor para processamento de informações
//     $.ajax({
//       url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaAPI.php",
//       type: "GET",
//       dataType: "json",
//       data: {
//         valor_FiltroUnidadeM: "todos",
//         valor_BuscaUnidadeM: "todos",
//         processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
//       },
//       success: function (retorno) {
//         //debugger;
//         console.log(retorno);
//         //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
//         $("#exibi-umi-insumos").html("");
//         //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
//         let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

//         //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
//         if ((retorno != null) & (retorno.length > 0)) {
//           //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
//           for (let indice = 0; indice < retorno.length; indice++) {
//             //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
//             recebe_tabela_um.innerHTML +=
//               "<tr>" +
//               "<td><input type='checkbox' name='valor_um_insumos' id='valor-UM' value='" +
//               retorno[indice].sigla_unidade_medida +
//               "-" +
//               retorno[indice].descricao_unidade_medida +
//               "'><td>" +
//               retorno[indice].sigla_unidade_medida +
//               "</td><td>" +
//               retorno[indice].descricao_unidade_medida +
//               "</td></td>" +
//               "</tr>";
//           }
//           //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
//           $("#exibi-umi-insumos").append(recebe_tabela_um);
//         } else {
//           //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
//           $("#exibi-umi-insumos").append("Nenhum registro encontrado");
//         }
//         //com o seletor e informado para exibir a modal unidade medida
//         $("#modal-unidade-medida").modal("show");
//       },
//       error: function (xhr, status, error) {
//         console.log(status, error);
//       },
//     });
//   });
// }

function verificaCheckBoxUnidadeMedida(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_insumos']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_insumos']", function () {
  verificaCheckBoxUnidadeMedida(this);
});

function chama_modal_add_unidade_medida() {
  $("#modal-cadastrar-umedida").click(function (e) {
    $("#modal-add-unidade-medida").modal("show");
  });
}

function chama_modal_unidade_medida() {
  $("#exibe-modal-umedida").click(function (e) {
    $("#busca-um-insumo").prop("disabled", true);
    $("#busca-um-insumo").val("");
    $.ajax({
      url: "../../API/UnidadeMedidaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroUnidadeM: "todos",
        valor_BuscaUnidadeM: "todos",
        processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
      },
      success: function (retorno) {
        //debugger;
        console.log(retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-umi-insumos").html("");
        //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
        let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

        //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (let indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela_um.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_um_insumos' id='valor-UM' value='" +
              retorno[indice].sigla_unidade_medida +
              "-" +
              retorno[indice].descricao_unidade_medida +
              "'><td>" +
              retorno[indice].sigla_unidade_medida +
              "</td><td>" +
              retorno[indice].descricao_unidade_medida +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-umi-insumos").append(recebe_tabela_um);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-umi-insumos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
        }
        //com o seletor e informado para exibir a modal unidade medida
        $("#modal-unidade-medida").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-buscar-unidade-medida-insumo").html("Falha ao buscar unidade medida insumo:" + error);
        $("#mensagem-falha-ao-buscar-unidade-medida-insumo").show();
        $("#mensagem-falha-ao-buscar-unidade-medida-insumo").fadeOut(4000);
      },
    });
  });
}

$("#filtro-selecionado-unidade-medida-insumo").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_unidade_medida_insumo = $(this).val();

  if (recebe_filtro_selecionado_unidade_medida_insumo === "todos") {
    $("#busca-um-insumo").prop("disabled", true);
    $("#busca-um-insumo").val("");
  } else if (recebe_filtro_selecionado_unidade_medida_insumo === "sigla") {
    $("#busca-um-insumo").prop("disabled", false);
    $("#busca-um-insumo").val("");
  } else {
    $("#busca-um-insumo").prop("disabled", false);
    $("#busca-um-insumo").val("");
  }
});

$("#limpar-filtros-um").click(function (e) {
  e.preventDefault();

  debugger;

  $("#busca-um-insumo").val("");
  let recebe_elemento_select_pesquisa_unidade_medida_insumo = document.querySelector(
    "#filtro-selecionado-unidade-medida-insumo"
  );

  recebe_elemento_select_pesquisa_unidade_medida_insumo.selectedIndex = 0;
});

$("#inserir-unidade-medida-insumos").click(function () {
  debugger;
  // Obtém os valores dos campos do formulário
  var sigla = $("#sigla-unidade-medida").val();
  var descricao = $("#descricao-unidade-medida").val();

  // Verifica se os campos estão preenchidos
  if (sigla.trim() === "" || descricao.trim() === "") {
    alert("Por favor, preencha todos os campos.");
    return;
  }

  // Faz a requisição AJAX
  $.ajax({
    url: "../../API/UnidadeMedidaAPI.php",
    type: "POST",
    dataType: "json",
    data: {
      processo_unidade_medida: "InserirUM",
      valor_SiglaUM: sigla,
      valor_DescUM: descricao,
    },
    success: function (retorno) {
      debugger;
      // Verifica se o retorno indica sucesso
      if (
        retorno ===
        "Sigla da unidade de medida e descricao da unidade de medida ja cadastrados"
      ) {
        $("#corpo-mensagem-falha-inserir-umi").html(retorno);
        $("#mensagem-falha-inserir-umi").show();
        $("#mensagem-falha-inserir-umi").fadeOut(4000);
      } else {
        // Limpa os campos do formulário após o cadastro
        $("#sigla-unidade-medida").val("");
        $("#descricao-unidade-medida").val("");

        // Fecha a modal de cadastro
        //$("#modal-add-unidade-medida").modal("hide");

        // Oculta a mensagem de falha (se estiver visível) e exibe a mensagem de sucesso
        $("#corpo-mensagem-um-insumos-inserido").html("Unidade de medida cadastrada com sucesso!");
        $("#mensagem-umi-insumo-inserido").show();
        $("#mensagem-umi-insumo-inserido").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      // Exibe a mensagem de falha e oculta a mensagem de sucesso (se estiver visível)

      $("#corpo-mensagem-falha-inserir-umi").html("Erro ao cadastrar unidade de medida: " + error);
      $("#mensagem-falha-inserir-umi").show();
      $("#mensagem-falha-inserir-umi").fadeOut(4000);
    },
  });
});

// $(document).ready(function () {
//   // Função para enviar os dados da modal para a API ao clicar no botão "Criar"

// });

$(document).on("click", "#abrir-modal-cadastrar-umedida-edicao", function (e) {
  $("#modal-add-unidade-medida").modal("show");
});

// $("#abrir-modal-cadastrar-umedida-edicao").click(function (e) {
//   $("#modal-add-unidade-medida").modal("show");
// });

$(document).on(
  "click",
  "#abrir-modal-cadastrar-grupos-principais-edicao",
  function (e) {
    //a div da aba de grupos secundarios e ocultada
    $("#tab-gs").hide();
    debugger;
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: { processo_grupo_insumos: "buscar_gp_insumos_totais" },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
        if (retorno != null && retorno != 0) {
          console.log(retorno);
          //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
          var selectlist = $("#lista-gp");

          //e limpo as informações do select list
          selectlist.empty();

          //e adicionado pelo append uma opcao no caso selecione
          //selectlist.append("<option>").val(retorno[valor].codigo_grupo_principal).text(retorno[valor].nome_grupo_principal);

          //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
          options = "";

          options +=
            '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

          //selectlist.append(new Option("Selecione"), 0);
          //e feito um laco de repetição para percorrer os valores da variavel retorno e ir adicionando os valores na lista

          $.each(retorno, function (valor) {
            options +=
              '<option value="' +
              retorno[valor].codigo_grupo_principal +
              '">' +
              retorno[valor].nome_grupo_principal +
              "</option>";
            //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
          });

          selectlist.append(options);
          //e exibida a aba de grupos secundarios
          $("#tab-gs").show();
        }
        //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
        else {
          //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
          var selectlist = $("#lista_gp");
          //e limpo as informações do select list
          selectlist.empty();
          //e adicionado pelo append uma opcao no caso selecione
          //selectlist.append(new Option("Selecione"), 0);

          //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
          var options = "";

          options +=
            '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

          selectlist.append(options);

          //e exibida a aba de grupos secundarios
          $("#tab-gs").hide();
        }
        $("#modal-add-grupos").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(status, error);
      },
    });
  }
);

$(document).on("click", "#seleciona-um", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_insumos"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-um").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-um").val(valor);
      }
    });

    $("#modal-unidade-medida").modal("toggle");
  });
});

$(document).on("click", "#selecao-um-edicao", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_insumos_edicao"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-um-insumo-edicao").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-um-insumo-edicao").val(valor);
      }
    });

    $("#modal-unidade-medida").modal("toggle");
  });
});

// $("#seleciona-um").click(function (e) {

// });

// $("#abrir-modal-cadastrar-grupos-principais-edicao").click(function (e) {

// });

//com o seletor do jquery e atributo ao id #cadastrar-grupo-de-insumos-principais a funcao ao clicar e sao declaradas tres variaveis que estao recebendo pelos ids dos elementos os valores informados pelo usuario
$("#inserir-grupo-de-insumos-principais").click(function (e) {
  debugger;
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  var valor_MarcacaoGP = $("#marcacao-grupo-principal:checked").length;
  var valor_NGP = $("#numero-do-grupo").val();
  var valor_DescGP = $("#descricao-do-grupo").val();

  //e verificado se a variavel recebemarcacaogp e igual a 0 e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  //ou marcacao
  if (valor_MarcacaoGP == 0) {
    $("#mensagem-valida-campo-grupos-insumos").html(
      "Favor marcar a caixa grupo principal"
    );
    $("#exibi-oculta-mensagens-grupo-insumos").show();
    $("#exibi-oculta-mensagens-grupo-insumos").fadeOut(3000);
    $("#marcacao-grupo-principal").focus();
    //e verificado se a variavel recebengrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_NGP == "") {
    $("#mensagem-valida-campo-grupos-insumos").html(
      "Favor preencher o campo número do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-insumos").show();
    $("#exibi-oculta-mensagens-grupo-insumos").fadeOut(3000);
    $("#numero-do-grupo").focus();
    //e verificado se a variavel recebedescgrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_DescGP == "") {
    $("#mensagem-valida-campo-grupos-insumos").html(
      "Favor preencher o campo descrição do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-insumos").show();
    $("#exibi-oculta-mensagens-grupo-insumos").fadeOut(3000);
    $("#descricao-do-grupo").focus();
    //caso todos os campos foram marcados e preenchidos ira entrar no else e sera executado os codigos abaixo
  } else {
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos principais
      data: {
        valor_MarcacaoGP: valor_MarcacaoGP,
        valor_NGP: valor_NGP,
        valor_DescGP: valor_DescGP,
        processo_grupo_insumos: "inserir_grupo_principais_insumos",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);

        if (
          resultado ==
          "Número do grupo principal insumo e nome do grupo principal insumo já cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-insumos-p").html(resultado);
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p").show();
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p").fadeOut(4000);
        } else {
          //e verificado se a variavel resultado o comprimento dela e maior que 0 e caso seja sera atribuido a mensagem abaixo na div de mensagem de grupo principal inserido e após e exibida a div, e efetuado um efeito na div para oculta-la
          if (!resultado == "") {
            $("#mensagem-um-grupo-p-inserido").html(
              "Grupo principal inserido com sucesso"
            );
            $("#mensagem-grupo-p-inserido").show();
            $("#mensagem-grupo-p-inserido").fadeOut(5000);

            $("#marcacao-grupo-principal").prop('checked', false);
            $("#numero-do-grupo").val("");
            $("#descricao-do-grupo").val("");

            setTimeout(function () {
              $.ajax({
                url: "../../API/GruposInsumosAPI.php",
                type: "GET",
                dataType: "json",
                //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
                data: { processo_grupo_insumos: "buscar_gp_insumos_totais" },
                success: function (retorno) {
                  debugger;
                  console.log(retorno);
                  //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
                  if (retorno != null && retorno.length != 0) {
                    console.log(retorno);
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    var selectlist = $("#lista-gp");

                    //e limpo as informações do select list
                    selectlist.empty();

                    //e adicionado pelo append uma opcao no caso selecione
                    //selectlist.append("<option>").val(retorno[valor].codigo_grupo_principal).text(retorno[valor].nome_grupo_principal);

                    //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
                    options = "";

                    options +=
                      '<option value="' +
                      "selecione" +
                      '">' +
                      "Selecione" +
                      "</option>";

                    //selectlist.append(new Option("Selecione"), 0);
                    //e feito um laco de repetição para percorrer os valores da variavel retorno e ir adicionando os valores na lista

                    $.each(retorno, function (valor) {
                      options +=
                        '<option value="' +
                        retorno[valor].codigo_grupo_principal +
                        '">' +
                        retorno[valor].nome_grupo_principal +
                        "</option>";
                      //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
                    });

                    selectlist.append(options);
                    //e exibida a aba de grupos secundarios
                    $("#tab-gs").show();
                  }
                  //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
                  else {
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    var selectlist = $("#lista_gp");
                    //e limpo as informações do select list
                    selectlist.empty();
                    //e adicionado pelo append uma opcao no caso selecione
                    //selectlist.append(new Option("Selecione"), 0);

                    //e declarada a variavel options que ira ser iniciada com o valor de vazia e abaixo sera incrementado o valor com <option value="' + "selecione" + '">' + "Selecione" + '</option> e após adicionado o option ao select list
                    var options = "";

                    options +=
                      '<option value="' +
                      "selecione" +
                      '">' +
                      "Selecione" +
                      "</option>";

                    selectlist.append(options);

                    //e exibida a aba de grupos secundarios
                    $("#tab-gs").hide();
                  }
                  $("#modal-add-grupos").modal("show");
                },
                error: function (xhr, status, error) {
                  $("#corpo-mensagem-erro-buscar-grupo-insumos-p").html("Falha ao buscar grupos principais:" + error);
                  $("#exibi-mensagem-erro-buscar-grupo-insumos-p").show();
                  $("#exibi-mensagem-erro-buscar-grupo-insumos-p").fadeOut(40000);
                },
              });
            }, 500);
          } else {
            $("#corpo-mensagem-erro-inserir-insumos-p").html(
              "Falha ao inserir grupo principal"
            );
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p").show();
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p").fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-insumos-p").html(
          "Falha ao inserir grupo principal:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-insumos-p").show();
        $("#exibi-mensagem-erro-inserir-grupo-insumos-p").fadeOut(4000);
      },
    });
  }
});

var codigo_gerado_tabulado = 0;
let numeros_gp = [];

let recebeMarcacaoNumeroGP = false;

$("#marcacao-grupo-principal").change(function (e) {
  e.preventDefault();

  debugger;

  if ($("#marcacao-grupo-principal:checked").length === 1) {
    recebeMarcacaoNumeroGP = true;
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: { processo_grupo_insumos: "buscar_gp_insumos" },
      success: function (retorno) {
        debugger;
        //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
        if (retorno.length === 0) {
          gerarNumeroTabuladoGP(codigo_gerado_tabulado);
        } else {
          numeros_gp.length = 0;
          for (let index = 0; index < retorno.length; index++) {
            if (retorno[index].marcacao_grupo_principal === 1) {
              numeros_gp.push(retorno[index].numero_grupo_principal);
              gerarNumeroTabuladoGP(retorno[index].numero_grupo_principal);
            }
          }
        }
      },
    });
  }
});

var valor_final_tabulacao_gp = "";
var ultimo_codigo_gerado_gp = "";

function gerarNumeroTabuladoGP(numero) {
  debugger;
  if (numero > 0) {
    if (numeros_gp.length > 0) {
      valor_final_tabulacao_gp = 0;

      ultimo_codigo_gerado_gp = numeros_gp[numeros_gp.length - 1];

      valor_final_tabulacao_gp = ultimo_codigo_gerado_gp + 1;

      numeros_gp.splice(0, numeros_gp.length);

      numeros_gp.splice(0, 0, valor_final_tabulacao_gp);

      codigo_gerado_tabulado = valor_final_tabulacao_gp;

      $("#numero-do-grupo").val(codigo_gerado_tabulado);
    } else if (numeros_gp.length === 0) {
      valor_final_tabulacao_gp = 0;

      ultimo_codigo_gerado_gp = numeros_gp[numeros_gp.length - 1];

      valor_final_tabulacao_gp = ultimo_codigo_gerado_gp + 1;

      numeros_gp.splice(0, numeros_gp.length);

      numeros_gp.splice(0, 0, valor_final_tabulacao_gp);

      codigo_gerado_tabulado = valor_final_tabulacao_gp;

      $("#numero-do-grupo").val(codigo_gerado_tabulado);
    }
  } else {
    valor_final_tabulacao_gp = 0;
    valor_final_tabulacao_gp = numero + 1;

    codigo_gerado_tabulado = valor_final_tabulacao_gp;

    //valor_final_tabulacao_gp = numero++;

    $("#numero-do-grupo").val(codigo_gerado_tabulado);

    numeros_gp.push(codigo_gerado_tabulado);
  }
}

var codigo_gerado_tabulado_gs = 0;
var numeros_gs = [];

let recebeCodigoGPIInteiro = 0;
$("#lista-gp").change(function (e) {
  e.preventDefault();

  debugger;

  let valor = $("#lista-gp").val();

  if (valor != "selecione") {
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "get",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_insumos: "buscar_numerogp",
        valor_numerogp: valor,
      },
      success: function (retorno) {
        debugger;

        numeros_gs.length = 0;

        if (recebeMarcacaoNumeroGP) {
          gerarNumeroTabuladoGS(0, valor);
        } else if (recebeMarcacaoNumeroGP === false && retorno === "") {
          numeros_gs.push(retorno);
          gerarNumeroTabuladoGS(retorno, valor);
        } else if (recebeMarcacaoNumeroGP === false && retorno != "") {
          numeros_gs.push(retorno);
          gerarNumeroTabuladoGS(retorno, 0);
        } else {
          //numeros_gs.push(retorno);
          //gerarNumeroTabuladoGS(retorno);
        }
      },
    });
  }
});

var valor_final_tabulacao_gs = "";
var ultimo_codigo_gerado_gs = "";
function gerarNumeroTabuladoGS(numero, valor) {
  debugger;

  if (recebeMarcacaoNumeroGP) {
    if (numero === 0) {
      let recebeUltimoCodigoGrupoPrincipal = valor;

      valor_final_tabulacao_gs = 0;

      valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";

      codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

      $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

      //numeros_gs.push(codigo_gerado_tabulado_gs);

      console.log(numeros_gs);

      recebeMarcacaoNumeroGP = false;

      // if (numeros_gs.length > 0) {
      //   // let recebe_numeracaaposponto = numero.split(".");

      //   // if (parseInt(recebe_numeracaaposponto[1]) === 99) {
      //   //   let recebeprimeiroindiceincrementado =
      //   //     parseInt(recebe_numeracaaposponto[0]) + 1;

      //   //   let convertidoInteiro = 0;

      //   //   let recebe_numerofinal = convertidoInteiro + 1;

      //   //   let convertidoString = recebe_numerofinal.toString();

      //   //   let valor_final =
      //   //     recebeprimeiroindiceincrementado.toString() +
      //   //     "." +
      //   //     convertidoString.toString();

      //   //   codigo_gerado_tabulado_gs = valor_final;

      //   //   $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

      //   //   //numeros_gs.push(codigo_gerado_tabulado_gs);
      //   // } else {
      //   //   let convertidoInteiro = parseInt(recebe_numeracaaposponto[1]);

      //   //   let recebe_numerofinal = convertidoInteiro + 1;

      //   //   let convertidoString = recebe_numerofinal.toString();

      //   //   let valor_final =
      //   //     recebe_numeracaaposponto[0].toString() +
      //   //     "." +
      //   //     convertidoString.toString();

      //   //   // let resultado_final_com_ponto = valor_final.replace(",")

      //   //   codigo_gerado_tabulado_gs = valor_final;

      //   //   $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

      //   //   //numeros_gs.push(codigo_gerado_tabulado_gs);
      //   // }
      // }
    } else {
      //let recebeUltimoCodigoGrupoPrincipal = numeros_gp[numeros_gp.length - 1];
      // let recebeUltimoCodigoGrupoPrincipal = valor;
      // valor_final_tabulacao_gs = 0;
      // valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";
      // codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;
      // $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);
      // //numeros_gs.push(codigo_gerado_tabulado_gs);
      // console.log(numeros_gs);
      // recebeMarcacaoNumeroGP = false;
    }
  } else {
    if (recebeMarcacaoNumeroGP && numero != "" && valor > 0) {
      // let recebeUltimoCodigoGrupoPrincipal = numeros_gp[numeros_gp.length - 1];
      // valor_final_tabulacao_gs = 0;
      // valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";
      // codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;
      // $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);
      // //numeros_gs.push(codigo_gerado_tabulado_gs);
      // console.log(numeros_gs);
      // recebeMarcacaoNumeroGP = false;
    } else if (recebeMarcacaoNumeroGP === false && numero === "" && valor > 0) {
      let recebeNGI = valor;

      valor_final_tabulacao_gs = recebeNGI + ".1";

      codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

      $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);
    } else if (
      recebeMarcacaoNumeroGP === false &&
      numero != "" &&
      valor === 0
    ) {
      if (numeros_gs.length > 0) {
        let recebe_numeracaaposponto = numero.split(".");

        if (parseInt(recebe_numeracaaposponto[1]) === 99) {
          let recebeprimeiroindiceincrementado =
            parseInt(recebe_numeracaaposponto[0]) + 1;

          let convertidoInteiro = 0;

          let recebe_numerofinal = convertidoInteiro + 1;

          let convertidoString = recebe_numerofinal.toString();

          let valor_final =
            recebeprimeiroindiceincrementado.toString() +
            "." +
            convertidoString.toString();

          codigo_gerado_tabulado_gs = valor_final;

          $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

          //numeros_gs.push(codigo_gerado_tabulado_gs);
        } else {
          let convertidoInteiro = parseInt(recebe_numeracaaposponto[1]);

          let recebe_numerofinal = convertidoInteiro + 1;

          let convertidoString = recebe_numerofinal.toString();

          let valor_final =
            recebe_numeracaaposponto[0].toString() +
            "." +
            convertidoString.toString();

          // let resultado_final_com_ponto = valor_final.replace(",")

          codigo_gerado_tabulado_gs = valor_final;

          $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

          //numeros_gs.push(codigo_gerado_tabulado_gs);
        }
      }
    }
  }
}

$("#inserir-grupo-de-insumos-secundarios").click(function (e) {
  e.preventDefault();
  debugger;
  //var texto_lista_gp = $("#lista_gp option:selected").text();
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  let valor_ListaGP = $("#lista-gp").val();
  let valor_NGS = $("#numero-do-grupos").val();
  let valor_DescGS = $("#descricao-do-grupos").val();

  //e verificado se a variavel valor_lista_gp e igual a selecione e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  //ou seleção
  if (valor_ListaGP == "selecione") {
    $("#mensagem-valida-campo-grupos-insumos-s").html(
      "Favor selecionar um valor na lista de grupos principais"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-s").show();
    $("#exibi-oculta-mensagens-grupo-insumos-s").fadeOut(3000);
    $("#lista_gp").focus();
    //e verificado se a variavel valor_numero_do_grupos e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_NGS == "") {
    $("#mensagem-valida-campo-grupos-insumos-s").html(
      "Favor preencher o campo número do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-s").show();
    $("#exibi-oculta-mensagens-grupo-insumos-s").fadeOut(3000);
    $("#numero_do_grupos").focus();
    //e verificado se a variavel valor_descricao_do_grupos e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_DescGS == "") {
    $("#mensagem-valida-campo-grupos-insumos-s").html(
      "Favor preencher o campo descrição do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-s").show();
    $("#exibi-oculta-mensagens-grupo-insumos-s").fadeOut(3000);
    $("#descricao_do_grupos").focus();
    //caso todos os campos foram marcados e preenchidos ira entrar no else e sera executado os codigos abaixo
  } else {
    $.ajax({
      url: "../../API/GruposInsumosAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos secundarios
      data: {
        valor_ListaGP: valor_ListaGP,
        valor_NGS: valor_NGS,
        valor_DescGS: valor_DescGS,
        processo_grupo_insumos: "inserir_grupo_secundarios_insumos",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);
        if (
          resultado ==
          "Número do grupo secundario e nome do grupo secundario já cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-insumos-p").html(resultado);
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p").show();
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p").fadeOut(4000);
        } else {
          if (resultado != "" && resultado != null) {
            $("#mensagem-um-grupo-s-inserido").html(
              "Grupo secundario inserido com sucesso"
            );
            $("#mensagem-grupo-s-inserido").show();
            $("#mensagem-grupo-s-inserido").fadeOut(4000);

            $("#descricao-do-grupos").val("");

            let valor = $("#lista-gp").val();

            if (valor != "selecione") {
              $.ajax({
                url: "../../API/GruposInsumosAPI.php",
                type: "get",
                dataType: "json",
                //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
                data: {
                  processo_grupo_insumos: "buscar_numerogp",
                  valor_numerogp: valor,
                },
                success: function (retorno) {
                  debugger;

                  numeros_gs.length = 0;

                  if (recebeMarcacaoNumeroGP) {
                    gerarNumeroTabuladoGS(0, valor);
                  } else if (recebeMarcacaoNumeroGP === false && retorno === "") {
                    numeros_gs.push(retorno);
                    gerarNumeroTabuladoGS(retorno, valor);
                  } else if (recebeMarcacaoNumeroGP === false && retorno != "") {
                    numeros_gs.push(retorno);
                    gerarNumeroTabuladoGS(retorno, 0);
                  } else {
                    //numeros_gs.push(retorno);
                    //gerarNumeroTabuladoGS(retorno);
                  }
                },
              });
            }
          } else {
            $("#corpo-mensagem-erro-inserir-insumos-p").html(
              "Falha ao inserir grupo secundario"
            );
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p").show();
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p").fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-insumos-s").html(
          "Falha ao inserir grupo secundario:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-insumos-s").show();
        $("#exibi-mensagem-erro-inserir-grupo-insumos-s").fadeOut(4000);
      },
    });
  }
});

$("#filtrar-grupos-insumos").click(function (e) {
  e.preventDefault();
  debugger;
  //e declarada a variavelvalor_BuscaGPI que recebe o valor digitado no campo de texto para efetuar a busca, e declarada a valor_FiltroGPI que recebe o filtro selecionado
  let valor_BuscaGPI = $("#filtro-grupos").val();
  let valor_FiltroGPI = $("#filtro-selecionado-grupos").val();

  $.ajax({
    url: "../../API/GruposInsumosAPI.php",
    type: "GET",
    dataType: "json",
    //e informado tres variaveis recebendo os valores informados pelo usuario na modal de busca grupos
    data: {
      valor_FiltroGPI: valor_FiltroGPI,
      valor_BuscaGPI: valor_BuscaGPI,
      processo_grupo_insumos: "BuscarGIPS",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      if (retorno.length > 0 && retorno != null) {
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-grupos-insumos").html("");
        //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
        let recebe_tabela_grupos = document.querySelector(
          "#exibi-grupos-insumos"
        );

        let coluna_grupo_principal = "";
        let coluna_grupo_secundario = "";
        //e declarada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e declarada a variavel coluna_grupo_principal que ira receber a montagem html de linhas e colunas para registros principais
          coluna_grupo_principal =
            "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='' value='" +
            retorno[indice]["NGP"] +
            "-" +
            retorno[indice]["NomeGP"] +
            "'></td><td><b>" +
            retorno[indice]["NGP"] +
            "</b></td><td><b>" +
            retorno[indice]["NomeGP"] +
            "</b></td><td></td></tr>";
          //e declarada a variavel coluna_grupo_secundario que ira receber a montagem html de linhas e colunas para registros secundarios
          coluna_grupo_secundario =
            "<tr><td><input type='checkbox' name='valor_grupo_insumo' id='' value='" +
            retorno[indice]["NGS"] +
            "-" +
            retorno[indice]["NomeGS"] +
            "'></td><td>" +
            retorno[indice]["NGS"] +
            "</td><td>" +
            retorno[indice]["NomeGS"] +
            "</td></tr>";

          //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
          recebe_tabela_grupos += coluna_grupo_principal;
          recebe_tabela_grupos += coluna_grupo_secundario;
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-grupos-insumos").append(recebe_tabela_grupos);
      } else {
        $("#exibi-grupos-insumos").html("");
        $("#exibi-grupos-insumos").append(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-insumos").html(
        "Falha na busca por grupos de insumos:" + error
      );
      $("#exibi-mensagem-falha-busca-grupos-insumos").show();
      $("#exibi-mensagem-falha-busca-grupos-insumos").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-grupos").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_grupos_insumos = $(this).val();

  if (recebe_filtro_selecionado_grupos_insumos === "todos") {
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", true);
  } else if (recebe_filtro_selecionado_grupos_insumos === "numero_gp") {
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", false);
  } else if (recebe_filtro_selecionado_grupos_insumos === "numero_gs") {
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", false);
  } else if (recebe_filtro_selecionado_grupos_insumos === "nome_gp") {
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", false);
  } else {
    $("#filtro-grupos").val("");
    $("#filtro-grupos").prop("disabled", false);
  }
});

$("#filtrar-unidade-medida-insumo").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_unidade_medida_insumo = $(
    "#filtro-selecionado-unidade-medida-insumo"
  ).val();

  let recebe_busca_unidade_medida_insumo = $("#busca-um-insumo").val();

  if (
    recebe_filtro_busca_unidade_medida_insumo === "todos" &&
    recebe_busca_unidade_medida_insumo === ""
  ) {
    $.ajax({
      url: "../../API/UnidadeMedidaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroUnidadeM: "todos",
        valor_BuscaUnidadeM: "todos",
        processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
      },
      success: function (retorno) {
        //debugger;
        console.log(retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-umi-insumos").html("");
        //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
        let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

        //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (let indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela_um.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_um_insumos' id='valor-UM' value='" +
              retorno[indice].sigla_unidade_medida +
              "-" +
              retorno[indice].descricao_unidade_medida +
              "'><td>" +
              retorno[indice].sigla_unidade_medida +
              "</td><td>" +
              retorno[indice].descricao_unidade_medida +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-umi-insumos").append(recebe_tabela_um);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-umi-insumos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
        }
        //com o seletor e informado para exibir a modal unidade medida
        $("#modal-unidade-medida").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(status, error);
      },
    });
  } else {
    $.ajax({
      url: "../../API/UnidadeMedidaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroUnidadeM: recebe_filtro_busca_unidade_medida_insumo,
        valor_BuscaUnidadeM: recebe_busca_unidade_medida_insumo,
        processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
      },
      success: function (retorno) {
        //debugger;
        console.log(retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-umi-insumos").html("");
        //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
        let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

        //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (let indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela_um.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_um_insumos' id='valor-UM' value='" +
              retorno[indice].sigla_unidade_medida +
              "-" +
              retorno[indice].descricao_unidade_medida +
              "'><td>" +
              retorno[indice].sigla_unidade_medida +
              "</td><td>" +
              retorno[indice].descricao_unidade_medida +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-umi-insumos").append(recebe_tabela_um);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-umi-insumos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
        }
        //com o seletor e informado para exibir a modal unidade medida
        $("#modal-unidade-medida").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(status, error);
      },
    });
  }
});

let dados_filtro = Array();

let valor_filtro_insumo;
let valor_ordenacao;
let valor_busca_insumo;
let campo_ordenacao;

$("#filtrar-insumos-consulta").click(function (e) {
  e.preventDefault();
  debugger;
  let nome_tabela_insumos = $("#descricao-tb-insumo").val();
  let grupo_insumos = $("#nome-grupo-insumo").val();
  let descricao_sinonimo = $("#descricao-sinonimo").val();
  campo_ordenacao = $("#campo-ordenacao").val();
  let codigo_insumo_auxiliar = $("#codigo-insumo-auxiliar").val();

  //let data_cadastro_insumo = $("#data-cadastro").val();

  // else if (data_cadastro_insumo != "") {
  //   valor_filtro_insumo = "data_cadastro_insumo";
  //   valor_busca_insumo = data_cadastro_insumo;
  // }



  if (nome_tabela_insumos === "" && grupo_insumos === "" && descricao_sinonimo === "" && codigo_insumo_auxiliar === "") {
    $("#corpo-mensagem-preencher-campo-vazio-busca-insumos").html("Favor preencher oque deseja pesquisar");
    $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").show();
    $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").fadeOut(4000);
  } else if (nome_tabela_insumos !== "") {
    valor_filtro_insumo = "nome_tabela";
    valor_busca_insumo = nome_tabela_insumos;

    busca_insumo();
  } else if (grupo_insumos !== "") {
    valor_filtro_insumo = "grupo_insumos";
    valor_busca_insumo = grupo_insumos;
    busca_insumo();
  } else if (descricao_sinonimo !== "") {
    valor_filtro_insumo = "descricao_insumos";
    valor_busca_insumo = descricao_sinonimo;
    busca_insumo();
  } else if (codigo_insumo_auxiliar !== "") {
    valor_filtro_insumo = "codigo_insumo_auxiliar";
    valor_busca_insumo = codigo_insumo_auxiliar;
    busca_insumo();
  }
});

function busca_insumo() {

  if (campo_ordenacao != null) valor_ordenacao = campo_ordenacao;

  let valores_filtro = {
    filtro_selecionado: valor_filtro_insumo,
    valor_filtro_selecionado: valor_busca_insumo,
    valor_ordenacao_insumo: valor_ordenacao,
  };

  dados_filtro.push(valores_filtro);

  console.log(
    "Filtro selecionado:" +
    valor_filtro_insumo +
    "- Ordenação selecionada" +
    valor_ordenacao
  );

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      filtro_InsumoValor: valor_busca_insumo,
      filtro_InsumoFiltroSelecionado: valor_filtro_insumo,
      filtro_OrdenacaoInsumo: valor_ordenacao,
      processo_insumos: "BuscarInsumos",
      lista_filtros: dados_filtro,
    },
    success: function (retorno_insumos) {
      debugger;
      let recebe_tabela_insumos = $("#registros-insumos");

      if (retorno_insumos.length > 0) {
        recebe_tabela_insumos.empty();
        $.each(retorno_insumos, function (indice, insumo) {
          let linha = $("<tr>");
          linha.attr("data-codigo-insumo", insumo.codigo_insumo); // Adicione este atributo à linha

          linha.append("<td>" + insumo.codigo_insumo + "</td>");
          linha.append("<td>" + insumo.codigo_tabela_insumos + "</td>");
          linha.append("<td>" + insumo.nome_tabela_insumos + "</td>");
          linha.append("<td>" + insumo.descricao_insumo + "</td>");
          linha.append("<td>" + insumo.grupo_insumo + "</td>");
          linha.append("<td>" + insumo.tipo_insumo + "</td>");
          linha.append("<td>" + insumo.sigla_unidade_medida_insumo + "</td>");
          linha.append("<td>" + insumo.descricao_unidade_medida + "</td>");

          let linkVisualizar = $("<a>", {
            href: "#",
            "data-toggle": "modal",
            "data-target": "#visualiza-informacoes-insumo",
            click: function () {
              visualizaInformacoesInsumo(insumo.codigo_insumo, event),
                visualizaInformacoesPrecos(insumo.codigo_insumos_formulario, event);
            },
          });

          // linha.append($("<td>").append(linkVisualizar));

          linha.append(
            "<td><a href='../template/cadastros_insumos&codigo_insumo_alteracao=" +
            insumo.codigo_insumos_formulario +
            "'><i class='fas fa-edit fa-lg' title='Alterar Insumo'></i></a></td>"
          );

          linkVisualizar.append(
            "<i class='fas fa-eye fa-lg' title='Visualizar Insumo'></i>"
          );

          linha.append($("<td>").append(linkVisualizar));

          let linkExcluirInsumo = $("<a>", {
            href: "#",
            // "data-toggle": "modal",
            // "data-target": "#visualiza-informacoes-insumo",
            click: function () {
              excluirInsumo(insumo.codigo_insumo, event);
            },
          });

          linkExcluirInsumo.append(
            "<i class='fas fa-trash fa-lg' title='Excluir Insumo'></i>"
          );

          linha.append($("<td>").append(linkExcluirInsumo));

          recebe_tabela_insumos.append(linha);
        });
      } else {
        $("#registros-insumos").html("");
        $("#registros-insumos").html(
          "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo").html("Falha ao buscar insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-insumo").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo").fadeOut(4000);
    },
  });
}

$(document).on("click", "#exclui-insumo-busca", function (e) {
  e.preventDefault();

  debugger;

  let recebe_codigo_insumo_excluir = $(this).data("codigo-insumo");

  if (recebe_codigo_insumo_excluir !== "") {

  }
});

let separador = "";

$(document).on("click", "#seleciona-grupo", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_grupo_insumo"]:checked').each(function () {
    debugger;
    separador = this.value.split("-");
    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      let numero_grupo = "";
      let nome_grupo = "";
      if (indice === 0) {
        numero_grupo = valor;
        $("#numero-grupo-insumo").val(numero_grupo);
      } else if (indice === 1) {
        nome_grupo = valor;
        $("#nome-grupo-insumo").val(nome_grupo);
      }
    });
    $("#modal-grupos-insumos").modal("toggle");
  });
});

// $("#seleciona-grupo").click(function (e) {
//   e.preventDefault();

// });

$(document).on("click", "#selecao-grupo-edicao", function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_grupo_insumo_edicao"]:checked').each(function () {
    debugger;
    separador = this.value.split("-");
    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      let numero_grupo = "";
      let nome_grupo = "";
      if (indice === 0) {
        numero_grupo = valor;
        $("#numero-grupo-insumo-edicao").val(numero_grupo);
      } else if (indice === 1) {
        nome_grupo = valor;
        $("#nome-grupo-insumo-edicao").val(nome_grupo);
      }
    });
    $("#modal-grupos-insumos").modal("toggle");
  });
});

// $("#selecao-grupo-edicao").click(function (e) {

// });

//########### - Código de Tabela - ##########

$("#abrir-modal-cadastrar-tabela-edicao").click(function (e) {
  //ao clicar no icone para chamar a modal adicionar tabela e chamada a modal
  $("#modal-add-tabela").modal("show");
});

function chama_modal_cadastro_tabela() {
  $("#modal-cadastrar-tabela").click(function (e) {
    $("#modal-add-tabela").modal("show");
  });
}

// $("#modal-cadastrar-tabela").click(function (e) {
//   e.preventDefault();
// });

var url = window.location.href;

if (
  url ===
  "https://www.idailneto.com.br/engenharia/visao/template/cadastros_insumos"
) {
  $("#inserir-tabela").click(function (e) {
    e.preventDefault();
    debugger;

    let valor_NumeroTabela;
    let valor_NomeTabela;
    //e usado o seletor do jquery e pego o valor digitado pelos usuario nos campos e após as variaveis recebem os valores
    valor_NumeroTabela = $("#numero-tabela-insumo").val();
    valor_NomeTabela = $("#descricao-tabela-insumo").val();

    //e verificado se o valor da variavel recebe_numero_tabela e igual a vazio e caso seja sera exibida a mensagem no corpo da div e após a div sera ocultada
    if (valor_NumeroTabela == "") {
      $("#mensagem-valida-campo").html(
        "Favor preencher o campo número da tabela"
      );
      $("#exibi-oculta-mensagem-tabelas").show();
      $("#exibi-oculta-mensagem-tabelas").fadeOut(5000);
      //e verificado se o valor da variavel recebe_descricao_tabela e igual a vazio e caso seja sera exibida a mensagem no corpo da div e após a div sera ocultada
    } else if (valor_NomeTabela == "") {
      $("#mensagem-valida-campo").html(
        "Favor preencher o campo descrição da tabela"
      );
      $("#exibi-oculta-mensagem-tabelas").show();
      $("#exibi-oculta-mensagem-tabelas").fadeOut(5000);
      //caso os valores das variaveis nao estejam vazios seja feita uma requisição no servidor via ajax pelo arquivo TabelasAPI.php, e encaminhado os parametros envia_ntabela que recebe o valor da variavel recebe_numero_tabela , envia_dtabela que recebe
      //o valor da variavel recebe_descricao_tabela e por ultimo o processo_acao que ira informar qual acao sera efetuada na API, caso após a API chamar o metodo na classe modelo cadastrar_tabelas o retorno for igual a 1 informa que foi efetuado o registro,
      //nesse caso o parametro resultado estara com o valor 1 com isso ira passar pelo if(resultado.length > 0) pois e maior que 0 e exibira na div de informar mensagem de tabela inserida o texto informado e após ira oculta-la
    } else {
      $.ajax({
        url: "../../API//TabelasAPI.php",
        type: "POST",
        dataType: "json",
        data: {
          valor_NumeroTabela: valor_NumeroTabela,
          valor_NomeTabela: valor_NomeTabela,
          processo_tabelas: "inserir_tabelas",
        },
        success: function (resultado) {
          debugger;
          console.log(resultado);

          if (resultado == "Número da tabela e tabela já cadastrados") {
            $("#corpo-mensagem-falha-registrar-tabela").html(resultado);
            $("#exibi-mensagem-falha-registrar-tabela").show();
            $("#exibi-mensagem-falha-registrar-tabela").fadeOut(4000);
          } else {
            if (resultado !== "") {
              $("#mensagem_tabela_inserida").html(
                "Tabela inserida com sucesso"
              );
              $("#exibi-oculta-mensagem-tabela-inserida").show();
              $("#exibi-oculta-mensagem-tabela-inserida").fadeOut(5000);

              $("#numero-tabela-insumo").val("");
              $("#descricao-tabela-insumo").val("");
            } else {
              $("#corpo-mensagem-falha-registrar-tabela").html(
                "Falha ao registrar tabela"
              );
              $("#exibi-mensagem-falha-registrar-tabela").show();
              $("#exibi-mensagem-falha-registrar-tabela").fadeOut(4000);
            }
          }
        },
        error(xhr, status, error) {
          $("#corpo-mensagem-falha-registrar-tabela").html(
            "Falha ao registrar tabela:" + error
          );
          $("#exibi-mensagem-falha-registrar-tabela").show();
          $("#exibi-mensagem-falha-registrar-tabela").fadeOut(4000);
        },
      });
    }
  });
}

//########## - Código de Filtrar Tabelas - ##########

$("#filtrar-tabelas-insumos").click(function (e) {
  e.preventDefault();
  debugger;
  //recupera o valor digitado no campo filtro_selecionado_um pelo seletor id
  let valor_FiltroTabela = $("#filtro-selecionado-tabela").val();
  //recupera o valor digitado no campo filtro_um pelo seletor id
  let valor_BuscaTabela = $("#filtro-tabela").val();

  //e criada a variavel filtro_selecionado que ira receber o filtro desejado
  let valor_FiltroTB;
  //e verificado se o valor selecionado e sigla e caso for sera atribuido a variavel criada esse valor
  if (valor_FiltroTabela == "Numero") valor_FiltroTB = "numero";
  //e verificado se o valor selecionado e descricao e caso for sera atribuido a variavel criada esse valor
  else if (valor_FiltroTabela == "Nome") valor_FiltroTB = "nome";
  //caso nao seja nenhuma das informações acima sera atribuido a variavel criada esse valor
  else valor_FiltroTB = "todos";

  $.ajax({
    url: "../../API//TabelasAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos envia_filtrar_tabelas e envia_busca_tabelas , o parametro envia_filtrar_tabelas ira receber o filtro que desejam filtrar , o parametro envia_busca_tabelas ira receber oque a pessoa digitou para pesquisar,
    //o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      valor_FiltroTB: valor_FiltroTB,
      valor_BuscaTabela: valor_BuscaTabela,
      processo_tabelas: "BuscarTB",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_insumo' id='valor-Tabela' onclick='selecionarCheckbox(this)' value='" +
            retorno[indice].numero_tabela +
            "-" +
            retorno[indice].nome_tabela +
            "'><td>" +
            retorno[indice].numero_tabela +
            "</td><td>" +
            retorno[indice].nome_tabela +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-tabelas").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas").append(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas").html("Falha ao buscar tabelas:" + error);
      $("#mensagem-falha-busca-tabelas").show();
      $("#mensagem-falha-busca-tabelas").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-tabela").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_busca_tabelas_insumos = $(this).val();

  if (recebe_filtro_selecionado_busca_tabelas_insumos === "Todos") {
    $("#filtro-tabela").prop("disabled", true);
    $("#filtro-tabela").val("");
  } else if (recebe_filtro_selecionado_busca_tabelas_insumos === "Numero") {
    $("#filtro-tabela").prop("disabled", false);
    $("#filtro-tabela").val("");
  } else {
    $("#filtro-tabela").prop("disabled", false);
    $("#filtro-tabela").val("");
  }
});

//########## - Código de CheckBox de Seleção de Tabela - ##########

$(document).on("click", "#selecao-tabela", function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_tabela_insumo"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#numero-tb-insumo").val(valor);
      } else {
        $("#descricao-tb-insumo").val(valor);
      }
    });

    $("#modal-exibi-tabela").modal("toggle");
  });
});

// $("#selecao-tabela").click(function (e) {

// });

$(document).on("click", "#selecione-tabela-edicao", function (e) {
  e.preventDefault();

  debugger;

  $('input[name="valor_tabela_insumo_edicao"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#numero-tb-edicao-insumo").val(valor);
      } else {
        $("#nome-tb-edicao-insumo").val(valor);
      }
    });

    $("#modal-exibi-tabela").modal("toggle");
  });
});

// $("#selecione-tabela-edicao").click(function(e){

// });

$(document).on("click", "#abrir_modal_tabela_edicao", function (e) {
  e.preventDefault();

  $.ajax({
    url: "../../API//TabelasAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
    //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      valor_FiltroTB: "todos",
      valor_BuscaTabela: "todos",
      processo_tabelas: "BuscarTB",
    },
    success: function (retorno) {
      debugger;
      console.log("Retorno:" + retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_insumo_edicao' id='valor-tabela-insumo' value='" +
            retorno[indice].numero_tabela +
            "-" +
            retorno[indice].nome_tabela +
            "'><td>" +
            retorno[indice].numero_tabela +
            "</td><td>" +
            retorno[indice].nome_tabela +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-tabelas").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal tabelas
      $("#modal-exibi-tabela").modal("show");

      // var lista_checkbox_tabelas = document.getElementsByName("valor_tabela_insumo");

      // for (let index = 0; index < lista_checkbox_tabelas.length; index++) {
      //   var valor_nome_tabela = lista_checkbox_tabelas[index].value;

      //   if (
      //     valor_nome_tabela.includes(
      //       recebe_registro_insumos_alteracao.nome_tabela_insumos
      //     )
      //   ) {
      //     var elemento_checkbox_tabela = lista_checkbox_tabelas[index];
      //     $(elemento_checkbox_tabela).prop("checked", true);
      //   }
      // }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-insumo").html("Falha ao buscar tabelas insumo:" + error);
      $("#mensagem-falha-busca-tabelas-insumo").show();
      $("#mensagem-falha-busca-tabelas-insumo").fadeOut(4000);
    },
  });
});

function verificaCheckBoxTabelaEdicaoInsumo(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_tabela_insumo_edicao']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_tabela_insumo_edicao']", function () {
  verificaCheckBoxTabelaEdicaoInsumo(this);
});

// $(document).on("click", "#exibe-modal-tabela", function (e) {
//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/TabelasAPI.php",
//     type: "GET",
//     dataType: "json",
//     //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
//     //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
//     data: {
//       valor_FiltroTB: "todos",
//       valor_BuscaTabela: "todos",
//       processo_tabelas: "BuscarTB",
//     },
//     success: function (retorno) {
//       debugger;
//       console.log("Retorno:" + retorno);
//       //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
//       $("#exibi-tabelas").html("");
//       //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
//       let recebe_tabela = document.querySelector("#exibi-tabelas");

//       //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
//       if ((retorno != null) & (retorno.length > 0)) {
//         //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
//         for (var indice = 0; indice < retorno.length; indice++) {
//           //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
//           recebe_tabela.innerHTML +=
//             "<tr>" +
//             "<td><input type='checkbox' name='valor_tabela_insumo' id='valor-tabela_insumo' value='" +
//             retorno[indice].numero_tabela +
//             "-" +
//             retorno[indice].nome_tabela +
//             "'><td>" +
//             retorno[indice].numero_tabela +
//             "</td><td>" +
//             retorno[indice].nome_tabela +
//             "</td></td>" +
//             "</tr>";
//         }
//         //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
//         $("#exibi-tabelas").append(recebe_tabela);
//       } else {
//         //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
//         $("#exibi-tabelas").append(
//           "<td colspan='3' style='text-align:center;'>Nenhum registro encontrado</td>"
//         );
//       }
//       //com o seletor e informado para exibir a modal tabelas
//       $("#modal-exibi-tabela").modal("show");
//     },
//     error: function (xhr, status, error) {
//       console.log(status, error);
//     },
//   });
// });

// $("#exibe-modal-tabela").click(function (e) {
//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/TabelasAPI.php",
//     type: "GET",
//     dataType: "json",
//     //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
//     //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
//     data: {
//       valor_FiltroTB: "todos",
//       valor_BuscaTabela: "todos",
//       processo_tabelas: "BuscarTB",
//     },
//     success: function (retorno) {
//       debugger;
//       console.log("Retorno:" + retorno);
//       //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
//       $("#exibi-tabelas").html("");
//       //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
//       let recebe_tabela = document.querySelector("#exibi-tabelas");

//       //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
//       if ((retorno != null) & (retorno.length > 0)) {
//         //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
//         for (var indice = 0; indice < retorno.length; indice++) {
//           //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
//           recebe_tabela.innerHTML +=
//             "<tr>" +
//             "<td><input type='checkbox' name='valor_tabela_insumo' id='valor-tabela_insumo' value='" +
//             retorno[indice].numero_tabela +
//             "-" +
//             retorno[indice].nome_tabela +
//             "'><td>" +
//             retorno[indice].numero_tabela +
//             "</td><td>" +
//             retorno[indice].nome_tabela +
//             "</td></td>" +
//             "</tr>";
//         }
//         //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
//         $("#exibi-tabelas").append(recebe_tabela);
//       } else {
//         //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
//         $("#exibi-tabelas").append("Nenhum registro encontrado");
//       }
//       //com o seletor e informado para exibir a modal tabelas
//       $("#modal-exibi-tabela").modal("show");
//     },
//     error: function (xhr, status, error) {
//       console.log(status, error);
//     },
//   });
// });

function chama_modal_tabela() {
  $("#exibe-modal-tabela").click(function (e) {
    $("#filtro-tabela").prop("disabled", true);
    $("#filtro-tabela").val("");
    $.ajax({
      url: "../../API/TabelasAPI.php",
      type: "GET",
      dataType: "json",
      //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
      //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
      data: {
        valor_FiltroTB: "todos",
        valor_BuscaTabela: "todos",
        processo_tabelas: "BuscarTB",
      },
      success: function (retorno) {
        debugger;
        console.log("Retorno:" + retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-tabelas").html("");
        //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
        let recebe_tabela = document.querySelector("#exibi-tabelas");

        //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (var indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_tabela_insumo' id='valor-tabela_insumo' value='" +
              retorno[indice].numero_tabela +
              "-" +
              retorno[indice].nome_tabela +
              "'><td>" +
              retorno[indice].numero_tabela +
              "</td><td>" +
              retorno[indice].nome_tabela +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-tabelas").append(recebe_tabela);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-tabelas").append(
            "<td colspan='3' style='text-align:center;'>Nenhum registro encontrado</td>"
          );
        }
        //com o seletor e informado para exibir a modal tabelas
        $("#modal-exibi-tabela").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-busca-tabelas-insumo").html("Falha ao buscar tabelas:" + error);
        $("#mensagem-falha-busca-tabelas-insumo").show();
        $("#mensagem-falha-busca-tabelas-insumo").fadeOut(4000);
      },
    });
  });
}

function selecionarCheckboxTabela(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_tabela_insumo']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_tabela_insumo']", function () {
  selecionarCheckboxTabela(this);
});

$("#limpar-filtros-tabelas").click(function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-tabela").val("");
  let recebe_elemento_select_pesquisa_tabela_insumo = document.querySelector(
    "#filtro-selecionado-tabela"
  );

  recebe_elemento_select_pesquisa_tabela_insumo.selectedIndex = 0;

});

//########## - Código de Preços - ##########

$("#filtrar-desc-precos").click(function (e) {
  e.preventDefault();
  let recebe_valor_FDescP = $("#pesquisa-desc-precos").val();

  $.ajax({
    url: "../../API/PrecosAPI.php",
    type: "post",
    dataType: "get",
    data: { valor_Busca_P: recebe_valor_FDescP, processo_precos: "BuscarP" },
    success: function (retorno) {
      debugger;
      console.log(retorno);
    },
    error: function (retorno) { },
  });
});

//########## - Código de Inserir Preços - ##########

// let verifica_preenchimento_campo_precos = false;
// $("#inserir-precos").on("click", function (e) {
//   e.preventDefault();
//   debugger;
//   valores_CodAuxPreco = Array();
//   valores_DescDetalheP = Array();
//   valores_MemorialD = Array();
//   valores_PrecoUnit = Array();
//   valores_DataPreco = Array();
//   valores_CodTabela = Array();

//   $("input[name='campo-codigo-auxiliar-preco']").each(function (indice, valor) {
//     valores_CodAuxPreco.push(this.value);
//   });

//   $("input[name='campo-descricao-detalhe-preco']").each(function (
//     indice,
//     valor
//   ) {
//     valores_DescDetalheP.push(this.value);
//   });

//   $("textarea[name='campo-memorial-descritivo']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher a descrição do detalhe");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       valores_MemorialD.push(this.value);
//     }
//   });

//   $("input[name='campo-preco-unitario']").each(function (indice, valor) {
//     debugger;
//     console.log(valor);
//     console.log(this.value);

//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher o preço unitario");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       valores_PrecoUnit.push(this.value);
//     }
//   });

//   $("input[name='campo-data-preco']").each(function (indice, valor) {
//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher a data do preço");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       // Divido a string pelo único espaço que tem, depois divido o primeiro item do array pela barra '/', reverto a string e, finalmente, junto todos os itens da matriz com um hífen.
//       data_convertida_formato_americano = this.value
//         .split(" ")[0]
//         .split("/")
//         .reverse()
//         .join("-");
//       valores_DataPreco.push(data_convertida_formato_americano);
//     }
//   });

//   $(valores_CodAuxPreco).each(function () {
//     valores_CodTabela.push($("#exibicao-numero-tabela-precos").val());
//   });

//   var precoDigitado = $("#preco-unitario").val();
//   var precoFormatado = formatarValorParaBancoDeDados(precoDigitado);

//   function formatarValorParaBancoDeDados(valor) {
//     debugger;
//     // Remove o prefixo e substitui a vírgula por ponto para formar o valor numérico
//     var valorNumerico = valor
//       .replace("R$ ", "") // Remove o prefixo
//       .replace(/\./g, "") // Remove todos os pontos (separadores de milhares)
//       .replace(",", "."); // Substitui a vírgula por ponto (separador decimal)
//     console.log("Valor preço unitario formatado:" + valorNumerico);
//     return parseFloat(valorNumerico);
//   }

//   if (verifica_preenchimento_campo_precos == false) {
//     if (valores_CodTabela.length > 0) {
//       $.ajax({
//         url: "http://localhost/Projeto-Controle-Engenharia/API/PrecosAPI.php",
//         type: "post",
//         dataType: "json",
//         data: {
//           valores_CodT: valores_CodTabela,
//           valores_CodAuxP: valores_CodAuxPreco,
//           valores_DescDP: valores_DescDetalheP,
//           valores_MD: valores_MemorialD,
//           valores_PU: precoFormatado,
//           // valores_PrecoUnitario: precoFormatado,
//           valores_DataP: valores_DataPreco,
//           processo_precos: "InserirPrecos",
//         },
//         success: function (retorno) {
//           debugger;
//           console.log(retorno);
//           if (!retorno == "") {
//             $("#corpo-mensagem-preco-inserido").html(
//               "Preço(s) inseridos com sucesso"
//             );
//             $("#exibi-mensagem-preco-quando-inserido").show();
//             $("#exibi-mensagem-preco-quando-inserido").fadeOut(4000);

//             desabilitar_campos_preco_inserido();
//           }
//         },
//         error: function (xhr, status, error) {
//           $("#corpo-mensagem-falha-ao-inserir-precos").html(
//             "Falha ao inserir os preço(s)"
//           );
//           $("#exibi-mensagem-falha-ao-inserir-precos").show();
//           $("#exibi-mensagem-falha-ao-inserir-precos").fadeOut(4000);
//         },
//       });
//     }
//   }
// });

// function verifica_preenchimento_precos(mensagem) {
//   $("#corpo-mensagem-preencher-campo-preco").html(mensagem);
//   $("#exibi-mensagem-preencher-campo-preco").show();
//   $("#exibi-mensagem-preencher-campo-preco").fadeOut(4000);
//   verifica_preenchimento_campo_precos = true;
// }

// function desabilitar_campos_preco_inserido() {
//   $("input[name='campo-descricao-detalhe-preco']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("textarea[name='campo-memorial-descritivo']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("input[name='campo-preco-unitario']").each(function (indice, valor) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("input[name='campo-data-preco']").each(function (indice, valor) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("#inserir-precos").prop("disabled", true);
// }

$(document).on("click", "#abrir_modal_grupoinsumo_edicao", function (e) {
  e.preventDefault();

  $.ajax({
    url: "../../API/GruposInsumosAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroGPI: "todos",
      valor_BuscaGPI: "todos",
      processo_grupo_insumos: "BuscarGIPS",
    },
    success: function (retorno) {
      debugger;
      console.log("Registros:" + retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-grupos-insumos").html("");
      //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
      let recebe_tabela_grupos = document.querySelector(
        "#exibi-grupos-insumos"
      );

      if (retorno.length > 0) {
        var coluna_grupo_principal = "";
        var coluna_grupo_secundario = "";
        //e declarada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e declarada a variavel coluna_grupo_principal que ira receber a montagem html de linhas e colunas para registros principais
          coluna_grupo_principal =
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_edicao' id='' onclick='selecionarCheckbox(this)' value='" +
            retorno[indice]["NGP"] +
            "-" +
            retorno[indice]["NomeGP"] +
            "'></td><td><b>" +
            retorno[indice]["NGP"] +
            "</b></td><td><b>" +
            retorno[indice]["NomeGP"] +
            "</b></td><td></td></tr>";
          //e declarada a variavel coluna_grupo_secundario que ira receber a montagem html de linhas e colunas para registros secundarios
          coluna_grupo_secundario =
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_edicao' id='' onclick='selecionarCheckbox(this)' value='" +
            retorno[indice]["NGS"] +
            "-" +
            retorno[indice]["NomeGS"] +
            "'></td><td>" +
            retorno[indice]["NGS"] +
            "</td><td>" +
            retorno[indice]["NomeGS"] +
            "</td></tr>";

          //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
          recebe_tabela_grupos += coluna_grupo_principal;
          recebe_tabela_grupos += coluna_grupo_secundario;
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-grupos-insumos").append(recebe_tabela_grupos);
      } else {
        $("#exibi-grupos-insumos").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
      }

      //com o seletor e efetuado a chamada da modal de grupos
      $("#modal-grupos-insumos").modal("show");

      // var lista_checkbox_gruposinsumos =
      //   document.getElementsByName("valor-Grupo");

      // for (
      //   let index = 0;
      //   index < lista_checkbox_gruposinsumos.length;
      //   index++
      // ) {
      //   var valor_nome_grupo_insumo = lista_checkbox_gruposinsumos[index].value;

      //   if (
      //     valor_nome_grupo_insumo.includes(
      //       recebe_registro_insumos_alteracao.tipo_insumo
      //     )
      //   ) {
      //     var elemento_checkbox_grupoinsumo =
      //       lista_checkbox_gruposinsumos[index];
      //     $(elemento_checkbox_grupoinsumo).prop("checked", true);
      //   }
      // }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-insumos").html("Falha ao buscar grupos de insumos:" + error);
      $("#exibi-mensagem-falha-busca-grupos-insumos").show();
      $("#exibi-mensagem-falha-busca-grupos-insumos").fadeOut(4000);
    },
  });
});

function verificaCheckBoxGrupoEdicaoInsumo(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_grupo_insumo_edicao']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_grupo_insumo_edicao']", function () {
  verificaCheckBoxGrupoEdicaoInsumo(this);
});

$(document).on("click", "#abrir_modal_unidademedida_edicao", function (e) {
  e.preventDefault();

  $.ajax({
    url: "../../API/UnidadeMedidaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: "todos",
      valor_BuscaUnidadeM: "todos",
      processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-umi-insumos").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-umi-insumos");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_insumos_edicao' id='valor-UM' value='" +
            retorno[indice].sigla_unidade_medida +
            "-" +
            retorno[indice].descricao_unidade_medida +
            "'><td>" +
            retorno[indice].sigla_unidade_medida +
            "</td><td>" +
            retorno[indice].descricao_unidade_medida +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-umi-insumos").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-umi-insumos").append("Nenhum registro encontrado");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida").modal("show");

      // var lista_checkbox_unidademedidas =
      //   document.getElementsByName("valor-um-insumos");

      // for (
      //   let index = 0;
      //   index < lista_checkbox_unidademedidas.length;
      //   index++
      // ) {
      //   var valor_nome_unidade_medida =
      //     lista_checkbox_unidademedidas[index].value;

      //   if (
      //     valor_nome_unidade_medida.includes(
      //       recebe_registro_insumos_alteracao.sigla_unidade_medida_insumo
      //     )
      //   ) {
      //     var elemento_checkbox_unidademedida =
      //       lista_checkbox_unidademedidas[index];
      //     $(elemento_checkbox_unidademedida).prop("checked", true);
      //   }
      // }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-insumo").html("Falha ao buscar unidade de medida insumo:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").fadeOut(4000);
    },
  });
});

function verificaCheckBoxUnidadeMedidaEdicaoInsumo(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_um_insumos_edicao']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_insumos_edicao']", function () {
  verificaCheckBoxUnidadeMedidaEdicaoInsumo(this);
});

export var recebe_codigo_insumo_registrado = "";

//Realizado a declaração das variaveis juntamente com seus IDs
// const formCadastroInsumos = document.getElementById(
//   "formulario-cadastro-insumos"
// );
debugger;

$(document).on("click", "#botao-cadastrar", function (e) {
  e.preventDefault();
  debugger;

  // let camposObrigatorios = [
  //   "numero-tb-insumo",
  //   "descricao-tb-insumo",
  //   "descricao-insumo",
  //   "sinonimo-insumo",
  //   "numero-grupo-insumo",
  //   "nome-grupo-insumo",
  //   "sigla-um",
  //   "descricao-um",
  //   "preco-insumo",
  //   "codigo-insumo-formulario",
  // ];

  // let camposVazios = [];

  // // Verifica quais campos estão vazios
  // camposObrigatorios.forEach((id) => {
  //   let valorCampo = $("#" + id)
  //     .val()
  //     .trim();
  //   if (valorCampo === "") {
  //     camposVazios.push(id);
  //   }
  // });

  // // Se houver campos vazios, exibe erro e interrompe a execução
  // if (camposVazios.length > 0) {
  //   exibirCorErro(camposVazios);
  //   exibirMensagemErro("Preencha todos os campos obrigatórios!");
  //   return; // Interrompe a execução do código
  // }

  let recebe_numero_tabela_insumo = document.getElementById("numero-tb-insumo");
  let recebe_nome_tabela_insumo = document.getElementById("descricao-tb-insumo");
  let recebe_descricao_insumo = document.getElementById("descricao-insumo");
  let recebe_sinonimo_insumo = document.getElementById("sinonimo-insumo");
  let recebe_numero_grupo_insumo = document.getElementById("numero-grupo-insumo");
  let recebe_nome_grupo_insumo = document.getElementById("nome-grupo-insumo");
  let recebe_sigla_um_insumo = document.getElementById("sigla-um");
  let recebe_descricao_um_insumo = document.getElementById("descricao-um");
  let recebe_preco_insumo = document.getElementById("preco-insumo");
  let recebe_tipo_do_insumo = document.getElementById("tipo-do-insumo");
  let recebe_codigo_insumo_formulario = document.getElementById("codigo-insumo-formulario");


  // Se todos os campos estiverem preenchidos, continua o processo
  let precoConvertido = converterPrecoParaDecimal($("#preco-insumo").val());

  let campos = [
    document.getElementById("numero-tb-insumo"),
    document.getElementById("descricao-tb-insumo"),
    document.getElementById("descricao-insumo"),
    document.getElementById("sinonimo-insumo"),
    document.getElementById("numero-grupo-insumo"),
    document.getElementById("nome-grupo-insumo"),
    document.getElementById("sigla-um"),
    document.getElementById("descricao-um"),
    document.getElementById("preco-insumo"),
    document.getElementById("tipo-do-insumo"),
    document.getElementById("codigo-insumo-formulario"),
  ];

  let camposValidos = true;

  for (let i = 0; i < campos.length; i++) {
    let campo = campos[i];
    console.log(campo);
    if (campo.value.trim() === "") {
      setErrorFor(campo);
      camposValidos = false;
    } else {
      setSuccessFor(campo);
    }
  }

  if (!camposValidos) {
    exibirMensagemErro("Favor verificar o preencimento dos campos");
    return; // Interrompe o envio se houver campo vazio
  }

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "post",
    dataType: "json",
    data: {
      valor_numero_tabela: $("#numero-tb-insumo").val(),
      valor_nome_tabela: $("#descricao-tb-insumo").val(),
      valor_codigo_insumo_formulario: $("#codigo-insumo-formulario").val(),
      valor_descricao_insumo: $("#descricao-insumo").val(),
      valor_sinonimo_insumo: $("#sinonimo-insumo").val(),
      valor_numero_grupo_insumo: $("#numero-grupo-insumo").val(),
      valor_nome_grupo_insumo: $("#nome-grupo-insumo").val(),
      valor_sigla_unidade_medida_insumo: $("#sigla-um").val(),
      valor_descricao_unidade_medida_insumo: $("#descricao-um").val(),
      valor_preco_insumo: precoConvertido,
      valor_tipo_do_insumo: $("#tipo-do-insumo").val(),
      processo_insumos: "inserir_insumos",
    },
    success: function (retorno) {
      debugger;
      if (retorno === "Código de insumo já cadastrado") {
        exibirMensagemErro(retorno);

        exibirMensagensDeObservacao(
          recebe_numero_tabela_insumo,
          recebe_nome_tabela_insumo,
          recebe_descricao_insumo,
          recebe_sinonimo_insumo,
          recebe_numero_grupo_insumo,
          recebe_nome_grupo_insumo,
          recebe_sigla_um_insumo,
          recebe_descricao_um_insumo,
          recebe_preco_insumo,
          recebe_tipo_do_insumo,
          recebe_codigo_insumo_formulario
        );
      } else if (retorno) {
        recebe_codigo_insumo_registrado = retorno;


        exibirMensagemSucesso("Insumo inserido com sucesso");

        limparACI();

        exibirMensagensRegistrado(
          recebe_numero_tabela_insumo,
          recebe_nome_tabela_insumo,
          recebe_descricao_insumo,
          recebe_sinonimo_insumo,
          recebe_numero_grupo_insumo,
          recebe_nome_grupo_insumo,
          recebe_sigla_um_insumo,
          recebe_descricao_um_insumo,
          recebe_preco_insumo,
          recebe_tipo_do_insumo,
          recebe_codigo_insumo_formulario
        );


        //bloquearCampos();

        setTimeout(function () {
          let recebe_numero_tabela_insumos_detalhes = $(
            "#numero-tb-insumo"
          ).val();
          let recebe_nome_tabela_insumos_detalhes = $(
            "#descricao-tb-insumo"
          ).val();
          let recebe_codigo_insumos_formulario_detalhes = $(
            "#codigo-insumo-formulario"
          ).val();
          let recebe_descricao_insumos_detalhes = $("#descricao-insumo").val();
          let recebe_sigla_unidade_medida_insumos_detalhes =
            $("#sigla-um").val();
          let recebe_descricao_unidade_medida_insumos_detalhes =
            $("#descricao-um").val();

          $("#exibicao-numero-tabela-detalhes").val(
            recebe_numero_tabela_insumos_detalhes
          );
          $("#exibicao-nome-tabela-detalhes").val(
            recebe_nome_tabela_insumos_detalhes
          );
          $("#exibicao-codigo-formulario-detalhes").val(
            recebe_codigo_insumos_formulario_detalhes
          );
          $("#exibicao-nome-insumo-detalhes").val(
            recebe_descricao_insumos_detalhes
          );
          $("#exibicao-sigla-um-detalhes").val(
            recebe_sigla_unidade_medida_insumos_detalhes
          );
          $("#exibicao-um-detalhes").val(
            recebe_descricao_unidade_medida_insumos_detalhes
          );
          $("#exibicao-numero-tabela-precos").val(
            recebe_numero_tabela_insumos_detalhes
          );
          $("#exibicao-nome-tabela-precos").val(
            recebe_nome_tabela_insumos_detalhes
          );
          $("#exibicao-codigo-formulario-precos").val(
            recebe_codigo_insumos_formulario_detalhes
          );
          $("#exibicao-nome-insumo-precos").val(
            recebe_descricao_insumos_detalhes
          );
          $("#exibicao-sigla-um-precos").val(
            recebe_sigla_unidade_medida_insumos_detalhes
          );
          $("#exibicao-um-precos").val(
            recebe_descricao_unidade_medida_insumos_detalhes
          );

          $("#informacoes-preco-detalhes").show();
        }, 2000);
      } else {
        alert("Favor verificar os campos");
      }
    },
    error: function (xhr, status, error) {
      exibirMensagemErro("Falha ao inserir insumo: " + error);
    },
  });

  // let recebe_numero_tabela_insumo_valor = recebe_numero_tabela_insumo.value;
  // let recebe_nome_tabela_insumo_valor = recebe_nome_tabela_insumo.value;
  // let recebe_descricao_insumo_valor = recebe_descricao_insumo.value;
  // let recebe_sinonimo_insumo_valor = recebe_sinonimo_insumo.value;
  // let recebe_numero_grupo_insumo_valor = recebe_numero_grupo_insumo.value;
  // let recebe_nome_grupo_insumo_valor = recebe_nome_grupo_insumo.value;
  // let recebe_sigla_um_insumo_valor = recebe_sigla_um_insumo.value;
  // let recebe_descricao_um_insumo_valor = recebe_descricao_um_insumo.value;
  // let recebe_preco_insumo_valor = recebe_preco_insumo.value;
  // let recebe_codigo_insumo_formulario_valor = recebe_codigo_insumo_formulario.value;

  // if(recebe_numero_tabela_insumo_valor === "")
  // {
  //   setErrorFor(recebe_numero_tabela_insumo);
  // }else if(recebe_nome_tabela_insumo_valor === "")
  // {
  //   setErrorFor(recebe_nome_tabela_insumo);
  // }else if(recebe_descricao_insumo_valor === "")
  // {
  //   setErrorFor(recebe_descricao_insumo);
  // }else if(recebe_sinonimo_insumo_valor === "")
  // {
  //   setErrorFor(recebe_sinonimo_insumo);
  // }else if(recebe_numero_grupo_insumo_valor === "")
  // {
  //   setErrorFor(recebe_numero_grupo_insumo);
  // }else if(recebe_nome_grupo_insumo_valor === "")
  // {
  //   setErrorFor(recebe_nome_grupo_insumo);
  // }else if(recebe_sigla_um_insumo_valor === "")
  // {
  //   setErrorFor(recebe_sigla_um_insumo);
  // }else if(recebe_descricao_um_insumo_valor === "")
  // {
  //   setErrorFor(recebe_descricao_um_insumo);
  // }else if(recebe_preco_insumo_valor === "")
  // {
  //   setErrorFor(recebe_preco_insumo);
  // }else if(recebe_codigo_insumo_formulario_valor === "")
  // {
  //   setErrorFor(recebe_codigo_insumo_formulario);
  // }else{

  // }
});

// Função para adicionar a borda vermelha em todos os campos vazios
// function exibirCorErro(idsCampos) {
//   idsCampos.forEach((id) => {
//     $("#" + id).css("border", "2px solid red");
//   });
// }

function exibirMensagensDeObservacao(
  numeroTabela,
  nomeTabela,
  descricaoInsumo,
  sinonimoInsumo,
  numeroGrupoInsumo,
  nomeGrupoInsumo,
  siglaUMInsumo,
  descricaoUMInsumo,
  precoUnitarioInsumo,
  tipodoInsumo,
  codigoInsumoFormulario
) {
  setErrorFor(numeroTabela);
  setErrorFor(nomeTabela);
  setErrorFor(descricaoInsumo);
  setErrorFor(sinonimoInsumo);
  setErrorFor(numeroGrupoInsumo);
  setErrorFor(nomeGrupoInsumo);
  setErrorFor(siglaUMInsumo);
  setErrorFor(descricaoUMInsumo);
  setErrorFor(precoUnitarioInsumo);
  exibirCorErroSelectTipodoInsumo(tipodoInsumo);
  setErrorFor(codigoInsumoFormulario);
}

function exibirMensagensRegistrado(
  numeroTabela,
  nomeTabela,
  descricaoInsumo,
  sinonimoInsumo,
  numeroGrupoInsumo,
  nomeGrupoInsumo,
  siglaUMInsumo,
  descricaoUMInsumo,
  precoUnitarioInsumo,
  tipodoInsumo,
  codigoInsumoFormulario
) {
  setSuccessFor(numeroTabela);
  setSuccessFor(nomeTabela);
  setSuccessFor(descricaoInsumo);
  setSuccessFor(sinonimoInsumo);
  setSuccessFor(numeroGrupoInsumo);
  setSuccessFor(nomeGrupoInsumo);
  setSuccessFor(siglaUMInsumo);
  setSuccessFor(descricaoUMInsumo);
  setSuccessFor(precoUnitarioInsumo);
  exibirCorSucessoSelectTipodoInsumo(tipodoInsumo);
  setSuccessFor(codigoInsumoFormulario);

  // setSuccessForTextArea(descritivoServico);
  // setSuccessForTextArea(memorialEServico);

  // setSuccessFor(codigoServico);
}

function setErrorFor(input) {
  //selecionando a classe do form-group por input e feito mach utilizando a função input.closest
  const formGroup = input.closest(".form-group");
  // const small = formGroup.querySelector("small");
  // small.innerText = message;
  // adicionando classe no html que destacas os campos para a cor vermelha caso os campos não estejam preenchidos
  formGroup.className = "form-group error";
}

function setSuccessFor(input) {
  //selecionando a classe do form-group por input e feito mach utilizando a função input.closest
  const formGroup = input.closest(".form-group");
  // adicionando classe success no html que destacas os campos para a cor verde casso sejam peenchidos.
  formGroup.className = "form-group success";
}

function limparACI() {
  debugger;
  let botao_seleciona_tabela = document.getElementById(
    "exibe-modal-tabela"
  );
  botao_seleciona_tabela.removeAttribute("id");

  let ntabela_insumo = document.getElementById("numero-tb-insumo");
  ntabela_insumo.setAttribute("disabled", true);

  let nometabela_insumo = document.getElementById("descricao-tb-insumo");
  nometabela_insumo.setAttribute("disabled", true);

  let descricao_insumo = document.getElementById("descricao-insumo");
  descricao_insumo.setAttribute("disabled", true);

  let sinonimo_insumo = document.getElementById("sinonimo-insumo");
  sinonimo_insumo.setAttribute("disabled", true);

  let botao_seleciona_grupos_insumo = document.getElementById(
    "exibe-modal-grupos"
  );
  botao_seleciona_grupos_insumo.removeAttribute("id");

  let botao_cadastra_grupos_insumo = document.getElementById(
    "modal-cadastrar-grupos"
  );
  //botao_cadastra_grupos_servicos.removeAttribute("id");
  botao_cadastra_grupos_insumo.parentNode.removeChild(
    botao_cadastra_grupos_insumo
  );

  let nugrupo_insumo = document.getElementById("numero-grupo-insumo");
  nugrupo_insumo.setAttribute("disabled", true);

  let nome_grupo_insumo = document.getElementById("nome-grupo-insumo");
  nome_grupo_insumo.setAttribute("disabled", true);

  let botao_seleciona_um_insumo = document.getElementById(
    "exibe-modal-umedida"
  );
  botao_seleciona_um_insumo.removeAttribute("id");

  let botao_cadastrar_um_insumo = document.getElementById(
    "modal-cadastrar-umedida"
  );
  botao_cadastrar_um_insumo.parentNode.removeChild(
    botao_cadastrar_um_insumo
  );

  let siglaUMI = document.getElementById(
    "sigla-um"
  );
  siglaUMI.setAttribute("disabled", true);

  let descUMI = document.getElementById(
    "descricao-um"
  );
  descUMI.setAttribute("disabled", true);

  let preco_insumo = document.getElementById("preco-insumo");
  preco_insumo.setAttribute("disabled", true);

  let tipo_do_insumo = document.getElementById("tipo-do-insumo");
  tipo_do_insumo.setAttribute("disabled", true);

  let codigo_insumo_formulario = document.getElementById("codigo-insumo-formulario");
  codigo_insumo_formulario.setAttribute("disabled", true);

  let botao_cadastrar_insumo =
    document.getElementById("botao-cadastrar");
  botao_cadastrar_insumo.setAttribute("disabled", true);

  let botao_limpar_insumo = document.getElementById("limpar-formulario-cadastro-insumo");
  botao_limpar_insumo.disabled = true;
}

// Exibe mensagem de erro sem focar em um único campo
function exibirMensagemErro(mensagem) {
  $("#mensagem-erro-ao-inserir-insumo").html(mensagem);
  $("#exibi-mensagem-erro-inserir-insumo").show();
  $("#exibi-mensagem-erro-inserir-insumo").fadeOut(4000);
}

// Exibe mensagem de sucesso
function exibirMensagemSucesso(mensagem) {
  $("#mensagem-insumo-inserido").html(mensagem);
  $("#exibi-mensagem-insumo-quando-inserido").show().fadeOut(4000);
}

// // Bloqueia os campos após cadastro
// function bloquearCampos() {
//   // $("input").attr("disabled", true);
// }

// Converte o preço para decimal
function converterPrecoParaDecimal(valor) {
  let preco = valor.replace("R$", "").replace(/\./g, "").replace(",", ".");
  return parseFloat(preco).toFixed(4);
}

$("#limpar-formulario-cadastro-insumo").click(function (e) {
  e.preventDefault();

  debugger;

  if (url_atual_insumos === "https://www.idailneto.com.br/engenharia/visao/template/cadastros_insumos") {
    $("#numero-tb-insumo").val("");
    $("#descricao-tb-insumo").val("");
    $("#descricao-insumo").val("");
    $("#sinonimo-insumo").val("");
    $("#numero-grupo-insumo").val("");
    $("#nome-grupo-insumo").val("");
    $("#sigla-um").val("");
    $("#descricao-um").val("");
    $("#preco-insumo").val("");
    $("#tipo-do-insumo").val("");
    $("#codigo-insumo-formulario").val("");
  } else {
    $("#numero-tb-edicao-insumo").val("");
    $("#nome-tb-edicao-insumo").val("");
    $("#descricao-insumo-edicao").val("");
    $("#sinonimo-insumo-edicao").val("");
    $("#numero-grupo-insumo-edicao").val("");
    $("#nome-grupo-insumo-edicao").val("");
    $("#sigla-um-insumo-edicao").val("");
    $("#descricao-um-insumo-edicao").val("");
    $("#preco-insumo-edicao").val("");
    $("#tipo-do-insumo").val("");
  }
});

// function atualizarDetalhes(inputs) {
//   setTimeout(function () {
//     $("#exibicao-numero-tabela-detalhes").val(inputs.numberTable.value);
//     $("#exibicao-nome-tabela-detalhes").val(inputs.nameTable.value);
//     $("#exibicao-codigo-formulario-detalhes").val(inputs.codigoInsumo.value);
//     $("#exibicao-nome-insumo-detalhes").val(inputs.descriptionInsumo.value);
//     $("#exibicao-sigla-um-detalhes").val(inputs.siglaUM.value);
//     $("#exibicao-um-detalhes").val(inputs.descriptionUM.value);
//     $("#exibicao-numero-tabela-precos").val(inputs.numberTable.value);
//     $("#exibicao-nome-tabela-precos").val(inputs.nameTable.value);
//     $("#exibicao-codigo-formulario-precos").val(inputs.codigoInsumo.value);
//     $("#exibicao-nome-insumo-precos").val(inputs.descriptionInsumo.value);
//     $("#exibicao-sigla-um-precos").val(inputs.siglaUM.value);
//     $("#exibicao-um-precos").val(inputs.descriptionUM.value);
//     $("#informacoes-preco-detalhes").show();
//   }, 2000);
// }

// $(document).on("click", "#botao-cadastrar", function (e) {
//   e.preventDefault();
//   debugger;

//   checkInputs();
// });

// debugger;

// const numberTable = document.getElementById("numero-tabela-cadastrar-insumo");
// const nameTable = document.getElementById("descricao-tabela-cadastrar-insumo");
// const descriptionInsumo = document.getElementById("descricao-insumo");
// const sinonimoInsumo = document.getElementById("sinonimo-insumo");
// const numberGroup = document.getElementById("numero-grupo-insumo");
// const nameGroup = document.getElementById("nome-grupo-insumo");
// const siglaUM = document.getElementById("sigla-um");
// const descriptionUM = document.getElementById("descricao-um");
// let precoInsumo = document.getElementById("preco-insumo");
// const codigoInsumo = document.getElementById("codigo-insumo-formulario");

// function ajustarParaDecimal15_4(valor) {
//   if (valor >= 1e11) {
//     valor = Math.floor(valor / 1e3) / 1e1; // Reduz o valor para ter no máximo 11 dígitos antes do ponto decimal
//   }

//   // Arredonda para 4 casas decimais
//   return parseFloat(valor.toFixed(4));
// }
// //const botaoCadastrarInsumo = document.querySelector("#botao-cadastrar");

// //e verificado se e diferente de nulo o valor da variavel botaoCadastrarInsumo e sendo sera adicionado o evento click e chamada a funcao checkInputs
// // if (botaoCadastrarInsumo != null) {
// //   botaoCadastrarInsumo.addEventListener("click", (e) => {
// //     e.preventDefault();
// //     debugger;

// //   });
// // }

// // Função que realiza checagem de inputis de todos os campos do formulário de Cadastro de Insumos
// // Função que realiza checagem de inputs de todos os campos do formulário de Cadastro de Insumos
// function checkInputs() {
//   debugger;

//   let recebePrecoInsumoCortado = precoInsumo.value.split("R$");

//   let recebePrecoInsumoNumerico = recebePrecoInsumoCortado[1];

//   let recebePrecoInsumoNumericoFinal = recebePrecoInsumoNumerico.replace(
//     /,/g,
//     "."
//   );

//   //let recebePUSCFinalNumerico = recebePUSC;

//   let precoInsumoString = recebePrecoInsumoNumericoFinal.replace(
//     /\.(?=[^.]*$)/,
//     "TEMP"
//   );

//   // Remover todos os outros pontos
//   precoInsumoString = precoInsumoString.replace(/\./g, "");

//   // Substituir o caractere temporário pelo ponto decimal
//   let precoInsumoDecimal = precoInsumoString.replace("TEMP", ".");

//   // Converter para número decimal
//   precoInsumoDecimal = parseFloat(precoInsumoDecimal);

//   let recebePrecoInsumoDecimalCadastro =
//     ajustarParaDecimal15_4(precoInsumoDecimal);

//   const inputs = {
//     numberTable: numberTable,
//     nameTable: nameTable,
//     descriptionInsumo: descriptionInsumo,
//     sinonimoInsumo: sinonimoInsumo,
//     numberGroup: numberGroup,
//     nameGroup: nameGroup,
//     siglaUM: siglaUM,
//     descriptionUM: descriptionUM,
//     precoInsumo: precoInsumo,
//     codigoInsumo: codigoInsumo,
//   };

//   let hasError = false;
//   for (const key in inputs) {
//     const input = inputs[key];
//     if (input.value.trim() === "") {
//       setErrorFor(input, `${getFieldName(key)} não pode estar em branco`);
//       hasError = true;
//     } else {
//       setSuccessFor(input);
//     }
//   }

//   if (hasError) {
//     return;
//   }

//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/InsumosAPI.php",
//     type: "post",
//     dataType: "json",
//     data: {
//       valor_NTInsumos: inputs.numberTable.value,
//       valor_DTabela: inputs.nameTable.value,
//       valor_CodigoInsumoFormulario: inputs.codigoInsumo.value,
//       valor_DescInsumo: inputs.descriptionInsumo.value,
//       valor_SinonimoInsumo: inputs.sinonimoInsumo.value,
//       valor_NumeroGInsumo: inputs.numberGroup.value,
//       valor_NomeGInsumo: inputs.nameGroup.value,
//       valor_SiglaUM: inputs.siglaUM.value,
//       valor_DescUMInsumo: inputs.descriptionUM.value,
//       valor_preco_insumo: recebePrecoInsumoDecimalCadastro,
//       processo_insumos: "inserir_insumos",
//     },
//     success: function (retorno) {
//       debugger;
//       console.log(retorno);
//       if (retorno === "Código de insumo já cadastrado") {
//         exibirMensagemErro(retorno, inputs.codigoInsumo);
//         exibirMensagensDeObservacao(inputs);
//       } else if (retorno) {
//         recebe_codigo_insumo_registrado = retorno;
//         exibirMensagemSucesso("Insumo inserido com sucesso");
//         bloquearCampos(inputs);
//         exibirMensagensRegistrado(inputs);
//         atualizarDetalhes(inputs);
//       } else {
//         alert("Favor verificar os campos");
//       }
//     },
//     error: function (xhr, status, error) {
//       exibirMensagemErro("Falha ao inserir insumo:" + error);
//     },
//   });
// }

// function exibirMensagensDeObservacao(inputs) {
//   for (const key in inputs) {
//     setErrorFor(inputs[key], `${getFieldName(key)} não pode estar em branco`);
//   }
// }

// function exibirMensagensRegistrado(inputs) {
//   for (const key in inputs) {
//     setSuccessFor(inputs[key]);
//   }
// }

// function setErrorFor(input, message) {
//   const formGroup = input.closest(".form-group");
//   const small = formGroup.querySelector("small");
//   small.innerText = message;
//   formGroup.className = "form-group error";
// }

// function setSuccessFor(input) {
//   const formGroup = input.closest(".form-group");
//   formGroup.className = "form-group success";
// }

// function exibirMensagemErro(mensagem, focusElement) {
//   $("#mensagem-erro-ao-inserir-insumo").html(mensagem);
//   $("#exibi-mensagem-erro-inserir-insumo").show().fadeOut(4000);
//   focusElement.focus();
// }

// function exibirMensagemSucesso(mensagem) {
//   $("#mensagem-insumo-inserido").html(mensagem);
//   $("#exibi-mensagem-insumo-quando-inserido").show().fadeOut(4000);
// }

// function atualizarDetalhes(inputs) {
//   setTimeout(function () {
//     $("#exibicao-numero-tabela-detalhes").val(inputs.numberTable.value);
//     $("#exibicao-nome-tabela-detalhes").val(inputs.nameTable.value);
//     $("#exibicao-codigo-formulario-detalhes").val(inputs.codigoInsumo.value);
//     $("#exibicao-nome-insumo-detalhes").val(inputs.descriptionInsumo.value);
//     $("#exibicao-sigla-um-detalhes").val(inputs.siglaUM.value);
//     $("#exibicao-um-detalhes").val(inputs.descriptionUM.value);
//     $("#exibicao-numero-tabela-precos").val(inputs.numberTable.value);
//     $("#exibicao-nome-tabela-precos").val(inputs.nameTable.value);
//     $("#exibicao-codigo-formulario-precos").val(inputs.codigoInsumo.value);
//     $("#exibicao-nome-insumo-precos").val(inputs.descriptionInsumo.value);
//     $("#exibicao-sigla-um-precos").val(inputs.siglaUM.value);
//     $("#exibicao-um-precos").val(inputs.descriptionUM.value);
//     $("#informacoes-preco-detalhes").show();
//   }, 2000);
// }

// function getFieldName(fieldId) {
//   const fieldNames = {
//     numberTable: "Número da Tabela",
//     nameTable: "Nome da Tabela",
//     descriptionInsumo: "Descrição do Insumo",
//     sinonimoInsumo: "Sinônimo do Insumo",
//     numberGroup: "Número do Grupo",
//     nameGroup: "Nome do Grupo",
//     siglaUM: "Sigla da Unidade de Medida",
//     descriptionUM: "Descrição da Unidade de Medida",
//     codigoInsumo: "Código do Insumo",
//   };

//   return fieldNames[fieldId] || fieldId;
// }

// function bloquearCampos(inputs) {
//   for (const key in inputs) {
//     const input = inputs[key];
//     input.setAttribute("disabled", true);
//   }
// }

//document.getElementById("botao-limpar-formulario").addEventListener("click", clearForm);

// function clearForm() {
//   const ids = [
//     "numero-tabela-cadastrar-insumo",
//     "descricao-tabela-cadastrar-insumo",
//     "descricao-insumo",
//     "sinonimo-insumo",
//     "numero-grupo-insumo",
//     "nome-grupo-insumo",
//     "sigla-um",
//     "descricao-um",
//     "codigo-insumo-formulario",
//   ];

//   ids.forEach((id) => {
//     const element = document.getElementById(id);
//     if (element) {
//       element.value = "";
//     }
//   });
// }

// $("#campo-ordenacao").change(function (e) {
//   e.preventDefault();
//   let recebe_campo_ordenacao = $("#campo-ordenacao").val();
//   if (recebe_campo_ordenacao == "data")
//     $("#filtro-data-cadastro-insumo").show();
//   else $("#filtro-data-cadastro-insumo").hide();
// });

//FUNÇÃO EXCLUIR INSUMOS
function excluirInsumo(codigoInsumo, event) {
  event.preventDefault();
  debugger;

  // Exibe o modal de confirmação
  $("#codigo-insumo-exclusao").val(codigoInsumo);
  $("#fill-danger-modal").modal("show");

  //Manipula a exclusão após a confirmação do usuário
  $("#exclusao-insumo").on("click", function () {
    $("#fill-danger-modal").modal("hide"); // Fecha o modal

    // Realize a requisição Ajax para excluir o item
    $.ajax({
      url: "../../API/InsumosAPI.php",
      type: "DELETE",
      dataType: "json",
      data: { codigoInsumoExcluir: codigoInsumo },
      success: function (retorno) {
        debugger;
        if (retorno === "insumo em composicao") {
          // Remove o elemento HTML que representa o registro excluído
          //$(`tr[data-codigo-insumo='${codigoInsumo}']`).remove();

          $("#mensagem-falha-excluir-insumos").html("Insumo não excluído faz parte de composição");
          $("#falha-excluir-insumo").show();
          $("#falha-excluir-insumo").fadeOut(4000);
        } else if (retorno) {
          $("#mensagem-insumo-excluido").html("Insumo excluído com sucesso");
          $("#insumo-excluido").show();
          $("#insumo-excluido").fadeOut(4000);
        } else {
          $("mensagem-falha-excluir-insumos").html("Falha ao excluir insumo:" + retorno);
          $("#falha-excluir-insumo").show();
          $("#falha-excluir-insumo").fadeOut(4000);
        }
      },
      error: function (error) {
        $("#mensagem-falha-excluir-insumos").html("Falha ao excluir insumo:" + error);

        $("#falha-excluir-insumo").show();
        $("#falha-excluir-insumo").fadeOut(8000);
      },
    });
  });
}

function visualizaInformacoesInsumo(recebe_codigo_insumo, e) {
  e.preventDefault();
  debugger;

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_insumos: "visualiza_informacoes_insumo",
      valor_codigo_insumo: recebe_codigo_insumo,
    },
    success: function (retorno_insumo) {
      debugger;
      if (retorno_insumo != "") {
        $;
        $("#numero-tabela-insumos-visualizar").val(
          retorno_insumo.codigo_tabela_insumos
        );
        $("#nome-tabela-insumos-visualizar").val(
          retorno_insumo.nome_tabela_insumos
        );
        $("#descricao-insumo-visualizar").val(retorno_insumo.descricao_insumo);
        $("#sinonimo-insumo-visualizar").val(retorno_insumo.sinonimo_insumo);
        $("#numero-grupo-insumo-visualizar").val(retorno_insumo.grupo_insumo);
        $("#nome-grupo-insumo-visualizar").val(retorno_insumo.tipo_insumo);
        $("#sigla-um-visualizar").val(
          retorno_insumo.sigla_unidade_medida_insumo
        );
        $("#descricao-um-visualizar").val(
          retorno_insumo.descricao_unidade_medida
        );
        $("#codigo-insumo-formulario").val(
          retorno_insumo.codigo_insumos_formulario
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo").html("Falha ao buscar informações do insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-insumo").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo").fadeOut(4000);
    },
  });
}

function visualizaInformacoesPrecos(recebe_codigo_precos, e) {
  e.preventDefault();
  debugger;

  $.ajax({
    url: "../../API/PrecosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_precos: "visualiza_informacoes_detalhes_precos",
      valor_codigo_precos: recebe_codigo_precos,
    },
    success: function (retorno_detahes_precos) {
      debugger;
      let recebe_tabela_detalhes_precos = document.querySelector(
        "#registro-precos-detalhes"
      );
      console.log(retorno_detahes_precos);

      if (retorno_detahes_precos != "") {
        // Crie uma variável para manter o conteúdo da tabela como uma string
        let tabelaHTML = "";

        for (var indice = 0; indice < retorno_detahes_precos.length; indice++) {
          var data_recebida =
            retorno_detahes_precos[indice].data_preco.split("-");
          var valor_recebido = retorno_detahes_precos[indice].preco_unitario;
          var valor_formatado = Intl.NumberFormat("pt-br", {
            style: "currency",
            currency: "BRL",
          }).format(valor_recebido);

          console.log(tabelaHTML);
          console.log(retorno_detahes_precos);

          // Construa a string da tabela
          tabelaHTML +=
            "<tr>" +
            "<td>" +
            retorno_detahes_precos[indice].codigo_auxiliar +
            "</td>" +
            "<td>" +
            retorno_detahes_precos[indice].descricao_detalhe +
            "</td>" +
            "<td>" +
            retorno_detahes_precos[indice].memorial_descritivo +
            "</td>" +
            "<td>" +
            valor_formatado +
            "</td>" +
            "<td>" +
            data_recebida[2] +
            "/" +
            data_recebida[1] +
            "/" +
            data_recebida[0] +
            "</td>" +
            "</tr>";
        }

        // Atribua a string da tabela ao elemento DOM
        recebe_tabela_detalhes_precos.innerHTML = tabelaHTML;
      } else {
        // Trate o caso em que não há dados
        recebe_tabela_detalhes_precos.innerHTML =
          "<tr><td>Nenhum registro localizado</td></tr>";
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-detalhes-insumo").html("Falha ao buscar informações dos detalhes do insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo").show();
      $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo").fadeOut(4000);
    },
  });
}

$(document).on("click","#importar-insumos-sinapi",function(e){
  e.preventDefault();
  debugger;

  let file = $("#arquivo-insumo-sinapi")[0].files[0];

    if (!file) {
        alert("Selecione um arquivo Excel!");
        return;
    }

    let formData = new FormData();
    formData.append("arquivo", file);
    formData.append("acao","importar_insumo");

    $.ajax({
        type: "POST",
        url: "../../API/ImportacaoSINAPIAPI.php", // ajuste se estiver em pasta API
        dataType: "json", // o seu PHP retorna texto, não JSON
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        enctype: "multipart/form-data",

        success: function (resposta) {
          debugger;
          console.log(resposta);
            //$("#status").html(resposta);
        },
        error: function (xhr, status, error) {
            $("#status").html(
                "<span style='color:red;'>Erro ao importar: " + error + "</span>"
            );
        }
    });
});

$(document).on("click","#importar-servicos-sinapi",function(e){
  e.preventDefault();
  debugger;

  let file = $("#arquivo-servico-sinapi")[0].files[0];

    if (!file) {
        alert("Selecione um arquivo Excel!");
        return;
    }

    let formData = new FormData();
    formData.append("arquivo", file);
    formData.append("acao","importar_servico");

    $.ajax({
        type: "POST",
        url: "../../API/ImportacaoSINAPIAPI.php", // ajuste se estiver em pasta API
        dataType: "json", // o seu PHP retorna texto, não JSON
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        enctype: "multipart/form-data",

        success: function (resposta) {
          debugger;
          console.log(resposta);
            //$("#status").html(resposta);
        },
        error: function (xhr, status, error) {
            $("#status").html(
                "<span style='color:red;'>Erro ao importar: " + error + "</span>"
            );
        }
    });
});