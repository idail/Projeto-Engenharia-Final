<?php
require("Conexao.php");
class ObraReserva{
    private $codigo_obra_reserva;
    private $nome_obra_reserva;
    private $nome_comercial_obra_reserva;
    private $data_cadastro_obra_reserva;
    private $tipo_registro_obra_reserva;
    private $endereco_obra_reserva;
    private $numero_obra_reserva;
    private $endereco_fiscal_reserva;
    private $numero_endereco_fiscal_reserva;
    private $complemento_obra_reserva;
    private $bairro_obra_reserva;
    private $municipio_obra_reserva;
    private $cep_obra_reserva;
    private $responsavel_obra_reserva;
    private $cpf_responsavel_obra_reserva;
    private $telefone_responsavel_obra_reserva;
    private $celular_responsavel_obra_reserva;
    private $email_responsavel_obra_reserva;
    private $cnpj_obra_reserva;
    private $inscricao_estadual_reserva;
    private $observacoes_reserva;
    private $filtro_obra_reserva;
    private $valor_filtro_obra_reserva;

    public function setCodigo_Obra_Reserva($codigo_obra_reserva)
    {
        $this->codigo_obra_reserva = $codigo_obra_reserva;
    }

    public function getCodigo_Obra_Reserva()
    {
        return $this->codigo_obra_reserva;
    }

    public function setNome_Obra_Reserva($nome_obra_reserva)
    {
        $this->nome_obra_reserva = $nome_obra_reserva;
    }

    public function getNome_Obra_Reserva()
    {
        return $this->nome_obra_reserva;
    }

    public function setNome_Comercial_Obra_Reserva($nome_comercial_obra_reserva)
    {
        $this->nome_comercial_obra_reserva = $nome_comercial_obra_reserva;
    }

    public function getNome_Comercial_Obra_Reserva()
    {
        return $this->nome_comercial_obra_reserva;
    }

    public function setData_Cadastro_Obra_Reserva($data_cadastro_obra_reserva)
    {
        $this->data_cadastro_obra_reserva = $data_cadastro_obra_reserva;
    }

    public function getData_Cadastro_Obra_Reserva()
    {
        return $this->data_cadastro_obra_reserva;
    }

    public function setTipo_Registro_Obra_Reserva($tipo_registro_obra_reserva)
    {
        $this->tipo_registro_obra_reserva = $tipo_registro_obra_reserva;
    }

    public function getTipo_Registro_Obra_Reserva()
    {
        return $this->tipo_registro_obra_reserva;
    }

    public function setEndereco_Obra_Reserva($endereco_obra_reserva)
    {
        $this->endereco_obra_reserva = $endereco_obra_reserva;
    }

    public function getEndereco_Obra_Reserva()
    {
        return $this->endereco_obra_reserva;
    }

    public function setNumero_Obra_Reserva($numero_obra_reserva)
    {
        $this->numero_obra_reserva = $numero_obra_reserva;
    }

    public function getNumero_Obra_Reserva()
    {
        return $this->numero_obra_reserva;
    }

    public function setEndereco_Fiscal_Reserva($endereco_fiscal_reserva)
    {
        $this->endereco_fiscal_reserva = $endereco_fiscal_reserva;
    }

    public function getEndereco_Fiscal_Reserva()
    {
        return $this->endereco_fiscal_reserva;
    }

    public function setNumero_Endereco_Fiscal_Reserva($numero_endereco_fiscal_reserva)
    {
        $this->numero_endereco_fiscal_reserva = $numero_endereco_fiscal_reserva;
    }

    public function getNumero_Endereco_Fiscal_Reserva()
    {
        return $this->numero_endereco_fiscal_reserva;
    }

    public function setComplemento_Obra_Reserva($complemento_obra_reserva)
    {
        $this->complemento_obra_reserva = $complemento_obra_reserva;
    }

    public function getComplemento_Obra_Reserva()
    {
        return $this->complemento_obra_reserva;
    }

    public function setBairro_Obra_Reserva($bairro_obra_reserva)
    {
        $this->bairro_obra_reserva = $bairro_obra_reserva;
    }

    public function getBairro_Obra_Reserva()
    {
        return $this->bairro_obra_reserva;
    }

    public function setMunicipio_Obra_Reserva($municipio_obra_reserva)
    {
        $this->municipio_obra_reserva = $municipio_obra_reserva;
    }

    public function getMunicipio_Obra_Reserva()
    {
        return $this->municipio_obra_reserva;
    }

    public function setCep_Obra_Reserva($cep_obra_reserva)
    {
        $this->cep_obra_reserva = $cep_obra_reserva;
    }

    public function getCep_Obra_Reserva()
    {
        return $this->cep_obra_reserva;
    }

    public function setResponsavel_Obra_Reserva($responsavel_obra_reserva)
    {
        $this->responsavel_obra_reserva = $responsavel_obra_reserva;
    }

