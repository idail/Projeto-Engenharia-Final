<?php
//verifica se a sessao esta vazia ou nao e caso esteja ira redirecionar o usuario para a tela de login nao deixando acessar o sistema sem logar
if(empty($_SESSION["nome_usuario"]))
{
    header("Location:http://localhost/Projeto-Controle-Engenharia/visao/acesso/");
}
?>