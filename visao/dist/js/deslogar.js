$(document).ready(function(){
    $("#sair").click(function(){
        event.preventDefault();
        $.ajax({
            url:"../../API/LogoffAPI.php",
            dataType:"json",
            type:"post",
            //e informado o campo encaminha_processo_ser_realizado_deslogar que encaminha o processo a ser realizado
            //sera recebido no arquivo logoffcontroladora.php para realizar o procedimento de deslogar
            data:{processo_acao:"deslogar"},
            success:function(retorno)
            {
                //debugger;
                //o retorno contem o valor da sessao criada em logoffcontroladora.php e com isso estara = deslogado com sucesso, aqui e verificado se retorno e igual a deslogado com sucesso e caso seja e criado a variavel
                //url_login e realizado redirecionamento paga a pagina de login
                if(retorno == "Deslogado com sucesso")
                {
                    var url_login = "../../visao/acesso/";
                    $(window.document.location).attr("href",url_login);
                }
            },
            error:function(xhr,status,error)
            {
                console.log(status, error);
            }
        });
    });
});