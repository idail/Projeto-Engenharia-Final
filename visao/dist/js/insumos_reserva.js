
$(document).ready(function (e) {
  debugger;
  let url_atual_insumos_reserva;

  url_atual_insumos_reserva = window.location.href;
  console.log("alterado");

  //let recebe_codigo_insumos_alteracao;

  // let recebe_parametro_codigo_insumo_alteracao = new URLSearchParams(url_atual_insumos_reserva.split("&")[1]);

  let recebe_codigo_insumos_alteracao = new URLSearchParams(window.location.search)
    .get("codigo_insumo_alteracao");

  if (url_atual_insumos_reserva === "https://idailneto.com.br/engenharia/visao/template/insumos_orcamento") {
    $("#mensagem-falha-busca-tabelas-insumo-reserva").hide();
    $("#exibi-oculta-mensagem-tabela-inserida-reserva").hide();
    $("#exibi-oculta-mensagem-tabelas-reserva").hide();
    $("#exibi-mensagem-falha-registrar-tabela-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").hide();
    $("#mensagem-grupo-p-inserido-reserva").hide();
    $("#mensagem-grupo-s-inserido-reserva").hide();
    $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").hide();
    $("#exibi-mensagem-erro-inserir-grupo-insumos-s-reserva").hide();
    $("#exibi-mensagem-erro-buscar-grupo-insumos-p-reserva").hide();
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").hide();
    $("#exibi-oculta-mensagens-grupo-insumos-s-reserva").hide();
    $("#mensagem-umi-insumo-inserido-reserva").hide();
    $("#mensagem-falha-inserir-umi-reserva").hide();

    $("#preco-insumo-reserva").maskMoney({
      prefix: "R$ ",
      thousands: ".",
      decimal: ",",
      precision: 4,
    });
  } else if (url_atual_insumos_reserva === "https://idailneto.com.br/engenharia/visao/template/consulta_insumos_orcamento") {
    $("#mensagem-falha-busca-tabelas-insumo-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-insumo-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo-reserva").hide();
  } else if (url_atual_insumos_reserva.startsWith("https://idailneto.com.br/engenharia/visao/template/insumos_orcamento") &&
  recebe_codigo_insumos_alteracao !== null) {
    debugger;
    $("#mensagem-falha-busca-tabelas-insumo-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").hide();
    $("#informacoes-preco-detalhes").show();

    if (recebe_codigo_insumos_alteracao != "") {
      $.ajax({
        url: "../../API/InsumosReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_insumos_reserva: "buscar_insumo_alteracao_reserva",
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
            $(elemento_botao_insumo).attr("id", "botao-alterar-insumo-reserva");
            $("#botao-alterar-insumo-reserva").html("Editar");

            let elemento_botao_selecionar_tabela_insumo = $("[name='selecao_tabela_insumo']");
            $(elemento_botao_selecionar_tabela_insumo).attr("id", "selecione-tabela-edicao-reserva")

            var elemento_abrir_modal_tabela = $("[name='exibe_modal_tabela']");
            $(elemento_abrir_modal_tabela).attr(
              "id",
              "abrir_modal_tabela_edicao_reserva"
            );

            var elemento_cancelar_edicao = $(
              "[name='botao-limpar-formulario']"
            );
            $(elemento_cancelar_edicao).attr("id", "botao-cancelar-edicao");
            $("#botao-cancelar-edicao-reserva").html("Cancelar");

            var elemento_abrir_modal_grupoinsumo = $(
              "[name='exibe_modal_grupoinsumo']"
            );
            $(elemento_abrir_modal_grupoinsumo).attr(
              "id",
              "abrir_modal_grupoinsumo_edicao_reserva"
            );

            var elemento_abrir_modal_unidademedida = $(
              "[name='exibe_modal_unidademedida']"
            );
            $(elemento_abrir_modal_unidademedida).attr(
              "id",
              "abrir_modal_unidademedida_edicao_reserva"
            );

            var elemento_abrir_modal_cadastra_tabela = $(
              "[name='modal-cadastrar-tabela']"
            );
            $(elemento_abrir_modal_cadastra_tabela).attr(
              "id",
              "abrir-modal-cadastrar-tabela-edicao_reserva"
            );

            var elemento_abrir_modal_cadastrar_grupo_principais = $(
              "[name='modal_cadastrar_grupos']"
            );
            $(elemento_abrir_modal_cadastrar_grupo_principais).attr(
              "id",
              "abrir-modal-cadastrar-grupos-principais-edicao_reserva"
            );

            var elemento_abrir_modal_cadastrar_unidade_medida = $(
              "[name='modal_cadastrar_umedida']"
            );
            $(elemento_abrir_modal_cadastrar_unidade_medida).attr(
              "id",
              "abrir-modal-cadastrar-umedida-edicao_reserva"
            );

            let elemento_input_numero_tabela = $("[name='numero_tb']");
            $(elemento_input_numero_tabela).attr("id", "numero-tb-edicao-insumo-reserva");

            let elemento_input_nome_tabela = $("[name='nome_tabela']");
            $(elemento_input_nome_tabela).attr("id", "nome-tb-edicao-insumo-reserva");

            let elemento_input_descricao_insumo = $(
              "[name='descricao_insumo']"
            );
            $(elemento_input_descricao_insumo).attr(
              "id",
              "descricao-insumo-edicao-reserva"
            );

            let elemento_input_sinonimo_insumo = $("[name='sinonimo_insumo']");
            $(elemento_input_sinonimo_insumo).attr(
              "id",
              "sinonimo-insumo-edicao-reserva"
            );

            let recebe_elemento_selecionar_grupo_insumo = $("[name='seleciona_grupo_insumo']");
            $(recebe_elemento_selecionar_grupo_insumo).attr("id", "selecao-grupo-edicao-reserva");

            let elemento_input_grupo_insumo = $("[name='numero_grupo_insumo']");
            $(elemento_input_grupo_insumo).attr(
              "id",
              "numero-grupo-insumo-edicao-reserva"
            );

            let elemento_input_nome_grupo_insumo = $(
              "[name='nome_grupo_insumo']"
            );
            $(elemento_input_nome_grupo_insumo).attr(
              "id",
              "nome-grupo-insumo-edicao-reserva"
            );

            let recebe_elemento_selecionar_unidade_medida_insumo = $("[name='selecao_um_insumo']");
            $(recebe_elemento_selecionar_unidade_medida_insumo).attr("id", "selecao-um-edicao-reserva");

            let elemento_input_unidade_medida = $("[name='sigla_um']");
            $(elemento_input_unidade_medida).attr("id", "sigla-um-insumo-edicao-reserva");

            let elemento_input_descricao_unidade_medida = $(
              "[name='descricao_um']"
            );
            $(elemento_input_descricao_unidade_medida).attr(
              "id",
              "descricao-um-insumo-edicao-reserva"
            );

            let elemento_input_codigo_insumo_formulario = $(
              "[name='codigo_insumo_formulario']"
            );

            let elemento_input_preco_insumo = $("[name='preco_insumo']");
            $(elemento_input_preco_insumo).attr("id", "preco-insumo-edicao-reserva");

            let elemento_input_tipo_do_insumo = $("[name='tipo_do_insumo']");
            $(elemento_input_tipo_do_insumo).attr("id", "tipo-do-insumo-edicao-reserva");

            $(elemento_input_codigo_insumo_formulario).attr(
              "id",
              "codigo-insumo-formulario-edicao-reserva"
            );

            $("#codigo-insumo-formulario-edicao-reserva").attr("disabled", true);

            $("#numero-tb-edicao-insumo-reserva").val(retorno_insumos.codigo_tabela_insumo_reserva);
            $("#nome-tb-edicao-insumo-reserva").val(retorno_insumos.nome_tabela_insumo_reserva);
            $("#descricao-insumo-edicao-reserva").val(retorno_insumos.descricao_insumo_reserva);
            $("#sinonimo-insumo-edicao-reserva").val(retorno_insumos.sinonimo_insumo_reserva);
            $("#numero-grupo-insumo-edicao-reserva").val(retorno_insumos.grupo_insumo_reserva);
            $("#nome-grupo-insumo-edicao-reserva").val(retorno_insumos.tipo_insumo_reserva);
            $("#sigla-um-insumo-edicao-reserva").val(
              retorno_insumos.sigla_unidade_medida_insumo_reserva
            );
            $("#descricao-um-insumo-edicao-reserva").val(
              retorno_insumos.descricao_unidade_medida_insumo_reserva
            );

            function formatarParaReal4Casas(valor) {
              return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL',
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
              }).format(valor);
            }

            let precoRaw = parseFloat(retorno_insumos.preco_insumo_reserva) || 0;
            let valorFormatado = formatarParaReal4Casas(precoRaw);


            $("#preco-insumo-edicao-reserva")
              .val(valorFormatado);

            $("#tipo-do-insumo-edicao-reserva").val(retorno_insumos.tipo_insumo_reserva);

            $(document).ready(function () {
              $(document).on('focus', '#preco-insumo-edicao-reserva', function () {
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

            $("#codigo-insumo-alteracao").val(retorno_insumos.codigo_insumo_reserva);

            $("#codigo-insumo-formulario-edicao-reserva").val(
              retorno_insumos.codigo_insumo_reserva_formulario
            );

            $("#exibicao-numero-tabela-detalhes").val(
              retorno_insumos.codigo_tabela_insumo_reserva
            );
            $("#exibicao-nome-tabela-detalhes").val(
              retorno_insumos.nome_tabela_insumo_reserva
            );
            $("#exibicao-codigo-formulario-detalhes").val(
              retorno_insumos.codigo_insumo_reserva_formulario
            );
            $("#exibicao-nome-insumo-detalhes").val(
              retorno_insumos.descricao_insumo_reserva
            );
            $("#exibicao-sigla-um-detalhes").val(
              retorno_insumos.sigla_unidade_medida_insumo_reserva
            );
            $("#exibicao-um-detalhes").val(
              retorno_insumos.descricao_unidade_medida_reserva
            );

            $("#exibicao-numero-tabela-precos").val(
              retorno_insumos.codigo_tabela_insumo_reserva
            );
            $("#exibicao-nome-tabela-precos-reserva").val(
              retorno_insumos.nome_tabela_insumo_reserva
            );
            $("#exibicao-codigo-formulario-precos-reserva").val(
              retorno_insumos.codigo_insumo_reserva_formulario
            );
            $("#exibicao-nome-insumo-precos-reserva").val(
              retorno_insumos.descricao_insumo_reserva
            );
            $("#exibicao-sigla-um-precos-reserva").val(
              retorno_insumos.sigla_unidade_medida_insumo_reserva
            );
            $("#exibicao-um-precos-reserva").val(
              retorno_insumos.descricao_unidade_medida_insumo_reserva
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
  }
});

$(document).on("click", "#exibe-modal-tabela-reserva", function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-tabela-reserva").prop("disabled", true);
  $("#filtro-tabela-reserva").val("");

  $.ajax({
    url: "../../API/TabelasReservaAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
    //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      filtro_tabela_reserva: "todos",
      valor_filtro_tabela_reserva: "todos",
      processo_tabelas_reserva: "buscar_tabelas_reserva",
    },
    success: function (retorno) {
      debugger;
      console.log("Retorno:" + retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas-reserva").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-reserva");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_insumo_reserva' id='valor-tabela_insumo' value='" +
            retorno[indice].numero_tabela_reserva +
            "-" +
            retorno[indice].nome_tabela_reserva +
            "'><td>" +
            retorno[indice].numero_tabela_reserva +
            "</td><td>" +
            retorno[indice].nome_tabela_reserva +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-tabelas-reserva").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-reserva").append(
          "<td colspan='3' style='text-align:center;'>Nenhum registro encontrado</td>"
        );
      }
      //com o seletor e informado para exibir a modal tabelas
      $("#modal-exibi-tabela-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-insumo-reserva").html("Falha ao buscar tabelas:" + error);
      $("#mensagem-falha-busca-tabelas-insumo-reserva").show();
      $("#mensagem-falha-busca-tabelas-insumo-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#abrir_modal_tabela_edicao_reserva", function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-tabela-reserva").prop("disabled", true);
  $("#filtro-tabela-reserva").val("");

  $.ajax({
    url: "../../API/TabelasReservaAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
    //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      filtro_tabela_reserva: "todos",
      valor_filtro_tabela_reserva: "todos",
      processo_tabelas_reserva: "buscar_tabelas_reserva",
    },
    success: function (retorno) {
      debugger;
      console.log("Retorno:" + retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas-reserva").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-reserva");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_insumo_reserva' id='valor-tabela_insumo' value='" +
            retorno[indice].numero_tabela_reserva +
            "-" +
            retorno[indice].nome_tabela_reserva +
            "'><td>" +
            retorno[indice].numero_tabela_reserva +
            "</td><td>" +
            retorno[indice].nome_tabela_reserva +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-tabelas-reserva").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-reserva").append(
          "<td colspan='3' style='text-align:center;'>Nenhum registro encontrado</td>"
        );
      }
      //com o seletor e informado para exibir a modal tabelas
      $("#modal-exibi-tabela-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-insumo-reserva").html("Falha ao buscar tabelas:" + error);
      $("#mensagem-falha-busca-tabelas-insumo-reserva").show();
      $("#mensagem-falha-busca-tabelas-insumo-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#selecione-tabela-edicao-reserva", function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_tabela_insumo_reserva"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#numero-tb-edicao-insumo-reserva").val(valor);
      } else {
        $("#nome-tb-edicao-insumo-reserva").val(valor);
      }
    });

    $("#modal-exibi-tabela-reserva").modal("toggle");
  });
});

$("#filtro-selecionado-tabela-reserva").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_busca_tabelas_insumos = $(this).val();

  if (recebe_filtro_selecionado_busca_tabelas_insumos === "Todos") {
    $("#filtro-tabela-reserva").prop("disabled", true);
    $("#filtro-tabela-reserva").val("");
  } else if (recebe_filtro_selecionado_busca_tabelas_insumos === "Numero") {
    $("#filtro-tabela-reserva").prop("disabled", false);
    $("#filtro-tabela-reserva").val("");
  } else {
    $("#filtro-tabela-reserva").prop("disabled", false);
    $("#filtro-tabela-reserva").val("");
  }
});

