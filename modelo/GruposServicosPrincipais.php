<?php
//importado a classe de conexao que contem a conexao com o banco de dados
//require("Conexao.php");
//importado a interface grupoinsumosprincipaisinterface que contem a definição dos metodos a serem implementados
require("GruposServicosPrincipaisInterface.php");
//declarada a classe gruposinsumosprincipais e informado o implements para implementar os metodos definidos na interface gruposinsumosprincipaisinterface
class GruposServicosPrincipais implements GruposServicosPrincipaisInterface
{
    //declarada os variaveis conforme campos da tabela tabelas , a variavel que ira receber o filtro desejado e a variavel que ira receber o valor do filtro desejado para pesquisa dos grupos de insumos principais e secundarios
    private $codigo_grupo_principal_servicos;
    private $numero_grupo_principal_servicos;
    private $nome_grupo_principal_servicos;
    private $marcacao_grupo_principal_servicos;
    private $valor_filtro_grupo_principal_servicos;
    private $filtro_grupo_principal_servicos;

    //declarados os getters e setters
    public function setCodigo_Grupo_Principal_Servicos($codigo_grupo_principal_servicos)
    {
        $this->codigo_grupo_principal_servicos = $codigo_grupo_principal_servicos;
    }

    public function getCodigo_Grupo_Principal_Servicos()
    {
        return $this->codigo_grupo_principal_servicos;
    }

    public function setNumero_Grupo_Principal_Servicos($numero_grupo_principal_servicos)
    {
        $this->numero_grupo_principal_servicos = $numero_grupo_principal_servicos;
    }

    public function getNumero_Grupo_Principal_Servicos()
    {
        return $this->numero_grupo_principal_servicos;
    }

    public function setNome_Grupo_Principal_Servicos($nome_grupo_principal_servicos)
    {
        $this->nome_grupo_principal_servicos = $nome_grupo_principal_servicos;
    }

    public function getNome_Grupo_Principal_Servicos()
    {
        return $this->nome_grupo_principal_servicos;
    }

    public function setMarcacao_Grupo_Principal_Servicos($marcacao_grupo_principal_servicos)
    {
        $this->marcacao_grupo_principal_servicos = $marcacao_grupo_principal_servicos;
    }

    public function getMarcacao_Grupo_Principal_Servicos()
    {
        return $this->marcacao_grupo_principal_servicos;
    }

    public function setValor_Filtro_Grupo_Principal_Servicos($valor_filtro_grupo_principal_servicos)
    {
        $this->valor_filtro_grupo_principal_servicos = $valor_filtro_grupo_principal_servicos;
    }

    public function getValor_Filtro_Grupo_Principal_Servicos()
    {
        return $this->valor_filtro_grupo_principal_servicos;
    }

    public function setFiltro_Grupo_Principal_Servicos($filtro_grupo_principal_servicos)
    {
        $this->filtro_grupo_principal_servicos = $filtro_grupo_principal_servicos;
    }

    public function getFiltro_Grupo_Principal_Servicos()
    {
        return $this->filtro_grupo_principal_servicos;
    }

