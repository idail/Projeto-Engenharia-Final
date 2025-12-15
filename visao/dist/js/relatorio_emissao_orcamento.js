$(document).ready(function () {
    $("#exibi-mensagem-falha-busca-obras-relatorio-emissao-orcamento").hide();
    $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").hide();
});

$(document).on("click", "#exibe-modal-busca-obra-relatorio-emissao-orcamento", function (e) {
    e.preventDefault();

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

            $("#exibi-obras-relatorio-emissao-orcamento").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-emissao-orcamento");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_emissao_orcamento' id='valor-obra' value='" +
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

                $("#exibi-obras-relatorio-emissao-orcamento").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-emissao-orcamento").html("");
                $("#exibi-obras-relatorio-emissao-orcamento").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-emissao-orcamento").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-emissao-orcamento").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-emissao-orcamento").fadeOut(4000);
        },
    });

    $("#modal-exibi-obra-relatorio-emissao-orcamento").modal("show");
});

function selecionarCheckboxObraRelatorioEmissaoOrcamento(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_obra_relatorio_emissao_orcamento']"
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
    "input[name='valor_obra_relatorio_emissao_orcamento']",
    function () {
        selecionarCheckboxObraRelatorioEmissaoOrcamento(this);
    }
);

$("#filtrar-obra-relatorio-emissao-orcamento").click(function (e) {
    e.preventDefault();

    debugger;

    let recebe_filtro_selecionado_busca_obra_relatorio_emissao_orcamento = $("#filtro-selecionado-obra-relatorio-emissao-orcamento").val();

    let recebe_valor_busca_obra_relatorio_emissao_orcamento = $("#busca-obra-relatorio-emissao-orcamento").val();

    if (recebe_filtro_selecionado_busca_obra_relatorio_emissao_orcamento === "todos") {
        recebe_valor_busca_obra_relatorio_emissao_orcamento = "todos";
    }

    $.ajax({
        url: "../../API/ObraAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_obra: "BuscarObraOrcamento",
            valor_FiltroBuscaObraOrcamento: recebe_filtro_selecionado_busca_obra_relatorio_emissao_orcamento,
            valor_ValorFiltroBuscaObraOrcamento: recebe_valor_busca_obra_relatorio_emissao_orcamento,
        },
        success: function (retorno_obra) {
            debugger;

            $("#exibi-obras-relatorio-emissao-orcamento").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-emissao-orcamento");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_emissao_orcamento' id='valor-obra' value='" +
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

                $("#exibi-obras-relatorio-emissao-orcamento").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-emissao-orcamento").html("");
                $("#exibi-obras-relatorio-emissao-orcamento").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-emissao-orcamento").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-emissao-orcamento").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-emissao-orcamento").fadeOut(4000);
        },
    });
});

let valores_obra_relatorio_emissao_orcamento;

$("#selecao-obra-relatorio-emissao-orcamento").click(function (e) {
    e.preventDefault();

    debugger;

    $('input[name="valor_obra_relatorio_emissao_orcamento"]:checked').each(function () {
        valores_obra_relatorio_emissao_orcamento = this.value.split("-");

        $(valores_obra_relatorio_emissao_orcamento).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-obra-relatorio-emissao-orcamento").val(valor);
            } else {
                $("#nome-obra-relatorio-emissao-orcamento").val(valor);
            }
        });

        $("#modal-exibi-obra-relatorio-emissao-orcamento").modal("toggle");
    });
});

$(document).on("click", "#exibe-modal-busca-unidade-construtiva-obra-relatorio-emissao-orcamento", function (e) {
    e.preventDefault();

    let recebe_codigo_obra_relatorio_emissao_orcamento = $("#codigo-obra-relatorio-emissao-orcamento").val();

    $.ajax({
        url: "../../API/UnidadeConstrutivaAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_unidade_construtiva: "buscar_unidades_construtiva",
            valor_filtro_unidade_construtiva: "todos",
            valor_nome_unidade_construtiva: "todos",
            valor_codigo_obra: recebe_codigo_obra_relatorio_emissao_orcamento,
        },
        success: function (retorno_unidade_construtiva) {
            debugger;

            recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento = document.querySelector(
                "#exibi-unidade-construtiva-relatorio-emissao-orcamento"
            );

            if (retorno_unidade_construtiva.length > 0) {
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").html("");

                for (
                    let unidades_construtivas = 0;
                    unidades_construtivas < retorno_unidade_construtiva.length;
                    unidades_construtivas++
                ) {
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_unidade_construtiva_relatorio_emissao_orcamento' id='valor-obra' value='" +
                        retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva +
                        " - " +
                        retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva +
                        "'></td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva + "</td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva + "</td>" +
                        "</tr>";
                }
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").append(
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento
                );

                $("#modal-exibi-unidade-construtiva-relatorio-emissao-orcamento").modal("show");
            } else {
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").html("");
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").append(
                    "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").html(
                "Falha ao buscar unidades construtivas:" + error
            );
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").show();
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").fadeOut(4000);
        },
    });
});

function selecionarCheckboxUnidadeConstrutivaRelatorioEmissaoOrcamento(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_unidade_construtiva_relatorio_emissao_orcamento']"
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
    "input[name='valor_unidade_construtiva_relatorio_emissao_orcamento']",
    function () {
        selecionarCheckboxUnidadeConstrutivaRelatorioEmissaoOrcamento(this);
    }
);

