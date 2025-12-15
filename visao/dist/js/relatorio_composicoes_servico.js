$(document).ready(function () {
    $("#exibi-mensagem-falha-busca-obras-relatorio-composicao-servico").hide();
    $("#exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico").hide();
});

$(document).on("click", "#exibe-modal-busca-obra-relatorio-composicao-servico", function (e) {
    e.preventDefault();

    $("#busca-obra-relatorio-composicao-servico").prop("disabled", true);
    $("#busca-obra-relatorio-composicao-servico").val("");

    $.ajax({
        url: "../../API/ObraAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_obra: "BuscarObraOrcamento",
            valor_FiltroBuscaObraOrcamento: "todos",
            valor_ValorFiltroBuscaObraOrcamento: "todos",
        },
        success: function (retorno_obra) {
            debugger;

            $("#exibi-obras-relatorio-composicao-servico").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-composicao-servico");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_composicao_servico' id='valor-obra' value='" +
                        retorno_obra[indice].codigo_obra +
                        " - " +
                        retorno_obra[indice].nome_obra +
                        "'></td>" +
                        "<td>" +
                        retorno_obra[indice].codigo_obra +
                        "</td>" +
                        "<td>" +
                        retorno_obra[indice].nome_obra +
                        "</td>" +
                        "</tr>";
                }

                $("#exibi-obras-relatorio-composicao-servico").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-composicao-servico").html("");
                $("#exibi-obras-relatorio-composicao-servico").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-composicao-servico").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-composicao-servico").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-composicao-servico").fadeOut(4000);
        },
    });

    $("#modal-exibi-obra-relatorio-composicao-servico").modal("show");
});

function selecionarCheckboxObraRelatorioComposicaoServico(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_obra_relatorio_composicao_servico']"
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
    "input[name='valor_obra_relatorio_composicao_servico']",
    function () {
        selecionarCheckboxObraRelatorioComposicaoServico(this);
    }
);

$(document).on("click", "#filtrar-obra-relatorio-composicao-servico", function (e) {
    e.preventDefault();

    let recebe_filtro_selecionado_busca_obra_relatorio_composicao_servico = $("#filtro-selecionado-obra-relatorio-composicao-servico").val();

    let recebe_valor_busca_obra_relatorio_composicao_servico = $("#busca-obra-relatorio-composicao-servico").val();

    if (recebe_filtro_selecionado_busca_obra_relatorio_composicao_servico === "todos") {
        recebe_valor_busca_obra_relatorio_composicao_servico = "todos";
    }

    $.ajax({
        url: "../../API/ObraAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_obra: "BuscarObraOrcamento",
            valor_FiltroBuscaObraOrcamento: recebe_filtro_selecionado_busca_obra_relatorio_composicao_servico,
            valor_ValorFiltroBuscaObraOrcamento: recebe_valor_busca_obra_relatorio_composicao_servico,
        },
        success: function (retorno_obra) {
            debugger;

            $("#exibi-obras-relatorio-composicao-servico").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-composicao-servico");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_composicao_servico' id='valor-obra' value='" +
                        retorno_obra[indice].codigo_obra +
                        " - " +
                        retorno_obra[indice].nome_obra +
                        "'></td>" +
                        "<td>" +
                        retorno_obra[indice].codigo_obra +
                        "</td>" +
                        "<td>" +
                        retorno_obra[indice].nome_obra +
                        "</td>" +
                        "</tr>";
                }

                $("#exibi-obras-relatorio-composicao-servico").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-composicao-servico").html("");
                $("#exibi-obras-relatorio-composicao-servico").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-composicao-servico").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-composicao-servico").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-composicao-servico").fadeOut(4000);
        },
    });

    $("#modal-exibi-obra-relatorio-composicao-servico").modal("show");
});

let valores_obra_relatorio_composicao_servico;

