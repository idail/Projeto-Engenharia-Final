<?php
require("../controladora/InsumosReservaControladora.php");
header("Content-Type: application/json; charset=UTF-8");
$insumos_reserva_controladora = new InsumosReservaControladora();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // $processo_insumos_reserva = $_POST["processo_insumos_reserva"];

    // if($processo_insumos_reserva === "inserir_insumos_reserva")
    // {
    //     $recebe_registros_insumos_reserva = $_POST["valor_registros_insumos_reserva"];

    //     $resultado_cadastro_insumos_reserva = $insumos_reserva_controladora->cadastrarInsumoReserva($recebe_registros_insumos_reserva);

    //     echo json_encode($resultado_cadastro_insumos_reserva);
    // }

    // RECEBE O JSON PURO
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados) {
        echo json_encode(["erro" => "Nenhum dado recebido"]);
        exit;
    }

    // PARÂMETRO DO PROCESSO
    $processo = $dados["processo_insumos_reserva"] ?? null;

    if ($processo === "inserir_insumos_principal_reserva") {

        // RECEBE OS 4000+ REGISTROS
        $registros = $dados["valor_registros_insumos_reserva"] ?? [];

        $resultado = $insumos_reserva_controladora->cadastrarInsumoReserva($registros);

        echo json_encode((int)$resultado);
        exit;
    } else if ($processo === "inserir_insumos_reserva") {

        $recebe_NInsumos = htmlspecialchars($dados["valor_numero_tabela"], ENT_QUOTES);

        $recebe_DTabela = htmlspecialchars($dados["valor_nome_tabela"], ENT_QUOTES);

        $recebe_CodigoInsumoFormulario = htmlspecialchars($dados["valor_codigo_insumo_formulario"], ENT_QUOTES);

        $recebe_DescInsumo = htmlspecialchars($dados["valor_descricao_insumo"], ENT_QUOTES);

        $recebe_SinonimoInsumo = htmlspecialchars($dados["valor_sinonimo_insumo"], ENT_QUOTES);

        $recebe_NumeroGInsumo = htmlspecialchars($dados["valor_numero_grupo_insumo"], ENT_QUOTES);

        $recebe_NomeGInsumo = htmlspecialchars($dados["valor_nome_grupo_insumo"], ENT_QUOTES);

        $recebe_SiglaUM = htmlspecialchars($dados["valor_sigla_unidade_medida_insumo"], ENT_QUOTES);

        $recebe_DescUMInsumo = htmlspecialchars($dados["valor_descricao_unidade_medida_insumo"], ENT_QUOTES);

        $recebePrecoInsumo = htmlspecialchars($dados["valor_preco_insumo"], ENT_QUOTES);

        $recebe_tipo_do_insumo = htmlspecialchars($dados["valor_tipo_do_insumo"], ENT_QUOTES);



        if (
            !empty($recebe_NInsumos) && !empty($recebe_DTabela) && !empty($recebe_CodigoInsumoFormulario) && !empty($recebe_DescInsumo) && !empty($recebe_SinonimoInsumo)
            && !empty($recebe_NumeroGInsumo) && !empty($recebe_NomeGInsumo) && !empty($recebe_SiglaUM) && !empty($recebe_DescUMInsumo)
        ) {

            $resultado_verifica_duplicidade_registro_insumo_reserva =
                $insumos_reserva_controladora->verificaDuplicidadeRegistroInsumoReserva($recebe_CodigoInsumoFormulario);

            if ($resultado_verifica_duplicidade_registro_insumo_reserva) {
                echo json_encode("Código de insumo já cadastrado");
            } else {

                $resultado_InserirInsumos = $insumos_reserva_controladora->cadastrarInsumosReserva(
                    $recebe_NInsumos,
                    $recebe_DTabela,
                    $recebe_CodigoInsumoFormulario,
                    $recebe_DescInsumo,
                    $recebe_SinonimoInsumo,
                    $recebe_NumeroGInsumo,
                    $recebe_NomeGInsumo,
                    $recebe_SiglaUM,
                    $recebe_DescUMInsumo,
                    $recebePrecoInsumo,
                    $recebe_tipo_do_insumo
                );

                echo json_encode($resultado_InserirInsumos);
            }
        } else
            echo json_encode("Favor verificar o preenchimento dos campos");
    } else if ($processo === "alterar_insumo_reserva") {
        if ($dados["metodo"] === "PUT") {
            $recebeNumeroTabelaInsumoAlteracao = htmlspecialchars($dados["valor_NumeroTabelaInsumosAlteracao"]);
            $recebeNomeTabelaInsumoAlteracao = htmlspecialchars($dados["valor_NomeTabelaInsumosAlteracao"]);
            $recebeDescricaoInsumoAlteracao = htmlspecialchars($dados["valor_DescricaoInsumosAlteraca"]);
            $recebeSinonimoInsumoAlteracao = htmlspecialchars($dados["valor_SinonimosInsumosAlteracao"]);
            $recebeNumeroGrupoInsumoAlteracao = htmlspecialchars($dados["valor_NumeroGruposInsumosAlteracao"]);
            $recebeNomeGrupoInsumoAlteracao = htmlspecialchars($dados["valor_NomeGrupoInsumosAlteracao"]);
            $recebeSiglaUMInsumoAlteracao = htmlspecialchars($dados["valor_SiglaUMInsumosAlteracao"]);
            $recebeDescricaoUMInsumoAlteracao = htmlspecialchars($dados["valor_DescricaoUMInsumusAlteracao"]);
            $recebePrecoInsumoAlteracao = htmlspecialchars($dados["valor_PrecoInsumoAlteracao"]);
            // $recebeTipoDoInsumoAlteracao = htmlspecialchars($dados["valor_TipoDoInsumoAlteracao"]);
            $recebeCodigoInsumosFormularioAlteracao = htmlspecialchars($dados["valor_CodigoInsumosFormularioAlteracao"]);
            $recebeCodigoInsumoAlteracao = htmlspecialchars($dados["valor_CodigoInsumosAlteracao"]);
            if (
                !empty($recebeNumeroTabelaInsumoAlteracao) && !empty($recebeNomeTabelaInsumoAlteracao) && !empty($recebeDescricaoInsumoAlteracao) && !empty($recebeSinonimoInsumoAlteracao)
                && !empty($recebeNumeroGrupoInsumoAlteracao) && !empty($recebeNomeGrupoInsumoAlteracao) && !empty($recebeSiglaUMInsumoAlteracao) && !empty($recebeDescricaoUMInsumoAlteracao)
            ) {
                $resultadoAlterarInsumo = $insumos_reserva_controladora->alterarInsumosReserva(
                    $recebeNumeroTabelaInsumoAlteracao,
                    $recebeNomeTabelaInsumoAlteracao,
                    $recebeDescricaoInsumoAlteracao,
                    $recebeSinonimoInsumoAlteracao,
                    $recebeNumeroGrupoInsumoAlteracao,
                    $recebeNomeGrupoInsumoAlteracao,
                    $recebeSiglaUMInsumoAlteracao,
                    $recebeDescricaoUMInsumoAlteracao,
                    $recebePrecoInsumoAlteracao,
                    // $recebeTipoDoInsumoAlteracao,
                    $recebeCodigoInsumosFormularioAlteracao,
                    $recebeCodigoInsumoAlteracao
                );

                echo json_encode($resultadoAlterarInsumo);
            } else {
                echo json_encode("Favor verificar o preenchimento dos campos");
            }
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_insumos_reserva = $_GET["processo_insumos_reserva"];

    if ($processo_insumos_reserva === "busca_registros_iguais_insumos_principal") {
        $resultado_busca_insumos_iguais_insumos_principal = $insumos_reserva_controladora->buscaRegistrosIguaisInsumosPrincipal();
        echo json_encode($resultado_busca_insumos_iguais_insumos_principal);
    } else if ($processo_insumos_reserva === "buscar_insumo_composicao_reserva") {
        $recebe_filtro_insumo_composicao_orcamento_reserva = $_GET["valor_filtro_insumo_composicao_orcamento"];

        $recebe_valor_busca_insumo_composicao_orcamento_reserva = $_GET["valor_busca_filtro_insumo_composicao_orcamento"];

        $resultado_busca_insumo_composicao_orcamento_reserva =
            $insumos_reserva_controladora->BuscarInsumoComposicaoOrcamentoReserva(
                $recebe_filtro_insumo_composicao_orcamento_reserva,
                $recebe_valor_busca_insumo_composicao_orcamento_reserva
            );

        echo json_encode($resultado_busca_insumo_composicao_orcamento_reserva);
    } else if ($processo_insumos_reserva === "buscar_insumos_reserva") {

        $recebe_filtro_InsumoSelecionado = htmlspecialchars($_GET["filtro_InsumoFiltroSelecionado"], ENT_QUOTES);

        $recebe_filtro_InsumoValor = htmlspecialchars($_GET["filtro_InsumoValor"], ENT_QUOTES);

        $recebe_filtro_OrdenacaoValor = htmlspecialchars($_GET["filtro_OrdenacaoInsumo"], ENT_QUOTES);

        $recebe_Filtro_OI = htmlspecialchars($_GET["filtro_OrdenacaoInsumo"], ENT_QUOTES);

        $filtro_OI = $recebe_Filtro_OI;

        $resultado_ConsultaInsumos = $insumos_reserva_controladora->consultarInsumosReserva($recebe_filtro_InsumoSelecionado, $recebe_filtro_InsumoValor, $filtro_OI);

        echo json_encode($resultado_ConsultaInsumos);
    } else if ($processo_insumos_reserva === "visualiza_informacoes_insumo_reserva") {
        $recebe_codigo_insumo = $_GET["valor_codigo_insumo"];
        $resultado_VisualizaInsumos = $insumos_reserva_controladora->visualizaInformacoesInsumoReserva($recebe_codigo_insumo);
        echo json_encode($resultado_VisualizaInsumos);
    } else if ($processo_insumos_reserva === "buscar_insumo_alteracao_reserva") {
        $recebe_codigoBuscaInsumoAlteracao = $_GET["valor_codigo_busca_insumos_alteracao"];
        $resultado_BuscaInsumoAlteracao = $insumos_reserva_controladora->buscaInsumoEspecificoBuscaInsumoAlteracaoReserva($recebe_codigoBuscaInsumoAlteracao);

        echo json_encode($resultado_BuscaInsumoAlteracao);
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    // Manipule a solicitação DELETE (para excluir insumos)
    parse_str(file_get_contents("php://input"), $_DELETE);
    // echo json_encode($_DELETE["codigoInsumoExcluir"]);  
    if (isset($_DELETE["codigoInsumoExcluir"])) {
        $resultado = $insumos_reserva_controladora->excluirInsumosReserva($_DELETE["codigoInsumoExcluir"]);
        echo json_encode($resultado);
    } else {
        // Parâmetro ID ausente
        http_response_code(400); // Código de erro de solicitação inválida
        echo json_encode(array("mensagem" => "ID do insumo não fornecido"));
    }
}
?>