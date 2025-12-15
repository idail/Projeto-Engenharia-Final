$(document).ready(function (e) {
  debugger;
  let url_atual_servicos_reserva;
  url_atual_servicos_reserva = window.location.href;

  let recebe_codigo_servicos_alteracao;
  // let texto_codigo_insumos_alteracao = "codigo_insumo_alteracao=";

  // let indice_busca_codigo_servicos_alteracao = url_atual_servicos_reserva.indexOf(
  //   texto_codigo_insumos_alteracao
  // );

  // recebe_codigo_servicos_alteracao = url_atual_servicos_reserva.substring(
  //   indice_busca_codigo_servicos_alteracao + 24
  // );

  let recebe_parametro_codigo_servico_reserva_alteracao = new URLSearchParams(url_atual_servicos_reserva.split("&")[1]);

  recebe_codigo_servicos_alteracao = recebe_parametro_codigo_servico_reserva_alteracao.get("codigo_servico_alteracao");

  if (url_atual_servicos_reserva === "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento") {
    $("#mensagem-falha-busca-tabelas-servico-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").hide();
    $("#exibi-mensagem-grupo-principal-servicos-inserido-reserva").hide();
    $("#exibi-mensagem-grupo-secundario-servicos-inserido-reserva").hide();
    $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").hide();
    $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").hide();
    $("#exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva").hide();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").hide();
    $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").hide();
    $("#mensagem-campo-vazio-unidade-medida-servicos-reserva").hide();
    $("#exibi-mensagem-ums-inserido-reserva").hide();
    $("#exibi-mensagem-falha-inserir-ums-reserva").hide();
    $("#exibi-mensagem-campo-vazio-ums-reserva").hide();
    $("#informacoes-composicoes-reserva").hide();
  } else if (url_atual_servicos_reserva === "https://idailneto.com.br/engenharia/visao/template/consulta_servicos_orcamento") {
    $("#mensagem-falha-busca-tabelas-servico-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").hide();
  } else if (url_atual_servicos_reserva === "https://idailneto.com.br/engenharia/visao/template/servicos_orcamento&codigo_servico_alteracao=" + recebe_codigo_servicos_alteracao) {
    $("#mensagem-falha-busca-tabelas-servico-reserva").hide();
    $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").hide();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").hide();
    $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").hide();
    $("#mensagem-campo-vazio-unidade-medida-servicos-reserva").hide();
    if (recebe_codigo_servicos_alteracao > 0) {
      $.ajax({
        url: "../../API/ServicosReservaAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_servico_reserva: "busca_dados_servico_formulario_alteracao",
          valor_codigo_busca_servicos_alteracao: recebe_codigo_servicos_alteracao,
        },
        success: function (retorno_servicos) {
          debugger;

          console.log(retorno_servicos);

          let icone = $("[class='icon-plus']");
          icone.removeClass("icon-plus").addClass("");

          //altera os atributos dos campos do formulario
          let elemento_botao_servico = $("[name='botao_cadastrar_servico']");
          $(elemento_botao_servico).attr("id", "botao-alterar-servico-reserva");
          $("#botao-alterar-servico-reserva").html("Editar");

          $("#numero-tabela-servicos-reserva").val(retorno_servicos.codigo_tabela_servicos_reserva);
          $("#nome-tabela-servicos-reserva").val(retorno_servicos.nome_tabela_servicos_reserva);
          $("#descricao-servicos-reserva").val(retorno_servicos.descricao_servicos_reserva);
          $("#complemento-servicos-reserva").val(retorno_servicos.complemento_servicos_reserva);
          $("#sinonimo-servicos-reserva").val(retorno_servicos.sinonimo_servicos_reserva);
          $("#numero-grupo-servicos-reserva").val(retorno_servicos.grupo_servicos_reserva);
          $("#nome-grupo-servicos-reserva").val(retorno_servicos.grupo_tipo_servicos_reserva);
          $("#sigla-unidade-medida-cadastrar-servicos-reserva").val(retorno_servicos.sigla_unidade_medida_servicos_reserva);
          $("#descricao-unidade-medida-cadastrar-servicos-reserva").val(retorno_servicos.descricao_unidade_medida_servicos_reserva);
          $("#descritivo-servicos-reserva").val(retorno_servicos.descritivo_servicos_reserva);
          $("#memorial-executivo-servicos-reserva").val(retorno_servicos.memorial_executivo_servicos_reserva);
          $("#codigo-auxiliar-servicos-reserva").val(retorno_servicos.codigo_servicos_reserva_formulario);
          $("#codigo-servico-alteracao-reserva").val(retorno_servicos.codigo_servicos_reserva);
          $("#codigo-auxiliar-servicos-reserva").attr("disabled", true);

          $("#exibicao-numero-tabela-servicos-reserva").val(retorno_servicos.codigo_tabela_servicos_reserva);
          $("#exibicao-nome-tabela-servicos-reserva").val(retorno_servicos.nome_tabela_servicos_reserva);
          $("#exibicao-codigo-servicos-reserva").val(retorno_servicos.codigo_servicos_reserva);
          $("#exibicao-descricao-servicos-reserva").val(retorno_servicos.descricao_servicos_reserva);
          $("#exibicao-sigla-um-servicos-reserva").val(retorno_servicos.sigla_unidade_medida_servicos_reserva);
          $("#exibicao-um-servicos-reserva").val(retorno_servicos.descricao_unidade_medida_servicos_reserva);
        },
        error: function (xhr, status, error) {
          $("#corpo-mensagem-erro-ao-alterar-ao-buscar-servico-reserva").html("Falha ao buscar serviço:" + error);
          $("#exibi-mensagem-erro-ao-buscar-servico-reserva").show();
          $("#exibi-mensagem-erro-ao-buscar-servico-reserva").fadeOut(4000);
        },
      });
    }
  }
});


