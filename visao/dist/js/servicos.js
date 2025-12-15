//export var recebe_codigo_servicos_alteracao_composicao = "",recebe_codigo_servicos_formulario_alteracao_composicao = "";
$(document).ready(function (e) {
  debugger;
  let url_servicos = window.location.href;

  // let url_codigo_servicos_alteracao = "codigo_servico_alteracao=";

  // let indice_codigo_servicos_alterecao = url_servicos.indexOf(url_codigo_servicos_alteracao);

  // let recebe_codigo_servicos_alteracao = url_servicos.substring(indice_codigo_servicos_alterecao + 25);

  let recebe_parametro_codigo_servico_alteracao = new URLSearchParams(url_servicos.split("&")[1]);

  // Pegando o número no início da string
  let codigo_servicos_alteracao = recebe_parametro_codigo_servico_alteracao.get("codigo_servico_alteracao");

  //recebe_codigo_servicos_alteracao_composicao = codigo_servicos_alterecao;

  // Pegando o valor após o sinal de '='
  //let codigo_servicos_formulario_alteracao = recebe_codigo_servicos_alteracao.split('=')[1];

  //recebe_codigo_servicos_formulario_alteracao_composicao = codigo_servicos_formulario_alteracao;

  // console.log(codigo_servicos_alteracao);

  if (
    url_servicos ===
    "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos"
  ) {
    $("#exibi-mensagem-grupo-principal-servicos-inserido").hide();
    $("#exibi-mensagem-grupo-secundario-servicos-inserido").hide();
    $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").hide();
    $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").hide();
    $("#exibi-oculta-mensagens-grupo-servicos").hide();
    $("#exibi-mensagem-falha-busca-grupos-servicos").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").hide();
    $("#exibi-mensagem-campo-vazio-ums").hide();
    $("#exibi-mensagem-ums-inserido").hide();
    $("#exibi-mensagem-falha-inserir-ums").hide();
    $("#mensagem-campo-vazio-unidade-medida-servicos").hide();
    $("#mensagem-falha-ao-buscar-unidade-medida-servicos").hide();
    $("#exibi-mensagem-servico-quando-inserido").hide();
    $("#exibi-mensagem-servico-quando-alterado").hide();
    $("#exibi-mensagem-erro-inserir-servico").hide();
    $("#exibi-mensagem-erro-alterar-servico").hide();
    $("#mensagem-falha-busca-tabelas-servico").hide();
    $("#exibi-mensagem-erro-ao-buscar-servico").hide();
    $("#exibi-mensagem-erro-buscar-grupo-servicos-principais").hide();
    $("#exibi-mensagem-falha-busca-tabelas-servico").hide();
    $("#informacoes-composicoes").hide();
  } else if (
    url_servicos ===
    "https://idailneto.com.br/engenharia/visao/template/consulta_servicos"
  ) {
    $("#exibi-mensagem-falha-busca-grupos-servicos").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").hide();
    $("#registros-servicos").html(
      "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
    );
    $("#exibi-mensagem-erro-ao-buscar-servico").hide();
    $("#exibi-mensagem-falha-busca-tabelas-servico").hide();
    $("#servico-excluido").hide();
    $("#falha-excluir-servico").hide();
  } else if (url_servicos === "https://idailneto.com.br/engenharia/visao/template/cadastros_servicos&codigo_servico_alteracao=" + codigo_servicos_alteracao) {
    $("#exibi-mensagem-servico-quando-inserido").hide();
    $("#exibi-mensagem-servico-quando-alterado").hide();
    $("#exibi-mensagem-erro-inserir-servico").hide();
    $("#exibi-mensagem-erro-alterar-servico").hide();
    $("#exibi-mensagem-erro-ao-buscar-servico").hide();
    if (codigo_servicos_alteracao > 0) {
      $.ajax({
        url: "../../API/ServicosAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_servicos: "BuscarServicoDadosFormularioAlteracao",
          valor_codigo_busca_servicos_alteracao: codigo_servicos_alteracao,
        },
        success: function (retorno_servicos) {
          debugger;

          console.log(retorno_servicos);

          let icone = $("[class='icon-plus']");
          icone.removeClass("icon-plus").addClass("");

          //altera os atributos dos campos do formulario
          let elemento_botao_servico = $("[name='botao_cadastrar_servico']");
          $(elemento_botao_servico).attr("id", "botao-alterar-servico");
          $("#botao-alterar-servico").html("Editar");

          $("#numero-tabela-servicos").val(retorno_servicos.codigo_tabela_servicos);
          $("#nome-tabela-servicos").val(retorno_servicos.nome_tabela_servicos);
          $("#descricao-servicos").val(retorno_servicos.descricao_servicos);
          $("#complemento-servicos").val(retorno_servicos.complemento_servicos);
          $("#sinonimo-servicos").val(retorno_servicos.sinonimo_servicos);
          $("#numero-grupo-servicos").val(retorno_servicos.grupo_servicos);
          $("#nome-grupo-servicos").val(retorno_servicos.grupo_tipo_servicos);
          $("#sigla-unidade-medida-cadastrar-servicos").val(retorno_servicos.sigla_unidade_medida_servicos);
          $("#descricao-unidade-medida-cadastrar-servicos").val(retorno_servicos.descricao_unidade_medida_servicos);
          $("#descritivo-servicos").val(retorno_servicos.descritivo_servico);
          $("#memorial-executivo-servicos").val(retorno_servicos.memorial_executivo_servico);
          $("#codigo-auxiliar-servicos").val(retorno_servicos.codigo_servicos_formulario);
          $("#codigo-servico-alteracao").val(retorno_servicos.codigo_servicos);
          $("#codigo-auxiliar-servicos").attr("disabled", true);

          $("#exibicao-numero-tabela-servicos").val(retorno_servicos.codigo_tabela_servicos);
          $("#exibicao-nome-tabela-servicos").val(retorno_servicos.nome_tabela_servicos);
          $("#exibicao-codigo-servicos").val(retorno_servicos.codigo_servicos);
          $("#exibicao-descricao-servicos").val(retorno_servicos.descricao_servicos);
          $("#exibicao-sigla-um-servicos").val(retorno_servicos.sigla_unidade_medida_servicos);
          $("#exibicao-um-servicos").val(retorno_servicos.descricao_unidade_medida_servicos);
        },
        error: function (xhr, status, error) {
          $("#corpo-mensagem-erro-ao-alterar-ao-buscar-servico").html("Falha ao buscar serviço:" + error);
          $("#exibi-mensagem-erro-ao-buscar-servico").show();
          $("#exibi-mensagem-erro-ao-buscar-servico").fadeOut(4000);
        },
      });
    }
  }
});

//$("#exibe-modal-tabela-servicos").click(function (e) {});

$("#modal-cadastrar-grupos-servicos").click(function (e) {
  debugger;
  //a div da aba de grupos secundarios e ocultada
  $("#tab-grupo-secundario-servicos").hide();
  $.ajax({
    url: "../../API/GruposServicosAPI.php",
    type: "GET",
    dataType: "json",
    //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
    data: {
      processo_grupo_servicos: "buscar_todos_grupos_principais_servicos",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);

      if (retorno.length > 0) {
        console.log(retorno);

        let recebeListaGruposPrincipaisSecundarios = $(
          "#lista-grupos-principais-servicos"
        );

        //e limpo as informações do select list
        recebeListaGruposPrincipaisSecundarios.empty();

        options = "";

        options +=
          '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

        $.each(retorno, function (valor) {
          options +=
            '<option value="' +
            retorno[valor].codigo_grupo_principal_servicos +
            '">' +
            retorno[valor].nome_grupo_principal_servicos +
            "</option>";
          //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
        });

        recebeListaGruposPrincipaisSecundarios.append(options);
        //e exibida a aba de grupos secundarios
        $("#tab-grupo-secundario-servicos").show();
      } else {
        console.log(retorno);

        let recebeListaGruposPrincipaisSecundarios = $(
          "#lista-grupos-principais-servicos"
        );

        recebeListaGruposPrincipaisSecundarios.empty();

        var options = "";

        options +=
          '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

        recebeListaGruposPrincipaisSecundarios.append(options);

        //e exibida a aba de grupos secundarios
        $("#tab-grupo-secundario-servicos").show();
      }

      $("#modal-add-grupos-servicos").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-erro-buscar-grupos-servicos-principais").html("Falha ao buscar grupos principais:" + error);
      $("#exibi-mensagem-erro-buscar-grupo-servicos-principais").show();
      $("#exibi-mensagem-erro-buscar-grupo-servicos-principais").fadeOut(4000);
    },
  });
});

let codigo_gerado_tabulado_numero_grupo_principal_servico = 0;
let numeros_grupos_principal_servicos = [];

let recebeMarcacaoNumeroGrupoPrincipalServico = false;

$("#marcacao-grupo-principal-servicos").change(function (e) {
  e.preventDefault();

  debugger;

  if ($("#marcacao-grupo-principal-servicos:checked").length === 1) {
    recebeMarcacaoNumeroGrupoPrincipalServico = true;
    $.ajax({
      url: "../../API/GruposServicosAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_servicos: "busca_numero_grupos_servicos_principal",
      },
      success: function (retorno) {
        debugger;
        //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
        if (retorno.length === 0) {
          gerarNumeroTabuladoGruposPrincipaisServicos(
            codigo_gerado_tabulado_numero_grupo_principal_servico
          );
        } else {
          numeros_grupos_principal_servicos.length = 0;
          if (retorno.marcacao_grupo_principal_servicos === 1) {
            numeros_grupos_principal_servicos.push(
              retorno.numero_grupo_principal_servicos
            );
            gerarNumeroTabuladoGruposPrincipaisServicos(
              retorno.numero_grupo_principal_servicos
            );
          }
        }
      },
    });
  }
});

let valor_final_tabulacao_grupo_principal_servicos = "";
let ultimo_codigo_gerado_grupo_principal_servicos = "";

