<?php
require("../modelo/Obra.php");

class ObraControladora{
    private $obra;

    public function __construct()
    {
        $this->obra = new Obra();
    }

    public function buscarCodigoObra()
    {
        return $this->obra->buscarCodigoObraCadastro();
    }

    public function cadastrarObra($recebeNomeObra,$recebeNomeComercialObra,$recebeDataCadastroObra,$recebeTipoRegistroObra,
    $recebeEnderecoObra,$recebeNumeroObra,$recebeEnderecoFiscal,$recebeNumeroEnderecoFiscal,$recebeComplementoObra,$recebeBairroObra,$recebeMunicipioObra,$recebeCEPObra,
    $recebeResponsavelObra,$recebeCPFResponsavelObra,$recebeTelefoneResponsavelObra,$recebeCelularResponsavelObra,
    $recebeEmailResponsavelObra,$recebeCNPJObra,$recebeInscricaoEstadualObra,$recebeObservacaoObra)
    {
        $this->obra->setNome_Obra($recebeNomeObra);
        $this->obra->setNome_Comercial_Obra($recebeNomeComercialObra);
        $this->obra->setData_Cadastro_Obra($recebeDataCadastroObra);
        $this->obra->setTipo_Registro_Obra($recebeTipoRegistroObra);
        $this->obra->setEndereco_Obra($recebeEnderecoObra);
        $this->obra->setNumero_Obra($recebeNumeroObra);
        $this->obra->setEndereco_Fiscal($recebeEnderecoFiscal);
        $this->obra->setNumero_Endereco_Fiscal($recebeNumeroEnderecoFiscal);
        $this->obra->setComplemento_Obra($recebeComplementoObra);
        $this->obra->setBairro_Obra($recebeBairroObra);
        $this->obra->setMunicipio_Obra($recebeMunicipioObra);
        $this->obra->setCep_Obra($recebeCEPObra);
        $this->obra->setResponsavel_Obra($recebeResponsavelObra);
        $this->obra->setCpf_Responsavel_Obra($recebeCPFResponsavelObra);
        $this->obra->setTelefone_Responsavel_Obra($recebeTelefoneResponsavelObra);
        $this->obra->setCelular_Responsavel_Obra($recebeCelularResponsavelObra);
        $this->obra->setEmail_Responsavel_Obra($recebeEmailResponsavelObra);
        $this->obra->setCNPJ_Obra($recebeCNPJObra);
        $this->obra->setInscricao_Estadual($recebeInscricaoEstadualObra);
        $this->obra->setObservacoes($recebeObservacaoObra);

        return $this->obra->cadastrarObra();
    }

    public function verificaDuplicidadeRegistroObra($recebeNomeObra)
    {
        $this->obra->setNome_Obra($recebeNomeObra);
        return $this->obra->verificaDuplicidadeRegistroObra();
    }

    public function buscarObraOrcamento($recebeFiltro,$recebeValorFiltro)
    {
        $this->obra->setFiltro_Obra($recebeFiltro);
        $this->obra->setValor_Filtro_Obra($recebeValorFiltro);

        return $this->obra->buscarObraOrcamento();
    }

    public function buscaObraCadastramentoObraReserva($recebe_codigo_obra)
    {
        $this->obra->setCodigo_Obra($recebe_codigo_obra);
        return $this->obra->buscaObraCadastramentoObraReserva();
    }
}
?>