$("#filtrar-tabelas-insumos-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  //recupera o valor digitado no campo filtro_selecionado_um pelo seletor id
  let valor_FiltroTabela = $("#filtro-selecionado-tabela-reserva").val();
  //recupera o valor digitado no campo filtro_um pelo seletor id
  let valor_BuscaTabela = $("#filtro-tabela-reserva").val();

  //e criada a variavel filtro_selecionado que ira receber o filtro desejado
  let valor_FiltroTB;
  //e verificado se o valor selecionado e sigla e caso for sera atribuido a variavel criada esse valor
  if (valor_FiltroTabela == "Numero") valor_FiltroTB = "numero";
  //e verificado se o valor selecionado e descricao e caso for sera atribuido a variavel criada esse valor
  else if (valor_FiltroTabela == "Nome") valor_FiltroTB = "nome";
  //caso nao seja nenhuma das informações acima sera atribuido a variavel criada esse valor
  else valor_FiltroTB = "todos";

  $.ajax({
    url: "../../API//TabelasReservaAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos envia_filtrar_tabelas e envia_busca_tabelas , o parametro envia_filtrar_tabelas ira receber o filtro que desejam filtrar , o parametro envia_busca_tabelas ira receber oque a pessoa digitou para pesquisar,
    //o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      filtro_tabela_reserva: valor_FiltroTB,
      valor_filtro_tabela_reserva: valor_BuscaTabela,
      processo_tabelas_reserva: "buscar_tabelas_reserva",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas-reserva").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-reserva");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_insumo_reserva' id='valor-Tabela' value='" +
            retorno[indice].numero_tabela_reserva +
            "-" +
            retorno[indice].nome_tabela_reserva +
            "'><td>" +
            retorno[indice].numero_tabela_reserva +
            "</td><td>" +
            retorno[indice].nome_tabela_reserva +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-tabelas-reserva").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-reserva").append(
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

function selecionarCheckboxTabelaReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_tabela_insumo_reserva']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_tabela_insumo_reserva']", function () {
  selecionarCheckboxTabelaReserva(this);
});

$(document).on("click", "#selecao-tabela-reserva", function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_tabela_insumo_reserva"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#numero-tb-insumo-reserva").val(valor);
      } else {
        $("#descricao-tb-insumo-reserva").val(valor);
      }
    });

    $("#modal-exibi-tabela-reserva").modal("toggle");
  });
});

$("#modal-cadastrar-tabela-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  $("#numero-tabela-insumo").val("");
  $("#descricao-tabela-insumo").val("");

  $("#modal-add-tabela-reserva").modal("show");
});

