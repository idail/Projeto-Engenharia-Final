<?php
require("../modelo/Composicao.php");
class ComposicaoControladora{
    private $composicao;

    public function __construct()
    {
        $this->composicao = new Composicao();
    }

    public function CadastrarComposicao($recebeDescricaoC,$recebeUMC,$recebeQuantidadeC,$recebePUC,$recebeTotalC,$recebeDataC,$recebeCodigoCI,$recebeCodigoCS,$recebeCodigoServico)
    {
        $this->composicao->setDescricao_Composicao($recebeDescricaoC);
        $this->composicao->setUnidade_Composicao($recebeUMC);
        $this->composicao->setQuantidade_Composicao($recebeQuantidadeC);
        $this->composicao->setPreco_Unitario_Composicao($recebePUC);
        $this->composicao->setTotal_Composicao($recebeTotalC);
        $this->composicao->setData_Composicao($recebeDataC);

        if(!empty($recebeCodigoCI))
            $this->composicao->setCodigo_Composicao_Insumos($recebeCodigoCI);

        if(!empty($recebeCodigoCS))
            $this->composicao->setCodigo_Composicao_Servicos($recebeCodigoCS);

        $this->composicao->setCodigo_Servicos($recebeCodigoServico);

        $resultadoCadastrarComposicao = $this->composicao->CadastrarComposicao();

        return $resultadoCadastrarComposicao;
    }

    public function cadastrarComposicaoVindaOrcamento($recebe_descricao_composicao,$recebe_sigla_unidade_medida_composicao,$recebe_quantidade_composicao,$recebe_preco_unitario_composicao,$recebe_total_composicao,
    $recebe_data_composicao,$recebe_codigo_composicao_insumos,$recebe_codigo_composicao_servicos,$recebe_codigo_servicos)
    {
        $this->composicao->setDescricao_Composicao($recebe_descricao_composicao);
        $this->composicao->setUnidade_Composicao($recebe_sigla_unidade_medida_composicao);
        $this->composicao->setQuantidade_Composicao($recebe_quantidade_composicao);
        $this->composicao->setPreco_Unitario_Composicao($recebe_preco_unitario_composicao);
        $this->composicao->setTotal_Composicao($recebe_total_composicao);
        
        if(!empty($recebe_data_composicao))
            $this->composicao->setData_Composicao($recebe_data_composicao);

        if(!empty($recebe_codigo_composicao_insumos))
            $this->composicao->setCodigo_Composicao_Insumos($recebe_codigo_composicao_insumos);

        if(!empty($recebe_codigo_composicao_servicos))
            $this->composicao->setCodigo_Composicao_Servicos($recebe_codigo_composicao_servicos);

        $this->composicao->setCodigo_Servicos($recebe_codigo_servicos);

        return $this->composicao->cadastrarComposicaoVindaOrcamento();
    }

    public function BuscarInsumosServicosComposicao($recebeCodigoServicoComposicao)
    {
        $this->composicao->setCodigo_Servicos($recebeCodigoServicoComposicao);

        $resultadoBuscaInsumosServicosComposicao = $this->composicao->BuscaInsumosServicosComposicao();

        return $resultadoBuscaInsumosServicosComposicao;
    }

    public function BuscarServicoVisualizarRegistrosDeOutraComposicao($recebeCodigoServicoVisualizarDetalhesComposicao)
    {
        $this->composicao->setCodigo_Composicao_Servicos($recebeCodigoServicoVisualizarDetalhesComposicao);

        $resultadoDetalhesVisualizarComposicao = $this->composicao->BuscarServicoVisualizarRegistrosDeOutraComposicao();

        return $resultadoDetalhesVisualizarComposicao;
    }