$("#selecao-obra-relatorio-composicao-servico").click(function (e) {
    e.preventDefault();

    debugger;

    $('input[name="valor_obra_relatorio_composicao_servico"]:checked').each(function () {
        valores_obra_relatorio_composicao_servico = this.value.split("-");

        $(valores_obra_relatorio_composicao_servico).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-obra-relatorio-composicao-servico").val(valor);
            } else {
                $("#nome-obra-relatorio-composicao-servico").val(valor);
            }
        });

        $("#modal-exibi-obra-relatorio-composicao-servico").modal("toggle");
    });
});

$(document).on("click", "#filtro-selecionado-obra-relatorio-composicao-servico", function (e) {
    debugger;

    let recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico = $("#filtro-selecionado-obra-relatorio-composicao-servico").val();

    if (recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico === "todos") {
        $("#busca-obra-relatorio-composicao-servico").prop("disabled", true);
        $("#busca-obra-relatorio-composicao-servico").val("");
    } else if (recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico === "codigo_auxiliar_servico_orcamento") {
        $("#busca-obra-relatorio-composicao-servico").prop("disabled", false);
        $("#busca-obra-relatorio-composicao-servico").val("");
    } else if (recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico === "descricao_servico_orcamento") {
        $("#busca-obra-relatorio-composicao-servico").prop("disabled", false);
        $("#busca-obra-relatorio-composicao-servico").val("");
    } else if (recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico === "selecione") {
        $("#busca-obra-relatorio-composicao-servico").prop("disabled", true);
        $("#busca-obra-relatorio-composicao-servico").val("");
    } else {
        $("#busca-obra-relatorio-composicao-servico").prop("disabled", false);
        $("#busca-obra-relatorio-composicao-servico").val("");
    }
});

$("#limpar-filtros-obra-relatorio-composicao-servico").click(function (e) {
    debugger;

    let recebe_elemento_select_pesquisa_obra_relatorio_composicao_servico = document.querySelector(
        "#filtrar-obra-relatorio-composicao-servico"
    );

    recebe_elemento_select_pesquisa_obra_relatorio_composicao_servico.selectedIndex = 0;

    $("#busca-obra-relatorio-composicao-servico").val("");

    $("#busca-obra-relatorio-composicao-servico").prop("disabled", true);
});

