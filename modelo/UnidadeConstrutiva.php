<?php
require("Conexao.php");
require("UnidadeConstrutivaInterface.php");
class UnidadeConstrutiva implements UnidadeConstrutivaInterface{
    private $codigo_unidade_construtiva;
    private $nome_unidade_construtiva;
    private $numero_repeticoes_unidade_construtiva;
    private $sigla_unidade_medida_unidade_construtiva;
    private $unidade_medida_unidade_construtiva;
    private $codigo_obra;
    private $filtro_unidade_construtiva;
    private $valor_filtro_unidade_construtiva;

    public function setCodigo_Unidade_Construtiva($codigo_unidade_construtiva)
    {
        $this->codigo_unidade_construtiva = $codigo_unidade_construtiva;
    }

    public function getCodigo_Unidade_Construtiva()
    {
        return $this->codigo_unidade_construtiva;
    }

    public function setNome_Unidade_Construtiva($nome_unidade_construtiva)
    {
        $this->nome_unidade_construtiva = $nome_unidade_construtiva;
    }

    public function getNome_Unidade_Construtiva()
    {
        return $this->nome_unidade_construtiva;
    }

    public function setNumero_Repeticoes_Unidade_Construtiva($numero_repeticoes_unidade_construtiva)
    {
        $this->numero_repeticoes_unidade_construtiva = $numero_repeticoes_unidade_construtiva;
    }

    public function getNumero_Repeticoes_Unidade_Construtiva()
    {
        return $this->numero_repeticoes_unidade_construtiva;
    }

    public function setSigla_Unidade_Medida_Unidade_Construtiva($sigla_unidade_medida_unidade_construtiva)
    {
        $this->sigla_unidade_medida_unidade_construtiva = $sigla_unidade_medida_unidade_construtiva;
    }

    public function getSigla_Unidade_Medida_Unidade_Construtiva()
    {
        return $this->sigla_unidade_medida_unidade_construtiva;
    }

    public function setUnidade_Medida_Unidade_Construtiva($unidade_medida_unidade_construtiva)
    {
        $this->unidade_medida_unidade_construtiva = $unidade_medida_unidade_construtiva;
    }

    public function getUnidade_Medida_Unidade_Construtiva()
    {
        return $this->unidade_medida_unidade_construtiva;
    }

    public function setCodigo_Obra($codigo_obra)
    {
        $this->codigo_obra = $codigo_obra;
    }

    public function getCodigo_Obra()
    {
        return $this->codigo_obra;
    }

    public function setFiltro_Unidade_Construtiva($filtro_unidade_construtiva)
    {
        $this->filtro_unidade_construtiva = $filtro_unidade_construtiva;
    }

    public function getFiltro_Unidade_Construtiva()
    {
        return $this->filtro_unidade_construtiva;
    }

    public function setValor_Filtro_Unidade_Construtiva($valor_filtro_unidade_construtiva)
    {
        $this->valor_filtro_unidade_construtiva = $valor_filtro_unidade_construtiva;
    }

    public function getValor_Filtro_Unidade_Construtiva()
    {
        return $this->valor_filtro_unidade_construtiva;
    }
    

