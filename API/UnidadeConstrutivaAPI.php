<?php

require("../controladora/UnidadeConstrutivaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET , DELETE");

$unidade_construtiva_controladora = new UnidadeConstrutivaControladora();

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_unidade_construtiva = $_POST["processo_unidade_construtiva"];

    if($processo_unidade_construtiva === "inserir_unidade_construtiva")
    {
        $recebeNomeUnidadeConstrutiva =  $_POST["valor_NomeUnidadeConstrutiva"];
        $recebe_numero_repeticoes_unidade_construtiva = $_POST["valor_numero_repeticoes_unidade_construtiva"];
        $recebe_sigla_unidade_medida_unidade_construtiva = $_POST["valor_sigla_unidade_medida_unidade_construtiva"];
        $recebe_descricao_unidade_medida_unidade_construtiva = $_POST["valor_descricao_unidade_medida_unidade_construtiva"];
        $recebeCodigoObra = $_POST["valor_CodigoObra"];

        if(!empty($recebeNomeUnidadeConstrutiva) && !empty($recebe_numero_repeticoes_unidade_construtiva) && !empty($recebe_sigla_unidade_medida_unidade_construtiva)
         && !empty($recebe_descricao_unidade_medida_unidade_construtiva) && !empty($recebeCodigoObra))
        {
            $resultadoVerificaDuplicidadeRegistroUnidadeConstrutiva = $unidade_construtiva_controladora->verificaDuplicidadeRegistroUnidadeConstrutiva($recebeNomeUnidadeConstrutiva);

            if($resultadoVerificaDuplicidadeRegistroUnidadeConstrutiva === "nao localizado")
            {
                $resultadoCadastroUnidadeConstrutiva = $unidade_construtiva_controladora->cadastrarUnidadeConstrutiva($recebeNomeUnidadeConstrutiva,$recebe_numero_repeticoes_unidade_construtiva,
                $recebe_sigla_unidade_medida_unidade_construtiva,$recebe_descricao_unidade_medida_unidade_construtiva,$recebeCodigoObra);
                echo json_encode($resultadoCadastroUnidadeConstrutiva);
            }else{
                echo json_encode("Unidade construtiva reserva já cadastrada");   
            }
        }else{
                echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_unidade_construtiva = $_GET["processo_unidade_construtiva"];
    
    if(!empty($_GET["valor_codigo_obra"]))
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

    if(!empty($_GET["valor_filtro_unidade_construtiva"]))
        $recebe_filtro_unidade_construtiva = $_GET["valor_filtro_unidade_construtiva"];

    if(!empty($_GET["valor_nome_unidade_construtiva"]))
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

    if(!empty($_GET["valor_nome_obra"]))
        $recebe_nome_obra = $_GET["valor_nome_obra"];

    if($processo_unidade_construtiva === "buscar_unidades_construtiva")
    {
        $resultadoBuscarUnidadesConstrutivas = $unidade_construtiva_controladora->buscarUnidadesContrutivas($recebe_codigo_obra,$recebe_filtro_unidade_construtiva,$recebe_nome_unidade_construtiva);
        echo json_encode($resultadoBuscarUnidadesConstrutivas);
    }else if($processo_unidade_construtiva === "buscar_unidade_construtiva_obra")
    {
        $resultadoBuscarUnidadeConstrutivaObra = $unidade_construtiva_controladora->buscarUnidadeConstrutivaObra($recebe_codigo_obra,$recebe_nome_unidade_construtiva,$recebe_nome_obra);
        // $valores = $recebe_codigo_obra. " - ".$recebe_nome_unidade_construtiva." - ".$recebe_nome_obra;
        echo json_encode($resultadoBuscarUnidadeConstrutivaObra);
    }else if($processo_unidade_construtiva === "buscar_unidade_construtiva_cadastramento_unidade_construtiva_reserva")
    {
        $recebe_codigo_unidade_construtiva = $_GET["valor_codigo_unidade_construtiva"];

        $resultado_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva = $unidade_construtiva_controladora->buscarUnidadeConstrutivaCadastramentoUnidadeConstrutivaReserva($recebe_codigo_unidade_construtiva);

        echo json_encode($resultado_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva);
    }
}
?>