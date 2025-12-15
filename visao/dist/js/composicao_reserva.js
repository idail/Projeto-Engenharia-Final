let url_atual_composicao_reserva;
let codigo_servicos_alteracao_todo;
let recebe_codigo_servicos_alteracao;
let recebe_codigo_servico_busca_composicao_reserva;
let valoresPUIC = [];
let guarda_valor_total_ci;
$(document).ready(function (e) {
  debugger;
  let url_composicao_reserva = window.location.href;
  url_atual_composicao_reserva = url_composicao_reserva;

  let recebe_parametro_codigo_servico_composicao_alteracao = new URLSearchParams(url_composicao_reserva.split("&")[1]);

  recebe_codigo_servicos_alteracao = recebe_parametro_codigo_servico_composicao_alteracao.get("codigo_servico_alteracao");

  codigo_servicos_alteracao_todo = recebe_codigo_servicos_alteracao;



  if (
    url_atual_composicao_reserva ===
    "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento"
  ) {
    $("#informacoes-insumo-servico-reserva").hide();
    $("#informacoes-servico-reserva").hide();
    $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva").hide();
    $("#mensagem-campo-vazio-insumo-composicao-orcamento-reserva").hide();
    $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").hide();
    $("#mensagem-campo-vazio-servico-composicao-orcamento-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").hide();
    $("#registros-composicoes-reserva").html("");
    $("#registros-composicoes-reserva").html("<tr><td colspan='6' style='text-align:center;'>Nenhum registro localizado</td></tr>");
  } else if (url_atual_composicao_reserva === "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento&codigo_servico_alteracao=" + codigo_servicos_alteracao_todo) {
    $("#informacoes-insumo-servico-especifico-reserva").hide();
    $("#informacoes-servico-servico-especifico-reserva").hide();
    $("#informacoes-insumo-servico-reserva").hide();
    $("#informacoes-servico-reserva").hide();
    $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva").hide();
    $("#mensagem-campo-vazio-insumo-composicao-orcamento-reserva").hide();
    $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").hide();
    $("#mensagem-campo-vazio-servico-composicao-orcamento-reserva").hide();
    $("#exibi-mensagem-composicao-inserida-modal-servico-reserva").hide();
    $("#exibi-mensagem-composicao-excluida-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao-modal-servico-reserva").hide();
    $("#exibi-mensagem-composicao-alterada-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-inserir-composicao-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva").hide();
    $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva").hide();
    $("#informacoes-insumo-servico-especifico-reserva").hide();
    $("#informacoes-servico-servico-especifico-reserva").hide();
    $("#mensagem-falha-ao-buscar-insumo-composicao-especifica-reserva-orcamento").hide();
    $("#mensagem-campo-vazio-insumo-composicao-composicao-especifica-reserva-orcamento").hide();
    $("#exibi-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").hide();
    $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento").hide();
    busca_composicoes_reserva();
  }
});


function busca_composicoes_reserva() {
  $.ajax({
    url: "../../API/ComposicaoReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_composicao_reserva: "buscar_composicao_insumo_servico_reserva_alteracao",
      valor_codigo_busca_insumo_servico_reserva_alteracao:
        codigo_servicos_alteracao_todo,
    },
    success: function (retorno_composicao) {
      debugger;

      $("#registros-composicoes-reserva").html("");

      let recebe_tabela_composicoes_orcamento = document.querySelector(
        "#registros-composicoes-reserva"
      );

      let contagem_linha_composicao_opcoes = 1;

      $("#pu-insumos-composicao").maskMoney({
        prefix: "R$ ",
        thousands: ".",
        decimal: ",",
        precision: 4,
      });

      // $("#pu-insumos-composicao-servico-especifico").maskMoney({
      //   prefix: "R$ ",
      //   thousands: ".",
      //   decimal: ",",
      //   precision: 4,
      // });

      let valores_total_insumos_servicos_composicao_orcamento = Array();

      if (retorno_composicao.length > 0) {
        for (
          let valores = 0;
          valores < retorno_composicao.length;
          valores++
        ) {
          recebeCodigoInsumoServicoComposicao = "";

          if (
            retorno_composicao[valores].codigo_composicao_insumos_reserva != null
          ) {
            recebeCodigoInsumoServicoComposicao =
              retorno_composicao[valores].codigo_composicao_insumos_reserva;
            recebeCodigoInsumoServicoComposicaoAlteracao =
              "<td>" +
              "<a href='#' data-id=" +
              retorno_composicao[valores]["codigo_composicao_reserva"] +
              " data-codigo-composicao-insumo=" +
              retorno_composicao[valores].codigo_composicao_insumos_reserva +
              " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
              "</td>";

            recebeCodigoInsumosServicoComposicaoExcluir =
              "<td>" +
              "<a href='#' data-id=" +
              retorno_composicao[valores]["codigo_composicao_reserva"] +
              " data-codigo-composicao-insumo=" +
              retorno_composicao[valores].codigo_composicao_insumos_reserva +
              " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
              "</td>";

            recebeCodigoComposicaoCustoServico = "";
            //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

            if (
              retorno_composicao[valores].preco_unitario_composicao_reserva != 0
            ) {
              let recebeQuantidade =
                retorno_composicao[valores].quantidade_composicao_reserva;
              let recebeTotalISC =
                recebeQuantidade *
                retorno_composicao[valores].preco_unitario_composicao_reserva;
              valores_total_insumos_servicos_composicao_orcamento.push(
                recebeTotalISC
              );

              recebePrecoUnitarioInsumoServicoString =
                retorno_composicao[
                  valores
                ].preco_unitario_composicao_reserva.toString();
              recebePrecoUnitarioInsumoServicoBR =
                "R$" +
                recebePrecoUnitarioInsumoServicoString.replace(".", ",");

              recebeTotalInsumoServicoComposicaoString =
                retorno_composicao[valores].total_composicao_reserva.toString();

              recebeTotalInsumoServicoComposicaoBR =
                "R$" +
                recebeTotalInsumoServicoComposicaoString.replace(".", ",");

              //console.log(recebePrecoUnitarioInsumoBR);
            }
          } else {
            recebeCodigoInsumoServicoComposicao =
              retorno_composicao[valores].codigo_composicao_servicos_reserva;
            recebeCodigoInsumoServicoComposicaoAlteracao =
              "<td>" +
              "<a href='#' data-id=" +
              retorno_composicao[valores]["codigo_composicao_reserva"] +
              " data-codigo-composicao-servico=" +
              retorno_composicao[valores].codigo_composicao_servicos_reserva +
              " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
              "</td>";

            recebeCodigoInsumosServicoComposicaoExcluir =
              "<td>" +
              "<a href='#' data-id=" +
              retorno_composicao[valores]["codigo_composicao_reserva"] +
              " data-codigo-composicao-servico=" +
              retorno_composicao[valores].codigo_composicao_servicos_reserva +
              " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
              "</td>";

            // recebeCodigoComposicaoCustoServico =
            //   "<td>" +
            //   "<a href='#' data-codigo-servico-formulario-orcamento-composicao-especifica=" +
            //   retorno_composicao[valores]["codigo_servicos_reserva"] +
            //   " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
            //   "</td>";

            recebeCodigoComposicaoCustoServico =
              "<td>" +
              "<a href='#' data-codigo-servico=" +
              retorno_composicao[valores]["codigo_composicao_servicos_reserva"] +
              " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
              "</td>";

            //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
            if (
              retorno_composicao[valores].preco_unitario_composicao_reserva != 0
            ) {
              let recebeQuantidade =
                retorno_composicao[valores].quantidade_composicao_reserva;
              let recebeTotalISC =
                recebeQuantidade *
                retorno_composicao[valores].preco_unitario_composicao_reserva;
              valores_total_insumos_servicos_composicao_orcamento.push(
                recebeTotalISC
              );

              recebePrecoUnitarioInsumoServicoString =
                retorno_composicao[
                  valores
                ].preco_unitario_composicao_reserva.toString();
              recebePrecoUnitarioInsumoServicoBR =
                "R$" +
                recebePrecoUnitarioInsumoServicoString.replace(".", ",");

              recebeTotalInsumoServicoComposicaoString =
                retorno_composicao[valores].total_composicao_reserva.toString();

              recebeTotalInsumoServicoComposicaoBR =
                "R$" +
                recebeTotalInsumoServicoComposicaoString.replace(".", ",");
            }
          }

          recebe_tabela_composicoes_orcamento.innerHTML +=
            "<tr>" +
            "<td id='codigo-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            recebeCodigoInsumoServicoComposicao +
            "</td>" +
            "<td id='nome-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            retorno_composicao[valores]["descricao_composicao_reserva"] +
            "</td>" +
            "<td id='sigla-um-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            retorno_composicao[valores]["unidade_composicao_reserva"] +
            "</td>" +
            "<td id='quantidade-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            retorno_composicao[valores]["quantidade_composicao_reserva"] +
            "</td>" +
            "<td id='preco-unitario-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            recebePrecoUnitarioInsumoServicoBR +
            "</td>" +
            "<td id='total-detalhes-insumo-composicao-" +
            contagem_linha_composicao_opcoes +
            "'>" +
            recebeTotalInsumoServicoComposicaoBR +
            "</td>" +
            recebeCodigoInsumoServicoComposicaoAlteracao +
            recebeCodigoComposicaoCustoServico +
            recebeCodigoInsumosServicoComposicaoExcluir +
            // "<td>" +
            // "<a href='#' data-id=" +
            // retorno_composicao[valores]["codigo_composicao"] +
            // "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
            // "</td>" +
            "</tr>";

          // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
          //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
          //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
          //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
          //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
          //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
          //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
          //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
          // } else {
          //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
          //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
          //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
          //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
          //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
          //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
          // }
        }

        contagem_linha_composicao_opcoes++;

        $("#registros-composicoes-reserva").append(
          recebe_tabela_composicoes_orcamento
        );

        let recebeLinhasTRC = $(
          "#tabela-registros-composicao-reserva tbody tr"
        ).length;
        $("#total-registros-composicao-reserva").html(
          "Quantidade de registros:" + recebeLinhasTRC
        );

        let somaTotalComposicao =
          valores_total_insumos_servicos_composicao_orcamento.reduce(
            (acumuladorTotal, valorAtual) => {
              return acumuladorTotal + valorAtual;
            },
            0
          );

        guarda_valor_total_ci = somaTotalComposicao;

        let total = parseFloat(guarda_valor_total_ci || 0);

        let recebeTotalComposicaoString = somaTotalComposicao.toString();

        let recebeValorTotalComposicaoBR =
          "R$" + recebeTotalComposicaoString.replace(".", ",");


        let totalFormatado = total.toLocaleString('pt-BR', {
          style: 'currency',
          currency: 'BRL',
          minimumFractionDigits: 4,
          maximumFractionDigits: 4
        });

        console.log(recebeValorTotalComposicaoBR); // Saída: 15

        // $("#total-composicao-orcamento").html(
        //   "Total " + recebeValorTotalComposicaoBR
        // );

        $("#total-composicao-reserva").html(
          "Total " + totalFormatado
        );

        $("#pu-servico-composicao-orcamento").val(
          totalFormatado
        );
      } else {
        $("#registros-composicoes-reserva").html(
          "<tr><td colspan='6'>Nenhum registro localizado</td></tr>"
        );
        $("#total-registros-composicao-reserva").html(
          "Quantidade de registros:0"
        );
        $("#total-composicao-reserva").html(
          "Total: 0"
        );
        // $("#exibi-mensagem-falha-ao-buscar-composicao").html(
        //   "Erro ao buscar composição:" + retorno_composicao
        // );
        // $("#exibi-mensagem-falha-ao-buscar-composicao").show();
        // $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
      }

      console.log(retorno_composicao);
    },
    error: function (xhr, status, error) { },
  });
}

let recebe_verifica_booleano_insumo_servico_composicao_orcamento_reserva = false;
let recebe_verifica_booleano_servico_composicao_orcamento_reserva = false;

$("#adicionar-linhas-colunas-insumos-composicao-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  $("#informacoes-insumo-servico-reserva").show();
  $("#informacoes-servico-reserva").hide();

  recebe_verifica_booleano_insumo_servico_composicao_orcamento_reserva = true;
  recebe_verifica_booleano_servico_composicao_orcamento_reserva = false;
});

$("#adicionar-linhas-colunas-servico-composicao-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  $("#informacoes-servico-reserva").show();
  $("#informacoes-insumo-servico-reserva").hide();

  recebe_verifica_booleano_servico_composicao_orcamento_reserva = true;
  recebe_verifica_booleano_insumo_servico_composicao_orcamento_reserva = false;
});

let recebeVerificacaoBooleanoInsumoComposicaoServicoEspecificoReserva = false;
let recebeVerificacaoBooleanoServicoComposicaoServicoEspecificoReserva = false;
$("#adicionar-linhas-colunas-insumos-composicao-servico-especifico-reserva").click(
  function (e) {
    e.preventDefault();
    debugger;

    $("#informacoes-insumo-servico-especifico-reserva").show();
    $("#informacoes-servico-servico-especifico-reserva").hide();

    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecificoReserva = true;
    recebeVerificacaoBooleanoServicoComposicaoServicoEspecificoReserva = false;

    // console.log(
    //   recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico +
    //   " - " +
    //   recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico
    // );
  }
);

$("#adicionar-linhas-colunas-servico-composicao-servico-especifico-reserva").click(
  function (e) {
    e.preventDefault();
    debugger;
    $("#informacoes-servico-servico-especifico-reserva").show();
    $("#informacoes-insumo-servico-especifico-reserva").hide();

    recebeVerificacaoBooleanoServicoComposicaoServicoEspecificoReserva = true;
    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecificoReserva = false;

    // console.log(
    //   recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico +
    //   " - " +
    //   recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico
    // );
  }
);

$(document).on("click", "#busca-insumo-composicao-rapido-reserva", function (e) {
  e.preventDefault();

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_orcamento: "todos_insumo_composicao_orcamento",
      valor_busca_filtro_insumo_composicao_orcamento: "todos_insumo_composicao_orcamento",
      processo_insumos_reserva: "buscar_insumo_composicao_reserva",
    },

    success: function (retorno_insumos) {
      debugger;

      // 🔥 CASO RETORNE APENAS 1 OBJETO
      // transforma em array automaticamente
      let lista = [];

      if (Array.isArray(retorno_insumos)) {
        // pode vir array de objetos ou array de arrays
        if (Array.isArray(retorno_insumos[0])) {
          lista = retorno_insumos[0]; // array dentro de array
        } else {
          lista = retorno_insumos; // array normal
        }
      } else if (typeof retorno_insumos === "object" && retorno_insumos !== null) {
        lista = [retorno_insumos]; // transforma 1 objeto em array
      }

      // Se não tiver itens
      if (lista.length === 0) {
        $("#exibi-insumo-composicao-orcamentos-reserva").html(`
                    <tr>
                        <td colspan="4">Nenhum registro localizado</td>
                    </tr>
                `);
        $("#modal-busca-insumo-composicao-orcamento-rapido-reserva").modal("show");
        return;
      }

      // 🔥 MONTAGEM SUPER RÁPIDA DO HTML
      let html = "";

      for (let item of lista) {
        html += `
                    <tr>
                        <td>
                            <input type="checkbox" 
                                   name="valor_insumo_composicao_orcamento_reserva"
                                   value="${item.codigo_insumo_reserva_formulario}-${item.descricao_insumo_reserva}-${item.sigla_unidade_medida_insumo_reserva}-${item.descricao_unidade_medida_insumo_reserva}-${item.preco_insumo_reserva}">
                        </td>
                        <td>${item.codigo_insumo_reserva_formulario}</td>
                        <td>${item.descricao_insumo_reserva}</td>
                        <td>${item.sigla_unidade_medida_insumo_reserva}</td>
                    </tr>
                `;
      }

      // 🔥 INSERE APENAS 1 VEZ NO DOM
      $("#exibi-insumo-composicao-orcamentos-reserva").html(html);

      $("#modal-busca-insumo-composicao-orcamento-rapido-reserva").modal("show");
    },

    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .html("Falha ao buscar insumos: " + error);

      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .show()
        .fadeOut(4000);
    },
  });
});




let recebe_valor_pesquisa_filtro_insumo_composicao_orcamento_reserva;
let recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva;

$(document).on(
  "change",
  "#filtro-selecionado-insumo-composicao-orcamento-reserva",
  function (e) {
    e.preventDefault();

    debugger;

    recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva = $(
      "#filtro-selecionado-insumo-composicao-orcamento-reserva"
    ).val();

    if (
      recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
      "todos_insumo_composicao_orcamento"
    ) {
      $("#busca-insumo-composicao-orcamento-reserva").prop("disabled", true);
      $("#busca-insumo-composicao-orcamento-reserva").val("");
      recebe_valor_pesquisa_filtro_insumo_composicao_orcamento_reserva =
        "todos_insumo_composicao_orcamento";
    } else if (
      recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
      "codigo_auxiliar_insumo_composicao_orcamento"
    ) {
      $("#busca-insumo-composicao-orcamento-reserva").prop("disabled", false);
    } else if (
      recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
      "descricao_insumo_composicao_orcamento"
    ) {
      $("#busca-insumo-composicao-orcamento-reserva").prop("disabled", false);
    } else if (
      recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
      "unidade_medida_insumo_composicao_orcamento"
    ) {
      $("#busca-insumo-composicao-orcamento-reserva").prop("disabled", false);
    }
  }
);

