<?php
//importa o arquivo de conexao e a interface que contem a assinatura dos metodos a serem implementados
require("Conexao.php");
require("PrecosInterface.php");
//a classe precos implementa a interface precos
class Precos implements PrecosInterface{
    //declaração dos atributos de precos
    private $codigo_precos;
    private $codigo_auxiliar_precos;
    private $descricao_detalhe;
    private $memorial_descritivo;
    private $preco_unitario;
    private $data_preco;
    private $codigo_tabela_precos;
    private $codigo_insumos_precos;
    private $valor_filtro_precos;
    private $filtro_precos;
    //declaração dos setters e getters de detalhes
    public function setCodigo_Precos($codigo_precos)
    {
        $this->codigo_precos = $codigo_precos;
    }

    public function getCodigo_Precos()
    {
        return $this->codigo_precos;
    }

    public function setCodigo_Auxiliar_Precos($codigo_auxiliar_precos)
    {
        $this->codigo_auxiliar_precos = $codigo_auxiliar_precos;
    }

    public function getCodigo_Auxiliar_Precos()
    {
        return $this->codigo_auxiliar_precos;
    }

    public function setDescricao_Detalhe($descricao_detalhe)
    {
        $this->descricao_detalhe = $descricao_detalhe;
    }

    public function getDescricao_Detalhe()
    {
        return $this->descricao_detalhe;
    }

    public function setMemorial_Descritivo($memorial_descritivo)
    {
        $this->memorial_descritivo = $memorial_descritivo;
    }

    public function getMemorial_Descritivo()
    {
        return $this->memorial_descritivo;
    }

    public function setPreco_Unitario($preco_unitario)
    {
        $this->preco_unitario = $preco_unitario;
    }

    public function getPreco_Unitario()
    {
        return $this->preco_unitario;
    }

    public function setData_Preco($data_preco)
    {
        $this->data_preco = $data_preco;
    }

    public function getData_Preco()
    {
        return $this->data_preco;
    }

    public function setCodigo_Tabela_Precos($codigo_tabela_precos)
    {
        $this->codigo_tabela_precos = $codigo_tabela_precos;
    }

    public function getCodigo_Tabela_Precos()
    {
        return $this->codigo_tabela_precos;
    }

    public function setCodigo_Insumos_Precos($codigo_insumos_precos)
    {
        $this->codigo_insumos_precos = $codigo_insumos_precos;
    }

    public function getCodigo_Insumos_Precos()
    {
        return $this->codigo_insumos_precos;
    }

    public function setValor_Filtro_Precos($valor_filtro_precos)
    {
        $this->valor_filtro_precos = $valor_filtro_precos;
    }

    public function getValor_Filtro_Precos()
    {
        return $this->valor_filtro_precos;
    }

    public function setFiltro_Precos($filtro_precos)
    {
        $this->filtro_precos = $filtro_precos;
    }

    public function getFiltro_Precos()
    {
        return $this->filtro_precos;
    }

    //metodo buscaPrecos que ira buscar todos os preço para preenchimento da tabela de preços na tela de cadastro de insumos
    public function buscaPrecos()
    {
        $registros_Precos = array();
        try{
            if($this->getFiltro_Precos() == "descricao" && !$this->getValor_Filtro_Precos() == "" && !$this->getCodigo_Insumos_Precos() == "")
            {
                $sql_BuscaP = "select * from precos where descricao_detalhe = :valor_DescDeP codigo_insumos_precos = :codigo_RecI";
                $comandos_BuscaP = Conexao::Obtem()->prepare($sql_BuscaP);
                $comandos_BuscaP->bindValue(":valor_DescDeP",$this->getValor_Filtro_Precos());
                $comandos_BuscaP->bindValue(":codigo_RecI",$this->getCodigo_Insumos_Precos());
                $comandos_BuscaP->execute();
                $registros_Precos = $comandos_BuscaP->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Precos;
            }elseif($this->getFiltro_Precos() == "todos" && $this->getValor_Filtro_Precos() == "todos" && !$this->getCodigo_Insumos_Precos() == "")
            {
                $sql_BuscaP = "select * from precos where codigo_insumos_precos = :codigo_RecI";
                $comandos_BuscaP = Conexao::Obtem()->prepare($sql_BuscaP);
                $comandos_BuscaP->bindValue(":codigo_RecI",$this->getCodigo_Insumos_Precos());
                $comandos_BuscaP->execute();
                $registros_Precos = $comandos_BuscaP->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Precos;
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function buscaDetalhesPrecos()
    {
        $registros_detalhes_precos = array();
        try{
            if($this->getCodigo_Insumos_Precos() != "")
            {
                $sql_BuscaDetalhesPrecos = "select * from detalhes where codigo_insumos_detalhes_precos = :recebe_codigo_insumos_precos";
                $comando_BuscaDP = Conexao::Obtem()->prepare($sql_BuscaDetalhesPrecos);
                $comando_BuscaDP->bindValue(":recebe_codigo_insumos_precos",$this->getCodigo_Insumos_Precos());
                $comando_BuscaDP->execute();
                $registros_detalhes_precos = $comando_BuscaDP->fetchAll(PDO::FETCH_ASSOC);
                return $registros_detalhes_precos;
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function inserirPrecos()
    {
        $codigos_auxiliares = array();
        try{
            if(!empty($this->getCodigo_Auxiliar_Precos()) && !empty($this->getDescricao_Detalhe()) && !empty($this->getMemorial_Descritivo()) && !empty($this->getPreco_Unitario()) && !empty($this->getData_Preco()) && !empty($this->getCodigo_Tabela_Precos()))
            {
                $quantidade_Precos = count($this->getCodigo_Auxiliar_Precos());

                for($indice = 0;$indice < $quantidade_Precos;$indice++)
                {
                    $sql_InserirPreco = "insert into precos(codigo_auxiliar_precos,descricao_detalhe,memorial_descritivo,
                    preco_unitario,data_preco,codigo_insumos_precos)values('".$this->getCodigo_Auxiliar_Precos()[$indice]."','".$this->getDescricao_Detalhe()[$indice]."','".$this->getMemorial_Descritivo()[$indice]."',
                    '".$this->getPreco_Unitario()."','".$this->getData_Preco()[$indice]."','".$this->getCodigo_Insumos_Precos()[$indice]."')";
                     
                    $comando_InserirPreco = Conexao::Obtem()->prepare($sql_InserirPreco);
                    // $comando_InserirPreco->bindValue(":valor_codauxpreco",$this->getCodigo_Auxiliar_Precos()[$indice]);
                    // $comando_InserirPreco->bindValue(":valor_descricaod",$this->getDescricao_Detalhe()[$indice]);
                    // $comando_InserirPreco->bindValue(":valor_memoriald",$this->getMemorial_Descritivo()[$indice]);
                    // $comando_InserirPreco->bindValue(":valor_precounit",$this->getPreco_Unitario()[$indice]);
                    // $comando_InserirPreco->bindValue(":valor_datap",$this->getData_Preco()[$indice]);
                    // $comando_InserirPreco->bindValue(":valor_codip",$this->getCodigo_Insumos_Precos()[$indice]);
                    $resultado_InserirPreco = $comando_InserirPreco->execute();
                    $registro_UltimoCodigoPreco = Conexao::Obtem()->lastInsertId();
                }

                if(!empty($registro_UltimoCodigoPreco))
                   return $registro_UltimoCodigoPreco;
                else
                   0;

                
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