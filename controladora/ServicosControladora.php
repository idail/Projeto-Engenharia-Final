<?php
require("../modelo/Servicos.php");
class ServicosControladora{
    private $servicos;

    public function __construct()
    {
        $this->servicos = new Servicos();
    }

    public function CadastrarServicos($recebeCodigoTabelaServicos,$recebeNomeTabelaServicos,$recebeDescricaoServicos,$recebeComplementoServicos,$recebeSinonimoServicos,
    $recebeSiglaUnidadeMedidaServicos,$recebeDescricaoUnidadeMedidaServicos,$recebeNumeroGrupoServicos,$recebeTipoGrupoServicos,$recebeDescritivoServicos,
    $recebeMemorialExecutivoServicos,$recebeCodigoServicosFormulario)
    {
        $this->servicos->setCodigo_Tabela_Servicos($recebeCodigoTabelaServicos);
        $this->servicos->setNome_Tabela_Servicos($recebeNomeTabelaServicos);
        $this->servicos->setDescricao_Servicos($recebeDescricaoServicos);
        $this->servicos->setComplemento_Servicos($recebeComplementoServicos);
        $this->servicos->setSinonimo_Servicos($recebeSinonimoServicos);
        $this->servicos->setSigla_Unidade_Medida_Servicos($recebeSiglaUnidadeMedidaServicos);
        $this->servicos->setDescricao_Unidade_Medida_Servicos($recebeDescricaoUnidadeMedidaServicos);
        $this->servicos->setGrupo_Servicos($recebeNumeroGrupoServicos);
        $this->servicos->setGrupo_Tipo_Servicos($recebeTipoGrupoServicos);
        $this->servicos->setDescritivo_Servicos($recebeDescritivoServicos);
        $this->servicos->setMemorial_Executivo_Servicos($recebeMemorialExecutivoServicos);
        $this->servicos->setCodigo_Servicos_Formulario($recebeCodigoServicosFormulario);

        $resultadoInserirServicos = $this->servicos->CadastrarServicos();

        return $resultadoInserirServicos;
    }

    public function VerificaDuplicidadeRegistroServico($recebeCodigoServicosFormulario)
    {
        $this->servicos->setCodigo_Servicos_Formulario($recebeCodigoServicosFormulario);

        $resultadoVerificaDuplicidadeRegistroServico = $this->servicos->VerificarDuplicidadeRegistroS();

        return $resultadoVerificaDuplicidadeRegistroServico;
    }

    public function excluir_servico($recebe_codigo_servico)
    {
        $this->servicos->setCodigo_Servicos($recebe_codigo_servico);
        return $this->servicos->excluir_servico();
    }

    public function BuscarServicosComposicao($recebe_filtro_selecionado_servico_composicao,$recebe_valor_filtro_selecionado_servico_composicao)
    {
        // if(!empty($recebeCodigoSFC))
        //     $this->servicos->setCodigo_Servicos_Formulario($recebeCodigoSFC);
        // else
        //     $this->servicos->setDescricao_Servicos($recebeDescricaoSC);

        $this->servicos->setFiltro_Servicos($recebe_filtro_selecionado_servico_composicao);
        $this->servicos->setValor_Filtro_Servicos($recebe_valor_filtro_selecionado_servico_composicao);

        $resultadoBuscarServicosC = $this->servicos->BuscarServicosComposicao();

        return $resultadoBuscarServicosC;
    }

    public function buscaServicoComposicaoEspecifica($recebe_filtro_busca_servico_composicao_especifica,$recebe_busca_servico_composicao_especifica)
    {
        $this->servicos->setFiltro_Servicos($recebe_filtro_busca_servico_composicao_especifica);
        $this->servicos->setValor_Filtro_Servicos($recebe_busca_servico_composicao_especifica);
        return $this->servicos->buscaServicoComposicaoEspecifica();
    }

    public function BuscarServico($recebeFiltroServico,$recebeValorBuscaServico,$recebeOrdenacaoServico)
    {
        $this->servicos->setFiltro_Servicos($recebeFiltroServico);
        $this->servicos->setValor_Filtro_Servicos($recebeValorBuscaServico);
        $this->servicos->setValor_Ordenacao_Servicos($recebeOrdenacaoServico);;

        $resultadoBuscaServico = $this->servicos->BuscaServicos();

        return $resultadoBuscaServico;
    }