    public function CadastrarGruposServicosPrincipal():int
    {
        try {
            $instrucaoInserirGrupoPrincipalServicos = "insert into grupo_principal_servicos(numero_grupo_principal_servicos,nome_grupo_principal_servicos,marcacao_grupo_principal_servicos)
            values(:recebe_numero_grupo_principal_servicos,:recebe_nome_grupo_principal_servicos,:recebe_marcacao_grupo_principal_servicos)";
            $comandoInserirGrupoPrincipalServicos = Conexao::Obtem()->prepare($instrucaoInserirGrupoPrincipalServicos);
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_numero_grupo_principal_servicos", $this->getNumero_Grupo_Principal_Servicos());
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_nome_grupo_principal_servicos", $this->getNome_Grupo_Principal_Servicos());
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_marcacao_grupo_principal_servicos", $this->getMarcacao_Grupo_Principal_Servicos());
            $resultadoInserirGrupoPrincipaisServicos = $comandoInserirGrupoPrincipalServicos->execute();
            $ultimoRegistroInseridoGruposPrincipalServicos = Conexao::Obtem()->lastInsertId();
            return $ultimoRegistroInseridoGruposPrincipalServicos;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function BuscarGruposServicosPrincipal():array
    {
        $registros_grupos_servicos_principais = array();
        try {
            $instrucaoBuscaGrupoPrincipalServicos = "select * from grupo_principal_servicos order by numero_grupo_principal_servicos desc LIMIT 1";
            $comandoBuscaGrupoPrincipalServicos = Conexao::Obtem()->prepare($instrucaoBuscaGrupoPrincipalServicos);
            $comandoBuscaGrupoPrincipalServicos->execute();
            $registros_grupos_servicos_principais = $comandoBuscaGrupoPrincipalServicos->fetchAll(PDO::FETCH_ASSOC);

            // if (!empty($registrosBuscaGrupoPrincipalServicos)) {
            //     return $registrosBuscaGrupoPrincipalServicos;
            // } else {
            //     return [];
            // }

            return $registros_grupos_servicos_principais;
        } catch (PDOException $excpetion) {
            array_push($registros_grupos_servicos_principais,$excpetion->getMessage());
            return $registros_grupos_servicos_principais;
        } catch (Exception $excecao) {
            array_push($registros_grupos_servicos_principais,$excecao->getMessage());
            return $registros_grupos_servicos_principais;
        }
    }

    public function VerificaRegistroDuplicadoGruposServicosPrincipal():bool
    {
        $registros_grupo_principal_servicos = array();
        $registro_verificado = false;

        try{
            //e declarada a variavel $sql_VerificaRDUM que ira receber a consulta sql a ser executada
            $instrucaoVerificaDuplicidadeGrupoServicosPrincipal = "select nome_grupo_principal_servicos from grupo_principal_servicos where 
            nome_grupo_principal_servicos = :recebe_nome_grupo_principal_servicos_verifica_duplicidade";
            //e declarada a variavel $comando_VerificaRDUM que ira receber o preparo do sql
            $comandoVerificaDuplicidadeGrupoServicosPrincipal = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeGrupoServicosPrincipal);
            $comandoVerificaDuplicidadeGrupoServicosPrincipal->bindValue(":recebe_nome_grupo_principal_servicos_verifica_duplicidade",strtolower($this->getNome_Grupo_Principal_Servicos()));
            //e executado
            $comandoVerificaDuplicidadeGrupoServicosPrincipal->execute();
            //e atribuido ao array $registros_um o valor associativo da consulta
            $registros_grupo_principal_servicos = $comandoVerificaDuplicidadeGrupoServicosPrincipal->fetch(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach

            if(!empty($registros_grupo_principal_servicos))
            {   
                $registro_verificado = true;
            }else{
                $registro_verificado = false;
            }

            return $registro_verificado;
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscaNumeroGruposServicosPrincipais():array
    {
        $registro_numero_grupo_servicos_secundarios = array();
        try{
            $instrucaoBuscaNumeroGruposServicosPrincipais = "select numero_grupo_principal_servicos,marcacao_grupo_principal_servicos from 
            grupo_principal_servicos order by numero_grupo_principal_servicos desc limit 1";
            $comandoBuscaNumeroGruposServicosPrincipais = Conexao::Obtem()->prepare($instrucaoBuscaNumeroGruposServicosPrincipais);
            $comandoBuscaNumeroGruposServicosPrincipais->execute();

            $registro_numero_grupo_servicos_secundarios = $comandoBuscaNumeroGruposServicosPrincipais->fetch(PDO::FETCH_ASSOC);

            if(!empty($registro_numero_grupo_servicos_secundarios))
                return $registro_numero_grupo_servicos_secundarios;
            else
                return $registro_numero_grupo_servicos_secundarios = [];

        }catch (PDOException $excpetion) {
            array_push($registro_numero_grupo_servicos_secundarios,$excpetion->getMessage());
            return $registro_numero_grupo_servicos_secundarios;
        } catch (Exception $excecao) {
            array_push($registro_numero_grupo_servicos_secundarios,$excecao->getMessage());
            return $registro_numero_grupo_servicos_secundarios;
        }
    }

    public function BuscarGruposServicosPrincipaisSecundarios():array
    {
        $registros_grupos_principais_secundarios = array();

        try{
            if($this->getFiltro_Grupo_Principal_Servicos() === "numero_grupo_principal_servicos")
            {
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos as NGP,gss.numero_grupo_secundario_servicos 
                as NGS,gps.nome_grupo_principal_servicos as NomeGP,gss.nome_grupo_secundario_servicos as 
                NomeGS FROM grupo_principal_servicos as gps inner join grupo_secundario_servicos as gss
                            on gss.codigo_grupo_principal = gps.codigo_grupo_principal and gps.numero_grupo_principal like :recebe_numerogps";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_numerogps",$this->getNumero_Grupo_Principal_Servicos());
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);
            
                if(!empty($registro_numero_grupo_servicos_secundarios))
                    return $registros_grupos_principais_secundarios;
                else
                    return $registros_grupos_principais_secundarios = [];
            }

            return [];
        }catch (PDOException $excpetion) {
            array_push($registros_grupos_principais_secundarios,$excpetion->getMessage());
            return $registros_grupos_principais_secundarios;
        } catch (Exception $excecao) {
            array_push($registros_grupos_principais_secundarios,$excecao->getMessage());
            return $registros_grupos_principais_secundarios;
        }
    }

    public function BuscarTodosGruposPrincipaisServicos():array
    {
        $registros_grupos_principais_servicos = array();
        try{
            $instrucaoBuscaTodosGruposPrincipaisServicos = "select * from grupo_principal_servicos";
            $comandoBuscaTodosGruposPrincipaisServicos = Conexao::Obtem()->prepare($instrucaoBuscaTodosGruposPrincipaisServicos);
            $comandoBuscaTodosGruposPrincipaisServicos->execute();

            $registros_grupos_principais_servicos = $comandoBuscaTodosGruposPrincipaisServicos->fetchAll(PDO::FETCH_ASSOC);

            if(!empty($registros_grupos_principais_servicos))
                return $registros_grupos_principais_servicos;
            else
                return $registros_grupos_principais_servicos = [];
        }catch (PDOException $excpetion) {
            array_push($registros_grupos_principais_servicos,$excpetion->getMessage());
            return $registros_grupos_principais_servicos;
        } catch (Exception $excecao) {
            array_push($registros_grupos_principais_servicos,$excecao->getMessage());
            return $registros_grupos_principais_servicos;
        }
    }

    public function BuscarGruposPrincipaisSecundariosServicos():array
    {
        $registros_grupos_principais_secundarios_servicos = array();

        try{
            if($this->getFiltro_Grupo_Principal_Servicos() === "numero_grupo_principal_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos, gss.numero_grupo_secundario_servicos,gps.nome_grupo_principal_servicos
                ,gss.nome_grupo_secundario_servicos from grupo_principal_servicos as gps inner join grupo_secundario_servicos as gss on gss.codigo_grupo_principal_servicos = 
                gps.codigo_grupo_principal_servicos and gps.numero_grupo_principal_servicos = :recebe_numero_grupo_principal_servicos";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_numero_grupo_principal_servicos",$recebeValorBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos() === "nome_grupo_principal_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos, gss.numero_grupo_secundario_servicos,gps.nome_grupo_principal_servicos
                ,gss.nome_grupo_secundario_servicos from grupo_principal_servicos as gps inner join grupo_secundario_servicos as gss on gss.codigo_grupo_principal_servicos = 
                gps.codigo_grupo_principal_servicos and gps.nome_grupo_principal_servicos like :recebe_nome_grupo_principal_servicos";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_nome_grupo_principal_servicos","%$recebeValorBuscaGruposPrincipaisSecundariosServicos%");
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos() === "numero_grupo_secundario_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos, gss.numero_grupo_secundario_servicos,gps.nome_grupo_principal_servicos
                ,gss.nome_grupo_secundario_servicos from grupo_principal_servicos as gps inner join grupo_secundario_servicos as gss on gss.codigo_grupo_principal_servicos = 
                gps.codigo_grupo_principal_servicos and gss.numero_grupo_secundario_servicos = :recebe_numero_grupo_secundario_servicos";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_numero_grupo_secundario_servicos",$recebeValorBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos() === "nome_grupo_secundario_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos, gss.numero_grupo_secundario_servicos,gps.nome_grupo_principal_servicos
                ,gss.nome_grupo_secundario_servicos from grupo_principal_servicos as gps inner join grupo_secundario_servicos as gss on gss.codigo_grupo_principal_servicos = 
                gps.codigo_grupo_principal_servicos and gss.nome_grupo_secundario_servicos like :recebe_nome_grupo_secundario_servicos";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_nome_grupo_secundario_servicos","%$recebeValorBuscaGruposPrincipaisSecundariosServicos%");
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos() === "todos" && $this->getValor_Filtro_Grupo_Principal_Servicos() === "todos"){
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos, 
                gss.numero_grupo_secundario_servicos,gps.nome_grupo_principal_servicos
                ,gss.nome_grupo_secundario_servicos from grupo_principal_servicos as gps inner join grupo_secundario_servicos as 
                gss on gss.codigo_grupo_principal_servicos = 
                gps.codigo_grupo_principal_servicos";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }
            return $registros_grupos_principais_secundarios_servicos;
        }catch (PDOException $excpetion) {
            array_push($registros_grupos_principais_secundarios_servicos,$excpetion->getMessage());
            return $registros_grupos_principais_secundarios_servicos;
        } catch (Exception $excecao) {
            array_push($registros_grupos_principais_secundarios_servicos,$excecao->getMessage());
            return $registros_grupos_principais_secundarios_servicos;
        }
    }

    public function buscarGruposServicosPrincipaisCadastramentoGruposServicosPrincipaisReserva()
    {
        $registros_grupo_servicos_principais_cadastramento_grupos_servicos_principais_reserva = array();

        try{
            $instrucao_busca_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva = "select * from grupo_principal_servicos";
            $comando_busca_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva);
            $comando_busca_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva->execute();
            $registros_grupo_servicos_principais_cadastramento_grupos_servicos_principais_reserva = $comando_busca_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupo_servicos_principais_cadastramento_grupos_servicos_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>