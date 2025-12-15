<?php

require("../controladora/RelatorioEmissaoOrcamentoControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$relatorio_emissao_orcamento_controladora = new RelatorioEmissaoOrcamentoControladora();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $recebe_processo_relatorio_emissao_orcamento = $_GET["processo_relatorio_emissao_orcamento"];

    if ($recebe_processo_relatorio_emissao_orcamento === "gerar_relatorio_emissao_orcamento_analitico") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_data_hora = $_GET["valor_data_hora"];

        $recebe_formato_relatorio = $_GET["valor_formato_relatorio"];

        if ($recebe_formato_relatorio === "pdf") {
            $relatorio_emissao_orcamento_controladora->gerar_relatorio_emissao_orcamento_analitico($recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_data_hora);
        } else {
            $relatorio_emissao_orcamento_controladora->gerar_relatorio_emissao_orcamento_analitico_xls($recebe_codigo_obra,$recebe_nome_unidade_construtiva,$recebe_data_hora);
        }
    } else if ($recebe_processo_relatorio_emissao_orcamento === "gerar_relatorio_emissao_orcamento_sintetico") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_data_hora = $_GET["valor_data_hora"];

        $recebe_formato_relatorio = $_GET["valor_formato_relatorio"];

        if($recebe_formato_relatorio === "pdf")
        {
            $relatorio_emissao_orcamento_controladora->gerar_relatorio_emissao_orcamento_sintetico($recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_data_hora);
        }else{
            $relatorio_emissao_orcamento_controladora->gerar_relatorio_emissao_orcamento_sintetico_xls($recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_data_hora);
        }
    }
}
?>