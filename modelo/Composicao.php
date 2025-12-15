<?php
require("Conexao.php");
require("ComposicaoInterface.php");
class Composicao implements ComposicaoInterface{
    private $codigo_composicao;
    private $descricao_composicao;
    private $unidade_composicao;
    private $quantidade_composicao;
    private $preco_unitario_composicao;
    private $total_composicao;
    private $data_composicao;
    private $codigo_composicao_insumos;
    private $codigo_composicao_servicos;
    private $codigo_servicos;

    public function setCodigo_Composicao($codigo_composicao)
    {
        $this->codigo_composicao = $codigo_composicao;
    }

    public function getCodigo_Composicao()
    {
        return $this->codigo_composicao;
    }

    public function setDescricao_Composicao($descricao_composicao)
    {
        $this->descricao_composicao = $descricao_composicao;
    }

    public function getDescricao_Composicao()
    {
        return $this->descricao_composicao;
    }

    public function setUnidade_Composicao($unidade_composicao)
    {
        $this->unidade_composicao = $unidade_composicao;
    }

    public function getUnidade_Composicao()
    {
        return $this->unidade_composicao;
    }

    public function setQuantidade_Composicao($quantidade_composicao)
    {
        $this->quantidade_composicao = $quantidade_composicao;
    }

    public function getQuantidade_Composicao()
    {
        return $this->quantidade_composicao;
    }

    public function setPreco_Unitario_Composicao($preco_unitario_composicao)
    {
        $this->preco_unitario_composicao = $preco_unitario_composicao;
    }

    public function getPreco_Unitario_Composicao()
    {
        return $this->preco_unitario_composicao;
    }

    public function setTotal_Composicao($total_composicao)
    {
        $this->total_composicao = $total_composicao;
    }

    public function getTotal_Composicao()
    {
        return $this->total_composicao;
    }

    public function setData_Composicao($data_composicao)
    {
        $this->data_composicao = $data_composicao;
    }

    public function getData_Composicao()
    {
        return $this->data_composicao;
    }

    public function setCodigo_Composicao_Insumos($codigo_composicao_insumos)
    {
        $this->codigo_composicao_insumos = $codigo_composicao_insumos;
    }

    public function getCodigo_Composicao_Insumos()
    {
        return $this->codigo_composicao_insumos;
    }

    public function setCodigo_Composicao_Servicos($codigo_composicao_servicos)
    {
        $this->codigo_composicao_servicos = $codigo_composicao_servicos;
    }

    public function getCodigo_Composicao_Servicos()
    {
        return $this->codigo_composicao_servicos;
    }

    public function setCodigo_Servicos($codigo_servicos)
    {
        $this->codigo_servicos = $codigo_servicos;
    }

    public function getCodigo_Servicos()
    {
        return $this->codigo_servicos;
    }

