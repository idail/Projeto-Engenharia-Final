<?php
require("Conexao.php");
require("ServicoReservaInterface.php");
class ServicoReserva implements ServicoReservaInterface
{
    private $codigo_servicos_reserva;
    private $codigo_tabela_servicos_reserva;
    private $nome_tabela_servicos_reserva;
    private $descricao_servicos_reserva;
    private $complemento_servicos_reserva;
    private $sinonimo_servicos_reserva;
    private $sigla_unidade_medida_servicos_reserva;
    private $descricao_unidade_medida_servicos_reserva;
    private $grupo_servicos_reserva;
    private $grupo_tipo_servicos_reserva;
    private $descritivo_servicos_reserva;
    private $memorial_executivo_servicos_reserva;
    private $codigo_servicos_reserva_formulario;
    private $registros_servicos_reserva;
    private $filtro_servicos_reserva;
    private $valor_filtro_servicos_reserva;
    private $valor_ordenacao_servicos_reserva;
    private $codigo_servicos_reserva_atualizacao_revit = [];

    public function setCodigo_Servicos_Reserva($codigo_servicos_reserva)
    {
        $this->codigo_servicos_reserva = $codigo_servicos_reserva;
    }

    public function getCodigo_Servicos_Reserva()
    {
        return $this->codigo_servicos_reserva;
    }

    public function setCodigo_Tabela_Servicos_Reserva($codigo_tabela_servicos_reserva)
    {
        $this->codigo_tabela_servicos_reserva = $codigo_tabela_servicos_reserva;
    }

    public function getCodigo_Tabela_Servicos_Reserva()
    {
        return $this->codigo_tabela_servicos_reserva;
    }

    public function setNome_Tabela_Servicos_Reserva($nome_tabela_servicos_reserva)
    {
        $this->nome_tabela_servicos_reserva = $nome_tabela_servicos_reserva;
    }

    public function getNome_Tabela_Servicos_Reserva()
    {
        return $this->nome_tabela_servicos_reserva;
    }

    public function setDescricao_Servicos_Reserva($descricao_servicos_reserva)
    {
        $this->descricao_servicos_reserva = $descricao_servicos_reserva;
    }

    public function getDescricao_Servicos_Reserva()
    {
        return $this->descricao_servicos_reserva;
    }

    public function setComplemento_Servicos_Reserva($complemento_servicos_reserva)
    {
        $this->complemento_servicos_reserva = $complemento_servicos_reserva;
    }

    public function getComplemento_Servicos_Reserva()
    {
        return $this->complemento_servicos_reserva;
    }

    public function setSinonimo_Servicos_Reserva($sinonimo_servicos_reserva)
    {
        $this->sinonimo_servicos_reserva = $sinonimo_servicos_reserva;
    }

    public function getSinonimo_Servicos_Reserva()
    {
        return $this->sinonimo_servicos_reserva;
    }

    public function setSigla_Unidade_Medida_Servicos_Reserva($sigla_unidade_medida_servicos_reserva)
    {
        $this->sigla_unidade_medida_servicos_reserva = $sigla_unidade_medida_servicos_reserva;
    }

    public function getSigla_Unidade_Medida_Servicos_Reserva()
    {
        return $this->sigla_unidade_medida_servicos_reserva;
    }

    public function setDescricao_Unidade_Medida_Servicos_Reserva($descricao_unidade_medida_servicos_reserva)
    {
        $this->descricao_unidade_medida_servicos_reserva = $descricao_unidade_medida_servicos_reserva;
    }

    public function getDescricao_Unidade_Medida_Servicos_Reserva()
    {
        return $this->descricao_unidade_medida_servicos_reserva;
    }

    public function setGrupo_Servicos_Reserva($grupo_servicos_reserva)
    {
        $this->grupo_servicos_reserva = $grupo_servicos_reserva;
    }

    public function getGrupo_Servicos_Reserva()
    {
        return $this->grupo_servicos_reserva;
    }

