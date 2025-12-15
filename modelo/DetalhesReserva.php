<?php
require("Conexao.php");
require("DetalhesReservaInterface.php");
class DetalhesReserva implements DetalhesReservaInterface{
    private $codigo_detalhes_reserva;
    private $codigo_auxiliar_reserva;
    private $descricao_detalhe_reserva;
    private $memorial_descritivo_reserva;
    private $preco_unitario_reserva;
    private $data_preco_reserva;
    private $codigo_insumos_detalhes_reserva;
    private $filtro_insumos_detalhes_reserva;
    private $valor_filtro_insumos_detalhes_reserva;
    private $registros_detalhes_reserva;

    public function setCodigo_Detalhes_Reserva($codigo_detalhes_reserva)
    {
        $this->codigo_detalhes_reserva = $codigo_detalhes_reserva;
    }

    public function getCodigo_Detalhes_Reserva()
    {
        return $this->codigo_detalhes_reserva;
    }

    public function setCodigo_Auxiliar_Reserva($codigo_auxiliar_reserva)
    {
        $this->codigo_auxiliar_reserva = $codigo_auxiliar_reserva;
    }

    public function getCodigo_Auxiliar_Reserva()
    {
        return $this->codigo_auxiliar_reserva;
    }

    public function setDescricao_Detalhe_Reserva($descricao_detalhe_reserva)
    {
        $this->descricao_detalhe_reserva = $descricao_detalhe_reserva;
    }

    public function getDescricao_Detalhe_Reserva()
    {
        return $this->descricao_detalhe_reserva;
    }

    public function setMemorial_Descritivo_Reserva($memorial_descritivo_reserva)
    {
        $this->memorial_descritivo_reserva = $memorial_descritivo_reserva;
    }

    public function getMemorial_Descritivo_Reserva()
    {
        return $this->memorial_descritivo_reserva;
    }

    public function setPreco_Unitario_Reserva($preco_unitario_reserva)
    {
        $this->preco_unitario_reserva = $preco_unitario_reserva;
    }

    public function getPreco_Unitario_Reserva()
    {
        return $this->preco_unitario_reserva;
    }

    public function setData_Preco_Reserva($data_preco_reserva)
    {
        $this->data_preco_reserva = $data_preco_reserva;
    }

    public function getData_Preco_Reserva()
    {
        return $this->data_preco_reserva;
    }

    public function setCodigo_Insumos_Detalhes_Reserva($codigo_insumos_detalhes_reserva)
    {
        $this->codigo_insumos_detalhes_reserva = $codigo_insumos_detalhes_reserva;
    }

    public function getCodigo_Insumos_Detalhes_Reserva()
    {
        return $this->codigo_insumos_detalhes_reserva;
    }

    public function setFiltro_Insumos_Detalhes_Reserva($filtro_insumos_detalhes_reserva)
    {
        $this->filtro_insumos_detalhes_reserva = $filtro_insumos_detalhes_reserva;
    }

    public function getFiltro_Insumos_Detalhes_Reserva()
    {
        return $this->filtro_insumos_detalhes_reserva;
    }

    public function setValor_Filtro_Insumos_Detalhes_Reserva($valor_filtro_insumos_detalhes_reserva)
    {
        $this->valor_filtro_insumos_detalhes_reserva = $valor_filtro_insumos_detalhes_reserva;
    }

    public function getValor_Filtro_Inumos_Detalhes_Reserva()
    {
        return $this->valor_filtro_insumos_detalhes_reserva;
    }

    public function setRegistros_Detalhes_Reserva($registros_detalhes_reserva)
    {
        $this->registros_detalhes_reserva = $registros_detalhes_reserva;
    }

    public function getRegistros_Detalhes_Reserva()
    {
        return $this->registros_detalhes_reserva;
    }

