// import { recebe_codigo_servicos_alteracao_composicao,
//   recebe_codigo_servicos_formulario_alteracao_composicao } from "./servicos.js";
//import {recebe_codigo_insumo_registrado} from 'servicos.js';
import { recebe_codigo_servico_registrado } from "./servicos.js";

var url_atual_composicao = "";

let codigo_servicos_alteracao_todo = "";

// let recebe_codigo_servico_cadastramento = "";

// if (recebe_codigo_servico_registrado != "") {
//   recebe_codigo_servico_cadastramento = recebe_codigo_servico_registrado;
// }

//let valores_insumo = [];

let valoresCodigoICGravar = Array();
let valoresNomeICGravar = Array();
let valoresSUMICGravar = Array();
let valoresQuantidadeICGravar = Array();
let valoresPUICGravar = Array();
let valoresDataPICGravar = Array();
let valoresTotalICGravar = Array();
let valoresCodigoComposicaoInsumoServicosGravados = Array();

//let valoresTotalComposicaoGravar = Array();

let valoresPUIC = Array();

// let valoresCodigoISC = Array();
// let valoresCodigoDIC = Array();
// let valoresNomeICDescricaoID = Array();
// let valoresSUMIC = Array();
let valoresQuantidadeIC = Array();
// let valoresPrecoUnitarioCI = Array();
// let valoresDescricaoDIC = Array();

let valoresTotalISC = Array();

let valoresCodigoSCGravar = Array();
let valoresNomeSCGravar = Array();
let valoresSUMSCGravar = Array();
let valoresQuantidadeSCGravar = Array();
let valoresPUSCGravar = Array();
let valoresTotalSCGravar = Array();

let valoresPrecoUnitarioSC = Array();
let valoresTotalComposicaoSC = Array();

//let valores_servico = [];

//let repopularComposicaoIS = Array();

let recebeCodigoInsumoServicoComposicao = "";
let recebePrecoUnitarioInsumoServicoString = "";
let recebePrecoUnitarioInsumoServicoBR = "";
let recebeTotalInsumoServicoComposicaoString = "";
let recebeTotalInsumoServicoComposicaoBR = "";

let recebeCodigoInsumoServicoComposicaoAlteracao = "";

let recebeCodigoInsumosServicoComposicaoExcluir = "";

let recebeCodigoComposicaoCustoServico = "";

let guarda_valor_total_ci = 0;

let valores_composicao = [];

let verificaBuscaComposicaoInsumoServico = false;

let recebeCodigoServicoInsumoInclusoComposicaoInclusa;

