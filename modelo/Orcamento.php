<?php
require("Conexao.php");
require("OrcamentoInterface.php");
//e verificado se a sesson nao existe e caso nao existe sera inicializada
if (!isset($_SESSION)) {
    session_start();
}
class Orcamento implements OrcamentoInterface
{
    private $codigo_orcamento;
    private $nivel_orcamento;
    private $referencia_orcamento;
    private $descricao_orcamento;
    private $quantidade_orcada_orcamento;
    private $unidade_orcamento;
    private $preco_unitario_orcamento;
    private $preco_total_orcamento;
    private $codigo_obra;
    private $nivel_grupo;
    private $codigo_servicos_composicao_orcamento;
    private $gravacao_registros_reserva;
    private $nome_unidade_construtiva_orcamento;
    private $registros_copiados_recortados;
    private $registro_colado_orcamento;
    private $registro_selecionado_orcamento_reserva;
    private $codigo_pai_registro_selecionado_orcamento_reserva;
    private $registros_reorganizar_orcamento_selecionado;
    private $verifica_nome_tabela_orcamento;
    private $registros_orcamento_gravar_orcamento_reserva;
    private $registros_orcamento_reserva_gravar_orcamento_principal;
    private $codigo_orcamento_excluir_registros_orcamento_principal = [];
    private $codigo_orcamento_excluir_registros_orcamento_reserva = [];

    public function setCodigo_Orcamento($codigo_orcamento)
    {
        $this->codigo_orcamento = $codigo_orcamento;
    }

    public function getCodigo_Orcamento()
    {
        return $this->codigo_orcamento;
    }

    public function setNivel_Orcamento($nivel_orcamento)
    {
        $this->nivel_orcamento = $nivel_orcamento;
    }

    public function getNivel_Orcamento()
    {
        return $this->nivel_orcamento;
    }

    public function setReferencia_Orcamento($referencia_orcamento)
    {
        $this->referencia_orcamento = $referencia_orcamento;
    }

    public function getReferencia_Orcamento()
    {
        return $this->referencia_orcamento;
    }

    public function setDescricao_Orcamento($descricao_orcamento)
    {
        $this->descricao_orcamento = $descricao_orcamento;
    }

    public function getDescricao_Orcamento()
    {
        return $this->descricao_orcamento;
    }

    public function setQuantidade_Orcada_Orcamento($quantidade_orcada_orcamento)
    {
        $this->quantidade_orcada_orcamento = $quantidade_orcada_orcamento;
    }

    public function getQuantidade_Orcada_Orcamento()
    {
        return $this->quantidade_orcada_orcamento;
    }

    public function setUnidade_Orcamento($unidade_orcamento)
    {
        $this->unidade_orcamento = $unidade_orcamento;
    }

    public function getUnidade_Orcamento()
    {
        return $this->unidade_orcamento;
    }

    public function setPreco_Unitario_Orcamento($preco_unitario_orcamento)
    {
        $this->preco_unitario_orcamento = $preco_unitario_orcamento;
    }

    public function getPreco_Unitario_Orcamento()
    {
        return $this->preco_unitario_orcamento;
    }

    public function setPreco_Total_Orcamento($preco_total_orcamento)
    {
        $this->preco_total_orcamento = $preco_total_orcamento;
    }

    public function getPreco_Total_Orcamento()
    {
        return $this->preco_total_orcamento;
    }

    public function setCodigo_Obra($codigo_obra)
    {
        $this->codigo_obra = $codigo_obra;
    }

    public function getCodigo_Obra()
    {
        return $this->codigo_obra;
    }

    public function setNivel_Grupo($nivel_grupo)
    {
        $this->nivel_grupo = $nivel_grupo;
    }

    public function getNivel_Grupo()
    {
        return $this->nivel_grupo;
    }

    public function setCodigo_Servicos_Composicao_Orcamento($codigo_servicos_composicao_orcamento)
    {
        $this->codigo_servicos_composicao_orcamento = $codigo_servicos_composicao_orcamento;
    }

    public function getCodigo_Servicos_Composicao_Orcamento()
    {
        return $this->codigo_servicos_composicao_orcamento;
    }

    public function setGravacao_Registros_Reserva($gravacao_registros_reserva)
    {
        $this->gravacao_registros_reserva = $gravacao_registros_reserva;
    }

    public function getGravacao_Registros_Reserva()
    {
        return $this->gravacao_registros_reserva;
    }

    public function setNome_Unidade_Construtiva_Orcamento($nome_unidade_construtiva_orcamento)
    {
        $this->nome_unidade_construtiva_orcamento = $nome_unidade_construtiva_orcamento;
    }

    public function getNome_Unidade_Construtiva_Orcamento()
    {
        return $this->nome_unidade_construtiva_orcamento;
    }

    public function setRegistros_Copiados_Recortados($registros_copiados_recortados)
    {
        $this->registros_copiados_recortados = $registros_copiados_recortados;
    }

    public function getRegistros_Copiados_Recortados()
    {
        return $this->registros_copiados_recortados;
    }

    public function setRegistro_Colado_Orcamento($registro_colado_orcamento)
    {
        $this->registro_colado_orcamento = $registro_colado_orcamento;
    }

    public function getRegistro_Colado_Orcamento()
    {
        return $this->registro_colado_orcamento;
    }

    public function setRegistro_Selecionado_Orcamento_Reserva($registro_selecionado_orcamento_reserva)
    {
        $this->registro_selecionado_orcamento_reserva = $registro_selecionado_orcamento_reserva;
    }

    public function getRegistro_Selecionado_Orcamento_Reserva()
    {
        return $this->registro_selecionado_orcamento_reserva;
    }

    public function setCodigo_Pai_Registro_Selecionado_Orcamento_Reserva($codigo_pai_registro_selecionado_orcamento_reserva)
    {
        $this->codigo_pai_registro_selecionado_orcamento_reserva = $codigo_pai_registro_selecionado_orcamento_reserva;
    }

    public function getCodigo_Pai_Registro_Selecionado_Orcamento_Reserva()
    {
        return $this->codigo_pai_registro_selecionado_orcamento_reserva;
    }

    public function setRegistros_Reorganizar_Orcamento_Selecionado($registros_reorganizar_orcamento_selecionado)
    {
        $this->registros_reorganizar_orcamento_selecionado = $registros_reorganizar_orcamento_selecionado;
    }

    public function getRegistros_Reorganizar_Orcamento_Selecionado()
    {
        return $this->registros_reorganizar_orcamento_selecionado;
    }

    public function setVerifica_Nome_Tabela_Orcamento($verifica_nome_tabela_orcamento)
    {
        $this->verifica_nome_tabela_orcamento = $verifica_nome_tabela_orcamento;
    }

    public function getVerifica_Nome_Tabela_Orcamento()
    {
        return $this->verifica_nome_tabela_orcamento;
    }

    public function setRegistros_Orcamento_Gravar_Orcamento_Reserva($registros_orcamento_gravar_orcamento_reserva)
    {
        $this->registros_orcamento_gravar_orcamento_reserva = $registros_orcamento_gravar_orcamento_reserva;
    }

    public function getRegistros_Orcamento_Gravar_Orcamento_Reserva()
    {
        return $this->registros_orcamento_gravar_orcamento_reserva;
    }

    public function setRegistros_Orcamento_Reserva_Gravar_Orcamento_Principal($registros_orcamento_reserva_gravar_orcamento_principal)
    {
        $this->registros_orcamento_reserva_gravar_orcamento_principal = $registros_orcamento_reserva_gravar_orcamento_principal;
    }

    public function getRegistros_Orcamento_Reserva_Gravar_Orcamento_Principal()
    {
        return $this->registros_orcamento_reserva_gravar_orcamento_principal;
    }

    public function setCodigo_Orcamento_Excluir_Registros_Orcamento_Principal(array $codigo_orcamento_excluir_registros_orcamento_principal)
    {
        $this->codigo_orcamento_excluir_registros_orcamento_principal = $codigo_orcamento_excluir_registros_orcamento_principal;
    }

    public function getCodigo_Orcamento_Excluir_Registros_Orcamento_Principal()
    {
        return $this->codigo_orcamento_excluir_registros_orcamento_principal;
    }

    public function setCodigo_Orcamento_Excluir_Registros_Orcamento_Reserva(array $codigo_orcamento_excluir_registros_orcamento_reserva)
    {
        $this->codigo_orcamento_excluir_registros_orcamento_reserva = $codigo_orcamento_excluir_registros_orcamento_reserva;
    }

    public function getCodigo_Orcamento_Excluir_Registros_Orcamento_Reserva()
    {
        return $this->codigo_orcamento_excluir_registros_orcamento_reserva;
    }

    public function buscaOrcamentos()
    {
        $registros_orcamentos = array();

        try {
            if (!empty($this->getNome_Unidade_Construtiva_Orcamento()) && $this->getGravacao_Registros_Reserva()) {
                $valor_nome_unidade_construtiva_orcamento = $this->getNome_Unidade_Construtiva_Orcamento();

                if (!empty($this->getDescricao_Orcamento())) {
                    $recebe_descricao_orcamento = $this->getDescricao_Orcamento();
                    $instrucaoBuscaOrcamentos =
                        "SELECT 
                        codigo,
                        nivel,
                        referencia,
                        descricao,
                        quantidade,
                        unidade,
                        preco_unitario,
                        preco_total,
                        codigo_servico,
                        codigo_obra,
                        nome_unidade_construtiva_orcamento,
                        registro_colado,
                        ordenacao_base,
                        referencia_pai,
                        caminho
                    FROM (
                        SELECT 
                            r.codigo_orcamento_reserva AS codigo,
                            r.nivel_orcamento_reserva AS nivel,
                            r.referencia_orcamento_reserva AS referencia,
                            r.descricao_orcamento_reserva AS descricao,
                            r.quantidade_orcada_orcamento_reserva AS quantidade,
                            r.unidade_orcamento_reserva AS unidade,
                            r.preco_unitario_orcamento_reserva AS preco_unitario,
                            r.preco_total_orcamento_reserva AS preco_total,
                            r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                            r.codigo_obra_orcamento_reserva AS codigo_obra,
                            r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                            r.registro_colado_orcamento_reserva AS registro_colado,
                            1 AS ordenacao_base,
                            SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
                            r.referencia_orcamento_reserva AS caminho
                        FROM orcamento_reserva r
                        WHERE 
                            r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                            AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                            AND r.descricao_orcamento_reserva LIKE :recebe_descricao_orcamento_reserva
                    ) AS dados
                    ORDER BY 
                        ordenacao_base,
                        CASE 
                            WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
                            ELSE 0 
                        END,
                        caminho
                    ";

                    $comandoBuscaOrcamentos = Conexao::Obtem()->prepare($instrucaoBuscaOrcamentos);
                    // $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_principal", $this->getCodigo_Obra());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal", "%$valor_nome_unidade_construtiva_orcamento%");
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal",$this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", "%$valor_nome_unidade_construtiva_orcamento%");
                    $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoBuscaOrcamentos->bindValue(":recebe_descricao_orcamento_reserva", "%$recebe_descricao_orcamento%");
                    $comandoBuscaOrcamentos->execute();
                    $registros_orcamentos = $comandoBuscaOrcamentos->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    //esse era o ultimo que estava sendo utilizado
                    $instrucaoBuscaOrcamentos =
                        "SELECT 
                        codigo,
                        nivel,
                        referencia,
                        descricao,
                        quantidade,
                        unidade,
                        preco_unitario,
                        preco_total,
                        codigo_servico,
                        codigo_obra,
                        nome_unidade_construtiva_orcamento,
                        registro_colado,
                        ordenacao_base,
                        referencia_pai,
                        caminho
                    FROM (
                        SELECT 
                            r.codigo_orcamento_reserva AS codigo,
                            r.nivel_orcamento_reserva AS nivel,
                            r.referencia_orcamento_reserva AS referencia,
                            r.descricao_orcamento_reserva AS descricao,
                            r.quantidade_orcada_orcamento_reserva AS quantidade,
                            r.unidade_orcamento_reserva AS unidade,
                            r.preco_unitario_orcamento_reserva AS preco_unitario,
                            r.preco_total_orcamento_reserva AS preco_total,
                            r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                            r.codigo_obra_orcamento_reserva AS codigo_obra,
                            r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                            r.registro_colado_orcamento_reserva AS registro_colado,
                            1 AS ordenacao_base,
                            SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
                            r.referencia_orcamento_reserva AS caminho
                        FROM orcamento_reserva r
                        WHERE 
                            r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                            AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                                    ) AS dados
                                    ORDER BY 
                        ordenacao_base,
                        CASE 
                            WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
                            ELSE 0 
                        END,
                        caminho;";




                    $comandoBuscaOrcamentos = Conexao::Obtem()->prepare($instrucaoBuscaOrcamentos);
                    // $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_principal", $this->getCodigo_Obra());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal", "%$valor_nome_unidade_construtiva_orcamento%");
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal",$this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", "%$valor_nome_unidade_construtiva_orcamento%");
                    $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoBuscaOrcamentos->execute();
                    $registros_orcamentos = $comandoBuscaOrcamentos->fetchAll(PDO::FETCH_ASSOC);
                }
            } else {
                // $instrucaoBuscaOrcamentos = "select * from orcamento where codigo_obra = :recebe_codigo_obra";
                // $instrucaoBuscaOrcamentos = "SELECT o.codigo_orcamento AS codigo, o.nivel_orcamento AS nivel, o.referencia_orcamento AS referencia, o.descricao_orcamento AS descricao, o.quantidade_orcada_orcamento AS quantidade, o.unidade_orcamento AS unidade, 
                // o.preco_unitario_orcamento AS preco_unitario, o.preco_total_orcamento AS preco_total FROM orcamento AS o WHERE o.codigo_obra = :recebe_codigo_obra_orcamento_principal UNION ALL SELECT r.codigo_orcamento_reserva AS codigo_reserva, 
                // r.nivel_orcamento_reserva AS nivel_reserva,r.referencia_orcamento_reserva AS referencia_reserva, r.descricao_orcamento_reserva AS descricao_reserva, r.quantidade_orcada_orcamento_reserva AS quantidade_reserva,
                // r.unidade_orcamento_reserva AS unidade_reserva, r.preco_unitario_orcamento_reserva AS preco_unitario_reserva, r.preco_total_orcamento_reserva AS preco_total_reserva FROM orcamento_reserva AS r WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva";
                if (!empty($this->getDescricao_Orcamento())) {
                    $recebe_descricao_orcamento = $this->getDescricao_Orcamento();

                    $instrucaoBuscaOrcamentos =
                        "SELECT 
                        codigo,
                        nivel,
                        referencia,
                        descricao,
                        quantidade,
                        unidade,
                        preco_unitario,
                        preco_total,
                        codigo_servico,
                        codigo_obra,
                        nome_unidade_construtiva_orcamento,
                        registro_colado,
                        ordenacao_base,
                        referencia_pai,
                        caminho
                    FROM (
                        SELECT 
                            o.codigo_orcamento AS codigo,
                            o.nivel_orcamento AS nivel,
                            o.referencia_orcamento AS referencia,
                            o.descricao_orcamento AS descricao,
                            o.quantidade_orcada_orcamento AS quantidade,
                            o.unidade_orcamento AS unidade,
                            o.preco_unitario_orcamento AS preco_unitario,
                            o.preco_total_orcamento AS preco_total,
                            o.codigo_servicos_composicao_orcamento AS codigo_servico,
                            o.codigo_obra AS codigo_obra,
                            o.nome_unidade_construtiva_orcamento AS nome_unidade_construtiva_orcamento,
                            o.registro_colado_orcamento AS registro_colado,
                            1 AS ordenacao_base,
                            SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS referencia_pai,
                            o.referencia_orcamento AS caminho
                        FROM orcamento o
                        WHERE 
                            o.codigo_obra = :recebe_codigo_obra_orcamento
                            AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
                            AND r.descricao_orcamento LIKE :recebe_descricao_orcamento
                    ) AS dados
                    ORDER BY 
                        ordenacao_base,
                        CASE 
                            WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
                            ELSE 0 
                        END,
                        caminho
                    ";

                    $comandoBuscaOrcamentos = Conexao::Obtem()->prepare($instrucaoBuscaOrcamentos);
                    $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                    $comandoBuscaOrcamentos->bindValue(":recebe_descricao_orcamento", "%$recebe_descricao_orcamento%");
                    $comandoBuscaOrcamentos->execute();
                    $registros_orcamentos = $comandoBuscaOrcamentos->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    $instrucaoBuscaOrcamentos =
                        "SELECT 
                        codigo,
                        nivel,
                        referencia,
                        descricao,
                        quantidade,
                        unidade,
                        preco_unitario,
                        preco_total,
                        codigo_servico,
                        codigo_obra,
                        nome_unidade_construtiva_orcamento,
                        registro_colado,
                        ordenacao_base,
                        referencia_pai,
                        caminho
                    FROM (
                        SELECT 
                            o.codigo_orcamento AS codigo,
                            o.nivel_orcamento AS nivel,
                            o.referencia_orcamento AS referencia,
                            o.descricao_orcamento AS descricao,
                            o.quantidade_orcada_orcamento AS quantidade,
                            o.unidade_orcamento AS unidade,
                            o.preco_unitario_orcamento AS preco_unitario,
                            o.preco_total_orcamento AS preco_total,
                            o.codigo_servicos_composicao_orcamento AS codigo_servico,
                            o.codigo_obra AS codigo_obra,
                            o.nome_unidade_construtiva_orcamento AS nome_unidade_construtiva_orcamento,
                            o.registro_colado_orcamento AS registro_colado,
                            1 AS ordenacao_base,
                            SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS referencia_pai,
                            o.referencia_orcamento AS caminho
                        FROM orcamento o
                        WHERE 
                            o.codigo_obra = :recebe_codigo_obra_orcamento
                            AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
                    ) AS dados
                    ORDER BY 
                        ordenacao_base,
                        CASE 
                            WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
                            ELSE 0 
                        END,
                        caminho;
                    ";
                    // "SELECT 
                    // o.codigo_orcamento AS codigo,
                    // o.nivel_orcamento AS nivel,
                    // o.referencia_orcamento AS referencia,
                    // o.descricao_orcamento AS descricao,
                    // o.quantidade_orcada_orcamento AS quantidade,
                    // o.unidade_orcamento AS unidade,
                    // o.preco_unitario_orcamento AS preco_unitario,
                    // o.preco_total_orcamento AS preco_total,
                    // o.codigo_servicos_composicao_orcamento AS codigo_servico_composicao_orcamento
                    // FROM 
                    //     orcamento AS o
                    // WHERE 
                    //     o.codigo_obra = :recebe_codigo_obra_orcamento_principal

                    // UNION ALL

                    // SELECT 
                    // r.codigo_orcamento_reserva AS codigo,
                    // r.nivel_orcamento_reserva AS nivel,
                    // r.referencia_orcamento_reserva AS referencia,
                    // r.descricao_orcamento_reserva AS descricao,
                    // r.quantidade_orcada_orcamento_reserva AS quantidade,
                    // r.unidade_orcamento_reserva AS unidade,
                    // r.preco_unitario_orcamento_reserva AS preco_unitario,
                    // r.preco_total_orcamento_reserva AS preco_total,
                    // r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico_composicao_orcamento
                    // FROM 
                    //     orcamento_reserva AS r
                    // WHERE 
                    //     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva

                    // ORDER BY 
                    // referencia";
                    $comandoBuscaOrcamentos = Conexao::Obtem()->prepare($instrucaoBuscaOrcamentos);
                    $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                    // $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                    $comandoBuscaOrcamentos->execute();
                    $registros_orcamentos = $comandoBuscaOrcamentos->fetchAll(PDO::FETCH_ASSOC);
                }
            }
            return $registros_orcamentos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarOrcamentoReservaAtualizacaoOrcamento()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $instrucao_busca_orcamento_reserva_atualizacao_orcamento =
                    "SELECT 
                    dados.codigo,
                    dados.nivel,
                    dados.referencia,
                    dados.descricao,
                    dados.quantidade,
                    dados.unidade,
                    dados.preco_unitario,
                    dados.preco_total,
                    dados.codigo_servico,
                    dados.codigo_obra,
                    dados.nome_unidade_construtiva,
                    dados.registro_colado,
                    dados.codigo_pai_colado,
                    dados.registro_selecionado,
                    dados.codigo_pai_registro_selecionado,
                    dados.codigo_usuario,
                    dados.ordenacao_base,
                    dados.referencia_pai,
                    dados.caminho
                FROM (
                    SELECT 
                        r.codigo_orcamento_reserva AS codigo,
                        r.nivel_orcamento_reserva AS nivel,
                        r.referencia_orcamento_reserva AS referencia,
                        r.descricao_orcamento_reserva AS descricao,
                        r.quantidade_orcada_orcamento_reserva AS quantidade,
                        r.unidade_orcamento_reserva AS unidade,
                        r.preco_unitario_orcamento_reserva AS preco_unitario,
                        r.preco_total_orcamento_reserva AS preco_total,
                        r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                        r.codigo_obra_orcamento_reserva AS codigo_obra,
                        r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva,
                        r.registro_colado_orcamento_reserva AS registro_colado,
                        r.codigo_pai_colado_orcamento_reserva AS codigo_pai_colado,
                        r.registro_selecionado_orcamento_reserva AS registro_selecionado,
                        r.codigo_pai_registro_selecionado_orcamento_reserva AS codigo_pai_registro_selecionado,
                        r.codigo_usuario_orcamento_reserva AS codigo_usuario,
                        1 AS ordenacao_base,
                        SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
                        r.referencia_orcamento_reserva AS caminho
                    FROM orcamento_reserva r
                    WHERE 
                        r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                        AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                ) AS dados
                ORDER BY 
                    ordenacao_base,
                    CASE 
                        WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
                        ELSE 0 
                    END,
                    caminho;
                ";

                $comando_busca_orcamento_atualizacao_orcamento = Conexao::Obtem()->prepare($instrucao_busca_orcamento_reserva_atualizacao_orcamento);
                // $comandoBuscaOrcamentos->bindValue(":recebe_codigo_obra_orcamento_principal", $this->getCodigo_Obra());
                // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal", "%$valor_nome_unidade_construtiva_orcamento%");
                // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal",$this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_atualizacao_orcamento->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                // $comandoBuscaOrcamentos->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", "%$valor_nome_unidade_construtiva_orcamento%");
                $comando_busca_orcamento_atualizacao_orcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_atualizacao_orcamento->execute();
                $registros_orcamentos = $comando_busca_orcamento_atualizacao_orcamento->fetchAll(PDO::FETCH_ASSOC);
                return $registros_orcamentos;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    //     public function getOrcamentosReservaPorUnidades()
    //     {
    //         $unidadesConstrutivas = $this->getNome_Unidade_Construtiva_Orcamento();