$(document).on("click", "#filtrar-insumo-composicao-orcamento-reserva", function (e) {
  e.preventDefault();

  debugger;

  if (
    recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
    "codigo_auxiliar_insumo_composicao_orcamento" ||
    recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
    "descricao_insumo_composicao_orcamento" ||
    recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva ===
    "unidade_medida_insumo_composicao_orcamento"
  ) {
    recebe_valor_pesquisa_filtro_insumo_composicao_orcamento_reserva = $(
      "#busca-insumo-composicao-orcamento-reserva"
    ).val();
  }

  // url: "../../API/InsumosAPI.php",
  //   type: "get",
  //   dataType: "json",
  //   data: {
  //     valor_filtro_insumo_composicao_orcamento:
  //       recebe_filtro_pesquisa_insumo_composicao_orcamento,
  //     valor_busca_filtro_insumo_composicao_orcamento:
  //       recebe_valor_pesquisa_filtro_insumo_composicao_orcamento,
  //     processo_insumos: "buscar_insumo_orcamento_composicao",

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_orcamento: recebe_filtro_pesquisa_insumo_composicao_orcamento_reserva,
      valor_busca_filtro_insumo_composicao_orcamento: recebe_valor_pesquisa_filtro_insumo_composicao_orcamento_reserva,
      processo_insumos_reserva: "buscar_insumo_composicao_reserva",
    },

    success: function (retorno_insumos) {
      debugger;
      console.log(retorno_insumos);

      // 🔥 NORMALIZA O RETORNO (objeto → array)
      let lista = [];

      if (Array.isArray(retorno_insumos)) {
        if (Array.isArray(retorno_insumos[0])) {
          lista = retorno_insumos[0];
        } else {
          lista = retorno_insumos;
        }
      } else if (typeof retorno_insumos === "object" && retorno_insumos !== null) {
        lista = [retorno_insumos];
      }

      let html = "";

      if (lista.length > 0) {
        for (let item of lista) {
          html += `
                    <tr>
                        <td>
                            <input 
                                type="checkbox"
                                name="valor_insumo_composicao_orcamento_reserva"
                                value="${item.codigo_insumo_reserva_formulario}-${item.descricao_insumo_reserva}-${item.sigla_unidade_medida_insumo_reserva}-${item.descricao_unidade_medida_insumo_reserva}-${item.preco_insumo_reserva}">
                        </td>
                        <td>${item.codigo_insumo_reserva_formulario}</td>
                        <td>${item.descricao_insumo_reserva}</td>
                        <td>${item.sigla_unidade_medida_insumo_reserva}</td>
                    </tr>
                `;
        }
      } else {
        html = `
                <tr>
                    <td colspan="4" class="text-center">Nenhum registro localizado</td>
                </tr>
            `;
      }

      // 🔥 INJETA HTML DE UMA VEZ SÓ — SUPER RÁPIDO
      $("#exibi-insumo-composicao-orcamentos-reserva").html(html);

      $("#modal-busca-insumo-composicao-orcamento-rapido-reserva").modal("show");
    },

    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .html("Falha ao buscar insumos:" + error);

      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .show()
        .fadeOut(4000);
    },
  });

});

function verificaCheckBoxInsumoReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_insumo_composicao_orcamento_reserva']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_insumo_composicao_orcamento_reserva']", function () {
  verificaCheckBoxInsumoReserva(this);
});

$(document).on("click", "#seleciona-insumo-composicao-orcamento-reserva", function (e) {
  e.preventDefault();

  debugger;

  $('input[name="valor_insumo_composicao_orcamento_reserva"]:checked').each(
    function () {
      separador = this.value.split("-");

      console.log(separador);

      //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
      $(separador).each(function (indice, valor) {
        debugger;
        if (indice === 0) {
          $("#codigo-insumo-preenchido-composicao-reserva").val(valor);
        } else if (indice === 1) {
          $("#nome-insumo-composicao-reserva").val(valor);
        } else if (indice === 2) {
          $("#sigla-um-insumo-composicao-reserva").val(valor);
        } else if (indice === 3) {
          $("#descricao-um-insumo-composicao-reserva").val(valor);
        } else {
          let recebe_preco_unitario_br = "R$" + valor.replace(".", ",");
          $("#pu-insumos-composicao-reserva").val(recebe_preco_unitario_br);
        }
      });

      $("#modal-busca-insumo-composicao-orcamento-rapido-reserva").modal("toggle");
    }
  );
});

$(document).on(
  "click",
  "#busca-servico-composicao-rapido-reserva",
  function (e) {
    e.preventDefault();

    debugger;

    // url: "../../API/ServicosAPI.php",
    //   type: "get",
    //   dataType: "json",
    //   data: {
    //     valor_filtro_servico_orcamento_composicao:
    //       "todos_servico_composicao_orcamento",
    //     valor_busca_filtro_servico_orcamento_composicao:
    //       "todos_servico_composicao_orcamento",
    //     processo_servicos: "buscar_servico_orcamento_composicao",

    $.ajax({
      url: "../../API/ServicosReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_filtro_servico_orcamento_servico_reserva:
          "todos",
        valor_busca_servico_orcamento_servico_reserva:
          "todos",
        processo_servico_reserva: "busca_servico_orcamento_servico_reserva",
      },
      success: function (retorno_servicos) {
        debugger;
        if (retorno_servicos.length > 0) {
          $("#exibi-servico-composicao-orcamentos-reserva").html("");

          let recebe_tabela_servicos_composicao_orcamentos = document.querySelector(
            "#exibi-servico-composicao-orcamentos-reserva"
          );

          for (let servico = 0; servico < retorno_servicos.length; servico++) {
            recebe_tabela_servicos_composicao_orcamentos +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_servico_composicao_orcamento_reserva' id='valor-servico-composicao-orcamento' value='" +
              retorno_servicos[servico].codigo_servicos_reserva_formulario +
              "-" +
              retorno_servicos[servico].descricao_servicos_reserva +
              "-" +
              retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
              "-" +
              retorno_servicos[servico].descricao_unidade_medida_servicos_reserva +
              "-" +
              retorno_servicos[servico].preco_unitario_composicao_reserva +
              "'></td>" +
              "<td>" +
              retorno_servicos[servico].codigo_servicos_reserva_formulario +
              "</td>" +
              "<td>" +
              retorno_servicos[servico].descricao_servicos_reserva +
              "</td>" +
              "<td>" +
              retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
              "</td>" +
              "</tr>";
          }
          $("#exibi-servico-composicao-orcamentos-reserva").append(
            recebe_tabela_servicos_composicao_orcamentos
          );
        } else {
          $("#exibi-servico-composicao-orcamentos-reserva").html("");
          $("#exibi-servico-composicao-orcamentos-reserva").html("<td colspan='4'>Nenhum registro localizado</td>");
        }

        $("#modal-busca-servico-composicao-orcamento-rapido-reserva").modal("show");
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-buscar-servico-orcmento-reserva").html("Falha ao buscar serviços:" + error);
        $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").show();
        $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").fadeOut(4000);
      },
    });
  }
);

let recebe_valor_pesquisa_filtro_servico_composicao_orcamento_reserva;
let recebe_filtro_pesquisa_servico_composicao_orcamento_reserva;

$(document).on("change", "#filtro-selecionado-servico-composicao-orcamento-reserva", function (e) {
  e.preventDefault();

  debugger;

  recebe_filtro_pesquisa_servico_composicao_orcamento_reserva = $(this).val();

  if (recebe_filtro_pesquisa_servico_composicao_orcamento_reserva === "todos_servico_composicao_orcamento") {
    $("#valor-busca-servico-composicao-orcamento").prop("disabled", true);
    $("#valor-busca-servico-composicao-orcamento").val("");
    recebe_valor_pesquisa_filtro_servico_composicao_orcamento_reserva =
      "todos_servico_composicao_orcamento";
  } else if (recebe_filtro_pesquisa_servico_composicao_orcamento_reserva === "codigo_auxiliar_servico_composicao_orcamento") {
    $("#valor-busca-servico-composicao-orcamento").prop("disabled", false);
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva =
      "codigo_auxiliar_servico_composicao_orcamento";
  } else if (recebe_filtro_pesquisa_servico_composicao_orcamento === "descricao_servico_composicao_orcamento") {
    $("#valor-busca-servico-composicao-orcamento").prop("disabled", false);
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva =
      "descricao_servico_composicao_orcamento";
  } else if (recebe_filtro_pesquisa_servico_composicao_orcamento === "unidade_medida_servico_composicao_orcamento") {
    $("#valor-busca-servico-composicao-orcamento").prop("disabled", false);
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva =
      "unidade_medida_servico_composicao_orcamento";
  }
});


$(document).on("click", "#filtrar-servico-composicao-orcamento-reserva", function (e) {
  e.preventDefault();

  debugger;

  // if (
  //   recebe_filtro_pesquisa_servico_composicao_orcamento ===
  //   "codigo_auxiliar_servico_composicao_orcamento" ||
  //   recebe_filtro_pesquisa_servico_composicao_orcamento ===
  //   "descricao_servico_composicao_orcamento" ||
  //   recebe_filtro_pesquisa_servico_composicao_orcamento ===
  //   "unidade_medida_servico_composicao_orcamento"
  // ) {
  //   recebe_valor_pesquisa_filtro_servico_composicao_orcamento = $(
  //     "#valor-busca-servico-composicao-orcamento"
  //   ).val();
  // }

  if (
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva ===
    "codigo_auxiliar_servico_orcamento" ||
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva ===
    "descricao_servico_orcamento" ||
    recebe_filtro_pesquisa_servico_composicao_orcamento_reserva ===
    "unidade_medida_servico_orcamento"
  ) {
    recebe_valor_pesquisa_filtro_servico_composicao_orcamento_reserva = $(
      "#valor-busca-servico-composicao-orcamento-reserva"
    ).val();
  }

  // url: "../../API/ServicosAPI.php",
  //   type: "get",
  //   dataType: "json",
  //   data: {
  //     valor_filtro_servico_orcamento_composicao:
  //       recebe_filtro_pesquisa_servico_composicao_orcamento,
  //     valor_busca_filtro_servico_orcamento_composicao:
  //       recebe_valor_pesquisa_filtro_servico_composicao_orcamento,
  //     processo_servicos: "buscar_servico_orcamento_composicao",

  $.ajax({
    url: "../../API/ServicosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_orcamento_servico_reserva:
        recebe_filtro_pesquisa_servico_composicao_orcamento_reserva,
      valor_busca_servico_orcamento_servico_reserva:
        recebe_valor_pesquisa_filtro_servico_composicao_orcamento_reserva,
      processo_servico_reserva: "busca_servico_orcamento_servico_reserva",
    },
    success: function (retorno_servicos) {
      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao-orcamentos-reserva").html("");

        let recebe_tabela_servicos_composicao_orcamentos = document.querySelector(
          "#exibi-servico-composicao-orcamentos-reserva"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao_orcamentos +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao_orcamento_reserva' id='valor-servico-composicao-orcamento' value='" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao_reserva +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao-orcamentos-reserva").append(
          recebe_tabela_servicos_composicao_orcamentos
        );
      } else {
        $("#exibi-servico-composicao-orcamentos-reserva").html("");
        $("#exibi-servico-composicao-orcamentos-reserva").html("<td colspan='4' class='text-center'>Nenhum registro localizado</td>");
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-orcmento-reserva").html("Falha ao buscar serviços:" + error);
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").show();
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento-reserva").fadeOut(4000);
    },
  });
});

function selecionarCheckboxServicoComposicaoReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_servico_composicao_orcamento_reserva']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on(
  "click",
  "input[name='valor_servico_composicao_orcamento_reserva']",
  function () {
    selecionarCheckboxServicoComposicaoReserva(this);
  }
);

$(document).on("click", "#seleciona-servico-composicao-orcamento-reserva", function (e) {
  e.preventDefault();

  debugger;

  $('input[name="valor_servico_composicao_orcamento_reserva"]:checked').each(
    function () {
      separador = this.value.split("-");

      console.log(separador);

      //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
      $(separador).each(function (indice, valor) {
        debugger;
        if (indice === 0) {
          $("#codigo-servico-preenchido-composicao-reserva").val(valor);
        } else if (indice === 1) {
          $("#nome-servico-composicao-reserva").val(valor);
        } else if (indice === 2) {
          $("#sigla-um-servico-composicao-reserva").val(valor);
        } else if (indice === 3) {
          $("#descricao-um-servico-composicao-reserva").val(valor);
        } else {
          let recebe_preco_unitario_br = "R$" + valor.replace(".", ",");
          $("#pu-servico-composicao-reserva").val(recebe_preco_unitario_br);
        }
      });

      $("#modal-busca-servico-composicao-orcamento-rapido-reserva").modal("toggle");
    }
  );
});

$(document).keydown(function (event) {
  if (url_atual_composicao_reserva === "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento") {
    if (event.keyCode === 9) {
      if (recebe_verifica_booleano_insumo_servico_composicao_orcamento_reserva) {
        buscarInsumoComposicaoReserva(event);
      } else if (recebe_verifica_booleano_servico_composicao_orcamento_reserva) {
        buscarServicoComposicaoReserva(event);
      }
    }
  } else if (url_atual_composicao_reserva === "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento&codigo_servico_alteracao=" + codigo_servicos_alteracao_todo) {
    if (event.keyCode === 9) {
      if (recebe_verifica_booleano_insumo_servico_composicao_orcamento_reserva) {
        buscarInsumoComposicaoReserva(event);
      } else if (recebe_verifica_booleano_servico_composicao_orcamento_reserva) {
        buscarServicoComposicaoReserva(event);
      }
    }
  }
});


function buscarInsumoComposicaoReserva(e) {
  e.preventDefault();

  let recebe_codigo_insumo_preenchido_composicao_orcamento = $(
    "#codigo-insumo-preenchido-composicao-reserva"
  ).val();

  let recebe_descricao_insumo_composicao_orcamento = $(
    "#nome-insumo-composicao-reserva"
  ).val();

  let recebe_filtro_desejado_busca_atalho_insumo_composicao_orcamento;
  let recebe_valor_busca_atalho_insumo_composicao_orcamento;

  if (recebe_codigo_insumo_preenchido_composicao_orcamento != "") {
    recebe_filtro_desejado_busca_atalho_insumo_composicao_orcamento =
      "codigo_auxiliar_insumo_composicao_orcamento";
    recebe_valor_busca_atalho_insumo_composicao_orcamento =
      recebe_codigo_insumo_preenchido_composicao_orcamento;
  } else {
    recebe_filtro_desejado_busca_atalho_insumo_composicao_orcamento =
      "descricao_insumo_composicao_orcamento";
    recebe_valor_busca_atalho_insumo_composicao_orcamento =
      recebe_descricao_insumo_composicao_orcamento;
  }

  debugger;

  // url: "../../API/InsumosAPI.php",
  //   type: "get",
  //   dataType: "json",
  //   data: {
  //     valor_filtro_insumo_composicao_orcamento:
  //       recebe_filtro_desejado_busca_atalho_insumo_composicao_orcamento,
  //     valor_busca_filtro_insumo_composicao_orcamento:
  //       recebe_valor_busca_atalho_insumo_composicao_orcamento,
  //     processo_insumos: "buscar_insumo_orcamento_composicao",

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_orcamento:
        recebe_filtro_desejado_busca_atalho_insumo_composicao_orcamento,
      valor_busca_filtro_insumo_composicao_orcamento:
        recebe_valor_busca_atalho_insumo_composicao_orcamento,
      processo_insumos_reserva: "buscar_insumo_composicao_reserva",
    },
    success: function (retorno_insumos) {
      debugger;

      let insumo = retorno_insumos[0];

      if (insumo !== "") {
        $("#nome-insumo-composicao-reserva").val(
          insumo.descricao_insumo_reserva
        );
        $("#sigla-um-insumo-composicao-reserva").val(
          insumo.sigla_unidade_medida_insumo_reserva
        );
        $("#descricao-um-insumo-composicao-reserva").val(
          insumo.descricao_unidade_medida_insumo_reserva
        );

        let recebe_preco_unitario_br =
          "R$" + insumo.preco_insumo_reserva.replace(".", ",");
        $("#pu-insumos-composicao-reserva").val(recebe_preco_unitario_br);
      } else {
        $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").html(
          "Nenhum insumo localizado"
        );
        $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").show();
        $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").fadeOut(4000);

        $("#codigo-insumo-preenchido-composicao-reserva").val("");
        $("#nome-insumo-composicao-reserva").val("");
        $("#sigla-um-insumo-composicao-reserva").val("");
        $("#descricao-um-insumo-composicao-reserva").val("");
        $("#pu-insumos-composicao-reserva").val("");
      }

      // if (insumo.length > 0) {
      //   for (let index = 0; index < insumo.length; index++) {
      //     $("#nome-insumo-composicao-reserva").val(
      //       insumo[index].descricao_insumo_reserva
      //     );
      //     $("#sigla-um-insumo-composicao-reserva").val(
      //       insumo[index].sigla_unidade_medida_insumo_reserva
      //     );
      //     $("#descricao-um-insumo-composicao-reserva").val(
      //       insumo[index].descricao_unidade_medida_insumo_reserva
      //     );

      //     let recebe_preco_unitario_br =
      //       "R$" + insumo[index].preco_insumo_reserva.replace(".", ",");
      //     $("#pu-insumos-composicao-reserva").val(recebe_preco_unitario_br);
      //   }
      // } else {
      //   $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").html(
      //     "Nenhum insumo localizado"
      //   );
      //   $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").show();
      //   $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").fadeOut(4000);

      //   $("#codigo-insumo-preenchido-composicao-reserva").val("");
      //   $("#nome-insumo-composicao-reserva").val("");
      //   $("#sigla-um-insumo-composicao-reserva").val("");
      //   $("#descricao-um-insumo-composicao-reserva").val("");
      //   $("#pu-insumos-composicao-reserva").val("");
      // }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").html(
        "Erro ao buscar insumo:" + error
      );
      $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").fadeOut(4000);
    },
  });
}

