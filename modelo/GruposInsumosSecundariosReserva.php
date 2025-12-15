<?php
//require("Conexao.php");
class GruposInsumosSecundariosReserva{
    private $codigo_grupo_secundario_reserva;
    private $numero_grupo_secundario_reserva;
    private $nome_grupo_secundario_reserva;
    private $codigo_grupo_principal_reserva;
    private $registros_grupos_insumos_secundarios_reserva;

    public function setCodigo_Grupo_Secundario_Reserva($codigo_grupo_secundario_reserva)
    {
        $this->codigo_grupo_secundario_reserva = $codigo_grupo_secundario_reserva;
    }

    public function getCodigo_Grupo_Secundario_Reserva()
    {
        return $this->codigo_grupo_secundario_reserva;
    }

    public function setNumero_Grupo_Secundario_Reserva($numero_grupo_secundario_reserva)
    {
        $this->numero_grupo_secundario_reserva = $numero_grupo_secundario_reserva;
    }

    public function getNumero_Grupo_Secundario_Reserva()
    {
        return $this->numero_grupo_secundario_reserva;
    }

    public function setNome_Grupo_Secundario_Reserva($nome_grupo_secundario_reserva)
    {
        $this->nome_grupo_secundario_reserva = $nome_grupo_secundario_reserva;
    }

    public function getNome_Grupo_Secundario_Reserva()
    {
        return $this->nome_grupo_secundario_reserva;
    }

    public function setCodigo_Grupo_Principal_Reserva($codigo_grupo_principal_reserva)
    {
        $this->codigo_grupo_principal_reserva = $codigo_grupo_principal_reserva;
    }

    public function getCodigo_Grupo_Principal_Reserva()
    {
        return $this->codigo_grupo_principal_reserva;
    }

    public function setRegistros_Grupos_Insumos_Secundarios_Reserva($registros_grupos_insumos_secundarios_reserva)
    {
        $this->registros_grupos_insumos_secundarios_reserva = $registros_grupos_insumos_secundarios_reserva;
    }

    public function getRegistros_Grupos_Insumos_Secundarios_Reserva()
    {
        return $this->registros_grupos_insumos_secundarios_reserva;
    }

    public function cadastrarGruposInsumosSecundariosReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Grupos_Insumos_Secundarios_Reserva()); $i++)
            { 
                $grupo_insumos_secundarios_reserva = $this->getRegistros_Grupos_Insumos_Secundarios_Reserva()[$i];
                $instrucao_cadastra_grupos_insumo_secundarios_reserva = "insert into grupo_secundario_insumos_reserva(numero_grupo_secundario_reserva,nome_grupo_secundario_reserva,codigo_grupo_principal_reserva)values(:recebe_numero_grupo_secundario_reserva,
                :recebe_nome_grupo_secundario_reserva,:recebe_codigo_grupo_principal_reserva)";
                $comando_cadastro_grupos_insumo_secundarios_reserva = Conexao::Obtem()->prepare($instrucao_cadastra_grupos_insumo_secundarios_reserva);
                $comando_cadastro_grupos_insumo_secundarios_reserva->bindValue(":recebe_numero_grupo_secundario_reserva",$grupo_insumos_secundarios_reserva['numero_grupo_secundario']);
                $comando_cadastro_grupos_insumo_secundarios_reserva->bindValue(":recebe_nome_grupo_secundario_reserva",$grupo_insumos_secundarios_reserva["nome_grupo_secundario"]);
                $comando_cadastro_grupos_insumo_secundarios_reserva->bindValue(":recebe_codigo_grupo_principal_reserva",$grupo_insumos_secundarios_reserva["codigo_grupo_principal"]);
                $comando_cadastro_grupos_insumo_secundarios_reserva->execute();

                $recebe_ultimo_codigo_registrado_grupo_insumo_secundarios_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_grupo_insumo_secundarios_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisGruposSecundariosPrincipal()
    {
        $registros_grupos_insumos_secundarios_reserva = array();

        try{
            $instrucao_busca_grupos_insumos_secundarios_reserva = "select * from grupo_secundario_insumos_reserva";
            $comando_busca_grupos_insumos_secundarios_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_insumos_secundarios_reserva);
            $comando_busca_grupos_insumos_secundarios_reserva->execute();
            $registros_grupos_insumos_secundarios_reserva = $comando_busca_grupos_insumos_secundarios_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_insumos_secundarios_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verifica_registro_duplicado_grupos_insumos_secundarios_reserva(): bool
    {
        //e declarada o array $registros_gis que ira receber os registros da consulta
        $registros_gis = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGIS que ira receber a consulta sql a ser executada
            $sql_VerificaRDGIS = "select numero_grupo_secundario_reserva,nome_grupo_secundario_reserva from grupo_secundario_insumos_reserva";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comando_VerificaRDGIS = Conexao::Obtem()->prepare($sql_VerificaRDGIS);
            //e executado
            $comando_VerificaRDGIS->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registros_gis = $comando_VerificaRDGIS->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach ($registros_gis as $indice => $valor) {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro de grupos insumos secundarios e sendo a variavel $registro_verificado ira receber true
                if ($valor["numero_grupo_secundario_reserva"] === $this->getNumero_Grupo_Secundario_Reserva() && $valor["nome_grupo_secundario_reserva"] === $this->getNome_Grupo_Secundario_Reserva()) {
                    $registro_verificado = true;
                    break;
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

    public function cadastrar_grupos_insumos_secundarios_reserva()
    {
        try {
            $sql_InserirGruposIS = "insert into grupo_secundario_insumos_reserva(numero_grupo_secundario_reserva,nome_grupo_secundario_reserva,codigo_grupo_principal_reserva)values(:valor_numerogs,:valor_nomegs,:valor_codigogp)";
            $comando_InserirGruposSI = Conexao::Obtem()->prepare($sql_InserirGruposIS);
            $comando_InserirGruposSI->bindValue(":valor_numerogs", $this->getNumero_Grupo_Secundario_Reserva());
            $comando_InserirGruposSI->bindValue(":valor_nomegs", $this->getNome_Grupo_Secundario_Reserva());
            $comando_InserirGruposSI->bindValue(":valor_codigogp", $this->getCodigo_Grupo_Principal_Reserva());
            $resultado_InserirGruposSI = $comando_InserirGruposSI->execute();
            $ultimo_RegistroGruposSI = Conexao::Obtem()->lastInsertId();

            return $ultimo_RegistroGruposSI;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally{
            Conexao::$conexao = null;
        }
    }

    public function retornaNPGISReserva()
    {
        $registro_ngp = array();
        $numero_grupo_secundario = 0;

        try {
            $sql_RetornaNGIS = "select numero_grupo_secundario_reserva from grupo_secundario_insumos_reserva where codigo_grupo_principal_reserva = :recebe_numero_grupo_principal";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comando_RetornaNGIS = Conexao::Obtem()->prepare($sql_RetornaNGIS);
            $comando_RetornaNGIS->bindValue(":recebe_numero_grupo_principal", $this->getCodigo_Grupo_Principal_Reserva());
            //e executado
            $comando_RetornaNGIS->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registro_ngp = $comando_RetornaNGIS->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registro_ngp)) {
                foreach ($registro_ngp as $indice => $valor) {
                    $numero_grupo_secundario = $valor["numero_grupo_secundario_reserva"];
                }
            } else {
                $numero_grupo_secundario = "";
            }
            return $numero_grupo_secundario;
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>