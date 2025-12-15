<?php 
require("../modelo/ObraReserva.php");
class ObraReservaControladora{
    private $obra_reserva;

    public function __construct()
    {
        $this->obra_reserva = new ObraReserva();
    }

    public function cadastrarObraReserva($recebe_nome_obra_reserva,$recebe_nome_comercial_obra_reserva,$recebe_data_cadastro_obra_reserva,
    $recebe_tipo_registro_obra_reserva,$recebe_endereco_obra_reserva,$recebe_numero_obra_reserva,$recebe_endereco_fiscal_reserva,
    $recebe_numero_endereco_fiscal_reserva,$recebe_complemento_obra_reserva,$recebe_bairro_obra_reserva,$recebe_municipio_obra_reserva,
    $recebe_cep_obra_reserva,$recebe_responsavel_obra_reserva,$recebe_cpf_responsavel_obra_reserva,$recebe_telefone_responsavel_obra_reserva,
    $recebe_celular_responsavel_obra_reserva,$recebe_email_responsavel_obra_reserva,$recebe_cnpj_obra_reserva,$recebe_inscricao_estadual_reserva,
    $recebe_observacoes_reserva)
    {
        $this->obra_reserva->setNome_Obra_Reserva($recebe_nome_obra_reserva);
        $this->obra_reserva->setNome_Comercial_Obra_Reserva($recebe_nome_comercial_obra_reserva);
        $this->obra_reserva->setData_Cadastro_Obra_Reserva($recebe_data_cadastro_obra_reserva);
        $this->obra_reserva->setTipo_Registro_Obra_Reserva($recebe_tipo_registro_obra_reserva);
        $this->obra_reserva->setEndereco_Obra_Reserva($recebe_endereco_obra_reserva);
        $this->obra_reserva->setNumero_Obra_Reserva($recebe_numero_obra_reserva);
        $this->obra_reserva->setEndereco_Fiscal_Reserva($recebe_endereco_fiscal_reserva);
        $this->obra_reserva->setNumero_Endereco_Fiscal_Reserva($recebe_numero_endereco_fiscal_reserva);
        $this->obra_reserva->setComplemento_Obra_Reserva($recebe_complemento_obra_reserva);
        $this->obra_reserva->setBairro_Obra_Reserva($recebe_bairro_obra_reserva);
        $this->obra_reserva->setMunicipio_Obra_Reserva($recebe_municipio_obra_reserva);
        $this->obra_reserva->setCep_Obra_Reserva($recebe_cep_obra_reserva);
        $this->obra_reserva->setResponsavel_Obra_Reserva($recebe_responsavel_obra_reserva);
        $this->obra_reserva->setCpf_Responsavel_Obra_Reserva($recebe_cpf_responsavel_obra_reserva);
        $this->obra_reserva->setTelefone_Responsavel_Obra_Reserva($recebe_telefone_responsavel_obra_reserva);
        $this->obra_reserva->setCelular_Responsavel_Obra_Reserva($recebe_celular_responsavel_obra_reserva);
        $this->obra_reserva->setEmail_Responsavel_Obra_Reserva($recebe_email_responsavel_obra_reserva);
        $this->obra_reserva->setCNPJ_Obra_Reserva($recebe_cnpj_obra_reserva);
        $this->obra_reserva->setInscricao_Estadual_Reserva($recebe_inscricao_estadual_reserva);
        $this->obra_reserva->setObservacoes_Reserva($recebe_observacoes_reserva);
        return $this->obra_reserva->cadastrarObraReserva();
    }

    public function verificaDuplicidadeRegistroObraResrva($recebe_nome_obra_reserva)
    {
        $this->obra_reserva->setNome_Obra_Reserva($recebe_nome_obra_reserva);
        return $this->obra_reserva->verificaDuplicidadeRegistroObraReserva();
    }

    public function buscarObraReservaOrcamento($recebe_filtro_obra_reserva,$recebe_valor_filtro_obra_reserva)
    {
        $this->obra_reserva->setFiltro_Obra_Reserva($recebe_filtro_obra_reserva);
        $this->obra_reserva->setValor_Filtro_Obra_Reserva($recebe_valor_filtro_obra_reserva);
        return $this->obra_reserva->busca_obra_reserva_orcamento();
    }
}
?>