$("#inserir-tabela-reserva").click(function (e) {
  e.preventDefault();
  debugger;

  let valor_NumeroTabela;
  let valor_NomeTabela;
  //e usado o seletor do jquery e pego o valor digitado pelos usuario nos campos e após as variaveis recebem os valores
  valor_NumeroTabela = $("#numero-tabela-insumo-reserva").val();
  valor_NomeTabela = $("#descricao-tabela-insumo-reserva").val();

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
      url: "../../API//TabelasReservaAPI.php",
      type: "POST",
      dataType: "json",
      data: {
        valor_numero_tabela_reserva: valor_NumeroTabela,
        valor_nome_tabela_reserva: valor_NomeTabela,
        processo_tabelas_reserva: "inserir_tabelas_reserva",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);

        if (resultado == "Número da tabela e tabela já cadastrados") {
          $("#corpo-mensagem-falha-registrar-tabela-reserva").html(resultado);
          $("#exibi-mensagem-falha-registrar-tabela-reserva").show();
          $("#exibi-mensagem-falha-registrar-tabela-reserva").fadeOut(4000);
        } else {
          if (resultado !== "") {
            $("#mensagem-tabela-inserida-reserva").html(
              "Tabela inserida com sucesso"
            );
            $("#exibi-oculta-mensagem-tabela-inserida-reserva").show();
            $("#exibi-oculta-mensagem-tabela-inserida-reserva").fadeOut(5000);

            $("#numero-tabela-insumo").val("");
            $("#descricao-tabela-insumo").val("");
          } else {
            $("#corpo-mensagem-falha-registrar-tabela-reserva").html(
              "Falha ao registrar tabela"
            );
            $("#exibi-mensagem-falha-registrar-tabela-reserva").show();
            $("#exibi-mensagem-falha-registrar-tabela-reserva").fadeOut(4000);
          }
        }
      },
      error(xhr, status, error) {
        $("#corpo-mensagem-falha-registrar-tabela-reserva").html(
          "Falha ao registrar tabela:" + error
        );
        $("#exibi-mensagem-falha-registrar-tabela-reserva").show();
        $("#exibi-mensagem-falha-registrar-tabela-reserva").fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#exibe-modal-grupos-reserva", function (e) {
  e.preventDefault();

  debugger;
  //ao clicar no icone para chamar a modal grupos insumos e chamada a modal
  $("#filtro-grupos-reserva").val("");
  $("#filtro-grupos-reserva").prop("disabled", true);
  $.ajax({
    url: "../../API/GruposInsumosReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroGPI: "todos",
      valor_BuscaGPI: "todos",
      processo_grupo_insumos_principais_reserva: "buscar_grupos_insumos_principais_secundarios",
    },
    success: function (retorno) {
      debugger;
      console.log("Registros:" + retorno);

      if (retorno.length > 0) {
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-grupos-insumos-reserva").html("");
        //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
        let recebe_tabela_grupos = document.querySelector(
          "#exibi-grupos-insumos-reserva"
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
              "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
        $("#exibi-grupos-insumos-reserva").append(recebe_tabela_grupos);
      } else {
        $("#exibi-grupos-insumos-reserva").html(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }

      //com o seletor e efetuado a chamada da modal de grupos
      $("#modal-grupos-insumos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-insumos-reserva").html("Falha ao buscar grupos de insumos:" + error);
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").show();
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-grupos-reserva").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_grupos_insumos = $(this).val();

  if (recebe_filtro_selecionado_grupos_insumos === "todos") {
    $("#filtro-grupos-reserva").val("");
    $("#filtro-grupos-reserva").prop("disabled", true);
  } else if (recebe_filtro_selecionado_grupos_insumos === "numero_gp") {
    $("#filtro-grupos-reserva").val("");
    $("#filtro-grupos-reserva").prop("disabled", false);
  } else if (recebe_filtro_selecionado_grupos_insumos === "numero_gs") {
    $("#filtro-grupos-reserva").val("");
    $("#filtro-grupos-reserva").prop("disabled", false);
  } else if (recebe_filtro_selecionado_grupos_insumos === "nome_gp") {
    $("#filtro-grupos-reserva").val("");
    $("#filtro-grupos-reserva").prop("disabled", false);
  } else {
    $("#filtro-grupos-reserva").val("");
    $("#filtro-grupos-reserva").prop("disabled", false);
  }
});

$("#filtrar-grupos-insumos-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  //e declarada a variavelvalor_BuscaGPI que recebe o valor digitado no campo de texto para efetuar a busca, e declarada a valor_FiltroGPI que recebe o filtro selecionado
  let valor_BuscaGPI = $("#filtro-grupos-reserva").val();
  let valor_FiltroGPI = $("#filtro-selecionado-grupos-reserva").val();

  $.ajax({
    url: "../../API/GruposInsumosReservaAPI.php",
    type: "GET",
    dataType: "json",
    //e informado tres variaveis recebendo os valores informados pelo usuario na modal de busca grupos
    data: {
      valor_FiltroGPI: valor_FiltroGPI,
      valor_BuscaGPI: valor_BuscaGPI,
      processo_grupo_insumos_principais_reserva: "buscar_grupos_insumos_principais_secundarios",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      if (retorno.length > 0 && retorno != null) {
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-grupos-insumos-reserva").html("");
        //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
        let recebe_tabela_grupos = document.querySelector(
          "#exibi-grupos-insumos-reserva"
        );

        let coluna_grupo_principal = "";
        let coluna_grupo_secundario = "";
        //e declarada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e declarada a variavel coluna_grupo_principal que ira receber a montagem html de linhas e colunas para registros principais
          coluna_grupo_principal =
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
        $("#exibi-grupos-insumos-reserva").append(recebe_tabela_grupos);
      } else {
        $("#exibi-grupos-insumos-reserva").html("");
        $("#exibi-grupos-insumos-reserva").append(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-insumos-reserva").html(
        "Falha na busca por grupos de insumos:" + error
      );
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").show();
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").fadeOut(4000);
    },
  });
});

function verificaCheckBoxGruposReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_grupo_insumo_reserva']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_grupo_insumo_reserva']", function () {
  verificaCheckBoxGruposReserva(this);
});

let separador_grupo_insumos_reserva = "";

$(document).on("click", "#seleciona-grupo-reserva", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_grupo_insumo_reserva"]:checked').each(function () {
    debugger;
    separador_grupo_insumos_reserva = this.value.split("-");
    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_grupo_insumos_reserva).each(function (indice, valor) {
      debugger;
      let numero_grupo = "";
      let nome_grupo = "";
      if (indice === 0) {
        numero_grupo = valor;
        $("#numero-grupo-insumo-reserva").val(numero_grupo);
      } else if (indice === 1) {
        nome_grupo = valor;
        $("#nome-grupo-insumo-reserva").val(nome_grupo);
      }
    });
    $("#modal-grupos-insumos-reserva").modal("toggle");
  });
});

