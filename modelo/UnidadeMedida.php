<?php
//importa o arquivo de conexao e a interface que contem a assinatura dos metodos a serem implementados
require("Conexao.php");
require("UnidadeMedidaInterface.php");
//a classe unidade medida implementa a interface unidade medida
class UnidadeMedida implements UnidadeMedidaInterface{
    //declaração dos atributos de unidade medida
    private $codigo_unidade_medida;
    private $sigla_unidade_medida;
    private $descricao_unidade_medida;
    private $valor_filtro_unidade_medida;
    private $filtro_unidade_medida;

    //declaração dos setters e getters de unidade de medida
    public function setCodigo_Unidade_Medida($codigo_unidade_medida){
        $this->codigo_unidade_medida = $codigo_unidade_medida;
    }

    public function getCodigo_Unidade_Medida()
    {
        return $this->codigo_unidade_medida;
    }

    public function setSigla_Unidade_Medida($sigla_unidade_medida){
        $this->sigla_unidade_medida = $sigla_unidade_medida;
    }

    public function getSigla_Unidade_Medida()
    {
        return $this->sigla_unidade_medida;
    }

    public function setDescricao_Unidade_Medida($descricao_unidade_medida){
        $this->descricao_unidade_medida = $descricao_unidade_medida;
    }

    public function getDescricao_Unidade_Medida()
    {
        return $this->descricao_unidade_medida;
    }

    public function setValor_Filtro_Unidade_Medida($valor_filtro_unidade_medida)
    {
        $this->valor_filtro_unidade_medida = $valor_filtro_unidade_medida;
    }

    public function getValor_Filtro_Unidade_Medida()
    {
        return $this->valor_filtro_unidade_medida;
    }

    //setters e getters da conexao que contem a conexao para operações no banco de dados

    public function setFiltro_Unidade_Medida($filtro_unidade_medida)
    {
        $this->filtro_unidade_medida = $filtro_unidade_medida;
    }

    public function getFiltro_Unidade_Medida()
    {
        return $this->filtro_unidade_medida;
    }

