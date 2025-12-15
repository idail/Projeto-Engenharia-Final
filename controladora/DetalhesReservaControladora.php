<?php
//e verificado se a sessao nao existe e caso nao exista e inicializada
if(!isset($_SESSION))
{
    session_start();
}
require("../modelo/DetalhesReserva.php");
class DetalhesReservaControladora{
    private $detalhes_reserva;

    public function __construct()
    {
        $this->detalhes_reserva = new DetalhesReserva();
    }

    public function cadastrarDetalhesPrincipaisReserva($recebe_registros_detalhes_reserva)
    {
        $this->detalhes_reserva->setRegistros_Detalhes_Reserva($recebe_registros_detalhes_reserva);
        return $this->detalhes_reserva->cadastrarDetalhesPrincipaisReserva();
    }

    public function buscaRegistrosIguaisDetalhesPrincipal()
    {
        return $this->detalhes_reserva->buscaRegistrosIguaisDetalhesPrincipal();
    }

    public function buscaCodigoAuxiliarInsumosDetalhes($recebe_codigo_insumo_registrado)
    {
        $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($recebe_codigo_insumo_registrado);
        $resultado_busca_codigo_auxiliar_insumos_detalhes = $this->detalhes_reserva->buscarCodigoAuxiliarInsumosDetalhesPrecos();
        return $resultado_busca_codigo_auxiliar_insumos_detalhes;
    }

    public function cadastrarInsumosDetalhesReserva($recebe_CodigosAuxDetalhes,$recebe_DescDetalhes,$recebe_MemDescritivo,$recebe_PrecoUnit,$recebe_DataPreco,$codigos_insumos_registrado)
    {
    
        $this->detalhes_reserva->setCodigo_Auxiliar_Reserva($recebe_CodigosAuxDetalhes);
    
        $this->detalhes_reserva->setDescricao_Detalhe_Reserva($recebe_DescDetalhes);

        $this->detalhes_reserva->setMemorial_Descritivo_Reserva($recebe_MemDescritivo);

        $this->detalhes_reserva->setPreco_Unitario_Reserva($recebe_PrecoUnit);

        $this->detalhes_reserva->setData_Preco_Reserva($recebe_DataPreco);

    
        $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($codigos_insumos_registrado);
    
        $resultado_InserirDetalhes = $this->detalhes_reserva->cadastrarDetalhesPrecos();
        return $resultado_InserirDetalhes;
    }

    public function buscarDetalhesInsumosReserva($filtro_D,$busca_D)
    {
        //e verificado se a sessao de insumo e diferente de vazio e sendo entrara no if
        if(!empty($_SESSION["codigo_insumo_inserido_reserva"]))
        {
            
            $this->detalhes_reserva->setFiltro_Insumos_Detalhes_Reserva($filtro_D);
            
            $this->detalhes_reserva->setValor_Filtro_Insumos_Detalhes_Reserva($busca_D);
            
            $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($_SESSION["codigo_insumo_inserido_reserva"]);
            
            $registros_Detalhes = $this->detalhes_reserva->buscarDetalhesInsumosReserva();

            
            if($registros_Detalhes == "SQLSTATE[HY093]: Invalid parameter number: parameter was not defined")
                return "Nenhum registro localizado";
            
            else
                return $registros_Detalhes;
        }else
        {
            //echo json_encode("nenhuma sessao ainda");
        }
    }

    public function visualizaInformacoesDetalhesPrecosReserva($recebe_codigo_insumos_detalhes_precos)
    {
        $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($recebe_codigo_insumos_detalhes_precos);
        $registros_DetalhesPrecos = $this->detalhes_reserva->buscaDetalhesPrecosReserva();
        return $registros_DetalhesPrecos;
    }

    public function buscarDetalhesEspecificosAlteracaoReserva($recebe_codigo_detalhes_insumos)
    {
        $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($recebe_codigo_detalhes_insumos);

        $registros_DetalhesEspecificoAlteracao = $this->detalhes_reserva->buscarDetalhesEspecificoAlteracaoReserva();

        return $registros_DetalhesEspecificoAlteracao;
    }

    public function alterarDetalhePrecoEspecificoReserva($recebeDescricaoDetalhePrecoAlterar,$recebeMemorialDescritivoDetalhePrecoAlterar,
    $recebePrecoUnitarioDetalhePrecoAlterar,$recebeDataDetalhePrecoAlterar,$recebeCodigoDetalhePrecoAlterar)
    {
        $this->detalhes_reserva->setDescricao_Detalhe_Reserva($recebeDescricaoDetalhePrecoAlterar);
        $this->detalhes_reserva->setMemorial_Descritivo_Reserva($recebeMemorialDescritivoDetalhePrecoAlterar);
        $this->detalhes_reserva->setPreco_Unitario_Reserva($recebePrecoUnitarioDetalhePrecoAlterar);
        $this->detalhes_reserva->setData_Preco_Reserva($recebeDataDetalhePrecoAlterar);
        $this->detalhes_reserva->setCodigo_Detalhes_Reserva($recebeCodigoDetalhePrecoAlterar);

        $resultadoDetalhePrecoAlterarEspecifico = $this->detalhes_reserva->alterarDetalheEspecificoReserva();

        return $resultadoDetalhePrecoAlterarEspecifico;
    }

    public function excluirDetalheEspecificoReserva($rece_codigo_detalhe_excluir_especifo)
    {
        $this->detalhes_reserva->setCodigo_Detalhes_Reserva($rece_codigo_detalhe_excluir_especifo);
        $resultadoExcluirDetalheEspecifico = $this->detalhes_reserva->excluirDetalheEspecificoReserva();
        return $resultadoExcluirDetalheEspecifico;
    }

    public function cadastrarDetalhesPrecosNovoAlteracaoReserva($recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao,$recebeDescricaoDetalhesPrecosNovoAlteracao,$recebeMemorialDescritivoDetalhesPrecosNovoAlteracao
    ,$recebePrecoUnitarioDetalhesPrecosNovoAlteracao,$recebeDataDetalhesPrecosNovoAlteracao,$recebeCodigoInsumosNovoAlteracao)
    {
        $this->detalhes_reserva->setCodigo_Auxiliar_Reserva($recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao);
        $this->detalhes_reserva->setDescricao_Detalhe_Reserva($recebeDescricaoDetalhesPrecosNovoAlteracao);
        $this->detalhes_reserva->setMemorial_Descritivo_Reserva($recebeMemorialDescritivoDetalhesPrecosNovoAlteracao);
        $this->detalhes_reserva->setPreco_Unitario_Reserva($recebePrecoUnitarioDetalhesPrecosNovoAlteracao);
        $this->detalhes_reserva->setData_Preco_Reserva($recebeDataDetalhesPrecosNovoAlteracao);
        $this->detalhes_reserva->setCodigo_Insumos_Detalhes_Reserva($recebeCodigoInsumosNovoAlteracao);

        $resultadoInserirDetalhesPrecosNovoAlteracao = $this->detalhes_reserva->cadastrarDetalhesPrecosNovoAlteracaoReserva();

        return $resultadoInserirDetalhesPrecosNovoAlteracao;
    }
}
?>