$("#modal-cadastrar-grupos-reserva").click(function (e) {
  debugger;
  //a div da aba de grupos secundarios e ocultada
  $("#tab-gs-reserva").hide();
  $.ajax({
    url: "../../API/GruposInsumosReservaAPI.php",
    type: "GET",
    dataType: "json",
    //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
    data: { processo_grupo_insumos_principais_reserva: "buscar_todos_grupos_insumos_principais_reserva" },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
      if (retorno != null && retorno != 0 && retorno.length > 0) {
        console.log(retorno);
        //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
        var selectlist = $("#lista-gp-reserva");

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
            retorno[valor].codigo_grupo_principal_insumos_reserva +
            '">' +
            retorno[valor].nome_grupo_principal_insumos_reserva +
            "</option>";
          //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
        });

        selectlist.append(options);
        //e exibida a aba de grupos secundarios
        $("#tab-gs-reserva").show();
      }
      //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
      else {
        //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
        var selectlist = $("#lista-gp-reserva");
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
        $("#tab-gs-reserva").hide();
      }
      $("#modal-add-grupos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-erro-buscar-grupo-insumos-p-reserva").html("Falha ao buscar grupos principais:" + error);
      $("#exibi-mensagem-erro-buscar-grupo-insumos-p-reserva").show();
      $("#exibi-mensagem-erro-buscar-grupo-insumos-p-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#abrir_modal_grupoinsumo_edicao_reserva", function (e) {
  e.preventDefault();

  debugger;
  //ao clicar no icone para chamar a modal grupos insumos e chamada a modal
  $("#filtro-grupos-reserva").val("");
  $("#filtro-grupos-reserva").prop("disabled", true);
  $.ajax({
    url: "../../API/GruposInsumosReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroGPI: "todos",
      valor_BuscaGPI: "todos",
      processo_grupo_insumos_principais_reserva: "buscar_grupos_insumos_principais_secundarios",
    },
    success: function (retorno) {
      debugger;
      console.log("Registros:" + retorno);

      if (retorno.length > 0) {
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-grupos-insumos-reserva").html("");
        //e declarada a variavel recebe_tabela_grupos que ira receber o elemento informado no seletor
        let recebe_tabela_grupos = document.querySelector(
          "#exibi-grupos-insumos-reserva"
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
              "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
            "<tr><td><input type='checkbox' name='valor_grupo_insumo_reserva' id='' value='" +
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
        $("#exibi-grupos-insumos-reserva").append(recebe_tabela_grupos);
      } else {
        $("#exibi-grupos-insumos-reserva").html(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }

      //com o seletor e efetuado a chamada da modal de grupos
      $("#modal-grupos-insumos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-insumos-reserva").html("Falha ao buscar grupos de insumos:" + error);
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").show();
      $("#exibi-mensagem-falha-busca-grupos-insumos-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#selecao-grupo-edicao-reserva", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_grupo_insumo_reserva"]:checked').each(function () {
    debugger;
    separador_grupo_insumos_reserva = this.value.split("-");
    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_grupo_insumos_reserva).each(function (indice, valor) {
      debugger;
      let numero_grupo = "";
      let nome_grupo = "";
      if (indice === 0) {
        numero_grupo = valor;
        $("#numero-grupo-insumo-edicao-reserva").val(numero_grupo);
      } else if (indice === 1) {
        nome_grupo = valor;
        $("#nome-grupo-insumo-edicao-reserva").val(nome_grupo);
      }
    });
    $("#modal-grupos-insumos-reserva").modal("toggle");
  });
});

let codigo_gerado_tabulado = 0;
let numeros_gp = [];

let recebeMarcacaoNumeroGP = false;

$("#marcacao-grupo-principal-reserva").change(function (e) {
  e.preventDefault();

  debugger;

  if ($("#marcacao-grupo-principal-reserva:checked").length === 1) {
    recebeMarcacaoNumeroGP = true;
    $.ajax({
      url: "../../API/GruposInsumosReservaAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: { processo_grupo_insumos_principais_reserva: "buscar_grupos_insumos_principais_reserva" },
      success: function (retorno) {
        debugger;
        //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
        if (retorno.length === 0) {
          gerarNumeroTabuladoGPReserva(codigo_gerado_tabulado);
        } else {
          numeros_gp.length = 0;
          for (let index = 0; index < retorno.length; index++) {
            if (retorno[index].marcacao_grupo_principal_insumos_reserva === 1) {
              numeros_gp.push(retorno[index].numero_grupo_principal_insumos_reserva);
              gerarNumeroTabuladoGPReserva(retorno[index].numero_grupo_principal_insumos_reserva);
            }
          }
        }
      },
    });
  }
});

var codigo_gerado_tabulado_gs = 0;
var numeros_gs = [];

let recebeCodigoGPIInteiro = 0;
$("#lista-gp-reserva").change(function (e) {
  e.preventDefault();

  debugger;

  let valor = $("#lista-gp-reserva").val();

  if (valor != "selecione") {
    $.ajax({
      url: "../../API/GruposInsumosReservaAPI.php",
      type: "get",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_insumos_principais_reserva: "buscar_numero_principal_grupo_insumos_secundario_reserva",
        valor_numerogp: valor,
      },
      success: function (retorno) {
        debugger;

        numeros_gs.length = 0;

        if (recebeMarcacaoNumeroGP) {
          gerarNumeroTabuladoGSReserva(0, valor);
        } else if (recebeMarcacaoNumeroGP === false && retorno === "") {
          numeros_gs.push(retorno);
          gerarNumeroTabuladoGSReserva(retorno, valor);
        } else if (recebeMarcacaoNumeroGP === false && retorno != "") {
          numeros_gs.push(retorno);
          gerarNumeroTabuladoGSReserva(retorno, 0);
        } else {
          //numeros_gs.push(retorno);
          //gerarNumeroTabuladoGS(retorno);
        }
      },
    });
  }
});

let valor_final_tabulacao_gp = "";
let ultimo_codigo_gerado_gp = "";

function gerarNumeroTabuladoGPReserva(numero) {
  debugger;
  if (numero > 0) {
    if (numeros_gp.length > 0) {
      valor_final_tabulacao_gp = 0;

      ultimo_codigo_gerado_gp = numeros_gp[numeros_gp.length - 1];

      valor_final_tabulacao_gp = ultimo_codigo_gerado_gp + 1;

      numeros_gp.splice(0, numeros_gp.length);

      numeros_gp.splice(0, 0, valor_final_tabulacao_gp);

      codigo_gerado_tabulado = valor_final_tabulacao_gp;

      $("#numero-do-grupo-reserva").val(codigo_gerado_tabulado);
    } else if (numeros_gp.length === 0) {
      valor_final_tabulacao_gp = 0;

      ultimo_codigo_gerado_gp = numeros_gp[numeros_gp.length - 1];

      valor_final_tabulacao_gp = ultimo_codigo_gerado_gp + 1;

      numeros_gp.splice(0, numeros_gp.length);

      numeros_gp.splice(0, 0, valor_final_tabulacao_gp);

      codigo_gerado_tabulado = valor_final_tabulacao_gp;

      $("#numero-do-grupo-reserva").val(codigo_gerado_tabulado);
    }
  } else {
    valor_final_tabulacao_gp = 0;
    valor_final_tabulacao_gp = numero + 1;

    codigo_gerado_tabulado = valor_final_tabulacao_gp;

    //valor_final_tabulacao_gp = numero++;

    $("#numero-do-grupo-reserva").val(codigo_gerado_tabulado);

    numeros_gp.push(codigo_gerado_tabulado);
  }
}

// var valor_final_tabulacao_gs = "";
// var ultimo_codigo_gerado_gs = "";
// function gerarNumeroTabuladoGSReserva(numero, valor) {
//   debugger;

//   if (recebeMarcacaoNumeroGP) {
//     if (numero === 0) {
//       let recebeUltimoCodigoGrupoPrincipal = valor;

//       valor_final_tabulacao_gs = 0;

//       valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";

//       codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

//       $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

//       //numeros_gs.push(codigo_gerado_tabulado_gs);

//       console.log(numeros_gs);

//       recebeMarcacaoNumeroGP = false;

//       // if (numeros_gs.length > 0) {
//       //   // let recebe_numeracaaposponto = numero.split(".");

//       //   // if (parseInt(recebe_numeracaaposponto[1]) === 99) {
//       //   //   let recebeprimeiroindiceincrementado =
//       //   //     parseInt(recebe_numeracaaposponto[0]) + 1;

//       //   //   let convertidoInteiro = 0;

//       //   //   let recebe_numerofinal = convertidoInteiro + 1;

//       //   //   let convertidoString = recebe_numerofinal.toString();

//       //   //   let valor_final =
//       //   //     recebeprimeiroindiceincrementado.toString() +
//       //   //     "." +
//       //   //     convertidoString.toString();

//       //   //   codigo_gerado_tabulado_gs = valor_final;

//       //   //   $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

//       //   //   //numeros_gs.push(codigo_gerado_tabulado_gs);
//       //   // } else {
//       //   //   let convertidoInteiro = parseInt(recebe_numeracaaposponto[1]);

//       //   //   let recebe_numerofinal = convertidoInteiro + 1;

//       //   //   let convertidoString = recebe_numerofinal.toString();

//       //   //   let valor_final =
//       //   //     recebe_numeracaaposponto[0].toString() +
//       //   //     "." +
//       //   //     convertidoString.toString();

//       //   //   // let resultado_final_com_ponto = valor_final.replace(",")

//       //   //   codigo_gerado_tabulado_gs = valor_final;

//       //   //   $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);

//       //   //   //numeros_gs.push(codigo_gerado_tabulado_gs);
//       //   // }
//       // }
//     } else {
//       //let recebeUltimoCodigoGrupoPrincipal = numeros_gp[numeros_gp.length - 1];
//       // let recebeUltimoCodigoGrupoPrincipal = valor;
//       // valor_final_tabulacao_gs = 0;
//       // valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";
//       // codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;
//       // $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);
//       // //numeros_gs.push(codigo_gerado_tabulado_gs);
//       // console.log(numeros_gs);
//       // recebeMarcacaoNumeroGP = false;
//     }
//   } else {
//     if (recebeMarcacaoNumeroGP && numero != "" && valor > 0) {
//       // let recebeUltimoCodigoGrupoPrincipal = numeros_gp[numeros_gp.length - 1];
//       // valor_final_tabulacao_gs = 0;
//       // valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";
//       // codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;
//       // $("#numero-do-grupos").val(codigo_gerado_tabulado_gs);
//       // //numeros_gs.push(codigo_gerado_tabulado_gs);
//       // console.log(numeros_gs);
//       // recebeMarcacaoNumeroGP = false;
//     } else if (recebeMarcacaoNumeroGP === false && numero === "" && valor > 0) {
//       let recebeNGI = valor;

//       valor_final_tabulacao_gs = recebeNGI + ".1";

//       codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

//       $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);
//     } else if (
//       recebeMarcacaoNumeroGP === false &&
//       numero != "" &&
//       valor === 0
//     ) {
//       if (numeros_gs.length > 0) {
//         let recebe_numeracaaposponto = numero.split(".");

//         if (parseInt(recebe_numeracaaposponto[1]) === 99) {
//           let recebeprimeiroindiceincrementado =
//             parseInt(recebe_numeracaaposponto[0]) + 1;

//           let convertidoInteiro = 0;

//           let recebe_numerofinal = convertidoInteiro + 1;

//           let convertidoString = recebe_numerofinal.toString();

//           let valor_final =
//             recebeprimeiroindiceincrementado.toString() +
//             "." +
//             convertidoString.toString();

//           codigo_gerado_tabulado_gs = valor_final;

//           $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

//           //numeros_gs.push(codigo_gerado_tabulado_gs);
//         } else {
//           let convertidoInteiro = parseInt(recebe_numeracaaposponto[1]);

//           let recebe_numerofinal = convertidoInteiro + 1;

//           let convertidoString = recebe_numerofinal.toString();

//           let valor_final =
//             recebe_numeracaaposponto[0].toString() +
//             "." +
//             convertidoString.toString();

//           // let resultado_final_com_ponto = valor_final.replace(",")

//           codigo_gerado_tabulado_gs = valor_final;

//           $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

//           //numeros_gs.push(codigo_gerado_tabulado_gs);
//         }
//       }
//     }
//   }
// }

$("#inserir-grupo-de-insumos-principais-reserva").click(function (e) {
  debugger;
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  var valor_MarcacaoGP = $("#marcacao-grupo-principal-reserva:checked").length;
  var valor_NGP = $("#numero-do-grupo-reserva").val();
  var valor_DescGP = $("#descricao-do-grupo-reserva").val();

  //e verificado se a variavel recebemarcacaogp e igual a 0 e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  //ou marcacao
  if (valor_MarcacaoGP == 0) {
    $("#mensagem-valida-campo-grupos-insumos-reserva").html(
      "Favor marcar a caixa grupo principal"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").fadeOut(3000);
    $("#marcacao-grupo-principal").focus();
    //e verificado se a variavel recebengrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_NGP == "") {
    $("#mensagem-valida-campo-grupos-insumos-reserva").html(
      "Favor preencher o campo número do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").fadeOut(3000);
    $("#numero-do-grupo").focus();
    //e verificado se a variavel recebedescgrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (valor_DescGP == "") {
    $("#mensagem-valida-campo-grupos-insumos-reserva").html(
      "Favor preencher o campo descrição do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-insumos-reserva").fadeOut(3000);
    $("#descricao-do-grupo").focus();
    //caso todos os campos foram marcados e preenchidos ira entrar no else e sera executado os codigos abaixo
  } else {
    $.ajax({
      url: "../../API/GruposInsumosReservaAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos principais
      data: {
        valor_MarcacaoGP: valor_MarcacaoGP,
        valor_NGP: valor_NGP,
        valor_DescGP: valor_DescGP,
        processo_grupo_insumos_principais_reserva: "inserir_grupos_insumos_principais_reserva_unico",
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
            $("#mensagem-um-grupo-p-inserido-reserva").html(
              "Grupo principal inserido com sucesso"
            );
            $("#mensagem-grupo-p-inserido-reserva").show();
            $("#mensagem-grupo-p-inserido-reserva").fadeOut(5000);

            $("#marcacao-grupo-principal-reserva").prop('checked', false);
            $("#numero-do-grupo-reserva").val("");
            $("#descricao-do-grupo-reserva").val("");

            setTimeout(function () {
              $.ajax({
                url: "../../API/GruposInsumosReservaAPI.php",
                type: "GET",
                dataType: "json",
                //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
                data: { processo_grupo_insumos_principais_reserva: "buscar_todos_grupos_insumos_principais_reserva" },
                success: function (retorno) {
                  debugger;
                  console.log(retorno);
                  //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
                  if (retorno != null && retorno.length != 0) {
                    console.log(retorno);
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    var selectlist = $("#lista-gp-reserva");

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
                        retorno[valor].codigo_grupo_principal_insumos_reserva +
                        '">' +
                        retorno[valor].nome_grupo_principal_insumos_reserva +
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
                    $("#tab-gs-reserva").hide();
                  }
                  $("#modal-add-grupos-reserva").modal("show");
                },
                error: function (xhr, status, error) {
                  $("#corpo-mensagem-erro-buscar-grupo-insumos-p-reserva").html("Falha ao buscar grupos principais:" + error);
                  $("#exibi-mensagem-erro-buscar-grupo-insumos-p-reserva").show();
                  $("#exibi-mensagem-erro-buscar-grupo-insumos-p-reserva").fadeOut(40000);
                },
              });
            }, 500);
          } else {
            $("#corpo-mensagem-erro-inserir-insumos-p-reserva").html(
              "Falha ao inserir grupo principal"
            );
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").show();
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-insumos-p-reserva").html(
          "Falha ao inserir grupo principal:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").show();
        $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").fadeOut(4000);
      },
    });
  }
});

$("#inserir-grupo-de-insumos-secundarios-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  //var texto_lista_gp = $("#lista_gp option:selected").text();
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  let valor_ListaGP = $("#lista-gp-reserva").val();
  let valor_NGS = $("#numero-do-grupos-reserva").val();
  let valor_DescGS = $("#descricao-do-grupos-reserva").val();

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
      url: "../../API/GruposInsumosReservaAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos secundarios
      data: {
        valor_ListaGP: valor_ListaGP,
        valor_NGS: valor_NGS,
        valor_DescGS: valor_DescGS,
        processo_grupo_insumos_principais_reserva: "inserir_grupos_insumos_secundarios_reserva_unico",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);
        if (
          resultado ==
          "Número do grupo secundario e nome do grupo secundario já cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-insumos-p-reserva").html(resultado);
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").show();
          $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").fadeOut(4000);
        } else {
          if (resultado != "" && resultado != null) {
            $("#mensagem-um-grupo-s-inserido-reserva").html(
              "Grupo secundario inserido com sucesso"
            );
            $("#mensagem-grupo-s-inserido-reserva").show();
            $("#mensagem-grupo-s-inserido-reserva").fadeOut(4000);

            $("#descricao-do-grupos-reserva").val("");

            let valor = $("#lista-gp-reserva").val();

            if (valor != "selecione") {
              $.ajax({
                url: "../../API/GruposInsumosReservaAPI.php",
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
            $("#corpo-mensagem-erro-inserir-insumos-p-reserva").html(
              "Falha ao inserir grupo secundario"
            );
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").show();
            $("#exibi-mensagem-erro-inserir-grupo-insumos-p-reserva").fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-insumos-s-reserva").html(
          "Falha ao inserir grupo secundario:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-insumos-s-reserva").show();
        $("#exibi-mensagem-erro-inserir-grupo-insumos-s-reserva").fadeOut(4000);
      },
    });
  }
});

var valor_final_tabulacao_gs = "";
var ultimo_codigo_gerado_gs = "";
function gerarNumeroTabuladoGSReserva(numero, valor) {
  debugger;

  if (recebeMarcacaoNumeroGP) {
    if (numero === 0) {
      let recebeUltimoCodigoGrupoPrincipal = valor;

      valor_final_tabulacao_gs = 0;

      valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";

      codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

      $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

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

      $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);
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

          $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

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

          $("#numero-do-grupos-reserva").val(codigo_gerado_tabulado_gs);

          //numeros_gs.push(codigo_gerado_tabulado_gs);
        }
      }
    }
  }
}