function gerarNumeroTabuladoGruposPrincipaisServicos(numero) {
  debugger;
  if (numero > 0) {
    if (numeros_grupos_principal_servicos.length > 0) {
      valor_final_tabulacao_grupo_principal_servicos = 0;

      ultimo_codigo_gerado_grupo_principal_servicos =
        numeros_grupos_principal_servicos[
        numeros_grupos_principal_servicos.length - 1
        ];

      valor_final_tabulacao_grupo_principal_servicos =
        ultimo_codigo_gerado_grupo_principal_servicos + 1;

      numeros_grupos_principal_servicos.splice(
        0,
        numeros_grupos_principal_servicos.length
      );

      numeros_grupos_principal_servicos.splice(
        0,
        0,
        valor_final_tabulacao_grupo_principal_servicos
      );

      codigo_gerado_tabulado_numero_grupo_principal_servico =
        valor_final_tabulacao_grupo_principal_servicos;

      $("#numero-do-grupo-principal-secundario-servicos").val(
        codigo_gerado_tabulado_numero_grupo_principal_servico
      );
    } else if (numeros_grupos_principal_servicos.length === 0) {
      valor_final_tabulacao_grupo_principal_servicos = 0;

      ultimo_codigo_gerado_gp =
        numeros_grupos_principal_servicos[
        numeros_grupos_principal_servicos.length - 1
        ];

      valor_final_tabulacao_grupo_principal_servicos =
        ultimo_codigo_gerado_gp + 1;

      numeros_grupos_principal_servicos.splice(
        0,
        numeros_grupos_principal_servicos.length
      );

      numeros_grupos_principal_servicos.splice(
        0,
        0,
        valor_final_tabulacao_grupo_principal_servicos
      );

      codigo_gerado_tabulado = valor_final_tabulacao_grupo_principal_servicos;

      $("#numero-do-grupo-principal-secundario-servicos").val(
        codigo_gerado_tabulado
      );
    }
  } else {
    valor_final_tabulacao_grupo_principal_servicos = 0;
    valor_final_tabulacao_grupo_principal_servicos = numero + 1;

    codigo_gerado_tabulado_numero_grupo_principal_servico =
      valor_final_tabulacao_grupo_principal_servicos;

    $("#numero-do-grupo-principal-secundario-servicos").val(
      codigo_gerado_tabulado_numero_grupo_principal_servico
    );

    numeros_grupos_principal_servicos.push(
      codigo_gerado_tabulado_numero_grupo_principal_servico
    );
  }
}

$("#inserir-grupo-de-servicos-principais").click(function (e) {
  debugger;
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  let recebeMarcacaoGrupoPrincipalServicos = $(
    "#marcacao-grupo-principal-servicos:checked"
  ).length;
  let recebeNumeroGrupoPrincipalServicos = $(
    "#numero-do-grupo-principal-secundario-servicos"
  ).val();
  let recebeDescicaoPrincipalServicos = $(
    "#descricao-do-grupo-principal-secundario-servicos"
  ).val();

  //let recebeNumeroGrupoPrincipalServicosConvertidoInteiro = parseInt(recebeNumeroGrupoPrincipalServicos);

  //e verificado se a variavel recebemarcacaogp e igual a 0 e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  //ou marcacao
  if (recebeMarcacaoGrupoPrincipalServicos == 0) {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor marcar a caixa grupo principal"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#marcacao-grupo-principal-servicos").focus();
    //e verificado se a variavel recebengrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (recebeNumeroGrupoPrincipalServicos == "") {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor preencher o campo número do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#numero-do-grupo-principal-secundario-servicos").focus();
    //e verificado se a variavel recebedescgrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (recebeDescicaoPrincipalServicos == "") {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor preencher o campo descrição do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#descricao-do-grupo-principal-secundario-servicos").focus();
    //caso todos os campos foram marcados e preenchidos ira entrar no else e sera executado os codigos abaixo
  } else {
    $.ajax({
      url: "../../API/GruposServicosAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos principais
      data: {
        valor_marcacao_grupo_principal_servicos:
          recebeMarcacaoGrupoPrincipalServicos,
        valor_numero_grupo_principal_servicos:
          recebeNumeroGrupoPrincipalServicos,
        valor_descricao_grupo_principal_servicos:
          recebeDescicaoPrincipalServicos,
        processo_grupo_servicos: "inserir_grupo_principais_servicos",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);

        if (
          resultado ==
          "Numero do grupo principal servicos e nome do grupo principal servicos ja cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-servicos-principais").html(resultado);
          $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").show();
          $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").fadeOut(
            4000
          );
        } else {
          //e verificado se a variavel resultado o comprimento dela e maior que 0 e caso seja sera atribuido a mensagem abaixo na div de mensagem de grupo principal inserido e após e exibida a div, e efetuado um efeito na div para oculta-la
          if (!resultado == "") {
            $("#corpo-mensagem-grupo-principal-servicos-inserido").html(
              "Grupo principal inserido com sucesso"
            );
            $("#exibi-mensagem-grupo-principal-servicos-inserido").show();
            $("#exibi-mensagem-grupo-principal-servicos-inserido").fadeOut(
              5000
            );

            setTimeout(function () {
              $.ajax({
                url: "../../API/GruposServicosAPI.php",
                type: "GET",
                dataType: "json",
                //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
                data: {
                  processo_grupo_servicos:
                    "buscar_todos_grupos_principais_servicos",
                },
                success: function (retorno) {
                  debugger;
                  console.log(retorno);
                  //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
                  if (retorno.length > 0) {
                    console.log(retorno);
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    let recebeListaGruposPrincipaisSecundarios = $(
                      "#lista-grupos-principais-servicos"
                    );

                    //e limpo as informações do select list
                    recebeListaGruposPrincipaisSecundarios.empty();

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
                        retorno[valor].codigo_grupo_principal_servicos +
                        '">' +
                        retorno[valor].nome_grupo_principal_servicos +
                        "</option>";
                      //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
                    });

                    recebeListaGruposPrincipaisSecundarios.append(options);
                    //e exibida a aba de grupos secundarios
                    $("#tab-grupo-secundario-servicos").show();
                  }
                  //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
                  else {
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    let recebeListaGruposPrincipaisSecundarios = $(
                      "#lista-grupos-principais-servicos"
                    );
                    //e limpo as informações do select list
                    recebeListaGruposPrincipaisSecundarios.empty();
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

                    recebeListaGruposPrincipaisSecundarios.append(options);

                    //e exibida a aba de grupos secundarios
                    $("#tab-grupo-secundario-servicos").hide();
                  }
                  $("#modal-add-grupos-servicos").modal("show");
                },
                error: function (xhr, status, error) {
                  $("#corpo-mensagem-erro-buscar-grupos-servicos-principais").html("Falha ao buscar grupos principais:" + error);
                  $("#exibi-mensagem-erro-buscar-grupo-servicos-principais").show();
                  $("#exibi-mensagem-erro-buscar-grupo-servicos-principais").fadeOut(4000);
                },
              });
            }, 500);
          } else {
            $("#corpo-mensagem-erro-inserir-servicos-principais").html(
              "Falha ao inserir grupo principal serviços"
            );
            $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").show();
            $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").fadeOut(
              4000
            );
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-grupos-servicos-principais").html(
          "Falha ao inserir grupo principal:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").show();
        $("#exibi-mensagem-erro-inserir-grupo-servicos-principais").fadeOut(
          4000
        );
      },
    });
  }
});

$("#inserir-grupo-de-servicos-secundarios").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoGrupoPrincipalServicos = $(
    "#lista-grupos-principais-servicos"
  ).val();

  let recebeNumeroGrupoSecundarioServicos = $(
    "#numero-do-grupo-secundario-servicos"
  ).val();

  let recebeDescricaoGrupoSecundarioServicos = $(
    "#descricao-do-grupo-secundario-servicos"
  ).val();

  if (recebeCodigoGrupoPrincipalServicos === "selecione") {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor selecionar um valor na lista de grupos principais"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#lista-grupos-principais-servicos").focus();
  } else if (recebeNumeroGrupoSecundarioServicos === "") {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor preencher o campo número do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#lista-grupos-principais-servicos").focus();
  } else if (recebeDescricaoGrupoSecundarioServicos === "") {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor preencher o campo descrição do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-servicos").show();
    $("#exibi-oculta-mensagens-grupo-servicos").fadeOut(3000);
    $("#lista-grupos-principais-servicos").focus();
  } else {
    $.ajax({
      url: "../../API/GruposServicosAPI.php",
      type: "POST",
      dataType: "json",
      //e informado tres variaveis recebendo os valores informados pelo usuario no formulario de cadastrar grupos secundarios
      data: {
        valor_codigo_grupo_principal_secundario_servicos:
          recebeCodigoGrupoPrincipalServicos,
        valor_numero_grupo_secundario_servicos:
          recebeNumeroGrupoSecundarioServicos,
        valor_descricao_grupo_secundario_servicos:
          recebeDescricaoGrupoSecundarioServicos,
        processo_grupo_servicos: "inserir_grupo_secundarios_servicos",
      },
      success: function (resultado) {
        debugger;

        if (
          resultado ===
          "Numero do grupo secundario e nome do grupo secundario ja cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-servicos-secundarios").html(
            resultado
          );
          $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").show();
          $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").fadeOut(
            4000
          );
        } else {
          if (resultado > 0) {
            $("#corpo-mensagem-grupo-secundario-servicos-inserido").html(
              "Grupo secundario inserido com sucesso"
            );
            $("#exibi-mensagem-grupo-secundario-servicos-inserido").show();
            $("#exibi-mensagem-grupo-secundario-servicos-inserido").fadeOut(
              4000
            );
          } else {
            $("#corpo-mensagem-erro-inserir-servicos-secundarios").html(
              "Falha ao inserir grupo secundario"
            );
            $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").show();
            $(
              "#exibi-mensagem-erro-inserir-grupo-servicos-secundarios"
            ).fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-servicos-secundarios").html(
          "Falha ao inserir grupo secundario:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").show();
        $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios").fadeOut(
          4000
        );
      },
    });
  }
});

var codigo_gerado_tabulado_numero_grupo_secundario_servicos = 0;
var numeros_grupo_secundario_servicos = [];
$("#lista-grupos-principais-servicos").change(function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoGrupoPrincipalServicos = $(
    "#lista-grupos-principais-servicos"
  ).val();

  if (recebeCodigoGrupoPrincipalServicos != "selecione") {
    $.ajax({
      url: "../../API/GruposServicosAPI.php",
      type: "get",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_servicos: "buscar_numero_grupo_secundarios_servicos",
        valor_codigo_grupo_principal_servicos:
          recebeCodigoGrupoPrincipalServicos,
      },
      success: function (retorno) {
        debugger;

        numeros_grupo_secundario_servicos.length = 0;

        // if (recebeMarcacaoNumeroGrupoPrincipalServico) {
        //   gerarNumeroTabuladoGrupoSecundarioServicos(0);
        // } else {
        //   numeros_grupo_secundario_servicos.push(retorno);
        //   gerarNumeroTabuladoGrupoSecundarioServicos(retorno);
        // }

        if (recebeMarcacaoNumeroGrupoPrincipalServico) {
          gerarNumeroTabuladoGrupoSecundarioServicos(
            0,
            recebeCodigoGrupoPrincipalServicos
          );
        } else if (
          recebeMarcacaoNumeroGrupoPrincipalServico === false &&
          retorno === ""
        ) {
          numeros_grupo_secundario_servicos.push(retorno);
          gerarNumeroTabuladoGrupoSecundarioServicos(
            retorno,
            recebeCodigoGrupoPrincipalServicos
          );
        } else if (
          recebeMarcacaoNumeroGrupoPrincipalServico === false &&
          retorno != ""
        ) {
          numeros_grupo_secundario_servicos.push(retorno);
          gerarNumeroTabuladoGrupoSecundarioServicos(retorno, 0);
        }
      },
    });
  }
});

