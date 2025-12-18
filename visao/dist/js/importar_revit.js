$(document).ready(function (e) {
    let recebe_url_atual_importar_revit = window.location.href;

    if (recebe_url_atual_importar_revit === "https://idailneto.com.br/engenharia/visao/template/importar_revit") {
        $("#exibi-mensagem-importacao-revit-realizada").hide();
        $("#exibi-mensagem-erro-importacao-revit").hide();
        $("#exibi-mensagem-erro-buscar-orcamento-importacao-revit").hide();
        $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-orcamento-importar-revit").hide();
    }
});

let recebe_codigo_obra_busca_servicos;
let recebe_nome_unidade_construtiva_busca_servicos;

$('#botao-importar-revit').on('click', function () {
    debugger;
    var fileInput = $('#arquivo-revit')[0];
    var file = fileInput.files[0];

    if (!file) {
        alert('Selecione um arquivo.');
        return;
    }

    var reader = new FileReader();
    reader.onload = async function (e) {
        var text = e.target.result;
        var linhas = text.split(/\r?\n/).filter(function (l) { return l.trim() !== ''; });

        var dados = linhas.map(function (linha) {
            var colunas = linha.replace(/"/g, '').split(';');
            return {
                bloco: colunas[0] || '',
                categoria: colunas[1] || '',
                subcategoria: colunas[2] || '',
                codigo: colunas[3] || '',
                descricao: colunas[4] || '',
                quantidade: parseFloat(colunas[5].replace(',', '.')) || 0
            };
        });

        recebe_codigo_obra_busca_servicos = $("#codigo-obra-importar-revit").val();

        recebe_nome_unidade_construtiva_busca_servicos = $("#nome-unidade-construtiva-importar-revit").val();

        let recebe_registros_servicos_orcamento_reserva = await buscar_servicos_orcamento_reserva();

        console.log("registros servicos", recebe_registros_servicos_orcamento_reserva);

        console.log("dados do revit", dados);

        let servicos = recebe_registros_servicos_orcamento_reserva
            .map(item => item.codigo_servicos_composicao_orcamento_reserva)
            .filter(codigo => codigo !== null)
            .filter((codigo, index, array) => array.indexOf(codigo) === index);

        console.log(servicos);

        $.ajax({
            url: "../../API/ServicosReservaAPI.php",
            type: "get",
            dataType: "json",
            data: {
                processo_servico_reserva: "busca_servicos_reserva_checagem_atualizacao_revit",
                valor_codigos_servicos_reserva:servicos
            },
            success: function (retorno_registro_reserva) {
                debugger;

                // resolve a promise retornando o resultado
                console.log(retorno_registro_reserva);
            },
            error: function (xhr, status, error) {
                console.log(error);
            }
        });


        //console.log('Dados importados do Revit:', dados);

        // Enviar via AJAX para PHP
        // $.ajax({
        //     url: '../../API/ImportacaoRevitAPI.php',
        //     type: 'POST',
        //     dataType: 'json',
        //     contentType: 'application/json',
        //     data: JSON.stringify({
        //         processo_importar_revit: "importar_quantitativos_revit",
        //         dados_quantitativos: dados
        //     }),
        //     success: function (retorno) {
        //         debugger;
        //         console.log('Resultado do PHP:', retorno);
        //         alert('Importação processada. Veja console para detalhes.');
        //     },
        //     error: function (err) {
        //         console.error('Erro:', err);
        //         alert('Ocorreu um erro na importação.');
        //     }
        // });
    };

    reader.readAsText(file);
});

function buscar_servicos_orcamento_reserva() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "../../API/OrcamentoAPI.php",
            type: "get",
            dataType: "json",
            data: {
                processo_orcamento: "buscar_servicos_orcamento_reserva",
                valor_booleano_controle_registro_reserva:
                    true,
                valor_codigo_obra_busca_servicos_orcamento:
                    recebe_codigo_obra_busca_servicos,
                valor_nome_unidade_construtiva_busca_servicos_orcamento:
                    recebe_nome_unidade_construtiva_busca_servicos,
            },
            success: function (retorno_registro_reserva) {
                debugger;

                // resolve a promise retornando o resultado
                resolve(retorno_registro_reserva);
            },
            error: function (xhr, status, error) {
                reject(error);
            }
        });
    });
}