$("#filtro-selecionado-tabela-servico-reserva").change(function (e) {
  debugger;

  let recebe_filtro_selecionado_busca_tabelas_insumos = $(this).val();

  if (recebe_filtro_selecionado_busca_tabelas_insumos === "Todos") {
    $("#filtro-tabela-servico-reserva").prop("disabled", true);
    $("#filtro-tabela-servico-reserva").val("");
  } else if (recebe_filtro_selecionado_busca_tabelas_insumos === "Numero") {
    $("#filtro-tabela-servico-reserva").prop("disabled", false);
    $("#filtro-tabela-servico-reserva").val("");
  } else {
    $("#filtro-tabela-servico-reserva").prop("disabled", false);
    $("#filtro-tabela-servico-reserva").val("");
  }
});

$(document).on("click", "#exibe-modal-tabela-servicos-reserva", function (e) {
  e.preventDefault();

  debugger;

  $("#filtro-tabela-servico-reserva").prop("disabled", true);
  $("#filtro-tabela-servico-reserva").val("");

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
      $("#exibi-tabelas-servico-reserva").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-servico-reserva");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_servico_reserva' id='valor-tabela_insumo' value='" +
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
        $("#exibi-tabelas-servico-reserva").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-servico-reserva").append(
          "<td colspan='3' style='text-align:center;'>Nenhum registro encontrado</td>"
        );
      }
      //com o seletor e informado para exibir a modal tabelas
      $("#modal-exibi-tabela-servico-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-tabelas-servico-reserva").html("Falha ao buscar tabelas:" + error);
      $("#mensagem-falha-busca-tabelas-servico-reserva").show();
      $("#mensagem-falha-busca-tabelas-servico-reserva").fadeOut(4000);
    },
  });
});


$("#filtrar-tabelas-servico-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  //recupera o valor digitado no campo filtro_selecionado_um pelo seletor id
  let valor_FiltroTabela = $("#filtro-selecionado-tabela-servico-reserva").val();
  //recupera o valor digitado no campo filtro_um pelo seletor id
  let valor_BuscaTabela = $("#filtro-tabela-servico-reserva").val();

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
      $("#exibi-tabelas-servico-reserva").html("");
      //e criada a variavel recebe_tabela que ira receber o elemento informado no seletor
      let recebe_tabela = document.querySelector("#exibi-tabelas-servico-reserva");

      //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (var indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_tabela_servico_reserva' id='valor-Tabela' value='" +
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
        $("#exibi-tabelas-servico-reserva").append(recebe_tabela);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-tabelas-servico-reserva").append(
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
    "input[name='valor_tabela_servico_reserva']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

function selecionarCheckboxTabelaReserva(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll(
    "input[name='valor_tabela_servico_reserva']"
  );

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_tabela_servico_reserva']", function () {
  selecionarCheckboxTabelaReserva(this);
});

$(document).on("click", "#selecao-tabela-servico-reserva", function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_tabela_servico_reserva"]:checked').each(function () {
    separador = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        $("#numero-tabela-servicos-reserva").val(valor);
      } else {
        $("#nome-tabela-servicos-reserva").val(valor);
      }
    });

    $("#modal-exibi-tabela-servico-reserva").modal("toggle");
  });
});

$(document).on("click", "#exibe-modal-grupos-servicos-reserva", function (e) {
  e.preventDefault();

  debugger;

  $.ajax({
    url: "../../API/GruposServicosReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroBuscaGPSS: "todos",
      valor_BuscaGPSS: "todos",
      processo_grupo_servicos_principais_reserva: "buscar_grupo_principais_secundarios_servicos_reserva",
    },
    success: function (retorno) {
      debugger;
      if (retorno.length > 0) {
        $("#exibi-grupos-servicos-reserva").html("");

        let recebeTabelaGPSS = document.querySelector("#exibi-grupos-servicos-reserva");

        let coluna_grupo_principal_servicos = "";
        let coluna_grupo_secundario_servicos = "";

        for (let valores = 0; valores < retorno.length; valores++) {
          coluna_grupo_principal_servicos =
            "<tr><td><input type='checkbox' name='valor_grupo_servicos_reserva' id='valor-grupo-servicos' value='" +
            retorno[valores]["numero_grupo_principal_servicos_reserva"] +
            "-" +
            retorno[valores]["nome_grupo_principal_servicos_reserva"] +
            "'></td><td><b>" +
            retorno[valores]["numero_grupo_principal_servicos_reserva"] +
            "</b></td><td><b>" +
            retorno[valores]["nome_grupo_principal_servicos_reserva"] +
            "</b></td><td></td></tr>";

          coluna_grupo_secundario_servicos =
            "<tr><td><input type='checkbox' name='valor_grupo_servicos_reserva' id='valor-grupo-servicos' value='" +
            retorno[valores]["numero_grupo_secundario_servicos_reserva"] +
            "-" +
            retorno[valores]["nome_grupo_secundario_servicos_reserva"] +
            "'></td><td>" +
            retorno[valores]["numero_grupo_secundario_servicos_reserva"] +
            "</td><td>" +
            retorno[valores]["nome_grupo_secundario_servicos_reserva"] +
            "</td></tr>";

          //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
          recebeTabelaGPSS += coluna_grupo_principal_servicos;
          recebeTabelaGPSS += coluna_grupo_secundario_servicos;
        }
        $("#exibi-grupos-servicos-reserva").append(recebeTabelaGPSS);

      } else {
        $("#exibi-grupos-servicos-reserva").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
      }
      $("#modal-exibi-grupos-servicos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-busca-grupos-servicos-reserva").html("Falha ao buscar grupos:" + error);
      $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").show();
      $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").fadeOut(4000);
    },
  });
});