function buscarServicoComposicaoReserva(e) {
  e.preventDefault();

  debugger;

  let recebe_codigo_servico_preenchido_composicao_orcamento = $(
    "#codigo-servico-preenchido-composicao-reserva"
  ).val();

  let recebe_descricao_servico_composicao_orcamento = $(
    "#nome-servico-composicao-reserva"
  ).val();

  let recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento;
  let recebe_valor_busca_atalho_servico_composicao_orcamento;

  if (recebe_codigo_servico_preenchido_composicao_orcamento !== "") {
    // recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento =
    //   "codigo_auxiliar_servico_composicao_orcamento";
    recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento = "codigo_auxiliar_servico_orcamento";
    recebe_valor_busca_atalho_servico_composicao_orcamento =
      recebe_codigo_servico_preenchido_composicao_orcamento;
  } else {
    // recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento =
    //   "descricao_servico_composicao_orcamento";

    recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento =
      "descricao_servico_orcamento";
    recebe_valor_busca_atalho_servico_composicao_orcamento =
      recebe_descricao_servico_composicao_orcamento;

    //   url: "../../API/ServicosAPI.php",
    // type: "get",
    // dataType: "json",
    // data: {
    //   valor_filtro_servico_orcamento_composicao:
    //     recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento,
    //   valor_busca_filtro_servico_orcamento_composicao:
    //     recebe_valor_busca_atalho_servico_composicao_orcamento,
    //   processo_servicos: "buscar_servico_orcamento_composicao",
  }

  $.ajax({
    url: "../../API/ServicosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_orcamento_servico_reserva:
        recebe_filtro_desejado_busca_atalho_servico_composicao_orcamento,
      valor_busca_servico_orcamento_servico_reserva:
        recebe_valor_busca_atalho_servico_composicao_orcamento,
      processo_servico_reserva: "busca_servico_orcamento_servico_reserva",
    },
    success: function (retorno_servicos) {
      debugger;

      if (retorno_servicos.length > 0) {
        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          $("#nome-servico-composicao-reserva").val(
            retorno_servicos[servico].descricao_servicos_reserva
          );
          $("#sigla-um-servico-composicao-reserva").val(
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva
          );
          $("#descricao-um-servico-composicao-reserva").val(
            retorno_servicos[servico].descricao_unidade_medida_servicos_reserva
          );

          let recebe_preco_unitario_servico_br =
            "R$" +
            retorno_servicos[servico].preco_unitario_composicao_reserva
              .replace(
                ".",
                ","
              );

          $("#pu-servico-composicao-reserva").val(
            recebe_preco_unitario_servico_br
          );
        }
      } else {
        $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").html(
          "Nenhum serviço localizado"
        );
        $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").show();
        $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").fadeOut(
          4000
        );
        $("#codigo-servico-preenchido-composicao-reserva").val("");
        $("#nome-servico-composicao-reserva").val("");
        $("#sigla-um-servico-composicao-reserva").val("");
        $("#descricao-um-servico-composicao-reserva").val("");
        $("#pu-servico-composicao-reserva").val("");
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").html(
        "Falha ao buscar serviço:" + error
      );
      $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva").fadeOut(4000);
    },
  });
}


$(document).on("click", "#busca-um-servico-composicao-rapido-reserva", function (e) {
  e.preventDefault();

  debugger;
  $("#busca-um-composicao-reserva").prop("disabled", true);



  $.ajax({
    url: "../../API/UnidadeMedidaServicosAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUMS: "todos",
      valor_BuscaUMS: "todos",
      processo_unidade_medida_servicos: "BuscarUMS",
    },
    success: function (retorno) {
      //debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-composicao-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_composicao_reserva' id='valor-UM' value='" +
            retorno[indice].sigla_unidade_medida_servicos +
            "-" +
            retorno[indice].descricao_unidade_medida_servicos +
            "'><td>" +
            retorno[indice].sigla_unidade_medida_servicos +
            "</td><td>" +
            retorno[indice].descricao_unidade_medida_servicos +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-um-composicao-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-busca-unidade-medida-composicao-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").html("Falha ao buscar unidade medida:" + error);
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").fadeOut(4000);
    },
  });


  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //   type: "GET",
  //   dataType: "json",
  //   data: {
  //     valor_FiltroUMS: "todos",
  //     valor_BuscaUMS: "todos",
  //     processo_unidade_medida_servicos: "BuscarUMS",
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log(retorno);

  //     $("#exibi-um-composicao").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um_servicos =
  //       document.querySelector("#exibi-um-composicao");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if (retorno.length > 0) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um_servicos.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_servicos_composicao' id='valor-um-servicos' value='" +
  //           retorno[indice].sigla_unidade_medida_servicos +
  //           "-" +
  //           retorno[indice].descricao_unidade_medida_servicos +
  //           "'><td>" +
  //           retorno[indice].sigla_unidade_medida_servicos +
  //           "</td><td>" +
  //           retorno[indice].descricao_unidade_medida_servicos +
  //           "</td></td>" +
  //           "</tr>";
  //       }
  //       //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
  //       $("exibi-um-composicao").append(recebe_tabela_um_servicos);
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-composicao").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //     //com o seletor e informado para exibir a modal unidade medida
  //     $("#modal-busca-unidade-medida-composicao").modal("show");
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });
});

$("#filtro-selecionado-um-composicao-reserva").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_um_composicao = $(this).val();

  if (recebe_filtro_selecionado_um_composicao === "todos") {
    $("#busca-um-composicao-reserva").val("");

    $("#busca-um-composicao-reserva").prop("disabled", true);
  } else if (recebe_filtro_selecionado_um_composicao === "sigla_unidade_medida_servicos") {
    $("#busca-um-composicao-reserva").val("");

    $("#busca-um-composicao-reserva").prop("disabled", false);
  } else {
    $("#busca-um-composicao-reserva").val("");

    $("#busca-um-composicao-reserva").prop("disabled", false);
  }
});

function verificaCheckBoxUnidadeMedidaServicoComposicaoReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_servicos_composicao_reserva']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_servicos_composicao_reserva']", function () {
  verificaCheckBoxUnidadeMedidaServicoComposicaoReserva(this);
});

$(document).on("click", "#filtrar-um-composicao-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_um_servicos_composicao = $("#filtro-selecionado-um-composicao-reserva").val();

  let recebe_valor_busca_um_servicos_composicao = $("#busca-um-composicao-reserva").val();

  if (recebe_filtro_selecionado_um_servicos_composicao === "todos") {
    recebe_valor_busca_um_servicos_composicao = "todos";
  }

  $.ajax({
    url: "../../API/UnidadeMedidaServicosAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUMS: recebe_filtro_selecionado_um_servicos_composicao,
      valor_BuscaUMS: recebe_valor_busca_um_servicos_composicao,
      processo_unidade_medida_servicos: "BuscarUMS",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-composicao-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_composicao_reserva' id='valor-UM' value='" +
            retorno[indice].sigla_unidade_medida_servicos +
            "-" +
            retorno[indice].descricao_unidade_medida_servicos +
            "'><td>" +
            retorno[indice].sigla_unidade_medida_servicos +
            "</td><td>" +
            retorno[indice].descricao_unidade_medida_servicos +
            "</td></td>" +
            "</tr>";
        }
        //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
        $("#exibi-um-composicao-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-busca-unidade-medida-composicao-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").html("Falha ao buscar unidade medida:" + error);
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao-reserva").fadeOut(4000);
    },
  });

  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //   type: "GET",
  //   dataType: "json",
  //   data: {
  //     valor_FiltroUMS: recebe_filtro_selecionado_um_servicos_composicao,
  //     valor_BuscaUMS: recebe_valor_busca_um_servicos_composicao,
  //     processo_unidade_medida_servicos: "BuscarUMS",
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log(retorno);

  //     $("#exibi-um-composicao").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um_servicos =
  //       document.querySelector("#exibi-um-composicao");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if (retorno.length > 0) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um_servicos.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_servicos_composicao' id='valor-um-servicos' value='" +
  //           retorno[indice].sigla_unidade_medida_servicos +
  //           "-" +
  //           retorno[indice].descricao_unidade_medida_servicos +
  //           "'><td>" +
  //           retorno[indice].sigla_unidade_medida_servicos +
  //           "</td><td>" +
  //           retorno[indice].descricao_unidade_medida_servicos +
  //           "</td></td>" +
  //           "</tr>";
  //       }
  //       //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
  //       $("exibi-um-composicao").append(recebe_tabela_um_servicos);
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-composicao").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //     //com o seletor e informado para exibir a modal unidade medida
  //     $("#modal-busca-unidade-medida-composicao").modal("show");
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });
});

$(document).on("click", "#gravar-composicoes-insumo-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoIC = $("#codigo-insumo-preenchido-composicao-reserva").val();
  let recebeNomeIC = $("#nome-insumo-composicao-reserva").val();
  let recebeSUMIC = $("#sigla-um-insumo-composicao-reserva").val();
  let recebeQuantidadeIC = $("#quantidade-insumos-composicao-reserva").val();
  let recebePUIC = $("#pu-insumos-composicao-reserva").val();
  let recebeDPIC = $("#dp-insumos-composicao-reserva").val();

  let recebePUICCortado = recebePUIC.split("R$");

  let recebePUICNumerico = recebePUICCortado[1];

  let recebePUICFinalNumerico = recebePUICNumerico.replace(/,/g, ".");

  let puicString = recebePUICFinalNumerico.replace(/\.(?=[^.]*$)/, "TEMP");

  // Remover todos os outros pontos
  puicString = puicString.replace(/\./g, "");

  // Substituir o caractere temporário pelo ponto decimal
  let puicDecimalString = puicString.replace("TEMP", ".");

  // Converter para número decimal
  let puicDecimal = parseFloat(puicDecimalString);

  valoresCodigoICGravar.push(recebeCodigoIC);
  valoresNomeICGravar.push(recebeNomeIC);
  valoresSUMICGravar.push(recebeSUMIC);
  valoresQuantidadeICGravar.push(recebeQuantidadeIC);
  valoresPUICGravar.push(puicDecimal);
  valoresDataPICGravar.push(recebeDPIC);

  // let recebeDescricaoDIC = $("#descricao-detalhe-insumo-composicao").val();
  // recebeInformacaoDIC = recebeDescricaoDIC;

  // let recebeCodigoDIC = $("#codigo-detalhe-insumo-composicao").val();

  //let recebeInformacaoDIC = "";

  let recebeTotalIC = recebeQuantidadeIC * puicDecimal;

  valoresTotalICGravar.push(recebeTotalIC);

  let recebePUICConvertido = parseFloat(puicDecimal);

  //let recebeQuantidadeICConvertido = parseInt(recebeQuantidadeIC);

  valoresPUIC.push(recebePUICConvertido);

  // let recebeTabelaComposicoes = document.querySelector(
  //   "#registros-composicoes"
  // );

  // let recebeTotalComposicaoString = recebeTotalIC.toString();

  // let recebeTotalPUICBR = "R$" + recebeTotalComposicaoString.replace(".", ",");

  // let recebePrecoUnitarioIString = puicDecimal.toString();

  // let recebePrecoUnitarioIBR =
  //   "R$" + recebePrecoUnitarioIString.replace(".", ",");

  console.log(window.recebe_codigo_servico_registrado);

  if (window.recebe_codigo_servico_registrado > 0) {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
        processo_composicao_reserva: "inserir_composicao_insumo_reserva",
        // valor_registros_insumos_reserva: somente_valores_nao_repetidos,
        valor_descricao_composicao_insumo: recebeNomeIC,
        valor_sigla_unidade_medida_composicao_insumo: recebeSUMIC,
        valor_quantidade_composicao_insumo: recebeQuantidadeIC,
        valor_preco_unitario_composicao_insumo: puicDecimal,
        valor_total_composicao_insumo: recebeTotalIC,
        valor_data_composicao_insumo: recebeDPIC,
        valor_codigo_ic: recebeCodigoIC,
        valor_codigo_servico_registrado: window.recebe_codigo_servico_registrado,
      }),
      success: function (retorno_insumo) {
        debugger;
        console.log(retorno_insumo);
        if (retorno_insumo.length > 0) {
          // for (
          //   let valores_insumo_composicao = 0;
          //   valores_insumo_composicao < retorno_insumo.length;
          //   valores_insumo_composicao++
          // ) {
          //   valores_composicao = {
          //     "codigo_gravado_composicao_insumo":
          //       retorno_insumo[valores_insumo_composicao],
          //     "codigo_insumo_composicao":valoresCodigoICGravar[valores_insumo_composicao],
          //     "descricao_insumo_composicao":valoresNomeICGravar[valores_insumo_composicao],
          //     "sigla_unidade_medida_insumo_composicao":valoresSUMICGravar[valores_insumo_composicao],
          //     "quantidade_insumo_composicao":valoresQuantidadeICGravar[valores_insumo_composicao],
          //     "preco_unitario_insumo_composicao":valoresPUICGravar[valores_insumo_composicao],
          //     "preco_total_insumo_composicao":valoresTotalICGravar[valores_insumo_composicao]
          //   };

          //   valoresCodigoComposicaoInsumoServicosGravados.push(
          //     valores_composicao
          //   );
          // }

          // for (
          //   let index = 0;
          //   index < valoresCodigoComposicaoInsumoServicosGravados.length;
          //   index++
          // ) {
          //   console.log(
          //     valoresCodigoComposicaoInsumoServicosGravados[index]["codigo_gravado_composicao_insumo"]
          //   );
          // }

          $("#corpo-mensagem-composicao-inserida-reserva").html(
            "Composição insumo inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida-reserva").show();
          $("#exibi-mensagem-composicao-inserida-reserva").fadeOut(4000);

          valoresCodigoICGravar.length = 0;
          valoresNomeICGravar.length = 0;
          valoresQuantidadeICGravar.length = 0;
          valoresSUMICGravar.length = 0;
          valoresPUICGravar.length = 0;
          valoresTotalICGravar.length = 0;
          valoresDataPICGravar.length = 0;

          //valores_insumo += {"tipo_composicao":"insumo"};
          // for (let codigoic = 0; codigoic < valoresCodigoICGravar.length; codigoic++) {
          //   valores_insumo += {"codigo_insumoc":valoresCodigoICGravar[codigoic]};
          // }

          // for (let codigos_banco_ic = 0; codigos_banco_ic < valoresNomeICDescricaoID.length; codigos_banco_ic++) {
          //   console.log(retorno[codigos_banco_ic]);

          //   valores_insumo = {
          //     "tipo_composicao": "insumo", "codigo_ic": valoresCodigoISC[codigos_banco_ic], "nome": valoresNomeICDescricaoID[codigos_banco_ic],
          //     "codigo_detalhe": valoresCodigoDIC[codigos_banco_ic], "descricao_detalhe_ic": valoresNomeICDescricaoID[codigos_banco_ic], "unidade": valoresSUMIC[codigos_banco_ic],
          //     "quantidade": valoresQuantidadeIC[codigos_banco_ic], "preco_unitario": valoresPrecoUnitarioCI[codigos_banco_ic],
          //     "total_composicao": valoresTotalIC[codigos_banco_ic]
          //   };
          //   repopularComposicaoIS.push(valores_insumo);
          // }

          //console.log(repopularComposicaoIS);

          montaTabelaInsumosComposicao();

          // let somaTotalComposicao = valoresTotalICGravar.reduce(
          //   (acumuladorTotal, valorAtual) => {
          //     return acumuladorTotal + valorAtual;
          //   },
          //   0
          // );

          // guarda_valor_total_ci = somaTotalComposicao;

          // let recebeTotalComposicaoString = somaTotalComposicao.toString();

          // let recebeValorTotalComposicaoBR =
          //   "R$" + recebeTotalComposicaoString.replace(".", ",");

          // console.log(recebeValorTotalComposicaoBR); // Saída: 15

          // $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);

          // $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
          $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
          "Falha ao inserir composição insumo" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
        $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
        valor_descricao_composicao_insumo: recebeNomeIC,
        valor_sigla_unidade_medida_composicao_insumo: recebeSUMIC,
        valor_quantidade_composicao_insumo: recebeQuantidadeIC,
        valor_preco_unitario_composicao_insumo: puicDecimal,
        valor_total_composicao_insumo: recebeTotalIC,
        valor_data_composicao_insumo: recebeDPIC,
        valor_codigo_ic: recebeCodigoIC,
        valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
        processo_composicao_reserva: "inserir_composicao_insumo_reserva",
      }),
      success: function (retorno) {
        debugger;
        console.log(retorno);
        if (retorno.length > 0) {
          $("#corpo-mensagem-composicao-inserida-reserva").html(
            "Composição insumo inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida-reserva").show();
          $("#exibi-mensagem-composicao-inserida-reserva").fadeOut(4000);

          // valores_insumo += {"tipo_composicao":"insumo"};
          // for (let codigoic = 0; codigoic < valoresCodigoICGravar.length; codigoic++) {
          //   valores_insumo += {"codigo_insumoc":valoresCodigoICGravar[codigoic]};
          // }

          // for (let codigos_banco_ic = 0; codigos_banco_ic < valoresNomeICDescricaoID.length; codigos_banco_ic++) {
          //   console.log(retorno[codigos_banco_ic]);

          //   valores_insumo = {
          //     "tipo_composicao": "insumo", "codigo_ic": valoresCodigoISC[codigos_banco_ic], "nome": valoresNomeICDescricaoID[codigos_banco_ic],
          //     "codigo_detalhe": valoresCodigoDIC[codigos_banco_ic], "descricao_detalhe_ic": valoresNomeICDescricaoID[codigos_banco_ic], "unidade": valoresSUMIC[codigos_banco_ic],
          //     "quantidade": valoresQuantidadeIC[codigos_banco_ic], "preco_unitario": valoresPrecoUnitarioCI[codigos_banco_ic],
          //     "total_composicao": valoresTotalIC[codigos_banco_ic]
          //   };
          //   repopularComposicaoIS.push(valores_insumo);
          // }

          //console.log(repopularComposicaoIS);

          valoresCodigoICGravar.length = 0;
          valoresNomeICGravar.length = 0;
          valoresQuantidadeICGravar.length = 0;
          valoresPUICGravar.length = 0;
          valoresTotalICGravar.length = 0;
          valoresDataPICGravar.length = 0;

          montaTabelaInsumosComposicao();

          let somaTotalComposicao = valoresTotalICGravar.reduce(
            (acumuladorTotal, valorAtual) => {
              return acumuladorTotal + valorAtual;
            },
            0
          );

          guarda_valor_total_ci = somaTotalComposicao;

          let recebeTotalComposicaoString = somaTotalComposicao.toString();

          let recebeValorTotalComposicaoBR =
            "R$" + recebeTotalComposicaoString.replace(".", ",");

          console.log(recebeValorTotalComposicaoBR); // Saída: 15

          $("#total-composicao-reserva").html("Total " + recebeValorTotalComposicaoBR);

          $("#pu-servico-composicao-reserva").val(recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
          $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
          "Falha ao inserir composição insumo" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
        $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#gravar-composicoes-servico-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoSC = $("#codigo-servico-preenchido-composicao-reserva").val();
  let recebeNomeSC = $("#nome-servico-composicao-reserva").val();
  let recebeSUMSC = $("#sigla-um-servico-composicao-reserva").val();
  let recebeQuantidadeSC = $("#quantidade-servico-composicao-reserva").val();
  let recebePUSC = $("#pu-servico-composicao-reserva").val();

  let puscDecimal = "";
  let recebeTotalSC = "";
  let recebeTotalComposicaoSString = "";
  let recebeTotalComposicaoSBR = "";

  if (recebePUSC != "") {
    let recebePUSCCortado = recebePUSC.split("R$");

    let recebePUSCNumerico = recebePUSCCortado[1];

    let recebePUSCFinalNumerico = recebePUSCNumerico.replace(/,/g, ".");

    let puscString = recebePUSCFinalNumerico.replace(/\.(?=[^.]*$)/, "TEMP");

    // Remover todos os outros pontos
    puscString = puscString.replace(/\./g, "");

    // Substituir o caractere temporário pelo ponto decimal
    let puscDecimalString = puscString.replace("TEMP", ".");

    // Converter para número decimal
    puscDecimal = parseFloat(puscDecimalString);

    recebeTotalSC = recebeQuantidadeSC * puscDecimal;

    //recebeTotalPUSCBR = recebeTotalSC;
    recebeTotalComposicaoSString = recebeTotalSC.toString();

    recebeTotalComposicaoSBR =
      "R$" + recebeTotalComposicaoSString.replace(".", ",");

    valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
  } else {
    recebeTotalComposicaoSBR = "R$" + 0;
    valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
    puscDecimal = 0;

    recebeTotalSC = 0;
  }

  // valoresCodigoSCGravar.push(recebeCodigoSC);
  // valoresNomeSCGravar.push(recebeNomeSC);
  // valoresSUMSCGravar.push(recebeSUMSC);
  // valoresQuantidadeSCGravar.push(recebeQuantidadeSC);
  // valoresPUSCGravar.push(puscDecimal);
  // valoresTotalSCGravar.push(recebeTotalSC);

  let recebePrecoUnitarioCString = puscDecimal.toString();

  let recebePrecoUnitarioCBR =
    "R$" + recebePrecoUnitarioCString.replace(".", ",");

  valoresPrecoUnitarioSC.push(recebePrecoUnitarioCBR);

  if (window.recebe_codigo_servico_registrado > 0) {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
        processo_composicao_reserva: "inserir_composicao_servico_reserva",
        // valor_registros_insumos_reserva: somente_valores_nao_repetidos,
        // valor_descricao_composicao_insumo: valoresNomeICGravar,
        valor_descricaosc: recebeNomeSC,
        valor_sumsc: recebeSUMSC,
        valor_quantidadesc: recebeQuantidadeSC,
        valor_pusc: puscDecimal,
        valor_totalsc: recebeTotalSC,
        valor_codigo_sc: recebeCodigoSC,
        valor_codigo_servico_registrado: window.recebe_codigo_servico_registrado,
      }),
      success: function (retorno_servico) {
        debugger;
        if (retorno_servico.length > 0) {
          // for (
          //   let valores_servico_composicao = 0;
          //   valores_servico_composicao < retorno_servico.length;
          //   valores_servico_composicao++
          // ) {
          //   valores_composicao = {
          //     codigo_gravado_composicao_servico:
          //       retorno_servico[valores_servico_composicao],
          //     codigo_servico_composicao:
          //       valoresCodigoSCGravar[valores_servico_composicao],
          //     descricao_servico_composicao:
          //       valoresNomeSCGravar[valores_servico_composicao],
          //     sigla_unidade_medida_servico_composicao:
          //       valoresSUMSCGravar[valores_servico_composicao],
          //     quantidade_servico_composicao:
          //       valoresQuantidadeSCGravar[valores_servico_composicao],
          //     preco_unitario_servico_composicao:
          //       valoresPUSCGravar[valores_servico_composicao],
          //     preco_total_servico_composicao:
          //       valoresTotalSCGravar[valores_servico_composicao],
          //   };
          //   valoresCodigoComposicaoInsumoServicosGravados.push(
          //     valores_composicao
          //   );

          //   // valoresCodigoComposicaoInsumoServicosGravados.push(
          //   //   retorno_servico[valores_servico_composicao]
          //   // );
          // }

          // for (
          //   let index = 0;
          //   index < valoresCodigoComposicaoInsumoServicosGravados.length;
          //   index++
          // ) {
          //   console.log(
          //     valoresCodigoComposicaoInsumoServicosGravados[index][
          //       "codigo_gravado_composicao_servico"
          //     ]
          //   );
          // }

          $("#corpo-mensagem-composicao-inserida-reserva").html(
            "Composição serviço inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida-reserva").show();
          $("#exibi-mensagem-composicao-inserida-reserva").fadeOut(4000);

          // for (let codigo_banco_sc = 0; codigo_banco_sc < retorno.length; codigo_banco_sc++) {
          //   valores_servico = {
          //     "tipo_composicao": "servico", "codigo_sc": valoresCodigoSCGravar[codigo_banco_sc], "nome": valoresNomeSCGravar[codigo_banco_sc],
          //     "unidade": valoresSUMSCGravar[codigo_banco_sc], "quantidade": valoresQuantidadeSCGravar[codigo_banco_sc], "preco_unitario": valoresPrecoUnitarioSC[codigo_banco_sc],
          //     "total_composicao": valoresTotalComposicaoSC[codigo_banco_sc]
          //   };
          //   repopularComposicaoIS.push(valores_servico);
          // }

          valoresCodigoSCGravar.length = 0;
          valoresNomeSCGravar.length = 0;
          valoresQuantidadeSCGravar.length = 0;
          valoresSUMSCGravar.length = 0;
          valoresPUSCGravar.length = 0;
          valoresTotalSCGravar.length = 0;

          montaTabelaInsumosComposicao();

          let somaTotalComposicaoS = valoresTotalSCGravar.reduce(
            (acumuladorTotal, valorAtual) => {
              return acumuladorTotal + valorAtual;
            },
            0
          );

          let total_composicoes = guarda_valor_total_ci + somaTotalComposicaoS;

          let recebeTotalComposicaoString = total_composicoes.toString();

          let recebeValorTotalComposicaoBR =
            "R$" + recebeTotalComposicaoString.replace(".", ",");

          $("#total-composicao-reserva").html("");
          $("#total-composicao-reserva").html("Total " + recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
          $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
          "Falha ao inserir composição serviço" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
        $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
        valor_descricaosc: recebeNomeSC,
        valor_sumsc: recebeSUMSC,
        valor_quantidadesc: recebeQuantidadeSC,
        valor_pusc: puscDecimal,
        valor_totalsc: recebeTotalSC,
        valor_codigo_sc: recebeCodigoSC,
        valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
        processo_composicao_reserva: "inserir_composicao_servico_reserva",
      }),
      success: function (retorno) {
        debugger;
        if (retorno.length > 0) {
          $("#corpo-mensagem-composicao-inserida-reserva").html(
            "Composição serviço inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida-reserva").show();
          $("#exibi-mensagem-composicao-inserida-reserva").fadeOut(4000);

          // for (let codigo_banco_sc = 0; codigo_banco_sc < retorno.length; codigo_banco_sc++) {
          //   valores_servico = {
          //     "tipo_composicao": "servico", "codigo_sc": valoresCodigoSCGravar[codigo_banco_sc], "nome": valoresNomeSCGravar[codigo_banco_sc],
          //     "unidade": valoresSUMSCGravar[codigo_banco_sc], "quantidade": valoresQuantidadeSCGravar[codigo_banco_sc], "preco_unitario": valoresPrecoUnitarioSC[codigo_banco_sc],
          //     "total_composicao": valoresTotalComposicaoSC[codigo_banco_sc]
          //   };
          //   repopularComposicaoIS.push(valores_servico);
          // }

          valoresCodigoSCGravar.length = 0;
          valoresNomeSCGravar.length = 0;
          valoresQuantidadeSCGravar.length = 0;
          valoresSUMSCGravar.length = 0;
          valoresPUSCGravar.length = 0;
          valoresTotalSCGravar.length = 0;

          montaTabelaInsumosComposicao();

          let somaTotalComposicaoS = valoresTotalSCGravar.reduce(
            (acumuladorTotal, valorAtual) => {
              return acumuladorTotal + valorAtual;
            },
            0
          );

          let total_composicoes = guarda_valor_total_ci + somaTotalComposicaoS;

          let recebeTotalComposicaoString = total_composicoes.toString();

          let recebeValorTotalComposicaoBR =
            "R$" + recebeTotalComposicaoString.replace(".", ",");

          $("#total-composicao-reserva").html("");
          $("#total-composicao-reserva").html("Total " + recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
          $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao-reserva").html(
          "Falha ao inserir composição serviço" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao-reserva").show();
        $("#exibi-mensagem-falha-inserir-composicao-reserva").fadeOut(4000);
      },
    });
  }
});

