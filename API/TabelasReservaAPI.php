<?php

require("../controladora/TabelasReservaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET");

$tabelas_reserva_controladora = new TabelasReservaControladora();

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_tabelas_reserva = $_POST["processo_tabelas_reserva"];

    if($processo_tabelas_reserva === "inserir_tabelas_reserva_cadastro_orcamento_reserva")
    {
        $recebe_registros_tabelas_reserva = $_POST["valor_registros_tabelas_reserva"];

        $resultado_cadastrar_tabelas_reserva = $tabelas_reserva_controladora->cadastrarTabelaReserva($recebe_registros_tabelas_reserva);

        echo json_encode($resultado_cadastrar_tabelas_reserva);
    }else if($processo_tabelas_reserva === "inserir_tabelas_reserva")
    {
        //e declarada a variavel $recebe_NumeroTabela e atribuido a ela o valor do parametro vindo da requisição ajax, e utilizado o htmlspecialchars por questao de segurança
        $recebe_NumeroTabela = htmlspecialchars($_POST["valor_numero_tabela_reserva"],ENT_QUOTES);
        //e declarada a variavei recebe_NomeTabela e atribuido a ela o valor do parametro vindo da requisição ajax, e utilizado o htmlspecialchars por questao de segurança
        $recebe_NomeTabela = htmlspecialchars($_POST["valor_nome_tabela_reserva"],ENT_QUOTES);

        //e verificado se ambas as variaveis sao diferente de vazias e sendo entrara no if
        if(!empty($recebe_NumeroTabela) && !empty($recebe_NomeTabela))
        {
            //e declarado a variavel $tabelas_controladora que ira receber o objeto da classe TabelasControladora no instanciamento
            // $tabelas_controladora = new TabelasControladora();

            //e declarada a variavel $resultado_VerificaRDT que ira receber o valor de true caso o numero da tabela e a tabela ja esteja cadastrada e false caso nao esteja
            $resultado_VerificaRDT = $tabelas_reserva_controladora->verificaRegistroDuplicadoTabelaReserva($recebe_NumeroTabela,$recebe_NomeTabela);
            
            //e verificado se o valor da variavel $resultado_VerificaRDT e igual a true e sendo entrara no if e informara a mensagem abaixo
            if($resultado_VerificaRDT)
            {
                echo json_encode("Número da tabela e tabela já cadastrados");
            }
            //caso nao tenha sido localizada entrara no if e efetuada a o cadastro da tabela no banco de dados
            else{
                //e declarado a variavel $resultado_InserirTabelas que ira receber o resultado da insercao das tabelas do retorno do metodo inserir_Tabelas
                $resultado_InserirTabelas = $tabelas_reserva_controladora->inserir_tabelas_reserva($recebe_NumeroTabela,$recebe_NomeTabela);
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
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{
    $processo_tabelas_reserva = $_GET["processo_tabelas_reserva"];

    if($processo_tabelas_reserva === "buscar_tabelas_reserva")
    {
        $recebe_filtro_tabela_reserva = $_GET["filtro_tabela_reserva"];
        $recebe_valor_filtro_tabela_reserva = $_GET["valor_filtro_tabela_reserva"];
        $resultado_buscar_tabelas_reserva = $tabelas_reserva_controladora->buscarTabelasReserva($recebe_filtro_tabela_reserva,$recebe_valor_filtro_tabela_reserva);
        echo json_encode($resultado_buscar_tabelas_reserva);
    }else if($processo_tabelas_reserva === "busca_tabelas_reserva_composicao_orcamento")
    {
        $valor_filtrotb = $_GET["valor_FiltroTB"];

        $filtrotb = $_GET["valor_BuscaTabela"];

        $registros_tabela_reserva = $tabelas_reserva_controladora->buscar_TabelasReservaComposicaoOrcamento($valor_filtrotb,$filtrotb);

        echo json_encode($registros_tabela_reserva);
    }
}
?>