$("#filtrar-grupos-servicos-reserva").click(function (e) {
  e.preventDefault();
  debugger;

  let recebeValorBuscaGPSS = $("#valor-busca-grupos-servicos-reserva").val();
  let recebeValorFiltroGPSS = $("#filtro-selecionado-grupos-servicos-reserva").val();

  if (recebeValorBuscaGPSS === "") {
    $("#corpo-mensagem-campo-vazio-busca-grupos-servicos-reserva").html(
      "Favor preencher o valor que deseja pesquisar"
    );
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").show();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").fadeOut(4000);
    $("#valor-busca-grupos-servicos-reserva").focus();
  } else if (recebeValorFiltroGPSS === "") {
    $("#corpo-mensagem-campo-vazio-busca-grupos-servicos").html(
      "Favor selecionar o filtro que deseja pesquisar"
    );
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").show();
    $("#exibi-mensagem-campo-vazio-busca-grupos-servicos-reserva").fadeOut(4000);
    $("#filtro-selecionado-grupos-servicos").focus();
  } else {
    $.ajax({
      url: "../../API/GruposServicosReservaAPI.php",
      type: "GET",
      dataType: "json",
      data: {
        valor_FiltroBuscaGPSS: recebeValorFiltroGPSS,
        valor_BuscaGPSS: recebeValorBuscaGPSS,
        processo_grupo_servicos_principais_reserva: "buscar_grupo_principais_secundarios_servicos_reserva",
      },
      success: function (retorno) {
        debugger;
        if (retorno.length > 0) {
          $("#exibi-grupos-servicos-reserva").html("");

          let recebeTabelaGPSS = document.querySelector(
            "#exibi-grupos-servicos-reserva"
          );

          let coluna_grupo_principal_servicos = "";
          let coluna_grupo_secundario_servicos = "";

          for (let valores = 0; valores < retorno.length; valores++) {
            coluna_grupo_principal_servicos =
              "<tr><td><input type='checkbox' name='valor_grupo_servicos_reserva' id='valor-grupo-servicos' value='" +
              retorno[valores]["numero_grupo_principal_servicos_reserva"] +
              "-" +
              retorno[valores]["nome_grupo_principal_servicos_reserva"] +
              "'></td><td><b>" +
              retorno[valores]["numero_grupo_principal_servicos_reserva"] +
              "</b></td><td><b>" +
              retorno[valores]["nome_grupo_principal_servicos_reserva"] +
              "</b></td><td></td></tr>";

            coluna_grupo_secundario_servicos =
              "<tr><td><input type='checkbox' name='valor_grupo_servicos_reserva' id='valor-grupo-servicos' value='" +
              retorno[valores]["numero_grupo_secundario_servicos_reserva"] +
              "-" +
              retorno[valores]["nome_grupo_secundario_servicos_reserva"] +
              "'></td><td>" +
              retorno[valores]["numero_grupo_secundario_servicos_reserva"] +
              "</td><td>" +
              retorno[valores]["nome_grupo_secundario_servicos_reserva"] +
              "</td></tr>";

            //e atribuido incrementando o valor a variavel recebe_tabela_grupos dos valores montados nas variaveis coluna_grupo_principal,coluna_grupo_secundario
            recebeTabelaGPSS += coluna_grupo_principal_servicos;
            recebeTabelaGPSS += coluna_grupo_secundario_servicos;
          }

          $("#exibi-grupos-servicos-reserva").append(recebeTabelaGPSS);
          $("#modal-exibi-grupos-servicos-reserva").modal("show");
        } else {
          $("#exibi-grupos-servicos-reserva").html("<td colspan='3' class='text-center'>Nenhum registro localizado</td>");
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-falha-busca-grupos-servicos-reserva").html("Falha ao buscar grupos:" + error);
        $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").show();
        $("#exibi-mensagem-falha-busca-grupos-servicos-reserva").fadeOut(4000);
      },
    });
  }
});


function selecionarCheckboxGruposServicos(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_grupo_servicos_reserva']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_grupo_servicos_reserva']", function () {
  selecionarCheckboxGruposServicos(this);
});


$("#seleciona-grupo-servicos-reserva").click(function (e) {
  e.preventDefault();
  debugger;

  $('input[name="valor_grupo_servicos_reserva"]:checked').each(function () {
    debugger;
    let recebeValorSeparado = this.value.split("-");

    $(recebeValorSeparado).each(function (indice, valor) {
      debugger;
      let recebeNumeroGrupoServico = "";
      let recebeNomeGrupoServico = "";

      if (indice === 0) {
        recebeNumeroGrupoServico = valor;
        $("#numero-grupo-servicos-reserva").val(recebeNumeroGrupoServico);
      } else if (indice === 1) {
        recebeNomeGrupoServico = valor;
        $("#nome-grupo-servicos-reserva").val(recebeNomeGrupoServico);
      }
    });
    $("#modal-exibi-grupos-servicos-reserva").modal("toggle");
  });
});

$("#modal-cadastrar-grupos-servicos-reserva").click(function (e) {
  debugger;
  //a div da aba de grupos secundarios e ocultada
  $("#tab-grupo-secundario-servicos-reserva").hide();
  $.ajax({
    url: "../../API/GruposServicosReservaAPI.php",
    type: "GET",
    dataType: "json",
    //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
    data: {
      processo_grupo_servicos_principais_reserva: "buscar_todos_grupos_principais_servicos_reserva",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);

      if (retorno.length > 0) {
        console.log(retorno);

        let recebeListaGruposPrincipaisSecundarios = $(
          "#lista-grupos-principais-servicos-reserva"
        );

        //e limpo as informações do select list
        recebeListaGruposPrincipaisSecundarios.empty();

        options = "";

        options +=
          '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

        $.each(retorno, function (valor) {
          options +=
            '<option value="' +
            retorno[valor].codigo_grupo_principal_servicos_reserva +
            '">' +
            retorno[valor].nome_grupo_principal_servicos_reserva +
            "</option>";
          //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
        });

        recebeListaGruposPrincipaisSecundarios.append(options);
        //e exibida a aba de grupos secundarios
        $("#tab-grupo-secundario-servicos-reserva").show();
      } else {
        console.log(retorno);

        let recebeListaGruposPrincipaisSecundarios = $(
          "#lista-grupos-principais-servicos-reserva"
        );

        recebeListaGruposPrincipaisSecundarios.empty();

        var options = "";

        options +=
          '<option value="' + "selecione" + '">' + "Selecione" + "</option>";

        recebeListaGruposPrincipaisSecundarios.append(options);

        //e exibida a aba de grupos secundarios
        $("#tab-grupo-secundario-servicos-reserva").show();
      }

      $("#modal-add-grupos-servicos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-erro-buscar-grupos-servicos-principais-reserva").html("Falha ao buscar grupos principais:" + error);
      $("#exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva").show();
      $("#exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva").fadeOut(4000);
    },
  });
});


