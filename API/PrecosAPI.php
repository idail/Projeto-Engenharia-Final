<?php
//e verificado se a sessao nao existe e caso nao exista e inicializada
if(!isset($_SESSION))
{
    session_start();
}
//é importado a classe precoscontroladora.php
require("../controladora/PrecosControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if

//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API precosapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //e verificado se o parametro processo_precos existe e caso existe entrara no if
    if(isset($_POST["processo_precos"]))
    {
        //e declarada a variavel $recebe_ProcessoPrecos que ira receber o valor vindo do parametro $processo_precos
        $recebe_ProcessoPrecos = htmlspecialchars($_POST["processo_precos"],ENT_QUOTES);

        //e verificado se o valor da variavel $recebe_ProcessoPrecos e igual a InserirPrecos e sendo entrara no if
        if($recebe_ProcessoPrecos == "InserirPrecos")
        {
            //e declarada a variavel $registros_CodI que sera um array para armazenar os codigos de insumos
            $registros_CodI = array();

            //debugar e verificar qual a utilizacao da variavel
            $recebe_CodT  = $_POST["valores_CodT"];
            //e declarada a variavel $recebe_CodAuxiliarP que ira receber o valor da variavel valores_CodAuxP
            $recebe_CodAuxiliarP = $_POST["valores_CodAuxP"];
            //e declarada a variavel $recebe_valores_DescricaoDP que ira receber o valor da variavel valores_DescDP
            $recebe_valores_DescricaoDP = $_POST["valores_DescDP"];
            //e declarada a variavel $recebe_valores_MemorialD que ira receber o valor da variavel valores_MD
            $recebe_valores_MemorialD = $_POST["valores_MD"];
            //e declarada a variavel $recebe_valores_PrecoU que ira receber o valor da variavel valores_PU
            $recebe_valores_PrecoU = $_POST["valores_PU"];
            //e declarada a variavel $recebe_valores_DataP que ira receber o valor da variavel valores_DataP
            $recebe_valores_DataP = $_POST["valores_DataP"];
            //e declarada a variavel $recebe_valor_CodI que ira receber o valor da sessao codigo_insumo_inserido
            $recebe_valor_CodI = $_SESSION["codigo_insumo_inserido"];
            //e declarada a variavel $quantidade_RP que ira receber a quantidade de registros que constam no array $recebe_CodAuxiliarP
            $quantidade_RP = count($recebe_CodAuxiliarP);

            //e percorrido o laco de repeticao a quantidade de registros que conter na variavel $quantidade_RP
            for($indice = 0;$indice < $quantidade_RP;$indice++)
            {
                //e alimentado o array declarado acima $registros_CodI sempre com a mesma sessao para que todos os registros de precos sejam relacionados ao registro de insumos
                array_push($registros_CodI,$recebe_valor_CodI);
            }

            //var_dump($recebe_valores_PrecoU);

            //e verificado se todas as variaveis sao diferentes de vazio e sendo entrara no if
            if(!empty($recebe_CodT) && !empty($recebe_CodAuxiliarP) && !empty($recebe_valores_DescricaoDP) && !empty($recebe_valores_MemorialD)
            && !empty($recebe_valores_PrecoU) && !empty($recebe_valores_DataP) && !empty($registros_CodI))
            {
                //e declarada a variavel $precos_controladora que ira receber o objeto do instanciamento da classe precoscontroladora
                $precos_controladora = new PrecosControladora();
                //e declarada a variavel $resultado_InserirPrecos que ira receber o resultado da insercao de precos do metodo inseriPreco
                $resultado_InserirPrecos = $precos_controladora->inserirPreco($recebe_CodT,$recebe_CodAuxiliarP,$recebe_valores_DescricaoDP,
                $recebe_valores_MemorialD,$recebe_valores_PrecoU,$recebe_valores_DataP,$registros_CodI);
                //e verificado se a variavel $resultado_InserirPrecos e diferente de vazia e sendo entrara no if

                //var_dump($resultado_InserirPrecos);
                if(!empty($resultado_InserirPrecos))
                //e imprimido o valor da variavel $resultado_InserirPrecos codificado em json
                    echo json_encode($resultado_InserirPrecos);
            }
        }
    }
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API precosapi
}elseif($_SERVER["REQUEST_METHOD"] === "GET")
{
    //e declarada a variavel $recebe_ProcessoPrecos que ira receber o valor vindo do parametro $processo_precos
        $recebe_ProcessoPrecos = htmlspecialchars($_GET["processo_precos"],ENT_QUOTES);
    //e verificado se a variavel $recebe_ProcessoPrecos e igual a BuscarP e caso seja ira entrar no if
    if($recebe_ProcessoPrecos == "BuscarP")
    {
       //e declarada a variavel $recebe_BuscaP que ira receber o valor da variavel valor_Busca_P, e utilizado htmlspecialchars por questao de seguranca
       $recebe_BuscaP = htmlspecialchars($_GET["valor_Busca_P"],ENT_QUOTES);
       //e verificado se a variavel $recebe_BuscaP existi e exitindo entrara no if
       if(isset($recebe_BuscaP))
       {
          //e verificado se a variavel $recebe_BuscaP e diferente de vazio e sendo entrara no if
          if(!empty($recebe_BuscaP))
          {
             //e atribuido a variavel $recebe_valor_FBP o valor de descricao
             $recebe_valor_FBP = "descricao";
             //e atribuido a variavel $recebe_valor_BP o valor da busca da variavel $recebe_BuscaP
             $recebe_valor_BP = $recebe_BuscaP;
          //se for igual a vazio sera atribuido em ambas as variaveis o valor de todos
          }else
          {
             $recebe_valor_FBP = "todos";
             $recebe_valor_BP = "todos";
          }
       }
       //e declarada a variavel $precos_controladora que ira receber o objeto do instanciamento da classe precoscontroladora    
       $precos_controladora = new PrecosControladora();
       //e declarada a variavel $registros_precos que ira receber os registros da busca do metodo buscaPrecos
       $registros_precos = $precos_controladora->buscaPrecos($recebe_valor_FBP,$recebe_valor_BP);
       //e verificado se a variavel $registros_precos e diferente de vazio e sendo entrara no if
       if(!empty($registros_precos))
       //sera imprimido o valor da variavel $registros_precos codificado em json
         echo json_encode($registros_precos);
    }elseif($recebe_ProcessoPrecos == "visualiza_informacoes_detalhes_precos"){

            $precos_controladora = new PrecosControladora();

            $recebe_codigo_insumos_precos = $_GET["valor_codigo_precos"];

            $registros_DetalhesPrecos = $precos_controladora->visualizaInformacoesDetalhesPrecos($recebe_codigo_insumos_precos);

            echo json_encode($registros_DetalhesPrecos);
    }
}
?>