<?php
//é importado a classe usuario.php
require("../modelo/Usuario.php");
//e declarada a classe usuariocontroladora
class UsuarioControladora{
    //e declarada a variavel privada usuario que quando ocorrer a instancia da classe usuariocontroladora ira receber a instancia da classe modelo usuario
    private $usuario;

    //e declarado o metodo construtor da classe usuariocontroladora que em todo momento que ocorrer o instanciamento da classe usuariocontroladora primeiramente ira atribuir a variavel
    //privada usuario o objeto instanciado de usuario
    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    //e declarado o metodo verificarAcessoUsuario que recebe como parametro o login do usuario e a senha do usuario
    public function verificarAcessoUsuario($recebe_UsuarioInformado,$recebe_SenhaCriptografada)
    {
        //como acima ja foi inicializada a instancia da classe usuario e atribuido o objeto a variavel privada usuario e setado no atributo login o login informado
        $this->usuario->setLogin_Usuario($recebe_UsuarioInformado);
        //como acima ja foi inicializada a instancia da classe usuario e atribuido o objeto a variavel privada usuario e setado no atributo senha a senha informada
        $this->usuario->setSenha_Usuario($recebe_SenhaCriptografada);
        //e declara a variavel $resultado_VerificaUsuario que ira recebe o valor do metodo verifica_AcessoUsuario da classe modelo usuario, informando se localizou
        //ou não localizou o usuario informado
        $resultado_VerificaUsuario = $this->usuario->verifica_AcessoUsuario();
        //e feito o retorno do valor para a api de usuario
        return $resultado_VerificaUsuario;
    }
}
?>