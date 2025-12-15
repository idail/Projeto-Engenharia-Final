<?php
require("../modelo/UnidadeMedidaServicosReserva.php");
class UnidadeMedidaServicosReservaControladora{
    private $unidade_medida_servicos_reserva;

    public function __construct()
    {
        $this->unidade_medida_servicos_reserva = new UnidadeMedidaServicosReserva();
    }

    public function buscarRegistrosIguaisUnidadeMedidaServicosPrincipais()
    {
        return $this->unidade_medida_servicos_reserva->buscarRegistrosIguaisUnidadeMedidaServicosPrincipais();
    }

    public function cadastrarUnidadeMedidaServicosPrincipaisReserva($recebe_registros_unidade_medida_servicos_principais_reserva)
    {
        $this->unidade_medida_servicos_reserva->setRegistros_Unidade_Medida_Servicos_Reserva($recebe_registros_unidade_medida_servicos_principais_reserva);
        return $this->unidade_medida_servicos_reserva->cadastrarUnidadeMedidaServicosPrincipaisReserva();
    }
}
?>