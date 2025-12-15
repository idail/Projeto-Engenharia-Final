<?php
//importado a classe de conexao que contem a conexao com o banco de dados
include_once("Conexao.php");
//importado a interface grupoinsumosprincipaisinterface que contem a definição dos metodos a serem implementados
include_once("GrupoInsumosPrincipaisInterface.php");
//declarada a classe gruposinsumosprincipais e informado o implements para implementar os metodos definidos na interface gruposinsumosprincipaisinterface
class GruposInsumosPrincipais implements GruposInsumosPrincipaisInterface
{
    //declarada os variaveis conforme campos da tabela tabelas , a variavel que ira receber o filtro desejado e a variavel que ira receber o valor do filtro desejado para pesquisa dos grupos de insumos principais e secundarios
    private $codigo_grupo_principal;
    private $numero_grupo_principal;
    private $nome_grupo_principal;
    private $marcacao_grupo_principal;
    private $valor_filtro_grupos_principais_insumos;
    private $filtro_grupos_principais_insumos;
    private $valor_filtro_grupos_insumos;
    private $filtro_grupos_insumos;

    //declarados os getters e setters
    public function setCodigo_Grupo_Principal($codigo_grupo_principal)
    {
        $this->codigo_grupo_principal = $codigo_grupo_principal;
    }

    public function getCodigo_Grupo_Principal()
    {
        return $this->codigo_grupo_principal;
    }

    public function setNumero_Grupo_Principal($numero_grupo_principal)
    {
        $this->numero_grupo_principal = $numero_grupo_principal;
    }

    public function getNumero_Grupo_Principal()
    {
        return $this->numero_grupo_principal;
    }

    public function setNome_Grupo_Principal($nome_grupo_principal)
    {
        $this->nome_grupo_principal = $nome_grupo_principal;
    }

    public function getNome_Grupo_Principal()
    {
        return $this->nome_grupo_principal;
    }

    public function setMarcacao_Grupo_Principal($marcacao_grupo_principal)
    {
        $this->marcacao_grupo_principal = $marcacao_grupo_principal;
    }

    public function getMarcacao_Grupo_Principal()
    {
        return $this->marcacao_grupo_principal;
    }

    // public function setValor_Filtro_Grupos_Principais_Insumos($valor_filtro_grupos_principais_insumos)
    // {
    //     $this->valor_filtro_grupos_principais_insumos = $valor_filtro_grupos_principais_insumos;
    // }

    // public function getValor_Filtro_Grupos_Principais_Insumos()
    // {
    //     return $this->valor_filtro_grupos_principais_insumos;
    // }

    // public function setFiltro_Grupos_Principais_Insumos($filtro_grupos_principais_insumos)
    // {
    //     $this->filtro_grupos_principais_insumos = $filtro_grupos_principais_insumos;
    // }

    // public function getFiltro_Grupos_Principais_Insumos()
    // {
    //     return $this->filtro_grupos_principais_insumos;
    // }

    public function setValor_Filtro_Grupos_Insumos($valor_filtro_grupos_insumos)
    {
        $this->valor_filtro_grupos_insumos = $valor_filtro_grupos_insumos;
    }

    public function getValor_Filtro_Grupos_Insumos()
    {
        return $this->valor_filtro_grupos_insumos;
    }

    public function setFiltro_Grupos_Insumos($filtro_grupos_insumos)
    {
        $this->filtro_grupos_insumos = $filtro_grupos_insumos;
    }

    public function getFiltro_Grupos_Insumos()
    {
        return $this->filtro_grupos_insumos;
    }

