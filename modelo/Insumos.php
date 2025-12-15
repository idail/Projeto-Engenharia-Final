<?php
//e verificado se a sesson nao existe e caso nao existe sera inicializada
if (!isset($_SESSION)) {
    session_start();
}
//importado a classe de conexao que contem a conexao com o banco de dados
require("Conexao.php");
//importado a interface InsumosInterface que contem a definição dos metodos a serem implementados
require("InsumosInterface.php");
//declarada a classe insumos e informado o implements para implementar os metodos definidos na interface InsumosInterface
class Insumos implements InsumosInterface
{
    //declarada os variaveis conforme campos da tabela insumos
    private $codigo_insumo;
    private $codigo_tabela_insumos;
    private $nome_tabela_insumos;
    private $codigo_insumo_formulario;
    private $descricao_insumo;
    private $sinonimo_insumo;
    private $grupo_insumo;
    private $tipo_insumo;
    private $sigla_unidade_medida_insumo;
    private $descricao_unidade_medida;
    private $preco_insumo;
    private $tipo_do_insumo;
    private $filtro_insumos;
    private $valor_filtro_insumos;
    private $valor_ordenacao_insumos;

    private $codigos_insumo_reserva = array();

    //declarados os getters e setters
    public function setCodigo_Insumo($codigo_insumo)
    {
        $this->codigo_insumo = $codigo_insumo;
    }

    public function getCodigo_Insumo()
    {
        return $this->codigo_insumo;
    }

    public function setCodigo_Tabela_Insumos($codigo_tabela_insumos)
    {
        $this->codigo_tabela_insumos = $codigo_tabela_insumos;
    }

    public function getCodigo_Tabela_Insumos()
    {
        return $this->codigo_tabela_insumos;
    }

    public function setNome_Tabela_Insumos($nome_tabela_insumos)
    {
        $this->nome_tabela_insumos = $nome_tabela_insumos;
    }

    public function getNome_Tabela_Insumos()
    {
        return $this->nome_tabela_insumos;
    }

    public function setCodigo_Insumo_Formulario($codigo_insumo_formulario)
    {
        $this->codigo_insumo_formulario = $codigo_insumo_formulario;
    }

    public function getCodigo_Insumo_Formulario()
    {
        return $this->codigo_insumo_formulario;
    }

    public function setDescricao_Insumo($descricao_insumo)
    {
        $this->descricao_insumo = $descricao_insumo;
    }

    public function getDescricao_Insumo()
    {
        return $this->descricao_insumo;
    }

    public function setSinonimo_Insumo($sinonimo_insumo)
    {
        $this->sinonimo_insumo = $sinonimo_insumo;
    }

    public function getSinonimo_Insumo()
    {
        return $this->sinonimo_insumo;
    }

    public function setGrupo_Insumo($grupo_insumo)
    {
        $this->grupo_insumo = $grupo_insumo;
    }

    public function getGrupo_Insumo()
    {
        return $this->grupo_insumo;
    }

    public function setTipo_Insumo($tipo_insumo)
    {
        $this->tipo_insumo = $tipo_insumo;
    }

    public function getTipo_Insumo()
    {
        return $this->tipo_insumo;
    }

    public function setSigla_Unidade_Medida($sigla_unidade_medida_insumo)
    {
        $this->sigla_unidade_medida_insumo = $sigla_unidade_medida_insumo;
    }

    public function getSigla_Unidade_Medida()
    {
        return $this->sigla_unidade_medida_insumo;
    }

    public function setDescricao_Unidade_Medida($descricao_unidade_medida)
    {
        $this->descricao_unidade_medida = $descricao_unidade_medida;
    }

    public function getDescricao_Unidade_Medida()
    {
        return $this->descricao_unidade_medida;
    }

    public function setPreco_Insumo($preco_insumo)
    {
        $this->preco_insumo = $preco_insumo;
    }

    public function getPreco_Insumo()
    {
        return $this->preco_insumo;
    }

    public function setTipo_Do_Insumo($tipo_do_insumo)
    {
        $this->tipo_do_insumo = $tipo_do_insumo;
    }