let valor_final_tabulacao_numero_grupo_secundario_servicos = "";
let ultimo_codigo_gerado_numero_grupo_secundario_servicos = "";
let valor_final_tabulacao_gs;
let codigo_gerado_tabulado_gs;
let numeros_gs;
function gerarNumeroTabuladoGrupoSecundarioServicos(numero, valorCodigoGPS) {
  debugger;

  if (recebeMarcacaoNumeroGrupoPrincipalServico) {
    if (numero === 0) {
      let recebeUltimoCodigoGrupoPrincipal = valorCodigoGPS;

      valor_final_tabulacao_gs = 0;

      valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";

      codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

      $("#numero-do-grupo-secundario-servicos").val(codigo_gerado_tabulado_gs);

      //numeros_gs.push(codigo_gerado_tabulado_gs);

      console.log(numeros_gs);

      recebeMarcacaoNumeroGrupoPrincipalServico = false;

      // if (numeros_grupo_secundario_servicos.length > 0) {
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

      //   //   $("#numero-do-grupo-secundario-servicos").val(
      //   //     codigo_gerado_tabulado_gs
      //   //   );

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

      //   //   $("#numero-do-grupo-secundario-servicos").val(
      //   //     codigo_gerado_tabulado_gs
      //   //   );

      //   //   //numeros_gs.push(codigo_gerado_tabulado_gs);
      //   // }
      // }
    } else {
      //let recebeUltimoCodigoGrupoPrincipal = numeros_grupos_principal_servicos[numeros_grupos_principal_servicos.length - 1];
      // let recebeUltimoCodigoGrupoPrincipal = valorCodigoGPS;
      // valor_final_tabulacao_gs = 0;
      // valor_final_tabulacao_gs = recebeUltimoCodigoGrupoPrincipal + ".1";
      // codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;
      // $("#numero-do-grupo-secundario-servicos").val(codigo_gerado_tabulado_gs);
      // //numeros_gs.push(codigo_gerado_tabulado_gs);
      // console.log(numeros_gs);
      // recebeMarcacaoNumeroGrupoPrincipalServico = false;
    }
  } else {
    if (
      recebeMarcacaoNumeroGrupoPrincipalServico === false &&
      numero === "" &&
      valorCodigoGPS > 0
    ) {
      let recebeNGI = valor;

      valor_final_tabulacao_gs = recebeNGI + ".1";

      codigo_gerado_tabulado_gs = valor_final_tabulacao_gs;

      $("#numero-do-grupo-secundario-servicos").val(codigo_gerado_tabulado_gs);
    } else if (
      recebeMarcacaoNumeroGrupoPrincipalServico === false &&
      numero != "" &&
      valorCodigoGPS === 0
    ) {
      if (numero > 0) {
        if (numeros_grupo_secundario_servicos.length > 0) {
          // Garante que numero com ou sem ponto seja tratado corretamente
          let recebe_numeracaaposponto;

          // Se tiver ponto, faz split. Senão, trata apenas a parte inteira
          if (numero.toString().includes(".")) {
            recebe_numeracaaposponto = numero.toString().split(".");
          } else {
            recebe_numeracaaposponto = [numero.toString()];
          }

          // Verifica se há parte decimal (índice 1)
          if (recebe_numeracaaposponto.length > 1 && parseInt(recebe_numeracaaposponto[1]) === 99) {
            let recebeprimeiroindiceincrementado =
              parseInt(recebe_numeracaaposponto[0]) + 1;

            let convertidoInteiro = 0;
            let recebe_numerofinal = convertidoInteiro + 1;
            let convertidoString = recebe_numerofinal.toString();

            let valor_final =
              recebeprimeiroindiceincrementado.toString() +
              "." +
              convertidoString.toString();

            codigo_gerado_tabulado_numero_grupo_secundario_servicos = valor_final;

            $("#numero-do-grupo-secundario-servicos").val(
              codigo_gerado_tabulado_numero_grupo_secundario_servicos
            );
          } else {
            let convertidoInteiro = parseInt(recebe_numeracaaposponto[1] || 0); // se não existir, assume 0
            let recebe_numerofinal = convertidoInteiro + 1;
            let convertidoString = recebe_numerofinal.toString();

            let valor_final =
              recebe_numeracaaposponto[0].toString() +
              "." +
              convertidoString.toString();

            codigo_gerado_tabulado_numero_grupo_secundario_servicos = valor_final;

            $("#numero-do-grupo-secundario-servicos").val(
              codigo_gerado_tabulado_numero_grupo_secundario_servicos
            );
          }


        }
      } else {
        let recebeUltimoNumeroGrupoPrincipalServices =
          numeros_grupos_principal_servicos[
          numeros_grupos_principal_servicos.length - 1
          ];

        valor_final_tabulacao_numero_grupo_secundario_servicos = 0;

        valor_final_tabulacao_numero_grupo_secundario_servicos =
          recebeUltimoNumeroGrupoPrincipalServices + ".1";

        codigo_gerado_tabulado_numero_grupo_secundario_servicos =
          valor_final_tabulacao_numero_grupo_secundario_servicos;

        $("#numero-do-grupo-secundario-servicos").val(
          codigo_gerado_tabulado_numero_grupo_secundario_servicos
        );

        //numeros_gs.push(codigo_gerado_tabulado_gs);

        console.log(numeros_gs);

        recebeMarcacaoNumeroGrupoPrincipalServico = false;
      }
    }
  }
}

$(document).on("click", "#exibe-modal-grupos-servicos", function (e) {
  e.preventDefault();

  debugger;

  $.ajax({
    url: "../../API/GruposServicosAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroBuscaGPSS: "todos",
      valor_BuscaGPSS: "todos",
      processo_grupo_servicos: "buscar_grupo_principais_secundarios_servicos",
    },
    success: function (retorno) {
      debugger;
      if (retorno.length > 0) {
        $("#exibi-grupos-servicos").html("");

        let recebeTabelaGPSS = document.querySelector("#exibi-grupos-servicos");

        let coluna_grupo_principal_servicos = "";
        let coluna_grupo_secundario_servicos = "";

        for (let valores = 0; valores < retorno.length; valores++) {
          coluna_grupo_principal_servicos =
            "<tr><td><input type='checkbox' name='valor_grupo_servicos' id='valor-grupo-servicos' value='" +
            retorno[valores]["numero_grupo_principal_servicos"] +
            "-" +
            retorno[valores]["nome_grupo_principal_servicos"] +
            "'></td><td><b>" +
            retorno[valores]["numero_grupo_principal_servicos"] +
            "</b></td><td><b>" +
            retorno[valores]["nome_grupo_principal_servicos"] +
            "</b></td><td></td></tr>";

          coluna_grupo_secundario_servicos =
            "<tr><td><input type='checkbox' name='valor_grupo_servicos' id='valor-grupo-servicos' value='" +
            retorno[valores]["numero_grupo_secundario_servicos"] +
            "-" +
            retorno[valores]["nome_grupo_secundario_servicos"] +
            "'></td><td>" +
            retorno[valores]["numero_grupo_secundario_servicos"] +
            "</td><td>" +
            retorno[valores]["nome_grupo_secundario_servicos"] +
            "</td></tr>";

          //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
          recebeTabelaGPSS += coluna_grupo_principal_servicos;
          recebeTabelaGPSS += coluna_grupo_secundario_servicos;
        }
        $("#exibi-grupos-servicos").append(recebeTabelaGPSS);

      } else {
        $("#exibi-grupos-servicos").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
      }
      $("#modal-exibi-grupos-servicos").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-servicos").html("Falha ao buscar grupos:" + error);
      $("#exibi-mensagem-falha-busca-grupos-servicos").show();
      $("#exibi-mensagem-falha-busca-grupos-servicos").fadeOut(4000);
    },
  });
});

function selecionarCheckboxGruposServicos(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_grupo_servicos']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_grupo_servicos']", function () {
  selecionarCheckboxGruposServicos(this);
});

$("#limpar-filtro-grupos-servicos").click(function (e) {
  e.preventDefault();

  debugger;

  $("#valor-busca-grupos-servicos").val("");
  let recebe_elemento_select_pesquisa_grupos_servicos = document.querySelector(
    "#filtro-selecionado-grupos-servicos"
  );

  recebe_elemento_select_pesquisa_grupos_servicos.selectedIndex = 0;
});

$("#filtrar-grupos-servicos").click(function (e) {
  e.preventDefault();
  debugger;

  let recebeValorBuscaGPSS = $("#valor-busca-grupos-servicos").val();
  let recebeValorFiltroGPSS = $("#filtro-selecionado-grupos-servicos").val();

  if (recebeValorBuscaGPSS === "") {
    $("#corpo-mensagem-campo-vazio-busca-grupos-servicos").html(
      "Favor preencher o valor que deseja pesquisar"
    );
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").show();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").fadeOut(4000);
    $("#valor-busca-grupos-servicos").focus();
  } else if (recebeValorFiltroGPSS === "") {
    $("#corpo-mensagem-campo-vazio-busca-grupos-servicos").html(
      "Favor selecionar o filtro que deseja pesquisar"
    );
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").show();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos").fadeOut(4000);
    $("#filtro-selecionado-grupos-servicos").focus();
  } else {
    $.ajax({
      url: "../../API/GruposServicosAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroBuscaGPSS: recebeValorFiltroGPSS,
        valor_BuscaGPSS: recebeValorBuscaGPSS,
        processo_grupo_servicos: "buscar_grupo_principais_secundarios_servicos",
      },
      success: function (retorno) {
        debugger;
        if (retorno.length > 0) {
          $("#exibi-grupos-servicos").html("");

          let recebeTabelaGPSS = document.querySelector(
            "#exibi-grupos-servicos"
          );

          let coluna_grupo_principal_servicos = "";
          let coluna_grupo_secundario_servicos = "";

          for (let valores = 0; valores < retorno.length; valores++) {
            coluna_grupo_principal_servicos =
              "<tr><td><input type='checkbox' name='valor_grupo_servicos' id='valor-grupo-servicos' value='" +
              retorno[valores]["numero_grupo_principal_servicos"] +
              "-" +
              retorno[valores]["nome_grupo_principal_servicos"] +
              "'></td><td><b>" +
              retorno[valores]["numero_grupo_principal_servicos"] +
              "</b></td><td><b>" +
              retorno[valores]["nome_grupo_principal_servicos"] +
              "</b></td><td></td></tr>";

            coluna_grupo_secundario_servicos =
              "<tr><td><input type='checkbox' name='valor_grupo_servicos' id='valor-grupo-servicos' value='" +
              retorno[valores]["numero_grupo_secundario_servicos"] +
              "-" +
              retorno[valores]["nome_grupo_secundario_servicos"] +
              "'></td><td>" +
              retorno[valores]["numero_grupo_secundario_servicos"] +
              "</td><td>" +
              retorno[valores]["nome_grupo_secundario_servicos"] +
              "</td></tr>";

            //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
            recebeTabelaGPSS += coluna_grupo_principal_servicos;
            recebeTabelaGPSS += coluna_grupo_secundario_servicos;
          }

          $("#exibi-grupos-servicos").append(recebeTabelaGPSS);
          $("#modal-exibi-grupos-servicos").modal("show");
        } else {
          $("#exibi-grupos-servicos").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-busca-grupos-servicos").html("Falha ao buscar grupos:" + error);
        $("#exibi-mensagem-falha-busca-grupos-servicos").show();
        $("#exibi-mensagem-falha-busca-grupos-servicos").fadeOut(4000);
      },
    });
  }
});

