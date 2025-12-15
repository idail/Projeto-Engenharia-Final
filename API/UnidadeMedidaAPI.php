<?php
//é importado a classe unidademedidacontroladora.php
require("../controladora/UnidadeMedidaControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_detalhes existe e caso existe sera entrado no if
$registros_dp = array();
$codigos_insumos_registrado = array();

$unidade_medida_controladora = new UnidadeMedidaControladora();

//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API unidademedidaapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //verifica se o parametro processo_unidade_medida existe e existindo entrara no if
    if(isset($_POST["processo_unidade_medida"]))
    {
        //e declarada a variavel $recebe_ProcessoUnidadeMedida que recebe o valor da variavel processo_unidade_medida
        $recebe_ProcessoUnidadeMedida = $_POST["processo_unidade_medida"];

        
        //e verificado se o valor da variavel recebe_ProcessoUnidadeMedida e igual a InserirUM e caso for sera efetuado o processo para cadastrar unidade de medida
        if($recebe_ProcessoUnidadeMedida  == "InserirUM")
        {
            //e declarada a variavel $recebe_SiglaUM que ira receber oque foi digitado no formulario pelo usuario , e feito o filtro pelo htmlspecialchars por questao de segurança
            $recebe_SiglaUM = htmlspecialchars($_POST["valor_SiglaUM"],ENT_QUOTES);
            //e declarada a variavel $recebe_DescUM que ira receber oque foi digitado no formulario pelo usuario , e feito o filtro pelo htmlspecialchars por questao de segurança
            $recebe_DescUM = htmlspecialchars($_POST["valor_DescUM"],ENT_QUOTES);

            //e verificado se a variavel recebe_SiglaUM e recebe_DescUM e diferente de vazio e caso seja entrara no if
            if(!empty($recebe_SiglaUM) && !empty($recebe_DescUM))
            {
                //e declarada a variavel $unidade_medida_controladora que ira receber o objeto no instanciamento da classe unidademedidacontroladora
                $unidade_medida_controladora = new UnidadeMedidaControladora();

                //declarada a variavel $resultado_VerificaRDUM que ira receber o retorno do metodo verificaRDUM
                $resultado_VerificaRDUM = $unidade_medida_controladora->verificaRDUM($recebe_SiglaUM,$recebe_DescUM);

                
                // //e verificado se o valor da variavel $resultado_VerificaRDUM e igual a true e sendo entrara no if
                if($resultado_VerificaRDUM)
                {
                    echo json_encode("Sigla da unidade de medida e descricao da unidade de medida ja cadastrados");
                //caso seja false entrara no else e efetuara o cadastro da unidade de medida
                }else{
                    //e declarada a variavel $resultado_InserirUm que ira receber o resultado do metodo inserir_UM
                     $resultado_InserirUM = $unidade_medida_controladora->inserir_UM($recebe_SiglaUM,$recebe_DescUM);
                     //e imprimido o valor da variavel $resultado_InserirUM codificado em json
                     echo json_encode($resultado_InserirUM);
                }
            }
        //e verificado se o valor da variavel recebe_ProcessoUnidadeMedida e igual a BuscarUM e caso for sera efetuado o processo para buscar unidade de medida
        }
    }
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API tabelaapi
}elseif($_SERVER["REQUEST_METHOD"] === "GET")
{
    //e verificado se existe o parametro $_GET["processo_unidade_medida"] e existindo entrara no if
    if(isset($_GET["processo_unidade_medida"]))
    {
        //e declarada a variavel $recebe_ProcessoUnidadeMedida que recebe o valor da variavel processo_unidade_medida
        $recebe_ProcessoUnidadeMedida = htmlspecialchars($_GET["processo_unidade_medida"],ENT_QUOTES);

        //e verificado se o valor da variavel $recebe_ProcessoUnidadeMedida e igual a BuscarUM e sendo igual entrara no if
        if($recebe_ProcessoUnidadeMedida == "BuscarUnidadeMedidaInsumo")
        { 
            //e declarada a variavel $valor_FiltroUM que ira receber oque foi digitado no formulario pelo usuario para pesquisa da unidade de medida, e feito o filtro pelo htmlspecialchars por questao de segurança
            $valor_FiltroUM = htmlspecialchars($_GET["valor_FiltroUnidadeM"],ENT_QUOTES);
            
            //e verificado se o valor da variavel $valor_FiltroUM e igual a sigla e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            if($valor_FiltroUM == "sigla")
                $filtro_UM = "sigla";
            //e verificado se o valor do parametro $valor_FiltroUM e igual a descricao e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            elseif($valor_FiltroUM == "descricao")
                $filtro_UM = "descricao";
            //e verificado se o valor do parametro $valor_FiltroUM e igual a todos e caso seja sera atribuido a variavel $filtro_UM o valor do parametro
            else
                $filtro_UM = "todos";

            //e declarada a variavel $busca_UM que ira receber oque foi digitado no formulario pelo usuario para pesquisa da unidade de medida, e feito o filtro pelo htmlspecialchars por questao de segurança
            $busca_UM = htmlspecialchars($_GET["valor_BuscaUnidadeM"],ENT_QUOTES);
            
            //e verificado se a variavel busca_UM e diferente de vazia e sendo entrara no if
            if(!empty($busca_UM))
            //e variavel $busca_UM recebera o valor para busca vindo do formulario para pesquisa de unidade de medida
                $busca_UM = $_GET["valor_BuscaUnidadeM"];
            else
            //caso esteja vazio sera atribuido a variavel $busca_UM o valor de todos
                $busca_UM = "todos";
            
            //e declarada a variavel $unidade_medida_controladora que ira receber o objeto de classse UnidadeMedidaControladora no instanciamento
            $unidade_medida_controladora = new UnidadeMedidaControladora();
            //e declarada a variavel $resultado_BuscaUM que ira receber os regisotrs da busca pela unidade de medida
            $resultado_BuscaUM = $unidade_medida_controladora->buscar_UM($filtro_UM,$busca_UM);
            //e retornado o valor da variavel $resultado_BuscaUM codificado em json
            echo json_encode($resultado_BuscaUM);
        }else if($recebe_ProcessoUnidadeMedida === "BuscarUnidadeMedidaOrcamento")
        {
            $recebe_filtro_unidade_medida_orcamento = $_GET["valor_filtro_unidade_medida_orcamento"];

            if($recebe_filtro_unidade_medida_orcamento == "sigla_unidade_medida_orcamento")
                $filtro_unidade_medida_orcamento = "sigla";
            elseif($recebe_filtro_unidade_medida_orcamento == "descricao_unidade_medida_orcamento")
                $filtro_unidade_medida_orcamento = "descricao";
            else
                $filtro_unidade_medida_orcamento = "todos";
    
            if(!empty($_GET["valor_busca_unidade_medida_orcamento"]))
                $recebe_busca_unidade_medida_orcamento = $_GET["valor_busca_unidade_medida_orcamento"];
            else
                $recebe_busca_unidade_medida_orcamento = $_GET["valor_busca_unidade_medida_orcamento"];
    
            $resultado_busca_unidade_medida_orcamento = $unidade_medida_controladora->buscar_UM($filtro_unidade_medida_orcamento,$recebe_busca_unidade_medida_orcamento);

            //$verificando = $recebe_filtro_unidade_medida_orcamento." - ".$recebe_busca_unidade_medida_orcamento;
    
            echo json_encode($resultado_busca_unidade_medida_orcamento);
        }else if($recebe_ProcessoUnidadeMedida === "buscar_unidade_medida_insumos_cadastramento_unidade_medida_insumos_reserva")
        {
            $resultado_busca_unidade_medida_insumos_cadastramento_unidade_medida_insumos_reserva = $unidade_medida_controladora->buscarUnidadeMedidaInsumosPrincipaisCadastramentoUnidadeMedidaInsumosPrincipaisReserva();
            echo json_encode($resultado_busca_unidade_medida_insumos_cadastramento_unidade_medida_insumos_reserva);
        }
    }
}
?>