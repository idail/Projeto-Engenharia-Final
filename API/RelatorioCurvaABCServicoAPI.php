<?php

require("../controladora/RelatorioCurvaABCServicoControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$relatorio_curva_abc_servico =  new RelatorioCurvaABCServicoControladora();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $recebe_processo_relatorio_curva_abc_servico = $_GET["processo_relatorio_curva_abc_servico"];

    if ($recebe_processo_relatorio_curva_abc_servico === "gerar_relatorio_curva_abc_servico") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_formato_relatorio = $_GET["valor_formato_relatorio"];

        if ($recebe_formato_relatorio === "pdf") {
            $relatorio_curva_abc_servico->gerar_relatorio_curva_abc_servicos($recebe_codigo_obra, $recebe_nome_unidade_construtiva);
        } else {
            $relatorio_curva_abc_servico->gerar_relatorio_curva_abc_servicos_excel($recebe_codigo_obra, $recebe_nome_unidade_construtiva);
        }
    }
}
?>