<?php
require("../controladora/UnidadeMedidaReservaControladora.php");
header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$unidade_medida_insumos_reserva_controladora = new UnidadeMedidaReservaControladora();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $processo_unidade_medida_insumos_reserva = $_POST["processo_unidade_medida_insumos_reserva"];

    if ($processo_unidade_medida_insumos_reserva === "inserir_unidade_medida__principal_reserva") {
        $recebe_registros_unidade_medida_insumos_reserva = $_POST["valor_registros_unidade_medida_insumos_reserva"];

        $resultado_cadastrar_unidade_medida_insumos_reserva = $unidade_medida_insumos_reserva_controladora->cadastrarUnidadeMedidaPrincipaisReserva($recebe_registros_unidade_medida_insumos_reserva);

        echo json_encode($resultado_cadastrar_unidade_medida_insumos_reserva);
    } else if ($processo_unidade_medida_insumos_reserva === "inserir_unidade_medida_insumos_reserva") {
        $recebe_SiglaUM = htmlspecialchars($_POST["valor_SiglaUM"], ENT_QUOTES);

        $recebe_DescUM = htmlspecialchars($_POST["valor_DescUM"], ENT_QUOTES);


        if (!empty($recebe_SiglaUM) && !empty($recebe_DescUM)) {


            $resultado_VerificaRDUM = $unidade_medida_insumos_reserva_controladora->verificaRegistroDuplicadoUnidadeMedidaInsumosReserva($recebe_SiglaUM, $recebe_DescUM);

            if ($resultado_VerificaRDUM) {
                echo json_encode("Sigla da unidade de medida e descricao da unidade de medida ja cadastrados");
            } else {

                $resultado_InserirUM = $unidade_medida_insumos_reserva_controladora->inserirUnidadeMedidaInsumosReserva($recebe_SiglaUM, $recebe_DescUM);

                echo json_encode($resultado_InserirUM);
            }
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_unidade_medida_insumos_reserva = $_GET["processo_unidade_medida_insumos_reserva"];

    if ($processo_unidade_medida_insumos_reserva === "buscar_unidade_medida_insumos_reserva") {
        $resultado_buscar_unidade_medida_insumos_reserva = $unidade_medida_insumos_reserva_controladora->buscarRegistrosIguaisUnidadeMedidaInsumosPrincipais();
        echo json_encode($resultado_buscar_unidade_medida_insumos_reserva);
    } else if ($processo_unidade_medida_insumos_reserva === "BuscarUnidadeMedidaInsumoReserva") {
        $valor_filtro_unidade_medida_reserva = $_GET["valor_FiltroUnidadeM"];

        $busca_unidade_medida_reserva = $_GET["valor_BuscaUnidadeM"];

        $resultado_busca_unidade_medida_reserva =
            $unidade_medida_insumos_reserva_controladora->buscar_UnidadeMedidaReserva($valor_filtro_unidade_medida_reserva, $busca_unidade_medida_reserva);

        echo json_encode($resultado_busca_unidade_medida_reserva);
    }
}
?>