$("#seleciona-grupo-servicos").click(function (e) {
  e.preventDefault();
  debugger;

  $('input[name="valor_grupo_servicos"]:checked').each(function () {
    debugger;
    let recebeValorSeparado = this.value.split("-");

    $(recebeValorSeparado).each(function (indice, valor) {
      debugger;
      let recebeNumeroGrupoServico = "";
      let recebeNomeGrupoServico = "";

      if (indice === 0) {
        recebeNumeroGrupoServico = valor;
        $("#numero-grupo-servicos").val(recebeNumeroGrupoServico);
      } else if (indice === 1) {
        recebeNomeGrupoServico = valor;
        $("#nome-grupo-servicos").val(recebeNomeGrupoServico);
      }
    });
    $("#modal-exibi-grupos-servicos").modal("toggle");
  });
});

// $("#seleciona-grupo-servicos-consulta").click(function (e) {
//   e.preventDefault();
//   debugger;

//   $('input[name="valor_grupo_servicos"]:checked').each(function () {
//     debugger;
//     let recebeValorSeparado = this.value.split("-");

//     $(recebeValorSeparado).each(function (indice, valor) {
//       debugger;
//       let recebeNumeroGrupoServico = "";
//       let recebeNomeGrupoServico = "";

//       if (indice === 0) {
//         recebeNumeroGrupoServico = valor;
//         $("#numero-grupo-s-consulta").val(recebeNumeroGrupoServico);
//       } else if (indice === 1) {
//         recebeNomeGrupoServico = valor;
//         $("#nome-grupo-s-consulta").val(recebeNomeGrupoServico);
//       }
//     });
//     $("#modal-exibi-grupos-servicos").modal("toggle");
//   });
// });

$("#modal-cadastrar-umedida-servicos").click(function (e) {
  $("#modal-add-unidade-medida-servicos").modal("show");
});

$("#inserir-unidade-medida-servicos").click(function (e) {
  e.preventDefault();

  let recebeSUMS = $("#sigla-unidade-medida-servicos").val();

  let recebeDUMS = $("#descricao-unidade-medida-servicos").val();

  if (recebeSUMS === "") {
    $("#corpo-mensagem-campo-vazio-ums").html(
      "Favor preencher o campo sigla da unidade de medida"
    );
    $("#mensagem-campo-vazio-ums").show();
    $("#mensagem-campo-vazio-ums").fadeOut(4000);
  } else if (recebeDUMS === "") {
    $("#corpo-mensagem-campo-vazio-ums").html(
      "Favor preencher o campo descrição da unidade de medida"
    );
    $("#mensagem-campo-vazio-ums").show();
    $("#mensagem-campo-vazio-ums").fadeOut(4000);
  } else {

    $.ajax({
      url: "../../API/UnidadeMedidaAPI.php",
      type: "POST",
      dataType: "json",
      data: {
        processo_unidade_medida: "InserirUM",
        valor_SiglaUM: recebeSUMS,
        valor_DescUM: recebeDUMS,
      },
      success: function (retorno) {
        debugger;
        // Verifica se o retorno indica sucesso
        if (
          retorno ===
          "Sigla da unidade de medida e descricao da unidade de medida ja cadastrados"
        ) {
          $("#corpo-mensagem-falha-inserir-ums").html("Sigla da unidade de medida e descrição da unidade de medida já cadastrados.");
          $("#exibi-mensagem-falha-inserir-ums").show();
          $("#exibi-mensagem-falha-inserir-ums").fadeOut(4000);
        } else {
          // Limpa os campos do formulário após o cadastro
          $("#sigla-unidade-medida-servicos").val("");
          $("#descricao-unidade-medida-servicos").val("");

          // Fecha a modal de cadastro
          //$("#modal-add-unidade-medida").modal("hide");

          // Oculta a mensagem de falha (se estiver visível) e exibe a mensagem de sucesso
          $("#corpo-mensagem-um-servicos-inserido").html("Unidade de medida cadastrada com sucesso!");
          $("#exibi-mensagem-ums-inserido").show();
          $("#exibi-mensagem-ums-inserido").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        // Exibe a mensagem de falha e oculta a mensagem de sucesso (se estiver visível)

        $("#corpo-mensagem-falha-inserir-ums").html("Erro ao cadastrar unidade de medida: " + error);
        $("#exibi-mensagem-falha-inserir-ums").show();
        $("#exibi-mensagem-falha-inserir-ums").fadeOut(4000);
      },
    });

    // $.ajax({
    //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
    //   type: "POST",
    //   dataType: "json",
    //   data: {
    //     processo_unidade_medida_servicos: "inserirUMS",
    //     valor_SUMS: recebeSUMS,
    //     valor_DUMS: recebeDUMS,
    //   },
    //   success: function (retorno) {
    //     debugger;
    //     if (
    //       retorno ===
    //       "Sigla da unidade de medida e descricao da unidade de medida servicos ja cadastrados"
    //     ) {
    //       $("#corpo-mensagem-falha-inserir-ums").html(
    //         "Sigla da unidade de medida e descrição da unidade de medida serviços já cadastrados."
    //       );
    //       $("#mensagem-falha-inserir-ums").show();
    //       $("#mensagem-falha-inserir-ums").fadeOut(4000);
    //     } else {
    //       $("#sigla-unidade-medida-servicos").val("");
    //       $("#descricao-unidade-medida-servicos").val("");

    //       // Fecha a modal de cadastro

    //       // Oculta a mensagem de falha (se estiver visível) e exibe a mensagem de sucesso
    //       $("#mensagem-falha-inserir-ums").hide();
    //       $("#corpo-mensagem-um-servicos-inserido").html(
    //         "Unidade de medida serviços cadastrada com sucesso!"
    //       );
    //       $("#mensagem-ums-inserido").show();
    //       $("#mensagem-ums-inserido").fadeOut(4000);

    //       $("#modal-add-unidade-medida-servicos").modal("hide");
    //     }
    //   },
    //   error: function (xhr, status, error) {
    //     $("#corpo-mensagem-falha-inserir-ums").html(
    //       "Falha ao cadastrar unidade de medida: " + error
    //     );
    //     $("#mensagem-falha-inserir-ums").show();
    //     $("#mensagem-falha-inserir-ums").fadeOut(4000);
    //   },
    // });
  }
});

$(document).on("click", "#exibe-modal-umedida-servicos", function (e) {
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
      $("#exibi-um-servicos").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-servicos");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos' id='valor-UM' value='" +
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
        $("#exibi-um-servicos").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-servicos").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
    },
  });


  // $("#exibe-modal-umedida").click(function (e) {

  // });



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

  //     $("#exibi-um-servicos").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um_servicos =
  //       document.querySelector("#exibi-um-servicos");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if (retorno.length > 0) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um_servicos.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_servicos' id='valor-um-servicos' value='" +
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
  //       $("#exibi-um-servicos").append(recebe_tabela_um_servicos);
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //     //com o seletor e informado para exibir a modal unidade medida
  //     $("#modal-unidade-medida-servicos").modal("show");
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });
});

function verificaCheckBoxUnidadeMedidaServico(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_servicos']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_servicos']", function () {
  verificaCheckBoxUnidadeMedidaServico(this);
});

$("#limpar-filtros-um-servicos").click(function (e) {
  e.preventDefault();

  debugger;

  $("#busca-um-servicos").val("");
  let recebe_elemento_select_pesquisa_unidade_medida_servico = document.querySelector(
    "#filtro-selecionado-um-servicos"
  );

  recebe_elemento_select_pesquisa_unidade_medida_servico.selectedIndex = 0;
});

