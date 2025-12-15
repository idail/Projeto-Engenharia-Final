<?php
//é importado a classe insumoscontroladora.php
require("../controladora/ServicosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$servicos_controladora = new ServicosControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    if(isset($_POST["processo_servicos"]))
    {
        $recebeProcessoServicos = $_POST["processo_servicos"];

        if($recebeProcessoServicos === "inserir_servicos")
        {
            $recebeCodigoTabelaServicos = $_POST["valor_NumeroTS"];

            $recebeNomeTabelaServicos = $_POST["valor_NomeTS"];

            $recebeDescricaoServicos = $_POST["valor_DS"];

            $recebeComplementoServicos = $_POST["valor_CS"];

            $recebeSinonimoServicos = $_POST["valor_SS"];
            
            $recebeSiglaUnidadeMedidaServicos = $_POST["valor_SUMS"];

            $recebeDescricaoUnidadeMedidaServicos = $_POST["valor_DUMS"];

            $recebeNumeroGrupoServicos = $_POST["valor_NumeroGS"];

            $recebeTipoGrupoServicos = $_POST["valor_NomeGS"];

            $recebeDescritivoServicos = $_POST["valor_DescritivoS"];

            $recebeMemorialExecutivoServicos = $_POST["valor_MemorialES"];

            $recebeCodigoServicosFormulario = $_POST["valor_CAS"];

            if(!empty($recebeCodigoTabelaServicos) && !empty($recebeNomeTabelaServicos) && !empty($recebeDescricaoServicos) && !empty($recebeComplementoServicos)
            && !empty($recebeSinonimoServicos) && !empty($recebeSiglaUnidadeMedidaServicos) && !empty($recebeDescricaoUnidadeMedidaServicos) && !empty($recebeNumeroGrupoServicos)
            && !empty($recebeTipoGrupoServicos) && !empty($recebeDescricaoServicos) && !empty($recebeMemorialExecutivoServicos) && !empty($recebeCodigoServicosFormulario))
            {
                $resultadoVerificaDuplicidadeRegistroServicos = $servicos_controladora->VerificaDuplicidadeRegistroServico($recebeCodigoServicosFormulario);

                
                if($resultadoVerificaDuplicidadeRegistroServicos)
                {
                    echo json_encode("Código auxiliar de serviços já cadastrado");
                }else{
                    $resultadoCadastrarS = $servicos_controladora->CadastrarServicos($recebeCodigoTabelaServicos,$recebeNomeTabelaServicos,
                    $recebeDescricaoServicos,$recebeComplementoServicos,$recebeSinonimoServicos,$recebeSiglaUnidadeMedidaServicos,$recebeDescricaoUnidadeMedidaServicos,
                    $recebeNumeroGrupoServicos,$recebeTipoGrupoServicos,$recebeDescritivoServicos,$recebeMemorialExecutivoServicos,$recebeCodigoServicosFormulario);

                    echo json_encode($resultadoCadastrarS);
                }
            }else{
                echo json_encode("Favor verificar o preenchimento dos campos");
            }
        }else if($recebeProcessoServicos === "alterar_servico")
        {
            if($_POST["metodo"] === "PUT")
            {
                $recebeCodigoTabelaServicoAlterar = $_POST["valorCodigoTabelaServicoAlterar"];
                $recebeNomeTabelaServicoAlterar = $_POST["valorNomeTabelaServicoAlterar"];
                $recebeDescricaoServicoAlterar = $_POST["valorDescricaoServicoAlterar"];
                $recebeComplementoServicoAlterar = $_POST["valorComplementoServicoAlterar"];
                $recebeSinoninoServicoAlterar = $_POST["valorSinonimoServicoAlterar"];
                $recebeSiglaUnidadeMedidaServicoAlterar = $_POST["valorSiglaUnidadeMedidaServicoAlterar"];
                $recebeDescricaoUnidadeMedidaServicoAlterar = $_POST["valorDescricaoUnidadeMedidaServicoAlterar"];
                $recebeGrupoServicoAlterar = $_POST["valorGrupoServicoAlterar"];
                $recebeGrupoTipoServicoAlterar = $_POST["valorGrupoTipoServicoAlterar"];
                $recebeDescritivoServicoAlterar = $_POST["valorDescritivoServicoAlterar"];
                $recebeMemorialExecutivoServicoAlterar = $_POST["valorMemoralExecutivoServicoAlterar"];
                $recebeCodigoServicoAlterar = $_POST["valorCodigoServicoAlterar"];

                $resultadoAlterarServico = $servicos_controladora->AlterarServico($recebeCodigoTabelaServicoAlterar,$recebeNomeTabelaServicoAlterar,$recebeDescricaoServicoAlterar,$recebeComplementoServicoAlterar,
                $recebeSinoninoServicoAlterar,$recebeSiglaUnidadeMedidaServicoAlterar,$recebeDescricaoUnidadeMedidaServicoAlterar,$recebeGrupoServicoAlterar,$recebeGrupoTipoServicoAlterar,
                $recebeDescritivoServicoAlterar,$recebeMemorialExecutivoServicoAlterar,$recebeCodigoServicoAlterar);

                echo json_encode($resultadoAlterarServico);
            }
        }
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $recebeProcessoServicos = $_GET["processo_servicos"];

    if($recebeProcessoServicos === "buscar_servico_composicao")
    {
        $recebe_filtro_servico_composicao = $_GET["valor_filtro_servico_composicao"];

        $recebe_busca_servico_composicao = $_GET["valor_busca_servico_composicao"];

        $resultadoBuscaSC = $servicos_controladora->BuscarServicosComposicao($recebe_filtro_servico_composicao,$recebe_busca_servico_composicao);

        echo json_encode($resultadoBuscaSC);
    }else if($recebeProcessoServicos === "buscar_servico")
    {
        $recebeFiltroServico = $_GET["valorFiltroServico"];

        $recebeBuscaServico = $_GET["valorBuscaServico"];

        $recebeOrdenacaoServico = $_GET["valorOrdenacaoServico"];

        $resultadoBuscaServico = $servicos_controladora->BuscarServico($recebeFiltroServico,$recebeBuscaServico,$recebeOrdenacaoServico);

        echo json_encode($resultadoBuscaServico);
    }else if($recebeProcessoServicos === "BuscarServicoAlteracao")
    {
        $recebe_codigo_servicos_alteracao = $_GET["valor_codigo_busca_servicos_alteracao"];

        $resultadoBuscaServicoAlteracao = $servicos_controladora->BuscaServicoEspecifico($recebe_codigo_servicos_alteracao);

        echo json_encode($resultadoBuscaServicoAlteracao);
    }else if($recebeProcessoServicos === "BuscarServicoDadosFormularioAlteracao")
    {
        $recebeCodigoServicosDadosFormulario = $_GET["valor_codigo_busca_servicos_alteracao"];

        $resultadoBuscaServicoDadosFormularioAlteracao = $servicos_controladora->BuscaServicoDadosFormularioAlteracao($recebeCodigoServicosDadosFormulario);

        echo json_encode($resultadoBuscaServicoDadosFormularioAlteracao);
    }else if($recebeProcessoServicos === "busca_servico_orcamento")
    {
        $recebe_valor_filtro_servico_orcamento = $_GET["valor_filtro_servico_orcamento"];

        $recebe_valor_busca_servico_orcamento = $_GET["valor_busca_servico_orcamento"];

        $resultadoBuscaServicoOrcamento = $servicos_controladora->BuscaServicoOrcamento($recebe_valor_filtro_servico_orcamento,$recebe_valor_busca_servico_orcamento);

        echo json_encode($resultadoBuscaServicoOrcamento);
    }else if($recebeProcessoServicos === "buscar_codigos_servicos_formulario_cadastramento_tabela_reserva")
    {
        $recebe_valor_codigos_servicos_formulario_cadastramento_tabela_reserva = $_GET["valor_codigos_servicos_formulario_cadastramento_tabela_reserva"];
        $resultado_busca_codigos_servicos_formulario_cadastramento_tabela_reserva = $servicos_controladora->buscarTabelaServicosCadastramentoTabelaReserva($recebe_valor_codigos_servicos_formulario_cadastramento_tabela_reserva);
        echo json_encode($resultado_busca_codigos_servicos_formulario_cadastramento_tabela_reserva);
    }else if($recebeProcessoServicos === "buscar_servico_cadastramento_servico_reserva")
    {
        $resultado_busca_servico_cadastramento_servico_reserva = $servicos_controladora->buscarServicoPrincipaisCadastramentoServicoPrincipaisReserva();
        echo json_encode($resultado_busca_servico_cadastramento_servico_reserva);
    }else if($recebeProcessoServicos === "buscar_servico_orcamento_composicao")
    {
        $recebe_filtro_servico_composicao_orcamento = $_GET["valor_filtro_servico_orcamento_composicao"];

        $recebe_valor_busca_servico_composicao_orcamento = $_GET["valor_busca_filtro_servico_orcamento_composicao"];

        $resultado_busca_servico_composicao_orcamento = $servicos_controladora->buscaServicoComposicaoOrcamento($recebe_filtro_servico_composicao_orcamento,
        $recebe_valor_busca_servico_composicao_orcamento);

        echo json_encode($resultado_busca_servico_composicao_orcamento);
    }else if($recebeProcessoServicos === "busca_servico_composicao_especifica")
    {
        $recebe_filtro_servico_composicao_especifica = $_GET["valor_filtro_servico_composicao_especifica"];

        $recebe_valor_busca_servico_composicao_especifica = $_GET["valor_busca_servico_composicao_especifica"];

        $resultado_busca_servico_composicao_especifica =
        $servicos_controladora->buscaServicoComposicaoEspecifica($recebe_filtro_servico_composicao_especifica,
        $recebe_valor_busca_servico_composicao_especifica);
        echo json_encode($resultado_busca_servico_composicao_especifica);
    }
    // else if($recebeProcessoServicos === "busca_preco_unitario_servico_orcamento")
    // {
    //     $recebe_codigo_servico_orcamento = $_GET["valor_codigo_servico_orcamento"];

    //     $resultadoBuscaPrecoUnitarioServicoOrcamento = $servicos_controladora->buscaPrecoUnitarioServicoOrcamento($recebe_codigo_servico_orcamento);

    //     echo json_encode($resultadoBuscaPrecoUnitarioServicoOrcamento);
    // }
}elseif ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    // Manipule a solicitação DELETE (para excluir insumos)
    parse_str(file_get_contents("php://input"), $_DELETE);
    // echo json_encode($_DELETE["codigoInsumoExcluir"]);  
    if (isset($_DELETE["codigoServicoExcluir"])) {
        $servico = new ServicosControladora();
        $resultado = $servico->excluir_servico($_DELETE["codigoServicoExcluir"]);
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
} else {
    // Método não suportado
    http_response_code(405); // Código de erro de método não permitido
    echo json_encode(array("mensagem" => "Método não suportado"));
}
?>