let contagem_linha_insumos_composicao_opcoes_reserva = 1;

function montaTabelaInsumosComposicao() {
  debugger;

  if (
    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecificoReserva ||
    recebeVerificacaoBooleanoServicoComposicaoServicoEspecificoReserva
  ) {
    if (recebeCodigoServicoInsumoInclusoComposicaoInclusa > 0) {
      $.ajax({
        url: "../../API/ComposicaoReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao_reserva: "buscar_composicao_insumo_servico_reserva_alteracao",
          valor_codigo_busca_insumo_servico_reserva_alteracao:
            recebeCodigoServicoInsumoInclusoComposicaoInclusa,
        },
        success: function (retorno_composicao) {
          debugger;

          $("#registros-composicoes-servico-especifico-reserva").html("");

          let recebeTabelaComposicoesEspeficica = document.querySelector(
            "#registros-composicoes-servico-especifico-reserva"
          );

          let contagem_linha_composicao_opcoes = 1;

          valoresTotalISC.length = 0;

          if (retorno_composicao.length > 0) {
            for (
              let valores = 0;
              valores < retorno_composicao.length;
              valores++
            ) {
              recebeCodigoInsumoServicoComposicao = "";

              if (
                retorno_composicao[valores].codigo_composicao_insumos_reserva != null
              ) {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_insumos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                // recebeCodigoInsumoServicoComposicaoAlteracao =
                //   "<td>" +
                //   "<a href='#' data-id=" +
                //   retorno_composicao[valores]["codigo_composicao"] +
                //   " data-codigo-composicao-insumo=" +
                //   retorno_composicao[valores].codigo_composicao_insumos +
                //   " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                //   "</td>";

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos_reserva +
                  " id='alterarComposicaoServicoEspecificoReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos_reserva +
                  " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              } else {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_servicos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                // recebeCodigoInsumoServicoComposicaoAlteracao =
                //   "<td>" +
                //   "<a href='#' data-id=" +
                //   retorno_composicao[valores]["codigo_composicao"] +
                //   " data-codigo-composicao-servico=" +
                //   retorno_composicao[valores].codigo_composicao_servicos +
                //   " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                //   "</td>";

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-servico=" +
                  retorno_composicao[valores].codigo_composicao_servicos_reserva +
                  " id='alterarComposicaoServicoEspecificoReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                // recebeCodigoInsumosServicoComposicaoExcluir =
                //   "<td>" +
                //   "<a href='#' data-id=" +
                //   retorno_composicao[valores]["codigo_composicao_reserva"] +
                //   " data-codigo-composicao-insumo=" +
                //   retorno_composicao[valores].codigo_composicao_servicos_reserva +
                //   " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                //   "</td>";

                // recebeCodigoComposicaoCustoServico =
                //   "<td>" +
                //   "<a href='#' data-codigo-servico=" +
                //   retorno_composicao[valores]["codigo_composicao_servicos"] +
                //   " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                //   "</td>";
                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              }

              recebeTabelaComposicoesEspeficica.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["descricao_composicao_reserva"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["unidade_composicao_reserva"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao_reserva"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeTotalInsumoServicoComposicaoBR +
                "</td>" +
                "<td>" +
                recebeCodigoInsumoServicoComposicaoAlteracao +
                // recebeCodigoComposicaoCustoServico +
                // recebeCodigoInsumosServicoComposicaoExcluir +
                "</tr>";

              // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
              //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
              //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
              // } else {
              //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
              //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
              // }
            }

            contagem_linha_composicao_opcoes++;

            $("#registros-composicoes-servico-especifico-reserva").append(
              recebeTabelaComposicoesEspeficica
            );

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao-servico-especifico-reserva tbody tr"
            ).length;
            $("#total-registros-composicao-servico-especifico-reserva").html(
              "Quantidade de registros:" + recebeLinhasTRC
            );

            let somaTotalComposicao = valoresTotalISC.reduce(
              (acumuladorTotal, valorAtual) => {
                return acumuladorTotal + valorAtual;
              },
              0
            );

            guarda_valor_total_ci = somaTotalComposicao;

            let recebeTotalComposicaoString = somaTotalComposicao.toString();

            let recebeValorTotalComposicaoBR =
              "R$" + recebeTotalComposicaoString.replace(".", ",");

            console.log(recebeValorTotalComposicaoBR); // Saída: 15

            $("#total-composicao-servico-especifico-reserva").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-insumos-composicao-servico-especifico-reserva").val(
              recebeValorTotalComposicaoBR
            );
          } else {
            // $("#corpo-mensagem-falha-ao-buscar-composicao-modal-servico-reserva").html(
            //   "Erro ao buscar composição:" + retorno_composicao
            // );
            // $("#exibi-mensagem-falha-ao-buscar-composicao").show();
            // $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
            $("#registros-composicoes-servico-especifico-reserva").append("");
            $("#registros-composicoes-servico-especifico-reserva").append("Nenhum registro localizado");
          }
        },
        error: function (xhr, status, error) {
          $("#exibi-mensagem-falha-ao-buscar-composicao").html(
            "Erro ao buscar composição:" + error
          );
          $("#exibi-mensagem-falha-ao-buscar-composicao").show();
          $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
        },
      });
    } else {
      $.ajax({
        url: "../../API/ComposicaoAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
          valor_codigo_busca_insumos_servicos_alteracao:
            codigo_servicos_alteracao_todo,
        },
        success: function (retorno_composicao) {
          debugger;

          $("#registros-composicoes-servico-especifico").html("");

          let recebeTabelaComposicoesEspeficica = document.querySelector(
            "#registros-composicoes-servico-especifico"
          );

          let contagem_linha_composicao_opcoes = 1;

          valoresTotalISC.length = 0;

          if (retorno_composicao.length > 0) {
            for (
              let valores = 0;
              valores < retorno_composicao.length;
              valores++
            ) {
              recebeCodigoInsumoServicoComposicao = "";

              if (
                retorno_composicao[valores].codigo_composicao_insumos != null
              ) {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_insumos;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos +
                  " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos +
                  " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                if (
                  retorno_composicao[valores].preco_unitario_composicao != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              } else {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_servicos;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-servico=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico =
                  "<td>" +
                  "<a href='#' data-codigo-servico=" +
                  retorno_composicao[valores]["codigo_composicao_servicos_reserva"] +
                  " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                  "</td>";
                if (
                  retorno_composicao[valores].preco_unitario_composicao != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              }

              recebeTabelaComposicoesEspeficica.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["descricao_composicao"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["unidade_composicao"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeTotalInsumoServicoComposicaoBR +
                "</td>" +
                "<td>" +
                recebeCodigoInsumoServicoComposicaoAlteracao +
                // recebeCodigoComposicaoCustoServico +
                // recebeCodigoInsumosServicoComposicaoExcluir +
                "</tr>";

              // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
              //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
              //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
              // } else {
              //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
              //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
              // }
            }

            contagem_linha_composicao_opcoes++;

            $("#registros-composicoes-servico-especifico").append(
              recebeTabelaComposicoesEspeficica
            );

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao tbody tr"
            ).length;
            $("#total-registros-composicao-servico-especifico").html(
              "Quantidade de registros:" + recebeLinhasTRC
            );

            let somaTotalComposicao = valoresTotalISC.reduce(
              (acumuladorTotal, valorAtual) => {
                return acumuladorTotal + valorAtual;
              },
              0
            );

            guarda_valor_total_ci = somaTotalComposicao;

            let recebeTotalComposicaoString = somaTotalComposicao.toString();

            let recebeValorTotalComposicaoBR =
              "R$" + recebeTotalComposicaoString.replace(".", ",");

            console.log(recebeValorTotalComposicaoBR); // Saída: 15

            $("#total-composicao-servico-especifico").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-servico-composicao-servico-especifico").val(
              recebeValorTotalComposicaoBR
            );
          } else {
            $("#exibi-mensagem-falha-ao-buscar-composicao").html(
              "Erro ao buscar composição:" + retorno_composicao
            );
            $("#exibi-mensagem-falha-ao-buscar-composicao").show();
            $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
          }
        },
        error: function (xhr, status, error) {
          $("#exibi-mensagem-falha-ao-buscar-composicao").html(
            "Erro ao buscar composição:" + error
          );
          $("#exibi-mensagem-falha-ao-buscar-composicao").show();
          $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
        },
      });
    }
  } else {
    if (window.recebe_codigo_servico_registrado > 0) {
      $.ajax({
        url: "../../API/ComposicaoReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao_reserva: "buscar_composicao_insumo_servico_reserva_alteracao",
          valor_codigo_busca_insumo_servico_reserva_alteracao:
            window.recebe_codigo_servico_registrado,
        },
        success: function (retorno_composicao) {
          debugger;

          $("#registros-composicoes-reserva").html("");

          let recebeTabelaComposicoes = document.querySelector(
            "#registros-composicoes-reserva"
          );

          let contagem_linha_composicao_opcoes = 1;

          valoresTotalISC.length = 0;

          if (retorno_composicao.length > 0) {
            for (
              let valores = 0;
              valores < retorno_composicao.length;
              valores++
            ) {
              recebeCodigoInsumoServicoComposicao = "";

              if (
                retorno_composicao[valores].codigo_composicao_insumos_reserva != null
              ) {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_insumos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");

                  //console.log(recebePrecoUnitarioInsumoBR);

                  recebeCodigoInsumoServicoComposicaoAlteracao =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-insumo=" +
                    retorno_composicao[valores].codigo_composicao_insumos_reserva +
                    " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                    "</td>";

                  recebeCodigoInsumosServicoComposicaoExcluir =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-insumo=" +
                    retorno_composicao[valores].codigo_composicao_insumos_reserva +
                    " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";

                  recebeCodigoComposicaoCustoServico = "";
                }
              } else {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_servicos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");

                  recebeCodigoInsumoServicoComposicaoAlteracao =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-servico=" +
                    retorno_composicao[valores].codigo_composicao_servicos_reserva +
                    " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                    "</td>";
                  recebeCodigoInsumosServicoComposicaoExcluir =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-servico=" +
                    retorno_composicao[valores].codigo_composicao_servicos_reserva +
                    " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";
                }
              }

              recebeTabelaComposicoes.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["descricao_composicao_reserva"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["unidade_composicao_reserva"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao_reserva"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeTotalInsumoServicoComposicaoBR +
                "</td>" +
                recebeCodigoInsumoServicoComposicaoAlteracao +
                recebeCodigoInsumosServicoComposicaoExcluir +
                // "<td>" +
                // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                // "</td>" +
                // "<td>" +
                // "<a href='#' data-id=" +
                // retorno_composicao[valores]["codigo_composicao"] +
                // "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                // "</td>" +
                "</tr>";

              // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
              //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
              //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
              // } else {
              //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
              //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
              // }
            }

            contagem_linha_composicao_opcoes++;

            $("#registros-composicoes-reserva").append(recebeTabelaComposicoes);

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao-reserva tbody tr"
            ).length;
            $("#total-registros-composicao-reserva").html(
              "Quantidade de registros:" + recebeLinhasTRC
            );

            let somaTotalComposicao = valoresTotalISC.reduce(
              (acumuladorTotal, valorAtual) => {
                return acumuladorTotal + valorAtual;
              },
              0
            );

            guarda_valor_total_ci = somaTotalComposicao;

            let recebeTotalComposicaoString = somaTotalComposicao.toString();

            let recebeValorTotalComposicaoBR =
              "R$" + recebeTotalComposicaoString.replace(".", ",");

            console.log(recebeValorTotalComposicaoBR); // Saída: 15

            $("#total-composicao-reserva").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-servico-composicao-reserva").val(recebeValorTotalComposicaoBR);
          } else {
            $("#registros-composicoes-reserva").html("");
            $("#registros-composicoes-reserva").html("<td colspan='6' style='text-align:center;'></td>");
            // $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").html(
            //   "Erro ao buscar composição:" + retorno_composicao
            // );
            // $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").show();
            // $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").fadeOut(4000);
          }
        },
        error: function (xhr, status, error) {
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").html(
            "Erro ao buscar composição:" + error
          );
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").show();
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").fadeOut(4000);
        },
      });
    } else if (codigo_servicos_alteracao_todo > 0) {
      $.ajax({
        // url: "../../API/ComposicaoAPI.php",
        // type: "get",
        // dataType: "json",
        // data: {
        //   processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
        //   valor_codigo_busca_insumos_servicos_alteracao:
        //     codigo_servicos_alteracao_todo,

        url: "../../API/ComposicaoReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao_reserva: "buscar_composicao_insumo_servico_reserva_alteracao",
          valor_codigo_busca_insumo_servico_reserva_alteracao:
            codigo_servicos_alteracao_todo,
        },
        success: function (retorno_composicao) {
          debugger;

          $("#registros-composicoes-reserva").html("");

          let recebeTabelaComposicoes = document.querySelector(
            "#registros-composicoes-reserva"
          );

          let contagem_linha_composicao_opcoes = 1;

          valoresTotalISC.length = 0;

          if (retorno_composicao.length > 0) {
            for (
              let valores = 0;
              valores < retorno_composicao.length;
              valores++
            ) {
              recebeCodigoInsumoServicoComposicao = "";

              if (
                retorno_composicao[valores].codigo_composicao_insumos_reserva != null
              ) {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_insumos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos_reserva +
                  " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos_reserva +
                  " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico = "";

                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              } else {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_servicos_reserva;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-servico=" +
                  retorno_composicao[valores].codigo_composicao_servicos_reserva +
                  " id='alterarComposicaoEspecificaReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao_reserva"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_servicos_reserva +
                  " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico =
                  "<td>" +
                  "<a href='#' data-codigo-servico=" +
                  retorno_composicao[valores]["codigo_composicao_servicos_reserva"] +
                  " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                  "</td>";
                if (
                  retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                ) {
                  let recebeQuantidade =
                    retorno_composicao[valores].quantidade_composicao_reserva;
                  let recebeTotalISC =
                    recebeQuantidade *
                    retorno_composicao[valores].preco_unitario_composicao_reserva;
                  valoresTotalISC.push(recebeTotalISC);

                  recebePrecoUnitarioInsumoServicoString =
                    retorno_composicao[
                      valores
                    ].preco_unitario_composicao_reserva.toString();
                  recebePrecoUnitarioInsumoServicoBR =
                    "R$" +
                    recebePrecoUnitarioInsumoServicoString.replace(".", ",");

                  recebeTotalInsumoServicoComposicaoString =
                    retorno_composicao[valores].total_composicao_reserva.toString();

                  recebeTotalInsumoServicoComposicaoBR =
                    "R$" +
                    recebeTotalInsumoServicoComposicaoString.replace(".", ",");
                }
              }

              recebeTabelaComposicoes.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["descricao_composicao_reserva"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["unidade_composicao_reserva"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao_reserva"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes_reserva +
                "'>" +
                recebeTotalInsumoServicoComposicaoBR +
                "</td>" +
                "<td>" +
                recebeCodigoInsumoServicoComposicaoAlteracao +
                recebeCodigoComposicaoCustoServico +
                recebeCodigoInsumosServicoComposicaoExcluir +
                "</tr>";

              // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
              //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
              //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
              // } else {
              //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
              //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
              //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
              //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
              //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
              //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
              // }
            }

            contagem_linha_composicao_opcoes++;

            $("#registros-composicoes-reserva").append(recebeTabelaComposicoes);

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao-reserva tbody tr"
            ).length;
            $("#total-registros-composicao-reserva").html(
              "Quantidade de registros:" + recebeLinhasTRC
            );

            let somaTotalComposicao = valoresTotalISC.reduce(
              (acumuladorTotal, valorAtual) => {
                return acumuladorTotal + valorAtual;
              },
              0
            );

            guarda_valor_total_ci = somaTotalComposicao;

            let recebeTotalComposicaoString = somaTotalComposicao.toString();

            let recebeValorTotalComposicaoBR =
              "R$" + recebeTotalComposicaoString.replace(".", ",");

            console.log(recebeValorTotalComposicaoBR); // Saída: 15

            $("#total-composicao-reserva").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-servico-composicao-reserva").val(recebeValorTotalComposicaoBR);
          } else {
            $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").html(
              "Erro ao buscar composição:" + retorno_composicao
            );
            $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").show();
            $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").fadeOut(4000);
          }
        },
        error: function (xhr, status, error) {
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").html(
            "Erro ao buscar composição:" + error
          );
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").show();
          $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").fadeOut(4000);
        },
      });
    }
  }
}