    public function setGrupo_Tipo_Servicos_Reserva($grupo_tipo_servicos_reserva)
    {
        $this->grupo_tipo_servicos_reserva = $grupo_tipo_servicos_reserva;
    }

    public function getGrupo_Tipo_Servicos_Reserva()
    {
        return $this->grupo_tipo_servicos_reserva;
    }

    public function setDescritivo_Servicos_Reserva($descritivo_servicos_reserva)
    {
        $this->descritivo_servicos_reserva = $descritivo_servicos_reserva;
    }

    public function getDescritivo_Tipo_Servicos_Reserva()
    {
        return $this->descritivo_servicos_reserva;
    }

    public function setMemorial_Executivo_Servicos_Reserva($memorial_executivo_servicos_reserva)
    {
        $this->memorial_executivo_servicos_reserva = $memorial_executivo_servicos_reserva;
    }

    public function getMemorial_Executivo_Servicos_Reserva()
    {
        return $this->memorial_executivo_servicos_reserva;
    }

    public function setCodigo_Servicos_Reserva_Formulario($codigo_servicos_reserva_formulario)
    {
        $this->codigo_servicos_reserva_formulario = $codigo_servicos_reserva_formulario;
    }

    public function getCodigo_Servicos_Reserva_Formulario()
    {
        return $this->codigo_servicos_reserva_formulario;
    }

    public function setRegistros_Servicos_Reserva($registros_servicos_reserva)
    {
        $this->registros_servicos_reserva = $registros_servicos_reserva;
    }

    public function getRegistros_Servicos_Reserva()
    {
        return $this->registros_servicos_reserva;
    }

    public function setFiltro_Servicos_Reserva($filtro_servicos_reserva)
    {
        $this->filtro_servicos_reserva = $filtro_servicos_reserva;
    }

    public function getFiltro_Servicos_Reserva()
    {
        return $this->filtro_servicos_reserva;
    }

    public function setValor_Filtro_Servicos_Reserva($valor_filtro_servicos_reserva)
    {
        $this->valor_filtro_servicos_reserva = $valor_filtro_servicos_reserva;
    }

    public function getValor_Filtro_Servicos_Reserva()
    {
        return $this->valor_filtro_servicos_reserva;
    }

    public function setValor_Ordenacao_Servicos_Reserva($valor_ordenacao_servicos_reserva)
    {
        $this->valor_ordenacao_servicos_reserva = $valor_ordenacao_servicos_reserva;
    }

    public function getValor_Ordenacao_Servicos_Reserva()
    {
        return $this->valor_ordenacao_servicos_reserva;
    }

    public function setCodigo_Servicos_Reserva_Atualizacao_Revit(array $codigo_servicos_reserva_atualizacao_revit)
    {
        $this->codigo_servicos_reserva_atualizacao_revit = $codigo_servicos_reserva_atualizacao_revit;
    }

    public function getCodigo_Servicos_Reserva_Atualizacao_Revit()
    {
        return $this->codigo_servicos_reserva_atualizacao_revit;
    }

