<?php
require("../modelo/UnidadeMedidaInsumosReserva.php");
class UnidadeMedidaReservaControladora{
    private $unidade_medida_insumos_reserva;

    public function __construct()
    {
        $this->unidade_medida_insumos_reserva = new UnidadeMedidaInsumosReserva();
    }

    public function buscarRegistrosIguaisUnidadeMedidaInsumosPrincipais()
    {
        return $this->unidade_medida_insumos_reserva->buscarRegistrosIguaisUnidadeMedidaInsumosPrincipais();
    }

    public function cadastrarUnidadeMedidaPrincipaisReserva($recebe_registros_unidade_medida_insumos_principais_reserva)
    {
        $this->unidade_medida_insumos_reserva->setRegistros_Unidade_Medida_Insumos_Reserva($recebe_registros_unidade_medida_insumos_principais_reserva);
        return $this->unidade_medida_insumos_reserva->cadastrarUnidadeMedidaPrincipaisReserva();
    }

    public function verificaRegistroDuplicadoUnidadeMedidaInsumosReserva($recebe_unidade_medida,$recebe_descricao_unidade_medida)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo sigla unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setSigla_Unidade_Medida_Insumos_Reserva($recebe_unidade_medida);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo descricao unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setDescricao_Unidade_Medida_Insumos_Reserva($recebe_descricao_unidade_medida);
        //declarada a variavel $resultado_VerificaRDUM que ira receber o valor do metodo verificaRDUM
        $resultado_VerificaRDUM = $this->unidade_medida_insumos_reserva->verificaRegistroDuplicadoUnidadeMedidaInsumosReserva();
        //retornado o valor da variavel $resultado_VerificaRDUM
        return $resultado_VerificaRDUM;
    }

    public function inserirUnidadeMedidaInsumosReserva($siglaum,$descum)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo sigla unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setSigla_Unidade_Medida_Insumos_Reserva($siglaum);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo descricao unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setDescricao_Unidade_Medida_Insumos_Reserva($descum);
        //e declarada a variavel $retorno_InserirUM que ira receber o retorno do cadastro da unidade de medida do metodo cadastrar_UnidadeMedida
        $retorno_InserirUM = $this->unidade_medida_insumos_reserva->cadastrarUnidadeMedidaInsumosReserva();
        //e verificado se a variavel $retorno_InserirUM e diferente de vazio e sendo entrara no if
        if(!empty($retorno_InserirUM))
        //e retornado o valor da variavel $retorno_InserirUM para a unidademedidaapi
            return $retorno_InserirUM;
    }

    public function buscar_UnidadeMedidaReserva($filtro_selecionado_um_reserva,$busca_um_insumos_reserva)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo filtro unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setFiltro_Unidade_Medida_Reserva($filtro_selecionado_um_reserva);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo valor filtro unidade de medida o valor informado
        $this->unidade_medida_insumos_reserva->setValor_Filtro_Unidade_Medida_Reserva($busca_um_insumos_reserva);
        //e declarada a variavel $registros_UMInsumos que ira receber o retorno da busca de unidade de medidas do metodo buscar_UnidadeMedida
        return $this->unidade_medida_insumos_reserva->buscar_UnidadeMedidaReserva();
        //e verificado se o valor da variavel $registros_UMInsumos e diferente de vazio e sendo entrara no if
        // if(!empty($registros_UMInsumos))
        // //e retornado o valor da variavel $registros_UMInsumos para a unidademedidaapi
        //     return $registros_UMInsumos;
    }
}
?>