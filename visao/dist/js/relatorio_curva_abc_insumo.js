$(document).ready(function () {
    $("#exibi-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").hide();
    $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").hide();
});

$(document).on("click", "#exibe-modal-busca-obra-relatorio-curva-abc-insumo", function (e) {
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

            $("#exibi-obras-relatorio-curva-abc-insumo").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-curva-abc-insumo");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_curva_abc_insumo' id='valor-obra' value='" +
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

                $("#exibi-obras-relatorio-curva-abc-insumo").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-curva-abc-insumo").html("");
                $("#exibi-obras-relatorio-curva-abc-insumo").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").fadeOut(4000);
        },
    });

    $("#modal-exibi-obra-relatorio-curva-abc-insumo").modal("show");
});

function selecionarCheckboxObraRelatorioCurvaABCInsumo(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_obra_relatorio_curva_abc_insumo']"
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
    "input[name='valor_obra_relatorio_curva_abc_insumo']",
    function () {
        selecionarCheckboxObraRelatorioCurvaABCInsumo(this);
    }
);

$(document).on("click", "#filtro-selecionado-obra-relatorio-curva-abc-insumo", function (e) {
    e.preventDefault();

    let recebe_filtro_selecionado_busca_obra_relatorio_curva_abc_insumo = $("#filtro-selecionado-obra-relatorio-curva-abc-insumo").val();

    let recebe_valor_busca_obra_relatorio_curva_abc_insumo = $("#busca-obra-relatorio-curva-abc-insumo").val();

    if (recebe_filtro_selecionado_busca_obra_relatorio_curva_abc_insumo === "todos") {
        recebe_valor_busca_obra_relatorio_curva_abc_insumo = "todos";
    }

    $.ajax({
        url: "../../API/ObraAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_obra: "BuscarObraOrcamento",
            valor_FiltroBuscaObraOrcamento: recebe_filtro_selecionado_busca_obra_relatorio_curva_abc_insumo,
            valor_ValorFiltroBuscaObraOrcamento: recebe_valor_busca_obra_relatorio_curva_abc_insumo,
        },
        success: function (retorno_obra) {
            debugger;

            $("#exibi-obras-relatorio-curva-abc-insumo").html("");
            let recebe_tabela_obra_relatorio_emissao_orcamento = document.querySelector("exibi-obras-relatorio-curva-abc-insumo");
            if (retorno_obra.length > 0) {
                for (let indice = 0; indice < retorno_obra.length; indice++) {
                    recebe_tabela_obra_relatorio_emissao_orcamento +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_obra_relatorio_curva_abc_insumo' id='valor-obra' value='" +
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

                $("#exibi-obras-relatorio-curva-abc-insumo").append(recebe_tabela_obra_relatorio_emissao_orcamento);
            } else {
                $("#exibi-obras-relatorio-curva-abc-insumo").html("");
                $("#exibi-obras-relatorio-curva-abc-insumo").append("Nenhum registro encontrado");
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").html(
                "Falha ao buscar obra:" + error
            );
            $("#exibi-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").show();
            $("#exibi-mensagem-falha-busca-obras-relatorio-curva-abc-insumo").fadeOut(4000);
        },
    });

    $("#modal-exibi-obra-relatorio-curva-abc-insumo").modal("show");
});

let valores_obra_relatorio_curva_abc_insumo;

$("#selecao-obra-relatorio-curva-abc-insumo").click(function (e) {
    e.preventDefault();

    debugger;

    $('input[name="valor_obra_relatorio_curva_abc_insumo"]:checked').each(function () {
        valores_obra_relatorio_curva_abc_insumo = this.value.split("-");

        $(valores_obra_relatorio_curva_abc_insumo).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-obra-relatorio-curva-abc-insumo").val(valor);
            } else {
                $("#nome-obra-relatorio-curva-abc-insumo").val(valor);
            }
        });

        $("#modal-exibi-obra-relatorio-curva-abc-insumo").modal("toggle");
    });
});

$(document).on("click", "#exibe-modal-busca-unidade-construtiva-obra-relatorio-curva-abc-insumo", function (e) {
    e.preventDefault();

    let recebe_codigo_obra_relatorio_curva_abc_insumo = $("#codigo-obra-relatorio-curva-abc-insumo").val();

    $.ajax({
        url: "../../API/UnidadeConstrutivaAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_unidade_construtiva: "buscar_unidades_construtiva",
            valor_filtro_unidade_construtiva: "todos",
            valor_nome_unidade_construtiva: "todos",
            valor_codigo_obra: recebe_codigo_obra_relatorio_curva_abc_insumo,
        },
        success: function (retorno_unidade_construtiva) {
            debugger;

            recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento = document.querySelector(
                "#exibi-unidade-construtiva-relatorio-curva-abc-insumo"
            );

            if (retorno_unidade_construtiva.length > 0) {
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").html("");

                for (
                    let unidades_construtivas = 0;
                    unidades_construtivas < retorno_unidade_construtiva.length;
                    unidades_construtivas++
                ) {
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_unidade_construtiva_relatorio_curva_abc_insumo' id='valor-obra' value='" +
                        retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva +
                        " - " +
                        retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva +
                        "'></td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva + "</td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva + "</td>" +
                        "</tr>";
                }
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").append(
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento
                );

                $("#modal-exibi-unidade-construtiva-relatorio-curva-abc-insumo").modal("show");
            } else {
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").html("");
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").append(
                    "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").html(
                "Falha ao buscar unidades construtivas:" + error
            );
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").show();
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").fadeOut(4000);
        },
    });
});

