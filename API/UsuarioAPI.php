<?php
//é importado a classe usuariocontroladora.php
require("../controladora/UsuarioControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");

//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API usuarioapi
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    //e verificado se o parametro processo_usuario e diferente de vazio e sendo entrara no if
    if(!empty($_POST["processo_usuario"]))
    {
        //e declarada a variavel $recebe_ProcessoAcao que ira receber o valor do parametro processo_acao
        $recebe_ProcessoUsuario = $_POST["processo_usuario"];

        //e verificado se o valor da variavel $recebe_ProcessoUsuario e igual a verificacao_acesso e sendo entrara no if
        if($recebe_ProcessoUsuario == "verificacao_acesso")
        {
            //e declarada a variavel $recebe_UsuarioInformado que ira receber do parametro valor_Usuario oque foi digitado no formulario, e filtrado pelo htmlspecialchars por questao de segurança
            $recebe_UsuarioInformado = htmlspecialchars($_POST["valor_Usuario"],ENT_QUOTES);
            //e declarada a variavel $recebe_SenhaInformada que ira receber do parametro valor_Senha oque foi digitado no formulario, e filtrado pelo htmlspecialchars por questao de segurança
            $recebe_SenhaInformada = htmlspecialchars($_POST["valor_Senha"],ENT_QUOTES);
            //e declarada a variavel $recebe_SenhaCriptografada que ira receber a senha recebida criptografada em md5
            $recebe_SenhaCriptografada = md5($recebe_SenhaInformada);

            //e verificado se as variaveis existem e exitindo entrara no if
            if(isset($recebe_UsuarioInformado) && isset($recebe_SenhaCriptografada))
            {
                //e verificado se as variaveis estao diferente de vazias e estando entrara no if
                if(!empty($recebe_UsuarioInformado) && !empty($recebe_SenhaCriptografada))
                {
                    //e declarada o objeto $usuario_controladora que recebe a instancia da classe UsuarioControladora
                    $usuario_controladora = new UsuarioControladora();
                    //e decladara a variavel $resultado_VerificarUsuario que ira receber o valor do metodo verificarAcessoUsuario da usuariocontroladora
                    $resultado_VerificarUsuario = $usuario_controladora->verificarAcessoUsuario($recebe_UsuarioInformado,$recebe_SenhaCriptografada);
                    //e return o valor da variavel codificado em json
                    echo json_encode($resultado_VerificarUsuario);
                }
            //caso o valor da variavel $recebe_UsuarioInformado seja vazio retornara a mensagem abaixo
            }elseif($recebe_UsuarioInformado == "")
            {
                $retorno_campo_vazio = "Favor preencher o usuário";
                return $retorno_campo_vazio;
            //caso o valor da variavel $recebe_SenhaCriptografada seja vazio retornara a mensagem abaixo
            }elseif($recebe_SenhaCriptografada == "")
            {
                $retorno_campo_vazio = "Favor preencher o senha";
                return $retorno_campo_vazio;
            }     
        }
    }
}
?>