<?php
require("Conexao.php");
class GruposServicosPrincipaisReserva{
    private $codigo_grupo_principal_servicos_reserva;
    private $numero_grupo_principal_servicos_reserva;
    private $nome_grupo_principal_servicos_reserva;
    private $marcacao_grupo_principal_servicos_reserva;
    private $registros_grupos_servicos_principais_reserva;
    private $valor_filtro_grupo_principal_servicos_reserva;
    private $filtro_grupo_principal_servicos_reserva;

    public function setCodigo_Grupo_Principal_Servicos_Reserva($codigo_grupo_principal_servicos_reserva)
    {
        $this->codigo_grupo_principal_servicos_reserva = $codigo_grupo_principal_servicos_reserva;
    }

    public function getCodigo_Grupo_Principal_Servicos_Reserva()
    {
        return $this->codigo_grupo_principal_servicos_reserva;
    }

    public function setNumero_Grupo_Principal_Servicos_Reserva($numero_grupo_principal_servicos_reserva)
    {
        $this->numero_grupo_principal_servicos_reserva = $numero_grupo_principal_servicos_reserva;
    }

    public function getNumero_Grupo_Principal_Servicos_Reserva()
    {
        return $this->numero_grupo_principal_servicos_reserva;
    }

    public function setNome_Grupo_Principal_Servicos_Reserva($nome_grupo_principal_servicos_reserva)
    {
        $this->nome_grupo_principal_servicos_reserva = $nome_grupo_principal_servicos_reserva;
    }

    public function getNome_Grupo_Principal_Servicos_Reserva()
    {
        return $this->nome_grupo_principal_servicos_reserva;
    }

    public function setMarcacao_Grupo_Principal_Servicos_Reserva($marcacao_grupo_principal_servicos_reserva)
    {
        $this->marcacao_grupo_principal_servicos_reserva = $marcacao_grupo_principal_servicos_reserva;
    }

    public function getMarcacao_Grupo_Principal_Servicos_Reserva()
    {
        return $this->marcacao_grupo_principal_servicos_reserva;
    }

    public function setRegistros_Grupos_Servicos_Principais_Reserva($registros_grupos_servicos_principais_reserva)
    {
        $this->registros_grupos_servicos_principais_reserva = $registros_grupos_servicos_principais_reserva;
    }

    public function getRegistros_Grupos_Servicos_Principais_Reserva()
    {
        return $this->registros_grupos_servicos_principais_reserva;
    }

    public function setValor_Filtro_Grupo_Principal_Servicos_Reserva($valor_filtro_grupo_principal_servicos_reserva)
    {
        $this->valor_filtro_grupo_principal_servicos_reserva = $valor_filtro_grupo_principal_servicos_reserva;
    }

    public function getValor_Filtro_Grupo_Principal_Servicos_Reserva()
    {
        return $this->valor_filtro_grupo_principal_servicos_reserva;
    }

    public function setFiltro_Grupo_Principal_Servicos_Reserva($filtro_grupo_principal_servicos_reserva)
    {
        $this->filtro_grupo_principal_servicos_reserva = $filtro_grupo_principal_servicos_reserva;
    }

    public function getFiltro_Grupo_Principal_Servicos_Reserva()
    {
        return $this->filtro_grupo_principal_servicos_reserva;
    }