    public function BuscaServicoEspecifico($recebeCodigoServico)
    {
        $this->servicos->setCodigo_Servicos_Formulario($recebeCodigoServico);
        $resultadoBuscaServico = $this->servicos->BuscaServicosAlteracao();
        return $resultadoBuscaServico;
    }

    public function BuscaServicoOrcamento($recebe_filtro_servico_orcamento,$recebe_valor_filtro_servico_orcamento)
    {
        $this->servicos->setFiltro_Servicos($recebe_filtro_servico_orcamento);
        $this->servicos->setValor_Filtro_Servicos($recebe_valor_filtro_servico_orcamento);
        return $this->servicos->BuscaServicoOrcamento();
    }

    public function buscaServicoComposicaoOrcamento($recebe_filtro_servico_composicao_orcamento,$recebe_busca_servico_composicao_orcamento)
    {
        $this->servicos->setFiltro_Servicos($recebe_filtro_servico_composicao_orcamento);
        $this->servicos->setValor_Filtro_Servicos($recebe_busca_servico_composicao_orcamento);
        return $this->servicos->buscaServicoComposicaoOrcamento();
    }

    public function BuscaServicoDadosFormularioAlteracao($recebeCodigoBuscaServicoDadosFormularioAlteracao)
    {
        $this->servicos->setCodigo_Servicos($recebeCodigoBuscaServicoDadosFormularioAlteracao);
        $resultadoBuscaServicoDadosFormularioAlteracao = $this->servicos->BuscarServicoAlteracaoDadosFormulario();
        return $resultadoBuscaServicoDadosFormularioAlteracao;
    }

    public function AlterarServico($recebeCodigoTabelaServico,$recebeNomeTabelaServico,$recebeDescricaoServico,
    $recebeComplementoServico,$recebeSinonimoServico,$recebeSiglaUnidadeMedidaServico,$recebeDescricaoUnidadeMedidaServico,
    $recebeGrupoServico,$recebeGrupoTipoServico,$recebeDescritivoServico,$recebeMemorialExecutivoServico,$recebeCodigoServico)
    {
        $this->servicos->setCodigo_Tabela_Servicos($recebeCodigoTabelaServico);
        $this->servicos->setNome_Tabela_Servicos($recebeNomeTabelaServico);
        $this->servicos->setDescricao_Servicos($recebeDescricaoServico);
        $this->servicos->setComplemento_Servicos($recebeComplementoServico);
        $this->servicos->setSinonimo_Servicos($recebeSinonimoServico);
        $this->servicos->setSigla_Unidade_Medida_Servicos($recebeSiglaUnidadeMedidaServico);
        $this->servicos->setDescricao_Unidade_Medida_Servicos($recebeDescricaoUnidadeMedidaServico);
        $this->servicos->setGrupo_Servicos($recebeGrupoServico);
        $this->servicos->setGrupo_Tipo_Servicos($recebeGrupoTipoServico);
        $this->servicos->setDescritivo_Servicos($recebeDescritivoServico);
        $this->servicos->setMemorial_Executivo_Servicos($recebeMemorialExecutivoServico);
        $this->servicos->setCodigo_Servicos($recebeCodigoServico);

        $resultadoAlterarServico = $this->servicos->AlterarServico();

        return $resultadoAlterarServico;
    }

    public function buscaPrecoUnitarioServicoOrcamento($recebe_codigo_servicos_orcamento)
    {
        $this->servicos->setCodigo_Servicos_Formulario($recebe_codigo_servicos_orcamento);
        return $this->servicos->buscaPrecoUnitarioServicoOrcamento();
    }

    public function buscarTabelaServicosCadastramentoTabelaReserva($recebe_codigos_servicos_formulario)
    {
        $this->servicos->setCodigo_Servicos_Formulario($recebe_codigos_servicos_formulario);
        return $this->servicos->buscarTabelaServicosCadastramentoTabelaReserva();
    }

    public function buscarServicoPrincipaisCadastramentoServicoPrincipaisReserva()
    {
        return $this->servicos->buscarServicoPrincipaisCadastramentoServicoPrincipaisReserva();
    }
}
?>