    //e declarado o metodo cadastrar_GruposIP , e decladara a variavel $sql_InserirGruposIP que recebe o sql para inserir o grupo de insumos principal no banco de dados e contem os parametros :valor_ngp e :valor_nome_gp,
    //:valor_marcacao_gp , que receberam pelos getters dos atributos os valores informados no formulario para insercao de grupos de insumos principais, e executado o sql e após e retornado o 
    //ultimo codigo inserido na tabela grupos_principais para a API que retorna
    //ao jquery para verificação, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function cadastrar_GruposIP():int
    {
        try {
            $sql_InserirGruposIP = "insert into grupo_principal(numero_grupo_principal,nome_grupo_principal,marcacao_grupo_principal)values(:valor_ngp,:valor_nome_gp,:valor_marcacao_gp)";
            $comando_InserirGruposIP = Conexao::Obtem()->prepare($sql_InserirGruposIP);
            $comando_InserirGruposIP->bindValue(":valor_ngp", $this->getNumero_Grupo_Principal());
            $comando_InserirGruposIP->bindValue(":valor_nome_gp", $this->getNome_Grupo_Principal());
            $comando_InserirGruposIP->bindValue(":valor_marcacao_gp", $this->getMarcacao_Grupo_Principal());
            $resultado_InserirGruposIP = $comando_InserirGruposIP->execute();
            $ultimo_RegistroGrupoIP = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroGrupoIP;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    //e declarado o metodo buscar_GruposIP que monta o sql $sql_BuscarGPInsumos que contem o sql selecionando todos os registros da tabela grupos_principais, e preparado o sql e após executada, com o fetchAll(PDO::FETCH_ASSOC)
    //e retornada um array com todas as linhas da consulta e com o PDO::FETCH_ASSOC e retornado o array associativo, e verificado se o valor da variavel $registros_BuscaGPInsumos e diferente de vazio e caso seja e retornado a variavel
    //$registros_BuscaGPInsumos senao e retornado 0, e implementado o codigo-fonte dentro dos blocos try catch pois caso ocorra algum erro ira cair no catch;
    public function buscar_GruposIP():array
    {
        $registros_BuscaGPInsumos = array();
        try {
            $sql_BuscarGPInsumos = "select * from grupo_principal order by numero_grupo_principal desc LIMIT 1";
            $comando_BuscaGPInsumos = Conexao::Obtem()->prepare($sql_BuscarGPInsumos);
            $comando_BuscaGPInsumos->execute();
            $registros_BuscaGPInsumos = $comando_BuscaGPInsumos->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registros_BuscaGPInsumos)) {
                return $registros_BuscaGPInsumos;
            } else {
                return $registros_BuscaGPInsumos = [];
            }
        } catch (PDOException $excpetion) {
            array_push($registros_BuscaGPInsumos,$excpetion->getMessage());
            return $$registros_BuscaGPInsumos;
        } catch (Exception $excecao) {
            array_push($registros_BuscaGPInsumos,$excecao->getMessage());
            return $$registros_BuscaGPInsumos;
        }
    }