$(document).ready(function (e) {
  debugger;

  let url_composicao = window.location.href;
  url_atual_composicao = url_composicao;

  // let url_codigo_servicos_alteracao = "codigo_servico_alteracao=";

  // let indice_codigo_servicos_alterecao = url_composicao.indexOf(
  //   url_codigo_servicos_alteracao
  // );

  // let recebe_codigo_servicos_alteracao = url_composicao.substring(
  //   indice_codigo_servicos_alterecao + 25
  // );

  let recebe_parametro_codigo_servico_composicao_alteracao = new URLSearchParams(url_composicao.split("&")[1]);

  // Pegando o número no início da string
  //let codigo_servicos_alteracao = recebe_codigo_servicos_alteracao[0];

  let codigo_servicos_alteracao = recebe_parametro_codigo_servico_composicao_alteracao.get("codigo_servico_alteracao");

  codigo_servicos_alteracao_todo = codigo_servicos_alteracao;

  //recebe_codigo_servicos_alteracao_composicao = codigo_servicos_alterecao;

  // Pegando o valor após o sinal de '='
  //codigo_servicos_formulario_alteracao = recebe_codigo_servicos_alteracao.split('=')[1];

  //recebe_codigo_servicos_formulario_alteracao_composicao = codigo_servicos_formulario_alteracao;

  if (
    url_composicao ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos"
  ) {
    //recebe_codigo_servico_cadastramento = recebe_codigo_servico_registrado;
    $("#informacoes-insumo").hide();
    $("#informacoes-servico").hide();
    $("#mensagem-falha-busca-detalhes-insumo").hide();
    // $("#titulo-informacoes-detalhes-insumo-composicao").hide();
    // $("#informacoes-detalhes-insumo-composicao").hide();
    $("#mensagem-campo-vazio-busca-detalhes-insumo").hide();

    $("#exibi-mensagem-composicao-inserida").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao").hide();
    $("#exibi-mensagem-composicao-alterada").hide();
    $("#exibi-mensagem-falha-inserir-composicao").hide();
    $("#exibi-mensagem-falha-ao-buscar-composicao").hide();
    $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao").hide();
    $("#exibi-mensagem-falha-composicao-alterada").hide();
    $(
      "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
    ).hide();
    $("#exibi-mensagem-composicao-excluida").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao").hide();
    $("#registros-composicoes").append(
      "<tr><td colspan='7' style='text-align:center;'><b>Nenhum registro</b></td></tr>"
    );

    //controlaBuscaISComposicao();
  } else if (
    url_composicao ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos&codigo_servico_alteracao=" +
    codigo_servicos_alteracao
  ) {
    debugger;
    $("#informacoes-insumo").hide();
    $("#informacoes-servico").hide();
    $("#mensagem-falha-busca-detalhes-insumo").hide();
    $("#mensagem-campo-vazio-busca-detalhes-insumo").hide();
    $("#exibi-mensagem-composicao-inserida").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao").hide();
    $("#exibi-mensagem-composicao-alterada").hide();
    $("#exibi-mensagem-falha-inserir-composicao").hide();
    $("#exibi-mensagem-falha-ao-buscar-composicao").hide();

    $("#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao").hide();

    $("#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico").hide();
    $("#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico").hide();

    $("#exibi-mensagem-falha-composicao-alterada").hide();
    $(
      "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao"
    ).hide();
    $("#exibi-mensagem-composicao-excluida").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao").hide();

    $("#exibi-mensagem-composicao-inserida-modal-servico").hide();
    $("#exibi-mensagem-composicao-excluida-modal-servico").hide();
    $("#exibi-mensagem-falha-ao-excluir-composicao-modal-servico").hide();
    $("#exibi-mensagem-composicao-alterada-modal-servico").hide();
    $("#exibi-mensagem-falha-composicao-alterada-modal-servico").hide();
    $("#exibi-mensagem-falha-inserir-composicao-modal-servico").hide();
    $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico").hide();
    $(
      "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-modal-servico"
    ).hide();
    $(
      "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
    ).hide();

    $("#informacoes-insumo-servico-especifico").hide();
    $("#informacoes-servico-servico-especifico").hide();

    $(
      "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
    ).hide();

    $("#mensagem-falha-ao-buscar-insumo-composicao-especifica").hide();
    $("#mensagem-campo-vazio-insumo-composicao-composicao-especifica").hide();

    $("#mensagem-falha-ao-buscar-servico-composicao-especifica").hide();
    $("#mensagem-campo-vazio-servico-composicao-especifica").hide();

    $("#mensagem-falha-ao-buscar-unidade-medida-composicao-especifica").hide();
    $("#mensagem-campo-vazio-unidade-medida-composicao-especifica").hide();


    $("#mensagem-falha-busca-tabelas-servico").hide();
    $("#exibi-mensagem-falha-busca-grupos-servicos").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").hide();
    $("#mensagem-falha-ao-buscar-unidade-medida-servicos").hide();
    $("#mensagem-campo-vazio-unidade-medida-servicos").hide();

    $("#exibi-mensagem-falha-ao-buscar-insumo-composicao").hide();
    $("#exibi-mensagem-falha-ao-buscar-servico-composicao").hide();

    $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao").hide();
    //controlaBuscaISComposicao();

    //let elementoBotaoInserirInsumosComposicao = $("[name='inserir-composicoes-insumo']");
    //$(elementoBotaoInserirInsumosComposicao).attr("id","editar-composicao-insumo");

    //recebe_codigo_servico_cadastramento = codigo_servicos_alteracao;

    if (codigo_servicos_alteracao != "") {
      $.ajax({
        url: "../../API/ComposicaoAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
          valor_codigo_busca_insumos_servicos_alteracao:
            codigo_servicos_alteracao,
        },
        success: function (retorno_composicao) {


          debugger;

          $("#registros-composicoes").html("");

          let recebeTabelaComposicoes = document.querySelector("#registros-composicoes");

          let contagem_linha_composicao_opcoes = 1;

          // Máscara de valores com 4 casas decimais
          $("#pu-insumos-composicao").maskMoney({
            prefix: "R$ ",
            thousands: ".",
            decimal: ",",
            precision: 4,
          });

          $("#pu-insumos-composicao-servico-especifico").maskMoney({
            prefix: "R$ ",
            thousands: ".",
            decimal: ",",
            precision: 4,
          });

          // Função para formatar valores como moeda brasileira com 4 casas decimais
          function formataValorParaBRL(valor) {
            let numero = Number(valor);
            if (isNaN(numero)) numero = 0;
            return numero.toLocaleString("pt-BR", {
              style: "currency",
              currency: "BRL",
              minimumFractionDigits: 4,
              maximumFractionDigits: 4,
            });
          }

          if (retorno_composicao.length > 0) {
            let valoresTotalISC = [];

            for (let valores = 0; valores < retorno_composicao.length; valores++) {
              let recebeCodigoInsumoServicoComposicao = "";
              let recebeCodigoInsumoServicoComposicaoAlteracao = "";
              let recebeCodigoInsumosServicoComposicaoExcluir = "";
              let recebeCodigoComposicaoCustoServico = "";
              let recebePrecoUnitarioInsumoServicoBR = "";
              let recebeTotalInsumoServicoComposicaoBR = "";

              const item = retorno_composicao[valores];
              const quantidade = item.quantidade_composicao;
              const precoUnitario = item.preco_unitario_composicao || 0;
              const totalCalculadoItem = parseFloat((quantidade * precoUnitario).toFixed(4));

              if (item.codigo_composicao_insumos != null) {
                recebeCodigoInsumoServicoComposicao = item.codigo_composicao_insumos;
                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td><a href='#' data-id=" + item.codigo_composicao +
                  " data-codigo-composicao-insumo=" + item.codigo_composicao_insumos +
                  " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a></td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td><a href='#' data-id=" + item.codigo_composicao +
                  " data-codigo-composicao-insumo=" + item.codigo_composicao_insumos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a></td>";
              } else {
                recebeCodigoInsumoServicoComposicao = item.codigo_composicao_servicos;
                recebeCodigoInsumoServicoComposicaoAlteracao =
                  "<td><a href='#' data-id=" + item.codigo_composicao +
                  " data-codigo-composicao-servico=" + item.codigo_composicao_servicos +
                  " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a></td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td><a href='#' data-id=" + item.codigo_composicao +
                  " data-codigo-composicao-insumo=" + item.codigo_composicao_servicos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a></td>";

                recebeCodigoComposicaoCustoServico =
                  "<td><a href='#' data-codigo-servico=" + item.codigo_composicao_servicos +
                  " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a></td>";
              }

              if (precoUnitario != 0) {
                valoresTotalISC.push(totalCalculadoItem);
                recebePrecoUnitarioInsumoServicoBR = formataValorParaBRL(precoUnitario);
                recebeTotalInsumoServicoComposicaoBR = formataValorParaBRL(totalCalculadoItem);
              }

              recebeTabelaComposicoes.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + recebeCodigoInsumoServicoComposicao + "</td>" +
                "<td id='nome-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + item.descricao_composicao + "</td>" +
                "<td id='sigla-um-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + item.unidade_composicao + "</td>" +
                "<td id='quantidade-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + quantidade + "</td>" +
                "<td id='preco-unitario-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + recebePrecoUnitarioInsumoServicoBR + "</td>" +
                "<td id='total-detalhes-insumo-composicao-" + contagem_linha_composicao_opcoes + "'>" + recebeTotalInsumoServicoComposicaoBR + "</td>" +
                recebeCodigoInsumoServicoComposicaoAlteracao +
                recebeCodigoComposicaoCustoServico +
                recebeCodigoInsumosServicoComposicaoExcluir +
                "</tr>";

              contagem_linha_composicao_opcoes++;
            }

            $("#registros-composicoes").append(recebeTabelaComposicoes);

            let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;
            $("#total-registros-composicao").html("Quantidade de registros: " + recebeLinhasTRC);

            // Arredondar para 4 casas antes de exibir
            let somaTotalComposicao = parseFloat(valoresTotalISC.reduce((total, atual) => total + atual, 0).toFixed(4));

            guarda_valor_total_ci = somaTotalComposicao;

            let recebeValorTotalComposicaoBR = formataValorParaBRL(somaTotalComposicao);

            console.log("Total calculado:", recebeValorTotalComposicaoBR);

            $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
            $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);

          } else {
            $("#registros-composicoes").html("<tr><td colspan='6'>Nenhum registro localizado</td></tr>");
          }










          // debugger;

          // $("#registros-composicoes").html("");

          // let recebeTabelaComposicoes = document.querySelector(
          //   "#registros-composicoes"
          // );

          // let contagem_linha_composicao_opcoes = 1;

          // $("#pu-insumos-composicao").maskMoney({
          //   prefix: "R$ ",
          //   thousands: ".",
          //   decimal: ",",
          //   precision: 4,
          // });

          // $("#pu-insumos-composicao-servico-especifico").maskMoney({
          //   prefix: "R$ ",
          //   thousands: ".",
          //   decimal: ",",
          //   precision: 4,
          // });

          // if (retorno_composicao.length > 0) {
          //   for (
          //     let valores = 0;
          //     valores < retorno_composicao.length;
          //     valores++
          //   ) {
          //     recebeCodigoInsumoServicoComposicao = "";

          //     if (
          //       retorno_composicao[valores].codigo_composicao_insumos != null
          //     ) {
          //       recebeCodigoInsumoServicoComposicao =
          //         retorno_composicao[valores].codigo_composicao_insumos;
          //       recebeCodigoInsumoServicoComposicaoAlteracao =
          //         "<td>" +
          //         "<a href='#' data-id=" +
          //         retorno_composicao[valores]["codigo_composicao"] +
          //         " data-codigo-composicao-insumo=" +
          //         retorno_composicao[valores].codigo_composicao_insumos +
          //         " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
          //         "</td>";

          //       recebeCodigoInsumosServicoComposicaoExcluir =
          //         "<td>" +
          //         "<a href='#' data-id=" +
          //         retorno_composicao[valores]["codigo_composicao"] +
          //         " data-codigo-composicao-insumo=" +
          //         retorno_composicao[valores].codigo_composicao_insumos +
          //         " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
          //         "</td>";

          //       recebeCodigoComposicaoCustoServico = "";
          //       //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

          //       if (
          //         retorno_composicao[valores].preco_unitario_composicao != 0
          //       ) {
          //         let recebeQuantidade =
          //           retorno_composicao[valores].quantidade_composicao;
          //         let recebeTotalISC =
          //           recebeQuantidade *
          //           retorno_composicao[valores].preco_unitario_composicao;
          //         valoresTotalISC.push(recebeTotalISC);

          //         recebePrecoUnitarioInsumoServicoString =
          //           retorno_composicao[
          //             valores
          //           ].preco_unitario_composicao.toString();
          //         recebePrecoUnitarioInsumoServicoBR =
          //           "R$" +
          //           recebePrecoUnitarioInsumoServicoString.replace(".", ",");

          //         recebeTotalInsumoServicoComposicaoString =
          //           retorno_composicao[valores].total_composicao.toString();

          //         recebeTotalInsumoServicoComposicaoBR =
          //           "R$" +
          //           recebeTotalInsumoServicoComposicaoString.replace(".", ",");

          //         //console.log(recebePrecoUnitarioInsumoBR);
          //       }
          //     } else {
          //       recebeCodigoInsumoServicoComposicao =
          //         retorno_composicao[valores].codigo_composicao_servicos;
          //       recebeCodigoInsumoServicoComposicaoAlteracao =
          //         "<td>" +
          //         "<a href='#' data-id=" +
          //         retorno_composicao[valores]["codigo_composicao"] +
          //         " data-codigo-composicao-servico=" +
          //         retorno_composicao[valores].codigo_composicao_servicos +
          //         " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
          //         "</td>";

          //       recebeCodigoInsumosServicoComposicaoExcluir =
          //         "<td>" +
          //         "<a href='#' data-id=" +
          //         retorno_composicao[valores]["codigo_composicao"] +
          //         " data-codigo-composicao-insumo=" +
          //         retorno_composicao[valores].codigo_composicao_servicos +
          //         " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
          //         "</td>";

          //       recebeCodigoComposicaoCustoServico =
          //         "<td>" +
          //         "<a href='#' data-codigo-servico=" +
          //         retorno_composicao[valores]["codigo_composicao_servicos"] +
          //         " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
          //         "</td>";

          //       //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
          //       if (
          //         retorno_composicao[valores].preco_unitario_composicao != 0
          //       ) {
          //         let recebeQuantidade =
          //           retorno_composicao[valores].quantidade_composicao;
          //         let recebeTotalISC =
          //           recebeQuantidade *
          //           retorno_composicao[valores].preco_unitario_composicao;
          //         valoresTotalISC.push(recebeTotalISC);

          //         recebePrecoUnitarioInsumoServicoString =
          //           retorno_composicao[
          //             valores
          //           ].preco_unitario_composicao.toString();
          //         recebePrecoUnitarioInsumoServicoBR =
          //           "R$" +
          //           recebePrecoUnitarioInsumoServicoString.replace(".", ",");

          //         recebeTotalInsumoServicoComposicaoString =
          //           retorno_composicao[valores].total_composicao.toString();

          //         recebeTotalInsumoServicoComposicaoBR =
          //           "R$" +
          //           recebeTotalInsumoServicoComposicaoString.replace(".", ",");
          //       }
          //     }

          //     recebeTabelaComposicoes.innerHTML +=
          //       "<tr>" +
          //       "<td id='codigo-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       recebeCodigoInsumoServicoComposicao +
          //       "</td>" +
          //       "<td id='nome-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       retorno_composicao[valores]["descricao_composicao"] +
          //       "</td>" +
          //       "<td id='sigla-um-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       retorno_composicao[valores]["unidade_composicao"] +
          //       "</td>" +
          //       "<td id='quantidade-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       retorno_composicao[valores]["quantidade_composicao"] +
          //       "</td>" +
          //       "<td id='preco-unitario-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       recebePrecoUnitarioInsumoServicoBR +
          //       "</td>" +
          //       "<td id='total-detalhes-insumo-composicao-" +
          //       contagem_linha_composicao_opcoes +
          //       "'>" +
          //       recebeTotalInsumoServicoComposicaoBR +
          //       "</td>" +
          //       recebeCodigoInsumoServicoComposicaoAlteracao +
          //       recebeCodigoComposicaoCustoServico +
          //       recebeCodigoInsumosServicoComposicaoExcluir +
          //       // "<td>" +
          //       // "<a href='#' data-id=" +
          //       // retorno_composicao[valores]["codigo_composicao"] +
          //       // "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
          //       // "</td>" +
          //       "</tr>";

          //     // if (retorno_composicao[valores].codigo_composicao_insumos != null) {
          //     //   valoresCodigoDIC.push(retorno_composicao[valores].codigo_composicao_insumos)
          //     //   valoresNomeICDescricaoID.push(retorno_composicao[valores]["descricao_composicao"]);
          //     //   valoresDescricaoDIC.push(retorno_composicao[valores]["descricao_composicao"]);
          //     //   valoresSUMIC.push(retorno_composicao[valores]["unidade_composicao"]);
          //     //   valoresQuantidadeIC.push(retorno_composicao[valores]["quantidade_composicao"]);
          //     //   valoresPrecoUnitarioCI.push(retorno_composicao[valores]["preco_unitario_composicao"]);
          //     //   valoresTotalIC.push(retorno_composicao[valores]["total_composicao"]);
          //     // } else {
          //     //   valoresCodigoSCGravar.push(retorno_composicao[valores].codigo_composicao_servicos);
          //     //   valoresNomeSCGravar.push(retorno_composicao[valores]["descricao_composicao"]);
          //     //   valoresSUMSCGravar.push(retorno_composicao[valores]["unidade_composicao"]);
          //     //   valoresQuantidadeSCGravar.push(retorno_composicao[valores]["quantidade_composicao"]);
          //     //   valoresPrecoUnitarioSC.push(retorno_composicao[valores]["preco_unitario_composicao"]);
          //     //   valoresTotalComposicaoSC.push(retorno_composicao[valores]["total_composicao"]);
          //     // }
          //   }

          //   contagem_linha_composicao_opcoes++;

          //   $("#registros-composicoes").append(recebeTabelaComposicoes);

          //   let recebeLinhasTRC = $(
          //     "#tabela-registros-composicao tbody tr"
          //   ).length;
          //   $("#total-registros-composicao").html(
          //     "Quantidade de registros:" + recebeLinhasTRC
          //   );

          //   let somaTotalComposicao = valoresTotalISC.reduce(
          //     (acumuladorTotal, valorAtual) => {
          //       return acumuladorTotal + valorAtual;
          //     },
          //     0
          //   );

          //   guarda_valor_total_ci = somaTotalComposicao;

          //   // let recebeTotalComposicaoString = somaTotalComposicao.toString();

          //   // let recebeValorTotalComposicaoBR =
          //   //   "R$" + recebeTotalComposicaoString.replace(".", ",");

          //   // console.log(recebeValorTotalComposicaoBR); // Saída: 15

          //   // $("#total-composicao").html(
          //   //   "Total " + recebeValorTotalComposicaoBR
          //   // );

          //   // Garante que o valor é tratado como número float
          //   let valorNumerico = parseFloat(somaTotalComposicao || 0);

          //   // Arredonda com 4 casas e formata em estilo monetário brasileiro
          //   let recebeValorTotalComposicaoBR = valorNumerico.toLocaleString('pt-BR', {
          //     style: 'currency',
          //     currency: 'BRL',
          //     minimumFractionDigits: 4,
          //     maximumFractionDigits: 4
          //   });

          //   console.log(recebeValorTotalComposicaoBR); // Exemplo: R$ 424,6000

          //   $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);


          //   $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
          // } else {
          //   $("#registros-composicoes").html(
          //     "<tr><td colspan='6'>Nenhum registro localizado</td></tr>"
          //   );
          //   // $("#exibi-mensagem-falha-ao-buscar-composicao").html(
          //   //   "Erro ao buscar composição:" + retorno_composicao
          //   // );
          //   // $("#exibi-mensagem-falha-ao-buscar-composicao").show();
          //   // $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
          // }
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
  }
});

let recebeVerificacaoBIC = false;
let recebeVerificacaoBSC = false;
$("#adicionar-linhas-colunas-insumos-composicao").click(function (e) {
  e.preventDefault();

  debugger;

  $("#informacoes-insumo").show();
  $("#informacoes-servico").hide();

  recebeVerificacaoBIC = true;
  recebeVerificacaoBSC = false;
});

$("#adicionar-linhas-colunas-servico-composicao").click(function (e) {
  e.preventDefault();
  $("#informacoes-servico").show();
  $("#informacoes-insumo").hide();

  recebeVerificacaoBSC = true;
  recebeVerificacaoBIC = false;
});

let recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico = false;
let recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico = false;
$("#adicionar-linhas-colunas-insumos-composicao-servico-especifico").click(
  function (e) {
    e.preventDefault();
    debugger;

    $("#informacoes-insumo-servico-especifico").show();
    $("#informacoes-servico-servico-especifico").hide();

    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico = true;
    recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico = false;

    console.log(
      recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico +
      " - " +
      recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico
    );
  }
);

$("#adicionar-linhas-colunas-servico-composicao-servico-especifico").click(
  function (e) {
    e.preventDefault();
    debugger;
    $("#informacoes-servico-servico-especifico").show();
    $("#informacoes-insumo-servico-especifico").hide();

    recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico = true;
    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico = false;

    console.log(
      recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico +
      " - " +
      recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico
    );
  }
);

//let contagem_linhas_insumos_composicao = 1;

// let codigoDetalheInsumoComposicao;
// let descricaoDetalheInsumoComposicao;

// $(document).on("click", "#inserir-composicoes-insumo", function (e) {
//   e.preventDefault();
//   debugger;
//   let recebeCodigoIC = $("#codigo-insumo-preenchido-composicao").val();
//   let recebeNomeIC = $("#nome-insumo-composicao").val();
//   let recebeSUMIC = $("#sigla-um-insumo-composicao").val();
//   let recebeQuantidadeIC = $("#quantidade-insumos-composicao").val();
//   let recebePUIC = $("#pu-insumos-composicao").val();
//   let recebeDPIC = $("#dp-insumos-composicao").val();

//   let recebePUICCortado = recebePUIC.split("R$");

//   let recebePUICNumerico = recebePUICCortado[1];

//   let recebePUICFinalNumerico = recebePUICNumerico.replace(/,/g, ".");

//   let puicString = recebePUICFinalNumerico.replace(/\.(?=[^.]*$)/, "TEMP");

//   // Remover todos os outros pontos
//   puicString = puicString.replace(/\./g, "");

//   // Substituir o caractere temporário pelo ponto decimal
//   let puicDecimalString = puicString.replace("TEMP", ".");

//   // Converter para número decimal
//   let puicDecimal = parseFloat(puicDecimalString);

//   valoresCodigoICGravar.push(recebeCodigoIC);
//   valoresNomeICGravar.push(recebeNomeIC);
//   valoresSUMICGravar.push(recebeSUMIC);
//   valoresQuantidadeICGravar.push(recebeQuantidadeIC);
//   valoresPUICGravar.push(puicDecimal);
//   valoresDataPICGravar.push(recebeDPIC);

//   let recebeDescricaoDIC = $("#descricao-detalhe-insumo-composicao").val();

//   let recebeCodigoDIC = $("#codigo-detalhe-insumo-composicao").val();

//   let recebeTotalIC = recebeQuantidadeIC * puicDecimal;

//   valoresTotalICGravar.push(recebeTotalIC);

//   //usar esse codigo caso eu queira gravar o total final da composicao

//   // let somaTotalComposicaoGravar = valoresTotalICGravar.reduce(
//   //   (acumuladorTotal, valorAtual) => {
//   //     return acumuladorTotal + valorAtual;
//   //   },
//   //   0
//   // );

//   //valoresTotalComposicaoGravar.push(valoresTotalICGravar);

//   let recebePUICConvertido = parseFloat(puicDecimal);
//   let recebeQuantidadeICConvertido = parseInt(recebeQuantidadeIC);

//   valoresPUIC.push(recebePUICConvertido);

//   let recebeTabelaComposicoes = document.querySelector(
//     "#registros-composicoes"
//   );

//   //$("#registros-composicoes").html("");

//   let recebeTotalComposicaoString = recebeTotalIC.toString();

//   let recebeTotalPUICBR = "R$" + recebeTotalComposicaoString.replace(".", ",");

//   let recebeInformacaoDIC = "";

//   recebeInformacaoDIC = recebeDescricaoDIC;

//   let recebePrecoUnitarioIString = puicDecimal.toString();

//   let recebePrecoUnitarioIBR =
//     "R$" + recebePrecoUnitarioIString.replace(".", ",");

//   // valoresCodigoISC.push(recebeCodigoIC);

//   // valoresCodigoDIC.push(recebeCodigoDIC);

//   // valoresNomeICDescricaoID.push(recebeNomeIC);

//   // valoresDescricaoDIC.push(recebeInformacaoDIC);

//   // valoresSUMIC.push(recebeSUMIC);

//   // valoresQuantidadeIC.push(recebeQuantidadeICConvertido);

//   // valoresPrecoUnitarioCI.push(recebePrecoUnitarioIBR);

//   // valoresTotalIC.push(recebeTotalPUICBR);

//   // valores_insumo = {"tipo_composicao":"insumo","codigo":recebeCodigoIC,"nome":recebeNomeIC,"codigo_detalhe:":recebeCodigoDIC,"descricao_detalhe":recebeDescricaoDIC,
//   // "unidade":recebeSUMIC,"quantidade":recebeQuantidadeIC,"preco_unitario":recebePrecoUnitarioIBR,"total_composicao":recebeTotalPUICBR};

//   //repopularComposicaoIS.push(valores_insumo);

//   //console.log(repopularComposicaoIS);

//   let primeiraLinha = $("#tabela-registros-composicao tbody tr").first();

//   if (primeiraLinha.find("td").eq(0).text() === "Nenhum registro") {
//     $("#registros-composicoes").html("");

//     recebeTabelaComposicoes.innerHTML +=
//       "<tr>" +
//       "<td id='codigo-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeCodigoIC +
//       "</td>" +
//       "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeNomeIC +
//       " - Detalhes:" +
//       recebeInformacaoDIC +
//       "</td>" +
//       "<td id='sigla-um-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeSUMIC +
//       "</td>" +
//       "<td id='quantidade-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeQuantidadeIC +
//       "</td>" +
//       "<td id='preco-unitario-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebePrecoUnitarioIBR +
//       "</td>" +
//       "<td id='total-detalhes-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeTotalPUICBR +
//       "</td>" +
//       // "<td>" +
//       // "<input type='hidden' id='data-preco-insumo-composicao-" +
//       // contagem_linhas_insumos_composicao +
//       // "' value='" +
//       // recebeTotalPUICBR +
//       // "'/>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='../template/cadastros_insumos&codigo_insumo_alteracao=" +
//       // recebeCodigoIC +
//       // "'><i class='fas fa-edit fa-lg' title='Alterar Detalhe Composição'></i></a>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='#'><i class='fas fa-trash fa-lg' title='Excluir Detalhe Composição'></i></a>" +
//       // "</td>" +
//       "</tr>";
//   } else {
//     $("#registros-composicoes").html("");
//     recebeTabelaComposicoes.innerHTML +=
//       "<tr>" +
//       "<td id='codigo-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeCodigoIC +
//       "</td>" +
//       "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeNomeIC +
//       " - Detalhes:" +
//       recebeInformacaoDIC +
//       "</td>" +
//       "<td id='sigla-um-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeSUMIC +
//       "</td>" +
//       "<td id='quantidade-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeQuantidadeIC +
//       "</td>" +
//       "<td id='preco-unitario-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebePrecoUnitarioIBR +
//       "</td>" +
//       "<td id='total-detalhes-insumo-composicao-" +
//       contagem_linhas_insumos_composicao +
//       "'>" +
//       recebeTotalPUICBR +
//       "</td>" +
//       // "<td>" +
//       // "<input type='hidden' id='data-preco-insumo-composicao-" +
//       // contagem_linhas_insumos_composicao +
//       // "' value='" +
//       // recebeTotalPUICBR +
//       // "'/>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='../template/cadastros_insumos&codigo_insumo_alteracao=" +
//       // recebeCodigoIC +
//       // "'><i class='fas fa-edit fa-lg' title='Alterar Detalhe Composição'></i></a>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
//       // "</td>" +
//       // "<td>" +
//       // "<a href='#'><i class='fas fa-trash fa-lg' title='Excluir Detalhe Composição'></i></a>" +
//       // "</td>" +
//       "</tr>";
//   }

//   contagem_linhas_insumos_composicao++;

//   $("#registros-composicoes").append(recebeTabelaComposicoes);

//   let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;
//   $("#total-registros-composicao").html(
//     "Quantidade de registros:" + recebeLinhasTRC
//   );

//   let somaTotalComposicao = valoresTotalICGravar.reduce(
//     (acumuladorTotal, valorAtual) => {
//       return acumuladorTotal + valorAtual;
//     },
//     0
//   );

//   guarda_valor_total_ci = somaTotalComposicao;

//   let recebeTotalComposicaoStringInclusao = somaTotalComposicao.toString();

//   let recebeValorTotalComposicaoBR =
//     "R$" + recebeTotalComposicaoStringInclusao.replace(".", ",");

//   console.log(recebeValorTotalComposicaoBR); // Saída: 15

//   $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
// });

function controlaBuscaISComposicao() {
  debugger;

  if (
    url_atual_composicao ===
    "http://localhost/Projeto-Controle-Engenharia/visao/template/cadastros_servicos"
  ) {
    $(document).keydown(function (event) {
      debugger;
      if (event.keyCode === 9) {
        if (recebeVerificacaoBIC) {
          buscarInsumoComposicao();
        } else if (recebeVerificacaoBSC) {
          buscarServicoComposicao();
        }
      }
    });
  } else if (
    url_atual_composicao ===
    "http://localhost/Projeto-Controle-Engenharia/visao/template/cadastros_servicos&codigo_servico_alteracao=" +
    codigo_servicos_alteracao_todo
  ) {
    $(document).keydown(function (event) {
      debugger;
      if (event.keyCode === 9) {
        if (recebeVerificacaoBIC) {
          buscarInsumoComposicao();
        } else if (recebeVerificacaoBSC) {
          buscarServicoComposicao();
        }
      }
    });
  }
}

debugger;

$(document).keydown(function (event) {
  // debugger;
  if (
    url_atual_composicao ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos"
  ) {
    if (event.keyCode === 9) {
      if (verificaBuscaComposicaoInsumoServico === false) {
        if (recebeVerificacaoBIC) {
          buscarInsumoComposicao();
        } else if (recebeVerificacaoBSC) {
          buscarServicoComposicao();
        }
      } else {
        if (recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico) {
          BuscarInsumoComposicaoServicoEspecifico();
        } else if (
          recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico
        ) {
          BuscarServicoComposicaoServicoEspecifico();
        }
      }
    }
  } else if (url_atual_composicao === "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos&codigo_servico_alteracao=" +
    codigo_servicos_alteracao_todo) {
    debugger;
    if (event.keyCode === 9) {
      if (recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico) {
        BuscarInsumoComposicaoServicoEspecifico();
      } else if (
        recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico
      ) {
        BuscarServicoComposicaoServicoEspecifico();
      } else if (recebeVerificacaoBIC) {
        buscarInsumoComposicao();
      } else if (recebeVerificacaoBSC) {
        buscarServicoComposicao();
      }
    }
  }
});

// $(document).keydown(function (event) {
//   debugger;
//   if (event.keyCode === 9) {
//     if (recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico) {
//       buscarInsumoComposicao();
//     } else if (recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico) {
//       buscarServicoComposicao();
//     }
//   }
// });

let contagem_linha_insumos_composicao_opcoes = 1;

function montaTabelaInsumosComposicao() {
  debugger;

  // if (valoresCodigoComposicaoInsumoServicosGravados.length > 0) {
  //   $("#registros-composicoes").html("");

  //   let recebeTabelaComposicoes = document.querySelector(
  //     "#registros-composicoes"
  //   );

  //   let contagem_linha_composicao_opcoes = 1;

  //   valoresTotalISC.length = 0;

  //   for (
  //     let valores_insumo_composicao = 0;
  //     valores_insumo_composicao <
  //     valoresCodigoComposicaoInsumoServicosGravados.length;
  //     valores_insumo_composicao++
  //   ) {
  //     // console.log(
  //     //   valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]
  //     // );

  //     // console.log(valoresCodigoICGravar[valores_insumo_composicao]);

  //     // console.log(valoresNomeICGravar[valores_insumo_composicao]);

  //     // console.log(valoresSUMICGravar[valores_insumo_composicao]);

  //     // console.log(valoresQuantidadeICGravar[valores_insumo_composicao]);

  //     // console.log(valoresPUICGravar[valores_insumo_composicao]);

  //     // console.log(valoresDataPICGravar[valores_insumo_composicao]);

  //     // console.log(valoresTotalICGravar[valores_insumo_composicao]);

  //     recebeCodigoInsumoServicoComposicao = "";

  //     if (
  //       valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["codigo_gravado_composicao_insumo"] != undefined
  //     ) {
  //       recebeCodigoInsumoServicoComposicao =
  //       valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["codigo_insumo_composicao"];

  //       //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

  //       if (valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["preco_unitario_insumo_composicao"] != "") {
  //         let recebeQuantidade =
  //         valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["quantidade_insumo_composicao"];
  //         let recebeTotalISC =
  //           recebeQuantidade * valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["preco_unitario_insumo_composicao"];

  //         valoresTotalISC.push(recebeTotalISC);

  //         recebePrecoUnitarioInsumoServicoString =
  //           valoresPUICGravar[valores_insumo_composicao].toString();

  //         recebePrecoUnitarioInsumoServicoBR =
  //           "R$" + recebePrecoUnitarioInsumoServicoString.replace(".", ",");

  //         recebeTotalInsumoServicoComposicaoString =
  //           valoresTotalICGravar[valores_insumo_composicao].toString();

  //         recebeTotalInsumoServicoComposicaoBR =
  //           "R$" + recebeTotalInsumoServicoComposicaoString.replace(".", ",");

  //         //console.log(recebePrecoUnitarioInsumoBR);

  //         recebeTabelaComposicoes.innerHTML +=
  //           "<tr>" +
  //           "<td id='codigo-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebeCodigoInsumoServicoComposicao +
  //           "</td>" +
  //           "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["descricao_insumo_composicao"] +
  //           " - Detalhes:" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["descricao_insumo_composicao"] +
  //           "</td>" +
  //           "<td id='sigla-um-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["sigla_unidade_medida_insumo_composicao"] +
  //           "</td>" +
  //           "<td id='quantidade-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["quantidade_insumo_composicao"] +
  //           "</td>" +
  //           "<td id='preco-unitario-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebePrecoUnitarioInsumoServicoBR +
  //           "</td>" +
  //           "<td id='total-detalhes-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebeTotalInsumoServicoComposicaoBR +
  //           "</td>" +
  //           "<td>" +
  //           "<a href='#' data-id=" +
  //           valoresCodigoComposicaoInsumoServicosGravados[
  //             valores_insumo_composicao
  //           ]["codigo_gravado_composicao_insumo"] +
  //           "><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
  //           "</td>" +
  //           // "<td>" +
  //           // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
  //           // "</td>" +
  //           "<td>" +
  //           "<a href='#' data-id=" +
  //           valoresCodigoComposicaoInsumoServicosGravados[
  //             valores_insumo_composicao
  //           ]["codigo_gravado_composicao_insumo"] +
  //           "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
  //           "</td>" +
  //           "</tr>";

  //         contagem_linha_composicao_opcoes++;
  //       }
  //     } else {
  //       recebeCodigoInsumoServicoComposicao =
  //       valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["codigo_servico_composicao"];

  //       //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

  //       if (valoresPrecoUnitarioSC.length > 0) {
  //         let recebeQuantidade =
  //         valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["quantidade_servico_composicao"];
  //         let recebeTotalISC =
  //           recebeQuantidade *
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["preco_unitario_servico_composicao"];

  //         valoresTotalISC.push(recebeTotalISC);

  //         recebePrecoUnitarioInsumoServicoString =
  //         valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["preco_unitario_servico_composicao"].toString();

  //         recebePrecoUnitarioInsumoServicoBR =
  //           "R$" + recebePrecoUnitarioInsumoServicoString.replace(".", ",");

  //         recebeTotalInsumoServicoComposicaoString =
  //         valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["preco_total_servico_composicao"].toString();

  //         recebeTotalInsumoServicoComposicaoBR =
  //           "R$" + recebeTotalInsumoServicoComposicaoString.replace(".", ",");

  //         recebeTabelaComposicoes.innerHTML +=
  //           "<tr>" +
  //           "<td id='codigo-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebeCodigoInsumoServicoComposicao +
  //           "</td>" +
  //           "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["descricao_servico_composicao"] +
  //           " - Detalhes:" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["descricao_servico_composicao"] +
  //           "</td>" +
  //           "<td id='sigla-um-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["sigla_unidade_medida_servico_composicao"] +
  //           "</td>" +
  //           "<td id='quantidade-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           valoresCodigoComposicaoInsumoServicosGravados[valores_insumo_composicao]["quantidade_servico_composicao"] +
  //           "</td>" +
  //           "<td id='preco-unitario-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebePrecoUnitarioInsumoServicoBR +
  //           "</td>" +
  //           "<td id='total-detalhes-insumo-composicao-" +
  //           contagem_linha_insumos_composicao_opcoes +
  //           "'>" +
  //           recebeTotalInsumoServicoComposicaoBR +
  //           "</td>" +
  //           "<td>" +
  //           "<a href='#' data-id=" +
  //           valoresCodigoComposicaoInsumoServicosGravados[
  //             valores_insumo_composicao
  //           ]["codigo_gravado_composicao_servico"] +
  //           "><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
  //           "</td>" +
  //           // "<td>" +
  //           // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
  //           // "</td>" +
  //           "<td>" +
  //           "<a href='#' data-id=" +
  //           valoresCodigoComposicaoInsumoServicosGravados[
  //             valores_insumo_composicao
  //           ]["codigo_gravado_composicao_servico"] +
  //           "><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
  //           "</td>" +
  //           "</tr>";

  //         contagem_linha_composicao_opcoes++;
  //       }
  //     }

  //     $("#registros-composicoes").append(recebeTabelaComposicoes);

  //     let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;
  //     $("#total-registros-composicao").html(
  //       "Quantidade de registros:" + recebeLinhasTRC
  //     );

  //     let somaTotalComposicao = valoresTotalISC.reduce(
  //       (acumuladorTotal, valorAtual) => {
  //         return acumuladorTotal + valorAtual;
  //       },
  //       0
  //     );

  //     guarda_valor_total_ci = somaTotalComposicao;

  //     let recebeTotalComposicaoString = somaTotalComposicao.toString();

  //     let recebeValorTotalComposicaoBR =
  //       "R$" + recebeTotalComposicaoString.replace(".", ",");

  //     console.log(recebeValorTotalComposicaoBR); // Saída: 15

  //     $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);

  //     $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
  //   }
  // } else {
  //   $("#exibi-mensagem-falha-ao-buscar-composicao").html(
  //     "Erro ao buscar composição"
  //   );
  //   $("#exibi-mensagem-falha-ao-buscar-composicao").show();
  //   $("#exibi-mensagem-falha-ao-buscar-composicao").fadeOut(4000);
  // }

  if (
    recebeVerificacaoBooleanoInsumoComposicaoServicoEspecifico ||
    recebeVerificacaoBooleanoServicoComposicaoServicoEspecifico
  ) {
    if (recebeCodigoServicoInsumoInclusoComposicaoInclusa > 0) {
      $.ajax({
        url: "../../API/ComposicaoAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
          valor_codigo_busca_insumos_servicos_alteracao:
            recebeCodigoServicoInsumoInclusoComposicaoInclusa,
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
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos +
                  " id='alterarComposicaoServicoEspecifico'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_insumos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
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
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-servico=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='alterarComposicaoServicoEspecifico'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico =
                  "<td>" +
                  "<a href='#' data-codigo-servico=" +
                  retorno_composicao[valores]["codigo_composicao_servicos"] +
                  " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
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
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["descricao_composicao"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["unidade_composicao"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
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
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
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
                  " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico =
                  "<td>" +
                  "<a href='#' data-codigo-servico=" +
                  retorno_composicao[valores]["codigo_composicao_servicos"] +
                  " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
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
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["descricao_composicao"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["unidade_composicao"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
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
    if (recebe_codigo_servico_registrado > 0) {
      $.ajax({
        url: "../../API/ComposicaoAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
          valor_codigo_busca_insumos_servicos_alteracao:
            recebe_codigo_servico_registrado,
        },
        success: function (retorno_composicao) {
          debugger;

          $("#registros-composicoes").html("");

          let recebeTabelaComposicoes = document.querySelector(
            "#registros-composicoes"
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

                  //console.log(recebePrecoUnitarioInsumoBR);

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
                    " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";

                  recebeCodigoComposicaoCustoServico = "";
                }
              } else {
                recebeCodigoInsumoServicoComposicao =
                  retorno_composicao[valores].codigo_composicao_servicos;
                //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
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

                  recebeCodigoInsumoServicoComposicaoAlteracao =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao"] +
                    " data-codigo-composicao-servico=" +
                    retorno_composicao[valores].codigo_composicao_servicos +
                    " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                    "</td>";
                  recebeCodigoInsumosServicoComposicaoExcluir =
                    "<td>" +
                    "<a href='#' data-id=" +
                    retorno_composicao[valores]["codigo_composicao"] +
                    " data-codigo-composicao-servico=" +
                    retorno_composicao[valores].codigo_composicao_servicos +
                    " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                    "</td>";
                }
              }

              recebeTabelaComposicoes.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["descricao_composicao"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["unidade_composicao"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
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

            $("#registros-composicoes").append(recebeTabelaComposicoes);

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao tbody tr"
            ).length;
            $("#total-registros-composicao").html(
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

            $("#total-composicao").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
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
    } else if (codigo_servicos_alteracao_todo > 0) {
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

          $("#registros-composicoes").html("");

          let recebeTabelaComposicoes = document.querySelector(
            "#registros-composicoes"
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
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico = "";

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
                  " id='alterarComposicaoEspecifica'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                  "</td>";

                recebeCodigoInsumosServicoComposicaoExcluir =
                  "<td>" +
                  "<a href='#' data-id=" +
                  retorno_composicao[valores]["codigo_composicao"] +
                  " data-codigo-composicao-insumo=" +
                  retorno_composicao[valores].codigo_composicao_servicos +
                  " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                  "</td>";

                recebeCodigoComposicaoCustoServico =
                  "<td>" +
                  "<a href='#' data-codigo-servico=" +
                  retorno_composicao[valores]["codigo_composicao_servicos"] +
                  " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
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

              recebeTabelaComposicoes.innerHTML +=
                "<tr>" +
                "<td id='codigo-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebeCodigoInsumoServicoComposicao +
                "</td>" +
                "<td id='nome-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["descricao_composicao"] +
                "</td>" +
                "<td id='sigla-um-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["unidade_composicao"] +
                "</td>" +
                "<td id='quantidade-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                retorno_composicao[valores]["quantidade_composicao"] +
                "</td>" +
                "<td id='preco-unitario-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
                "'>" +
                recebePrecoUnitarioInsumoServicoBR +
                "</td>" +
                "<td id='total-detalhes-insumo-composicao-" +
                contagem_linha_insumos_composicao_opcoes +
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

            $("#registros-composicoes").append(recebeTabelaComposicoes);

            let recebeLinhasTRC = $(
              "#tabela-registros-composicao tbody tr"
            ).length;
            $("#total-registros-composicao").html(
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

            $("#total-composicao").html(
              "Total " + recebeValorTotalComposicaoBR
            );

            $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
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
  }

  // if (
  //   valores_composicao_insumo.length > 0
  // ) {

  //   $("#registros-composicoes").html("");

  //   let recebeTabelaComposicoes = document.querySelector(
  //     "#registros-composicoes"
  //   );

  //   for (let valores = 0; valores < valores_composicao_insumo.length; valores++) {
  //     recebeTabelaComposicoes.innerHTML +=
  //       "<tr>" +
  //       "<td id='codigo-insumo-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["codigo_ic"] +
  //       "</td>" +
  //       "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["nome"] +
  //       " - Detalhes:" +
  //       valores_composicao_insumo[valores]["descricao_detalhe_ic"] +
  //       "</td>" +
  //       "<td id='sigla-um-insumo-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["unidade"] +
  //       "</td>" +
  //       "<td id='quantidade-insumo-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["quantidade"] +
  //       "</td>" +
  //       "<td id='preco-unitario-insumo-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["preco_unitario"] +
  //       "</td>" +
  //       "<td id='total-detalhes-insumo-composicao-" +
  //       contagem_linha_insumos_composicao_opcoes +
  //       "'>" +
  //       valores_composicao_insumo[valores]["total_composicao"] +
  //       "</td>" +
  //       // "<td>" +
  //       // "<a href='#' data-id=" + valores_composicao_insumo[valores]["codigo_is_banco"] + "><i class='fas fa-edit fa-lg' title='Alterar Detalhe Composição'></i></a>" +
  //       // "</td>" +
  //       // "<td>" +
  //       // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
  //       // "</td>" +
  //       // "<td>" +
  //       // "<a href='#' data-id=" + valores_composicao_insumo[valores]["codigo_is_banco"] + "><i class='fas fa-trash fa-lg' title='Excluir Detalhe Composição'></i></a>" +
  //       // "</td>" +
  //       "</tr>";
  //   }

  //   contagem_linha_insumos_composicao_opcoes++;

  //   $("#registros-composicoes").append(recebeTabelaComposicoes);

  //   let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;
  //   $("#total-registros-composicao").html(
  //     "Quantidade de registros:" + recebeLinhasTRC
  //   );
  // }
}

//VERIFICAR SE O CODIGO ABAIXO SERA PRECISO

// let contagem_linha_servicos_composicao_opcoes = 1;

// function montaTabelaServicosComposicao(valores_composicao_is) {
//   debugger;

//   $("#registros-composicoes").html("");

//   let recebeTabelaComposicoes = document.querySelector(
//     "#registros-composicoes"
//   );
//   for (let valores = 0; valores < valores_composicao_is.length; valores++) {
//     console.log(valores_composicao_is[valores]["tipo_composicao"]);
//     recebeTabelaComposicoes.innerHTML = "";
//     if (valores_composicao_is[valores]["tipo_composicao"] === "insumo") {
//       recebeTabelaComposicoes +=
//         "<tr>" +
//         "<td id='codigo-insumo-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["codigo_ic"] +
//         "</td>" +
//         "<td id='nome-insumo-composicao-descricao-insumo-detalhe-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["nome"] +
//         " - Detalhes:" +
//         valores_composicao_is[valores]["descricao_detalhe_ic"] +
//         "</td>" +
//         "<td id='sigla-um-insumo-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["unidade"] +
//         "</td>" +
//         "<td id='quantidde-insumo-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["quantidade"] +
//         "</td>" +
//         "<td id='preco-unitario-insumo-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["preco_unitario"] +
//         "</td>" +
//         "<td id='total-detalhes-insumo-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["total_composicao"] +
//         "</td>" +
//         // "<td>" +
//         // "<a href='#' data-id=" + valores_composicao_is[valores]["codigo_ic"] + "><i class='fas fa-edit fa-lg' title='Alterar Detalhe Composição'></i></a>" +
//         // "</td>" +
//         // "<td>" +
//         // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
//         // "</td>" +
//         // "<td>" +
//         // "<a href='#' data-id=" + valores_composicao_is[valores]["codigo_ic"] + "><i class='fas fa-trash fa-lg' title='Excluir Detalhe Composição'></i></a>" +
//         // "</td>" +
//         "</tr>";
//     } else {
//       recebeTabelaComposicoes +=
//         "<tr>" +
//         "<td id='codigo-servico-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["codigo_sc"] +
//         "</td>" +
//         "<td id='nome-servico-composicao-descricao-insumo-detalhe-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["nome"] +
//         "</td>" +
//         "<td id='sigla-um-servico-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["unidade"] +
//         "</td>" +
//         "<td id='quantidde-servico-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["quantidade"] +
//         "</td>" +
//         "<td id='preco-unitario-servico-composicao-" +
//         contagem_linha_servicos_composicao_opcoes +
//         "'>" +
//         valores_composicao_is[valores]["preco_unitario"] +
//         "</td>" +
//         "<td id='total-servico-composicao-" +
//         contagem_linhas_servicos_composicao +
//         "'>" +
//         valores_composicao_is[valores]["total_composicao"] +
//         "</td>" +
//         // "<td>" +
//         // "<a href='#' data-id=" + valores_composicao_is[valores]["codigo_sc_banco"] + "><i class='fas fa-edit fa-lg' title='Alterar Detalhe Composição'></i></a>" +
//         // "</td>" +
//         // "<td>" +
//         // "<a href='#'><i class='fas fa-eye fa-lg' title='Visualizar Detalhe Composição'></i></a>" +
//         // "</td>" +
//         // "<td>" +
//         // "<a href='#' data-id=" + valores_composicao_is[valores]["codigo_sc_banco"] + "><i class='fas fa-trash fa-lg' title='Excluir Detalhe Composição'></i></a>" +
//         // "</td>" +
//         "</tr>";
//     }
//   }

//   contagem_linha_servicos_composicao_opcoes++;

//   $("#registros-composicoes").append(recebeTabelaComposicoes);

//   let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;
//   $("#total-registros-composicao").html(
//     "Quantidade de registros:" + recebeLinhasTRC
//   );
// }

$(document).on("click", "#busca-insumo-composicao-rapido", function (e) {
  e.preventDefault();

  debugger;

  $("#busca-insumo-composicao").prop("disabled", true);

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao: "todos_insumo_composicao",
      valor_busca_filtro_insumo_composicao: "todos_insumo_composicao",
      processo_insumos: "buscar_insumo_composicao",
    },
    success: function (retorno_insumos) {
      debugger;
      console.log(retorno_insumos);

      if (retorno_insumos.length > 0) {
        $("#exibi-insumo-composicao").html("");

        let recebe_tabela_composicao = document.querySelector(
          "#exibi-insumo-composicao"
        );

        for (let indice = 0; indice < retorno_insumos.length; indice++) {
          recebe_tabela_composicao +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_insumo_composicao' id='valor-insumo-composicao' value='" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "-" +
            retorno_insumos[indice].descricao_insumo +
            "-" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "-" +
            retorno_insumos[indice].descricao_unidade_medida +
            "-" +
            retorno_insumos[indice].preco_insumo +
            "'></td>" +
            "<td>" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].descricao_insumo +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "</td>" +
            "</tr>";
        }
        $("#exibi-insumo-composicao").append(
          recebe_tabela_composicao
        );
        $("#modal-busca-insumo-composicao").modal("show");
      } else {
        $("#exibi-insumo-composicao").html("");
        $("#exibi-insumo-composicao").append(
          "Nenhum registro localizado"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao").html(
        "Falha ao buscar insumo:" + error
      );
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).fadeOut(4000);
    },
  });
});

$(document).on("click", "#filtrar-insumo-composicao", function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_insumo_composicao = $("#filtro-selecionado-insumo-composicao").val();

  let recebe_valor_busca_insumo_composicao = $("#busca-insumo-composicao").val();

  if (recebe_filtro_selecionado_insumo_composicao === "todos_insumo_composicao") {
    recebe_valor_busca_insumo_composicao = "todos_insumo_composicao";
  }

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao: recebe_filtro_selecionado_insumo_composicao,
      valor_busca_filtro_insumo_composicao: recebe_valor_busca_insumo_composicao,
      processo_insumos: "buscar_insumo_composicao",
    },
    success: function (retorno_insumos) {
      debugger;
      console.log(retorno_insumos);

      if (retorno_insumos.length > 0) {
        $("#exibi-insumo-composicao").html("");

        let recebe_tabela_composicao = document.querySelector(
          "#exibi-insumo-composicao"
        );

        for (let indice = 0; indice < retorno_insumos.length; indice++) {
          recebe_tabela_composicao +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_insumo_composicao' id='valor-insumo-composicao' value='" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "-" +
            retorno_insumos[indice].descricao_insumo +
            "-" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "-" +
            retorno_insumos[indice].descricao_unidade_medida +
            "-" +
            retorno_insumos[indice].preco_insumo +
            "'></td>" +
            "<td>" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].descricao_insumo +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "</td>" +
            "</tr>";
        }
        $("#exibi-insumo-composicao").append(
          recebe_tabela_composicao
        );
        $("#modal-busca-insumo-composicao").modal("show");
      } else {
        $("#exibi-insumo-composicao").html("");
        $("#exibi-insumo-composicao").append(
          "Nenhum registro localizado"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao").html(
        "Falha ao buscar insumo:" + error
      );
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).fadeOut(4000);
    },
  });
});

function verificaCheckBoxInsumoComposicao(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_insumo_composicao']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_insumo_composicao']", function () {
  verificaCheckBoxInsumoComposicao(this);
});

let separador_insumo_composicao;
$(document).on("click", "#seleciona-insumo-composicao", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_insumo_composicao"]:checked').each(function () {
    separador_insumo_composicao = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_insumo_composicao).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-insumo-preenchido-composicao").val(valor);
      } else if (indice === 1) {
        $("#nome-insumo-composicao").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-insumo-composicao").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-insumo-composicao").val(valor);
      } else if (indice === 4) {
        $("#pu-insumos-composicao").maskMoney({
          prefix: "R$ ",
          thousands: ".",
          decimal: ",",
          precision: 4,
          allowZero: true,
          allowNegative: false
        });

        let preco = parseFloat(valor || 0);

        $("#pu-insumos-composicao").val(
          preco
        ).maskMoney('mask');
      }
    });

    $("#modal-busca-insumo-composicao").modal("toggle");
  });
});

