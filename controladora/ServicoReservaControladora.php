<?php
require("../modelo/ServicoReserva.php");
class ServicoReservaControladora{
    private $servico_reserva;

    public function __construct()
    {
        $this->servico_reserva = new ServicoReserva();
    }

    public function buscarRegistrosIguaisServicoPrincipais()
    {
        return $this->servico_reserva->buscarRegistrosIguaisServicoPrincipais();
    }

    public function cadastrarServicoPrincipaisReserva($recebe_registros_servico_reserva)
    {
        $this->servico_reserva->setRegistros_Servicos_Reserva($recebe_registros_servico_reserva);
        return $this->servico_reserva->cadastrarServicoPrincipaisReserva();
    }

    public function BuscaServicoOrcamentoServicoReserva($recebe_filtro_servico_orcamento_servico_reserva,$recebe_valor_filtro_servico_orcamento_servico_reserva)
    {
        $this->servico_reserva->setFiltro_Servicos_Reserva($recebe_filtro_servico_orcamento_servico_reserva);
        $this->servico_reserva->setValor_Filtro_Servicos_Reserva($recebe_valor_filtro_servico_orcamento_servico_reserva);
        return $this->servico_reserva->BuscaServicoOrcamentoServicoReserva();
    }

    public function AlterarServicoReserva($recebeCodigoTabelaServico,$recebeNomeTabelaServico,$recebeDescricaoServico,
    $recebeComplementoServico,$recebeSinonimoServico,$recebeSiglaUnidadeMedidaServico,$recebeDescricaoUnidadeMedidaServico,
    $recebeGrupoServico,$recebeGrupoTipoServico,$recebeDescritivoServico,$recebeMemorialExecutivoServico,$recebeCodigoServico)
    {
        $this->servico_reserva->setCodigo_Tabela_Servicos_Reserva($recebeCodigoTabelaServico);
        $this->servico_reserva->setNome_Tabela_Servicos_Reserva($recebeNomeTabelaServico);
        $this->servico_reserva->setDescricao_Servicos_Reserva($recebeDescricaoServico);
        $this->servico_reserva->setComplemento_Servicos_Reserva($recebeComplementoServico);
        $this->servico_reserva->setSinonimo_Servicos_Reserva($recebeSinonimoServico);
        $this->servico_reserva->setSigla_Unidade_Medida_Servicos_Reserva($recebeSiglaUnidadeMedidaServico);
        $this->servico_reserva->setDescricao_Unidade_Medida_Servicos_Reserva($recebeDescricaoUnidadeMedidaServico);
        $this->servico_reserva->setGrupo_Servicos_Reserva($recebeGrupoServico);
        $this->servico_reserva->setGrupo_Tipo_Servicos_Reserva($recebeGrupoTipoServico);
        $this->servico_reserva->setDescritivo_Servicos_Reserva($recebeDescritivoServico);
        $this->servico_reserva->setMemorial_Executivo_Servicos_Reserva($recebeMemorialExecutivoServico);
        $this->servico_reserva->setCodigo_Servicos_Reserva($recebeCodigoServico);

        $resultadoAlterarServico = $this->servico_reserva->AlterarServicoReserva();

        return $resultadoAlterarServico;
    }

    public function BuscaServicoEspecificoReserva($recebeCodigoServico)
    {
        $this->servico_reserva->setCodigo_Servicos_Reserva_Formulario($recebeCodigoServico);
        $resultadoBuscaServicoReserva = $this->servico_reserva->BuscaServicosAlteracaoReserva();
        return $resultadoBuscaServicoReserva;
    }

    public function excluir_servico_reserva($recebe_codigo_servico)
    {
        $this->servico_reserva->setCodigo_Servicos_Reserva($recebe_codigo_servico);
        return $this->servico_reserva->excluir_servico_reserva();
    }