$(document).on("click", "#exibe-modal-servico-relatorio-composicao-servico", function (e) {
    debugger;

    $("#valor-busca-relatorio-servico-composicao-servico").val("");
    $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", true);
    $.ajax({
        url: "../../API/ServicosAPI.php",
        type: "GET",
        dataType: "json",
        data: {
            valor_filtro_servico_orcamento: "todos",
            valor_busca_servico_orcamento: "todos",
            processo_servicos: "busca_servico_orcamento",
        },
        success: function (retorno_servicos) {
            debugger;

            $("#exibi-relatorio-composicao-servicos").html("");

            let recebe_tabela_relatorio_servico_composicao = document.querySelector(
                "#exibi-relatorio-composicao-servicos"
            );

            if (retorno_servicos.length > 0) {
                for (let servicos = 0; servicos < retorno_servicos.length; servicos++) {
                    recebe_tabela_relatorio_servico_composicao.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_servico_relatorio_composicao_servico' id='valor-servico' value='" +
                        retorno_servicos[servicos].codigo_servicos_formulario + "-" +
                        retorno_servicos[servicos].descricao_servicos + "-" +
                        retorno_servicos[servicos].sigla_unidade_medida_servicos + "-" +
                        retorno_servicos[servicos].grupo_tipo_servicos + "-" +
                        retorno_servicos[servicos].soma_total_composicao + "'>" +
                        "</td>" +
                        "<td>" +
                        retorno_servicos[servicos].codigo_servicos_formulario +
                        "</td>" +
                        "<td>" +
                        retorno_servicos[servicos].descricao_servicos +
                        "</td> " +
                        "<td>" +
                        retorno_servicos[servicos].sigla_unidade_medida_servicos +
                        "</td>" +
                        // "<td>" +
                        // retorno_servicos[servicos].grupo_tipo_servicos +
                        // "</td>" +
                        "</tr>";
                }
                $("#exibi-relatorio-composicao-servicos").append(recebe_tabela_relatorio_servico_composicao);
                $("#modal-busca-servico-relatorio-composicao-servico-rapido").modal("show");
            } else {
                $("#exibi-relatorio-composicao-servicos").append(
                    "<td colspan='2' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-ao-buscar-relatorio-composicao-servico").html(
                "Falha ao buscar serviços:" + error
            );
            $("#exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico").html();
            $("#exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico").fadeOut(4000);
        },
    });
});

function selecionarCheckboxServicoRelatorioComposicaoServico(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_servico_relatorio_composicao_servico']"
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
    "input[name='valor_servico_relatorio_composicao_servico']",
    function () {
        selecionarCheckboxServicoRelatorioComposicaoServico(this);
    }
);

$(document).on("click", "#filtrar-relatorio-composicao-servico", function (e) {
    debugger;

    let recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico = $("#filtro-selecionado-relatorio-composicao-servico").val();

    let recebe_valor_busca_servico_relatorio_composicao_servico = $("#valor-busca-relatorio-servico-composicao-servico").val();

    if (recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico === "todos") {
        recebe_valor_busca_servico_relatorio_composicao_servico = "todos";
    }

    $.ajax({
        url: "../../API/ServicosAPI.php",
        type: "GET",
        dataType: "json",
        data: {
            valor_filtro_servico_orcamento: recebe_filtro_selecionado_busca_servico_relatorio_composicao_servico,
            valor_busca_servico_orcamento: recebe_valor_busca_servico_relatorio_composicao_servico,
            processo_servicos: "busca_servico_orcamento",
        },
        success: function (retorno_servicos) {
            debugger;

            $("#exibi-relatorio-composicao-servicos").html("");

            let recebe_tabela_relatorio_servico_composicao = document.querySelector(
                "#exibi-relatorio-composicao-servicos"
            );

            if (retorno_servicos.length > 0) {
                for (let servicos = 0; servicos < retorno_servicos.length; servicos++) {
                    recebe_tabela_relatorio_servico_composicao.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_servico_relatorio_composicao_servico' id='valor-servico' value='" +
                        retorno_servicos[servicos].codigo_servicos_formulario + "-" +
                        retorno_servicos[servicos].descricao_servicos + "-" +
                        retorno_servicos[servicos].sigla_unidade_medida_servicos + "-" +
                        retorno_servicos[servicos].grupo_tipo_servicos + "-" +
                        retorno_servicos[servicos].soma_total_composicao + "'>" +
                        "</td>" +
                        "<td>" +
                        retorno_servicos[servicos].codigo_servicos_formulario +
                        "</td>" +
                        "<td>" +
                        retorno_servicos[servicos].descricao_servicos +
                        "</td> " +
                        "<td>" +
                        retorno_servicos[servicos].sigla_unidade_medida_servicos +
                        "</td>" +
                        // "<td>" +
                        // retorno_servicos[servicos].grupo_tipo_servicos +
                        // "</td>" +
                        "</tr>";
                }
                $("#exibi-relatorio-composicao-servicos").append(recebe_tabela_relatorio_servico_composicao);
                $("#modal-busca-servico-relatorio-composicao-servico-rapido").modal("show");
            } else {
                $("#exibi-relatorio-composicao-servicos").append(
                    "<td colspan='2' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-ao-buscar-relatorio-composicao-servico").html(
                "Falha ao buscar serviços:" + error
            );
            $("#exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico").html();
            $("#exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico").fadeOut(4000);
        },
    });
});

$(document).on("click", "#seleciona-relatorio-composicao-servico", function (e) {
    e.preventDefault();

    debugger;
    //e efetuado uma varredura nos elementos checkbox que foram marcados e após e declarada a variavel separador que ira receber a string em array
    $('input[name="valor_servico_relatorio_composicao_servico"]:checked').each(function () {
        separador = this.value.split("-");

        //e criado um laço de repetição que ira percorrer o array de strings separador e atribuir aos campos o codigo da tabela e o nome da tabela selecionados
        $(separador).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-servico-relatorio-composicao-servico").val(valor);
            } else if (indice === 1) {
                $("#nome-servico-relatorio-composicao-servico").val(valor);
            }

            //   else if (indice === 2) {
            //     $("#sigla-um-servico-orcamento").val(valor);
            //   }
            //    else if (indice === 3) {
            //     $("#descricao-um-servico-orcamento").val(valor);
            //   } else if (indice === 4) {
            //     let preco = parseFloat(valor || 0);

            //     // Aplica a máscara corretamente ao campo antes de setar o valor
            //     $("#pu-servico-orcamento").maskMoney({
            //       prefix: "R$ ",
            //       thousands: ".",
            //       decimal: ",",
            //       precision: 4,
            //       allowZero: true,
            //       allowNegative: false
            //     });

            //     // Define o valor já formatado com a máscara
            //     $("#pu-servico-orcamento").maskMoney("mask", preco);

            //   }
        });

        $("#modal-busca-servico-relatorio-composicao-servico-rapido").modal("toggle");
    });
});