let codigo_gerado_tabulado_numero_grupo_principal_servico = 0;
let numeros_grupos_principal_servicos = [];

let recebeMarcacaoNumeroGrupoPrincipalServico = false;

$("#marcacao-grupo-principal-servicos-reserva").change(function (e) {
  e.preventDefault();

  debugger;

  if ($("#marcacao-grupo-principal-servicos-reserva:checked").length === 1) {
    recebeMarcacaoNumeroGrupoPrincipalServico = true;
    $.ajax({
      url: "../../API/GruposServicosReservaAPI.php",
      type: "GET",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_servicos_principais_reserva: "busca_numero_grupos_servicos_principal_reserva",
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
          if (retorno.marcacao_grupo_principal_servicos_reserva === 1) {
            numeros_grupos_principal_servicos.push(
              retorno.numero_grupo_principal_servicos_reserva
            );
            gerarNumeroTabuladoGruposPrincipaisServicos(
              retorno.numero_grupo_principal_servicos_reserva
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

      $("#numero-do-grupo-principal-secundario-servicos-reserva").val(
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

      $("#numero-do-grupo-principal-secundario-servicos-reserva").val(
        codigo_gerado_tabulado
      );
    }
  } else {
    valor_final_tabulacao_grupo_principal_servicos = 0;
    valor_final_tabulacao_grupo_principal_servicos = numero + 1;

    codigo_gerado_tabulado_numero_grupo_principal_servico =
      valor_final_tabulacao_grupo_principal_servicos;

    $("#numero-do-grupo-principal-secundario-servicos-reserva").val(
      codigo_gerado_tabulado_numero_grupo_principal_servico
    );

    numeros_grupos_principal_servicos.push(
      codigo_gerado_tabulado_numero_grupo_principal_servico
    );
  }
}

$("#inserir-grupo-de-servicos-principais-reserva").click(function (e) {
  debugger;
  //e declarada as variaveis e recebido pelo seletor no ids os valores de cada campo
  let recebeMarcacaoGrupoPrincipalServicos = $(
    "#marcacao-grupo-principal-servicos-reserva:checked"
  ).length;
  let recebeNumeroGrupoPrincipalServicos = $(
    "#numero-do-grupo-principal-secundario-servicos-reserva"
  ).val();
  let recebeDescicaoPrincipalServicos = $(
    "#descricao-do-grupo-principal-secundario-servicos-reserva"
  ).val();

  //let recebeNumeroGrupoPrincipalServicosConvertidoInteiro = parseInt(recebeNumeroGrupoPrincipalServicos);

  //e verificado se a variavel recebemarcacaogp e igual a 0 e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  //ou marcacao
  if (recebeMarcacaoGrupoPrincipalServicos == 0) {
    $("#mensagem-valida-campo-grupos-servicos").html(
      "Favor marcar a caixa grupo principal"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#marcacao-grupo-principal-servicos-reserva").focus();
    //e verificado se a variavel recebengrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (recebeNumeroGrupoPrincipalServicos == "") {
    $("#mensagem-valida-campo-grupos-servicos-reserva").html(
      "Favor preencher o campo número do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#numero-do-grupo-principal-secundario-servicos-reserva").focus();
    //e verificado se a variavel recebedescgrupo e igual a "" e caso seja e atribuido ao corpo da div de mensagem a mensagem abaixo e após e exibida a div de mensagem , e efetuado um efeito na div para oculta-la e após e dado foco ao campo para preenchimento
  } else if (recebeDescicaoPrincipalServicos == "") {
    $("#mensagem-valida-campo-grupos-servicos-reserva").html(
      "Favor preencher o campo descrição do grupo"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#descricao-do-grupo-principal-secundario-servicos-reserva").focus();
    //caso todos os campos foram marcados e preenchidos ira entrar no else e sera executado os codigos abaixo
  } else {
    $.ajax({
      url: "../../API/GruposServicosReservaAPI.php",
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
        processo_grupo_servicos_principais_reserva: "inserir_grupo_principais_servicos_reserva",
      },
      success: function (resultado) {
        debugger;
        console.log(resultado);

        if (
          resultado ==
          "Numero do grupo principal servicos e nome do grupo principal servicos ja cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-grupos-servicos-principais-reserva").html("Numero do grupo principal servicos e nome do grupo principal servicos ja cadastrado");
          $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").show();
          $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").fadeOut(
            4000
          );
        } else {
          //e verificado se a variavel resultado o comprimento dela e maior que 0 e caso seja sera atribuido a mensagem abaixo na div de mensagem de grupo principal inserido e após e exibida a div, e efetuado um efeito na div para oculta-la
          if (!resultado == "") {
            $("#corpo-mensagem-grupo-principal-servicos-inserido-reserva").html(
              "Grupo principal inserido com sucesso"
            );
            $("#exibi-mensagem-grupo-principal-servicos-inserido-reserva").show();
            $("#exibi-mensagem-grupo-principal-servicos-inserido-reserva").fadeOut(
              5000
            );

            setTimeout(function () {
              $.ajax({
                url: "../../API/GruposServicosReservaAPI.php",
                type: "GET",
                dataType: "json",
                //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
                data: {
                  processo_grupo_servicos_principais_reserva:
                    "buscar_todos_grupos_principais_servicos_reserva",
                },
                success: function (retorno) {
                  debugger;
                  console.log(retorno);
                  //e verificado se o valor da variavel retorno e diferente de null e caso seja entrara na condicao if
                  if (retorno.length > 0) {
                    console.log(retorno);
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    let recebeListaGruposPrincipaisSecundarios = $(
                      "#lista-grupos-principais-servicos-reserva"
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
                        retorno[valor].codigo_grupo_principal_servicos_reserva +
                        '">' +
                        retorno[valor].nome_grupo_principal_servicos_reserva +
                        "</option>";
                      //selectlist.append(new Option(retorno[valor].nome_grupo_principal), retorno[valor].codigo_grupo_principal);
                    });

                    recebeListaGruposPrincipaisSecundarios.append(options);
                    //e exibida a aba de grupos secundarios
                    $("#tab-grupo-secundario-servicos-reserva").show();
                  }
                  //nesse caso nao ira conter registros na variavel retorno e com isso ira exibir apenas a opção selecione
                  else {
                    //e declarada a variavel selectlist que recebe o elemento selectlist do formulario
                    let recebeListaGruposPrincipaisSecundarios = $(
                      "#lista-grupos-principais-servicos-reserva"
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
                    $("#tab-grupo-secundario-servicos-reserva").hide();
                  }
                  $("#modal-add-grupos-servicos-reserva").modal("show");
                },
                error: function (xhr, status, error) {
                  $("#corpo-mensagem-erro-buscar-grupos-servicos-principais-reserva").html("Falha ao buscar grupos principais:" + error);
                  $("#exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva").show();
                  $("#exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva").fadeOut(4000);
                },
              });
            }, 500);
          } else {
            $("#corpo-mensagem-erro-inserir-grupos-servicos-principais-reserva").html(
              "Falha ao inserir grupo principal serviços"
            );
            $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").show();
            $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").fadeOut(
              4000
            );
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-grupos-servicos-principais-reserva").html(
          "Falha ao inserir grupo principal:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").show();
        $("#exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva").fadeOut(
          4000
        );
      },
    });
  }
});

var codigo_gerado_tabulado_numero_grupo_secundario_servicos = 0;
var numeros_grupo_secundario_servicos = [];
$("#lista-grupos-principais-servicos-reserva").change(function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoGrupoPrincipalServicos = $(
    "#lista-grupos-principais-servicos-reserva"
  ).val();

  if (recebeCodigoGrupoPrincipalServicos != "selecione") {
    $.ajax({
      url: "../../API/GruposServicosReservaAPI.php",
      type: "get",
      dataType: "json",
      //e declarada a variavel processo_acao que ira ser recebida na api gruposinsumosapi para verificar oque sera efetuado e nesse caso a busca por grupos principais
      data: {
        processo_grupo_servicos_principais_reserva: "busca_numero_grupo_secundario_servico_reserva",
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

      $("#numero-do-grupo-secundario-servicos-reserva").val(codigo_gerado_tabulado_gs);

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

      $("#numero-do-grupo-secundario-servicos-reserva").val(codigo_gerado_tabulado_gs);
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

            $("#numero-do-grupo-secundario-servicos-reserva").val(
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

            $("#numero-do-grupo-secundario-servicos-reserva").val(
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

        $("#numero-do-grupo-secundario-servicos-reserva").val(
          codigo_gerado_tabulado_numero_grupo_secundario_servicos
        );

        //numeros_gs.push(codigo_gerado_tabulado_gs);

        console.log(numeros_gs);

        recebeMarcacaoNumeroGrupoPrincipalServico = false;
      }
    }
  }
}

$("#inserir-grupo-de-servicos-secundarios-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeCodigoGrupoPrincipalServicos = $(
    "#lista-grupos-principais-servicos-reserva"
  ).val();

  let recebeNumeroGrupoSecundarioServicos = $(
    "#numero-do-grupo-secundario-servicos-reserva"
  ).val();

  let recebeDescricaoGrupoSecundarioServicos = $(
    "#descricao-do-grupo-secundario-servicos-reserva"
  ).val();

  if (recebeCodigoGrupoPrincipalServicos === "selecione") {
    $("#mensagem-valida-campo-grupos-servicos-reserva").html(
      "Favor selecionar um valor na lista de grupos principais"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#lista-grupos-principais-servicos-reserva").focus();
  } else if (recebeNumeroGrupoSecundarioServicos === "") {
    $("#mensagem-valida-campo-grupos-servicos-reserva").html(
      "Favor preencher o campo número do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#lista-grupos-principais-servicos-reserva").focus();
  } else if (recebeDescricaoGrupoSecundarioServicos === "") {
    $("#mensagem-valida-campo-grupos-servicos-reserva").html(
      "Favor preencher o campo descrição do grupo secundario"
    );
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").show();
    $("#exibi-oculta-mensagens-grupo-servicos-reserva").fadeOut(3000);
    $("#lista-grupos-principais-servicos-reserva").focus();
  } else {
    $.ajax({
      url: "../../API/GruposServicosReservaAPI.php",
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
        processo_grupo_servicos_principais_reserva: "inserir_grupo_secundarios_servicos_reserva",
      },
      success: function (resultado) {
        debugger;

        if (
          resultado ===
          "Numero do grupo secundario e nome do grupo secundario ja cadastrado"
        ) {
          $("#corpo-mensagem-erro-inserir-servicos-secundarios-reserva").html(
            resultado
          );
          $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").show();
          $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").fadeOut(
            4000
          );
        } else {
          if (resultado > 0) {
            $("#corpo-mensagem-grupo-secundario-servicos-inserido-reserva").html(
              "Grupo secundario inserido com sucesso"
            );
            $("#exibi-mensagem-grupo-secundario-servicos-inserido-reserva").show();
            $("#exibi-mensagem-grupo-secundario-servicos-inserido-reserva").fadeOut(
              4000
            );
          } else {
            $("#corpo-mensagem-erro-inserir-servicos-secundarios-reserva").html(
              "Falha ao inserir grupo secundario"
            );
            $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").show();
            $(
              "#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva"
            ).fadeOut(4000);
          }
        }
      },
      error: function (xhr, status, error) {
        $("#corpo-mensagem-erro-inserir-servicos-secundarios-reserva").html(
          "Falha ao inserir grupo secundario:" + error
        );
        $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").show();
        $("#exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva").fadeOut(
          4000
        );
      },
    });
  }
});

$(document).on("click", "#exibe-modal-umedida-servicos-reserva", function (e) {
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
      $("#exibi-um-servicos-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-servicos-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_reserva' id='valor-UM' value='" +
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
        $("#exibi-um-servicos-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-servicos_reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-servicos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").fadeOut(4000);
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

$("#filtrar-um-servicos-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeFiltroBUMS = $("#filtro-selecionado-um-servicos-reserva").val();

  let recebeBuscaUMS = $("#busca-um-servicos-reserva").val();

  if (recebeFiltroBUMS === "todos") {
    recebeBuscaUMS = "todos";
  }

  $.ajax({
    url: "../../API/UnidadeMedidaReservaAPI.php",
    type: "GET",
    dataType: "json",
    data: {
      valor_FiltroUnidadeM: recebeFiltroBUMS,
      valor_BuscaUnidadeM: recebeBuscaUMS,
      processo_unidade_medida_insumos_reserva: "BuscarUnidadeMedidaInsumoReserva",
    },
    success: function (retorno) {
      debugger;
      console.log(retorno);
      //e atribuido pelo metodo .html limpeza na tabela a cada nova busca pois sera setados novos dados na tabela a cada nova busca
      $("#exibi-um-servicos-reserva").html("");
      //e criada a variavel recebe_tabela_um que ira receber o elemento informado no seletor
      let recebe_tabela_um = document.querySelector("#exibi-um-servicos-reserva");

      //e verificado caso o retorno requisita do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
      if ((retorno != null) & (retorno.length > 0)) {
        //e criada a variavel indice começando em 0 e sera percorrido enquanto for menor que o comprimento da variavel retorno
        for (let indice = 0; indice < retorno.length; indice++) {
          //e atribuido a variavel recebe_tabela_um e ira ser definido o valor incrementado devido += novas linhas e novas colunas , e montado um campo checkbox e exibido os registros filtrados na tabela
          recebe_tabela_um.innerHTML +=
            "<tr>" +
            "<td><input type='checkbox' name='valor_um_servicos_reserva' id='valor-UM' value='" +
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
        $("#exibi-um-servicos-reserva").append(recebe_tabela_um);
      } else {
        //com o seletor e inserido no final do elemento a mensagem abaixo pois nao foi localizado registros
        $("#exibi-um-servicos-reserva").append("<td colspan='3' class='text-center'>Nenhum registro encontrado</td>");
      }
      //com o seletor e informado para exibir a modal unidade medida
      $("#modal-unidade-medida-servicos-reserva").modal("show");
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").html("Falha ao buscar unidade medida:" + error);
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").show();
      $("#mensagem-falha-ao-buscar-unidade-medida-servicos-reserva").fadeOut(4000);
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

function verificaCheckBoxUnidadeMedidaServico(checkboxSelecionado) {
  debugger;
  // Obtém todos os checkboxes na tabela
  let checkboxes = document.querySelectorAll("input[name='valor_um_servicos_reserva']");

  // Itera sobre os checkboxes e desmarca os outros
  checkboxes.forEach((checkbox) => {
    if (checkbox !== checkboxSelecionado) {
      checkbox.checked = false;
    }
  });
}

$(document).on("click", "input[name='valor_um_servicos_reserva']", function () {
  verificaCheckBoxUnidadeMedidaServico(this);
});

let separador_unidade_medida_servico_reserva = "";
$("#seleciona-um-servicos-reserva").click(function (e) {
  e.preventDefault();
  debugger;
  //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
  $('input[name="valor_um_servicos_reserva"]:checked').each(function () {
    separador_unidade_medida_servico_reserva = this.value.split("-");

    //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
    $(separador_unidade_medida_servico_reserva).each(function (indice, valor) {
      debugger;
      if (indice === 0) {
        let codigo_tabela = "";
        $("#sigla-unidade-medida-cadastrar-servicos-reserva").val(valor);
      } else {
        let nome_tabela = "";
        $("#descricao-unidade-medida-cadastrar-servicos-reserva").val(valor);
      }
    });

    $("#modal-unidade-medida-servicos-reserva").modal("toggle");
  });
});

$("#modal-cadastrar-umedida-servicos-reserva").click(function (e) {
  $("#modal-add-unidade-medida-servicos-reserva").modal("show");
});

$("#inserir-unidade-medida-servicos-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeSUMS = $("#sigla-unidade-medida-servicos-reserva").val();

  let recebeDUMS = $("#descricao-unidade-medida-servicos-reserva").val();

  if (recebeSUMS === "") {
    $("#corpo-mensagem-campo-vazio-ums-reserva").html(
      "Favor preencher o campo sigla da unidade de medida"
    );
    $("#mensagem-campo-vazio-ums-reserva").show();
    $("#mensagem-campo-vazio-ums-reserva").fadeOut(4000);
  } else if (recebeDUMS === "") {
    $("#corpo-mensagem-campo-vazio-ums-reserva").html(
      "Favor preencher o campo descrição da unidade de medida"
    );
    $("#mensagem-campo-vazio-ums-reserva").show();
    $("#mensagem-campo-vazio-ums-reserva").fadeOut(4000);
  } else {

    $.ajax({
      url: "../../API/UnidadeMedidaReservaAPI.php",
      type: "POST",
      dataType: "json",
      data: {
        processo_unidade_medida_insumos_reserva: "inserir_unidade_medida_insumos_reserva",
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
          $("#corpo-mensagem-falha-inserir-ums-reserva").html("Sigla da unidade de medida e descrição da unidade de medida já cadastrados.");
          $("#exibi-mensagem-falha-inserir-ums-reserva").show();
          $("#exibi-mensagem-falha-inserir-ums-reserva").fadeOut(4000);
        } else {
          // Limpa os campos do formulário após o cadastro
          $("#sigla-unidade-medida-servicos-reserva").val("");
          $("#descricao-unidade-medida-servicos-reserva").val("");

          // Fecha a modal de cadastro
          //$("#modal-add-unidade-medida").modal("hide");

          // Oculta a mensagem de falha (se estiver visível) e exibe a mensagem de sucesso
          $("#corpo-mensagem-um-servicos-inserido-reserva").html("Unidade de medida cadastrada com sucesso!");
          $("#exibi-mensagem-ums-inserido-reserva").show();
          $("#exibi-mensagem-ums-inserido-reserva").fadeOut(4000);
        }
      },
      error: function (xhr, status, error) {
        // Exibe a mensagem de falha e oculta a mensagem de sucesso (se estiver visível)

        $("#corpo-mensagem-falha-inserir-ums-reserva").html("Erro ao cadastrar unidade de medida: " + error);
        $("#exibi-mensagem-falha-inserir-ums-reserva").show();
        $("#exibi-mensagem-falha-inserir-ums-reserva").fadeOut(4000);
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

$(document).on("click", "#cadastrar-servicos-reserva", function (e) {
  e.preventDefault();
  debugger;
  // Captura todos os campos
  const campos = [
    document.getElementById("numero-tabela-servicos-reserva"),
    document.getElementById("nome-tabela-servicos-reserva"),
    document.getElementById("descricao-servicos-reserva"),
    document.getElementById("complemento-servicos-reserva"),
    document.getElementById("sinonimo-servicos-reserva"),
    document.getElementById("numero-grupo-servicos-reserva"),
    document.getElementById("nome-grupo-servicos-reserva"),
    document.getElementById("sigla-unidade-medida-cadastrar-servicos-reserva"),
    document.getElementById("descricao-unidade-medida-cadastrar-servicos-reserva"),
    document.getElementById("descritivo-servicos-reserva"),
    document.getElementById("memorial-executivo-servicos-reserva"),
    document.getElementById("codigo-auxiliar-servicos-reserva"),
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
    url: "../../API/ServicosReservaAPI.php",
    type: "post",
    dataType: "json",
    data: JSON.stringify({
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
      processo_servico_reserva: "inserir_servico_reserva_do_orcamento",
    }),
    success: function (retorno) {
      debugger;
      if (retorno == "Código auxiliar de serviços já cadastrado") {
        $("#corpo-mensagem-erro-ao-inserir-servico-reserva").html(retorno);
        $("#exibi-mensagem-erro-inserir-servico-reserva").show().fadeOut(4000);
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
          window.recebe_codigo_servico_registrado = retorno;

          $("#corpo-mensagem-servicos-reserva-inserido").html("Serviço inserido com sucesso");
          $("#exibi-mensagem-servico-quando-inserido-reserva").show().fadeOut(4000);

          $("#informacoes-composicoes-reserva").show();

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
            $("#exibicao-numero-tabela-servicos-reserva").val(recebeNumeroTSV);
            $("#exibicao-nome-tabela-servicos-reserva").val(recebeNomeTSV);
            $("#exibicao-codigo-servicos-reserva").val(window.recebe_codigo_servico_registrado);
            $("#exibicao-descricao-servicos-reserva").val(recebeDSV);
            $("#exibicao-sigla-um-servicos-reserva").val(recebeSUMSV);
            $("#exibicao-um-servicos-reserva").val(recebeDUMSV);
          }, 2000);
        } else {
          alert("Favor verificar os campos");
        }
      }
    },
    error: function (xhr, status, error) {
      $("#mensagem-erro-ao-inserir-insumo-reserva").html("Falha ao inserir insumo: " + error);
      $("#exibi-mensagem-erro-inserir-insumo-reserva").show().fadeOut(4000);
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
    "exibe-modal-tabela-servicos-reserva"
  );
  botao_seleciona_tabela.removeAttribute("id");

  let ntabela_servicos = document.getElementById("numero-tabela-servicos-reserva");
  ntabela_servicos.setAttribute("disabled", true);

  let nometabela_servicos = document.getElementById("nome-tabela-servicos-reserva");
  nometabela_servicos.setAttribute("disabled", true);

  let descricao_servicos = document.getElementById("descricao-servicos-reserva");
  descricao_servicos.setAttribute("disabled", true);

  let complemento_servicos = document.getElementById("complemento-servicos-reserva");
  complemento_servicos.setAttribute("disabled", true);

  let sinonimo_servicos = document.getElementById("sinonimo-servicos-reserva");
  sinonimo_servicos.setAttribute("disabled", true);

  let botao_seleciona_grupos_servicos = document.getElementById(
    "exibe-modal-grupos-servicos-reserva"
  );
  botao_seleciona_grupos_servicos.removeAttribute("id");

  let botao_cadastra_grupos_servicos = document.getElementById(
    "modal-cadastrar-grupos-servicos-reserva"
  );
  //botao_cadastra_grupos_servicos.removeAttribute("id");
  botao_cadastra_grupos_servicos.parentNode.removeChild(
    botao_cadastra_grupos_servicos
  );

  let nugrupo_servicos = document.getElementById("numero-grupo-servicos-reserva");
  nugrupo_servicos.setAttribute("disabled", true);

  let nome_grupo_servicos = document.getElementById("nome-grupo-servicos-reserva");
  nome_grupo_servicos.setAttribute("disabled", true);

  let botao_seleciona_um_servicos = document.getElementById(
    "exibe-modal-umedida-servicos-reserva"
  );
  botao_seleciona_um_servicos.removeAttribute("id");

  let botao_cadastrar_um_servicos = document.getElementById(
    "modal-cadastrar-umedida-servicos-reserva"
  );
  botao_cadastrar_um_servicos.parentNode.removeChild(
    botao_cadastrar_um_servicos
  );

  let siglaUMS = document.getElementById(
    "sigla-unidade-medida-cadastrar-servicos-reserva"
  );
  siglaUMS.setAttribute("disabled", true);

  let descUMS = document.getElementById(
    "descricao-unidade-medida-cadastrar-servicos-reserva"
  );
  descUMS.setAttribute("disabled", true);

  let descritivoS = document.getElementById("descritivo-servicos-reserva");
  descritivoS.setAttribute("disabled", true);

  let memorialES = document.getElementById("memorial-executivo-servicos-reserva");
  memorialES.setAttribute("disabled", true);

  let codigoServicos = document.getElementById("codigo-auxiliar-servicos-reserva");
  codigoServicos.setAttribute("disabled", true);

  let botao_cadastrar_servicos =
    document.getElementById("cadastrar-servicos-reserva");
  botao_cadastrar_servicos.setAttribute("disabled", true);

  let botaoLimparCadServicos = document.getElementById("limpar-servicos-reserva");
  botaoLimparCadServicos.disabled = true;
}

function exibirMensagemErro(mensagem) {
  $("#corpo-mensagem-erro-ao-inserir-servico-reserva").html(mensagem);
  $("#exibi-mensagem-erro-inserir-servico-reserva").show();
  $("#exibi-mensagem-erro-inserir-servico-reserva").fadeOut(4000);
}

// Exibe mensagem de sucesso
function exibirMensagemSucesso(mensagem) {
  $("#mensagem-insumo-inserido-reserva").html(mensagem);
  $("#exibi-mensagem-insumo-quando-inserido-reserva").show().fadeOut(4000);
}

$("#servicos-consulta-reserva").click(function (e) {
  e.preventDefault();

  debugger;

  let recebeTabelaServico = $("#nome-tabela-servicos-reserva").val();
  let recebeDescricaoServico = $("#descricao-servicos-reserva").val();
  let recebeNomeGrupoServico = $("#nome-grupo-servicos-reserva").val();
  let recebeCodigoServico = $("#codigo-servicos-reserva").val();
  let recebeOrdenacaoServico = $("#campo-ordenacao-servicos-reserva").val();

  let valor_filtro_servico;
  let valor_ordenacao_servico;
  let valorBuscaFiltroServico;

  if (recebeTabelaServico != "") {
    valor_filtro_servico = "nome_tabela_servicos_reserva";
    valorBuscaFiltroServico = recebeTabelaServico;
  } else if (recebeDescricaoServico != "") {
    valor_filtro_servico = "descricao_servicos_reserva";
    valorBuscaFiltroServico = recebeDescricaoServico;
  } else if (recebeNomeGrupoServico != "") {
    valor_filtro_servico = "nome_grupo_servicos_reserva";
    valorBuscaFiltroServico = recebeNomeGrupoServico;
  } else if (recebeCodigoServico != "") {
    valor_filtro_servico = "codigo_servicos_reserva";
    valorBuscaFiltroServico = recebeCodigoServico;
  }

  if (recebeOrdenacaoServico != "")
    valor_ordenacao_servico = recebeOrdenacaoServico;

  console.log(valor_filtro_servico + " - " + valor_ordenacao_servico);

  $.ajax({
    url: "../../API/ServicosReservaAPI.php",
    type: "GET",
    dataType: "json",
    //informado dois campos valor_FiltroTB e valor_BuscaTabela , o parametro envia_filtrar_tabelas ira receber o valor todos pois e o parametro envia_busca_tabelas ira receber o valor todos pois no primeiro momento que
    //ser aberta a modal e preciso trazer todos os registros, o parametro processo_acao recebe o valor de BuscarTB informando a acao que sera efetuada, serao todos recebidos no arquivo TabelasAPI.php
    data: {
      valorFiltroServico: valor_filtro_servico,
      valorBuscaServico: valorBuscaFiltroServico,
      valorOrdenacaoServico: valor_ordenacao_servico,
      processo_servico_reserva: "busca_servico_reserva",
    },
    success: function (retorno) {
      debugger;

      let recebe_tabela_servicos = document.querySelector(
        "#registros-servicos-reserva"
      );

      $("#registros-servicos-reserva").html("");

      if (retorno.length > 0) {
        for (let servicos = 0; servicos < retorno.length; servicos++) {
          recebe_tabela_servicos.innerHTML +=
            "<tr>" +
            "<td>" + retorno[servicos].codigo_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].codigo_tabela_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].nome_tabela_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].descricao_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].grupo_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].grupo_tipo_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].sigla_unidade_medida_servicos_reserva + "</td>" +
            "<td>" + retorno[servicos].descricao_unidade_medida_servicos_reserva + "</td>" +
            // "<td><a href='../template/cadastros_servicos&codigo_servico_alteracao=" + retorno[servicos].codigo_servicos 
            //  + "&codigo_servico_formulario_alteracao=" + retorno[servicos].codigo_servicos_formulario + "'><i class='fas fa-edit fa-lg' title='Alterar Serviço'></i></a></td>" +
            "<td><a href='../template/servicos_orcamento&codigo_servico_alteracao=" + retorno[servicos].codigo_servicos_reserva + "'><i class='fas fa-edit fa-lg' title='Alterar Serviço'></i></a></td>" +
            // "<td><a href='#'><i class='fas fa-eye fa-lg' title='Visualizar'></i></a></td>" +
            "<td><a href='#'><i class='fas fa-trash fa-lg' title='Excluir Serviço' id='exclui-servico-busca' data-codigo-servico='" + retorno[servicos].codigo_servicos_reserva + "'></i></a></td>" +
            "</tr>";
        }

        $("#registros-servicos-reserva").append(recebe_tabela_servicos);
      } else {
        $("#registros-servicos-reserva").html("");
        $("#registros-servicos-reserva").html(
          "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
        );
      }
    },
    error: function (xhr, status, error) {
      $("#corpo-mensagem-erro-ao-alterar-ao-buscar-servico-reserva").html("Falha ao buscar serviço:" + error);
      $("#exibi-mensagem-erro-ao-buscar-servico-reserva").show();
      $("#exibi-mensagem-erro-ao-buscar-servico-reserva").fadeOut(4000);
    },
  });
});