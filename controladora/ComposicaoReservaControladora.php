<?php
require("../modelo/ComposicaoReserva.php");
class ComposicaoReservaControladora{
    private $composicao_reserva;

    public function __construct()
    {
        $this->composicao_reserva = new ComposicaoReserva();
    }

    public function buscarRegistrosIguaisComposicaoPrincipais()
    {
        return $this->composicao_reserva->buscarRegistrosIguaisComposicaoPrincipais();
    }

    public function cadastrarComposicaoPrincipaisReserva($recebe_registros_composicao_reserva)
    {
        $this->composicao_reserva->setRegistros_Composicao_Reserva($recebe_registros_composicao_reserva);
        return $this->composicao_reserva->cadastrarComposicaoPrincipaisReserva();
    }

    public function BuscarInsumosServicosComposicaoReserva($recebeCodigoServicoComposicao)
    {
        $this->composicao_reserva->setCodigo_Servicos_Reserva($recebeCodigoServicoComposicao);

        $resultadoBuscaInsumosServicosComposicaoReserva = $this->composicao_reserva->BuscaInsumosServicosComposicaoReserva();

        return $resultadoBuscaInsumosServicosComposicaoReserva;
    }

    public function cadastrarComposicaoVindaOrcamentoReserva($recebe_descricao_composicao,$recebe_sigla_unidade_medida_composicao,$recebe_quantidade_composicao,
    $recebe_preco_unitario_composicao,$recebe_total_composicao,
    $recebe_data_composicao,$recebe_codigo_composicao_insumos,$recebe_codigo_composicao_servicos,$recebe_codigo_servicos)
    {
        $this->composicao_reserva->setDescricao_Composicao_Reserva($recebe_descricao_composicao);
        $this->composicao_reserva->setUnidade_Composicao_Reserva($recebe_sigla_unidade_medida_composicao);
        $this->composicao_reserva->setQuantidade_Composicao_Reserva($recebe_quantidade_composicao);
        $this->composicao_reserva->setPreco_Unitario_Composicao_Reserva($recebe_preco_unitario_composicao);
        $this->composicao_reserva->setTotal_Composicao_Reserva($recebe_total_composicao);
        
        if(!empty($recebe_data_composicao))
            $this->composicao_reserva->setData_Composicao_Reserva($recebe_data_composicao);

        if(!empty($recebe_codigo_composicao_insumos))
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva($recebe_codigo_composicao_insumos);

        if(!empty($recebe_codigo_composicao_servicos))
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva($recebe_codigo_composicao_servicos);

        $this->composicao_reserva->setCodigo_Servicos_Reserva($recebe_codigo_servicos);

        return $this->composicao_reserva->cadastrarComposicaoVindaOrcamentoReserva();
    }

    public function BuscaComposicaoAlteracaoReserva($recebeCodigoComposicaoAlteracao,$recebeCodigoInsumoAlteracao,$recebeCodigoServicoAlteracao)
    {
        $this->composicao_reserva->setCodigo_Composicao_Reserva($recebeCodigoComposicaoAlteracao);

        if(!empty($recebeCodigoInsumoAlteracao))
        {
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva($recebeCodigoInsumoAlteracao);
        }else{
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva("");
        }

        if(!empty($recebeCodigoServicoAlteracao))
        {
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva($recebeCodigoServicoAlteracao);
        }else{
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva("");
        }

        $resultadoBuscaComposicaoAlteracao = $this->composicao_reserva->BuscaComposicaoInsumoServicoAlteracaoReserva();

        return $resultadoBuscaComposicaoAlteracao;
    }

    public function AlterarComposicaoInsumoServicoEspecificoReserva($recebeCodigoComposicaoAlterar,$recebeCodigoInsumoComposicaoAlterar,
    $recebeCodigoServicoComposicaoAlterar,$recebeQuantidadeInsumoComposicaoAlterar,$recebePrecoUnitarioComposicaoAlterar,$recebeTotalComposicaoAlterar,$recebeDataInsumoComposicaoAlterar)
    {
        $this->composicao_reserva->setCodigo_Composicao_Reserva($recebeCodigoComposicaoAlterar);

        if($recebeCodigoInsumoComposicaoAlterar != "")
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva($recebeCodigoInsumoComposicaoAlterar);
        else
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva("");

        if($recebeCodigoServicoComposicaoAlterar != "")
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva($recebeCodigoServicoComposicaoAlterar);
        else
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva("");

        $this->composicao_reserva->setQuantidade_Composicao_Reserva($recebeQuantidadeInsumoComposicaoAlterar);

        $this->composicao_reserva->setPreco_Unitario_Composicao_Reserva($recebePrecoUnitarioComposicaoAlterar);
        
        $this->composicao_reserva->setTotal_Composicao_Reserva($recebeTotalComposicaoAlterar);

        if($recebeDataInsumoComposicaoAlterar != "")
            $this->composicao_reserva->setData_Composicao_Reserva($recebeDataInsumoComposicaoAlterar);

        $resultadoAlterarInsumoServicoComposicao = $this->composicao_reserva->AlterarComposicaInsumosServicoEspecificoReserva();

        return $resultadoAlterarInsumoServicoComposicao;
    }

    public function BuscarServicoVisualizarRegistrosDeOutraComposicaoReserva($recebeCodigoServicoVisualizarDetalhesComposicao)
    {
        $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva($recebeCodigoServicoVisualizarDetalhesComposicao);

        $resultadoDetalhesVisualizarComposicaoReserva = $this->composicao_reserva->BuscarServicoVisualizarRegistrosDeOutraComposicaoReserva();

        return $resultadoDetalhesVisualizarComposicaoReserva;
    }

    public function CadastrarComposicaoReserva($recebeDescricaoC,$recebeUMC,$recebeQuantidadeC,$recebePUC,$recebeTotalC,$recebeDataC,$recebeCodigoCI,$recebeCodigoCS,$recebeCodigoServico)
    {
        $this->composicao_reserva->setDescricao_Composicao_Reserva($recebeDescricaoC);
        $this->composicao_reserva->setUnidade_Composicao_Reserva($recebeUMC);
        $this->composicao_reserva->setQuantidade_Composicao_Reserva($recebeQuantidadeC);
        $this->composicao_reserva->setPreco_Unitario_Composicao_Reserva($recebePUC);
        $this->composicao_reserva->setTotal_Composicao_Reserva($recebeTotalC);
        $this->composicao_reserva->setData_Composicao_Reserva($recebeDataC);

        if(!empty($recebeCodigoCI))
            $this->composicao_reserva->setCodigo_Composicao_Insumos_Reserva($recebeCodigoCI);

        if(!empty($recebeCodigoCS))
            $this->composicao_reserva->setCodigo_Composicao_Servicos_Reserva($recebeCodigoCS);

        $this->composicao_reserva->setCodigo_Servicos_Reserva($recebeCodigoServico);

        $resultadoCadastrarComposicao = $this->composicao_reserva->CadastrarComposicaoReserva();

        return $resultadoCadastrarComposicao;
    }

    public function ExcluirComposicaoEspecificoReserva($recebeCodigoComposicaoExcluir)
    {
        $this->composicao_reserva->setCodigo_Composicao_Reserva($recebeCodigoComposicaoExcluir);

        $resultadoExcluirComposicao = $this->composicao_reserva->ExcluirComposicaoEspecificoReserva();

        return $resultadoExcluirComposicao;
    }
}
?>