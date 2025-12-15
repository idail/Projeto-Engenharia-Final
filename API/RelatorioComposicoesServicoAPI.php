<?php

require("../controladora/RelatorioComposicoesServicoControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$relatorio_composicoes_servico_controladora =  new RelatorioComposicoesServicoControladora();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $recebe_processo_relatorio_composicoes_servico = $_GET["processo_relatorio_composicoes_servico"];

    if($recebe_processo_relatorio_composicoes_servico === "gerar_relatorio_composicoes_servico")
    {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_codigo_servico = $_GET["valor_codigo_servico"];

        $recebe_formato_relatorio = $_GET["valor_formato_relatorio"];

        if($recebe_formato_relatorio === "pdf")
        {
            $relatorio_composicoes_servico_controladora->gerar_relatorio_composicoes_servicos_obra($recebe_codigo_obra,$recebe_nome_unidade_construtiva,$recebe_codigo_servico);
        }else{
            // $relatorio_curva_abc_insumo->gerar_relatori_curva_abc_insumos_excel($recebe_codigo_obra,$recebe_nome_unidade_construtiva);
        }
    }
}