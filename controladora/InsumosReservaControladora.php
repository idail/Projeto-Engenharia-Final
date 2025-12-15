<?php
require("../modelo/InsumosReserva.php");
class InsumosReservaControladora{
    private $insumos_reserva;

    public function __construct()
    {
        $this->insumos_reserva = new InsumosReserva();
    }

    public function cadastrarInsumoReserva($recebe_registros_insumos_reserva)
    {
        $this->insumos_reserva->setRegistros_Insumos_Tabela_Principal($recebe_registros_insumos_reserva);
        return $this->insumos_reserva->cadastrarInsumoReserva();
    }

    public function cadastrarInsumosReserva($recebe_NInsumos,$recebe_DTabela,$recebe_CodigoInsumoFormulario,$recebe_DescInsumo,$recebe_SinonimoInsumo,$recebe_NumeroGInsumo,
    $recebe_NomeGInsumo,$recebe_SiglaUM,$recebe_DescUMInsumo,$recebePrecoInsumo,$recebe_tipo_do_insumo)
    {
        
        $this->insumos_reserva->setCodigo_Tabela_Insumo_Reserva($recebe_NInsumos);
        
        $this->insumos_reserva->setNome_Tabela_Insumo_Reserva($recebe_DTabela);
        
        $this->insumos_reserva->setCodigo_Insumo_Reserva_Formulario($recebe_CodigoInsumoFormulario);
        
        $this->insumos_reserva->setDescricao_Insumo_Reserva($recebe_DescInsumo);
        
        $this->insumos_reserva->setSinonimo_Insumo_Reserva($recebe_SinonimoInsumo);
        
        $this->insumos_reserva->setGrupo_Insumo_Reserva($recebe_NumeroGInsumo);
        
        $this->insumos_reserva->setTipo_Insumo_Reserva($recebe_NomeGInsumo);
        
        $this->insumos_reserva->setSigla_Unidade_Medida_Insumo_Reserva($recebe_SiglaUM);
        
        $this->insumos_reserva->setDescricao_Unidade_Medida_Insumo_Reserva($recebe_DescUMInsumo);
        
        $this->insumos_reserva->setPreco_Insumo_Reserva($recebePrecoInsumo);

        $this->insumos_reserva->setTipo_Insumo_Reserva($recebe_tipo_do_insumo);
        
        $resultado_InserirInsumo = $this->insumos_reserva->cadastrarInsumosReserva();
        
        return $resultado_InserirInsumo;
    }

    public function verificaDuplicidadeRegistroInsumoReserva($recebe_codigo_insumos_formulario)
    {
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo codigo insumos formulario o valor informado
        $this->insumos_reserva->setCodigo_Insumo_Reserva_Formulario($recebe_codigo_insumos_formulario);
        //e declarada a variavel $resultado_VerificaDRI que ira receber o retorno do metodo verificaDRI
        $resultado_VerificaDRI = $this->insumos_reserva->verificaDuplicidadeRegistroInsumoReserva();
        //e retornado o valor da variavel $resultado_VerificaDRI para a api insumosapi
        return $resultado_VerificaDRI;
    }

    public function buscaRegistrosIguaisInsumosPrincipal()
    {
        return $this->insumos_reserva->buscaRegistrosIguaisInsumosPrincipal();
    }

    public function BuscarInsumoComposicaoOrcamentoReserva($recebe_filtro_busca_insumo_composicao_orcamento,$recebe_valor_busca_insumo_composicao_orcamento)
    {
        $this->insumos_reserva->setFiltro_Insumos_Reserva($recebe_filtro_busca_insumo_composicao_orcamento);
        $this->insumos_reserva->setValor_Filtro_Insumos_Reserva($recebe_valor_busca_insumo_composicao_orcamento);

        return $this->insumos_reserva->BuscarInsumoComposicaoOrcamentoReserva();
    }

