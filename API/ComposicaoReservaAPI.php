<?php
require("../controladora/ComposicaoReservaControladora.php");
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json; charset=UTF-8");

header("Access-Control-Allow-Methods: POST , GET");

$composicao_reserva_controladora = new ComposicaoReservaControladora();
if($_SERVER["REQUEST_METHOD"] === "POST")
{

    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados) {
        echo json_encode(["erro" => "Nenhum dado recebido"]);
        exit;
    }

    $processo_composicao_reserva = $dados["processo_composicao_reserva"] ?? null;

    if ($processo_composicao_reserva === "inserir_composicao_reserva") {

        $registros = $dados["valor_registros_composicao_reserva"] ?? [];

        $resultado = $composicao_reserva_controladora
                        ->cadastrarComposicaoPrincipaisReserva($registros);

        echo json_encode((int)$resultado);
        exit;
    }else if($processo_composicao_reserva === "inserir_composicao_insumo_reserva")
    {
        $recebeDescricaoComposicaoI = $dados["valor_descricao_composicao_insumo"];
        $recebeSUMCI = $dados["valor_sigla_unidade_medida_composicao_insumo"];
        $recebeQuantidadeCI = $dados["valor_quantidade_composicao_insumo"];
        $recebePUCI = $dados["valor_preco_unitario_composicao_insumo"];
        $recebeTotalCI = $dados["valor_total_composicao_insumo"];
        $recebeDataCI = $dados["valor_data_composicao_insumo"];

        $recebeCodigoCI = $dados["valor_codigo_ic"];

        $recebeCodigoServicoRegistrado = $dados["valor_codigo_servico_registrado"];

        $resultadoCadastrarCI = $composicao_reserva_controladora->CadastrarComposicaoReserva($recebeDescricaoComposicaoI,
        $recebeSUMCI,$recebeQuantidadeCI,$recebePUCI,$recebeTotalCI,$recebeDataCI,$recebeCodigoCI,"",$recebeCodigoServicoRegistrado);

        echo json_encode($resultadoCadastrarCI);
    }else if($processo_composicao_reserva === "inserir_composicao_servico_reserva")
    {
        $recebeDescricaoCS = $dados["valor_descricaosc"];
        $recebeSUMSC = $dados["valor_sumsc"];
        $recebeQuantidadeSC = $dados["valor_quantidadesc"];
        $recebePUSC = $dados["valor_pusc"];
        $recebeTotalSC = $dados["valor_totalsc"];

        $recebeCodigoCS = $dados["valor_codigo_sc"];

        $recebeCodigoServicoRegistrado = $dados["valor_codigo_servico_registrado"];

        // $valores_precos = "Preco unitario servico:" .$recebePUSC[0]. " - Total serviço composição:".$recebeTotalSC[0];

        $resultadoCadastroSC = $composicao_reserva_controladora->CadastrarComposicaoReserva($recebeDescricaoCS,$recebeSUMSC,$recebeQuantidadeSC,
        $recebePUSC,$recebeTotalSC,"","",$recebeCodigoCS,$recebeCodigoServicoRegistrado);

        echo json_encode($resultadoCadastroSC);
    }else if($processo_composicao_reserva === "alterar_insumo_especifico_composicao_reserva")
    {
        if($dados["metodo"] === "PUT")
        {
            $recebeCodigoInsumoComposicaoAlterar = $dados["valor_codigo_insumo_composicao_alterar"];
            $recebeCodigoInsumoAlterar = $dados["valor_codigo_insumo_alterar"];
            $recebeQuantidadeInsumoComposicaoAlterar = $dados["valor_quantidade_insumo_composicao_alterar"];
            $recebePrecoUnitarioInsumoComposicaoAlterar = $dados["valor_preco_unitario_insumo_composicao_alterar"];
            $recebeTotalInsumoComposicaoAlterar = $dados["valor_total_insumo_composicao_alterar"];
            $recebeDataInsumoComposicaoAlterar = $dados["valor_data_insumo_composicao_alterar"];

            $resultadoAlterarInsumoComposicao = $composicao_reserva_controladora->AlterarComposicaoInsumoServicoEspecificoReserva(
                $recebeCodigoInsumoComposicaoAlterar,$recebeCodigoInsumoAlterar,"", $recebeQuantidadeInsumoComposicaoAlterar, 
                $recebePrecoUnitarioInsumoComposicaoAlterar,
                $recebeTotalInsumoComposicaoAlterar,$recebeDataInsumoComposicaoAlterar
            );

            echo json_encode($resultadoAlterarInsumoComposicao);
        }
    }else if($processo_composicao_reserva === "alterar_servico_especifico_composicao_reserva")
    {
        if($dados["metodo"] === "PUT")
        {
            $recebeCodigoServicoComposicaoAlterar = $dados["valor_codigo_servico_composicao_alterar"];
            $recebe_codigo_servico_composicao_alterar = $dados["valor_codigo_servico_alterar"];
            $recebeQuantidadeServicoComposicaoAlterar = $dados["valor_quantidade_servico_composicao_alterar"];
            $recebePrecoUnitarioServicoComposicaoAlterar = $dados["valor_preco_unitario_servico_composicao_alterar"];
            $recebeTotalServicoComposicaoAlterar = $dados["valor_total_servico_composicao_alterar"];

            // $resultadoAlterarServicoComposicao = $composicao_controladora->AlterarComposicaoServicoEspecifico($recebeCodigoServicoComposicaoAlterar,$recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,
            // $recebeTotalServicoComposicaoAlterar);

            $resultado_alterar_servico_composicao = $composicao_reserva_controladora->AlterarComposicaoInsumoServicoEspecificoReserva($recebeCodigoServicoComposicaoAlterar,"",
            $recebe_codigo_servico_composicao_alterar,
            $recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,$recebeTotalServicoComposicaoAlterar,"");

            echo json_encode($resultado_alterar_servico_composicao);
        }
    }else if($processo_composicao_reserva === "inserir_composicao_servico_orcamento_reserva")
    {
        $recebe_descricao_composicao_orcamento_servico = $dados["valor_descricao_composicao_orcamento_servico"];
        $recebe_sigla_unidade_medida_composicao_orcamento_servico = $dados["valor_sigla_unidade_medida_composicao_orcamento_servico"];
        $recebe_quantidade_composicao_orcamento_servico = $dados["valor_quantidade_composicao_orcamento_servico"];
        $recebe_preco_unitario_composicao_orcamento_servico = $dados["valor_preco_unitario_composicao_orcamento_servico"];
        $recebe_total_composicao_orcamento_servico = $dados["valor_total_composicao_orcamento_servico"];

        $recebe_codigo_auxiliar_servico_composicao_orcamento = $dados["valor_codigo_servico_auxiliar_composicao_orcamento"];

        $recebe_codigo_servico_composicao_orcamento = $dados["valor_codigo_servico_composicao_orcamento"];

        $resultado_cadastro_composicao_orcamento_servico = $composicao_reserva_controladora->cadastrarComposicaoVindaOrcamentoReserva($recebe_descricao_composicao_orcamento_servico,$recebe_sigla_unidade_medida_composicao_orcamento_servico,
        $recebe_quantidade_composicao_orcamento_servico,$recebe_preco_unitario_composicao_orcamento_servico,$recebe_total_composicao_orcamento_servico
        ,"","",$recebe_codigo_auxiliar_servico_composicao_orcamento,$recebe_codigo_servico_composicao_orcamento);

        echo json_encode($resultado_cadastro_composicao_orcamento_servico);
    }else if($processo_composicao_reserva === "inserir_composicao_insumo_orcamento_reserva")
    {
        $recebe_descricao_composicao_insumo = $dados["valor_descricao_composicao_insumo"];
        $recebe_sigla_unidade_medida_composicao_insumo = $dados["valor_sigla_unidade_medida_composicao_insumo"];
        $recebe_quantidade_composicao_insumo = $dados["valor_quantidade_composicao_insumo"];
        $recebe_preco_unitario_composicao_insumo = $dados["valor_preco_unitario_composicao_insumo"];
        $recebe_total_composicao_insumo = $dados["valor_total_composicao_insumo"];
        $recebe_data_composicao_insumo = $dados["valor_data_composicao_insumo"];

        $recebe_codigo_composicao_insumo = $dados["valor_codigo_ic"];

        $recebe_codigo_servico_composicao_insumo = $dados["valor_codigo_servico_registrado"];

        $resultadoCadastrarComposicaoInsumoReserva = $composicao_reserva_controladora->cadastrarComposicaoVindaOrcamentoReserva($recebe_descricao_composicao_insumo,
        $recebe_sigla_unidade_medida_composicao_insumo,$recebe_quantidade_composicao_insumo,$recebe_preco_unitario_composicao_insumo,
        $recebe_total_composicao_insumo,$recebe_data_composicao_insumo,$recebe_codigo_composicao_insumo,"",$recebe_codigo_servico_composicao_insumo);

        echo json_encode($resultadoCadastrarComposicaoInsumoReserva);
    }

    // $processo_composicao_reserva = $_POST["processo_composicao_reserva"];

    // if($processo_composicao_reserva === "inserir_composicao_reserva")
    // {
    //     $recebe_registros_composicao_reserva = $_POST["valor_registros_composicao_reserva"];

    //     $resultado_cadastrar_composicao_reserva = $composicao_reserva_controladora->cadastrarComposicaoPrincipaisReserva($recebe_registros_composicao_reserva);

    //     echo json_encode($resultado_cadastrar_composicao_reserva);
    // }else if($processo_composicao_reserva === "inserir_composicao_insumo_orcamento_reserva")
    // {
    //     $recebe_descricao_composicao_insumo = $_POST["valor_descricao_composicao_insumo"];
    //     $recebe_sigla_unidade_medida_composicao_insumo = $_POST["valor_sigla_unidade_medida_composicao_insumo"];
    //     $recebe_quantidade_composicao_insumo = $_POST["valor_quantidade_composicao_insumo"];
    //     $recebe_preco_unitario_composicao_insumo = $_POST["valor_preco_unitario_composicao_insumo"];
    //     $recebe_total_composicao_insumo = $_POST["valor_total_composicao_insumo"];
    //     $recebe_data_composicao_insumo = $_POST["valor_data_composicao_insumo"];

    //     $recebe_codigo_composicao_insumo = $_POST["valor_codigo_ic"];

    //     $recebe_codigo_servico_composicao_insumo = $_POST["valor_codigo_servico_registrado"];

    //     $resultadoCadastrarComposicaoInsumoReserva = $composicao_reserva_controladora->cadastrarComposicaoVindaOrcamentoReserva($recebe_descricao_composicao_insumo,
    //     $recebe_sigla_unidade_medida_composicao_insumo,$recebe_quantidade_composicao_insumo,$recebe_preco_unitario_composicao_insumo,
    //     $recebe_total_composicao_insumo,$recebe_data_composicao_insumo,$recebe_codigo_composicao_insumo,"",$recebe_codigo_servico_composicao_insumo);

    //     echo json_encode($resultadoCadastrarComposicaoInsumoReserva);
    // }else if($processo_composicao_reserva === "inserir_composicao_servico_orcamento_reserva")
    // {
    //     $recebe_descricao_composicao_orcamento_servico = $_POST["valor_descricao_composicao_orcamento_servico"];
    //     $recebe_sigla_unidade_medida_composicao_orcamento_servico = $_POST["valor_sigla_unidade_medida_composicao_orcamento_servico"];
    //     $recebe_quantidade_composicao_orcamento_servico = $_POST["valor_quantidade_composicao_orcamento_servico"];
    //     $recebe_preco_unitario_composicao_orcamento_servico = $_POST["valor_preco_unitario_composicao_orcamento_servico"];
    //     $recebe_total_composicao_orcamento_servico = $_POST["valor_total_composicao_orcamento_servico"];

    //     $recebe_codigo_auxiliar_servico_composicao_orcamento = $_POST["valor_codigo_servico_auxiliar_composicao_orcamento"];

    //     $recebe_codigo_servico_composicao_orcamento = $_POST["valor_codigo_servico_composicao_orcamento"];

    //     $resultado_cadastro_composicao_orcamento_servico = $composicao_reserva_controladora->cadastrarComposicaoVindaOrcamentoReserva($recebe_descricao_composicao_orcamento_servico,$recebe_sigla_unidade_medida_composicao_orcamento_servico,
    //     $recebe_quantidade_composicao_orcamento_servico,$recebe_preco_unitario_composicao_orcamento_servico,$recebe_total_composicao_orcamento_servico
    //     ,"","",$recebe_codigo_auxiliar_servico_composicao_orcamento,$recebe_codigo_servico_composicao_orcamento);

    //     echo json_encode($resultado_cadastro_composicao_orcamento_servico);
    // }else if($processo_composicao_reserva === "alterar_insumo_especifico_composicao_reserva")
    // {
    //     if($_POST["metodo"] === "PUT")
    //     {
    //         $recebeCodigoInsumoComposicaoAlterar = $_POST["valor_codigo_insumo_composicao_alterar"];
    //         $recebeCodigoInsumoAlterar = $_POST["valor_codigo_insumo_alterar"];
    //         $recebeQuantidadeInsumoComposicaoAlterar = $_POST["valor_quantidade_insumo_composicao_alterar"];
    //         $recebePrecoUnitarioInsumoComposicaoAlterar = $_POST["valor_preco_unitario_insumo_composicao_alterar"];
    //         $recebeTotalInsumoComposicaoAlterar = $_POST["valor_total_insumo_composicao_alterar"];
    //         $recebeDataInsumoComposicaoAlterar = $_POST["valor_data_insumo_composicao_alterar"];

    //         $resultadoAlterarInsumoComposicao = $composicao_reserva_controladora->AlterarComposicaoInsumoServicoEspecificoReserva(
    //             $recebeCodigoInsumoComposicaoAlterar,$recebeCodigoInsumoAlterar,"", $recebeQuantidadeInsumoComposicaoAlterar, $recebePrecoUnitarioInsumoComposicaoAlterar,
    //             $recebeTotalInsumoComposicaoAlterar,$recebeDataInsumoComposicaoAlterar
    //         );

    //         echo json_encode($resultadoAlterarInsumoComposicao);
    //     }
    // }else if($processo_composicao_reserva === "alterar_servico_especifico_composicao_reserva")
    // {
    //     if($_POST["metodo"] === "PUT")
    //     {
    //         $recebeCodigoServicoComposicaoAlterar = $_POST["valor_codigo_servico_composicao_alterar"];
    //         $recebe_codigo_servico_composicao_alterar = $_POST["valor_codigo_servico_alterar"];
    //         $recebeQuantidadeServicoComposicaoAlterar = $_POST["valor_quantidade_servico_composicao_alterar"];
    //         $recebePrecoUnitarioServicoComposicaoAlterar = $_POST["valor_preco_unitario_servico_composicao_alterar"];
    //         $recebeTotalServicoComposicaoAlterar = $_POST["valor_total_servico_composicao_alterar"];

    //         // $resultadoAlterarServicoComposicao = $composicao_controladora->AlterarComposicaoServicoEspecifico($recebeCodigoServicoComposicaoAlterar,$recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,
    //         // $recebeTotalServicoComposicaoAlterar);

    //         $resultado_alterar_servico_composicao = $composicao_reserva_controladora->AlterarComposicaoInsumoServicoEspecificoReserva($recebeCodigoServicoComposicaoAlterar,"",$recebe_codigo_servico_composicao_alterar,
    //         $recebeQuantidadeServicoComposicaoAlterar,$recebePrecoUnitarioServicoComposicaoAlterar,$recebeTotalServicoComposicaoAlterar,"");

    //         echo json_encode($resultado_alterar_servico_composicao);
    //     }
    // }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_composicao_reserva = $_GET["processo_composicao_reserva"];

    if($processo_composicao_reserva === "buscar_composicao_reserva")
    {
        $resultado_buscar_composicao_reserva = $composicao_reserva_controladora->buscarRegistrosIguaisComposicaoPrincipais();
        echo json_encode($resultado_buscar_composicao_reserva);
    }else if($processo_composicao_reserva === "buscar_composicao_insumo_servico_reserva_alteracao")
    {
        $recebe_codigo_servico_composicao_reserva_alteracao = $_GET["valor_codigo_busca_insumo_servico_reserva_alteracao"];

        $resultado_busca_composicao_insumo_servico_reserva_alteracao = $composicao_reserva_controladora->BuscarInsumosServicosComposicaoReserva($recebe_codigo_servico_composicao_reserva_alteracao);

        echo json_encode($resultado_busca_composicao_insumo_servico_reserva_alteracao);
    }else if($processo_composicao_reserva === "buscar_composicao_especifica_alteracao_reserva")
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

        $resultadoBuscaComposicaoAlteracao = 
        $composicao_reserva_controladora->BuscaComposicaoAlteracaoReserva($recebeCodigoComposicaoAlteracao,$recebeCodigoInsumoComposicaoAlteracao,
        $recebeCodigoServicoComposicaoAlteracao);

        echo json_encode($resultadoBuscaComposicaoAlteracao);
    }else if($processo_composicao_reserva === "buscar_visualizar_registros_de_outra_composicao_reserva")
    {
        $recebeCodigoVisualizarDetalhesComposicao = $_GET["valor_codigo_busca_detalhes_composicao_especifica"];

        $resultadoVisualizarDetalhesComposicao =
         $composicao_reserva_controladora->BuscarServicoVisualizarRegistrosDeOutraComposicaoReserva($recebeCodigoVisualizarDetalhesComposicao);

        echo json_encode($resultadoVisualizarDetalhesComposicao);
    }
}else if($_SERVER["REQUEST_METHOD"] === "DELETE")
{
    $dados_composicao_excluir = json_decode(file_get_contents("php://input", true));

    if($dados_composicao_excluir->processo_composicao_reserva === "excluir_composicao_reserva")
    {
        $resultadoExcluirComposicao = $composicao_reserva_controladora->ExcluirComposicaoEspecificoReserva($dados_composicao_excluir->valor_codigo_composicao_excluir);

        echo json_encode($resultadoExcluirComposicao);
    }
}
?>