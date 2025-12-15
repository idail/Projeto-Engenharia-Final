<?php
//é importado a classe unidademedidacontroladora.php
require("../controladora/UnidadeMedidaServicosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");

$unidadeMSC = new UnidadeMedidaServicosControladora();
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //verifica se o parametro processo_unidade_medida existe e existindo entrara no if
    if(isset($_POST["processo_unidade_medida_servicos"]))
    {
        //e declarada a variavel $recebe_ProcessoUnidadeMedida que recebe o valor da variavel processo_unidade_medida
        $recebeProcessoUnidadeMedidaServicos = $_POST["processo_unidade_medida_servicos"];

        if($recebeProcessoUnidadeMedidaServicos === "inserirUMS")
        {
            $recebeSUMS = $_POST["valor_SUMS"];

            $recebeDUMS = $_POST["valor_DUMS"];

            if(!empty($recebeSUMS) && !empty($recebeDUMS))
            {
                $resultadoVerificaDUMS = $unidadeMSC->VerificaRDUMS($recebeSUMS,$recebeDUMS);

                if($resultadoVerificaDUMS)
                {
                    echo json_encode("Sigla da unidade de medida e descricao da unidade de medida servicos ja cadastrados");
                }else{
                    $resultadoCadastroUMS = $unidadeMSC->CadastrarUMS($recebeSUMS,$recebeDUMS);
                    echo json_encode($resultadoCadastroUMS);
                }
            }else{
                echo json_encode("Favor verificar o preenchimento dos campos");
            }
        }
    }
}elseif($_SERVER["REQUEST_METHOD"] === "GET")
{
    //e verificado se existe o parametro $_GET["processo_unidade_medida"] e existindo entrara no if
    if(isset($_GET["processo_unidade_medida_servicos"]))
    {
        //e declarada a variavel $recebe_ProcessoUnidadeMedida que recebe o valor da variavel processo_unidade_medida
        $recebe_ProcessoUnidadeMedida = htmlspecialchars($_GET["processo_unidade_medida_servicos"],ENT_QUOTES);

        //e verificado se o valor da variavel $recebe_ProcessoUnidadeMedida e igual a BuscarUM e sendo igual entrara no if
        if($recebe_ProcessoUnidadeMedida == "BuscarUMS")
        { 
            //e declarada a variavel $valor_FiltroUM que ira receber oque foi digitado no formulario pelo usuario para pesquisa da unidade de medida, e feito o filtro pelo htmlspecialchars por questao de segurança
            $valorFiltroUMS = htmlspecialchars($_GET["valor_FiltroUMS"],ENT_QUOTES);
            
            //e verificado se o valor da variavel $valor_FiltroUM e igual a sigla e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            if($valorFiltroUMS == "sigla_unidade_medida_servicos")
                $filtro_UMS = "sigla_unidade_medida_servicos";
            //e verificado se o valor do parametro $valor_FiltroUM e igual a descricao e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            elseif($valorFiltroUMS == "descricao_unidade_medida_servicos")
                $filtro_UMS = "descricao_unidade_medida_servicos";
            //e verificado se o valor do parametro $valor_FiltroUM e igual a todos e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            else
                $filtro_UMS = "todos";

            //e declarada a variavel $busca_UM que ira receber oque foi digitado no formulario pelo usuario para pesquisa da unidade de medida, e feito o filtro pelo htmlspecialchars por questao de segurança
            $busca_UMS = htmlspecialchars($_GET["valor_BuscaUMS"],ENT_QUOTES);
            
            //e verificado se a variavel busca_UM e diferente de vazia e sendo entrara no if
            if(!empty($busca_UMS))
            //e variavel $busca_UM recebera o valor para busca vindo do formulario para pesquisa de unidade de medida
                $busca_UMS = $_GET["valor_BuscaUMS"];
            else
            //caso esteja vazio sera atribuido a variavel $busca_UM o valor de todos
                $busca_UMS = "todos";
            
            //e declarada a variavel $resultado_BuscaUM que ira receber os regisotrs da busca pela unidade de medida
            $resultado_BuscaUMS = $unidadeMSC->BuscarUMS($filtro_UMS,$busca_UMS);
            //e retornado o valor da variavel $resultado_BuscaUM codificado em json
            echo json_encode($resultado_BuscaUMS);
        }else if($recebe_ProcessoUnidadeMedida === "buscar_unidade_medida_servicos_cadastramento_unidade_medida_servicos_reserva")
        {
            $resultado_busca_unidade_medida_servicos_cadastramento_unidade_medida_servicos_reserva = $unidadeMSC->buscarUnidadeMedidaServicosPrincipaisCadastramentoUnidadeMedidaServicosPrincipaisReserva();
            echo json_encode($resultado_busca_unidade_medida_servicos_cadastramento_unidade_medida_servicos_reserva);
        }else if($recebe_ProcessoUnidadeMedida === "buscar_unidade_medida_composicao_especifica")
        {
            $recebe_filtro_busca_unidade_medida_composicao_especifica = $_GET["valor_filtro_busca_unidade_medida_composicao_especifica"];

            $recebe_valor_busca_unidade_medida_composicao_especifica = $_GET["valor_busca_unidade_medida_composicao_especifica"];

            $resultado_busca_unidade_medida_composicao_especifica = 
            $unidadeMSC->buscarUnidadeMedidaComposicaoEspecifica($recebe_filtro_busca_unidade_medida_composicao_especifica,$recebe_valor_busca_unidade_medida_composicao_especifica);

            echo json_encode($resultado_busca_unidade_medida_composicao_especifica);
        }
    }
}