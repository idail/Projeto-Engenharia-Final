let codigo_auxiliar = 0;
let lista_TodosCodD = [];
let registros_codigos_auxiliares = [];
let dados_descricao_detalhe = [];
let recebe_codigo_insumo_formulario;
let recebe_codigo_insumos_alteracao;
let listaTodosCodDetalhesAlteracao = [];
let detalhe_excluido = false;
let dadosDescricaoDetalhesPrecosAlteracao = [];
let recebe_TabelaDetalhesPrecos;
let linhaContagem;
let removeu_linhas_alteracao = false;

let recebeTabelaDetalhesAlteracao;
let linhaContagemTabelaDetalhesAlteracao;
let recebeCodigoAuxiliarDetalhesPrecosZerado;
let recebeCorpoDetalhesPrecosAlteracao;
let recebe_CorpoDetalhePrecosRepopuladoAlteracao;
let recebe_CoporDetalhePrecosAlteracao;
let ultimoCodigoDetalheAlteracao;
let valorFinalAlteracao;

// let recebe_CorpoDetalhePrecosRepopulado;
// let recebe_CoporDetalhePrecos;
$(document).ready(function (e) {
  debugger;
  let url_atual_detalhes_reserva = window.location.href;

  // let texto_codigo_insumos_alteracao = "codigo_insumo_alteracao=";

  // let indice_busca_codigo_insumos_alteracao = url_atual_detalhes_reserva.indexOf(
  //   texto_codigo_insumos_alteracao
  // );

  // recebe_codigo_insumos_alteracao = url_atual_detalhes_reserva.substring(
  //   indice_busca_codigo_insumos_alteracao + 24
  // );

  let parametros = new URLSearchParams(window.location.search);
  let recebe_codigo_insumos_alteracao = parametros.get("codigo_insumo_alteracao");

  // if (
  //   url_atual_detalhes_reserva ===
  //   "https://idailneto.com.br/engenharia/visao/template/insumos_orcamento&codigo_insumo_alteracao=" +
  //   recebe_codigo_insumos_alteracao
  // ) {
  if (
    url_atual_detalhes_reserva.startsWith(
      "https://idailneto.com.br/engenharia/visao/template/insumos_orcamento"
    ) &&
    recebe_codigo_insumos_alteracao !== null
  ) {
    debugger;

    let elemento_botao_adicionar_linha_detalhe = $(
      "[name='adicionar-linhas-colunas-tabela-detalhes']"
    );
    $(elemento_botao_adicionar_linha_detalhe).attr(
      "id",
      "adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva"
    );

    let elemento_botao_inserir_detalhes = $("[name='inserir-detalhes-preco']");
    $(elemento_botao_inserir_detalhes).attr("id", "editar-detalhe-preco-reserva");
    $("#editar-detalhe-preco-reserva").html("Cadastro/Alteração");

    if (recebe_codigo_insumos_alteracao != "") {
      buscar_detalhes_insumos_reserva(recebe_codigo_insumos_alteracao);
    }
  } else if (url_atual_detalhes_reserva === "https://idailneto.com.br/engenharia/visao/template/insumos_orcamento") {
    debugger;
    recebe_TabelaDetalhesPrecos = document.querySelector(
      "#registros-detalhes-precos-reserva"
    );

    linhaContagem = $("#tabela-detalhes-precos tbody tr").length;

    if (linhaContagem == 0) {

      recebe_CorpoDetalheNovo = gerarLCDetalhesPrecosReserva(
        codigo_auxiliar,
        recebe_TabelaDetalhesPrecos,
        lista_TodosCodD
      );
    }
  }
});

function buscar_detalhes_insumos_reserva(recebe_codigo_insumos_alteracao) {
  $.ajax({
    url: "../../API/DetalhesReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_detalhes_insumos_reserva: "buscar_detalhes_insumos_alteracao_reserva",
      valor_codigo_busca_detalhes_alteracao:
        recebe_codigo_insumos_alteracao,
    },
    success: function (retorno_detalhes_alteracao) {
      debugger;

      if (retorno_detalhes_alteracao.length > 0) {
        recebeTabelaDetalhesAlteracao = document.querySelector(
          "#registros-detalhes-precos-reserva"
        );
        $("#registros-detalhes-precos-reserva").html("");

        let numeracao_linhas_alteracao_detalhes_precos = 1;
        function formatarParaReal4Casas(valor) {
          return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL',
            minimumFractionDigits: 4,
            maximumFractionDigits: 4
          }).format(valor);
        }

        // Limpa a tabela antes de popular (se necessário)
        recebeTabelaDetalhesAlteracao.innerHTML = '';

        for (let indice = 0; indice < retorno_detalhes_alteracao.length; indice++) {
          const detalhe = retorno_detalhes_alteracao[indice];
          const precoRaw = parseFloat(detalhe.preco_unitario_reserva) || 0;
          const precoFormatado = formatarParaReal4Casas(precoRaw);

          recebeCodigoAuxiliarDetalhesPrecosZerado =
            retorno_detalhes_alteracao[indice].codigo_auxiliar_reserva;
          listaTodosCodDetalhesAlteracao.push(
            retorno_detalhes_alteracao[indice].codigo_auxiliar_reserva
          );

          // Monta o HTML da linha
          const linhaHTML = `
    <tr id="codigo_auxiliar_detalhes_${indice}">
      <td>
        <input type="text" id="campo-codigo-detalhe-alterar-registro-${indice}" value="${detalhe.codigo_auxiliar_reserva}" class="campo-codigo-detalhe-alteracao-desabilita-campos-${detalhe.codigo_auxiliar_reserva}" />
      </td>
      <td>
        <input type="text" class="form-control descricao_detalhe_alterar_registro_${detalhe.codigo_auxiliar_reserva}" id="campo-descricao-detalhe-alterar-registro-${indice}" value="${detalhe.descricao_detalhe_reserva}" />
      </td>
      <td>
        <textarea class="form-control detalhes-preco memorial_descritivo_${detalhe.codigo_auxiliar_reserva}" id="campo-memorial-descritivo-alterar-registro-${indice}" rows="2">${detalhe.memorial_descritivo_reserva}</textarea>
      </td>
      <td>
        <input type="text" class="form-control preco-formatado" id="campo-preco-unitario-alterar-registro-${indice}" value="${precoFormatado}" />
      </td>
      <td>
        <input type="date" class="form-control detalhes-preco" id="campo-data-preco-alterar-registro-${indice}" value="${detalhe.data_preco_reserva}" />
      </td>
      <td>
        <a href="#" class="alterar-detalhe-especifico-reserva" data-indice="${indice}" data-id="${detalhe.codigo_detalhes_reserva}"><i class="fas fa-edit fa-lg" title="Alterar Detalhe"></i></a>
      </td>
      <td>
        <a href="#" id="excluir-detalhe-especifico-reserva" data-id="${detalhe.codigo_detalhes_reserva},${detalhe.codigo_auxiliar_reserva}"><i class="icon-trash" title="Excluir Detalhe"></i></a>
      </td>
    </tr>
  `;

          // Adiciona ao final da tabela (sem substituir conteúdo anterior)
          recebeTabelaDetalhesAlteracao.insertAdjacentHTML('beforeend', linhaHTML);

          // Aplica máscara após o input estar no DOM
          const campoPreco = $(`#campo-preco-unitario-alterar-registro-${indice}`);
          campoPreco.maskMoney({
            prefix: 'R$ ',
            thousands: '.',
            decimal: ',',
            precision: 4,
            allowZero: true,
            allowNegative: false
          });
          campoPreco.trigger('mask.maskMoney');

          // Desativa campo de código
          $(`.campo-codigo-detalhe-alteracao-desabilita-campos-${detalhe.codigo_auxiliar}`).prop('disabled', true);
        }


        $("#registros-detalhes-precos-reserva").append(
          recebeTabelaDetalhesAlteracao
        );

        $("#total-registros-detalhes-reserva").html(
          "Quantidade registros detalhes:" +
          retorno_detalhes_alteracao.length
        );

        console.log(listaTodosCodDetalhesAlteracao);

        console.log(dadosDescricaoDetalhesPrecosAlteracao);
      } else {
        recebeTabelaDetalhesAlteracao =
          "<tr><td colspan='3'>Nenhum registro localizado</td></tr>";
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html("Falha ao buscar detalhes do insumo para alteração:" + error);
      $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(4000);
    },
  });
}

