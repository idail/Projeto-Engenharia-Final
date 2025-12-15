<?php
//importa o arquivo de conexao e a interface que contem a assinatura dos metodos a serem implementados
require("Conexao.php");
require("DetalhesPrecosInterface.php");
//a classe detalhes implementa a interface detalhes
class Detalhes implements DetalhesPrecosInterface
{
    //declaração dos atributos de detalhes
    private $codigo_detalhes;
    private $codigo_auxiliar;
    private $descricao_detalhe;
    private $memorial_descritivo;
    private $preco_unitario;
    private $data_preco;
    private $status_detalhe;
    private $codigo_tabelas_detalhes;
    private $valor_filtro_detalhes;
    private $filtro_detalhes;
    private $codigo_insumos_detalhes_precos;

    //declaração dos setters e getters de detalhes
    public function setCodigo_Detalhes($codigo_detalhes)
    {
        $this->codigo_detalhes = $codigo_detalhes;
    }

    public function getCodigo_Detalhes()
    {
        return $this->codigo_detalhes;
    }

    public function setCodigo_Auxiliar($codigo_auxiliar)
    {
        $this->codigo_auxiliar = $codigo_auxiliar;
    }

    public function getCodigo_Auxiliar()
    {
        return $this->codigo_auxiliar;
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

    public function setStatus_Detalhe($status_detalhe)
    {
        $this->status_detalhe = $status_detalhe;
    }

    public function getStatus_Detalhe()
    {
        return $this->status_detalhe;
    }

    public function setCodigo_Tabela_Detalhes($codigo_tabelas_detalhes)
    {
        $this->codigo_tabelas_detalhes = $codigo_tabelas_detalhes;
    }

    public function getCodigo_Tabela_Detalhes()
    {
        return $this->codigo_tabelas_detalhes;
    }

    public function setValor_Filtro_Detalhes($valor_filtro_detalhes)
    {
        $this->valor_filtro_detalhes = $valor_filtro_detalhes;
    }

    public function getValor_Filtro_Detalhes()
    {
        return $this->valor_filtro_detalhes;
    }

    public function setFiltro_Detalhes($filtro_detalhes)
    {
        $this->filtro_detalhes = $filtro_detalhes;
    }

    public function getFiltro_Detalhes()
    {
        return $this->filtro_detalhes;
    }

    public function setCodigo_Insumos_Detalhes_Precos($codigo_insumos_detalhes_precos)
    {
        $this->codigo_insumos_detalhes_precos = $codigo_insumos_detalhes_precos;
    }

    public function getCodigo_Insumos_Detalhes_Precos()
    {
        return $this->codigo_insumos_detalhes_precos;
    }

    //e declarado o metodo cadastrarDetalhes , e decladara a variavel $sql_InsercaoDetalhes que recebe o sql para inserir o insumo no banco de dados e contem os parametros :codigo_auxiliar e :descricao_detalhe,
    //:status_detalhe,:codigo_tabela_detalhes, e efetuado uma verificação se todos os arrays recebidos estao diferente de vazio e caso estejam entrara no if e após e verificado a quantidade de registros que contem o array codigo auxiliar
    //e atribuido a variavel $quantidade_Registro e após e percorrido com laço de repetição for os 4 arrays e seus valores para insercao
    //de detalhes, e executado o sql e após e retornado o ultimo codigo inserido na tabela detalhes para a API que retorna ao jquery para verificação, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function cadastrarDetalhesPrecos()
    {
        if (
            !empty($this->getCodigo_Auxiliar()) && !empty($this->getDescricao_Detalhe()) && !empty($this->getMemorial_Descritivo())
            && !empty($this->getPreco_Unitario()) && !empty($this->getData_Preco()) && !empty($this->getCodigo_Insumos_Detalhes_Precos())
        ) {
            try {
                $quantidade_Registros = count($this->getCodigo_Auxiliar());
                for ($indice = 0; $indice < $quantidade_Registros; $indice++) {
                    $sql_InsercaoDetalhes = "insert into detalhes(codigo_auxiliar,descricao_detalhe,memorial_descritivo,preco_unitario,data_preco,
                    codigo_insumos_detalhes_precos)values(:codigo_auxiliar,:descricao_detalhe
                    ,:memorial_descritivo,:preco_unitario,:data_preco,:codigo_insumos_detalhes_precos)";
                    $comando_InsercaoDetalhes = Conexao::Obtem()->prepare($sql_InsercaoDetalhes);
                    $comando_InsercaoDetalhes->bindValue(":codigo_auxiliar", $this->getCodigo_Auxiliar()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":descricao_detalhe", $this->getDescricao_Detalhe()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":memorial_descritivo", $this->getMemorial_Descritivo()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":preco_unitario", $this->getPreco_Unitario()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":data_preco", $this->getData_Preco()[$indice]);
                    $comando_InsercaoDetalhes->bindValue(":codigo_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Precos()[$indice]);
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

    public function cadastrarDetalhesPrecosNovoAlteracao()
    {
        if (!empty($this->getCodigo_Auxiliar()) && !empty($this->getDescricao_Detalhe()) && !empty($this->getMemorial_Descritivo())
         && !empty($this->getPreco_Unitario()) && !empty($this->getData_Preco()) && !empty($this->getCodigo_Insumos_Detalhes_Precos())) {
            try {
                $quantidade_registros_alteracao = count($this->getCodigo_Auxiliar());
                for ($indice = 0; $indice < $quantidade_registros_alteracao; $indice++) {
                    $sql_InsercaoDetalhesPrecosNovoAlteracao = "insert into detalhes(codigo_auxiliar,descricao_detalhe,memorial_descritivo,preco_unitario,data_preco,codigo_insumos_detalhes_precos)
                    values(:recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao,:recebeDescricaoDetalhesPrecosNovoAlteracao,:recebeMemorialDescritivoDetalhesPrecosNovoAlteracao
                    ,:recebePrecoUnitarioDetalhesPrecosNovoAlteracao,:recebeDataPrecoDetalhesPrecosNovoAlteracao,:recebeCodigoInsumosDetalhesPrecosNovoAlteracao)";
                    $comando_InsercaoDetalhesPrecosNovoAlteracao = Conexao::Obtem()->prepare($sql_InsercaoDetalhesPrecosNovoAlteracao);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao", $this->getCodigo_Auxiliar()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeDescricaoDetalhesPrecosNovoAlteracao", $this->getDescricao_Detalhe()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeMemorialDescritivoDetalhesPrecosNovoAlteracao", $this->getMemorial_Descritivo()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebePrecoUnitarioDetalhesPrecosNovoAlteracao", $this->getPreco_Unitario()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeDataPrecoDetalhesPrecosNovoAlteracao", $this->getData_Preco()[$indice]);
                    $comando_InsercaoDetalhesPrecosNovoAlteracao->bindValue(":recebeCodigoInsumosDetalhesPrecosNovoAlteracao", $this->getCodigo_Insumos_Detalhes_Precos()[$indice]);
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

    //e declarado o metodo buscar_Detalhes , e declarada a variavel $registros_Detalhes que ira receber os valores da pesquisa, e declarada a variavel $valor_BuscaD que recebe oque o usuario esta pesquisando,
    //e declarado a variavel $sql_BuscaD que tera o sql junto da condição para efetuar a busca no banco de dados, e setado o valor no parametro pelo bindValue, e executado o sql e após e atribuido ao array criado os valores
    //e retornado a api o array que codifica em json para o ajax, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function buscar_Detalhes()
    {
        $registros_Detalhes = array();
        try {
            if ($this->getFiltro_Detalhes() == "descricao") {
                $valor_BuscaD = $this->getValor_Filtro_Detalhes();
                $sql_BuscaD = "select * from detalhes where descricao_detalhe like :valor_descricao_detalhe and codigo_insumos_detalhes_precos = :codigo_recebido_insumos_detalhes_precos";
                $comando_BuscaD = Conexao::Obtem()->prepare($sql_BuscaD);
                $comando_BuscaD->bindValue(":valor_descricao_detalhe", $valor_BuscaD);
                $comando_BuscaD->bindValue(":codigo_recebido_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Precos());
                $comando_BuscaD->execute();
                $registros_Detalhes = $comando_BuscaD->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Detalhes;
            } elseif ($this->getFiltro_Detalhes() == "todos" && $this->getValor_Filtro_Detalhes() == "todos") {
                $sql_BuscaD = "select * from detalhes where codigo_insumos_detalhes_precos = :codigo_recebe_insumos_detalhes_precos";
                $comando_BuscaD = Conexao::Obtem()->prepare($sql_BuscaD);
                $comando_BuscaD->bindValue(":codigo_recebe_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Precos());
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

    public function buscarDetalhesEspecificoAlteracao()
    {
        $registros_Detalhes = array();
        try {
            $valor_BuscaD = $this->getCodigo_Insumos_Detalhes_Precos();
            $sql_BuscaD = "select * from detalhes as d where d.codigo_insumos_detalhes_precos = :recebe_codigo_insumos";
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

    //e declarado o metodo buscar_CodigoAuxiliar que ira fazer uma consulta no banco de dados na tabela detalhes fazendo ordenação por codigo_detalhes e pela ordem descrecente e limitando a consulta a apenas
    //1 registro nesse caso o ultimo codigo_auxiliar inserido e após e verificado se a variavel $registro_CodAux e diferente de vazio e caso seja sera retornado o valor de codigo_auxiliar consultado
    //caso contrario sera retornado zero
    public function buscar_CodigoAuxiliar()
    {
        $ultimo_CodAux = "";
        try {
            $sql_BuscaCodAux = "select codigo_auxiliar from detalhes where codigo_insumos_detalhes_precos = :recebe_codigo_insumos_detalhes_precos order by codigo_detalhes desc limit 1";
            $comando_BuscaAux = Conexao::Obtem()->prepare($sql_BuscaCodAux);
            $comando_BuscaAux->bindValue(":recebe_codigo_insumos_detalhes_precos", $this->getCodigo_Insumos_Detalhes_Precos());
            $comando_BuscaAux->execute();
            $registro_CodAux = $comando_BuscaAux->fetch(PDO::FETCH_ASSOC);

            return $registro_CodAux["codigo_auxiliar"];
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

    public function excluirDetalheEspecifico(): bool
    {
        try {
            $sql_ExcluirDetalheEspecifico = "delete from detalhes where codigo_detalhes = :recebe_codigo_detalhes";
            $comando_ExcluirDetalheEspecifico = Conexao::Obtem()->prepare($sql_ExcluirDetalheEspecifico);
            $comando_ExcluirDetalheEspecifico->bindValue(":recebe_codigo_detalhes", $this->getCodigo_Detalhes());
            $resultadoExcluirDetalheEspecifico = $comando_ExcluirDetalheEspecifico->execute();

            return $resultadoExcluirDetalheEspecifico;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function alterarDetalheEspecifico()
    {
        try {
            $sql_AlterarDetalhePrecoEspecifico = "update detalhes set descricao_detalhe = :recebe_descricao_detalhe_preco_alterar
            ,memorial_descritivo = :recebe_memorial_descritivo_detalhe_preco_alterar,preco_unitario = :recebe_preco_unitario_detalhe_preco_alterar
            ,data_preco = :recebe_data_preco_detalhe_preco_alterar where codigo_detalhes = :recebe_codigo_detalhe_preco_alterar";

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
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_descricao_detalhe_preco_alterar", $this->getDescricao_Detalhe());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_memorial_descritivo_detalhe_preco_alterar", $this->getMemorial_Descritivo());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_preco_unitario_detalhe_preco_alterar", $this->getPreco_Unitario());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_data_preco_detalhe_preco_alterar", $this->getData_Preco());
            $comandoAlterarDetalhePrecoEspecifico->bindValue(":recebe_codigo_detalhe_preco_alterar", $this->getCodigo_Detalhes());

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

    public function BuscarDetalhesInsumoComposicao():array
    {
        $registros_detalhes_ic = array();

        try {
            if($this->getFiltro_Detalhes() === "codigo_auxiliar_detalhes")
            {
                $instrucaoBuscarDIC = "select * from detalhes where codigo_insumos_detalhes_precos = :recebe_codigo_insumos_detalhes_precos and codigo_auxiliar = :recebe_codigo_auxiliar_detalhes";
                $comandoBuscarDIC = Conexao::Obtem()->prepare($instrucaoBuscarDIC);
                $comandoBuscarDIC->bindValue(":recebe_codigo_insumos_detalhes_precos",$this->getCodigo_Insumos_Detalhes_Precos());
                $comandoBuscarDIC->bindValue(":recebe_codigo_auxiliar_detalhes",$this->getValor_Filtro_Detalhes());
                $comandoBuscarDIC->execute();
                $registros_detalhes_ic = $comandoBuscarDIC->fetchAll(PDO::FETCH_ASSOC);
            }else if($this->getFiltro_Detalhes() === "descricao_detalhes")
            {
                $recebeValorFBDIC = strtolower($this->getValor_Filtro_Detalhes());
                $instrucaoBuscarDIC = "select * from detalhes where codigo_insumos_detalhes_precos = :recebe_codigo_insumos_detalhes_precos and descricao_detalhe like :recebe_descricao_detalhe";
                $comandoBuscarDIC = Conexao::Obtem()->prepare($instrucaoBuscarDIC);
                $comandoBuscarDIC->bindValue(":recebe_codigo_insumos_detalhes_precos",$this->getCodigo_Insumos_Detalhes_Precos());
                $comandoBuscarDIC->bindValue(":recebe_descricao_detalhe","%$recebeValorFBDIC%");
                $comandoBuscarDIC->execute();
                $registros_detalhes_ic = $comandoBuscarDIC->fetchAll(PDO::FETCH_ASSOC);
            }else if($this->getFiltro_Detalhes() === "todos_detalhes"){
                $instrucaoBuscarDIC = "select * from detalhes where codigo_insumos_detalhes_precos = :recebe_codigo_insumos_detalhes_precos";
                $comandoBuscarDIC = Conexao::Obtem()->prepare($instrucaoBuscarDIC);
                $comandoBuscarDIC->bindValue(":recebe_codigo_insumos_detalhes_precos",$this->getCodigo_Insumos_Detalhes_Precos());
                $comandoBuscarDIC->execute();
                $registros_detalhes_ic = $comandoBuscarDIC->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registros_detalhes_ic;
        }catch (PDOException $exception) {
            array_push($registros_detalhes_ic,$exception->getMessage());
            return $registros_detalhes_ic;
        } catch (Exception $excecao) {
            array_push($registros_detalhes_ic,$excecao->getMessage());
            return $registros_detalhes_ic;
        }
    }

    public function BuscarPrecoDetalheInsumosComposicao():array
    {
        $registros_detalhes_puic = array();

        try {
            if(!empty($this->getCodigo_Detalhes()))
            {
                $instrucaoBuscaPUIC = "select preco_unitario from detalhes where codigo_detalhes = :recebe_codigo_detalhes";
                $comandoBuscaPUIC = Conexao::Obtem()->prepare($instrucaoBuscaPUIC);
                $comandoBuscaPUIC->bindValue(":recebe_codigo_detalhes",$this->getCodigo_Detalhes());
                $comandoBuscaPUIC->execute();
                $registros_detalhes_puic = $comandoBuscaPUIC->fetchAll(PDO::FETCH_ASSOC);
                $registros_detalhes_puic;
            }
            return $registros_detalhes_puic;
        }catch (PDOException $exception) {
            array_push($registros_detalhes_puic,$exception->getMessage());
            return $registros_detalhes_puic;
        } catch (Exception $excecao) {
            array_push($registros_detalhes_puic,$excecao->getMessage());
            return $registros_detalhes_puic;
        }
    }

    public function buscarDetalhesInsumosPrincipaisCadastramentoDetalhesPrincipaisReserva()
    {
        $registros_detalhes_insumos_principais_cadastramento_detalhes_principais_reserva = array();

        try{
            $instrucao_busca_detalhes_insumos_principais_cadastramento_detalhes_principais_reserva = "select * from detalhes";
            $comando_busca_detalhes_insumos_principais_cadastramento_detalhes_insumos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_detalhes_insumos_principais_cadastramento_detalhes_principais_reserva);
            $comando_busca_detalhes_insumos_principais_cadastramento_detalhes_insumos_principais_reserva->execute();
            $registros_detalhes_insumos_principais_cadastramento_detalhes_principais_reserva = $comando_busca_detalhes_insumos_principais_cadastramento_detalhes_insumos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_detalhes_insumos_principais_cadastramento_detalhes_principais_reserva;
        }catch (PDOException $excpetion) {
            return $excpetion->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>