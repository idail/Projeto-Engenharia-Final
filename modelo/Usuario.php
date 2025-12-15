<?php
//e verificada se a sessao e diferente de existe e sendo e inicializada
if(!isset($_SESSION))
{
    session_start();
}
//e incluido o arquivo conexao.php
require("Conexao.php");
//e incluido o arquivo usuariointerface.php
require("UsuarioInterface.php");
//classe usuario que implementa a interface usuariointerface
class Usuario implements UsuarioInterface{
    //atributos da classe usuario
    private $codigo_usuario;
    private $login_usuario;
    private $senha_usuario;
    private $nome_usuario;

    //metodos getters e setters da classe modelo usuario
    public function setCodigo_Usuario($codigo_usuario)
    {
        $this->codigo_usuario = $codigo_usuario;
    }

    public function getCodigo_Usuario()
    {
        return $this->codigo_usuario;
    }

    public function setLogin_Usuario($login_usuario)
    {
        $this->login_usuario = $login_usuario;
    }

    public function getLogin_Usuario()
    {
        return $this->login_usuario;
    }

    public function setSenha_Usuario($senha_usuario)
    {
        $this->senha_usuario = $senha_usuario;
    }

    public function getSenha_Usuario()
    {
        return $this->senha_usuario;
    }

    public function setNome_Usuario($nome_usuario)
    {
        $this->nome_usuario = $nome_usuario;
    }

    public function getNome_Usuario()
    {
        return $this->nome_usuario;
    }

    //metodo para verificar se existe usuario informado no banco de dados e caso exista ira retornar validado caso contrario ira retornar nao validado
    public function verifica_AcessoUsuario()
    {
        try{
            $sql_ValidaUsuario = "select * from usuario where login_usuario = :login_recebido and senha_usuario = :senha_recebida";
            $comando_BuscaValidacaoUsuario = Conexao::Obtem()->prepare($sql_ValidaUsuario);
            $comando_BuscaValidacaoUsuario->bindValue(":login_recebido",$this->getLogin_Usuario());
            $comando_BuscaValidacaoUsuario->bindValue(":senha_recebida",$this->getSenha_Usuario());
            $comando_BuscaValidacaoUsuario->execute();
            $registro_UsuarioRetornado = $comando_BuscaValidacaoUsuario->fetch(PDO::FETCH_ASSOC);

            //ira verificar se a variavel $usuario_retornado e nao e vazia e caso nao seja ira retornar "validado" caso contrato retornara "nao validado"
            if(!empty($registro_UsuarioRetornado))
            {
                //cria uma sessao chamado nome_usuario e recebe do banco de dados o nome da pessoa localizada que sera exibido na pagina
                $_SESSION["nome_usuario"] = $registro_UsuarioRetornado["nome_usuario"];
                $_SESSION["codigo_usuario"] = $registro_UsuarioRetornado["codigo_usuario"];
                return true;
            }else{
                return false;
            }
        //caso ocorre excecao do pdo sera retornada
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        //caso ocorre excecao sera retornada
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        } 
    }
}
?>