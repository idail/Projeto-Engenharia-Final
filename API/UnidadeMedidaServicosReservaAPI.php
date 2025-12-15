<?php
require("../controladora/UnidadeMedidaServicosReservaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$unidade_medida_servicos_reserva_controladora = new UnidadeMedidaServicosReservaControladora();
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_unidade_medida_servicos_reserva = $_POST["processo_unidade_medida_servicos_reserva"];

    if($processo_unidade_medida_servicos_reserva === "inserir_unidade_medida_servicos_reserva")
    {
        $recebe_registros_unidade_medida_servicos_reserva = $_POST["valor_registros_unidade_medida_servicos_reserva"];

        $resultado_cadastrar_unidade_medida_servicos_reserva = $unidade_medida_servicos_reserva_controladora->cadastrarUnidadeMedidaServicosPrincipaisReserva($recebe_registros_unidade_medida_servicos_reserva);

        echo json_encode($resultado_cadastrar_unidade_medida_servicos_reserva);
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_unidade_medida_servicos_reserva = $_GET["processo_unidade_medida_servicos_reserva"];

    if($processo_unidade_medida_servicos_reserva === "buscar_unidade_medida_servicos_reserva")
    {
        $resultado_buscar_unidade_medida_servicos_reserva = $unidade_medida_servicos_reserva_controladora->buscarRegistrosIguaisUnidadeMedidaServicosPrincipais();
        echo json_encode($resultado_buscar_unidade_medida_servicos_reserva);
    }
}
?>