$(document).on("click", "#alterarComposicaoEspecificaReserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoAlterar = $(this).data("id");
  let recebeCodigoComposicaoInsumo = $(this).data("codigo-composicao-insumo");
  let recebeCodigoComposicaoServico = $(this).data("codigo-composicao-servico");

  if (recebeCodigoComposicaoInsumo != undefined) {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao: recebeCodigoComposicaoAlterar,
        valor_codigo_composicao_insumo_composicao: recebeCodigoComposicaoInsumo,
        processo_composicao_reserva: "buscar_composicao_especifica_alteracao_reserva",
      },
      success: function (retorno_composicao) {
        debugger;
        console.log(retorno_composicao);

        if (retorno_composicao.length > 0) {
          for (
            let valores_insumo = 0;
            valores_insumo < retorno_composicao.length;
            valores_insumo++
          ) {
            if (
              retorno_composicao[valores_insumo].codigo_composicao_insumos_reserva != ""
            ) {
              $("#codigo-insumo-preenchido-composicao-reserva").val(
                retorno_composicao[valores_insumo].codigo_composicao_insumos_reserva
              );
              $("#nome-insumo-composicao-reserva").val(
                retorno_composicao[valores_insumo].descricao_composicao_reserva
              );
              $("#sigla-um-insumo-composicao-reserva").val(
                retorno_composicao[valores_insumo].unidade_composicao_reserva
              );
              $("#descricao-um-insumo-composicao").val(
                retorno_composicao[valores_insumo].descricao_unidade_medida_insumo_reserva
              );
              $("#quantidade-insumos-composicao").val(
                retorno_composicao[valores_insumo].quantidade_composicao_reserva
              );

              // Aplica a máscara primeiro (executado apenas uma vez, geralmente no `$(document).ready()`)
              $("#pu-insumos-composicao-reserva").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              // Quando for atribuir o valor:
              let preco = parseFloat(retorno_composicao[valores_insumo].preco_unitario_composicao_reserva || 0);
              $("#pu-insumos-composicao-reserva").val(preco).maskMoney('mask');

              // $("#pu-insumos-composicao").val(
              //   retorno_composicao[valores_insumo].preco_unitario_composicao
              // );

              // $("#pu-insumos-composicao").maskMoney({
              //   prefix: "R$ ",
              //   thousands: ".",
              //   decimal: ",",
              //   precision: 4,
              // });


              $("#dp-insumos-composicao-reserva").val(
                retorno_composicao[valores_insumo].data_composicao_reserva
              );

              $("#codigo-composicao-insumo-alterar-reserva").val(
                retorno_composicao[valores_insumo].codigo_composicao_reserva
              );

              $("#titulo-informacoes-detalhes-insumo-composicao-reserva").hide();
              $("#informacoes-detalhes-insumo-composicao-reserva").hide();
              $("#codigo-insumo-preenchido-composicao-reserva").prop("disabled", true);
              $("#nome-insumo-composicao-reserva").prop("disabled", true);

              $("#busca-insumo-composicao-rapido-reserva").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              let elementoBotaoAlterarInsumosComposicao = $(
                "[name='cadastrar_composicoes_insumo']"
              );
              $(elementoBotaoAlterarInsumosComposicao).attr(
                "id",
                "editar-composicao-insumo-reserva"
              );
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
        ).fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao: recebeCodigoComposicaoAlterar,
        valor_codigo_composicao_servico_composicao:
          recebeCodigoComposicaoServico,
        processo_composicao_reserva: "buscar_composicao_especifica_alteracao_reserva",
      },
      success: function (retorno_composicao) {
        debugger;
        console.log(retorno_composicao);

        if (retorno_composicao.length > 0) {
          for (
            let valores_servico = 0;
            valores_servico < retorno_composicao.length;
            valores_servico++
          ) {
            if (
              retorno_composicao[valores_servico].codigo_composicao_servicos_reserva !=
              ""
            ) {
              let recebePrecoUnitarioServicoComposicaoString =
                retorno_composicao[
                  valores_servico
                ].preco_unitario_composicao_reserva.toString();

              let recebePrecoUnitarioServicoComposicaoBR =
                "R$" +
                recebePrecoUnitarioServicoComposicaoString.replace(".", ",");

              $("#codigo-servico-preenchido-composicao-reserva").val(
                retorno_composicao[valores_servico].codigo_composicao_servicos_reserva
              );
              $("#nome-servico-composicao-reserva").val(
                retorno_composicao[valores_servico].descricao_composicao_reserva
              );
              $("#sigla-um-servico-composicao-reserva").val(
                retorno_composicao[valores_servico].unidade_composicao_reserva
              );
              $("#descricao-um-servico-composicao-reserva").val(
                retorno_composicao[valores_servico]
                  .descricao_unidade_medida_servicos_reserva
              );
              $("#quantidade-servico-composicao-reserva").val(
                retorno_composicao[valores_servico].quantidade_composicao_reserva
              );
              $("#pu-servico-composicao-reserva").val(
                recebePrecoUnitarioServicoComposicaoBR
              );
              $("#codigo-servico-composicao-alterar-reserva").val(
                retorno_composicao[valores_servico].codigo_composicao_reserva
              );
              $("#codigo-servico-preenchido-composicao-reserva").prop("disabled", true);
              $("#nome-servico-composicao-reserva").prop("disabled", true);

              $("#busca-servico-composicao-rapido-reserva").prop("disabled", true);
              $("#busca-um-servico-composicao-rapido-reserva").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              $("#pu-servico-composicao-reserva").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
              });

              $("#pu-servico-composicao-reserva").prop("disabled", false);

              let elementoBotaoAlterarServicoComposicao = $(
                "[name='cadastrar_composicoes_servico']"
              );
              $(elementoBotaoAlterarServicoComposicao).attr(
                "id",
                "editar-composicao-servico-reserva"
              );

              //preparaValorBRPrecoServico(e);
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"
        ).fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#editar-composicao-insumo-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoAlterar = $(
    "#codigo-composicao-insumo-alterar-reserva"
  ).val();
  let recebeCodigoInsumoComposicaoAlterar = $(
    "#codigo-insumo-preenchido-composicao-reserva"
  ).val();
  let recebeQuantidadeInsumoComposicaoAlterar = $(
    "#quantidade-insumos-composicao-reserva"
  ).val();
  let recebePrecoUnitarioInsumoComposicaoAlterar = $(
    "#pu-insumos-composicao-reserva"
  ).val();

  let recebePrecoUnitarioInsumoComposicaoCortado =
    recebePrecoUnitarioInsumoComposicaoAlterar.split("R$");

  let recebePrecoUnitarioInsumoComposicaoNumerico =
    recebePrecoUnitarioInsumoComposicaoCortado[1];

  let recebePrecoUnitarioInsumoComposicaoNumericoFinal =
    recebePrecoUnitarioInsumoComposicaoNumerico.replace(/,/g, ".");

  //let recebePUSCFinalNumerico = recebePUSC;

  let precoUnitarioInsumoComposicaoString =
    recebePrecoUnitarioInsumoComposicaoNumericoFinal.replace(
      /\.(?=[^.]*$)/,
      "TEMP"
    );

  // Remover todos os outros pontos
  precoUnitarioInsumoComposicaoString =
    precoUnitarioInsumoComposicaoString.replace(/\./g, "");

  // Substituir o caractere temporário pelo ponto decimal
  let precoUnitarioInsumoComposicaoDecimal =
    precoUnitarioInsumoComposicaoString.replace("TEMP", ".");

  // Converter para número decimal
  precoUnitarioInsumoComposicaoDecimal = parseFloat(
    precoUnitarioInsumoComposicaoDecimal
  );

  let recebeTotalInsumoComposicaoAlterar =
    precoUnitarioInsumoComposicaoDecimal *
    recebeQuantidadeInsumoComposicaoAlterar;
  let recebeTotalInsumoComposicaoDecimalAlterar = ajustarParaDecimal15_4(
    recebeTotalInsumoComposicaoAlterar
  );

  let recebeDataInsumoComposicaoAlterar = $("#dp-insumos-composicao-reserva").val();

  let recebePrecoUnitarioInsumoComposicaoDecimalAlterar =
    ajustarParaDecimal15_4(precoUnitarioInsumoComposicaoDecimal);

  $.ajax({
    url: "../../API/ComposicaoReservaAPI.php",
    type: "post",
    dataType: "json",
    data: JSON.stringify({
      processo_composicao_reserva: "alterar_insumo_especifico_composicao_reserva",
      valor_codigo_insumo_composicao_alterar: recebeCodigoComposicaoAlterar,
      valor_codigo_insumo_alterar: recebeCodigoInsumoComposicaoAlterar,
      valor_quantidade_insumo_composicao_alterar:
        recebeQuantidadeInsumoComposicaoAlterar,
      valor_preco_unitario_insumo_composicao_alterar:
        recebePrecoUnitarioInsumoComposicaoDecimalAlterar,
      valor_total_insumo_composicao_alterar:
        recebeTotalInsumoComposicaoDecimalAlterar,
      valor_data_insumo_composicao_alterar: recebeDataInsumoComposicaoAlterar,
      metodo: "PUT",
    }),
    success: function (retorno_insumo_composicao) {
      debugger;

      if (retorno_insumo_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada-reserva").html(
          "Insumo composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada-reserva").show();
        $("#exibi-mensagem-composicao-alterada-reserva").fadeOut(4000);

        recebeCodigoServicoInsumoInclusoComposicaoInclusa = 0;

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada-reserva").html(
          "Falha ao alterar insumo composição:" + retorno_insumo_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada-reserva").show();
        $("#exibi-mensagem-falha-composicao-alterada-reserva").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada-reserva").html(
        "Falha ao alterar insumo composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada-reserva").show();
      $("#exibi-mensagem-falha-composicao-alterada-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#editar-composicao-servico-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoServicoAlterar = $(
    "#codigo-servico-composicao-alterar-reserva"
  ).val();
  let recebeCodigoServicoComposicaoAlterar = $(
    "#codigo-servico-preenchido-composicao-reserva"
  ).val();
  let recebeQuantidadeServicoComposicaoAlterar = $(
    "#quantidade-servico-composicao-reserva"
  ).val();
  let recebePrecoUnitarioServicoComposicaoAlterar = $(
    "#pu-servico-composicao-reserva"
  ).val();

  let recebePrecoUnitarioServicoComposicaoCortado =
    recebePrecoUnitarioServicoComposicaoAlterar.split("R$");

  let recebePrecoUnitarioServicoComposicaoNumerico =
    recebePrecoUnitarioServicoComposicaoCortado[1];

  let recebePrecoUnitarioServicoComposicaoNumericoFinal =
    recebePrecoUnitarioServicoComposicaoNumerico.replace(/,/g, ".");

  //let recebePUSCFinalNumerico = recebePUSC;

  let precoUnitarioServicoComposicaoString =
    recebePrecoUnitarioServicoComposicaoNumericoFinal.replace(
      /\.(?=[^.]*$)/,
      "TEMP"
    );

  // Remover todos os outros pontos
  precoUnitarioServicoComposicaoString =
    precoUnitarioServicoComposicaoString.replace(/\./g, "");

  // Substituir o caractere temporário pelo ponto decimal
  let precoUnitarioServicoComposicaoDecimal =
    precoUnitarioServicoComposicaoString.replace("TEMP", ".");

  // Converter para número decimal
  precoUnitarioServicoComposicaoDecimal = parseFloat(
    precoUnitarioServicoComposicaoDecimal
  );

  let recebeTotalServicoComposicaoAlterar =
    precoUnitarioServicoComposicaoDecimal *
    recebeQuantidadeServicoComposicaoAlterar;

  let recebeTotalServicoComposicaoDecimalAlterar = ajustarParaDecimal15_4(
    recebeTotalServicoComposicaoAlterar
  );

  let recebePrecoUnitarioServicoComposicaoDecimalAlterar =
    ajustarParaDecimal15_4(precoUnitarioServicoComposicaoDecimal);

  $.ajax({
    url: "../../API/ComposicaoReservaAPI.php",
    type: "post",
    dataType: "json",
    data: JSON.stringify({
      processo_composicao_reserva: "alterar_servico_especifico_composicao_reserva",
      valor_codigo_servico_composicao_alterar:
        recebeCodigoComposicaoServicoAlterar,
      valor_codigo_servico_alterar: recebeCodigoServicoComposicaoAlterar,
      valor_quantidade_servico_composicao_alterar:
        recebeQuantidadeServicoComposicaoAlterar,
      valor_preco_unitario_servico_composicao_alterar:
        recebePrecoUnitarioServicoComposicaoDecimalAlterar,
      valor_total_servico_composicao_alterar:
        recebeTotalServicoComposicaoDecimalAlterar,
      metodo: "PUT",
    }),
    success: function (retorno_servico_composicao) {
      debugger;
      if (retorno_servico_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada-reserva").html(
          "Serviço composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada-reserva").show();
        $("#exibi-mensagem-composicao-alterada-reserva").fadeOut(4000);

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada-reserva").html(
          "Falha ao alterar insumo composição:" + retorno_servico_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada-reserva").show();
        $("#exibi-mensagem-falha-composicao-alterada-reserva").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada-reserva").html(
        "Falha ao alterar serviço composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada-reserva").show();
      $("#exibi-mensagem-falha-composicao-alterada-reserva").fadeOut(4000);
    },
  });
});

$(document).on("click", "#excluirComposicaoEspecificaReserva", function (event) {
  event.preventDefault();

  debugger;

  let recebeCodigoComposicaoExcluir = $(this).data("id");
  let recebeCodigoComposicaoInsumoExcluir = $(this).data(
    "codigo-composicao-insumo"
  );
  let recebeCodigoComposicaoServicoExcluir = $(this).data(
    "codigo-composicao-servico"
  );
  if (recebeCodigoComposicaoInsumoExcluir !== undefined) {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "DELETE",
      dataType: "json",
      cache: false,
      data: JSON.stringify({
        processo_composicao_reserva: "excluir_composicao_reserva",
        valor_codigo_composicao_excluir: recebeCodigoComposicaoExcluir,
      }),
      success: function (retorno_excluir_insumo) {
        debugger;

        if (retorno_excluir_insumo === "registro excluido") {
          $("#corpo-mensagem-composicao-excluida-reserva").html(
            "Insumo composição excluído com sucesso"
          );
          $("#exibi-mensagem-composicao-excluida-reserva").show();
          $("#exibi-mensagem-composicao-excluida_reserva").fadeOut(4000);

          montaTabelaInsumosComposicao();
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-excluir-composicao-reserva").html(
          "Erro ao excluir insumo composição:" + error
        );
        $("#exibi-mensagem-falha-ao-excluir-composicao-reserva").show();
        $("#exibi-mensagem-falha-ao-excluir-composicao-reserva").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "DELETE",
      dataType: "json",
      cache: false,
      data: JSON.stringify({
        processo_composicao_reserva: "excluir_composicao_reserva",
        valor_codigo_composicao_excluir: recebeCodigoComposicaoExcluir,
      }),
      success: function (retorno_excluir_insumo) {
        debugger;

        if (retorno_excluir_insumo === "registro excluido") {
          $("#corpo-mensagem-composicao-excluida-reserva").html(
            "Serviço composição excluído com sucesso"
          );
          $("#exibi-mensagem-composicao-excluida-reserva").show();
          $("#exibi-mensagem-composicao-excluida-reserva").fadeOut(4000);

          montaTabelaInsumosComposicao();
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-excluir-composicao-reserva").html(
          "Erro ao excluir serviço composição:" + error
        );
        $("#exibi-mensagem-falha-ao-excluir-composicao-reserva").show();
        $("#exibi-mensagem-falha-ao-excluir-composicao-reserva").fadeOut(4000);
      },
    });
  }
});

window.recebe_codigo_servico_visualizar_composicao;

$(document).on("click", "#visualizaComposicaoServicoEspecificoReserva", function (e) {
  e.preventDefault();

  debugger;

  verificaBuscaComposicaoInsumoServico = true;

  $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").val("");
  $("#nome-insumo-composicao-servico-especifico-reserva").val("");
  $("#sigla-um-insumo-composicao-servico-especifico-reserva").val("");
  $("#descricao-um-insumo-composicao-servico-especifico-reserva").val("");
  $("#quantidade-insumos-composicao-servico-especifico-reserva").val("");
  $("#pu-insumos-composicao-servico-especifico-reserva").val("");
  $("#dp-insumos-composicao-servico-especifico-reserva").val("");

  $("#codigo-servico-preenchido-composicao-servico-especifico-reserva").val("");
  $("#nome-servico-composicao-servico-especifico-reserva").val("");
  $("#sigla-um-servico-composicao-servico-especifico-reserva").val("");
  $("#descricao-um-servico-composicao-servico-especifico-reserva").val("");
  $("#quantidade-servico-composicao-servico-especifico-reserva").val("");
  $("#pu-servico-composicao-servico-especifico-reserva").val("");

  $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").prop(
    "disabled",
    false
  );

  $("#nome-insumo-composicao-servico-especifico-reserva").prop(
    "disabled",
    false
  );

  $("#busca-insumo-composicao-rapido-reserva").prop("disabled", false);

  $(
    "#codigo-servico-preenchido-composicao-servico-especifico-reserva"
  ).prop("disabled", false);
  $("#nome-servico-composicao-servico-especifico-reserva").prop(
    "disabled",
    false
  );

  $("#busca-servico-composicao-rapido-reserva").prop("disabled", false);
  $("#busca-um-servico-composicao-rapido-reserva").prop("disabled", false);

  $("#pu-servico-composicao-servico-especifico-reserva").prop(
    "disabled",
    true
  );

  $("[name='gravar_composicoes_insumo_servico_especifico']").attr("id", "gravar-composicoes-insumo-servico-especifico-reserva");
  $("[name='gravar_composicoes_servico_especifico']").attr("id", "gravar-composicoes-servico-especifico-reserva");

  let recebeCodigoServico = $(this).data("codigo-servico");


  if (recebeCodigoServico != "") {
    $.ajax({
      url: "../../API/ServicosReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_servico_reserva: "buscar_servico_especifico_reserva_alteracao",
        valor_codigo_busca_servicos_alteracao: recebeCodigoServico,
      },
      success: function (retorno_servicos) {
        debugger;

        //console.log(retorno_servicos);
        $("#exibicao-numero-tabela-servicos-servico-especifico-reserva").val(
          retorno_servicos.codigo_tabela_servicos_reserva
        );
        $("#exibicao-nome-tabela-servicos-servico-especifico-reserva").val(
          retorno_servicos.nome_tabela_servicos_reserva
        );
        $("#exibicao-codigo-servicos-servico-especifico-reserva").val(
          retorno_servicos.codigo_servicos_reserva
        );
        $("#exibicao-descricao-servicos-servico-especifico-reserva").val(
          retorno_servicos.descricao_servicos_reserva
        );
        $("#exibicao-sigla-um-servicos-servico-especifico-reserva").val(
          retorno_servicos.sigla_unidade_medida_servicos_reserva
        );
        $("#exibicao-um-servicos-servico-especifico-reserva").val(
          retorno_servicos.descricao_unidade_medida_servicos_reserva
        );
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).html("Falha ao buscar serviço:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).fadeOut(4000);
      },
    });


    $.ajax({
      // url: "../../API/ServicosAPI.php",
      // type: "get",
      // dataType: "json",
      // data: {
      //   processo_servicos: "BuscarServicoAlteracao",
      //   valor_codigo_busca_servicos_alteracao: recebeCodigoServico,
      // },
      url: "../../API/ComposicaoReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_composicao_reserva: "buscar_visualizar_registros_de_outra_composicao_reserva",
        valor_codigo_busca_detalhes_composicao_especifica: recebeCodigoServico,
      },
      success: function (retorno_composicao) {
        debugger;

        recebeCodigoServicoInsumoInclusoComposicaoInclusa = retorno_composicao;
        //console.log(retorno_servicos);
        // $("#exibicao-numero-tabela-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.codigo_tabela_servicos_reserva
        // );
        // $("#exibicao-nome-tabela-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.nome_tabela_servicos_reserva
        // );
        // $("#exibicao-codigo-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.codigo_servicos_reserva
        // );
        // $("#exibicao-descricao-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.descricao_servicos_reserva
        // );
        // $("#exibicao-sigla-um-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.sigla_unidade_medida_servicos_reserva
        // );
        // $("#exibicao-um-servicos-servico-especifico-reserva").val(
        //   retorno_servicos.descricao_unidade_medida_servicos_reserva
        // );



        $.ajax({
          // url: "../../API/ComposicaoAPI.php",
          // type: "get",
          // dataType: "json",
          // data: {
          //   processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
          //   valor_codigo_busca_insumos_servicos_alteracao: recebeCodigoServico,
          // },

          url: "../../API/ComposicaoReservaAPI.php",
          type: "get",
          dataType: "json",
          data: {
            processo_composicao_reserva: "buscar_composicao_insumo_servico_reserva_alteracao",
            valor_codigo_busca_insumo_servico_reserva_alteracao:retorno_composicao,
          },
          success: function (retorno_composicao) {
            debugger;
            $("#registros-composicoes-servico-especifico-reserva").html("");

            let recebeTabelaComposicoes = document.querySelector(
              "#registros-composicoes-servico-especifico-reserva"
            );

            let contagem_linha_composicao_opcoes = 1;

            valoresTotalISC.length = 0;

            $("#pu-insumos-composicao-reserva").maskMoney({
              prefix: "R$ ",
              thousands: ".",
              decimal: ",",
              precision: 4,
            });

            if (retorno_composicao.length > 0) {
              for (
                let valores = 0;
                valores < retorno_composicao.length;
                valores++
              ) {
                recebeCodigoInsumoServicoComposicao = "";

                if (
                  retorno_composicao[valores].codigo_composicao_insumos_reserva !=
                  null
                ) {
                  recebeCodigoInsumoServicoComposicao =
                    retorno_composicao[valores].codigo_composicao_insumos_reserva;
                  recebeCodigoInsumoServicoComposicaoAlteracao =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-insumo=" +
                    retorno_composicao[valores].codigo_composicao_insumos_reserva +
                    " id='alterarComposicaoServicoEspecificoReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                    "</td>";

                  recebeCodigoInsumosServicoComposicaoExcluir =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-insumo=" +
                    retorno_composicao[valores].codigo_composicao_insumos_reserva +
                    " id='excluirComposicaoEspecificaReservaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";

                  //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

                  if (
                    retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                  ) {
                    let recebeQuantidade =
                      retorno_composicao[valores].quantidade_composicao_reserva;
                    let recebeTotalISC =
                      recebeQuantidade *
                      retorno_composicao[valores].preco_unitario_composicao_reserva;
                    valoresTotalISC.push(recebeTotalISC);

                    recebePrecoUnitarioInsumoServicoString =
                      retorno_composicao[
                        valores
                      ].preco_unitario_composicao_reserva.toString();
                    recebePrecoUnitarioInsumoServicoBR =
                      "R$" +
                      recebePrecoUnitarioInsumoServicoString.replace(
                        ".",
                        ","
                      );

                    recebeTotalInsumoServicoComposicaoString =
                      retorno_composicao[valores].total_composicao_reserva.toString();

                    recebeTotalInsumoServicoComposicaoBR =
                      "R$" +
                      recebeTotalInsumoServicoComposicaoString.replace(
                        ".",
                        ","
                      );

                    //console.log(recebePrecoUnitarioInsumoBR);
                  }
                } else {
                  recebeCodigoInsumoServicoComposicao =
                    retorno_composicao[valores].codigo_composicao_servicos_reserva;
                  recebeCodigoInsumoServicoComposicaoAlteracao =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-servico=" +
                    retorno_composicao[valores].codigo_composicao_servicos_reserva +
                    " id='alterarComposicaoServicoEspecificoReserva'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                    "</td>";

                  recebeCodigoInsumosServicoComposicaoExcluir =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao_reserva"] +
                    " data-codigo-composicao-insumo=" +
                    retorno_composicao[valores].codigo_composicao_servicos +
                    " id='excluirComposicaoEspecificaReserva'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";

                  // recebeCodigoComposicaoCustoServico =
                  //   "<td>" +
                  //   "<a href='#' data-codigo-servico=" +
                  //   retorno_composicao[valores]["codigo_servicos"] +
                  //   " id='visualizaComposicaoServicoEspecificoReserva'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                  //   "</td>";

                  //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
                  if (
                    retorno_composicao[valores].preco_unitario_composicao_reserva != 0
                  ) {
                    let recebeQuantidade =
                      retorno_composicao[valores].quantidade_composicao_reserva;
                    let recebeTotalISC =
                      recebeQuantidade *
                      retorno_composicao[valores].preco_unitario_composicao_reserva;
                    valoresTotalISC.push(recebeTotalISC);

                    recebePrecoUnitarioInsumoServicoString =
                      retorno_composicao[
                        valores
                      ].preco_unitario_composicao_reserva.toString();
                    recebePrecoUnitarioInsumoServicoBR =
                      "R$" +
                      recebePrecoUnitarioInsumoServicoString.replace(
                        ".",
                        ","
                      );

                    recebeTotalInsumoServicoComposicaoString =
                      retorno_composicao[valores].total_composicao_reserva.toString();

                    recebeTotalInsumoServicoComposicaoBR =
                      "R$" +
                      recebeTotalInsumoServicoComposicaoString.replace(
                        ".",
                        ","
                      );
                  }
                }

                recebeTabelaComposicoes.innerHTML +=
                  "<tr>" +
                  "<td id='codigo-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  recebeCodigoInsumoServicoComposicao +
                  "</td>" +
                  "<td id='nome-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  retorno_composicao[valores]["descricao_composicao_reserva"] +
                  "</td>" +
                  "<td id='sigla-um-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  retorno_composicao[valores]["unidade_composicao_reserva"] +
                  "</td>" +
                  "<td id='quantidade-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  retorno_composicao[valores]["quantidade_composicao_reserva"] +
                  "</td>" +
                  "<td id='preco-unitario-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  recebePrecoUnitarioInsumoServicoBR +
                  "</td>" +
                  "<td id='total-detalhes-insumo-composicao-" +
                  contagem_linha_composicao_opcoes +
                  "'>" +
                  recebeTotalInsumoServicoComposicaoBR +
                  "</td>" +
                  recebeCodigoInsumoServicoComposicaoAlteracao +
                  //recebeCodigoComposicaoCustoServico +
                  //recebeCodigoInsumosServicoComposicaoExcluir +
                  // "<td>" +
                  // "<a href='#' data-id=" +
                  // retorno_composicao[valores]["codigo_composicao"] +
                  // "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  // "</td>" +
                  "</tr>";

                // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
                //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
                //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
                //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
                //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
                //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
                //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
                //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
                // } else {
                //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
                //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
                //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
                //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
                //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
                //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
                // }
              }

              contagem_linha_composicao_opcoes++;

              $("#registros-composicoes-servico-especifico-reserva").append(
                recebeTabelaComposicoes
              );

              let recebe_linhas_tabela_composicao_servico_especifico = $(
                "#tabela-registros-composicao-servico-especifico-reserva tbody tr"
              ).length;
              $("#total-registros-composicao-servico-especifico-reserva").html(
                "Quantidade de registros:" + recebe_linhas_tabela_composicao_servico_especifico
              );

              let somaTotalComposicao = valoresTotalISC.reduce(
                (acumuladorTotal, valorAtual) => {
                  return acumuladorTotal + valorAtual;
                },
                0
              );

              guarda_valor_total_ci = somaTotalComposicao;

              let recebeTotalComposicaoString =
                somaTotalComposicao.toString();


              let total = parseFloat(guarda_valor_total_ci || 0);

              // Formata o número para o padrão brasileiro com 4 casas decimais
              let totalFormatado = total.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL',
                minimumFractionDigits: 4,
                maximumFractionDigits: 4
              });

              $("#total-composicao-servico-especifico-reserva").html("Total: " + totalFormatado);

              $("#pu-servico-composicao-servico-especifico-reserva").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              let preco_unitario_servico_composicao = parseFloat(guarda_valor_total_ci || 0);

              $("#pu-servico-composicao-servico-especifico-reserva").val(
                preco_unitario_servico_composicao
              ).maskMoney('mask');

              //codigo antigo

              // let recebeValorTotalComposicaoBR =
              //   "R$" + recebeTotalComposicaoString.replace(".", ",");

              // console.log(recebeValorTotalComposicaoBR); // Saída: 15



              // $("#pu-servico-composicao-servico-especifico").val(
              //   recebeValorTotalComposicaoBR
              // );
            } else {
              $("#registros-composicoes-servico-especifico-reserva").append(
                "<tr><td colspan='7' style='text-align:center;'><b>Nenhum registro</b></td></tr>"
              );
              // $("#exibi-mensagem-falha-ao-buscar-composicao").html(
              //   "Erro ao buscar composição:" + retorno_composicao
              // );
              // $("#exibi-mensagem-falha-ao-buscar-composicao").show();
              // $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
            }
          },
          error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-ao-buscar-composicao-modal-servico-reserva").html("Falha ao buscar composições:" + error);
            $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico-reserva").show();
            $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico-reserva").fadeOut(4000);
          },
        });

      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).html("Falha ao buscar serviço:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva"
        ).fadeOut(4000);
      },
    });

    // $.ajax({
    //   url: "../../API/ComposicaoAPI.php",
    //   type: "get",
    //   dataType: "json",
    //   data: {
    //     processo_composicao: "BuscarVisualizarDetalhesComposicao",
    //     valor_codigo_busca_detalhes_composicao_especifica: recebeCodigoServico,
    //   },
    //   success: function (retorno_composicao) {
    //     debugger;

    //     console.log(retorno_composicao);

    //     recebeCodigoServicoInsumoInclusoComposicaoInclusa = retorno_composicao;

    //     if (retorno_composicao != "") {

    //     }
    //   },
    //   error: function (xhr, status, error) {
    //     $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").html(
    //       "Erro ao buscar composição:" + error
    //     );
    //     $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").show();
    //     $("#exibi-mensagem-falha-ao-buscar-composicao-reserva").fadeOut(4000);
    //   },
    // });
  }

  $("#modal-busca-servico-especifico-reserva").modal("show");
});

