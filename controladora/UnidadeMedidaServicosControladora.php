<?php
require("../modelo/UnidadeMedidaServicos.php");
class UnidadeMedidaServicosControladora{
    private $unidade_medida_servicos;

    public function __construct()
    {
        $this->unidade_medida_servicos = new UnidadeMedidaServicos();
    }

    public function CadastrarUMS($recebeSUMS,$recebeDUMS)
    {
        $this->unidade_medida_servicos->setSigla_Unidade_Medida_Servicos($recebeSUMS);
        $this->unidade_medida_servicos->setDescricao_Unidade_Medida_Servicos($recebeDUMS);

        $retornoCadastroUMS = $this->unidade_medida_servicos->CadastrarUnidadeMedidasServicos();

        return $retornoCadastroUMS;
    }

    public function VerificaRDUMS($recebeSUMSDuplicidade,$recebeDUMSDuplicidade)
    {
        $this->unidade_medida_servicos->setSigla_Unidade_Medida_Servicos($recebeSUMSDuplicidade);
        $this->unidade_medida_servicos->setDescricao_Unidade_Medida_Servicos($recebeDUMSDuplicidade);

        $retornoVerificaRDUMS = $this->unidade_medida_servicos->VerificaRDUMS();

        return $retornoVerificaRDUMS;
    }

    public function BuscarUMS($recebeFiltroUMS,$recebeValorFUMS)
    {
        $this->unidade_medida_servicos->setFiltro_Unidade_Medida_Servicos($recebeFiltroUMS);
        $this->unidade_medida_servicos->setValor_Filtro_Unidade_Medida_Servicos($recebeValorFUMS);

        $retornoBuscaVUMS = $this->unidade_medida_servicos->BuscarUnidadeMedidasServicos();

        return $retornoBuscaVUMS;
    }

    public function buscarUnidadeMedidaComposicaoEspecifica($recebe_filtro_busca_unidade_medida_composicao_especifica,$recebe_valor_busca_unidade_medida_composicao_especifica)
    {
        $this->unidade_medida_servicos->setFiltro_Unidade_Medida_Servicos($recebe_filtro_busca_unidade_medida_composicao_especifica);
        $this->unidade_medida_servicos->setValor_Filtro_Unidade_Medida_Servicos($recebe_valor_busca_unidade_medida_composicao_especifica);
        return $this->unidade_medida_servicos->buscarUnidadeMedidaComposicaoEspecifica();
    }


    public function buscarUnidadeMedidaServicosPrincipaisCadastramentoUnidadeMedidaServicosPrincipaisReserva()
    {
        return $this->unidade_medida_servicos->buscarUnidadeMedidaServicosPrincipaisCadastramentoUnidadeMedidaServicosPrincipaisReserva();
    }
}
?>