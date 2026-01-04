<?php
require("../modelo/Orcamento.php");
class OrcamentoControladora
{
    private $orcamento;

    public function __construct()
    {
        $this->orcamento = new Orcamento();
    }

    public function buscaOrcamentos($recebe_nome_unidade_construtiva, $recebe_codigo_obra, $recebe_booleano_controle_registro_reserva, $recebe_descricao_orcamento)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setDescricao_Orcamento($recebe_descricao_orcamento);
        return $this->orcamento->buscaOrcamentos();
    }

    public function buscarOrcamentoReservaAtualizacaoOrcamento($recebe_nome_unidade_construtiva, $recebe_codigo_obra, $recebe_booleano_controle_registro_reserva)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        return $this->orcamento->buscarOrcamentoReservaAtualizacaoOrcamento();
    }

    public function buscar_servicos_orcamento_reserva(bool $recebe_booleano_controle_registro_reserva,$recebe_codigo_obra,$recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscar_servicos_orcamento_reserva();
    }

    public function buscarOrcamentosPorUnidades(
        $recebe_nome_unidade_construtiva,
        $recebe_codigo_obra
    ) {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);

        return $this->orcamento->getCodigosOrcamentoPorUnidades();
    }

    public function buscarOrcamentosReservaPorUnidades(
        $recebe_nome_unidade_construtiva,
        $recebe_codigo_obra
    ) {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);

        return $this->orcamento->getOrcamentosReservaPorUnidade();
    }

    public function getOrcamentosReservaPorUnidadeChecagemRepopularOrcamentoReserva($recebe_nome_unidade_construtiva,$recebe_codigo_obra)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        return $this->orcamento->getOrcamentosReservaPorUnidadeChecagemRepopularOrcamentoReserva();
    }


    // public function excluirOrcamentosAntesDaAtualizacao($recebe_nome_unidade_construtiva, $recebe_codigo_obra)
    // {
    //     $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
    //     $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
    //     return $this->orcamento->excluirOrcamentosAntesDaAtualizacao();
    // }

    public function excluirOrcamentosAntesDaAtualizacao($recebe_codigo_obra, array $recebe_codigos_orcamento_reserva)
    {
        // Código da obra
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);

        // Lista de códigos dos orçamentos reserva selecionados
        $this->orcamento->setCodigo_Orcamento_Excluir_Registros_Orcamento_Principal($recebe_codigos_orcamento_reserva);

        // Executa exclusão controlada
        return $this->orcamento->excluirOrcamentosAntesDaAtualizacao();
    }



    public function cadastrarOrcamentoReservaNoOrcamentoPrincipal($recebe_registros_orcamento_atualiza_orcamento_principal)
    {
        $this->orcamento->setRegistros_Orcamento_Reserva_Gravar_Orcamento_Principal($recebe_registros_orcamento_atualiza_orcamento_principal);
        return $this->orcamento->cadastrarOrcamentoReservaNoOrcamentoPrincipal();
    }

    public function excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado(array $recebe_codigos_orcamento_reserva, $recebe_codigo_obra)
    {
        $this->orcamento->setCodigo_Orcamento_Excluir_Registros_Orcamento_Reserva($recebe_codigos_orcamento_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        return $this->orcamento->excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado();
    }

    public function excluirRegistroEspecificoOrcamento(bool $recebe_booleano_controle_registro_reserva,$recebe_codigo_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setCodigo_Orcamento($recebe_codigo_orcamento);
        return $this->orcamento->excluirRegistroEspecificoOrcamento();
    }

    public function buscarTotalOrcamentosObraInformativoTotalObra($recebe_codigo_obra, $recebe_booleano_controle_registro_reserva)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        return $this->orcamento->buscarTotalOrcamentosObraInformativoTotalObra();
    }

    public function buscarTodosDescendentesCelulaSelecionadaReserva(bool $recebe_booleano_controle_registro_reserva,$recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarTodosDescendentesCelulaSelecionada();
    }

    public function buscarTodosDescendentesEtapaSelecionadaReserva(bool $recebe_booleano_controle_registro_reserva,$recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarTodosDescendentesEtapaSelecionada();
    }

    public function buscarTodosDescendentesSubetapaSelecionadaReserva(bool $recebe_booleano_controle_registro_reserva,$recebe_codigo_obra, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarTodosDescendentesSubetapaSelecionada();
    }

    // public function excluirRegistroOrcamentoReserva($recebe_codigo_orcamento)
    // {
    //     $this->orcamento->setCodigo_Orcamento($recebe_codigo_orcamento);
    //     return $this->orcamento->excluirRegistroOrcamentoReserva();
    // }

    public function buscarTodosRegistrosAbaixoCelulaConstrutivaSelecionada($recebe_nome_unidade_construtiva_orcamento, $recebe_codigo_obra, $recebe_referencia_orcamento)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarTodosRegistrosAbaixoCelulaConstrutivaSelecionada();
    }

    public function buscarTodosRegistrosAbaixoCelulaConstrutivaOrcamentoReservaSelecionada($recebe_nome_unidade_construtiva_orcamento, $recebe_codigo_obra, $recebe_referencia_orcamento)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarTodosRegistrosAbaixoCelulaConstrutivaOrcamentoReservaSelecionada();
    }

    public function buscarOrcamentosGravarOrcamentoReserva($recebe_codigo_obra, $recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscarOrcamentosGravarOrcamentoReserva();
    }

    public function verificaContagemReferenciaOrcamento($recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaOrcamento();
    }

    public function verificaContagemNivelOrcamento($recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemNivelOrcamento();
    }

    public function verificaContagemReferenciaSubEtapaServicoOrcamento($recebe_nivel_orcamento, $recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaSubEtapaServicoOrcamento();
    }

    public function verificaContagemReferenciaEtapaServicoOrcamento($recebe_nivel_orcamento, $recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaEtapaServicoOrcamento();
    }

    public function verificaContagemReferenciaNivelServicoOrcamento($recebe_nivel_orcamento, $recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaNivelServicoOrcamento();
    }

    public function verificaContagemReferenciaNivelCelulaConstrutivaOrcamentoReserva($recebe_nivel_orcamento_reserva, $recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento_reserva);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento_reserva);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaNivelCelulaConstrutivaOrcamentoReserva();
    }

    public function verificaContagemReferenciaNivelEtapaOrcamentoReserva($recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento_reserva);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaNivelEtapaOrcamentoReserva();
    }

    public function verificaContagemReferenciaInicialEtapaOrcamentoPrincipal(
        $recebe_codigo_obra_orcamento_principal,
        $recebe_nome_unidade_construtiva_orcamento
    ) {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento_principal);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaInicialEtapaOrcamentoPrincipal();
    }

    public function verificaContagemReferenciaInicialEtapaOrcamentoReserva($recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento_reserva);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaInicialEtapaOrcamentoReserva();
    }

    public function verificaContagemReferenciaSubEtapaOrcamentoReserva($recebe_codigo_obra_orcamento_reserva, $recebe_nivel_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento_reserva);
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento_reserva);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->verificaContagemReferenciaSubEtapaOrcamentoReserva();
    }

    public function cadastrarOrcamento(
        $recebe_nivel_orcamento,
        $recebe_referencia_orcamento,
        $recebe_descricao_orcamento,
        $recebe_quantidade_orcada_orcamento,
        $recebe_sigla_unidade_orcamento,
        $recebe_preco_unitario_orcamento,
        $recebe_preco_total_orcamento,
        $recebe_tipo_nivel_orcamento,
        $recebe_codigo_obra_orcamento,
        $recebe_codigo_servico_orcamento,
        $recebe_gravacao_registro_reserva,
        $recebe_nome_unidade_construtiva_orcamento,
        $recebe_registro_colado_orcamento
    ) {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setDescricao_Orcamento($recebe_descricao_orcamento);

        if (!empty($recebe_quantidade_orcada_orcamento))
            $this->orcamento->setQuantidade_Orcada_Orcamento($recebe_quantidade_orcada_orcamento);

        if (!empty($recebe_sigla_unidade_orcamento))
            $this->orcamento->setUnidade_Orcamento($recebe_sigla_unidade_orcamento);

        if (!empty($recebe_preco_unitario_orcamento))
            $this->orcamento->setPreco_Unitario_Orcamento($recebe_preco_unitario_orcamento);

        if (!empty($recebe_preco_total_orcamento))
            $this->orcamento->setPreco_Total_Orcamento($recebe_preco_total_orcamento);

        if (!empty($recebe_codigo_servico_orcamento))
            $this->orcamento->setCodigo_Servicos_Composicao_Orcamento($recebe_codigo_servico_orcamento);

        $this->orcamento->setNivel_Grupo($recebe_tipo_nivel_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        $this->orcamento->setGravacao_Registros_Reserva($recebe_gravacao_registro_reserva);

        if (!empty($recebe_registro_colado_orcamento))
            $this->orcamento->setRegistro_Colado_Orcamento($recebe_registro_colado_orcamento);

        return $this->orcamento->cadastrarOrcamento();
    }

    public function cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva($recebe_dados_orcamento)
    {
        $this->orcamento->setRegistros_Orcamento_Gravar_Orcamento_Reserva($recebe_dados_orcamento);
        return $this->orcamento->cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva();
    }

    public function buscaOrcamentoReorganizar($recebe_registro_pai)
    {
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_pai);
        return $this->orcamento->buscarOrcamentoReorganizar();
    }

    public function cadastrarOrcamentosCopiados($recebe_valores_copiados_orcamento)
    {
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_valores_copiados_orcamento);
        return $this->orcamento->cadastrarOrcamentosCopiados();
    }

    public function cadastrarOrcamentosRecortados($recebe_valores_recortados_orcamento)
    {
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_valores_recortados_orcamento);
        return $this->orcamento->cadastrarOrcamentosRecortados();
    }

    public function buscarApenasServicosOrcamentosAbaixoDoRegistroSelecionado(bool $recebe_controle_registro_reserva,  $recebe_valores_recortados_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_valores_recortados_orcamento);
        return $this->orcamento->buscarApenasServicosOrcamentosAbaixoDoRegistroSelecionado();
    }

    public function buscarNivelServicoAnteriorEtapaSelecionadoOrcamento(bool $recebe_controle_registro_reserva, $recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_controle_registro_reserva);
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->buscarNivelServicoAnteriorEtapaSelecionadoOrcamento();
    }

    public function buscarOrcamentoSelecionadoNaTabelaPaiParaReorganizacaoAposColarOrcamento(
        $recebe_codigo_obra_orcamento,
        $recebe_nome_unidade_construtiva_orcamento,
        $recebe_codigo_orcamento_copiado,
        $recebe_nivel_orcamento
    ) {
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        $this->orcamento->setCodigo_Orcamento($recebe_codigo_orcamento_copiado);
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento);
        return $this->orcamento->buscarOrcamentoSelecionadoNaTabelaPaiParaReorganizacaoAposColarOrcamento();
    }

    public function atualizarOrcamentosReorganizadosColados(bool $recebe_booleano_controle_registro_reserva,$recebe_registro_atualizar_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_atualizar_orcamento);
        return $this->orcamento->atualizarOrcamentosReorganizadosColados();
    }

    public function atualizarRegistrosServicosOrcamentosAbaixoRegistroSelecionado(bool $recebe_booleano_controle_registro_reserva,$recebe_registro_atualizar_orcamento)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_atualizar_orcamento);
        return $this->orcamento->atualizarRegistrosServicosOrcamentosAbaixoRegistroSelecionado();
    }

    public function atualizarOrcamentosReorganizadosFilhos($recebe_registro_atualizar_orcamento)
    {
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_atualizar_orcamento);
        return $this->orcamento->atualizarOrcamentosReorganizadosFilhos();
    }

    public function buscarOrcamentosAposCopiarReajustar(
        $recebe_nome_unidade_construtiva_orcamento,
        $recebe_codigo_obra_orcamento,
        $recebe_codigo_orcamento
    ) {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        $this->orcamento->setCodigo_Obra($recebe_codigo_obra_orcamento);
        $this->orcamento->setCodigo_Orcamento($recebe_codigo_orcamento);
        return $this->orcamento->buscarOrcamentosAposCopiarReajustar();
    }

    public function excluirRegistrosOriginaisAoAposRecortar(bool $recebe_booleano_controle_registro_reserva,$recebe_valores_recortados_orcamentos)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_valores_recortados_orcamentos);
        return $this->orcamento->excluirRegistrosOriginaisAoAposRecortar();
    }

    public function buscarRegistrosFilhosEtapaOrcamentoReservaSelecionado()
    {
        return $this->orcamento->buscarRegistrosFilhosEtapaOrcamentoReservaSelecionado();
    }

    public function buscarRegistrosFilhosCelulaOrcamentoSelecionado($recebe_referencia_orcamento)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarRegistrosFilhosCelulaOrcamentoSelecionado();
    }

    public function buscarRegistrosFilhosCelulaOrcamentoReservaSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->buscarRegistrosFilhosCelulaOrcamentoReservaSelecionado();
    }

    public function buscarRegistrosFilhosEtapaOrcamentoSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscarRegistrosFilhosEtapaOrcamentoSelecionado();
    }

    public function buscarRegistrosFilhosEtapaOrcamentoPrincipalSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscarRegistrosFilhosEtapaOrcamentoPrincipalSelecionado();
    }

    public function buscarRegistrosFilhosSubEtapaOrcamentoSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscarRegistrosFilhosSubEtapaOrcamentoSelecionado();
    }

    public function buscarRegistrosFilhosSubEtapaOrcamentoReservaSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva);
        return $this->orcamento->buscarRegistrosFilhosSubEtapaOrcamentoReservaSelecionado();
    }

    public function cadastrarOrcamentoGeradoAposSelecionado($recebe_nivel_orcamento, $recebe_gravacao_registro_reserva, $recebe_valor_gerado_apos_selecionado)
    {
        $this->orcamento->setNivel_Grupo($recebe_nivel_orcamento);
        $this->orcamento->setGravacao_Registros_Reserva($recebe_gravacao_registro_reserva);
        $this->orcamento->setRegistros_Reorganizar_Orcamento_Selecionado($recebe_valor_gerado_apos_selecionado);
        return $this->orcamento->cadastrarOrcamentoGeradoAposSelecionado();
    }

    public function atualizarRegistroFilhoAposGravacaoSelecionado($recebe_nivel_orcamento, $recebe_valor_reorganizar_filho, $verifica_gravacao_registro_reserva)
    {
        $this->orcamento->setNivel_Grupo($recebe_nivel_orcamento);
        $this->orcamento->setRegistros_Reorganizar_Orcamento_Selecionado($recebe_valor_reorganizar_filho);
        $this->orcamento->setGravacao_Registros_Reserva($verifica_gravacao_registro_reserva);

        return $this->orcamento->atualizarRegistroFilhoAposGravacaoSelecionado();
    }

    public function buscarReferenciaServicoOrcamentoReserva($recebe_nivel_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento_reserva)
    {
        $this->orcamento->setNivel_Orcamento($recebe_nivel_orcamento_reserva);
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento_reserva);
        return $this->orcamento->buscarReferenciaServicoOrcamentoReserva();
    }

    public function buscarNivelOrcamentoReservaGeracaoServicoCelulaConstrutiva($recebe_nome_unidade_construtiva_orcamento)
    {
        $this->orcamento->setNome_Unidade_Construtiva_Orcamento($recebe_nome_unidade_construtiva_orcamento);
        return $this->orcamento->buscarNivelOrcamentoReservaGeracaoServicoCelulaConstrutiva();
    }

    public function buscarMaiorReferenciaOrcamento()
    {
        return $this->orcamento->buscarMaiorReferenciaOrcamento();
    }

    public function buscarMaiorServicoAposSelecionadoEtapa($recebe_referencia_orcamento)
    {
        $this->orcamento->setReferencia_Orcamento($recebe_referencia_orcamento);
        return $this->orcamento->buscarMaiorServicoAposSelecionadoEtapa();
    }

    public function buscarOrcamentosAbaixoAposSelecionado(bool $recebe_booleano_controle_registro_reserva,$recebe_registro_pai)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_pai);
        return $this->orcamento->buscarOrcamentosAbaixoAposSelecionado();
    }

    public function buscarApenasServicosAbaixoDoServicoSelecionadoSemRetornarOutros($recebe_registro_pai)
    {
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_pai);
        return $this->orcamento->buscarApenasServicosAbaixoDoServicoSelecionadoSemRetornarOutros();
    }

    public function buscarOrcamentosServicosAbaixoDoSelecionadoOrcamentoReserva(bool $recebe_booleano_controle_registro_reserva,$recebe_registro_pai)
    {
        $this->orcamento->setGravacao_Registros_Reserva($recebe_booleano_controle_registro_reserva);
        $this->orcamento->setRegistros_Copiados_Recortados($recebe_registro_pai);
        return $this->orcamento->buscarOrcamentosServicosAbaixoDoSelecionadoOrcamentoReserva();
    }
}