    //         if (empty($unidadesConstrutivas)) {
    //             return [];
    //         }

    //         $placeholders = implode(',', array_fill(0, count($unidadesConstrutivas), '?'));

    //         $sql = "
    //         SELECT
    //     r.codigo_orcamento_reserva,
    //     r.nome_unidade_construtiva_orcamento_reserva,
    //     r.codigo_obra_orcamento_reserva
    // FROM orcamento_reserva r
    // WHERE
    //     r.codigo_obra_orcamento_reserva = ?
    //     AND r.nome_unidade_construtiva_orcamento_reserva IN ($placeholders)
    // ORDER BY
    //     r.nome_unidade_construtiva_orcamento_reserva,
    //     r.codigo_orcamento_reserva;
    // ";

    //         $stmt = Conexao::Obtem()->prepare($sql);

    //         $params = array_merge(
    //             [$this->getCodigo_Obra()],
    //             $unidadesConstrutivas
    //         );

    //         $stmt->execute($params);

    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    //     }

    public function buscar_servicos_orcamento_reserva()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $instrucao_buscar_servicos_orcamento_reserva = "SELECT
    codigo_servicos_composicao_orcamento_reserva,
    MAX(descricao_orcamento_reserva) AS descricao_orcamento_reserva
FROM orcamento_reserva
WHERE
    codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
    AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
    AND codigo_servicos_composicao_orcamento_reserva IS NOT NULL
GROUP BY
    codigo_servicos_composicao_orcamento_reserva;
;
";
                $comando_buscar_servico_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_buscar_servicos_orcamento_reserva);
                $comando_buscar_servico_orcamento_reserva->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                $comando_buscar_servico_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_buscar_servico_orcamento_reserva->execute();
                $resultado_buscar_servico_orcamento_reserva = $comando_buscar_servico_orcamento_reserva->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_buscar_servico_orcamento_reserva;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function getCodigosOrcamentoPorUnidades()
    {
        try {
            $unidadesConstrutivas = $this->getNome_Unidade_Construtiva_Orcamento(); // array de nomes
            $codigoObra = $this->getCodigo_Obra();

            if (empty($unidadesConstrutivas) || !$codigoObra) {
                return [];
            }

            // Cria placeholders ?, ?, ? para IN
            $placeholders = implode(',', array_fill(0, count($unidadesConstrutivas), '?'));

            $sql = "
            SELECT
                codigo_orcamento AS codigo_orcamento,
                codigo_obra AS codigo_obra
            FROM orcamento
            WHERE
                codigo_obra = ?
                AND nome_unidade_construtiva_orcamento IN ($placeholders)
            ORDER BY codigo_orcamento
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // Primeiro parâmetro = código da obra, depois nomes das unidades
            $params = array_merge([$codigoObra], $unidadesConstrutivas);

            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['erro' => $e->getMessage()];
        } catch (Exception $e) {
            return ['erro' => $e->getMessage()];
        } finally {
            Conexao::$conexao = null;
        }
    }


    // public function getOrcamentosReservaPorUnidades()
    // {
    //     $unidadesConstrutivas = $this->getNome_Unidade_Construtiva_Orcamento();

    //     if (empty($unidadesConstrutivas)) {
    //         return [];
    //     }

    //     // Cria placeholders (?, ?, ...) para as unidades
    //     $placeholders = implode(',', array_fill(0, count($unidadesConstrutivas), '?'));

    //     $sql = "
    // SELECT 
    //     dados.codigo,
    //     dados.nivel,
    //     dados.referencia,
    //     dados.descricao,
    //     dados.quantidade,
    //     dados.unidade,
    //     dados.preco_unitario,
    //     dados.preco_total,
    //     dados.codigo_servico,
    //     dados.codigo_obra,
    //     dados.nome_unidade_construtiva,
    //     dados.registro_colado,
    //     dados.codigo_pai_colado,
    //     dados.registro_selecionado,
    //     dados.codigo_pai_registro_selecionado,
    //     dados.codigo_usuario,
    //     dados.ordenacao_base,
    //     dados.referencia_pai,
    //     dados.caminho
    // FROM (
    //     SELECT 
    //         r.codigo_orcamento_reserva AS codigo,
    //         r.nivel_orcamento_reserva AS nivel,
    //         r.referencia_orcamento_reserva AS referencia,
    //         r.descricao_orcamento_reserva AS descricao,
    //         r.quantidade_orcada_orcamento_reserva AS quantidade,
    //         r.unidade_orcamento_reserva AS unidade,
    //         r.preco_unitario_orcamento_reserva AS preco_unitario,
    //         r.preco_total_orcamento_reserva AS preco_total,
    //         r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
    //         r.codigo_obra_orcamento_reserva AS codigo_obra,
    //         r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva,
    //         r.registro_colado_orcamento_reserva AS registro_colado,
    //         r.codigo_pai_colado_orcamento_reserva AS codigo_pai_colado,
    //         r.registro_selecionado_orcamento_reserva AS registro_selecionado,
    //         r.codigo_pai_registro_selecionado_orcamento_reserva AS codigo_pai_registro_selecionado,
    //         r.codigo_usuario_orcamento_reserva AS codigo_usuario,
    //         1 AS ordenacao_base,
    //         SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
    //         r.referencia_orcamento_reserva AS caminho
    //     FROM orcamento_reserva r
    //     WHERE 
    //         r.codigo_obra_orcamento_reserva = ?
    //         AND r.nome_unidade_construtiva_orcamento_reserva IN ($placeholders)
    // ) AS dados
    // ORDER BY 
    //     ordenacao_base,
    //     CASE 
    //         WHEN CAST(SUBSTRING_INDEX(caminho, '.', 1) AS UNSIGNED) > 9 THEN 1 
    //         ELSE 0 
    //     END,
    //     caminho;
    // ";

    //     try {
    //         $stmt = Conexao::Obtem()->prepare($sql);

    //         // Monta os parâmetros: primeiro o código da obra, depois as unidades
    //         $params = array_merge([$this->getCodigo_Obra()], $unidadesConstrutivas);

    //         $stmt->execute($params);

    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function getOrcamentosReservaPorUnidade()
    {
        // Agora é UMA unidade, não array
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva_Orcamento();

        if (empty($unidadeConstrutiva)) {
            return [];
        }

        $sql = "
        SELECT 
            r.codigo_orcamento_reserva AS codigo,
            r.nivel_orcamento_reserva AS nivel,
            r.referencia_orcamento_reserva AS referencia,
            r.descricao_orcamento_reserva AS descricao,
            r.quantidade_orcada_orcamento_reserva AS quantidade,
            r.unidade_orcamento_reserva AS unidade,
            r.preco_unitario_orcamento_reserva AS preco_unitario,
            r.preco_total_orcamento_reserva AS preco_total,
            r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            r.codigo_obra_orcamento_reserva AS codigo_obra,
            r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva,
            r.registro_colado_orcamento_reserva AS registro_colado,
            r.codigo_pai_colado_orcamento_reserva AS codigo_pai_colado,
            r.registro_selecionado_orcamento_reserva AS registro_selecionado,
            r.codigo_pai_registro_selecionado_orcamento_reserva AS codigo_pai_registro_selecionado,
            r.codigo_usuario_orcamento_reserva AS codigo_usuario,
            1 AS ordenacao_base,
            SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
            r.referencia_orcamento_reserva AS caminho
        FROM orcamento_reserva r
        WHERE 
            r.codigo_obra_orcamento_reserva = ?
            AND r.nome_unidade_construtiva_orcamento_reserva = ?
        ORDER BY 
            ordenacao_base,
            CASE 
                WHEN CAST(SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS UNSIGNED) > 9 THEN 1 
                ELSE 0 
            END,
            r.referencia_orcamento_reserva
    ";

        try {
            $stmt = Conexao::Obtem()->prepare($sql);

            // Apenas DOIS parâmetros
            $stmt->execute([
                $this->getCodigo_Obra(),
                $unidadeConstrutiva
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function getOrcamentosReservaPorUnidadeChecagemRepopularOrcamentoReserva()
    {
        // Agora é UMA unidade construtiva (string)
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva_Orcamento();

        if (empty($unidadeConstrutiva) || !is_string($unidadeConstrutiva)) {
            return [];
        }

        $sql = "
        SELECT 
            r.codigo_orcamento_reserva AS codigo,
            r.nivel_orcamento_reserva AS nivel,
            r.referencia_orcamento_reserva AS referencia,
            r.descricao_orcamento_reserva AS descricao,
            r.quantidade_orcada_orcamento_reserva AS quantidade,
            r.unidade_orcamento_reserva AS unidade,
            r.preco_unitario_orcamento_reserva AS preco_unitario,
            r.preco_total_orcamento_reserva AS preco_total,
            r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            r.codigo_obra_orcamento_reserva AS codigo_obra,
            r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva,
            r.registro_colado_orcamento_reserva AS registro_colado,
            r.codigo_pai_colado_orcamento_reserva AS codigo_pai_colado,
            r.registro_selecionado_orcamento_reserva AS registro_selecionado,
            r.codigo_pai_registro_selecionado_orcamento_reserva AS codigo_pai_registro_selecionado,
            r.codigo_usuario_orcamento_reserva AS codigo_usuario,
            1 AS ordenacao_base,
            SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
            r.referencia_orcamento_reserva AS caminho
        FROM orcamento_reserva r
        WHERE 
            r.codigo_obra_orcamento_reserva = :codigo_obra
            AND r.nome_unidade_construtiva_orcamento_reserva = :unidade
        ORDER BY 
            ordenacao_base,
            CASE 
                WHEN CAST(SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS UNSIGNED) > 9 THEN 1 
                ELSE 0 
            END,
            r.referencia_orcamento_reserva
    ";

        try {
            $stmt = Conexao::Obtem()->prepare($sql);

            // Bind explícito dos parâmetros
            $stmt->bindValue(':codigo_obra', $this->getCodigo_Obra(), PDO::PARAM_INT);
            $stmt->bindValue(':unidade', $unidadeConstrutiva, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        } finally {
            Conexao::$conexao = null;
        }
    }


    // public function excluirOrcamentosAntesDaAtualizacao()
    // {
    //     try {
    //         $instrucao_exclui_orcamentos_antes_da_atualizacao = "delete from orcamento where nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
    //         and codigo_obra = :recebe_codigo_obra";
    //         $comando_exclui_orcamentos_antes_da_atualizacao = Conexao::Obtem()->prepare($instrucao_exclui_orcamentos_antes_da_atualizacao);
    //         $comando_exclui_orcamentos_antes_da_atualizacao->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
    //         $comando_exclui_orcamentos_antes_da_atualizacao->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
    //         $resultado_exclui_orcamentos_antes_da_atualizacao = $comando_exclui_orcamentos_antes_da_atualizacao->execute();
    //         return $resultado_exclui_orcamentos_antes_da_atualizacao;
    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function excluirOrcamentosAntesDaAtualizacao()
    {
        try {

            $codigosOrcamento = $this->getCodigo_Orcamento_Excluir_Registros_Orcamento_Principal(); // array
            $codigoObra = $this->getCodigo_Obra();

            if (empty($codigosOrcamento)) {
                return false;
            }

            // Cria os placeholders (?, ?, ?)
            $placeholders = implode(',', array_fill(0, count($codigosOrcamento), '?'));

            $sql = "
            DELETE FROM orcamento
            WHERE codigo_obra = ?
            AND codigo_orcamento IN ($placeholders)
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // Primeiro parâmetro = obra, depois os códigos de orçamento
            $params = array_merge([$codigoObra], $codigosOrcamento);

            return $stmt->execute($params);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function cadastrarOrcamentoReservaNoOrcamentoPrincipal()
    {
        try {
            for ($i = 0; $i < count($this->getRegistros_Orcamento_Reserva_Gravar_Orcamento_Principal()); $i++) {
                $instrucao = "
                INSERT INTO orcamento(
                    nivel_orcamento,
                    referencia_orcamento,
                    descricao_orcamento,
                    quantidade_orcada_orcamento,
                    unidade_orcamento,
                    preco_unitario_orcamento,
                    preco_total_orcamento,
                    codigo_servicos_composicao_orcamento,
                    codigo_obra,
                    nome_unidade_construtiva_orcamento,
                    registro_colado_orcamento,
                    codigo_pai_colado_orcamento,
                    registro_selecionado_orcamento,
                    codigo_pai_registro_selecionado_orcamento,
                    codigo_usuario_orcamento
                ) VALUES (
                    :nivel, :referencia, :descricao, :quantidade, :unidade,
                    :preco_unitario, :preco_total, :codigo_servico, :codigo_obra,
                    :nome_unidade, :registro_colado, :codigo_pai_colado,
                    :registro_selecionado, :codigo_pai_registro_selecionado, :codigo_usuario
                )
            ";

                $comando = Conexao::Obtem()->prepare($instrucao);
                $r = $this->getRegistros_Orcamento_Reserva_Gravar_Orcamento_Principal()[$i];

                // int
                $comando->bindValue(":nivel", $r["nivel"] ?: null, $r["nivel"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":codigo_servico", $r["codigo_servico"] ?: null, $r["codigo_servico"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":codigo_obra", $r["codigo_obra"] ?: null, $r["codigo_obra"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":codigo_pai_colado", $r["codigo_pai_colado"] ?: null, $r["codigo_pai_colado"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":codigo_pai_registro_selecionado", $r["codigo_pai_registro_selecionado"] ?: null, $r["codigo_pai_registro_selecionado"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":codigo_usuario", $_SESSION["codigo_usuario"] ?: null, $_SESSION["codigo_usuario"] ? PDO::PARAM_INT : PDO::PARAM_NULL);

                // varchar
                $comando->bindValue(":referencia", $r["referencia"] ?: null, $r["referencia"] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $comando->bindValue(":descricao", $r["descricao"] ?: null, $r["descricao"] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $comando->bindValue(":unidade", $r["unidade"] ?: null, $r["unidade"] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $comando->bindValue(":nome_unidade", $r["nome_unidade_construtiva"] ?: null, $r["nome_unidade_construtiva"] ? PDO::PARAM_STR : PDO::PARAM_NULL);

                // float / decimal → como string
                $comando->bindValue(":quantidade", $r["quantidade"] ?: null, $r["quantidade"] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $comando->bindValue(":preco_unitario", $r["preco_unitario"] ?: null, $r["preco_unitario"] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                $comando->bindValue(":preco_total", $r["preco_total"] ?: null, $r["preco_total"] ? PDO::PARAM_STR : PDO::PARAM_NULL);

                // tinyint
                $comando->bindValue(":registro_colado", $r["registro_colado"] ?: null, $r["registro_colado"] ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $comando->bindValue(":registro_selecionado", $r["registro_selecionado"] ?: null, $r["registro_selecionado"] ? PDO::PARAM_INT : PDO::PARAM_NULL);

                $comando->execute();
                $ultimoId = Conexao::Obtem()->lastInsertId();
            }
            return $ultimoId;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $ex) {
            return $ex->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    // public function excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado()
    // {
    //     try {
    //         $instrucao_exclui_orcamentos_reserva_apos_atualizacao = "delete from orcamento_reserva where codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
    //         and nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva";
    //         $comando_exclui_orcamentos_reserva_apos_atualizacao = Conexao::Obtem()->prepare($instrucao_exclui_orcamentos_reserva_apos_atualizacao);
    //         $comando_exclui_orcamentos_reserva_apos_atualizacao->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
    //         $comando_exclui_orcamentos_reserva_apos_atualizacao->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
    //         $resultado_exclui_orcamentos_reserva_apos_atualizacao = $comando_exclui_orcamentos_reserva_apos_atualizacao->execute();
    //         return $resultado_exclui_orcamentos_reserva_apos_atualizacao;
    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado()
    {
        try {

            // Recebe os códigos (pode vir bagunçado)
            $codigosOrcamentoReserva =
                $this->getCodigo_Orcamento_Excluir_Registros_Orcamento_Reserva();

            $codigoObra = (int)$this->getCodigo_Obra();

            if (empty($codigosOrcamentoReserva)) {
                return false;
            }

            /*
         * 🔥 TRATAMENTO DEFINITIVO DO ARRAY
         */

            // 1️⃣ Se vier array de array → achata
            if (isset($codigosOrcamentoReserva[0]) && is_array($codigosOrcamentoReserva[0])) {
                $codigosOrcamentoReserva = array_merge(...$codigosOrcamentoReserva);
            }

            // 2️⃣ Remove valores vazios
            $codigosOrcamentoReserva = array_filter($codigosOrcamentoReserva);

            // 3️⃣ Converte tudo para inteiro
            $codigosOrcamentoReserva = array_map('intval', $codigosOrcamentoReserva);

            // 4️⃣ Remove duplicados
            $codigosOrcamentoReserva = array_values(array_unique($codigosOrcamentoReserva));

            if (empty($codigosOrcamentoReserva)) {
                return false;
            }

            /*
         * 🔥 SQL
         */

            // Cria os placeholders (?, ?, ?)
            $placeholders = implode(',', array_fill(0, count($codigosOrcamentoReserva), '?'));

            $sql = "
            DELETE FROM orcamento_reserva
            WHERE codigo_obra_orcamento_reserva = ?
            AND codigo_orcamento_reserva IN ($placeholders)
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // Primeiro parâmetro = obra, depois os códigos
            $params = array_merge([$codigoObra], $codigosOrcamentoReserva);

            return $stmt->execute($params);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }



    public function buscarTotalOrcamentosObraInformativoTotalObra()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $instrucao_busca_totalizador_obra_para_informativo_total_obra =
                    "SELECT SUM(r.preco_total_orcamento_reserva) AS total FROM orcamento_reserva r WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra";
                $comando_busca_totalizador_obra_para_informativo_total_obra = Conexao::Obtem()->prepare($instrucao_busca_totalizador_obra_para_informativo_total_obra);
                $comando_busca_totalizador_obra_para_informativo_total_obra->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
                $comando_busca_totalizador_obra_para_informativo_total_obra->execute();
                $resultado_busca_totalizador_obra_para_informativo_total_obra = $comando_busca_totalizador_obra_para_informativo_total_obra->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_totalizador_obra_para_informativo_total_obra;
            } else {
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function gravarOrcamentosReservaTabelaOrcamento()
    {
        try {
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function buscarTodosDescendentesCelulaSelecionada()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();

                $instrucao_busca_todos_descendentes_celula_selecionada = "SELECT *
            FROM orcamento_reserva
            WHERE codigo_obra_orcamento_reserva = :codigo_obra
            AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva
            AND (
                    referencia_orcamento_reserva = :referencia
                    OR referencia_orcamento_reserva LIKE :referenciaLike
                )
            ORDER BY referencia_orcamento_reserva";
                $comando_busca_todos_descendentes_celula_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_celula_selecionada);
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_celula_selecionada->execute();
                $resultado_busca_todos_descendentes_celula_selecionada = $comando_busca_todos_descendentes_celula_selecionada->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_todos_descendentes_celula_selecionada;
            } else {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();
                $instrucao_busca_todos_descendentes_celula_selecionada = "
    SELECT *
    FROM orcamento
    WHERE codigo_obra = :codigo_obra
      AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva
      AND (
            referencia_orcamento = :referencia
            OR referencia_orcamento LIKE :referenciaLike
          )
    ORDER BY referencia_orcamento
";
                $comando_busca_todos_descendentes_celula_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_celula_selecionada);
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_celula_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_celula_selecionada->execute();
                $resultado_busca_todos_descendentes_celula_selecionada = $comando_busca_todos_descendentes_celula_selecionada->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_todos_descendentes_celula_selecionada;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarTodosDescendentesEtapaSelecionada()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();

                $instrucao_busca_todos_descendentes_etapa_selecionada = "
            SELECT *
            FROM orcamento_reserva
            WHERE codigo_obra_orcamento_reserva = :codigo_obra
            AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva
            AND referencia_orcamento_reserva LIKE :referenciaLike
            AND referencia_orcamento_reserva != :referencia
            ORDER BY referencia_orcamento_reserva";
                $comando_busca_todos_descendentes_etapa_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_etapa_selecionada);
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_etapa_selecionada->execute();
                $resultado_busca_todos_descendentes_etapa_selecionada = $comando_busca_todos_descendentes_etapa_selecionada->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_todos_descendentes_etapa_selecionada;
            } else {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();
                $instrucao_busca_todos_descendentes_etapa_selecionada = "
    SELECT *
    FROM orcamento
    WHERE codigo_obra = :codigo_obra
      AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva
      AND referencia_orcamento LIKE :referenciaLike
      AND referencia_orcamento != :referencia
    ORDER BY referencia_orcamento
";
                $comando_busca_todos_descendentes_etapa_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_etapa_selecionada);
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_etapa_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_etapa_selecionada->execute();
                $resultado_busca_todos_descendentes_etapa_selecionada = $comando_busca_todos_descendentes_etapa_selecionada->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_todos_descendentes_etapa_selecionada;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarTodosDescendentesSubetapaSelecionada()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();

                $instrucao_busca_todos_descendentes_subetapa_selecionada = "
            SELECT *
            FROM orcamento_reserva
            WHERE codigo_obra_orcamento_reserva = :codigo_obra
            AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva
            AND referencia_orcamento_reserva LIKE :referenciaLike
            AND referencia_orcamento_reserva != :referencia
            ORDER BY referencia_orcamento_reserva";
                $comando_busca_todos_descendentes_subetapa_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_subetapa_selecionada);
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_subetapa_selecionada->execute();
                $resultado_busca_todos_descendentes_subetapa_selecionada = $comando_busca_todos_descendentes_subetapa_selecionada->fetchAll(PDO::FETCH_ASSOC);
                return $resultado_busca_todos_descendentes_subetapa_selecionada;
            } else {
                $recebe_referencia_orcamento = $this->getReferencia_Orcamento();

                $instrucao_busca_todos_descendentes_subetapa_selecionada = "
    SELECT *
    FROM orcamento
    WHERE codigo_obra = :codigo_obra
      AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva
      AND referencia_orcamento LIKE :referenciaLike
      AND referencia_orcamento != :referencia
    ORDER BY referencia_orcamento
";
                $comando_busca_todos_descendentes_subetapa_selecionada = Conexao::Obtem()->prepare($instrucao_busca_todos_descendentes_subetapa_selecionada);
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":codigo_obra", $this->getCodigo_Obra());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":referencia", $this->getReferencia_Orcamento());
                $comando_busca_todos_descendentes_subetapa_selecionada->bindValue(":referenciaLike", "$recebe_referencia_orcamento%");
                $comando_busca_todos_descendentes_subetapa_selecionada->execute();
                $resultado_busca_todos_descendentes_subetapa_selecionada = $comando_busca_todos_descendentes_subetapa_selecionada->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function excluirRegistroEspecificoOrcamento()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $instrucao_excluir_registro_orcamento_reserva =
                    "delete from orcamento_reserva where codigo_orcamento_reserva = :recebe_codigo_orcamento_reserva";
                $comando_excluir_registro_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_excluir_registro_orcamento_reserva);
                $comando_excluir_registro_orcamento_reserva->bindValue(":recebe_codigo_orcamento_reserva", $this->getCodigo_Orcamento());
                $resultado_excluir_registro_orcamento_reserva = $comando_excluir_registro_orcamento_reserva->execute();
                return $resultado_excluir_registro_orcamento_reserva;
            } else {
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarTodosRegistrosAbaixoCelulaConstrutivaSelecionada()
    {
        try {
            $instrucao_busca_registros_abaixo_celula_construtiva_selecionada =
                "SELECT *
            FROM orcamento
            WHERE referencia_orcamento > :referencia_orcamento
            AND codigo_obra = :codigo_obra_orcamento
            AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva_orcamento
            ORDER BY referencia_orcamento";
            $comando_busca_registros_abaixo_celula_construtiva_selecionada = Conexao::Obtem()->prepare($instrucao_busca_registros_abaixo_celula_construtiva_selecionada);
            $comando_busca_registros_abaixo_celula_construtiva_selecionada->bindValue(":referencia_orcamento", $this->getReferencia_Orcamento());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada->bindValue(":nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada->bindValue(":codigo_obra_orcamento", $this->getCodigo_Obra());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada->execute();
            $registros_abaixo_celula_construtiva_selecionada = $comando_busca_registros_abaixo_celula_construtiva_selecionada->fetchAll(PDO::FETCH_ASSOC);
            return $registros_abaixo_celula_construtiva_selecionada;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarTodosRegistrosAbaixoCelulaConstrutivaOrcamentoReservaSelecionada()
    {
        try {
            $instrucao_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva =
                "SELECT *
            FROM orcamento_reserva
            WHERE referencia_orcamento_reserva > :referencia_orcamento_reserva
            AND codigo_obra_orcamento_reserva = :codigo_obra_orcamento_reserva
            AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva_orcamento_reserva
            ORDER BY referencia_orcamento_reserva";
            $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva);
            $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva->bindValue(":referencia_orcamento_reserva", $this->getReferencia_Orcamento());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva->bindValue(":nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva->bindValue(":codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva->execute();
            $registros_abaixo_celula_construtiva_selecionada_orcamento_reserva = $comando_busca_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_abaixo_celula_construtiva_selecionada_orcamento_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarOrcamentosGravarOrcamentoReserva()
    {
        try {
            $instrucaoBuscaOrcamentosGravarOrcamentoReserva =
                "select * from orcamento where codigo_obra = :recebe_codigo_obra and nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva";
            $comando_BuscaOrcamentosGravarOrcamentoReserva = Conexao::Obtem()->prepare($instrucaoBuscaOrcamentosGravarOrcamentoReserva);
            $comando_BuscaOrcamentosGravarOrcamentoReserva->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
            $comando_BuscaOrcamentosGravarOrcamentoReserva->bindValue(":recebe_nome_unidade_construtiva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_BuscaOrcamentosGravarOrcamentoReserva->execute();
            $registros_busca_orcamentos_gravar_orcamento_reserva = $comando_BuscaOrcamentosGravarOrcamentoReserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_busca_orcamentos_gravar_orcamento_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemNivelOrcamento()
    {
        $registro_contagem_nivel_orcamento = array();

        try {
            //$valor_nome_unidade_construtiva_orcamento = $this->getNome_Unidade_Construtiva_Orcamento();
            // $instrucaoContagemNivelOrcamento = "select nivel_orcamento from orcamento where codigo_obra = :recebe_codigo_obra order by nivel_orcamento desc";
            //$instrucaoContagemNivelOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento DESC";
            $instrucaoContagemNivelOrcamento = "SELECT o.nivel_orcamento AS nivel, o.referencia_orcamento AS 
            referencia FROM orcamento AS o WHERE o.codigo_obra = :recebe_codigo_obra_principal and o.nome_unidade_construtiva_orcamento
            = :recebe_nome_unidade_construtiva_principal UNION ALL SELECT r.nivel_orcamento_reserva AS nivel, r.referencia_orcamento_reserva
             AS referencia FROM orcamento_reserva AS r WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva 
             and r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva ORDER BY nivel DESC limit 1";
            $comandoContagemNivelOrcamento = Conexao::Obtem()->prepare($instrucaoContagemNivelOrcamento);
            $comandoContagemNivelOrcamento->bindValue(":recebe_codigo_obra_principal", $this->getCodigo_Obra());
            $comandoContagemNivelOrcamento->bindValue(":recebe_nome_unidade_construtiva_principal", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemNivelOrcamento->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comandoContagemNivelOrcamento->bindvalue(":recebe_nome_unidade_construtiva_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemNivelOrcamento->execute();
            $registro_contagem_nivel_orcamento = $comandoContagemNivelOrcamento->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_nivel_orcamento["nivel"]))
                return $registro_contagem_nivel_orcamento;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaContagemReferenciaOrcamento()
    {
        $registro_contagem_referencia_orcamento = array();

        try {
            $valor_nome_unidade_construtiva_orcamento = $this->getNome_Unidade_Construtiva_Orcamento();
            $instrucaoContagemReferenciaOrcamento =
                "select nivel_orcamento,referencia_orcamento from orcamento where codigo_obra = 
             :recebe_codigo_obra and nome_unidade_construtiva_orcamento like :recebe_nome_unidade_construtiva_principal order by referencia_orcamento desc";
            // "select nivel_orcamento,referencia_orcamento from orcamento where codigo_obra = 
            // :recebe_codigo_obra and nome_unidade_construtiva_orcamento like :recebe_nome_unidade_construtiva_principal order by nivel_orcamento desc";
            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";
            $comandoContagemReferenciaOrcamento = Conexao::Obtem()->prepare($instrucaoContagemReferenciaOrcamento);
            $comandoContagemReferenciaOrcamento->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
            $comandoContagemReferenciaOrcamento->bindValue(":recebe_nome_unidade_construtiva_principal", "%$valor_nome_unidade_construtiva_orcamento%");
            $comandoContagemReferenciaOrcamento->execute();
            $registro_contagem_referencia_orcamento = $comandoContagemReferenciaOrcamento->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_orcamento["nivel_orcamento"]) && !empty($registro_contagem_referencia_orcamento["referencia_orcamento"]))
                return $registro_contagem_referencia_orcamento;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaContagemReferenciaNivelEtapaOrcamentoReserva()
    {
        $registro_contagem_referencia_nivel_etapa_orcamento_reserva = array();

        try {
            //$instrucao_verifica_contagem_referencia_nivel_etapa_orcamento_reserva = "select nivel_orcamento_reserva,referencia_orcamento_reserva from orcamento_reserva where codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva order by nivel_orcamento_reserva desc";


            //sql sendo utilizado antes

            // select nivel_orcamento_reserva,referencia_orcamento_reserva from orcamento_reserva where codigo_obra_orcamento_reserva = 
            // :recebe_codigo_obra_orcamento_reserva and nivel_orcamento_reserva = 2 and nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
            //  ORDER BY orcamento_reserva.referencia_orcamento_reserva DESC limit 1


            //funcional porém retorna a ultima etapa incrementada ja
            $instrucao_verifica_contagem_referencia_nivel_etapa_orcamento_reserva = "SELECT nivel_orcamento_reserva, referencia_orcamento_reserva
                FROM orcamento_reserva
                WHERE 
                codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                AND nivel_orcamento_reserva = 2
                AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                ORDER BY
                CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 1) AS UNSIGNED) DESC,
                CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED) DESC
                LIMIT 1;";
            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";
            $comando_verifica_contagem_referencia_nivel_etapa_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_verifica_contagem_referencia_nivel_etapa_orcamento_reserva);
            $comando_verifica_contagem_referencia_nivel_etapa_orcamento_reserva->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comando_verifica_contagem_referencia_nivel_etapa_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_verifica_contagem_referencia_nivel_etapa_orcamento_reserva->execute();
            $registro_contagem_referencia_nivel_etapa_orcamento_reserva = $comando_verifica_contagem_referencia_nivel_etapa_orcamento_reserva->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_nivel_etapa_orcamento_reserva["nivel_orcamento_reserva"]) && !empty($registro_contagem_referencia_nivel_etapa_orcamento_reserva["referencia_orcamento_reserva"]))
                return $registro_contagem_referencia_nivel_etapa_orcamento_reserva;
            else
                return [];
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemReferenciaInicialEtapaOrcamentoPrincipal()
    {
        $registro_contagem_referencia_nivel_inicial_etapa_orcamento_principal = array();

        try {
            $instrucao_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal = "SELECT 
            nivel_orcamento,
            referencia_orcamento
            FROM 
            orcamento
            WHERE 
            codigo_obra = :recebe_codigo_obra_orcamento
            AND nivel_orcamento = 2
            AND referencia_orcamento LIKE '%001%'
            and nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
            ORDER BY 
            referencia_orcamento DESC
            LIMIT 1;";

            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal = Conexao::Obtem()->prepare($instrucao_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal);
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal->execute();
            $registro_contagem_referencia_nivel_inicial_etapa_orcamento_principal = $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_principal->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_nivel_inicial_etapa_orcamento_principal["nivel_orcamento"]) && !empty($registro_contagem_referencia_nivel_inicial_etapa_orcamento_principal["referencia_orcamento"]))
                return $registro_contagem_referencia_nivel_inicial_etapa_orcamento_principal;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemReferenciaInicialEtapaOrcamentoReserva()
    {
        $registro_contagem_referencia_nivel_inicial_etapa_orcamento_reserva = array();

        try {
            //$instrucao_verifica_contagem_referencia_nivel_etapa_orcamento_reserva = "select nivel_orcamento_reserva,referencia_orcamento_reserva from orcamento_reserva where codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva order by nivel_orcamento_reserva desc";

            //funcional porém retorna a ultima etapa incrementada ja
            $instrucao_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva = "SELECT 
            nivel_orcamento_reserva,
            referencia_orcamento_reserva
            FROM 
            orcamento_reserva
            WHERE 
            codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
            AND nivel_orcamento_reserva = 2
            AND referencia_orcamento_reserva LIKE '%001%'
            and nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
            ORDER BY 
            referencia_orcamento_reserva DESC
            LIMIT 1;";
            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva);
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva->execute();
            $registro_contagem_referencia_nivel_inicial_etapa_orcamento_reserva = $comando_verifica_contagem_referencia_nivel_inicial_etapa_orcamento_reserva->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_nivel_inicial_etapa_orcamento_reserva["nivel_orcamento_reserva"]) && !empty($registro_contagem_referencia_nivel_inicial_etapa_orcamento_reserva["referencia_orcamento_reserva"]))
                return $registro_contagem_referencia_nivel_inicial_etapa_orcamento_reserva;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemReferenciaSubEtapaServicoOrcamento()
    {
        $registro_contagem_referencia_subetapa_servico_orcamento = array();

        try {
            // $instrucaoContagemReferenciaSubetapaServicoOrcamento = "SELECT referencia_orcamento FROM `orcamento` where nivel_orcamento = :recebe_nivel_orcamento 
            // and codigo_obra = :recebe_codigo_obra ORDER BY nivel_orcamento DESC";
            $instrucaoContagemReferenciaSubetapaServicoOrcamento = "SELECT referencia_orcamento FROM orcamento where nivel_orcamento = :recebe_nivel_orcamento 
            and codigo_obra = :recebe_codigo_obra and nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_principal ORDER BY orcamento.referencia_orcamento DESC";
            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";
            $comandoContagemReferenciaSubetapaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoContagemReferenciaSubetapaServicoOrcamento);
            $comandoContagemReferenciaSubetapaServicoOrcamento->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
            $comandoContagemReferenciaSubetapaServicoOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
            $comandoContagemReferenciaSubetapaServicoOrcamento->bindValue(":recebe_nome_unidade_construtiva_principal", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemReferenciaSubetapaServicoOrcamento->execute();
            $registro_contagem_referencia_subetapa_servico_orcamento = $comandoContagemReferenciaSubetapaServicoOrcamento->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_subetapa_servico_orcamento["referencia_orcamento"]))
                return $registro_contagem_referencia_subetapa_servico_orcamento;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemReferenciaSubEtapaOrcamentoReserva()
    {
        $registro_contagem_referencia_subetapa_servico_orcamento_reserva = array();

        try {
            // $instrucaoContagemReferenciaSubetapaServicoOrcamento = "SELECT referencia_orcamento FROM `orcamento` where nivel_orcamento = :recebe_nivel_orcamento 
            // and codigo_obra = :recebe_codigo_obra ORDER BY nivel_orcamento DESC";

            //estava sendo utilizado antes
            // $instrucao_contagem_referencia_subetapa_servico_orcamento_reserva = "SELECT referencia_orcamento_reserva FROM orcamento_reserva where nivel_orcamento_reserva = :recebe_nivel_orcamento_reserva and 
            // codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva and nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY orcamento_reserva.referencia_orcamento_reserva DESC";


            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";


            $instrucao_contagem_referencia_subetapa_servico_orcamento_reserva =
                "SELECT referencia_orcamento_reserva FROM orcamento_reserva WHERE nivel_orcamento_reserva = :recebe_nivel_orcamento_reserva AND codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva AND 
            nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 1) AS UNSIGNED) 
            DESC, CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 2), '.', -1) AS UNSIGNED) DESC, CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 3), '.', -1) AS 
            UNSIGNED) DESC LIMIT 1; ";
            $comando_contagem_referencia_subetapa_servico_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_contagem_referencia_subetapa_servico_orcamento_reserva);
            $comando_contagem_referencia_subetapa_servico_orcamento_reserva->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comando_contagem_referencia_subetapa_servico_orcamento_reserva->bindValue(":recebe_nivel_orcamento_reserva", $this->getNivel_Orcamento());
            $comando_contagem_referencia_subetapa_servico_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_contagem_referencia_subetapa_servico_orcamento_reserva->execute();
            $registro_contagem_referencia_subetapa_servico_orcamento_reserva = $comando_contagem_referencia_subetapa_servico_orcamento_reserva->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_subetapa_servico_orcamento_reserva["referencia_orcamento_reserva"]))
                return $registro_contagem_referencia_subetapa_servico_orcamento_reserva;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function verificaContagemReferenciaEtapaServicoOrcamento()
    {
        $registro_contagem_referencia_etapa_servico_orcamento = array();

        try {
            // $instrucaoContagemReferenciaEtapaServicoOrcamento = "SELECT referencia_orcamento FROM `orcamento` where nivel_orcamento = :recebe_nivel_orcamento 
            // and codigo_obra = :recebe_codigo_obra ORDER BY nivel_orcamento DESC"; essa daqui ja funciona bem

            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";

            // $instrucaoContagemReferenciaEtapaServicoOrcamento = "SELECT referencia_orcamento FROM `orcamento` where nivel_orcamento = :recebe_nivel_orcamento and codigo_obra = :recebe_codigo_obra ORDER BY orcamento.referencia_orcamento DESC";
            $instrucaoContagemReferenciaEtapaServicoOrcamento = "SELECT o.referencia_orcamento AS referencia FROM orcamento AS o WHERE o.nivel_orcamento = :recebe_nivel_orcamento_principal
             AND o.codigo_obra = :recebe_codigo_obra_principal and nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal UNION ALL
            SELECT r.referencia_orcamento_reserva AS referencia FROM orcamento_reserva AS r WHERE 
            r.nivel_orcamento_reserva = :recebe_nivel_orcamento_reserva AND 
            r.codigo_obra_orcamento_reserva = :recebe_codigo_orcamento_reserva and r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY referencia DESC";

            $comandoContagemReferenciaEtapaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoContagemReferenciaEtapaServicoOrcamento);
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_nivel_orcamento_principal", $this->getNivel_Orcamento());
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_codigo_obra_principal", $this->getCodigo_Obra());
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_nivel_orcamento_reserva", $this->getNivel_Orcamento());
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_codigo_orcamento_reserva", $this->getCodigo_Obra());
            $comandoContagemReferenciaEtapaServicoOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemReferenciaEtapaServicoOrcamento->execute();
            $registro_contagem_referencia_etapa_servico_orcamento = $comandoContagemReferenciaEtapaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            return $registro_contagem_referencia_etapa_servico_orcamento;
            // if (!empty($registro_contagem_referencia_etapa_servico_orcamento["referencia"]))
            //     return $registro_contagem_referencia_etapa_servico_orcamento;
            // else
            //     return [];
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaContagemReferenciaNivelServicoOrcamento()
    {
        $registro_contagem_referencia_nivel_orcamento = array();

        try {
            $instrucaoContagemReferenciaNivelOrcamento = "SELECT referencia_orcamento FROM `orcamento` where nivel_orcamento = :recebe_nivel_orcamento 
            and codigo_obra = :recebe_codigo_obra and nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal ORDER BY orcamento.referencia_orcamento DESC";
            // $instrucaoContagemReferenciaOrcamento = "SELECT nivel_orcamento,referencia_orcamento FROM orcamento where codigo_obra = :recebe_codigo_obra ORDER BY orcamento.nivel_orcamento ASC";
            $comandoContagemReferenciaNivelOrcamento = Conexao::Obtem()->prepare($instrucaoContagemReferenciaNivelOrcamento);
            $comandoContagemReferenciaNivelOrcamento->bindValue(":recebe_codigo_obra", $this->getCodigo_Obra());
            $comandoContagemReferenciaNivelOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
            $comandoContagemReferenciaNivelOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_principal", $this->getNome_Unidade_Construtiva_Orcamento());
            $comandoContagemReferenciaNivelOrcamento->execute();
            $registro_contagem_referencia_nivel_orcamento = $comandoContagemReferenciaNivelOrcamento->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_nivel_orcamento["referencia_orcamento"]))
                return $registro_contagem_referencia_nivel_orcamento;
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaContagemReferenciaNivelCelulaConstrutivaOrcamentoReserva()
    {
        $registro_contagem_referencia_nivel_orcamento_reserva = array();
        try {
            // $instrucao_contagem_referencia_nivel_orcamento_reserva = "select referencia_orcamento_reserva from orcamento_reserva where nivel_orcamento_reserva = :recebe_nivel_orcamento_reserva and codigo_obra_orcamento_reserva
            // = :recebe_codigo_obra_orcamento_reserva and nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva order by orcamento_reserva.referencia_orcamento_reserva desc limit 1";
            $instrucao_contagem_referencia_nivel_orcamento_reserva =
                "SELECT referencia_orcamento_reserva FROM orcamento_reserva WHERE nivel_orcamento_reserva = :recebe_nivel_orcamento_reserva AND codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva AND 
            nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY CAST(referencia_orcamento_reserva AS UNSIGNED) DESC LIMIT 1; ";
            $comando_contagem_referencia_nivel_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_contagem_referencia_nivel_orcamento_reserva);
            $comando_contagem_referencia_nivel_orcamento_reserva->bindValue(":recebe_nivel_orcamento_reserva", $this->getNivel_Orcamento());
            $comando_contagem_referencia_nivel_orcamento_reserva->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
            $comando_contagem_referencia_nivel_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_contagem_referencia_nivel_orcamento_reserva->execute();
            $registro_contagem_referencia_nivel_orcamento_reserva = $comando_contagem_referencia_nivel_orcamento_reserva->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_contagem_referencia_nivel_orcamento_reserva["referencia_orcamento_reserva"]))
                return $registro_contagem_referencia_nivel_orcamento_reserva;
            else
                return $registro_contagem_referencia_nivel_orcamento_reserva = [];
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function cadastrarOrcamento()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                if ($this->getNivel_Grupo() === "celula_construtiva") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,descricao_orcamento_reserva,
                    codigo_servicos_composicao_orcamento_reserva,codigo_obra_orcamento_reserva,nome_unidade_construtiva_orcamento_reserva,registro_colado_orcamento_reserva,codigo_usuario_orcamento_reserva)
                    values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_servicos_composicao_orcamento_reserva,:recebe_codigo_obra_orcamento,
                    :recebe_nome_unidade_construtiva_orcamento_reserva,:recebe_registro_colado_orcamento_reserva,:recebe_codigo_usuario_reserva)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_servicos_composicao_orcamento_reserva", $this->getCodigo_Servicos_Composicao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento_reserva", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_reserva", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else if ($this->getNivel_Grupo() === "etapa") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,descricao_orcamento_reserva
                    ,codigo_servicos_composicao_orcamento_reserva,codigo_obra_orcamento_reserva,nome_unidade_construtiva_orcamento_reserva,registro_colado_orcamento_reserva,codigo_usuario_orcamento_reserva)
                    values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_servicos_composicao_orcamento_reserva,:recebe_codigo_obra_orcamento,
                    :recebe_nome_unidade_construtiva_orcamento_reserva,:recebe_registro_colado_orcamento_reserva,:recebe_codigo_usuario_reserva)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_servicos_composicao_orcamento_reserva", $this->getCodigo_Servicos_Composicao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento_reserva", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_reserva", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else if ($this->getNivel_Grupo() === "subetapa") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,descricao_orcamento_reserva,
                    codigo_servicos_composicao_orcamento_reserva,codigo_obra_orcamento_reserva,nome_unidade_construtiva_orcamento_reserva,registro_colado_orcamento_reserva,codigo_usuario_orcamento_reserva)
                    values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_servicos_composicao_orcamento_reserva,:recebe_codigo_obra_orcamento,
                    :recebe_nome_unidade_construtiva_orcamento_reserva,:recebe_registro_colado_orcamento_reserva,:recebe_codigo_usuario_reserva)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_servicos_composicao_orcamento_reserva", $this->getCodigo_Servicos_Composicao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento_reserva", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_reserva", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else {
                    if (!empty($this->getCodigo_Servicos_Composicao_Orcamento())) {
                        $instrucaoCadastrarOrcamentoServicoReserva = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,
                        descricao_orcamento_reserva,
                        quantidade_orcada_orcamento_reserva,unidade_orcamento_reserva,preco_unitario_orcamento_reserva,preco_total_orcamento_reserva,
                        codigo_servicos_composicao_orcamento_reserva,
                        codigo_obra_orcamento_reserva,nome_unidade_construtiva_orcamento_reserva,registro_colado_orcamento_reserva,codigo_usuario_orcamento_reserva)
                        values(:recebe_nivel_orcamento,:recebe_referencia_orcamento
                        ,:recebe_descricao_orcamento,:recebe_quantidade_orcada_orcamento,
                        :recebe_sigla_unidade_orcamento,:recebe_preco_unitario_orcamento,:recebe_preco_total_orcamento,:codigo_servicos_composicao_orcamento_reserva
                        ,:recebe_codigo_obra_orcamento,:recebe_nome_unidade_construtiva_orcamento_reserva,:recebe_registro_colado_orcamento_reserva,:recebe_codigo_usuario_reserva)";
                        $comandoCadastrarOrcamentoServicoReserva = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamentoServicoReserva);
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_quantidade_orcada_orcamento", $this->getQuantidade_Orcada_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_sigla_unidade_orcamento", $this->getUnidade_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_preco_unitario_orcamento", $this->getPreco_Unitario_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_preco_total_orcamento", $this->getPreco_Total_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":codigo_servicos_composicao_orcamento_reserva", $this->getCodigo_Servicos_Composicao_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_registro_colado_orcamento_reserva", $this->getRegistro_Colado_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_codigo_usuario_reserva", $_SESSION["codigo_usuario"]);
                        $comandoCadastrarOrcamentoServicoReserva->execute();

                        $ultimoCodigoCadastradoOrcamentoServicoReserva = Conexao::Obtem()->lastInsertId();

                        return $ultimoCodigoCadastradoOrcamentoServicoReserva;
                    }
                }
            } else {
                if ($this->getNivel_Grupo() === "celula_construtiva") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento(nivel_orcamento,referencia_orcamento,descricao_orcamento,
                    codigo_obra,nome_unidade_construtiva_orcamento,registro_colado_orcamento,codigo_usuario_orcamento)values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_obra_orcamento,:recebe_nome_unidade_construtiva_orcamento,:recebe_registro_colado_orcamento,:recebe_codigo_usuario_orcamento)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_orcamento", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else if ($this->getNivel_Grupo() === "etapa") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento(nivel_orcamento,referencia_orcamento,descricao_orcamento,
                    codigo_obra,nome_unidade_construtiva_orcamento,registro_colado_orcamento,codigo_usuario_orcamento)values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_obra_orcamento,:recebe_nome_unidade_construtiva_orcamento,:recebe_registro_colado_orcamento,:recebe_codigo_usuario_orcamento)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_orcamento", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else if ($this->getNivel_Grupo() === "subetapa") {
                    $instrucaoCadastrarOrcamento = "insert into orcamento(nivel_orcamento,referencia_orcamento,descricao_orcamento
                    ,codigo_obra,nome_unidade_construtiva_orcamento,registro_colado_orcamento,codigo_usuario_orcamento)values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
                    :recebe_descricao_orcamento,:recebe_codigo_obra_orcamento,:recebe_nome_unidade_construtiva_orcamento,:recebe_registro_colado_orcamento,:recebe_codigo_usuario_orcamento)";
                    $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
                    $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                    $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento", $this->getRegistro_Colado_Orcamento());
                    $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_orcamento", $_SESSION["codigo_usuario"]);
                    $comandoCadastrarOrcamento->execute();

                    $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();

                    return $ultimoCodigoCadastradoOrcamento;
                } else {
                    if (!empty($this->getCodigo_Servicos_Composicao_Orcamento())) {
                        $instrucaoCadastrarOrcamentoServicoReserva = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,
                        descricao_orcamento_reserva,
                        quantidade_orcada_orcamento_reserva,unidade_orcamento_reserva
                        ,preco_unitario_orcamento_reserva,preco_total_orcamento_reserva,
                        codigo_servicos_composicao_orcamento_reserva,codigo_obra_orcamento_reserva,registro_colado_orcamento_reserva,codigo_usuario_orcamento_reserva)
                        values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,:recebe_descricao_orcamento,:recebe_quantidade_orcada_orcamento,
                        :recebe_sigla_unidade_orcamento,:recebe_preco_unitario_orcamento,:recebe_preco_total_orcamento,
                        :codigo_servicos_composicao_orcamento_reserva,
                        :recebe_codigo_obra_orcamento,:nome_unidade_construtiva_orcamento_reserva,:recebe_registro_colado_orcamento_reserva,:recebe_codigo_usuario_orcamento_reserva)";
                        $comandoCadastrarOrcamentoServicoReserva = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamentoServicoReserva);
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_nivel_orcamento", $this->getNivel_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_descricao_orcamento", $this->getDescricao_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_quantidade_orcada_orcamento", $this->getQuantidade_Orcada_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_sigla_unidade_orcamento", $this->getUnidade_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_preco_unitario_orcamento", $this->getPreco_Unitario_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_preco_total_orcamento", $this->getPreco_Total_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":codigo_servicos_composicao_orcamento_reserva", $this->getCodigo_Servicos_Composicao_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_codigo_obra_orcamento", $this->getCodigo_Obra());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_registro_colado_orcamento_reserva", $this->getRegistro_Colado_Orcamento());
                        $comandoCadastrarOrcamentoServicoReserva->bindValue(":recebe_codigo_usuario_orcamento_reserva", $_SESSION["codigo_usuario"]);
                        $comandoCadastrarOrcamentoServicoReserva->execute();

                        $ultimoCodigoCadastradoOrcamentoServicoReserva = Conexao::Obtem()->lastInsertId();

                        return $ultimoCodigoCadastradoOrcamentoServicoReserva;
                    }
                }
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    // public function cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva()
    // {
    //     try {
    //         for ($i = 0; $i < count($this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()); $i++) {
    //             $instrucaoCadastrarOrcamento = "insert into orcamento_reserva(nivel_orcamento_reserva,referencia_orcamento_reserva,descricao_orcamento_reserva,quantidade_orcada_orcamento_reserva,
    //             unidade_orcamento_reserva,preco_unitario_orcamento_reserva,preco_total_orcamento_reserva,codigo_servicos_composicao_orcamento_reserva,
    //             codigo_obra_orcamento_reserva,nome_unidade_construtiva_orcamento_reserva,registro_colado_orcamento_reserva,codigo_pai_colado_orcamento_reserva,
    //             registro_selecionado_orcamento_reserva,codigo_pai_registro_selecionado_orcamento_reserva,codigo_usuario_orcamento_reserva)values(:recebe_nivel_orcamento,:recebe_referencia_orcamento,
    //             :recebe_descricao_orcamento,:recebe_quantidade_orcamento,:recebe_unidade_orcamento,:recebe_preco_unitario_orcamento,:recebe_preto_total_orcamento_reserva,:recebe_codigo_servicos_composicao_orcamento,
    //             :recebe_codigo_obra_orcamento,:recebe_nome_unidade_construtiva_orcamento,:recebe_registro_colado_orcamento,:recebe_codigo_pai_orcamento_reserva,
    //             :recebe_registro_selecionado_orcamento_reserva,:recebe_codigo_pai_registro_selecionado_orcamento_reserva,:recebe_codigo_usuario_orcamento_reserva)";
    //             $comandoCadastrarOrcamento = Conexao::Obtem()->prepare($instrucaoCadastrarOrcamento);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_nivel_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["nivel_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_referencia_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["referencia_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_descricao_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["descricao_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_quantidade_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["quantidade_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_unidade_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["unidade_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_preco_unitario_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["preco_unitario_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_preto_total_orcamento_reserva", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["preco_total_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_codigo_servicos_composicao_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["codigo_servicos_composicao_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_codigo_obra_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["codigo_obra_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["nome_unidade_construtiva_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_registro_colado_orcamento", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["registro_colado_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_codigo_pai_orcamento_reserva", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["codigo_pai_colado_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_registro_selecionado_orcamento_reserva", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["registro_selecionado_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_codigo_pai_registro_selecionado_orcamento_reserva", $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva()[$i]["codigo_pai_registro_selecionado_orcamento"]);
    //             $comandoCadastrarOrcamento->bindValue(":recebe_codigo_usuario_orcamento_reserva", $_SESSION["codigo_usuario"]);
    //             $comandoCadastrarOrcamento->execute();
    //             $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();
    //         }

    //         return $ultimoCodigoCadastradoOrcamento;
    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva()
    {
        try {

            $registros = $this->getRegistros_Orcamento_Gravar_Orcamento_Reserva();

            for ($i = 0; $i < count($registros); $i++) {

                $nivelOrcamento = (int) $registros[$i]["nivel_orcamento"];

                /**
                 * REGRA DE NEGÓCIO:
                 * Somente nível >= 4 é serviço
                 * Níveis menores NÃO possuem código de composição
                 */
                $codigoServicoComposicao = null;

                if ($nivelOrcamento >= 4) {
                    $codigoServicoComposicao = !empty($registros[$i]["codigo_servicos_composicao_orcamento"])
                        ? (int) $registros[$i]["codigo_servicos_composicao_orcamento"]
                        : null;
                }

                $sql = "
                INSERT INTO orcamento_reserva (
                    nivel_orcamento_reserva,
                    referencia_orcamento_reserva,
                    descricao_orcamento_reserva,
                    quantidade_orcada_orcamento_reserva,
                    unidade_orcamento_reserva,
                    preco_unitario_orcamento_reserva,
                    preco_total_orcamento_reserva,
                    codigo_servicos_composicao_orcamento_reserva,
                    codigo_obra_orcamento_reserva,
                    nome_unidade_construtiva_orcamento_reserva,
                    registro_colado_orcamento_reserva,
                    codigo_pai_colado_orcamento_reserva,
                    registro_selecionado_orcamento_reserva,
                    codigo_pai_registro_selecionado_orcamento_reserva,
                    codigo_usuario_orcamento_reserva
                ) VALUES (
                    :nivel,
                    :referencia,
                    :descricao,
                    :quantidade,
                    :unidade,
                    :preco_unitario,
                    :preco_total,
                    :codigo_servico,
                    :codigo_obra,
                    :nome_unidade,
                    :registro_colado,
                    :codigo_pai_colado,
                    :registro_selecionado,
                    :codigo_pai_selecionado,
                    :codigo_usuario
                )
            ";

                $stmt = Conexao::Obtem()->prepare($sql);

                $stmt->bindValue(":nivel", $nivelOrcamento, PDO::PARAM_INT);
                $stmt->bindValue(":referencia", $registros[$i]["referencia_orcamento"]);
                $stmt->bindValue(":descricao", $registros[$i]["descricao_orcamento"]);
                $stmt->bindValue(":quantidade", $registros[$i]["quantidade_orcamento"]);
                $stmt->bindValue(":unidade", $registros[$i]["unidade_orcamento"]);
                $stmt->bindValue(":preco_unitario", $registros[$i]["preco_unitario_orcamento"]);
                $stmt->bindValue(":preco_total", $registros[$i]["preco_total_orcamento"]);

                // FK: NULL para níveis < 4
                if ($codigoServicoComposicao === null) {
                    $stmt->bindValue(":codigo_servico", null, PDO::PARAM_NULL);
                } else {
                    $stmt->bindValue(":codigo_servico", $codigoServicoComposicao, PDO::PARAM_INT);
                }

                $stmt->bindValue(":codigo_obra", $registros[$i]["codigo_obra_orcamento"], PDO::PARAM_INT);
                $stmt->bindValue(":nome_unidade", $registros[$i]["nome_unidade_construtiva_orcamento"]);
                $stmt->bindValue(":registro_colado", $registros[$i]["registro_colado_orcamento"]);
                $stmt->bindValue(":codigo_pai_colado", $registros[$i]["codigo_pai_colado_orcamento"]);
                $stmt->bindValue(":registro_selecionado", $registros[$i]["registro_selecionado_orcamento"]);
                $stmt->bindValue(":codigo_pai_selecionado", $registros[$i]["codigo_pai_registro_selecionado_orcamento"]);
                $stmt->bindValue(":codigo_usuario", $_SESSION["codigo_usuario"], PDO::PARAM_INT);

                $stmt->execute();

                $ultimoCodigoCadastradoOrcamento = Conexao::Obtem()->lastInsertId();
            }

            return $ultimoCodigoCadastradoOrcamento;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    // public function cadastrarOrcamentoCopiadoRecortado()
    // {
    //     try {
    //         $conn = Conexao::$conexao;

    //         for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
    //             $registro = $this->getRegistros_Copiados_Recortados()[$i];

    //             // Verificar se existe na tabela controle_registro_reserva
    //             $sqlControle = "SELECT COUNT(*) AS total
    //                             FROM controle_registro_reserva
    //                             WHERE codigo_obra_registro_reserva = :codigo_obra
    //                             AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";
    //             $stmtControle = $conn->prepare($sqlControle);
    //             $stmtControle->bindValue(':codigo_obra', $registro['codigo_obra']);
    //             $stmtControle->bindValue(':nome_unidade_construtiva', $registro['nome_unidade_construtiva']);
    //             $stmtControle->execute();
    //             $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

    //             if ($resultadoControle['total'] > 0) {
    //                 // Já existe no controle → gravar na tabela orcamento_reserva
    //                 $sqlInsert = "INSERT INTO orcamento_reserva 
    //                     (nivel_orcamento_reserva, referencia_orcamento_reserva, descricao_orcamento_reserva,
    //                     quantidade_orcada_orcamento_reserva, unidade_orcamento_reserva,
    //                     preco_unitario_orcamento_reserva, preco_total_orcamento_reserva,
    //                     codigo_obra_orcamento_reserva, nome_unidade_construtiva_orcamento_reserva)
    //                     VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario, :preco_total, :codigo_obra, :nome_unidade)";
    //             } else {
    //                 // Não existe → gravar na tabela orcamento
    //                 $sqlInsert = "INSERT INTO orcamento 
    //                     (nivel_orcamento, referencia_orcamento, descricao_orcamento,
    //                     quantidade_orcada_orcamento, unidade_orcamento,
    //                     preco_unitario_orcamento, preco_total_orcamento,
    //                     codigo_obra, nome_unidade_construtiva_orcamento)
    //                     VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario, :preco_total, :codigo_obra, :nome_unidade)";
    //             }

    //             $stmtInsert = $conn->prepare($sqlInsert);
    //             $stmtInsert->bindValue(':nivel', $registro['nivel_orcamento']);
    //             $stmtInsert->bindValue(':referencia', $registro['referencia_orcamento']);
    //             $stmtInsert->bindValue(':descricao', $registro['descricao_orcamento']);
    //             $stmtInsert->bindValue(':quantidade', $registro['quantidade_orcada_orcamento']);
    //             $stmtInsert->bindValue(':unidade', $registro['unidade_orcamento']);
    //             $stmtInsert->bindValue(':preco_unitario', $registro['preco_unitario_orcamento']);
    //             $stmtInsert->bindValue(':preco_total', $registro['preco_total_orcamento']);
    //             $stmtInsert->bindValue(':codigo_obra', $registro['codigo_obra']);
    //             $stmtInsert->bindValue(':nome_unidade', $registro['nome_unidade_construtiva']);
    //             $stmtInsert->execute();
    //         }

    //         return true; // sucesso

    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function buscarOrcamentoReorganizar()
    {
        try {
            $registro_pai = $this->getRegistros_Copiados_Recortados();

            $recebe_nivel_orcamento_pai = (int) $registro_pai["nivel_orcamento"];

            // 1️⃣ Verificar se existe na tabela controle_registro_reserva
            // $sqlControle = "SELECT COUNT(*) AS total
            // FROM controle_registro_reserva
            // WHERE codigo_obra_registro_reserva = :codigo_obra
            //   AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";

            $sqlControle = "select controle_registro_reserva from controle_registro_reserva WHERE codigo_obra_registro_reserva = :codigo_obra
              AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva ";
            $stmtControle = Conexao::Obtem()->prepare($sqlControle);
            $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
            $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
            $stmtControle->execute();
            $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

            // 2️⃣ Definir tabela e colunas dinamicamente
            // if ($resultadoControle['total'] > 0) {
            if ($resultadoControle["controle_registro_reserva"] > 0) {
                $tabela = 'orcamento_reserva';
                $coluna = [
                    'nivel' => 'nivel_orcamento_reserva',
                    'codigo_obra' => 'codigo_obra_orcamento_reserva',
                    'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
                    'codigo_orcamento' => 'codigo_orcamento_reserva',
                    'referencia_orcamento' => 'referencia_orcamento_reserva',
                    'descricao_orcamento' => 'descricao_orcamento_reserva',
                    'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
                    'unidade_orcamento' => 'unidade_orcamento_reserva',
                    'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
                    'preco_total_orcamento' => 'preco_total_orcamento_reserva',
                    'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
                ];
            } else {
                $tabela = 'orcamento';
                $coluna = [
                    'nivel' => 'nivel_orcamento',
                    'codigo_obra' => 'codigo_obra',
                    'nome_unidade' => 'nome_unidade_construtiva_orcamento',
                    'codigo_orcamento' => 'codigo_orcamento',
                    'referencia_orcamento' => 'referencia_orcamento',
                    'descricao_orcamento' => 'descricao_orcamento',
                    'quantidade_orcamento' => 'quantidade_orcada_orcamento',
                    'unidade_orcamento' => 'unidade_orcamento',
                    'preco_unitario_orcamento' => 'preco_unitario_orcamento',
                    'preco_total_orcamento' => 'preco_total_orcamento',
                    'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
                ];
            }

            // 3️⃣ Buscar o registro pai na tabela correta
            $sqlPai = "SELECT {$coluna['codigo_obra']} as codigo_obra_pai, {$coluna["referencia_orcamento"]} as referencia_pai , 
            {$coluna['nome_unidade']} as nome_unidade_pai, {$coluna['codigo_orcamento']} as codigo_orcamento_pai, {$coluna['nivel']} AS nivel_pai
            FROM {$tabela}
            WHERE {$coluna['codigo_obra']} = :codigo_obra
                AND {$coluna['nome_unidade']} = :nome_unidade
                AND {$coluna['codigo_orcamento']} = :codigo_orcamento_pai";
            $stmtPai = Conexao::Obtem()->prepare($sqlPai);
            $stmtPai->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
            $stmtPai->bindValue(':nome_unidade', $registro_pai['nome_unidade_construtiva']);
            $stmtPai->bindValue(':codigo_orcamento_pai', $registro_pai['codigo_orcamento_pai']);
            $stmtPai->execute();
            $resultado_pai = $stmtPai->fetch(PDO::FETCH_ASSOC);

            if (!$resultado_pai) {
                throw new Exception("Registro pai não encontrado na tabela {$tabela} (código {$registro_pai['codigo_orcamento_pai']}).");
            }

            $nivel_pai = (int) $resultado_pai['nivel_pai'];
            $referencia_pai = $resultado_pai["referencia_pai"];

            // $busca_registros_reorganizar =
            // "select * from {$tabela} where {$coluna['codigo_obra']} = :codigo_obra and {$coluna['nome_unidade']} = :nome_unidade
            // and {$coluna['nivel']} > 4 and {$coluna['codigo_orcamento']} > :codigo_orcamento order by {$coluna['nivel']},{$coluna['referencia_orcamento']}";

            // $busca_registros_reorganizar =
            //     "SELECT * FROM {$tabela} WHERE {$coluna['codigo_obra']} = :codigo_obra AND {$coluna['nome_unidade']} = :nome_unidade AND nivel_orcamento_reserva >= 4
            // AND CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED) >= ( SELECT CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED) FROM orcamento_reserva 
            // WHERE {$coluna['codigo_orcamento']} = :codigo_orcamento ) ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva; ";

            $busca_registros_reorganizar =
                "SELECT * FROM {$tabela} WHERE {$coluna['codigo_obra']} = :codigo_obra AND {$coluna['nome_unidade']} = :nome_unidade AND {$coluna['nivel']} >= 4
            AND CAST(REPLACE({$coluna['referencia_orcamento']}, '.', '') AS UNSIGNED) >= ( SELECT CAST(REPLACE({$coluna['referencia_orcamento']}, '.', '') AS UNSIGNED) FROM {$tabela} 
            WHERE {$coluna['codigo_orcamento']} = :codigo_orcamento ) ORDER BY {$coluna['nivel']}, {$coluna['referencia_orcamento']}; ";

            // "SELECT * FROM orcamento_reserva WHERE codigo_obra_orcamento_reserva = 1 AND nome_unidade_construtiva_orcamento_reserva = 'primeira' 
            // AND nivel_orcamento_reserva > 4 AND codigo_orcamento_reserva > 472 ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva; ";
            $comando_busca_registros_reorganizar = Conexao::Obtem()->prepare($busca_registros_reorganizar);
            $comando_busca_registros_reorganizar->bindValue(":codigo_obra", $resultado_pai["codigo_obra_pai"]);
            $comando_busca_registros_reorganizar->bindValue(":nome_unidade", $resultado_pai["nome_unidade_pai"]);
            // $comando_busca_registros_reorganizar->bindValue(":nivel", $resultado_pai["nivel_pai"]);
            $comando_busca_registros_reorganizar->bindValue(":codigo_orcamento", $resultado_pai["codigo_orcamento_pai"]);
            // $comando_busca_registros_reorganizar->bindValue(":referencia_pai", $resultado_pai["referencia_pai"]);
            $comando_busca_registros_reorganizar->execute();
            $resultado_busca_registros_reorganizar = $comando_busca_registros_reorganizar->fetchAll(PDO::FETCH_ASSOC);

            return $resultado_busca_registros_reorganizar;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarOrcamentosAbaixoAposSelecionado()
    {
        try {
            // $dados_pai = $this->getRegistros_Copiados_Recortados();
            // $instrucao_busca_servicos_abaixo_apos_selecionado = "SELECT * FROM orcamento_reserva WHERE codigo_obra_orcamento_reserva = :codigo_obra AND 
            // nome_unidade_construtiva_orcamento_reserva = :nome_unidade AND nivel_orcamento_reserva > 4 AND CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED) >= 
            // ( SELECT CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED) FROM orcamento_reserva 
            // WHERE codigo_orcamento_reserva = :codigo_orcamento_reserva )  AND codigo_orcamento_reserva <> :codigo_orcamento_reserva_excluir_registro_da_busca -- exclui o próprio registro ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva;";
            // $comando_busca_servicos_abaixo_apos_selecionado = Conexao::Obtem()->prepare($instrucao_busca_servicos_abaixo_apos_selecionado);
            // $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_obra", $dados_pai["codigo_obra"]);
            // $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":nome_unidade", $dados_pai["nome_unidade_construtiva"]);
            // $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_orcamento_reserva", $dados_pai["codigo_orcamento_pai"]);
            // $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_orcamento_reserva_excluir_registro_da_busca", $dados_pai["codigo_orcamento_pai"]);
            // $comando_busca_servicos_abaixo_apos_selecionado->execute();
            // $resultado_busca_servicos_abaixo_apos_selecionado = $comando_busca_servicos_abaixo_apos_selecionado->fetchAll(PDO::FETCH_ASSOC);
            // return $resultado_busca_servicos_abaixo_apos_selecionado;

            $dados_pai = $this->getRegistros_Copiados_Recortados();

            if ($this->getGravacao_Registros_Reserva()) {


                // 🔍 Ajuste da instrução SQL:
                // - Permite nível >= 4 (para incluir serviços de nível 4, como 01.001.001.001)
                // - Mantém a obra atual como contexto
                // - Remove filtro de nome_unidade_construtiva para não restringir demais
                // - Ordena pelo nível e pela referência (mantendo sequência lógica)
                $instrucao_busca_servicos_abaixo_apos_selecionado = "
    SELECT *
FROM orcamento_reserva
WHERE codigo_obra_orcamento_reserva = :codigo_obra
  AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva
  AND nivel_orcamento_reserva >= 4
  AND CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED) >= (
        SELECT CAST(REPLACE(referencia_orcamento_reserva, '.', '') AS UNSIGNED)
        FROM orcamento_reserva
        WHERE codigo_orcamento_reserva = :codigo_orcamento_reserva
          AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva
  )
  AND codigo_orcamento_reserva <> :codigo_orcamento_reserva_excluir_registro_da_busca
ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva;

";

                // 🔧 Prepara e executa
                $comando_busca_servicos_abaixo_apos_selecionado = Conexao::Obtem()->prepare($instrucao_busca_servicos_abaixo_apos_selecionado);
                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":nome_unidade_construtiva", $dados_pai["nome_unidade_construtiva"]);
                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_obra", $dados_pai["codigo_obra"]);
                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_orcamento_reserva", $dados_pai["codigo_orcamento_pai"]);
                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(":codigo_orcamento_reserva_excluir_registro_da_busca", $dados_pai["codigo_orcamento_pai"]);
                $comando_busca_servicos_abaixo_apos_selecionado->execute();

                $resultado_busca_servicos_abaixo_apos_selecionado = $comando_busca_servicos_abaixo_apos_selecionado->fetchAll(PDO::FETCH_ASSOC);
            } else {

                $instrucao_busca_servicos_abaixo_apos_selecionado = "
    SELECT *
    FROM orcamento
    WHERE codigo_obra = :codigo_obra
      AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva
      AND nivel_orcamento >= 4
      AND CAST(REPLACE(referencia_orcamento, '.', '') AS UNSIGNED) >= (
            SELECT CAST(REPLACE(referencia_orcamento, '.', '') AS UNSIGNED)
            FROM orcamento
            WHERE codigo_orcamento = :codigo_orcamento
              AND nome_unidade_construtiva_orcamento = :nome_unidade_construtiva
      )
      AND codigo_orcamento <> :codigo_orcamento_excluir
    ORDER BY nivel_orcamento, referencia_orcamento
";

                $comando_busca_servicos_abaixo_apos_selecionado =
                    Conexao::Obtem()->prepare($instrucao_busca_servicos_abaixo_apos_selecionado);

                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(
                    ":nome_unidade_construtiva",
                    $dados_pai["nome_unidade_construtiva"]
                );

                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(
                    ":codigo_obra",
                    $dados_pai["codigo_obra"]
                );

                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(
                    ":codigo_orcamento",
                    $dados_pai["codigo_orcamento_pai"]
                );

                $comando_busca_servicos_abaixo_apos_selecionado->bindValue(
                    ":codigo_orcamento_excluir",
                    $dados_pai["codigo_orcamento_pai"]
                );

                $comando_busca_servicos_abaixo_apos_selecionado->execute();

                $resultado_busca_servicos_abaixo_apos_selecionado =
                    $comando_busca_servicos_abaixo_apos_selecionado->fetchAll(PDO::FETCH_ASSOC);
            }

            return $resultado_busca_servicos_abaixo_apos_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function cadastrarOrcamentosCopiados()
    {
        $registros_codigos_orcamentos_gravados_copiados = array();

        $registros_preco = array();
        try {
            $registros = $this->getRegistros_Copiados_Recortados();

            for ($i = 0; $i < count($registros); $i++) {
                $registro_pai = $registros[$i]['registro_pai'];
                $registros_filhos = $registros[$i]['registros_filhos'];

                // 1️⃣ Verificar se existe na tabela controle_registro_reserva
                // $sqlControle = "SELECT COUNT(*) AS total
                //                 FROM controle_registro_reserva
                //                 WHERE codigo_obra_registro_reserva = :codigo_obra
                //                   AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";

                $sqlControle = "SELECT controle_registro_reserva
                                FROM controle_registro_reserva
                                WHERE codigo_obra_registro_reserva = :codigo_obra
                                AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";

                $stmtControle = Conexao::Obtem()->prepare($sqlControle);
                $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
                $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
                $stmtControle->execute();
                $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

                // 2️⃣ Definir tabela e colunas dinamicamente
                if ($resultadoControle['controle_registro_reserva'] > 0) {
                    $tabela = 'orcamento_reserva';
                    $this->setVerifica_Nome_Tabela_Orcamento($tabela);
                    $coluna = [
                        'nivel' => 'nivel_orcamento_reserva',
                        'codigo_obra' => 'codigo_obra_orcamento_reserva',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
                        'codigo_orcamento' => 'codigo_orcamento_reserva',
                        'referencia_orcamento' => 'referencia_orcamento_reserva',
                        'descricao_orcamento' => 'descricao_orcamento_reserva',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
                        'unidade_orcamento' => 'unidade_orcamento_reserva',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
                        'preco_total_orcamento' => 'preco_total_orcamento_reserva',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
                        'registro_colado' => 'registro_colado_orcamento_reserva',
                        'codigo_pai' => 'codigo_pai_colado_orcamento_reserva',
                        'codigo_usuario' => 'codigo_usuario_orcamento_reserva',
                    ];
                } else {
                    $tabela = 'orcamento';
                    $this->setVerifica_Nome_Tabela_Orcamento($tabela);
                    $coluna = [
                        'nivel' => 'nivel_orcamento',
                        'codigo_obra' => 'codigo_obra',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento',
                        'codigo_orcamento' => 'codigo_orcamento',
                        'referencia_orcamento' => 'referencia_orcamento',
                        'descricao_orcamento' => 'descricao_orcamento',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento',
                        'unidade_orcamento' => 'unidade_orcamento',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento',
                        'preco_total_orcamento' => 'preco_total_orcamento',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
                        'registro_colado' => 'registro_colado_orcamento',
                        'codigo_pai' => 'codigo_pai_colado_orcamento',
                        'codigo_usuario' => 'codigo_usuario_orcamento',
                    ];
                }

                for ($i = 0; $i < count($registros_filhos); $i++) {
                    $registro_filho = $registros_filhos[$i];
                    // $novo_nivel = ($registro_filho['nivel_orcamento'] >= 4) ? ($nivel_pai + 1) : $registro_filho['nivel_orcamento'];

                    $sqlInsert = "INSERT INTO {$tabela}
                                  ({$coluna['nivel']}, {$coluna['referencia_orcamento']}, {$coluna['descricao_orcamento']},
                                   {$coluna['quantidade_orcamento']}, {$coluna['unidade_orcamento']}, {$coluna['preco_unitario_orcamento']},
                                   {$coluna['preco_total_orcamento']}, {$coluna['codigo_servicos']}, 
                                   {$coluna['codigo_obra']}, {$coluna['nome_unidade']},
                                   {$coluna['registro_colado']},{$coluna['codigo_pai']},{$coluna['codigo_usuario']})
                                  VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario, :preco_total,
                                          :codigo_servico, :codigo_obra, :nome_unidade,:registro_colado,:codigo_pai, :codigo_usuario)";
                    $stmtInsert = Conexao::Obtem()->prepare($sqlInsert);
                    $stmtInsert->bindValue(':nivel', $registro_filho["nivel_orcamento"]);
                    $stmtInsert->bindValue(':referencia', $registro_filho['referencia_orcamento']);
                    $stmtInsert->bindValue(':descricao', $registro_filho['descricao_orcamento']);
                    $stmtInsert->bindValue(':quantidade', $registro_filho['quantidade_orcada_orcamento']);
                    $stmtInsert->bindValue(':unidade', $registro_filho['unidade_orcamento']);
                    $stmtInsert->bindValue(':preco_unitario', $registro_filho['preco_unitario_orcamento']);
                    $stmtInsert->bindValue(':preco_total', $registro_filho['preco_total_orcamento']);

                    $codigo_servico = $registro_filho['codigo_servico_orcamento'];
                    if (is_null($codigo_servico) || $codigo_servico === "null") {
                        $stmtInsert->bindValue(':codigo_servico', null, PDO::PARAM_NULL);
                    } else {
                        $stmtInsert->bindValue(':codigo_servico', $codigo_servico, PDO::PARAM_INT);
                    }

                    $stmtInsert->bindValue(':codigo_obra', $registro_filho['codigo_obra']);
                    $stmtInsert->bindValue(':nome_unidade', $registro_filho['nome_unidade_construtiva']);
                    $stmtInsert->bindValue(":registro_colado", $registro_filho['registro_colado']);
                    $stmtInsert->bindValue(":codigo_pai", $registro_filho['codigo_pai']);
                    $stmtInsert->bindValue(":codigo_usuario", $_SESSION["codigo_usuario"]);
                    $resultado = $stmtInsert->execute();

                    $recebe_codigo_orcamento_copiado = Conexao::Obtem()->lastInsertId();
                    array_push($registros_codigos_orcamentos_gravados_copiados, $recebe_codigo_orcamento_copiado);

                    array_push($registros_preco, $registro_filho['preco_unitario_orcamento']);
                }
            }
            return $registros_codigos_orcamentos_gravados_copiados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function cadastrarOrcamentosRecortados()
    {
        $registros_codigos_orcamentos_gravados_copiados = array();
        try {
            $registros = $this->getRegistros_Copiados_Recortados();

            for ($i = 0; $i < count($registros); $i++) {
                $registro_pai = $registros[$i]['registro_pai'];
                $registros_filhos = $registros[$i]['registros_filhos'];

                // 1️⃣ Verificar se existe na tabela controle_registro_reserva
                // $sqlControle = "SELECT COUNT(*) AS total
                //                 FROM controle_registro_reserva
                //                 WHERE codigo_obra_registro_reserva = :codigo_obra
                //                   AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";

                $sqlControle = "select controle_registro_reserva from controle_registro_reserva where codigo_obra_registro_reserva = :codigo_obra
                                   AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";
                $stmtControle = Conexao::Obtem()->prepare($sqlControle);
                $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
                $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
                $stmtControle->execute();
                $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

                // 2️⃣ Definir tabela e colunas dinamicamente
                if ($resultadoControle['controle_registro_reserva'] > 0) {
                    $tabela = 'orcamento_reserva';
                    $this->setVerifica_Nome_Tabela_Orcamento($tabela);
                    $coluna = [
                        'nivel' => 'nivel_orcamento_reserva',
                        'codigo_obra' => 'codigo_obra_orcamento_reserva',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
                        'codigo_orcamento' => 'codigo_orcamento_reserva',
                        'referencia_orcamento' => 'referencia_orcamento_reserva',
                        'descricao_orcamento' => 'descricao_orcamento_reserva',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
                        'unidade_orcamento' => 'unidade_orcamento_reserva',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
                        'preco_total_orcamento' => 'preco_total_orcamento_reserva',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
                        'registro_colado' => 'registro_colado_orcamento_reserva',
                        'codigo_pai' => 'codigo_pai_colado_orcamento_reserva',
                        'codigo_usuario' => 'codigo_usuario_orcamento_reserva',
                    ];
                } else {
                    $tabela = 'orcamento';
                    $this->setVerifica_Nome_Tabela_Orcamento($tabela);
                    $coluna = [
                        'nivel' => 'nivel_orcamento',
                        'codigo_obra' => 'codigo_obra',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento',
                        'codigo_orcamento' => 'codigo_orcamento',
                        'referencia_orcamento' => 'referencia_orcamento',
                        'descricao_orcamento' => 'descricao_orcamento',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento',
                        'unidade_orcamento' => 'unidade_orcamento',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento',
                        'preco_total_orcamento' => 'preco_total_orcamento',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
                        'registro_colado' => 'registro_colado_orcamento',
                        'codigo_pai' => 'codigo_pai_colado_orcamento',
                        'codigo_usuario' => 'codigo_usuario_orcamento',
                    ];
                }

                for ($i = 0; $i < count($registros_filhos); $i++) {
                    $registro_filho = $registros_filhos[$i];
                    // $novo_nivel = ($registro_filho['nivel_orcamento'] >= 4) ? ($nivel_pai + 1) : $registro_filho['nivel_orcamento'];

                    $sqlInsert = "INSERT INTO {$tabela}
                                  ({$coluna['nivel']}, {$coluna['referencia_orcamento']}, {$coluna['descricao_orcamento']},
                                   {$coluna['quantidade_orcamento']}, {$coluna['unidade_orcamento']}, {$coluna['preco_unitario_orcamento']},
                                   {$coluna['preco_total_orcamento']}, {$coluna['codigo_servicos']}, 
                                   {$coluna['codigo_obra']}, {$coluna['nome_unidade']},
                                   {$coluna['registro_colado']},{$coluna['codigo_pai']},{$coluna['codigo_usuario']})
                                  VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario, :preco_total,
                                          :codigo_servico, :codigo_obra, :nome_unidade,:registro_colado,:codigo_pai,:codigo_usuario)";
                    $stmtInsert = Conexao::Obtem()->prepare($sqlInsert);
                    $stmtInsert->bindValue(':nivel', $registro_filho["nivel_orcamento"]);
                    $stmtInsert->bindValue(':referencia', $registro_filho['referencia_orcamento']);
                    $stmtInsert->bindValue(':descricao', $registro_filho['descricao_orcamento']);
                    $stmtInsert->bindValue(':quantidade', $registro_filho['quantidade_orcada_orcamento']);
                    $stmtInsert->bindValue(':unidade', $registro_filho['unidade_orcamento']);
                    $stmtInsert->bindValue(':preco_unitario', $registro_filho['preco_unitario_orcamento']);
                    $stmtInsert->bindValue(':preco_total', $registro_filho['preco_total_orcamento']);

                    $codigo_servico = $registro_filho['codigo_servico_orcamento'];
                    if (is_null($codigo_servico) || $codigo_servico === "null") {
                        $stmtInsert->bindValue(':codigo_servico', null, PDO::PARAM_NULL);
                    } else {
                        $stmtInsert->bindValue(':codigo_servico', $codigo_servico, PDO::PARAM_INT);
                    }

                    $stmtInsert->bindValue(':codigo_obra', $registro_filho['codigo_obra']);
                    $stmtInsert->bindValue(':nome_unidade', $registro_filho['nome_unidade_construtiva']);
                    $stmtInsert->bindValue(":registro_colado", $registro_filho['registro_colado']);
                    $stmtInsert->bindValue(":codigo_pai", $registro_filho['codigo_pai']);
                    $stmtInsert->bindValue(":codigo_usuario", $_SESSION["codigo_usuario"]);
                    $resultado = $stmtInsert->execute();

                    $recebe_codigo_orcamento_copiado = Conexao::Obtem()->lastInsertId();
                    array_push($registros_codigos_orcamentos_gravados_copiados, $recebe_codigo_orcamento_copiado);
                }
            }
            return $registros_codigos_orcamentos_gravados_copiados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarApenasServicosOrcamentosAbaixoDoRegistroSelecionado()
    {
        try {
            // $recebe_registro_selecionado = $this->getRegistros_Copiados_Recortados();

            // $sql = "SELECT * FROM orcamento_reserva 
            //         WHERE codigo_obra_orcamento_reserva = :recebe_codigo_obra 
            //         AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade 
            //         AND nivel_orcamento_reserva > 4 
            //         AND codigo_orcamento_reserva > :recebe_codigo_orcamento 
            //         ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva";

            // $stmt = Conexao::Obtem()->prepare($sql);
            // $stmt->bindValue(":recebe_codigo_obra", $recebe_registro_selecionado["codigo_obra"]);
            // $stmt->bindValue(":recebe_nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
            // $stmt->bindValue(":recebe_codigo_orcamento", $recebe_registro_selecionado["codigo_orcamento_pai"]);
            // $stmt->execute();
            // $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // return $resultado;
            $recebe_registro_selecionado = $this->getRegistros_Copiados_Recortados();
            if ($this->getGravacao_Registros_Reserva()) {

                $sql = "
SELECT *
FROM orcamento_reserva AS o
WHERE 
    o.codigo_obra_orcamento_reserva = :recebe_codigo_obra
    AND o.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade
    AND o.nivel_orcamento_reserva >= 4
    AND o.referencia_orcamento_reserva > :referencia_base
    AND o.referencia_orcamento_reserva < '20.'
ORDER BY o.codigo_orcamento_reserva ASC
";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(":recebe_codigo_obra", $recebe_registro_selecionado["codigo_obra"]);
                $stmt->bindValue(":recebe_nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
                $stmt->bindValue(":referencia_base", $recebe_registro_selecionado["referencia_orcamento"]);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {

                $sql = "
SELECT *
FROM orcamento AS o
WHERE 
    o.codigo_obra = :recebe_codigo_obra
    AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade
    AND o.nivel_orcamento >= 4
    AND o.referencia_orcamento > :referencia_base
    AND o.referencia_orcamento < '20.'
ORDER BY o.codigo_orcamento ASC
";


                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(":recebe_codigo_obra", $recebe_registro_selecionado["codigo_obra"]);
                $stmt->bindValue(":recebe_nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
                $stmt->bindValue(":referencia_base", $recebe_registro_selecionado["referencia_orcamento"]);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }



            return $resultado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarApenasServicosAbaixoDoServicoSelecionadoSemRetornarOutros()
    {
        try {
            $recebe_registro_selecionado = $this->getRegistros_Copiados_Recortados();

            // $sql = "SELECT * FROM orcamento_reserva WHERE codigo_obra_orcamento_reserva = :codigo_obra AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade AND 
            // referencia_orcamento_reserva LIKE CONCAT( SUBSTRING_INDEX(:referencia_orcamento, '.', :nivel_orcamento - 1), '.%') 
            // AND referencia_orcamento_reserva <> :referencia_orcamento ORDER BY referencia_orcamento_reserva; ";
            $sql =
                "SELECT * FROM orcamento_reserva
            WHERE codigo_obra_orcamento_reserva = :codigo_obra
            AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade
            AND referencia_orcamento_reserva LIKE CONCAT(SUBSTRING_INDEX(:referencia_orcamento, '.', 3), '.%')
            AND referencia_orcamento_reserva <> :referencia_orcamento
            ORDER BY referencia_orcamento_reserva DESC
            LIMIT 1;
            ";

            $stmt = Conexao::Obtem()->prepare($sql);
            $stmt->bindValue(":codigo_obra", $recebe_registro_selecionado["codigo_obra"]);
            $stmt->bindValue(":nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
            $stmt->bindValue(":referencia_orcamento", $recebe_registro_selecionado["referencia_orcamento"]);
            // $stmt->bindValue(":nivel_orcamento", $recebe_registro_selecionado["nivel_orcamento"]);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarOrcamentosServicosAbaixoDoSelecionadoOrcamentoReserva()
    {
        try {
            $recebe_registro_selecionado = $this->getRegistros_Copiados_Recortados();

            if ($this->getGravacao_Registros_Reserva()) {
                $sql =
                    "SELECT * FROM orcamento_reserva WHERE codigo_obra_orcamento_reserva = :codigo_obra AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade AND referencia_orcamento_reserva > :referencia_orcamento 
            AND codigo_servicos_composicao_orcamento_reserva IS NOT NULL AND nivel_orcamento_reserva >= :nivel_orcamento ORDER BY nivel_orcamento_reserva, referencia_orcamento_reserva";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(":codigo_obra", $recebe_registro_selecionado["codigo_obra"]);
                $stmt->bindValue(":nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
                $stmt->bindValue(":referencia_orcamento", $recebe_registro_selecionado["referencia_orcamento"]);
                $stmt->bindValue(":nivel_orcamento", $recebe_registro_selecionado["nivel_orcamento"]);
                $stmt->execute();
            } else {
                $sql = "
    SELECT *
    FROM orcamento
    WHERE codigo_obra = :codigo_obra
      AND nome_unidade_construtiva_orcamento = :nome_unidade
      AND referencia_orcamento > :referencia_orcamento
      AND codigo_servicos_composicao_orcamento IS NOT NULL
      AND nivel_orcamento >= :nivel_orcamento
    ORDER BY nivel_orcamento, referencia_orcamento
";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(":codigo_obra", $recebe_registro_selecionado["codigo_obra"], PDO::PARAM_INT);
                $stmt->bindValue(":nome_unidade", $recebe_registro_selecionado["nome_unidade_construtiva"]);
                $stmt->bindValue(":referencia_orcamento", $recebe_registro_selecionado["referencia_orcamento"]);
                $stmt->bindValue(":nivel_orcamento", $recebe_registro_selecionado["nivel_orcamento"], PDO::PARAM_INT);
                $stmt->execute();
            }
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $resultado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarNivelServicoAnteriorEtapaSelecionadoOrcamento()
    {
        try {
            if ($this->getGravacao_Registros_Reserva()) {
                $instrucao_busca_nivel_servico_anterior_etapa_selecionado_orcamento =
                    "SELECT nivel_orcamento_reserva FROM orcamento_reserva WHERE referencia_orcamento_reserva < :recebe_referencia_orcamento 
            AND LENGTH(referencia_orcamento_reserva) - LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 3 and 
            nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY referencia_orcamento_reserva DESC LIMIT 1";
                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento = Conexao::Obtem()->prepare($instrucao_busca_nivel_servico_anterior_etapa_selecionado_orcamento);
                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento->execute();
                $resultado_busca_nivel_servico_anterior_etapa_selecionado_orcamento = $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento->fetch(PDO::FETCH_ASSOC);
            } else {
                $instrucao_busca_nivel_servico_anterior_etapa_selecionado_orcamento = "
    SELECT nivel_orcamento
    FROM orcamento
    WHERE referencia_orcamento < :recebe_referencia_orcamento
      AND (
            LENGTH(referencia_orcamento) 
            - LENGTH(REPLACE(referencia_orcamento, '.', ''))
          ) = 3
      AND nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
    ORDER BY referencia_orcamento DESC
    LIMIT 1
";

                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento =
                    Conexao::Obtem()->prepare(
                        $instrucao_busca_nivel_servico_anterior_etapa_selecionado_orcamento
                    );

                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento
                    ->bindValue(
                        ":recebe_referencia_orcamento",
                        $this->getReferencia_Orcamento()
                    );

                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento
                    ->bindValue(
                        ":recebe_nome_unidade_construtiva_orcamento",
                        $this->getNome_Unidade_Construtiva_Orcamento()
                    );

                $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento->execute();

                $resultado_busca_nivel_servico_anterior_etapa_selecionado_orcamento =
                    $comando_busca_nivel_servico_anterior_etapa_selecionado_orcamento
                    ->fetch(PDO::FETCH_ASSOC);
            }
            return $resultado_busca_nivel_servico_anterior_etapa_selecionado_orcamento;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function buscarOrcamentoSelecionadoNaTabelaPaiParaReorganizacaoAposColarOrcamento()
    {
        try {
            if ($this->getNivel_Orcamento() >= 4) {
                $instrucao_busca_orcamento_selecionado_reorganizacao = "SELECT o.nivel_orcamento AS nivel, o.referencia_orcamento AS referencia
                FROM orcamento AS o WHERE o.codigo_obra = :recebe_codigo_obra_principal and o.nome_unidade_construtiva_orcamento
                = :recebe_nome_unidade_construtiva_principal UNION ALL SELECT r.nivel_orcamento_reserva AS nivel, r.referencia_orcamento_reserva
                AS referencia FROM orcamento_reserva AS r WHERE 
                r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva 
                and r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva and 
                r.codigo_orcamento_reserva = :recebe_codigo_orcamento_reserva ORDER BY nivel DESC limit 1";
                $comando_busca_orcamento_selecionado_reorganizacao = Conexao::Obtem()->prepare($instrucao_busca_orcamento_selecionado_reorganizacao);
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_obra_principal", $this->getCodigo_Obra());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_nome_unidade_construtiva_principal", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                $comando_busca_orcamento_selecionado_reorganizacao->bindvalue(":recebe_nome_unidade_construtiva_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_orcamento_reserva", $this->getCodigo_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->execute();
                $registro_busca_orcamento_selecionado_reorganizacao = $comando_busca_orcamento_selecionado_reorganizacao->fetch(PDO::FETCH_ASSOC);
            } else {
                $instrucao_busca_orcamento_selecionado_reorganizacao = "SELECT o.nivel_orcamento AS nivel, o.referencia_orcamento AS referencia
                FROM orcamento AS o WHERE o.codigo_obra = :recebe_codigo_obra_principal and o.nome_unidade_construtiva_orcamento
                = :recebe_nome_unidade_construtiva_principal UNION ALL SELECT r.nivel_orcamento_reserva AS nivel, r.referencia_orcamento_reserva
                AS referencia FROM orcamento_reserva AS r WHERE 
                r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva 
                and r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva and 
                r.codigo_orcamento_reserva = :recebe_codigo_orcamento_reserva ORDER BY referencia desc limit 1";
                $comando_busca_orcamento_selecionado_reorganizacao = Conexao::Obtem()->prepare($instrucao_busca_orcamento_selecionado_reorganizacao);
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_obra_principal", $this->getCodigo_Obra());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_nome_unidade_construtiva_principal", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_obra_orcamento_reserva", $this->getCodigo_Obra());
                $comando_busca_orcamento_selecionado_reorganizacao->bindvalue(":recebe_nome_unidade_construtiva_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->bindValue(":recebe_codigo_orcamento_reserva", $this->getCodigo_Orcamento());
                $comando_busca_orcamento_selecionado_reorganizacao->execute();
                $registro_busca_orcamento_selecionado_reorganizacao = $comando_busca_orcamento_selecionado_reorganizacao->fetch(PDO::FETCH_ASSOC);
            }

            return $registro_busca_orcamento_selecionado_reorganizacao;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function atualizarOrcamentosReorganizadosColados()
    {
        // if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
        //     $tabela = "orcamento";
        //     $nivel = "nivel_orcamento";
        //     $referencia = "referencia_orcamento";
        //     $codigo = "codigo_orcamento";
        //     $codigo_pai = "codigo_pai_colado_orcamento";
        // } else {
        //     $tabela = "orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        // }

        if ($this->getGravacao_Registros_Reserva()) {
            $tabela = "orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        } else {
            $tabela = "orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $codigo = "codigo_orcamento";
            $codigo_pai = "codigo_pai_colado_orcamento";
        }

        try {
            $valores = array();
            for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
                $recebe_registro_atualizar = $this->getRegistros_Copiados_Recortados()[$i];
                array_push($valores, $recebe_registro_atualizar);
                $atualizar_orcamentos_reorganizados_colados =
                    "update {$tabela} set {$nivel} = :recebe_nivel_orcamento,
                {$referencia} = :recebe_referencia_orcamento where {$codigo} = :recebe_codigo_orcamento";
                $comando_atualizar_orcamentos_reorganizados_colados = Conexao::Obtem()->prepare($atualizar_orcamentos_reorganizados_colados);


                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_nivel_orcamento", $recebe_registro_atualizar["novo_nivel_colado_reorganizado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_referencia_orcamento", $recebe_registro_atualizar["referencia_registro_colado_reorganizado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_orcamento", $recebe_registro_atualizar["codigo_servico_colado_gravado"]);
                // $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_pai_colado_orcamento_reserva", $recebe_registro_atualizar["codigo_servico_colado_gravado"]);
                $resultado_atualizar_orcamentos_reorganizados_colados[] = $comando_atualizar_orcamentos_reorganizados_colados->execute();
            }
            return $resultado_atualizar_orcamentos_reorganizados_colados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function atualizarRegistrosServicosOrcamentosAbaixoRegistroSelecionado()
    {
        // if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
        //     $tabela = "orcamento";
        //     $nivel = "nivel_orcamento";
        //     $referencia = "referencia_orcamento";
        //     $codigo = "codigo_orcamento";
        //     $codigo_pai = "codigo_pai_colado_orcamento";
        // } else {
        //     $tabela = "orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        // }

        if ($this->getGravacao_Registros_Reserva()) {
            $tabela = "orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        } else {
            $tabela = "orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $codigo = "codigo_orcamento";
            $codigo_pai = "codigo_pai_colado_orcamento";
        }

        try {
            $valores = array();
            for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
                $recebe_registro_atualizar = $this->getRegistros_Copiados_Recortados()[$i];
                array_push($valores, $recebe_registro_atualizar);
                $atualizar_orcamentos_reorganizados_colados =
                    "update {$tabela} set {$nivel} = :recebe_nivel_orcamento,
                {$referencia} = :recebe_referencia_orcamento where {$codigo} = :recebe_codigo_orcamento";
                $comando_atualizar_orcamentos_reorganizados_colados = Conexao::Obtem()->prepare($atualizar_orcamentos_reorganizados_colados);


                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_nivel_orcamento", $recebe_registro_atualizar["novo_nivel_servico_atualizado_abaixo_selecionado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_referencia_orcamento", $recebe_registro_atualizar["referencia_servico_atualizado_abaixo_selecionado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_orcamento", $recebe_registro_atualizar["codigo_servico_atualizado_abaixo_selecionado"]);
                // $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_pai_colado_orcamento_reserva", $recebe_registro_atualizar["codigo_servico_colado_gravado"]);
                $resultado_atualizar_orcamentos_reorganizados_colados[] = $comando_atualizar_orcamentos_reorganizados_colados->execute();
            }
            return $resultado_atualizar_orcamentos_reorganizados_colados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function atualizarOrcamentosReorganizadosFilhos()
    {
        if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
            $tabela = "orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $codigo = "codigo_orcamento";
        } else {
            $tabela = "orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
        }

        try {
            $valores = array();
            for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
                $recebe_registro_atualizar = $this->getRegistros_Copiados_Recortados()[$i];
                array_push($valores, $recebe_registro_atualizar);
                $atualizar_orcamentos_reorganizados_colados =
                    "update {$tabela} set {$nivel} = :recebe_nivel_orcamento,{$referencia} = :recebe_referencia_orcamento where {$codigo} = :recebe_codigo_orcamento";
                $comando_atualizar_orcamentos_reorganizados_colados = Conexao::Obtem()->prepare($atualizar_orcamentos_reorganizados_colados);


                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_nivel_orcamento", $recebe_registro_atualizar["novo_nivel_colado_reorganizado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_referencia_orcamento", $recebe_registro_atualizar["referencia_registro_colado_reorganizado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_orcamento", $recebe_registro_atualizar["codigo_servico_colado_gravado"]);

                $resultado_atualizar_orcamentos_reorganizados_colados[] = $comando_atualizar_orcamentos_reorganizados_colados->execute();
            }
            return $resultado_atualizar_orcamentos_reorganizados_colados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarOrcamentosAposCopiarReajustar()
    {
        $registros_orcamentos = array();

        try {
            $instrucao_busca_orcamentos_apos_copiar_reajustar =
                "SELECT * FROM (
                        SELECT *, 
                            CASE 
                                WHEN codigo_orcamento_reserva = 6 THEN codigo_orcamento_reserva 
                                WHEN codigo_pai_colado_orcamento_reserva = 6 
                                    THEN 6 + 0.1 + ROW_NUMBER() OVER (ORDER BY codigo_orcamento_reserva) 
                                ELSE codigo_orcamento_reserva 
                            END AS ordenacao 
                        FROM orcamento_reserva
                        WHERE nome_unidade_construtiva_orcamento_reserva = :nome
                        AND codigo_obra_orcamento_reserva = 1
                    ) AS sub 
                    ORDER BY ordenacao";

            $comando_busca_orcamentos_apos_copiar_reajustar = Conexao::Obtem()->prepare($instrucao_busca_orcamentos_apos_copiar_reajustar);
            $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":nome", "primeira");
            // $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":nome_unidade", $this->getNome_Unidade_Construtiva_Orcamento());
            // $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":codigo_obra", $this->getCodigo_Obra());
            // $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":codigo_orcamento", $this->getCodigo_Orcamento());
            // $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":codigo_orcamento_pai", $this->getCodigo_Orcamento());
            // $comando_busca_orcamentos_apos_copiar_reajustar->bindValue(":codigo_orcamento_dois", $this->getCodigo_Orcamento());

            $comando_busca_orcamentos_apos_copiar_reajustar->execute();
            $registros_orcamentos = $comando_busca_orcamentos_apos_copiar_reajustar->fetchAll(PDO::FETCH_ASSOC);

            return $registros_orcamentos;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function excluirRegistrosOriginaisAoAposRecortar()
    {
        // if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
        //     $tabela = "orcamento";
        //     $nivel = "nivel_orcamento";
        //     $referencia = "referencia_orcamento";
        //     $codigo = "codigo_orcamento";
        //     $codigo_pai = "codigo_pai_colado_orcamento";
        // } else {
        //     $tabela = "orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        // }

        if($this->getGravacao_Registros_Reserva())
        {
            $tabela = "orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        }else{
            $tabela = "orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $codigo = "codigo_orcamento";
            $codigo_pai = "codigo_pai_colado_orcamento";
        }

        try {
            for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
                $codigo_orcamento = $this->getRegistros_Copiados_Recortados()[$i]["codigo_orcamento"];

                $instrucao_excluir_registro_orcamento_original_apos_recortar =
                    "delete from {$tabela} where {$codigo} = :recebe_codigo";
                $comando_excluir_registro_orcamento_original_apos_recortar = Conexao::Obtem()->prepare($instrucao_excluir_registro_orcamento_original_apos_recortar);
                $comando_excluir_registro_orcamento_original_apos_recortar->bindValue(":recebe_codigo", $codigo_orcamento);
                $resultado_excluir_registro_orcamento_original_apos_recortar[] = $comando_excluir_registro_orcamento_original_apos_recortar->execute();
            }

            return $resultado_excluir_registro_orcamento_original_apos_recortar;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosEtapaOrcamentoReservaSelecionado()
    {
        try {
            $instrucao_busca_registros_filhos_orcamento_selecionado =
                "SELECT * FROM orcamento_reserva WHERE nivel_orcamento_reserva = 2 AND referencia_orcamento_reserva 
            LIKE '01.___' AND referencia_orcamento_reserva != '01.001';";
            $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            $comando_busca_registros_filhos_orcamento_selecionado->execute();
            $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosCelulaOrcamentoSelecionado()
    {
        try {
            $instrucao_busca_registros_filhos_orcamento_selecionado =
                "SELECT 
                *, 
                'orcamento' AS origem
            FROM orcamento 
            WHERE nivel_orcamento = 1 
            AND referencia_orcamento > :recebe_referencia_orcamento;

            ";
            $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
            $comando_busca_registros_filhos_orcamento_selecionado->execute();
            $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosEtapaOrcamentoSelecionado()
    {
        try {
            $recebe_referencia_etapa_tamanho = strlen($this->getReferencia_Orcamento());

            if ($recebe_referencia_etapa_tamanho === 6) {
                $instrucao_busca_registros_filhos_orcamento_selecionado =
                    "SELECT 
                    codigo_orcamento_reserva AS codigo,
                    nivel_orcamento_reserva AS nivel,
                    referencia_orcamento_reserva AS referencia,
                    descricao_orcamento_reserva AS descricao,
                    quantidade_orcada_orcamento_reserva AS quantidade,
                    unidade_orcamento_reserva AS unidade,
                    preco_unitario_orcamento_reserva AS preco_unitario,
                    preco_total_orcamento_reserva AS preco_total,
                    codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                    codigo_obra_orcamento_reserva AS codigo_obra,
                    nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
                    'orcamento_reserva' AS origem
                FROM orcamento_reserva
                WHERE nivel_orcamento_reserva = 2 
                AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                -- Filtra irmãos (mesmo prefixo antes do ponto)
                AND LEFT(referencia_orcamento_reserva, 2) = LEFT(:recebe_referencia_orcamento, 2)
                -- Pega apenas posteriores
                AND referencia_orcamento_reserva > :recebe_referencia_orcamento
                ORDER BY referencia_orcamento_reserva ASC";

                $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
                $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_registros_filhos_orcamento_selecionado->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $referenciaBase = $this->getReferencia_Orcamento(); // exemplo
                $referenciaPrefixo = explode('.', $referenciaBase)[0]; // pega "010"
                $referenciaNumero = (int) explode('.', $referenciaBase)[1]; // pega "002" → 2


                // monta a parte comum
                $sql = "
                    SELECT 
                        referencia_orcamento_reserva
                    FROM orcamento_reserva
                    WHERE referencia_orcamento_reserva LIKE :prefixo
                    AND CHAR_LENGTH(referencia_orcamento_reserva) - CHAR_LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 1
                    AND CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED) > :numero_base
                    ORDER BY CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED)
                    LIMIT 1
                ";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(':prefixo', $referenciaPrefixo . '.%', PDO::PARAM_STR);
                $stmt->bindValue(':numero_base', $referenciaNumero, PDO::PARAM_INT);
                $stmt->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            // $instrucao_busca_registros_filhos_orcamento_selecionado = 

            // "SELECT 
            //     codigo_orcamento_reserva AS codigo, 
            //     descricao_orcamento_reserva AS descricao, 
            //     referencia_orcamento_reserva AS referencia, 
            //     nivel_orcamento_reserva AS nivel,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE referencia_orcamento_reserva LIKE '010.%'
            // AND CHAR_LENGTH(referencia_orcamento_reserva) - CHAR_LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 1
            // AND nivel_orcamento_reserva = 2
            // AND referencia_orcamento_reserva <> :recebe_referencia_orcamento;";

            // "SELECT 
            //     codigo_orcamento AS codigo,
            //     nivel_orcamento AS nivel,
            //     referencia_orcamento AS referencia,
            //     descricao_orcamento AS descricao,
            //     quantidade_orcada_orcamento AS quantidade,
            //     unidade_orcamento AS unidade,
            //     preco_unitario_orcamento AS preco_unitario,
            //     preco_total_orcamento AS preco_total,
            //     codigo_servicos_composicao_orcamento AS codigo_servico,
            //     codigo_obra AS codigo_obra,
            //     nome_unidade_construtiva_orcamento AS nome_unidade,
            //     'orcamento' AS origem
            // FROM orcamento 
            // WHERE nivel_orcamento = 2 
            // AND referencia_orcamento > :recebe_referencia_orcamento

            // UNION ALL

            // SELECT 
            //     codigo_orcamento_reserva AS codigo,
            //     nivel_orcamento_reserva AS nivel,
            //     referencia_orcamento_reserva AS referencia,
            //     descricao_orcamento_reserva AS descricao,
            //     quantidade_orcada_orcamento_reserva AS quantidade,
            //     unidade_orcamento_reserva AS unidade,
            //     preco_unitario_orcamento_reserva AS preco_unitario,
            //     preco_total_orcamento_reserva AS preco_total,
            //     codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            //     codigo_obra_orcamento_reserva AS codigo_obra,
            //     nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE nivel_orcamento_reserva = 2 
            // AND referencia_orcamento_reserva > :recebe_referencia_orcamento;
            // ";
            // "SELECT * 
            // FROM orcamento 
            // WHERE nivel_orcamento = 2 
            // AND referencia_orcamento > :recebe_referencia_orcamento;
            // ";
            // $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            // $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento",$this->getReferencia_Orcamento());
            // $comando_busca_registros_filhos_orcamento_selecionado->execute();
            // $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosEtapaOrcamentoPrincipalSelecionado()
    {
        try {
            $recebe_referencia_etapa_tamanho = strlen($this->getReferencia_Orcamento());

            if ($recebe_referencia_etapa_tamanho === 6) {
                // $instrucao_busca_registros_filhos_orcamento_selecionado =
                //     "SELECT 
                //         codigo_orcamento AS codigo,
                //         nivel_orcamento AS nivel,
                //         referencia_orcamento AS referencia,
                //         descricao_orcamento AS descricao,
                //         quantidade_orcada_orcamento AS quantidade,
                //         unidade_orcamento AS unidade,
                //         preco_unitario_orcamento AS preco_unitario,
                //         preco_total_orcamento AS preco_total,
                //         codigo_servicos_composicao_orcamento AS codigo_servico,
                //         codigo_obra_orcamento AS codigo_obra,
                //         nome_unidade_construtiva_orcamento AS nome_unidade,
                //         'orcamento' AS origem
                //     FROM orcamento
                //     WHERE nivel_orcamento = 2 
                //     AND nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
                //     AND referencia_orcamento > :recebe_referencia_orcamento;
                //     ";

                $instrucao_busca_registros_filhos_orcamento_selecionado =
                    "SELECT 
                    codigo_orcamento AS codigo,
                    nivel_orcamento AS nivel,
                    referencia_orcamento AS referencia,
                    descricao_orcamento AS descricao,
                    quantidade_orcada_orcamento AS quantidade,
                    unidade_orcamento AS unidade,
                    preco_unitario_orcamento AS preco_unitario,
                    preco_total_orcamento AS preco_total,
                    codigo_servicos_composicao_orcamento AS codigo_servico,
                    codigo_obra AS codigo_obra,
                    nome_unidade_construtiva_orcamento AS nome_unidade,
                    'orcamento' AS origem
                FROM orcamento
                WHERE nivel_orcamento = 2
                AND nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
                AND LEFT(referencia_orcamento, 2) = LEFT(:recebe_referencia_orcamento, 2)
                AND referencia_orcamento > :recebe_referencia_orcamento
                ORDER BY referencia_orcamento ASC;
                ";

                $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
                $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_registros_filhos_orcamento_selecionado->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $referenciaBase = $this->getReferencia_Orcamento(); // exemplo
                $referenciaPrefixo = explode('.', $referenciaBase)[0]; // pega "010"
                $referenciaNumero = (int) explode('.', $referenciaBase)[1]; // pega "002" → 2


                // monta a parte comum
                $sql = "
                    SELECT 
                        referencia_orcamento_reserva
                    FROM orcamento_reserva
                    WHERE referencia_orcamento_reserva LIKE :prefixo
                    AND CHAR_LENGTH(referencia_orcamento_reserva) - CHAR_LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 1
                    AND CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED) > :numero_base
                    ORDER BY CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED)
                    LIMIT 1
                ";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(':prefixo', $referenciaPrefixo . '.%', PDO::PARAM_STR);
                $stmt->bindValue(':numero_base', $referenciaNumero, PDO::PARAM_INT);
                $stmt->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            // $instrucao_busca_registros_filhos_orcamento_selecionado = 

            // "SELECT 
            //     codigo_orcamento_reserva AS codigo, 
            //     descricao_orcamento_reserva AS descricao, 
            //     referencia_orcamento_reserva AS referencia, 
            //     nivel_orcamento_reserva AS nivel,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE referencia_orcamento_reserva LIKE '010.%'
            // AND CHAR_LENGTH(referencia_orcamento_reserva) - CHAR_LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 1
            // AND nivel_orcamento_reserva = 2
            // AND referencia_orcamento_reserva <> :recebe_referencia_orcamento;";

            // "SELECT 
            //     codigo_orcamento AS codigo,
            //     nivel_orcamento AS nivel,
            //     referencia_orcamento AS referencia,
            //     descricao_orcamento AS descricao,
            //     quantidade_orcada_orcamento AS quantidade,
            //     unidade_orcamento AS unidade,
            //     preco_unitario_orcamento AS preco_unitario,
            //     preco_total_orcamento AS preco_total,
            //     codigo_servicos_composicao_orcamento AS codigo_servico,
            //     codigo_obra AS codigo_obra,
            //     nome_unidade_construtiva_orcamento AS nome_unidade,
            //     'orcamento' AS origem
            // FROM orcamento 
            // WHERE nivel_orcamento = 2 
            // AND referencia_orcamento > :recebe_referencia_orcamento

            // UNION ALL

            // SELECT 
            //     codigo_orcamento_reserva AS codigo,
            //     nivel_orcamento_reserva AS nivel,
            //     referencia_orcamento_reserva AS referencia,
            //     descricao_orcamento_reserva AS descricao,
            //     quantidade_orcada_orcamento_reserva AS quantidade,
            //     unidade_orcamento_reserva AS unidade,
            //     preco_unitario_orcamento_reserva AS preco_unitario,
            //     preco_total_orcamento_reserva AS preco_total,
            //     codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            //     codigo_obra_orcamento_reserva AS codigo_obra,
            //     nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE nivel_orcamento_reserva = 2 
            // AND referencia_orcamento_reserva > :recebe_referencia_orcamento;
            // ";
            // "SELECT * 
            // FROM orcamento 
            // WHERE nivel_orcamento = 2 
            // AND referencia_orcamento > :recebe_referencia_orcamento;
            // ";
            // $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            // $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento",$this->getReferencia_Orcamento());
            // $comando_busca_registros_filhos_orcamento_selecionado->execute();
            // $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosSubEtapaOrcamentoSelecionado()
    {
        try {
            // $instrucao_busca_registros_filhos_orcamento_selecionado =
            //     "SELECT *, 'orcamento' AS origem
            //     FROM orcamento
            //     WHERE nivel_orcamento = 3
            //     AND nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento
            //     AND referencia_orcamento LIKE CONCAT(
            //             SUBSTRING_INDEX(:recebe_referencia_orcamento, '.', 2), '.%'
            //         )
            //     AND referencia_orcamento != :recebe_referencia_orcamento;
            //     ";
            // $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            // $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
            // $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
            // $comando_busca_registros_filhos_orcamento_selecionado->execute();
            // $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            // return $resultado_busca_registros_filhos_orcamento_selecionado;

            $instrucao_busca_registros_filhos_orcamento_selecionado = "
    SELECT *, 'orcamento' AS origem
    FROM orcamento
    WHERE nivel_orcamento = 3
    AND nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento

    -- mesmo pai (etapa)
    AND referencia_orcamento LIKE CONCAT(
        SUBSTRING_INDEX(:recebe_referencia_orcamento, '.', 2), '.%'
    )

    -- somente irmãs posteriores
    AND referencia_orcamento > :recebe_referencia_orcamento

    -- garante que é subetapa (3 blocos)
    AND referencia_orcamento NOT LIKE '%.%.%.%'

    ORDER BY referencia_orcamento ASC
";

            $comando_busca_registros_filhos_orcamento_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_selecionado);
            $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_referencia_orcamento", $this->getReferencia_Orcamento());
            $comando_busca_registros_filhos_orcamento_selecionado->bindValue(":recebe_nome_unidade_construtiva_orcamento", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_busca_registros_filhos_orcamento_selecionado->execute();
            $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosSubEtapaOrcamentoReservaSelecionado()
    {
        try {

            $recebe_referencia_subetapa_tamanho = strlen($this->getReferencia_Orcamento());

            if ($recebe_referencia_subetapa_tamanho === 11) {
                $referenciaBase = $this->getReferencia_Orcamento();

                // Separa os componentes
                $partes = explode('.', $referenciaBase);
                $prefixo = $partes[0] . '.' . $partes[1]; // "010.004"
                $numeroAtual = (int) $partes[2]; // 1

                $sql = "
                    SELECT 
                        referencia_orcamento_reserva
                    FROM orcamento_reserva
                    WHERE referencia_orcamento_reserva LIKE :prefixo
                    AND CHAR_LENGTH(referencia_orcamento_reserva) - CHAR_LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 2
                    AND CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED) > :numero_base
                    AND SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 2) = :prefixo_sem_final AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva
                    ORDER BY CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED)
                    LIMIT 1
                ";

                $stmt = Conexao::Obtem()->prepare($sql);
                $stmt->bindValue(':prefixo', $prefixo . '.%', PDO::PARAM_STR); // Ex: "010.004.%"
                $stmt->bindValue(':prefixo_sem_final', $prefixo, PDO::PARAM_STR); // Ex: "010.004"
                $stmt->bindValue(':numero_base', $numeroAtual, PDO::PARAM_INT);
                $stmt->bindValue(':recebe_nome_unidade_construtiva_reserva', $this->getNome_Unidade_Construtiva_Orcamento(), PDO::PARAM_STR);
                $stmt->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                // $instrucao_busca_registros_filhos_orcamento_reserva_selecionado =
                //     "SELECT 
                //         codigo_orcamento_reserva AS codigo,
                //         nivel_orcamento_reserva AS nivel,
                //         referencia_orcamento_reserva AS referencia,
                //         descricao_orcamento_reserva AS descricao,
                //         quantidade_orcada_orcamento_reserva AS quantidade,
                //         unidade_orcamento_reserva AS unidade,
                //         preco_unitario_orcamento_reserva AS preco_unitario,
                //         preco_total_orcamento_reserva AS preco_total,
                //         codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //         codigo_obra_orcamento_reserva AS codigo_obra,
                //         nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
                //         'orcamento_reserva' AS origem
                //     FROM orcamento_reserva
                //     WHERE nivel_orcamento_reserva = 3
                //     AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva
                //     AND referencia_orcamento_reserva LIKE CONCAT(SUBSTRING_INDEX(:recebe_referencia_orcamento_reserva, '.', 2), '.%')
                //     AND referencia_orcamento_reserva != :recebe_referencia_orcamento_reserva;
                //     ";
                $instrucao_busca_registros_filhos_orcamento_reserva_selecionado =
                    "SELECT 
                    codigo_orcamento_reserva AS codigo,
                    nivel_orcamento_reserva AS nivel,
                    referencia_orcamento_reserva AS referencia,
                    descricao_orcamento_reserva AS descricao,
                    quantidade_orcada_orcamento_reserva AS quantidade,
                    unidade_orcamento_reserva AS unidade,
                    preco_unitario_orcamento_reserva AS preco_unitario,
                    preco_total_orcamento_reserva AS preco_total,
                    codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                    codigo_obra_orcamento_reserva AS codigo_obra,
                    nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
                    'orcamento_reserva' AS origem
                FROM orcamento_reserva
                WHERE nivel_orcamento_reserva = 3
                AND nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva
                AND SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 2) = SUBSTRING_INDEX(:recebe_referencia_orcamento_reserva, '.', 2)
                AND CAST(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', -1) AS UNSIGNED) > CAST(SUBSTRING_INDEX(:recebe_referencia_orcamento_reserva, '.', -1) AS UNSIGNED)";

                $comando_busca_registros_filhos_orcamento_reserva_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_reserva_selecionado);
                // $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_principal",$this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_reserva", $this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_nome_unidade_construtiva_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->execute();
                $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_reserva_selecionado->fetchAll(PDO::FETCH_ASSOC);
            }

            // $instrucao_busca_registros_filhos_orcamento_reserva_selecionado = 
            // "SELECT 
            //     codigo_orcamento AS codigo,
            //     nivel_orcamento AS nivel,
            //     referencia_orcamento AS referencia,
            //     descricao_orcamento AS descricao,
            //     quantidade_orcada_orcamento AS quantidade,
            //     unidade_orcamento AS unidade,
            //     preco_unitario_orcamento AS preco_unitario,
            //     preco_total_orcamento AS preco_total,
            //     codigo_servicos_composicao_orcamento AS codigo_servico,
            //     codigo_obra AS codigo_obra,
            //     nome_unidade_construtiva_orcamento AS nome_unidade,
            //     'orcamento' AS origem
            // FROM orcamento 
            // WHERE nivel_orcamento = 3
            // AND referencia_orcamento > :recebe_referencia_orcamento_principal

            // UNION ALL

            // SELECT 
            //     codigo_orcamento_reserva AS codigo,
            //     nivel_orcamento_reserva AS nivel,
            //     referencia_orcamento_reserva AS referencia,
            //     descricao_orcamento_reserva AS descricao,
            //     quantidade_orcada_orcamento_reserva AS quantidade,
            //     unidade_orcamento_reserva AS unidade,
            //     preco_unitario_orcamento_reserva AS preco_unitario,
            //     preco_total_orcamento_reserva AS preco_total,
            //     codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            //     codigo_obra_orcamento_reserva AS codigo_obra,
            //     nome_unidade_construtiva_orcamento_reserva AS nome_unidade,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE nivel_orcamento_reserva = 3
            // AND referencia_orcamento_reserva > :recebe_referencia_orcamento_reserva;
            // ";
            // $comando_busca_registros_filhos_orcamento_reserva_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_reserva_selecionado);
            // $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_principal",$this->getReferencia_Orcamento());
            // $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_reserva",$this->getReferencia_Orcamento());
            // $comando_busca_registros_filhos_orcamento_reserva_selecionado->execute();
            // $resultado_busca_registros_filhos_orcamento_selecionado = $comando_busca_registros_filhos_orcamento_reserva_selecionado->fetchAll(PDO::FETCH_ASSOC);
            return $resultado_busca_registros_filhos_orcamento_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarRegistrosFilhosCelulaOrcamentoReservaSelecionado()
    {
        try {
            $recebe_referencia = (int) $this->getReferencia_Orcamento();
            if ($this->getReferencia_Orcamento() !== "010") {
                $instrucao_busca_registros_filhos_orcamento_reserva_selecionado =
                    //     "SELECT 
                    // codigo_orcamento_reserva AS codigo, 
                    // descricao_orcamento_reserva AS descricao, 
                    // referencia_orcamento_reserva AS referencia, 
                    // nivel_orcamento_reserva AS nivel,
                    // 'orcamento_reserva' AS origem
                    // FROM orcamento_reserva
                    // WHERE nivel_orcamento_reserva = 1
                    // AND referencia_orcamento_reserva > :recebe_referencia_orcamento_reserva";
                    "SELECT 
                    codigo_orcamento_reserva AS codigo,
                    descricao_orcamento_reserva AS descricao,
                    referencia_orcamento_reserva AS referencia,
                    nivel_orcamento_reserva AS nivel,
                    'orcamento_reserva' AS origem
                FROM orcamento_reserva
                WHERE nivel_orcamento_reserva = 1
                AND referencia_orcamento_reserva > :recebe_referencia_orcamento_reserva
                AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade_construtiva_orcamento_reserva;
                ";
                $comando_busca_registros_filhos_orcamento_reserva_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_reserva_selecionado);
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_reserva", $this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->execute();
                $resultado_busca_registros_filhos_orcamento_reserva_selecionado = $comando_busca_registros_filhos_orcamento_reserva_selecionado->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getReferencia_Orcamento() === "010") {
                $instrucao_busca_registros_filhos_orcamento_reserva_selecionado =
                    "SELECT 
                    codigo_orcamento_reserva AS codigo, 
                    descricao_orcamento_reserva AS descricao, 
                    referencia_orcamento_reserva AS referencia, 
                    nivel_orcamento_reserva AS nivel,
                    'orcamento_reserva' AS origem
                FROM orcamento_reserva
                WHERE nivel_orcamento_reserva = 1
                AND LENGTH(referencia_orcamento_reserva) = 3
                AND referencia_orcamento_reserva > :recebe_referencia_orcamento_reserva";
                $comando_busca_registros_filhos_orcamento_reserva_selecionado = Conexao::Obtem()->prepare($instrucao_busca_registros_filhos_orcamento_reserva_selecionado);
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento_reserva", $this->getReferencia_Orcamento());
                // $comando_busca_registros_filhos_orcamento_reserva_selecionado->bindValue(":recebe_referencia_orcamento",$this->getReferencia_Orcamento());
                $comando_busca_registros_filhos_orcamento_reserva_selecionado->execute();
                $resultado_busca_registros_filhos_orcamento_reserva_selecionado = $comando_busca_registros_filhos_orcamento_reserva_selecionado->fetchAll(PDO::FETCH_ASSOC);
            }


            // $instrucao_busca_registros_filhos_orcamento_reserva_selecionado = 
            // "SELECT 
            //     codigo_orcamento_reserva AS codigo, 
            //     descricao_orcamento_reserva AS descricao, 
            //     referencia_orcamento_reserva AS referencia, 
            //     nivel_orcamento_reserva AS nivel,
            //     'orcamento_reserva' AS origem
            // FROM orcamento_reserva
            // WHERE nivel_orcamento_reserva = 1
            // AND referencia_orcamento_reserva > :recebe_referencia_orcamento_reserva

            // UNION ALL

            // SELECT 
            //     codigo_orcamento AS codigo, 
            //     descricao_orcamento AS descricao, 
            //     referencia_orcamento AS referencia, 
            //     nivel_orcamento AS nivel,
            //     'orcamento' AS origem
            // FROM orcamento
            // WHERE nivel_orcamento = 1
            // AND referencia_orcamento > :recebe_referencia_orcamento;
            // ";

            return $resultado_busca_registros_filhos_orcamento_reserva_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarReferenciaServicoOrcamentoReserva()
    {
        try {
            $instrucao_busca_referencia_orcamento_reserva =
                "SELECT nivel_orcamento_reserva, referencia_orcamento_reserva FROM orcamento_reserva WHERE nivel_orcamento_reserva >= 4 and 
            nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva ORDER BY referencia_orcamento_reserva DESC LIMIT 1";
            $comando_busca_referencia_orcamento_reserva = Conexao::Obtem()->prepare($instrucao_busca_referencia_orcamento_reserva);
            // $comando_busca_referencia_orcamento_reserva->bindValue(":recebe_nivel_orcamento_reserva",$this->getNivel_Orcamento());
            $comando_busca_referencia_orcamento_reserva->bindValue(":recebe_nome_unidade_construtiva_orcamento_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_busca_referencia_orcamento_reserva->execute();
            $resultado_busca_referencia_orcamento_reserva = $comando_busca_referencia_orcamento_reserva->fetch(PDO::FETCH_ASSOC);

            if ($resultado_busca_referencia_orcamento_reserva)
                return $resultado_busca_referencia_orcamento_reserva;
            else
                return $resultado_busca_referencia_orcamento_reserva = "";
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarNivelOrcamentoReservaGeracaoServicoCelulaConstrutiva()
    {
        try {
            $instrucao_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva =
                "SELECT nivel_orcamento_reserva, referencia_orcamento_reserva FROM orcamento_reserva WHERE nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_reserva and
             nivel_orcamento_reserva = ( SELECT MAX(nivel_orcamento_reserva) FROM orcamento_reserva )";
            $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva = Conexao::Obtem()->prepare($instrucao_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva);
            $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva->bindValue(":recebe_nome_unidade_construtiva_reserva", $this->getNome_Unidade_Construtiva_Orcamento());
            $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva->execute();
            $resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva = $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva->fetch(PDO::FETCH_ASSOC);
            return $resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarMaiorReferenciaOrcamento()
    {
        try {
            $instrucao_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva =
                "SELECT referencia_orcamento_reserva
            FROM orcamento_reserva
            WHERE nivel_orcamento_reserva >= 4
            ORDER BY
            LPAD(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 1), 3, '0') DESC,
            LPAD(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 2), '.', -1), 3, '0') DESC,
            LPAD(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 3), '.', -1), 3, '0') DESC,
            LPAD(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia_orcamento_reserva, '.', 4), '.', -1), 3, '0') DESC
            LIMIT 1;";
            $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva = Conexao::Obtem()->prepare($instrucao_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva);
            $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva->execute();
            $resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva = $comando_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva->fetch(PDO::FETCH_ASSOC);
            return $resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscarMaiorServicoAposSelecionadoEtapa()
    {
        try {
            $recebe_referencia = $this->getReferencia_Orcamento();
            $instrucao_buscar_maior_servico_apos_selecionado_etapa =
                "SELECT *
            FROM orcamento_reserva
            WHERE referencia_orcamento_reserva LIKE :recebe_referencia_orcamento
            AND LENGTH(referencia_orcamento_reserva) - LENGTH(REPLACE(referencia_orcamento_reserva, '.', '')) = 3
            ORDER BY referencia_orcamento_reserva DESC
            LIMIT 1;";
            $comando_buscar_maior_servico_apos_selecionado_etapa = Conexao::Obtem()->prepare($instrucao_buscar_maior_servico_apos_selecionado_etapa);
            $comando_buscar_maior_servico_apos_selecionado_etapa->bindValue(":recebe_referencia_orcamento", "$recebe_referencia%");
            $comando_buscar_maior_servico_apos_selecionado_etapa->execute();
            $resultado_comando_buscar_maior_servico_apos_selecionado_etapa = $comando_buscar_maior_servico_apos_selecionado_etapa->fetch(PDO::FETCH_ASSOC);
            return $resultado_comando_buscar_maior_servico_apos_selecionado_etapa;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function cadastrarOrcamentoGeradoAposSelecionado()
    {
        // if ($this->getGravacao_Registros_Reserva()) {
        //     $tabela = "orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $descricao = "descricao_orcamento_reserva";
        //     $quantidade = "quantidade_orcada_orcamento_reserva";
        //     $unidade = "unidade_orcamento_reserva";
        //     $preco_unitario = "preco_unitario_orcamento_reserva";
        //     $preco_total = "preco_total_orcamento_reserva";
        //     $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
        //     $codigo_obra = "codigo_obra_orcamento_reserva";
        //     $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
        //     $registro_colado = "registro_colado_orcamento_reserva";
        //     $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
        //     $registro_selecionado = "registro_selecionado_orcamento_reserva";
        //     $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
        //     $codigo_usuario = "codigo_usuario_orcamento_reserva";
        //     // $this->setVerifica_Nome_Tabela_Orcamento("orcamento_reserva");
        //     $verifica = "entrou aqui pois e para gravar reserva 1";
        // } else if ($this->getGravacao_Registros_Reserva() === false && $this->getNivel_Grupo() !== "servico") {
        //     $tabela = "orcamento";
        //     $codigo = "codigo_orcamento";
        //     $nivel = "nivel_orcamento";
        //     $referencia = "referencia_orcamento";
        //     $descricao = "descricao_orcamento";
        //     $quantidade = "quantidade_orcamento";
        //     $preco_unitario = "preco_unitario_orcamento";
        //     $preco_total = "preco_total_orcamento";
        //     $codigo_servico = "codigo_servicos_composicao_orcamento";
        //     $codigo_obra = "codigo_obra";
        //     $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento";
        //     $registro_colado = "registro_colado_orcamento";
        //     $codigo_pai_colado = "codigo_pai_colado_orcamento";
        //     $registro_selecionado = "registro_selecionado_orcamento";
        //     $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento";
        //     $codigo_usuario = "codigo_usuario_orcamento";
        //     // $this->setVerifica_Nome_Tabela_Orcamento("orcamento");
        //     $verifica = "entrou aqui pois e para gravar principal";
        // } else if ($this->getGravacao_Registros_Reserva() === false && $this->getNivel_Grupo() === "servico") {
        //     $tabela = "orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $descricao = "descricao_orcamento_reserva";
        //     $quantidade = "quantidade_orcada_orcamento_reserva";
        //     $unidade = "unidade_orcamento_reserva";
        //     $preco_unitario = "preco_unitario_orcamento_reserva";
        //     $preco_total = "preco_total_orcamento_reserva";
        //     $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
        //     $codigo_obra = "codigo_obra_orcamento_reserva";
        //     $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
        //     $registro_colado = "registro_colado_orcamento_reserva";
        //     $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
        //     $registro_selecionado = "registro_selecionado_orcamento_reserva";
        //     $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
        //     $codigo_usuario = "codigo_usuario_orcamento_reserva";
        //     $verifica = "entrou aqui pois e para gravar reserva 2";
        // }

        if ($this->getGravacao_Registros_Reserva()) {
            $tabela = "orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $descricao = "descricao_orcamento_reserva";
            $quantidade = "quantidade_orcada_orcamento_reserva";
            $unidade = "unidade_orcamento_reserva";
            $preco_unitario = "preco_unitario_orcamento_reserva";
            $preco_total = "preco_total_orcamento_reserva";
            $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
            $codigo_obra = "codigo_obra_orcamento_reserva";
            $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
            $registro_colado = "registro_colado_orcamento_reserva";
            $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
            $registro_selecionado = "registro_selecionado_orcamento_reserva";
            $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
            $codigo_usuario = "codigo_usuario_orcamento_reserva";
            // $this->setVerifica_Nome_Tabela_Orcamento("orcamento_reserva");
            $verifica = "entrou aqui pois e para gravar reserva 1";
        } else if ($this->getGravacao_Registros_Reserva() === false) {
            $tabela = "orcamento";
            $codigo = "codigo_orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $descricao = "descricao_orcamento";
            $quantidade = "quantidade_orcada_orcamento";
            $unidade = "unidade_orcamento";
            $preco_unitario = "preco_unitario_orcamento";
            $preco_total = "preco_total_orcamento";
            $codigo_servico = "codigo_servicos_composicao_orcamento";
            $codigo_obra = "codigo_obra";
            $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento";
            $registro_colado = "registro_colado_orcamento";
            $codigo_pai_colado = "codigo_pai_colado_orcamento";
            $registro_selecionado = "registro_selecionado_orcamento";
            $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento";
            $codigo_usuario = "codigo_usuario_orcamento";
            // $this->setVerifica_Nome_Tabela_Orcamento("orcamento");
            $verifica = "entrou aqui pois e para gravar principal";
        }
        // else if ($this->getGravacao_Registros_Reserva() === false && $this->getNivel_Grupo() === "servico") {
        //     $tabela = "orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $descricao = "descricao_orcamento_reserva";
        //     $quantidade = "quantidade_orcada_orcamento_reserva";
        //     $unidade = "unidade_orcamento_reserva";
        //     $preco_unitario = "preco_unitario_orcamento_reserva";
        //     $preco_total = "preco_total_orcamento_reserva";
        //     $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
        //     $codigo_obra = "codigo_obra_orcamento_reserva";
        //     $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
        //     $registro_colado = "registro_colado_orcamento_reserva";
        //     $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
        //     $registro_selecionado = "registro_selecionado_orcamento_reserva";
        //     $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
        //     $codigo_usuario = "codigo_usuario_orcamento_reserva";
        //     $verifica = "entrou aqui pois e para gravar reserva 2";
        // }

        if ($this->getNivel_Grupo() === "celula_construtiva") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "etapa") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "subetapa") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "servico") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao}
                ,{$quantidade},{$unidade},{$preco_unitario},{$preco_total},{$codigo_servico},{$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado}
                ,{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,:recebe_quantidade,:recebe_unidade,:recebe_preco_unitario,:recebe_preco_total,
                :recebe_codigo_servico,:recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_quantidade", $this->registros_reorganizar_orcamento_selecionado[$i]["quantidade"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_unidade", $this->registros_reorganizar_orcamento_selecionado[$i]["unidade"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_preco_unitario", $this->registros_reorganizar_orcamento_selecionado[$i]["preco_unitario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_preco_total", $this->registros_reorganizar_orcamento_selecionado[$i]["preco_total"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_servico", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_servico"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        }

        return $resultado_cadastra_orcamento_gerado_apos_selecionado;
    }

    public function atualizarRegistroFilhoAposGravacaoSelecionado()
    {
        try {

            if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
                $tabela = "orcamento";
                $nivel = "nivel_orcamento";
                $referencia = "referencia_orcamento";
                $codigo = "codigo_orcamento";
            } else {
                $tabela = "orcamento_reserva";
                $nivel = "nivel_orcamento_reserva";
                $referencia = "referencia_orcamento_reserva";
                $codigo = "codigo_orcamento_reserva";
            }

            if ($this->getNivel_Grupo() === "celula_construtiva") {
                for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                    if ($this->registros_reorganizar_orcamento_selecionado[$i]["tabela"] === "orcamento") {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento set nivel_orcamento = :recebe_nivel, referencia_orcamento = :recebe_referencia where codigo_orcamento = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    } else {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento_reserva set nivel_orcamento_reserva = :recebe_nivel, referencia_orcamento_reserva = :recebe_referencia where codigo_orcamento_reserva = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    }
                }
            } else if ($this->getNivel_Grupo() === "etapa") {
                for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                    if ($this->registros_reorganizar_orcamento_selecionado[$i]["tabela"] === "orcamento") {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento set nivel_orcamento = :recebe_nivel, referencia_orcamento = :recebe_referencia where codigo_orcamento = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    } else {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento_reserva set nivel_orcamento_reserva = :recebe_nivel, referencia_orcamento_reserva = :recebe_referencia where codigo_orcamento_reserva = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    }
                }
            } else if ($this->getNivel_Grupo() === "subetapa") {
                for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                    if ($this->registros_reorganizar_orcamento_selecionado[$i]["tabela"] === "orcamento") {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento set nivel_orcamento = :recebe_nivel, referencia_orcamento = :recebe_referencia where codigo_orcamento = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    } else {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento_reserva set nivel_orcamento_reserva = :recebe_nivel, referencia_orcamento_reserva = :recebe_referencia where codigo_orcamento_reserva = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    }
                }
            } else if ($this->getNivel_Grupo() === "servico") {
                for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                    if ($this->registros_reorganizar_orcamento_selecionado[$i]["tabela"] === "orcamento") {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento set nivel_orcamento = :recebe_nivel, referencia_orcamento = :recebe_referencia where codigo_orcamento = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    } else {
                        $instrucao_atualizar_registro_filho_apos_gerar_selecionado =
                            "update orcamento_reserva set nivel_orcamento_reserva = :recebe_nivel, referencia_orcamento_reserva = :recebe_referencia where codigo_orcamento_reserva = :recebe_codigo";
                        $comando_atualizar_registro_filho_apos_gerar_selecionado = Conexao::Obtem()->prepare($instrucao_atualizar_registro_filho_apos_gerar_selecionado);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                        $comando_atualizar_registro_filho_apos_gerar_selecionado->bindValue(":recebe_codigo", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_orcamento"]);
                        $resultado_atualizar_registros_filho_apos_gerar_selecionado[] = $comando_atualizar_registro_filho_apos_gerar_selecionado->execute();
                    }
                }
            }
            return $resultado_atualizar_registros_filho_apos_gerar_selecionado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    // public function buscarOrcamentoColadoReorganizadoAjustarFilhosOrcamento()
    // {
    //     try{
    //             $registros = $this->getRegistros_Copiados_Recortados();

    //             for ($i = 0; $i < count($registros); $i++) {
    //                 $registro_pai = $registros[$i]['registro_pai'];

    //                 // 1️⃣ Verificar se existe na tabela controle_registro_reserva
    //                 $sqlControle = "SELECT COUNT(*) AS total
    //                                 FROM controle_registro_reserva
    //                                 WHERE codigo_obra_registro_reserva = :codigo_obra
    //                                   AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";
    //                 $stmtControle = Conexao::Obtem()->prepare($sqlControle);
    //                 $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
    //                 $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
    //                 $stmtControle->execute();
    //                 $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

    //                 // 2️⃣ Definir tabela e colunas dinamicamente
    //                 if ($resultadoControle['total'] > 0) {
    //                     $tabela = 'orcamento_reserva';
    //                     $this->setVerifica_Nome_Tabela_Orcamento($tabela);
    //                     $coluna = [
    //                         'nivel' => 'nivel_orcamento_reserva',
    //                         'codigo_obra' => 'codigo_obra_orcamento_reserva',
    //                         'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
    //                         'codigo_orcamento' => 'codigo_orcamento_reserva',
    //                         'referencia_orcamento' => 'referencia_orcamento_reserva',
    //                         'descricao_orcamento' => 'descricao_orcamento_reserva',
    //                         'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
    //                         'unidade_orcamento' => 'unidade_orcamento_reserva',
    //                         'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
    //                         'preco_total_orcamento' => 'preco_total_orcamento_reserva',
    //                         'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
    //                         'registro_colado' => 'registro_colado_orcamento_reserva',
    //                     ];
    //                 } else {
    //                     $tabela = 'orcamento';
    //                     $this->setVerifica_Nome_Tabela_Orcamento($tabela);
    //                     $coluna = [
    //                         'nivel' => 'nivel_orcamento',
    //                         'codigo_obra' => 'codigo_obra',
    //                         'nome_unidade' => 'nome_unidade_construtiva_orcamento',
    //                         'codigo_orcamento' => 'codigo_orcamento',
    //                         'referencia_orcamento' => 'referencia_orcamento',
    //                         'descricao_orcamento' => 'descricao_orcamento',
    //                         'quantidade_orcamento' => 'quantidade_orcada_orcamento',
    //                         'unidade_orcamento' => 'unidade_orcamento',
    //                         'preco_unitario_orcamento' => 'preco_unitario_orcamento',
    //                         'preco_total_orcamento' => 'preco_total_orcamento',
    //                         'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
    //                         'registro_colado' => 'registro_colado_orcamento',
    //                     ];
    //                 }
    //             }
    //     }catch (PDOException $e) {
    //         return $e->getMessage();
    //     } catch (Exception $e) {
    //         return $e->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function cadastrarOrcamentoCopiadoRecortado()
    {
        try {
            // // $conn = Conexao::$conexao;
            // $registros = $this->getRegistros_Copiados_Recortados();

            // for ($i = 0; $i < count($registros); $i++) {
            //     $registro_pai = $registros[$i]['registro_pai']; // O registro a ser inserido como filho
            //     $registros_filhos = $registros[$i]['registros_filhos']; // Agora é um array de registros filhos

            //     // 1️⃣ Buscar o registro pai (ANTES da verificação de controle!)
            //     $sqlPai = "SELECT codigo_obra_orcamento_reserva, nome_unidade_construtiva_orcamento_reserva, codigo_orcamento_reserva, nivel_orcamento_reserva
            //      AS nivel_pai
            //     FROM orcamento_reserva
            //     WHERE codigo_obra_orcamento_reserva = :codigo_obra
            //         AND nome_unidade_construtiva_orcamento_reserva = :nome_unidade
            //         AND codigo_orcamento_reserva = :codigo_orcamento_pai";
            //     $stmtPai = Conexao::Obtem()->prepare($sqlPai);
            //     $stmtPai->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
            //     $stmtPai->bindValue(':nome_unidade', $registro_pai['nome_unidade_construtiva']);
            //     $stmtPai->bindValue(':codigo_orcamento_pai', $registro_pai['codigo_orcamento_pai']);
            //     $stmtPai->execute();
            //     $resultado_pai = $stmtPai->fetch(PDO::FETCH_ASSOC);

            //     if (!$resultado_pai) {
            //         throw new Exception("Registro pai não encontrado (código {$registro_pai['codigo_orcamento_pai']}).");
            //     }

            //     $nivel_pai = (int) $resultado_pai['nivel_pai'];

            //     // // 2️⃣ Verificar se existe na tabela controle_registro_reserva (usando nome_unidade do PAI!)
            //     $sqlControle = "SELECT COUNT(*) AS total
            //                     FROM controle_registro_reserva
            //                     WHERE codigo_obra_registro_reserva = :codigo_obra
            //                     AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";
            //     $stmtControle = Conexao::Obtem()->prepare($sqlControle);
            //     $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
            //     $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
            //     $stmtControle->execute();
            //     $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

            //     // Define tabela e colunas dinamicamente
            //     if ($resultadoControle['total'] > 0) {
            //         $tabela = 'orcamento_reserva';
            //         $coluna = [
            //             'nivel' => 'nivel_orcamento_reserva',
            //             'codigo_obra' => 'codigo_obra_orcamento_reserva',
            //             'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
            //             'codigo_orcamento' => 'codigo_orcamento_reserva',
            //             'referencia_orcamento' => 'referencia_orcamento_reserva',
            //             'descricao_orcamento' => 'descricao_orcamento_reserva',
            //             'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
            //             'unidade_orcamento' => 'unidade_orcamento_reserva',
            //             'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
            //             'preco_total_orcamento' => 'preco_total_orcamento_reserva',
            //             'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
            //         ];
            //     } else {
            //         $tabela = 'orcamento';
            //         $coluna = [
            //             'nivel' => 'nivel_orcamento',
            //             'codigo_obra' => 'codigo_obra',
            //             'nome_unidade' => 'nome_unidade_construtiva_orcamento',
            //             'codigo_orcamento' => 'codigo_orcamento',
            //             'referencia_orcamento' => 'referencia_orcamento',
            //             'descricao_orcamento' => 'descricao_orcamento',
            //             'quantidade_orcamento' => 'quantidade_orcada_orcamento',
            //             'unidade_orcamento' => 'unidade_orcamento',
            //             'preco_unitario_orcamento' => 'preco_unitario_orcamento',
            //             'preco_total_orcamento' => 'preco_total_orcamento',
            //             'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
            //         ];
            //     }

            //     // 3️⃣ Atualizar os registros filhos já existentes para empurrar um nível abaixo (usando nome_unidade do PAI!)
            //     if ($nivel_pai >= 4) {
            //         $sqlUpdate = "UPDATE $tabela
            //                     SET {$coluna['nivel']} = {$coluna['nivel']} + 1
            //                     WHERE {$coluna['codigo_obra']} = :codigo_obra
            //                         AND {$coluna['nome_unidade']} = :nome_unidade
            //                         AND {$coluna['nivel']} >= 4
            //                         AND {$coluna['nivel']} > :nivel_pai";
            //         $stmtUpdate = Conexao::Obtem()->prepare($sqlUpdate);
            //         $stmtUpdate->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
            //         $stmtUpdate->bindValue(':nome_unidade', $registro_pai['nome_unidade_construtiva']);
            //         $stmtUpdate->bindValue(':nivel_pai', $nivel_pai);
            //         $stmtUpdate->execute();
            //     }

            //     $valores = array();
            //     // // ➡️ Adicionando o for para iterar sobre os registros filhos

            //     // foreach($registros_filhos as $registro_filho) {
            //     //     $registro_filho = $registro_filho;
            //     //     array_push($valores, $registro_filho['nivel_orcamento']);
            //     // }

            //     for ($j = 0; $j < count($registros_filhos); $j++) {
            //         $registro_filho = $registros_filhos[$j]; // pega o registro filho atual
            //         array_push($valores, $registro_filho['nivel_orcamento']);

            //         // // // ✅ AJUSTE AQUI
            //         if ($registro_filho['nivel_orcamento'] >= 4) {
            //             $novo_nivel = $nivel_pai + 1;
            //         } else {
            //             $novo_nivel = $registro_filho['nivel_orcamento'];
            //         }

            //         $sqlInsert = "INSERT INTO $tabela
            //                         ({$coluna['nivel']}, {$coluna['referencia_orcamento']}, {$coluna['descricao_orcamento']},
            //                         {$coluna['quantidade_orcamento']}, {$coluna['unidade_orcamento']},
            //                         {$coluna['preco_unitario_orcamento']}, {$coluna['preco_total_orcamento']},
            //                         {$coluna['codigo_servicos']}, {$coluna['codigo_obra']}, {$coluna['nome_unidade']})
            //                         VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario,
            //                                 :preco_total, :codigo_servico, :codigo_obra, :nome_unidade)";
            //         $stmtInsert = Conexao::Obtem()->prepare($sqlInsert);
            //         $stmtInsert->bindValue(':nivel', $novo_nivel);
            //         $stmtInsert->bindValue(':referencia', $registro_filho['referencia_orcamento']);
            //         $stmtInsert->bindValue(':descricao', $registro_filho['descricao_orcamento']);
            //         $stmtInsert->bindValue(':quantidade', $registro_filho['quantidade_orcada_orcamento']);
            //         $stmtInsert->bindValue(':unidade', $registro_filho['unidade_orcamento']);
            //         $stmtInsert->bindValue(':preco_unitario', $registro_filho['preco_unitario_orcamento']);
            //         $stmtInsert->bindValue(':preco_total', $registro_filho['preco_total_orcamento']);

            //         // AQUI O AJUSTE
            //         $codigo_servico = $registro_filho['codigo_servico_orcamento'];
            //         if ($codigo_servico === "null" || $codigo_servico === null) {
            //             $stmtInsert->bindValue(':codigo_servico', null, PDO::PARAM_NULL);
            //         } else {
            //             $stmtInsert->bindValue(':codigo_servico', $codigo_servico, PDO::PARAM_INT);
            //         }

            //         $stmtInsert->bindValue(':codigo_obra', $registro_filho['codigo_obra']);
            //         $stmtInsert->bindValue(':nome_unidade', $registro_filho['nome_unidade_construtiva']);

            //         $resultado = $stmtInsert->execute();
            //     }

            //     return $resultado;
            // }


            // //return true;






            // $conn = Conexao::$conexao;
            $registros = $this->getRegistros_Copiados_Recortados();

            for ($i = 0; $i < count($registros); $i++) {
                $registro_pai = $registros[$i]['registro_pai'];
                $registros_filhos = $registros[$i]['registros_filhos'];

                // 1️⃣ Verificar se existe na tabela controle_registro_reserva
                $sqlControle = "SELECT COUNT(*) AS total
                            FROM controle_registro_reserva
                            WHERE codigo_obra_registro_reserva = :codigo_obra
                              AND nome_unidade_construtiva_registro_reserva = :nome_unidade_construtiva";
                $stmtControle = Conexao::Obtem()->prepare($sqlControle);
                $stmtControle->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
                $stmtControle->bindValue(':nome_unidade_construtiva', $registro_pai['nome_unidade_construtiva']);
                $stmtControle->execute();
                $resultadoControle = $stmtControle->fetch(PDO::FETCH_ASSOC);

                // 2️⃣ Definir tabela e colunas dinamicamente
                if ($resultadoControle['total'] > 0) {
                    $tabela = 'orcamento_reserva';
                    $coluna = [
                        'nivel' => 'nivel_orcamento_reserva',
                        'codigo_obra' => 'codigo_obra_orcamento_reserva',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento_reserva',
                        'codigo_orcamento' => 'codigo_orcamento_reserva',
                        'referencia_orcamento' => 'referencia_orcamento_reserva',
                        'descricao_orcamento' => 'descricao_orcamento_reserva',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento_reserva',
                        'unidade_orcamento' => 'unidade_orcamento_reserva',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento_reserva',
                        'preco_total_orcamento' => 'preco_total_orcamento_reserva',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento_reserva',
                    ];
                } else {
                    $tabela = 'orcamento';
                    $coluna = [
                        'nivel' => 'nivel_orcamento',
                        'codigo_obra' => 'codigo_obra',
                        'nome_unidade' => 'nome_unidade_construtiva_orcamento',
                        'codigo_orcamento' => 'codigo_orcamento',
                        'referencia_orcamento' => 'referencia_orcamento',
                        'descricao_orcamento' => 'descricao_orcamento',
                        'quantidade_orcamento' => 'quantidade_orcada_orcamento',
                        'unidade_orcamento' => 'unidade_orcamento',
                        'preco_unitario_orcamento' => 'preco_unitario_orcamento',
                        'preco_total_orcamento' => 'preco_total_orcamento',
                        'codigo_servicos' => 'codigo_servicos_composicao_orcamento',
                    ];
                }

                // 3️⃣ Buscar o registro pai na tabela correta
                $sqlPai = "SELECT {$coluna['codigo_obra']}, {$coluna["referencia_orcamento"]} as referencia_pai , {$coluna['nome_unidade']}, {$coluna['codigo_orcamento']}, {$coluna['nivel']} AS nivel_pai
                       FROM {$tabela}
                       WHERE {$coluna['codigo_obra']} = :codigo_obra
                         AND {$coluna['nome_unidade']} = :nome_unidade
                         AND {$coluna['codigo_orcamento']} = :codigo_orcamento_pai";
                $stmtPai = Conexao::Obtem()->prepare($sqlPai);
                $stmtPai->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
                $stmtPai->bindValue(':nome_unidade', $registro_pai['nome_unidade_construtiva']);
                $stmtPai->bindValue(':codigo_orcamento_pai', $registro_pai['codigo_orcamento_pai']);
                $stmtPai->execute();
                $resultado_pai = $stmtPai->fetch(PDO::FETCH_ASSOC);

                if (!$resultado_pai) {
                    throw new Exception("Registro pai não encontrado na tabela {$tabela} (código {$registro_pai['codigo_orcamento_pai']}).");
                }

                $nivel_pai = (int) $resultado_pai['nivel_pai'];
                $referencia_pai = $resultado_pai["referencia_pai"];

                // 4️⃣ Atualizar os registros filhos já existentes para empurrar um nível abaixo
                if ($nivel_pai >= 4) {
                    $sqlUpdate = "UPDATE {$tabela}
                              SET {$coluna['nivel']} = {$coluna['nivel']} + 1,
                              {$coluna['referencia_orcamento']} = :recebe_nova_referencia + 1
                              WHERE {$coluna['codigo_obra']} = :codigo_obra
                                AND {$coluna['nome_unidade']} = :nome_unidade
                                AND {$coluna['nivel']} >= 4
                                AND {$coluna['nivel']} > :nivel_pai";
                    $stmtUpdate = Conexao::Obtem()->prepare($sqlUpdate);
                    $stmtUpdate->bindValue(':codigo_obra', $registro_pai['codigo_obra']);
                    $stmtUpdate->bindValue(':nome_unidade', $registro_pai['nome_unidade_construtiva']);
                    $stmtUpdate->bindValue(':nivel_pai', $nivel_pai);
                    $stmtUpdate->bindValue(":recebe_nova_referencia", $referencia_pai);
                    $stmtUpdate->execute();
                }

                // 5️⃣ Inserir os novos registros filhos
                $resultado = false;
                foreach ($registros_filhos as $registro_filho) {
                    $novo_nivel = ($registro_filho['nivel_orcamento'] >= 4) ? ($nivel_pai + 1) : $registro_filho['nivel_orcamento'];

                    $sqlInsert = "INSERT INTO {$tabela}
                              ({$coluna['nivel']}, {$coluna['referencia_orcamento']}, {$coluna['descricao_orcamento']},
                               {$coluna['quantidade_orcamento']}, {$coluna['unidade_orcamento']}, {$coluna['preco_unitario_orcamento']},
                               {$coluna['preco_total_orcamento']}, {$coluna['codigo_servicos']}, {$coluna['codigo_obra']}, {$coluna['nome_unidade']})
                              VALUES (:nivel, :referencia, :descricao, :quantidade, :unidade, :preco_unitario, :preco_total,
                                      :codigo_servico, :codigo_obra, :nome_unidade)";
                    $stmtInsert = Conexao::Obtem()->prepare($sqlInsert);
                    $stmtInsert->bindValue(':nivel', $novo_nivel);
                    $stmtInsert->bindValue(':referencia', $registro_filho['referencia_orcamento']);
                    $stmtInsert->bindValue(':descricao', $registro_filho['descricao_orcamento']);
                    $stmtInsert->bindValue(':quantidade', $registro_filho['quantidade_orcada_orcamento']);
                    $stmtInsert->bindValue(':unidade', $registro_filho['unidade_orcamento']);
                    $stmtInsert->bindValue(':preco_unitario', $registro_filho['preco_unitario_orcamento']);
                    $stmtInsert->bindValue(':preco_total', $registro_filho['preco_total_orcamento']);

                    $codigo_servico = $registro_filho['codigo_servico_orcamento'];
                    if (is_null($codigo_servico) || $codigo_servico === "null") {
                        $stmtInsert->bindValue(':codigo_servico', null, PDO::PARAM_NULL);
                    } else {
                        $stmtInsert->bindValue(':codigo_servico', $codigo_servico, PDO::PARAM_INT);
                    }

                    $stmtInsert->bindValue(':codigo_obra', $registro_filho['codigo_obra']);
                    $stmtInsert->bindValue(':nome_unidade', $registro_filho['nome_unidade_construtiva']);

                    $resultado = $stmtInsert->execute();
                }
            }

            return $resultado;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }
}
