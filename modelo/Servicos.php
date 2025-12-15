<?php
require("Conexao.php");
require("ServicosInterface.php");
class Servicos implements ServicosInterface
{
    private $codigo_servicos;
    private $codigo_tabela_servicos;
    private $nome_tabela_servicos;
    private $descricao_servicos;
    private $complemento_servicos;
    private $sinonimo_servicos;
    private $sigla_unidade_medida_servicos;
    private $descricao_unidade_medida_servicos;
    private $grupo_servicos;
    private $grupo_tipo_servicos;
    private $descritivo_servicos;
    private $memorial_executivo_servicos;
    private $codigo_servicos_formulario;
    private $filtro_servicos;
    private $valor_filtro_servicos;
    private $valor_ordenacao_servicos;

    public function setCodigo_Servicos($codigo_servicos)
    {
        $this->codigo_servicos = $codigo_servicos;
    }

    public function getCodigo_Servicos()
    {
        return $this->codigo_servicos;
    }

    public function setCodigo_Tabela_Servicos($codigo_tabela_servicos)
    {
        $this->codigo_tabela_servicos = $codigo_tabela_servicos;
    }

    public function getCodigo_Tabela_Servicos()
    {
        return $this->codigo_tabela_servicos;
    }

    public function setNome_Tabela_Servicos($nome_tabela_servicos)
    {
        $this->nome_tabela_servicos = $nome_tabela_servicos;
    }

    public function getNome_Tabela_Servicos()
    {
        return $this->nome_tabela_servicos;
    }

    public function setDescricao_Servicos($descricao_servicos)
    {
        $this->descricao_servicos = $descricao_servicos;
    }

    public function getDescricao_Servicos()
    {
        return $this->descricao_servicos;
    }

    public function setComplemento_Servicos($complemento_servicos)
    {
        $this->complemento_servicos = $complemento_servicos;
    }

    public function getComplemento_Servicos()
    {
        return $this->complemento_servicos;
    }

    public function setSinonimo_Servicos($sinonimo_servicos)
    {
        $this->sinonimo_servicos = $sinonimo_servicos;
    }

    public function getSinonimo_Servicos()
    {
        return $this->sinonimo_servicos;
    }

    public function setSigla_Unidade_Medida_Servicos($sigla_unidade_medida_servicos)
    {
        $this->sigla_unidade_medida_servicos = $sigla_unidade_medida_servicos;
    }

    public function getSigla_Unidade_Medida_Servicos()
    {
        return $this->sigla_unidade_medida_servicos;
    }

    public function setDescricao_Unidade_Medida_Servicos($descricao_unidade_medida_servicos)
    {
        $this->descricao_unidade_medida_servicos = $descricao_unidade_medida_servicos;
    }

    public function getDescricao_Unidade_Medida_Servicos()
    {
        return $this->descricao_unidade_medida_servicos;
    }

    public function setGrupo_Servicos($grupo_servicos)
    {
        $this->grupo_servicos = $grupo_servicos;
    }

    public function getGrupo_Servicos()
    {
        return $this->grupo_servicos;
    }

    public function setGrupo_Tipo_Servicos($grupo_tipo_servicos)
    {
        $this->grupo_tipo_servicos = $grupo_tipo_servicos;
    }

    public function getGrupo_Tipo_Servicos()
    {
        return $this->grupo_tipo_servicos;
    }

    public function setDescritivo_Servicos($descritivo_servicos)
    {
        $this->descritivo_servicos = $descritivo_servicos;
    }

    public function getDescritivo_Servicos()
    {
        return $this->descritivo_servicos;
    }

    public function setMemorial_Executivo_Servicos($memorial_executivo_servicos)
    {
        $this->memorial_executivo_servicos = $memorial_executivo_servicos;
    }

    public function getMemorial_Executivo_Servicos()
    {
        return $this->memorial_executivo_servicos;
    }

    public function setCodigo_Servicos_Formulario($codigo_servicos_formulario)
    {
        $this->codigo_servicos_formulario = $codigo_servicos_formulario;
    }

    public function getCodigo_Servicos_Formulario()
    {
        return $this->codigo_servicos_formulario;
    }

