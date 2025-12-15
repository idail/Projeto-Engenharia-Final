<?php
require("Conexao.php");
class GrupoInsumosPrincipaisReserva{
    private $codigo_grupo_principal_insumos_reserva;
    private $numero_grupo_principal_insumos_reserva;
    private $nome_grupo_principal_insumos_reserva;
    private $marcacao_grupo_principal_insumos_reserva;
    private $registros_grupos_insumos_principais_reserva;
    private $valor_filtro_grupos_insumos_reserva;
    private $filtro_grupos_insumos_reserva;

    public function setCodigo_Grupo_Principal_Insumos_Reserva($codigo_grupo_principal_insumos_reserva)
    {
        $this->codigo_grupo_principal_insumos_reserva = $codigo_grupo_principal_insumos_reserva;
    }

    public function getCodigo_Grupo_Principal_Insumos_Reserva()
    {
        return $this->codigo_grupo_principal_insumos_reserva;
    }

    public function setNumero_Grupo_Principal_Insumos_Reserva($numero_grupo_principal_insumos_reserva)
    {
        $this->numero_grupo_principal_insumos_reserva = $numero_grupo_principal_insumos_reserva;
    }

    public function getNumero_Grupo_Principal_Insumos_Reserva()
    {
        return $this->numero_grupo_principal_insumos_reserva;
    }

    public function setNome_Grupo_Principal_Insumos_Reserva($nome_grupo_principal_insumos_reserva)
    {
        $this->nome_grupo_principal_insumos_reserva = $nome_grupo_principal_insumos_reserva;
    }

    public function getNome_Grupo_Principal_Insumos_Reserva()
    {
        return $this->nome_grupo_principal_insumos_reserva;
    }

    public function setMarcacao_Grupo_Principal_Insumos_Reserva($marcacao_grupo_principal_insumos_reserva)
    {
        $this->marcacao_grupo_principal_insumos_reserva = $marcacao_grupo_principal_insumos_reserva;
    }

    public function gettMarcacao_Grupo_Principal_Insumos_Reserva()
    {
        return $this->marcacao_grupo_principal_insumos_reserva;
    }

    public function setRegistros_Grupos_Insumos_Principais_Reserva($registros_grupos_insumos_principais_reserva)
    {
        $this->registros_grupos_insumos_principais_reserva = $registros_grupos_insumos_principais_reserva;
    }

    public function getRegistros_Grupos_Insumos_Principais_Reserva()
    {
        return $this->registros_grupos_insumos_principais_reserva;
    }

    public function setValor_Filtro_Grupos_Insumos_Reserva($valor_filtro_grupos_insumos_reserva)
    {
        $this->valor_filtro_grupos_insumos_reserva = $valor_filtro_grupos_insumos_reserva;
    }

    public function getValor_Filtro_Grupos_Insumos_Reserva()
    {
        return $this->valor_filtro_grupos_insumos_reserva;
    }

    public function setFiltro_Grupos_Insumos_Reserva($filtro_grupos_insumos_reserva)
    {
        $this->filtro_grupos_insumos_reserva = $filtro_grupos_insumos_reserva;
    }

    public function getFiltro_Grupos_Insumos_Reserva()
    {
        return $this->filtro_grupos_insumos_reserva;
    }

    public function cadastrarGruposInsumosPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Grupos_Insumos_Principais_Reserva()); $i++)
            { 
                $grupos_insumos_principais_reserva = $this->getRegistros_Grupos_Insumos_Principais_Reserva()[$i];
                $instrucao_cadastrar_grupos_insumos_principais_reserva = "insert into grupo_principal_insumos_reserva(numero_grupo_principal_insumos_reserva,nome_grupo_principal_insumos_reserva,
                marcacao_grupo_principal_insumos_reserva)values(:recebe_numero_grupo_principal_insumos_reserva,:recebe_nome_grupo_principal_insumos_reserva,:recebe_marcacao_grupo_principal_insumos_reserva)";
                $comando_cadastrar_grupos_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_grupos_insumos_principais_reserva);
                $comando_cadastrar_grupos_insumos_principais_reserva->bindValue(":recebe_numero_grupo_principal_insumos_reserva",$grupos_insumos_principais_reserva["numero_grupo_principal"]);
                $comando_cadastrar_grupos_insumos_principais_reserva->bindValue(":recebe_nome_grupo_principal_insumos_reserva",$grupos_insumos_principais_reserva["nome_grupo_principal"]);
                $comando_cadastrar_grupos_insumos_principais_reserva->bindValue(":recebe_marcacao_grupo_principal_insumos_reserva",$grupos_insumos_principais_reserva["marcacao_grupo_principal"]);
                $comando_cadastrar_grupos_insumos_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_grupo_principais_insumo_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_grupo_principais_insumo_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisGruposInsumosPrincipais():array
    {
        $registros_grupos_insumos_principais_reserva = array();
        try{
            $instrucao_busca_grupos_insumos_principais_reserva = "select * from grupo_principal_insumos_reserva";
            $comando_busca_grupos_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_insumos_principais_reserva);
            $comando_busca_grupos_insumos_principais_reserva->execute();
            $registros_grupos_insumos_principais_reserva = $comando_busca_grupos_insumos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_insumos_principais_reserva;
        }catch (PDOException $exception) {
            array_push($registros_grupos_insumos_principais_reserva,$exception->getMessage());
            return $registros_grupos_insumos_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_grupos_insumos_principais_reserva,$excecao->getMessage());
            return $registros_grupos_insumos_principais_reserva;
        }
    }

    public function buscar_GruposIPSReserva()
    {
        $registros_GPI = array();
        try {
            if ($this->getFiltro_Grupos_Insumos_Reserva() == "numero_gp") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos_Reserva();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal_insumos_reserva as NGP,gs.numero_grupo_secundario_reserva as NGS,gp.nome_grupo_principal_insumos_reserva as NomeGP,gs.nome_grupo_secundario_reserva as NomeGS FROM grupo_principal_insumos_reserva as gp inner join grupo_secundario_insumos_reserva as gs
            on gs.codigo_grupo_principal_reserva = gp.codigo_grupo_principal_insumos_reserva and gp.numero_grupo_principal_insumos_reserva like :recebe_numerogp";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_numerogp", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos_Reserva() == "numero_gs") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos_Reserva();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal_insumos_reserva as NGP,gs.numero_grupo_secundario_reserva as NGS,gp.nome_grupo_principal_insumos_reserva as NomeGP,gs.nome_grupo_secundario_reserva as NomeGS FROM grupo_principal_insumos_reserva as gp inner join grupo_secundario_insumos_reserva as gs
            on gs.codigo_grupo_principal_reserva = gp.codigo_grupo_principal_insumos_reserva and gs.numero_grupo_secundario_reserva like :recebe_numerogs";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_numerogs", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos_Reserva() == "nome_gp") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos_Reserva();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal_insumos_reserva as NGP,gs.numero_grupo_secundario_reserva as NGS,gp.nome_grupo_principal_insumos_reserva as NomeGP,gs.nome_grupo_secundario_reserva as NomeGS FROM grupo_principal_insumos_reserva as gp inner join grupo_secundario_insumos_reserva as gs
            on gs.codigo_grupo_principal_reserva = gp.codigo_grupo_principal_insumos_reserva and gp.nome_grupo_principal_insumos_reserva like :recebe_nomegp";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_nomegp", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos_Reserva() == "nome_gs") {
                $valor_BuscaGIPS = $this->getValor_Filtro_Grupos_Insumos_Reserva();
                $sql_BuscarGIPS = "select gp.numero_grupo_principal_insumos_reserva as NGP,gs.numero_grupo_secundario_reserva as NGS,gp.nome_grupo_principal_insumos_reserva as NomeGP,gs.nome_grupo_secundario_reserva as NomeGS FROM grupo_principal_insumos_reserva as gp inner join grupo_secundario_insumos_reserva as gs
            on gs.codigo_grupo_principal_reserva = gp.codigo_grupo_principal_insumos_reserva and gs.nome_grupo_secundario_reserva like :recebe_nomegs";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->bindValue(":recebe_nomegs", "%$valor_BuscaGIPS%");
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            } elseif ($this->getFiltro_Grupos_Insumos_Reserva() == "todos" && $this->getValor_Filtro_Grupos_Insumos_Reserva() == "todos") {
                $sql_BuscarGIPS = "select gp.numero_grupo_principal_insumos_reserva as NGP,gs.numero_grupo_secundario_reserva as NGS,gp.nome_grupo_principal_insumos_reserva
                 as NomeGP,gs.nome_grupo_secundario_reserva as NomeGS FROM grupo_principal_insumos_reserva as gp inner join grupo_secundario_insumos_reserva as gs
            on gs.codigo_grupo_principal_reserva = gp.codigo_grupo_principal_insumos_reserva";
                $comando_BuscaGIPS = Conexao::Obtem()->prepare($sql_BuscarGIPS);
                $comando_BuscaGIPS->execute();
                $registros_GPI = $comando_BuscaGIPS->fetchAll(PDO::FETCH_ASSOC);

                // if (!empty($registros_GPI))
                //     return $registros_GPI;
                // else
                //     return 0;
            }
            return $registros_GPI;
            return $this->getValor_Filtro_Grupos_Insumos_Reserva();
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscar_GruposIPTotaisReserva()
    {
        try {
            $sql_BuscarGPInsumosTotais = "select * from grupo_principal_insumos_reserva";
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
        } finally{
            Conexao::$conexao = null;
        }
    }

    public function buscar_GruposIPReserva():array
    {
        $registros_BuscaGPInsumos = array();
        try {
            $sql_BuscarGPInsumos = "select * from grupo_principal_insumos_reserva order by numero_grupo_principal_insumos_reserva desc LIMIT 1";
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

    public function verifica_registro_duplicado_grupo_principal_insumos_reserva(): bool
    {
        //e declarada o array $registros_gip que ira receber os registros da consulta
        $registros_gip = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGP que ira receber a consulta sql a ser executada
            $sql_VerificaRDGP = "select numero_grupo_principal_insumos_reserva,nome_grupo_principal_insumos_reserva from grupo_principal_insumos_reserva";
            //e declarada a variavel $comando_VerificaRGDP que ira receber o preparo do sql
            $comando_VerificaRGDP = Conexao::Obtem()->prepare($sql_VerificaRDGP);
            //e executado
            $comando_VerificaRGDP->execute();
            //e atribuido ao array $registros_gip o valor associativo da consulta
            $registros_gip = $comando_VerificaRGDP->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach ($registros_gip as $indice => $valor) {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro de grupos insumos principais e sendo a variavel $registro_verificado ira receber true
                if ($valor["numero_grupo_principal_insumos_reserva"] === $this->getNumero_Grupo_Principal_Insumos_Reserva() && $valor["nome_grupo_principal_insumos_reserva"] === $this->getNome_Grupo_Principal_Insumos_Reserva()) {
                    $registro_verificado = true;
                    break;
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

    public function cadastrar_grupos_insumos_principais_reserva():int
    {
        try {
            $sql_InserirGruposIP = "insert into grupo_principal_insumos_reserva(numero_grupo_principal_insumos_reserva,nome_grupo_principal_insumos_reserva,marcacao_grupo_principal_insumos_reserva)values(:valor_ngp,:valor_nome_gp,:valor_marcacao_gp)";
            $comando_InserirGruposIP = Conexao::Obtem()->prepare($sql_InserirGruposIP);
            $comando_InserirGruposIP->bindValue(":valor_ngp", $this->getNumero_Grupo_Principal_Insumos_Reserva());
            $comando_InserirGruposIP->bindValue(":valor_nome_gp", $this->getNome_Grupo_Principal_Insumos_Reserva());
            $comando_InserirGruposIP->bindValue(":valor_marcacao_gp", $this->gettMarcacao_Grupo_Principal_Insumos_Reserva());
            $resultado_InserirGruposIP = $comando_InserirGruposIP->execute();
            $ultimo_RegistroGrupoIP = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroGrupoIP;
        } catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>