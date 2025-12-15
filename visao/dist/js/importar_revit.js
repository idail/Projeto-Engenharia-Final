$(document).ready(function (e) {
    let recebe_url_atual_importar_revit = window.location.href;

    if(recebe_url_atual_importar_revit === "https://idailneto.com.br/engenharia/visao/template/importar_revit")
    {
        $("#exibi-mensagem-importacao-revit-realizada").hide();
        $("#exibi-mensagem-erro-importacao-revit").hide();
        $("#exibi-mensagem-erro-buscar-orcamento-importacao-revit").hide();
        $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-orcamento-importar-revit").hide();
    }
});

$('#botao-importar-revit').on('click', function() {
    debugger;
    var fileInput = $('#arquivo-revit')[0];
    var file = fileInput.files[0];

    if (!file) {
        alert('Selecione um arquivo.');
        return;
    }

    var reader = new FileReader();
    reader.onload = function(e) {
        var text = e.target.result;
        var linhas = text.split(/\r?\n/).filter(function(l) { return l.trim() !== ''; });

        var dados = linhas.map(function(linha) {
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

        //console.log('Dados importados do Revit:', dados);

        // Enviar via AJAX para PHP
        $.ajax({
            url: '../../API/ImportacaoRevitAPI.php',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify({
                processo_importar_revit: "importar_quantitativos_revit",
                dados_quantitativos: dados
            }),
            success: function(retorno) {
                debugger;
                console.log('Resultado do PHP:', retorno);
                alert('Importação processada. Veja console para detalhes.');
            },
            error: function(err) {
                console.error('Erro:', err);
                alert('Ocorreu um erro na importação.');
            }
        });
    };

    reader.readAsText(file);
});