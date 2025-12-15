<?php
//é importado a classe insumoscontroladora.php
require("../controladora/GrupoServicosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if

$grupo_servicos_controladora = new GrupoServicosControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API grupoinsumosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    if(isset($_POST["processo_grupo_servicos"]))
    {
            //e declarada a variavel $recebe_ProcessoGrupoInsumos que ira receber o valor vindo da variavel processo_grupo_insumos
            $recebeProcessoGrupoServicos = $_POST["processo_grupo_servicos"];
            //e verificado se o valor recebido na variavel $recebe_ProcessoGrupoInsumos e igual a inserir_grupo_principais_insumos e caso seja entrada na condicao if
            if($recebeProcessoGrupoServicos == "inserir_grupo_principais_servicos")
            {
                //e declarada a variavel $recebe_MarcacaoGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebeMarcacaoGrupoPrincipalServicos = htmlspecialchars($_POST["valor_marcacao_grupo_principal_servicos"],ENT_QUOTES);
                //e declarada a variavel $recebe_NGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebeNumeroGrupoPrincipalServicos = htmlspecialchars($_POST["valor_numero_grupo_principal_servicos"],ENT_QUOTES);
                //e declarada a variavel $recebe_NomeGP abaixo para receber o valor informado pelo usuario no formulario , e utilizada htmlspecialchars por questao de segurança
                $recebeNomeGrupoPrincipalServicos = htmlspecialchars($_POST["valor_descricao_grupo_principal_servicos"],ENT_QUOTES);
                
                //e feito validação se todas as variaveis estao diferentes de vazias e caso estejam entrara no if
                if(!empty($recebeMarcacaoGrupoPrincipalServicos) && !empty($recebeNumeroGrupoPrincipalServicos) && !empty($recebeNomeGrupoPrincipalServicos))
                {

                    //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGIP
                    $resultadoVerificaRegistroDuplicadoGrupoPrincipaisServicos = $grupo_servicos_controladora->VerificaRegistroDuplicadoGrupoServicosPricipais($recebeNumeroGrupoPrincipalServicos,$recebeNomeGrupoPrincipalServicos);

                    
                    //e verificado se o valor da variavel $resultado_verificaRDGIP e true e sendo entrara no if
                    if($resultadoVerificaRegistroDuplicadoGrupoPrincipaisServicos)
                    {
                        echo json_encode("Numero do grupo principal servicos e nome do grupo principal servicos ja cadastrado");
                    //caso nao seja true entrara no else e ira cadastrar o grupo insumo principal
                    }else{
                        //e declarada a variavel $resultado_InserirGPInsumos que ira receber o valor do metodo inserir_GPInsumos
                        $resultadoCadastrarGruposPrincipaisServicos = $grupo_servicos_controladora->CadastrarGruposServicosPrincipais($recebeNumeroGrupoPrincipalServicos,
                        $recebeNomeGrupoPrincipalServicos,$recebeMarcacaoGrupoPrincipalServicos);
                        // e imprimido cofificado em json o valor da variavel $resultado_InserirGPInsumos
                        echo json_encode($resultadoCadastrarGruposPrincipaisServicos);
                    }
                }else
                {
                    //caso todas estejam vazias e retornado a mensagem abaixo
                    echo json_encode("Favor preencher os campos");
                }
            //caso seja igual a inserir_grupos_secundarios_insumos entrara no elseif
            }elseif($recebeProcessoGrupoServicos == "inserir_grupo_secundarios_servicos")
            {
                //e declarada a variavel $recebe_NGS que ira receber o valor do parametro valor_NGS, e utilizada htmlspecialchars por questao de segurança
                $recebeNumeroGrupoSecundarioServicos = htmlspecialchars($_POST["valor_numero_grupo_secundario_servicos"],ENT_QUOTES);
                //e declarada a variavel $recebe_NomeGS que ira receber o valor do parametro valor_DescGS, e utilizada htmlspecialchars por questao de segurança
                $recebeNomeGrupoSecundarioServicos = $_POST["valor_descricao_grupo_secundario_servicos"];
                //e declarada a variavel $recebe_CodigoGP que ira receber o valor do parametro valor_ListaGP, e utilizada htmlspecialchars por questao de segurança
                $recebeCodigoGrupoPrincipalSecundarioServicos = $_POST["valor_codigo_grupo_principal_secundario_servicos"];

                //e verificado se o valor das variaveis e diferente de vazio e sendo entrara no if
                if(!empty($recebeNumeroGrupoSecundarioServicos) && !empty($recebeNomeGrupoSecundarioServicos) && !empty($recebeCodigoGrupoPrincipalSecundarioServicos))
                {

                    //e declarava a variavel $resultado_verificaRDGIS que ira receber o retorno do metodo verificaRDGIS
                    $resultadoVerificadoRegistroDuplicadoGrupoSecundarioServicos = $grupo_servicos_controladora->VerificaRegistroDuplicadoGruposServicosSecundarios($recebeNomeGrupoSecundarioServicos);

                    
                    //e verificado se o valor da variavel $resultado_verificaRDGIS e true e sendo entrara no if
                    if($resultadoVerificadoRegistroDuplicadoGrupoSecundarioServicos)
                    {
                        echo json_encode("Numero do grupo secundario e nome do grupo secundario ja cadastrado");
                    //caso nao seja true entrara no else e ira cadastrar o grupo insumo secundario
                    }else{
                        //e declarada a variavel $resultado_InserirGPInusmos que ira receber o retorno da insercao de grupo insumos secundarios
                        $resultadoCadastrarGruposSecundariosServicos = $grupo_servicos_controladora->CadastrarGruposServicosSecundarios($recebeNumeroGrupoSecundarioServicos,
                        $recebeNomeGrupoSecundarioServicos,$recebeCodigoGrupoPrincipalSecundarioServicos);
                        //e impprimido o valor da variavel $resultado_InserirGPInusmos codificado em json
                        echo json_encode($resultadoCadastrarGruposSecundariosServicos);
                    }
                }else{
                    //caso estejam vazias sera retornado a mensagem abaixo codificado em json
                    echo json_encode("Favor preencher os campos");
                }
            }
    }
}if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $recebeProcessoGrupoServicos = $_GET["processo_grupo_servicos"];

    if($recebeProcessoGrupoServicos === "busca_numero_grupos_servicos_principal")
    {
        $registroNumeroGrupoServicosPrincipais = $grupo_servicos_controladora->BuscaNumeroGruposServicosPrincipais();

        echo json_encode($registroNumeroGrupoServicosPrincipais);
    }else if($recebeProcessoGrupoServicos === "buscar_todos_grupos_principais_servicos")
    {
        $registrosGruposPrincipaisServicos = $grupo_servicos_controladora->BuscarTodosGruposPrincipaisServicos();

        echo json_encode($registrosGruposPrincipaisServicos);
    }else if($recebeProcessoGrupoServicos === "buscar_numero_grupo_secundarios_servicos")
    {
        $recebeCodigoGrupoPrincipalServicos = $_GET["valor_codigo_grupo_principal_servicos"];

        $resultadoBuscaNumeroGrupoSecundarioServicos = $grupo_servicos_controladora->BuscaNumeroGruposSecundariosServicos($recebeCodigoGrupoPrincipalServicos);

        echo json_encode($resultadoBuscaNumeroGrupoSecundarioServicos);
    }else if($recebeProcessoGrupoServicos === "buscar_grupo_principais_secundarios_servicos")
    {
        $recebeValorFiltroBuscaGPSS = $_GET["valor_FiltroBuscaGPSS"];

        if($recebeValorFiltroBuscaGPSS === "numero_grupo_principal_servicos")
            $recebeFiltroBGPSS = $_GET["valor_FiltroBuscaGPSS"];
        elseif($recebeValorFiltroBuscaGPSS === "numero_grupo_secundario_servicos")
            $recebeFiltroBGPSS = $_GET["valor_FiltroBuscaGPSS"];
        elseif($recebeValorFiltroBuscaGPSS === "nome_grupo_principal_servicos")
            $recebeFiltroBGPSS = $_GET["valor_FiltroBuscaGPSS"];
        elseif($recebeValorFiltroBuscaGPSS === "nome_grupo_secundario_servicos")
            $recebeFiltroBGPSS = $_GET["valor_FiltroBuscaGPSS"];
        else
            $recebeFiltroBGPSS = "todos";

        $recebeValorBuscaGPSS = $_GET["valor_BuscaGPSS"];

        if(!empty($recebeValorBuscaGPSS))
            $recebeBuscaGPSS = $_GET["valor_BuscaGPSS"];
        else
            $recebeBuscaGPSS  = "todos";

        $resultadoBuscaGPSS = $grupo_servicos_controladora->BuscarGruposPrincipaisSecundariosServicos($recebeFiltroBGPSS,$recebeValorBuscaGPSS);

        echo json_encode($resultadoBuscaGPSS);
    }else if($recebeProcessoGrupoServicos === "buscar_grupos_servicos_principais_cadastramento_grupos_servicos_principais_reserva")
    {
        $resultado_busca_grupos_servicos_principais_cadastrmento_grupos_servicos_principais_reserva = $grupo_servicos_controladora->buscarGruposServicosPrincipaisCadastramentoGruposServicosPrincipaisReserva();
        echo json_encode($resultado_busca_grupos_servicos_principais_cadastrmento_grupos_servicos_principais_reserva);
    }else if($recebeProcessoGrupoServicos === "buscar_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva")
    {
        $resultado_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva = $grupo_servicos_controladora->buscarGruposServicosSecundariosCadastramentoGruposServicosSecundariosReserva();
        echo json_encode($resultado_busca_grupos_servicos_secundarios_cadastramento_grupos_servicos_secundarios_reserva);
    }
}
?>