<?php
require("Conexao.php");
class UnidadeMedidaInsumosReserva{
    private $codigo_unidade_medida_insumos_reserva;
    private $sigla_unidade_medida_insumos_reserva;
    private $descricao_unidade_medida_insumos_reserva;
    private $registros_unidade_medida_insumos_reserva;
    private $valor_filtro_unidade_medida_reserva;
    private $filtro_unidade_medida_reserva;

    public function setCodigo_Unidade_Medida_Insumos_Reserva($codigo_unidade_medida_insumos_reserva)
    {
        $this->codigo_unidade_medida_insumos_reserva = $codigo_unidade_medida_insumos_reserva;
    }

    public function getCodigo_Unidade_Medida_Insumos_Reserva()
    {
        return $this->codigo_unidade_medida_insumos_reserva;
    }

    public function setSigla_Unidade_Medida_Insumos_Reserva($sigla_unidade_medida_insumos_reserva)
    {
        $this->sigla_unidade_medida_insumos_reserva = $sigla_unidade_medida_insumos_reserva;
    }

    public function getSigla_Unidade_Medida_Insumos_Reserva()
    {
        return $this->sigla_unidade_medida_insumos_reserva;
    }

    public function setDescricao_Unidade_Medida_Insumos_Reserva($descricao_unidade_medida_insumos_reserva)
    {
        $this->descricao_unidade_medida_insumos_reserva = $descricao_unidade_medida_insumos_reserva;
    }

    public function getDescricao_Unidade_Medida_Insumos_Reserva()
    {
        return $this->descricao_unidade_medida_insumos_reserva;
    }

    public function setRegistros_Unidade_Medida_Insumos_Reserva($registros_unidade_medida_insumos_reserva)
    {
        $this->registros_unidade_medida_insumos_reserva = $registros_unidade_medida_insumos_reserva;
    }

    public function getRegistros_Unidade_Medida_Insumos_Reserva()
    {
        return $this->registros_unidade_medida_insumos_reserva;
    }

    public function setValor_Filtro_Unidade_Medida_Reserva($valor_filtro_unidade_medida_reserva)
    {
        $this->valor_filtro_unidade_medida_reserva = $valor_filtro_unidade_medida_reserva;
    }

    public function getValor_Filtro_Unidade_Medida_Reserva()
    {
        return $this->valor_filtro_unidade_medida_reserva;
    }

    public function setFiltro_Unidade_Medida_Reserva($filtro_unidade_medida_reserva)
    {
        $this->filtro_unidade_medida_reserva = $filtro_unidade_medida_reserva;
    }

    public function getFiltro_Unidade_Medida_Reserva()
    {
        return $this->filtro_unidade_medida_reserva;
    }

    public function cadastrarUnidadeMedidaPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Unidade_Medida_Insumos_Reserva()); $i++)
            { 
                $unidade_medida_insumos_principais_reserva = $this->getRegistros_Unidade_Medida_Insumos_Reserva()[$i];
                $instrucao_cadastrar_unidade_medida_insumos_principais_reserva = "insert into unidade_medida_insumos_reserva(sigla_unidade_medida_insumos_reserva,descricao_unidade_medida_insumos_reserva)
                values(:recebe_sigla_unidade_medida_insumos_reserva,:recebe_descricao_unidade_medida_insumos_reserva)";
                $comando_cadastrar_unidade_medida_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_unidade_medida_insumos_principais_reserva);
                $comando_cadastrar_unidade_medida_insumos_principais_reserva->bindValue(":recebe_sigla_unidade_medida_insumos_reserva",$unidade_medida_insumos_principais_reserva["sigla_unidade_medida"]);
                $comando_cadastrar_unidade_medida_insumos_principais_reserva->bindValue(":recebe_descricao_unidade_medida_insumos_reserva",$unidade_medida_insumos_principais_reserva["descricao_unidade_medida"]);
                $comando_cadastrar_unidade_medida_insumos_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_unidade_medida_insumos_principais_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_unidade_medida_insumos_principais_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function cadastrarUnidadeMedidaInsumosReserva()
    {
        try{
            $sql_InserirUMInumos = "insert into unidade_medida_insumos_reserva(sigla_unidade_medida_insumos_reserva,descricao_unidade_medida_insumos_reserva)values(:valor_sum,:valor_descum)";
            $comando_UMInsumos = Conexao::Obtem()->prepare($sql_InserirUMInumos);
            $comando_UMInsumos->bindValue(":valor_sum",$this->getSigla_Unidade_Medida_Insumos_Reserva());
            $comando_UMInsumos->bindValue(":valor_descum",$this->getDescricao_Unidade_Medida_Insumos_Reserva());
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

    public function verificaRegistroDuplicadoUnidadeMedidaInsumosReserva(): bool
    {
        $registros_um = array();
        $registro_verificado = false;

        try{
            //e declarada a variavel $sql_VerificaRDUM que ira receber a consulta sql a ser executada
            $sql_VerificaRDUM = "select sigla_unidade_medida_insumos_reserva,descricao_unidade_medida_insumos_reserva from unidade_medida_insumos_reserva where sigla_unidade_medida_insumos_reserva = :recebe_sigla_unidade_medida and descricao_unidade_medida_insumos_reserva = :recebe_descricao_unidade_medida";
            //e declarada a variavel $comando_VerificaRDUM que ira receber o preparo do sql
            $comando_VerificaRDUM = Conexao::Obtem()->prepare($sql_VerificaRDUM);
            $comando_VerificaRDUM->bindValue(":recebe_sigla_unidade_medida",strtolower($this->getSigla_Unidade_Medida_Insumos_Reserva()));
            $comando_VerificaRDUM->bindValue(":recebe_descricao_unidade_medida",strtolower($this->getDescricao_Unidade_Medida_Insumos_Reserva()));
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

    public function buscarRegistrosIguaisUnidadeMedidaInsumosPrincipais():array
    {
        $registros_unidade_medida_insumos_principais_reserva = array();
        try{
            $instrucao_busca_unida_medida_insumos_principais_reserva = "select * from  unidade_medida_insumos_reserva";
            $comando_busca_unida_medida_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_unida_medida_insumos_principais_reserva);
            $comando_busca_unida_medida_insumos_principais_reserva->execute();
            $registros_unidade_medida_insumos_principais_reserva = $comando_busca_unida_medida_insumos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_unidade_medida_insumos_principais_reserva;
        }catch (PDOException $exception) {
            array_push($registros_unidade_medida_insumos_principais_reserva,$exception->getMessage());
            return $registros_unidade_medida_insumos_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_unidade_medida_insumos_principais_reserva,$excecao->getMessage());
            return $registros_unidade_medida_insumos_principais_reserva;
        }
    }

    public function buscar_UnidadeMedidaReserva()
    {
        $registros_UM = array();

        try{
            if($this->getFiltro_Unidade_Medida_Reserva() == "sigla")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida_Reserva();
                $sql_BuscaUMInsumos = "select * from unidade_medida_insumos_reserva where sigla_unidade_medida_insumos_reserva like :filtro_sigla_um_reserva";
                $comando_BuscaUMInsumos = Conexao::Obtem()->prepare($sql_BuscaUMInsumos);
                $comando_BuscaUMInsumos->bindValue(":filtro_sigla_um_reserva","%$valor_BuscaUMInsumos%");
                $comando_BuscaUMInsumos->execute();
                $registros_UM = $comando_BuscaUMInsumos->fetchAll(PDO::FETCH_ASSOC);
                return $registros_UM;
            }elseif($this->getFiltro_Unidade_Medida_Reserva() == "descricao")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida_Reserva();
                $sql_BuscaUMInsumos = "select * from unidade_medida_insumos_reserva where descricao_unidade_medida_insumos_reserva	 like :filtro_descricao_um_reserva";
                $comando_BuscaUMInsumos = Conexao::Obtem()->prepare($sql_BuscaUMInsumos);
                $comando_BuscaUMInsumos->bindValue(":filtro_descricao_um_reserva","%$valor_BuscaUMInsumos%");
                $comando_BuscaUMInsumos->execute();
                $registros_UM = $comando_BuscaUMInsumos->fetchAll(PDO::FETCH_ASSOC);
                return $registros_UM;
            }elseif($this->getFiltro_Unidade_Medida_Reserva() == "todos" && $this->getValor_Filtro_Unidade_Medida_Reserva() == "todos")
            {
                $valor_BuscaUMInsumos = $this->getValor_Filtro_Unidade_Medida_Reserva();
                $sql_BuscaUMInsumos = "select * from unidade_medida_insumos_reserva";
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
}
?>