$("#filtro-selecionado-insumo-composicao").change(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_insumo_composicao = $(this).val();

  if (recebe_filtro_selecionado_insumo_composicao === "todos_insumo_composicao") {
    $("#busca-insumo-composicao").prop("disabled", true);
    $("#busca-insumo-composicao").val("");
  } else if (recebe_filtro_selecionado_insumo_composicao === "codigo_auxiliar_insumo_composicao") {
    $("#busca-insumo-composicao").prop("disabled", false);
    $("#busca-insumo-composicao").val("");
  } else {
    $("#busca-insumo-composicao").prop("disabled", false);
    $("#busca-insumo-composicao").val("");
  }
});

$("#limpar-filtros-insumo-composicao").click(function (e) {
  debugger;

  let recebe_elemento_select_pesquisa_insumo_composicao_orcamento = document.querySelector(
    "#filtro-selecionado-insumo-composicao"
  );

  recebe_elemento_select_pesquisa_insumo_composicao_orcamento.selectedIndex = 0;

  $("#busca-insumo-composicao").val("");

  $("#busca-insumo-composicao").prop("disabled", true);
});

$(document).on("click", "#busca-servico-composicao-rapido", function (e) {
  e.preventDefault();

  debugger;
  $("#busca-servico-composicao").prop("disabled", true);
  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao: "todos_servico_composicao",
      valor_busca_servico_composicao: "todos_servico_composicao",
      processo_servicos: "buscar_servico_composicao",
    },
    success: function (retorno_servicos) {
      debugger;
      console.log(retorno_servicos.length);
      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao").html("");

        let recebe_tabela_servicos_composicao = document.querySelector(
          "#exibi-servico-composicao"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao' id='valor-servico-composicao' value='" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao").append(
          recebe_tabela_servicos_composicao
        );
      } else {
        $("#exibi-servico-composicao").html("");
        $("#exibi-servico-composicao").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $("#modal-busca-servico-composicao").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-orcmento").html("Falha ao buscar serviços:" + error);
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").fadeOut(4000);
    },
  });
});

$(document).on("click", "#filtrar-servico-composicao", function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_servico_composicao = $("#filtro-selecionado-servico-composicao").val();

  let recebe_valor_busca_servico_composicao = $("#busca-servico-composicao").val();

  if (recebe_filtro_selecionado_servico_composicao === "todos_servico_composicao") {
    recebe_valor_busca_servico_composicao = "todos_servico_composicao";
  }

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao: recebe_filtro_selecionado_servico_composicao,
      valor_busca_servico_composicao: recebe_valor_busca_servico_composicao,
      processo_servicos: "buscar_servico_composicao",
    },
    success: function (retorno_servicos) {
      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao").html("");

        let recebe_tabela_servicos_composicao = document.querySelector(
          "#exibi-servico-composicao"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao' id='valor-servico-composicao' value='" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao").append(
          recebe_tabela_servicos_composicao
        );
      } else {
        $("#exibi-servico-composicao").html("");
        $("#exibi-servico-composicao").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $("#modal-busca-servico-composicao").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-orcmento").html("Falha ao buscar serviços:" + error);
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").fadeOut(4000);
    },
  });
});

function verificaCheckBoxServicoComposicao(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_servico_composicao']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_servico_composicao']", function () {
  verificaCheckBoxServicoComposicao(this);
});

$(document).on("click", "#seleciona-servico-composicao", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_servico_composicao"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-servico-preenchido-composicao").val(valor);
      } else if (indice === 1) {
        $("#nome-servico-composicao").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-servico-composicao").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-servico-composicao").val(valor);
      } else if (indice === 4) {
        // $("#pu-servico-composicao-servico-especifico").maskMoney({
        //   prefix: "R$ ",
        //   thousands: ".",
        //   decimal: ",",
        //   precision: 4,
        //   allowZero: true,
        //   allowNegative: false
        // });

        // let preco = parseFloat(valor || 0);

        // $("#pu-servico-composicao-servico-especifico").val(
        //   preco
        // ).maskMoney('mask');
      }
    });

    $("#modal-busca-servico-composicao").modal("toggle");
  });
});

$("#filtro-selecionado-servico-composicao").change(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_servico_composicao = $(this).val();

  if (recebe_filtro_selecionado_servico_composicao === "todos_servico_composicao") {
    $("#busca-servico-composicao").prop("disabled", true);
    $("#busca-servico-composicao").val("");
  } else if (recebe_filtro_selecionado_servico_composicao === "codigo_auxiliar_servico_composicao") {
    $("#busca-servico-composicao").prop("disabled", false);
    $("#busca-servico-composicao").val("");
  } else {
    $("#busca-servico-composicao").prop("disabled", false);
    $("#busca-servico-composicao").val("");
  }
});

$("#limpar-filtros-servico-composicao").click(function (e) {
  debugger;

  let recebe_elemento_select_pesquisa_servico_composicao_orcamento = document.querySelector(
    "#filtro-selecionado-servico-composicao"
  );

  recebe_elemento_select_pesquisa_servico_composicao_orcamento.selectedIndex = 0;

  $("#busca-servico-composicao").val("");

  $("#busca-servico-composicao").prop("disabled", true);
});

$(document).on("click", "#busca-um-servico-composicao-rapido", function (e) {
  e.preventDefault();

  debugger;
  $("#busca-um-composicao").prop("disabled", true);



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
      $("#exibi-um-composicao").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_composicao' id='valor-UM' value='" +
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
        $("#exibi-um-composicao").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-busca-unidade-medida-composicao").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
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

function verificaCheckBoxUnidadeMedidaServicoComposicao(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_servicos_composicao']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_servicos_composicao']", function () {
  verificaCheckBoxUnidadeMedidaServicoComposicao(this);
});

$(document).on("click", "#filtrar-um-composicao", function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_um_servicos_composicao = $("#filtro-selecionado-um-composicao").val();

  let recebe_valor_busca_um_servicos_composicao = $("#busca-um-composicao").val();

  if (recebe_filtro_selecionado_um_servicos_composicao === "todos") {
    recebe_valor_busca_um_servicos_composicao = "todos";
  }

  $.ajax({
    url: "../../API/UnidadeMedidaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: recebe_filtro_selecionado_um_servicos_composicao,
      valor_BuscaUnidadeM: recebe_valor_busca_um_servicos_composicao,
      processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-composicao").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_composicao' id='valor-UM' value='" +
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
        $("#exibi-um-composicao").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-busca-unidade-medida-composicao").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-composicao").html("Falha ao buscar unidade medida:" + error);
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao").show();
      $("#exibi-mensagem-falha-ao-buscar-unidade-medida-composicao").fadeOut(4000);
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

let separador_um_servicos_composicao = "";
$("#seleciona-um-composicao").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_servicos_composicao"]:checked').each(function () {
    separador_um_servicos_composicao = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_um_servicos_composicao).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#sigla-um-servico-composicao").val(valor);
      } else {
        $("#descricao-um-servico-composicao").val(valor);
      }
    });

    $("#modal-busca-unidade-medida-composicao").modal("toggle");
  });
});

$("#limpar-filtros-um-composicao").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_elemento_select_pesquisa_servico_composicao = document.querySelector(
    "#filtro-selecionado-um-composicao"
  );

  recebe_elemento_select_pesquisa_servico_composicao.selectedIndex = 0;

  $("#busca-um-composicao").val("");

  $("#busca-um-composicao").prop("disabled", true);
});

$("#filtro-selecionado-um-composicao").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_um_composicao = $(this).val();

  if (recebe_filtro_selecionado_um_composicao === "todos") {
    $("#busca-um-composicao").val("");

    $("#busca-um-composicao").prop("disabled", true);
  } else if (recebe_filtro_selecionado_um_composicao === "sigla_unidade_medida_servicos") {
    $("#busca-um-composicao").val("");

    $("#busca-um-composicao").prop("disabled", false);
  } else {
    $("#busca-um-composicao").val("");

    $("#busca-um-composicao").prop("disabled", false);
  }
});