$("#filtrar-um-servicos").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeFiltroBUMS = $("#filtro-selecionado-um-servicos").val();

  let recebeBuscaUMS = $("#busca-um-servicos").val();

  if (recebeFiltroBUMS === "todos") {
    recebeBuscaUMS = "todos";
  }

  $.ajax({
    url: "../../API/UnidadeMedidaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: recebeFiltroBUMS,
      valor_BuscaUnidadeM: recebeBuscaUMS,
      processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
    },
    success: function (retorno) {
      //debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-servicos").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-servicos");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos' id='valor-UM' value='" +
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
        $("#exibi-um-servicos").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-servicos").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
    },
  });

  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaAPI.php",
  //   type: "GET",
  //   dataType: "json",
  //   data: {
  //     valor_FiltroUnidadeM: recebeFiltroBUMS,
  //     valor_BuscaUnidadeM: recebeBuscaUMS,
  //     processo_unidade_medida: "BuscarUnidadeMedidaInsumo",
  //   },
  //   success: function (retorno) {
  //     //debugger;
  //     console.log(retorno);
  //     //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
  //     $("#exibi-um-servicos").html("");
  //     //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //     let recebe_tabela_um = document.querySelector("#exibi-um-servicos");

  //     //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //     if ((retorno != null) & (retorno.length > 0)) {
  //       //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //       for (let indice = 0; indice < retorno.length; indice++) {
  //         //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //         recebe_tabela_um.innerHTML +=
  //           "<tr>" +
  //           "<td><input type='checkbox' name='valor_um_servicos' id='valor-UM' value='" +
  //           retorno[indice].sigla_unidade_medida +
  //           "-" +
  //           retorno[indice].descricao_unidade_medida +
  //           "'><td>" +
  //           retorno[indice].sigla_unidade_medida +
  //           "</td><td>" +
  //           retorno[indice].descricao_unidade_medida +
  //           "</td></td>" +
  //           "</tr>";
  //       }
  //       //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
  //       $("#exibi-um-servicos").append(recebe_tabela_um);
  //     } else {
  //       //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //       $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //     }
  //     //com o seletor e informado para exibir a modal unidade medida
  //     $("#modal-unidade-medida-servicos").modal("show");
  //   },
  //   error: function (xhr, status, error) {
  //     $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade medida:" + error);
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //     $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //   },
  // });

  // if (recebeFiltroBUMS === "todos" && recebeBuscaUMS === "") {
  //   $.ajax({
  //     url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //     type: "GET",
  //     dataType: "json",
  //     data: {
  //       valor_FiltroUMS: "todos",
  //       valor_BuscaUMS: "todos",
  //       processo_unidade_medida_servicos: "BuscarUMS",
  //     },
  //     success: function (retorno) {
  //       debugger;
  //       console.log(retorno);

  //       $("#exibi-um-servicos").html("");
  //       //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //       let recebe_tabela_um_servicos =
  //         document.querySelector("#exibi-um-servicos");

  //       //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //       if (retorno.length > 0) {
  //         //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //         for (let indice = 0; indice < retorno.length; indice++) {
  //           //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //           recebe_tabela_um_servicos.innerHTML +=
  //             "<tr>" +
  //             "<td><input type='checkbox' name='valor_um_servicos' id='valor-um-servicos' value='" +
  //             retorno[indice].sigla_unidade_medida_servicos +
  //             "-" +
  //             retorno[indice].descricao_unidade_medida_servicos +
  //             "'><td>" +
  //             retorno[indice].sigla_unidade_medida_servicos +
  //             "</td><td>" +
  //             retorno[indice].descricao_unidade_medida_servicos +
  //             "</td></td>" +
  //             "</tr>";
  //         }
  //         //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
  //         $("#exibi-um-servicos").append(recebe_tabela_um_servicos);
  //       } else {
  //         //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //         $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //       }
  //       //com o seletor e informado para exibir a modal unidade medida
  //       $("#modal-unidade-medida-servicos").modal("show");
  //     },
  //     error: function (xhr, status, error) {
  //       $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html("Falha ao buscar unidade de medida:" + error);
  //       $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //       $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //     },
  //   });
  // } else {
  //   if (recebeFiltroBUMS === "") {
  //     $("#corpo-mensagem-campo-vazio-unidade-medida-servicos").html(
  //       "Favor selecionar o filtro que deseja"
  //     );
  //     $("#mensagem-campo-vazio-unidade-medida-servicos").show();
  //     $("#mensagem-campo-vazio-unidade-medida-servicos").fadeOut(4000);
  //   } else if (recebeBuscaUMS === "") {
  //     $("#corpo-mensagem-campo-vazio-unidade-medida-servicos").html(
  //       "Favor informar oque deseja pesquisar"
  //     );
  //     $("#mensagem-campo-vazio-unidade-medida-servicos").show();
  //     $("#mensagem-campo-vazio-unidade-medida-servicos").fadeOut(4000);
  //   } else {
  //     $.ajax({
  //       url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeMedidaServicosAPI.php",
  //       type: "GET",
  //       dataType: "json",
  //       data: {
  //         valor_FiltroUMS: recebeFiltroBUMS,
  //         valor_BuscaUMS: recebeBuscaUMS,
  //         processo_unidade_medida_servicos: "BuscarUMS",
  //       },
  //       success: function (retorno) {
  //         debugger;
  //         console.log(retorno);

  //         $("#exibi-um-servicos").html("");
  //         //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
  //         let recebe_tabela_um_servicos =
  //           document.querySelector("#exibi-um-servicos");

  //         //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //         if (retorno.length > 0) {
  //           //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
  //           for (let indice = 0; indice < retorno.length; indice++) {
  //             //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
  //             recebe_tabela_um_servicos.innerHTML +=
  //               "<tr>" +
  //               "<td><input type='checkbox' name='valor-um-servicos' id='valor-UM' value='" +
  //               retorno[indice].sigla_unidade_medida_servicos +
  //               "-" +
  //               retorno[indice].descricao_unidade_medida_servicos +
  //               "'><td>" +
  //               retorno[indice].sigla_unidade_medida_servicos +
  //               "</td><td>" +
  //               retorno[indice].descricao_unidade_medida_servicos +
  //               "</td></td>" +
  //               "</tr>";
  //           }
  //           //com o seletor e inserido no final do elemento a variavel contendo os valores buscados
  //           $("#exibi-um-servicos").append(recebe_tabela_um_servicos);
  //         } else {
  //           //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
  //           $("#exibi-um-servicos").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
  //         }
  //         //com o seletor e informado para exibir a modal unidade medida
  //         $("#modal-unidade-medida-servicos").modal("show");
  //       },
  //       error: function (xhr, status, error) {
  //         $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos").html(
  //           "Falha ao buscar unidade de medidas servicos:" + error
  //         );
  //         $("#mensagem-falha-ao-buscar-unidade-medida-servicos").show();
  //         $("#mensagem-falha-ao-buscar-unidade-medida-servicos").fadeOut(4000);
  //       },
  //     });
  //   }
  // }
});

let separador = "";
$("#seleciona-um-servicos").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_servicos"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-unidade-medida-cadastrar-servicos").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-unidade-medida-cadastrar-servicos").val(valor);
      }
    });

    $("#modal-unidade-medida-servicos").modal("toggle");
  });
});

export let recebe_codigo_servico_registrado = 0;

$(document).on("click", "#cadastrar-servicos", function (e) {
  e.preventDefault();

  // Captura todos os campos
  const campos = [
    document.getElementById("numero-tabela-servicos"),
    document.getElementById("nome-tabela-servicos"),
    document.getElementById("descricao-servicos"),
    document.getElementById("complemento-servicos"),
    document.getElementById("sinonimo-servicos"),
    document.getElementById("numero-grupo-servicos"),
    document.getElementById("nome-grupo-servicos"),
    document.getElementById("sigla-unidade-medida-cadastrar-servicos"),
    document.getElementById("descricao-unidade-medida-cadastrar-servicos"),
    document.getElementById("descritivo-servicos"),
    document.getElementById("memorial-executivo-servicos"),
    document.getElementById("codigo-auxiliar-servicos"),
  ];

  // Verificação de campos vazios
  let algumVazio = false;

  campos.forEach((campo) => {
    if (campo.value.trim() === "") {
      setErrorFor(campo);
      algumVazio = true;
    } else {
      setSuccessFor(campo);
    }
  });

  if (algumVazio) {
    exibirMensagemErro("Favor verificar o preenchimento dos campos");
    return;
  }

  // Variáveis que serão usadas no success
  const [
    recebeNumeroTS,
    recebeNomeTS,
    recebeDS,
    recebeCS,
    recebeSS,
    recebeNumeroGS,
    recebeNomeGS,
    recebeSUMS,
    recebeDUMS,
    recebeDescritivoS,
    recebeMemorialES,
    recebeCAS
  ] = campos;

  let recebeNumeroTSV = recebeNumeroTS.value;
  let recebeNomeTSV = recebeNomeTS.value;
  let recebeDSV = recebeDS.value;
  let recebeSUMSV = recebeSUMS.value;
  let recebeDUMSV = recebeDUMS.value;

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "post",
    dataType: "json",
    data: {
      valor_NumeroTS: recebeNumeroTSV,
      valor_NomeTS: recebeNomeTS.value,
      valor_DS: recebeDS.value,
      valor_CS: recebeCS.value,
      valor_SS: recebeSS.value,
      valor_NumeroGS: recebeNumeroGS.value,
      valor_NomeGS: recebeNomeGS.value,
      valor_SUMS: recebeSUMS.value,
      valor_DUMS: recebeDUMS.value,
      valor_DescritivoS: recebeDescritivoS.value,
      valor_MemorialES: recebeMemorialES.value,
      valor_CAS: recebeCAS.value,
      processo_servicos: "inserir_servicos",
    },
    success: function (retorno) {
      if (retorno == "Código auxiliar de serviços já cadastrado") {
        $("#corpo-mensagem-erro-ao-inserir-servico").html(retorno);
        $("#exibi-mensagem-erro-inserir-servico").show().fadeOut(4000);
        recebeCAS.focus();

        exibirMensagensDeObservacao(
          recebeNumeroTS,
          recebeNomeTS,
          recebeDS,
          recebeCS,
          recebeSS,
          recebeNumeroGS,
          recebeNomeGS,
          recebeSUMS,
          recebeDUMS,
          recebeDescritivoS,
          recebeMemorialES,
          recebeCAS
        );
      } else {
        if (retorno !== "") {
          recebe_codigo_servico_registrado = retorno;

          $("#corpo-mensagem-servicos-inserido").html("Serviço inserido com sucesso");
          $("#exibi-mensagem-servico-quando-inserido").show().fadeOut(4000);

          $("#informacoes-composicoes").show();

          limparACS();

          exibirMensagensRegistrado(
            recebeNumeroTS,
            recebeNomeTS,
            recebeDS,
            recebeCS,
            recebeSS,
            recebeNumeroGS,
            recebeNomeGS,
            recebeSUMS,
            recebeDUMS,
            recebeDescritivoS,
            recebeMemorialES,
            recebeCAS
          );

          setTimeout(function () {
            $("#exibicao-numero-tabela-servicos").val(recebeNumeroTSV);
            $("#exibicao-nome-tabela-servicos").val(recebeNomeTSV);
            $("#exibicao-codigo-servicos").val(recebe_codigo_servico_registrado);
            $("#exibicao-descricao-servicos").val(recebeDSV);
            $("#exibicao-sigla-um-servicos").val(recebeSUMSV);
            $("#exibicao-um-servicos").val(recebeDUMSV);
          }, 2000);
        } else {
          alert("Favor verificar os campos");
        }
      }
    },
    error: function (xhr, status, error) {
      $("#mensagem-erro-ao-inserir-insumo").html("Falha ao inserir insumo: " + error);
      $("#exibi-mensagem-erro-inserir-insumo").show().fadeOut(4000);
    }
  });
});


function exibirMensagensDeObservacao(
  numeroTabela,
  nomeTabela,
  descricaoServico,
  complementoServico,
  sinonimoServico,
  numeroGrupoServico,
  nomeGrupoServico,
  siglaUMServico,
  descricaoUMServico,
  descritivoServico,
  memorialEServico,
  codigoServico
) {
  setErrorFor(numeroTabela);
  setErrorFor(nomeTabela);
  setErrorFor(descricaoServico);
  setErrorFor(complementoServico);
  setErrorFor(sinonimoServico);
  setErrorFor(numeroGrupoServico);
  setErrorFor(nomeGrupoServico);
  setErrorFor(siglaUMServico);
  setErrorFor(descricaoUMServico);
  setErrorFor(descritivoServico);
  setErrorFor(memorialEServico);
  setErrorFor(codigoServico);
}

