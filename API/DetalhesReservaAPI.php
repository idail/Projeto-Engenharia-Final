<?php
if (!isset($_SESSION)) {
    session_start();
}
require("../controladora/DetalhesReservaControladora.php");

header("Access-Control-Allow-Methods: POST, GET, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

$detalhes_insumos_reserva_controladora = new DetalhesReservaControladora();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $processo_detalhes_insumos_reserva = $_POST["processo_detalhes_insumos_reserva"];

    if ($processo_detalhes_insumos_reserva === "inserir_detalhes_principal_insumos_reserva") {
        $recebe_registros_detalhes_insumos_reserva = $_POST["valor_registros_detalhes_insumos_reserva"];

        $resultado_cadastrar_detalhes_insumos_reserva = $detalhes_insumos_reserva_controladora->cadastrarDetalhesPrincipaisReserva($recebe_registros_detalhes_insumos_reserva);

        echo json_encode($resultado_cadastrar_detalhes_insumos_reserva);
    } else if ($processo_detalhes_insumos_reserva === "inserir_detalhes_insumos_reserva") {
        $recebe_CodigosAuxDetalhes = $_POST["valores_CodAuxDOrdenado"];

        $recebe_DescDetalhes = $_POST["valores_DescDetalhes"];

        $recebe_CodIR = $_SESSION["codigo_insumo_inserido_reserva"];

        $recebe_MemDescritivo = $_POST["valores_MemDescritivo"];

        $recebe_PrecoUnit = $_POST["valores_PrecoUnit"];


        $recebe_DataPreco = $_POST["valores_DataPreco"];

        $recebe_CodigoIF = $_POST["valores_CodigoIF"];

        if (!empty($recebe_CodigosAuxDetalhes) && !empty($recebe_DescDetalhes) && !empty($recebe_CodIR) && !empty($recebe_MemDescritivo) && !empty($recebe_PrecoUnit) && !empty($recebe_DataPreco)) {
            $resultado_inserir_detalhes_insumos_reserva = $detalhes_insumos_reserva_controladora->cadastrarInsumosDetalhesReserva($recebe_CodigosAuxDetalhes, $recebe_DescDetalhes, $recebe_MemDescritivo, $recebe_PrecoUnit, $recebe_DataPreco, $recebe_CodigoIF);


            if (!empty($resultado_inserir_detalhes_insumos_reserva))

                echo json_encode($resultado_inserir_detalhes_insumos_reserva);
        }
    }else if($processo_detalhes_insumos_reserva === "alterar_detalhes_insumos_especificos_reserva")
    {
        if($_POST["valor_metodo"] === "PUT")
            {
                $recebeDescricaoDetalhePrecoAlterarEspecifico = $_POST["valores_DescricaoDetalhesPrecosAlterarEspecifico"];
                $recebeMemorialDescritivoDetalhePrecoAlterarEspecifico = $_POST["valores_MemDescritivoDetalhesPrecosAlterarEspecifico"];
                $recebePrecoUnitarioDetalhePrecoAlterarEspecifico = $_POST["valores_PrecoUnitarioDetalhesPrecosAlterarEspecifico"];
                $recebeDataDetalhePrecoAlterarEspecifico = $_POST["valores_DataDetalhesPrecosAlterarEspecifico"];
                $recebeCodigoDetalheprecoAlterarEspecifico = $_POST["valores_CodigoDetalhesPrecoAlterarEspecifico"];

                $resultadoAlterarDetalhePrecoEspecifico = $detalhes_insumos_reserva_controladora->alterarDetalhePrecoEspecificoReserva($recebeDescricaoDetalhePrecoAlterarEspecifico,$recebeMemorialDescritivoDetalhePrecoAlterarEspecifico,
                $recebePrecoUnitarioDetalhePrecoAlterarEspecifico,$recebeDataDetalhePrecoAlterarEspecifico,$recebeCodigoDetalheprecoAlterarEspecifico);

                echo json_encode($resultadoAlterarDetalhePrecoEspecifico);
            }
    }else if($processo_detalhes_insumos_reserva === "excluir_detalhes_insumos_reserva")
    {
        $recebe_codigo_detalhe_insumo_reserva_excluir = $_POST["valor_codigo_detalhe_especifico_excluir"];

        $resultado_excluir_insumo_reserva = $detalhes_insumos_reserva_controladora->excluirDetalheEspecificoReserva($recebe_codigo_detalhe_insumo_reserva_excluir);

        echo json_encode($resultado_excluir_insumo_reserva);
    }else if($processo_detalhes_insumos_reserva === "InserirNovosDetalhesPrecosAlteracaoReserva")
    {
            $recebe_CodigoAuxDetalhesPrecosNovoAlteracao = $_POST["valores_CodAuxDetalhesPrecosNovoAlteracao"];
            $recebe_DescricaoDetalhesPrecosNovoAlteracao = $_POST["valores_DescricaoDetalhesPrecosNovoAlteracao"];
            $recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao = $_POST["valores_MemDescritivoDetalhesPrecosNovoAlteracao"];
            $recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao = $_POST["valores_PrecoUnitarioDetalhesPrecosNovoAlteracao"];
            $recebe_DataDetalhesPrecosNovoAlteracao = $_POST["valores_DataDetalhesPrecosNovoAlteracao"];
            $recebe_CodigoInsumosNovoAlteracao = $_POST["valores_CodigoInsumosNovoAlteracao"];
            
            if (
                !empty($recebe_CodigoAuxDetalhesPrecosNovoAlteracao) && !empty($recebe_DescricaoDetalhesPrecosNovoAlteracao) && !empty($recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao)
                && !empty($recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao) && !empty($recebe_DataDetalhesPrecosNovoAlteracao) && !empty($recebe_CodigoInsumosNovoAlteracao)
            ) {

                // $quantidade_registros_alteracao = count($recebe_CodigoAuxDetalhesPrecosNovoAlteracao);

                // for ($i=0; $i < $quantidade_registros_alteracao; $i++)
                // { 
                //     array_push($codigos_detalhes_precos_insumos_alteracao,$recebe_CodigoAuxDetalhesPrecosNovoAlteracao);
                // }

                

                $resultadoinserirDetalhesPrecosNovoAlteracao = $detalhes_insumos_reserva_controladora->cadastrarDetalhesPrecosNovoAlteracaoReserva($recebe_CodigoAuxDetalhesPrecosNovoAlteracao,
                $recebe_DescricaoDetalhesPrecosNovoAlteracao
                ,$recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao,$recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao,$recebe_DataDetalhesPrecosNovoAlteracao,$recebe_CodigoInsumosNovoAlteracao);

                if(!empty($resultadoinserirDetalhesPrecosNovoAlteracao))
                    echo json_encode($resultadoinserirDetalhesPrecosNovoAlteracao);
            } else {
                echo json_encode("Favor verificar os campos preenchidos");
            }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_detalhes_insumos_reserva = $_GET["processo_detalhes_insumos_reserva"];

    if ($processo_detalhes_insumos_reserva === "buscar_detalhes_insumos_reserva") {
        $resultado_buscar_detalhes_insumos_reserva = $detalhes_insumos_reserva_controladora->buscaRegistrosIguaisDetalhesPrincipal();
        echo json_encode($resultado_buscar_detalhes_insumos_reserva);
    } else if ($processo_detalhes_insumos_reserva === "busca_codigo_auxiliar_insumos_detalhes_reserva") {
        $recebe_codigo_insumo_registrado = $_GET["valor_codigo_insumo_registro"];

        $resultado_busca_codigo_auxiliar_insumo_detalhes = $detalhes_insumos_reserva_controladora->buscaCodigoAuxiliarInsumosDetalhes($recebe_codigo_insumo_registrado);

        echo json_encode($resultado_busca_codigo_auxiliar_insumo_detalhes);
    } else if ($processo_detalhes_insumos_reserva === "buscar_detalhes_insumos_especifico_reserva") {

        $recebe_FiltroD = htmlspecialchars($_GET["valor_FiltroD"], ENT_QUOTES);

        $recebe_BuscaD = htmlspecialchars($_GET["valor_BuscaD"], ENT_QUOTES);

        $resultado_BuscaDetalhes = $detalhes_insumos_reserva_controladora->buscarDetalhesInsumosReserva($recebe_FiltroD, $recebe_BuscaD);

        echo json_encode($resultado_BuscaDetalhes);
    } else if ($processo_detalhes_insumos_reserva === "visualiza_informacoes_detalhes_precos_reserva") {
        $recebe_codigo_insumos_precos = $_GET["valor_codigo_precos"];

        $registros_DetalhesPrecos = $detalhes_insumos_reserva_controladora->visualizaInformacoesDetalhesPrecosReserva($recebe_codigo_insumos_precos);

        echo json_encode($registros_DetalhesPrecos);
    } else if ($processo_detalhes_insumos_reserva === "buscar_detalhes_insumos_alteracao_reserva") {
        $recebe_codigo_insumos_detalhes = $_GET["valor_codigo_busca_detalhes_alteracao"];

        $resultado_BuscaDetalhesEspecificosAlteracao = $detalhes_insumos_reserva_controladora->buscarDetalhesEspecificosAlteracaoReserva($recebe_codigo_insumos_detalhes);

        echo json_encode($resultado_BuscaDetalhesEspecificosAlteracao);
    }
}
// if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
//     $recebe_ProcessoDetalhes = json_decode(file_get_contents("php://input"), true);

//     if ($recebe_ProcessoDetalhes['processo_detalhes_reserva'] === "excluir_detalhes_insumos_reserva") {
//         $resultadoExcluirDetalheEspecifico = $detalhes_insumos_reserva_controladora->excluirDetalheEspecificoReserva(
//             $recebe_ProcessoDetalhes['valor_codigo_detalhe_especifico_excluir']
//         );
//         echo json_encode($resultadoExcluirDetalheEspecifico);
//     }
// }
?>