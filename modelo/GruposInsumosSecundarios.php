<?php
//importado a classe de conexao que contem a conexao com o banco de dados
//require("Conexao.php");
//importado a interface grupoinsumossecundariosinterface que contem a definição dos metodos a serem implementados
require("GruposInsumosSecundariosInterface.php");
//declarada a classe gruposinsumossecundarios e informado o implements para implementar os metodos definidos na interface grupoinsumossecundariosinterface
class GruposInsumosSecundarios implements GruposInsumosSecundariosInterface
{
    // declarada os variaveis conforme campos da tabela tabelas , a variavel que ira receber o filtro desejado e a variavel que ira receber o valor do filtro
    private $codigo_grupo_secundario;
    private $numero_grupo_secundario;
    private $nome_grupo_secundario;
    private $codigo_grupo_principal;

    //declarados os getters e setters
    public function setCodigo_Grupo_Secundario($codigo_grupo_secundario)
    {
        $this->codigo_grupo_secundario = $codigo_grupo_secundario;
    }

    public function getCodigo_Grupo_Secundario()
    {
        return $this->codigo_grupo_secundario;
    }

    public function setNumero_Grupo_Secundario($numero_grupo_secundario)
    {
        $this->numero_grupo_secundario = $numero_grupo_secundario;
    }

    public function getNumero_Grupo_Secundario()
    {
        return $this->numero_grupo_secundario;
    }

    public function setNome_Grupo_Secundario($nome_grupo_secundario)
    {
        $this->nome_grupo_secundario = $nome_grupo_secundario;
    }

    public function getNome_Grupo_Secundario()
    {
        return $this->nome_grupo_secundario;
    }

    public function setCodigo_Grupo_Principal($codigo_grupo_principal)
    {
        $this->codigo_grupo_principal = $codigo_grupo_principal;
    }

    public function getCodigo_Grupo_Principal()
    {
        return $this->codigo_grupo_principal;
    }

    //e declarado o metodo cadastrar_GruposIS , e decladara a variavel $sql_InserirGruposIS que recebe o sql para inserir o grupo de insumos secundarios no banco de dados e contem os parametros :valor_numerogs e :valor_nomegs,
    //:valor_codigogp , que receberam pelos getters dos atributos os valores informados no formulario para insercao de grupos de insumos secundarios,
    // e executado o sql e após e retornado o ultimo codigo inserido na tabela grupos_secundarios para a API que retorna
    //ao jquery para verificação, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function cadastrar_GruposIS()
    {
        try {
            $sql_InserirGruposIS = "insert into grupo_secundario(numero_grupo_secundario,nome_grupo_secundario,codigo_grupo_principal)values(:valor_numerogs,:valor_nomegs,:valor_codigogp)";
            $comando_InserirGruposSI = Conexao::Obtem()->prepare($sql_InserirGruposIS);
            $comando_InserirGruposSI->bindValue(":valor_numerogs", $this->getNumero_Grupo_Secundario());
            $comando_InserirGruposSI->bindValue(":valor_nomegs", $this->getNome_Grupo_Secundario());
            $comando_InserirGruposSI->bindValue(":valor_codigogp", $this->getCodigo_Grupo_Principal());
            $resultado_InserirGruposSI = $comando_InserirGruposSI->execute();
            $ultimo_RegistroGruposSI = Conexao::Obtem()->lastInsertId();

            return $ultimo_RegistroGruposSI;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function retornaNPGIS()
    {
        $registro_ngp = array();
        $numero_grupo_secundario = 0;

        try {
            $sql_RetornaNGIS = "select numero_grupo_secundario from grupo_secundario where codigo_grupo_principal = :recebe_numero_grupo_principal";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comando_RetornaNGIS = Conexao::Obtem()->prepare($sql_RetornaNGIS);
            $comando_RetornaNGIS->bindValue(":recebe_numero_grupo_principal", $this->getCodigo_Grupo_Principal());
            //e executado
            $comando_RetornaNGIS->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registro_ngp = $comando_RetornaNGIS->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registro_ngp)) {
                foreach ($registro_ngp as $indice => $valor) {
                    $numero_grupo_secundario = $valor["numero_grupo_secundario"];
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

    // public function retornaNGPI()
    // {
    //     $registro_ngpi = array();

    //     $numero_gpi = 0;
    //     try{
    //         $sql_retornaNGPI = "select numero_grupo_principal from grupo_principal where codigo_grupo_principal = :recebe_codigo_grupo_principal";
    //         $comandoRetornaNGPI = Conexao::Obtem()->prepare($sql_retornaNGPI);
    //         $comandoRetornaNGPI->bindValue(":recebe_codigo_grupo_principal",$this->getCodigo_Grupo_Principal());
    //         $comandoRetornaNGPI->execute();

    //         $registro_ngpi = $comandoRetornaNGPI->fetchAll(PDO::FETCH_ASSOC);

    //         foreach($registro_ngpi as $indice => $valor)
    //         {
    //             $numero_gpi = $valor["numero_grupo_principal"];
    //         }

    //         return $numero_gpi;
    //     }catch (PDOException $exception) {
    //         return $exception->getMessage();
    //         //caso ocorre algum erro o catch ira retornar a mensagem abaixo
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     }

    // }

    //e declarado o metodo verificaRDGIPS que ira verificar se existe no banco de dados em grupo insumos secundarios valor igual ao informado ja
    public function verificaRDGIPS(): bool
    {
        //e declarada o array $registros_gis que ira receber os registros da consulta
        $registros_gis = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGIS que ira receber a consulta sql a ser executada
            $sql_VerificaRDGIS = "select numero_grupo_secundario,nome_grupo_secundario from grupo_secundario";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comando_VerificaRDGIS = Conexao::Obtem()->prepare($sql_VerificaRDGIS);
            //e executado
            $comando_VerificaRDGIS->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registros_gis = $comando_VerificaRDGIS->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach ($registros_gis as $indice => $valor) {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro de grupos insumos secundarios e sendo a variavel $registro_verificado ira receber true
                if ($valor["numero_grupo_secundario"] === $this->getNumero_Grupo_Secundario() && $valor["nome_grupo_secundario"] === $this->getNome_Grupo_Secundario()) {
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

    public function buscarGruposInsumosSecundariosCadastramentoGruposInsumosSecundariosReserva()
    {
        $registros_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva = array();

        try{
            $instrucao_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva = "select * from grupo_secundario";
            $comando_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_resrva = Conexao::Obtem()->prepare($instrucao_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva);
            $comando_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_resrva->execute();
            $registros_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva = $comando_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_resrva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
