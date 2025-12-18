<?php
require("../controladora/ServicoReservaControladora.php");
header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$servico_reserva_controladora = new ServicoReservaControladora();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // $processo_servico_reserva = $_POST["processo_servico_reserva"];

    // RECEBE JSON BRUTO DO AJAX
    $dados = json_decode(file_get_contents("php://input"), true);

    // VALIDA SE RECEBEU O JSON
    if (!$dados) {
        echo json_encode(["erro" => "Nenhum dado recebido"]);
        exit;
    }

    // PEGA O PARÂMETRO DO PROCESSO
    $processo_servico_reserva = $dados["processo_servico_reserva"] ?? null;

    if ($processo_servico_reserva === "inserir_servico_reserva") {

        // RECEBE OS 5 MIL REGISTROS AQUI
        $recebe_registros_servico_reserva = $dados["valor_registros_servico_reserva"] ?? [];

        $resultado = $servico_reserva_controladora
            ->cadastrarServicoPrincipaisReserva($recebe_registros_servico_reserva);

        echo json_encode((int)$resultado);
        exit;
    } else if ($processo_servico_reserva === "inserir_servico_reserva_do_orcamento") {
        $recebeCodigoTabelaServicos = $dados["valor_NumeroTS"];

        $recebeNomeTabelaServicos = $dados["valor_NomeTS"];

        $recebeDescricaoServicos = $dados["valor_DS"];

        $recebeComplementoServicos = $dados["valor_CS"];

        $recebeSinonimoServicos = $dados["valor_SS"];

        $recebeSiglaUnidadeMedidaServicos = $dados["valor_SUMS"];

        $recebeDescricaoUnidadeMedidaServicos = $dados["valor_DUMS"];

        $recebeNumeroGrupoServicos = $dados["valor_NumeroGS"];

        $recebeTipoGrupoServicos = $dados["valor_NomeGS"];

        $recebeDescritivoServicos = $dados["valor_DescritivoS"];

        $recebeMemorialExecutivoServicos = $dados["valor_MemorialES"];

        $recebeCodigoServicosFormulario = $dados["valor_CAS"];

        if (
            !empty($recebeCodigoTabelaServicos) && !empty($recebeNomeTabelaServicos) && !empty($recebeDescricaoServicos) && !empty($recebeComplementoServicos)
            && !empty($recebeSinonimoServicos) && !empty($recebeSiglaUnidadeMedidaServicos) && !empty($recebeDescricaoUnidadeMedidaServicos) && !empty($recebeNumeroGrupoServicos)
            && !empty($recebeTipoGrupoServicos) && !empty($recebeDescricaoServicos) && !empty($recebeMemorialExecutivoServicos) && !empty($recebeCodigoServicosFormulario)
        ) {
            $resultadoVerificaDuplicidadeRegistroServicos = $servico_reserva_controladora->VerificaDuplicidadeRegistroServicoReserva($recebeCodigoServicosFormulario);

            if ($resultadoVerificaDuplicidadeRegistroServicos) {
                echo json_encode("Código auxiliar de serviços já cadastrado");
            } else {
                $resultadoCadastrarS = $servico_reserva_controladora->CadastrarServicosReserva(
                    $recebeCodigoTabelaServicos,
                    $recebeNomeTabelaServicos,
                    $recebeDescricaoServicos,
                    $recebeComplementoServicos,
                    $recebeSinonimoServicos,
                    $recebeSiglaUnidadeMedidaServicos,
                    $recebeDescricaoUnidadeMedidaServicos,
                    $recebeNumeroGrupoServicos,
                    $recebeTipoGrupoServicos,
                    $recebeDescritivoServicos,
                    $recebeMemorialExecutivoServicos,
                    $recebeCodigoServicosFormulario
                );

                echo json_encode($resultadoCadastrarS);
            }
        } else {
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }


    // if ($processo_servico_reserva === "inserir_servico_reserva") {
    //     $recebe_registros_servico_reserva = $_POST["valor_registros_servico_reserva"];

    //     $resultado_cadastrar_servico_reserva = $servico_reserva_controladora->cadastrarServicoPrincipaisReserva($recebe_registros_servico_reserva);

    //     echo json_encode($resultado_cadastrar_servico_reserva);
    // } else if ($processo_servico_reserva === "alterar_servico_reserva") {
    //     if ($_POST["metodo"] === "PUT") {
    //         $recebeCodigoTabelaServicoAlterar = $_POST["valorCodigoTabelaServicoAlterar"];
    //         $recebeNomeTabelaServicoAlterar = $_POST["valorNomeTabelaServicoAlterar"];
    //         $recebeDescricaoServicoAlterar = $_POST["valorDescricaoServicoAlterar"];
    //         $recebeComplementoServicoAlterar = $_POST["valorComplementoServicoAlterar"];
    //         $recebeSinoninoServicoAlterar = $_POST["valorSinonimoServicoAlterar"];
    //         $recebeSiglaUnidadeMedidaServicoAlterar = $_POST["valorSiglaUnidadeMedidaServicoAlterar"];
    //         $recebeDescricaoUnidadeMedidaServicoAlterar = $_POST["valorDescricaoUnidadeMedidaServicoAlterar"];
    //         $recebeGrupoServicoAlterar = $_POST["valorGrupoServicoAlterar"];
    //         $recebeGrupoTipoServicoAlterar = $_POST["valorGrupoTipoServicoAlterar"];
    //         $recebeDescritivoServicoAlterar = $_POST["valorDescritivoServicoAlterar"];
    //         $recebeMemorialExecutivoServicoAlterar = $_POST["valorMemoralExecutivoServicoAlterar"];
    //         $recebeCodigoServicoAlterar = $_POST["valorCodigoServicoAlterar"];

    //         $resultadoAlterarServicoReserva = $servico_reserva_controladora->AlterarServicoReserva(
    //             $recebeCodigoTabelaServicoAlterar,
    //             $recebeNomeTabelaServicoAlterar,
    //             $recebeDescricaoServicoAlterar,
    //             $recebeComplementoServicoAlterar,
    //             $recebeSinoninoServicoAlterar,
    //             $recebeSiglaUnidadeMedidaServicoAlterar,
    //             $recebeDescricaoUnidadeMedidaServicoAlterar,
    //             $recebeGrupoServicoAlterar,
    //             $recebeGrupoTipoServicoAlterar,
    //             $recebeDescritivoServicoAlterar,
    //             $recebeMemorialExecutivoServicoAlterar,
    //             $recebeCodigoServicoAlterar
    //         );

    //         echo json_encode($resultadoAlterarServicoReserva);
    //     }
    // }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_servico_reserva = $_GET["processo_servico_reserva"];

    if ($processo_servico_reserva === "buscar_servico_reserva_verificacao_principais") {
        $resultado_buscar_servico_reserva = $servico_reserva_controladora->buscarRegistrosIguaisServicoPrincipais();
        echo json_encode($resultado_buscar_servico_reserva);
    } else if ($processo_servico_reserva === "busca_servico_orcamento_servico_reserva") {
        $recebe_valor_filtro_servico_orcamento_servico_reserva = $_GET["valor_filtro_servico_orcamento_servico_reserva"];

        $recebe_valor_busca_servico_orcamento_servico_reserva = $_GET["valor_busca_servico_orcamento_servico_reserva"];

        $resultado_busca_servico_orcamento_servico_reserva = $servico_reserva_controladora->BuscaServicoOrcamentoServicoReserva($recebe_valor_filtro_servico_orcamento_servico_reserva, $recebe_valor_busca_servico_orcamento_servico_reserva);

        echo json_encode($resultado_busca_servico_orcamento_servico_reserva);
    } else if ($processo_servico_reserva === "buscar_servico_especifico_reserva_alteracao") {
        $recebe_codigo_servicos_alteracao = $_GET["valor_codigo_busca_servicos_alteracao"];

        $resultadoBuscaServicoAlteracaoReserva = $servico_reserva_controladora->BuscaServicoEspecificoReserva($recebe_codigo_servicos_alteracao);

        echo json_encode($resultadoBuscaServicoAlteracaoReserva);
    } else if ($processo_servico_reserva === "busca_servico_reserva") {
        $recebeFiltroServico = $_GET["valorFiltroServico"];

        $recebeBuscaServico = $_GET["valorBuscaServico"];

        $recebeOrdenacaoServico = $_GET["valorOrdenacaoServico"];

        $resultadoBuscaServico = $servico_reserva_controladora->BuscarServicoReserva($recebeFiltroServico, $recebeBuscaServico, $recebeOrdenacaoServico);

        echo json_encode($resultadoBuscaServico);
    } else if ($processo_servico_reserva === "busca_dados_servico_formulario_alteracao") {
        $recebeCodigoServicosDadosFormulario = $_GET["valor_codigo_busca_servicos_alteracao"];

        $resultadoBuscaServicoDadosFormularioAlteracao =
            $servico_reserva_controladora->BuscaServicoDadosFormularioAlteracaoReserva($recebeCodigoServicosDadosFormulario);

        echo json_encode($resultadoBuscaServicoDadosFormularioAlteracao);
    } else if ($processo_servico_reserva === "busca_servicos_reserva_checagem_atualizacao_revit") {
        // Recebe o array de códigos
        $codigos_servicos_reserva = $_GET['valor_codigos_servicos_reserva'] ?? [];

        // Garante que é um array
        if (!is_array($codigos_servicos_reserva)) {
            $codigos_servicos_reserva = [$codigos_servicos_reserva];
        }

        // Sanitiza: garante que são inteiros
        $codigos_servicos_reserva = array_map('intval', $codigos_servicos_reserva);

        // (Opcional) remove valores inválidos
        $codigos_servicos_reserva = array_filter($codigos_servicos_reserva);

        $retorno = $servico_reserva_controladora
        ->BuscarServicosReservaChecagemAtualizacaoRevit($codigos_servicos_reserva);

        echo json_encode($retorno);
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    // Manipule a solicitação DELETE (para excluir insumos)
    parse_str(file_get_contents("php://input"), $_DELETE);
    // echo json_encode($_DELETE["codigoInsumoExcluir"]);  
    if (isset($_DELETE["codigo_servico_orcamento_composicao_excluir"])) {
        $servico = new ServicoReservaControladora();
        $resultado = $servico->excluir_servico_reserva($_DELETE["codigo_servico_orcamento_composicao_excluir"]);
        echo json_encode($resultado);

        // if ($insumo->excluirInsumos($_DELETE["codigoInsumoExcluir"])) {
        //     // Insumo excluído com sucesso
        //     echo json_encode(array("mensagem" => "Insumo excluído com sucesso"));
        // } else {
        //     // Falha na exclusão
        //     http_response_code(500); // Código de erro interno do servidor
        //     echo json_encode(array("mensagem" => "Falha na exclusão do insumo"));
        // }
    } else {
        // Parâmetro ID ausente
        http_response_code(400); // Código de erro de solicitação inválida
        echo json_encode(array("mensagem" => "ID do insumo não fornecido"));
    }
}