    public function BuscaComposicaoAlteracao($recebeCodigoComposicaoAlteracao,$recebeCodigoInsumoAlteracao,$recebeCodigoServicoAlteracao)
    {
        $this->composicao->setCodigo_Composicao($recebeCodigoComposicaoAlteracao);

        if(!empty($recebeCodigoInsumoAlteracao))
        {
            $this->composicao->setCodigo_Composicao_Insumos($recebeCodigoInsumoAlteracao);
        }else{
            $this->composicao->setCodigo_Composicao_Insumos("");
        }

        if(!empty($recebeCodigoServicoAlteracao))
        {
            $this->composicao->setCodigo_Composicao_Servicos($recebeCodigoServicoAlteracao);
        }else{
            $this->composicao->setCodigo_Composicao_Servicos("");
        }

        $resultadoBuscaComposicaoAlteracao = $this->composicao->BuscaComposicaoInsumoServicoAlteracao();

        return $resultadoBuscaComposicaoAlteracao;
    }

    public function AlterarComposicaoInsumoServicoEspecifico($recebeCodigoComposicaoAlterar,$recebeCodigoInsumoComposicaoAlterar,
    $recebeCodigoServicoComposicaoAlterar,$recebeQuantidadeInsumoComposicaoAlterar,$recebePrecoUnitarioComposicaoAlterar,$recebeTotalComposicaoAlterar,$recebeDataInsumoComposicaoAlterar)
    {
        $this->composicao->setCodigo_Composicao($recebeCodigoComposicaoAlterar);

        if($recebeCodigoInsumoComposicaoAlterar != "")
            $this->composicao->setCodigo_Composicao_Insumos($recebeCodigoInsumoComposicaoAlterar);
        else
            $this->composicao->setCodigo_Composicao_Insumos("");

        if($recebeCodigoServicoComposicaoAlterar != "")
            $this->composicao->setCodigo_Composicao_Servicos($recebeCodigoServicoComposicaoAlterar);
        else
            $this->composicao->setCodigo_Composicao_Servicos("");

        $this->composicao->setQuantidade_Composicao($recebeQuantidadeInsumoComposicaoAlterar);

        $this->composicao->setPreco_Unitario_Composicao($recebePrecoUnitarioComposicaoAlterar);
        
        $this->composicao->setTotal_Composicao($recebeTotalComposicaoAlterar);

        if($recebeDataInsumoComposicaoAlterar != "")
            $this->composicao->setData_Composicao($recebeDataInsumoComposicaoAlterar);

        $resultadoAlterarInsumoServicoComposicao = $this->composicao->AlterarComposicaInsumosServicoEspecifico();

        return $resultadoAlterarInsumoServicoComposicao;
    }

    // public function AlterarComposicaoServicoEspecifico($recebeCodigoComposicaoAlterar,$recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,$recebeTotalComposicaoServicoAlterar)
    // {
    //     $this->composicao->setCodigo_Composicao($recebeCodigoComposicaoAlterar);
    //     $this->composicao->setQuantidade_Composicao($recebeQuantidadeServicoComposicaoAlterar);
    //     $this->composicao->setPreco_Unitario_Composicao($recebePrecoUnitarioServicoComposicaoAlterar);        
    //     $this->composicao->setTotal_Composicao($recebeTotalComposicaoServicoAlterar);

    //     $resultadoAlterarServicoComposicao = $this->composicao->AlterarComposicaInsumosServicoEspecifico();

    //     return $resultadoAlterarServicoComposicao;
    // }

    public function ExcluirComposicaoEspecifico($recebeCodigoComposicaoExcluir)
    {
        $this->composicao->setCodigo_Composicao($recebeCodigoComposicaoExcluir);

        $resultadoExcluirComposicao = $this->composicao->ExcluirComposicaoEspecifico();

        return $resultadoExcluirComposicao;
    }

    public function buscarComposicaoPrincipaisCadastramentoComposicaoPrincipaisReserva()
    {
        return $this->composicao->buscarComposicaoPrincipaisCadastramentoComposicaoPrincipaisReserva();
    }
}   
?>