function exibirMensagensRegistrado(
  numeroTabela,
  nomeTabela,
  descricaoServico,
  complementoServico,
  sinonimoServico,
  numeroGrupoServico,
  nomeGrupoServico,
  siglaUMServico,
  descricaoUMServico,
  descritivoServico,
  memorialEServico,
  codigoServico
) {
  setSuccessFor(numeroTabela);
  setSuccessFor(nomeTabela);
  setSuccessFor(descricaoServico);
  setSuccessFor(complementoServico);
  setSuccessFor(sinonimoServico);
  setSuccessFor(numeroGrupoServico);
  setSuccessFor(nomeGrupoServico);
  setSuccessFor(siglaUMServico);
  setSuccessFor(descricaoUMServico);

  setSuccessForTextArea(descritivoServico);
  setSuccessForTextArea(memorialEServico);

  setSuccessFor(codigoServico);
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

function setSuccessForTextArea(textarea) {
  // const formGroup = textarea.closest(".form-group");
  // // adicionando classe success no html que destacas os campos para a cor verde casso sejam peenchidos.
  // formGroup.className = "form-group success";

  textarea.style.borderColor = "green";  // Borda verde para indicar sucesso
  //textarea.style.backgroundColor = "#e6ffe6";  // Fundo verde claro para sucesso
}

//metodo para limpar todos os campos, desabilitar todos os campos ao inserir insumos
function limparACS() {
  debugger;
  let botao_seleciona_tabela = document.getElementById(
    "exibe-modal-tabela-servicos"
  );
  botao_seleciona_tabela.removeAttribute("id");

  let ntabela_servicos = document.getElementById("numero-tabela-servicos");
  ntabela_servicos.setAttribute("disabled", true);

  let nometabela_servicos = document.getElementById("nome-tabela-servicos");
  nometabela_servicos.setAttribute("disabled", true);

  let complemento_servicos = document.getElementById("complemento-servicos");
  complemento_servicos.setAttribute("disabled", true);

  let sinonimo_servicos = document.getElementById("sinonimo-servicos");
  sinonimo_servicos.setAttribute("disabled", true);

  let botao_seleciona_grupos_servicos = document.getElementById(
    "exibe-modal-grupos-servicos"
  );
  botao_seleciona_grupos_servicos.removeAttribute("id");

  let botao_cadastra_grupos_servicos = document.getElementById(
    "modal-cadastrar-grupos-servicos"
  );
  //botao_cadastra_grupos_servicos.removeAttribute("id");
  botao_cadastra_grupos_servicos.parentNode.removeChild(
    botao_cadastra_grupos_servicos
  );

  let nugrupo_servicos = document.getElementById("numero-grupo-servicos");
  nugrupo_servicos.setAttribute("disabled", true);

  let nome_grupo_servicos = document.getElementById("nome-grupo-servicos");
  nome_grupo_servicos.setAttribute("disabled", true);

  let botao_seleciona_um_servicos = document.getElementById(
    "exibe-modal-umedida-servicos"
  );
  botao_seleciona_um_servicos.removeAttribute("id");

  let botao_cadastrar_um_servicos = document.getElementById(
    "modal-cadastrar-umedida-servicos"
  );
  botao_cadastrar_um_servicos.parentNode.removeChild(
    botao_cadastrar_um_servicos
  );

  let siglaUMS = document.getElementById(
    "sigla-unidade-medida-cadastrar-servicos"
  );
  siglaUMS.setAttribute("disabled", true);

  let descUMS = document.getElementById(
    "descricao-unidade-medida-cadastrar-servicos"
  );
  descUMS.setAttribute("disabled", true);

  let descritivoS = document.getElementById("descritivo-servicos");
  descritivoS.setAttribute("disabled", true);

  let memorialES = document.getElementById("memorial-executivo-servicos");
  memorialES.setAttribute("disabled", true);

  let codigoServicos = document.getElementById("codigo-auxiliar-servicos");
  codigoServicos.setAttribute("disabled", true);

  let botao_cadastrar_servicos =
    document.getElementById("cadastrar-servicos");
  botao_cadastrar_servicos.setAttribute("disabled", true);

  let botaoLimparCadServicos = document.getElementById("limpar-servicos");
  botaoLimparCadServicos.disabled = true;
}

function exibirMensagemErro(mensagem) {
  $("#corpo-mensagem-erro-ao-servico").html(mensagem);
  $("#exibi-mensagem-erro-inserir-servico").show();
  $("#exibi-mensagem-erro-inserir-servico").fadeOut(4000);
}

// Exibe mensagem de sucesso
function exibirMensagemSucesso(mensagem) {
  $("#mensagem-insumo-inserido").html(mensagem);
  $("#exibi-mensagem-insumo-quando-inserido").show().fadeOut(4000);
}


// $(document).on("click", "#cadastrar-servicos", function (e) {
//   e.preventDefault();

//   const inputs = {
//     numeroTS: $("#numero-tabela-servicos"),
//     nomeTS: $("#nome-tabela-servicos"),
//     descricao: $("#descricao-servicos"),
//     complemento: $("#complemento-servicos"),
//     sinonimo: $("#sinonimo-servicos"),
//     numeroGS: $("#numero-grupo-servicos"),
//     nomeGS: $("#nome-grupo-servicos"),
//     siglaUMS: $("#sigla-unidade-medida-cadastrar-servicos"),
//     descricaoUMS: $("#descricao-unidade-medida-cadastrar-servicos"),
//     descritivo: $("#descritivo-servicos"),
//     memorial: $("#memorial-executivo-servicos"),
//     codigoAux: $("#codigo-auxiliar-servicos")
//   };

//   let hasError = false;

//   for (const key in inputs) {
//     const input = inputs[key];
//     if (input.val().trim() === "") {
//       const fieldName = getFieldName(key);
//       const formGroup = input.closest(".form-group");
//       formGroup.addClass("error").removeClass("success");
//       formGroup.find("small").text(`${fieldName} não pode estar em branco`);
//       hasError = true;
//     } else {
//       const formGroup = input.closest(".form-group");
//       formGroup.removeClass("error").addClass("success");
//       formGroup.find("small").text("");
//     }
//   }

//   if (hasError) return;

//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/ServicosAPI.php",
//     type: "POST",
//     dataType: "json",
//     data: {
//       valor_NumeroTS: inputs.numeroTS.val(),
//       valor_NomeTS: inputs.nomeTS.val(),
//       valor_DS: inputs.descricao.val(),
//       valor_CS: inputs.complemento.val(),
//       valor_SS: inputs.sinonimo.val(),
//       valor_NumeroGS: inputs.numeroGS.val(),
//       valor_NomeGS: inputs.nomeGS.val(),
//       valor_SUMS: inputs.siglaUMS.val(),
//       valor_DUMS: inputs.descricaoUMS.val(),
//       valor_DescritivoS: inputs.descritivo.val(),
//       valor_MemorialES: inputs.memorial.val(),
//       valor_CAS: inputs.codigoAux.val(),
//       processo_servicos: "inserir_servicos"
//     },
//     success: function (retorno) {
//       if (retorno === "Código auxiliar de serviços já cadastrado") {
//         $("#corpo-mensagem-erro-ao-servicos-insumo").html(retorno);
//         $("#exibi-mensagem-erro-inserir-servico").show().fadeOut(4000);
//         inputs.codigoAux.focus();
//       } else {
//         $("#corpo-mensagem-servicos-inserido").html("Serviço inserido com sucesso");
//         $("#exibi-mensagem-servico-quando-inserido").show().fadeOut(4000);
//         recebe_codigo_servico_registrado = retorno;
//         setTimeout(function () {
//           $("#exibicao-numero-tabela-servicos").val(inputs.numeroTS.val());
//           $("#exibicao-nome-tabela-servicos").val(inputs.nomeTS.val());
//           $("#exibicao-codigo-servicos").val(retorno);
//           $("#exibicao-descricao-servicos").val(inputs.descricao.val());
//           $("#exibicao-sigla-um-servicos").val(inputs.siglaUMS.val());
//           $("#exibicao-um-servicos").val(inputs.descricaoUMS.val());

//           for (const key in inputs) {
//             inputs[key].val("");
//           }
//         }, 2000);
//       }
//     },
//     error: function (xhr, status, error) {
//       console.error("Erro ao inserir serviço:", error);
//       alert("Erro ao inserir serviço. Por favor, tente novamente.");
//     }
//   });

//   function getFieldName(fieldId) {
//     const fieldNames = {
//       numeroTS: "Número da Tabela de Serviços",
//       nomeTS: "Nome da Tabela de Serviços",
//       descricao: "Descrição",
//       complemento: "Complemento",
//       sinonimo: "Sinônimo",
//       numeroGS: "Número do Grupo de Serviços",
//       nomeGS: "Nome do Grupo de Serviços",
//       siglaUMS: "Sigla da Unidade de Medida",
//       descricaoUMS: "Descrição da Unidade de Medida",
//       descritivo: "Descritivo",
//       memorial: "Memorial Executivo",
//       codigoAux: "Código Auxiliar"
//     };

//     return fieldNames[fieldId] || fieldId;
//   }
// });


// $(document).on("click", "#cadastrar-servicos", function (e) {
//   e.preventDefault();
//   debugger;

//   let camposObrigatorios = [
//     "numero-tabela-servicos",
//     "nome-tabela-servicos",
//     "descricao-servicos",
//     "complemento-servicos",
//     "sinonimo-servicos",
//     "numero-grupo-servicos",
//     "nome-grupo-servicos",
//     "sigla-unidade-medida-cadastrar-servicos",
//     "descricao-unidade-medida-cadastrar-servicos",
//     "descritivo-servicos",
//     "memorial-executivo-servicos",
//     "codigo-auxiliar-servicos"
//   ];

//   let camposVazios = [];

//   // Verifica quais campos estão vazios
//   camposObrigatorios.forEach((id) => {
//     let valorCampo = $("#" + id).val().trim();
//     if (valorCampo === "") {
//       camposVazios.push(id);
//     }
//   });

//   // Se houver campos vazios, exibe erro e interrompe a execução
//   if (camposVazios.length > 0) {
//     exibirCorErro(camposVazios);
//     exibirMensagemErro("Preencha todos os campos obrigatórios!");
//     return;
//   }

//   $.ajax({
//     url: "http://localhost/Projeto-Controle-Engenharia/API/ServicosAPI.php",
//     type: "POST",
//     dataType: "json",
//     data: {
//       valor_NumeroTS: $("#numero-tabela-servicos").val(),
//       valor_NomeTS: $("#nome-tabela-servicos").val(),
//       valor_DS: $("#descricao-servicos").val(),
//       valor_CS: $("#complemento-servicos").val(),
//       valor_SS: $("#sinonimo-servicos").val(),
//       valor_NumeroGS: $("#numero-grupo-servicos").val(),
//       valor_NomeGS: $("#nome-grupo-servicos").val(),
//       valor_SUMS: $("#sigla-unidade-medida-cadastrar-servicos").val(),
//       valor_DUMS: $("#descricao-unidade-medida-cadastrar-servicos").val(),
//       valor_DescritivoS: $("#descritivo-servicos").val(),
//       valor_MemorialES: $("#memorial-executivo-servicos").val(),
//       valor_CAS: $("#codigo-auxiliar-servicos").val(),
//       processo_servicos: "inserir_servicos"
//     },
//     success: function (retorno) {
//       debugger;
//       if (retorno === "Código auxiliar de serviços já cadastrado") {
//         exibirMensagemErro(retorno, "codigo-auxiliar-servicos");
//       } else if (retorno) {
//         recebe_codigo_servico_registrado = retorno;
//         exibirMensagemSucesso("Serviço inserido com sucesso");

//         setTimeout(function () {
//           $("#exibicao-numero-tabela-servicos").val($("#numero-tabela-servicos").val());
//           $("#exibicao-nome-tabela-servicos").val($("#nome-tabela-servicos").val());
//           $("#exibicao-codigo-servicos").val(retorno);
//           $("#exibicao-descricao-servicos").val($("#descricao-servicos").val());
//           $("#exibicao-sigla-um-servicos").val($("#sigla-unidade-medida-cadastrar-servicos").val());
//           $("#exibicao-um-servicos").val($("#descricao-unidade-medida-cadastrar-servicos").val());

//           $("#informacoes-servico-detalhes").show();
//         }, 2000);
//       } else {
//         alert("Favor verificar os campos");
//       }
//     },
//     error: function (xhr, status, error) {
//       exibirMensagemErro("Falha ao inserir serviço: " + error);
//     }
//   });
// });

// // Função para adicionar borda vermelha em campos vazios
// function exibirCorErro(idsCampos) {
//   idsCampos.forEach((id) => {
//     $("#" + id).css("border", "2px solid red");
//   });
// }

// // Exibe mensagem de erro
// function exibirMensagemErro(mensagem) {
//   $("#corpo-mensagem-erro-ao-servicos-insumo").html(mensagem);
//   $("#exibi-mensagem-erro-inserir-servico").show().fadeOut(4000);
// }

// // Exibe mensagem de sucesso
// function exibirMensagemSucesso(mensagem) {
//   $("#corpo-mensagem-servicos-inserido").html(mensagem);
//   $("#exibi-mensagem-servico-quando-inserido").show().fadeOut(4000);
// }


$(document).on("click", "#botao-alterar-servico", function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoTabelaServicoAlterar = $("#numero-tabela-servicos").val();
  let recebeNomeTabelaServicoAlterar = $("#nome-tabela-servicos").val();
  let recebeDescricaoServicoAlterar = $("#descricao-servicos").val();
  let recebeComplementoServicoAlterar = $("#complemento-servicos").val();
  let recebeSinonimoServicoAlterar = $("#sinonimo-servicos").val();
  let recebeGrupoServicoAlterar = $("#numero-grupo-servicos").val();
  let recebeTipoGrupoServicoAlterar = $("#nome-grupo-servicos").val();
  let recebeSiglaUnidadeMedidaServicoAlterar = $("#sigla-unidade-medida-cadastrar-servicos").val();
  let recebeDescricaoUnidadeMedidaServicoAlterar = $("#descricao-unidade-medida-cadastrar-servicos").val();
  let recebeDescritivoServicoAlterar = $("#descritivo-servicos").val();
  let recebeMemorialExecutivoServicoAlterar = $("#memorial-executivo-servicos").val();
  let recebeCodigoServicoAlterar = $("#codigo-servico-alteracao").val();

  if (recebeCodigoTabelaServicoAlterar === "") {
    let recebeCampoCodigoTabelaServicoAlterar = document.getElementById("numero-tabela-servicos");
    exibirCorErrro(recebeCampoCodigoTabelaServicoAlterar);
  } else if (recebeNomeTabelaServicoAlterar === "") {
    let recebeCampoNomeTabelaServicoAlterar = document.getElementById("nome-tabela-servicos");
    exibirCorErrro(recebeCampoNomeTabelaServicoAlterar);
  } else if (recebeDescricaoServicoAlterar === "") {
    let recebeCampoDescricaoServicoAlterar = document.getElementById("descricao-servicos");
    exibirCorErrro(recebeCampoDescricaoServicoAlterar);
  } else if (recebeComplementoServicoAlterar === "") {
    let recebeCampoComplementoServicoAlterar = document.getElementById("complemento-servicos");
    exibirCorErrro(recebeCampoComplementoServicoAlterar);
  } else if (recebeSinonimoServicoAlterar === "") {
    let recebeCampoSinonimoServicoAlterar = document.getElementById("sinonimo-servicos");
    exibirCorErrro(recebeCampoSinonimoServicoAlterar);
  } else if (recebeGrupoServicoAlterar === "") {
    let recebeCampoNumeroGrupoServicoAlterar = document.getElementById("numero-grupo-servicos");
    exibirCorErrro(recebeCampoNumeroGrupoServicoAlterar);
  } else if (recebeTipoGrupoServicoAlterar === "") {
    let recebeCampoNomeGrupoServicoAlterar = document.getElementById("nome-grupo-servicos");
    exibirCorErrro(recebeCampoNomeGrupoServicoAlterar);
  } else if (recebeSiglaUnidadeMedidaServicoAlterar === "") {
    let recebeCampoSiglaUnidadeMedidaServicoAlterar = document.getElementById("sigla-unidade-medida-cadastrar-servicos");
    exibirCorErrro(recebeCampoSiglaUnidadeMedidaServicoAlterar);
  } else if (recebeDescricaoUnidadeMedidaServicoAlterar === "") {
    let recebeCampoDescricaoUnidadeMedidaServicoAlterar = document.getElementById("descricao-unidade-medida-cadastrar-servicos");
    exibirCorErrro(recebeCampoDescricaoUnidadeMedidaServicoAlterar);
  } else if (recebeDescritivoServicoAlterar === "") {
    let recebeCampoDescritivoServicoAlterar = document.getElementById("descritivo-servicos");
    exibirCorErrro(recebeCampoDescritivoServicoAlterar);
  } else if (recebeMemorialExecutivoServicoAlterar === "") {
    let recebeCampoMemorialExecutivoServicoAlterar = document.getElementById("memorial-executivo-servicos");
    exibirCorErrro(recebeCampoMemorialExecutivoServicoAlterar);
  } else {
    $.ajax({
      url: "../../API/ServicosAPI.php",
      type: "post",
      dataType: "json",
      data: {
        valorCodigoTabelaServicoAlterar: recebeCodigoTabelaServicoAlterar,
        valorNomeTabelaServicoAlterar: recebeNomeTabelaServicoAlterar,
        valorDescricaoServicoAlterar: recebeDescricaoServicoAlterar,
        valorComplementoServicoAlterar: recebeComplementoServicoAlterar,
        valorSinonimoServicoAlterar: recebeSinonimoServicoAlterar,
        valorSiglaUnidadeMedidaServicoAlterar: recebeSiglaUnidadeMedidaServicoAlterar,
        valorDescricaoUnidadeMedidaServicoAlterar: recebeDescricaoUnidadeMedidaServicoAlterar,
        valorGrupoServicoAlterar: recebeGrupoServicoAlterar,
        valorGrupoTipoServicoAlterar: recebeTipoGrupoServicoAlterar,
        valorDescritivoServicoAlterar: recebeDescritivoServicoAlterar,
        valorMemoralExecutivoServicoAlterar: recebeMemorialExecutivoServicoAlterar,
        valorCodigoServicoAlterar: recebeCodigoServicoAlterar,
        processo_servicos: "alterar_servico",
        metodo: "PUT",
      },
      success: function (retorno) {
        debugger;
        console.log(retorno);

        if (retorno) {
          $("#exibi-mensagem-servico-quando-alterado").html("Serviço alterado com sucesso");
          $("#exibi-mensagem-servico-quando-alterado").show();
          $("#exibi-mensagem-servico-quando-alterado").fadeOut(4000);

          let recebeCampoCodigoTabelaServicoAlterar = document.getElementById("numero-tabela-servicos");
          exibirCorSucesso(recebeCampoCodigoTabelaServicoAlterar);

          let recebeCampoNomeTabelaServicoAlterar = document.getElementById("nome-tabela-servicos");
          exibirCorSucesso(recebeCampoNomeTabelaServicoAlterar);

          let recebeCampoDescricaoServicoAlterar = document.getElementById("descricao-servicos");
          exibirCorSucesso(recebeCampoDescricaoServicoAlterar);

          let recebeCampoComplementoServicoAlterar = document.getElementById("complemento-servicos");
          exibirCorSucesso(recebeCampoComplementoServicoAlterar);

          let recebeCampoSinonimoServicoAlterar = document.getElementById("sinonimo-servicos");
          exibirCorSucesso(recebeCampoSinonimoServicoAlterar);

          let recebeCampoNumeroGrupoServicoAlterar = document.getElementById("numero-grupo-servicos");
          exibirCorSucesso(recebeCampoNumeroGrupoServicoAlterar);

          let recebeCampoNomeGrupoServicoAlterar = document.getElementById("nome-grupo-servicos");
          exibirCorSucesso(recebeCampoNomeGrupoServicoAlterar);

          let recebeCampoSiglaUnidadeMedidaServicoAlterar = document.getElementById("sigla-unidade-medida-cadastrar-servicos");
          exibirCorSucesso(recebeCampoSiglaUnidadeMedidaServicoAlterar);

          let recebeCampoDescricaoUnidadeMedidaServicoAlterar = document.getElementById("descricao-unidade-medida-cadastrar-servicos");
          exibirCorSucesso(recebeCampoDescricaoUnidadeMedidaServicoAlterar);

          let recebeCampoDescritivoServicoAlterar = document.getElementById("descritivo-servicos");
          exibirCorSucessoTextArea(recebeCampoDescritivoServicoAlterar);

          let recebeCampoMemorialExecutivoServicoAlterar = document.getElementById("memorial-executivo-servicos");
          exibirCorSucessoTextArea(recebeCampoMemorialExecutivoServicoAlterar);

          setTimeout(function () {
            debugger;
            $("#exibicao-numero-tabela-servicos").val(recebeCodigoTabelaServicoAlterar);
            $("#exibicao-nome-tabela-servicos").val(recebeNomeTabelaServicoAlterar);
            $("#exibicao-codigo-servicos").val(recebeCodigoServicoAlterar);
            $("#exibicao-descricao-servicos").val(recebeDescricaoServicoAlterar);
            $("#exibicao-sigla-um-servicos").val(recebeSiglaUnidadeMedidaServicoAlterar);
            $("#exibicao-um-servicos").val(recebeDescricaoUnidadeMedidaServicoAlterar);

            // $("#exibicao-numero-tabela-precos").val(numberTableValue);
            // $("#exibicao-nome-tabela-precos").val(nameTableValue);
            // $("#exibicao-codigo-formulario-precos").val(codigoInsumoValue);
            // $("#exibicao-nome-insumo-precos").val(descriptionInsumoValue);
            // $("#exibicao-sigla-um-precos").val(siglaUMValue);
            // $("#exibicao-um-precos").val(descriptionUMValue);
            // $("#informacoes-preco-detalhes").show();
          }, 2000);
        } else {
          $("#exibi-mensagem-erro-alterar-servico").html("Erro ao alterar serviço:" + retorno);
          $("#exibi-mensagem-erro-alterar-servico").show();
          $("#exibi-mensagem-erro-alterar-servico").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        $("#exibi-mensagem-erro-alterar-servico").html("Erro ao alterar serviço:" + error);
        $("#exibi-mensagem-erro-alterar-servico").show();
        $("#exibi-mensagem-erro-alterar-servico").fadeOut(4000);
      },
    });
  }

});

function exibirCorSucessoTextArea(textarea) {
  // const formGroup = textarea.closest(".form-group");
  // // adicionando classe success no html que destacas os campos para a cor verde casso sejam peenchidos.
  // formGroup.className = "form-group success";

  textarea.style.borderColor = "green";  // Borda verde para indicar sucesso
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

function verificaCheckBoxTabela(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_tabela_insumo']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

// $(document).on("click", "input[name='valor_tabela']", function () {
//   verificaCheckBoxTabela(this);
// });

$(document).on("click", "#exibe-modal-tabela-servicos", function (e) {
  e.preventDefault();
  debugger;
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
      $("#exibi-tabelas-servicos").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-servicos");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            // "<td><input type='checkbox' name='valor-Tabela' id='valor-Tabela' onclick='selecionarCheckbox(this)' value='" +
            "<td><input type='checkbox' name='valor_tabela_servicos' id='valor-tabela-servicos' value='" +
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
        $("#exibi-tabelas-servicos").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-servicos").append("<td colspan='2' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal tabelas
      //$("#modal-exibi-tabela").modal("show");

      $("#modal-exibi-tabela-servicos").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-servico").html("Falha ao buscar tabelas:" + error);
      $("#exibi-mensagem-falha-busca-tabelas-servico").show();
      $("#exibi-mensagem-falha-busca-tabelas-servico").fadeOut(4000);
    },
  });
});