$(document).on("click", "#busca-insumo-composicao-especifico-rapido-reserva", function (e) {
  e.preventDefault();

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_orcamento: "todos_insumo_composicao_orcamento",
      valor_busca_filtro_insumo_composicao_orcamento: "todos_insumo_composicao_orcamento",
      processo_insumos_reserva: "buscar_insumo_composicao_reserva",
    },

    success: function (retorno_insumos) {
      console.log(retorno_insumos);
      debugger;

      // 🔥 NORMALIZAÇÃO DO RETORNO (OBJETO → ARRAY)
      let lista = [];

      if (Array.isArray(retorno_insumos)) {
        // Se retorno_insumos[0] também for array → pega este
        if (Array.isArray(retorno_insumos[0])) {
          lista = retorno_insumos[0];
        } else {
          lista = retorno_insumos;
        }
      }
      else if (typeof retorno_insumos === "object" && retorno_insumos !== null) {
        // Se veio objeto único → transforma em array
        lista = [retorno_insumos];
      }

      // 🔥 MONTA HTML EM UMA ÚNICA STRING (PERFORMÁTICO)
      let html = "";

      if (lista.length > 0) {
        for (let item of lista) {
          html += `
                    <tr>
                        <td>
                            <input type="checkbox"
                                   name="valor_insumo_composicao_especifica_reserva_orcamento"
                                   value="${item.codigo_insumo_reserva_formulario}-${item.descricao_insumo_reserva}-${item.sigla_unidade_medida_insumo_reserva}-${item.descricao_unidade_medida_insumo_reserva}-${item.preco_insumo_reserva}">
                        </td>
                        <td>${item.codigo_insumo_reserva_formulario}</td>
                        <td>${item.descricao_insumo_reserva}</td>
                        <td>${item.sigla_unidade_medida_insumo_reserva}</td>
                    </tr>
                `;
        }
      } else {
        html = `
                <tr>
                    <td colspan='4' class='text-center'>Nenhum registro localizado</td>
                </tr>
            `;
      }

      // 🔥 INSERE NO DOM SOMENTE UMA VEZ (RÁPIDO)
      $("#exibi-insumo-composicao-especifica-reserva-orcamento").html(html);

      // 🔥 ABRE A MODAL SEM QUEBRAR O BACKDROP
      $("#modal-busca-insumo-composicao-especifica-reserva-orcamento").modal("show");
    },

    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .html("Falha ao buscar insumos: " + error);

      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva")
        .show()
        .fadeOut(4000);
    },
  });


  $("#modal-busca-insumo-composicao-especifica-reserva-orcamento").modal({
    backdrop: true,
    keyboard: true,
    focus: true
  });
});