    public function setFiltro_Servicos($filtro_servicos)
    {
        $this->filtro_servicos = $filtro_servicos;
    }

    public function getFiltro_Servicos()
    {
        return $this->filtro_servicos;
    }

    public function setValor_Filtro_Servicos($valor_filtro_servicos)
    {
        $this->valor_filtro_servicos = $valor_filtro_servicos;
    }

    public function getValor_Filtro_Servicos()
    {
        return $this->valor_filtro_servicos;
    }

    public function setValor_Ordenacao_Servicos($valor_ordenacao_servicos)
    {
        $this->valor_ordenacao_servicos = $valor_ordenacao_servicos;
    }

    public function getValor_Ordenacao_Servicos()
    {
        return $this->valor_ordenacao_servicos;
    }

    public function CadastrarServicos(): int
    {
        try {
            $instrucaoInserirServicos = "insert into servicos(codigo_tabela_servicos,nome_tabela_servicos,descricao_servicos,complemento_servicos,sinonimo_servicos,sigla_unidade_medida_servicos,
            descricao_unidade_medida_servicos,grupo_servicos,grupo_tipo_servicos,descritivo_servico,memorial_executivo_servico,codigo_servicos_formulario)values(:recebe_codigo_tabela_servicos,:recebe_nome_tabela_servicos,
            :recebe_descricao_servicos,:recebe_complemento_servicos,:recebe_sinonimo_servicos,:recebe_sigla_unidade_medida_servicos,:recebe_descricao_unidade_medida_servicos,:recebe_grupo_servicos,
            :recebe_grupo_tipo_servicos,:recebe_descritivo_servicos,:recebe_memorial_executivo_servicos,
            :recebe_codigo_servicos_formulario)";
            $comandoInserirServicos = Conexao::Obtem()->prepare($instrucaoInserirServicos);
            $comandoInserirServicos->bindValue(":recebe_codigo_tabela_servicos", $this->getCodigo_Tabela_Servicos());
            $comandoInserirServicos->bindValue(":recebe_nome_tabela_servicos", $this->getNome_Tabela_Servicos());
            $comandoInserirServicos->bindValue(":recebe_descricao_servicos", $this->getDescricao_Servicos());
            $comandoInserirServicos->bindValue(":recebe_complemento_servicos", $this->getComplemento_Servicos());
            $comandoInserirServicos->bindValue(":recebe_sinonimo_servicos", $this->getSinonimo_Servicos());
            $comandoInserirServicos->bindValue(":recebe_sigla_unidade_medida_servicos", $this->getSigla_Unidade_Medida_Servicos());
            $comandoInserirServicos->bindValue(":recebe_descricao_unidade_medida_servicos", $this->getDescricao_Unidade_Medida_Servicos());
            $comandoInserirServicos->bindValue(":recebe_grupo_servicos", $this->getGrupo_Servicos());
            $comandoInserirServicos->bindValue(":recebe_grupo_tipo_servicos", $this->getGrupo_Tipo_Servicos());
            $comandoInserirServicos->bindValue(":recebe_descritivo_servicos", $this->getDescritivo_Servicos());
            $comandoInserirServicos->bindValue(":recebe_memorial_executivo_servicos", $this->getMemorial_Executivo_Servicos());
            $comandoInserirServicos->bindValue(":recebe_codigo_servicos_formulario", $this->getCodigo_Servicos_Formulario());

            $resultadoInserirServicos = $comandoInserirServicos->execute();

            $recebeUltimoCodigoRegistradoServicos = Conexao::Obtem()->lastInsertId();

            return $recebeUltimoCodigoRegistradoServicos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function VerificarDuplicidadeRegistroS(): bool
    {
        $registro_servicos = array();

        try {
            $instrucaoVerificaDuplicidadeRegistroServico = "select codigo_servicos_formulario from servicos where codigo_servicos_formulario = :recebe_verificacao_servicos_formulario";
            $comandoVerificaDuplicidadeRegistroServico = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeRegistroServico);
            $comandoVerificaDuplicidadeRegistroServico->bindValue(":recebe_verificacao_servicos_formulario", $this->getCodigo_Servicos_Formulario());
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

    public function excluir_servico()
    {
        try {
            $instrucao_busca_servico_composicao = "SELECT EXISTS ( SELECT 1 FROM composicao c JOIN servicos s ON c.codigo_servicos = s.codigo_servicos WHERE s.codigo_servicos = :recebe_codigo_servico AND 
            ( c.codigo_composicao_insumos IS NOT NULL OR c.codigo_composicao_servicos IS NOT NULL ) ) AS existe;";
            $comando_busca_servico_composicao = Conexao::Obtem()->prepare($instrucao_busca_servico_composicao);
            $comando_busca_servico_composicao->bindValue(":recebe_codigo_servico",$this->getCodigo_Servicos());
            $comando_busca_servico_composicao->execute();
            $resultado_busca_insumo_composicao = $comando_busca_servico_composicao->fetch(PDO::FETCH_ASSOC);
            $verifica_busca_insumo_composicao = (int)$resultado_busca_insumo_composicao["existe"];

            if($verifica_busca_insumo_composicao === 1)
            {
                return "servico possui outros servicos";
            }else{
                $instrucao_exclui_servico = "delete from servicos where codigo_servicos = :recebe_codigo_servico";
                $comando_exclui_servico = Conexao::Obtem()->prepare($instrucao_exclui_servico);
                $resultado_exclui_servico = $comando_exclui_servico->execute();
                
                if($resultado_exclui_servico)
                {
                    return true;
                }else{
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

    public function BuscarServicosComposicao()
    {
        $registroServicoC = array();
        try {
            if ($this->getFiltro_Servicos() === "codigo_auxiliar_servico_composicao" && !empty($this->getValor_Filtro_Servicos())) {
                // $instrucaoBuscarServicoC = "select * from servicos as s where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
                $instrucaoBuscarServicoC = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,co.preco_unitario_composicao AS 
                preco_unitario_composicao,s.grupo_tipo_servicos,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where 
                s.codigo_servicos_formulario like :recebe_codigo_servicos_formulario GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscarServicoC = Conexao::Obtem()->prepare($instrucaoBuscarServicoC);
                $comandoBuscarServicoC->bindValue(":recebe_codigo_servicos_formulario", $this->getValor_Filtro_Servicos());
                $comandoBuscarServicoC->execute();
                $registro = $comandoBuscarServicoC->fetch(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroServicoC = array();
                } else {
                    array_push($registroServicoC, $registro);
                }
            } else if ($this->getFiltro_Servicos() === "descricao_servico_composicao" && !empty($this->getValor_Filtro_Servicos())) {
                $recebeDescricaoServicoC = $this->getValor_Filtro_Servicos();
                // $instrucaoBuscarServicoC = "select * from servicos as s where s.descricao_servicos = :recebe_descricao_servico";
                $instrucaoBuscarServicoC = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao 
                AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.descricao_servicos 
                like :recebe_descricao_servico GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos;";
                $comandoBuscarServicoC = Conexao::Obtem()->prepare($instrucaoBuscarServicoC);
                $comandoBuscarServicoC->bindValue(":recebe_descricao_servico", "%$recebeDescricaoServicoC%");
                $comandoBuscarServicoC->execute();
                $registro = $comandoBuscarServicoC->fetch(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroServicoC = array();
                } else {
                    array_push($registroServicoC, $registro);
                }
            } else {
                $instrucaoBuscarServicoC = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS 
                preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscarServicoC = Conexao::Obtem()->prepare($instrucaoBuscarServicoC);
                $comandoBuscarServicoC->execute();
                $registroServicoC = $comandoBuscarServicoC->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registroServicoC;
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function BuscaServicos()
    {
        $registro_servicos = array();

        try {
            if ($this->getFiltro_Servicos() === "nome_tabela_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.nome_tabela_servicos like :recebe_nome_tabela_servicos order by codigo_servicos asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_nome_tabela_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "descricao_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.descricao_servicos like :recebe_descricao_servicos order by codigo_servicos asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_descricao_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "nome_grupo_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.grupo_tipo_servicos like :recebe_grupo_tipo_servicos order by codigo_servicos asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_grupo_tipo_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "codigo_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "crescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario order by codigo_servicos asc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_codigo_servicos_formulario", $valorBuscaServicos);
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "nome_tabela_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.nome_tabela_servicos like :recebe_nome_tabela_servicos order by codigo_servicos desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_nome_tabela_servicos", $valorBuscaServicos);
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "descricao_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.descricao_servicos like :recebe_descricao_servicos order by codigo_servicos desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_descricao_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "nome_grupo_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.grupo_tipo_servicos like :recebe_grupo_tipo_servicos order by codigo_servicos desc";
                $comandoBuscaServicos = Conexao::Obtem()->prepare($instrucaoBuscaServicos);
                $comandoBuscaServicos->bindValue(":recebe_grupo_tipo_servicos", "%$valorBuscaServicos%");
                $comandoBuscaServicos->execute();
                $registro_servicos = $comandoBuscaServicos->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "codigo_servicos" && $this->getValor_Filtro_Servicos() != "" && $this->getValor_Ordenacao_Servicos() === "decrescente") {
                $valorBuscaServicos = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicos = "select * from servicos as s where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario order by codigo_servicos desc";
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

    //implementar um metodo de busca de serviços para o orçamento

    public function BuscaServicoOrcamento()
    {
        $registro_servicos = array();
        try {
            if ($this->getFiltro_Servicos() === "codigo_auxiliar_servico_orcamento" && $this->getValor_Filtro_Servicos() != "") {
                //     $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                //  SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,s.grupo_tipo_servicos,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_codigo_servicos_formulario", $this->getValor_Filtro_Servicos());
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "descricao_servico_orcamento" && $this->getValor_Filtro_Servicos() != "") {
                $recebe_valor_descricao_servico_orcamento = $this->getValor_Filtro_Servicos();
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,
                // SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where co.codigo_servicos = :recebe_codigo_servicos_orcamento and s.descricao_servicos like :recebe_descricao_servicos";
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                //  SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.descricao_servicos like :recebe_descricao_servicos";
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos, 
                // s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,co.preco_unitario_composicao AS preco_unitario_composicao, SUM(co.total_composicao) AS soma_total_composicao 
                // FROM servicos AS s INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos WHERE s.descricao_servicos LIKE :recebe_descricao_servicos GROUP BY s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, 
                // s.sigla_unidade_medida_servicos, s.grupo_tipo_servicos";

                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos WHERE s.descricao_servicos LIKE :recebe_descricao_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";

                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_descricao_servicos", "%$recebe_valor_descricao_servico_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "unidade_medida_servico_orcamento" && $this->getValor_Filtro_Servicos() != "") {
                $recebe_valor_sigla_unidade_medida_servico_orcamento = $this->getValor_Filtro_Servicos();
                // $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                // SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.sigla_unidade_medida_servicos like :recebe_sigla_unidade_medida_servicos";
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.sigla_unidade_medida_servicos like :recebe_sigla_unidade_medida_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_sigla_unidade_medida_servicos", "%$recebe_valor_sigla_unidade_medida_servico_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "todos" && $this->getValor_Filtro_Servicos() === "todos") {
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "codigo_servicos_orcamento" && $this->getValor_Filtro_Servicos() !== "") {
                $instrucaoBuscaServicoOrcamento = "select * from servicos as s where s.codigo_servicos = :recebe_codigo_servico_orcamento";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_codigo_servico_orcamento", $this->getValor_Filtro_Servicos());
                $comandoBuscaServicoOrcamento->execute();
                $registro_servicos = $comandoBuscaServicoOrcamento->fetch(PDO::FETCH_ASSOC);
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

    public function buscaServicoComposicaoOrcamento(): array
    {
        $registros_composicao_orcamento = array();

        try {
            if ($this->getFiltro_Servicos() === "codigo_auxiliar_servico_composicao_orcamento" && $this->getValor_Filtro_Servicos() != "") {
                //     $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,s.sigla_unidade_medida_servicos,s.grupo_tipo_servicos,
                //  SUM(co.total_composicao) from servicos as s inner join composicao as co on s.codigo_servicos = co.codigo_servicos where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,s.grupo_tipo_servicos,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_codigo_servicos_formulario", $this->getValor_Filtro_Servicos());
                $comandoBuscaServicoOrcamento->execute();
                $registros_composicao_orcamento = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "descricao_servico_composicao_orcamento" && !empty($this->getValor_Filtro_Servicos())) {
                $recebe_busca_servico_composicao_orcamento = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos, 
                s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,co.preco_unitario_composicao AS preco_unitario_composicao, SUM(co.total_composicao) AS soma_total_composicao 
                FROM servicos AS s INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos WHERE s.descricao_servicos LIKE :recebe_descricao_servicos GROUP BY s.codigo_servicos, s.codigo_servicos_formulario, s.descricao_servicos, 
                s.sigla_unidade_medida_servicos, s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_descricao_servicos", "%$recebe_busca_servico_composicao_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registros_composicao_orcamento = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "unidade_medida_servico_composicao_orcamento" && !empty($this->getValor_Filtro_Servicos())) {
                $recebe_busca_servico_composicao_orcamento = $this->getValor_Filtro_Servicos();
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.sigla_unidade_medida_servicos like :recebe_sigla_unidade_medida_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->bindValue(":recebe_sigla_unidade_medida_servicos", "%$recebe_busca_servico_composicao_orcamento%");
                $comandoBuscaServicoOrcamento->execute();
                $registros_composicao_orcamento = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "todos_servico_composicao_orcamento" && !empty($this->getValor_Filtro_Servicos())) {
                $instrucaoBuscaServicoOrcamento = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscaServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaServicoOrcamento);
                $comandoBuscaServicoOrcamento->execute();
                $registros_composicao_orcamento = $comandoBuscaServicoOrcamento->fetchAll(PDO::FETCH_ASSOC);
            }
            return $registros_composicao_orcamento;
        } catch (PDOException $exception) {
            array_push($registros_composicao_orcamento, $exception->getMessage());
            return $registros_composicao_orcamento;
        } catch (Exception $excecao) {
            array_push($registros_composicao_orcamento, $excecao->getMessage());
            return $registros_composicao_orcamento;
        }
    }

    public function buscaServicoComposicaoEspecifica()
    {
        $registro_servicos = array();

        try {
            if ($this->getFiltro_Servicos() === "codigo_auxiliar_servico_composicao_especifica" && !empty($this->getValor_Filtro_Servicos())) {
                $recebe_valor_busca_servico_composicao_especifica = $this->getValor_Filtro_Servicos();
                $instrucaoBuscarServicoCE = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,co.preco_unitario_composicao AS 
                preco_unitario_composicao,s.grupo_tipo_servicos,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where 
                s.codigo_servicos_formulario like :recebe_codigo_servicos_formulario GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscarServicoCE = Conexao::Obtem()->prepare($instrucaoBuscarServicoCE);
                $comandoBuscarServicoCE->bindValue(":recebe_codigo_servicos_formulario", "%$recebe_valor_busca_servico_composicao_especifica%");
                $comandoBuscarServicoCE->execute();
                $registro_servicos = $comandoBuscarServicoCE->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Servicos() === "descricao_servico_composicao_especifica" && !empty($this->getValor_Filtro_Servicos())) {
                $recebe_valor_busca_servico_composicao_especifica = $this->getValor_Filtro_Servicos();
                $instrucaoBuscarServicoCE = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao 
                AS preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos where s.descricao_servicos 
                like :recebe_descricao_servico GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscarServicoCE = Conexao::Obtem()->prepare($instrucaoBuscarServicoCE);
                $comandoBuscarServicoCE->bindValue(":recebe_descricao_servico", "%$recebe_valor_busca_servico_composicao_especifica%");
                $comandoBuscarServicoCE->execute();
                $registro_servicos = $comandoBuscarServicoCE->fetchAll(PDO::FETCH_ASSOC);

                // if($registro === false)
                // {
                //     $registroServicoC = array();
                // }else{
                //     array_push($registroServicoC,$registro);
                // }
            } else if ($this->getFiltro_Servicos() === "todos_servico_composicao_especifica" && !empty($this->getValor_Filtro_Servicos())) {
                $instrucaoBuscarServicoCE = "SELECT s.codigo_servicos,s.codigo_servicos_formulario,s.descricao_servicos,
                s.sigla_unidade_medida_servicos,s.descricao_unidade_medida_servicos,s.grupo_tipo_servicos,co.preco_unitario_composicao AS 
                preco_unitario_composicao,SUM(co.total_composicao) AS soma_total_composicao FROM servicos AS s
                INNER JOIN composicao AS co ON s.codigo_servicos = co.codigo_servicos GROUP BY s.codigo_servicos,
                s.codigo_servicos_formulario,
                s.descricao_servicos,
                s.sigla_unidade_medida_servicos,
                s.grupo_tipo_servicos";
                $comandoBuscarServicoCE = Conexao::Obtem()->prepare($instrucaoBuscarServicoCE);
                $comandoBuscarServicoCE->execute();
                $registro_servicos = $comandoBuscarServicoCE->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registro_servicos;
        } catch (PDOException $exception) {
            array_push($registro_servicos, $exception->getMessage());
            return $registro_servicos;
        } catch (Exception $excecao) {
            array_push($registro_servicos, $excecao->getMessage());
            return $registro_servicos;
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function BuscaServicosAlteracao()
    {
        $registro_servico = array();

        try {
            $instrucaoBuscaServico = "select * from servicos as s where s.codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
            $comandoBuscaServico = Conexao::Obtem()->prepare($instrucaoBuscaServico);
            $comandoBuscaServico->bindValue(":recebe_codigo_servicos_formulario", $this->getCodigo_Servicos_Formulario());
            $comandoBuscaServico->execute();
            $registro_servico = $comandoBuscaServico->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }

        return $registro_servico;
    }

    public function BuscarServicoAlteracaoDadosFormulario()
    {
        $registro_servico = array();

        try {
            $instrucaoBuscaServicoDadosFormulario = "select * from servicos as s where s.codigo_servicos = :recebe_codigo_servicos";
            $comandoBuscaServicoDadosFormulario = Conexao::Obtem()->prepare($instrucaoBuscaServicoDadosFormulario);
            $comandoBuscaServicoDadosFormulario->bindValue(":recebe_codigo_servicos", $this->getCodigo_Servicos());
            $comandoBuscaServicoDadosFormulario->execute();
            $registro_servico = $comandoBuscaServicoDadosFormulario->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }

        return $registro_servico;
    }

    public function AlterarServico(): bool
    {
        try {
            $instrucaoAlterarServico = "update servicos set codigo_tabela_servicos = :recebe_codigo_tabela_servicos,nome_tabela_servicos = :recebe_nome_tabela_servicos,descricao_servicos = :recebe_descricao_servicos,
            complemento_servicos = :recebe_complemento_servicos, sinonimo_servicos = :recebe_sinonimo_servicos,sigla_unidade_medida_servicos = :recebe_sigla_unidade_medida_servicos,
            descricao_unidade_medida_servicos = :recebe_descricao_unidade_medida_servicos,grupo_servicos = :recebe_grupo_servicos,grupo_tipo_servicos = :recebe_grupo_tipo_servicos,descritivo_servico = :recebe_descritivo_servicos,
            memorial_executivo_servico = :recebe_memorial_executivo_servicos where codigo_servicos = :recebe_codigo_servicos";
            $comandoAlterarServico = Conexao::Obtem()->prepare($instrucaoAlterarServico);
            $comandoAlterarServico->bindValue(":recebe_codigo_tabela_servicos", $this->getCodigo_Tabela_Servicos());
            $comandoAlterarServico->bindValue(":recebe_nome_tabela_servicos", $this->getNome_Tabela_Servicos());
            $comandoAlterarServico->bindValue(":recebe_descricao_servicos", $this->getDescricao_Servicos());
            $comandoAlterarServico->bindValue(":recebe_complemento_servicos", $this->getComplemento_Servicos());
            $comandoAlterarServico->bindValue(":recebe_sinonimo_servicos", $this->getSinonimo_Servicos());
            $comandoAlterarServico->bindValue(":recebe_sigla_unidade_medida_servicos", $this->getSigla_Unidade_Medida_Servicos());
            $comandoAlterarServico->bindValue(":recebe_descricao_unidade_medida_servicos", $this->getDescricao_Unidade_Medida_Servicos());
            $comandoAlterarServico->bindValue(":recebe_grupo_servicos", $this->getGrupo_Servicos());
            $comandoAlterarServico->bindValue(":recebe_grupo_tipo_servicos", $this->getGrupo_Tipo_Servicos());
            $comandoAlterarServico->bindValue(":recebe_descritivo_servicos", $this->getDescritivo_Servicos());
            $comandoAlterarServico->bindValue(":recebe_memorial_executivo_servicos", $this->getMemorial_Executivo_Servicos());
            $comandoAlterarServico->bindValue(":recebe_codigo_servicos", $this->getCodigo_Servicos());
            $resultadoAlterarServico = $comandoAlterarServico->execute();

            if ($resultadoAlterarServico)
                return true;
            else
                return false;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscaPrecoUnitarioServicoOrcamento()
    {
        $registro_preco_unitario_servico_orcamento = array();

        try {
            $instrucaoBuscaPrecoUnitarioServicoOrcamento = "select preco_unitario_composicao from composicao where codigo_composicao_servicos = :recebe_codigo_servico_orcamento";
            $comandoBuscaPrecoUnitarioServicoOrcamento = Conexao::Obtem()->prepare($instrucaoBuscaPrecoUnitarioServicoOrcamento);
            $comandoBuscaPrecoUnitarioServicoOrcamento->bindValue(":recebe_codigo_servico_orcamento", $this->getCodigo_Servicos_Formulario());
            $comandoBuscaPrecoUnitarioServicoOrcamento->execute();
            $registro_preco_unitario_servico_orcamento = $comandoBuscaPrecoUnitarioServicoOrcamento->fetch(PDO::FETCH_ASSOC);

            if (!empty($registro_preco_unitario_servico_orcamento["preco_unitario_composicao"]))
                return $registro_preco_unitario_servico_orcamento["preco_unitario_composicao"];
            else
                return "nenhum registro";
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarTabelaServicosCadastramentoTabelaReserva()
    {
        $registro_tabela_reserva_servicos_cadastramento_tabela_reserva = array();

        try {
            // Obtemos diretamente os códigos dos insumos
            $codigos_servicos = array_column($this->getCodigo_Servicos_Formulario(), 'codigo_composicao_servicos');

            // Criação da consulta SQL com os placeholders
            $instrucao_busca_tabela_cadastramento_tabela_reserva = "SELECT codigo_tabela_servicos, nome_tabela_servicos
                FROM servicos
                WHERE codigo_servicos_formulario IN (" . implode(',', array_fill(0, count($codigos_servicos), '?')) . ")
                ORDER BY codigo_tabela_servicos";

            $comando_busca_tabela_cadastramento_tabela_reserva = Conexao::Obtem()->prepare($instrucao_busca_tabela_cadastramento_tabela_reserva);

            // Faz o bindValue para cada código diretamente
            for ($i = 0; $i < count($codigos_servicos); $i++) {
                $comando_busca_tabela_cadastramento_tabela_reserva->bindValue($i + 1, $codigos_servicos[$i]); // bindValue usa posições começando em 1
            }

            // Executa a consulta
            $comando_busca_tabela_cadastramento_tabela_reserva->execute();

            // Obtém o resultado da consulta
            $registro_tabela_reserva_servicos_cadastramento_tabela_reserva = $comando_busca_tabela_cadastramento_tabela_reserva->fetchAll(PDO::FETCH_ASSOC);

            return $registro_tabela_reserva_servicos_cadastramento_tabela_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarServicoPrincipaisCadastramentoServicoPrincipaisReserva()
    {
        $registros_servico_principais_cadastramento_servico_principais_reserva = array();

        try {
            $instrucao_busca_servico_principais_cadastramento_servico_principais_reserva = "select * from servicos";
            $comando_busca_servico_principais_cadastramento_servico_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_servico_principais_cadastramento_servico_principais_reserva);
            $comando_busca_servico_principais_cadastramento_servico_principais_reserva->execute();
            $registros_servico_principais_cadastramento_servico_principais_reserva = $comando_busca_servico_principais_cadastramento_servico_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_servico_principais_cadastramento_servico_principais_reserva;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