$(document).on(
  "click",
  "#adicionar-linhas-colunas-tabela-precos-detalhes-reserva",
  function (e) {
    e.preventDefault();
    debugger;

    // console.log(
    //   "Verificando a quantidade de registros no array lista_UltimoCD:" +
    //     lista_UltimoCD.length
    // );

    // console.log(
    //   "Quantidade de registros lista codigos auxiliares:" +
    //     lista_UltimoCD.length
    // );

    console.log("Valor codigo auxiliar:" + codigo_auxiliar);

    //com o seletor e selecionado o elemento html e atribuido a variavel recebe_TabelaDetalhes

    recebe_TabelaDetalhesPrecos = document.querySelector(
      "#registros-detalhes-precos-reserva"
    );

    //declarada a variavel linhaContagem que ira receber a quantidade de linhas que contem no corpo da tabela-detalhes
    linhaContagem = $("#tabela-detalhes-precos-reserva tbody tr").length;

    //console.log("contagem:" + linhaContagem);

    //caso a variavel linhaContagem seja igual a 0
    if (linhaContagem == 0) {
      //a variavel recebe_CorpoDetalhe recebe o corpo da tabela do metodo gerarLCDetalhes que recebe como parametro o codigo_axiliar, recebe_TabelaDetalhes, lista_UltimoCD
      recebe_CorpoDetalheNovo = gerarLCDetalhesPrecosReserva(
        codigo_auxiliar,
        recebe_TabelaDetalhesPrecos,
        lista_TodosCodD
      );

      //e verificado se a variavel recebe_CorpoDetalheNovo e diferente de nulo e sendo sera atribuido ao corpo da tabela as linhas e colunas geradas, nesse caso sempre a primeira linha da tabela de detalhes
      if (recebe_CorpoDetalheNovo != null) {
        $("#registros-detalhes-precos-reserva").append(recebe_CorpoDetalheNovo);
      }
    } else {
      $.ajax({
        url: "../../API/DetalhesReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_detalhes_insumos_reserva: "busca_codigo_auxiliar_insumos_detalhes_reserva",
          valor_codigo_insumo_registro: recebe_codigo_insumo_formulario,
        },
        success: function (retorno) {
          debugger;

          //e verificado se o retorno da pesquisa no banco de dados e igual a 0 e caso seja entrara no if porém quando estiver sendo inserido linhas na tabela de detalhes para inserir detalhes sempre entrara no if
          //pois sempre retornara retorno == 0 e montara a linha com as colunas
          if (retorno == 0) {
            debugger;

            //e verificado se o array dados_descricao_detalhe a quantidade de registros que o mesmo contem e maior que 0 e se o total de linhas da tabela de detalhes e maior que 0 e caso sejam ambos
            //entrana no if e como foi alimentado o array dados_descricao_detalhe com dados ja preenchidos sera repopulado os inputs que ja haviam sido preenchidos e posteriormente sera dado continuidade na geração
            //de inputs
            let recebe_CorpoDetalhe = "";

            // if(linhaContagem > 0)
            // {
            //   recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
            //     codigo_auxiliar,
            //     recebe_TabelaDetalhesPrecos,
            //     lista_TodosCodD
            //   );
            // }

            if (dados_descricao_detalhe.length > 0 && linhaContagem > 0) {
              debugger;

              recebe_CorpoDetalheRepopulado = repopularLCDetalhesPrecos(
                recebe_TabelaDetalhesPrecos
              );
              //valores = "";
              console.log(recebe_CorpoDetalheRepopulado);
              if (recebe_CorpoDetalheRepopulado != null) {
                debugger;
                $("#registros-detalhes-precos-reserva").append(
                  recebe_CorpoDetalheRepopulado
                );
                recebe_CorpoDetalheNovo = gerarLCDetalhesPrecosReserva(
                  codigo_auxiliar,
                  recebe_TabelaDetalhesPrecos,
                  lista_TodosCodD
                );
                if (recebe_CorpoDetalhe != null) {
                  $("#registros-detalhes-precos-reserva").append(
                    recebe_CorpoDetalheNovo
                  );
                }
              }
              //senao entrara no else e continuara gerando linhas e colunas com os inputs dinamicos
            } else {
              if (dados_descricao_detalhe.length > 0 && linhaContagem > 0) {
                recebe_CorpoDetalheRepopulado = repopularLCDetalhesPrecos(
                  recebe_TabelaDetalhesPrecos
                );
                //valores = "";
                if (recebe_CorpoDetalheRepopulado != null) {
                  $("#registros-detalhes-precos-reserva").append(
                    recebe_CorpoDetalheRepopulado
                  );
                  recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
                    codigo_auxiliar,
                    recebe_TabelaDetalhesPrecos,
                    lista_TodosCodD
                  );
                }
              } else {
                recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
                  codigo_auxiliar,
                  recebe_TabelaDetalhesPrecos,
                  lista_TodosCodD
                );
              }
            }

            //caso tenha sido retornado registros do banco de dados entrara no else e após e verificado se a quantidade de registros em lista_UltimoCD e maior que 0 e com isso sera apagado a tabela de detalhes
            //pois senao ira repetir codigos auxiliares no banco de dados , exemplo caso ja foram cadastrados 2 detalhes no banco de dados estara codigos auxiliares 1 e 2 e na tabela de detalhes caso nao tenha sido limpa estara
            //exibindo os dois registros e com isso quando for inserir novos detalhes ira repetir novamente os codigos auxiliares do 1 ate a quantidade registrada pois ira percorrer todos os campos gerados apartir do inicial
            //e limpando a tabela ira continuar do ultimo registro inserido
          } else {
            let recebe_CorpoDetalhe;
            //debugger;
            if (lista_TodosCodD.length > 0) {
              //e verificado se a variavel booleana e diferente de verdadeiro no caso false e sempre no primeiro clica do botao adicionar ela ira estar setada como false pois foi inicializada como false acima
              //com isso entrando no if e chamando o metodo removeLTDetalhes e passanda o array lista_UltimoCD com todos os codigos auxiliares do banco de dados, após remover todas as linhas pelos seus codigos
              //e criada uma nova linha incrementando a partir do codigo seguinte ao que consta no banco de dados


              // if (!removeu_linhas) removeLTDetalhesPrecos(lista_TodosCodD);
              //   recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
              //     retorno,
              //     recebe_TabelaDetalhesPrecos,
              //     lista_TodosCodD
              // );



              if (dados_descricao_detalhe.length > 0 && linhaContagem > 0) {
                //após a remoção das linhas que ja constam no banco de dados e gerada as linhas com os novos codigos auxiliares chamando o metodo gerarLCDetalhes
                if (!removeu_linhas) removeLTDetalhesPrecos();
                recebe_CorpoDetalheRepopulado = repopularLCDetalhesPrecos(
                  recebe_TabelaDetalhesPrecos
                );
                if (recebe_CorpoDetalheRepopulado != null) {
                  $("#registros-detalhes-precos-reserva").append(
                    recebe_CorpoDetalheRepopulado
                  );
                  recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
                    codigo_auxiliar,
                    recebe_TabelaDetalhesPrecos,
                    lista_TodosCodD
                  );
                }
              } else {
                //removeu_linhas = false;
                //após a remoção das linhas que ja constam no banco de dados e gerada as linhas com os novos codigos auxiliares chamando o metodo gerarLCDetalhes
                if (!removeu_linhas) removeLTDetalhesPrecos();
                recebe_CorpoDetalhe = gerarLCDetalhesPrecosReserva(
                  retorno,
                  recebe_TabelaDetalhesPrecos,
                  lista_TodosCodD
                );
              }
            }
          }
        },
        error: function (xhr, error, status) {
          $("#corpo-mensagem-falha-ao-gerar-linha-detalhe-reserva").html(
            "Não foi possivel gerar novos detalhes para registro:" + error
          );
          $("#exibi-mensagem-falha-ao-gerar-linha-detalhe-reserva").show();
          $("#exibi-mensagem-falha-ao-gerar-linha-detalhe-reserva").fadeOut(4000);
        },
      });
    }

    //com o seletor do jquery e atribuido o valor da variavel recebe_TabelaDetalhes as linhas e colunas para que seja informado as descrições dos detalhes e se e ativo ou nao para cadastro
  }
);

//decladarado o metodo gerarLCDetalhes que recebe como parametro o codigo auxiliar, o tabela detalhes, a lista com os codigos auxiliares
function gerarLCDetalhesPrecosReserva(codigo, tabela, lista) {
  debugger;
  //console.log(codigo);

  if (codigo > 0) {
    //caso o array de codigos auxiliares a quantidade de itens for maior que 0 entrara no if
    if (lista.length > 0) {
      //e atribuido a variavel valor_final o valor de 0
      valor_final = 0;

      //e atribuido a variavel ultimo_codigo o ultimo item do array de codigos_auxiliares
      ultimo_codigo = lista[lista.length - 1];

      //e efetuado a limpeza do array codigos_auxiliares
      lista.splice(0, lista.length);

      //e alimentado o array codigos_auxiliares com o ultimo item que havia nele antes de ser limpo
      lista.splice(0, 0, ultimo_codigo);

      //e percorrido o array de codigos_auxiliares
      $(lista).each(function (index, valor) {
        //console.log("Indice:" + index + " - Valor:" + valor);
        //e atribuido a variavel valor_final a incrementação de valor + 1
        valor_final = valor + 1;

        //console.log("Valor atualizado:" + valor_final);
        //e efetuado a montagem do corpo da tabela
        tabela.innerHTML +=
          "<tr>" +
          "<td>" +
          "<input type='text' class='detalhes-preco detalhe-preco-" +
          valor_final +
          "' name='campo-codigo-detalhe-reserva' id='campo-codigo-detalhe-reserva' style='width:100px' value='" +
          valor_final +
          "' disabled/>" +
          "</td>" +
          "<td>" +
          "<input type='text' class='detalhes-preco detalhe-preco-" +
          valor_final +
          "' name='campo-descricao-detalhe-reserva' class='form-control' style='width:600px' id='campo-descricao-detalhe-reserva'/>" +
          "</td>" +
          "<td><textarea class='form-control detalhes-preco detalhe-preco-" +
          valor_final +
          " memorial_descritivo_" +
          valor_final +
          "' name='campo-memorial-descritivo-reserva' id='campo-memorial-descritivo-reserva' style='width:750px' rows='2'></textarea></td>" +
          "<td><input type='text' class='preco-formatado detalhes-preco detalhe-preco-" +
          valor_final +
          "' name='campo-preco-unitario-reserva' id='campo-preco-unitario-reserva' class='form-control'/></td>" +
          "<td><input type='date' class='detalhes-preco detalhe-preco-" +
          valor_final +
          "' name='campo-data-preco-reserva' id='campo-data-preco-reserva' class='form-control'/></td>" +
          // "<td>" +
          // "<i class='icon-trash detalhe-preco-" +
          // valor_final +
          // "' id='excluir-detalhe-preco' title='Excluir linha'></i>" +
          // "</td>" +
          "</tr>";
      });
      // var dados_detalhes_codigos_auxiliares = {"codigo-auxilixar":valor_final};
      // recebe_codigos_auxiliares_gerados.push(dados_detalhes_codigos_auxiliares);
      //e efetuado a limpeza do array codigos_auxiliares
      lista.splice(0, lista.length);
      //e alimentado o array codigos_auxiliares com o valor da variavel valor_final que esta incrementado
      lista.splice(0, 0, valor_final);

      //e atribuido a variavel codigo_auxiliar o valor da variavel valor_final que esta incrementado
      codigo_auxiliar = valor_final;

      recebe_codigo = codigo_auxiliar;

      registros_codigos_auxiliares.push(recebe_codigo);

      $("#adicionar-linhas-colunas-tabela-precos-detalhes-reserva").prop(
        "disabled",
        true
      );
      $("#inserir-detalhes-precos-reserva").prop("disabled", true);
    }

    //caso o codigo_auxiliar recebido seja igual a 0 entrara no else
  }

  //caso codigo_auxiliar seja maior que 0 entrara no if
  else {
    //atribuido a variavel valor_final o valor de 0 e após e atribuido a ela mesma o valor do codigo que e 0 + 1 ficando 1 pois esta incrementando o valor, e adicionado o codigo 1 ao array lista pelo metodo push,
    //e feito a limpeza do corpo da tabela , e percorrido os codigos do array lista nesse caso o numero 1 e a atribuido o valor de 1 nos atributos ID e VALUE do elemento input de codigo auxiliar.
    //após sair do laço de repetição e atribuido a variavel codigo_auxiliar o valor de 2 pois foi efetuado a incrementação  da variavel codigo que tem seu valor = 0 + 1 ficando = 1, e retornado a variavel tabela com o corpo da tabela montado

    valor_final = 0;
    valor_final = codigo + 1;
    lista.push(valor_final);
    $("#registros-detalhes-precos-reserva").html("");
    $(lista).each(function (index, valor) {
      //console.log("Indice:" + index + " - Valor:" + valor);
      tabela.innerHTML +=
        "<tr>" +
        "<td>" +
        "<input type='text' class='detalhes-preco detalhe-preco-" +
        valor_final +
        "' name='campo-codigo-detalhe-reserva' id='campo-codigo-detalhe-reserva' style='width:100px' value='" +
        valor_final +
        "' disabled/>" +
        "</td>" +
        "<td>" +
        "<input type='text' class='detalhes-preco detalhe-preco-" +
        valor_final +
        "' name='campo-descricao-detalhe-reserva' class='form-control' id='campo-descricao-detalhe-reserva' style='width:600px' value=''/>" +
        "</td>" +
        "<td><textarea class='detalhes-preco detalhe-preco-" +
        valor_final +
        " memorial_descritivo_" +
        valor_final +
        "' name='campo-memorial-descritivo-reserva' id='campo-memorial-descritivo-reserva' rows='1' style='width:750px' class='form-control'></textarea></td>" +
        "<td><input type='text' class='form-control preco-formatado' name='campo-preco-unitario-reserva' id='campo-preco-unitario-reserva' /></td>" +


        // <td><input type='text' class='preco-formatado detalhes-preco detalhe-preco-" +
        // valor_final +
        // "' name='campo-preco-unitario' id='campo-preco-unitario' class='form-control' /></td>" +


        "<td><input type='date' class='detalhes-preco detalhe-preco-" +
        valor_final +
        "' name='campo-data-preco-reserva' id='campo-data-preco-reserva' class='form-control'/></td>" +


        // "<td><i class='icon-trash detalhes-preco detalhe-preco-" +
        // valor_final +
        // "' id='excluir-detalhe-preco' title='Excluir linha'></i></td>" +
        // "</td>" +
        "</tr>";
    });
    // var dados_detalhes_codigos_auxiliares = {"codigo-auxilixar":valor_final};
    // recebe_codigos_auxiliares_gerados.push(dados_detalhes_codigos_auxiliares);
    codigo_auxiliar = codigo + 1;
    recebe_codigo = codigo_auxiliar;
    registros_codigos_auxiliares.push(recebe_codigo);
    // var teste_codigo_detalhe = {
    //   "codigo_detalhe_valor":codigo_auxiliar,
    // }
    // dados_descricao_detalhe.push(teste_codigo_detalhe);

    $("#total-registros-detalhes-reserva").html(
      "Quantidade registros detalhes:" +
      $("#tabela-detalhes-precos-reserva tbody tr").length
    );
  }

  $("#adicionar-linhas-colunas-tabela-precos-detalhes-reserva").prop("disabled", true);
  $("#inserir-detalhes-precos-reserva").prop("disabled", true);

  return tabela;
}