$(document).on("click", "#exibe-modal-umedida-reserva", function (e) {
  e.preventDefault();

  debugger;

  $("#busca-um-insumo-reserva").prop("disabled", true);
  $("#busca-um-insumo-reserva").val("");
  $.ajax({
    url: "../../API/UnidadeMedidaReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: "todos",
      valor_BuscaUnidadeM: "todos",
      processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-umi-insumos-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-umi-insumos-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_insumos_reserva' id='valor-UM' value='" +
            retorno[indice].sigla_unidade_medida_insumos_reserva +
            "-" +
            retorno[indice].descricao_unidade_medida_insumos_reserva +
            "'><td>" +
            retorno[indice].sigla_unidade_medida_insumos_reserva +
            "</td><td>" +
            retorno[indice].descricao_unidade_medida_insumos_reserva +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-umi-insumos-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-umi-insumos-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-insumo").html("Falha ao buscar unidade medida insumo:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-unidade-medida-insumo-reserva").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_unidade_medida_insumo = $(this).val();

  if (recebe_filtro_selecionado_unidade_medida_insumo === "todos") {
    $("#busca-um-insumo-reserva").prop("disabled", true);
    $("#busca-um-insumo-reserva").val("");
  } else if (recebe_filtro_selecionado_unidade_medida_insumo === "sigla") {
    $("#busca-um-insumo-reserva").prop("disabled", false);
    $("#busca-um-insumo-reserva").val("");
  } else {
    $("#busca-um-insumo-reserva").prop("disabled", false);
    $("#busca-um-insumo-reserva").val("");
  }
});

$("#filtrar-unidade-medida-insumo-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_unidade_medida_insumo = $(
    "#filtro-selecionado-unidade-medida-insumo-reserva"
  ).val();

  let recebe_busca_unidade_medida_insumo = $("#busca-um-insumo-reserva").val();

  if (
    recebe_filtro_busca_unidade_medida_insumo === "todos" &&
    recebe_busca_unidade_medida_insumo === ""
  ) {
    $.ajax({
      url: "../../API/UnidadeMedidaReservaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroUnidadeM: "todos",
        valor_BuscaUnidadeM: "todos",
        processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-umi-insumos-reserva").html("");
        //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
        let recebe_tabela_um = document.querySelector("#exibi-umi-insumos-reserva");

        //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (let indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela_um.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_um_insumos_reserva' id='valor-UM' value='" +
              retorno[indice].sigla_unidade_medida_insumos_reserva +
              "-" +
              retorno[indice].descricao_unidade_medida_insumos_reserva +
              "'><td>" +
              retorno[indice].sigla_unidade_medida_insumos_reserva +
              "</td><td>" +
              retorno[indice].descricao_unidade_medida_insumos_reserva +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-umi-insumos-reserva").append(recebe_tabela_um);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-umi-insumos-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
        }
        //com o seletor e informado para exibir a modal unidade medida
        $("#modal-unidade-medida-reserva").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(status, error);
      },
    });
  } else {
    $.ajax({
      url: "../../API/UnidadeMedidaReservaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroUnidadeM: recebe_filtro_busca_unidade_medida_insumo,
        valor_BuscaUnidadeM: recebe_busca_unidade_medida_insumo,
        processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
        $("#exibi-umi-insumos-reserva").html("");
        //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
        let recebe_tabela_um = document.querySelector("#exibi-umi-insumos-reserva");

        //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        if ((retorno != null) & (retorno.length > 0)) {
          //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
          for (let indice = 0; indice < retorno.length; indice++) {
            //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
            recebe_tabela_um.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_um_insumos_reserva' id='valor-UM' value='" +
              retorno[indice].sigla_unidade_medida_insumos_reserva +
              "-" +
              retorno[indice].descricao_unidade_medida_insumos_reserva +
              "'><td>" +
              retorno[indice].sigla_unidade_medida_insumos_reserva +
              "</td><td>" +
              retorno[indice].descricao_unidade_medida_insumos_reserva +
              "</td></td>" +
              "</tr>";
          }
          //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
          $("#exibi-umi-insumos-reserva").append(recebe_tabela_um);
        } else {
          //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
          $("#exibi-umi-insumos-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
        }
        //com o seletor e informado para exibir a modal unidade medida
        $("#modal-unidade-medida-reserva").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(status, error);
      },
    });
  }
});