function buscarInsumoComposicao() {
  debugger;
  let recebeCodigoIFC = $("#codigo-insumo-preenchido-composicao").val();

  let recebeDescricaoIC = $("#nome-insumo-composicao").val();

  $("#codigo-insumo-preenchido-composicao").val("");
  $("#nome-insumo-composicao").val("");
  $("#sigla-um-insumo-composicao").val("");
  $("#descricao-um-insumo-composicao").val("");
  $("#pu-insumos-composicao").val("");

  let recebe_filtro_desejado_busca_atalho_insumo_composicao;
  let recebe_valor_busca_atalho_insumo_composicao;

  if (recebeCodigoIFC !== "") {
    recebe_filtro_desejado_busca_atalho_insumo_composicao = "codigo_auxiliar_insumo_composicao";
    recebe_valor_busca_atalho_insumo_composicao = recebeCodigoIFC;
  } else {
    recebe_filtro_desejado_busca_atalho_insumo_composicao = "descricao_insumo_composicao";
    recebe_valor_busca_atalho_insumo_composicao = recebeDescricaoIC;
  }

  let recebePrecoInsumo = "R$";
  let recebePrecoInsumoString = "";

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao: recebe_filtro_desejado_busca_atalho_insumo_composicao,
      valor_busca_filtro_insumo_composicao: recebe_valor_busca_atalho_insumo_composicao,
      processo_insumos: "buscar_insumo_composicao",
    },
    success: function (retorno_insumos) {
      debugger;
      if (retorno_insumos.length > 0) {
        for (
          let valor_insumo = 0;
          valor_insumo < retorno_insumos.length;
          valor_insumo++
        ) {
          $("#codigo-insumo-preenchido-composicao").val(
            retorno_insumos[valor_insumo].codigo_insumos_formulario
          );
          $("#nome-insumo-composicao").val(
            retorno_insumos[valor_insumo].descricao_insumo
          );

          $("#sigla-um-insumo-composicao").val(
            retorno_insumos[valor_insumo].sigla_unidade_medida_insumo
          );
          $("#descricao-um-insumo-composicao").val(
            retorno_insumos[valor_insumo].descricao_unidade_medida
          );

          recebePrecoInsumoString =
            retorno_insumos[valor_insumo].preco_insumo.toString();
          recebePrecoInsumo += recebePrecoInsumoString.replace(".", ",");

          $("#pu-insumos-composicao").val(recebePrecoInsumo);
        }
      } else {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).html("Nenhum insumo localizado");
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao").html(
        "Falha ao buscar insumo:" + error
      );
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).fadeOut(4000);
    },
  });
}

$("#limpar-campos-cadastro-insumo-composicao").click(function (e) {
  e.preventDefault();

  debugger;

  $("#codigo-insumo-preenchido-composicao").val("");
  $("#nome-insumo-composicao").val("");
  $("#sigla-um-insumo-composicao").val("");
  $("#descricao-um-insumo-composicao").val("");
  $("#quantidade-insumos-composicao").val("");
  $("#pu-insumos-composicao").val("");
  $("#dp-insumos-composicao").val("");
})

function BuscarInsumoComposicaoServicoEspecifico() {
  debugger;
  let recebeCodigoInsumoComposicaoModalServico = $(
    "#codigo-insumo-preenchido-composicao-servico-especifico"
  ).val();

  let recebeNomeInsumoComposicaoModalServico = $(
    "#nome-insumo-composicao-servico-especifico"
  ).val();

  $("#codigo-insumo-preenchido-composicao-servico-especifico").val("");
  $("#nome-insumo-composicao-servico-especifico").val("");
  $("#sigla-um-insumo-composicao-servico-especifico").val("");
  $("#descricao-um-insumo-composicao-servico-especifico").val("");
  $("#pu-insumos-composicao-servico-especifico").val("");

  let recebePrecoInsumoComposicaoModalServico = "R$";
  let recebePrecoInsumoComposicaoModalServicoString = "";

  let recebe_filtro_desejado_busca_atalho_insumo_composicao;
  let recebe_valor_busca_atalho_insumo_composicao;

  if (recebeCodigoInsumoComposicaoModalServico !== "") {
    recebe_filtro_desejado_busca_atalho_insumo_composicao = "codigo_auxiliar_insumo_composicao";
    recebe_valor_busca_atalho_insumo_composicao = recebeCodigoInsumoComposicaoModalServico;
  } else {
    recebe_filtro_desejado_busca_atalho_insumo_composicao = "descricao_insumo_composicao";
    recebe_valor_busca_atalho_insumo_composicao = recebeNomeInsumoComposicaoModalServico;
  }

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao: recebe_filtro_desejado_busca_atalho_insumo_composicao,
      valor_busca_filtro_insumo_composicao: recebe_valor_busca_atalho_insumo_composicao,
      processo_insumos: "buscar_insumo_composicao",
    },
    success: function (retorno_insumos) {
      debugger;
      if (retorno_insumos.length > 0) {
        for (
          let valor_insumo = 0;
          valor_insumo < retorno_insumos.length;
          valor_insumo++
        ) {
          $("#codigo-insumo-preenchido-composicao-servico-especifico").val(
            retorno_insumos[valor_insumo].codigo_insumos_formulario
          );
          $("#nome-insumo-composicao-servico-especifico").val(
            retorno_insumos[valor_insumo].descricao_insumo
          );

          $("#sigla-um-insumo-composicao-servico-especifico").val(
            retorno_insumos[valor_insumo].sigla_unidade_medida_insumo
          );
          $("#descricao-um-insumo-composicao-servico-especifico").val(
            retorno_insumos[valor_insumo].descricao_unidade_medida
          );


          $("#pu-insumos-composicao-servico-especifico").maskMoney({
            prefix: "R$ ",
            thousands: ".",
            decimal: ",",
            precision: 4,
            allowZero: true,
            allowNegative: false
          });

          // Quando for atribuir o valor:
          let preco = parseFloat(retorno_insumos[valor_insumo].preco_insumo || 0);
          $("#pu-insumos-composicao-servico-especifico").val(preco).maskMoney('mask');


          // //codigo antigo
          // recebePrecoInsumoComposicaoModalServicoString =
          //   retorno_insumos[valor_insumo].preco_insumo.toString();
          // recebePrecoInsumoComposicaoModalServico +=
          //   recebePrecoInsumoComposicaoModalServicoString.replace(".", ",");

          // $("#pu-insumos-composicao-servico-especifico").val(
          //   recebePrecoInsumoComposicaoModalServico
          // );
        }
      } else {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
        ).html("Nenhum registro localizado");
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
        ).fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $(
        "#corpo-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
      ).html("Falha ao buscar insumo:" + error);
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico"
      ).fadeOut(4000);
    },
  });
}

function preparaValorBRPrecoServico(event) {
  event.preventDefault();
  debugger;
  $("#pu-servico-composicao").maskMoney({
    prefix: "R$ ",
    thousands: ".",
    decimal: ",",
    precision: 4,
  });
}

// $(document).on("load", "#pu-insumos-composicao", function (e) {
//   $("#pu-insumos-composicao").maskMoney({
//     prefix: "R$ ",
//     thousands: ".",
//     decimal: ",",
//     precision: 4,
//   });
// });

// $(document).on("load", "#pu-insumos-composicao", function (e) {
//   $(this).maskMoney({
//     prefix: "R$ ",
//     thousands: ".",
//     decimal: ",",
//     precision: 4,
//   });
// });
// $(document).on("focus", "#pu_servico_composicao", function (e) {
//   e.preventDefault();
//   //debugger;

// });

$(document).on(
  "click",
  "#exibe-modal-detalhes-insumo-composicao",
  function (e) {
    e.preventDefault();

    debugger;

    $.ajax({
      url: "../../API/DetalhesAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_filtro_bdic: "todos_detalhes",
        valor_buscadic: "todos_detalhes",
        valor_CodigoIDC: $("#codigo-insumo-preenchido-composicao").val(),
        processo_detalhes: "buscar_detalhes_ic",
      },
      success: function (retorno_detalhes) {
        debugger;

        $("#exibi-detalhes-composicao").html("");

        let recebeTabelaDC = document.querySelector(
          "#exibi-detalhes-composicao"
        );

        if (retorno_detalhes.length > 0) {
          for (
            let detalhes_insumo = 0;
            detalhes_insumo < retorno_detalhes.length;
            detalhes_insumo++
          ) {
            recebeTabelaDC.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_detalhe_insumo_composicao' id='valor-detalhe-insumo-composicao'  value='" +
              retorno_detalhes[detalhes_insumo].codigo_detalhes +
              "-" +
              retorno_detalhes[detalhes_insumo].descricao_detalhe +
              "'><td>" +
              retorno_detalhes[detalhes_insumo].codigo_auxiliar +
              "</td><td>" +
              retorno_detalhes[detalhes_insumo].descricao_detalhe +
              "</td></td>" +
              "</tr>";
          }
          $("#exibi-detalhes-composicao").append(recebeTabelaDC);
        } else {
          $("#exibi-detalhes-composicao").append("Nenhum registro encontrado");
        }

        $("#modal-exibe-detalhes-insumo-composicao").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(error);
      },
    });
  }
);

$("#filtro-selecionado-detalhes-insumo-composicao").change(function (e) {
  let recebeFiltroDIC = $(
    "#filtro-selecionado-detalhes-insumo-composicao"
  ).val();

  if (recebeFiltroDIC === "todos_detalhes") {
    $("#valor-busca-detalhe-insumo-composicao").prop("disabled", true);
    $("#valor-busca-detalhe-insumo-composicao").val("");
  } else {
    $("#valor-busca-detalhe-insumo-composicao").prop("disabled", false);
  }
});

$("#filtrar-detalhes-insumo-composicao").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeFiltroDIC = $(
    "#filtro-selecionado-detalhes-insumo-composicao"
  ).val();

  let recebeValorBuscaDIC = $("#valor-busca-detalhe-insumo-composicao").val();

  if (recebeFiltroDIC === "todos_detalhes") {
    $.ajax({
      url: "../../API/DetalhesAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_filtro_bdic: "todos_detalhes",
        valor_buscadic: "todos_detalhes",
        valor_CodigoIDC: $("#codigo-insumo-preenchido-composicao").val(),
        processo_detalhes: "buscar_detalhes_ic",
      },
      success: function (retorno_detalhes) {
        debugger;

        $("#exibi-detalhes-composicao").html("");

        let recebeTabelaDC = document.querySelector(
          "#exibi-detalhes-composicao"
        );

        if (retorno_detalhes.length > 0) {
          for (
            let detalhes_insumo = 0;
            detalhes_insumo < retorno_detalhes.length;
            detalhes_insumo++
          ) {
            recebeTabelaDC.innerHTML +=
              "<tr>" +
              "<td><input type='checkbox' name='valor_detalhe_insumo_composicao' id='valor-detalhe-insumo-composicao'  value='" +
              retorno_detalhes[detalhes_insumo].codigo_detalhes +
              "-" +
              retorno_detalhes[detalhes_insumo].descricao_detalhe +
              "'><td>" +
              retorno_detalhes[detalhes_insumo].codigo_auxiliar +
              "</td><td>" +
              retorno_detalhes[detalhes_insumo].descricao_detalhe +
              "</td></td>" +
              "</tr>";
          }
          $("#exibi-detalhes-composicao").append(recebeTabelaDC);
        } else {
          $("#exibi-detalhes-composicao").append("Nenhum registro encontrado");
        }

        $("#modal-exibe-detalhes-insumo-composicao").modal("show");
      },
      error: function (xhr, status, error) {
        console.log(error);
      },
    });
  } else if (
    recebeFiltroDIC === "codigo_auxiliar_detalhes" ||
    recebeFiltroDIC === "descricao_detalhes"
  ) {
    if (recebeValorBuscaDIC === "") {
      $("#corpo-mensagem-campo-vazio-busca-detalhes-insumo").html(
        "Favor preencher oque deseja pesquisar"
      );
      $("#mensagem-campo-vazio-busca-detalhes-insumo").show();
      $("#mensagem-campo-vazio-busca-detalhes-insumo").fadeOut(4000);
    } else {
      $.ajax({
        url: "../../API/DetalhesAPI.php",
        type: "get",
        dataType: "json",
        data: {
          valor_filtro_bdic: recebeFiltroDIC,
          valor_buscadic: recebeValorBuscaDIC,
          valor_CodigoIDC: $("#codigo-insumo-preenchido-composicao").val(),
          processo_detalhes: "buscar_detalhes_ic",
        },
        success: function (retorno_detalhes) {
          debugger;

          $("#exibi-detalhes-composicao").html("");

          let recebeTabelaDC = document.querySelector(
            "#exibi-detalhes-composicao"
          );

          if (retorno_detalhes.length > 0) {
            for (
              let detalhes_insumo = 0;
              detalhes_insumo < retorno_detalhes.length;
              detalhes_insumo++
            ) {
              recebeTabelaDC.innerHTML +=
                "<tr>" +
                "<td><input type='checkbox' name='valor_detalhe_insumo_composicao' id='valor-detalhe-insumo-composicao'  value='" +
                retorno_detalhes[detalhes_insumo].codigo_detalhes +
                "-" +
                retorno_detalhes[detalhes_insumo].descricao_detalhe +
                "'><td>" +
                retorno_detalhes[detalhes_insumo].codigo_auxiliar +
                "</td><td>" +
                retorno_detalhes[detalhes_insumo].descricao_detalhe +
                "</td></td>" +
                "</tr>";
            }
            $("#exibi-detalhes-composicao").append(recebeTabelaDC);
          } else {
            $("#exibi-detalhes-composicao").append(
              "Nenhum registro encontrado"
            );
          }

          $("#modal-exibe-detalhes-insumo-composicao").modal("show");
        },
        error: function (xhr, status, error) {
          console.log(error);
        },
      });
    }
  }
});

//nao sera mais utilizado
// $("#selecao-detalhes-insumo-composicao").click(function (e) {
//   e.preventDefault();

//   debugger;

//   let recebeCodigoDIC = 0;
//   //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
//   $('input[name="valor_detalhe_insumo_composicao"]:checked').each(function () {
//     let separador = this.value.split("-");

//     //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
//     $(separador).each(function (indice, valor) {
//       debugger;
//       if (indice === 0) {
//         recebeCodigoDIC = valor;
//         $("#codigo-detalhe-insumo-composicao").val(valor);
//       } else {
//         $("#descricao-detalhe-insumo-composicao").val(valor);
//       }
//     });
//   });

//   let recebePDIC = "R$";
//   let recebePDICString = "";
//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/DetalhesAPI.php",
//     type: "get",
//     dataType: "json",
//     data: {
//       valor_codigo_dpic: recebeCodigoDIC,
//       processo_detalhes: "busca_preco_detalhes_ic",
//     },
//     success: function (retorno_detalhes) {
//       debugger;

//       if (retorno_detalhes.length > 0) {
//         for (
//           let exibe_puic = 0;
//           exibe_puic < retorno_detalhes.length;
//           exibe_puic++
//         ) {
//           recebePDICString =
//             retorno_detalhes[exibe_puic].preco_unitario.toString();
//           recebePDIC += recebePDICString.replace(".", ",");
//         }

//         $("#pu-insumos-composicao").val(recebePDIC);
//         $("#modal-exibe-detalhes-insumo-composicao").modal("toggle");
//       }
//     },
//     error: function (xhr, status, error) {
//       console.log(error);
//     },
//   });
// });

$(document).on("click", "#gravar-composicoes-insumo", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoIC = $("#codigo-insumo-preenchido-composicao").val();
  let recebeNomeIC = $("#nome-insumo-composicao").val();
  let recebeSUMIC = $("#sigla-um-insumo-composicao").val();
  let recebeQuantidadeIC = $("#quantidade-insumos-composicao").val();
  let recebePUIC = $("#pu-insumos-composicao").val();
  let recebeDPIC = $("#dp-insumos-composicao").val();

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

  console.log(recebe_codigo_servico_registrado);

  if (recebe_codigo_servico_registrado > 0) {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_descricao_composicao_insumo: valoresNomeICGravar,
        valor_sigla_unidade_medida_composicao_insumo: valoresSUMICGravar,
        valor_quantidade_composicao_insumo: valoresQuantidadeICGravar,
        valor_preco_unitario_composicao_insumo: valoresPUICGravar,
        valor_total_composicao_insumo: valoresTotalICGravar,
        valor_data_composicao_insumo: valoresDataPICGravar,
        valor_codigo_ic: valoresCodigoICGravar,
        valor_codigo_servico_registrado: recebe_codigo_servico_registrado,
        processo_composicao: "inserir_composicao_insumo",
      },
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

          $("#corpo-mensagem-composicao-inserida").html(
            "Composição insumo inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida").show();
          $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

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
          $("#corpo-mensagem-falha-inserir-composicao").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao").show();
          $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao").html(
          "Falha ao inserir composição insumo" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao").show();
        $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_descricao_composicao_insumo: valoresNomeICGravar,
        valor_sigla_unidade_medida_composicao_insumo: valoresSUMICGravar,
        valor_quantidade_composicao_insumo: valoresQuantidadeICGravar,
        valor_preco_unitario_composicao_insumo: valoresPUICGravar,
        valor_total_composicao_insumo: valoresTotalICGravar,
        valor_data_composicao_insumo: valoresDataPICGravar,
        valor_codigo_ic: valoresCodigoICGravar,
        valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
        processo_composicao: "inserir_composicao_insumo",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        if (retorno.length > 0) {
          $("#corpo-mensagem-composicao-inserida").html(
            "Composição insumo inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida").show();
          $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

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

          $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);

          $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao").show();
          $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao").html(
          "Falha ao inserir composição insumo" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao").show();
        $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
      },
    });
  }
});

$(document).on(
  "click",
  "#gravar-composicoes-insumo-servico-especifico",
  function (e) {
    e.preventDefault();

    debugger;

    let recebeCodigoInsumoComposicaoModalServico = $(
      "#codigo-insumo-preenchido-composicao-servico-especifico"
    ).val();
    let recebeNomeInsumoComposicaoModalServico = $(
      "#nome-insumo-composicao-servico-especifico"
    ).val();
    let recebeSiglaUnidadeMedidaInsumoComposicaoModalServico = $(
      "#sigla-um-insumo-composicao-servico-especifico"
    ).val();
    let recebeQuantidadeInsumoComposicaoModalServico = $(
      "#quantidade-insumos-composicao-servico-especifico"
    ).val();
    let recebePrecoUnitarioInsumoComposicaoModalServico = $(
      "#pu-insumos-composicao-servico-especifico"
    ).val();
    let recebeDataPrecoInsumoComposicaoModalServico = $(
      "#dp-insumos-composicao-servico-especifico"
    ).val();
    let recebeCodigoServicoInsumoComposicaoModalServico = $(
      "#exibicao-codigo-servicos-servico-especifico"
    ).val();

    recebeCodigoServicoInsumoInclusoComposicaoInclusa =
      recebeCodigoServicoInsumoComposicaoModalServico;

    let recebePrecoUnitarioInsumoComposicaoModalServicoCortado =
      recebePrecoUnitarioInsumoComposicaoModalServico.split("R$");

    let recebePrecoUnitarioInsumoComposicaoModalServicoNumerico =
      recebePrecoUnitarioInsumoComposicaoModalServicoCortado[1];

    let recebePrecoUnitarioInsumoComposicaoModalServicoFinalNumerico =
      recebePrecoUnitarioInsumoComposicaoModalServicoNumerico.replace(
        /,/g,
        "."
      );

    let precoUnitarioInsumoComposicaoModalServicoString =
      recebePrecoUnitarioInsumoComposicaoModalServicoFinalNumerico.replace(
        /\.(?=[^.]*$)/,
        "TEMP"
      );

    // Remover todos os outros pontos
    precoUnitarioInsumoComposicaoModalServicoString =
      precoUnitarioInsumoComposicaoModalServicoString.replace(/\./g, "");

    // Substituir o caractere temporário pelo ponto decimal
    let pretoUnitarioInsumoComposicaoModalServicoDecimalString =
      precoUnitarioInsumoComposicaoModalServicoString.replace("TEMP", ".");

    // Converter para número decimal
    let precoUnitarioInsumoComposicaoModalServicoDecimal = parseFloat(
      pretoUnitarioInsumoComposicaoModalServicoDecimalString
    );

    valoresCodigoICGravar.push(recebeCodigoInsumoComposicaoModalServico);
    valoresNomeICGravar.push(recebeNomeInsumoComposicaoModalServico);
    valoresSUMICGravar.push(
      recebeSiglaUnidadeMedidaInsumoComposicaoModalServico
    );
    valoresQuantidadeICGravar.push(
      recebeQuantidadeInsumoComposicaoModalServico
    );
    valoresPUICGravar.push(precoUnitarioInsumoComposicaoModalServicoDecimal);
    valoresDataPICGravar.push(recebeDataPrecoInsumoComposicaoModalServico);

    let recebeTotalInsumoComposicaoServicoEspecifico =
      precoUnitarioInsumoComposicaoModalServicoDecimal *
      recebeQuantidadeInsumoComposicaoModalServico;

    valoresTotalICGravar.push(recebeTotalInsumoComposicaoServicoEspecifico);

    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_descricao_composicao_insumo: valoresNomeICGravar,
        valor_sigla_unidade_medida_composicao_insumo: valoresSUMICGravar,
        valor_quantidade_composicao_insumo: valoresQuantidadeICGravar,
        valor_preco_unitario_composicao_insumo: valoresPUICGravar,
        valor_total_composicao_insumo: valoresTotalICGravar,
        valor_data_composicao_insumo: valoresDataPICGravar,
        valor_codigo_ic: valoresCodigoICGravar,
        valor_codigo_servico_registrado:
          recebeCodigoServicoInsumoComposicaoModalServico,
        processo_composicao: "inserir_composicao_insumo",
      },
      success: function (retorno_insumo) {
        debugger;

        if (retorno_insumo.length > 0) {
          $("#corpo-mensagem-composicao-inserida-modal-servico").html(
            "Composição insumo inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida-modal-servico").show();
          $("#exibi-mensagem-composicao-inserida-modal-servico").fadeOut(4000);

          valoresCodigoICGravar.length = 0;
          valoresNomeICGravar.length = 0;
          valoresQuantidadeICGravar.length = 0;
          valoresSUMICGravar.length = 0;
          valoresPUICGravar.length = 0;
          valoresTotalICGravar.length = 0;
          valoresDataPICGravar.length = 0;

          montaTabelaInsumosComposicao();
        } else {
          $("#corpo-mensagem-falha-inserir-composicao-modal-servico").html(
            "Falha ao inserir composição de insumo" + retorno_insumo
          );
          $("#exibi-mensagem-falha-inserir-composicao-modal-servico").show();
          $("#exibi-mensagem-falha-inserir-composicao-modal-servico").fadeOut(
            4000
          );
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao-modal-servico").html(
          "Falha ao inserir composição de insumo" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao-modal-servico").show();
        $("#exibi-mensagem-falha-inserir-composicao-modal-servico").fadeOut(
          4000
        );
      },
    });
  }
);

