<?php

require("../controladora/ObraControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$obra_controladora = new ObraControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_obra = $_POST["processo_obras"];
    if($processo_obra === "inserir_obras")
    {
        $recebeNomeObra = $_POST["valor_nomeObra"];
        $recebeNomeComercialObra = $_POST["valor_nomeComercialObra"];
        $recebeDataCadastroObra = $_POST["valor_dataCadastroObra"];
        $recebeTipoRegistroObra = $_POST["valor_tipoRegistroObra"];
        $recebeEnderecoObra = $_POST["valor_enderecoObra"];
        $recebeNumeroObra = $_POST["valor_numeroObra"];
        $recebeEnderecoFiscal = $_POST["valor_enderecoFiscal"];
        $recebeNumeroEnderecoFiscal = $_POST["valor_numeroenderecoFiscal"];
        $recebeComplementoObra = $_POST["valor_complementoObra"];
        $recebeBairroObra = $_POST["valor_bairroObra"];
        $recebeMunicipioObra = $_POST["valor_municipioObra"];
        $recebeCEPEnderecoObra = $_POST["valor_cepEnderecoObra"];
        $recebeContatoResponsavelObra = $_POST["valor_contatoResponsavelObra"];
        $recebeCPFResponsavelObra = $_POST["valor_cpfResponsavelObra"];
        $recebeTelefoneResponsavelObra = $_POST["valor_telefoneResponsavelObra"];
        $recebeCelularResponsavelObra = $_POST["valor_celularResponsavelObra"];
        $recebeEmailResponsavelObra = $_POST["valor_emailResponsavelObra"];
        $recebeCNPJObra = $_POST["valor_cnpjObra"];
        $recebeInscricaoEstualObra = $_POST["valor_inscricaoEstadualObra"];
        $recebeObservacaoObra = $_POST["valor_observacaoObra"];

        if(!empty($recebeNomeObra) && !empty($recebeNomeComercialObra) && !empty($recebeDataCadastroObra) && !empty($recebeTipoRegistroObra)
        && !empty($recebeEnderecoObra) && !empty($recebeNumeroObra) && !empty($recebeEnderecoFiscal) && !empty($recebeNumeroEnderecoFiscal) && !empty($recebeComplementoObra) && !empty($recebeBairroObra)
        && !empty($recebeMunicipioObra) && !empty($recebeCEPEnderecoObra) && !empty($recebeContatoResponsavelObra) && !empty($recebeCPFResponsavelObra)
        && !empty($recebeTelefoneResponsavelObra) && !empty($recebeCelularResponsavelObra) && !empty($recebeEmailResponsavelObra)
        && !empty($recebeCNPJObra) && !empty($recebeInscricaoEstualObra) && !empty($recebeObservacaoObra))
        {
            $resultadoVerificaDuplicidadeRegistroObra = $obra_controladora->verificaDuplicidadeRegistroObra($recebeNomeObra);
            
            if($resultadoVerificaDuplicidadeRegistroObra === "nao localizado")
            {
                $resultadoCadastroObra = $obra_controladora->cadastrarObra($recebeNomeObra,$recebeNomeComercialObra,$recebeDataCadastroObra,$recebeTipoRegistroObra,$recebeEnderecoObra,$recebeNumeroObra,
                $recebeEnderecoFiscal,$recebeNumeroEnderecoFiscal,$recebeComplementoObra,$recebeBairroObra,$recebeMunicipioObra,$recebeCEPEnderecoObra,$recebeContatoResponsavelObra,$recebeCPFResponsavelObra,
                $recebeTelefoneResponsavelObra,$recebeCelularResponsavelObra,$recebeEmailResponsavelObra,$recebeCNPJObra,$recebeInscricaoEstualObra,$recebeObservacaoObra);

                echo json_encode($resultadoCadastroObra);
            }else{
                echo json_encode("Obra já cadastrada");
            }
        }else{
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
        
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_obra = $_GET["processo_obra"];

    if($processo_obra === "BuscarCodigoObraCadastro")
    {
        $resultadoBuscaCodigoObraCadastro = $obra_controladora->buscarCodigoObra();
        echo json_encode($resultadoBuscaCodigoObraCadastro);
    }else if($processo_obra === "BuscarObraOrcamento")
    {
        $recebeFiltro = $_GET["valor_FiltroBuscaObraOrcamento"];
        $recebeValorFiltro = $_GET["valor_ValorFiltroBuscaObraOrcamento"];

        if(!empty($recebeFiltro) && !empty($recebeValorFiltro))
        {
            $resultadoBuscaObraOrcamento = $obra_controladora->buscarObraOrcamento($recebeFiltro,$recebeValorFiltro);

            echo json_encode($resultadoBuscaObraOrcamento);
        }else{
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }else if($processo_obra === "buscar_obra_cadastramento_obra_reserva")
    {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $resultado_busca_obra_cadastramento_obra_reserva = $obra_controladora->buscaObraCadastramentoObraReserva($recebe_codigo_obra);

        echo json_encode($resultado_busca_obra_cadastramento_obra_reserva);
    }
}
?>