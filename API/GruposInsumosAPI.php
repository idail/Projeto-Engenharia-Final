<?php
//é importado a classe insumoscontroladora.php
require("../controladora/GrupoInsumosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$grupo_insumos_controladora = new GrupoInsumosControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API grupoinsumosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //e verificado se o parametro processo_grupo_insumos existe e caso exista entrara na condicao if
    if(isset($_POST["processo_grupo_insumos"]))
    {
            //e declarada a variavel $recebe_ProcessoGrupoInsumos que ira receber o valor vindo da variavel processo_grupo_insumos
            $recebe_ProcessoGrupoInsumos = $_POST["processo_grupo_insumos"];
            //e verificado se o valor recebido na variavel $recebe_ProcessoGrupoInsumos e igual a inserir_grupo_principais_insumos e caso seja entrada na condicao if
            if($recebe_ProcessoGrupoInsumos == "inserir_grupo_principais_insumos")
            {
                //e declarada a variavel $recebe_MarcacaoGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebe_MarcacaoGP = htmlspecialchars($_POST["valor_MarcacaoGP"],ENT_QUOTES);
                //e declarada a variavel $recebe_NGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebe_NGP = htmlspecialchars($_POST["valor_NGP"],ENT_QUOTES);
                //e declarada a variavel $recebe_NomeGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebe_NomeGP = htmlspecialchars($_POST["valor_DescGP"],ENT_QUOTES);
                
                //e feito validação se todas as variaveis estao diferentes de vazias e caso estejam entrara no if
                if(!empty($recebe_MarcacaoGP) && !empty($recebe_NGP) && !empty($recebe_NomeGP))
                {
                    //e declarada a variavel $grupo_insumos_controladora que ira receber o objeto da classe grupoinsumoscontroladora no instanciamento
                    

                    //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGIP
                    $resultado_verificaRDGIP = $grupo_insumos_controladora->verificaRDGIP($recebe_NGP,$recebe_NomeGP);

                    
                    //e verificado se o valor da variavel $resultado_verificaRDGIP e true e sendo entrara no if
                    if($resultado_verificaRDGIP)
                    {
                        echo json_encode("Número do grupo principal insumo e nome do grupo principal insumo já cadastrado");
                    //caso nao seja true entrara no else e ira cadastrar o grupo insumo principal
                    }else{
                        //e declarada a variavel $resultado_InserirGPInsumos que ira receber o valor do metodo inserir_GPInsumos
                        $resultado_InserirGPInsumos = $grupo_insumos_controladora->inserir_GPInsumos($recebe_NGP,$recebe_NomeGP,$recebe_MarcacaoGP);
                        // e imprimido cofificado em json o valor da variavel $resultado_InserirGPInsumos
                        echo json_encode($resultado_InserirGPInsumos);
                    }
                }else
                {
                    //caso todas estejam vazias e retornado a mensagem abaixo
                    echo json_encode("Favor preencher os campos");
                }
            //caso seja igual a inserir_grupos_secundarios_insumos entrara no elseif
            }elseif($recebe_ProcessoGrupoInsumos == "inserir_grupo_secundarios_insumos")
            {
                //e declarada a variavel $recebe_NGS que ira receber o valor do parametro valor_NGS, e utilizada htmlspecialchars por questao de segurança
                $recebe_NGS = htmlspecialchars($_POST["valor_NGS"],ENT_QUOTES);
                //e declarada a variavel $recebe_NomeGS que ira receber o valor do parametro valor_DescGS, e utilizada htmlspecialchars por questao de segurança
                $recebe_NomeGS = $_POST["valor_DescGS"];
                //e declarada a variavel $recebe_CodigoGP que ira receber o valor do parametro valor_ListaGP, e utilizada htmlspecialchars por questao de segurança
                $recebe_CodigoGP = $_POST["valor_ListaGP"];

                //e verificado se o valor das variaveis e diferente de vazio e sendo entrara no if
                if(!empty($recebe_NGS) && !empty($recebe_NomeGS) && !empty($recebe_CodigoGP))
                {
                    //e criado a variavel $grupos_insumos_controladora que ira receber o objeto da classe GrupoInsumosControladora
                    

                    //e declarava a variavel $resultado_verificaRDGIS que ira receber o retorno do metodo verificaRDGIS
                    $resultado_verificaRDGIS = $grupo_insumos_controladora->verificaRDGIS($recebe_NGS,$recebe_NomeGS);

                    
                    //e verificado se o valor da variavel $resultado_verificaRDGIS e true e sendo entrara no if
                    if($resultado_verificaRDGIS)
                    {
                        echo json_encode("Número do grupo secundario e nome do grupo secundario já cadastrado");
                    //caso nao seja true entrara no else e ira cadastrar o grupo insumo secundario
                    }else{
                        //e declarada a variavel $resultado_InserirGPInusmos que ira receber o retorno da insercao de grupo insumos secundarios
                        $resultado_InserirGPSInsumos = $grupo_insumos_controladora->inserir_GSInsumos($recebe_NGS,$recebe_NomeGS,$recebe_CodigoGP);
                        //e impprimido o valor da variavel $resultado_InserirGPInusmos codificado em json
                        echo json_encode($resultado_InserirGPSInsumos);
                    }
                }else{
                    //caso estejam vazias sera retornado a mensagem abaixo codificado em json
                    echo json_encode("Favor preencher os campos");
                }
            }
    }
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API grupoinsumosapi
}elseif($_SERVER["REQUEST_METHOD"] === "GET")
{
    //e declarada a variavel $recebe_ProcessoGrupoInsumos que ira receber o valor do parametro processo_grupo_insumos, e utilizado htmlspecialchars por questao de segurança
    $recebe_ProcessoGrupoInsumos = htmlspecialchars($_GET["processo_grupo_insumos"],ENT_QUOTES);
    //e verificado se a variavel $recebe_ProcessosGrupoInsumos e igual a buscar_gp_insumos e sendo entrara no if
    if($recebe_ProcessoGrupoInsumos == "buscar_gp_insumos")
    {
        //e declarada a variavel $grupo_insumos_controladora que ira recebere o objeto da classe GrupoInsumosControladora
        
        //e declarada a variavel $registros_GPInusmos que ira receber a busca dos grupos principais de insumos
        $registros_GPInsumos = $grupo_insumos_controladora->buscar_RegistrosGPInsumos();
        //e imprimido o valor da variavel $registros_GPInsumos cofificado em json
        echo json_encode($registros_GPInsumos);
    //caso o valor da variavel $recebe_ProcessoGrupoInsumos seja igual a BuscarGIPS entrara no elseif
    }elseif($recebe_ProcessoGrupoInsumos === "buscar_gp_insumos_totais"){
        
        $registros_GPInsumosTotais = $grupo_insumos_controladora->buscar_GruposIPTotais();
        echo json_encode($registros_GPInsumosTotais);
    }elseif($recebe_ProcessoGrupoInsumos == "BuscarGIPS")
    {  
        //e declarada a variavel $valor_FiltroGPI que ira receber o valor do filtro do parametro valor_FiltroGPI, e utilizado htmlspecialchars por questao de segurança
        $valor_FiltroGPI = htmlspecialchars($_GET["valor_FiltroGPI"],ENT_QUOTES);

        //caso o valor da variavel $valor_FiltroGPI seja igual a numero_gp sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        if($valor_FiltroGPI == "numero_gp")
            $filtro_GPI = $_GET["valor_FiltroGPI"];
        //caso o valor da variavel $valor_FiltroGPI seja igual a numero_gs sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        elseif($valor_FiltroGPI == "numero_gs")
            $filtro_GPI = $_GET["valor_FiltroGPI"];
        //caso o valor da variavel $valor_FiltroGPI seja igual a nome_gp sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        elseif($valor_FiltroGPI == "nome_gp")
            $filtro_GPI = $_GET["valor_FiltroGPI"];
        //caso o valor da variavel $valor_FiltroGPI seja igual a nome_gs sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        elseif($valor_FiltroGPI == "nome_gs")
            $filtro_GPI = $_GET["valor_FiltroGPI"];
        //caso o valor da variavel $valor_FiltroGPI seja igual a todos sera atribuido a variavel $filtro_GPI o de todos
        else
            $filtro_GPI = "todos";

        //e declarada a variavel $valor_BuscaGPI que ira receber o valor do filtro do parametro valor_BuscaGPI, e utilizado htmlspecialchars por questao de segurança
        $valor_BuscaGPI = htmlspecialchars($_GET["valor_BuscaGPI"],ENT_QUOTES);

        //e verificado se a variavel $valor_BuscaGPI e diferente de vazio e sendo entrara no if
        if(!empty($valor_BuscaGPI))
        //e atribuido a variavel $busca_GPO o valor recebido no parametro valor_BucaGPI
            $busca_GPI = $_GET["valor_BuscaGPI"];
        else
        //senao e atribuido o valor de todos a variavel $busca_GPI
            $busca_GPI = "todos";


        //$finais = "Filtro selecionado:".$filtro_GPI."\nValor busca:".$valor_BuscaGPI;
        //e declarada a variavel $grupos_insumos_controladora que ira receber o objeto da classe GrupoInsumos Controladora no instanciamento
        
        //e declarada a variavel $registros_GruposIPS que ira receber a busca pelos grupo insumos principais secundarios
        $registros_GruposIPS = $grupo_insumos_controladora->buscar_GruposIPS($filtro_GPI,$busca_GPI);
        //e imprimido o valor codificado em json da variavel $registros_GruposIPS
        echo json_encode($registros_GruposIPS);
        //var_dump($registros_GruposIPS);
    }elseif($recebe_ProcessoGrupoInsumos === "buscar_numerogp")
    {
        $recebe_valorngs = $_GET["valor_numerogp"];
        
        $resultado_NGPI = $grupo_insumos_controladora->busca_NPGIS($recebe_valorngs);
        echo json_encode($resultado_NGPI);
    }else if($recebe_ProcessoGrupoInsumos === "buscar_ngpi_gerafilho")
    {
        // $recebeCodigoGPI = $_GET["valor_numerogp"];
        // $resultadoNGPI = $grupo_insumos_controladora->buscaNGPIGeraFilho($recebeCodigoGPI);
        // echo json_encode($resultadoNGPI);
    }else if($recebe_ProcessoGrupoInsumos === "buscar_grupos_insumos_principais_cadastramento_grupos_insumos_principais_reserva")
    {
        $resultado_busca_grupos_insumos_principais_cadastrmento_grupos_insumos_principais_reserva = $grupo_insumos_controladora->buscarGruposInsumosPrincipaisCadastramentoGruposInsumosPrincipaisReserva();
        echo json_encode($resultado_busca_grupos_insumos_principais_cadastrmento_grupos_insumos_principais_reserva);
    }else if($recebe_ProcessoGrupoInsumos === "buscar_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva")
    {
        $resultado_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva = $grupo_insumos_controladora->buscarGruposInsumosSecundariosCadastramentoGruposInsumosSecundariosReserva();
        echo json_encode($resultado_busca_grupos_insumos_secundarios_cadastramento_grupos_insumos_secundarios_reserva);
    }
}
?>