// $("#cadastrar-composicoes-insumo").click(function (e) {
//   e.preventDefault();

//   debugger;

//   // let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   console.log($("#codigo-insumo-composicao-" + index).text());

//   //   valoresCodigoIC.push($("#codigo-insumo-composicao-" + index).text());
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   console.log();

//   //   valoresNomeICDescricaoIDC.push(
//   //     $(
//   //       "#nome-insumo-composicao-descricao-insumo-detalhe-composicao-" + index
//   //     ).text()
//   //   );
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   valoresSUMIC.push($("#sigla-um-insumo-composicao-" + index).text());
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   valoresQuantidadeIC.push(
//   //     $("#quantidade-insumo-composicao-" + index).text()
//   //   );
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   valoresPUIC.push($("#preco-unitario-insumo-composicao-" + index).text());
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   valoresTotalDIC.push(
//   //     $("#total-detalhes-insumo-composicao-" + index).text()
//   //   );
//   // }

//   // for (let index = 0; index <= recebeLinhasTRC; index++) {
//   //   if (index === 0) {
//   //     index++;
//   //   } else {
//   //     index = index;
//   //   }

//   //   valoresDataPIC.push($("#data-preco-insumo-composicao-" + index).val());
//   // }

//   if (recebe_codigo_servico_registrado > 0) {
//     $.ajax({
//       url: "http://localhost/Projeto-Controle-Engenharia/API/ComposicaoAPI.php",
//       type: "post",
//       dataType: "json",
//       data: {
//         valor_descricaoi_descricao_dic: valoresNomeICGravar,
//         valor_sumic: valoresSUMICGravar,
//         valor_quantidadeic: valoresQuantidadeICGravar,
//         valor_pucic: valoresPUICGravar,
//         valor_totalic: valoresTotalICGravar,
//         valor_dic: valoresDataPICGravar,
//         valor_codigo_ic: valoresCodigoICGravar,
//         valor_codigo_servico_registrado: recebe_codigo_servico_registrado,
//         processo_composicao: "inserir_composicao_insumo",
//       },
//       success: function (retorno) {
//         debugger;
//         console.log(retorno);
//         if (retorno.length > 0) {
//           $("#corpo-mensagem-composicao-inserida").html(
//             "Composição insumo inserida com sucesso"
//           );
//           $("#exibi-mensagem-composicao-inserida").show();
//           $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

//           // valores_insumo += {"tipo_composicao":"insumo"};
//           // for (let codigoic = 0; codigoic < valoresCodigoICGravar.length; codigoic++) {
//           //   valores_insumo += {"codigo_insumoc":valoresCodigoICGravar[codigoic]};
//           // }

//           // for (let codigos_banco_ic = 0; codigos_banco_ic < valoresNomeICDescricaoID.length; codigos_banco_ic++) {
//           //   console.log(retorno[codigos_banco_ic]);

//           //   valores_insumo = {
//           //     "tipo_composicao": "insumo", "codigo_ic": valoresCodigoISC[codigos_banco_ic], "nome": valoresNomeICDescricaoID[codigos_banco_ic],
//           //     "codigo_detalhe": valoresCodigoDIC[codigos_banco_ic], "descricao_detalhe_ic": valoresNomeICDescricaoID[codigos_banco_ic], "unidade": valoresSUMIC[codigos_banco_ic],
//           //     "quantidade": valoresQuantidadeIC[codigos_banco_ic], "preco_unitario": valoresPrecoUnitarioCI[codigos_banco_ic],
//           //     "total_composicao": valoresTotalIC[codigos_banco_ic]
//           //   };
//           //   repopularComposicaoIS.push(valores_insumo);
//           // }

//           //console.log(repopularComposicaoIS);

//           montaTabelaInsumosComposicao();

//           let somaTotalComposicao = valoresTotalICGravar.reduce(
//             (acumuladorTotal, valorAtual) => {
//               return acumuladorTotal + valorAtual;
//             },
//             0
//           );

//           guarda_valor_total_ci = somaTotalComposicao;

//           let recebeTotalComposicaoString = somaTotalComposicao.toString();

//           let recebeValorTotalComposicaoBR =
//             "R$" + recebeTotalComposicaoString.replace(".", ",");

//           console.log(recebeValorTotalComposicaoBR); // Saída: 15

//           $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);

//           $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
//         } else {
//           $("#corpo-mensagem-falha-inserir-composicao").html(
//             "Falha ao inserir composição insumo" + retorno
//           );
//           $("#exibi-mensagem-falha-inserir-composicao").show();
//           $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//         }
//       },
//       error: function (xhr, status, error) {
//         $("#corpo-mensagem-falha-inserir-composicao").html(
//           "Falha ao inserir composição insumo" + error
//         );
//         $("#exibi-mensagem-falha-inserir-composicao").show();
//         $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//       },
//     });
//   } else {
//     $.ajax({
//       url: "http://localhost/Projeto-Controle-Engenharia/API/ComposicaoAPI.php",
//       type: "post",
//       dataType: "json",
//       data: {
//         valor_descricaoi_descricao_dic: valoresNomeICGravar,
//         valor_sumic: valoresSUMICGravar,
//         valor_quantidadeic: valoresQuantidadeICGravar,
//         valor_pucic: valoresPUICGravar,
//         valor_totalic: valoresTotalICGravar,
//         valor_dic: valoresDataPICGravar,
//         valor_codigo_ic: valoresCodigoICGravar,
//         valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
//         processo_composicao: "inserir_composicao_insumo",
//       },
//       success: function (retorno) {
//         debugger;
//         console.log(retorno);
//         if (retorno.length > 0) {
//           $("#corpo-mensagem-composicao-inserida").html(
//             "Composição insumo inserida com sucesso"
//           );
//           $("#exibi-mensagem-composicao-inserida").show();
//           $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

//           // valores_insumo += {"tipo_composicao":"insumo"};
//           // for (let codigoic = 0; codigoic < valoresCodigoICGravar.length; codigoic++) {
//           //   valores_insumo += {"codigo_insumoc":valoresCodigoICGravar[codigoic]};
//           // }

//           // for (let codigos_banco_ic = 0; codigos_banco_ic < valoresNomeICDescricaoID.length; codigos_banco_ic++) {
//           //   console.log(retorno[codigos_banco_ic]);

//           //   valores_insumo = {
//           //     "tipo_composicao": "insumo", "codigo_ic": valoresCodigoISC[codigos_banco_ic], "nome": valoresNomeICDescricaoID[codigos_banco_ic],
//           //     "codigo_detalhe": valoresCodigoDIC[codigos_banco_ic], "descricao_detalhe_ic": valoresNomeICDescricaoID[codigos_banco_ic], "unidade": valoresSUMIC[codigos_banco_ic],
//           //     "quantidade": valoresQuantidadeIC[codigos_banco_ic], "preco_unitario": valoresPrecoUnitarioCI[codigos_banco_ic],
//           //     "total_composicao": valoresTotalIC[codigos_banco_ic]
//           //   };
//           //   repopularComposicaoIS.push(valores_insumo);
//           // }

//           //console.log(repopularComposicaoIS);

//           montaTabelaInsumosComposicao();

//           let somaTotalComposicao = valoresTotalICGravar.reduce(
//             (acumuladorTotal, valorAtual) => {
//               return acumuladorTotal + valorAtual;
//             },
//             0
//           );

//           guarda_valor_total_ci = somaTotalComposicao;

//           let recebeTotalComposicaoString = somaTotalComposicao.toString();

//           let recebeValorTotalComposicaoBR =
//             "R$" + recebeTotalComposicaoString.replace(".", ",");

//           console.log(recebeValorTotalComposicaoBR); // Saída: 15

//           $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);

//           $("#pu-servico-composicao").val(recebeValorTotalComposicaoBR);
//         } else {
//           $("#corpo-mensagem-falha-inserir-composicao").html(
//             "Falha ao inserir composição insumo" + retorno
//           );
//           $("#exibi-mensagem-falha-inserir-composicao").show();
//           $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//         }
//       },
//       error: function (xhr, status, error) {
//         $("#corpo-mensagem-falha-inserir-composicao").html(
//           "Falha ao inserir composição insumo" + error
//         );
//         $("#exibi-mensagem-falha-inserir-composicao").show();
//         $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//       },
//     });
//   }
// });

function buscarServicoComposicao() {
  debugger;

  let recebeCodigoSFC = $("#codigo-servico-preenchido-composicao").val();

  let recebeDescricaoSC = $("#nome-servico-composicao").val();
  //$("#pu-servico-composicao").val("");

  $("#codigo-servico-preenchido-composicao").val("");
  $("#nome-servico-composicao").val("");
  $("#sigla-um-servico-composicao").val("");
  $("#descricao-um-servico-composicao").val("");
  // $("#pu-insumos-composicao").val("");

  let recebe_filtro_desejado_busca_atalho_servico_composicao;
  let recebe_valor_busca_atalho_servico_composicao;

  if (recebeCodigoSFC !== "") {
    recebe_filtro_desejado_busca_atalho_servico_composicao = "codigo_auxiliar_servico_composicao";
    recebe_valor_busca_atalho_servico_composicao = recebeCodigoSFC;
  } else {
    recebe_filtro_desejado_busca_atalho_servico_composicao = "descricao_servico_composicao";
    recebe_valor_busca_atalho_servico_composicao = recebeDescricaoSC;
  }

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao: recebe_filtro_desejado_busca_atalho_servico_composicao,
      valor_busca_servico_composicao: recebe_valor_busca_atalho_servico_composicao,
      processo_servicos: "buscar_servico_composicao",
    },
    success: function (retorno_servicos) {
      debugger;

      $("#codigo-servico-preenchido-composicao").val("");
      $("#nome-servico-composicao").val("");
      $("#sigla-um-servico-composicao").val("");
      $("#descricao-um-servico-composicao").val("");
      $("#quantidade-servico-composicao").val("");

      //console.log(retorno_servicos[0]);

      if (retorno_servicos.length > 0) {
        for (
          let valores_servico = 0;
          valores_servico < retorno_servicos.length;
          valores_servico++
        ) {
          $("#codigo-servico-preenchido-composicao").val(
            retorno_servicos[valores_servico].codigo_servicos_formulario
          );
          $("#nome-servico-composicao").val(
            retorno_servicos[valores_servico].descricao_servicos
          );
          $("#sigla-um-servico-composicao").val(
            retorno_servicos[valores_servico].sigla_unidade_medida_servicos
          );
          $("#descricao-um-servico-composicao").val(
            retorno_servicos[valores_servico].descricao_unidade_medida_servicos
          );
        }

        let valorAtualizadoPUICS = 0;
        let valorAtualizadoQuantidadeICS = 0;
        let valorFinalPUS = 0;

        for (let index = 0; index < valoresPUIC.length; index++) {
          valorAtualizadoPUICS += valoresPUIC[index];
        }

        for (let index = 0; index < valoresQuantidadeIC.length; index++) {
          valorAtualizadoQuantidadeICS += valoresQuantidadeIC[index];
        }

        valorFinalPUS = valorAtualizadoPUICS * valorAtualizadoQuantidadeICS;

        let recebeFinalPUSString = valorFinalPUS.toString();

        let recebeValorTotalPUSBR =
          "R$" + recebeFinalPUSString.replace(".", ",");

        //$("#pu-servico-composicao").val(recebeValorTotalPUSBR);
      } else {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).html("Nenhum serviço localizado");
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
        ).fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao").html(
        "Falha ao buscar serviços:" + error
      );
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao"
      ).fadeOut(4000);
    },
  });
}

$("#limpar-campos-cadastro-servico-composicao").click(function (e) {
  e.preventDefault();

  debugger;

  $("#codigo-servico-preenchido-composicao").val("");
  $("#nome-servico-composicao").val("");
  $("#sigla-um-servico-composicao").val("");
  $("#descricao-um-servico-composicao").val("");
  $("#quantidade-servico-composicao").val("");
})

function BuscarServicoComposicaoServicoEspecifico() {
  debugger;
  let recebeCodigoServicoComposicaoModalServico = $(
    "#codigo-servico-preenchido-composicao-servico-especifico"
  ).val();

  let recebeNomeServicoComposicaoModalServico = $(
    "#nome-servico-composicao-servico-especifico"
  ).val();

  let recebe_filtro_desejado_busca_atalho_servico_composicao_especifico;
  let recebe_valor_busca_atalho_servico_composicao_especifico;

  //$("#pu-servico-composicao").val("");

  if (recebeCodigoServicoComposicaoModalServico !== "") {
    recebe_filtro_desejado_busca_atalho_servico_composicao_especifico = "codigo_auxiliar_servico_composicao";
    recebe_valor_busca_atalho_servico_composicao_especifico = recebeCodigoServicoComposicaoModalServico;
  } else {
    recebe_filtro_desejado_busca_atalho_servico_composicao_especifico = "descricao_servico_composicao";
    recebe_valor_busca_atalho_servico_composicao_especifico = recebeNomeServicoComposicaoModalServico;
  }

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao: recebe_filtro_desejado_busca_atalho_servico_composicao_especifico,
      valor_busca_servico_composicao: recebe_valor_busca_atalho_servico_composicao_especifico,
      processo_servicos: "buscar_servico_composicao",
    },
    success: function (retorno_servicos) {
      debugger;

      $("#codigo-servico-preenchido-composicao-servico-especifico").val("");
      $("#nome-servico-composicao-servico-especifico").val("");
      $("#sigla-um-servico-composicao-servico-especifico").val("");
      $("#descricao-um-servico-composicao-servico-especifico").val("");
      $("#quantidade_servico_composicao").val("");

      //console.log(retorno_servicos[0]);

      if (retorno_servicos.length > 0) {
        for (
          let valores_servico = 0;
          valores_servico < retorno_servicos.length;
          valores_servico++
        ) {
          $("#codigo-servico-preenchido-composicao-servico-especifico").val(
            retorno_servicos[valores_servico].codigo_servicos_formulario
          );
          $("#nome-servico-composicao-servico-especifico").val(
            retorno_servicos[valores_servico].descricao_servicos
          );
          $("#sigla-um-servico-composicao-servico-especifico").val(
            retorno_servicos[valores_servico].sigla_unidade_medida_servicos
          );
          $("#descricao-um-servico-composicao-servico-especifico").val(
            retorno_servicos[valores_servico].descricao_unidade_medida_servicos
          );
        }

        let valorAtualizadoPUICS = 0;
        let valorAtualizadoQuantidadeICS = 0;
        let valorFinalPUS = 0;

        for (let index = 0; index < valoresPUIC.length; index++) {
          valorAtualizadoPUICS += valoresPUIC[index];
        }

        for (let index = 0; index < valoresQuantidadeIC.length; index++) {
          valorAtualizadoQuantidadeICS += valoresQuantidadeIC[index];
        }

        valorFinalPUS = valorAtualizadoPUICS * valorAtualizadoQuantidadeICS;

        let recebeFinalPUSString = valorFinalPUS.toString();

        let recebeValorTotalPUSBR =
          "R$" + recebeFinalPUSString.replace(".", ",");

        $("#pu-servico-composicao").val(recebeValorTotalPUSBR);
      } else {
        $(
          "#corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).html("Nenhum registro localizado");
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico").html(
        "Falha ao buscar serviços:" + error
      );
      $(
        "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
      ).show();
      $(
        "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
      ).fadeOut(4000);
    },
  });
}

let contagem_linhas_servicos_composicao = 1;

// $("#inserir-composicoes-servico").click(function (e) {
//   e.preventDefault();

//   debugger;

//   let recebeCodigoSC = $("#codigo-servico-preenchido-composicao").val();
//   let recebeNomeSC = $("#nome-servico-composicao").val();
//   let recebeSUMSC = $("#sigla-um-servico-composicao").val();
//   let recebeQuantidadeSC = $("#quantidade-servico-composicao").val();
//   let recebePUSC = $("#pu-servico-composicao").val();

//   let recebeTotalPUSCBR = "";
//   let puscDecimal = "";
//   let recebeTotalSC = "";
//   let recebeTotalComposicaoSString = "";
//   let recebeTotalComposicaoSBR = "";

//   if (recebePUSC != "" && recebePUSC != 0) {
//     let recebePUSCCortado = recebePUSC.split("R$");

//     let recebePUSCNumerico = recebePUSCCortado[1];

//     let recebePUSCFinalNumerico = recebePUSCNumerico.replace(/,/g, ".");

//     //let recebePUSCFinalNumerico = recebePUSC;

//     let puscString = recebePUSCFinalNumerico.replace(/\.(?=[^.]*$)/, "TEMP");

//     // Remover todos os outros pontos
//     puscString = puscString.replace(/\./g, "");

//     // Substituir o caractere temporário pelo ponto decimal
//     let puscDecimalString = puscString.replace("TEMP", ".");

//     // Converter para número decimal
//     puscDecimal = parseFloat(puscDecimalString);

//     recebeTotalSC = recebeQuantidadeSC * puscDecimal;

//     //recebeTotalPUSCBR = recebeTotalSC;
//     recebeTotalComposicaoSString = recebeTotalSC.toString();

//     recebeTotalComposicaoSBR =
//       "R$" + recebeTotalComposicaoSString.replace(".", ",");

//     valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
//   } else {
//     recebeTotalComposicaoSBR = "R$" + 0;
//     valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
//     puscDecimal = 0;

//     recebeTotalSC = 0;
//   }

//   valoresCodigoSCGravar.push(recebeCodigoSC);
//   valoresNomeSCGravar.push(recebeNomeSC);
//   valoresSUMSCGravar.push(recebeSUMSC);
//   valoresQuantidadeSCGravar.push(recebeQuantidadeSC);
//   valoresPUSCGravar.push(puscDecimal);
//   valoresTotalSCGravar.push(recebeTotalSC);

//   let recebePrecoUnitarioCString = puscDecimal.toString();

//   let recebePrecoUnitarioCBR =
//     "R$" + recebePrecoUnitarioCString.replace(".", ",");

//   valoresPrecoUnitarioSC.push(recebePrecoUnitarioCBR);

//   // let valores_servico = {"tipo_composicao":"servico","codigo":recebeCodigoSC,"nome":recebeNomeSC,"unidade":recebeSUMSC,"quantidade":recebeQuantidadeSC,
//   //   "preco_unitario":recebePrecoUnitarioCBR,"total_composicao":recebeTotalComposicaoSBR
//   // };

//   // repopularComposicaoIS.push(valores_servico);

//   let recebeTabelaComposicoes = document.querySelector(
//     "#registros-composicoes"
//   );

//   recebeTabelaComposicoes.innerHTML +=
//     "<tr>" +
//     "<td id='codigo-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebeCodigoSC +
//     "</td>" +
//     "<td id='nome-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebeNomeSC +
//     "</td>" +
//     "<td id='sigla-um-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebeSUMSC +
//     "</td>" +
//     "<td id='quantidade-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebeQuantidadeSC +
//     "</td>" +
//     "<td id='preco-unitario-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebePUSC +
//     "</td>" +
//     "<td id='total-servico-composicao-" +
//     contagem_linhas_servicos_composicao +
//     "'>" +
//     recebeTotalComposicaoSBR +
//     "</td>" +
//     "</tr>";

//   contagem_linhas_servicos_composicao++;
//   $("#registros-composicoes").append(recebeTabelaComposicoes);

//   let recebeLinhasTRC = $("#tabela-registros-composicao tbody tr").length;

//   $("#total-registros-composicao").html(
//     "Quantidade de registros:" + recebeLinhasTRC
//   );

//   let somaTotalComposicaoS = valoresTotalSCGravar.reduce(
//     (acumuladorTotal, valorAtual) => {
//       return acumuladorTotal + valorAtual;
//     },
//     0
//   );

//   let total_composicoes = guarda_valor_total_ci + somaTotalComposicaoS;

//   let recebeTotalComposicaoString = total_composicoes.toString();

//   let recebeValorTotalComposicaoBR =
//     "R$" + recebeTotalComposicaoString.replace(".", ",");

//   $("#total-composicao").html("");
//   $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
// });

