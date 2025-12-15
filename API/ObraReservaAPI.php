<?php

require("../controladora/ObraReservaControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$obra_reserva_controladora = new ObraReservaControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_obra_reserva = $_POST["processo_obra_reserva"];
    if($processo_obra_reserva === "inserir_obra_reserva")
    {
        $recebe_nome_obra_reserva = $_POST["valor_nome_obra_reserva"];
        $recebe_nome_comercial_obra_reserva = $_POST["valor_nome_comercial_obra_reserva"];
        $recebe_data_cadastro_obra_reserva = $_POST["valor_data_cadastro_obra_reserva"];
        $recebe_tipo_registro_obra_reserva = $_POST["valor_tipo_registro_obra_reserva"];
        $recebe_endereco_obra_reserva = $_POST["valor_endereco_obra_reserva"];
        $recebe_numero_obra_reserva = $_POST["valor_numero_obra_reserva"];
        $recebe_endereco_fiscal_obra_reserva = $_POST["valor_endereco_fiscal_obra_reserva"];
        $recebe_numero_endereco_fiscal_obra_reserva = $_POST["valor_numero_endereco_fiscal_obra_reserva"];
        $recebe_complemento_obra_reserva = $_POST["valor_complemento_obra_reserva"];
        $recebe_bairro_obra_reserva = $_POST["valor_bairro_obra_reserva"];
        $recebe_municipio_obra_reserva = $_POST["valor_municipio_obra_reserva"];
        $recebe_cep_endereco_obra_reserva = $_POST["valor_cep_endereco_obra_reserva"];
        $recebe_contato_responsavel_obra_reserva = $_POST["valor_contato_responsavel_obra_reserva"];
        $recebe_cpf_responsavel_obra_reserva = $_POST["valor_cpf_responsavel_obra_reserva"];
        $recebe_telefone_responsavel_obra_reserva = $_POST["valor_telefone_responsavel_obra_reserva"];
        $recebe_celular_responsavel_obra_reserva = $_POST["valor_celular_responsavel_obra_reserva"];
        $recebe_email_responsavel_obra_reserva = $_POST["valor_email_responsavel_obra_reserva"];
        $recebe_cnpj_obra_reserva = $_POST["valor_cnpj_obra_reserva"];
        $recebe_inscricao_estadual_obra_reserva = $_POST["valor_inscricao_estadual_obra_reserva"];
        $recebe_observacao_obra_reserva = $_POST["valor_observacao_obra_reserva"];

        // $valores = "Nome:".$recebe_nome_obra_reserva."-Nome comercial:".$recebe_nome_comercial_obra_reserva."-Data cadastro:".$recebe_data_cadastro_obra_reserva."-Tipo registro:".$recebe_tipo_registro_obra_reserva."-Endereço obra:".$recebe_endereco_obra_reserva.
        // "-Numero obra:".$recebe_numero_obra_reserva."-Endereço fiscal:".$recebe_endereco_fiscal_obra_reserva."-Numero endereço fiscal:".$recebe_numero_endereco_fiscal_obra_reserva."-Complemento:".$recebe_complemento_obra_reserva.
        // "-Bairro obra:".$recebe_bairro_obra_reserva."-Municipio:".$recebe_municipio_obra_reserva."-Cep endereço:".$recebe_cep_endereco_obra_reserva."-Contato responsavel:".$recebe_contato_responsavel_obra_reserva."-CPF responsavel:".$recebe_cpf_responsavel_obra_reserva.
        // "-Telefone responsavel:".$recebe_telefone_responsavel_obra_reserva."-Celular responsavel:".$recebe_celular_responsavel_obra_reserva."-Email responsavel:".$recebe_email_responsavel_obra_reserva."-CNPJ Obra:".$recebe_cnpj_obra_reserva.
        // "-Inscricao estadual:".$recebe_inscricao_estadual_obra_reserva."-Observacao:".$recebe_observacao_obra_reserva;

        // echo json_encode($valores);

        if(!empty($recebe_nome_obra_reserva) && !empty($recebe_nome_comercial_obra_reserva) && !empty($recebe_data_cadastro_obra_reserva) && !empty($recebe_tipo_registro_obra_reserva) && !empty($recebe_endereco_obra_reserva)
        && !empty($recebe_numero_obra_reserva) && !empty($recebe_endereco_fiscal_obra_reserva) && !empty($recebe_numero_endereco_fiscal_obra_reserva) && !empty($recebe_complemento_obra_reserva) && !empty($recebe_bairro_obra_reserva)
        && !empty($recebe_municipio_obra_reserva) && !empty($recebe_cep_endereco_obra_reserva) && !empty($recebe_contato_responsavel_obra_reserva) && !empty($recebe_cpf_responsavel_obra_reserva) && !empty($recebe_telefone_responsavel_obra_reserva)
        && !empty($recebe_celular_responsavel_obra_reserva) && !empty($recebe_email_responsavel_obra_reserva) && !empty($recebe_cnpj_obra_reserva) && !empty($recebe_inscricao_estadual_obra_reserva) && !empty($recebe_observacao_obra_reserva))
        {
            $resultado_verifica_duplicidade_registro_obra_reserva = $obra_reserva_controladora->verificaDuplicidadeRegistroObraResrva($recebe_nome_obra_reserva);

            if($resultado_verifica_duplicidade_registro_obra_reserva === "nao localizado")
            {
                $resultado_cadastrar_obra_reserva = $obra_reserva_controladora->cadastrarObraReserva($recebe_nome_obra_reserva,$recebe_nome_comercial_obra_reserva,$recebe_data_cadastro_obra_reserva,$recebe_tipo_registro_obra_reserva,
                $recebe_endereco_obra_reserva,$recebe_nome_obra_reserva,$recebe_endereco_fiscal_obra_reserva,$recebe_numero_endereco_fiscal_obra_reserva,$recebe_complemento_obra_reserva,$recebe_bairro_obra_reserva,$recebe_municipio_obra_reserva,
                $recebe_cep_endereco_obra_reserva,$recebe_contato_responsavel_obra_reserva,$recebe_cpf_responsavel_obra_reserva,$recebe_telefone_responsavel_obra_reserva,$recebe_celular_responsavel_obra_reserva,$recebe_email_responsavel_obra_reserva,
                $recebe_cnpj_obra_reserva,$recebe_inscricao_estadual_obra_reserva,$recebe_observacao_obra_reserva);

                echo json_encode($resultado_cadastrar_obra_reserva);
            }else{
                echo json_encode("Obra reserva já cadastrada");
            }
        }else{
            echo json_encode("Favor verificar o dados para cadastramento da obra reserva");
        }
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET"){
    $processo_obra_reserva = $_GET["processo_obra_reserva"];
    if($processo_obra_reserva === "buscar_obra_orcamento")
    {
        $recebe_filtro_obra_reserva = $_GET[""];

        $recebe_valor_filtro_obra_reserva = $_GET[""];

        if(!empty($recebe_filtro_obra_reserva) && !empty($recebe_valor_filtro_obra_reserva))
        {
            $resultado_buscar_obra_reserva_orcamento = $obra_reserva_controladora->buscarObraReservaOrcamento($recebe_filtro_obra_reserva,$recebe_valor_filtro_obra_reserva);
            echo json_encode($resultado_buscar_obra_reserva_orcamento);
        }else{
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }
}
?>