    public function cadastrarServicoPrincipaisReserva()
    {
        try {
            for ($i = 0; $i < count($this->getRegistros_Servicos_Reserva()); $i++) {
                $servicos_reserva = $this->getRegistros_Servicos_Reserva()[$i];
                $instrucao_cadastrar_servicos_principais_reserva = "insert into servicos_reserva(codigo_tabela_servicos_reserva,nome_tabela_servicos_reserva,descricao_servicos_reserva,complemento_servicos_reserva,sinonimo_servicos_reserva,
                sigla_unidade_medida_servicos_reserva,descricao_unidade_medida_servicos_reserva,grupo_servicos_reserva,grupo_tipo_servicos_reserva,descritivo_servicos_reserva,memorial_executivo_servicos_reserva,codigo_servicos_reserva_formulario)
                values(:recebe_codigo_tabela_servicos_reserva,:recebe_nome_tabela_servicos_reserva,:recebe_descricao_servicos_reserva,:recebe_complemento_servicos_reserva,:recebe_sinonimo_servicos_reserva,:recebe_sigla_unidade_medida_servicos_reserva,
                :recebe_descricao_unidade_medida_servicos_reserva,:recebe_grupo_servicos_reserva,:recebe_grupo_tipo_servicos_reserva,:recebe_descritivo_servicos_reserva,:recebe_memorial_executivo_servicos_reserva,:recebe_codigo_servicos_reserva_formulario)";
                $comando_cadastrar_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_servicos_principais_reserva);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_codigo_tabela_servicos_reserva", $servicos_reserva["codigo_tabela_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_nome_tabela_servicos_reserva", $servicos_reserva["nome_tabela_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_descricao_servicos_reserva", $servicos_reserva["descricao_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_complemento_servicos_reserva", $servicos_reserva["complemento_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_sinonimo_servicos_reserva", $servicos_reserva["sinonimo_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_sigla_unidade_medida_servicos_reserva", $servicos_reserva["sigla_unidade_medida_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_descricao_unidade_medida_servicos_reserva", $servicos_reserva["descricao_unidade_medida_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_grupo_servicos_reserva", $servicos_reserva["grupo_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_grupo_tipo_servicos_reserva", $servicos_reserva["grupo_tipo_servicos"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_descritivo_servicos_reserva", $servicos_reserva["descritivo_servico"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_memorial_executivo_servicos_reserva", $servicos_reserva["memorial_executivo_servico"]);
                $comando_cadastrar_servicos_principais_reserva->bindValue(":recebe_codigo_servicos_reserva_formulario", $servicos_reserva["codigo_servicos_formulario"]);
                $comando_cadastrar_servicos_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_servicos_principais_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_servicos_principais_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisServicoPrincipais(): array
    {
        $registros_servico_principais_reserva = array();
        try {
            $instrucao_busca_servico_principais_reserva = "select * from servicos_reserva";
            $comando_busca_servico_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_servico_principais_reserva);
            $comando_busca_servico_principais_reserva->execute();
            $registros_servicos_principais_reserva = $comando_busca_servico_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_servicos_principais_reserva;
        } catch (PDOException $exception) {
            array_push($registros_servico_principais_reserva, $exception->getMessage());
            return $registros_servico_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_servico_principais_reserva, $excecao->getMessage());
            return $registros_servico_principais_reserva;
        }
    }