let valor_indice = 0;

function repopularLCDetalhesPrecos(tabela) {
  debugger;
  $("#registros-detalhes-precos-reserva").html("");
  $(dados_descricao_detalhe).each(function (index, valor) {
    debugger;

    var indice_memorial_descritivo = "";
    if (index == 0) {
      //valor_indice = index + 1;
      valor_indice = index;
      console.log(
        "Valor atual da indice:" +
        valor_indice +
        " - Valor:" +
        valor["valor_codigo_auxiliar_detalhe"]
      );
      //indice_memorial_descritivo = index + 1;
    } else {
      valor_indice = index;
      console.log(
        "Valor atual da indice:" +
        index +
        " - Valor:" +
        valor["valor_descricao_detalhe"]
      );
      //indice_memorial_descritivo = index;
    }

    tabela.innerHTML +=
      "<tr>" +
      "<td>" +
      "<input type='text' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-codigo-detalhe' id='campo-codigo-detalhe-reserva' style='width:100px' value='" +
      valor["valor_codigo_auxiliar_detalhe"] +
      "' disabled/>" +
      "</td>" +
      "<td>" +
      "<input type='text' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-descricao-detalhe' class='form-control' id='campo-descricao-detalhe-reserva' style='width:600px' value='" +
      valor["valor_descricao_detalhe"] +
      "'/>" +
      "</td>" +
      "<td><textarea class='detalhes-preco detalhe-preco-" +
      index +
      " memorial_descritivo_" +
      index +
      "' name='campo-memorial-descritivo' id='campo-memorial-descritivo-reserva' style='width:750px' rows='2' class='form-control'></textarea></td>" +
      "<td><input type='text' class='form-control preco-formatado detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-preco-unitario' id='campo-preco-unitario-" + index + "-reserva' value='" +
      valor["valor_preco_unitario"] +
      "'/></td>" +
      "<td><input type='date' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-data-preco' id='campo-data-preco-reserva' class='form-control' value='" +
      valor["valor_data_preco"] +
      "'/></td>" +
      // "<td>" +
      // "<i class='icon-trash detalhe-preco-" +
      // index +
      // "' id='excluir-detalhe' title='Excluir linha'></i>" +
      // "</td>" +
      "</tr>";

    $(".memorial_descritivo_" + index).html(valor["valor_memorial_descritivo"]);
  });

  setTimeout(function () {
    $(".preco-formatado").each(function () {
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
      }
      $(this).maskMoney('mask');
    });
  }, 100);

  return tabela;
}

//declarado o metodo removeLTDetalhes que ira remover as linhas e colunas da tabela detalhes para ao clicar em adicionar linhas continuar a contagem a partir do registro que veio do banco de dados
function removeLTDetalhesPrecos() {
  debugger;

  $("#registros-detalhes-precos-reserva").html("");

  let quantidade_registros_detalhes = $("#tabela-detalhes-precos-reserva tbody tr").length;

  if (quantidade_registros_detalhes == 0) removeu_linhas = true;

  //e verificado a quantidade de registros dentro do array lista_UltimoCD e atribuido a variavel quantidade_registros_detalhes
  //var quantidade_registros_detalhes = registros_detalhes.length;
  //e efetuado um laço de repetição ate a quantidade de registros que contem no array lista_UltimoCD e efetuado a remoção das linhas que foram populadas na tabela de detalhes pelo seletor do jquery usando o id de cada linha
  // for (let indice = 0; indice < registros_detalhes.length; indice++) {
  //   $("#codigo_auxiliar_detalhes" + lista_TodosCodD[indice]).remove();
  // }
  //e atribuido a quantidade de linhas que contem no corpo da tabela detalhes
  //caso a variavel quantidade_registros_detalhes esteja com o valor 0 que e preciso que esteja essa quantidade a variavel booleana passa a ser verdadeira

}

//SERA VERIFICADO MELHOR PARA FUNCIONAMENTO
//var dados_dp = {};
let recebe_valor_codigo = "";
let recebe_valor_descricao = "";
let recebe_valor_memorial = "";
let recebe_valor_preco = "";
let recebe_valor_data = "";

$(document).on("blur", "#campo-descricao-detalhe-reserva", function (e) {
  e.preventDefault();
  debugger;
  recebe_valor_descricao = $(this).val();
  console.log("valor descricao:" + recebe_valor_descricao);
});

$(document).on("blur", "#campo-memorial-descritivo-reserva", function (e) {
  e.preventDefault();
  debugger;
  recebe_valor_memorial = $(this).val();
  console.log("valor memorial:" + recebe_valor_descricao);
});

$(document).on("blur", "#campo-preco-unitario-reserva", function (e) {
  e.preventDefault();
  debugger;
  recebe_valor_preco = $(this).val();
  console.log(recebe_valor_preco);
});

$(document).on("change", "#campo-data-preco-reserva", function (e) {
  e.preventDefault();
  debugger;

  let ultimaLinha = document.getElementById("tabela-detalhes-precos-reserva").rows[
    recebe_codigo
  ];
  recebe_valor_codigo = ultimaLinha.cells[0].querySelector("input").value;

  recebe_valor_data = $(this).val();

  dados_descricao_detalhe.push({
    valor_codigo_auxiliar_detalhe: recebe_valor_codigo,
    valor_descricao_detalhe: recebe_valor_descricao,
    valor_memorial_descritivo: recebe_valor_memorial,
    valor_preco_unitario: recebe_valor_preco,
    valor_data_preco: recebe_valor_data,
  });

  inserirDetalhesPrecos();


  // $("#adicionar-linhas-colunas-tabela-precos-detalhes").prop("disabled", false);

  //$("#inserir-detalhes-precos").prop("disabled", false);

  //dados_descricao_detalhe.push({recebe_valor_descricao,recebe_valor_memorial,recebe_valor_preco,recebe_valor_data});

});

let ultimaLinhaInteragida = null;

// Detecta a linha onde o usuário interagiu
$(document).on("click", "#registros-detalhes-precos-reserva tr", function () {
  ultimaLinhaInteragida = $(this);
});

function inserirDetalhesPrecos() {
  debugger;
  //sao declarados 5 arrays que irao receber os valores a serem inseridos na tabela de detalhes
  var valores_CodigosAuxDetalhes = Array();
  var valores_CodAuxDOrdenado = Array();
  var valores_DescDetalhes = Array();
  var valores_MemorialDescritivo = Array();
  var valores_PrecoUnitario = Array();
  var valores_DataPreco = Array();
  var valores_CodigoIF = Array();

  // Captura os valores da última linha interagida
  valores_CodigosAuxDetalhes.push(ultimaLinhaInteragida.find("input[name='campo-codigo-detalhe-reserva']").val());

  //e atribuido ao outro array valores_CodAuxDOrdenado os numeros em ordem crescento mesmo que tenha sido deletado linhas abaixo ou acima
  valores_CodAuxDOrdenado = valores_CodigosAuxDetalhes.sort(function (a, b) {
    return a - b;
  });

  valores_DescDetalhes.push(ultimaLinhaInteragida.find("input[name='campo-descricao-detalhe-reserva']").val());



  valores_MemorialDescritivo.push(ultimaLinhaInteragida.find("textarea[name='campo-memorial-descritivo-reserva']").val());

  // Ajuste de preço para remover símbolos e converter para número
  var preco = ultimaLinhaInteragida.find("input[name='campo-preco-unitario-reserva']").val();
  if (preco) {
    preco = preco.replace("R$ ", "").replace(/\./g, "").replace(",", ".");
    var precoNumerico = parseFloat(preco);
    valores_PrecoUnitario.push(precoNumerico);
  } else {
    valores_PrecoUnitario.push(0); // Se estiver vazio, assume 0
  }

  valores_DataPreco.push(ultimaLinhaInteragida.find("input[name='campo-data-preco-reserva']").val());
  valores_CodigoIF.push($("#codigo-insumo-formulario-reserva").val());

  recebe_codigo_insumo_formulario = $("#codigo-insumo-formulario-reserva").val();

  console.log("Registros array codigos:" + valores_CodigosAuxDetalhes.length);

  //var ativo = "";

  if (valores_CodAuxDOrdenado.length > 0) {
    //e feito a solicitação ajax a DetalhesAPI e passado os parametros
    $.ajax({
      url: "../../API/DetalhesReservaAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valores_CodAuxDOrdenado: valores_CodAuxDOrdenado,
        valores_DescDetalhes: valores_DescDetalhes,
        valores_MemDescritivo: valores_MemorialDescritivo,
        valores_PrecoUnit: valores_PrecoUnitario,
        valores_DataPreco: valores_DataPreco,
        valores_CodigoIF: valores_CodigoIF,
        processo_detalhes_insumos_reserva: "inserir_detalhes_insumos_reserva",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        registros_tbprecos = retorno;
        if (retorno.length > 0 && retorno != null) {
          $("#corpo-mensagem-detalhe-preco-inserido-reserva").html(
            "Detalhe(s) de insumos inseridos com sucesso"
          );
          $("#exibi-mensagem-detalhe-preco-quando-inserido-reserva").show();
          $("#exibi-mensagem-detalhe-preco-quando-inserido-reserva").fadeOut(4000);
          $("#registros-detalhes-precos").html("");

          //e limpado o array que ira armazenar as informações de detalhes ja preenchidas para armazenas novas informações de novos detalhes
          //dados_descricao_detalhe.length = 0;
          //e setado false em removeu linhas pois ao clicar no botao e preciso remover os dados que foram exibidos em tela do banco de dados
          removeu_linhas = false;
          lista_TodosCodD.length = 0;
          setTimeout(function () {
            $.ajax({
              url: "../../API/DetalhesReservaAPI.php",
              type: "get",
              dataType: "json",
              data: {
                valor_FiltroD: "todos",
                valor_BuscaD: "todos",
                processo_detalhes_insumos_reserva: "buscar_detalhes_insumos_especifico_reserva",
              },
              success: function (retorno) {
                debugger;
                console.log(retorno);
                //e criada a variavel tabela_detalhes que ira receber o elemento informado no seletor
                var tabela_detalhes = document.querySelector(
                  "#registros-detalhes-precos-reserva"
                );

                function formatarParaReal4Casas(valor) {
                  return (valor || 0).toFixed(4).replace('.', ',');
                }

                $("#registros-detalhes-precos-reserva").html("");
                //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
                if (retorno != null && retorno.length > 0) {
                  //e declarada a variavel quantidade_registros_detalhes que ira receber a quantidade de registros de detalhes no banco de dados
                  var quantidade_registros_detalhes = retorno.length;
                  for (let indice = 0; indice < retorno.length; indice++) {
                    const precoRaw = parseFloat(retorno[indice].preco_unitario_reserva) || 0;
                    const precoFormatado = formatarParaReal4Casas(precoRaw);

                    tabela_detalhes.innerHTML +=
                      "<tr id='codigo_auxiliar_detalhes" +
                      retorno[indice].codigo_auxiliar_reserva +
                      "'>" +
                      "<td><input type='text' name='campo-codigo-detalhe' style='width:100px' id='" +
                      retorno[indice].codigo_auxiliar_reserva +
                      "' value='" +
                      retorno[indice].codigo_auxiliar_reserva +
                      "' disabled/></td>" +
                      "<td><input type='text' name='campo-descricao-detalhe' class='form-control' id='descricao-detalhe-reserva' style='width:600px' value='" +
                      retorno[indice].descricao_detalhe_reserva +
                      "'/></td>" +
                      "<td><textarea class='form-control detalhes-preco detalhe-preco-" +
                      indice +
                      " memorial_descritivo_" +
                      indice +
                      "' name='campo-memorial-descritivo' id='campo-memorial-descritivo-reserva' style='width:750px' rows='2'></textarea></td>" +
                      "<td><input type='text' class='form-control preco-formatado detalhes-preco detalhe-preco-" +
                      indice +
                      "' name='campo-preco-unitario' id='preco-unitario-" + indice + "-reserva' value='R$ " +
                      precoFormatado +
                      "'/></td>" +
                      "<td><input type='date' class='detalhes-preco detalhe-preco-" +
                      indice +
                      "' name='campo-data-preco' id='campo-data-preco-reserva' class='form-control' value='" +
                      retorno[indice].data_preco_reserva +
                      "'/></td>" +
                      "</tr>";

                    $(".memorial_descritivo_" + indice).html(retorno[indice].memorial_descritivo_reserva);
                    lista_TodosCodD.push(retorno[indice].codigo_auxiliar_reserva);

                    $("#adicionar-linhas-colunas-tabela-precos-detalhes-reserva").prop("disabled", false);
                    $("#inserir-detalhes-precos-reserva").prop("disabled", true);
                  }

                  setTimeout(function () {
                    $(".preco-formatado").each(function () {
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
                      }
                      $(this).maskMoney('mask');
                    });
                  }, 100);
                  //com o seletor do jquery e atribuido ao elemento total-registros-detalhes o valor informado
                  $("#total-registros-detalhes-reserva").html(
                    "Quantidade registros detalhes:" +
                    quantidade_registros_detalhes
                  );
                  //com o seletor do jquery e atribuido ao corpo da tabela as informações da variavel tabela_detalhes
                  $("#registros-detalhes-precos-reserva").append(tabela_detalhes);

                  //$("#registros-precos").html("");

                  //efetuada a chamada do metodo popula_TBPrecos();
                  //popula_TBPrecos(registros_tbprecos);
                } else {
                  //caso nao tenha registros retornados e atribuido ao corpo da tabela a informação abaixo
                  $("#registros-detalhes-precos-reserva").append(
                    "<td colspan='2' class='text-center'>Nenhum registro localizado</td>"
                  );
                }
              },
              error: function (xhr, status, error) {
                $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html(
                  "Falha ao buscar detalhes:" + error
                );
                $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
                $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(
                  4000
                );
              },
            });
          }, 1000);
        } else {
          $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html(
            "Falha ao buscar detalhes:" + retorno
          );
          $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
          $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html(
          "Falha ao buscar detalhes:" + error
        );
        $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
        $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(4000);
      },
    });
  }

}


