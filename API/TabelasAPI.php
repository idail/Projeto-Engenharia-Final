<?php
//é importado a classe insumoscontroladora.php
require("../controladora/TabelasControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$tabelas_controladora = new TabelasControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API tabelaapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //e verificado se o parametro processo_acao existe e caso existe sera entrado no if
    if(isset($_POST["processo_tabelas"]))
    {
    //e declarada a variavel $recebe_ProcessoTabelas que ira receber o valor vindo do parametro $processo_tabelas
    $recebe_ProcessoTabelas = $_POST["processo_tabelas"];
    
    //e verificado se a variavel $recebe_ProcessoTabelas e igual a inserir_tabelas e caso seja ira entrar no if
    if($recebe_ProcessoTabelas == "inserir_tabelas")
    {
        //e declarada a variavel $recebe_NumeroTabela e atribuido a ela o valor do parametro vindo da requisição ajax, e utilizado o htmlspecialchars por questao de segurança
        $recebe_NumeroTabela = htmlspecialchars($_POST["valor_NumeroTabela"],ENT_QUOTES);
        //e declarada a variavei recebe_NomeTabela e atribuido a ela o valor do parametro vindo da requisição ajax, e utilizado o htmlspecialchars por questao de segurança
        $recebe_NomeTabela = htmlspecialchars($_POST["valor_NomeTabela"],ENT_QUOTES);

        //e verificado se ambas as variaveis sao diferente de vazias e sendo entrara no if
        if(!empty($recebe_NumeroTabela) && !empty($recebe_NomeTabela))
        {
            //e declarado a variavel $tabelas_controladora que ira receber o objeto da classe TabelasControladora no instanciamento
            $tabelas_controladora = new TabelasControladora();

            //e declarada a variavel $resultado_VerificaRDT que ira receber o valor de true caso o numero da tabela e a tabela ja esteja cadastrada e false caso nao esteja
            $resultado_VerificaRDT = $tabelas_controladora->verificaRDT($recebe_NumeroTabela,$recebe_NomeTabela);
            
            //e verificado se o valor da variavel $resultado_VerificaRDT e igual a true e sendo entrara no if e informara a mensagem abaixo
            if($resultado_VerificaRDT)
            {
                echo json_encode("Número da tabela e tabela já cadastrados");
            }
            //caso nao tenha sido localizada entrara no if e efetuada a o cadastro da tabela no banco de dados
            else{
                //e declarado a variavel $resultado_InserirTabelas que ira receber o resultado da insercao das tabelas do retorno do metodo inserir_Tabelas
                $resultado_InserirTabelas = $tabelas_controladora->inserir_Tabelas($recebe_NumeroTabela,$recebe_NomeTabela);
                //e verificado se a variavel $resultado_InserirTabelas e diferente de vazio e sendo entrara no if
                if(!empty($resultado_InserirTabelas))
                //sera imprimido codificado em json o valor da variavel $resultado_InserirTabelas
                    echo json_encode($resultado_InserirTabelas);
            }

            
        }else{
            //senao sera imprimido codificado em json a mensagem abaixo
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }
  }
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API tabelaapi
}elseif($_SERVER["REQUEST_METHOD"] === "GET")
{
    //e verificado se o parametro processo_tabelas existe e caso existe sera entrado no if
    if(isset($_GET["processo_tabelas"]))
    {
        //e declarada a variavel $recebe_ProcessoTabelas que ira receber o valor vindo do parametro $processo_tabelas
        $recebe_ProcessoTabelas = htmlspecialchars($_GET["processo_tabelas"]);
    
        //e verificado se o valor da variavel $recebe_ProcessoTabelas e igual a BuscarTB e sendo entrara no if
        if($recebe_ProcessoTabelas == "BuscarTB")
        {
            //e declarada a variavel $valor_FiltroTB que ira receber o valor do filtro selecionado na busca de tabelas, e utilizado o htmlspecialchars por questao de segurança
            $valor_FiltroTB = htmlspecialchars($_GET["valor_FiltroTB"],ENT_QUOTES);
            //e declarada a variavel $filtro_TB que ira receber o filtro selecionado na busca de tabelas, e utilizado o htmlspecialchars por questao de segurança
            $filtro_TB = htmlspecialchars($_GET["valor_FiltroTB"],ENT_QUOTES);
            //e verificado se o valor do parametro $valor_FiltroTB e igual a numero e caso seja sera atribuido a variavel $filtro_TB o valor do parametro
            if($valor_FiltroTB == "numero")
                $filtro_TB = "numero";
            //e verificado se o valor do parametro $valor_FiltroTB e igual a nome e caso seja sera atribuido a variavel $filtro_TB o valor do parametro
            elseif($filtro_TB == "nome")
                $filtro_TB = "nome";
            else
            //e verificado se o valor do parametro $valor_FiltroTB e igual a todos e caso seja sera atribuido a variavel $filtro_TB o valor do parametro
                $filtro_TB = "todos";
    
            //e declarada a variavel $valor_BuscaTabela que ira receber o valor da busca informado na busca por tabelas, e utilizado o htmlspecialchars por questao de segurança
            $valor_BuscaTabela = htmlspecialchars($_GET["valor_BuscaTabela"],ENT_QUOTES);
            //e verificado se a variavel $valor_BuscaTabela e diferente de vazio e sendo ira ser atribuido a variavel $busca_TB o valor informado na busca pelas tabelas
            if(!empty($valor_BuscaTabela))
                $busca_TB = $_GET["valor_BuscaTabela"];
            else
            //caso esteja vazio sera atribuido a variavel $busca_TB o valor de todos
                $busca_TB = "todos";
    
            //e declarada a variavel $registros_Tabelas que ira receber os registros de tabelas retornado do metodo busca_Tabelas
            $registros_tabelas = $tabelas_controladora->busca_Tabelas($filtro_TB,$busca_TB);
            //e verificado se a variavel $registros_Tabelas e diferente de vazio e sendo sera imprimido o valor codificado em json da variavel $registros_Tabelas
            // if(!empty($registros_Tabelas))
            //     echo json_encode($registros_Tabelas);

            echo json_encode($registros_tabelas);
        }else if($recebe_ProcessoTabelas === "buscar_codigos_auxiliar_insumos_cadastramento_tabela_reserva")
        {
            $resultado_busca_codigo_auxiliar_insumos_cadastramento_tabela_reserva = $tabelas_controladora->buscarCodigoInsumoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva();
            echo json_encode($resultado_busca_codigo_auxiliar_insumos_cadastramento_tabela_reserva);
        }else if($recebe_ProcessoTabelas === "buscar_codigos_auxiliar_servicos_cadastramento_tabela_reserva")
        {
            $resultado_busca_codigo_auxiliar_servicos_cadastramento_tabela_reserva = $tabelas_controladora->buscarCodigoServicoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva();
            echo json_encode($resultado_busca_codigo_auxiliar_servicos_cadastramento_tabela_reserva);
        }
    }
}
?>