    //verificar de substituir esse metodo pelo que usa array, nao e necessario uso do array
    public function cadastrarComposicaoVindaOrcamento()
    {
        try{
            $instrucaoInserirComposicao = "insert into composicao(descricao_composicao,unidade_composicao,
            quantidade_composicao,preco_unitario_composicao,total_composicao,data_composicao,codigo_composicao_insumos,codigo_composicao_servicos,codigo_servicos)
            values(:recebe_descricao_composicao,:recebe_unidade_composicao,:recebe_quantidade_composicao,
            :recebe_preco_unitario_composicao,:recebe_total_composicao,:recebe_data_composicao,
            :recebe_codigo_composicao_insumos,:recebe_codigo_composicao_servicos,:recebe_codigo_servicos)";
            $comandoInserirComposicao = Conexao::Obtem()->prepare($instrucaoInserirComposicao);
            $comandoInserirComposicao->bindValue(":recebe_descricao_composicao",$this->getDescricao_Composicao());
            $comandoInserirComposicao->bindValue(":recebe_unidade_composicao",$this->getUnidade_Composicao());
            $comandoInserirComposicao->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao());
            $comandoInserirComposicao->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao());
            $comandoInserirComposicao->bindValue(":recebe_total_composicao",$this->getTotal_Composicao());

            if(!empty($this->getData_Composicao()))
            {
               $comandoInserirComposicao->bindValue(":recebe_data_composicao",$this->getData_Composicao());
            }else{
               $comandoInserirComposicao->bindValue(":recebe_data_composicao",null);
            }

            if(!empty($this->getCodigo_Composicao_Insumos()))
            {
               $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",$this->getCodigo_Composicao_Insumos());
            }else{
               $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",null);
            }

            if(!empty($this->getCodigo_Composicao_Servicos()))
            {
                $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",$this->getCodigo_Composicao_Servicos());
            }else{
                $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",null);
            }

            $comandoInserirComposicao->bindValue(":recebe_codigo_servicos",$this->getCodigo_Servicos());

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

    public function CadastrarComposicao()
    {
        $codigos_banco_composicao = array();
        try{
            for ($composicao=0; $composicao < count($this->getDescricao_Composicao()); $composicao++)
            { 
                $instrucaoInserirComposicao = "insert into composicao(descricao_composicao,unidade_composicao,
                quantidade_composicao,preco_unitario_composicao,total_composicao,data_composicao,codigo_composicao_insumos,codigo_composicao_servicos,codigo_servicos)
                values(:recebe_descricao_composicao,:recebe_unidade_composicao,:recebe_quantidade_composicao,
                :recebe_preco_unitario_composicao,:recebe_total_composicao,:recebe_data_composicao,
                :recebe_codigo_composicao_insumos,:recebe_codigo_composicao_servicos,:recebe_codigo_servicos)";
                $comandoInserirComposicao = Conexao::Obtem()->prepare($instrucaoInserirComposicao);
                $comandoInserirComposicao->bindValue(":recebe_descricao_composicao",$this->getDescricao_Composicao()[$composicao]);
                $comandoInserirComposicao->bindValue(":recebe_unidade_composicao",$this->getUnidade_Composicao()[$composicao]);
                $comandoInserirComposicao->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao()[$composicao]);
                $comandoInserirComposicao->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao()[$composicao]);
                $comandoInserirComposicao->bindValue(":recebe_total_composicao",$this->getTotal_Composicao()[$composicao]);

                if(!empty($this->getData_Composicao()[$composicao]))
                {
                    $comandoInserirComposicao->bindValue(":recebe_data_composicao",$this->getData_Composicao()[$composicao]);
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_data_composicao",null);
                }

                if(!empty($this->getCodigo_Composicao_Insumos()))
                {
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",$this->getCodigo_Composicao_Insumos()[$composicao]);
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_insumos",null);
                }

                if(!empty($this->getCodigo_Composicao_Servicos()))
                {
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",$this->getCodigo_Composicao_Servicos()[$composicao]);
                }else{
                    $comandoInserirComposicao->bindValue(":recebe_codigo_composicao_servicos",null);
                }

                $comandoInserirComposicao->bindValue(":recebe_codigo_servicos",$this->getCodigo_Servicos());

                $resultadoInserirComposicao = $comandoInserirComposicao->execute();

                $recebeUltimoCodigoComposicaoInserida = Conexao::Obtem()->lastInsertId();

                array_push($codigos_banco_composicao,$recebeUltimoCodigoComposicaoInserida);
            }

            return $codigos_banco_composicao;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscaInsumosServicosComposicao()
    {
        $registros_composicoes = array();

        try{
            $instrucaoBuscaComposicoes = "select * from composicao as c where c.codigo_servicos = :recebe_codigo_composicao_servicos";
            $comandoBuscaComposicoes = Conexao::Obtem()->prepare($instrucaoBuscaComposicoes);
            $comandoBuscaComposicoes->bindValue(":recebe_codigo_composicao_servicos",$this->getCodigo_Servicos());
            $comandoBuscaComposicoes->execute();
            $registros_composicoes = $comandoBuscaComposicoes->fetchAll(PDO::FETCH_ASSOC);

            return $registros_composicoes;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscarServicoVisualizarRegistrosDeOutraComposicao()
    {
        $registro_servico = array();

        try{
            $instrucaoBuscaServicoEspecificoComposicaoDetalhes = "select codigo_servicos from servicos where codigo_servicos_formulario = :recebe_codigo_servicos_formulario";
            $comandoBuscaServicoEspecificoComposicaoDetalhes = Conexao::Obtem()->prepare($instrucaoBuscaServicoEspecificoComposicaoDetalhes);
            $comandoBuscaServicoEspecificoComposicaoDetalhes->bindValue(":recebe_codigo_servicos_formulario",$this->getCodigo_Composicao_Servicos());
            $comandoBuscaServicoEspecificoComposicaoDetalhes->execute();
            $registro_servico = $comandoBuscaServicoEspecificoComposicaoDetalhes->fetch(PDO::FETCH_ASSOC);

            return $registro_servico["codigo_servicos"];
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function BuscaComposicaoInsumoServicoAlteracao()
    {
        $registro_composicao = array();

        try{
            if($this->getCodigo_Composicao_Insumos() != "")
            {
                $instrucaoBuscaComposicaoInsumo = "select * from composicao as c inner join insumos as i on c.codigo_composicao_insumos 
            = i.codigo_insumos_formulario where c.codigo_composicao = :recebe_codigo_composicao";
                $comandoBuscaComposicaoInsumo = Conexao::Obtem()->prepare($instrucaoBuscaComposicaoInsumo);
                $comandoBuscaComposicaoInsumo->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao());
                $comandoBuscaComposicaoInsumo->execute();
                $registro_localizado = $comandoBuscaComposicaoInsumo->fetch(PDO::FETCH_ASSOC);

                if($registro_localizado === false)
                    $registro_composicao = array();
                else
                    array_push($registro_composicao,$registro_localizado);
            }else{
                $instrucaoBuscaComposicaoServico = "select * from composicao as c inner join servicos as s on c.codigo_composicao_servicos 
            = s.codigo_servicos_formulario where c.codigo_composicao = :recebe_codigo_composicao";
                $comandoBuscaComposicaoServico = Conexao::Obtem()->prepare($instrucaoBuscaComposicaoServico);
                $comandoBuscaComposicaoServico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao());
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

    public function AlterarComposicaInsumosServicoEspecifico()
    {
        try{
            if($this->getCodigo_Composicao_Insumos() != "")
            {
                $instrucaoAlteraComposicaoInsumo = "update composicao set quantidade_composicao = :recebe_quantidade_composicao,preco_unitario_composicao = :recebe_preco_unitario_composicao,
             total_composicao = :recebe_total_composicao, data_composicao = :recebe_data_composicao where codigo_composicao = :recebe_codigo_composicao";
             $comandoAlteraComposicaoInsumo = Conexao::Obtem()->prepare($instrucaoAlteraComposicaoInsumo);
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_total_composicao",$this->getTotal_Composicao());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_data_composicao",$this->getData_Composicao());
             $comandoAlteraComposicaoInsumo->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao());

             $resultadoAlteraComposicaoInsumo = $comandoAlteraComposicaoInsumo->execute();

             if($resultadoAlteraComposicaoInsumo)
                return "registro alterado";
            else
                return "registro nao alterado";
            }else{
                $instrucaoAlteraComposicaoServico = "update composicao set quantidade_composicao = :recebe_quantidade_composicao,preco_unitario_composicao = :recebe_preco_unitario_composicao,
                total_composicao = :recebe_total_composicao where codigo_composicao = :recebe_codigo_composicao";
                $comandoAlteraComposicaoServico = Conexao::Obtem()->prepare($instrucaoAlteraComposicaoServico);
                $comandoAlteraComposicaoServico->bindValue(":recebe_quantidade_composicao",$this->getQuantidade_Composicao());
                $comandoAlteraComposicaoServico->bindValue(":recebe_preco_unitario_composicao",$this->getPreco_Unitario_Composicao());
                $comandoAlteraComposicaoServico->bindValue(":recebe_total_composicao",$this->getTotal_Composicao());
                $comandoAlteraComposicaoServico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao());
   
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

    public function ExcluirComposicaoEspecifico()
    {
        try{
            $instrucaoExcluirComposicaoEspecifico = "delete from composicao where codigo_composicao = :recebe_codigo_composicao";
            $comandoExcluirComposicaoEspecifico = Conexao::Obtem()->prepare($instrucaoExcluirComposicaoEspecifico);
            $comandoExcluirComposicaoEspecifico->bindValue(":recebe_codigo_composicao",$this->getCodigo_Composicao());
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

    public function buscarComposicaoPrincipaisCadastramentoComposicaoPrincipaisReserva()
    {
        $registros_composicao_principais_cadastramento_composicao_principais_reserva = array();

        try{
            $instrucao_busca_composicao_principais_cadastramento_composicao_principais_reserva = "select * from composicao";
            $comando_busca_composicao_principais_cadastramento_composicao_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_composicao_principais_cadastramento_composicao_principais_reserva);
            $comando_busca_composicao_principais_cadastramento_composicao_principais_reserva->execute();
            $registros_composicao_principais_cadastramento_composicao_principais_reserva = $comando_busca_composicao_principais_cadastramento_composicao_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_composicao_principais_cadastramento_composicao_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
            //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>