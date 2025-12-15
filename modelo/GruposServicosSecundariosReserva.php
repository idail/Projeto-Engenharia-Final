<?php
require("GruposServicosSecundariosReservaInterface.php");
class GruposServicosSecundariosReserva{
    private $codigo_grupo_secundario_servicos_reserva;
    private $numero_grupo_secundario_servicos_reserva;
    private $nome_grupo_secundario_servicos_reserva;
    private $codigo_grupo_principal_servicos_reserva;
    private $registros_grupos_servicos_secundarios_reserva;

    public function setCodigo_Grupo_Secundario_Servicos_Reserva($codigo_grupo_secundario_servicos_reserva)
    {
        $this->codigo_grupo_secundario_servicos_reserva = $codigo_grupo_secundario_servicos_reserva;
    }

    public function getCodigo_Grupo_Secundario_Servicos_Reserva()
    {
        return $this->codigo_grupo_secundario_servicos_reserva;
    }

    public function setNumero_Grupo_Secundario_Servicos_Reserva($numero_grupo_secundario_servicos_reserva)
    {
        $this->numero_grupo_secundario_servicos_reserva = $numero_grupo_secundario_servicos_reserva;
    }

    public function getNumero_Grupo_Secundario_Servicos_Reserva()
    {
        return $this->numero_grupo_secundario_servicos_reserva;
    }

    public function setNome_Grupo_Secundario_Servicos_Reserva($nome_grupo_secundario_servicos_reserva)
    {
        $this->nome_grupo_secundario_servicos_reserva = $nome_grupo_secundario_servicos_reserva;
    }

    public function getNome_Grupo_Secundario_Servicos_Reserva()
    {
        return $this->nome_grupo_secundario_servicos_reserva;
    }

    public function setCodigo_Grupo_Principal_Servicos_Reserva($codigo_grupo_principal_servicos_reserva)
    {
        $this->codigo_grupo_principal_servicos_reserva = $codigo_grupo_principal_servicos_reserva;
    }

    public function getCodigo_Grupo_Principal_Servicos_Reserva()
    {
        return $this->codigo_grupo_principal_servicos_reserva;
    }

    public function setRegistros_Grupos_Servicos_Secundarios_Reserva($registros_grupos_servicos_secundarios_reserva)
    {
        $this->registros_grupos_servicos_secundarios_reserva = $registros_grupos_servicos_secundarios_reserva;
    }

    public function getRegistros_Grupos_Servicos_Secundarios_Reserva()
    {
        return $this->registros_grupos_servicos_secundarios_reserva;
    }

    public function cadastrarGruposServicosSecundariosReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Grupos_Servicos_Secundarios_Reserva()); $i++) { 
                $grupos_servicos_secundarios_reserva = $this->getRegistros_Grupos_Servicos_Secundarios_Reserva()[$i];
                $instrucao_cadastrar_grupos_servicos_secundarios_reserva = "insert into grupo_secundario_servicos_reserva(numero_grupo_secundario_servicos_reserva,nome_grupo_secundario_servicos_reserva,
                codigo_grupo_principal_servicos_reserva)values(:recebe_numero_grupo_secundario_servicos_reserva,:recebe_nome_grupo_secundario_servicos_reserva,:recebe_codigo_grupo_principal_servicos_reserva)";
                $comando_cadastrar_grupos_servicos_secundarios_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_grupos_servicos_secundarios_reserva);
                $comando_cadastrar_grupos_servicos_secundarios_reserva->bindValue(":recebe_numero_grupo_secundario_servicos_reserva",$grupos_servicos_secundarios_reserva["numero_grupo_secundario_servicos"]);
                $comando_cadastrar_grupos_servicos_secundarios_reserva->bindValue(":recebe_nome_grupo_secundario_servicos_reserva",$grupos_servicos_secundarios_reserva["nome_grupo_secundario_servicos"]);
                $comando_cadastrar_grupos_servicos_secundarios_reserva->bindValue(":recebe_codigo_grupo_principal_servicos_reserva",$grupos_servicos_secundarios_reserva["codigo_grupo_principal_servicos"]);
                $comando_cadastrar_grupos_servicos_secundarios_reserva->execute();

                $recebe_ultimo_codigo_registrado_grupos_secundarios_servicos_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_grupos_secundarios_servicos_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisGruposSecundariosPrincipal()
    {
        $registros_grupos_servicos_secundarios_reserva = array();

        try{
            $instrucao_busca_grupos_servicos_secundarios_reserva = "select * from grupo_secundario_servicos_reserva";
            $comando_busca_grupos_servicos_secundarios_reserva = Conexao::Obtem()->prepare($instrucao_busca_grupos_servicos_secundarios_reserva);
            $comando_busca_grupos_servicos_secundarios_reserva->execute();
            $registros_grupos_servicos_secundarios_reserva = $comando_busca_grupos_servicos_secundarios_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_servicos_secundarios_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function RetornaNumeroGrupoSecundarioServicosReserva()
    {
        $registro_numero_grupo_secundario_servicos = array();
        $numero_grupo_secundario_servicos = 0;

        try {
            $instrucaoVerificaDuplicidadeServicosSeduncarios = "select numero_grupo_secundario_servicos_reserva from grupo_secundario_servicos_reserva where
             codigo_grupo_principal_servicos_reserva = :recebe_numero_grupo_principal_servicos";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comandoVerificaDuplicidadeServicosSecundarios = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeServicosSeduncarios);
            $comandoVerificaDuplicidadeServicosSecundarios->bindValue(":recebe_numero_grupo_principal_servicos", $this->getCodigo_Grupo_Principal_Servicos_Reserva());
            //e executado
            $comandoVerificaDuplicidadeServicosSecundarios->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registro_numero_grupo_secundario_servicos = $comandoVerificaDuplicidadeServicosSecundarios->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registro_numero_grupo_secundario_servicos)) {
                foreach ($registro_numero_grupo_secundario_servicos as $indice => $valor) {
                    $numero_grupo_secundario_servicos = $valor["numero_grupo_secundario_servicos_reserva"];
                }
            } else {
                $numero_grupo_secundario_servicos = 0;
            }
            return $numero_grupo_secundario_servicos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function VerificaRegistroDuplicadoGruposServicosSecundariosReserva(): bool
    {
        //e declarada o array $registros_gis que ira receber os registros da consulta
        $registros_grupos_servicos_secundarios = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGIS que ira receber a consulta sql a ser executada
            $instrucaoVerificaRegistroDuplicadoGruposServicosSecundarios = "select nome_grupo_secundario_servicos_reserva from grupo_secundario_servicos_reserva 
            where nome_grupo_secundario_servicos_reserva = :recebe_nome_grupo_secundario_servicos";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comandoVerificaRegistroDuplicadoGruposServicosSecundarios = Conexao::Obtem()->prepare($instrucaoVerificaRegistroDuplicadoGruposServicosSecundarios);
            $comandoVerificaRegistroDuplicadoGruposServicosSecundarios->bindValue(":recebe_nome_grupo_secundario_servicos",$this->getNome_Grupo_Secundario_Servicos_Reserva());
            //e executado
            $comandoVerificaRegistroDuplicadoGruposServicosSecundarios->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registros_grupos_servicos_secundarios = $comandoVerificaRegistroDuplicadoGruposServicosSecundarios->fetchAll(PDO::FETCH_ASSOC);
            
            if(!empty($registros_grupos_servicos_secundarios))
            {
                return $registro_verificado = true;
            }else{
                return $registro_verificado = false;
            }
            
            //e percorrido o array com foreach
            // foreach ($registros_grupos_servicos_secundarios as $indice => $valor) {
            //     //e verificado se o valor do indice atual e igual ao valor informado no cadastro de grupos insumos secundarios e sendo a variavel $registro_verificado ira receber true
            //     if ($valor["numero_grupo_secundario"] === $this->getNumero_Grupo_Secundario() && $valor["nome_grupo_secundario"] === $this->getNome_Grupo_Secundario()) {
            //         $registro_verificado = true;
            //     }
            // }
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

    public function CadastrarGruposSecundariosServicosReserva(): int
    {
        try {
            $instrucaoInserirGruposServicosSecundarios = "insert into grupo_secundario_servicos_reserva(numero_grupo_secundario_servicos_reserva,
            nome_grupo_secundario_servicos_reserva,codigo_grupo_principal_servicos_reserva)
            values(:recebe_numero_grupo_secundario_servicos,:recebe_nome_grupo_secundario_servicos,:recebe_codigo_grupo_principal_servicos)";
            $comandoInserirGruposServicosSecundarios = Conexao::Obtem()->prepare($instrucaoInserirGruposServicosSecundarios);
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_numero_grupo_secundario_servicos", $this->getNumero_Grupo_Secundario_Servicos_Reserva());
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_nome_grupo_secundario_servicos", $this->getNome_Grupo_Secundario_Servicos_Reserva());
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_codigo_grupo_principal_servicos", $this->getCodigo_Grupo_Principal_Servicos_Reserva());
            $resultadoInserirGruposServicosSecundarios = $comandoInserirGruposServicosSecundarios->execute();
            $ultimoRegistroInseridoGruposServicosSecundarios = Conexao::Obtem()->lastInsertId();

            return $ultimoRegistroInseridoGruposServicosSecundarios;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>