    public function cadastrarUnidadeConstrutiva()
    {
        try{
            $instrucaoCadastrarUnidadeConstrutiva = "insert into unidade_construtiva(nome_unidade_construtiva,numero_repeticoes_unidade_construtiva,sigla_unidade_medida_unidade_construtiva,unidade_medida_unidade_construtiva,codigo_obra)
            values(:recebe_nome_unidade_construtiva,:numero_repeticoes_unidade_construtiva,:sigla_unidade_medida_unidade_construtiva,:unidade_medida_unidade_construtiva,:recebe_codigo_obra)";
            $comandoCadastrarUnidadeConstrutiva = Conexao::Obtem()->prepare($instrucaoCadastrarUnidadeConstrutiva);
            $comandoCadastrarUnidadeConstrutiva->bindValue(":recebe_nome_unidade_construtiva",$this->getNome_Unidade_Construtiva());
            $comandoCadastrarUnidadeConstrutiva->bindValue(":numero_repeticoes_unidade_construtiva",$this->getNumero_Repeticoes_Unidade_Construtiva());
            $comandoCadastrarUnidadeConstrutiva->bindValue(":sigla_unidade_medida_unidade_construtiva",$this->getSigla_Unidade_Medida_Unidade_Construtiva());
            $comandoCadastrarUnidadeConstrutiva->bindValue(":unidade_medida_unidade_construtiva",$this->getUnidade_Medida_Unidade_Construtiva());
            $comandoCadastrarUnidadeConstrutiva->bindValue(":recebe_codigo_obra",$this->getCodigo_Obra());
            $comandoCadastrarUnidadeConstrutiva->execute();
            $ultimoCodigoCadastradoUnidadeConstrutiva = Conexao::Obtem()->lastInsertId();

            return $ultimoCodigoCadastradoUnidadeConstrutiva;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function verificaDuplicidadeRegistroUnidadeConstrutiva()
    {
        $registro_unidade_construtiva = array();
        try{
            $instrucaoVerificaDuplicidadeRegistroUnidadeConstrutiva = "select nome_unidade_construtiva from unidade_construtiva where nome_unidade_construtiva = :recebe_nome_unidade_construtiva";
            $comandoVerificaDuplicidadeRegistroUnidadeConstrutiva = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeRegistroUnidadeConstrutiva);
            $comandoVerificaDuplicidadeRegistroUnidadeConstrutiva->bindValue(":recebe_nome_unidade_construtiva",$this->getNome_Unidade_Construtiva());
            $comandoVerificaDuplicidadeRegistroUnidadeConstrutiva->execute();
            $registro_unidade_construtiva = $comandoVerificaDuplicidadeRegistroUnidadeConstrutiva->fetch(PDO::FETCH_ASSOC);

            if(!empty($registro_unidade_construtiva))
                return "localizado";
            else
                return "nao localizado";
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarUnidadeConstrutivas()
    {
        $registro_unidade_construtiva = array();

        try{
            if($this->getFiltro_Unidade_Construtiva() === "nome_unidade_construtiva" && $this->getValor_Filtro_Unidade_Construtiva() !== "")
            {
                $recebe_valor_filtro_unidade_construtiva = $this->getValor_Filtro_Unidade_Construtiva();
                $instrucaoBuscaUnidadesConstrutivas = "select * from unidade_construtiva where codigo_obra = :recebe_codigo_obra and nome_unidade_construtiva like :recebe_nome_unidade_construtiva";
                $comandoBuscaUnidadesConstrutivas = Conexao::Obtem()->prepare($instrucaoBuscaUnidadesConstrutivas);
                $comandoBuscaUnidadesConstrutivas->bindValue(":recebe_codigo_obra",$this->getCodigo_Obra());
                $comandoBuscaUnidadesConstrutivas->bindValue(":recebe_nome_unidade_construtiva","%$recebe_valor_filtro_unidade_construtiva%");
                $comandoBuscaUnidadesConstrutivas->execute();
                $registro_unidade_construtiva = $comandoBuscaUnidadesConstrutivas->fetchAll(PDO::FETCH_ASSOC);
            }else if($this->getFiltro_Unidade_Construtiva() === "todos" && $this->getValor_Filtro_Unidade_Construtiva() === "todos"){
                $instrucaoBuscaUnidadesConstrutivas = "select * from unidade_construtiva where codigo_obra = :recebe_codigo_obra";
                $comandoBuscaUnidadesConstrutivas = Conexao::Obtem()->prepare($instrucaoBuscaUnidadesConstrutivas);
                $comandoBuscaUnidadesConstrutivas->bindValue(":recebe_codigo_obra",$this->getCodigo_Obra());
                $comandoBuscaUnidadesConstrutivas->execute();
                $registro_unidade_construtiva = $comandoBuscaUnidadesConstrutivas->fetchAll(PDO::FETCH_ASSOC);
            }
            return $registro_unidade_construtiva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarUnidadeConstrutivaObra()
    {
        $registro_unidade_construtiva_obra = array();

        try{
            $instrucaoBuscaUnidadeConstrutivaObra = "SELECT o.codigo_obra,o.nome_obra,un.codigo_unidade_construtiva,un.nome_unidade_construtiva,un.numero_repeticoes_unidade_construtiva 
            from unidade_construtiva as un inner join obra as o on un.codigo_obra = :recebe_codigo_obra 
            where un.nome_unidade_construtiva = :recebe_nome_unidade_construtiva and o.nome_obra = :recebe_nome_obra";
            $comandoBuscaUnidadeConstrutivaObra = Conexao::Obtem()->prepare($instrucaoBuscaUnidadeConstrutivaObra);
            $comandoBuscaUnidadeConstrutivaObra->bindValue(":recebe_codigo_obra",$this->getCodigo_Obra());
            $comandoBuscaUnidadeConstrutivaObra->bindValue(":recebe_nome_unidade_construtiva",$this->getNome_Unidade_Construtiva());
            $comandoBuscaUnidadeConstrutivaObra->bindValue(":recebe_nome_obra",$this->getValor_Filtro_Unidade_Construtiva());
            $comandoBuscaUnidadeConstrutivaObra->execute();
            $registro_unidade_construtiva_obra = $comandoBuscaUnidadeConstrutivaObra->fetch(PDO::FETCH_ASSOC);

            return $registro_unidade_construtiva_obra;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarUnidadeConstrutivaCadastramentoUnidadeConstrutivaReserva()
    {
        $registro_unidade_construtiva = array();

        try{
            $instrucao_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva = "select * from unidade_construtiva where codigo_unidade_construtiva = :recebe_codigo_unidade_construtiva";
            $comando_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva = Conexao::Obtem()->prepare($instrucao_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva);
            $comando_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva->bindValue(":recebe_codigo_unidade_construtiva",$this->getCodigo_Unidade_Construtiva());
            $comando_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva->execute();
            $registro_unidade_construtiva = $comando_busca_unidade_construtiva_cadastramento_unidade_construtiva_reserva->fetch(PDO::FETCH_ASSOC);

            return $registro_unidade_construtiva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>