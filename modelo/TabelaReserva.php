<?php
require("Conexao.php");

class TabelaReserva{
    private $codigo_tabela_reserva;
    private $numero_tabela_reserva;
    private $nome_tabela_reserva;
    private $registros_tabela_reserva;
    private $filtro_tabela_reserva;
    private $valor_filtro_tabela_reserva;

    public function setCodigo_Tabela_Reserva($codigo_tabela_reserva)
    {
        $this->codigo_tabela_reserva = $codigo_tabela_reserva;
    }

    public function getCodigo_Tabela_Reserva()
    {
        return $this->codigo_tabela_reserva;
    }

    public function setNumero_Tabela_Reserva($numero_tabela_reserva)
    {
        $this->numero_tabela_reserva = $numero_tabela_reserva;
    }

    public function getNumero_Tabela_Reserva()
    {
        return $this->numero_tabela_reserva;
    }
    
    public function setNome_Tabela_Reserva($nome_tabela_reserva)
    {
        $this->nome_tabela_reserva = $nome_tabela_reserva;
    }

    public function getNome_Tabela_Reserva()
    {
        return $this->nome_tabela_reserva;
    }

    public function setRegistros_Tabela_Reserva($registros_tabela_reserva)
    {
        $this->registros_tabela_reserva = $registros_tabela_reserva;
    }

    public function getRegistros_Tabela_Reserva()
    {
        return $this->registros_tabela_reserva;
    }

    public function setFiltro_Tabela_Reserva($filtro_tabela_reserva)
    {
        $this->filtro_tabela_reserva = $filtro_tabela_reserva;
    }

    public function getFiltro_Tabela_Reserva()
    {
        return $this->filtro_tabela_reserva;
    }

    public function setValor_Filtro_Tabela_Reserva($valor_filtro_tabela_reserva)
    {
        $this->valor_filtro_tabela_reserva = $valor_filtro_tabela_reserva;
    }

    public function getValor_Filtro_Tabela_Reserva()
    {
        return $this->valor_filtro_tabela_reserva;
    }