let modalFilhaAbertaModalInsumoComposicaoEspecificaReserva = false;

// Quando a modal filha abrir
$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').on('shown.bs.modal', function () {
  modalFilhaAbertaModalInsumoComposicaoEspecificaReserva = true;

  setTimeout(() => {
    if ($('.modal.show').length) {
      $('body').addClass('modal-open');
    }
  }, 200);

});

// Quando a modal filha fechar
$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalInsumoComposicaoEspecificaReserva = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-busca-servico-especifico-reserva').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-busca-servico-especifico-reserva').focus();
  }, 100);
});

let modalFilhaAbertaInsumo = false;

// Quando a modal filha abrir
$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').on('show.bs.modal', function () {
  modalFilhaAbertaInsumo = true;
});

// Quando a modal filha fechar
$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function () {
  modalFilhaAbertaInsumo = false;
});

let modalFilhaAbertaModalServicoComposicaoEspecificaReserva = false;

// Quando a modal filha abrir
$('#modal-busca-servico-composicao-especifica-reserva-orcamento').on('shown.bs.modal', function () {
  modalFilhaAbertaModalServicoComposicaoEspecificaReserva = true;

  setTimeout(() => {
    if ($('.modal.show').length) {
      $('body').addClass('modal-open');
    }
  }, 200);

});

// Quando a modal filha fechar
$('#modal-busca-servico-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalServicoComposicaoEspecificaReserva = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-busca-servico-especifico-reserva').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-busca-servico-especifico-reserva').focus();
  }, 100);
});

let modalFilhaAbertaServico = false;

// Quando a modal filha abrir
$('#modal-busca-servico-composicao-especifica-reserva-orcamento').on('show.bs.modal', function () {
  modalFilhaAbertaServico = true;
});

// Quando a modal filha fechar
$('#modal-busca-servico-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function () {
  modalFilhaAbertaServico = false;
});

// Quando a modal filha abrir
$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').on('shown.bs.modal', function () {
  modalFilhaAbertaModalServicoComposicaoEspecificaReserva = true;

  setTimeout(() => {
    if ($('.modal.show').length) {
      $('body').addClass('modal-open');
    }
  }, 200);

});

// Quando a modal filha fechar
$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalServicoComposicaoEspecificaReserva = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-busca-servico-especifico-reserva').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-busca-servico-especifico-reserva').focus();
  }, 100);
});

let modalFilhaAbertaUnidadeMedida = false;

// Quando a modal filha abrir
$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').on('show.bs.modal', function () {
  modalFilhaAbertaUnidadeMedida = true;
});

// Quando a modal filha fechar
$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').on('hidden.bs.modal', function () {
  modalFilhaAbertaUnidadeMedida = false;
});


$("#modal-busca-servico-especifico-reserva").on("hide.bs.modal", function () {
  if (modalFilhaAbertaInsumo) return;

  if (modalFilhaAbertaServico) return;

  if (modalFilhaAbertaUnidadeMedida) return;

  $('.modal-backdrop').remove();
  $('body').removeClass('modal-open');
});

$("#filtro-selecionado-insumo-composicao-especifica-reserva-orcamento").change(function (e) {
  e.preventDefault();

  let recebe_filtro_busca_unidade_medida_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_unidade_medida_composicao_especifica === "todos_unidade_medida_composicao_especifica") {

    $("#busca-insumo-composicao-especifica-reserva-orcamento").prop("disabled", true);
    $("#busca-insumo-composicao-especifica-reserva-orcamento").val("");
  } else if (recebe_filtro_busca_unidade_medida_composicao_especifica === "sigla_unidade_medida_composicao_especifica") {
    $("#busca-insumo-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-insumo-composicao-especifica-reserva-orcamento").val("");
  } else {
    $("#busca-insumo-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-insumo-composicao-especifica-reserva-orcamento").val("");
  }
});

$("#filtrar-insumo-composicao-especifico-reserva-orcamento").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_insumo_composicao_orcamento = $("#filtro-selecionado-insumo-composicao-especifica-reserva-orcamento").val();

  let recebe_busca_insumo_composicao_orcamento = $("#busca-insumo-composicao-especifica-reserva-orcamento").val();

  if (recebe_filtro_busca_insumo_composicao_orcamento === "todos_insumo_composicao_especifica" && recebe_busca_insumo_composicao_orcamento === "") {
    busca_insumo_composicao_especifica_filtrado("todos_insumo_composicao_especifica", "todos_insumo_composicao_especifica");
  } else if (recebe_filtro_busca_insumo_composicao_orcamento === "codigo_auxiliar_insumo_composicao_especifica") {
    busca_insumo_composicao_especifica_filtrado(recebe_filtro_busca_insumo_composicao_orcamento, recebe_busca_insumo_composicao_orcamento);
  } else {
    busca_insumo_composicao_especifica_filtrado(recebe_filtro_busca_insumo_composicao_orcamento, recebe_busca_insumo_composicao_orcamento);
  }
});

function busca_insumo_composicao_especifica_filtrado(recebe_valor_filtro_insumo_composicao_especifica, recebe_busca_insumo_composicao_especifica) {
  debugger;

  $.ajax({
    url: "../../API/InsumosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_orcamento:
        recebe_valor_filtro_insumo_composicao_especifica,
      valor_busca_filtro_insumo_composicao_orcamento:
        recebe_busca_insumo_composicao_especifica,
      processo_insumos_reserva: "buscar_insumo_composicao_reserva",
    },
    success: function (retorno_insumos) {
      debugger;

      console.log(retorno_insumos);

      if (retorno_insumos.length > 0) {
        $("#exibi-insumo-composicao-especifica-reserva-orcamento").html("");

        let recebe_tabela_composicao_especifica = document.querySelector(
          "#exibi-insumo-composicao-especifica-reserva-orcamento"
        );

        for (let indice = 0; indice < retorno_insumos.length; indice++) {
          recebe_tabela_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_insumo_composicao_especifica_reserva_orcamento' id='valor-insumo-composicao-especifica' value='" +
            retorno_insumos[indice].codigo_insumo_reserva_formulario +
            "-" +
            retorno_insumos[indice].descricao_insumo_reserva +
            "-" +
            retorno_insumos[indice].sigla_unidade_medida_insumo_reserva +
            "-" +
            retorno_insumos[indice].descricao_unidade_medida_insumo_reserva +
            "-" +
            retorno_insumos[indice].preco_insumo_reserva +
            "'></td>" +
            "<td>" +
            retorno_insumos[indice].codigo_insumo_reserva_formulario +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].descricao_insumo_reserva +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].sigla_unidade_medida_insumo_reserva +
            "</td>" +
            "</tr>";
        }
        $("#exibi-insumo-composicao-especifica-reserva-orcamento").append(
          recebe_tabela_composicao_especifica
        );
      } else {
        $("#exibi-insumo-composicao-especifica-reserva-orcamento").html("");
        $("#exibi-insumo-composicao-especifica-reserva-orcamento").append(
          "Nenhum registro localizado"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva-orcamento").html(
        "Falha ao buscar insumos:" + error
      );
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva-orcamento").show();
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva-orcamento").fadeOut(4000);
    },
  });
}

function verificaCheckBoxInsumoComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_insumo_composicao_especifica_reserva_orcamento']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_insumo_composicao_especifica_reserva_orcamento']", function () {
  verificaCheckBoxInsumoComposicaoEspecifica(this);
});

let separador_insumo_reserva;
$(document).on("click", "#seleciona-insumo-composicao-especifica-reserva-orcamento", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_insumo_composicao_especifica_reserva_orcamento"]:checked').each(function () {
    debugger;
    separador_insumo_reserva = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_insumo_reserva).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 1) {
        $("#nome-insumo-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-insumo-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-insumo-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 4) {
        $("#pu-insumos-composicao-servico-especifico-reserva").maskMoney({
          prefix: "R$ ",
          thousands: ".",
          decimal: ",",
          precision: 4,
          allowZero: true,
          allowNegative: false
        });

        let preco = parseFloat(valor || 0);

        $("#pu-insumos-composicao-servico-especifico-reserva").val(
          preco
        ).maskMoney('mask');
      }
    });

    $("#modal-busca-insumo-composicao-especifica-reserva-orcamento").modal("toggle");
  });
});

$(document).on("click", "#busca-servico-composicao-especifica-reserva-orcamento", function (e) {
  e.preventDefault();

  debugger;
  $("#busca-insumo-composicao-especifica-reserva-orcamento").prop("disabled", true);
  $.ajax({
    url: "../../API/ServicosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_orcamento_servico_reserva: "todos",
      valor_busca_servico_orcamento_servico_reserva: "todos",
      processo_servico_reserva: "busca_servico_orcamento_servico_reserva",
    },
    success: function (retorno_servicos) {
      debugger;
      console.log(retorno_servicos.length);
      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("");

        let recebe_tabela_servicos_composicao = document.querySelector(
          "#exibi-servico-composicao-especifica-reserva-orcamento"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao_especifica_reserva_orcamento' id='valor-servico-composicao' value='" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao_reserva +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao-especifica-reserva-orcamento").append(
          recebe_tabela_servicos_composicao
        );
      } else {
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("");
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $("#modal-busca-servico-composicao-especifica-reserva-orcamento").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").html("Falha ao buscar serviços:" + error);
      $("#exibi-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").show();
      $("#exibi-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-servico-composicao-especifica-reserva-orcamento").change(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_servico_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_servico_composicao_especifica === "todos") {

    $("#busca-servico-composicao-especifica-reserva-orcamento").prop("disabled", true);
    $("#busca-servico-composicao-especifica-reserva-orcamento").val("");
  } else if (recebe_filtro_busca_servico_composicao_especifica === "codigo_auxiliar_servico_orcamento") {
    $("#busca-servico-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-servico-composicao-especifica-reserva-orcamento").val("");
  } else {
    $("#busca-servico-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-servico-composicao-especifica-reserva-orcamento").val("");
  }
});

$("#filtrar-servico-composicao-especifico-reserva-orcamento").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_servico_composicao_orcamento = $("#filtro-selecionado-servico-composicao-especifica-reserva-orcamento").val();

  let recebe_busca_servico_composicao_orcamento = $("#busca-servico-composicao-especifica-reserva-orcamento").val();

  if (recebe_filtro_busca_servico_composicao_orcamento === "todos" && recebe_busca_servico_composicao_orcamento === "") {
    busca_servico_composicao_especifica_filtrado_reserva("todos", "todos");
  } else if (recebe_filtro_busca_servico_composicao_orcamento === "codigo_auxiliar_servico_orcamento") {
    busca_servico_composicao_especifica_filtrado_reserva(recebe_filtro_busca_servico_composicao_orcamento, recebe_busca_servico_composicao_orcamento);
  } else {
    busca_servico_composicao_especifica_filtrado_reserva(recebe_filtro_busca_servico_composicao_orcamento, recebe_busca_servico_composicao_orcamento);
  }
});

function busca_servico_composicao_especifica_filtrado_reserva(recebe_valor_filtro_servico_composicao_especifica, recebe_busca_servico_composicao_especifica) {
  debugger;
  $.ajax({
    url: "../../API/ServicosReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_orcamento_servico_reserva:
        recebe_valor_filtro_servico_composicao_especifica,
      valor_busca_servico_orcamento_servico_reserva:
        recebe_busca_servico_composicao_especifica,
      processo_servico_reserva: "busca_servico_orcamento_servico_reserva",
    },
    success: function (retorno_servicos) {

      debugger;


      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("");

        let recebe_tabela_servicos_composicao_especifica = document.querySelector(
          "#exibi-servico-composicao-especifica-reserva-orcamento"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao_especifica_reserva_orcamento' id='valor-servico-composicao-especifica' value='" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos_reserva +
            "-" +
            retorno_servicos[servico].
              soma_total_composicao_reserva +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_reserva_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos_reserva +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos_reserva +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao-especifica-reserva-orcamento").append(
          recebe_tabela_servicos_composicao_especifica
        );
      } else {
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("");
        $("#exibi-servico-composicao-especifica-reserva-orcamento").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $('#modal-busca-servico-composicao-especifica-reserva-orcamento').modal({
        backdrop: true,
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").html("Falha ao buscar serviços:" + error);
      $("#exibi-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").show();
      $("#exibi-mensagem-falha-ao-buscar-servico-composicao-especifica-reserva-orcamento").fadeOut(4000);
    },
  });
}

function verificaCheckBoxServicoComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_servico_composicao_especifica_reserva_orcamento']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_servico_composicao_especifica_reserva_orcamento']", function () {
  verificaCheckBoxServicoComposicaoEspecifica(this);
});

$(document).on("click", "#seleciona-servico-composicao-especifica-reserva-orcamento", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_servico_composicao_especifica_reserva_orcamento"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-servico-preenchido-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 1) {
        $("#nome-servico-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-servico-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-servico-composicao-servico-especifico-reserva").val(valor);
      } else if (indice === 4) {
        $("#pu-servico-composicao-servico-especifico-reserva").maskMoney({
          prefix: "R$ ",
          thousands: ".",
          decimal: ",",
          precision: 4,
          allowZero: true,
          allowNegative: false
        });

        let preco = parseFloat(valor || 0);

        $("#pu-servico-composicao-servico-especifico-reserva").val(
          preco
        ).maskMoney('mask');
      }
    });

    $("#modal-busca-servico-composicao-especifica-reserva-orcamento").modal("toggle");
  });
});

$(document).on("click", "#busca-unidade-medida-composicao-especifica-reserva-orcamento", function (e) {
  e.preventDefault();

  debugger;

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
      $("#exibi-um-composicao-especifica-reserva-orcamento").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-especifica-reserva-orcamento");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_composicao_especifica_reserva_orcamento' id='valor-UM' value='" +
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
        $("#exibi-um-composicao-especifica-reserva-orcamento").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-especifica-reserva-orcamento").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').modal({
        backdrop: false,     // Importante: evita bloqueio total do fundo
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-reserva-orcamento").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento").fadeOut(4000);
    },
  });
});

$("#filtro-selecionado-um-composicao-especifica-reserva-orcamento").change(function (e) {
  e.preventDefault();

  let recebe_filtro_busca_unidade_medida_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_unidade_medida_composicao_especifica === "todos") {

    $("#busca-um-composicao-especifica-reserva-orcamento").prop("disabled", true);
    $("busca-um-composicao-especifica-reserva-orcamento").val("");
  } else if (recebe_filtro_busca_unidade_medida_composicao_especifica === "sigla") {
    $("#busca-um-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-um-composicao-especifica-reserva-orcamento").val("");
  } else {
    $("#busca-um-composicao-especifica-reserva-orcamento").prop("disabled", false);
    $("#busca-um-composicao-especifica-reserva-orcamento").val("");
  }
});

$("#filtrar-um-composicao-especifica-reserva-orcamento").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_unidade_medida_composicao_especifica = $("#filtro-selecionado-um-composicao-especifica-reserva-orcamento").val();

  let recebe_busca_unidade_medida_composicao_especifica = $("#busca-um-composicao-especifica-reserva-orcamento").val();

  if (recebe_filtro_busca_unidade_medida_composicao_especifica === "todos" && recebe_busca_unidade_medida_composicao_especifica === "") {
    busca_unidade_medida_composicao_especifica_filtrado_reserva("todos", "todos");
  } else if (recebe_filtro_busca_unidade_medida_composicao_especifica === "sigla") {
    busca_unidade_medida_composicao_especifica_filtrado_reserva(recebe_filtro_busca_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica);
  } else {
    busca_unidade_medida_composicao_especifica_filtrado_reserva(recebe_filtro_busca_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica);
  }
});