$(document).on("click", "#gravar-composicoes-servico", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoSC = $("#codigo-servico-preenchido-composicao").val();
  let recebeNomeSC = $("#nome-servico-composicao").val();
  let recebeSUMSC = $("#sigla-um-servico-composicao").val();
  let recebeQuantidadeSC = $("#quantidade-servico-composicao").val();
  let recebePUSC = $("#pu-servico-composicao").val();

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

  valoresCodigoSCGravar.push(recebeCodigoSC);
  valoresNomeSCGravar.push(recebeNomeSC);
  valoresSUMSCGravar.push(recebeSUMSC);
  valoresQuantidadeSCGravar.push(recebeQuantidadeSC);
  valoresPUSCGravar.push(puscDecimal);
  valoresTotalSCGravar.push(recebeTotalSC);

  let recebePrecoUnitarioCString = puscDecimal.toString();

  let recebePrecoUnitarioCBR =
    "R$" + recebePrecoUnitarioCString.replace(".", ",");

  valoresPrecoUnitarioSC.push(recebePrecoUnitarioCBR);

  if (recebe_codigo_servico_registrado > 0) {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_descricaosc: valoresNomeSCGravar,
        valor_sumsc: valoresSUMSCGravar,
        valor_quantidadesc: valoresQuantidadeSCGravar,
        valor_pusc: valoresPUSCGravar,
        valor_totalsc: valoresTotalSCGravar,
        valor_codigo_sc: valoresCodigoSCGravar,
        valor_codigo_servico_registrado: recebe_codigo_servico_registrado,
        processo_composicao: "inserir_composicao_servico",
      },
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

          $("#corpo-mensagem-composicao-inserida").html(
            "Composição serviço inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida").show();
          $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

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

          $("#total-composicao").html("");
          $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao").show();
          $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao").html(
          "Falha ao inserir composição serviço" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao").show();
        $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valor_descricaosc: valoresNomeSCGravar,
        valor_sumsc: valoresSUMSCGravar,
        valor_quantidadesc: valoresQuantidadeSCGravar,
        valor_pusc: valoresPUSCGravar,
        valor_totalsc: valoresTotalSCGravar,
        valor_codigo_sc: valoresCodigoSCGravar,
        valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
        processo_composicao: "inserir_composicao_servico",
      },
      success: function (retorno) {
        debugger;
        if (retorno.length > 0) {
          $("#corpo-mensagem-composicao-inserida").html(
            "Composição serviço inserida com sucesso"
          );
          $("#exibi-mensagem-composicao-inserida").show();
          $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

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

          $("#total-composicao").html("");
          $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
        } else {
          $("#corpo-mensagem-falha-inserir-composicao").html(
            "Falha ao inserir composição insumo" + retorno
          );
          $("#exibi-mensagem-falha-inserir-composicao").show();
          $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-inserir-composicao").html(
          "Falha ao inserir composição serviço" + error
        );
        $("#exibi-mensagem-falha-inserir-composicao").show();
        $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#gravar-composicoes-servico-especifico", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoServicoComposicaoModalServico = $(
    "#codigo-servico-preenchido-composicao-servico-especifico"
  ).val();

  let recebeNomeServicoComposicaoModalServico = $(
    "#nome-servico-composicao-servico-especifico"
  ).val();

  let recebeSiglaUnidadeMedidaServicoComposicaoModalServico = $(
    "#sigla-um-servico-composicao-servico-especifico"
  ).val();

  let recebeQuantidadeServicoComposicaoModalServico = $(
    "#quantidade-servico-composicao-servico-especifico"
  ).val();

  let recebePrecoUnitarioServicoComposicaoModalServico = $(
    "#pu-servico-composicao-servico-especifico"
  ).val();

  let recebeCodigoServicoComposicaoModalServicoEspecifico = $(
    "#exibicao-codigo-servicos-servico-especifico"
  ).val();

  recebeCodigoServicoInsumoInclusoComposicaoInclusa =
    recebeCodigoServicoComposicaoModalServicoEspecifico;

  let recebePrecoUnitarioServicoComposicaoModalServicoCortado =
    recebePrecoUnitarioServicoComposicaoModalServico.split("R$");

  let recebePrecoUnitarioServicoComposicaoModalServicoNumerico =
    recebePrecoUnitarioServicoComposicaoModalServicoCortado[1];

  let recebePrecoUnitarioServicoComposicaoModalServicoFinalNumerico =
    recebePrecoUnitarioServicoComposicaoModalServicoNumerico.replace(/,/g, ".");

  let precoUnitarioServicoComposicaoModalServicoString =
    recebePrecoUnitarioServicoComposicaoModalServicoFinalNumerico.replace(
      /\.(?=[^.]*$)/,
      "TEMP"
    );

  // Remover todos os outros pontos
  precoUnitarioServicoComposicaoModalServicoString =
    precoUnitarioServicoComposicaoModalServicoString.replace(/\./g, "");

  // Substituir o caractere temporário pelo ponto decimal
  let pretoUnitarioServicoComposicaoModalServicoDecimalString =
    precoUnitarioServicoComposicaoModalServicoString.replace("TEMP", ".");

  // Converter para número decimal
  let precoUnitarioServicoComposicaoModalServicoDecimal = parseFloat(
    pretoUnitarioServicoComposicaoModalServicoDecimalString
  );

  valoresCodigoSCGravar.push(recebeCodigoServicoComposicaoModalServico);
  valoresNomeSCGravar.push(recebeNomeServicoComposicaoModalServico);
  valoresSUMSCGravar.push(
    recebeSiglaUnidadeMedidaServicoComposicaoModalServico
  );
  valoresQuantidadeSCGravar.push(recebeQuantidadeServicoComposicaoModalServico);
  valoresPUSCGravar.push(precoUnitarioServicoComposicaoModalServicoDecimal);

  let recebeTotalServicoComposicaoServicoEspecifico =
    recebeQuantidadeServicoComposicaoModalServico *
    precoUnitarioServicoComposicaoModalServicoDecimal;

  valoresTotalSCGravar.push(recebeTotalServicoComposicaoServicoEspecifico);

  $.ajax({
    url: "../../API/ComposicaoAPI.php",
    type: "post",
    dataType: "json",
    data: {
      valor_descricaosc: valoresNomeSCGravar,
      valor_sumsc: valoresSUMSCGravar,
      valor_quantidadesc: valoresQuantidadeSCGravar,
      valor_pusc: valoresPUSCGravar,
      valor_totalsc: valoresTotalSCGravar,
      valor_codigo_sc: valoresCodigoSCGravar,
      valor_codigo_servico_registrado:
        recebeCodigoServicoComposicaoModalServicoEspecifico,
      processo_composicao: "inserir_composicao_servico",
    },
    success: function (retorno_servico) {
      debugger;
      if (retorno_servico.length > 0) {
        $("#corpo-mensagem-composicao-inserida-modal-servico").html(
          "Composição serviço inserida com sucesso"
        );
        $("#exibi-mensagem-composicao-inserida-modal-servico").show();
        $("#exibi-mensagem-composicao-inserida-modal-servico").fadeOut(4000);

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-inserir-composicao-modal-servico").html(
          "Falha ao inserir serviço composição" + retorno_servico
        );
        $("#exibi-mensagem-falha-inserir-composicao-modal-servico").show();
        $("#exibi-mensagem-falha-inserir-composicao-modal-servico").fadeOut(
          4000
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-inserir-composicao-modal-servico").html(
        "Falha ao inserir serviço composição" + error
      );
      $("#exibi-mensagem-falha-inserir-composicao-modal-servico").show();
      $("#exibi-mensagem-falha-inserir-composicao-modal-servico").fadeOut(4000);
    },
  });
});

// $("#gravar-composicoes-servico").click(function (e) {
//   e.preventDefault();

//   debugger;

//   let recebeCodigoSC = $("#codigo-servico-preenchido-composicao").val();
//   let recebeNomeSC = $("#nome-servico-composicao").val();
//   let recebeSUMSC = $("#sigla-um-servico-composicao").val();
//   let recebeQuantidadeSC = $("#quantidade-servico-composicao").val();
//   let recebePUSC = $("#pu-servico-composicao").val();

//   let puscDecimal = "";
//   let recebeTotalSC = "";
//   let recebeTotalComposicaoSString = "";
//   let recebeTotalComposicaoSBR = "";

//   if (recebePUSC != "") {
//     let recebePUSCCortado = recebePUSC.split("R$");

//     let recebePUSCNumerico = recebePUSCCortado[1];

//     let recebePUSCFinalNumerico = recebePUSCNumerico.replace(/,/g, ".");

//     let puscString = recebePUSCFinalNumerico.replace(/\.(?=[^.]*$)/, "TEMP");

//     // Remover todos os outros pontos
//     puscString = puscString.replace(/\./g, "");

//     // Substituir o caractere temporário pelo ponto decimal
//     let puscDecimalString = puscString.replace("TEMP", ".");

//     // Converter para número decimal
//     puscDecimal = parseFloat(puscDecimalString);

//     recebeTotalSC = recebeQuantidadeSC * puscDecimal;

//     //recebeTotalPUSCBR = recebeTotalSC;
//     recebeTotalComposicaoSString = recebeTotalSC.toString();

//     recebeTotalComposicaoSBR =
//       "R$" + recebeTotalComposicaoSString.replace(".", ",");

//     valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
//   } else {
//     recebeTotalComposicaoSBR = "R$" + 0;
//     valoresTotalComposicaoSC.push(recebeTotalComposicaoSBR);
//     puscDecimal = 0;

//     recebeTotalSC = 0;
//   }

//   valoresCodigoSCGravar.push(recebeCodigoSC);
//   valoresNomeSCGravar.push(recebeNomeSC);
//   valoresSUMSCGravar.push(recebeSUMSC);
//   valoresQuantidadeSCGravar.push(recebeQuantidadeSC);
//   valoresPUSCGravar.push(puscDecimal);
//   valoresTotalSCGravar.push(recebeTotalSC);

//   let recebePrecoUnitarioCString = puscDecimal.toString();

//   let recebePrecoUnitarioCBR =
//     "R$" + recebePrecoUnitarioCString.replace(".", ",");

//   valoresPrecoUnitarioSC.push(recebePrecoUnitarioCBR);

//   if (recebe_codigo_servico_registrado > 0) {
//     $.ajax({
//       url: "http://localhost/Projeto-Controle-Engenharia/API/ComposicaoAPI.php",
//       type: "post",
//       dataType: "json",
//       data: {
//         valor_descricaosc: valoresNomeSCGravar,
//         valor_sumsc: valoresSUMSCGravar,
//         valor_quantidadesc: valoresQuantidadeSCGravar,
//         valor_pusc: valoresPUSCGravar,
//         valor_totalsc: valoresTotalSCGravar,
//         valor_codigo_sc: valoresCodigoSCGravar,
//         valor_codigo_servico_registrado: recebe_codigo_servico_registrado,
//         processo_composicao: "inserir_composicao_servico",
//       },
//       success: function (retorno_servico) {
//         debugger;
//         if (retorno_servico.length > 0) {
//           for (
//             let valores_servico_composicao = 0;
//             valores_servico_composicao < retorno_servico.length;
//             valores_servico_composicao++
//           ) {
//             valores_composicao = {
//               "codigo_gravado_composicao_servico":
//                 retorno_servico[valores_servico_composicao],
//               "codigo_servico_composicao":valoresCodigoSCGravar[valores_servico_composicao],
//               "descricao_servico_composicao":valoresNomeSCGravar[valores_servico_composicao],
//               "sigla_unidade_medida_servico_composicao":valoresSUMSCGravar[valores_servico_composicao],
//               "quantidade_servico_composicao":valoresQuantidadeSCGravar[valores_servico_composicao],
//               "preco_unitario_servico_composicao":valoresPUSCGravar[valores_servico_composicao],
//               "preco_total_servico_composicao":valoresTotalSCGravar[valores_servico_composicao]
//             };
//             valoresCodigoComposicaoInsumoServicosGravados.push(
//               valores_composicao
//             );

//             // valoresCodigoComposicaoInsumoServicosGravados.push(
//             //   retorno_servico[valores_servico_composicao]
//             // );
//           }

//           for (
//             let index = 0;
//             index < valoresCodigoComposicaoInsumoServicosGravados.length;
//             index++
//           ) {
//             console.log(
//               valoresCodigoComposicaoInsumoServicosGravados[index]["codigo_gravado_composicao_servico"]
//             );
//           }

//           $("#corpo-mensagem-composicao-inserida").html(
//             "Composição serviço inserida com sucesso"
//           );
//           $("#exibi-mensagem-composicao-inserida").show();
//           $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

//           // for (let codigo_banco_sc = 0; codigo_banco_sc < retorno.length; codigo_banco_sc++) {
//           //   valores_servico = {
//           //     "tipo_composicao": "servico", "codigo_sc": valoresCodigoSCGravar[codigo_banco_sc], "nome": valoresNomeSCGravar[codigo_banco_sc],
//           //     "unidade": valoresSUMSCGravar[codigo_banco_sc], "quantidade": valoresQuantidadeSCGravar[codigo_banco_sc], "preco_unitario": valoresPrecoUnitarioSC[codigo_banco_sc],
//           //     "total_composicao": valoresTotalComposicaoSC[codigo_banco_sc]
//           //   };
//           //   repopularComposicaoIS.push(valores_servico);
//           // }

//           montaTabelaInsumosComposicao();

//           let somaTotalComposicaoS = valoresTotalSCGravar.reduce(
//             (acumuladorTotal, valorAtual) => {
//               return acumuladorTotal + valorAtual;
//             },
//             0
//           );

//           let total_composicoes = guarda_valor_total_ci + somaTotalComposicaoS;

//           let recebeTotalComposicaoString = total_composicoes.toString();

//           let recebeValorTotalComposicaoBR =
//             "R$" + recebeTotalComposicaoString.replace(".", ",");

//           $("#total-composicao").html("");
//           $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
//         } else {
//           $("#corpo-mensagem-falha-inserir-composicao").html(
//             "Falha ao inserir composição insumo" + retorno
//           );
//           $("#exibi-mensagem-falha-inserir-composicao").show();
//           $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//         }
//       },
//       error: function (xhr, status, error) {
//         $("#corpo-mensagem-falha-inserir-composicao").html(
//           "Falha ao inserir composição insumo" + error
//         );
//         $("#exibi-mensagem-falha-inserir-composicao").show();
//         $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//       },
//     });
//   } else {
//     $.ajax({
//       url: "http://localhost/Projeto-Controle-Engenharia/API/ComposicaoAPI.php",
//       type: "post",
//       dataType: "json",
//       data: {
//         valor_descricaosc: valoresNomeSCGravar,
//         valor_sumsc: valoresSUMSCGravar,
//         valor_quantidadesc: valoresQuantidadeSCGravar,
//         valor_pusc: valoresPUSCGravar,
//         valor_totalsc: valoresTotalSCGravar,
//         valor_codigo_sc: valoresCodigoSCGravar,
//         valor_codigo_servico_registrado: codigo_servicos_alteracao_todo,
//         processo_composicao: "inserir_composicao_servico",
//       },
//       success: function (retorno) {
//         debugger;
//         if (retorno.length > 0) {
//           $("#corpo-mensagem-composicao-inserida").html(
//             "Composição serviço inserida com sucesso"
//           );
//           $("#exibi-mensagem-composicao-inserida").show();
//           $("#exibi-mensagem-composicao-inserida").fadeOut(4000);

//           // for (let codigo_banco_sc = 0; codigo_banco_sc < retorno.length; codigo_banco_sc++) {
//           //   valores_servico = {
//           //     "tipo_composicao": "servico", "codigo_sc": valoresCodigoSCGravar[codigo_banco_sc], "nome": valoresNomeSCGravar[codigo_banco_sc],
//           //     "unidade": valoresSUMSCGravar[codigo_banco_sc], "quantidade": valoresQuantidadeSCGravar[codigo_banco_sc], "preco_unitario": valoresPrecoUnitarioSC[codigo_banco_sc],
//           //     "total_composicao": valoresTotalComposicaoSC[codigo_banco_sc]
//           //   };
//           //   repopularComposicaoIS.push(valores_servico);
//           // }

//           montaTabelaInsumosComposicao();

//           let somaTotalComposicaoS = valoresTotalSCGravar.reduce(
//             (acumuladorTotal, valorAtual) => {
//               return acumuladorTotal + valorAtual;
//             },
//             0
//           );

//           let total_composicoes = guarda_valor_total_ci + somaTotalComposicaoS;

//           let recebeTotalComposicaoString = total_composicoes.toString();

//           let recebeValorTotalComposicaoBR =
//             "R$" + recebeTotalComposicaoString.replace(".", ",");

//           $("#total-composicao").html("");
//           $("#total-composicao").html("Total " + recebeValorTotalComposicaoBR);
//         } else {
//           $("#corpo-mensagem-falha-inserir-composicao").html(
//             "Falha ao inserir composição insumo" + retorno
//           );
//           $("#exibi-mensagem-falha-inserir-composicao").show();
//           $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//         }
//       },
//       error: function (xhr, status, error) {
//         $("#corpo-mensagem-falha-inserir-composicao").html(
//           "Falha ao inserir composição insumo" + error
//         );
//         $("#exibi-mensagem-falha-inserir-composicao").show();
//         $("#exibi-mensagem-falha-inserir-composicao").fadeOut(4000);
//       },
//     });
//   }
// });

$(document).on("click", "#alterarComposicaoEspecifica", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoAlterar = $(this).data("id");
  let recebeCodigoComposicaoInsumo = $(this).data("codigo-composicao-insumo");
  let recebeCodigoComposicaoServico = $(this).data("codigo-composicao-servico");

  if (recebeCodigoComposicaoInsumo != undefined) {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao: recebeCodigoComposicaoAlterar,
        valor_codigo_composicao_insumo_composicao: recebeCodigoComposicaoInsumo,
        processo_composicao: "BuscarComposicaoEspecificaAlteracao",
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
              retorno_composicao[valores_insumo].codigo_composicao_insumos != ""
            ) {
              $("#codigo-insumo-preenchido-composicao").val(
                retorno_composicao[valores_insumo].codigo_composicao_insumos
              );
              $("#nome-insumo-composicao").val(
                retorno_composicao[valores_insumo].descricao_composicao
              );
              $("#sigla-um-insumo-composicao").val(
                retorno_composicao[valores_insumo].unidade_composicao
              );
              $("#descricao-um-insumo-composicao").val(
                retorno_composicao[valores_insumo].descricao_unidade_medida
              );
              $("#quantidade-insumos-composicao").val(
                retorno_composicao[valores_insumo].quantidade_composicao
              );

              // Aplica a máscara primeiro (executado apenas uma vez, geralmente no `$(document).ready()`)
              $("#pu-insumos-composicao").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              // Quando for atribuir o valor:
              let preco = parseFloat(retorno_composicao[valores_insumo].preco_unitario_composicao || 0);
              $("#pu-insumos-composicao").val(preco).maskMoney('mask');

              // $("#pu-insumos-composicao").val(
              //   retorno_composicao[valores_insumo].preco_unitario_composicao
              // );

              // $("#pu-insumos-composicao").maskMoney({
              //   prefix: "R$ ",
              //   thousands: ".",
              //   decimal: ",",
              //   precision: 4,
              // });


              $("#dp-insumos-composicao").val(
                retorno_composicao[valores_insumo].data_composicao
              );

              $("#codigo-composicao-insumo-alterar").val(
                retorno_composicao[valores_insumo].codigo_composicao
              );

              $("#titulo-informacoes-detalhes-insumo-composicao").hide();
              $("#informacoes-detalhes-insumo-composicao").hide();
              $("#codigo-insumo-preenchido-composicao").prop("disabled", true);
              $("#nome-insumo-composicao").prop("disabled", true);

              $("#busca-insumo-composicao-rapido").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              let elementoBotaoAlterarInsumosComposicao = $(
                "[name='cadastrar_composicoes_insumo']"
              );
              $(elementoBotaoAlterarInsumosComposicao).attr(
                "id",
                "editar-composicao-insumo"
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
      url: "../../API/ComposicaoAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao: recebeCodigoComposicaoAlterar,
        valor_codigo_composicao_servico_composicao:
          recebeCodigoComposicaoServico,
        processo_composicao: "BuscarComposicaoEspecificaAlteracao",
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
                ].preco_unitario_composicao.toString();

              let recebePrecoUnitarioServicoComposicaoBR =
                "R$" +
                recebePrecoUnitarioServicoComposicaoString.replace(".", ",");

              $("#codigo-servico-preenchido-composicao").val(
                retorno_composicao[valores_servico].codigo_composicao_servicos
              );
              $("#nome-servico-composicao").val(
                retorno_composicao[valores_servico].descricao_composicao
              );
              $("#sigla-um-servico-composicao").val(
                retorno_composicao[valores_servico].unidade_composicao
              );
              $("#descricao-um-servico-composicao").val(
                retorno_composicao[valores_servico]
                  .descricao_unidade_medida_servicos
              );
              $("#quantidade-servico-composicao").val(
                retorno_composicao[valores_servico].quantidade_composicao
              );
              $("#pu-servico-composicao").val(
                recebePrecoUnitarioServicoComposicaoBR
              );
              $("#codigo-servico-composicao-alterar").val(
                retorno_composicao[valores_servico].codigo_composicao
              );
              $("#codigo-servico-preenchido-composicao").prop("disabled", true);
              $("#nome-servico-composicao").prop("disabled", true);

              $("#busca-servico-composicao-rapido").prop("disabled", true);
              $("#busca-um-servico-composicao-rapido").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              $("#pu-servico-composicao").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
              });

              $("#pu-servico-composicao").prop("disabled", false);

              let elementoBotaoAlterarServicoComposicao = $(
                "[name='cadastrar_composicoes_servico']"
              );
              $(elementoBotaoAlterarServicoComposicao).attr(
                "id",
                "editar-composicao-servico"
              );

              //preparaValorBRPrecoServico(e);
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
  }
});