$(document).on("click", ".alterar-detalhe-especifico-reserva", function (e) {
  e.preventDefault();

  debugger;

  // let valores = $(this).closest("tr").find("td:not(last-child)").map(function(){
  //   return $(this).text();
  // });

  // let recebeLinhaFinalClicada = 0;

  // let recebeLinhaClicada = $(this).closest("tr");

  let recebeCodigoDetalhePrecoEspecificoAlterar = $(this).data("id");

  // console.log(recebeCodigoDetalhePrecoEspecificoAlterar);

  // let recebe_id_linha = recebeLinhaClicada[0].id;

  // let recebeValoresCortados = recebe_id_linha.split("_");

  // console.log(recebeValoresCortados);

  // let recebeLinha = recebeValoresCortados[3];

  // console.log(recebeLinha);

  // let pegaLinhaTabela = document.getElementById("tabela-detalhes-precos").rows[
  //   recebeLinha
  // ];

  // let recebeDescricaoDetalhePrecoAlterar =
  //   pegaLinhaTabela.cells[1].querySelector("input").value;

  // let recebeMemorialDescritivoDetalhePrecoAlterar =
  //   pegaLinhaTabela.cells[2].querySelector("textarea").value;

  // let recebePrecoUnitarioDetalhePrecoAlterar =
  //   pegaLinhaTabela.cells[3].querySelector("input").value;

  let indice = $(this).data("indice");

  // Localiza a linha corretamente via ID
  let linha = document.getElementById("codigo_auxiliar_detalhes_" + indice);

  if (!linha) {
    console.error("Linha não encontrada para o índice:", indice);
    return;
  }

  let codigoAuxiliar = $(`#campo-codigo-detalhe-alterar-registro-${indice}`).val();
  let recebeDescricaoDetalhePrecoAlterar = $(`#campo-descricao-detalhe-alterar-registro-${indice}`).val();
  let recebeMemorialDescritivoDetalhePrecoAlterar = $(`#campo-memorial-descritivo-alterar-registro-${indice}`).val();
  let recebePrecoUnitarioDetalhePrecoAlterar = $(`#campo-preco-unitario-alterar-registro-${indice}`).val();
  let recebeDataDetalhePrecoAlterar = $(`#campo-data-preco-alterar-registro-${indice}`).val();

  console.log("Alterando linha", indice, {
    codigoAuxiliar,
    recebeDescricaoDetalhePrecoAlterar,
    recebeMemorialDescritivoDetalhePrecoAlterar,
    recebePrecoUnitarioDetalhePrecoAlterar,
    recebeDataDetalhePrecoAlterar,
  });

  let recebeNumericoPrecosDetalhesAlteracao = recebePrecoUnitarioDetalhePrecoAlterar
    .replace("R$ ", "") // Remove o prefixo
    .replace(/\./g, "") // Remove todos os pontos (separadores de milhares)
    .replace(",", ".");

  //recebe_valor_preco_detalhe_preco_alterar_especifico = valorNumericoPrecosDetalhesAlteracoa;

  // let recebeDataDetalhePrecoAlterar = pegaLinhaTabela.cells[4].querySelector("input").value;

  if (recebeCodigoDetalhePrecoEspecificoAlterar > 0) {

    $.ajax({
      url: "../../API/DetalhesReservaAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valores_DescricaoDetalhesPrecosAlterarEspecifico:
          recebeDescricaoDetalhePrecoAlterar,
        valores_MemDescritivoDetalhesPrecosAlterarEspecifico:
          recebeMemorialDescritivoDetalhePrecoAlterar,
        valores_PrecoUnitarioDetalhesPrecosAlterarEspecifico:
          recebeNumericoPrecosDetalhesAlteracao,
        valores_DataDetalhesPrecosAlterarEspecifico:
          recebeDataDetalhePrecoAlterar,
        valores_CodigoDetalhesPrecoAlterarEspecifico: recebeCodigoDetalhePrecoEspecificoAlterar,
        valor_metodo: "PUT",
        processo_detalhes_insumos_reserva: "alterar_detalhes_insumos_especificos_reserva",
      },
      success: function (retorno) {
        debugger;
        if (retorno) {
          $("#corpo-mensagem-detalhe-preco-alterado-reserva").html("Detalhe alterado com sucesso");
          $("#exibi-mensagem-detalhe-preco-quando-alterado-reserva").show();
          $("#exibi-mensagem-detalhe-preco-quando-alterado-reserva").fadeOut(4000);
        } else {
          $("#corpo-mensagem-falha-ao-alterar-detalhes-precos-reserva").html("Falha ao alterar detalhe:" + retorno);
          $("#exibi-mensagem-falha-ao-alterar-detalhes-precos-reserva").show();
          $("#exibi-mensagem-falha-ao-alterar-detalhes-precos").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-alterar-detalhes-precos-reserva").html("Falha ao alterar detalhe:" + error);
        $("#exibi-mensagem-falha-ao-alterar-detalhes-precos-reserva").show();
        $("#exibi-mensagem-falha-ao-alterar-detalhes-precos-reserva").fadeOut(4000);
      },
    });
  }
});

$(document).on("click", "#excluir-detalhe-especifico-reserva", function (e) {
  e.preventDefault();

  debugger;

  let recebeConfirmacaoExcluirDetalheEspecifico = window.confirm(
    "Tem certeza que deseja excluir o registro?"
  );

  if (recebeConfirmacaoExcluirDetalheEspecifico === true) {
    let recebeValores = $(this).data("id");

    let recebeValoresCortados = recebeValores.split(",");

    let recebeCodigoDetalheEspecificoExcluir = recebeValoresCortados[0];

    let recebeCodigoAuxiliarDetalhesPrecosGerado = recebeValoresCortados[1];

    console.log(
      recebeCodigoDetalheEspecificoExcluir +
      " - " +
      recebeCodigoAuxiliarDetalhesPrecosGerado
    );
    this.closest("tr").remove();

    if (recebeCodigoDetalheEspecificoExcluir > 0) {
      $.ajax({
        url: "../../API/DetalhesReservaAPI.php",
        type: "post",
        dataType: "json",
        data: {
          processo_detalhes_insumos_reserva: "excluir_detalhes_insumos_reserva",
          valor_codigo_detalhe_especifico_excluir:
            recebeCodigoDetalheEspecificoExcluir,
        },
        success: function (retorno) {
          debugger;
          if (retorno) {
            $("#mensagem-detalhe-preco-excluido-reserva").html(
              "Detalhe excluído com sucesso"
            );
            $("#exibi-mensagem-detalhe-preco-quando-excluido-reserva").show();
            $("#exibi-mensagem-detalhe-preco-quando-excluido-reserva").fadeOut(4000);

            /*$(
            "#codigo_auxiliar_detalhes" + recebeCodigoDetalheEspecificoExcluir
          ).remove();*/

            listaTodosCodDetalhesAlteracao.splice(
              listaTodosCodDetalhesAlteracao.indexOf(
                recebeCodigoAuxiliarDetalhesPrecosGerado,
                1
              )
            );

            dadosDescricaoDetalhesPrecosAlteracao.splice(
              dadosDescricaoDetalhesPrecosAlteracao.indexOf(
                recebeCodigoAuxiliarDetalhesPrecosGerado,
                1
              )
            );

            detalhe_excluido = true;

            $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop("disabled", false);

            console.log(dadosDescricaoDetalhesPrecosAlteracao);
          } else {
            $("#corpo-mensagem-falha-ao-excluir-precos-detalhes").html(
              "Falha ao excluir detalhe:" + retorno
            );
            $("#exibi-mensagem-falha-ao-excluir-precos-detalhes").show();
            $("#exibi-mensagem-falha-ao-excluir-precos-detalhes").fadeOut(4000);
          }
        },
        error: function (xhr, status, error) {
          $("#corpo-mensagem-falha-ao-excluir-precos-detalhes-reserva").html(
            "Falha ao excluir detalhe:" + error
          );
          $("#exibi-mensagem-falha-ao-excluir-precos-detalhes-reserva").show();
          $("#exibi-mensagem-falha-ao-excluir-precos-detalhes-reserva").fadeOut(4000);
        },
      });
    }
  } else {
    return;
  }
});