    public function VerificaDuplicidadeRegistroServicoReserva($recebeCodigoServicosFormulario)
    {
        $this->servico_reserva->setCodigo_Servicos_Reserva_Formulario($recebeCodigoServicosFormulario);

        $resultadoVerificaDuplicidadeRegistroServico = $this->servico_reserva->VerificarDuplicidadeRegistroServicosReserva();

        return $resultadoVerificaDuplicidadeRegistroServico;
    }

    public function CadastrarServicosReserva($recebeCodigoTabelaServicos,$recebeNomeTabelaServicos,$recebeDescricaoServicos,$recebeComplementoServicos,$recebeSinonimoServicos,
    $recebeSiglaUnidadeMedidaServicos,$recebeDescricaoUnidadeMedidaServicos,$recebeNumeroGrupoServicos,$recebeTipoGrupoServicos,$recebeDescritivoServicos,
    $recebeMemorialExecutivoServicos,$recebeCodigoServicosFormulario)
    {
        $this->servico_reserva->setCodigo_Tabela_Servicos_Reserva($recebeCodigoTabelaServicos);
        $this->servico_reserva->setNome_Tabela_Servicos_Reserva($recebeNomeTabelaServicos);
        $this->servico_reserva->setDescricao_Servicos_Reserva($recebeDescricaoServicos);
        $this->servico_reserva->setComplemento_Servicos_Reserva($recebeComplementoServicos);
        $this->servico_reserva->setSinonimo_Servicos_Reserva($recebeSinonimoServicos);
        $this->servico_reserva->setSigla_Unidade_Medida_Servicos_Reserva($recebeSiglaUnidadeMedidaServicos);
        $this->servico_reserva->setDescricao_Unidade_Medida_Servicos_Reserva($recebeDescricaoUnidadeMedidaServicos);
        $this->servico_reserva->setGrupo_Servicos_Reserva($recebeNumeroGrupoServicos);
        $this->servico_reserva->setGrupo_Tipo_Servicos_Reserva($recebeTipoGrupoServicos);
        $this->servico_reserva->setDescritivo_Servicos_Reserva($recebeDescritivoServicos);
        $this->servico_reserva->setMemorial_Executivo_Servicos_Reserva($recebeMemorialExecutivoServicos);
        $this->servico_reserva->setCodigo_Servicos_Reserva_Formulario($recebeCodigoServicosFormulario);

        $resultadoInserirServicos = $this->servico_reserva->CadastrarServicosReserva();

        return $resultadoInserirServicos;
    }

    public function BuscarServicoReserva($recebeFiltroServico,$recebeValorBuscaServico,$recebeOrdenacaoServico)
    {
        $this->servico_reserva->setFiltro_Servicos_Reserva($recebeFiltroServico);
        $this->servico_reserva->setValor_Filtro_Servicos_Reserva($recebeValorBuscaServico);
        $this->servico_reserva->setValor_Ordenacao_Servicos_Reserva($recebeOrdenacaoServico);;

        $resultadoBuscaServico = $this->servico_reserva->BuscaServicosReserva();

        return $resultadoBuscaServico;
    }

    public function BuscaServicoDadosFormularioAlteracaoReserva($recebeCodigoBuscaServicoDadosFormularioAlteracao)
    {
        $this->servico_reserva->setCodigo_Servicos_Reserva($recebeCodigoBuscaServicoDadosFormularioAlteracao);
        $resultadoBuscaServicoDadosFormularioAlteracao = $this->servico_reserva->BuscarServicoAlteracaoDadosFormularioReserva();
        return $resultadoBuscaServicoDadosFormularioAlteracao;
    }

    public function BuscarServicosReservaChecagemAtualizacaoRevit(array $recebe_codigos_servicos_reserva)
    {
        $this->servico_reserva->setCodigo_Servicos_Reserva_Atualizacao_Revit($recebe_codigos_servicos_reserva);
        $resultado_busca_servicos_reserva = $this->servico_reserva->BuscarServicosReservaChecagemAtualizacaoRevit();
        return $resultado_busca_servicos_reserva;
    }
}
?>