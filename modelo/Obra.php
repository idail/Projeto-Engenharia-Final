<?php
require("Conexao.php");
require("ObraInterface.php");

class Obra implements ObraInterface{
    private $codigo_obra;
    private $nome_obra;
    private $nome_comercial_obra;
    private $data_cadastro_obra;
    private $tipo_registro_obra;
    private $endereco_obra;
    private $numero_obra;
    private $endereco_fiscal;
    private $numero_endereco_fiscal;
    private $complemento_obra;
    private $bairro_obra;
    private $municipio_obra;
    private $cep_obra;
    private $responsavel_obra;
    private $cpf_responsavel_obra;
    private $telefone_responsavel_obra;
    private $celular_responsavel_obra;
    private $email_responsavel_obra;
    private $cnpj_obra;
    private $inscricao_estadual;
    private $observacoes;
    private $filtro_obra;
    private $valor_filtro_obra;

    public function setCodigo_Obra($codigo_obra)
    {
        $this->codigo_obra = $codigo_obra;
    }

    public function getCodigo_Obra()
    {
        return $this->codigo_obra;
    }

    public function setNome_Obra($nome_obra)
    {
        $this->nome_obra = $nome_obra;
    }

    public function getNome_Obra()
    {
        return $this->nome_obra;
    }

    public function setNome_Comercial_Obra($nome_comercial_obra)
    {
        $this->nome_comercial_obra = $nome_comercial_obra;
    }

    public function getNome_Comercial_Obra()
    {
        return $this->nome_comercial_obra;
    }

    public function setData_Cadastro_Obra($data_cadastro_obra)
    {
        $this->data_cadastro_obra = $data_cadastro_obra;
    }

    public function getData_Cadastro_Obra()
    {
        return $this->data_cadastro_obra;
    }

    public function setTipo_Registro_Obra($tipo_registro_obra)
    {
        $this->tipo_registro_obra = $tipo_registro_obra;
    }

    public function getTipo_Registro_Obra()
    {
        return $this->tipo_registro_obra;
    }

    public function setEndereco_Obra($endereco_obra)
    {
        $this->endereco_obra = $endereco_obra;
    }

    public function getEndereco_Obra()
    {
        return $this->endereco_obra;
    }

    public function setNumero_Obra($numero_obra)
    {
        $this->numero_obra = $numero_obra;
    }

    public function getNumero_Obra()
    {
        return $this->numero_obra;
    }

    public function setEndereco_Fiscal($endereco_fiscal)
    {
        $this->endereco_fiscal = $endereco_fiscal;
    }

    public function getEndereco_Fiscal()
    {
        return $this->endereco_fiscal;
    }

    public function setNumero_Endereco_Fiscal($numero_endereco_fiscal)
    {
        $this->numero_endereco_fiscal = $numero_endereco_fiscal;
    }

    public function getNumero_Endereco_Fiscal()
    {
        return $this->numero_endereco_fiscal;
    }

    public function setComplemento_Obra($complemento_obra)
    {
        $this->complemento_obra = $complemento_obra;
    }

    public function getComplemento_Obra()
    {
        return $this->complemento_obra;
    }

    public function setBairro_Obra($bairro_obra)
    {
        $this->bairro_obra = $bairro_obra;
    }

    public function getBairro_Obra()
    {
        return $this->bairro_obra;
    }

    public function setMunicipio_Obra($municipio_obra)
    {
        $this->municipio_obra = $municipio_obra;
    }

    public function getMunicipio_Obra()
    {
        return $this->municipio_obra;
    }

    public function setCep_Obra($cep_obra)
    {
        $this->cep_obra = $cep_obra;
    }

    public function getCep_Obra()
    {
        return $this->cep_obra;
    }

    public function setResponsavel_Obra($responsavel_obra)
    {
        $this->responsavel_obra = $responsavel_obra;
    }

    public function getResponsavel_Obra()
    {
        return $this->responsavel_obra;
    }

    public function setCpf_Responsavel_Obra($cpf_responsavel_obra)
    {
        $this->cpf_responsavel_obra = $cpf_responsavel_obra;
    }

    public function getCpf_Responsavel_Obra()
    {
        return $this->cpf_responsavel_obra;
    }

    public function setTelefone_Responsavel_Obra($telefone_responsavel_obra)
    {
        $this->telefone_responsavel_obra = $telefone_responsavel_obra;
    }

    public function getTelefone_Responsavel_Obra()
    {
        return $this->telefone_responsavel_obra;
    }

    public function setCelular_Responsavel_Obra($celular_responsavel_obra)
    {
        $this->celular_responsavel_obra = $celular_responsavel_obra;
    }