    public function getResponsavel_Obra_Reserva()
    {
        return $this->responsavel_obra_reserva;
    }

    public function setCpf_Responsavel_Obra_Reserva($cpf_responsavel_obra_reserva)
    {
        $this->cpf_responsavel_obra_reserva = $cpf_responsavel_obra_reserva;
    }

    public function getCpf_Responsavel_Obra_Reserva()
    {
        return $this->cpf_responsavel_obra_reserva;
    }

    public function setTelefone_Responsavel_Obra_Reserva($telefone_responsavel_obra_reserva)
    {
        $this->telefone_responsavel_obra_reserva = $telefone_responsavel_obra_reserva;
    }

    public function getTelefone_Responsavel_Obra_Reserva()
    {
        return $this->telefone_responsavel_obra_reserva;
    }

    public function setCelular_Responsavel_Obra_Reserva($celular_responsavel_obra_reserva)
    {
        $this->celular_responsavel_obra_reserva = $celular_responsavel_obra_reserva;
    }

    public function getCelular_Responsavel_Obra_Reserva()
    {
        return $this->celular_responsavel_obra_reserva;
    }

    public function setEmail_Responsavel_Obra_Reserva($email_responsavel_obra_reserva)
    {
        $this->email_responsavel_obra_reserva = $email_responsavel_obra_reserva;
    }

    public function getEmail_Responsavel_Obra_Reserva()
    {
        return $this->email_responsavel_obra_reserva;
    }

    public function setCNPJ_Obra_Reserva($cnpj_obra_reserva)
    {
        $this->cnpj_obra_reserva = $cnpj_obra_reserva;
    }

    public function getCNPJ_Obra_Reserva()
    {
        return $this->cnpj_obra_reserva;
    }

    public function setInscricao_Estadual_Reserva($inscricao_estadual_reserva)
    {
        $this->inscricao_estadual_reserva = $inscricao_estadual_reserva;
    }

    public function getInscricao_Estadual_Reserva()
    {
        return $this->inscricao_estadual_reserva;
    }

    public function setObservacoes_Reserva($observacoes_reserva)
    {
        $this->observacoes_reserva = $observacoes_reserva;
    }

    public function getObservacoes_Reserva()
    {
        return $this->observacoes_reserva;
    }

    public function setFiltro_Obra_Reserva($filtro_obra_reserva)
    {
        $this->filtro_obra_reserva = $filtro_obra_reserva;
    }

    public function getFiltro_Obra_Reserva()
    {
        return $this->filtro_obra_reserva;
    }

    public function setValor_Filtro_Obra_Reserva($valor_filtro_obra_reserva)
    {
        $this->valor_filtro_obra_reserva = $valor_filtro_obra_reserva;
    }

    public function getValor_Filtro_Obra_Reserva()
    {
        return $this->valor_filtro_obra_reserva;
    }