    public function buscar_GruposIPTotais()
    {
        try {
            $sql_BuscarGPInsumosTotais = "select * from grupo_principal";
            $comando_BuscaGPInsumosTotais = Conexao::Obtem()->prepare($sql_BuscarGPInsumosTotais);
            $comando_BuscaGPInsumosTotais->execute();
            $registros_BuscaGPInsumosTotais = $comando_BuscaGPInsumosTotais->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registros_BuscaGPInsumosTotais)) {
                return $registros_BuscaGPInsumosTotais;
            } else {
                return $registros_BuscaGPInsumosTotais;
            }
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    //e declarado o metodo buscar_GruposIPS , e declarada a variavel $registros_GPI que ira receber os valores da pesquisa, e declarada a variavel $valor_BuscaGIPS que recebe oque o usuario esta pesquisando,
    //e declarado a variavel $sql_BuscarGIPS que tera o sql junto da condição para efetuar a busca no banco de dados, e setado o valor no parametro pelo bindValue, e executado o sql e após e atribuido ao array criado os valores
    //e retornado a api o array que codifica em json para o ajax, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch, metodo para efetuar a busca de grupos principais e secundarios
    public function buscar_GruposIPS()
    {
        $registros_GPI = array();
        try {
            if ($this->getFiltro_Grupos_Insumos() == "numero_gp") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal as NGP,gs.numero_grupo_secundario as NGS,gp.nome_grupo_principal as NomeGP,gs.nome_grupo_secundario as NomeGS FROM grupo_principal as gp inner join grupo_secundario as gs
            on gs.codigo_grupo_principal = gp.codigo_grupo_principal and gp.numero_grupo_principal like :recebe_numerogp";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_numerogp", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos() == "numero_gs") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal as NGP,gs.numero_grupo_secundario as NGS,gp.nome_grupo_principal as NomeGP,gs.nome_grupo_secundario as NomeGS FROM grupo_principal as gp inner join grupo_secundario as gs
            on gs.codigo_grupo_principal = gp.codigo_grupo_principal and gs.numero_grupo_secundario like :recebe_numerogs";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_numerogs", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos() == "nome_gp") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal as NGP,gs.numero_grupo_secundario as NGS,gp.nome_grupo_principal as NomeGP,gs.nome_grupo_secundario as NomeGS FROM grupo_principal as gp inner join grupo_secundario as gs
            on gs.codigo_grupo_principal = gp.codigo_grupo_principal and gp.nome_grupo_principal like :recebe_nomegp";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_nomegp", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos() == "nome_gs") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal as NGP,gs.numero_grupo_secundario as NGS,gp.nome_grupo_principal as NomeGP,gs.nome_grupo_secundario as NomeGS FROM grupo_principal as gp inner join grupo_secundario as gs
            on gs.codigo_grupo_principal = gp.codigo_grupo_principal and gs.nome_grupo_secundario like :recebe_nomegs";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_nomegs", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos() == "todos" && $this->getValor_Filtro_Grupos_Insumos() == "todos") {
                $sql_BuscarGIPS = "select gp.numero_grupo_principal as NGP,gs.numero_grupo_secundario as NGS,gp.nome_grupo_principal
                 as NomeGP,gs.nome_grupo_secundario as NomeGS FROM grupo_principal as gp inner join grupo_secundario as gs
            on gs.codigo_grupo_principal = gp.codigo_grupo_principal";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            }
            return $registros_GPI;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    //e declarado o metodo verificaRDGP que ira verificar se existe no banco de dados em grupo insumos principais valor igual ao informado ja
    public function verificaRDGP(): bool
    {
        //e declarada o array $registros_gip que ira receber os registros da consulta
        $registros_gip = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGP que ira receber a consulta sql a ser executada
            $sql_VerificaRDGP = "select numero_grupo_principal,nome_grupo_principal from grupo_principal";
            //e declarada a variavel $comando_VerificaRGDP que ira receber o preparo do sql
            $comando_VerificaRGDP = Conexao::Obtem()->prepare($sql_VerificaRDGP);
            //e executado
            $comando_VerificaRGDP->execute();
            //e atribuido ao array $registros_gip o valor associativo da consulta
            $registros_gip = $comando_VerificaRGDP->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach ($registros_gip as $indice => $valor) {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro de grupos insumos principais e sendo a variavel $registro_verificado ira receber true
                if ($valor["numero_grupo_principal"] === $this->getNumero_Grupo_Principal() && $valor["nome_grupo_principal"] === $this->getNome_Grupo_Principal()) {
                    $registro_verificado = true;
                }
            }
            //e retornado o valor da variavel $registro_verificado
            return $registro_verificado;
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarGruposInsumosPrincipaisCadastramentoGruposInsumosPrincipaisReserva()
    {
        $registros_grupo_insumos_principais_cadastramento_grupos_insumos_principais_reserva = array();

        try{
            $instrucao_busca_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva = "select * from grupo_principal";
            $comando_busca_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva);
            $comando_busca_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva->execute();
            $registros_grupo_insumos_principais_cadastramento_grupos_insumos_principais_reserva = $comando_busca_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupo_insumos_principais_cadastramento_grupos_insumos_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
