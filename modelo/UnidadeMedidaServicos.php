<?php
//importa o arquivo de conexao e a interface que contem a assinatura dos metodos a serem implementados
require("Conexao.php");
require("UnidadeMedidaServicosInterface.php");
//a classe unidade medida implementa a interface unidade medida
class UnidadeMedidaServicos implements UnidadeMedidaServicosInteface{
    //declaração dos atributos de unidade medida
    private $codigo_unidade_medida_servicos;
    private $sigla_unidade_medida_servicos;
    private $descricao_unidade_medida_servicos;
    private $valor_filtro_unidade_medida_servicos;
    private $filtro_unidade_medida_servicos;

    //declaração dos setters e getters de unidade de medida
    public function setCodigo_Unidade_Medida_Servicos($codigo_unidade_medida_servicos){
        $this->codigo_unidade_medida_servicos = $codigo_unidade_medida_servicos;
    }

    public function getCodigo_Unidade_Medida_Servicos()
    {
        return $this->codigo_unidade_medida_servicos;
    }

    public function setSigla_Unidade_Medida_Servicos($sigla_unidade_medida_servicos){
        $this->sigla_unidade_medida_servicos = $sigla_unidade_medida_servicos;
    }

    public function getSigla_Unidade_Medida_Servicos()
    {
        return $this->sigla_unidade_medida_servicos;
    }

    public function setDescricao_Unidade_Medida_Servicos($descricao_unidade_medida_servicos){
        $this->descricao_unidade_medida_servicos = $descricao_unidade_medida_servicos;
    }

    public function getDescricao_Unidade_Medida_Servicos()
    {
        return $this->descricao_unidade_medida_servicos;
    }

    public function setValor_Filtro_Unidade_Medida_Servicos($valor_filtro_unidade_medida_servicos)
    {
        $this->valor_filtro_unidade_medida_servicos = $valor_filtro_unidade_medida_servicos;
    }

    public function getValor_Filtro_Unidade_Medida_Servicos()
    {
        return $this->valor_filtro_unidade_medida_servicos;
    }

    //setters e getters da conexao que contem a conexao para operações no banco de dados

    public function setFiltro_Unidade_Medida_Servicos($filtro_unidade_medida_servicos)
    {
        $this->filtro_unidade_medida_servicos = $filtro_unidade_medida_servicos;
    }

    public function getFiltro_Unidade_Medida_Servicos()
    {
        return $this->filtro_unidade_medida_servicos;
    }

