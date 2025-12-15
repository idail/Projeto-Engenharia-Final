<?php

require("../controladora/GrupoInsumosReservaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET , DELETE");

$grupos_insumos_principais_reserva_controladora = new GrupoInsumosReservaControladora();

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_grupo_insumos_principais_reserva = $_POST["processo_grupo_insumos_principais_reserva"];

    if($processo_grupo_insumos_principais_reserva === "inserir_grupos_insumos_principais_reserva")
    {
        $recebe_registros_grupos_insumos_principais_reserva = $_POST["valor_registros_grupos_insumos_principais_reserva"];

        $resultado_cadastro_grupos_insumos_principais_reserva = $grupos_insumos_principais_reserva_controladora->cadastrarGruposInsumosPrincipaisReserva($recebe_registros_grupos_insumos_principais_reserva);
        echo json_encode($resultado_cadastro_grupos_insumos_principais_reserva);
    }else if($processo_grupo_insumos_principais_reserva === "inserir_grupos_insumos_secundarios_reserva")
    {
        $recebe_registros_grupos_insumos_secundarios_reserva = $_POST["valor_registro_grupos_insumos_secundarios_reserva"];
        
        $resultado_cadastro_grupos_insumos_secundarios_reserva = $grupos_insumos_principais_reserva_controladora->cadastrarGruposInsumosSecundariosReserva($recebe_registros_grupos_insumos_secundarios_reserva);
        
        echo json_encode($resultado_cadastro_grupos_insumos_secundarios_reserva);
    }else if($processo_grupo_insumos_principais_reserva === "inserir_grupos_insumos_principais_reserva_unico")
    {
        
        $recebe_MarcacaoGP = htmlspecialchars($_POST["valor_MarcacaoGP"],ENT_QUOTES);
        
        $recebe_NGP = htmlspecialchars($_POST["valor_NGP"],ENT_QUOTES);
        
        $recebe_NomeGP = htmlspecialchars($_POST["valor_DescGP"],ENT_QUOTES);
                
        
        if(!empty($recebe_MarcacaoGP) && !empty($recebe_NGP) && !empty($recebe_NomeGP))
        {
            $resultado_verificaRDGIP = $grupos_insumos_principais_reserva_controladora->verifica_registro_duplicado_grupos_principal_insumos_reserva($recebe_NGP,$recebe_NomeGP);
                
            if($resultado_verificaRDGIP)
            {
              echo json_encode("Número do grupo principal insumo e nome do grupo principal insumo já cadastrado");
            }else{
              $resultado_InserirGPInsumos = $grupos_insumos_principais_reserva_controladora->inserir_grupo_principal_insumos_reserva($recebe_NGP,$recebe_NomeGP,$recebe_MarcacaoGP);
              echo json_encode($resultado_InserirGPInsumos);
            }
            }else
            {
              echo json_encode("Favor preencher os campos");
            }
    }else if($processo_grupo_insumos_principais_reserva === "inserir_grupos_insumos_secundarios_reserva_unico")
    {
        
        $recebe_NGS = htmlspecialchars($_POST["valor_NGS"],ENT_QUOTES);
        
        $recebe_NomeGS = $_POST["valor_DescGS"];
        
        $recebe_CodigoGP = $_POST["valor_ListaGP"];

        
        if(!empty($recebe_NGS) && !empty($recebe_NomeGS) && !empty($recebe_CodigoGP))
        {
            $resultado_verificaRDGIS = $grupos_insumos_principais_reserva_controladora->verifica_registro_duplicado_grupos_secundarios_insumos_reserva($recebe_NGS,$recebe_NomeGS);

            if($resultado_verificaRDGIS)
            {
                echo json_encode("Número do grupo secundario e nome do grupo secundario já cadastrado");
            }else{
                $resultado_InserirGPSInsumos = $grupos_insumos_principais_reserva_controladora->inserir_grupos_insumos_secundarios_reserva($recebe_NGS,$recebe_NomeGS,$recebe_CodigoGP);
                echo json_encode($resultado_InserirGPSInsumos);
            }
        }else{
            echo json_encode("Favor preencher os campos");
        }
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_grupo_insumos_principais_reserva = $_GET["processo_grupo_insumos_principais_reserva"];

    if($processo_grupo_insumos_principais_reserva === "buscar_registros_iguais_grupos_insumos_principais")
    {
        $resultado_busca_grupos_iguais_grupos_insumos_principais = $grupos_insumos_principais_reserva_controladora->buscarRegistrosIguaisGruposInsumosPrincipais();
        echo json_encode($resultado_busca_grupos_iguais_grupos_insumos_principais);
    }else if($processo_grupo_insumos_principais_reserva === "buscar_registros_iguais_grupos_insumos_secundarios")
    {
        $resultado_busca_grupos_iguais_grupos_secundarios_principais = $grupos_insumos_principais_reserva_controladora->buscarRegistrosIguaisGruposInsumosSecundarios();
        echo json_encode($resultado_busca_grupos_iguais_grupos_secundarios_principais);
    }else if($processo_grupo_insumos_principais_reserva === "buscar_grupos_insumos_principais_secundarios")
    {
        //e declarada a variavel $valor_FiltroGPI que ira receber o valor do filtro do parametro valor_FiltroGPI, e utilizado htmlspecialchars por questao de segurança
        $valor_FiltroGPI = htmlspecialchars($_GET["valor_FiltroGPI"],ENT_QUOTES);

        // //caso o valor da variavel $valor_FiltroGPI seja igual a numero_gp sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        // if($valor_FiltroGPI == "numero_gp")
        //     $filtro_GPI = $_GET["valor_FiltroGPI"];
        // //caso o valor da variavel $valor_FiltroGPI seja igual a numero_gs sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        // elseif($valor_FiltroGPI == "numero_gs")
        //     $filtro_GPI = $_GET["valor_FiltroGPI"];
        // //caso o valor da variavel $valor_FiltroGPI seja igual a nome_gp sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        // elseif($valor_FiltroGPI == "nome_gp")
        //     $filtro_GPI = $_GET["valor_FiltroGPI"];
        // //caso o valor da variavel $valor_FiltroGPI seja igual a nome_gs sera atribuido a variavel $filtro_GPI o valor recebido no parametro valor_filtroGPI
        // elseif($valor_FiltroGPI == "nome_gs")
        //     $filtro_GPI = $_GET["valor_FiltroGPI"];
        // //caso o valor da variavel $valor_FiltroGPI seja igual a todos sera atribuido a variavel $filtro_GPI o de todos
        // else
        //     $filtro_GPI = "todos";

        //e declarada a variavel $valor_BuscaGPI que ira receber o valor do filtro do parametro valor_BuscaGPI, e utilizado htmlspecialchars por questao de segurança
        $valor_BuscaGPI = htmlspecialchars($_GET["valor_BuscaGPI"],ENT_QUOTES);

        // //e verificado se a variavel $valor_BuscaGPI e diferente de vazio e sendo entrara no if
        // if(!empty($valor_BuscaGPI))
        // //e atribuido a variavel $busca_GPO o valor recebido no parametro valor_BucaGPI
        //     $busca_GPI = $_GET["valor_BuscaGPI"];
        // else
        // //senao e atribuido o valor de todos a variavel $busca_GPI
        //     $busca_GPI = "todos";


        //$finais = "Filtro selecionado:".$filtro_GPI."\nValor busca:".$valor_BuscaGPI;
        //e declarada a variavel $grupos_insumos_controladora que ira receber o objeto da classe GrupoInsumos Controladora no instanciamento
        
        //e declarada a variavel $registros_GruposIPS que ira receber a busca pelos grupo insumos principais secundarios
        $registros_GruposIPS = $grupos_insumos_principais_reserva_controladora->buscarGruposInsumosPrincipaisSecundariosReserva($valor_FiltroGPI,$valor_BuscaGPI);
        //e imprimido o valor codificado em json da variavel $registros_GruposIPS
        echo json_encode($registros_GruposIPS);
        //var_dump($registros_GruposIPS);
    }else if($processo_grupo_insumos_principais_reserva === "buscar_todos_grupos_insumos_principais_reserva")
    {
        $registros_todos_grupos_insumos_principais_reserva = $grupos_insumos_principais_reserva_controladora->buscar_GruposIPTotaisReserva();
        echo json_encode($registros_todos_grupos_insumos_principais_reserva);
    }else if($processo_grupo_insumos_principais_reserva === "buscar_grupos_insumos_principais_reserva")
    {
        $registros_GPInsumosReserva = $grupos_insumos_principais_reserva_controladora->buscar_RegistrosGPInsumosReserva();
        
        echo json_encode($registros_GPInsumosReserva);
    }else if($processo_grupo_insumos_principais_reserva === "buscar_numero_principal_grupo_insumos_secundario_reserva")
    {
        $recebe_valorngs = $_GET["valor_numerogp"];
        
        $resultado_NGPI = $grupos_insumos_principais_reserva_controladora->busca_numero_principal_grupo_insumos_secundario_reserva($recebe_valorngs);
        echo json_encode($resultado_NGPI);
    }
}
?>