    public function BuscaServicoOrcamentoServicoReserva()
    {
        $registro_servicos = array();
        try {
            if ($this->getFiltro_Servicos_Reserva() === "codigo_auxiliar_servico_orcamento" && $this->getValor_Filtro_Servicos_Reserva() != "") {
                //     $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                //  SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos_reserva,s.codigo_servicos_reserva_formulario,s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,s.descricao_unidade_medida_servicos_reserva,co.preco_unitario_composicao_reserva AS preco_unitario_composicao_reserva,
                s.grupo_tipo_servicos_reserva,SUM(co.total_composicao_reserva) AS soma_total_composicao_reserva FROM servicos_reserva AS s
                INNER JOIN composicao_reserva AS co ON s.codigo_servicos_reserva = co.codigo_servicos_reserva where s.codigo_servicos_reserva_formulario = :recebe_codigo_servicos_formulario GROUP BY s.codigo_servicos_reserva,
                s.codigo_servicos_reserva_formulario,
                s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,
                s.grupo_tipo_servicos_reserva";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_codigo_servicos_formulario", $this->getValor_Filtro_Servicos_Reserva());
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "descricao_servico_orcamento" && $this->getValor_Filtro_Servicos_Reserva() != "") {
                $recebe_valor_descricao_servico_orcamento = $this->getValor_Filtro_Servicos_Reserva();
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,
                // SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where co.codigo_servicos = :recebe_codigo_servicos_orcamento and s.descricao_servicos like :recebe_descricao_servicos";
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                //  SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.descricao_servicos like :recebe_descricao_servicos";
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos, 
                // s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,co.preco_unitario_composicao AS preco_unitario_composicao, SUM(co.total_composicao) AS soma_total_composicao 
                // FROM servicos AS s INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos WHERE s.descricao_servicos LIKE :recebe_descricao_servicos GROUP BY s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, 
                // s.sigla_unidade_medida_servicos, s.grupo_tipo_servicos";

                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos_reserva,s.codigo_servicos_reserva_formulario,s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,s.descricao_unidade_medida_servicos_reserva,s.grupo_tipo_servicos_reserva,co.preco_unitario_composicao_reserva AS preco_unitario_composicao,SUM(co.total_composicao_reserva)
                 AS soma_total_composicao FROM servicos_reserva AS s
                INNER JOIN composicao_reserva AS co ON s.codigo_servicos_reserva = co.codigo_servicos_reserva WHERE s.descricao_servicos_reserva LIKE :recebe_descricao_servicos GROUP BY s.codigo_servicos_reserva,
                s.codigo_servicos_reserva_formulario,
                s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,
                s.grupo_tipo_servicos_reserva";

                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_descricao_servicos", "%$recebe_valor_descricao_servico_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "unidade_medida_servico_orcamento" && $this->getValor_Filtro_Servicos_Reserva() != "") {
                $recebe_valor_sigla_unidade_medida_servico_orcamento = $this->getValor_Filtro_Servicos_Reserva();
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                // SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.sigla_unidade_medida_servicos like :recebe_sigla_unidade_medida_servicos";
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos_reserva,s.codigo_servicos_reserva_formulario,s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,s.descricao_unidade_medida_servicos_reserva,s.grupo_tipo_servicos_reserva,co.preco_unitario_composicao_reserva AS preco_unitario_composicao,
                SUM(co.total_composicao_reserva) AS soma_total_composicao_reserva FROM servicos_reserva AS s
                INNER JOIN composicao_reserva AS co ON s.codigo_servicos_reserva = co.codigo_servicos_reserva where s.sigla_unidade_medida_servicos_reserva like :recebe_sigla_unidade_medida_servicos GROUP BY s.codigo_servicos_reserva,
                s.codigo_servicos_reserva_formulario,
                s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,
                s.grupo_tipo_servicos_reserva";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_sigla_unidade_medida_servicos", "%$recebe_valor_sigla_unidade_medida_servico_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "todos" && $this->getValor_Filtro_Servicos_Reserva() === "todos") {
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos_reserva,s.codigo_servicos_reserva_formulario,s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,s.descricao_unidade_medida_servicos_reserva,s.grupo_tipo_servicos_reserva,
                co.preco_unitario_composicao_reserva AS preco_unitario_composicao_reserva,SUM(co.total_composicao_reserva) AS soma_total_composicao FROM servicos_reserva AS s
                INNER JOIN composicao_reserva AS co ON s.codigo_servicos_reserva = co.codigo_servicos_reserva GROUP BY s.codigo_servicos_reserva,
                s.codigo_servicos_reserva_formulario,
                s.descricao_servicos_reserva,
                s.sigla_unidade_medida_servicos_reserva,
                s.grupo_tipo_servicos_reserva";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "codigo_servicos_orcamento_servico_reserva" && $this->getValor_Filtro_Servicos_Reserva() !== "") {
                $instrucaoBuscaServicoOrcamentoServicoReserva = "select * from servicos_reserva as s where s.codigo_servicos_reserva = :recebe_codigo_servico_orcamento_servico_reserva";
                $comandoBuscaServicoOrcamentoServicoReserva = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamentoServicoReserva);
                $comandoBuscaServicoOrcamentoServicoReserva->bindValue(":recebe_codigo_servico_orcamento_servico_reserva", $this->getValor_Filtro_Servicos_Reserva());
                $comandoBuscaServicoOrcamentoServicoReserva->execute();
                $registro_servicos = $comandoBuscaServicoOrcamentoServicoReserva->fetch(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }

        return $registro_servicos;
    }

