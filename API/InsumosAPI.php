<?php
//é importado a classe insumoscontroladora.php
require("../controladora/InsumosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$insumos_controladora = new InsumosControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //e verificado se o parametro processo_insumos existe e caso exista entrara no if
    if (isset($_POST["processo_insumos"])) {
        //e declarada a variavel $recebe_ProcessoInsumos que ira receber o valor vindo do parametro $processo_insumos
        $recebe_ProcessoInsumos = $_POST["processo_insumos"];

        //e verificado se a variavel $recebe_ProcessoInsumos e igual a inserir_insumos e caso seja ira entrar no if
        if ($recebe_ProcessoInsumos == "inserir_insumos") {
            //e declarada a variavel $recebe_NInsumos que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_NInsumos = htmlspecialchars($_POST["valor_numero_tabela"], ENT_QUOTES);
            //e declarada a variavel $recebe_DTabela que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_DTabela = htmlspecialchars($_POST["valor_nome_tabela"], ENT_QUOTES);
            //e declarada a variavel $recebe_CodigoInsumoFormulario que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_CodigoInsumoFormulario = htmlspecialchars($_POST["valor_codigo_insumo_formulario"], ENT_QUOTES);
            //e declarada a variavel $recebe_DescInsumo que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_DescInsumo = htmlspecialchars($_POST["valor_descricao_insumo"], ENT_QUOTES);
            //e declarada a variavel $recebe_SinonimoInsumo que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_SinonimoInsumo = htmlspecialchars($_POST["valor_sinonimo_insumo"], ENT_QUOTES);
            //e declarada a variavel $recebe_NumeroGInsumo que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_NumeroGInsumo = htmlspecialchars($_POST["valor_numero_grupo_insumo"], ENT_QUOTES);
            //e declarada a variavel $recebe_NomeGInsumo que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_NomeGInsumo = htmlspecialchars($_POST["valor_nome_grupo_insumo"], ENT_QUOTES);
            //e declarada a variavel $recebe_SiglaUM que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_SiglaUM = htmlspecialchars($_POST["valor_sigla_unidade_medida_insumo"], ENT_QUOTES);
            //e declarada a variavel $recebe_DescUMInsumo que ira receber oque foi informado pelo usuario no formulario, e utilizado htmlspecialchars por questao de segurança
            $recebe_DescUMInsumo = htmlspecialchars($_POST["valor_descricao_unidade_medida_insumo"], ENT_QUOTES);

            $recebePrecoInsumo = htmlspecialchars($_POST["valor_preco_insumo"], ENT_QUOTES);

            $recebe_tipo_do_insumo = htmlspecialchars($_POST["valor_tipo_do_insumo"], ENT_QUOTES);

            //e verificado se ambas as variaveis sao diferente de vazias e sendo entrara no if
            if (
                !empty($recebe_NInsumos) && !empty($recebe_DTabela) && !empty($recebe_CodigoInsumoFormulario) && !empty($recebe_DescInsumo) && !empty($recebe_SinonimoInsumo)
                && !empty($recebe_NumeroGInsumo) && !empty($recebe_NomeGInsumo) && !empty($recebe_SiglaUM) && !empty($recebe_DescUMInsumo)
            ) {
                //e declarada a variavel $insumos_controladora que ira receber o objeto do instanciamento da classe insumoscontroladora
                $insumos_controladora = new InsumosControladora();
                //e declarada a variavel $resultado_VerificaDRI que ira receber o retorno do metodo verificaDRI
                $resultado_VerificaDRI = $insumos_controladora->verificaDRI($recebe_CodigoInsumoFormulario);
                //e verificado se o valor da variavel $resultado_VerificaDRI e igual a true e sendo entrara no if
                if ($resultado_VerificaDRI) {
                    echo json_encode("Código de insumo já cadastrado");
                    //caso seja false entrara no else e efetuara o cadastro do insumo
                } else {
                    //e declarada a variavel $resultado_InserirInsumos que ira receber o resultado da insercao de insumos efetuada pelo metodo cadastrarInsumos
                    $resultado_InserirInsumos = $insumos_controladora->cadastrarInsumos(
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
                    //e imprimido o valor da variavel $resultado_InserirInsumos codificado em json
                    echo json_encode($resultado_InserirInsumos);
                }
            } else
                //senão sera imprimido a mensagem abaixo codificado em json
                echo json_encode("Favor verificar o preenchimento dos campos");
        } else if ($recebe_ProcessoInsumos === "alterar_insumos") {
            if ($_POST["metodo_http"] === "PUT") {
                $recebeNumeroTabelaInsumoAlteracao = htmlspecialchars($_POST["valor_NumeroTabelaInsumosAlteracao"]);
                $recebeNomeTabelaInsumoAlteracao = htmlspecialchars($_POST["valor_NomeTabelaInsumosAlteracao"]);
                $recebeDescricaoInsumoAlteracao = htmlspecialchars($_POST["valor_DescricaoInsumosAlteraca"]);
                $recebeSinonimoInsumoAlteracao = htmlspecialchars($_POST["valor_SinonimosInsumosAlteracao"]);
                $recebeNumeroGrupoInsumoAlteracao = htmlspecialchars($_POST["valor_NumeroGruposInsumosAlteracao"]);
                $recebeNomeGrupoInsumoAlteracao = htmlspecialchars($_POST["valor_NomeGrupoInsumosAlteracao"]);
                $recebeSiglaUMInsumoAlteracao = htmlspecialchars($_POST["valor_SiglaUMInsumosAlteracao"]);
                $recebeDescricaoUMInsumoAlteracao = htmlspecialchars($_POST["valor_DescricaoUMInsumusAlteracao"]);
                $recebePrecoInsumoAlteracao = htmlspecialchars($_POST["valor_PrecoInsumoAlteracao"]);
                $recebeTipoDoInsumoAlteracao = htmlspecialchars($_POST["valor_TipoDoInsumoAlteracao"]);
                $recebeCodigoInsumosFormularioAlteracao = htmlspecialchars($_POST["valor_CodigoInsumosFormularioAlteracao"]);
                $recebeCodigoInsumoAlteracao = htmlspecialchars($_POST["valor_CodigoInsumosAlteracao"]);

                if (
                    !empty($recebeNumeroTabelaInsumoAlteracao) && !empty($recebeNomeTabelaInsumoAlteracao) && !empty($recebeDescricaoInsumoAlteracao) && !empty($recebeSinonimoInsumoAlteracao)
                    && !empty($recebeNumeroGrupoInsumoAlteracao) && !empty($recebeNomeGrupoInsumoAlteracao) && !empty($recebeSiglaUMInsumoAlteracao) && !empty($recebeDescricaoUMInsumoAlteracao)
                ) {
                    $resultadoAlterarInsumo = $insumos_controladora->alterarInsumos(
                        $recebeNumeroTabelaInsumoAlteracao,
                        $recebeNomeTabelaInsumoAlteracao,
                        $recebeDescricaoInsumoAlteracao,
                        $recebeSinonimoInsumoAlteracao,
                        $recebeNumeroGrupoInsumoAlteracao,
                        $recebeNomeGrupoInsumoAlteracao,
                        $recebeSiglaUMInsumoAlteracao,
                        $recebeDescricaoUMInsumoAlteracao,
                        $recebePrecoInsumoAlteracao,
                        $recebeTipoDoInsumoAlteracao,
                        $recebeCodigoInsumosFormularioAlteracao,
                        $recebeCodigoInsumoAlteracao
                    );

                    echo json_encode($resultadoAlterarInsumo);
                } else {
                    echo json_encode("Favor verificar o preenchimento dos campos");
                }
            }
        }
    }
    //com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
} elseif ($_SERVER["REQUEST_METHOD"] === "GET") {
    //e verificado se o parametro processo_insumos existe e caso exista entrara no if
    if (isset($_GET["processo_insumos"])) {
        //e declarada a variavel $recebe_ProcessoInsumos que ira receber o valor do parametro processo_insumos , e utilizado o htmlspecialchars por questao de segurança
        $recebe_ProcessoInsumos = htmlspecialchars($_GET["processo_insumos"], ENT_QUOTES);
        //e verificado se o valor da variavel $recebe_ProcessoInsumos e igual a BuscarI e sendo entrara no if
        if ($recebe_ProcessoInsumos == "BuscarInsumos") {
            //e declarada a variavel $recebe_filtro_IS que ira receber o valor da variavel filtro_IS, e utilizado o htmlspecialchars por questao de segurança
            $recebe_filtro_InsumoSelecionado = htmlspecialchars($_GET["filtro_InsumoFiltroSelecionado"], ENT_QUOTES);
            //e declarada a variavel $recebe_filtro_IV que ira receber o valor da variavel filtro_IS, e utilizado o htmlspecialchars por questao de segurança
            $recebe_filtro_InsumoValor = htmlspecialchars($_GET["filtro_InsumoValor"], ENT_QUOTES);
            //e declarada a variavel $recebe_filtro_OI que ira receber o valor da variavel filtro_OI, e utilizado o htmlspecialchars por questao de segurança
            $recebe_filtro_OrdenacaoValor = htmlspecialchars($_GET["filtro_OrdenacaoInsumo"], ENT_QUOTES);

            $recebe_lista_filtros_inumos = $_GET["lista_filtros"];

            $retorno = "valor selecionado:" . $recebe_filtro_InsumoSelecionado . "<br>Valor filtro selecionado:" . $recebe_filtro_InsumoValor . "<br>Ordenação selecionada:" . $recebe_filtro_OrdenacaoValor;
            //var_dump($retorno);

            //e verificado se as variaveis existem e existindo entrara no if
            if (isset($recebe_filtro_InsumoSelecionado) && isset($recebe_filtro_InsumoValor) && isset($recebe_filtro_OrdenacaoValor)) {
                //e verificado se o valor das variaveis e diferente de vazio e sendo entrara no if
                if ($recebe_filtro_InsumoSelecionado != "" && $recebe_filtro_InsumoValor != "" && $recebe_filtro_OrdenacaoValor != "") {
                    //e verificado se o valor da variavel $recebe_filtro_IS e igual a nome_tabela e sendo entrara no if
                    if ($recebe_filtro_InsumoSelecionado == "nome_tabela") {
                        //e atribuido o valor nome_tabela a variavel $filtro_SI
                        $filtro_SelecionadoInsumo = "nome_tabela";
                        //e atribuido o valor da variavel $recebe_filtro_IS a variavel $filtro_VI
                        $filtro_ValorInsumo = $recebe_filtro_InsumoValor;
                        //e verificado se o valor da variavel $recebe_filtro_IS e igual a grupo_insumos e sendo entrara no if
                    } elseif ($recebe_filtro_InsumoSelecionado == "grupo_insumos") {
                        //e atribuido o valor nome_tabela a variavel $filtro_SI
                        $filtro_SelecionadoInsumo = "grupo_insumos";
                        //e atribuido o valor da variavel $recebe_filtro_IV a variavel $filtro_VI
                        $filtro_ValorInsumo = $recebe_filtro_InsumoValor;
                        //e verificado se o valor da variavel $recebe_filtro_IS e igual a descricao_insumos e sendo entrara no if
                    } elseif ($recebe_filtro_InsumoSelecionado == "descricao_insumos") {
                        //e atribuido o valor descricao_insumos a variavel $filtro_SI
                        $filtro_SelecionadoInsumo = "descricao_insumos";
                        //e atribuido o valor da variavel $recebe_filtro_IV a variavel $filtro_VI
                        $filtro_ValorInsumo = $recebe_filtro_InsumoValor;
                        //e verificado se o valor da variavel $recebe_filtro_IS e igual a codigo_insumo e sendo entrara no if
                    } elseif ($recebe_filtro_InsumoSelecionado == "codigo_insumo_auxiliar") {
                        //e atribuido o valor descricao_insumos a variavel $filtro_SI
                        $filtro_SelecionadoInsumo = "codigo_insumo_auxiliar";
                        //e atribuido o valor da variavel $recebe_filtro_IV a variavel $filtro_VI
                        $filtro_ValorInsumo = $recebe_filtro_InsumoValor;
                        //caso nao seja nenhuma das opcoes acima entrara no else e ambas as variaveis irao receber todos
                    } else {
                        $filtro_SelecionadoInsumo = "todos";
                        $filtro_ValorInsumo = "todos";
                    }

                    //e declarada a variavel $recebe_Filtro_OI que ira receber o valor da variavel $filtro_OI, e utilizado htmlspecialchars por questao de segurança
                    $recebe_Filtro_OI = htmlspecialchars($_GET["filtro_OrdenacaoInsumo"], ENT_QUOTES);
                    //e declarada a variavel $filtro_OI que ira receber o valor da variavel $recebe_Filtro_OI
                    $filtro_OI = $recebe_Filtro_OI;

                    $insumos_controladora = new InsumosControladora();
                    $resultado_ConsultaInsumos = $insumos_controladora->consultarInsumos($filtro_SelecionadoInsumo, $filtro_ValorInsumo, $filtro_OI);

                    echo json_encode($resultado_ConsultaInsumos);
                    //var_dump($resultado_ConsultaInsumos);
                    // for($indice = 0;$indice < count($recebe_lista_filtros_inumos);$indice++)
                    // {
                    //     //$retorno = "selecionado:".$recebe_lista_filtros_inumos[$indice]["filtro_selecionado"]."\n valor filtro:" .$recebe_lista_filtros_inumos[$indice]["valor_filtro_selecionado"]."\n ordenacao:".$recebe_lista_filtros_inumos[$indice]["valor_ordenacao_insumo"];
                    //     //e declarada a variavel $insumos_controladora que ira receber o objeto do instanciamento da classe insumoscontroladora
                    //     $insumos_controladora = new InsumosControladora();
                    //     //$resultado_ConsultaInsumos = $insumos_controladora->consultarInsumos($recebe_lista_filtros_inumos[$indice]["filtro_selecionado"],$recebe_lista_filtros_inumos[$indice]["valor_filtro_selecionado"],$recebe_lista_filtros_inumos[$indice]["valor_ordenacao_insumo"]);
                    //     //var_dump($resultado_ConsultaInsumos);
                    // }
                }
            }
        } else if ($recebe_ProcessoInsumos == "visualiza_informacoes_insumo") {
            $recebe_codigo_insumo = $_GET["valor_codigo_insumo"];
            $insumos_controladora = new InsumosControladora();
            $resultado_VisualizaInsumos = $insumos_controladora->visualizaInformacoesInsumo($recebe_codigo_insumo);
            echo json_encode($resultado_VisualizaInsumos);
        } else if ($recebe_ProcessoInsumos === "BuscarInsumosAlteracao") {
            $recebe_codigoBuscaInsumoAlteracao = $_GET["valor_codigo_busca_insumos_alteracao"];
            $insumos_controladora = new InsumosControladora();
            $resultado_BuscaInsumoAlteracao = $insumos_controladora->buscaInsumoEspecificoBuscaInsumoAlteracao($recebe_codigoBuscaInsumoAlteracao);

            echo json_encode($resultado_BuscaInsumoAlteracao);
        } else if ($recebe_ProcessoInsumos === "buscar_insumo_orcamento_composicao") {
            $recebe_filtro_insumo_composicao_orcamento = $_GET["valor_filtro_insumo_composicao_orcamento"];

            $recebe_valor_busca_insumo_composicao_orcamento = $_GET["valor_busca_filtro_insumo_composicao_orcamento"];

            $resultadoBuscaIC = $insumos_controladora->BuscarInsumoComposicaoOrcamento($recebe_filtro_insumo_composicao_orcamento, $recebe_valor_busca_insumo_composicao_orcamento);

            echo json_encode($resultadoBuscaIC);
        } else if ($recebe_ProcessoInsumos === "buscar_insumo_cadastramento_insumo_reserva") {
            $resultado_busca_insumo_cadastramento_insumo_reserva = $insumos_controladora->buscaInsumoCadastramentoInsumoReserva();

            echo json_encode($resultado_busca_insumo_cadastramento_insumo_reserva);
        } else if ($recebe_ProcessoInsumos === "buscar_insumo_composicao") {
            $recebe_filtro_insumo_composicao = $_GET["valor_filtro_insumo_composicao"];

            $recebe_valor_busca_insumo_composicao = $_GET["valor_busca_filtro_insumo_composicao"];

            $resultado_busca_insumo_composicao = $insumos_controladora->buscarInsumoComposicao($recebe_filtro_insumo_composicao, $recebe_valor_busca_insumo_composicao);

            echo json_encode($resultado_busca_insumo_composicao);
        } else if ($recebe_ProcessoInsumos === "buscar_insumo_composicao_especifica") {
            $recebe_filtro_insumo_composicao_especifica = $_GET["valor_filtro_insumo_composicao_especifica"];

            $recebe_valor_busca_insumo_composicao_especifica = $_GET["valor_busca_insumo_composicao_especifica"];

            $resultado_busca_insumo_composicao_especifica = $insumos_controladora->buscarInsumoComposicaoEspecifica($recebe_filtro_insumo_composicao_especifica, $recebe_valor_busca_insumo_composicao_especifica);

            echo json_encode($resultado_busca_insumo_composicao_especifica);
        }
        //usar essa funcao caso precise recuperar os dados de tabelas especificos de insumos
        // else if($recebe_ProcessoInsumos === "buscar_codigos_insumos_formulario_cadastramento_tabela_reserva")
        // {
        //     $recebe_valor_codigos_insumos_formulario_cadastramento_tabela_reserva = $_GET["valor_codigos_insumos_formulario_cadastramento_tabela_reserva"];
        //     $resultado_busca_codigos_insumos_formulario_cadastramento_tabela_reserva = $insumos_controladora->buscarTabelaInsumoCadastramentoTabelaReserva($recebe_valor_codigos_insumos_formulario_cadastramento_tabela_reserva);
        //     echo json_encode($resultado_busca_codigos_insumos_formulario_cadastramento_tabela_reserva);
        // }
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    // Manipule a solicitação DELETE (para excluir insumos)
    parse_str(file_get_contents("php://input"), $_DELETE);
    // echo json_encode($_DELETE["codigoInsumoExcluir"]);  
    if (isset($_DELETE["codigoInsumoExcluir"])) {
        $insumo = new InsumosControladora();
        $resultado = $insumo->excluirInsumos($_DELETE["codigoInsumoExcluir"]);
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