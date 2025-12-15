<?php
//e verificado se a sessao nao existe e caso nao exista e inicializada
if (!isset($_SESSION)) {
    session_start();
}
//é importado a classe detalhescontroladora.php
require("../controladora/DetalhesControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_detalhes existe e caso existe sera entrado no if

//e declarada a variavel $registros_dp que e um array e sera alimentado com o codigo auxiliar de detalhes e com as descricoes de detalhes para ser exibido na tabela de precos
$registros_dp = array();
//e declarada a variavel $codigo_insumos_registro que e um array e sera alimentado com os codigos dos insumos registrados
$codigos_insumos_registrado = array();

$codigos_detalhes_precos_insumos_alteracao = array();

$detalhes_controladora = new DetalhesControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API detalhesapi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //e verificado se a variavel $_POST["processo_detalhes"] existe e existindo entrara no if
    if (isset($_POST["processo_detalhes"])) {
        //e declarada a variavel $recebe_ProcessoDetalhes que ira receber o valor da variavel processo_detalhes, e utilizada htmlspecialchars por questao de seguranca
        $recebe_ProcessoDetalhes = htmlspecialchars($_POST["processo_detalhes"], ENT_QUOTES);
        //e verificado se a variavel $recebe_ProcessoDetalhes e igual a InserirDetalhes e caso seja ira entrar no if
        if ($recebe_ProcessoDetalhes == "InserirDetalhesPrecos") {
            //e declarada a variavel $recebe_CodigosAuxDeltahes que recebera o valor da variavel valores_CodAuxOrdenado
            $recebe_CodigosAuxDetalhes = $_POST["valores_CodAuxDOrdenado"];
            //e declarada a variavel $recebe_DescDetalhes que recebera o valor da variavel valores_DescDetalhes
            $recebe_DescDetalhes = $_POST["valores_DescDetalhes"];
            //e declarada a variavel $recebe_CodIR que recebera o valor da session $_SESSION["codigo_insumos_inserido"]
            $recebe_CodIR = $_SESSION["codigo_insumo_inserido"];

            $recebe_MemDescritivo = $_POST["valores_MemDescritivo"];

            $recebe_PrecoUnit = $_POST["valores_PrecoUnit"];


            $recebe_DataPreco = $_POST["valores_DataPreco"];

            $recebe_CodigoIF = $_POST["valores_CodigoIF"];
            // $recebe_StatusDetalhes = $_POST["valores_StatusDetalhes"];
            // $recebe_CodTabela= $_POST["valor_CodTabelas"];

            //e verificado se ambas as variaveis sao diferentes de vazias e sendo entrara no if
            if (!empty($recebe_CodigosAuxDetalhes) && !empty($recebe_DescDetalhes) && !empty($recebe_CodIR) && !empty($recebe_MemDescritivo) && !empty($recebe_PrecoUnit) && !empty($recebe_DataPreco)) {
                //e declarada a variavel $quantidade_registros que ira receber a quantidade de registros que consta no array vindo do ajax de codigo auxiliar detalhes
                $quantidade_registros = count($recebe_CodigosAuxDetalhes);
                // //e percorrido a quantidade_registros
                // for($indice = 0;$indice < $quantidade_registros;$indice++)
                // {
                //     //e atribuido ao array $registros_tp os valores codigo auxiliar preco e descricao preco que recebera o codigo auxiliar de detalhes e a descricao de detalhes
                //     $registros_tp = array(
                //         "codigo_auxiliar_detalhes_preco"=>$recebe_CodigosAuxDetalhes[$indice],
                //         "descricao_detalhes_preco"=>$recebe_DescDetalhes[$indice],
                //         "memorial_descritivo_detalhes_preco"=>$recebe_MemDescritivo[$indice],
                //         "preco_unitario_detalhes_preco"=>$recebe_PrecoUnit[$indice],
                //         "data_detalhes_preco"=>$recebe_DataPreco[$indice]
                //     );

                //     //e atribuido ao array declarado acima $registros_dp o array $registros_tp
                //     array_push($registros_dp,$registros_tp);
                // }

                // for ($indice = 0; $indice < $quantidade_registros; $indice++) {
                //     array_push($codigos_insumos_registrado, $recebe_CodIR);
                // }

                //e declarada a variavel $deltahes_controladora que ira receber o objeto do instanciamento da classe detalhes_controladora

                //e declarada a variavel $resultado_InserirDetalhes que recebera o resultado do metodo cadastrarDetalhes
                $resultado_InserirDetalhesPrecos = $detalhes_controladora->cadastrarDetalhesPrecos($recebe_CodigosAuxDetalhes, $recebe_DescDetalhes, $recebe_MemDescritivo, $recebe_PrecoUnit, $recebe_DataPreco, $recebe_CodigoIF);

                //e verificado se a variavel $resultado_InserirDetalhes e diferente de vazio e sendo entrara no if
                if (!empty($resultado_InserirDetalhesPrecos))
                    //e imprimido o valor da variavel $recebe_registrostp codificado em json caso o valor da variavel $resultado_InserirDetalhes seja diferente de vazio
                    echo json_encode($resultado_InserirDetalhesPrecos);
            } else {
                //caso estejam vazio sera imprimido a mensagem abaixo codificado em json
                echo json_encode("Favor verificar os campos preenchidos");
            }
            //senao for igual a InserirDetalhes e entrar no elseif e por causa que e igual a BuscarD
        } else if ($recebe_ProcessoDetalhes === "InserirNovosDetalhesPrecosAlteracao") {
            $recebe_CodigoAuxDetalhesPrecosNovoAlteracao = $_POST["valores_CodAuxDetalhesPrecosNovoAlteracao"];
            $recebe_DescricaoDetalhesPrecosNovoAlteracao = $_POST["valores_DescricaoDetalhesPrecosNovoAlteracao"];
            $recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao = $_POST["valores_MemDescritivoDetalhesPrecosNovoAlteracao"];
            $recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao = $_POST["valores_PrecoUnitarioDetalhesPrecosNovoAlteracao"];
            $recebe_DataDetalhesPrecosNovoAlteracao = $_POST["valores_DataDetalhesPrecosNovoAlteracao"];
            $recebe_CodigoInsumosNovoAlteracao = $_POST["valores_CodigoInsumosNovoAlteracao"];
            
            if (
                !empty($recebe_CodigoAuxDetalhesPrecosNovoAlteracao) && !empty($recebe_DescricaoDetalhesPrecosNovoAlteracao) && !empty($recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao)
                && !empty($recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao) && !empty($recebe_DataDetalhesPrecosNovoAlteracao) && !empty($recebe_CodigoInsumosNovoAlteracao)
            ) {

                // $quantidade_registros_alteracao = count($recebe_CodigoAuxDetalhesPrecosNovoAlteracao);

                // for ($i=0; $i < $quantidade_registros_alteracao; $i++)
                // { 
                //     array_push($codigos_detalhes_precos_insumos_alteracao,$recebe_CodigoAuxDetalhesPrecosNovoAlteracao);
                // }

                

                $resultadoinserirDetalhesPrecosNovoAlteracao = $detalhes_controladora->cadastrarDetalhesPrecosNovoAlteracao($recebe_CodigoAuxDetalhesPrecosNovoAlteracao,$recebe_DescricaoDetalhesPrecosNovoAlteracao
                ,$recebe_MemorialDescritivoDetalhesPrecosNovoAlteracao,$recebe_PrecoUnitarioDetalhesPrecosNovoAlteracao,$recebe_DataDetalhesPrecosNovoAlteracao,$recebe_CodigoInsumosNovoAlteracao);

                if(!empty($resultadoinserirDetalhesPrecosNovoAlteracao))
                    echo json_encode($resultadoinserirDetalhesPrecosNovoAlteracao);
            } else {
                echo json_encode("Favor verificar os campos preenchidos");
            }
        }else if($recebe_ProcessoDetalhes === "AlterarDetalhePrecoEspecifico")
        {
            if($_POST["valor_metodo"] === "PUT")
            {
                $recebeDescricaoDetalhePrecoAlterarEspecifico = $_POST["valores_DescricaoDetalhesPrecosAlterarEspecifico"];
                $recebeMemorialDescritivoDetalhePrecoAlterarEspecifico = $_POST["valores_MemDescritivoDetalhesPrecosAlterarEspecifico"];
                $recebePrecoUnitarioDetalhePrecoAlterarEspecifico = $_POST["valores_PrecoUnitarioDetalhesPrecosAlterarEspecifico"];
                $recebeDataDetalhePrecoAlterarEspecifico = $_POST["valores_DataDetalhesPrecosAlterarEspecifico"];
                $recebeCodigoDetalheprecoAlterarEspecifico = $_POST["valores_CodigoDetalhesPrecoAlterarEspecifico"];

                $resultadoAlterarDetalhePrecoEspecifico = $detalhes_controladora->alterarDetalhePrecoEspecifico($recebeDescricaoDetalhePrecoAlterarEspecifico,$recebeMemorialDescritivoDetalhePrecoAlterarEspecifico,
                $recebePrecoUnitarioDetalhePrecoAlterarEspecifico,$recebeDataDetalhePrecoAlterarEspecifico,$recebeCodigoDetalheprecoAlterarEspecifico);

                echo json_encode($resultadoAlterarDetalhePrecoEspecifico);
            }
        }
    }
    //com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API detalhesapi
} elseif ($_SERVER["REQUEST_METHOD"] === "GET") {
    //e verificado se a variavel $recebe_ProcessoDetalhes existe e existindo entrara no if
    if (isset($_GET["processo_detalhes"])) {
        //e declarada a variavel $recebe_ProcessoDetalhes que ira receber o valor da variavel processo_detalhes, e utilizada htmlspecialchars por questao de seguranca
        $recebe_ProcessoDetalhes = htmlspecialchars($_GET["processo_detalhes"], ENT_QUOTES);

        //e verificado se o valor da variavel $recebe_ProcessoDetalhes e igual a BuscarD e sendo entrara no if
        if ($recebe_ProcessoDetalhes == "BuscarD") {
            //e declarada a variavel $recebe_FiltroD que ira receber o valor da variavel descricao, e utilizada htmlspecialchars por questao de seguranca
            $recebe_FiltroD = htmlspecialchars($_GET["valor_FiltroD"], ENT_QUOTES);

            //e verificado se o valor da variavel $recebe_FiltroD e igual a descricao e caso seja sera atribuido a variavel $filtro_D o valor do parametro
            if ($recebe_FiltroD == "descricao")
                $filtro_D = "descricao";
            //senao ira ser atribuido a variavel $filtro_D o valor de todos
            else
                $filtro_D = "todos";

            //e declarada a variavel $recebe_BuscaD que ira receber o valor da variavel valor_BuscaD, e utilizada htmlspecialchars por questao de seguranca
            $recebe_BuscaD = htmlspecialchars($_GET["valor_BuscaD"], ENT_QUOTES);
            //e verificado se o valor da variavel $recebe_BuscaD e diferente de vazio e sendo entrara no if  
            if (!empty($recebe_BuscaD))
                //e atribuido a variavel $busca_D o valor da variavel $recebe_BuscaD
                $busca_D = $recebe_BuscaD;
            //senao ira ser atribuido a variavel $busca_D o valor de todos
            else
                $busca_D = "todos";

            //e declarada a variavel $detalhes_controladora que ira receber o objeto do instanciamento da classe detalhescontroladora
            
            //e declarada a variavel $resultado_BuscaDetalhes que ira receber o retorno do metodo buscar_Detalhes
            $resultado_BuscaDetalhes = $detalhes_controladora->buscar_Detalhes($filtro_D, $busca_D);
            //e imprimido o valor da variavel $resultado_BuscaDetalhes codificado em json
            echo json_encode($resultado_BuscaDetalhes);
            //e verificado se o valor da variavel $recebe_ProcessoDetalhes e igual a BuscaCodAx e sendo entrara no if
        } elseif ($recebe_ProcessoDetalhes == "BuscaCodAux") {
            $recebe_codigo_insumo_registrado = $_GET["valor_codigo_insumo_registro"];
            //e declarada a variavel $detalhes_controladora que ira receber o objeto do instanciamento da classe detalhescontroladora

            //e declarada a variavel $resultado_BuscaCodAux que ira receber o retorno do metodo buscaCodAux
            $resultado_BuscaCodAux = $detalhes_controladora->buscaCodAux($recebe_codigo_insumo_registrado);
            //e imprimido o valor da variavel $resultado_BuscaCodAux codificado em json
            echo json_encode($resultado_BuscaCodAux);
            //echo json_encode("Retorno do metodo de localizar codigo auxiliar");
        } elseif ($recebe_ProcessoDetalhes == "visualiza_informacoes_detalhes") {
            echo json_encode($recebe_ProcessoDetalhes);
        } elseif ($recebe_ProcessoDetalhes === "BuscarDetalhesAlteracao") {
            $recebe_codigo_insumos_detalhes = $_GET["valor_codigo_busca_detalhes_alteracao"];

            

            $resultado_BuscaDetalhesEspecificosAlteracao = $detalhes_controladora->buscarDetalhesEspecificosAlteracao($recebe_codigo_insumos_detalhes);

            echo json_encode($resultado_BuscaDetalhesEspecificosAlteracao);
        } elseif($recebe_ProcessoDetalhes === "buscar_detalhes_ic")
        {
            $recebeFiltroBDIC = $_GET["valor_filtro_bdic"];
            $recebeValorBDIC = $_GET["valor_buscadic"];
            $recebeCodigoIDC = $_GET["valor_CodigoIDC"];

            $resultadoBuscaDIC = $detalhes_controladora->BuscarDetalhesInsumoComposicao($recebeCodigoIDC,$recebeFiltroBDIC,$recebeValorBDIC);

            echo json_encode($resultadoBuscaDIC);
        } elseif($recebe_ProcessoDetalhes === "busca_preco_detalhes_ic")
        {
            $recebeCodigoPDIC = $_GET["valor_codigo_dpic"];

            $resultadoBuscaDPIC = $detalhes_controladora->BuscarPrecoDetalheInsumosComposicao($recebeCodigoPDIC);

            echo json_encode($resultadoBuscaDPIC);
        }else if($recebe_ProcessoDetalhes === "buscar_detalhes_insumos_cadastramento_detalhes_insumos_reserva")
        {
            $resultado_busca_detalhes_insumos_cadastramento_detalhes_insumos_reserva = $detalhes_controladora->buscarDetalhesInsumosPrincipaisCadastramentoDetalhesPrincipaisReserva();
            echo json_encode($resultado_busca_detalhes_insumos_cadastramento_detalhes_insumos_reserva);
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    $recebe_ProcessoDetalhes = json_decode(file_get_contents("php://input", true));

    if ($recebe_ProcessoDetalhes->processo_detalhes === "excluir_detalhes_precos") {
        $resultadoExcluirDetalheEspecifico = $detalhes_controladora->excluirDetalheEspecifico($recebe_ProcessoDetalhes->valor_codigo_detalhe_especifico_excluir);
        echo json_encode($resultadoExcluirDetalheEspecifico);
    }
}
?>