    public function AlterarServicoReserva()
    {
        try {
            $instrucaoAlterarServico = "update servicos_reserva set codigo_tabela_servicos_reserva = :recebe_codigo_tabela_servicos_reserva,nome_tabela_servicos_reserva = :recebe_nome_tabela_servicos_reserva
            ,descricao_servicos_reserva = :recebe_descricao_servicos_reserva,complemento_servicos_reserva = :recebe_complemento_servicos_reserva, sinonimo_servicos_reserva = :recebe_sinonimo_servicos_reserva,
            sigla_unidade_medida_servicos_reserva = :recebe_sigla_unidade_medida_servicos_reserva,descricao_unidade_medida_servicos_reserva = :recebe_descricao_unidade_medida_servicos_reserva,
            grupo_servicos_reserva = :recebe_grupo_servicos_reserva,grupo_tipo_servicos_reserva = :recebe_grupo_tipo_servicos_reserva,descritivo_servicos_reserva = :recebe_descritivo_servicos_reserva,
            memorial_executivo_servicos_reserva = :recebe_memorial_executivo_servicos_reserva where codigo_servicos_reserva = :recebe_codigo_servicos_reserva";
            $comandoAlterarServico = Conexao::Obtem()->prepare($instrucaoAlterarServico);
            $comandoAlterarServico->bindValue(":recebe_codigo_tabela_servicos_reserva", $this->getCodigo_Tabela_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_nome_tabela_servicos_reserva", $this->getNome_Tabela_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_descricao_servicos_reserva", $this->getDescricao_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_complemento_servicos_reserva", $this->getComplemento_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_sinonimo_servicos_reserva", $this->getSinonimo_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_sigla_unidade_medida_servicos_reserva", $this->getSigla_Unidade_Medida_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_descricao_unidade_medida_servicos_reserva", $this->getDescricao_Unidade_Medida_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_grupo_servicos_reserva", $this->getGrupo_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_grupo_tipo_servicos_reserva", $this->getGrupo_Tipo_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_descritivo_servicos_reserva", $this->getDescritivo_Tipo_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_memorial_executivo_servicos_reserva", $this->getMemorial_Executivo_Servicos_Reserva());
            $comandoAlterarServico->bindValue(":recebe_codigo_servicos_reserva", $this->getCodigo_Servicos_Reserva());
            $resultadoAlterarServico = $comandoAlterarServico->execute();

            if ($resultadoAlterarServico)
                return true;
            else
                return false;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function BuscaServicosAlteracaoReserva()
    {
        $registro_servico = array();

        try {
            $instrucaoBuscaServico = "select * from servicos_reserva as sr where sr.codigo_servicos_reserva_formulario = :recebe_codigo_servicos_formulario";
            $comandoBuscaServico = Conexao::Obtem()->prepare($instrucaoBuscaServico);
            $comandoBuscaServico->bindValue(":recebe_codigo_servicos_formulario", $this->getCodigo_Servicos_Reserva_Formulario());
            $comandoBuscaServico->execute();
            $registro_servico = $comandoBuscaServico->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }

        return $registro_servico;
    }

    public function excluir_servico_reserva()
    {
        try {
            $instrucao_busca_servico_composicao = "SELECT EXISTS ( SELECT 1 FROM composicao_reserva c JOIN servicos_reserva s ON c.codigo_servicos_reserva = 
            s.codigo_servicos_reserva WHERE s.codigo_servicos_reserva = :recebe_codigo_servico_reserva AND 
            ( c.codigo_composicao_insumos_reserva IS NOT NULL OR c.codigo_composicao_servicos_reserva IS NOT NULL ) ) AS existe;";
            // $instrucao_busca_servico_composicao = 
            // "SELECT COUNT(*) AS qtd
            // FROM composicao_reserva c
            // WHERE c.codigo_servicos_reserva = :recebe_codigo_servico_reserva
            // AND (c.codigo_composicao_insumos_reserva IS NOT NULL
            //     OR c.codigo_composicao_servicos_reserva IS NOT NULL)";
            $comando_busca_servico_composicao = Conexao::Obtem()->prepare($instrucao_busca_servico_composicao);
            $comando_busca_servico_composicao->bindValue(":recebe_codigo_servico_reserva", $this->getCodigo_Servicos_Reserva());
            $comando_busca_servico_composicao->execute();
            $resultado_busca_insumo_composicao = $comando_busca_servico_composicao->fetch(PDO::FETCH_ASSOC);
            $verifica_busca_insumo_composicao = (int)$resultado_busca_insumo_composicao["existe"];

            if ($verifica_busca_insumo_composicao === 1) {
                return "servico possui outros servicos";
            } else {
                $instrucao_exclui_servico = "delete from servicos_reserva where codigo_servicos_reserva = :recebe_codigo_servico";
                $comando_exclui_servico = Conexao::Obtem()->prepare($instrucao_exclui_servico);
                $comando_exclui_servico->bindValue(":recebe_codigo_servico", $this->getCodigo_Servicos_Reserva());
                $resultado_exclui_servico = $comando_exclui_servico->execute();

                if ($resultado_exclui_servico) {
                    return true;
                } else {
                    return false;
                }
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function VerificarDuplicidadeRegistroServicosReserva(): bool
    {
        $registro_servicos = array();

        try {
            $instrucaoVerificaDuplicidadeRegistroServico = "select codigo_servicos_reserva_formulario from servicos_reserva 
            where codigo_servicos_reserva_formulario = :recebe_verificacao_servicos_formulario";
            $comandoVerificaDuplicidadeRegistroServico = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeRegistroServico);
            $comandoVerificaDuplicidadeRegistroServico->bindValue(":recebe_verificacao_servicos_formulario", $this->getCodigo_Servicos_Reserva_Formulario());
            $comandoVerificaDuplicidadeRegistroServico->execute();

            $registro_servicos = $comandoVerificaDuplicidadeRegistroServico->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_servicos)) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function CadastrarServicosReserva(): int
    {
        try {
            $instrucaoInserirServicos = "insert into servicos_reserva(codigo_tabela_servicos_reserva,nome_tabela_servicos_reserva,descricao_servicos_reserva,
            complemento_servicos_reserva,sinonimo_servicos_reserva,sigla_unidade_medida_servicos_reserva,descricao_unidade_medida_servicos_reserva,
            grupo_servicos_reserva,grupo_tipo_servicos_reserva,descritivo_servicos_reserva,memorial_executivo_servicos_reserva,codigo_servicos_reserva_formulario)values
            (:recebe_codigo_tabela_servicos,:recebe_nome_tabela_servicos,:recebe_descricao_servicos,:recebe_complemento_servicos,:recebe_sinonimo_servicos,
            :recebe_sigla_unidade_medida_servicos,:recebe_descricao_unidade_medida_servicos,:recebe_grupo_servicos,
            :recebe_grupo_tipo_servicos,:recebe_descritivo_servicos,:recebe_memorial_executivo_servicos,
            :recebe_codigo_servicos_formulario)";
            $comandoInserirServicos = Conexao::Obtem()->prepare($instrucaoInserirServicos);
            $comandoInserirServicos->bindValue(":recebe_codigo_tabela_servicos", $this->getCodigo_Tabela_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_nome_tabela_servicos", $this->getNome_Tabela_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_descricao_servicos", $this->getDescricao_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_complemento_servicos", $this->getComplemento_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_sinonimo_servicos", $this->getSinonimo_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_sigla_unidade_medida_servicos", $this->getSigla_Unidade_Medida_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_descricao_unidade_medida_servicos", $this->getDescricao_Unidade_Medida_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_grupo_servicos", $this->getGrupo_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_grupo_tipo_servicos", $this->getGrupo_Tipo_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_descritivo_servicos", $this->getDescritivo_Tipo_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_memorial_executivo_servicos", $this->getMemorial_Executivo_Servicos_Reserva());
            $comandoInserirServicos->bindValue(":recebe_codigo_servicos_formulario", $this->getCodigo_Servicos_Reserva_Formulario());

            $resultadoInserirServicos = $comandoInserirServicos->execute();

            $recebeUltimoCodigoRegistradoServicos = Conexao::Obtem()->lastInsertId();

            return $recebeUltimoCodigoRegistradoServicos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function BuscaServicosReserva()
    {
        $registro_servicos = array();

        try {
            if ($this->getFiltro_Servicos_Reserva() === "nome_tabela_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.nome_tabela_servicos_reserva like :recebe_nome_tabela_servicos order by codigo_servicos_reserva asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_nome_tabela_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "descricao_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.descricao_servicos_reserva like :recebe_descricao_servicos order by codigo_servicos_reserva asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_descricao_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "nome_grupo_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.grupo_tipo_servicos_reserva like :recebe_grupo_tipo_servicos order by codigo_servicos_reserva asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_grupo_tipo_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "codigo_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.codigo_servicos_reserva_formulario = :recebe_codigo_servicos_formulario order by codigo_servicos_reserva asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_codigo_servicos_formulario", $valorBuscaServicos);
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "nome_tabela_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.nome_tabela_servicos_reserva like :recebe_nome_tabela_servicos order by codigo_servicos_reserva desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_nome_tabela_servicos", $valorBuscaServicos);
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "descricao_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.descricao_servicos_reserva like :recebe_descricao_servicos order by codigo_servicos_reserva desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_descricao_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "nome_grupo_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.grupo_tipo_servicos_reserva like :recebe_grupo_tipo_servicos order by codigo_servicos_reserva desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_grupo_tipo_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos_Reserva() === "codigo_servicos_reserva" && $this->getValor_Filtro_Servicos_Reserva() != "" && $this->getValor_Ordenacao_Servicos_Reserva() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos_Reserva();
                $instrucaoBuscaServicos = "select * from servicos_reserva as s where s.codigo_servicos_reserva_formulario = :recebe_codigo_servicos_formulario order by codigo_servicos desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_codigo_servicos_formulario", $valorBuscaServicos);
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }

        return $registro_servicos;
    }

    public function BuscarServicoAlteracaoDadosFormularioReserva()
    {
        $registro_servico = array();

        try {
            $instrucaoBuscaServicoDadosFormulario = "select * from servicos_reserva as s where s.codigo_servicos_reserva = :recebe_codigo_servicos";
            $comandoBuscaServicoDadosFormulario = Conexao::Obtem()->prepare($instrucaoBuscaServicoDadosFormulario);
            $comandoBuscaServicoDadosFormulario->bindValue(":recebe_codigo_servicos", $this->getCodigo_Servicos_Reserva());
            $comandoBuscaServicoDadosFormulario->execute();
            $registro_servico = $comandoBuscaServicoDadosFormulario->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }

        return $registro_servico;
    }

    public function BuscarServicosReservaChecagemAtualizacaoRevit()
    {
        $codigosServicos = $this->getCodigo_Servicos_Reserva_Atualizacao_Revit();

        if (empty($codigosServicos)) {
            return [];
        }

        try {

            // 1) Cria os placeholders (?, ?, ?)
            $quantidadeCodigos = count($codigosServicos);
            $placeholdersArray = array_fill(0, $quantidadeCodigos, '?');
            $placeholders = implode(', ', $placeholdersArray);

            // 2) Monta o SQL
            $sql = "
            SELECT *
            FROM servicos_reserva
            WHERE codigo_servicos_reserva IN ($placeholders)
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // 3) Faz o bind de cada código
            foreach ($codigosServicos as $indice => $codigo) {
                $stmt->bindValue($indice + 1, $codigo, PDO::PARAM_INT);
            }

            // 4) Executa e retorna
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        }
    }
}
?>