$("#filtro-selecionado-relatorio-composicao-servico").change(function (e) {
    e.preventDefault();

    debugger;

    let recebe_filtro_selecionado_servico_relatorio_composicao_servico = $(this).val();

    if (recebe_filtro_selecionado_servico_relatorio_composicao_servico === "todos") {
        $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", true);
        $("#valor-busca-relatorio-servico-composicao-servico").val("");
    } else if (recebe_filtro_selecionado_servico_relatorio_composicao_servico === "codigo_auxiliar_servico_orcamento") {
        $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", false);
        $("#valor-busca-relatorio-servico-composicao-servico").val("");
    } else if (recebe_filtro_selecionado_servico_relatorio_composicao_servico === "descricao_servico_orcamento") {
        $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", false);
        $("#valor-busca-relatorio-servico-composicao-servico").val("");
    } else {
        $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", false);
        $("#valor-busca-relatorio-servico-composicao-servico").val("");
    }
});

$("#limpar-filtros-relatorio-composicao-servico").click(function (e) {
    debugger;

    let recebe_elemento_select_pesquisa_servico_relatorio_composicao_servico = document.querySelector(
        "#filtro-selecionado-relatorio-composicao-servico"
    );

    recebe_elemento_select_pesquisa_servico_relatorio_composicao_servico.selectedIndex = 0;

    $("#valor-busca-relatorio-servico-composicao-servico").val("");

    $("#valor-busca-relatorio-servico-composicao-servico").prop("disabled", true);
});

$("#gerar-relatorio-composicao-servico").click(function (e) {
    debugger;

    let recebe_codigo_obra = $("#codigo-obra-relatorio-composicao-servico").val();

    let recebe_nome_unidade_construtiva = $("#nome-unidade-construtiva-relatorio-composicao-servico").val();

    // let recebe_tipo_relatorio_emissao_orcamento = $("#tipo-relatorio-emissao-orcamentos").val();

    let recebe_formato_relatorio = $("#formato-relatorio-composicao-servico").val();

    let recebe_codigo_servico = $("#codigo-servico-relatorio-composicao-servico").val();

    // let dataHora = getDataHoraAtual();

    let url = `../../API/RelatorioComposicoesServicoAPI.php?processo_relatorio_composicoes_servico=gerar_relatorio_composicoes_servico&
        valor_codigo_obra=${encodeURIComponent(recebe_codigo_obra)}&valor_nome_unidade_construtiva=${encodeURIComponent(recebe_nome_unidade_construtiva)}&valor_formato_relatorio=${encodeURIComponent(recebe_formato_relatorio)}&valor_codigo_servico=${encodeURIComponent(recebe_codigo_servico)}`;
    window.open(url, "_blank");
});