function busca_unidade_medida_composicao_especifica_filtrado_reserva(recebe_valor_filtro_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica) {
  debugger;

  $.ajax({
    url: "../../API/UnidadeMedidaReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: recebe_valor_filtro_unidade_medida_composicao_especifica,
      valor_BuscaUnidadeM: recebe_busca_unidade_medida_composicao_especifica,
      processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
    },
    success: function (retorno) {
      //debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-composicao-especifica-reserva-orcamento").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-especifica-reserva-orcamento");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_composicao_especifica_reserva_orcamento' id='valor-UM' value='" +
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
        $("#exibi-um-composicao-especifica-reserva-orcamento").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-especifica-reserva-orcamento").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').modal({
        backdrop: true,
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-reserva-orcamento").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento").fadeOut(4000);
    },
  });
}

function verificaCheckBoxUnidadeMedidaComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_um_composicao_especifica_reserva_orcamento']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_composicao_especifica_reserva_orcamento']", function () {
  verificaCheckBoxUnidadeMedidaComposicaoEspecifica(this);
});

let separador_um_servicos_composicao_especifica_reserva = "";
$("#seleciona-um-composicao-especifica-reserva-orcamento").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_composicao_especifica_reserva_orcamento"]:checked').each(function () {
    separador_um_servicos_composicao_especifica_reserva = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_um_servicos_composicao_especifica_reserva).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#sigla-um-servico-composicao-servico-especifico-reserva").val(valor);
      } else {
        $("#descricao-um-servico-composicao-servico-especifico-reserva").val(valor);
      }
    });

    $("#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento").modal("toggle");
  });
});

$(document).on("click", "#alterarComposicaoServicoEspecificoReserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoAlterarComposicaoServicoEspecifico =
    $(this).data("id");
  let recebeCodigoComposicaoInsumoComposicaoServicoEspecifico = $(this).data(
    "codigo-composicao-insumo"
  );
  let recebeCodigoComposicaoServicoEspecifico = $(this).data(
    "codigo-composicao-servico"
  );

  if (recebeCodigoComposicaoInsumoComposicaoServicoEspecifico != undefined) {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao:
          recebeCodigoComposicaoAlterarComposicaoServicoEspecifico,
        valor_codigo_composicao_insumo_composicao:
          recebeCodigoComposicaoInsumoComposicaoServicoEspecifico,
        processo_composicao_reserva: "buscar_composicao_especifica_alteracao_reserva",
      },
      success: function (retorno_composicao) {
        debugger;
        console.log(retorno_composicao);

        if (retorno_composicao.length > 0) {
          for (
            let valores_insumo = 0;
            valores_insumo < retorno_composicao.length;
            valores_insumo++
          ) {
            if (
              retorno_composicao[valores_insumo].codigo_composicao_servicos_reserva != ""
            ) {
              $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].codigo_composicao_insumos_reserva
              );
              $("#nome-insumo-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].descricao_composicao_reserva
              );
              $("#sigla-um-insumo-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].unidade_composicao_reserva
              );
              $("#descricao-um-insumo-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].descricao_unidade_medida_insumo_reserva
              );
              $("#quantidade-insumos-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].quantidade_composicao_reserva
              );

              $("#pu-insumos-composicao-servico-especifico-reserva").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              let preco = parseFloat(retorno_composicao[valores_insumo].total_composicao_reserva || 0);
              $("#pu-insumos-composicao-servico-especifico-reserva").val(preco).maskMoney('mask');

              //codigo antigo
              // $("#pu-insumos-composicao-servico-especifico").val(
              //   retorno_composicao[valores_insumo].preco_unitario_composicao
              // );




              $("#dp-insumos-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_insumo].data_composicao_reserva
              );

              $(
                "#codigo-servico-composicao-insumo-servico-especifico-alterar-reserva"
              ).val(retorno_composicao[valores_insumo].codigo_composicao_reserva);

              $("#titulo-informacoes-detalhes-insumo-composicao-reserva").hide();
              $("#informacoes-detalhes-insumo-composicao-reserva").hide();
              $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").prop(
                "disabled",
                true
              );
              $("#nome-insumo-composicao-servico-especifico-reserva").prop(
                "disabled",
                true
              );

              $("#busca-insumo-composicao-especifico-rapido-reserva").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);


              let elementoBotaoAlterarInsumosComposicaoServicoEspecifico = $(
                "[name='gravar_composicoes_insumo_servico_especifico_reserva']"
              );
              $(elementoBotaoAlterarInsumosComposicaoServicoEspecifico).attr(
                "id",
                "editar-composicao-insumo-servico-especifico-reserva"
              );
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao:
          recebeCodigoComposicaoAlterarComposicaoServicoEspecifico,
        valor_codigo_composicao_servico_composicao:
          recebeCodigoComposicaoServicoEspecifico,
        processo_composicao_reserva: "buscar_composicao_especifica_alteracao_reserva",
      },
      success: function (retorno_composicao) {
        debugger;
        console.log(retorno_composicao);

        if (retorno_composicao.length > 0) {
          for (
            let valores_servico = 0;
            valores_servico < retorno_composicao.length;
            valores_servico++
          ) {
            if (
              retorno_composicao[valores_servico].codigo_composicao_servicos !=
              ""
            ) {
              let recebePrecoUnitarioServicoComposicaoString =
                retorno_composicao[
                  valores_servico
                ].preco_unitario_composicao_reserva.toString();

              let recebePrecoUnitarioServicoComposicaoBR =
                "R$" +
                recebePrecoUnitarioServicoComposicaoString.replace(".", ",");

              $("#codigo-servico-preenchido-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_servico].codigo_composicao_servicos_reserva
              );
              $("#nome-servico-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_servico].descricao_composicao_reserva
              );
              $("#sigla-um-servico-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_servico].unidade_composicao_reserva
              );
              $("#descricao-um-servico-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_servico]
                  .descricao_unidade_medida_servicos_reserva
              );
              $("#quantidade-servico-composicao-servico-especifico-reserva").val(
                retorno_composicao[valores_servico].quantidade_composicao_reserva
              );

              $("#pu-servico-composicao-servico-especifico-reserva").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              let preco = parseFloat(retorno_composicao[
                valores_servico
              ].preco_unitario_composicao_reserva || 0);

              $("#pu-servico-composicao-servico-especifico-reserva").val(
                preco
              ).maskMoney('mask');


              $("#codigo-servico-composicao-servico-especifico-alterar-reserva").val(
                retorno_composicao[valores_servico].codigo_composicao_reserva
              );


              $(
                "#codigo-servico-preenchido-composicao-servico-especifico-reserva"
              ).prop("disabled", true);


              $("#nome-servico-composicao-servico-especifico-reserva").prop(
                "disabled",
                true
              );

              $("#busca-servico-composicao-rapido-reserva").prop("disabled", true);
              $("#busca-um-servico-composicao-rapido-reserva").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              $("#pu-servico-composicao-servico-especifico").prop(
                "disabled",
                false
              );

              let elementoBotaoAlterarServicoComposicaoServicoEspecifico = $(
                "[name='gravar_composicoes_servico_especifico_reserva']"
              );
              $(elementoBotaoAlterarServicoComposicaoServicoEspecifico).attr(
                "id",
                "editar-composicao-servico-especifico-reserva"
              );

              //preparaValorBRPrecoServico(e);
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"
        ).fadeOut(4000);
      },
    });
  }
});

$(document).on(
  "click",
  "#editar-composicao-insumo-servico-especifico-reserva",
  function (e) {
    e.preventDefault();

    debugger;

    let recebeCodigoInusmoComposicaoModalServicoAlterar = $(
      "#codigo-servico-composicao-insumo-servico-especifico-alterar-reserva"
    ).val();
    let recebeCodigoInsumoComposicaoModalServicoAlterar = $(
      "#codigo-insumo-preenchido-composicao-servico-especifico-reserva"
    ).val();
    let recebeQuantidadeInsumoComposicaoModalServicoAlterar = $(
      "#quantidade-insumos-composicao-servico-especifico-reserva"
    ).val();
    let recebePrecoUnitarioInsumoComposicaoModalServicoAlterar = $(
      "#pu-insumos-composicao-servico-especifico-reserva"
    ).val();

    let recebePrecoUnitarioInsumoComposicaoModalServicoAlterarCortado =
      recebePrecoUnitarioInsumoComposicaoModalServicoAlterar.split("R$");

    let recebePrecoUnitarioInsumoComposicaoModalServicoAlterarNumerico =
      recebePrecoUnitarioInsumoComposicaoModalServicoAlterarCortado[1];

    let recebePrecoUnitarioInsumoComposicaoModalServicoAlterarNumericoFinal =
      recebePrecoUnitarioInsumoComposicaoModalServicoAlterarNumerico.replace(
        /,/g,
        "."
      );

    //let recebePUSCFinalNumerico = recebePUSC;

    let precoUnitarioInsumoComposicaoModalServicoAlterarString =
      recebePrecoUnitarioInsumoComposicaoModalServicoAlterarNumericoFinal.replace(
        /\.(?=[^.]*$)/,
        "TEMP"
      );

    // Remover todos os outros pontos
    precoUnitarioInsumoComposicaoModalServicoAlterarString =
      precoUnitarioInsumoComposicaoModalServicoAlterarString.replace(/\./g, "");

    // Substituir o caractere temporário pelo ponto decimal
    let precoUnitarioInsumoComposicaoModalServicoAlterarDecimal =
      precoUnitarioInsumoComposicaoModalServicoAlterarString.replace(
        "TEMP",
        "."
      );

    // Converter para número decimal
    precoUnitarioInsumoComposicaoModalServicoAlterarDecimal = parseFloat(
      precoUnitarioInsumoComposicaoModalServicoAlterarDecimal
    );

    let recebeTotalInsumoComposicaoModalServicoAlterar =
      precoUnitarioInsumoComposicaoModalServicoAlterarDecimal *
      recebeQuantidadeInsumoComposicaoModalServicoAlterar;
    let recebeTotalInsumoComposicaoModalServicoDecimalAlterar =
      ajustarParaDecimal15_4(recebeTotalInsumoComposicaoModalServicoAlterar);

    let recebeDataInsumoComposicaoModalServicoAlterar = $(
      "#dp-insumos-composicao-servico-especifico-reserva"
    ).val();

    let recebePrecoUnitarioInsumoComposicaoModalServicoDecimalAlterar =
      ajustarParaDecimal15_4(
        precoUnitarioInsumoComposicaoModalServicoAlterarDecimal
      );

    $.ajax({
      // url: "../../API/ComposicaoAPI.php",
      // type: "post",
      // dataType: "json",
      // data:JSON.stringify( {
      //   processo_composicao_reserva: "alterar_insumo_especifico_composicao_reserva",
      //   valor_codigo_insumo_composicao_alterar:
      //     recebeCodigoInusmoComposicaoModalServicoAlterar,
      //   valor_codigo_insumo_alterar:
      //     recebeCodigoInsumoComposicaoModalServicoAlterar,
      //   valor_quantidade_insumo_composicao_alterar:
      //     recebeQuantidadeInsumoComposicaoModalServicoAlterar,
      //   valor_preco_unitario_insumo_composicao_alterar:
      //     recebePrecoUnitarioInsumoComposicaoModalServicoDecimalAlterar,
      //   valor_total_insumo_composicao_alterar:
      //     recebeTotalInsumoComposicaoModalServicoDecimalAlterar,
      //   valor_data_insumo_composicao_alterar:
      //     recebeDataInsumoComposicaoModalServicoAlterar,
      //   metodo: "PUT",
      url: "../../API/ComposicaoReservaAPI.php",
      type: "post",
      dataType: "json",
      data: JSON.stringify({
        processo_composicao_reserva: "alterar_insumo_especifico_composicao_reserva",
        valor_codigo_insumo_composicao_alterar: recebeCodigoInusmoComposicaoModalServicoAlterar,
        valor_codigo_insumo_alterar: recebeCodigoInsumoComposicaoModalServicoAlterar,
        valor_quantidade_insumo_composicao_alterar:
          recebeQuantidadeInsumoComposicaoModalServicoAlterar,
        valor_preco_unitario_insumo_composicao_alterar:
          recebePrecoUnitarioInsumoComposicaoModalServicoDecimalAlterar,
        valor_total_insumo_composicao_alterar:
          recebeTotalInsumoComposicaoModalServicoDecimalAlterar,
        valor_data_insumo_composicao_alterar: recebeDataInsumoComposicaoModalServicoAlterar,
        metodo: "PUT",
      }),
      success: function (retorno_insumo_composicao) {
        debugger;

        if (retorno_insumo_composicao === "registro alterado") {
          $("#corpo-mensagem-composicao-alterada-modal-servico-reserva").html(
            "Insumo composição alterado com sucesso"
          );
          $("#exibi-mensagem-composicao-alterada-modal-servico-reserva").show();
          $("#exibi-mensagem-composicao-alterada-modal-servico-reserva").fadeOut(4000);

          $("#codigo-insumo-preenchido-composicao-servico-especifico-reserva").html("");
          $("#nome-insumo-composicao-servico-especifico-reserva").html("");
          $("#sigla-um-insumo-composicao-servico-especifico-reserva").html("");
          $("#descricao-um-insumo-composicao-servico-especifico-reserva").html("");
          $("#quantidade-insumos-composicao-servico-especifico-reserva").html("");
          $("#pu-insumos-composicao-servico-especifico-reserva").html("");
          $("#dp-insumos-composicao-servico-especifico-reserva").html("");

          $("#codigo-servico-composicao-insumo-servico-especifico-alterar-reserva").html("");

          montaTabelaInsumosComposicao();
        } else {
          $("#corpo-mensagem-falha-composicao-alterada-modal-servico-reserva").html(
            "Falha ao alterar insumo composição:" + retorno_insumo_composicao
          );
          $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").show();
          $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").fadeOut(
            4000
          );
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-composicao-alterada-modal-servico").html(
          "Falha ao alterar insumo composição:" + error
        );
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico").show();
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico").fadeOut(
          4000
        );
      },
    });
  }
);

$(document).on("click", "#editar-composicao-servico-especifico-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoModalServicoAlterar = $(
    "#codigo-servico-composicao-servico-especifico-alterar-reserva"
  ).val();
  let recebeCodigoServicoComposicaoModalServicoAlterar = $(
    "#codigo-servico-preenchido-composicao-servico-especifico-reserva"
  ).val();
  let recebeQuantidadeServicoComposicaoModalServicoAlterar = $(
    "#quantidade-servico-composicao-servico-especifico-reserva"
  ).val();
  let recebePrecoUnitarioServicoComposicaoModalServicoAlterar = $(
    "#pu-servico-composicao-servico-especifico-reserva"
  ).val();

  let recebePrecoUnitarioServicoComposicaoModalServicoCortado =
    recebePrecoUnitarioServicoComposicaoModalServicoAlterar.split("R$");

  let recebePrecoUnitarioServicoComposicaoNumerico =
    recebePrecoUnitarioServicoComposicaoModalServicoCortado[1];

  let recebePrecoUnitarioServicoComposicaoModalServicoNumericoFinal =
    recebePrecoUnitarioServicoComposicaoNumerico.replace(/,/g, ".");

  //let recebePUSCFinalNumerico = recebePUSC;

  let precoUnitarioServicoComposicaoModalServicoString =
    recebePrecoUnitarioServicoComposicaoModalServicoNumericoFinal.replace(
      /\.(?=[^.]*$)/,
      "TEMP"
    );

  // Remover todos os outros pontos
  precoUnitarioServicoComposicaoModalServicoString =
    precoUnitarioServicoComposicaoModalServicoString.replace(/\./g, "");

  // Substituir o caractere temporário pelo ponto decimal
  let precoUnitarioServicoComposicaoModalServicoDecimal =
    precoUnitarioServicoComposicaoModalServicoString.replace("TEMP", ".");

  // Converter para número decimal
  precoUnitarioServicoComposicaoModalServicoDecimal = parseFloat(
    precoUnitarioServicoComposicaoModalServicoDecimal
  );

  let recebeTotalServicoComposicaoModalServicoAlterar =
    precoUnitarioServicoComposicaoModalServicoDecimal *
    recebeQuantidadeServicoComposicaoModalServicoAlterar;

  let recebeTotalServicoComposicaoModalServicoDecimalAlterar =
    ajustarParaDecimal15_4(recebeTotalServicoComposicaoModalServicoAlterar);

  let recebePrecoUnitarioServicoComposicaoModalServicoDecimalAlterar =
    ajustarParaDecimal15_4(
      recebeTotalServicoComposicaoModalServicoDecimalAlterar
    );

  $.ajax({
    url: "../../API/ComposicaoReservaAPI.php",
    type: "post",
    dataType: "json",
    data: JSON.stringify({
      processo_composicao_reserva: "alterar_servico_especifico_composicao_reserva",
      valor_codigo_servico_composicao_alterar:
        recebeCodigoComposicaoModalServicoAlterar,
      valor_codigo_servico_alterar: recebeCodigoServicoComposicaoModalServicoAlterar,
      valor_quantidade_servico_composicao_alterar:
        recebeQuantidadeServicoComposicaoModalServicoAlterar,
      valor_preco_unitario_servico_composicao_alterar:
        recebePrecoUnitarioServicoComposicaoModalServicoDecimalAlterar,
      valor_total_servico_composicao_alterar:
        recebeTotalServicoComposicaoModalServicoDecimalAlterar,
      metodo: "PUT",
    }),
    success: function (retorno_servico_composicao) {
      debugger;
      if (retorno_servico_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada-modal-servico-reserva").html(
          "Serviço composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada-modal-servico-reserva").show();
        $("#exibi-mensagem-composicao-alterada-modal-servico-reserva").fadeOut(4000);

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada-modal-servico-reserva").html(
          "Falha ao alterar insumo composição:" + retorno_servico_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").show();
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").fadeOut(
          4000
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada-modal-servico-reserva").html(
        "Falha ao alterar serviço composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").show();
      $("#exibi-mensagem-falha-composicao-alterada-modal-servico-reserva").fadeOut(
        4000
      );
    },
  });
});