$("#modal-cadastrar-umedida-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  $("#modal-add-unidade-medida-reserva").modal("show");
});

$("#inserir-unidade-medida-insumos-reserva").click(function () {
  debugger;
  // Obtém os valores dos campos do formulário
  var sigla = $("#sigla-unidade-medida-reserva").val();
  var descricao = $("#descricao-unidade-medida-reserva").val();

  // Verifica se os campos estão preenchidos
  if (sigla.trim() === "" || descricao.trim() === "") {
    alert("Por favor, preencha todos os campos.");
    return;
  }

  // Faz a requisição AJAX
  $.ajax({
    url: "../../API/UnidadeMedidaReservaAPI.php",
    type: "POST",
    dataType: "json",
    data: {
      processo_unidade_medida_insumos_reserva: "inserir_unidade_medida_insumos_reserva",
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
        $("#corpo-mensagem-falha-inserir-umi-reserva").html(retorno);
        $("#mensagem-falha-inserir-umi-reserva").show();
        $("#mensagem-falha-inserir-umi-reserva").fadeOut(4000);
      } else {
        // Limpa os campos do formulário após o cadastro
        $("#sigla-unidade-medida-reserva").val("");
        $("#descricao-unidade-medida-reserva").val("");

        // Fecha a modal de cadastro
        //$("#modal-add-unidade-medida").modal("hide");

        // Oculta a mensagem de falha (se estiver visível) e exibe a mensagem de sucesso
        $("#corpo-mensagem-um-insumos-inserido-reserva").html("Unidade de medida cadastrada com sucesso!");
        $("#mensagem-umi-insumo-inserido-reserva").show();
        $("#mensagem-umi-insumo-inserido-reserva").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      // Exibe a mensagem de falha e oculta a mensagem de sucesso (se estiver visível)

      $("#corpo-mensagem-falha-inserir-umi-reserva").html("Erro ao cadastrar unidade de medida: " + error);
      $("#mensagem-falha-inserir-umi-reserva").show();
      $("#mensagem-falha-inserir-umi-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#seleciona-um-reserva", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_insumos_reserva"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-um-reserva").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-um-reserva").val(valor);
      }
    });

    $("#modal-unidade-medida-reserva").modal("toggle");
  });
});

$(document).on("click", "#abrir_modal_unidademedida_edicao_reserva", function (e) {
  e.preventDefault();

  debugger;

  $("#busca-um-insumo-reserva").prop("disabled", true);
  $("#busca-um-insumo-reserva").val("");
  $.ajax({
    url: "../../API/UnidadeMedidaReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: "todos",
      valor_BuscaUnidadeM: "todos",
      processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-umi-insumos-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-umi-insumos-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_insumos_reserva' id='valor-UM' value='" +
            retorno[indice].sigla_unidade_medida_insumos_reserva +
            "-" +
            retorno[indice].descricao_unidade_medida_insumos_reserva +
            "'><td>" +
            retorno[indice].sigla_unidade_medida_insumos_reserva +
            "</td><td>" +
            retorno[indice].descricao_unidade_medida_insumos_reserva +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-umi-insumos-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-umi-insumos-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-insumo").html("Falha ao buscar unidade medida insumo:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-insumo").fadeOut(4000);
    },
  });
});

$(document).on("click", "#selecao-um-edicao-reserva", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_insumos_reserva"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-um-insumo-edicao-reserva").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-um-insumo-edicao-reserva").val(valor);
      }
    });

    $("#modal-unidade-medida-reserva").modal("toggle");
  });
});

function verificaCheckBoxUnidadeMedida(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_insumos_reserva']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_insumos_reserva']", function () {
  verificaCheckBoxUnidadeMedida(this);
});

window.recebe_codigo_insumo_registrado;

$(document).on("click", "#botao-cadastrar-reserva", function (e) {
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

  let recebe_numero_tabela_insumo = document.getElementById("numero-tb-insumo-reserva");
  let recebe_nome_tabela_insumo = document.getElementById("descricao-tb-insumo-reserva");
  let recebe_descricao_insumo = document.getElementById("descricao-insumo-reserva");
  let recebe_sinonimo_insumo = document.getElementById("sinonimo-insumo-reserva");
  let recebe_numero_grupo_insumo = document.getElementById("numero-grupo-insumo-reserva");
  let recebe_nome_grupo_insumo = document.getElementById("nome-grupo-insumo-reserva");
  let recebe_sigla_um_insumo = document.getElementById("sigla-um-reserva");
  let recebe_descricao_um_insumo = document.getElementById("descricao-um-reserva");
  let recebe_preco_insumo = document.getElementById("preco-insumo-reserva");
  let recebe_tipo_do_insumo = document.getElementById("tipo-do-insumo-reserva");
  let recebe_codigo_insumo_formulario = document.getElementById("codigo-insumo-formulario-reserva");


  // Se todos os campos estiverem preenchidos, continua o processo
  let precoConvertido = converterPrecoParaDecimal($("#preco-insumo-reserva").val());

  let campos = [
    document.getElementById("numero-tb-insumo-reserva"),
    document.getElementById("descricao-tb-insumo-reserva"),
    document.getElementById("descricao-insumo-reserva"),
    document.getElementById("sinonimo-insumo-reserva"),
    document.getElementById("numero-grupo-insumo-reserva"),
    document.getElementById("nome-grupo-insumo-reserva"),
    document.getElementById("sigla-um-reserva"),
    document.getElementById("descricao-um-reserva"),
    document.getElementById("preco-insumo-reserva"),
    document.getElementById("tipo-do-insumo-reserva"),
    document.getElementById("codigo-insumo-formulario-reserva"),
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
    url: "../../API/InsumosReservaAPI.php",
    type: "post",
    dataType: "json",
    data: JSON.stringify({
      processo_insumos_reserva: "inserir_insumos_reserva",
      valor_numero_tabela: $("#numero-tb-insumo-reserva").val(),
      valor_nome_tabela: $("#descricao-tb-insumo-reserva").val(),
      valor_codigo_insumo_formulario: $("#codigo-insumo-formulario-reserva").val(),
      valor_descricao_insumo: $("#descricao-insumo-reserva").val(),
      valor_sinonimo_insumo: $("#sinonimo-insumo-reserva").val(),
      valor_numero_grupo_insumo: $("#numero-grupo-insumo-reserva").val(),
      valor_nome_grupo_insumo: $("#nome-grupo-insumo-reserva").val(),
      valor_sigla_unidade_medida_insumo: $("#sigla-um-reserva").val(),
      valor_descricao_unidade_medida_insumo: $("#descricao-um-reserva").val(),
      valor_preco_insumo: precoConvertido,
      valor_tipo_do_insumo: $("#tipo-do-insumo-reserva").val(),
    }),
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
        window.recebe_codigo_insumo_registrado = retorno;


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
            "#numero-tb-insumo-reserva"
          ).val();
          let recebe_nome_tabela_insumos_detalhes = $(
            "#descricao-tb-insumo-reserva"
          ).val();
          let recebe_codigo_insumos_formulario_detalhes = $(
            "#codigo-insumo-formulario-reserva"
          ).val();
          let recebe_descricao_insumos_detalhes = $("#descricao-insumo-reserva").val();
          let recebe_sigla_unidade_medida_insumos_detalhes =
            $("#sigla-um-reserva").val();
          let recebe_descricao_unidade_medida_insumos_detalhes =
            $("#descricao-um-reserva").val();

          $("#exibicao-numero-tabela-detalhes-reserva").val(
            recebe_numero_tabela_insumos_detalhes
          );
          $("#exibicao-nome-tabela-detalhes-reserva").val(
            recebe_nome_tabela_insumos_detalhes
          );
          $("#exibicao-codigo-formulario-detalhes-reserva").val(
            recebe_codigo_insumos_formulario_detalhes
          );
          $("#exibicao-nome-insumo-detalhes-reserva").val(
            recebe_descricao_insumos_detalhes
          );
          $("#exibicao-sigla-um-detalhes-reserva").val(
            recebe_sigla_unidade_medida_insumos_detalhes
          );
          $("#exibicao-um-detalhes-reserva").val(
            recebe_descricao_unidade_medida_insumos_detalhes
          );
          $("#exibicao-numero-tabela-precos-reserva").val(
            recebe_numero_tabela_insumos_detalhes
          );
          $("#exibicao-nome-tabela-precos-reserva").val(
            recebe_nome_tabela_insumos_detalhes
          );
          $("#exibicao-codigo-formulario-precos-reserva").val(
            recebe_codigo_insumos_formulario_detalhes
          );
          $("#exibicao-nome-insumo-precos-reserva").val(
            recebe_descricao_insumos_detalhes
          );
          $("#exibicao-sigla-um-precos-reserva").val(
            recebe_sigla_unidade_medida_insumos_detalhes
          );
          $("#exibicao-um-precos-reserva").val(
            recebe_descricao_unidade_medida_insumos_detalhes
          );

          $("#informacoes-preco-detalhes-reserva").show();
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
    "exibe-modal-tabela-reserva"
  );
  botao_seleciona_tabela.removeAttribute("id");

  let ntabela_insumo = document.getElementById("numero-tb-insumo-reserva");
  ntabela_insumo.setAttribute("disabled", true);

  let nometabela_insumo = document.getElementById("descricao-tb-insumo-reserva");
  nometabela_insumo.setAttribute("disabled", true);

  let descricao_insumo = document.getElementById("descricao-insumo-reserva");
  descricao_insumo.setAttribute("disabled", true);

  let sinonimo_insumo = document.getElementById("sinonimo-insumo-reserva");
  sinonimo_insumo.setAttribute("disabled", true);

  let botao_seleciona_grupos_insumo = document.getElementById(
    "exibe-modal-grupos-reserva"
  );
  botao_seleciona_grupos_insumo.removeAttribute("id");

  let botao_cadastra_grupos_insumo = document.getElementById(
    "modal-cadastrar-grupos-reserva"
  );
  //botao_cadastra_grupos_servicos.removeAttribute("id");
  botao_cadastra_grupos_insumo.parentNode.removeChild(
    botao_cadastra_grupos_insumo
  );

  let nugrupo_insumo = document.getElementById("numero-grupo-insumo-reserva");
  nugrupo_insumo.setAttribute("disabled", true);

  let nome_grupo_insumo = document.getElementById("nome-grupo-insumo-reserva");
  nome_grupo_insumo.setAttribute("disabled", true);

  let botao_seleciona_um_insumo = document.getElementById(
    "exibe-modal-umedida-reserva"
  );
  botao_seleciona_um_insumo.removeAttribute("id");

  let botao_cadastrar_um_insumo = document.getElementById(
    "modal-cadastrar-umedida-reserva"
  );
  botao_cadastrar_um_insumo.parentNode.removeChild(
    botao_cadastrar_um_insumo
  );

  let siglaUMI = document.getElementById(
    "sigla-um-reserva"
  );
  siglaUMI.setAttribute("disabled", true);

  let descUMI = document.getElementById(
    "descricao-um-reserva"
  );
  descUMI.setAttribute("disabled", true);

  let preco_insumo = document.getElementById("preco-insumo-reserva");
  preco_insumo.setAttribute("disabled", true);

  let tipo_do_insumo = document.getElementById("tipo-do-insumo-reserva");
  tipo_do_insumo.setAttribute("disabled", true);

  let codigo_insumo_formulario = document.getElementById("codigo-insumo-formulario-reserva");
  codigo_insumo_formulario.setAttribute("disabled", true);

  let botao_cadastrar_insumo =
    document.getElementById("botao-cadastrar-reserva");
  botao_cadastrar_insumo.setAttribute("disabled", true);

  let botao_limpar_insumo = document.getElementById("limpar-formulario-cadastro-insumo-reserva");
  botao_limpar_insumo.disabled = true;
}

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