    public function getTipo_Do_Insumo()
    {
        return $this->tipo_do_insumo;
    }

    public function setFiltro_Insumos($filtro_insumos)
    {
        $this->filtro_insumos = $filtro_insumos;
    }

    public function getFiltro_Insumos()
    {
        return $this->filtro_insumos;
    }

    public function setValor_Filtro_Insumos($valor_filtro_insumos)
    {
        $this->valor_filtro_insumos = $valor_filtro_insumos;
    }

    public function getValor_Filtro_Insumos()
    {
        return $this->valor_filtro_insumos;
    }

    public function setValor_Ordenacao_Insumos($valor_ordenacao_insumos)
    {
        $this->valor_ordenacao_insumos = $valor_ordenacao_insumos;
    }

    public function getValor_Ordenacao_Insumos()
    {
        return $this->valor_ordenacao_insumos;
    }

    public function setCodigos_Insumo_Reserva($codigos_insumo_reserva)
    {
        $this->codigos_insumo_reserva = $codigos_insumo_reserva;
    }

    public function getCodigos_Insumo_Reserva()
    {
        return $this->codigos_insumo_reserva;
    }

    //e declarado o metodo cadastrarInsumos , e decladara a variavel $sql_InserirInsumos que recebe o sql para inserir o insumo no banco de dados e contem os parametros :valor_codigo_tabela_insumos e :nome_tabelas_insumos,
    //codigo_insumo,descricao_insumo,sinonimo_insumo,grupo_insumo,tipo_insumo,sigla_unidade_medida_insumo,descricao_unidade_medida que receberam pelos getters dos atributos os valores informados no formulario para insercao
    //de insumos, e executado o sql e após e retornado o ultimo codigo inserido na tabela insumos para a API que retorna ao jquery para verificação, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function cadastrarInsumos()
    {
        if (isset($_SESSION["codigo_insumo_inserido"]))
            unset($_SESSION["codigo_insumo_inserido"]);
        else
            $retorno = "nada ainda";

        try {
            $sql_InserirInsumos = "insert into insumos(codigo_tabela_insumos,nome_tabela_insumos,descricao_insumo,sinonimo_insumo,grupo_insumo,tipo_insumo,sigla_unidade_medida_insumo
            ,descricao_unidade_medida,preco_insumo,tipo_do_insumo,codigo_insumos_formulario)values(:codigo_tabela_insumos,:nome_tabela_insumos,:descricao_insumo,:sinonimo_insumo,:grupo_insumo,:tipo_insumo,:sigla_unidade_medida_insumo
            ,:descricao_unidade_medida,:recebe_preco_insumo,:recebe_tipo_do_insumo,:codigo_insumos_formulario)";
            $comando_InsercaoInsumos = Conexao::Obtem()->prepare($sql_InserirInsumos);
            $comando_InsercaoInsumos->bindValue(":codigo_tabela_insumos", $this->getCodigo_Tabela_Insumos());
            $comando_InsercaoInsumos->bindValue(":nome_tabela_insumos", $this->getNome_Tabela_Insumos());
            $comando_InsercaoInsumos->bindValue(":descricao_insumo", $this->getDescricao_Insumo());
            $comando_InsercaoInsumos->bindValue(":sinonimo_insumo", $this->getSinonimo_Insumo());
            $comando_InsercaoInsumos->bindValue(":grupo_insumo", $this->getGrupo_Insumo());
            $comando_InsercaoInsumos->bindValue(":tipo_insumo", $this->getTipo_Insumo());
            $comando_InsercaoInsumos->bindValue(":sigla_unidade_medida_insumo", $this->getSigla_Unidade_Medida());
            $comando_InsercaoInsumos->bindValue(":descricao_unidade_medida", $this->getDescricao_Unidade_Medida());
            $comando_InsercaoInsumos->bindValue(":recebe_preco_insumo", $this->getPreco_Insumo());
            $comando_InsercaoInsumos->bindValue(":recebe_tipo_do_insumo", $this->getTipo_Do_Insumo());
            $comando_InsercaoInsumos->bindValue(":codigo_insumos_formulario", $this->getCodigo_Insumo_Formulario());
            $resultado_InsercaoInsumos = $comando_InsercaoInsumos->execute();

            $ultimo_RegistroInsumos = Conexao::Obtem()->lastInsertId();

            $_SESSION["codigo_insumo_inserido"] = $this->getCodigo_Insumo_Formulario();
            if (!empty($resultado_InsercaoInsumos))
                return $ultimo_RegistroInsumos;
            else
                return 0;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    //reorganizar metodo 
    public function buscarInsumos()
    {
        $registros_insumos = array();
        try {
            if ($this->getFiltro_Insumos() == "nome_tabela" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where nome_tabela_insumos like :recebe_nome_tabela order by codigo_insumo asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_nome_tabela", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos() == "grupo_insumos" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where tipo_insumo like :recebe_tipo_insumo order by codigo_insumo asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_tipo_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos() == "descricao_insumos" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where descricao_insumo like :recebe_descricao_insumo order by codigo_insumo asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_descricao_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Insumos() === "codigo_insumo_auxiliar" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() === "crescente") {
                $sql_BuscaI = "select * from insumos where codigo_insumos_formulario = :recebe_codigo_insumo_formulario order by codigo_insumo asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_codigo_insumo_formulario", $this->getValor_Filtro_Insumos());
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos() == "nome_tabela" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where nome_tabela_insumos like :recebe_nome_tabela order by codigo_insumo desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_nome_tabela", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos() == "grupo_insumos" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where tipo_insumo like :recebe_tipo_insumo order by codigo_insumo desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_tipo_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos() == "descricao_insumos" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos();
                $sql_BuscaI = "select * from insumos where descricao_insumo like :recebe_descricao_insumo order by codigo_insumo desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_descricao_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Insumos() === "codigo_insumo_auxiliar" && $this->getValor_Filtro_Insumos() != "" && $this->getValor_Ordenacao_Insumos() === "decrescente") {
                $sql_BuscaI = "select * from insumos where codigo_insumos_formulario = :recebe_codigo_insumo_formulario order by codigo_insumo desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_codigo_insumo_formulario", $this->getValor_Filtro_Insumos());
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registros_insumos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function alterarInsumo(): bool
    {
        try {
            $sqlAlterarInsumo = "update insumos set codigo_tabela_insumos = :recebe_codigo_tabela_insumos, nome_tabela_insumos = :recebe_nome_tabela_insumos,descricao_insumo = :recebe_descricao_insumo,
            sinonimo_insumo = :recebe_sinonimo_insumo, grupo_insumo = :recebe_grupo_insumo, tipo_insumo = :recebe_tipo_insumo,sigla_unidade_medida_insumo = :recebe_sigla_unidade_medida_insumo,
            descricao_unidade_medida = :recebe_descricao_unidade_medida_insumo, preco_insumo = :recebe_preco_insumo,tipo_do_insumo = :recebe_tipo_do_insumo, codigo_insumos_formulario = :recebe_codigo_insumos_formulario where codigo_insumo = :recebe_codigo_insumo";
            $comandoAlterarInsumo = Conexao::Obtem()->prepare($sqlAlterarInsumo);
            $comandoAlterarInsumo->bindValue(":recebe_codigo_tabela_insumos", $this->getCodigo_Tabela_Insumos());
            $comandoAlterarInsumo->bindValue(":recebe_nome_tabela_insumos", $this->getNome_Tabela_Insumos());
            $comandoAlterarInsumo->bindValue(":recebe_descricao_insumo", $this->getDescricao_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_sinonimo_insumo", $this->getSinonimo_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_grupo_insumo", $this->getGrupo_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_tipo_insumo", $this->getTipo_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_sigla_unidade_medida_insumo", $this->getSigla_Unidade_Medida());
            $comandoAlterarInsumo->bindValue(":recebe_descricao_unidade_medida_insumo", $this->getDescricao_Unidade_Medida());
            $comandoAlterarInsumo->bindValue(":recebe_preco_insumo", $this->getPreco_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_tipo_do_insumo", $this->getTipo_Do_Insumo());
            $comandoAlterarInsumo->bindValue(":recebe_codigo_insumos_formulario", $this->getCodigo_Insumo_Formulario());
            $comandoAlterarInsumo->bindValue(":recebe_codigo_insumo", $this->getCodigo_Insumo());

            $resultadoAlterarInsumo = $comandoAlterarInsumo->execute();

            if ($resultadoAlterarInsumo)
                return true;
            else
                return false;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscaInsumoEspecificoAlteracao()
    {
        $registro_insumo = array();
        try {
            $sql_BuscaInsumoAlteracao = "SELECT * from insumos as i where i.codigo_insumos_formulario = :recebe_codigo_insumo_alteracao";
            $comando_BuscaInsumoAlteracao = Conexao::Obtem()->prepare($sql_BuscaInsumoAlteracao);
            $comando_BuscaInsumoAlteracao->bindValue(":recebe_codigo_insumo_alteracao", $this->getCodigo_Insumo());
            $comando_BuscaInsumoAlteracao->execute();
            $registro_insumo = $comando_BuscaInsumoAlteracao->fetch(PDO::FETCH_ASSOC);
            return $registro_insumo;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function visualizaInformacoesInsumo()
    {
        $registro_insumo = array();
        try {
            $sql_VisualizaInformacoesInsumo = "select * from insumos where codigo_insumo = :recebe_codigo_insumo";
            $comando_VisualizaInformacoesInsumo = Conexao::Obtem()->prepare($sql_VisualizaInformacoesInsumo);
            $comando_VisualizaInformacoesInsumo->bindValue(":recebe_codigo_insumo", $this->getCodigo_Insumo());
            $comando_VisualizaInformacoesInsumo->execute();
            $registro_insumo = $comando_VisualizaInformacoesInsumo->fetch(PDO::FETCH_ASSOC);
            return $registro_insumo;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function excluirInsumo()
    {
        try {

            $instrucao_busca_insumo_composicao = "
            SELECT EXISTS (
                SELECT 1 
                FROM composicao c 
                JOIN insumos i ON c.codigo_composicao_insumos = i.codigo_insumos_formulario 
                WHERE i.codigo_insumo = :codigo_insumo_excluido
            ) AS existe";

            $comando_busca_insumo_composicao = Conexao::Obtem()->prepare($instrucao_busca_insumo_composicao);
            $comando_busca_insumo_composicao->bindValue(":codigo_insumo_excluido", $this->getCodigo_Insumo());
            $comando_busca_insumo_composicao->execute();
            $resultado_busca_insumo_composicao = $comando_busca_insumo_composicao->fetch(PDO::FETCH_ASSOC);
            $verifica_busca_insumo_composicao = (int)$resultado_busca_insumo_composicao["existe"];

            if ($verifica_busca_insumo_composicao === 1) {
                return "insumo em composicao";
            } else {
                // SQL para excluir o insumo começando pelo campo menos importante (codigo_insumos_formulario)
                $sql = "DELETE FROM insumos WHERE codigo_insumo = :codigo_insumo_excluido";
                $comando = Conexao::Obtem()->prepare($sql);
                $comando->bindValue(":codigo_insumo_excluido", $this->getCodigo_Insumo());
                $resultado = $comando->execute();

                // Verifique se a exclusão foi bem-sucedida
                if ($resultado) {
                    return true;
                } else {
                    return false;
                }
            }

            // // Continue excluindo com base nos campos mais importantes
            // // $camposMaisImportantes = ["descricao_unidade_medida", "sigla_unidade_medida_insumo", "tipo_insumo", "grupo_insumo", "sinonimo_insumo", "descricao_insumo", "nome_tabela_insumos", "codigo_tabela_insumos", "codigo_insumo"];
            // // foreach ($camposMaisImportantes as $campo) {
            // //     $sql = "DELETE FROM insumos WHERE " . $campo . " = :valor";
            // //     $comando = Conexao::Obtem()->prepare($sql);
            // //     $comando->bindValue(":valor", $this->$campo);
            // //     $resultado = $comando->execute();
            // // }
        } catch (PDOException $exception) {
            return false;
        } catch (Exception $excecao) {
            return false;
        }
    }


    //e declarado o metodo verificaDRI que ira verificar se existe no banco de dados em insumos valor igual ao informado ja
    public function verificaDRI(): bool
    {
        //e declarada o array $registros_insumos que ira receber os registros da consulta
        $registros_insumos = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaDRI que ira receber a consulta sql a ser executada
            $sql_VerificaDRI = "select codigo_insumos_formulario from insumos";
            //e declarada a variavel $comando_VerificaDRI que ira receber o preparo do sql
            $comando_VerificaDRI = Conexao::Obtem()->prepare($sql_VerificaDRI);
            //e executado
            $comando_VerificaDRI->execute();
            //e atribuido ao array $registros_insumos o valor associativo da consulta
            $registros_insumos = $comando_VerificaDRI->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach ($registros_insumos as $indice => $valor) {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro da tabela e sendo a variavel $registro_verificado ira receber true
                if ($valor["codigo_insumos_formulario"] === $this->getCodigo_Insumo_Formulario()) {
                    $registro_verificado = true;
                }
            }
            //e retornado o valor da variavel $registro_verificado
            return $registro_verificado;
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function BuscarInsumoComposicaoOrcamento(): array
    {
        $registroInsumoC = array();
        try {
            if ($this->getFiltro_Insumos() === "codigo_auxiliar_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoC = "SELECT * From insumos as i where i.codigo_insumos_formulario like :recebe_codigo_insumos_formulario";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_codigo_insumos_formulario", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registro);
                }
            } else if ($this->getFiltro_Insumos() === "descricao_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoC = "SELECT * From insumos as i where i.descricao_insumo like :recebe_descricao_insumo";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_descricao_insumo", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registro);
                }
            } else if ($this->getFiltro_Insumos() === "unidade_medida_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoC = "SELECT * From insumos as i where i.sigla_unidade_medida_insumo like :recebe_sigla_insumo";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_sigla_insumo", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registro);
                }
            } else if ($this->getFiltro_Insumos() === "todos_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos())) {
                $instrucaoBuscarInsumoC = "SELECT * From insumos";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                if ($registro === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registro);
                }
            }


            // if(!empty($this->getCodigo_Insumo_Formulario()))
            // {

            // }else if(!empty($this->getCodigo_Insumo_Formulario()) && !empty($this->getDescricao_Insumo()))
            // {
            //     $recebeDescricaoInsumoC = $this->getDescricao_Insumo();
            //     $instrucaoBuscarInsumoC = "select * from insumos as i where i.codigo_insumos_formulario = :recebe_codigo_insumos_formulario and i.descricao_insumo like :recebe_descricao_insumo";
            //     $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
            //     $comandoBuscarInsumoC->bindValue(":recebe_codigo_insumos_formulario",$this->getCodigo_Insumo_Formulario());
            //     $comandoBuscarInsumoC->bindValue(":recebe_descricao_insumo","%$recebeDescricaoInsumoC%");
            //     $comandoBuscarInsumoC->execute();
            //     $registro = $comandoBuscarInsumoC->fetch(PDO::FETCH_ASSOC);

            //     if($registro === false)
            //     {
            //         $registroInsumoC = array();
            //     }else{
            //         array_push($registroInsumoC,$registro);
            //     }
            // }else{
            //     $instrucaoBuscarInsumoC = "select * from insumos";
            //     $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
            //     $comandoBuscarInsumoC->execute();
            //     $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

            //     if($registro === false)
            //     {
            //         $registroInsumoC = array();
            //     }else{
            //         array_push($registroInsumoC,$registro);
            //     }
            // }


            return $registroInsumoC;
        } catch (PDOException $exception) {
            //$registroInsumoC = $exception->getMessage();
            array_push($registroInsumoC, $exception->getMessage());
            return $registroInsumoC;
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            //$registroInsumoC = $excecao->getMessage();
            array_push($registroInsumoC, $excecao->getMessage());
            return $registroInsumoC;
        }
    }

    public function buscarInsumoComposicao(): array
    {
        $registroInsumoC = array();

        try {
            if ($this->getFiltro_Insumos() === "codigo_auxiliar_insumo_composicao" && !empty($this->getValor_Filtro_Insumos())) {
                // $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoC = "SELECT * From insumos as i where i.codigo_insumos_formulario = :recebe_codigo_insumos_formulario";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_codigo_insumos_formulario", $this->getValor_Filtro_Insumos());
                $comandoBuscarInsumoC->execute();
                $registros_insumo = $comandoBuscarInsumoC->fetch(PDO::FETCH_ASSOC);

                if ($registros_insumo === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registros_insumo);
                }
            } else if ($this->getFiltro_Insumos() === "descricao_insumo_composicao" && !empty($this->getValor_Filtro_Insumos())) {
                // $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoC = "SELECT * From insumos as i where i.descricao_insumo = :recebe_descricao_insumo";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_descricao_insumo", $this->getValor_Filtro_Insumos());
                $comandoBuscarInsumoC->execute();
                $registros_insumo = $comandoBuscarInsumoC->fetch(PDO::FETCH_ASSOC);

                if ($registros_insumo === false) {
                    $registroInsumoC = array();
                } else {
                    array_push($registroInsumoC, $registros_insumo);
                }
            } else if ($this->getFiltro_Insumos() === "todos_insumo_composicao" && !empty($this->getValor_Filtro_Insumos())) {
                $instrucaoBuscarInsumoC = "SELECT * From insumos";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->execute();
                $registroInsumoC = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);
            }
            return $registroInsumoC;
        } catch (PDOException $exception) {
            array_push($registroInsumoC, $exception->getMessage());
            return $registroInsumoC;
        } catch (Exception $excecao) {
            array_push($registroInsumoC, $excecao->getMessage());
            return $registroInsumoC;
        }
    }

    public function buscarInsumoComposicaoEspecifica()
    {
        $registros_insumo = array();

        try {
            if ($this->getFiltro_Insumos() === "codigo_auxiliar_insumo_composicao_especifica" && !empty($this->getValor_Filtro_Insumos())) {
                $recebe_valor_busca_insumo_orcamento_composicao_especifica = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoCE = "SELECT * From insumos as i where i.codigo_insumos_formulario like :recebe_codigo_insumos_formulario";
                $comandoBuscarInsumoCE = Conexao::Obtem()->prepare($instrucaoBuscarInsumoCE);
                $comandoBuscarInsumoCE->bindValue(":recebe_codigo_insumos_formulario", "%$recebe_valor_busca_insumo_orcamento_composicao_especifica%");
                $comandoBuscarInsumoCE->execute();
                $registros_insumo = $comandoBuscarInsumoCE->fetchAll(PDO::FETCH_ASSOC);

                // if($registro === false)
                // {
                //     $registroInsumoC = array();
                // }else{
                //     array_push($registroInsumoC,$registro);
                // }
            } else if ($this->getFiltro_Insumos() === "descricao_insumo_composicao_especifica" && !empty($this->getValor_Filtro_Insumos())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos();
                $instrucaoBuscarInsumoCE = "SELECT * From insumos as i where i.descricao_insumo like :recebe_descricao_insumo";
                $comandoBuscarInsumoCE = Conexao::Obtem()->prepare($instrucaoBuscarInsumoCE);
                $comandoBuscarInsumoCE->bindValue(":recebe_descricao_insumo", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoCE->execute();
                $registros_insumo = $comandoBuscarInsumoCE->fetchAll(PDO::FETCH_ASSOC);

                // if($registro === false)
                // {
                //     $registroInsumoC = array();
                // }else{
                //     array_push($registroInsumoC,$registro);
                // }
            } else if ($this->getFiltro_Insumos() === "todos_insumo_composicao_especifica" && !empty($this->getValor_Filtro_Insumos())) {
                $instrucaoBuscarInsumoCE = "SELECT * From insumos";
                $comandoBuscarInsumoCE = Conexao::Obtem()->prepare($instrucaoBuscarInsumoCE);
                $comandoBuscarInsumoCE->execute();
                $registros_insumo = $comandoBuscarInsumoCE->fetchAll(PDO::FETCH_ASSOC);

                // if($registro === false)
                // {
                //     $registroInsumoC = array();
                // }else{
                //     array_push($registroInsumoC,$registro);
                // }
            }
            return $registros_insumo;
        } catch (PDOException $exception) {
            array_push($registros_insumo, $exception->getMessage());
            return $registros_insumo;
        } catch (Exception $excecao) {
            array_push($registros_insumo, $excecao->getMessage());
            return $registros_insumo;
        } finally {
            Conexao::$conexao = null;
        }
    }

    public function buscaInsumoCadastramentoInsumoReserva()
    {
        $registro_busca_insumo_cadastramento_insumo_reserva = array();
        try {
            // $instrucao_busca_insumo_cadastramento_insumo_reserva = "SELECT DISTINCT c.codigo_composicao_insumos FROM composicao c INNER JOIN orcamento_reserva o 
            // ON o.codigo_servicos_composicao_orcamento_reserva = c.codigo_servicos WHERE c.codigo_composicao_insumos IS NOT NULL ORDER BY c.codigo_composicao_insumos";
            $instrucao_busca_insumo_cadastramento_insumo_reserva = "select * from insumos";
            $comando_busca_insumo_cadastramento_insumo_reserva = Conexao::Obtem()->prepare($instrucao_busca_insumo_cadastramento_insumo_reserva);
            $comando_busca_insumo_cadastramento_insumo_reserva->execute();
            $registro_busca_insumo_cadastramento_insumo_reserva = $comando_busca_insumo_cadastramento_insumo_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registro_busca_insumo_cadastramento_insumo_reserva;
        } catch (PDOException $exception) {
            //$registroInsumoC = $exception->getMessage();
            array_push($registro_busca_insumo_cadastramento_insumo_reserva, $exception->getMessage());
            return $registro_busca_insumo_cadastramento_insumo_reserva;
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            //$registroInsumoC = $excecao->getMessage();
            array_push($registro_busca_insumo_cadastramento_insumo_reserva, $excecao->getMessage());
            return $registro_busca_insumo_cadastramento_insumo_reserva;
        }
    }

    public function buscaDadosInsumoCadastramentoReserva()
    {
        // $registro_dados_insumo_cadastramento_reserva = array();

        // $codigo_insumo = $this->getCodigos_Insumo_Reserva();

        // return $this->getCodigos_Insumo_Reserva();

        try {
            // for ($i=0 ; $i < count($this->getCodigos_Insumo_Reserva()); $i++) 
            // { 
            //     $instrucao_dados_insumo_cadastramento_reserva = "SELECT * FROM insumos WHERE codigo_insumo = :recebe_codigo_insumo";
            //     $comando_dados_insumo_cadastramento_reserva = Conexao::Obtem()->prepare($instrucao_dados_insumo_cadastramento_reserva);
            //     $comando_dados_insumo_cadastramento_reserva->bindValue(":recebe_codigo_insumo",$this->getCodigos_Insumo_Reserva()[$i]);
            //     $comando_dados_insumo_cadastramento_reserva->execute();
            //     $registro_dados_insumo_cadastramento_reserva = $comando_dados_insumo_cadastramento_reserva->fetchAll(PDO::FETCH_ASSOC);
            //     return $registro_dados_insumo_cadastramento_reserva;
            // }

            // for ($i = 0; $i < count($this->getCodigos_Insumo_Reserva()); $i++) {
            //     $instrucao_dados_insumo_cadastramento_reserva = "SELECT * FROM insumos WHERE codigo_insumo = :recebe_codigo_insumo";
            //     $comando_dados_insumo_cadastramento_reserva = Conexao::Obtem()->prepare($instrucao_dados_insumo_cadastramento_reserva);

            //     // Certifique-se de que o valor no array é um código válido
            //     $codigo_insumo = $this->getCodigos_Insumo_Reserva()[$i];
            //     $comando_dados_insumo_cadastramento_reserva->bindValue(":recebe_codigo_insumo", $codigo_insumo);
            //     $comando_dados_insumo_cadastramento_reserva->execute();

            //     $registro_dados_insumo_cadastramento_reserva = $comando_dados_insumo_cadastramento_reserva->fetchAll(PDO::FETCH_ASSOC);
            //     return $registro_dados_insumo_cadastramento_reserva;
            // }

            // Array para armazenar os resultados
            $resultados = array();

            // Percorre os códigos de insumos
            for ($i = 0; $i < count($this->getCodigos_Insumo_Reserva()); $i++) {
                $codigo_insumo = $this->getCodigos_Insumo_Reserva()[$i];

                // Monta a instrução SQL
                $instrucao_dados_insumo_cadastramento_reserva = "SELECT * FROM insumos WHERE codigo_insumos_formulario = :recebe_codigo_insumo_formulario";

                // Prepara o comando SQL
                $comando_dados_insumo_cadastramento_reserva = Conexao::Obtem()->prepare($instrucao_dados_insumo_cadastramento_reserva);

                // Associa o valor do código ao parâmetro SQL
                $comando_dados_insumo_cadastramento_reserva->bindValue(":recebe_codigo_insumo_formulario", $codigo_insumo);

                // Executa o comando
                $comando_dados_insumo_cadastramento_reserva->execute();

                // Obtém os dados do insumo
                $registro_dados_insumo_cadastramento_reserva = $comando_dados_insumo_cadastramento_reserva->fetchAll(PDO::FETCH_ASSOC);

                // Armazena o resultado no array
                //$resultados[] = $registro_dados_insumo_cadastramento_reserva;

                array_push($resultados, $registro_dados_insumo_cadastramento_reserva);

                //$resultados[] = $codigo_insumo;
            }

            // Retorna todos os registros coletados
            return $resultados;
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }


    //usar essa funcao caso precise recuperar os dados de tabelas especificos de insumos
    // public function buscarTabelaInsumoCadastramentoTabelaReserva()
    // {
    //     $registro_tabela_reserva_insumo_cadastramento_tabela_reserva = array();

    //     try {
    //         // Obtemos diretamente os códigos dos insumos
    //         $codigos_insumos = array_column($this->getCodigo_Insumo_Formulario(), 'codigo_composicao_insumos');

    //         // Criação da consulta SQL com os placeholders
    //         $instrucao_busca_tabela_cadastramento_tabela_reserva = "SELECT codigo_tabela_insumos, nome_tabela_insumos
    //             FROM insumos
    //             WHERE codigo_insumos_formulario IN (" . implode(',', array_fill(0, count($codigos_insumos), '?')) . ")
    //             ORDER BY codigo_tabela_insumos";

    //         $comando_busca_tabela_cadastramento_tabela_reserva = Conexao::Obtem()->prepare($instrucao_busca_tabela_cadastramento_tabela_reserva);

    //         // Faz o bindValue para cada código diretamente
    //         for ($i = 0; $i < count($codigos_insumos); $i++) {
    //             $comando_busca_tabela_cadastramento_tabela_reserva->bindValue($i + 1, $codigos_insumos[$i]); // bindValue usa posições começando em 1
    //         }            

    //         // Executa a consulta
    //         $comando_busca_tabela_cadastramento_tabela_reserva->execute();

    //         // Obtém o resultado da consulta
    //         $registro_tabela_reserva_insumo_cadastramento_tabela_reserva = $comando_busca_tabela_cadastramento_tabela_reserva->fetchAll(PDO::FETCH_ASSOC);

    //         return $registro_tabela_reserva_insumo_cadastramento_tabela_reserva;

    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     }
    // }
}
?>