    public function getCelular_Responsavel_Obra()
    {
        return $this->celular_responsavel_obra;
    }

    public function setEmail_Responsavel_Obra($email_responsavel_obra)
    {
        $this->email_responsavel_obra = $email_responsavel_obra;
    }

    public function getEmail_Responsavel_Obra()
    {
        return $this->email_responsavel_obra;
    }

    public function setCNPJ_Obra($cnpj_obra)
    {
        $this->cnpj_obra = $cnpj_obra;
    }

    public function getCNPJ_Obra()
    {
        return $this->cnpj_obra;
    }

    public function setInscricao_Estadual($inscricao_estadual)
    {
        $this->inscricao_estadual = $inscricao_estadual;
    }

    public function getInscricao_Estadual()
    {
        return $this->inscricao_estadual;
    }

    public function setObservacoes($observacoes)
    {
        $this->observacoes = $observacoes;
    }

    public function getObservacoes()
    {
        return $this->observacoes;
    }

    public function setFiltro_Obra($filtro_obra)
    {
        $this->filtro_obra = $filtro_obra;
    }

    public function getFiltro_Obra()
    {
        return $this->filtro_obra;
    }

    public function setValor_Filtro_Obra($valor_filtro_obra)
    {
        $this->valor_filtro_obra = $valor_filtro_obra;
    }

    public function getValor_Filtro_Obra()
    {
        return $this->valor_filtro_obra;
    }

