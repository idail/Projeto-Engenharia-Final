<?php
//verifica se a variavel processo_acao vinda de deslogar.js nao esta vazia e caso nao esteja e atribuido a variavel $recebe_ProcessoAcao o valor que no caso sera deslogar
if(!empty($_POST["processo_acao"]))
{
    $recebe_ProcessoAcao = $_POST["processo_acao"];

    if($recebe_ProcessoAcao == "deslogar")
        deslogar();
}

//metodo deslogar que inicializa a sessao , destroi que ira destruir a sessao, e criada a variavel $recebe_sessao_usuario_deslogado que recebe a sessao usuario_deslogado e após e retornado com json_enconde o valor para o ajax
function deslogar()
{
    session_start();
    session_destroy();
    $recebe_sessao_usuario_deslogado = $_SESSION["usuario_deslogado"] = "Deslogado com sucesso";
    echo json_encode($recebe_sessao_usuario_deslogado);
}