$(document).on(
  "click",
  "#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva",
  function (e) {
    e.preventDefault();
    debugger;
    recebeTabelaDetalhesAlteracao = document.querySelector(
      "#registros-detalhes-precos-reserva"
    );

    linhaContagemTabelaDetalhesAlteracao = $(
      "#tabela-detalhes-precos-reserva tbody tr"
    ).length;

    removeu_linhas_alteracao = false;

    if (
      linhaContagemTabelaDetalhesAlteracao == 0 &&
      recebeCodigoAuxiliarDetalhesPrecosZerado == 0
    ) {
      recebeCorpoDetalhesPrecosAlteracao = gerarLCDetalhesAlteracao(
        recebeCodigoAuxiliarDetalhesPrecosZerado,
        recebeTabelaDetalhesAlteracao,
        listaTodosCodDetalhesAlteracao
      );
    } else {
      if (recebeCodigoAuxiliarDetalhesPrecosZerado === 0) {
        if (
          dadosDescricaoDetalhesPrecosAlteracao.length > 0 &&
          linhaContagemTabelaDetalhesAlteracao > 0
        ) {
          recebe_CorpoDetalhePrecosRepopuladoAlteracao =
            repopularLCDetalhesPrecosAlteracao(recebeTabelaDetalhesAlteracao);
          if (recebe_CorpoDetalhePrecosRepopuladoAlteracao != null) {
            $("#registros-detalhes-precos-reserva").append(
              recebe_CorpoDetalhePrecosRepopuladoAlteracao
            );
            recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
              recebeCodigoAuxiliarDetalhesPrecosZerado,
              recebeTabelaDetalhesAlteracao,
              listaTodosCodDetalhesAlteracao
            );

            if (recebe_CoporDetalhePrecosAlteracao != null) {
              $("#registros-detalhes-precos-reserva").append(
                recebe_CoporDetalhePrecosAlteracao
              );
            }
          }
        } else {
          if (
            dadosDescricaoDetalhesPrecosAlteracao.length > 0 &&
            linhaContagemTabelaDetalhesAlteracao > 0
          ) {
            recebe_CorpoDetalhePrecosRepopuladoAlteracao =
              repopularLCDetalhesPrecosAlteracao(recebeTabelaDetalhesAlteracao);

            if (recebe_CorpoDetalhePrecosRepopuladoAlteracao != null) {
              $("#registros-detalhes-precos-reserva").append(
                recebe_CorpoDetalhePrecosRepopuladoAlteracao
              );

              recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
                recebeCodigoAuxiliarDetalhesPrecosZerado,
                recebeTabelaDetalhesAlteracao,
                listaTodosCodDetalhesAlteracao
              );
            }
          } else {
            recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
              recebeCodigoAuxiliarDetalhesPrecosZerado,
              recebeTabelaDetalhesAlteracao,
              listaTodosCodDetalhesAlteracao
            );
          }
        }
      } else {
        if (listaTodosCodDetalhesAlteracao.length > 0) {
          if (
            dadosDescricaoDetalhesPrecosAlteracao.length > 0 &&
            linhaContagemTabelaDetalhesAlteracao > 0
          ) {
            if (!removeu_linhas_alteracao)
              removerLTDetalhesPrecosAlteracao();

            recebe_CorpoDetalhePrecosRepopuladoAlteracao =
              repopularLCDetalhesPrecosAlteracao(recebeTabelaDetalhesAlteracao);

            if (recebe_CorpoDetalhePrecosRepopuladoAlteracao != null) {
              $("#registros-detalhes-precos").append(
                recebe_CorpoDetalhePrecosRepopuladoAlteracao
              );
            }

            recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
              recebeCodigoAuxiliarDetalhesPrecosZerado,
              recebeTabelaDetalhesAlteracao,
              listaTodosCodDetalhesAlteracao
            );
          } else if (dadosDescricaoDetalhesPrecosAlteracao.length === 0
            && linhaContagemTabelaDetalhesAlteracao > 0) {
            if (!removeu_linhas_alteracao)
              removerLTDetalhesPrecosAlteracao();

            recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
              recebeCodigoAuxiliarDetalhesPrecosZerado,
              recebeTabelaDetalhesAlteracao,
              listaTodosCodDetalhesAlteracao
            );
          }
        } else {
          if (!removeu_linhas_alteracao)
            removerLTDetalhesPrecosAlteracao(listaTodosCodDetalhesAlteracao);

          recebe_CoporDetalhePrecosAlteracao = gerarLCDetalhesAlteracao(
            recebeCodigoAuxiliarDetalhesPrecosZerado,
            recebeTabelaDetalhesAlteracao,
            listaTodosCodDetalhesAlteracao
          );
        }
      }
    }
  }
);

function removerLTDetalhesPrecosAlteracao() {
  debugger;
  $("#registros-detalhes-precos-reserva").html("");

  let quantidade_registros_detalhes_precos = $(
    "#tabela-detalhes-precos-reserva tbody tr"
  ).length;

  if (quantidade_registros_detalhes_precos == 0)
    removeu_linhas_alteracao = true;


  //e verificado a quantidade de registros dentro do array lista_UltimoCD e atribuido a variavel quantidade_registros_detalhes
  // var quantidade_registros_detalhes_precos =
  //   registros_detalhes_precos_alteracao.length;
  //let remove_linhas_tabela_detalhes_precos = 1;
  //e efetuado um laço de repetição ate a quantidade de registros que contem no array lista_UltimoCD e efetuado a remoção das linhas que foram populadas na tabela de detalhes pelo seletor do jquery usando o id de cada linha
  // for (
  //   let indice = 0;
  //   indice < registros_detalhes_precos_alteracao.length;
  //   indice++
  // ) {
  //   // $(
  //   //   "#codigo_auxiliar_detalhes_" + listaTodosCodDetalhesAlteracao[remove_linhas_tabela_detalhes_precos]
  //   // ).remove();

  //   $("#codigo_auxiliar_detalhes_"+remove_linhas_tabela_detalhes_precos).remove();

  //   remove_linhas_tabela_detalhes_precos++;
  // }
  //e atribuido a quantidade de linhas que contem no corpo da tabela detalhes

  //caso a variavel quantidade_registros_detalhes esteja com o valor 0 que e preciso que esteja essa quantidade a variavel booleana passa a ser verdadeira
}