    public function cadastrarTabelaReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Tabela_Reserva()); $i++)
            { 
                $insumo = $this->getRegistros_Tabela_Reserva()[$i];
                $instrucao_cadastrar_tabela_reserva = "insert into tabelas_reserva(numero_tabela_reserva,nome_tabela_reserva)values(:recebe_numero_tabela_reserva,:recebe_nome_tabela_reserva)";
                $comando_cadastrar_tabela_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_tabela_reserva);
                $comando_cadastrar_tabela_reserva->bindValue(":recebe_numero_tabela_reserva",$insumo['numero_tabela']);
                $comando_cadastrar_tabela_reserva->bindValue(":recebe_nome_tabela_reserva",$insumo["nome_tabela"]);
                $comando_cadastrar_tabela_reserva->execute();

                $recebe_ultimo_codigo_registrado_tabela_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_tabela_reserva;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function cadastrar_tabelas_reserva()
    {
        try{
            $sql_InserirTabelas = "insert into tabelas_reserva(numero_tabela_reserva,nome_tabela_reserva)values(:recebe_numero_tabela_reserva,:recebe_nome_tabela_reserva)";
            $comando_InsercaoTabelas = Conexao::Obtem()->prepare($sql_InserirTabelas);
            $comando_InsercaoTabelas->bindValue(":recebe_numero_tabela_reserva",$this->getNumero_Tabela_Reserva());
            $comando_InsercaoTabelas->bindValue(":recebe_nome_tabela_reserva",$this->getNome_Tabela_Reserva());
            $comando_InsercaoTabelas = $comando_InsercaoTabelas->execute();
            $ultimo_RegistroTabelas = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroTabelas;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function buscarTabelasReserva()
    {
        $registros_tabelas_reserva = array();
        try{
            if($this->getFiltro_Tabela_Reserva() === "todos")
            {
                $instrucao_buscar_tabelas_reserva = "select * from tabelas_reserva";
                $comando_buscar_tabelas_reserva = Conexao::Obtem()->prepare($instrucao_buscar_tabelas_reserva);
                $comando_buscar_tabelas_reserva->execute();
                $registros_tabelas_reserva = $comando_buscar_tabelas_reserva->fetchAll(PDO::FETCH_ASSOC);
            }else if($this->getFiltro_Tabela_Reserva() === "nome" && $this->getValor_Filtro_Tabela_Reserva() !== "")
            {
                $recebe_valor_filtro = $this->getValor_Filtro_Tabela_Reserva();
                $instrucao_buscar_tabelas_reserva = "select * from tabelas_reserva where nome_tabela_reserva like :recebe_nome_tabela_reserva";
                $comando_buscar_tabelas_reserva = Conexao::Obtem()->prepare($instrucao_buscar_tabelas_reserva);
                $comando_buscar_tabelas_reserva->bindValue(":recebe_nome_tabela_reserva","%$recebe_valor_filtro%");
                $comando_buscar_tabelas_reserva->execute();
                $registros_tabelas_reserva = $comando_buscar_tabelas_reserva->fetchAll(PDO::FETCH_ASSOC);
            }else if($this->getFiltro_Tabela_Reserva() === "numero" && $this->getValor_Filtro_Tabela_Reserva() !== ""){
                $recebe_valor_filtro = $this->getValor_Filtro_Tabela_Reserva();
                $instrucao_buscar_tabelas_reserva = "select * from tabelas_reserva where numero_tabela_reserva like :recebe_numero_tabela_reserva";
                $comando_buscar_tabelas_reserva = Conexao::Obtem()->prepare($instrucao_buscar_tabelas_reserva);
                $comando_buscar_tabelas_reserva->bindValue(":recebe_numero_tabela_reserva","%$recebe_valor_filtro%");
                $comando_buscar_tabelas_reserva->execute();
                $registros_tabelas_reserva = $comando_buscar_tabelas_reserva->fetchAll(PDO::FETCH_ASSOC);
            }
            return $registros_tabelas_reserva;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function buscar_TabelasReservaComposicaoOrcamento()
    {
        $registros_Tabelas = array();
        try{
            if($this->getFiltro_Tabela_Reserva() == "numero")
            {
                $valor_BuscaTabelas = $this->getValor_Filtro_Tabela_Reserva();
                $sql_BuscaTabelas = "select * from tabelas_reserva where numero_tabela_reserva like :recebe_numero_tabela_reserva";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
                $comando_BuscaTabelas->bindValue(":recebe_numero_tabela_reserva","%$valor_BuscaTabelas%");
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }elseif($this->getFiltro_Tabela_Reserva() == "nome")
            {
                $valor_BuscaTabelas = $this->getValor_Filtro_Tabela_Reserva();
                $sql_BuscaTabelas = "select * from tabelas_reserva where nome_tabela_reserva like :recebe_nome_tabela_reserva";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
                $comando_BuscaTabelas->bindValue(":recebe_nome_tabela_reserva","%$valor_BuscaTabelas%");
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }elseif($this->getFiltro_Tabela_Reserva() == "todos" && $this->getValor_Filtro_Tabela_Reserva() == "todos")
            {
                $valor_BuscaTabelas = "select * from tabelas_reserva";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($valor_BuscaTabelas);
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function verificaRegistroDuplicadoReserva()
    {
        
        $registros_tabelas = array();

        $valores_banco = array();
        
        $registro_verificado = false;
        try{
        
            $sql_VerificaRDT = "select numero_tabela_reserva,nome_tabela_reserva from tabelas_reserva";
        
            $comando_VerificaRDT = Conexao::Obtem()->prepare($sql_VerificaRDT);
        
            $comando_VerificaRDT->execute();
        
            $registros_tabelas = $comando_VerificaRDT->fetchAll(PDO::FETCH_ASSOC);
        
            foreach($registros_tabelas as $indice=>$valores)
            {
        
                // var_dump("Banco:", $valores["numero_tabela_reserva"], $valores["nome_tabela_reserva"]);
                // var_dump("Objeto:", $this->getNumero_Tabela_Reserva(), $this->getNome_Tabela_Reserva());

                if (trim($valores["numero_tabela_reserva"]) == trim($this->getNumero_Tabela_Reserva()) &&
                    trim($valores["nome_tabela_reserva"]) == trim($this->getNome_Tabela_Reserva())) 
                {
                    $registro_verificado = true;
                    break;
                }

                // if($valores["numero_tabela_reserva"] === $this->getNumero_Tabela_Reserva() && $valores["nome_tabela_reserva"] === $this->getNome_Tabela_Reserva())
                // {
                //     $registro_verificado = true;
                // }
                array_push($valores_banco,$valores["numero_tabela_reserva"],$valores["nome_tabela_reserva"]);
            }
        
            return $registro_verificado;
        
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }
        catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }finally{
            Conexao::$conexao = null;
        }
    }

    // public function buscar_TabelasReserva()
    // {
    //     $registros_Tabelas = array();
    //     try{
    //         if($this->getFiltro_Tabela_Reserva() == "numero")
    //         {
    //             $valor_BuscaTabelas = $this->getValor_Filtro_Tabela_Reserva();
    //             $sql_BuscaTabelas = "select * from tabelas_reserva where numero_tabela_reserva like :recebe_numero_tabela_reserva";
    //             $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
    //             $comando_BuscaTabelas->bindValue(":recebe_numero_tabela_reserva","%$valor_BuscaTabelas%");
    //             $comando_BuscaTabelas->execute();
    //             $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
    //             return $registros_Tabelas;
    //         }elseif($this->getFiltro_Tabela_Reserva() == "nome")
    //         {
    //             $valor_BuscaTabelas = $this->getValor_Filtro_Tabela_Reserva();
    //             $sql_BuscaTabelas = "select * from tabelas_reserva where nome_tabela_reserva like :recebe_nome_tabela_reserva";
    //             $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
    //             $comando_BuscaTabelas->bindValue(":recebe_nome_tabela_reserva","%$valor_BuscaTabelas%");
    //             $comando_BuscaTabelas->execute();
    //             $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
    //             return $registros_Tabelas;
    //         }elseif($this->getFiltro_Tabela_Reserva() == "todos" && $this->getValor_Filtro_Tabela_Reserva() == "todos")
    //         {
    //             $valor_BuscaTabelas = "select * from tabelas_reserva";
    //             $comando_BuscaTabelas = Conexao::Obtem()->prepare($valor_BuscaTabelas);
    //             $comando_BuscaTabelas->execute();
    //             $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
    //             return $registros_Tabelas;
    //         }
    //     }catch(PDOException $exception)
    //     {
    //         return $exception->getMessage();
    //     }catch(Exception $excecao)
    //     {
    //         return $excecao->getMessage();
    //     }
    // }
}
?>