function selecionarCheckboxTabelaServicos(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_tabela_servicos']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_tabela_servicos']", function () {
  selecionarCheckboxTabelaServicos(this);
});

$("#filtrar-tabelas-servicos").click(function (e) {
  e.preventDefault();

  debugger;

  let recebe_filtro_selecionado_tabela_servico = $("#filtro-selecionado-tabela").val();

  let recebe_valor_filtro_tabela_servico = $("#filtro-tabela").val();

  $.ajax({
    url: "../../API/TabelasAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos envia_filtrar_tabelas e envia_busca_tabelas , o parametro envia_filtrar_tabelas ira receber o filtro que desejam filtrar , o parametro envia_busca_tabelas ira receber oque a pessoa digitou para pesquisar,
    //o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      valor_FiltroTB: recebe_filtro_selecionado_tabela_servico,
      valor_BuscaTabela: recebe_valor_filtro_tabela_servico,
      processo_tabelas: "BuscarTB",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-tabelas-servicos").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-servicos");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_servicos' id='valor-tabela-servicos' value='" +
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
        $("#exibi-tabelas-servicos").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-servicos").append(
          "<td colspan='3' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-servico").html("Falha ao buscar tabelas:" + error);
      $("#mensagem-falha-busca-tabelas-servico").show();
      $("#mensagem-falha-busca-tabelas-servico").fadeOut(4000);
    },
  });
});