function gerarLCDetalhesAlteracao(
  recebeCodigoAuxiliarDetalhesZerado,
  recebeTabelaEdicao,
  recebeListaTodosCodigosAuxDetalhesPrecos
) {
  debugger;

  if (detalhe_excluido === true) {
    $.ajax({
      url: "../../API/DetalhesReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_detalhes_insumos_reserva: "busca_codigo_auxiliar_insumos_detalhes_reserva",
        valor_codigo_insumo_registro: recebe_codigo_insumos_alteracao,
      },
      success: function (retorno) {
        debugger;

        listaTodosCodDetalhesAlteracao.length = 0;

        recebeCodigoAuxiliarDetalhesPrecosZerado = retorno;

        listaTodosCodDetalhesAlteracao.push(retorno);

        console.log(listaTodosCodDetalhesAlteracao);

        if (recebeCodigoAuxiliarDetalhesZerado > 0) {
          if (recebeListaTodosCodigosAuxDetalhesPrecos.length > 0) {
            valorFinalAlteracao = 0;

            ultimoCodigoDetalheAlteracao =
              recebeListaTodosCodigosAuxDetalhesPrecos[
              recebeListaTodosCodigosAuxDetalhesPrecos.length - 1
              ];

            console.log(ultimoCodigoDetalheAlteracao);

            recebeListaTodosCodigosAuxDetalhesPrecos.splice(
              0,
              recebeListaTodosCodigosAuxDetalhesPrecos.length
            );

            recebeListaTodosCodigosAuxDetalhesPrecos.splice(
              0,
              0,
              ultimoCodigoDetalheAlteracao
            );

            $(recebeListaTodosCodigosAuxDetalhesPrecos).each(function (
              indice,
              valor
            ) {
              valorFinalAlteracao = valor + 1;

              recebeTabelaEdicao.innerHTML +=
                "<tr>" +
                "<td>" +
                "<input type='text' class='detalhes-precos detalhe-preco-alteraca-" +
                valorFinalAlteracao +
                "' name='campo-codigo-detalhe-preco-alteracao-reserva' id='campo-codigo-detalhe-preco-alteracao-reserva' value='" +
                valorFinalAlteracao +
                "' disabled/>" +
                "</td>" +
                "<td>" +
                "<input type='text' name='campo-descricao-detalhe-preco-alteracao-reserva' class='form-control' id='campo-descricao-detalhe-preco-alteracao-reserva'/>" +
                "</td>" +
                "<td><textarea class='form-control detalhes-preco detalhe-preco-" +
                valorFinalAlteracao +
                " memorial_descritivo_" +
                valorFinalAlteracao +
                "' name='campo-memorial-descritivo-detalhe-preco-alteracao-reserva' id='campo-memorial-descritivo-detalhe-preco-alteracao-reserva' rows='2'></textarea></td>" +
                "<td><input type='text' class='form-control preco-formatado detalhes-preco detalhe-preco-" +
                valorFinalAlteracao +
                "' name='campo-preco-unitario-detalhe-preco-alteracao-reserva' id='campo-preco-unitario-detalhe-preco-alteracao-" +
                valorFinalAlteracao +
                "reserva'/></td>" +
                "<td><input type='date' class='detalhes-preco detalhe-preco-" +
                valorFinalAlteracao +
                "' name='campo-data-detalhe-preco-alteracao-reserva' id='campo-data-detalhe-preco-alteracao-reserva' class='form-control'/></td>" +
                // "<td><i class='icon-trash' id='excluir-detalhe-preco' title='Excluir linha'></i></td>" +
                "</tr>";
            });

            //e efetuado a limpeza do array codigos_auxiliares
            recebeListaTodosCodigosAuxDetalhesPrecos.splice(
              0,
              recebeListaTodosCodigosAuxDetalhesPrecos.length
            );
            //e alimentado o array codigos_auxiliares com o valor da variavel valor_final que esta incrementado
            recebeListaTodosCodigosAuxDetalhesPrecos.splice(
              0,
              0,
              valorFinalAlteracao
            );

            //codigo_auxiliar_detalhes_precos_alteracao = valorFinalAlteracao;

            $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop(
              "disabled",
              true
            );
            $("#editar-detalhe-preco").prop("disabled", true);

            detalhe_excluido = false;
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-buscar-detalhes-precos").html("Não foi possivel gerar novos detalhes:" + error);
        $("#exibi-mensagem-falha-ao-buscar-detalhes-precos").show();
        $("#exibi-mensagem-falha-ao-buscar-detalhes-precos").fadeOut(4000);
      },
    });
  } else {
    if (recebeCodigoAuxiliarDetalhesZerado > 0) {
      if (recebeListaTodosCodigosAuxDetalhesPrecos.length > 0) {
        valorFinalAlteracao = 0;

        ultimoCodigoDetalheAlteracao =
          recebeListaTodosCodigosAuxDetalhesPrecos[
          recebeListaTodosCodigosAuxDetalhesPrecos.length - 1
          ];

        console.log(ultimoCodigoDetalheAlteracao);

        recebeListaTodosCodigosAuxDetalhesPrecos.splice(
          0,
          recebeListaTodosCodigosAuxDetalhesPrecos.length
        );

        recebeListaTodosCodigosAuxDetalhesPrecos.splice(
          0,
          0,
          ultimoCodigoDetalheAlteracao
        );


        $(recebeListaTodosCodigosAuxDetalhesPrecos).each(function (
          indice,
          valor
        ) {
          valorFinalAlteracao = valor + 1;

          recebeTabelaEdicao.innerHTML +=
            "<tr>" +
            "<td>" +
            "<input type='text' class='detalhes-precos detalhe-preco-alteraca-" +
            valorFinalAlteracao +
            "' name='campo-codigo-detalhe-preco-alteracao-reserva' id='campo-codigo-detalhe-preco-alteracao-reserva' value='" +
            valorFinalAlteracao +
            "' disabled/>" +
            "</td>" +
            "<td>" +
            "<input type='text' name='campo-descricao-detalhe-preco-alteracao-reserva' class='form-control' id='campo-descricao-detalhe-preco-alteracao-reserva'/>" +
            "</td>" +
            "<td><textarea class='form-control detalhes-preco detalhe-preco-" +
            valorFinalAlteracao +
            " memorial_descritivo_" +
            valorFinalAlteracao +
            "' name='campo-memorial-descritivo-detalhe-preco-alteracao-reserva' id='campo-memorial-descritivo-detalhe-preco-alteracao-reserva' rows='2'></textarea></td>" +
            "<td><input type='text' class='form-control preco-formatado' name='campo-preco-unitario-detalhe-preco-alteracao-reserva' id='campo-preco-unitario-detalhe-preco-alteracao-reserva'/></td>" +
            "<td><input type='date' class='detalhes-preco detalhe-preco-" +
            valorFinalAlteracao +
            "' name='campo-data-detalhe-preco-alteracao-reserva' id='campo-data-detalhe-preco-alteracao-reserva' class='form-control'/></td>" +
            // "<td><i class='icon-trash' id='excluir-detalhe-preco' title='Excluir linha'></i></td>" +
            "</tr>";

          //numeracao_linhas_alteracao_detalhes_precos_geracao_linhas_colunas++;
        });

        //e efetuado a limpeza do array codigos_auxiliares
        recebeListaTodosCodigosAuxDetalhesPrecos.splice(
          0,
          recebeListaTodosCodigosAuxDetalhesPrecos.length
        );
        //e alimentado o array codigos_auxiliares com o valor da variavel valor_final que esta incrementado
        recebeListaTodosCodigosAuxDetalhesPrecos.splice(
          0,
          0,
          valorFinalAlteracao
        );

        //codigo_auxiliar_detalhes_precos_alteracao = valorFinalAlteracao;

        $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop(
          "disabled",
          true
        );
        $("#editar-detalhe-preco-reserva").prop("disabled", true);
      }
    } else {
      let recebe_primeiro_indice = recebeListaTodosCodigosAuxDetalhesPrecos[0];

      // if(recebe_primeiro_indice === undefined)
      //   recebe_primeiro_indice = 1;
      // else
      //   recebe_primeiro_indice = recebe_primeiro_indice;

      valorFinalAlteracao = 0;

      valorFinalAlteracao = recebe_primeiro_indice + 1;

      //recebeListaTodosCodigosAuxDetalhes.push(valorFinalAlteracao);

      $("#registros-detalhes-precos-reserva").html("");

      $(recebeListaTodosCodigosAuxDetalhesPrecos).each(function (index, valor) {
        //console.log("Indice:" + index + " - Valor:" + valor);
        recebeTabelaEdicao.innerHTML +=
          "<tr>" +
          "<td>" +
          "<input type='text' name='campo-codigo-detalhe-reserva' id='campo-codigo-detalhe-reserva' style='width:100px' value='" +
          valorFinalAlteracao +
          "' disabled/>" +
          "</td>" +
          "<td>" +
          "<input type='text' name='campo-descricao-detalhe-alteracao-reserva' class='form-control' id='campo-descricao-detalhe-alteracao-reserva' style='width:600px' value=''/>" +
          "</td>" +
          "<td><textarea class='detalhes-preco detalhe-preco-" +
          valorFinalAlteracao +
          " memorial_descritivo_" +
          valorFinalAlteracao +
          "' name='campo-memorial-descritivo-alteracao-reserva' id='campo-memorial-descritivo-alteracao-reserva' style='width:750px' rows='2' class='form-control'></textarea></td>" +
          "<td><input type='text' class='detalhes-preco detalhe-preco-" +
          valorFinalAlteracao +
          "' name='campo-preco-unitario-alteracao-reserva' id='campo-preco-unitario-alteracao-reserva' class='form-control preco-formatado'/></td>" +
          "<td><input type='date' class='detalhes-preco detalhe-preco-" +
          valorFinalAlteracao +
          "' name='campo-data-preco' id='campo-data-preco-alteracao-reserva' class='form-control'/></td>" +
          // "<td>" +
          // "<input type='checkbox' name='campo-status-detalhe' id='status-detalhe'/>" +
          // "</td>" +
          // "<td>" +
          // "<i class='icon-trash' id='excluir-detalhe-preco' title='Excluir linha'></i>" +
          // "</td>" +
          "</tr>";
      });
      // var dados_detalhes_codigos_auxiliares = {"codigo-auxilixar":valor_final};
      // recebe_codigos_auxiliares_gerados.push(dados_detalhes_codigos_auxiliares);

      // codigo_auxiliar_detalhes_precos_alteracao =
      //   recebeCodigoAuxiliarDetalhesZerado + 1;

      $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop(
        "disabled",
        true
      );
      $("#editar-detalhe-preco").prop("disabled", true);

      // let primeiro_numero = 1;
      // recebeListaCodigosAuxDetalhesEdicao.push(primeiro_numero);
    }
  }
  return recebeTabelaEdicao;
}

function repopularLCDetalhesPrecosAlteracao(tabela_alteracao) {
  debugger;
  $("#registros-detalhes-precos-reserva").html("");

  $(dadosDescricaoDetalhesPrecosAlteracao).each(function (index, valor) {
    tabela_alteracao.innerHTML +=
      "<tr>" +
      "<td>" +
      "<input type='text' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-codigo-detalhe-preco-alteracao' id='campo-codigo-detalhe' value='" +
      valor["valor_codigo_auxiliar_detalhes_precos_alteracao"] +
      "' disabled/>" +
      "</td>" +
      "<td>" +
      "<input type='text' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-descricao-detalhe-preco-alteracao' class='form-control' id='campo-descricao-detalhe-alteracao' value='" +
      valor["valor_descricao_detalhes_precos_alteracao"] +
      "'/>" +
      "</td>" +
      "<td><textarea class='detalhes-preco detalhe-preco-" +
      index +
      " memorial_descritivo_" +
      index +
      "' name='campo-memorial-descritivo-detalhe-preco-alteracao' id='campo-memorial-descritivo-alteracao' rows='2' class='form-control'></textarea></td>" +
      "<td><input type='text' class='form-control preco-formatado detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-preco-unitario-detalhe-preco-alteracao' id='preco-unitario-alteracao-" + index + "' value='" +
      valor["valor_preco_unitario_detalhes_precos_alteracao"] +
      "'/></td>" +
      "<td><input type='date' class='detalhes-preco detalhe-preco-" +
      index +
      "' name='campo-data-detalhe-preco-alteracao' id='campo-data-preco-alteracao' class='form-control' value='" +
      valor["valor_data_preco_detalhes_precos_alteracao"] +
      "'/></td>" +
      // "<td><i class='fas fa-edit fa-lg' title='Alterar Detalhe'></td>" +
      // "<td>" +
      // "<i class='icon-trash detalhe-preco-" +
      // index +
      // "' id='excluir-detalhe' title='Excluir linha'></i>" +
      // "</td>" +
      "</tr>";

    //numeracao_linhas_alteracao_detalhes_precos_geracao_linhas_colunas++;


    $(".memorial_descritivo_" + index).html(
      valor["valor_memorial_descritivo_detalhes_precos_alteracao"]
    );
  });

  setTimeout(function () {
    $(".preco-formatado").trigger("focus");
  }, 100);

  return tabela_alteracao;
}

function removerLTDetalhesPrecosAlteracao() {
  debugger;
  $("#registros-detalhes-precos-reserva").html("");

  let quantidade_registros_detalhes_precos = $(
    "#tabela-detalhes-precos-reserva tbody tr"
  ).length;

  if (quantidade_registros_detalhes_precos == 0)
    removeu_linhas_alteracao = true;


  //e verificado a quantidade de registros dentro do array lista_UltimoCD e atribuido a variavel quantidade_registros_detalhes
  // var quantidade_registros_detalhes_precos =
  //   registros_detalhes_precos_alteracao.length;
  //let remove_linhas_tabela_detalhes_precos = 1;
  //e efetuado um laço de repetição ate a quantidade de registros que contem no array lista_UltimoCD e efetuado a remoção das linhas que foram populadas na tabela de detalhes pelo seletor do jquery usando o id de cada linha
  // for (
  //   let indice = 0;
  //   indice < registros_detalhes_precos_alteracao.length;
  //   indice++
  // ) {
  //   // $(
  //   //   "#codigo_auxiliar_detalhes_" + listaTodosCodDetalhesAlteracao[remove_linhas_tabela_detalhes_precos]
  //   // ).remove();

  //   $("#codigo_auxiliar_detalhes_"+remove_linhas_tabela_detalhes_precos).remove();

  //   remove_linhas_tabela_detalhes_precos++;
  // }
  //e atribuido a quantidade de linhas que contem no corpo da tabela detalhes

  //caso a variavel quantidade_registros_detalhes esteja com o valor 0 que e preciso que esteja essa quantidade a variavel booleana passa a ser verdadeira
}


let recebe_valor_codigo_auxiliar_detalhe_preco_alteracao = "";
let recebe_valor_descricao_detalhe_preco_alterecao = "";
let recebe_valor_memorial_detalhe_preco_alteracao = "";
let recebe_valor_preco_detalhe_preco_alteracao = "";
let recebe_valor_data_detalhe_preco_alteracao = "";

$(document).on(
  "blur",
  "#campo-descricao-detalhe-preco-alteracao-reserva",
  function (e) {
    e.preventDefault();
    debugger;
    recebe_valor_descricao_detalhe_preco_alterecao = $(this).val();
  }
);

$(document).on(
  "blur",
  "#campo-memorial-descritivo-detalhe-preco-alteracao-reserva",
  function (e) {
    e.preventDefault();
    debugger;
    recebe_valor_memorial_detalhe_preco_alteracao = $(this).val();
  }
);

$(document).on(
  "blur",
  "#campo-preco-unitario-detalhe-preco-alteracao-reserva",
  function (e) {
    e.preventDefault();
    debugger;
    recebe_valor_preco_detalhe_preco_alteracao = $(this).val();
  }
);

$(document).on("blur", "#campo-data-detalhe-preco-alteracao-reserva", function (e) {
  e.preventDefault();
  debugger;

  if (detalhe_excluido === true) {
    let recebiLinhas = $("#tabela-detalhes-precos-reserva tbody tr").length;

    let ultimaLinha = document.getElementById("tabela-detalhes-precos-reserva").rows[
      recebiLinhas
    ];
    recebe_valor_codigo_auxiliar_detalhe_preco_alteracao =
      ultimaLinha.cells[0].querySelector("input").value;

    recebe_valor_data_detalhe_preco_alteracao = $(this).val();

    dadosDescricaoDetalhesPrecosAlteracao.push({
      valor_codigo_auxiliar_detalhes_precos_alteracao:
        recebe_valor_codigo_auxiliar_detalhe_preco_alteracao,
      valor_descricao_detalhes_precos_alteracao:
        recebe_valor_descricao_detalhe_preco_alterecao,
      valor_memorial_descritivo_detalhes_precos_alteracao:
        recebe_valor_memorial_detalhe_preco_alteracao,
      valor_preco_unitario_detalhes_precos_alteracao:
        recebe_valor_preco_detalhe_preco_alteracao,
      valor_data_preco_detalhes_precos_alteracao:
        recebe_valor_data_detalhe_preco_alteracao,
    });

    $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop(
      "disabled",
      false
    );
    $("#editar-detalhe-preco").prop("disabled", false);
  } else {
    let recebiLinhas = $("#tabela-detalhes-precos-reserva tbody tr").length;
    let ultimaLinha = document.getElementById("tabela-detalhes-precos-reserva").rows[
      recebiLinhas
    ];
    recebe_valor_codigo_auxiliar_detalhe_preco_alteracao =
      ultimaLinha.cells[0].querySelector("input").value;

    recebe_valor_data_detalhe_preco_alteracao = $(this).val();

    dadosDescricaoDetalhesPrecosAlteracao.push({
      valor_codigo_auxiliar_detalhes_precos_alteracao:
        recebe_valor_codigo_auxiliar_detalhe_preco_alteracao,
      valor_descricao_detalhes_precos_alteracao:
        recebe_valor_descricao_detalhe_preco_alterecao,
      valor_memorial_descritivo_detalhes_precos_alteracao:
        recebe_valor_memorial_detalhe_preco_alteracao,
      valor_preco_unitario_detalhes_precos_alteracao:
        recebe_valor_preco_detalhe_preco_alteracao,
      valor_data_preco_detalhes_precos_alteracao:
        recebe_valor_data_detalhe_preco_alteracao,
    });

    $("#adicionar-linhas-colunas-tabela-detalhes-precos-edicao-reserva").prop(
      "disabled",
      true
    );
    //$("#editar-detalhe-preco").prop("disabled", false);

    inserirDetalhesPrecoNaAlteracao();
  }


  //dados_descricao_detalhe.push({recebe_valor_descricao,recebe_valor_memorial,recebe_valor_preco,recebe_valor_data});
  //console.log(dados_descricao_detalhe[0].recebe_valor_descricao.valor_descricao_detalhe);
  //console.log(dados_descricao_detalhe[0].valor_descricao_detalhe);
});


function inserirDetalhesPrecoNaAlteracao() {
  debugger;
  let valores_CodigosAuxDetalhesPrecosAlteracao = Array();
  let valores_CodigosAuxDetalhesPrecosOrdenadosAlteracao = Array();
  let valores_DescricoesPrecosDetalhesAlteracao = Array();
  let valores_MemoriaDescritivoDetalhesPrecosAlteracao = Array();
  let valores_PrecoUnitarioDetalhesPrecosAlteracao = Array();
  let valores_DataDetalhesPrecosAlteracao = Array();
  let valores_CodigoInsumosDetalhesPrecosAlteracao = Array();

  $("input[name='campo-codigo-detalhe-preco-alteracao-reserva']").each(function (
    indice,
    valor
  ) {
    valores_CodigosAuxDetalhesPrecosAlteracao.push(valor.value);
  });

  valores_CodigosAuxDetalhesPrecosOrdenadosAlteracao =
    valores_CodigosAuxDetalhesPrecosAlteracao.sort(function (a, b) {
      return a - b;
    });

  $("input[name='campo-descricao-detalhe-preco-alteracao-reserva']").each(function (
    indice,
    valor
  ) {
    valores_DescricoesPrecosDetalhesAlteracao.push(valor.value);
  });

  $("textarea[name='campo-memorial-descritivo-detalhe-preco-alteracao-reserva']").each(
    function (indice, valor) {
      valores_MemoriaDescritivoDetalhesPrecosAlteracao.push(valor.value);
    }
  );

  $("input[name='campo-preco-unitario-detalhe-preco-alteracao-reserva']").each(
    function (indice, valor) {
      debugger;
      var valorNumericoPrecosDetalhesAlteracoa = valor.value
        .replace("R$ ", "") // Remove o prefixo
        .replace(/\./g, "") // Remove todos os pontos (separadores de milhares)
        .replace(",", ".");
      valores_PrecoUnitarioDetalhesPrecosAlteracao.push(
        valorNumericoPrecosDetalhesAlteracoa
      );
    }
  );

  $("input[name='campo-data-detalhe-preco-alteracao-reserva']").each(function (
    indice,
    valor
  ) {
    valores_DataDetalhesPrecosAlteracao.push(valor.value);
  });

  for (let index = 0; index < valores_CodigosAuxDetalhesPrecosOrdenadosAlteracao.length; index++) {
    valores_CodigoInsumosDetalhesPrecosAlteracao.push(recebe_codigo_insumos_alteracao);
  }

  console.log(valores_CodigosAuxDetalhesPrecosAlteracao);

  if (valores_CodigosAuxDetalhesPrecosOrdenadosAlteracao.length > 0) {
    //e feito a solicitação ajax a DetalhesAPI e passado os parametros
    $.ajax({
      url: "../../API/DetalhesReservaAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valores_CodAuxDetalhesPrecosNovoAlteracao:
          valores_CodigosAuxDetalhesPrecosOrdenadosAlteracao,
        valores_DescricaoDetalhesPrecosNovoAlteracao:
          valores_DescricoesPrecosDetalhesAlteracao,
        valores_MemDescritivoDetalhesPrecosNovoAlteracao:
          valores_MemoriaDescritivoDetalhesPrecosAlteracao,
        valores_PrecoUnitarioDetalhesPrecosNovoAlteracao:
          valores_PrecoUnitarioDetalhesPrecosAlteracao,
        valores_DataDetalhesPrecosNovoAlteracao:
          valores_DataDetalhesPrecosAlteracao,
        valores_CodigoInsumosNovoAlteracao: valores_CodigoInsumosDetalhesPrecosAlteracao,
        processo_detalhes_insumos_reserva: "InserirNovosDetalhesPrecosAlteracaoReserva",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);
        // registros_tbprecos = retorno;

        if (retorno != null && retorno != "") {
          $("#corpo-mensagem-detalhe-preco-inserido-reserva").html(
            "Detalhe(s) de insumos inseridos com sucesso"
          );
          $("#exibi-mensagem-detalhe-preco-quando-inserido-reserva").show();
          $("#exibi-mensagem-detalhe-preco-quando-inserido-reserva").fadeOut(4000);
          $("#registros-detalhes-precos").html("");

          dadosDescricaoDetalhesPrecosAlteracao.length = 0;
          listaTodosCodDetalhesAlteracao.length = 0;

          buscar_detalhes_insumos(recebe_codigo_insumos_alteracao);

          // $.ajax({
          //   url: "../../API/DetalhesAPI.php",
          //   type: "get",
          //   dataType: "json",
          //   data: {
          //     processo_detalhes: "BuscarDetalhesAlteracao",
          //     valor_codigo_busca_detalhes_alteracao:
          //       recebe_codigo_insumos_alteracao,
          //   },
          //   success: function (retorno_detalhes_alteracao) {
          //     debugger;
          //     console.log(retorno_detalhes_alteracao);

          //     if (retorno_detalhes_alteracao.length > 0) {
          //       recebeTabelaDetalhesAlteracao = document.querySelector(
          //         "#registros-detalhes-precos"
          //       );
          //       $("#registros-detalhes-precos").html("");

          //       let numeracao_linhas_alteracao_detalhes_precos = 1;
          //       for (
          //         let indice = 0;
          //         indice < retorno_detalhes_alteracao.length;
          //         indice++
          //       ) {
          //         // recebeCodigoAuxiliarDetalhesAlteracao.push(
          //         //   retorno_detalhes_alteracao[indice].codigo_auxiliar
          //         // );

          //         recebeCodigoAuxiliarDetalhesPrecosZerado =
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar;
          //         listaTodosCodDetalhesAlteracao.push(
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar
          //         );

          //         // dadosDescricaoDetalhesPrecosAlteracao.push({
          //         //   valor_codigo_auxiliar_detalhes_precos_alteracao:
          //         //     retorno_detalhes_alteracao[indice].codigo_auxiliar,
          //         //   valor_descricao_detalhes_precos_alteracao:
          //         //     retorno_detalhes_alteracao[indice].descricao_detalhe,
          //         //   valor_memorial_descritivo_detalhes_precos_alteracao:
          //         //     retorno_detalhes_alteracao[indice].memorial_descritivo,
          //         //   valor_preco_unitario_detalhes_precos_alteracao:
          //         //     retorno_detalhes_alteracao[indice].preco_unitario,
          //         //   valor_data_preco_detalhes_precos_alteracao:
          //         //     retorno_detalhes_alteracao[indice].data_preco,
          //         // });

          //         recebeTabelaDetalhesAlteracao.innerHTML +=
          //           "<tr id='codigo_auxiliar_detalhes_" +
          //           numeracao_linhas_alteracao_detalhes_precos +
          //           "' data-id='" +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar +
          //           "'>" +
          //           "<td><input type='text' name='campo-codigo-detalhe-alterar-registro' id='campo-codigo-detalhe-alterar-registro'" +
          //           "class='campo-codigo-detalhe-alteracao-desabilita-campos-" +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar +
          //           "'" +
          //           "value='" + retorno_detalhes_alteracao[indice].codigo_auxiliar +
          //           "'/></td>" +
          //           "<td><input type='text' class='form-control' name='campo-descricao-detalhe-alterar-registro' id='campo-descricao-detalhe-alterar-registro' value='" +
          //           retorno_detalhes_alteracao[indice].descricao_detalhe +
          //           "'/></td>" +
          //           "<td><textarea class='detalhes-preco detalhe-preco-" +
          //           indice +
          //           " memorial_descritivo_" +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar +
          //           "' name='campo-memorial-descritivo-alterar-registro' id='campo-memorial-descritivo-alterar-registro' rows='2' class='form-control'></textarea></td>" +
          //           "<td><input type='text' class='detalhes-preco detalhe-preco-" +
          //           indice +
          //           "' name='campo-preco-unitario-alterar-registro' id='campo-preco-unitario-alterar-registro' class='form-control' value='" +
          //           retorno_detalhes_alteracao[indice].preco_unitario +
          //           "'/></td>" +
          //           "<td><input type='date' class='detalhes-preco detalhe-preco-" +
          //           indice +
          //           "' name='campo-data-preco-alterar-registro' id='campo-data-preco-alterar-registro' class='form-control' value='" +
          //           retorno_detalhes_alteracao[indice].data_preco +
          //           "'/></td>" +
          //           "<td><a href='#' data-id=" +
          //           retorno_detalhes_alteracao[indice].codigo_detalhes +
          //           " id='alterarDetalheEspecifico'><i class='fas fa-edit fa-lg' title='Alterar Detalhe'></a></td>" +
          //           "<td>" +
          //           "<a href='#' id='excluirdetalheespecifico' data-id=" +
          //           retorno_detalhes_alteracao[indice].codigo_detalhes +
          //           "," +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar +
          //           ">" +
          //           "<i class='icon-trash' id='excluir-detalhe-edicao' title='Excluir Detalhe'></i>" +
          //           "</a></td>";
          //         ("</tr>");

          //         numeracao_linhas_alteracao_detalhes_precos++;
          //         $(
          //           ".memorial_descritivo_" +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar
          //         ).html(
          //           retorno_detalhes_alteracao[indice].memorial_descritivo
          //         );

          //         $(
          //           ".campo-codigo-detalhe-alteracao-desabilita-campos-" +
          //           retorno_detalhes_alteracao[indice].codigo_auxiliar
          //         ).prop("disabled", true);
          //       }
          //       $("#registros-detalhes-precos").append(
          //         recebeTabelaDetalhesAlteracao
          //       );

          //       $(
          //         "#adicionar-linhas-colunas-tabela-detalhes-precos-edicao"
          //       ).attr("disabled", true);
          //       $("#editar-detalhe-preco").attr("disabled", true);

          //       console.log(listaTodosCodDetalhesAlteracao);

          //       console.log(dadosDescricaoDetalhesPrecosAlteracao);

          //       $("#total-registros-detalhes").html(
          //         "Quantidade registros detalhes:" +
          //         retorno_detalhes_alteracao.length
          //       );
          //     } else {
          //       recebeTabelaDetalhesAlteracao =
          //         "<tr><td colspan='3'>Nenhum registro localizado</td></tr>";
          //     }
          //   },
          //   error: function (xhr, status, error) {
          //     $("#corpo-mensagem-falha-ao-buscar-detalhes-precos").html(
          //       "Falha ao buscar detalhes:" + error
          //     );
          //     $("#exibi-mensagem-falha-ao-buscar-detalhes-precos").show();
          //     $("#exibi-mensagem-falha-ao-buscar-detalhes-precos").fadeOut(
          //       4000
          //     );
          //   },
          // });
        } else {
          $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html(
            "Falha ao buscar detalhes:" + retorno
          );
          $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
          $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(4000);
        }

        // if (retorno.length > 0 && retorno != null) {
        //   $("#mensagem-detalhe-inserido").html(
        //     "Detalhe(s) de insumos inseridos com sucesso"
        //   );
        //   $("#exibi-mensagem-detalhe-quando-inserido").show();
        //   $("#exibi-mensagem-detalhe-quando-inserido").fadeOut(4000);
        //   $("#registros-detalhes-precos").html("");

        //   //e limpado o array que ira armazenar as informações de detalhes ja preenchidas para armazenas novas informações de novos detalhes
        //   dados_descricao_detalhe.length = 0;
        //   //e setado false em removeu linhas pois ao clicar no botao e preciso remover os dados que foram exibidos em tela do banco de dados
        //   removeu_linhas = false;
        //   lista_TodosCodD.length = 0;
        //   setTimeout(function () {
        //     $.ajax({
        //       url: "http://localhost/Projeto-Controle-Engenharia/API/DetalhesAPI.php",
        //       type: "get",
        //       dataType: "json",
        //       data: {
        //         valor_FiltroD: "todos",
        //         valor_BuscaD: "todos",
        //         processo_detalhes: "BuscarD",
        //       },
        //       success: function (retorno) {
        //         debugger;
        //         console.log(retorno);
        //         //e criada a variavel tabela_detalhes que ira receber o elemento informado no seletor
        //         var tabela_detalhes = document.querySelector(
        //           "#registros-detalhes-precos"
        //         );
        //         //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
        //         if (retorno != null && retorno.length > 0) {
        //           //e declarada a variavel quantidade_registros_detalhes que ira receber a quantidade de registros de detalhes no banco de dados
        //           var quantidade_registros_detalhes = retorno.length;
        //           for (let indice = 0; indice < retorno.length; indice++) {
        //             //e verificado se o status e igual a 1 e caso seja o detalhe esta ativo senao sera inativo
        //             if (retorno[indice].status_detalhe == 1) ativo = "checked";
        //             else ativo = "";

        //             //e efetuada a montagem das linhas e colunas e incrementando na variavel tabela_detalhes para montagem do corpo de detalhes
        //             tabela_detalhes.innerHTML +=
        //               "<tr id='codigo_auxiliar_detalhes" +
        //               retorno[indice].codigo_auxiliar +
        //               "'>" +
        //               "<td><input type='text' name='campo-codigo-detalhe' id='" +
        //               retorno[indice].codigo_auxiliar +
        //               "' value='" +
        //               retorno[indice].codigo_auxiliar +
        //               "' disabled/></td>" +
        //               "<td><input type='text' name='campo-descricao-detalhe' class='form-control' id='descricao-detalhe' value='" +
        //               retorno[indice].descricao_detalhe +
        //               "'/></td>" +
        //               // "<td><input type='checkbox' name='campo-status-detalhe' id='status-detalhe' " + ativo + "/></td>" +
        //               "<td><textarea class='form-control detalhes-preco detalhe-preco-" +
        //               indice +
        //               " memorial_descritivo_" +
        //               indice +
        //               "' name='campo-memorial-descritivo' id='campo-memorial-descritivo' rows='2'></textarea></td>" +
        //               "<td><input type='text' class='detalhes-preco detalhe-preco-" +
        //               indice +
        //               "' name='campo-preco-unitario' id='preco-unitario' class='form-control' value='" +
        //               retorno[indice].preco_unitario +
        //               "'/></td>" +
        //               "<td><input type='date' class='detalhes-preco detalhe-preco-" +
        //               indice +
        //               "' name='campo-data-preco' id='campo-data-preco' class='form-control' value='" +
        //               retorno[indice].data_preco +
        //               "'/></td>" +
        //               "<td><i class='icon-trash' id='' title='Excluir linha'></i></td>" +
        //               "</td>" +
        //               "</tr>";
        //             $(".memorial_descritivo_" + indice).html(
        //               retorno[indice].memorial_descritivo
        //             );
        //             lista_TodosCodD.push(retorno[indice].codigo_auxiliar);

        //             $("#adicionar-linhas-colunas-tabela-precos-detalhes").prop(
        //               "disabled",
        //               true
        //             );
        //             $("#inserir-detalhes-precos").prop("disabled", true);
        //           }
        //           //com o seletor do jquery e atribuido ao elemento total-registros-detalhes o valor informado
        //           $("#total-registros-detalhes").html(
        //             "Quantidade registros detalhes:" +
        //               quantidade_registros_detalhes
        //           );
        //           //com o seletor do jquery e atribuido ao corpo da tabela as informações da variavel tabela_detalhes
        //           $("#registros-detalhes-precos").append(tabela_detalhes);

        //           //$("#registros-precos").html("");

        //           //efetuada a chamada do metodo popula_TBPrecos();
        //           //popula_TBPrecos(registros_tbprecos);
        //         } else {
        //           //caso nao tenha registros retornados e atribuido ao corpo da tabela a informação abaixo
        //           $("#registros-detalhes-precos").append(
        //             "<td colspan='2' class='text-center'>Nenhum registro localizado</td>"
        //           );
        //         }
        //       },
        //       error: function () {
        //         $("#corpo-mensagem-falha-ao-buscar-detalhe").html(
        //           "Falha ao buscar detalhes"
        //         );
        //         $("#exibi-mensagem-falha-ao-buscar-detalhe").show();
        //         $("#exibi-mensagem-falha-ao-buscar-detalhe").fadeOut(4000);
        //       },
        //     });
        //   }, 1000);
        // }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-ao-inserir-detalhes-precos-reserva").html(
          "Falha ao inserir os detalhe(s):" + error
        );
        $("#exibi-mensagem-falha-ao-inserir-detalhes-precos-reserva").show();
        $("#exibi-mensagem-falha-ao-inserir-detalhes-precos-reserva").fadeOut(4000);
      },
    });
  }
}