// Exibe mensagem de erro sem focar em um único campo
function exibirMensagemErro(mensagem) {
  $("#mensagem-erro-ao-inserir-insumo").html(mensagem);
  $("#exibi-mensagem-erro-inserir-insumo-reserva").show();
  $("#exibi-mensagem-erro-inserir-insumo-reserva").fadeOut(4000);
}

// Exibe mensagem de sucesso
function exibirMensagemSucesso(mensagem) {
  $("#mensagem-insumo-inserido-reserva").html(mensagem);
  $("#exibi-mensagem-insumo-quando-inserido-reserva").show().fadeOut(4000);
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

let dados_filtro = Array();

let valor_filtro_insumo;
let valor_ordenacao;
let valor_busca_insumo;
let campo_ordenacao;

$("#filtrar-insumos-consulta-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  let nome_tabela_insumos = $("#descricao-tb-insumo-reserva").val();
  let grupo_insumos = $("#nome-grupo-insumo-reserva").val();
  let descricao_sinonimo = $("#descricao-sinonimo-reserva").val();
  campo_ordenacao = $("#campo-ordenacao-reserva").val();
  let codigo_insumo_auxiliar = $("#codigo-insumo-auxiliar-reserva").val();

  //let data_cadastro_insumo = $("#data-cadastro").val();

  // else if (data_cadastro_insumo != "") {
  //   valor_filtro_insumo = "data_cadastro_insumo";
  //   valor_busca_insumo = data_cadastro_insumo;
  // }



  if (nome_tabela_insumos === "" && grupo_insumos === "" && descricao_sinonimo === "" && codigo_insumo_auxiliar === "") {
    $("#corpo-mensagem-preencher-campo-vazio-busca-insumos-reserva").html("Favor preencher oque deseja pesquisar");
    $("#exibi-mensagem-preencher-campo-vazio-busca-insumos-reserva").show();
    $("#exibi-mensagem-preencher-campo-vazio-busca-insumos-reserva").fadeOut(4000);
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

  debugger;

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
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      filtro_InsumoValor: valor_busca_insumo,
      filtro_InsumoFiltroSelecionado: valor_filtro_insumo,
      filtro_OrdenacaoInsumo: valor_ordenacao,
      processo_insumos_reserva: "buscar_insumos_reserva",
      lista_filtros: dados_filtro,
    },
    success: function (retorno_insumos) {
      debugger;
      let recebe_tabela_insumos = $("#registros-insumos-reserva");

      if (retorno_insumos.length > 0) {
        recebe_tabela_insumos.empty();
        $.each(retorno_insumos, function (indice, insumo) {
          let linha = $("<tr>");
          linha.attr("data-codigo-insumo", insumo.codigo_insumo); // Adicione este atributo à linha

          linha.append("<td>" + insumo.codigo_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.codigo_tabela_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.nome_tabela_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.descricao_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.grupo_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.tipo_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.sigla_unidade_medida_insumo_reserva + "</td>");
          linha.append("<td>" + insumo.descricao_unidade_medida_insumo_reserva + "</td>");

          let linkVisualizar = $("<a>", {
            href: "#",
            "data-toggle": "modal",
            "data-target": "#visualiza-informacoes-insumo",
            click: function () {
              visualizaInformacoesInsumo(insumo.codigo_insumo_reserva, event),
                visualizaInformacoesPrecos(insumo.codigo_insumo_reserva_formulario, event);
            },
          });

          // linha.append($("<td>").append(linkVisualizar));

          // linha.append(
          //   "<td><a href='../template/insumos_orcamento&codigo_insumo_alteracao=" +
          //   insumo.codigo_insumo_reserva_formulario +
          //   "'><i class='fas fa-edit fa-lg' title='Alterar Insumo'></i></a></td>"
          // );

          linha.append(
            "<td><a href='../template/insumos_orcamento?codigo_insumo_alteracao=" +
            insumo.codigo_insumo_reserva_formulario +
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
              excluirInsumo(insumo.codigo_insumo_reserva, event);
            },
          });

          linkExcluirInsumo.append(
            "<i class='fas fa-trash fa-lg' title='Excluir Insumo'></i>"
          );

          linha.append($("<td>").append(linkExcluirInsumo));

          recebe_tabela_insumos.append(linha);
        });
      } else {
        $("#registros-insumos-reserva").html("");
        $("#registros-insumos-reserva").html(
          "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-reserva").html("Falha ao buscar insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-insumo-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo-reserva").fadeOut(4000);
    },
  });
}

//FUNÇÃO EXCLUIR INSUMOS
function excluirInsumo(codigoInsumo, event) {
  event.preventDefault();
  debugger;

  // Exibe o modal de confirmação
  $("#codigo-insumo-exclusao").val(codigoInsumo);
  $("#fill-danger-modal").modal("show");

  //Manipula a exclusão após a confirmação do usuário
  $("#exclusao-insumo-reserva").on("click", function () {
    $("#fill-danger-modal").modal("hide"); // Fecha o modal

    // Realize a requisição Ajax para excluir o item
    $.ajax({
      url: "../../API/InsumosReservaAPI.php",
      type: "DELETE",
      dataType: "json",
      data: { codigoInsumoExcluir: codigoInsumo },
      success: function (retorno) {
        debugger;
        if (retorno === "insumo em composicao") {
          // Remove o elemento HTML que representa o registro excluído
          //$(`tr[data-codigo-insumo='${codigoInsumo}']`).remove();

          $("#mensagem-falha-excluir-insumos-reserva").html("Insumo não excluído faz parte de composição");
          $("#falha-excluir-insumo-reserva").show();
          $("#falha-excluir-insumo-reserva").fadeOut(4000);
        } else if (retorno) {
          $("#mensagem-insumo-excluido-reserva").html("Insumo excluído com sucesso");
          $("#insumo-excluido-reserva").show();
          $("#insumo-excluido-reserva").fadeOut(4000);
        } else {
          $("mensagem-falha-excluir-insumos-reserva").html("Falha ao excluir insumo:" + retorno);
          $("#falha-excluir-insumo-reserva").show();
          $("#falha-excluir-insumo-reserva").fadeOut(4000);
        }
      },
      error: function (error) {
        $("#mensagem-falha-excluir-insumos-reserva").html("Falha ao excluir insumo:" + error);

        $("#falha-excluir-insumo-reserva").show();
        $("#falha-excluir-insumo-reserva").fadeOut(8000);
      },
    });
  });
}

