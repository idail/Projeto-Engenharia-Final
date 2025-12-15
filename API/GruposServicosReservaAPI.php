<?php
require("../controladora/GrupoServicosReservaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET , DELETE");

$grupos_servicos_reserva_controladora = new GrupoServicosReservaControladora();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $processo_grupo_servicos_principais_reserva = $_POST["processo_grupo_servicos_principais_reserva"];

    if ($processo_grupo_servicos_principais_reserva === "inserir_grupos_servicos_principais_reserva") {
        $recebe_registros_grupos_servicos_principais_reserva = $_POST["valor_registros_grupos_servicos_principais_reserva"];

        $resultado_cadastro_grupos_servicos_principais_reserva = $grupos_servicos_reserva_controladora->cadastrarGruposServicosPrincipaisReserva($recebe_registros_grupos_servicos_principais_reserva);
        echo json_encode($resultado_cadastro_grupos_servicos_principais_reserva);
    } else if ($processo_grupo_servicos_principais_reserva === "inserir_grupos_servicos_secundarios_reserva") {
        $recebe_registros_grupos_servicos_secundarios_reserva = $_POST["valor_registro_grupos_servicos_secundarios_reserva"];

        $resultado_cadastro_grupos_servicos_secundarios_reserva = $grupos_servicos_reserva_controladora->cadastrarGruposServicosSecundariosReserva($recebe_registros_grupos_servicos_secundarios_reserva);

        echo json_encode($resultado_cadastro_grupos_servicos_secundarios_reserva);
    } else if ($processo_grupo_servicos_principais_reserva === "inserir_grupo_principais_servicos_reserva") {
        //e declarada a variavel $recebe_MarcacaoGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
        $recebeMarcacaoGrupoPrincipalServicos = htmlspecialchars($_POST["valor_marcacao_grupo_principal_servicos"], ENT_QUOTES);
        //e declarada a variavel $recebe_NGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
        $recebeNumeroGrupoPrincipalServicos = htmlspecialchars($_POST["valor_numero_grupo_principal_servicos"], ENT_QUOTES);
        //e declarada a variavel $recebe_NomeGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
        $recebeNomeGrupoPrincipalServicos = htmlspecialchars($_POST["valor_descricao_grupo_principal_servicos"], ENT_QUOTES);

        //e feito validação se todas as variaveis estao diferentes de vazias e caso estejam entrara no if
        if (!empty($recebeMarcacaoGrupoPrincipalServicos) && !empty($recebeNumeroGrupoPrincipalServicos) && !empty($recebeNomeGrupoPrincipalServicos)) {

            //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGIP
            $resultadoVerificaRegistroDuplicadoGrupoPrincipaisServicos =
                $grupos_servicos_reserva_controladora->VerificaRegistroDuplicadoGrupoServicosPricipaisReserva($recebeNumeroGrupoPrincipalServicos, $recebeNomeGrupoPrincipalServicos);


            //e verificado se o valor da variavel $resultado_verificaRDGIP e true e sendo entrara no if
            if ($resultadoVerificaRegistroDuplicadoGrupoPrincipaisServicos) {
                echo json_encode("Numero do grupo principal servicos e nome do grupo principal servicos ja cadastrado");
                //caso nao seja true entrara no else e ira cadastrar o grupo insumo principal
            } else {
                //e declarada a variavel $resultado_InserirGPInsumos que ira receber o valor do metodo inserir_GPInsumos
                $resultadoCadastrarGruposPrincipaisServicos = $grupos_servicos_reserva_controladora->CadastrarGruposPrincipaisServicosReserva(
                    $recebeNumeroGrupoPrincipalServicos,
                    $recebeNomeGrupoPrincipalServicos,
                    $recebeMarcacaoGrupoPrincipalServicos
                );
                // e imprimido cofificado em json o valor da variavel $resultado_InserirGPInsumos
                echo json_encode($resultadoCadastrarGruposPrincipaisServicos);
            }
        } else {
            //caso todas estejam vazias e retornado a mensagem abaixo
            echo json_encode("Favor preencher os campos");
        }
    } else if ($processo_grupo_servicos_principais_reserva === "inserir_grupo_secundarios_servicos_reserva") {
        //e declarada a variavel $recebe_NGS que ira receber o valor do parametro valor_NGS, e utilizada htmlspecialchars por questao de segurança
        $recebeNumeroGrupoSecundarioServicos = htmlspecialchars($_POST["valor_numero_grupo_secundario_servicos"], ENT_QUOTES);
        //e declarada a variavel $recebe_NomeGS que ira receber o valor do parametro valor_DescGS, e utilizada htmlspecialchars por questao de segurança
        $recebeNomeGrupoSecundarioServicos = $_POST["valor_descricao_grupo_secundario_servicos"];
        //e declarada a variavel $recebe_CodigoGP que ira receber o valor do parametro valor_ListaGP, e utilizada htmlspecialchars por questao de segurança
        $recebeCodigoGrupoPrincipalSecundarioServicos = $_POST["valor_codigo_grupo_principal_secundario_servicos"];

        //e verificado se o valor das variaveis e diferente de vazio e sendo entrara no if
        if (!empty($recebeNumeroGrupoSecundarioServicos) && !empty($recebeNomeGrupoSecundarioServicos) && !empty($recebeCodigoGrupoPrincipalSecundarioServicos)) {

            //e declarava a variavel $resultado_verificaRDGIS que ira receber o retorno do metodo verificaRDGIS
            $resultadoVerificadoRegistroDuplicadoGrupoSecundarioServicos = 
            $grupos_servicos_reserva_controladora->VerificaRegistroDuplicadoGruposServicosSecundariosReserva($recebeNomeGrupoSecundarioServicos);


            //e verificado se o valor da variavel $resultado_verificaRDGIS e true e sendo entrara no if
            if ($resultadoVerificadoRegistroDuplicadoGrupoSecundarioServicos) {
                echo json_encode("Numero do grupo secundario e nome do grupo secundario ja cadastrado");
                //caso nao seja true entrara no else e ira cadastrar o grupo insumo secundario
            } else {
                //e declarada a variavel $resultado_InserirGPInusmos que ira receber o retorno da insercao de grupo insumos secundarios
                $resultadoCadastrarGruposSecundariosServicos = $grupos_servicos_reserva_controladora->CadastrarGruposSecundariosServicosReserva(
                    $recebeNumeroGrupoSecundarioServicos,
                    $recebeNomeGrupoSecundarioServicos,
                    $recebeCodigoGrupoPrincipalSecundarioServicos
                );
                //e impprimido o valor da variavel $resultado_InserirGPInusmos codificado em json
                echo json_encode($resultadoCadastrarGruposSecundariosServicos);
            }
        } else {
            //caso estejam vazias sera retornado a mensagem abaixo codificado em json
            echo json_encode("Favor preencher os campos");
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_grupo_servicos_principais_reserva = $_GET["processo_grupo_servicos_principais_reserva"];

    if ($processo_grupo_servicos_principais_reserva === "buscar_registros_iguais_grupos_servicos_principais") {
        $resultado_busca_grupos_iguais_grupos_servicos_principais = $grupos_servicos_reserva_controladora->buscarRegistrosIguaisGruposServicosPrincipais();
        echo json_encode($resultado_busca_grupos_iguais_grupos_servicos_principais);
    } else if ($processo_grupo_servicos_principais_reserva === "buscar_registros_iguais_grupos_servicos_secundarios") {
        $resultado_busca_grupos_iguais_grupos_servicos_secundarios_principais = $grupos_servicos_reserva_controladora->buscarRegistrosIguaisGruposServicosSecundarios();
        echo json_encode($resultado_busca_grupos_iguais_grupos_servicos_secundarios_principais);
    } else if ($processo_grupo_servicos_principais_reserva === "buscar_grupo_principais_secundarios_servicos_reserva") {
        $recebe_valor_filtro_busca_grupo_principal_secundarios_servicos_reserva = $_GET["valor_FiltroBuscaGPSS"];

        $recebe_valor_busca_grupo_principal_secundarios_servicos_reserva = $_GET["valor_BuscaGPSS"];

        $resultado_busca_grupo_principal_secundarios_servicos_reserva =
            $grupos_servicos_reserva_controladora->BuscarGruposPrincipaisSecundariosServicosReserva(
                $recebe_valor_filtro_busca_grupo_principal_secundarios_servicos_reserva,
                $recebe_valor_busca_grupo_principal_secundarios_servicos_reserva
            );

        echo json_encode($resultado_busca_grupo_principal_secundarios_servicos_reserva);
    } else if ($processo_grupo_servicos_principais_reserva === "buscar_todos_grupos_principais_servicos_reserva") {
        $registrosGruposPrincipaisServicos = $grupos_servicos_reserva_controladora->BuscarTodosGruposPrincipaisServicosReserva();

        echo json_encode($registrosGruposPrincipaisServicos);
    } else if ($processo_grupo_servicos_principais_reserva === "busca_numero_grupos_servicos_principal_reserva") {
        $registroNumeroGrupoServicosPrincipais = $grupos_servicos_reserva_controladora->BuscaNumeroGruposServicosPrincipaisReserva();

        echo json_encode($registroNumeroGrupoServicosPrincipais);
    } else if ($processo_grupo_servicos_principais_reserva === "busca_numero_grupo_secundario_servico_reserva") {
        $recebeCodigoGrupoPrincipalServicos = $_GET["valor_codigo_grupo_principal_servicos"];

        $resultadoBuscaNumeroGrupoSecundarioServicos = $grupos_servicos_reserva_controladora->BuscaNumeroGruposSecundariosServicosReserva($recebeCodigoGrupoPrincipalServicos);

        echo json_encode($resultadoBuscaNumeroGrupoSecundarioServicos);
    }
}
?>