<?php
//importado a classe de conexao que contem a conexao com o banco de dados
require("Conexao.php");
//importado a interface grupoinsumossecundariosinterface que contem a definição dos metodos a serem implementados
require("GruposServicosSecundariosInterface.php");
//declarada a classe gruposinsumossecundarios e informado o implements para implementar os metodos definidos na interface grupoinsumossecundariosinterface
class GruposServicosSecundarios implements GruposServicosSecundariosInterface
{
    private $codigo_grupo_secundario_servicos;
    private $numero_grupo_secundario_servicos;
    private $nome_grupo_secundario_servicos;
    private $codigo_grupo_principal_servicos;

    //declarados os getters e setters
    public function setCodigo_Grupo_Secundario_Servicos($codigo_grupo_secundario_servicos)
    {
        $this->codigo_grupo_secundario_servicos = $codigo_grupo_secundario_servicos;
    }

    public function getCodigo_Grupo_Secundario_Servicos()
    {
        return $this->codigo_grupo_secundario_servicos;
    }

    public function setNumero_Grupo_Secundario_Servicos($numero_grupo_secundario_servicos)
    {
        $this->numero_grupo_secundario_servicos = $numero_grupo_secundario_servicos;
    }

    public function getNumero_Grupo_Secundario_Servicos()
    {
        return $this->numero_grupo_secundario_servicos;
    }

    public function setNome_Grupo_Secundario_Servicos($nome_grupo_secundario_servicos)
    {
        $this->nome_grupo_secundario_servicos = $nome_grupo_secundario_servicos;
    }

    public function getNome_Grupo_Secundario_Servicos()
    {
        return $this->nome_grupo_secundario_servicos;
    }

    public function setCodigo_Grupo_Principal_Servicos($codigo_grupo_principal_servicos)
    {
        $this->codigo_grupo_principal_servicos = $codigo_grupo_principal_servicos;
    }

    public function getCodigo_Grupo_Principal_Servicos()
    {
        return $this->codigo_grupo_principal_servicos;
    }

    public function CadastrarGruposServicosSecundarios(): int
    {
        try {
            $instrucaoInserirGruposServicosSecundarios = "insert into grupo_secundario_servicos(numero_grupo_secundario_servicos,nome_grupo_secundario_servicos,codigo_grupo_principal_servicos)
            values(:recebe_numero_grupo_secundario_servicos,:recebe_nome_grupo_secundario_servicos,:recebe_codigo_grupo_principal_servicos)";
            $comandoInserirGruposServicosSecundarios = Conexao::Obtem()->prepare($instrucaoInserirGruposServicosSecundarios);
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_numero_grupo_secundario_servicos", $this->getNumero_Grupo_Secundario_Servicos());
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_nome_grupo_secundario_servicos", $this->getNome_Grupo_Secundario_Servicos());
            $comandoInserirGruposServicosSecundarios->bindValue(":recebe_codigo_grupo_principal_servicos", $this->getCodigo_Grupo_Principal_Servicos());
            $resultadoInserirGruposServicosSecundarios = $comandoInserirGruposServicosSecundarios->execute();
            $ultimoRegistroInseridoGruposServicosSecundarios = Conexao::Obtem()->lastInsertId();

            return $ultimoRegistroInseridoGruposServicosSecundarios;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function RetornaNumeroGrupoSecundarioServicos()
    {
        $registro_numero_grupo_secundario_servicos = array();
        $numero_grupo_secundario_servicos = 0;

        try {
            $instrucaoVerificaDuplicidadeServicosSeduncarios = "select numero_grupo_secundario_servicos from grupo_secundario_servicos where
             codigo_grupo_principal_servicos = :recebe_numero_grupo_principal_servicos";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comandoVerificaDuplicidadeServicosSecundarios = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeServicosSeduncarios);
            $comandoVerificaDuplicidadeServicosSecundarios->bindValue(":recebe_numero_grupo_principal_servicos", $this->getCodigo_Grupo_Principal_Servicos());
            //e executado
            $comandoVerificaDuplicidadeServicosSecundarios->execute();
            //e atribuido ao array $registros_gis o valor associativo da consulta
            $registro_numero_grupo_secundario_servicos = $comandoVerificaDuplicidadeServicosSecundarios->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($registro_numero_grupo_secundario_servicos)) {
                foreach ($registro_numero_grupo_secundario_servicos as $indice => $valor) {
                    $numero_grupo_secundario_servicos = $valor["numero_grupo_secundario_servicos"];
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

    public function VerificaRegistroDuplicadoGruposServicosSecundarios(): bool
    {
        //e declarada o array $registros_gis que ira receber os registros da consulta
        $registros_grupos_servicos_secundarios = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try {
            //e declarada a variavel $sql_VerificaRDGIS que ira receber a consulta sql a ser executada
            $instrucaoVerificaRegistroDuplicadoGruposServicosSecundarios = "select nome_grupo_secundario_servicos from grupo_secundario_servicos 
            where nome_grupo_secundario_servicos = :recebe_nome_grupo_secundario_servicos";
            //e declarada a variavel $comando_VerificaRDGIS que ira receber o preparo do sql
            $comandoVerificaRegistroDuplicadoGruposServicosSecundarios = Conexao::Obtem()->prepare($instrucaoVerificaRegistroDuplicadoGruposServicosSecundarios);
            $comandoVerificaRegistroDuplicadoGruposServicosSecundarios->bindValue(":recebe_nome_grupo_secundario_servicos",$this->getNome_Grupo_Secundario_Servicos());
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

    public function buscarGruposServicosSecundariosCadastramentoGruposServicosSecundariosReserva()
    {
        $registros_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva = array();

        try{
            $instrucao_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva = "select * from grupo_secundario_servicos";
            $comando_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_resrva = Conexao::Obtem()->prepare($instrucao_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva);
            $comando_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_resrva->execute();
            $registros_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva = $comando_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_resrva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>