$(document).on("click", "#alterarComposicaoServicoEspecifico", function (e) {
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
      url: "../../API/ComposicaoAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao:
          recebeCodigoComposicaoAlterarComposicaoServicoEspecifico,
        valor_codigo_composicao_insumo_composicao:
          recebeCodigoComposicaoInsumoComposicaoServicoEspecifico,
        processo_composicao: "BuscarComposicaoEspecificaAlteracao",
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
              retorno_composicao[valores_insumo].codigo_composicao_insumos != ""
            ) {
              $("#codigo-insumo-preenchido-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].codigo_composicao_insumos
              );
              $("#nome-insumo-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].descricao_composicao
              );
              $("#sigla-um-insumo-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].unidade_composicao
              );
              $("#descricao-um-insumo-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].descricao_unidade_medida
              );
              $("#quantidade-insumos-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].quantidade_composicao
              );

              $("#pu-insumos-composicao-servico-especifico").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              let preco = parseFloat(retorno_composicao[valores_insumo].preco_unitario_composicao || 0);
              $("#pu-insumos-composicao-servico-especifico").val(preco).maskMoney('mask');

              //codigo antigo
              // $("#pu-insumos-composicao-servico-especifico").val(
              //   retorno_composicao[valores_insumo].preco_unitario_composicao
              // );




              $("#dp-insumos-composicao-servico-especifico").val(
                retorno_composicao[valores_insumo].data_composicao
              );

              $(
                "#codigo-servico-composicao-insumo-servico-especifico-alterar"
              ).val(retorno_composicao[valores_insumo].codigo_composicao);

              $("#titulo-informacoes-detalhes-insumo-composicao").hide();
              $("#informacoes-detalhes-insumo-composicao").hide();
              $("#codigo-insumo-preenchido-composicao-servico-especifico").prop(
                "disabled",
                true
              );
              $("#nome-insumo-composicao-servico-especifico").prop(
                "disabled",
                true
              );

              $("#busca-insumo-composicao-rapido").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);


              let elementoBotaoAlterarInsumosComposicaoServicoEspecifico = $(
                "[name='gravar_composicoes_insumo_servico_especifico']"
              );
              $(elementoBotaoAlterarInsumosComposicaoServicoEspecifico).attr(
                "id",
                "editar-composicao-insumo-servico-especifico"
              );
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "get",
      dataType: "json",
      data: {
        valor_codigo_composicao_alteracao:
          recebeCodigoComposicaoAlterarComposicaoServicoEspecifico,
        valor_codigo_composicao_servico_composicao:
          recebeCodigoComposicaoServicoEspecifico,
        processo_composicao: "BuscarComposicaoEspecificaAlteracao",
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
                ].preco_unitario_composicao.toString();

              let recebePrecoUnitarioServicoComposicaoBR =
                "R$" +
                recebePrecoUnitarioServicoComposicaoString.replace(".", ",");

              $("#codigo-servico-preenchido-composicao-servico-especifico").val(
                retorno_composicao[valores_servico].codigo_composicao_servicos
              );
              $("#nome-servico-composicao-servico-especifico").val(
                retorno_composicao[valores_servico].descricao_composicao
              );
              $("#sigla-um-servico-composicao-servico-especifico").val(
                retorno_composicao[valores_servico].unidade_composicao
              );
              $("#descricao-um-servico-composicao-servico-especifico").val(
                retorno_composicao[valores_servico]
                  .descricao_unidade_medida_servicos
              );
              $("#quantidade-servico-composicao-servico-especifico").val(
                retorno_composicao[valores_servico].quantidade_composicao
              );

              $("#pu-servico-composicao-servico-especifico").maskMoney({
                prefix: "R$ ",
                thousands: ".",
                decimal: ",",
                precision: 4,
                allowZero: true,
                allowNegative: false
              });

              let preco = parseFloat(retorno_composicao[
                valores_servico
              ].preco_unitario_composicao || 0);

              $("#pu-servico-composicao-servico-especifico").val(
                preco
              ).maskMoney('mask');


              $("#codigo-servico-composicao-servico-especifico-alterar").val(
                retorno_composicao[valores_servico].codigo_composicao
              );


              $(
                "#codigo-servico-preenchido-composicao-servico-especifico"
              ).prop("disabled", true);


              $("#nome-servico-composicao-servico-especifico").prop(
                "disabled",
                true
              );

              $("#busca-servico-composicao-rapido").prop("disabled", true);
              $("#busca-um-servico-composicao-rapido").prop("disabled", true);

              //$("#inserir-composicoes-insumo").prop("disabled", true);

              $("#pu-servico-composicao-servico-especifico").prop(
                "disabled",
                false
              );

              let elementoBotaoAlterarServicoComposicaoServicoEspecifico = $(
                "[name='gravar_composicoes_servico_especifico']"
              );
              $(elementoBotaoAlterarServicoComposicaoServicoEspecifico).attr(
                "id",
                "editar-composicao-servico-especifico"
              );

              //preparaValorBRPrecoServico(e);
            }
          }
        } else {
          $(
            "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).html("Falha ao buscar registro:" + retorno_composicao);
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).show();
          $(
            "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
          ).fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).html("Falha ao buscar registro:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"
        ).fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#editar-composicao-insumo", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoAlterar = $(
    "#codigo-composicao-insumo-alterar"
  ).val();
  let recebeCodigoInsumoComposicaoAlterar = $(
    "#codigo-insumo-preenchido-composicao"
  ).val();
  let recebeQuantidadeInsumoComposicaoAlterar = $(
    "#quantidade-insumos-composicao"
  ).val();
  let recebePrecoUnitarioInsumoComposicaoAlterar = $(
    "#pu-insumos-composicao"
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

  let recebeDataInsumoComposicaoAlterar = $("#dp-insumos-composicao").val();

  let recebePrecoUnitarioInsumoComposicaoDecimalAlterar =
    ajustarParaDecimal15_4(precoUnitarioInsumoComposicaoDecimal);

  $.ajax({
    url: "../../API/ComposicaoAPI.php",
    type: "post",
    dataType: "json",
    data: {
      processo_composicao: "alterar_insumo_especifico_composicao",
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
    },
    success: function (retorno_insumo_composicao) {
      debugger;

      if (retorno_insumo_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada").html(
          "Insumo composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada").show();
        $("#exibi-mensagem-composicao-alterada").fadeOut(4000);

        recebeCodigoServicoInsumoInclusoComposicaoInclusa = 0;

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada").html(
          "Falha ao alterar insumo composição:" + retorno_insumo_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada").show();
        $("#exibi-mensagem-falha-composicao-alterada").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada").html(
        "Falha ao alterar insumo composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada").show();
      $("#exibi-mensagem-falha-composicao-alterada").fadeOut(4000);
    },
  });
});

$(document).on("click", "#editar-composicao-servico", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoServicoAlterar = $(
    "#codigo-servico-composicao-alterar"
  ).val();
  let recebeCodigoServicoComposicaoAlterar = $(
    "#codigo-servico-preenchido-composicao"
  ).val();
  let recebeQuantidadeServicoComposicaoAlterar = $(
    "#quantidade-servico-composicao"
  ).val();
  let recebePrecoUnitarioServicoComposicaoAlterar = $(
    "#pu-servico-composicao"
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
    url: "../../API/ComposicaoAPI.php",
    type: "post",
    dataType: "json",
    data: {
      processo_composicao: "alterar_servico_especifico_composicao",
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
    },
    success: function (retorno_servico_composicao) {
      debugger;
      if (retorno_servico_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada").html(
          "Serviço composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada").show();
        $("#exibi-mensagem-composicao-alterada").fadeOut(4000);

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada").html(
          "Falha ao alterar insumo composição:" + retorno_servico_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada").show();
        $("#exibi-mensagem-falha-composicao-alterada").fadeOut(4000);
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada").html(
        "Falha ao alterar serviço composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada").show();
      $("#exibi-mensagem-falha-composicao-alterada").fadeOut(4000);
    },
  });
});

$(document).on(
  "click",
  "#editar-composicao-insumo-servico-especifico",
  function (e) {
    e.preventDefault();

    debugger;

    let recebeCodigoInusmoComposicaoModalServicoAlterar = $(
      "#codigo-servico-composicao-insumo-servico-especifico-alterar"
    ).val();
    let recebeCodigoInsumoComposicaoModalServicoAlterar = $(
      "#codigo-insumo-preenchido-composicao-servico-especifico"
    ).val();
    let recebeQuantidadeInsumoComposicaoModalServicoAlterar = $(
      "#quantidade-insumos-composicao-servico-especifico"
    ).val();
    let recebePrecoUnitarioInsumoComposicaoModalServicoAlterar = $(
      "#pu-insumos-composicao-servico-especifico"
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
      "#dp-insumos-composicao-servico-especifico"
    ).val();

    let recebePrecoUnitarioInsumoComposicaoModalServicoDecimalAlterar =
      ajustarParaDecimal15_4(
        precoUnitarioInsumoComposicaoModalServicoAlterarDecimal
      );

    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "post",
      dataType: "json",
      data: {
        processo_composicao: "alterar_insumo_especifico_composicao",
        valor_codigo_insumo_composicao_alterar:
          recebeCodigoInusmoComposicaoModalServicoAlterar,
        valor_codigo_insumo_alterar:
          recebeCodigoInsumoComposicaoModalServicoAlterar,
        valor_quantidade_insumo_composicao_alterar:
          recebeQuantidadeInsumoComposicaoModalServicoAlterar,
        valor_preco_unitario_insumo_composicao_alterar:
          recebePrecoUnitarioInsumoComposicaoModalServicoDecimalAlterar,
        valor_total_insumo_composicao_alterar:
          recebeTotalInsumoComposicaoModalServicoDecimalAlterar,
        valor_data_insumo_composicao_alterar:
          recebeDataInsumoComposicaoModalServicoAlterar,
        metodo: "PUT",
      },
      success: function (retorno_insumo_composicao) {
        debugger;

        if (retorno_insumo_composicao === "registro alterado") {
          $("#corpo-mensagem-composicao-alterada-modal-servico").html(
            "Insumo composição alterado com sucesso"
          );
          $("#exibi-mensagem-composicao-alterada-modal-servico").show();
          $("#exibi-mensagem-composicao-alterada-modal-servico").fadeOut(4000);

          $("#codigo-insumo-preenchido-composicao").html("");
          $("#nome-insumo-composicao").html("");
          $("#sigla-um-insumo-composicao").html("");
          $("#descricao-um-insumo-composicao").html("");
          $("#quantidade-insumos-composicao").html("");
          $("#pu-insumos-composicao").html("");
          $("#dp-insumos-composicao").html("");

          $("#codigo-composicao-insumo-alterar").html("");

          montaTabelaInsumosComposicao();
        } else {
          $("#corpo-mensagem-falha-composicao-alterada-modal-servico").html(
            "Falha ao alterar insumo composição:" + retorno_insumo_composicao
          );
          $("#exibi-mensagem-falha-composicao-alterada-modal-servico").show();
          $("#exibi-mensagem-falha-composicao-alterada-modal-servico").fadeOut(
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

$(document).on("click", "#editar-composicao-servico-especifico", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoComposicaoModalServicoAlterar = $(
    "#codigo-servico-composicao-servico-especifico-alterar"
  ).val();
  let recebeCodigoServicoComposicaoModalServicoAlterar = $(
    "#codigo-servico-preenchido-composicao-servico-especifico"
  ).val();
  let recebeQuantidadeServicoComposicaoModalServicoAlterar = $(
    "#quantidade-servico-composicao-servico-especifico"
  ).val();
  let recebePrecoUnitarioServicoComposicaoModalServicoAlterar = $(
    "#pu-servico-composicao-servico-especifico"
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
    url: "../../API/ComposicaoAPI.php",
    type: "post",
    dataType: "json",
    data: {
      processo_composicao: "alterar_servico_especifico_composicao",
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
    },
    success: function (retorno_servico_composicao) {
      debugger;
      if (retorno_servico_composicao === "registro alterado") {
        $("#corpo-mensagem-composicao-alterada-modal-servico").html(
          "Serviço composição alterado com sucesso"
        );
        $("#exibi-mensagem-composicao-alterada-modal-servico").show();
        $("#exibi-mensagem-composicao-alterada-modal-servico").fadeOut(4000);

        montaTabelaInsumosComposicao();
      } else {
        $("#corpo-mensagem-falha-composicao-alterada-modal-servico").html(
          "Falha ao alterar insumo composição:" + retorno_servico_composicao
        );
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico").show();
        $("#exibi-mensagem-falha-composicao-alterada-modal-servico").fadeOut(
          4000
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-composicao-alterada-modal-servico").html(
        "Falha ao alterar serviço composição:" + error
      );
      $("#exibi-mensagem-falha-composicao-alterada-modal-servico").show();
      $("#exibi-mensagem-falha-composicao-alterada-modal-servico").fadeOut(
        4000
      );
    },
  });
});

function ajustarParaDecimal15_4(valor) {
  if (valor >= 1e11) {
    valor = Math.floor(valor / 1e3) / 1e1; // Reduz o valor para ter no máximo 11 dígitos antes do ponto decimal
  }

  // Arredonda para 4 casas decimais
  return parseFloat(valor.toFixed(4));
}

$(document).on("click", "#excluirComposicaoEspecifica", function (event) {
  event.preventDefault();

  debugger;

  let recebeCodigoComposicaoExcluir = $(this).data("id");
  let recebeCodigoComposicaoInsumoExcluir = $(this).data(
    "codigo-composicao-insumo"
  );
  let recebeCodigoComposicaoServicoExcluir = $(this).data(
    "codigo-composicao-servico"
  );
  if (recebeCodigoComposicaoInsumoExcluir != undefined) {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "DELETE",
      dataType: "json",
      cache: false,
      data: JSON.stringify({
        processo_composicao: "excluir_composicao",
        valor_codigo_composicao_excluir: recebeCodigoComposicaoExcluir,
      }),
      success: function (retorno_excluir_insumo) {
        debugger;

        if (retorno_excluir_insumo === "registro excluido") {
          $("#corpo-mensagem-composicao-excluida").html(
            "Insumo composição excluído com sucesso"
          );
          $("#exibi-mensagem-composicao-excluida").show();
          $("#exibi-mensagem-composicao-excluida").fadeOut(4000);

          montaTabelaInsumosComposicao();
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-excluir-composicao").html(
          "Erro ao excluir insumo composição:" + error
        );
        $("#exibi-mensagem-falha-ao-excluir-composicao").show();
        $("#exibi-mensagem-falha-ao-excluir-composicao").fadeOut(4000);
      },
    });
  } else {
    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "DELETE",
      dataType: "json",
      cache: false,
      data: JSON.stringify({
        processo_composicao: "excluir_composicao",
        valor_codigo_composicao_excluir: recebeCodigoComposicaoExcluir,
      }),
      success: function (retorno_excluir_insumo) {
        debugger;

        if (retorno_excluir_insumo === "registro excluido") {
          $("#corpo-mensagem-composicao-excluida").html(
            "Serviço composição excluído com sucesso"
          );
          $("#exibi-mensagem-composicao-excluida").show();
          $("#exibi-mensagem-composicao-excluida").fadeOut(4000);

          montaTabelaInsumosComposicao();
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-excluir-composicao").html(
          "Erro ao excluir serviço composição:" + error
        );
        $("#exibi-mensagem-falha-ao-excluir-composicao").show();
        $("#exibi-mensagem-falha-ao-excluir-composicao").fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#visualizaComposicaoServico", function (e) {
  e.preventDefault();

  debugger;

  verificaBuscaComposicaoInsumoServico = true;

  $("#codigo-insumo-preenchido-composicao-servico-especifico").val("");
  $("#nome-insumo-composicao-servico-especifico").val("");
  $("#sigla-um-insumo-composicao-servico-especifico").val("");
  $("#descricao-um-insumo-composicao-servico-especifico").val("");
  $("#quantidade-insumos-composicao-servico-especifico").val("");
  $("#pu-insumos-composicao-servico-especifico").val("");
  $("#dp-insumos-composicao-servico-especifico").val("");

  $("#codigo-servico-preenchido-composicao-servico-especifico").val("");
  $("#nome-servico-composicao-servico-especifico").val("");
  $("#sigla-um-servico-composicao-servico-especifico").val("");
  $("#descricao-um-servico-composicao-servico-especifico").val("");
  $("#quantidade-servico-composicao-servico-especifico").val("");
  $("#pu-servico-composicao-servico-especifico").val("");

  $("#codigo-insumo-preenchido-composicao-servico-especifico").prop(
    "disabled",
    false
  );

  $("#nome-insumo-composicao-servico-especifico").prop(
    "disabled",
    false
  );

  $("#busca-insumo-composicao-rapido").prop("disabled", false);

  $(
    "#codigo-servico-preenchido-composicao-servico-especifico"
  ).prop("disabled", false);
  $("#nome-servico-composicao-servico-especifico").prop(
    "disabled",
    false
  );

  $("#busca-servico-composicao-rapido").prop("disabled", false);
  $("#busca-um-servico-composicao-rapido").prop("disabled", false);

  $("#pu-servico-composicao-servico-especifico").prop(
    "disabled",
    true
  );

  $("[name='gravar_composicoes_insumo_servico_especifico']").attr("id", "gravar-composicoes-insumo-servico-especifico");
  $("[name='gravar_composicoes_servico_especifico']").attr("id", "gravar-composicoes-servico-especifico");

  let recebeCodigoServico = $(this).data("codigo-servico");


  if (recebeCodigoServico != "") {
    $.ajax({
      url: "../../API/ServicosAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_servicos: "BuscarServicoAlteracao",
        valor_codigo_busca_servicos_alteracao: recebeCodigoServico,
      },
      success: function (retorno_servicos) {
        debugger;

        //console.log(retorno_servicos);
        $("#exibicao-numero-tabela-servicos-servico-especifico").val(
          retorno_servicos.codigo_tabela_servicos
        );
        $("#exibicao-nome-tabela-servicos-servico-especifico").val(
          retorno_servicos.nome_tabela_servicos
        );
        $("#exibicao-codigo-servicos-servico-especifico").val(
          retorno_servicos.codigo_servicos
        );
        $("#exibicao-descricao-servicos-servico-especifico").val(
          retorno_servicos.descricao_servicos
        );
        $("#exibicao-sigla-um-servicos-servico-especifico").val(
          retorno_servicos.sigla_unidade_medida_servicos
        );
        $("#exibicao-um-servicos-servico-especifico").val(
          retorno_servicos.descricao_unidade_medida_servicos
        );
      },
      error: function (xhr, status, error) {
        $(
          "#corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).html("Falha ao buscar serviço:" + error);
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).show();
        $(
          "#exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"
        ).fadeOut(4000);
      },
    });

    $.ajax({
      url: "../../API/ComposicaoAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_composicao: "BuscarVisualizarDetalhesComposicao",
        valor_codigo_busca_detalhes_composicao_especifica: recebeCodigoServico,
      },
      success: function (retorno_composicao) {
        debugger;

        console.log(retorno_composicao);

        recebeCodigoServicoInsumoInclusoComposicaoInclusa = retorno_composicao;

        if (retorno_composicao != "") {
          $.ajax({
            url: "../../API/ComposicaoAPI.php",
            type: "get",
            dataType: "json",
            data: {
              processo_composicao: "BuscarComposicaoInsumosServicosAlteracao",
              valor_codigo_busca_insumos_servicos_alteracao: retorno_composicao,
            },
            success: function (retorno_composicao) {
              debugger;
              $("#registros-composicoes-servico-especifico").html("");

              let recebeTabelaComposicoes = document.querySelector(
                "#registros-composicoes-servico-especifico"
              );

              let contagem_linha_composicao_opcoes = 1;

              valoresTotalISC.length = 0;

              $("#pu-insumos-composicao").maskMoney({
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
                    retorno_composicao[valores].codigo_composicao_insumos !=
                    null
                  ) {
                    recebeCodigoInsumoServicoComposicao =
                      retorno_composicao[valores].codigo_composicao_insumos;
                    recebeCodigoInsumoServicoComposicaoAlteracao =
                      "<td>" +
                      "<a href='#' data-id=" +
                      retorno_composicao[valores]["codigo_composicao"] +
                      " data-codigo-composicao-insumo=" +
                      retorno_composicao[valores].codigo_composicao_insumos +
                      " id='alterarComposicaoServicoEspecifico'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                      "</td>";

                    recebeCodigoInsumosServicoComposicaoExcluir =
                      "<td>" +
                      "<a href='#' data-id=" +
                      retorno_composicao[valores]["codigo_composicao"] +
                      " data-codigo-composicao-insumo=" +
                      retorno_composicao[valores].codigo_composicao_insumos +
                      " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                      "</td>";

                    //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);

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
                        recebePrecoUnitarioInsumoServicoString.replace(
                          ".",
                          ","
                        );

                      recebeTotalInsumoServicoComposicaoString =
                        retorno_composicao[valores].total_composicao.toString();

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
                      retorno_composicao[valores].codigo_composicao_servicos;
                    recebeCodigoInsumoServicoComposicaoAlteracao =
                      "<td>" +
                      "<a href='#' data-id=" +
                      retorno_composicao[valores]["codigo_composicao"] +
                      " data-codigo-composicao-servico=" +
                      retorno_composicao[valores].codigo_composicao_servicos +
                      " id='alterarComposicaoServicoEspecifico'><i class='fas fa-edit fa-lg' title='Alterar Composição'></i></a>" +
                      "</td>";

                    recebeCodigoInsumosServicoComposicaoExcluir =
                      "<td>" +
                      "<a href='#' data-id=" +
                      retorno_composicao[valores]["codigo_composicao"] +
                      " data-codigo-composicao-insumo=" +
                      retorno_composicao[valores].codigo_composicao_servicos +
                      " id='excluirComposicaoEspecifica'><i class='fas fa-trash fa-lg' title='Excluir Composição'></i></a>" +
                      "</td>";

                    // recebeCodigoComposicaoCustoServico =
                    //   "<td>" +
                    //   "<a href='#' data-codigo-servico=" +
                    //   retorno_composicao[valores]["codigo_servicos"] +
                    //   " id='visualizaComposicaoServico'><i class='fas fa-eye fa-lg' title='Visualizar Composição'></i></a>" +
                    //   "</td>";

                    //valoresCodigoISC.push(recebeCodigoInsumoServicoComposicao);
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
                        recebePrecoUnitarioInsumoServicoString.replace(
                          ".",
                          ","
                        );

                      recebeTotalInsumoServicoComposicaoString =
                        retorno_composicao[valores].total_composicao.toString();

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
                    retorno_composicao[valores]["descricao_composicao"] +
                    "</td>" +
                    "<td id='sigla-um-insumo-composicao-" +
                    contagem_linha_composicao_opcoes +
                    "'>" +
                    retorno_composicao[valores]["unidade_composicao"] +
                    "</td>" +
                    "<td id='quantidade-insumo-composicao-" +
                    contagem_linha_composicao_opcoes +
                    "'>" +
                    retorno_composicao[valores]["quantidade_composicao"] +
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

                $("#registros-composicoes-servico-especifico").append(
                  recebeTabelaComposicoes
                );

                let recebe_linhas_tabela_composicao_servico_especifico = $(
                  "#tabela-registros-composicao-servico-especifico tbody tr"
                ).length;
                $("#total-registros-composicao-servico-especifico").html(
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

                $("#total-composicao-servico-especifico").html("Total: " + totalFormatado);

                $("#pu-servico-composicao-servico-especifico").maskMoney({
                  prefix: "R$ ",
                  thousands: ".",
                  decimal: ",",
                  precision: 4,
                  allowZero: true,
                  allowNegative: false
                });

                let preco_unitario_servico_composicao = parseFloat(guarda_valor_total_ci || 0);

                $("#pu-servico-composicao-servico-especifico").val(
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
                $("#registros-composicoes-servico-especifico").append(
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
              $("#corpo-mensagem-falha-ao-buscar-composicao-modal-servico").html("Falha ao buscar composições:" + error);
              $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico").show();
              $("#exibi-mensagem-falha-ao-buscar-composicao-modal-servico").fadeOut(4000);
            },
          });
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

  $("#modal-servico").modal("show");
});


let modalFilhaAbertaModalInsumoComposicaoEspecifica = false;

// Quando a modal filha abrir
$('#modal-busca-insumo-composicao-especifica').on('shown.bs.modal', function () {
  modalFilhaAbertaModalInsumoComposicaoEspecifica = true;

  // Reaplica scroll na modal pai
  $('body').addClass('modal-open');
});

// Quando a modal filha fechar
$('#modal-busca-insumo-composicao-especifica').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalInsumoComposicaoEspecifica = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-servico').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-servico').focus();
  }, 100);
});

$("#modal-servico").on("hidden.bs.modal", function (e) {
  e.preventDefault();

  debugger;

  if (modalFilhaAbertaModalInsumoComposicaoEspecifica) {
    e.preventDefault(); // 🚫 Impede fechamento da modal pai se filha ainda estiver ativa
  } else if (modalFilhaAbertaModalServicoComposicaoEspecifica) {
    e.preventDefault();
  } else if (modalFilhaAbertaModalUnidadeMedidaComposicaoEspecifica) {
    e.preventDefault();
  }

  verificaBuscaComposicaoInsumoServico = false;
});


let modalFilhaAbertaModalServicoComposicaoEspecifica = false;

// Quando a modal filha abrir
$('#modal-busca-servico-composicao-especifica').on('shown.bs.modal', function () {
  modalFilhaAbertaModalServicoComposicaoEspecifica = true;

  // Reaplica scroll na modal pai
  $('body').addClass('modal-open');
});

// Quando a modal filha fechar
$('#modal-busca-servico-composicao-especifica').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalServicoComposicaoEspecifica = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-servico').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-servico').focus();
  }, 100);
});

let modalFilhaAbertaModalUnidadeMedidaComposicaoEspecifica = false;

// Quando a modal filha abrir
$('#modal-unidade-medida-composicao-especifica').on('shown.bs.modal', function () {
  modalFilhaAbertaModalUnidadeMedidaComposicaoEspecifica = true;

  // Reaplica scroll na modal pai
  $('body').addClass('modal-open');
});

// Quando a modal filha fechar
$('#modal-unidade-medida-composicao-especifica').on('hidden.bs.modal', function (e) {
  modalFilhaAbertaModalUnidadeMedidaComposicaoEspecifica = false;

  // Se a modal pai ainda estiver visível, mantém o scroll ativo
  if ($('#modal-servico').hasClass('show')) {
    $('body').addClass('modal-open');
  }
  // Reforça foco na modal pai
  setTimeout(() => {
    $('#modal-servico').focus();
  }, 100);
});


$(document).on("click", "#busca-insumo-composicao-especifico-rapido", function (e) {
  debugger;

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_especifica:
        "todos_insumo_composicao_especifica",
      valor_busca_insumo_composicao_especifica:
        "todos_insumo_composicao_especifica",
      processo_insumos: "buscar_insumo_composicao_especifica",
    },
    success: function (retorno_insumos) {
      debugger;

      console.log(retorno_insumos);

      if (retorno_insumos.length > 0) {
        $("#exibi-insumo-composicao-especifica").html("");

        let recebe_tabela_composicao_especifica = document.querySelector(
          "#exibi-insumo-composicao-especifica"
        );

        for (let indice = 0; indice < retorno_insumos.length; indice++) {
          recebe_tabela_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_insumo_composicao_especifica' id='valor-insumo-composicao-especifica' value='" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "-" +
            retorno_insumos[indice].descricao_insumo +
            "-" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "-" +
            retorno_insumos[indice].descricao_unidade_medida +
            "-" +
            retorno_insumos[indice].preco_insumo +
            "'></td>" +
            "<td>" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].descricao_insumo +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "</td>" +
            "</tr>";
        }
        $("#exibi-insumo-composicao-especifica").append(
          recebe_tabela_composicao_especifica
        );
      } else {
        $("#exibi-insumo-composicao-especifica").html("");
        $("#exibi-insumo-composicao-especifica").append(
          "Nenhum registro localizado"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento").html(
        "Falha ao buscar insumos:" + error
      );
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento").fadeOut(4000);
    },
  });

  $('#modal-busca-insumo-composicao-especifica').modal({
    backdrop: true,
    keyboard: true,
    focus: true
  });
});