function visualizaInformacoesInsumo(recebe_codigo_insumo, e) {
  e.preventDefault();
  debugger;

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_insumos_reserva: "visualiza_informacoes_insumo_reserva",
      valor_codigo_insumo: recebe_codigo_insumo,
    },
    success: function (retorno_insumo) {
      debugger;
      if (retorno_insumo != "") {
        $;
        $("#numero-tabela-insumos-visualizar-reserva").val(
          retorno_insumo.codigo_tabela_insumo_reserva
        );
        $("#nome-tabela-insumos-visualizar-reserva").val(
          retorno_insumo.nome_tabela_insumo_reserva
        );
        $("#descricao-insumo-visualizar-reserva").val(retorno_insumo.descricao_insumo_reserva);
        $("#sinonimo-insumo-visualizar-reserva").val(retorno_insumo.sinonimo_insumo_reserva);
        $("#numero-grupo-insumo-visualizar-reserva").val(retorno_insumo.grupo_insumo_reserva);
        $("#nome-grupo-insumo-visualizar-reserva").val(retorno_insumo.tipo_insumo_reserva);
        $("#sigla-um-visualizar-reserva").val(
          retorno_insumo.sigla_unidade_medida_insumo_reserva
        );
        $("#descricao-um-visualizar-reserva").val(
          retorno_insumo.descricao_unidade_medida_reserva
        );
        $("#codigo-insumo-formulario-reserva").val(
          retorno_insumo.codigo_insumos_formulario_reserva
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-reserva").html("Falha ao buscar informações do insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-insumo-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo-reserva").fadeOut(4000);
    },
  });
}

function visualizaInformacoesPrecos(recebe_codigo_precos, e) {
  e.preventDefault();
  debugger;

  $.ajax({
    url: "../../API/DetalhesReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_detalhes_insumos_reserva: "visualiza_informacoes_detalhes_precos_reserva",
      valor_codigo_precos: recebe_codigo_precos,
    },
    success: function (retorno_detahes_precos) {
      debugger;
      let recebe_tabela_detalhes_precos = document.querySelector(
        "#registro-precos-detalhes-reserva"
      );
      console.log(retorno_detahes_precos);

      if (retorno_detahes_precos != "") {
        // Crie uma variável para manter o conteúdo da tabela como uma string
        let tabelaHTML = "";

        for (var indice = 0; indice < retorno_detahes_precos.length; indice++) {
          var data_recebida =
            retorno_detahes_precos[indice].data_preco_reserva.split("-");
          var valor_recebido = retorno_detahes_precos[indice].preco_unitario_reserva;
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
            retorno_detahes_precos[indice].codigo_auxiliar_reserva +
            "</td>" +
            "<td>" +
            retorno_detahes_precos[indice].descricao_detalhe_reserva +
            "</td>" +
            "<td>" +
            retorno_detahes_precos[indice].memorial_descritivo_reserva +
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
      $("#corpo-mensagem-falha-ao-buscar-detalhes-insumo_reserva").html("Falha ao buscar informações dos detalhes do insumo:" + error);
      $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo_reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-detalhes-insumo_reserva").fadeOut(4000);
    },
  });
}

$(document).on("click", "#botao-alterar-insumo-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeNumeroTabelaEdicao = $("#numero-tb-edicao-insumo-reserva").val();
  let recebeNomeTabelaEdicao = $("#nome-tb-edicao-insumo-reserva").val();
  let recebeDescricaoEdicao = $("#descricao-insumo-edicao-reserva").val();
  let recebeSinonimoEdicao = $("#sinonimo-insumo-edicao-reserva").val();
  let recebeNumeroGrupoEdicao = $("#numero-grupo-insumo-edicao-reserva").val();
  let recebeNomeGrupoEdicao = $("#nome-grupo-insumo-edicao-reserva").val();
  let recebeSiglaUMEdicao = $("#sigla-um-insumo-edicao-reserva").val();
  let recebeDescricaoUMEdicao = $("#descricao-um-insumo-edicao-reserva").val();
  let recebeCodigoInsumoFormularioEdicao = $(
    "#codigo-insumo-formulario-edicao-reserva"
  ).val();
  let recebeCodigoInsumoAlteracao = $("#codigo-insumo-alteracao").val();

  let recebePrecoInsumoEdicao = $("#preco-insumo-edicao-reserva").val();

  let recebeTipoDoInsumoEdicao = $("#tipo-do-insumo-edicao-reserva").val();

  if (recebeNumeroTabelaEdicao === "") {
    let recebeCampoNumeroTabelaEdicao =
      document.getElementById("numero-tb-edicao-insumo-reserva");
    exibirCorErrro(recebeCampoNumeroTabelaEdicao);
  } else if (recebeNomeTabelaEdicao === "") {
    let recebeCampoNomeTabelaEdicao =
      document.getElementById("nome-tb-edicao-insumo-reserva");
    exibirCorErrro(recebeCampoNomeTabelaEdicao);
  } else if (recebeDescricaoEdicao === "") {
    let recebeCampoDescricaoEdicao = document.getElementById(
      "descricao-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoDescricaoEdicao);
  } else if (recebeSinonimoEdicao === "") {
    let recebeCampoSinonimoEdicao = document.getElementById(
      "sinonimo-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoSinonimoEdicao);
  } else if (recebeNumeroGrupoEdicao === "") {
    let recebeCampoNumeroGrupoEdicao = document.getElementById(
      "numero-grupo-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoNumeroGrupoEdicao);
  } else if (recebeNomeGrupoEdicao === "") {
    let recebeCampoNomeGrupoEdicao = document.getElementById(
      "nome-grupo-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoNomeGrupoEdicao);
  } else if (recebeSiglaUMEdicao === "") {
    let recebeCampoSiglaUMEdicao = document.getElementById("sigla-um-insumo-edicao-reserva");
    exibirCorErrro(recebeCampoSiglaUMEdicao);
  } else if (recebeDescricaoUMEdicao === "") {
    let recebeCampoDescricaoUMEdicao = document.getElementById(
      "descricao-um-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoDescricaoUMEdicao);
  } else if (recebeCodigoInsumoFormularioEdicao === "") {
    let recebeCampoCodigoInsumoFormularioEdicao = document.getElementById(
      "codigo-insumo-formulario-edicao-reserva"
    );
    exibirCorErrro(recebeCampoCodigoInsumoFormularioEdicao);
  } else if (recebePrecoInsumoEdicao === "") {
    let recebeCampoPrecoInsumoEdicao = document.getElementById(
      "preco-insumo-edicao-reserva"
    );
    exibirCorErrro(recebeCampoPrecoInsumoEdicao);
  } else if (recebeTipoDoInsumoEdicao === "selecione") {
    let recebeSelectTipoDoInsumo = document.getElementById("tipo-do-insumo-edicao-reserva");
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
      url: "../../API/InsumosReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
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
        processo_insumos_reserva: "alterar_insumo_reserva",
        metodo: "PUT",
      }),
      success: function (retorno) {
        debugger;

        if (retorno) {
          $("#mensagem-insumo-alterado-reserva").html("Insumo alterado com sucesso");
          $("#exibi-mensagem-insumo-quando-alterado-reserva").show();
          $("#exibi-mensagem-insumo-quando-alterado-reserva").fadeOut(4000);

          let recebeCampoNumeroTabelaEdicao =
            document.getElementById("numero-tb-edicao-insumo-reserva");
          exibirCorSucesso(recebeCampoNumeroTabelaEdicao);

          let recebeCampoNomeTabelaEdicao =
            document.getElementById("nome-tb-edicao-insumo-reserva");
          exibirCorSucesso(recebeCampoNomeTabelaEdicao);

          let recebeCampoDescricaoEdicao = document.getElementById(
            "descricao-insumo-edicao-reserva"
          );
          exibirCorSucesso(recebeCampoDescricaoEdicao);

          let recebeCampoSinonimoEdicao = document.getElementById(
            "sinonimo-insumo-edicao-reserva"
          );
          exibirCorSucesso(recebeCampoSinonimoEdicao);

          let recebeCampoNumeroGrupoEdicao = document.getElementById(
            "numero-grupo-insumo-edicao-reserva"
          );
          exibirCorSucesso(recebeCampoNumeroGrupoEdicao);

          let recebeCampoNomeGrupoEdicao = document.getElementById(
            "nome-grupo-insumo-edicao-reserva"
          );
          exibirCorSucesso(recebeCampoNomeGrupoEdicao);

          let recebeCampoSiglaUMEdicao =
            document.getElementById("sigla-um-insumo-edicao-reserva");
          exibirCorSucesso(recebeCampoSiglaUMEdicao);

          let recebeCampoDescricaoUMEdicao = document.getElementById(
            "descricao-um-insumo-edicao-reserva"
          );
          exibirCorSucesso(recebeCampoDescricaoUMEdicao);

          let recebeCampoPrecoInsumoEdicao = document.getElementById(
            "preco-insumo-edicao-reserva"
          );

          exibirCorSucesso(recebeCampoPrecoInsumoEdicao);

          let recebeSelectTipoDoInsumo = document.getElementById("tipo-do-insumo-edicao-reserva");
          exibirCorSucessoSelectTipodoInsumo(recebeSelectTipoDoInsumo);

        } else {
          let recebeCampoCodigoInsumoFormularioEdicao = document.getElementById(
            "codigo-insumo-formulario-edicao-reserva"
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