    //metodo cadastrar_UnidadeMedida e montado o sql e atribuido a variavel sql_InserirUMInumos e após criado a variavel comandos_um_insumos que chama a conexao e após executa o sql criado e informa os parametros e após executa, no final a variavel
    //ultimo_RegistroUMInsumos recebe o ultimo valor inserido na tabela de unidade de medidas e após e retornado o valor
    public function cadastrar_UnidadeMedida()
    {
        try{
            $sql_InserirUMInumos = "insert into unidade_medida(sigla_unidade_medida,descricao_unidade_medida)values(:valor_sum,:valor_descum)";
            $comando_UMInsumos = Conexao::Obtem()->prepare($sql_InserirUMInumos);
            $comando_UMInsumos->bindValue(":valor_sum",$this->getSigla_Unidade_Medida());
            $comando_UMInsumos->bindValue(":valor_descum",$this->getDescricao_Unidade_Medida());
            $resultado_InserirUMInsumos = $comando_UMInsumos->execute();
            $ultimo_RegistroUMInsumos = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroUMInsumos;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    //metodo para buscar unidade de medidas, e criada uma variavel array e dentro do try catch e efetuada verificações no caso e verificado que caso o valor setado na variavel filtro_unidade_medida seja igual a sigla sera efetuada uma busca na tabela
    //unidade de medida usando LIKE buscando o valor solicitado, caso o valor setado na variavel filtro_unidade_medida seja igual a descricao e efetuado uma busca na tabela unidade de medida usando LIKE buscando o valor solicitado e caso tenha sido
    //selecionado todos ira ser efetuado uma busca em todos os registros e após e atribuido a variavel array $registros_UM um array associativo devido FETCH_ASSOC e retornado no final
    public function buscar_UnidadeMedida()
    {
        $registros_UM = array();

        try{
            if($this->getFiltro_Unidade_Medida() == "sigla")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida();
                $sql_BuscaUMInsumos = "select * from unidade_medida where sigla_unidade_medida like :filtro_sigla_um";
                $comando_BuscaUMInsumos = Conexao::Obtem()->prepare($sql_BuscaUMInsumos);
                $comando_BuscaUMInsumos->bindValue(":filtro_sigla_um","%$valor_BuscaUMInsumos%");
                $comando_BuscaUMInsumos->execute();
                $registros_UM = $comando_BuscaUMInsumos->fetchAll(PDO::FETCH_ASSOC);
                return $registros_UM;
            }elseif($this->getFiltro_Unidade_Medida() == "descricao")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida();
                $sql_BuscaUMInsumos = "select * from unidade_medida where descricao_unidade_medida like :filtro_descricao_um";
                $comando_BuscaUMInsumos = Conexao::Obtem()->prepare($sql_BuscaUMInsumos);
                $comando_BuscaUMInsumos->bindValue(":filtro_descricao_um","%$valor_BuscaUMInsumos%");
                $comando_BuscaUMInsumos->execute();
                $registros_UM = $comando_BuscaUMInsumos->fetchAll(PDO::FETCH_ASSOC);
                return $registros_UM;
            }elseif($this->getFiltro_Unidade_Medida() == "todos" && $this->getValor_Filtro_Unidade_Medida() == "todos")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida();
                $sql_BuscaUMInsumos = "select * from unidade_medida";
                $comando_BuscaUMInsumos = Conexao::Obtem()->prepare($sql_BuscaUMInsumos);
                $comando_BuscaUMInsumos->execute();
                $registros_UM = $comando_BuscaUMInsumos->fetchAll(PDO::FETCH_ASSOC);
                return $registros_UM;
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function verificaRDUM(): bool
    {
        $registros_um = array();
        $registro_verificado = false;

        try{
            //e declarada a variavel $sql_VerificaRDUM que ira receber a consulta sql a ser executada
            $sql_VerificaRDUM = "select sigla_unidade_medida,descricao_unidade_medida from unidade_medida where sigla_unidade_medida = :recebe_sigla_unidade_medida and descricao_unidade_medida = :recebe_descricao_unidade_medida";
            //e declarada a variavel $comando_VerificaRDUM que ira receber o preparo do sql
            $comando_VerificaRDUM = Conexao::Obtem()->prepare($sql_VerificaRDUM);
            $comando_VerificaRDUM->bindValue(":recebe_sigla_unidade_medida",strtolower($this->getSigla_Unidade_Medida()));
            $comando_VerificaRDUM->bindValue(":recebe_descricao_unidade_medida",strtolower($this->getDescricao_Unidade_Medida()));
            //e executado
            $comando_VerificaRDUM->execute();
            //e atribuido ao array $registros_um o valor associativo da consulta
            $registros_um = $comando_VerificaRDUM->fetch(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach

            if(!empty($registros_um))
            {   
                return $registro_verificado = true;
            }else{
                return $registro_verificado = false;
            }

            // foreach($registros_um as $indice=>$valores)
            // {
            //     //e verificado se o valor do indice atual e igual ao valor informado no cadastro da tabela e sendo a variavel $registro_verificado ira receber true
            //     if(strtolower($valores["sigla_unidade_medida"]) === $this->getSigla_Unidade_Medida() && strtolower($valores["descricao_unidade_medida"]) === $this->getDescricao_Unidade_Medida())
            //     {
            //         $registro_verificado = true;
            //     }
            // }
            //e retornado o valor da variavel $registro_verificado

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

    public function buscarUnidadeMedidaInsumosPrincipaisCadastramentoUnidadeMedidaInsumosPrincipaisReserva()
    {
        $registros_unidade_medida_insumos_principais_cadastramento_unidade_insumos_principais_reserva = array();

        try{
            $instrucao_busca_unidade_medida_insumos_principais_cadastramento_grupos_unidade_medida_principais_reserva = "select * from unidade_medida";
            $comando_busca_unidade_medida_insumos_principais_cadastramento_unidade_medida_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_unidade_medida_insumos_principais_cadastramento_grupos_unidade_medida_principais_reserva);
            $comando_busca_unidade_medida_insumos_principais_cadastramento_unidade_medida_insumos_principais_reserva->execute();
            $registros_unidade_medida_insumos_principais_cadastramento_unidade_insumos_principais_reserva = $comando_busca_unidade_medida_insumos_principais_cadastramento_unidade_medida_insumos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_unidade_medida_insumos_principais_cadastramento_unidade_insumos_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>