$(document).on("click", "#busca-servico-composicao-especifica", function (e) {
  e.preventDefault();

  debugger;

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao_especifica:
        "todos_servico_composicao_especifica",
      valor_busca_servico_composicao_especifica:
        "todos_servico_composicao_especifica",
      processo_servicos: "busca_servico_composicao_especifica",
    },
    success: function (retorno_servicos) {
      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao-especifica").html("");

        let recebe_tabela_servicos_composicao_especifica = document.querySelector(
          "#exibi-servico-composicao-especifica"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao_especifica' id='valor-servico-composicao-especifica' value='" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao-especifica").append(
          recebe_tabela_servicos_composicao_especifica
        );
      } else {
        $("#exibi-servico-composicao-especifica").html("");
        $("#exibi-servico-composicao-especifica").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $('#modal-busca-servico-composicao-especifica').modal({
        backdrop: true,
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-orcmento").html("Falha ao buscar serviços:" + error);
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").fadeOut(4000);
    },
  });
});

$(document).on("click", "#busca-unidade-medida-composicao-especifica", function (e) {
  e.preventDefault();

  debugger;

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
      $("#exibi-um-composicao-especifica").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-especifica");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_composicao_especifica' id='valor-UM' value='" +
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
        $("#exibi-um-composicao-especifica").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-especifica").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $('#modal-busca-unidade-medida-composicao-especifica').modal({
        backdrop: false,     // Importante: evita bloqueio total do fundo
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
    },
  });



  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //   type: "GET",
  //   dataType: "json",
  //   data: {
  //     valor_filtro_busca_unidade_medida_composicao_especifica: "todos_unidade_medida_composicao_especifica",
  //     valor_busca_unidade_medida_composicao_especifica: "todos_unidade_medida_composicao_especifica",
  //     processo_unidade_medida_servicos: "buscar_unidade_medida_composicao_especifica",
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log(retorno);

  //     $("#exibi-um-composicao-especifica").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um_composicao_especifica =
  //       document.querySelector("#exibi-um-composicao-especifica");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if (retorno.length > 0) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um_composicao_especifica.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_composicao_especifica' id='valor-um-composicao-especifica' value='" +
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
  //       // $("#exibi-um-composicao-especifica").append(recebe_tabela_um_composicao_especifica);

  //       // $('#modal-busca-unidade-medida-composicao-especifica').modal({
  //       //   backdrop: true,
  //       //   keyboard: true,
  //       //   focus: true
  //       // });

  //       $('#modal-busca-unidade-medida-composicao-especifica').modal({
  //         backdrop: false,     // Importante: evita bloqueio total do fundo
  //         keyboard: true,
  //         focus: true
  //       });

  //       // $("#modal-busca-unidade-medida-composicao-especifica").modal("show");
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-composicao-especifica").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });
});

$('#modal-busca-unidade-medida-composicao-especifica').on('hidden.bs.modal', function () {
  if ($('.modal:visible').length > 0) {
    $('body').addClass('modal-open');
  }
});


$("#filtro-selecionado-insumo-composicao-especifica").change(function (e) {
  e.preventDefault();

  let recebe_filtro_busca_insumo_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_insumo_composicao_especifica === "todos_insumo_composicao_especifica") {

    $("#busca-insumo-composicao-especifica").prop("disabled", true);
    $("#busca-insumo-composicao-especifica").val("");
  } else if (recebe_filtro_busca_insumo_composicao_especifica === "codigo_auxiliar_insumo_composicao_especifica") {
    $("#busca-insumo-composicao-especifica").prop("disabled", false);
    $("#busca-insumo-composicao-especifica").val("");
  } else {
    $("#busca-insumo-composicao-especifica").prop("disabled", false);
    $("#busca-insumo-composicao-especifica").val("");
  }
});

$("#filtro-selecionado-servico-composicao-especifica").change(function (e) {
  e.preventDefault();

  let recebe_filtro_busca_servico_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_servico_composicao_especifica === "todos_servico_composicao_especifica") {

    $("#busca-servico-composicao-especifica").prop("disabled", true);
    $("#busca-servico-composicao-especifica").val("");
  } else if (recebe_filtro_busca_servico_composicao_especifica === "codigo_auxiliar_servico_composicao_especifica") {
    $("#busca-servico-composicao-especifica").prop("disabled", false);
    $("#busca-servico-composicao-especifica").val("");
  } else {
    $("#busca-servico-composicao-especifica").prop("disabled", false);
    $("#busca-servico-composicao-especifica").val("");
  }
});

$("#filtro-selecionado-um-composicao-especifica").change(function (e) {
  e.preventDefault();

  let recebe_filtro_busca_unidade_medida_composicao_especifica = $(this).val();

  if (recebe_filtro_busca_unidade_medida_composicao_especifica === "todos_unidade_medida_composicao_especifica") {

    $("#busca-um-composicao-especifica").prop("disabled", true);
    $("#busca-um-composicao-especifica").val("");
  } else if (recebe_filtro_busca_unidade_medida_composicao_especifica === "sigla_unidade_medida_composicao_especifica") {
    $("#busca-um-composicao-especifica").prop("disabled", false);
    $("#busca-um-composicao-especifica").val("");
  } else {
    $("#busca-um-composicao-especifica").prop("disabled", false);
    $("#busca-um-composicao-especifica").val("");
  }
});

$("#filtrar-insumo-composicao-especifico").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_insumo_composicao_orcamento = $("#filtro-selecionado-insumo-composicao-especifica").val();

  let recebe_busca_insumo_composicao_orcamento = $("#busca-insumo-composicao-especifica").val();

  if (recebe_filtro_busca_insumo_composicao_orcamento === "todos_insumo_composicao_especifica" && recebe_busca_insumo_composicao_orcamento === "") {
    busca_insumo_composicao_especifica_filtrado("todos_insumo_composicao_especifica", "todos_insumo_composicao_especifica");
  } else if (recebe_filtro_busca_insumo_composicao_orcamento === "codigo_auxiliar_insumo_composicao_especifica") {
    busca_insumo_composicao_especifica_filtrado(recebe_filtro_busca_insumo_composicao_orcamento, recebe_busca_insumo_composicao_orcamento);
  } else {
    busca_insumo_composicao_especifica_filtrado(recebe_filtro_busca_insumo_composicao_orcamento, recebe_busca_insumo_composicao_orcamento);
  }
});


$("#filtrar-servico-composicao-especifica").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_servico_composicao_orcamento = $("#filtro-selecionado-servico-composicao-especifica").val();

  let recebe_busca_servico_composicao_orcamento = $("#busca-servico-composicao-especifica").val();

  if (recebe_filtro_busca_servico_composicao_orcamento === "todos_servico_composicao_especifica" && recebe_busca_servico_composicao_orcamento === "") {
    busca_servico_composicao_especifica_filtrado("todos_servico_composicao_especifica", "todos_servico_composicao_especifica");
  } else if (recebe_filtro_busca_servico_composicao_orcamento === "codigo_auxiliar_servico_composicao_especifica") {
    busca_servico_composicao_especifica_filtrado(recebe_filtro_busca_servico_composicao_orcamento, recebe_busca_servico_composicao_orcamento);
  } else {
    busca_servico_composicao_especifica_filtrado(recebe_filtro_busca_servico_composicao_orcamento, recebe_busca_servico_composicao_orcamento);
  }
});

$("#filtrar-um-composicao-especifica").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_busca_unidade_medida_composicao_especifica = $("#filtro-selecionado-um-composicao-especifica").val();

  let recebe_busca_unidade_medida_composicao_especifica = $("#busca-um-composicao-especifica").val();

  if (recebe_filtro_busca_unidade_medida_composicao_especifica === "todos" && recebe_busca_unidade_medida_composicao_especifica === "") {
    busca_unidade_medida_composicao_especifica_filtrado("todos", "todos");
  } else if (recebe_filtro_busca_unidade_medida_composicao_especifica === "sigla") {
    busca_unidade_medida_composicao_especifica_filtrado(recebe_filtro_busca_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica);
  } else {
    busca_unidade_medida_composicao_especifica_filtrado(recebe_filtro_busca_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica);
  }
});

function busca_insumo_composicao_especifica_filtrado(recebe_valor_filtro_insumo_composicao_especifica, recebe_busca_insumo_composicao_especifica) {
  debugger;

  $.ajax({
    url: "../../API/InsumosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_insumo_composicao_especifica:
        recebe_valor_filtro_insumo_composicao_especifica,
      valor_busca_insumo_composicao_especifica:
        recebe_busca_insumo_composicao_especifica,
      processo_insumos: "buscar_insumo_composicao_especifica",
    },
    success: function (retorno_insumos) {
      debugger;

      console.log(retorno_insumos);

      if (retorno_insumos.length > 0) {
        $("#exibi-insumo-composicao-especifica").html("");

        let recebe_tabela_composicao_especifica = document.querySelector(
          "#exibi-insumo-composicao-especifica"
        );

        for (let indice = 0; indice < retorno_insumos.length; indice++) {
          recebe_tabela_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_insumo_composicao_especifica' id='valor-insumo-composicao-especifica' value='" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "-" +
            retorno_insumos[indice].descricao_insumo +
            "-" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "-" +
            retorno_insumos[indice].descricao_unidade_medida +
            "-" +
            retorno_insumos[indice].preco_insumo +
            "'></td>" +
            "<td>" +
            retorno_insumos[indice].codigo_insumos_formulario +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].descricao_insumo +
            "</td>" +
            "<td>" +
            retorno_insumos[indice].sigla_unidade_medida_insumo +
            "</td>" +
            "</tr>";
        }
        $("#exibi-insumo-composicao-especifica").append(
          recebe_tabela_composicao_especifica
        );
      } else {
        $("#exibi-insumo-composicao-especifica").html("");
        $("#exibi-insumo-composicao-especifica").append(
          "Nenhum registro localizado"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento").html(
        "Falha ao buscar insumos:" + error
      );
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-insumo-composicao-orcamento").fadeOut(4000);
    },
  });
}

function busca_servico_composicao_especifica_filtrado(recebe_valor_filtro_servico_composicao_especifica, recebe_busca_servico_composicao_especifica) {
  debugger;
  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "get",
    dataType: "json",
    data: {
      valor_filtro_servico_composicao_especifica:
        recebe_valor_filtro_servico_composicao_especifica,
      valor_busca_servico_composicao_especifica:
        recebe_busca_servico_composicao_especifica,
      processo_servicos: "busca_servico_composicao_especifica",
    },
    success: function (retorno_servicos) {

      debugger;


      if (retorno_servicos.length > 0) {
        $("#exibi-servico-composicao-especifica").html("");

        let recebe_tabela_servicos_composicao_especifica = document.querySelector(
          "#exibi-servico-composicao-especifica"
        );

        for (let servico = 0; servico < retorno_servicos.length; servico++) {
          recebe_tabela_servicos_composicao_especifica +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_servico_composicao_especifica' id='valor-servico-composicao-especifica' value='" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "-" +
            retorno_servicos[servico].descricao_servicos +
            "-" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].descricao_unidade_medida_servicos +
            "-" +
            retorno_servicos[servico].preco_unitario_composicao +
            "'></td>" +
            "<td>" +
            retorno_servicos[servico].codigo_servicos_formulario +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].descricao_servicos +
            "</td>" +
            "<td>" +
            retorno_servicos[servico].sigla_unidade_medida_servicos +
            "</td>" +
            "</tr>";
        }
        $("#exibi-servico-composicao-especifica").append(
          recebe_tabela_servicos_composicao_especifica
        );
      } else {
        $("#exibi-servico-composicao-especifica").html("");
        $("#exibi-servico-composicao-especifica").html("<td colspan='4'>Nenhum registro localizado</td>");
      }

      $('#modal-busca-servico-composicao-especifica').modal({
        backdrop: true,
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-servico-orcmento").html("Falha ao buscar serviços:" + error);
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").show();
      $("#mensagem-falha-ao-buscar-servico-composicao-orcamento").fadeOut(4000);
    },
  });
}

function busca_unidade_medida_composicao_especifica_filtrado(recebe_valor_filtro_unidade_medida_composicao_especifica, recebe_busca_unidade_medida_composicao_especifica) {
  debugger;

  $.ajax({
    url: "../../API/UnidadeMedidaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: recebe_valor_filtro_unidade_medida_composicao_especifica,
      valor_BuscaUnidadeM: recebe_busca_unidade_medida_composicao_especifica,
      processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
    },
    success: function (retorno) {
      //debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-composicao-especifica").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-composicao-especifica");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_composicao_especifica' id='valor-UM' value='" +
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
        $("#exibi-um-composicao-especifica").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-composicao-especifica").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $('#modal-busca-unidade-medida-composicao-especifica').modal({
        backdrop: true,
        keyboard: true,
        focus: true
      });
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
    },
  });

  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //   type: "GET",
  //   dataType: "json",
  //   data: {
  //     valor_filtro_busca_unidade_medida_composicao_especifica: recebe_valor_filtro_unidade_medida_composicao_especifica,
  //     valor_busca_unidade_medida_composicao_especifica: recebe_busca_unidade_medida_composicao_especifica,
  //     processo_unidade_medida_servicos: "buscar_unidade_medida_composicao_especifica",
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log(retorno);

  //     $("#exibi-um-composicao-especifica").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um_composicao_especifica =
  //       document.querySelector("#exibi-um-composicao-especifica");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if (retorno.length > 0) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um_composicao_especifica.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_composicao_especifica' id='valor-um-composicao-especifica' value='" +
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
  //       $("#exibi-um-composicao-especifica").append(recebe_tabela_um_composicao_especifica);

  //       $('#modal-busca-unidade-medida-composicao-especifica').modal({
  //         backdrop: true,
  //         keyboard: true,
  //         focus: true
  //       });
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-composicao-especifica").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });
}


function verificaCheckBoxInsumoComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_insumo_composicao_especifica']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_insumo_composicao_especifica']", function () {
  verificaCheckBoxInsumoComposicaoEspecifica(this);
});

function verificaCheckBoxServicoComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_servico_composicao_especifica']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_servico_composicao_especifica']", function () {
  verificaCheckBoxServicoComposicaoEspecifica(this);
});

function verificaCheckBoxUnidadeMedidaComposicaoEspecifica(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_um_composicao_especifica']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_composicao_especifica']", function () {
  verificaCheckBoxUnidadeMedidaComposicaoEspecifica(this);
});


let separador;
$(document).on("click", "#seleciona-insumo-composicao-especifica", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_insumo_composicao_especifica"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-insumo-preenchido-composicao-servico-especifico").val(valor);
      } else if (indice === 1) {
        $("#nome-insumo-composicao-servico-especifico").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-insumo-composicao-servico-especifico").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-insumo-composicao-servico-especifico").val(valor);
      } else if (indice === 4) {
        $("#pu-insumos-composicao-servico-especifico").maskMoney({
          prefix: "R$ ",
          thousands: ".",
          decimal: ",",
          precision: 4,
          allowZero: true,
          allowNegative: false
        });

        let preco = parseFloat(valor || 0);

        $("#pu-insumos-composicao-servico-especifico").val(
          preco
        ).maskMoney('mask');
      }
    });

    $("#modal-busca-insumo-composicao-especifica").modal("toggle");
  });
});

$(document).on("click", "#seleciona-servico-composicao-especifica", function (e) {
  e.preventDefault();

  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_servico_composicao_especifica"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#codigo-servico-preenchido-composicao-servico-especifico").val(valor);
      } else if (indice === 1) {
        $("#nome-servico-composicao-servico-especifico").val(valor);
      } else if (indice === 2) {
        $("#sigla-um-servico-composicao-servico-especifico").val(valor);
      } else if (indice === 3) {
        $("#descricao-um-servico-composicao-servico-especifico").val(valor);
      } else if (indice === 4) {
        $("#pu-servico-composicao-servico-especifico").maskMoney({
          prefix: "R$ ",
          thousands: ".",
          decimal: ",",
          precision: 4,
          allowZero: true,
          allowNegative: false
        });

        let preco = parseFloat(valor || 0);

        $("#pu-servico-composicao-servico-especifico").val(
          preco
        ).maskMoney('mask');
      }
    });

    $("#modal-busca-servico-composicao-especifica").modal("toggle");
  });
});

let separador_um_servicos_composicao_especifica = "";
$("#seleciona-um-composicao-especifica").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_composicao_especifica"]:checked').each(function () {
    separador_um_servicos_composicao_especifica = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_um_servicos_composicao_especifica).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#sigla-um-servico-composicao-servico-especifico").val(valor);
      } else {
        $("#descricao-um-servico-composicao-servico-especifico").val(valor);
      }
    });

    $("#modal-busca-unidade-medida-composicao-especifica").modal("toggle");
  });
});