$("#limpar-filtros-tabelas-servicos").click(function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-tabela").val("");
  let recebe_elemento_select_pesquisa_tabela_servico = document.querySelector(
    "#filtro-selecionado-tabela"
  );

  recebe_elemento_select_pesquisa_tabela_servico.selectedIndex = 0;
});


$("#selecao-tabela-servicos").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_tabela_servicos"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#numero-tabela-servicos").val(valor);
      } else {
        let nome_tabela = "";
        $("#nome-tabela-servicos").val(valor);
      }
    });

    $("#modal-exibi-tabela-servicos").modal("toggle");
  });
});

// $("#exibe-modal-tabela-servicos").click(function (e) {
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
//       $("#exibi-tabelas-servicos").html("");
//       //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
//       let recebe_tabela = document.querySelector("#exibi-tabelas-servico");

//       //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
//       if ((retorno != null) & (retorno.length > 0)) {
//         //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
//         for (var indice = 0; indice < retorno.length; indice++) {
//           //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
//           recebe_tabela.innerHTML +=
//             "<tr>" +
//             "<td><input type='checkbox' name='valor-Tabela' id='valor-Tabela' onclick='selecionarCheckbox(this)' value='" +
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
//         $("#exibi-tabelas-servicos").append(recebe_tabela);
//       } else {
//         //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
//         $("#exibi-tabelas-servicos").append("Nenhum registro encontrado");
//       }
//       //com o seletor e informado para exibir a modal tabelas
//       $("#modal-exibi-tabela-servicos").modal("show");
//     },
//     error: function (xhr, status, error) {
//       console.log(status, error);
//     },
//   });
// });

$("#servicos-consulta").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeTabelaServico = $("#nome-tabela-servicos").val();
  let recebeDescricaoServico = $("#descricao-servicos").val();
  let recebeNomeGrupoServico = $("#nome-grupo-servicos").val();
  let recebeCodigoServico = $("#codigo-servicos").val();
  let recebeOrdenacaoServico = $("#campo-ordenacao-servicos").val();

  let valor_filtro_servico;
  let valor_ordenacao_servico;
  let valorBuscaFiltroServico;

  if (recebeTabelaServico != "") {
    valor_filtro_servico = "nome_tabela_servicos";
    valorBuscaFiltroServico = recebeTabelaServico;
  } else if (recebeDescricaoServico != "") {
    valor_filtro_servico = "descricao_servicos";
    valorBuscaFiltroServico = recebeDescricaoServico;
  } else if (recebeNomeGrupoServico != "") {
    valor_filtro_servico = "nome_grupo_servicos";
    valorBuscaFiltroServico = recebeNomeGrupoServico;
  } else if (recebeCodigoServico != "") {
    valor_filtro_servico = "codigo_servicos";
    valorBuscaFiltroServico = recebeCodigoServico;
  }

  if (recebeOrdenacaoServico != "")
    valor_ordenacao_servico = recebeOrdenacaoServico;

  console.log(valor_filtro_servico + " - " + valor_ordenacao_servico);

  $.ajax({
    url: "../../API/ServicosAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
    //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      valorFiltroServico: valor_filtro_servico,
      valorBuscaServico: valorBuscaFiltroServico,
      valorOrdenacaoServico: valor_ordenacao_servico,
      processo_servicos: "buscar_servico",
    },
    success: function (retorno) {
      debugger;

      let recebe_tabela_servicos = document.querySelector(
        "#registros-servicos"
      );

      $("#registros-servicos").html("");

      if (retorno.length > 0) {
        for (let servicos = 0; servicos < retorno.length; servicos++) {
          recebe_tabela_servicos.innerHTML +=
            "<tr>" +
            "<td>" + retorno[servicos].codigo_servicos + "</td>" +
            "<td>" + retorno[servicos].codigo_tabela_servicos + "</td>" +
            "<td>" + retorno[servicos].nome_tabela_servicos + "</td>" +
            "<td>" + retorno[servicos].descricao_servicos + "</td>" +
            "<td>" + retorno[servicos].grupo_servicos + "</td>" +
            "<td>" + retorno[servicos].grupo_tipo_servicos + "</td>" +
            "<td>" + retorno[servicos].sigla_unidade_medida_servicos + "</td>" +
            "<td>" + retorno[servicos].descricao_unidade_medida_servicos + "</td>" +
            // "<td><a href='../template/cadastros_servicos&codigo_servico_alteracao=" + retorno[servicos].codigo_servicos 
            //  + "&codigo_servico_formulario_alteracao=" + retorno[servicos].codigo_servicos_formulario + "'><i class='fas fa-edit fa-lg' title='Alterar Serviço'></i></a></td>" +
            "<td><a href='../template/cadastros_servicos&codigo_servico_alteracao=" + retorno[servicos].codigo_servicos + "'><i class='fas fa-edit fa-lg' title='Alterar Serviço'></i></a></td>" +
            // "<td><a href='#'><i class='fas fa-eye fa-lg' title='Visualizar'></i></a></td>" +
            "<td><a href='#'><i class='fas fa-trash fa-lg' title='Excluir Serviço' id='exclui-servico-busca' data-codigo-servico='" + retorno[servicos].codigo_servicos + "'></i></a></td>" +
            "</tr>";
        }

        $("#registros-servicos").append(recebe_tabela_servicos);
      } else {
        $("#registros-servicos").html("");
        $("#registros-servicos").html(
          "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-erro-ao-alterar-ao-buscar-servico").html("Falha ao buscar serviço:" + error);
      $("#exibi-mensagem-erro-ao-buscar-servico").show();
      $("#exibi-mensagem-erro-ao-buscar-servico").fadeOut(4000);
    },
  });
});

$(document).on("click", "#exclui-servico-busca", function (e) {
  e.preventDefault();

  debugger;

  $("#fill-danger-modal").modal("show");

  let recebe_codigo_servico_exclui = $(this).data("codigo-servico");

  $(document).on("click", "#exclusao-servico", function (e) {
    debugger;
    if (recebe_codigo_servico_exclui !== "") {
      $("#fill-danger-modal").modal("hide"); // Fecha o modal

      $.ajax({
        url: "../../API/ServicosAPI.php",
        type: "DELETE",
        dataType: "json",
        data: { codigoServicoExcluir: recebe_codigo_servico_exclui },
        success: function (retorno) {
          debugger;
          if (retorno === "servico possui outros servicos") {
            // Remove o elemento HTML que representa o registro excluído
            //$(`tr[data-codigo-insumo='${codigoInsumo}']`).remove();

            $("#mensagem-falha-excluir-servico").html("Serviço não excluído possui outros serviços");
            $("#falha-excluir-servico").show();
            $("#falha-excluir-servico").fadeOut(4000);
          } else if (retorno) {
            $("#mensagem-servico-excluido").html("Serviço excluído com sucesso");
            $("#servico-excluido").show();
            $("#servico-excluido").fadeOut(4000);
          } else {
            $("#mensagem-falha-excluir-servico").html("Falha ao excluir serviço:" + retorno);
            $("#falha-excluir-servico").show();
            $("#falha-excluir-servico").fadeOut(4000);
          }
        },
        error: function (error) {
          $("#mensagem-falha-excluir-servico").html("Falha ao excluir serviço:" + error);
          $("#falha-excluir-servico").show();
          $("#falha-excluir-servico").fadeOut(4000);
        },
      });
    }
  });
});