    public function cadastrarGruposServicosPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Grupos_Servicos_Principais_Reserva()); $i++) { 
                $grupos_servicos_principais_reserva = $this->getRegistros_Grupos_Servicos_Principais_Reserva()[$i];
                $instrucao_cadastrar_grupos_servicos_principais_reserva = "insert into grupo_principal_servicos_reserva(numero_grupo_principal_servicos_reserva,nome_grupo_principal_servicos_reserva,
                marcacao_grupo_principal_servicos_reserva)values(:recebe_numero_grupo_principal_servicos_reserva,:recebe_nome_grupo_principal_servicos_reserva,:recebe_marcaca_grupo_principal_servicos_reserva)";
                $comando_cadastrar_grupos_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_grupos_servicos_principais_reserva);
                $comando_cadastrar_grupos_servicos_principais_reserva->bindValue(":recebe_numero_grupo_principal_servicos_reserva",$grupos_servicos_principais_reserva["numero_grupo_principal_servicos"]);
                $comando_cadastrar_grupos_servicos_principais_reserva->bindValue(":recebe_nome_grupo_principal_servicos_reserva",$grupos_servicos_principais_reserva["nome_grupo_principal_servicos"]);
                $comando_cadastrar_grupos_servicos_principais_reserva->bindValue(":recebe_marcaca_grupo_principal_servicos_reserva",$grupos_servicos_principais_reserva["marcacao_grupo_principal_servicos"]);
                $comando_cadastrar_grupos_servicos_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_grupos_principais_servicos_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_grupos_principais_servicos_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisGruposServicosPrincipais():array
    {
        $registros_grupos_servicos_principais_reserva = array();

        try{
            $instrucao_busca_grupos_servicos_principais_reserva = "select * from grupo_principal_servicos_reserva";
            $comando_busca_grupos_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_servicos_principais_reserva);
            $comando_busca_grupos_servicos_principais_reserva->execute();
            $registros_grupos_servicos_principais_reserva = $comando_busca_grupos_servicos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_servicos_principais_reserva;
        }catch (PDOException $exception) {
            array_push($registros_grupos_servicos_principais_reserva,$exception->getMessage());
            return $registros_grupos_servicos_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_grupos_servicos_principais_reserva,$excecao->getMessage());
            return $registros_grupos_servicos_principais_reserva;
        }
    }

    public function BuscarGruposPrincipaisSecundariosServicosReserva():array
    {
        $registros_grupos_principais_secundarios_servicos = array();

        try{
            if($this->getFiltro_Grupo_Principal_Servicos_Reserva() === "numero_grupo_principal_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos_Reserva();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos_reserva, gss.numero_grupo_secundario_servicos_reserva,
                gps.nome_grupo_principal_servicos_reserva
                ,gss.nome_grupo_secundario_servicos_reserva from grupo_principal_servicos_reserva as gps inner join grupo_secundario_servicos_reserva as gss on 
                gss.codigo_grupo_principal_servicos_reserva = 
                gps.codigo_grupo_principal_servicos_reserva and gps.numero_grupo_principal_servicos_reserva = :recebe_numero_grupo_principal_servicos_reserva";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_numero_grupo_principal_servicos_reserva",$recebeValorBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos_Reserva() === "nome_grupo_principal_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos_Reserva();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos_reserva, gss.numero_grupo_secundario_servicos_reserva,gps.nome_grupo_principal_servicos_reserva
                ,gss.nome_grupo_secundario_servicos_reserva from grupo_principal_servicos_reserva as gps inner join grupo_secundario_servicos_reserva as gss on gss.codigo_grupo_principal_servicos_reserva = 
                gps.codigo_grupo_principal_servicos_reserva and gps.nome_grupo_principal_servicos_reserva like :recebe_nome_grupo_principal_servicos_reserva";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_nome_grupo_principal_servicos_reserva","%$recebeValorBuscaGruposPrincipaisSecundariosServicos%");
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos_Reserva() === "numero_grupo_secundario_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos_Reserva();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos_reserva, gss.numero_grupo_secundario_servicos_reserva,gps.nome_grupo_principal_servicos_reserva
                ,gss.nome_grupo_secundario_servicos_reserva from grupo_principal_servicos_reserva as gps inner join grupo_secundario_servicos_reserva as gss on gss.codigo_grupo_principal_servicos_reserva = 
                gps.codigo_grupo_principal_servicos_reserva and gss.numero_grupo_secundario_servicos_reserva = :recebe_numero_grupo_secundario_servicos_reserva";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_numero_grupo_secundario_servicos_reserva",$recebeValorBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos_Reserva() === "nome_grupo_secundario_servicos")
            {
                $recebeValorBuscaGruposPrincipaisSecundariosServicos = $this->getValor_Filtro_Grupo_Principal_Servicos_Reserva();
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos_reserva, gss.numero_grupo_secundario_servicos_reserva,gps.nome_grupo_principal_servicos_reserva
                ,gss.nome_grupo_secundario_servicos_reserva from grupo_principal_servicos_reserva as gps inner join grupo_secundario_servicos_reserva as gss on gss.codigo_grupo_principal_servicos_reserva = 
                gps.codigo_grupo_principal_servicos_reserva and gss.nome_grupo_secundario_servicos_reserva like :recebe_nome_grupo_secundario_servicos_reserva";
                $comandoBuscaGruposPrincipaisSecundariosServicos = Conexao::Obtem()->prepare($instrucaoBuscaGruposPrincipaisSecundariosServicos);
                $comandoBuscaGruposPrincipaisSecundariosServicos->bindValue(":recebe_nome_grupo_secundario_servicos_reserva","%$recebeValorBuscaGruposPrincipaisSecundariosServicos%");
                $comandoBuscaGruposPrincipaisSecundariosServicos->execute();
                $registros_grupos_principais_secundarios_servicos = $comandoBuscaGruposPrincipaisSecundariosServicos->fetchAll(PDO::FETCH_ASSOC);

                // if(!empty($registros_grupos_principais_secundarios_servicos))
                //     return $registros_grupos_principais_secundarios_servicos;
                // else
                //     return $registros_grupos_principais_secundarios_servicos = [];
            }elseif($this->getFiltro_Grupo_Principal_Servicos_Reserva() === "todos" && $this->getValor_Filtro_Grupo_Principal_Servicos_Reserva() === "todos"){
                $instrucaoBuscaGruposPrincipaisSecundariosServicos = "select gps.numero_grupo_principal_servicos_reserva, 
                gss.numero_grupo_secundario_servicos_reserva,gps.nome_grupo_principal_servicos_reserva
                ,gss.nome_grupo_secundario_servicos_reserva from grupo_principal_servicos_reserva as gps inner join grupo_secundario_servicos_reserva as 
                gss on gss.codigo_grupo_principal_servicos_reserva = 
                gps.codigo_grupo_principal_servicos_reserva";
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
        } finally{
            Conexao::$conexao = null;
        }
    }

    public function BuscarTodosGruposPrincipaisServicosReserva():array
    {
        $registros_grupos_principais_servicos = array();
        try{
            $instrucaoBuscaTodosGruposPrincipaisServicos = "select * from grupo_principal_servicos_reserva";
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

    public function BuscaNumeroGruposServicosPrincipaisReserva():array
    {
        $registro_numero_grupo_servicos_secundarios = array();
        try{
            $instrucaoBuscaNumeroGruposServicosPrincipais = "select numero_grupo_principal_servicos_reserva,marcacao_grupo_principal_servicos_reserva from 
            grupo_principal_servicos_reserva order by numero_grupo_principal_servicos_reserva desc limit 1";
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

    public function VerificaRegistroDuplicadoGruposServicosPrincipalReserva():bool
    {
        $registros_grupo_principal_servicos = array();
        $registro_verificado = false;

        try{
            //e declarada a variavel $sql_VerificaRDUM que ira receber a consulta sql a ser executada
            $instrucaoVerificaDuplicidadeGrupoServicosPrincipal = "select nome_grupo_principal_servicos_reserva from grupo_principal_servicos_reserva where 
            nome_grupo_principal_servicos_reserva = :recebe_nome_grupo_principal_servicos_verifica_duplicidade";
            //e declarada a variavel $comando_VerificaRDUM que ira receber o preparo do sql
            $comandoVerificaDuplicidadeGrupoServicosPrincipal = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeGrupoServicosPrincipal);
            $comandoVerificaDuplicidadeGrupoServicosPrincipal->bindValue(":recebe_nome_grupo_principal_servicos_verifica_duplicidade",strtolower($this->getNome_Grupo_Principal_Servicos_Reserva()));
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

    public function CadastrarGruposServicosPrincipalReserva():int
    {
        try {
            $instrucaoInserirGrupoPrincipalServicos = "insert into grupo_principal_servicos_reserva(numero_grupo_principal_servicos_reserva
            ,nome_grupo_principal_servicos_reserva,marcacao_grupo_principal_servicos_reserva)
            values(:recebe_numero_grupo_principal_servicos,:recebe_nome_grupo_principal_servicos,:recebe_marcacao_grupo_principal_servicos)";
            $comandoInserirGrupoPrincipalServicos = Conexao::Obtem()->prepare($instrucaoInserirGrupoPrincipalServicos);
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_numero_grupo_principal_servicos", $this->getNumero_Grupo_Principal_Servicos_Reserva());
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_nome_grupo_principal_servicos", $this->getNome_Grupo_Principal_Servicos_Reserva());
            $comandoInserirGrupoPrincipalServicos->bindValue(":recebe_marcacao_grupo_principal_servicos", $this->getMarcacao_Grupo_Principal_Servicos_Reserva());
            $resultadoInserirGrupoPrincipaisServicos = $comandoInserirGrupoPrincipalServicos->execute();
            $ultimoRegistroInseridoGruposPrincipalServicos = Conexao::Obtem()->lastInsertId();
            return $ultimoRegistroInseridoGruposPrincipalServicos;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>