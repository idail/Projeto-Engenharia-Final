<?php
require("Conexao.php");
require("ComposicaoReservaInterface.php");
class ComposicaoReserva implements ComposicaoReservaInterface{
    private $codigo_composicao_reserva;
    private $descricao_composicao_reserva;
    private $unidade_composicao_reserva;
    private $quantidade_composicao_reserva;
    private $preco_unitario_composicao_reserva;
    private $total_composicao_reserva;
    private $data_composicao_reserva;
    private $codigo_composicao_insumos_reserva;
    private $codigo_composicao_servicos_reserva;
    private $codigo_servicos_reserva;
    private $registros_composicao_reserva;

    public function setCodigo_Composicao_Reserva($codigo_composicao_reserva)
    {
        $this->codigo_composicao_reserva = $codigo_composicao_reserva;
    }

    public function getCodigo_Composicao_Reserva()
    {
        return $this->codigo_composicao_reserva;
    }

    public function setDescricao_Composicao_Reserva($descricao_composicao_reserva)
    {
        $this->descricao_composicao_reserva = $descricao_composicao_reserva;
    }

    public function getDescricao_Composicao_Reserva()
    {
        return $this->descricao_composicao_reserva;
    }

    public function setUnidade_Composicao_Reserva($unidade_composicao_reserva)
    {
        $this->unidade_composicao_reserva = $unidade_composicao_reserva;
    }

    public function getUnidade_Composicao_Reserva()
    {
        return $this->unidade_composicao_reserva;
    }

    public function setQuantidade_Composicao_Reserva($quantidade_composicao_reserva)
    {
        $this->quantidade_composicao_reserva = $quantidade_composicao_reserva;
    }

    public function getQuantidade_Composicao_Reserva()
    {
        return $this->quantidade_composicao_reserva;
    }

    public function setPreco_Unitario_Composicao_Reserva($preco_unitario_composicao_reserva)
    {
        $this->preco_unitario_composicao_reserva = $preco_unitario_composicao_reserva;
    }

    public function getPreco_Unitario_Composicao_Reserva()
    {
        return $this->preco_unitario_composicao_reserva;
    }

    public function setTotal_Composicao_Reserva($total_composicao_reserva)
    {
        $this->total_composicao_reserva = $total_composicao_reserva;
    }

    public function getTotal_Unitario_Composicao_Reserva()
    {
        return $this->total_composicao_reserva;
    }

    public function setData_Composicao_Reserva($data_composicao_reserva)
    {
        $this->data_composicao_reserva = $data_composicao_reserva;
    }

    public function getData_Composicao_Reserva()
    {
        return $this->data_composicao_reserva;
    }

    public function setCodigo_Composicao_Insumos_Reserva($codigo_composicao_insumos_reserva)
    {
        $this->codigo_composicao_insumos_reserva = $codigo_composicao_insumos_reserva;
    }

    public function getCodigo_Composicao_Insumos_Reserva()
    {
        return $this->codigo_composicao_insumos_reserva;
    }

    public function setCodigo_Composicao_Servicos_Reserva($codigo_composicao_servicos_reserva)
    {
        $this->codigo_composicao_servicos_reserva = $codigo_composicao_servicos_reserva;
    }

    public function getCodigo_Composicao_Servicos_Reserva()
    {
        return $this->codigo_composicao_servicos_reserva;
    }

    public function setCodigo_Servicos_Reserva($codigo_servicos_reserva)
    {
        $this->codigo_servicos_reserva = $codigo_servicos_reserva;
    }

    public function getCodigo_Servicos_Reserva()
    {
        return $this->codigo_servicos_reserva;
    }

    public function setRegistros_Composicao_Reserva($registros_composicao_reserva)
    {
        $this->registros_composicao_reserva = $registros_composicao_reserva;
    }

    public function getRegistros_Composicao_Reserva()
    {
        return $this->registros_composicao_reserva;
    }