function buscar_detalhes_insumos(recebe_codigo_insumos_alteracao) {
  $.ajax({
    url: "../../API/DetalhesReservaAPI.php",
    type: "get",
    dataType: "json",
    data: {
      processo_detalhes_insumos_reserva: "buscar_detalhes_insumos_alteracao_reserva",
      valor_codigo_busca_detalhes_alteracao:
        recebe_codigo_insumos_alteracao,
    },
    success: function (retorno_detalhes_alteracao) {
      debugger;

      if (retorno_detalhes_alteracao.length > 0) {
        recebeTabelaDetalhesAlteracao = document.querySelector(
          "#registros-detalhes-precos-reserva"
        );
        $("#registros-detalhes-precos-reserva").html("");

        let numeracao_linhas_alteracao_detalhes_precos = 1;
        function formatarParaReal4Casas(valor) {
          return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL',
            minimumFractionDigits: 4,
            maximumFractionDigits: 4
          }).format(valor);
        }

        // Limpa a tabela antes de popular (se necessário)
        recebeTabelaDetalhesAlteracao.innerHTML = '';

        for (let indice = 0; indice < retorno_detalhes_alteracao.length; indice++) {
          const detalhe = retorno_detalhes_alteracao[indice];
          const precoRaw = parseFloat(detalhe.preco_unitario_reserva) || 0;
          const precoFormatado = formatarParaReal4Casas(precoRaw);

          recebeCodigoAuxiliarDetalhesPrecosZerado =
            retorno_detalhes_alteracao[indice].codigo_auxiliar;
          listaTodosCodDetalhesAlteracao.push(
            retorno_detalhes_alteracao[indice].codigo_auxiliar
          );

          // Monta o HTML da linha
          const linhaHTML = `
    <tr id="codigo_auxiliar_detalhes_${indice}">
      <td>
        <input type="text" id="campo-codigo-detalhe-alterar-registro-${indice}" value="${detalhe.codigo_auxiliar_reserva}" class="campo-codigo-detalhe-alteracao-desabilita-campos-${detalhe.codigo_auxiliar_reserva}" />
      </td>
      <td>
        <input type="text" class="form-control descricao_detalhe_alterar_registro_${detalhe.codigo_auxiliar_reserva}" id="campo-descricao-detalhe-alterar-registro-${indice}" value="${detalhe.descricao_detalhe_reserva}" />
      </td>
      <td>
        <textarea class="form-control detalhes-preco memorial_descritivo_${detalhe.codigo_auxiliar_reserva}" id="campo-memorial-descritivo-alterar-registro-${indice}" rows="2">${detalhe.memorial_descritivo_reserva}</textarea>
      </td>
      <td>
        <input type="text" class="form-control preco-formatado" id="campo-preco-unitario-alterar-registro-${indice}" value="${precoFormatado}" />
      </td>
      <td>
        <input type="date" class="form-control detalhes-preco" id="campo-data-preco-alterar-registro-${indice}" value="${detalhe.data_preco_reserva}" />
      </td>
      <td>
        <a href="#" class="alterar-detalhe-especifico-reserva" data-indice="${indice}" data-id="${detalhe.codigo_detalhes_reserva}"><i class="fas fa-edit fa-lg" title="Alterar Detalhe"></i></a>
      </td>
      <td>
        <a href="#" id="excluir-detalhe-especifico-reserva" data-id="${detalhe.codigo_detalhes_reserva},${detalhe.codigo_auxiliar_reserva}"><i class="icon-trash" title="Excluir Detalhe"></i></a>
      </td>
    </tr>
  `;

          // Adiciona ao final da tabela (sem substituir conteúdo anterior)
          recebeTabelaDetalhesAlteracao.insertAdjacentHTML('beforeend', linhaHTML);

          // Aplica máscara após o input estar no DOM
          const campoPreco = $(`#campo-preco-unitario-alterar-registro-${indice}`);
          campoPreco.maskMoney({
            prefix: 'R$ ',
            thousands: '.',
            decimal: ',',
            precision: 4,
            allowZero: true,
            allowNegative: false
          });
          campoPreco.trigger('mask.maskMoney');

          // Desativa campo de código
          $(`.campo-codigo-detalhe-alteracao-desabilita-campos-${detalhe.codigo_auxiliar}`).prop('disabled', true);
        }


        $("#registros-detalhes-precos-reserva").append(
          recebeTabelaDetalhesAlteracao
        );

        $("#total-registros-detalhes-reserva").html(
          "Quantidade registros detalhes:" +
          retorno_detalhes_alteracao.length
        );

        console.log(listaTodosCodDetalhesAlteracao);

        console.log(dadosDescricaoDetalhesPrecosAlteracao);
      } else {
        recebeTabelaDetalhesAlteracao =
          "<tr><td colspan='3'>Nenhum registro localizado</td></tr>";
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva").html("Falha ao buscar detalhes do insumo para alteração:" + error);
      $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").show();
      $("#exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva").fadeOut(4000);
    },
  });
}