    public function excluirInsumosReserva($recebe_codigo_insumo_excluir)
    {
        $this->insumos_reserva->setCodigo_Insumo_Reserva($recebe_codigo_insumo_excluir);
        $resultado_ExcluirInsumo = $this->insumos_reserva->excluirInsumoReserva();

        return $resultado_ExcluirInsumo;
    }

    public function consultarInsumosReserva($recebe_filtro_selecionado_insumo,$recebe_valor_filtro_selecionado_insumo,$recebe_ordenacao_insumo)
    {
        $this->insumos_reserva->setFiltro_Insumos_Reserva($recebe_filtro_selecionado_insumo);
        $this->insumos_reserva->setValor_Filtro_Insumos_Reserva($recebe_valor_filtro_selecionado_insumo);
        $this->insumos_reserva->setValor_Ordenacao_Insumos_Reserva($recebe_ordenacao_insumo);

        $resultado_ConsultarInsumos = $this->insumos_reserva->buscarInsumosReserva();
        return $resultado_ConsultarInsumos;
    }

    public function visualizaInformacoesInsumoReserva($recebe_codigo_insumo)
    {
        $this->insumos_reserva->setCodigo_Insumo_Reserva($recebe_codigo_insumo);
        $resultado_VisualizaInformacoesInsumo = $this->insumos_reserva->visualizaInformacoesInsumoReserva();

        return $resultado_VisualizaInformacoesInsumo;
    }

    public function buscaInsumoEspecificoBuscaInsumoAlteracaoReserva($recebe_CodigoBuscaInsumoAlteracao)
    {
        $this->insumos_reserva->setCodigo_Insumo_Reserva_Formulario($recebe_CodigoBuscaInsumoAlteracao);
        $resultado_BuscaInsumoEspecificoAlteracao = $this->insumos_reserva->buscaInsumoEspecificoAlteracaoReserva();

        return $resultado_BuscaInsumoEspecificoAlteracao;
    }

    public function alterarInsumosReserva($recebeCodigoTabelaInsumos,$recebeNomeTabelaInsumos,$recebeDescricaoInsumos,$recebeSinonimoInsumos,$recebeNumeroGrupoInsumos,$recebeNomeGrupoInsumos,
    $recebeSiglaUMInsumos,$recebeDescricaoUMInsumos,$recebePrecoInsumo,$recebeCodigoInsumosFormulario,$recebeCodigoInsumo)
    {
        $this->insumos_reserva->setCodigo_Tabela_Insumo_Reserva($recebeCodigoTabelaInsumos);
        $this->insumos_reserva->setNome_Tabela_Insumo_Reserva($recebeNomeTabelaInsumos);
        $this->insumos_reserva->setDescricao_Insumo_Reserva($recebeDescricaoInsumos);
        $this->insumos_reserva->setSinonimo_Insumo_Reserva($recebeSinonimoInsumos);
        $this->insumos_reserva->setGrupo_Insumo_Reserva($recebeNumeroGrupoInsumos);
        $this->insumos_reserva->setTipo_Insumo_Reserva($recebeNomeGrupoInsumos);
        $this->insumos_reserva->setSigla_Unidade_Medida_Insumo_Reserva($recebeSiglaUMInsumos);
        $this->insumos_reserva->setDescricao_Unidade_Medida_Insumo_Reserva($recebeDescricaoUMInsumos);
        $this->insumos_reserva->setPreco_Insumo_Reserva($recebePrecoInsumo);
        // $this->insumos_reserva->setTipo_Insumo_Reserva($recebeTipoDoInsumo);
        $this->insumos_reserva->setCodigo_Insumo_Reserva_Formulario($recebeCodigoInsumosFormulario);
        $this->insumos_reserva->setCodigo_Insumo_Reserva($recebeCodigoInsumo);

        $resultadoAlterarInsumo = $this->insumos_reserva->alterarInsumoReserva();

        return $resultadoAlterarInsumo;
    }
}
?>