    public function cadastrarDetalhesPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Detalhes_Reserva()); $i++)
            { 
                $registro_detalhe_reserva = $this->getRegistros_Detalhes_Reserva()[$i];
                $instrucao_cadastra_detalhe_reserva = "insert into detalhes_reserva(codigo_auxiliar_reserva,descricao_detalhe_reserva,
                memorial_descritivo_reserva,preco_unitario_reserva,data_preco_reserva,codigo_insumos_detalhes_reserva)values(:recebe_codigo_auxiliar_reserva,:recebe_descricao_detalhe_reserva,
                :recebe_memorial_descritivo_reserva,:recebe_preco_unitario_reserva,:recebe_data_preco_reserva,:recebe_codigo_insumos_detalhes_reserva)";
                $comando_cadastro_detalhes_reserva = Conexao::Obtem()->prepare($instrucao_cadastra_detalhe_reserva);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_codigo_auxiliar_reserva",$registro_detalhe_reserva['codigo_auxiliar']);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_descricao_detalhe_reserva",$registro_detalhe_reserva["descricao_detalhe"]);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_memorial_descritivo_reserva",$registro_detalhe_reserva["memorial_descritivo"]);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_preco_unitario_reserva",$registro_detalhe_reserva["preco_unitario"]);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_data_preco_reserva",$registro_detalhe_reserva["data_preco"]);
                $comando_cadastro_detalhes_reserva->bindValue(":recebe_codigo_insumos_detalhes_reserva",$registro_detalhe_reserva["codigo_insumos_detalhes_precos"]);
                $comando_cadastro_detalhes_reserva->execute();

                $recebe_ultimo_codigo_registrado_detalhe_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_detalhe_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscaRegistrosIguaisDetalhesPrincipal()
    {
        $registros_detalhes_reserva = array();

        try{
            $instrucao_busca_detalhes_reserva = "select * from detalhes_reserva";
            $comando_busca_detalhes_reserva = Conexao::Obtem()->prepare($instrucao_busca_detalhes_reserva);
            $comando_busca_detalhes_reserva->execute();
            $registros_detalhes_reserva = $comando_busca_detalhes_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_detalhes_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarCodigoAuxiliarInsumosDetalhesPrecos()
    {
        $ultimo_CodAux = "";
        try {
            $sql_BuscaCodAux = "select codigo_auxiliar_reserva from detalhes_reserva where 
            codigo_insumos_detalhes_reserva = :recebe_codigo_insumos_detalhes_precos order by codigo_detalhes_reserva desc limit 1";
            $comando_BuscaAux = Conexao::Obtem()->prepare($sql_BuscaCodAux);
            $comando_BuscaAux->bindValue(":recebe_codigo_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Reserva());
            $comando_BuscaAux->execute();
            $registro_CodAux = $comando_BuscaAux->fetch(PDO::FETCH_ASSOC);

            return $registro_CodAux["codigo_auxiliar_reserva"];

            // if ($registro_CodAux != null)
            //     $ultimo_CodAux = 
            // else
            //     $ultimo_CodAux  = 0;

            return $ultimo_CodAux;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function cadastrarDetalhesPrecos()
    {
        if (
            !empty($this->getCodigo_Auxiliar_Reserva()) && !empty($this->getDescricao_Detalhe_Reserva()) && !empty($this->getMemorial_Descritivo_Reserva())
            && !empty($this->getPreco_Unitario_Reserva()) && !empty($this->getData_Preco_Reserva()) && !empty($this->getCodigo_Insumos_Detalhes_Reserva())
        ) {
            try {
                $quantidade_Registros = count($this->getCodigo_Auxiliar_Reserva());
                for ($indice = 0; $indice < $quantidade_Registros; $indice++) {
                    $sql_InsercaoDetalhes = "insert into detalhes_reserva(codigo_auxiliar_reserva,descricao_detalhe_reserva,memorial_descritivo_reserva,preco_unitario_reserva,data_preco_reserva,
                    codigo_insumos_detalhes_reserva)values(:codigo_auxiliar,:descricao_detalhe
                    ,:memorial_descritivo,:preco_unitario,:data_preco,:codigo_insumos_detalhes_precos)";
                    $comando_InsercaoDetalhes = Conexao::Obtem()->prepare($sql_InsercaoDetalhes);
                    $comando_InsercaoDetalhes->bindValue(":codigo_auxiliar", $this->getCodigo_Auxiliar_Reserva()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":descricao_detalhe", $this->getDescricao_Detalhe_Reserva()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":memorial_descritivo", $this->getMemorial_Descritivo_Reserva()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":preco_unitario", $this->getPreco_Unitario_Reserva()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":data_preco", $this->getData_Preco_Reserva()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":codigo_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Reserva()[$indice]);
                    // $comando_InsercaoDetalhes->bindValue(":codigo_tabela_detalhes",$this->getCodigo_Tabela_Detalhes()[$indice]);
                    $resultado_InsercaoDetalhes = $comando_InsercaoDetalhes->execute();
                    $ultimo_RegistroDetalhes = Conexao::Obtem()->lastInsertId();
                }

                if (!empty($ultimo_RegistroDetalhes))
                    return $ultimo_RegistroDetalhes;
                else
                    0;
            } catch (PDOException $exception) {
                return $exception->getMessage();
            } catch (Exception $excecao) {
                return $excecao->getMessage();
            }
        }
    }

    public function buscarDetalhesInsumosReserva()
    {
        $registros_Detalhes = array();
        try {
            if ($this->getFiltro_Insumos_Detalhes_Reserva() == "descricao") {
                $valor_BuscaD = $this->getValor_Filtro_Inumos_Detalhes_Reserva();
                $sql_BuscaD = "select * from detalhes_reserva where descricao_detalhe_reserva like :valor_descricao_detalhe and codigo_insumos_detalhes_reserva = :codigo_recebido_insumos_detalhes_precos";
                $comando_BuscaD = Conexao::Obtem()->prepare($sql_BuscaD);
                $comando_BuscaD->bindValue(":valor_descricao_detalhe", $valor_BuscaD);
                $comando_BuscaD->bindValue(":codigo_recebido_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Reserva());
                $comando_BuscaD->execute();
                $registros_Detalhes = $comando_BuscaD->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Detalhes;
            } elseif ($this->getFiltro_Insumos_Detalhes_Reserva() == "todos" && $this->getValor_Filtro_Inumos_Detalhes_Reserva() == "todos") {
                $sql_BuscaD = "select * from detalhes_reserva where codigo_insumos_detalhes_reserva = :codigo_recebe_insumos_detalhes_precos";
                $comando_BuscaD = Conexao::Obtem()->prepare($sql_BuscaD);
                $comando_BuscaD->bindValue(":codigo_recebe_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Reserva());
                $comando_BuscaD->execute();
                $registros_Detalhes = $comando_BuscaD->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Detalhes;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscaDetalhesPrecosReserva()
    {
        $registros_detalhes_precos = array();
        try{
            if($this->getCodigo_Insumos_Detalhes_Reserva() != "")
            {
                $sql_BuscaDetalhesPrecos = "select * from detalhes_reserva where codigo_insumos_detalhes_reserva = :recebe_codigo_insumos_precos";
                $comando_BuscaDP = Conexao::Obtem()->prepare($sql_BuscaDetalhesPrecos);
                $comando_BuscaDP->bindValue(":recebe_codigo_insumos_precos",$this->getCodigo_Insumos_Detalhes_Reserva());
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

    public function buscarDetalhesEspecificoAlteracaoReserva()
    {
        $registros_Detalhes = array();
        try {
            $valor_BuscaD = $this->getCodigo_Insumos_Detalhes_Reserva();
            $sql_BuscaD = "select * from detalhes_reserva as d where d.codigo_insumos_detalhes_reserva = :recebe_codigo_insumos";
            $comando_BuscaD = Conexao::Obtem()->prepare($sql_BuscaD);
            $comando_BuscaD->bindValue(":recebe_codigo_insumos", $valor_BuscaD);
            $comando_BuscaD->execute();
            $registros_Detalhes = $comando_BuscaD->fetchAll(PDO::FETCH_ASSOC);
            return $registros_Detalhes;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function alterarDetalheEspecificoReserva()
    {
        try {
            $sql_AlterarDetalhePrecoEspecifico = "update detalhes_reserva set descricao_detalhe_reserva = :recebe_descricao_detalhe_preco_alterar
            ,memorial_descritivo_reserva = :recebe_memorial_descritivo_detalhe_preco_alterar,preco_unitario_reserva = :recebe_preco_unitario_detalhe_preco_alterar
            ,data_preco_reserva = :recebe_data_preco_detalhe_preco_alterar where codigo_detalhes_reserva = :recebe_codigo_detalhe_preco_alterar";

            // if(!empty($this->getDescricao_Detalhe()))
            //     $sql_AlterarDetalhePrecoEspecifico .= "descricao_detalhe = :recebe_descricao_detalhe_preco_alterar,";
            // else if(!empty($this->getMemorial_Descritivo()))
            //     $sql_AlterarDetalhePrecoEspecifico .= "memorial_descritivo = :recebe_memorial_descritivo_detalhe_preco_alterar,";
            // else if(!empty($this->getPreco_Unitario()))
            //     $sql_AlterarDetalhePrecoEspecifico .= "preco_unitario = :recebe_preco_unitario_detalhe_preco_alterar,";
            // else if(!empty($this->getData_Preco()))
            //     $sql_AlterarDetalhePrecoEspecifico .= "data_preco = :recebe_data_preco_detalhe_preco_alterar ";

            // $sql_AlterarDetalhePrecoEspecifico .= "where codigo_detalhes = :recebe_codigo_detalhe_preco_alterar";

            $comandoAlterarDetalhePrecoEspecifico = Conexao::Obtem()->prepare($sql_AlterarDetalhePrecoEspecifico);
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_descricao_detalhe_preco_alterar", $this->getDescricao_Detalhe_Reserva());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_memorial_descritivo_detalhe_preco_alterar", $this->getMemorial_Descritivo_Reserva());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_preco_unitario_detalhe_preco_alterar", $this->getPreco_Unitario_Reserva());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_data_preco_detalhe_preco_alterar", $this->getData_Preco_Reserva());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_codigo_detalhe_preco_alterar", $this->getCodigo_Detalhes_Reserva());

            // if(!empty($this->getDescricao_Detalhe()))
            //     $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_descricao_detalhe_preco_alterar",$this->getDescricao_Detalhe());
            // else if(!empty($this->getMemorial_Descritivo()))
            //     $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_memorial_descritivo_detalhe_preco_alterar",$this->getMemorial_Descritivo());
            // else if(!empty($this->getPreco_Unitario()))
            //     $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_preco_unitario_detalhe_preco_alterar",$this->getPreco_Unitario());
            // else if(!empty($this->getData_Preco()))
            // $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_data_preco_detalhe_preco_alterar",$this->getData_Preco());


            // $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_codigo_detalhe_preco_alterar",$this->getCodigo_Detalhes());

            $resultadoAlterarDetalhePrecoEspecifico = $comandoAlterarDetalhePrecoEspecifico->execute();

            if ($resultadoAlterarDetalhePrecoEspecifico)
                return true;
            else
                return false;

            return $sql_AlterarDetalhePrecoEspecifico;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function excluirDetalheEspecificoReserva(): bool
    {
        try {
            $sql_ExcluirDetalheEspecifico = "delete from detalhes_reserva where codigo_detalhes_reserva = :recebe_codigo_detalhes";
            $comando_ExcluirDetalheEspecifico = Conexao::Obtem()->prepare($sql_ExcluirDetalheEspecifico);
            $comando_ExcluirDetalheEspecifico->bindValue(":recebe_codigo_detalhes", $this->getCodigo_Detalhes_Reserva());
            $resultadoExcluirDetalheEspecifico = $comando_ExcluirDetalheEspecifico->execute();

            return $resultadoExcluirDetalheEspecifico;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function cadastrarDetalhesPrecosNovoAlteracaoReserva()
    {
        if (!empty($this->getCodigo_Auxiliar_Reserva()) && !empty($this->getDescricao_Detalhe_Reserva()) && !empty($this->getMemorial_Descritivo_Reserva())
         && !empty($this->getPreco_Unitario_Reserva()) && !empty($this->getData_Preco_Reserva()) && !empty($this->getCodigo_Insumos_Detalhes_Reserva())) {
            try {
                $quantidade_registros_alteracao = count($this->getCodigo_Auxiliar_Reserva());
                for ($indice = 0; $indice < $quantidade_registros_alteracao; $indice++) {
                    $sql_InsercaoDetalhesPrecosNovoAlteracao = "insert into detalhes_reserva(codigo_auxiliar_reserva,descricao_detalhe_reserva,memorial_descritivo_reserva,
                    preco_unitario_reserva,data_preco_reserva,codigo_insumos_detalhes_reserva)
                    values(:recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao,:recebeDescricaoDetalhesPrecosNovoAlteracao,:recebeMemorialDescritivoDetalhesPrecosNovoAlteracao
                    ,:recebePrecoUnitarioDetalhesPrecosNovoAlteracao,:recebeDataPrecoDetalhesPrecosNovoAlteracao,:recebeCodigoInsumosDetalhesPrecosNovoAlteracao)";
                    $comando_InsercaoDetalhesPrecosNovoAlteracao = Conexao::Obtem()->prepare($sql_InsercaoDetalhesPrecosNovoAlteracao);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao", $this->getCodigo_Auxiliar_Reserva()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeDescricaoDetalhesPrecosNovoAlteracao", $this->getDescricao_Detalhe_Reserva()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeMemorialDescritivoDetalhesPrecosNovoAlteracao", $this->getMemorial_Descritivo_Reserva()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebePrecoUnitarioDetalhesPrecosNovoAlteracao", $this->getPreco_Unitario_Reserva()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeDataPrecoDetalhesPrecosNovoAlteracao", $this->getData_Preco_Reserva()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeCodigoInsumosDetalhesPrecosNovoAlteracao", $this->getCodigo_Insumos_Detalhes_Reserva()[$indice]);
                    $resultado_InsercaoDetalhesPrecosNovoAlteracao = $comando_InsercaoDetalhesPrecosNovoAlteracao->execute();
                    $ultimoCodigoRegistradoDetalhesPrecosNovoAlteracao = Conexao::Obtem()->lastInsertId();
                }

                return $resultado_InsercaoDetalhesPrecosNovoAlteracao;

                // if (!empty($ultimoCodigoRegistradoDetalhesPrecosNovoAlteracao))
                //     return $ultimoCodigoRegistradoDetalhesPrecosNovoAlteracao;
                // else
                //     return 0;
                return $this->getCodigo_Auxiliar();
            } catch (PDOException $exception) {
                return $exception->getMessage();
            } catch (Exception $excecao) {
                return $excecao->getMessage();
            }
        }
        return 1;
    }
}
?>