    public function cadastrarObra()
    {
        try{
            $instrucaoCadastrarObra = "insert into obra(nome_obra,nome_comercial_obra,data_cadastro_obra,tipo_registro_obra,endereco_obra,numero_obra,endereco_fiscal,numero_endereco_fiscal,complemento_obra,
            bairro_obra,municipio_obra,cep_obra,responsavel_obra,cpf_responsavel_obra,telefone_responsavel_obra,celular_responsavel_obra,
            email_responsavel_obra,cnpj_obra,inscricao_estadual,observacoes)values(:recebe_nome_obra,:recebe_nome_comercial_obra,:recebe_data_cadastro_obra,
            :recebe_tipo_registro_obra,:recebe_endereco_obra,:recebe_numero_obra,:recebe_endereco_fiscal,:recebe_numero_endereco_fiscal,:recebe_complemento_obra,:recebe_bairro_obra,:recebe_municipio_obra,:recebe_cep_obra,
            :recebe_responsavel_obra,:recebe_cpf_responsavel_obra,:recebe_telefone_responsavel_obra,:recebe_celular_responsavel_obra,
            :recebe_email_responsavel_obra,:recebe_cnpj_obra,:recebe_inscricao_estadual,:recebe_observacoes)";
            $comandoCadastrarObra = Conexao::Obtem()->prepare($instrucaoCadastrarObra);
            $comandoCadastrarObra->bindValue(":recebe_nome_obra",$this->getNome_Obra());
            $comandoCadastrarObra->bindValue(":recebe_nome_comercial_obra",$this->getNome_Comercial_Obra());
            $comandoCadastrarObra->bindValue(":recebe_data_cadastro_obra",$this->getData_Cadastro_Obra());
            $comandoCadastrarObra->bindValue(":recebe_tipo_registro_obra",$this->getTipo_Registro_Obra());
            $comandoCadastrarObra->bindValue(":recebe_endereco_obra",$this->getEndereco_Obra());
            $comandoCadastrarObra->bindValue(":recebe_numero_obra",$this->getNumero_Obra());
            $comandoCadastrarObra->bindValue(":recebe_endereco_fiscal",$this->getEndereco_Fiscal());
            $comandoCadastrarObra->bindValue(":recebe_numero_endereco_fiscal",$this->getNumero_Endereco_Fiscal());
            $comandoCadastrarObra->bindValue(":recebe_complemento_obra",$this->getComplemento_Obra());
            $comandoCadastrarObra->bindValue(":recebe_bairro_obra",$this->getBairro_Obra());
            $comandoCadastrarObra->bindValue(":recebe_municipio_obra",$this->getMunicipio_Obra());
            $comandoCadastrarObra->bindValue(":recebe_cep_obra",$this->getCep_Obra());
            $comandoCadastrarObra->bindValue(":recebe_responsavel_obra",$this->getResponsavel_Obra());
            $comandoCadastrarObra->bindValue(":recebe_cpf_responsavel_obra",$this->getCpf_Responsavel_Obra());
            $comandoCadastrarObra->bindValue(":recebe_telefone_responsavel_obra",$this->getTelefone_Responsavel_Obra());
            $comandoCadastrarObra->bindValue(":recebe_celular_responsavel_obra",$this->getCelular_Responsavel_Obra());
            $comandoCadastrarObra->bindValue(":recebe_email_responsavel_obra",$this->getEmail_Responsavel_Obra());
            $comandoCadastrarObra->bindValue(":recebe_cnpj_obra",$this->getCNPJ_Obra());
            $comandoCadastrarObra->bindValue(":recebe_inscricao_estadual",$this->getInscricao_Estadual());
            $comandoCadastrarObra->bindValue(":recebe_observacoes",$this->getObservacoes());

            $resultadoCadastrarObra = $comandoCadastrarObra->execute();

            $ultimoRegistroCadastrarObra = Conexao::Obtem()->lastInsertId();

            return $ultimoRegistroCadastrarObra;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaDuplicidadeRegistroObra()
    {
        $registro_obra = array();

        try{
            $instrucaoVerificaDuplicidadeRegistroObra = "select nome_obra from obra where nome_obra = :recebe_nome_obra";
            $comandoVerificaDuplicidadeRegistroObra = Conexao::Obtem()->prepare($instrucaoVerificaDuplicidadeRegistroObra);
            $comandoVerificaDuplicidadeRegistroObra->bindValue(":recebe_nome_obra",$this->getNome_Obra());
            $comandoVerificaDuplicidadeRegistroObra->execute();
            $registro_obra = $comandoVerificaDuplicidadeRegistroObra->fetch(PDO::FETCH_ASSOC);

            if(!empty($registro_obra))
                return "localizado";
            else
                return "nao localizado";
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarCodigoObraCadastro()
    {
        $registro_obra = array();
        try{
            $instrucaoBuscarObra = "select codigo_obra from obra order by codigo_obra desc";
            $comandoBuscarObra = Conexao::Obtem()->prepare($instrucaoBuscarObra);
            $comandoBuscarObra->execute();
            $registro_obra = $comandoBuscarObra->fetch(PDO::FETCH_ASSOC);

            if(!empty($registro_obra))
                return $registro_obra["codigo_obra"];
            else
                return 0;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarObraOrcamento()
    {
        $registro_obra = array();

        try{
            if($this->getFiltro_Obra() === "nome_obra")
            {
                $valorFiltroObra = $this->getValor_Filtro_Obra();
                $instrucaoBuscarObraOrcamento = "select * from obra where nome_obra like :recebe_nome_obra";
                $comandoBuscarObraOrcamento = Conexao::Obtem()->prepare($instrucaoBuscarObraOrcamento);
                $comandoBuscarObraOrcamento->bindValue(":recebe_nome_obra","%$valorFiltroObra%");
                $comandoBuscarObraOrcamento->execute();
                $registro_obra = $comandoBuscarObraOrcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra))
                    return $registro_obra;
                else
                    return $registro_obra = array();
            }else if($this->getFiltro_Obra() === "nome_responsavel")
            {
                $valorFiltroObra = $this->getValor_Filtro_Obra();
                $instrucaoBuscarObraOrcamento = "select * from obra where responsavel_obra like :recebe_nome_responsavel_obra";
                $comandoBuscarObraOrcamento = Conexao::Obtem()->prepare($instrucaoBuscarObraOrcamento);
                $comandoBuscarObraOrcamento->bindValue(":recebe_nome_responsavel_obra","%$valorFiltroObra%");
                $comandoBuscarObraOrcamento->execute();
                $registro_obra = $comandoBuscarObraOrcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra))
                    return $registro_obra;
                else
                    return $registro_obra = array();
            }else{
                $instrucaoBuscarObraOrcamento = "select * from obra";
                $comandoBuscarObraOrcamento = Conexao::Obtem()->prepare($instrucaoBuscarObraOrcamento);
                $comandoBuscarObraOrcamento->execute();
                $registro_obra = $comandoBuscarObraOrcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra))
                    return $registro_obra;
                else
                    return $registro_obra = array();
            }
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally{
            Conexao::$conexao = null;
        }
    }

    public function buscaObraCadastramentoObraReserva()
    {
        $registro_obra_reserva = array();

        try{
            $instrucao_busca_obra_cadastramento_obra_reserva = "select * from obra where codigo_obra = :recebe_codigo_obra";
            $comando_busca_obra_cadastramento_obra_reserva = Conexao::Obtem()->prepare($instrucao_busca_obra_cadastramento_obra_reserva);
            $comando_busca_obra_cadastramento_obra_reserva->bindValue(":recebe_codigo_obra",$this->getCodigo_Obra());
            $comando_busca_obra_cadastramento_obra_reserva->execute();
            $registro_obra_reserva = $comando_busca_obra_cadastramento_obra_reserva->fetch(PDO::FETCH_ASSOC);
            return $registro_obra_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>