$("#filtrar-unidade-construtiva-relatorio-emissao-orcamento").click(function (e) {
    e.preventDefault();

    debugger;

    let recebe_filtro_unidade_contrutiva_relatorio_emissao_orcamento = $("#filtro-selecionado-unidade-construtiva-relatorio-emissao-orcamento").val();

    let recebe_valor_busca_unidade_construtiva_relatorio_emissao_orcamento = $("#busca-unidade-construtiva-relatorio-emissao-orcamento").val();

    let recebe_codigo_obra_relatorio_emissao_orcamento = $("#codigo-obra-relatorio-emissao-orcamento").val();


    if (recebe_filtro_unidade_contrutiva_relatorio_emissao_orcamento === "todos") {
        recebe_valor_busca_unidade_construtiva_relatorio_emissao_orcamento = "todos";
    }

    $.ajax({
        url: "../../API/UnidadeConstrutivaAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_unidade_construtiva: "buscar_unidades_construtiva",
            valor_filtro_unidade_construtiva: recebe_filtro_unidade_contrutiva_relatorio_emissao_orcamento,
            valor_nome_unidade_construtiva: recebe_valor_busca_unidade_construtiva_relatorio_emissao_orcamento,
            valor_codigo_obra: recebe_codigo_obra_relatorio_emissao_orcamento,
        },
        success: function (retorno_unidade_construtiva) {
            debugger;

            recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento = document.querySelector(
                "#exibi-unidade-construtiva-relatorio-emissao-orcamento"
            );

            if (retorno_unidade_construtiva.length > 0) {
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").html("");

                for (
                    let unidades_construtivas = 0;
                    unidades_construtivas < retorno_unidade_construtiva.length;
                    unidades_construtivas++
                ) {
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_unidade_construtiva_relatorio_emissao_orcamento' id='valor-obra' value='" +
                        retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva +
                        " - " +
                        retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva +
                        "'></td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva + "</td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva + "</td>" +
                        "</tr>";
                }
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").append(
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento
                );

                $("#modal-exibi-unidade-construtiva-relatorio-emissao-orcamento").modal("show");
            } else {
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").html("");
                $("#exibi-unidade-construtiva-relatorio-emissao-orcamento").append(
                    "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").html(
                "Falha ao buscar unidades construtivas:" + error
            );
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").show();
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-emissao-orcamento").fadeOut(4000);
        },
    });
});

let valores_unidade_construtiva_relatorio_emissao_orcamento;

$("#selecao-unidade-construtiva-relatorio-emissao-orcamento").click(function (e) {
    e.preventDefault();

    debugger;

    $('input[name="valor_unidade_construtiva_relatorio_emissao_orcamento"]:checked').each(function () {
        valores_unidade_construtiva_relatorio_emissao_orcamento = this.value.split("-");

        $(valores_unidade_construtiva_relatorio_emissao_orcamento).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-unidade-construtiva-relatorio-emissao-orcamento").val(valor);
            } else {
                $("#nome-unidade-construtiva-relatorio-emissao-orcamento").val(valor);
            }
        });

        $("#modal-exibi-unidade-construtiva-relatorio-emissao-orcamento").modal("toggle");
    });
});

$("#gerar-relatorio-emissao-orcamento").click(function (e) {
    debugger;

    let recebe_codigo_obra = $("#codigo-obra-relatorio-emissao-orcamento").val();

    let recebe_nome_unidade_construtiva = $("#nome-unidade-construtiva-relatorio-emissao-orcamento").val().trim();

    let recebe_tipo_relatorio_emissao_orcamento = $("#tipo-relatorio-emissao-orcamentos").val();

    let recebe_formato_relatorio_emissao_orcamento = $("#formato-relatorio-emissao-orcamentos").val();

    let dataHora = getDataHoraAtual();

    if (recebe_tipo_relatorio_emissao_orcamento === "sintetico") {
        let url = `../../API/RelatorioEmissaoOrcamentoAPI.php?processo_relatorio_emissao_orcamento=gerar_relatorio_emissao_orcamento_sintetico&
        valor_codigo_obra=${encodeURIComponent(recebe_codigo_obra)}&valor_nome_unidade_construtiva=${encodeURIComponent(recebe_nome_unidade_construtiva)}&valor_data_hora=${encodeURIComponent(dataHora)}&valor_formato_relatorio=${encodeURIComponent(recebe_formato_relatorio_emissao_orcamento)}`;
        window.open(url, "_blank");
    } else {
        let url = `../../API/RelatorioEmissaoOrcamentoAPI.php?processo_relatorio_emissao_orcamento=gerar_relatorio_emissao_orcamento_analitico&
        valor_codigo_obra=${encodeURIComponent(recebe_codigo_obra)}&valor_nome_unidade_construtiva=${encodeURIComponent(recebe_nome_unidade_construtiva)}&valor_data_hora=${encodeURIComponent(dataHora)}&valor_formato_relatorio=${encodeURIComponent(recebe_formato_relatorio_emissao_orcamento)}`;
        window.open(url, "_blank");
    }
});

function getDataHoraAtual() {
    const agora = new Date();
    const dia = String(agora.getDate()).padStart(2, '0');
    const mes = String(agora.getMonth() + 1).padStart(2, '0'); // meses começam do 0
    const ano = agora.getFullYear();
    const hora = String(agora.getHours()).padStart(2, '0');
    const minuto = String(agora.getMinutes()).padStart(2, '0');
    const segundo = String(agora.getSeconds()).padStart(2, '0');

    return `${dia}/${mes}/${ano} ${hora}:${minuto}:${segundo}`;
}