function selecionarCheckboxUnidadeConstrutivaRelatorioCurvaABCInsumo(checkboxSelecionado) {
    debugger;
    // Obtém todos os checkboxes na tabela
    let checkboxes = document.querySelectorAll(
        "input[name='valor_unidade_construtiva_relatorio_curva_abc_insumo']"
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
    "input[name='valor_unidade_construtiva_relatorio_curva_abc_insumo']",
    function () {
        selecionarCheckboxUnidadeConstrutivaRelatorioCurvaABCInsumo(this);
    }
);

$("#filtrar-unidade-construtiva-relatorio-curva-abc-insumo").click(function (e) {
    e.preventDefault();

    debugger;

    let recebe_filtro_unidade_contrutiva_relatorio_curva_abc_insumo = $("#filtro-selecionado-unidade-construtiva-relatorio-curva-abc-insumo").val();

    let recebe_valor_busca_unidade_construtiva_relatorio_curva_abc_insumo = $("#busca-unidade-construtiva-relatorio-curva-abc-insumo").val();

    let recebe_codigo_obra_relatorio_curva_abc_insumo = $("#codigo-obra-relatorio-curva-abc-insumo").val();


    if (recebe_filtro_unidade_contrutiva_relatorio_curva_abc_insumo === "todos") {
        recebe_valor_busca_unidade_construtiva_relatorio_curva_abc_insumo = "todos";
    }

    $.ajax({
        url: "../../API/UnidadeConstrutivaAPI.php",
        type: "get",
        dataType: "json",
        data: {
            processo_unidade_construtiva: "buscar_unidades_construtiva",
            valor_filtro_unidade_construtiva: recebe_filtro_unidade_contrutiva_relatorio_curva_abc_insumo,
            valor_nome_unidade_construtiva: recebe_valor_busca_unidade_construtiva_relatorio_curva_abc_insumo,
            valor_codigo_obra: recebe_codigo_obra_relatorio_curva_abc_insumo,
        },
        success: function (retorno_unidade_construtiva) {
            debugger;

            recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento = document.querySelector(
                "#exibi-unidade-construtiva-relatorio-curva-abc-insumo"
            );

            if (retorno_unidade_construtiva.length > 0) {
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").html("");

                for (
                    let unidades_construtivas = 0;
                    unidades_construtivas < retorno_unidade_construtiva.length;
                    unidades_construtivas++
                ) {
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento.innerHTML +=
                        "<tr>" +
                        "<td><input type='checkbox' name='valor_unidade_construtiva_relatorio_curva_abc_insumo' id='valor-obra' value='" +
                        retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva +
                        " - " +
                        retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva +
                        "'></td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].codigo_unidade_construtiva + "</td>" +
                        "<td>" + retorno_unidade_construtiva[unidades_construtivas].nome_unidade_construtiva + "</td>" +
                        "</tr>";
                }
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").append(
                    recebe_tabela_unidade_construtiva_relatorio_emissao_orcamento
                );

                $("#modal-exibi-unidade-construtiva-relatorio-curva-abc-insumo").modal("show");
            } else {
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").html("");
                $("#exibi-unidade-construtiva-relatorio-curva-abc-insumo").append(
                    "<td colspan='10' class='text-center'>Nenhum registro localizado</td>"
                );
            }
        },
        error: function (xhr, status, error) {
            $("#corpo-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").html(
                "Falha ao buscar unidades construtivas:" + error
            );
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").show();
            $("#exibi-mensagem-falha-busca-unidade-construtiva-relatorio-curva-abc-insumo").fadeOut(4000);
        },
    });
});

let valores_unidade_construtiva_relatorio_curva_abc_insumo;

$("#selecao-unidade-construtiva-relatorio-curva-abc-insumo").click(function (e) {
    e.preventDefault();

    debugger;

    $('input[name="valor_unidade_construtiva_relatorio_curva_abc_insumo"]:checked').each(function () {
        valores_unidade_construtiva_relatorio_curva_abc_insumo = this.value.split("-");

        $(valores_unidade_construtiva_relatorio_curva_abc_insumo).each(function (indice, valor) {
            debugger;
            if (indice === 0) {
                $("#codigo-unidade-construtiva-relatorio-curva-abc-insumo").val(valor);
            } else {
                $("#nome-unidade-construtiva-relatorio-curva-abc-insumo").val(valor);
            }
        });

        $("#modal-exibi-unidade-construtiva-relatorio-curva-abc-insumo").modal("toggle");
    });
});

$("#gerar-relatorio-curva-abc-insumo").click(function (e) {
    debugger;

    let recebe_codigo_obra = $("#codigo-obra-relatorio-curva-abc-insumo").val();

    let recebe_nome_unidade_construtiva = $("#nome-unidade-construtiva-relatorio-curva-abc-insumo").val().trim();

    // let recebe_tipo_relatorio_emissao_orcamento = $("#tipo-relatorio-emissao-orcamentos").val();

    let recebe_formato_relatorio_emissao_orcamento = $("#formato-relatorio-curva-abc-insumo").val();

    // let dataHora = getDataHoraAtual();

    let url = `../../API/RelatorioCurvaABCInsumoAPI.php?processo_relatorio_curva_abc_insumo=gerar_relatorio_curva_abc_insumo&
        valor_codigo_obra=${encodeURIComponent(recebe_codigo_obra)}&valor_nome_unidade_construtiva=${encodeURIComponent(recebe_nome_unidade_construtiva)}&valor_formato_relatorio=${encodeURIComponent(recebe_formato_relatorio_emissao_orcamento)}`;
    window.open(url, "_blank");
});