    //metodo cadastrar_UnidadeMedida e montado o sql e atribuido a variavel sql_InserirUMInumos e após criado a variavel comandos_um_insumos que chama a conexao e após executa o sql criado e informa os parametros e após executa, no final a variavel
    //ultimo_RegistroUMInsumos recebe o ultimo valor inserido na tabela de unidade de medidas e após e retornado o valor
    public function CadastrarUnidadeMedidasServicos(): int
    {
        try{
            $sql_InserirUMServicos = "insert into unidade_medida_servicos(sigla_unidade_medida_servicos,descricao_unidade_medida_servicos)values(:valor_sums,:valor_descums)";
            $comando_UMServicos = Conexao::Obtem()->prepare($sql_InserirUMServicos);
            $comando_UMServicos->bindValue(":valor_sums",$this->getSigla_Unidade_Medida_Servicos());
            $comando_UMServicos->bindValue(":valor_descums",$this->getDescricao_Unidade_Medida_Servicos());
            $resultado_InserirUMServicos = $comando_UMServicos->execute();
            $ultimo_RegistroUMServicos = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroUMServicos;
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
    public function BuscarUnidadeMedidasServicos(): array
    {
        $registrosUMS = array();

        try{
            if($this->getFiltro_Unidade_Medida_Servicos() == "sigla_unidade_medida_servicos")
            {
                $valor_BuscaUMServicos = $this->getValor_Filtro_Unidade_Medida_Servicos();
                $sql_BuscaUMServicos = "select * from unidade_medida_servicos where sigla_unidade_medida_servicos like :filtro_sigla_um_servicos";
                $comando_BuscaUMServicos = Conexao::Obtem()->prepare($sql_BuscaUMServicos);
                $comando_BuscaUMServicos->bindValue(":filtro_sigla_um_servicos","%$valor_BuscaUMServicos%");
                $comando_BuscaUMServicos->execute();
                $registrosUMS = $comando_BuscaUMServicos->fetchAll(PDO::FETCH_ASSOC);
                return $registrosUMS;
            }elseif($this->getFiltro_Unidade_Medida_Servicos() == "descricao_unidade_medida_servicos")
            {
                $valor_BuscaUMServicos = $this->getValor_Filtro_Unidade_Medida_Servicos();
                $sql_BuscaUMServicos = "select * from unidade_medida_servicos where descricao_unidade_medida_servicos like :filtro_descricao_um_servicos";
                $comando_BuscaUMServicos = Conexao::Obtem()->prepare($sql_BuscaUMServicos);
                $comando_BuscaUMServicos->bindValue(":filtro_descricao_um_servicos","%$valor_BuscaUMServicos%");
                $comando_BuscaUMServicos->execute();
                $registrosUMS = $comando_BuscaUMServicos->fetchAll(PDO::FETCH_ASSOC);
                return $registrosUMS;
            }elseif($this->getFiltro_Unidade_Medida_Servicos() == "todos" && $this->getValor_Filtro_Unidade_Medida_Servicos() == "todos")
            {
                $valor_BuscaUMServicos = $this->getValor_Filtro_Unidade_Medida_Servicos();
                $sql_BuscaUMServicos = "select * from unidade_medida_servicos";
                $comando_BuscaUMServicos = Conexao::Obtem()->prepare($sql_BuscaUMServicos);
                $comando_BuscaUMServicos->execute();
                $registrosUMS = $comando_BuscaUMServicos->fetchAll(PDO::FETCH_ASSOC);
                return $registrosUMS;
            }

            return $registrosUMS;
        }catch(PDOException $exception)
        {
            array_push($registrosUMS,$exception->getMessage());
            return $registrosUMS;
        }catch(Exception $excecao)
        {
            array_push($registrosUMS,$excecao->getMessage());
            return $registrosUMS;
        }finally{
            Conexao::$conexao = null;
        }
    }

    public function buscarUnidadeMedidaComposicaoEspecifica()
    {
        $registros_unidade_medida_composicao_especifica = array();

        try{
            if($this->getFiltro_Unidade_Medida_Servicos() == "sigla_unidade_medida_composicao_especifica" && !empty($this->getValor_Filtro_Unidade_Medida_Servicos()))
            {
                $valor_busca_unidade_medida_composicao_especifica = $this->getValor_Filtro_Unidade_Medida_Servicos();
                $instrucao_busca_unidade_medida_composicao_especifica = "select * from unidade_medida_servicos where sigla_unidade_medida_servicos like :filtro_sigla_um_composicao_especifica";
                $comando_busca_unidade_medida_composicao_especifica = Conexao::Obtem()->prepare($instrucao_busca_unidade_medida_composicao_especifica);
                $comando_busca_unidade_medida_composicao_especifica->bindValue(":filtro_sigla_um_composicao_especifica","%$valor_busca_unidade_medida_composicao_especifica%");
                $comando_busca_unidade_medida_composicao_especifica->execute();
                $registros_unidade_medida_composicao_especifica = $comando_busca_unidade_medida_composicao_especifica->fetchAll(PDO::FETCH_ASSOC);
            }elseif($this->getFiltro_Unidade_Medida_Servicos() == "descricao_unidade_medida_composicao_especifica" && !empty($this->getValor_Filtro_Unidade_Medida_Servicos()))
            {
                $valor_busca_unidade_medida_composicao_especifica = $this->getValor_Filtro_Unidade_Medida_Servicos();
                $instrucao_busca_unidade_medida_composicao_especifica = "select * from unidade_medida_servicos where descricao_unidade_medida_servicos like :filtro_descricao_um_composicao_especifica";
                $comando_busca_unidade_medida_composicao_especifica = Conexao::Obtem()->prepare($instrucao_busca_unidade_medida_composicao_especifica);
                $comando_busca_unidade_medida_composicao_especifica->bindValue(":filtro_descricao_um_composicao_especifica","%$valor_busca_unidade_medida_composicao_especifica%");
                $comando_busca_unidade_medida_composicao_especifica->execute();
                $registros_unidade_medida_composicao_especifica = $comando_busca_unidade_medida_composicao_especifica->fetchAll(PDO::FETCH_ASSOC);
            }elseif($this->getFiltro_Unidade_Medida_Servicos() == "todos_unidade_medida_composicao_especifica" && $this->getValor_Filtro_Unidade_Medida_Servicos() == "todos_unidade_medida_composicao_especifica")
            {
                $instrucao_busca_unidade_medida_composicao_especifica = "select * from unidade_medida_servicos";
                $comando_busca_unidade_medida_composicao_especifica = Conexao::Obtem()->prepare($instrucao_busca_unidade_medida_composicao_especifica);
                $comando_busca_unidade_medida_composicao_especifica->execute();
                $registros_unidade_medida_composicao_especifica = $comando_busca_unidade_medida_composicao_especifica->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registros_unidade_medida_composicao_especifica;
        }catch(PDOException $exception)
        {
            array_push($registros_unidade_medida_composicao_especifica,$exception->getMessage());
            return $registros_unidade_medida_composicao_especifica;
        }catch(Exception $excecao)
        {
            array_push($registros_unidade_medida_composicao_especifica,$excecao->getMessage());
            return $registros_unidade_medida_composicao_especifica;
        }finally{
            Conexao::$conexao = null;
        }
    }

    public function VerificaRDUMS(): bool
    {
        $registros_ums = array();
        $registro_verificado_ums = false;

        try{
            //e declarada a variavel $sql_VerificaRDUM que ira receber a consulta sql a ser executada
            $sql_VerificaRDUMS = "select sigla_unidade_medida_servicos,descricao_unidade_medida_servicos 
            from unidade_medida_servicos where sigla_unidade_medida_servicos = 
            :recebe_sigla_unidade_medida_servicos 
            and descricao_unidade_medida_servicos = :recebe_descricao_unidade_medida_servicos";
            //e declarada a variavel $comando_VerificaRDUM que ira receber o preparo do sql
            $comando_VerificaRDUMS = Conexao::Obtem()->prepare($sql_VerificaRDUMS);
            $comando_VerificaRDUMS->bindValue(":recebe_sigla_unidade_medida_servicos",strtolower($this->getSigla_Unidade_Medida_Servicos()));
            $comando_VerificaRDUMS->bindValue(":recebe_descricao_unidade_medida_servicos",strtolower($this->getDescricao_Unidade_Medida_Servicos()));
            //e executado
            $comando_VerificaRDUMS->execute();
            //e atribuido ao array $registros_um o valor associativo da consulta
            $registros_ums = $comando_VerificaRDUMS->fetch(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach

            if(!empty($registros_ums))
            {   
                return $registro_verificado_ums = true;
            }else{
                return $registro_verificado_ums = false;
            }

            //e retornado o valor da variavel $registro_verificado

            return $registro_verificado_ums;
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

    public function buscarUnidadeMedidaServicosPrincipaisCadastramentoUnidadeMedidaServicosPrincipaisReserva()
    {
        $registros_unidade_medida_servicos_principais_cadastramento_unidade_servicos_principais_reserva = array();

        try{
            $instrucao_busca_unidade_medida_servicos_principais_cadastramento_unidade_medida_servicos_principais_reserva = "select * from unidade_medida_servicos";
            $comando_busca_unidade_medida_servicos_principais_cadastramento_unidade_medida_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_unidade_medida_servicos_principais_cadastramento_unidade_medida_servicos_principais_reserva);
            $comando_busca_unidade_medida_servicos_principais_cadastramento_unidade_medida_servicos_principais_reserva->execute();
            $registros_unidade_medida_servicos_principais_cadastramento_unidade_servicos_principais_reserva = $comando_busca_unidade_medida_servicos_principais_cadastramento_unidade_medida_servicos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_unidade_medida_servicos_principais_cadastramento_unidade_servicos_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>