    public function cadastrarComposicaoPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Composicao_Reserva()); $i++)
            { 
                $composicao_reserva = $this->getRegistros_Composicao_Reserva()[$i];
                $instrucao_cadastrar_composicao_principais_reserva = "insert into composicao_reserva(descricao_composicao_reserva,unidade_composicao_reserva,quantidade_composicao_reserva,
                preco_unitario_composicao_reserva,total_composicao_reserva,data_composicao_reserva,codigo_composicao_insumos_reserva,codigo_composicao_servicos_reserva,codigo_servicos_reserva)
                values(:recebe_descricao_composicao_reserva,:recebe_unidade_composicao_reserva,:recebe_quantidade_composicao_reserva,:recebe_preco_unitario_composicao_reserva,:recebe_total_composicao_reserva,
                :recebe_data_composicao_reserva,:recebe_codigo_composicao_insumos_reserva,:recebe_codigo_composicao_servicos_reserva,:recebe_codigo_servicos_reserva)";
                $comando_cadastrar_composicao_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_composicao_principais_reserva);
                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_descricao_composicao_reserva",$composicao_reserva["descricao_composicao"]);
                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_unidade_composicao_reserva",$composicao_reserva["unidade_composicao"]);
                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_quantidade_composicao_reserva",$composicao_reserva["quantidade_composicao"]);
                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_preco_unitario_composicao_reserva",$composicao_reserva["preco_unitario_composicao"]);
                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_total_composicao_reserva",$composicao_reserva["total_composicao"]);
                

                if(!empty($composicao_reserva["data_composicao"]))
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_data_composicao_reserva",$composicao_reserva["data_composicao"]);
                else
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_data_composicao_reserva",null);

                if(!empty($composicao_reserva["codigo_composicao_insumos"]))
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_codigo_composicao_insumos_reserva",$composicao_reserva["codigo_composicao_insumos"]);
                else
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_codigo_composicao_insumos_reserva",null);

                if(!empty($composicao_reserva["codigo_composicao_servicos"]))
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_codigo_composicao_servicos_reserva",$composicao_reserva["codigo_composicao_servicos"]);
                else
                    $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_codigo_composicao_servicos_reserva",null);

                $comando_cadastrar_composicao_principais_reserva->bindValue(":recebe_codigo_servicos_reserva",$composicao_reserva["codigo_servicos"]);
                $comando_cadastrar_composicao_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_composicao_principais_reserva = Conexao::Obtem()->lastInsertId();
            }

            return (int)$recebe_ultimo_codigo_registrado_composicao_principais_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisComposicaoPrincipais():array
    {
        $registros_composicao_principais_reserva = array();
        try{
            $instrucao_busca_composicao_principais_reserva = "select * from  composicao_reserva";
            $comando_busca_composicao_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_composicao_principais_reserva);
            $comando_busca_composicao_principais_reserva->execute();
            $registros_composicao_principais_reserva = $comando_busca_composicao_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_composicao_principais_reserva;
        }catch (PDOException $exception) {
            array_push($registros_composicao_principais_reserva,$exception->getMessage());
            return $registros_composicao_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_composicao_principais_reserva,$excecao->getMessage());
            return $registros_composicao_principais_reserva;
        }
    }

    public function BuscaInsumosServicosComposicaoReserva()
    {
        $registros_composicoes_reserva = array();

        try{
            $instrucaoBuscaComposicoesReserva = "select * from composicao_reserva as c where c.codigo_servicos_reserva = :recebe_codigo_composicao_servicos_reserva";
            $comandoBuscaComposicoesReserva = Conexao::Obtem()->prepare($instrucaoBuscaComposicoesReserva);
            $comandoBuscaComposicoesReserva->bindValue(":recebe_codigo_composicao_servicos_reserva",$this->getCodigo_Servicos_Reserva());
            $comandoBuscaComposicoesReserva->execute();
            $registros_composicoes_reserva = $comandoBuscaComposicoesReserva->fetchAll(PDO::FETCH_ASSOC);

            return $registros_composicoes_reserva;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function cadastrarComposicaoVindaOrcamentoReserva()
    {
        try{
            $instrucaoInserirComposicao = "insert into composicao_reserva(descricao_composicao_reserva,unidade_composicao_reserva,
            quantidade_composicao_reserva,preco_unitario_composicao_reserva,total_composicao_reserva,
            data_composicao_reserva,codigo_composicao_insumos_reserva,codigo_composicao_servicos_reserva,codigo_servicos_reserva)
            values(:recebe_descricao_composicao,:recebe_unidade_composicao,:recebe_quantidade_composicao,
            :recebe_preco_unitario_composicao,:recebe_total_composicao,:recebe_data_composicao,
            :recebe_codigo_composicao_insumos,:recebe_codigo_composicao_servicos,:recebe_codigo_servicos)";
            $comandoInserirComposicao = Conexao::Obtem()->prepare($instrucaoInserirComposicao);
            $comandoInserirComposicao->bindValue(":recebe_descricao_composicao",$this->getDescricao_Composicao_Reserva());
            $comandoInserirComposicao->bindValue(":recebe_unidade_composicao",$this->getUnidade_Composicao_Reserva());
            $comandoInserirComposicao->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao_Reserva());
            $comandoInserirComposicao->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao_Reserva());
            $comandoInserirComposicao->bindValue(":recebe_total_composicao",$this->getTotal_Unitario_Composicao_Reserva());

            if(!empty($this->getData_Composicao_Reserva()))
            {
               $comandoInserirComposicao->bindValue(":recebe_data_composicao",$this->getData_Composicao_Reserva());
            }else{
               $comandoInserirComposicao->bindValue(":recebe_data_composicao",null);
            }

            if(!empty($this->getCodigo_Composicao_Insumos_Reserva()))
            {
               $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",$this->getCodigo_Composicao_Insumos_Reserva());
            }else{
               $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",null);
            }

            if(!empty($this->getCodigo_Composicao_Servicos_Reserva()))
            {
                $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",$this->getCodigo_Composicao_Servicos_Reserva());
            }else{
                $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",null);
            }

            $comandoInserirComposicao->bindValue(":recebe_codigo_servicos",$this->getCodigo_Servicos_Reserva());

            $resultadoInserirComposicao = $comandoInserirComposicao->execute();

            $recebeUltimoCodigoComposicaoInserida = Conexao::Obtem()->lastInsertId();

            return $recebeUltimoCodigoComposicaoInserida;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscaComposicaoInsumoServicoAlteracaoReserva()
    {
        $registro_composicao = array();

        try{
            if($this->getCodigo_Composicao_Insumos_Reserva() != "")
            {
                $instrucaoBuscaComposicaoInsumo = "select * from composicao_reserva as c inner join insumos_reserva as i on c.codigo_composicao_insumos_reserva 
            = i.codigo_insumo_reserva_formulario where c.codigo_composicao_reserva = :recebe_codigo_composicao";
                $comandoBuscaComposicaoInsumo = Conexao::Obtem()->prepare($instrucaoBuscaComposicaoInsumo);
                $comandoBuscaComposicaoInsumo->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao_Reserva());
                $comandoBuscaComposicaoInsumo->execute();
                $registro_localizado = $comandoBuscaComposicaoInsumo->fetch(PDO::FETCH_ASSOC);

                if($registro_localizado === false)
                    $registro_composicao = array();
                else
                    array_push($registro_composicao,$registro_localizado);
            }else{
                $instrucaoBuscaComposicaoServico = "select * from composicao_reserva as c inner join servicos_reserva as s on c.codigo_composicao_servicos_reserva 
            = s.codigo_servicos_reserva_formulario where c.codigo_composicao_reserva = :recebe_codigo_composicao";
                $comandoBuscaComposicaoServico = Conexao::Obtem()->prepare($instrucaoBuscaComposicaoServico);
                $comandoBuscaComposicaoServico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao_Reserva());
                $comandoBuscaComposicaoServico->execute();
                $registro_localizado = $comandoBuscaComposicaoServico->fetch(PDO::FETCH_ASSOC);

                if($registro_localizado === false)
                    $registro_composicao = array();
                else
                    array_push($registro_composicao,$registro_localizado);
            }

            return $registro_composicao;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function AlterarComposicaInsumosServicoEspecificoReserva()
    {
        try{
            if($this->getCodigo_Composicao_Insumos_Reserva() != "")
            {
                $instrucaoAlteraComposicaoInsumo = "update composicao_reserva set quantidade_composicao_reserva = :recebe_quantidade_composicao,preco_unitario_composicao_reserva = :recebe_preco_unitario_composicao,
             total_composicao_reserva = :recebe_total_composicao, data_composicao_reserva = :recebe_data_composicao where codigo_composicao_reserva = :recebe_codigo_composicao";
             $comandoAlteraComposicaoInsumo = Conexao::Obtem()->prepare($instrucaoAlteraComposicaoInsumo);
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao_Reserva());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao_Reserva());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_total_composicao",$this->getTotal_Unitario_Composicao_Reserva());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_data_composicao",$this->getData_Composicao_Reserva());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao_Reserva());

             $resultadoAlteraComposicaoInsumo = $comandoAlteraComposicaoInsumo->execute();

             if($resultadoAlteraComposicaoInsumo)
                return "registro alterado";
            else
                return "registro nao alterado";
            }else{
                $instrucaoAlteraComposicaoServico = "update composicao_reserva set quantidade_composicao_reserva = :recebe_quantidade_composicao,preco_unitario_composicao_reserva = :recebe_preco_unitario_composicao,
                total_composicao_reserva = :recebe_total_composicao where codigo_composicao_reserva = :recebe_codigo_composicao";
                $comandoAlteraComposicaoServico = Conexao::Obtem()->prepare($instrucaoAlteraComposicaoServico);
                $comandoAlteraComposicaoServico->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao_Reserva());
                $comandoAlteraComposicaoServico->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao_Reserva());
                $comandoAlteraComposicaoServico->bindValue(":recebe_total_composicao",$this->getTotal_Unitario_Composicao_Reserva());
                $comandoAlteraComposicaoServico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao_Reserva());
   
                $resultadoAlteraComposicaoServico = $comandoAlteraComposicaoServico->execute();
   
                if($resultadoAlteraComposicaoServico)
                    return "registro alterado";
                else
                    return "registro nao alterado";
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscarServicoVisualizarRegistrosDeOutraComposicaoReserva()
    {
        $registro_servico = array();

        try{
            $instrucaoBuscaServicoEspecificoComposicaoDetalhes = "select codigo_servicos_reserva from servicos_reserva where 
            codigo_servicos_reserva_formulario = :recebe_codigo_servicos_formulario";
            $comandoBuscaServicoEspecificoComposicaoDetalhes = Conexao::Obtem()->prepare($instrucaoBuscaServicoEspecificoComposicaoDetalhes);
            $comandoBuscaServicoEspecificoComposicaoDetalhes->bindValue(":recebe_codigo_servicos_formulario",$this->getCodigo_Composicao_Servicos_Reserva());
            $comandoBuscaServicoEspecificoComposicaoDetalhes->execute();
            $registro_servico = $comandoBuscaServicoEspecificoComposicaoDetalhes->fetch(PDO::FETCH_ASSOC);

            return $registro_servico["codigo_servicos_reserva"];
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function CadastrarComposicaoReserva()
    {
        $codigos_banco_composicao = array();
        try{
            
                $instrucaoInserirComposicao = "insert into composicao_reserva(descricao_composicao_reserva,unidade_composicao_reserva,
                quantidade_composicao_reserva,preco_unitario_composicao_reserva,total_composicao_reserva,
                data_composicao_reserva,codigo_composicao_insumos_reserva,codigo_composicao_servicos_reserva,codigo_servicos_reserva)
                values(:recebe_descricao_composicao,:recebe_unidade_composicao,:recebe_quantidade_composicao,
                :recebe_preco_unitario_composicao,:recebe_total_composicao,:recebe_data_composicao,
                :recebe_codigo_composicao_insumos,:recebe_codigo_composicao_servicos,:recebe_codigo_servicos)";
                $comandoInserirComposicao = Conexao::Obtem()->prepare($instrucaoInserirComposicao);
                $comandoInserirComposicao->bindValue(":recebe_descricao_composicao",$this->getDescricao_Composicao_Reserva());
                $comandoInserirComposicao->bindValue(":recebe_unidade_composicao",$this->getUnidade_Composicao_Reserva());
                $comandoInserirComposicao->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao_Reserva());
                $comandoInserirComposicao->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao_Reserva());
                $comandoInserirComposicao->bindValue(":recebe_total_composicao",$this->getTotal_Unitario_Composicao_Reserva());

                if(!empty($this->getData_Composicao_Reserva()))
                {
                    $comandoInserirComposicao->bindValue(":recebe_data_composicao",$this->getData_Composicao_Reserva());
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_data_composicao",null);
                }

                if(!empty($this->getCodigo_Composicao_Insumos_Reserva()))
                {
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",$this->getCodigo_Composicao_Insumos_Reserva());
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",null);
                }

                if(!empty($this->getCodigo_Composicao_Servicos_Reserva()))
                {
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",$this->getCodigo_Composicao_Servicos_Reserva());
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",null);
                }

                $comandoInserirComposicao->bindValue(":recebe_codigo_servicos",$this->getCodigo_Servicos_Reserva());

                $resultadoInserirComposicao = $comandoInserirComposicao->execute();

                $recebeUltimoCodigoComposicaoInserida = Conexao::Obtem()->lastInsertId();

                // array_push($codigos_banco_composicao,$recebeUltimoCodigoComposicaoInserida);
            

            return $recebeUltimoCodigoComposicaoInserida;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function ExcluirComposicaoEspecificoReserva()
    {
        try{
            $instrucaoExcluirComposicaoEspecifico = "delete from composicao_reserva where codigo_composicao_reserva = :recebe_codigo_composicao";
            $comandoExcluirComposicaoEspecifico = Conexao::Obtem()->prepare($instrucaoExcluirComposicaoEspecifico);
            $comandoExcluirComposicaoEspecifico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao_Reserva());
            $resultadoExcluirComposicaoEspecifico = $comandoExcluirComposicaoEspecifico->execute();

            if($resultadoExcluirComposicaoEspecifico)
                return "registro excluido";
            else
                return "registro nao excluido";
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