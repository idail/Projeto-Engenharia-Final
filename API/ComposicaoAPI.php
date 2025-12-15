<?php
//é importado a classe insumoscontroladora.php
require("../controladora/ComposicaoControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$composicao_controladora = new ComposicaoControladora();

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $recebeProcessoComposicao = $_POST["processo_composicao"];

    if($recebeProcessoComposicao === "inserir_composicao_insumo")
    {
        $recebeDescricaoComposicaoI = $_POST["valor_descricao_composicao_insumo"];
        $recebeSUMCI = $_POST["valor_sigla_unidade_medida_composicao_insumo"];
        $recebeQuantidadeCI = $_POST["valor_quantidade_composicao_insumo"];
        $recebePUCI = $_POST["valor_preco_unitario_composicao_insumo"];
        $recebeTotalCI = $_POST["valor_total_composicao_insumo"];
        $recebeDataCI = $_POST["valor_data_composicao_insumo"];

        $recebeCodigoCI = $_POST["valor_codigo_ic"];

        $recebeCodigoServicoRegistrado = $_POST["valor_codigo_servico_registrado"];

        $resultadoCadastrarCI = $composicao_controladora->CadastrarComposicao($recebeDescricaoComposicaoI,
        $recebeSUMCI,$recebeQuantidadeCI,$recebePUCI,$recebeTotalCI,$recebeDataCI,$recebeCodigoCI,"",$recebeCodigoServicoRegistrado);

        echo json_encode($resultadoCadastrarCI);
        
    }else if($recebeProcessoComposicao === "inserir_composicao_servico")
    {
        $recebeDescricaoCS = $_POST["valor_descricaosc"];
        $recebeSUMSC = $_POST["valor_sumsc"];
        $recebeQuantidadeSC = $_POST["valor_quantidadesc"];
        $recebePUSC = $_POST["valor_pusc"];
        $recebeTotalSC = $_POST["valor_totalsc"];

        $recebeCodigoCS = $_POST["valor_codigo_sc"];

        $recebeCodigoServicoRegistrado = $_POST["valor_codigo_servico_registrado"];

        // $valores_precos = "Preco unitario servico:" .$recebePUSC[0]. " - Total serviço composição:".$recebeTotalSC[0];

        $resultadoCadastroSC = $composicao_controladora->CadastrarComposicao($recebeDescricaoCS,$recebeSUMSC,$recebeQuantidadeSC,
        $recebePUSC,$recebeTotalSC,"","",$recebeCodigoCS,$recebeCodigoServicoRegistrado);

        echo json_encode($resultadoCadastroSC);
    }else if($recebeProcessoComposicao === "alterar_insumo_especifico_composicao")
    {
        if($_POST["metodo"] === "PUT")
        {
            $recebeCodigoInsumoComposicaoAlterar = $_POST["valor_codigo_insumo_composicao_alterar"];
            $recebeCodigoInsumoAlterar = $_POST["valor_codigo_insumo_alterar"];
            $recebeQuantidadeInsumoComposicaoAlterar = $_POST["valor_quantidade_insumo_composicao_alterar"];
            $recebePrecoUnitarioInsumoComposicaoAlterar = $_POST["valor_preco_unitario_insumo_composicao_alterar"];
            $recebeTotalInsumoComposicaoAlterar = $_POST["valor_total_insumo_composicao_alterar"];
            $recebeDataInsumoComposicaoAlterar = $_POST["valor_data_insumo_composicao_alterar"];

            $resultadoAlterarInsumoComposicao = $composicao_controladora->AlterarComposicaoInsumoServicoEspecifico(
                $recebeCodigoInsumoComposicaoAlterar,$recebeCodigoInsumoAlterar,"", $recebeQuantidadeInsumoComposicaoAlterar, $recebePrecoUnitarioInsumoComposicaoAlterar,
                $recebeTotalInsumoComposicaoAlterar,$recebeDataInsumoComposicaoAlterar
            );

            echo json_encode($resultadoAlterarInsumoComposicao);
        }
    }else if($recebeProcessoComposicao === "alterar_servico_especifico_composicao")
    {
        if($_POST["metodo"] === "PUT")
        {
            $recebeCodigoServicoComposicaoAlterar = $_POST["valor_codigo_servico_composicao_alterar"];
            $recebe_codigo_servico_composicao_alterar = $_POST["valor_codigo_servico_alterar"];
            $recebeQuantidadeServicoComposicaoAlterar = $_POST["valor_quantidade_servico_composicao_alterar"];
            $recebePrecoUnitarioServicoComposicaoAlterar = $_POST["valor_preco_unitario_servico_composicao_alterar"];
            $recebeTotalServicoComposicaoAlterar = $_POST["valor_total_servico_composicao_alterar"];

            // $resultadoAlterarServicoComposicao = $composicao_controladora->AlterarComposicaoServicoEspecifico($recebeCodigoServicoComposicaoAlterar,$recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,
            // $recebeTotalServicoComposicaoAlterar);

            $resultado_alterar_servico_composicao = $composicao_controladora->AlterarComposicaoInsumoServicoEspecifico($recebeCodigoServicoComposicaoAlterar,"",$recebe_codigo_servico_composicao_alterar,
            $recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,$recebeTotalServicoComposicaoAlterar,"");

            echo json_encode($resultado_alterar_servico_composicao);
        }
    }else if($recebeProcessoComposicao === "inserir_composicao_insumo_sem_array")
    {
        $recebe_descricao_composicao_insumo = $_POST["valor_descricao_composicao_insumo"];
        $recebe_sigla_unidade_medida_composicao_insumo = $_POST["valor_sigla_unidade_medida_composicao_insumo"];
        $recebe_quantidade_composicao_insumo = $_POST["valor_quantidade_composicao_insumo"];
        $recebe_preco_unitario_composicao_insumo = $_POST["valor_preco_unitario_composicao_insumo"];
        $recebe_total_composicao_insumo = $_POST["valor_total_composicao_insumo"];
        $recebe_data_composicao_insumo = $_POST["valor_data_composicao_insumo"];

        $recebe_codigo_composicao_insumo = $_POST["valor_codigo_ic"];

        $recebe_codigo_servico_composicao_insumo = $_POST["valor_codigo_servico_registrado"];

        $resultadoCadastrarCI = $composicao_controladora->cadastrarComposicaoVindaOrcamento($recebe_descricao_composicao_insumo,
        $recebe_sigla_unidade_medida_composicao_insumo,$recebe_quantidade_composicao_insumo,$recebe_preco_unitario_composicao_insumo,
        $recebe_total_composicao_insumo,$recebe_data_composicao_insumo,$recebe_codigo_composicao_insumo,"",$recebe_codigo_servico_composicao_insumo);

        echo json_encode($resultadoCadastrarCI);
    }else if($recebeProcessoComposicao === "inserir_composicao_servico_sem_array")
    {
        $recebe_descricao_composicao_orcamento_servico = $_POST["valor_descricao_composicao_orcamento_servico"];
        $recebe_sigla_unidade_medida_composicao_orcamento_servico = $_POST["valor_sigla_unidade_medida_composicao_orcamento_servico"];
        $recebe_quantidade_composicao_orcamento_servico = $_POST["valor_quantidade_composicao_orcamento_servico"];
        $recebe_preco_unitario_composicao_orcamento_servico = $_POST["valor_preco_unitario_composicao_orcamento_servico"];
        $recebe_total_composicao_orcamento_servico = $_POST["valor_total_composicao_orcamento_servico"];

        $recebe_codigo_auxiliar_servico_composicao_orcamento = $_POST["valor_codigo_servico_auxiliar_composicao_orcamento"];

        $recebe_codigo_servico_composicao_orcamento = $_POST["valor_codigo_servico_composicao_orcamento"];

        $resultado_cadastro_composicao_orcamento_servico = $composicao_controladora->cadastrarComposicaoVindaOrcamento($recebe_descricao_composicao_orcamento_servico,$recebe_sigla_unidade_medida_composicao_orcamento_servico,
        $recebe_quantidade_composicao_orcamento_servico,$recebe_preco_unitario_composicao_orcamento_servico,$recebe_total_composicao_orcamento_servico
        ,"","",$recebe_codigo_auxiliar_servico_composicao_orcamento,$recebe_codigo_servico_composicao_orcamento);

        echo json_encode($resultado_cadastro_composicao_orcamento_servico);
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $recebeProcessoComposicao = $_GET["processo_composicao"];

    if($recebeProcessoComposicao === "BuscarComposicaoInsumosServicosAlteracao")
    {
        $recebeCodigoServicosFormularioAlteracao = $_GET["valor_codigo_busca_insumos_servicos_alteracao"];

        $resultadoBuscaInsumosServicosComposicaoAlteracao = $composicao_controladora->BuscarInsumosServicosComposicao($recebeCodigoServicosFormularioAlteracao);

        echo json_encode($resultadoBuscaInsumosServicosComposicaoAlteracao);
    }else if($recebeProcessoComposicao === "BuscarComposicaoEspecificaAlteracao")
    {
        $recebeCodigoComposicaoAlteracao = $_GET["valor_codigo_composicao_alteracao"];

        $recebeCodigoInsumoComposicaoAlteracao = "";
        $recebeCodigoServicoComposicaoAlteracao = "";

        if(!empty($_GET["valor_codigo_composicao_insumo_composicao"]))
        {
            $recebeCodigoInsumoComposicaoAlteracao = $_GET["valor_codigo_composicao_insumo_composicao"];
        }else if(!empty($_GET["valor_codigo_composicao_servico_composicao"])){
            $recebeCodigoServicoComposicaoAlteracao = $_GET["valor_codigo_composicao_servico_composicao"];
        }

        $resultadoBuscaComposicaoAlteracao = $composicao_controladora->BuscaComposicaoAlteracao($recebeCodigoComposicaoAlteracao,$recebeCodigoInsumoComposicaoAlteracao,
    $recebeCodigoServicoComposicaoAlteracao);

        echo json_encode($resultadoBuscaComposicaoAlteracao);
    }else if($recebeProcessoComposicao === "BuscarVisualizarDetalhesComposicao")
    {
        $recebeCodigoVisualizarDetalhesComposicao = $_GET["valor_codigo_busca_detalhes_composicao_especifica"];

        $resultadoVisualizarDetalhesComposicao = $composicao_controladora->BuscarServicoVisualizarRegistrosDeOutraComposicao($recebeCodigoVisualizarDetalhesComposicao);

        echo json_encode($resultadoVisualizarDetalhesComposicao);
    }else if($recebeProcessoComposicao === "buscar_composicao_cadastramento_composicao_reserva")
    {
        $resultado_busca_composicao_cadastramento_composicao_reserva = $composicao_controladora->buscarComposicaoPrincipaisCadastramentoComposicaoPrincipaisReserva();
        echo json_encode($resultado_busca_composicao_cadastramento_composicao_reserva);
    }
}else if($_SERVER["REQUEST_METHOD"] === "DELETE")
{
    $dados_composicao_excluir = json_decode(file_get_contents("php://input", true));

    if($dados_composicao_excluir->processo_composicao === "excluir_composicao")
    {
        $resultadoExcluirComposicao = $composicao_controladora->ExcluirComposicaoEspecifico($dados_composicao_excluir->valor_codigo_composicao_excluir);

        echo json_encode($resultadoExcluirComposicao);
    }
}
?>