    public function cadastrarObraReserva()
    {
        try{
            $instrucao_cadastro_obra_reserva = "insert into obra_reserva(nome_obra_reserva,nome_comercial_obra_reserva,data_cadastro_obra_reserva,tipo_registro_obra_reserva,endereco_obra_reserva,
            numero_obra_reserva,endereco_fiscal_reserva,numero_endereco_fiscal_reserva,complemento_obra_reserva,bairro_obra_reserva,municipio_obra_reserva,cep_obra_reserva,
            responsavel_obra_reserva,cpf_responsavel_obra_reserva,telefone_responsavel_obra_reserva,celular_responsavel_obra_reserva,
            email_responsavel_obra_reserva,cnpj_obra_reserva,inscricao_estadual_reserva,observacoes_reserva)values(:recebe_nome_obra_reserva,:recebe_nome_comercial_obra_reserva,:recebe_data_cadastro_obra_reserva,
            :recebe_tipo_registro_obra_reserva,:recebe_endereco_obra_reserva,:recebe_numero_obra_reserva,:recebe_endereco_fiscal_reserva,:recebe_numero_endereco_fiscal_reserva,:recebe_complemento_obra_reserva,
            :recebe_bairro_obra_reserva,:recebe_municipio_obra_reserva,:recebe_cep_obra_reserva,:recebe_responsavel_obra_reserva,:recebe_cpf_responsavel_obra_reserva,:recebe_telefone_responsavel_obra_reserva,:recebe_celular_responsavel_obra_reserva,
            :recebe_email_responsavel_obra_reserva,:recebe_cnpj_obra_reserva,:recebe_inscricao_estadual_reserva,:recebe_observacoes_reserva)";
            $comando_cadastro_obra_reserva = Conexao::Obtem()->prepare($instrucao_cadastro_obra_reserva);
            $comando_cadastro_obra_reserva->bindValue(":recebe_nome_obra_reserva",$this->getNome_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_nome_comercial_obra_reserva",$this->getNome_Comercial_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_data_cadastro_obra_reserva",$this->getData_Cadastro_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_tipo_registro_obra_reserva",$this->getTipo_Registro_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_endereco_obra_reserva",$this->getEndereco_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_numero_obra_reserva",$this->getNumero_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_endereco_fiscal_reserva",$this->getEndereco_Fiscal_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_numero_endereco_fiscal_reserva",$this->getNumero_Endereco_Fiscal_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_complemento_obra_reserva",$this->getComplemento_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_bairro_obra_reserva",$this->getBairro_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_municipio_obra_reserva",$this->getMunicipio_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_cep_obra_reserva",$this->getCep_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_responsavel_obra_reserva",$this->getResponsavel_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_cpf_responsavel_obra_reserva",$this->getCpf_Responsavel_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_telefone_responsavel_obra_reserva",$this->getTelefone_Responsavel_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_celular_responsavel_obra_reserva",$this->getCelular_Responsavel_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_email_responsavel_obra_reserva",$this->getEmail_Responsavel_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_cnpj_obra_reserva",$this->getCNPJ_Obra_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_inscricao_estadual_reserva",$this->getInscricao_Estadual_Reserva());
            $comando_cadastro_obra_reserva->bindValue(":recebe_observacoes_reserva",$this->getObservacoes_Reserva());

            $resultadoCadastrarObra = $comando_cadastro_obra_reserva->execute();

            $ultimo_registro_cadastrado_obra_reserva = Conexao::Obtem()->lastInsertId();

            return $ultimo_registro_cadastrado_obra_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaDuplicidadeRegistroObraReserva()
    {
        $registro_obra = array();

        try{
            $instrucao_verifica_duplicidade_registro_obra_reserva = "select nome_obra_reserva from obra_reserva where nome_obra_reserva = :recebe_nome_obra_reserva";
            $comando_verifica_duplicidade_registro_obra_reserva = Conexao::Obtem()->prepare($instrucao_verifica_duplicidade_registro_obra_reserva);
            $comando_verifica_duplicidade_registro_obra_reserva->bindValue(":recebe_nome_obra_reserva",$this->getNome_Obra_Reserva());
            $comando_verifica_duplicidade_registro_obra_reserva->execute();
            $registro_obra = $comando_verifica_duplicidade_registro_obra_reserva->fetch(PDO::FETCH_ASSOC);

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

    public function busca_obra_reserva_orcamento()
    {
        $registro_obra_reserva = array();

        try{
            if($this->getFiltro_Obra_Reserva() === "nome_obra_reserva")
            {
                $valor_filtro_obra_reserva = $this->getValor_Filtro_Obra_Reserva();
                $instrucao_busca_obra_reserva_orcamento = "select * from obra_reserva where nome_obra_reserva like :recebe_nome_obra_reserva";
                $comando_buscar_obra_reserva_orcamento = Conexao::Obtem()->prepare($instrucao_busca_obra_reserva_orcamento);
                $comando_buscar_obra_reserva_orcamento->bindValue(":recebe_nome_obra_reserva","%$valor_filtro_obra_reserva%");
                $comando_buscar_obra_reserva_orcamento->execute();
                $registro_obra_reserva = $comando_buscar_obra_reserva_orcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra_reserva))
                    return $registro_obra_reserva;
                else
                    return $registro_obra_reserva = array();
            }else if($this->getFiltro_Obra_Reserva() === "nome_responsavel_obra_reserva")
            {
                $valor_filtro_obra_reserva = $this->getValor_Filtro_Obra_Reserva();
                $instrucao_busca_obra_reserva_orcamento = "select * from obra_reserva where responsavel_obra_reserva like :recebe_nome_responsavel_obra_reserva";
                $comando_buscar_obra_reserva_orcamento = Conexao::Obtem()->prepare($instrucao_busca_obra_reserva_orcamento);
                $comando_buscar_obra_reserva_orcamento->bindValue(":recebe_nome_responsavel_obra_reserva","%$valor_filtro_obra_reserva%");
                $comando_buscar_obra_reserva_orcamento->execute();
                $registro_obra_reserva = $comando_buscar_obra_reserva_orcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra_reserva))
                    return $registro_obra_reserva;
                else
                    return $registro_obra_reserva = array();
            }else{
                $instrucao_buscar_obra_reserva_orcamento = "select * from obra_reserva";
                $comando_buscar_obra_reserva_orcamento = Conexao::Obtem()->prepare($instrucao_buscar_obra_reserva_orcamento);
                $comando_buscar_obra_reserva_orcamento->execute();
                $registro_obra_reserva = $comando_buscar_obra_reserva_orcamento->fetchAll(PDO::FETCH_ASSOC);

                if(!empty($registro_obra_reserva))
                    return $registro_obra_reserva;
                else
                    return $registro_obra_reserva = array();
            }
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>