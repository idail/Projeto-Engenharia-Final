$(document).ready(function () {
    //com o seletor do jquery e ocultada a mensagem de erro ao logar para não ser exibida no carregamento do documento
    $("#mensagem-erro-ao-logar").hide();
});

//quando clicarem no botao acessar sera verificado o usuario e caso tenha no banco de dados caso contrario nao entrara
$("#acesso").click(function (event) {
    event.preventDefault();
    debugger;
    valor_Usuario = $("#usuario").val();
    valor_Senha = $("#senha").val();

    $.ajax({
        url:"../../API/UsuarioAPI.php",
        // url: "http://localhost/Projeto-Controle-Engenharia/API/UsuarioAPI.php",
        type: "POST",
        dataType: "json",
        //e informado tres campos:encaminha_usuario:recebe_usuario que recebe o usuario,encaminha_senha:recebe_senha que recebe a senha, encaminha_processo_ser_realizado_verifica_acesso:"verificacao_acesso" que encaminha o processo a ser realizado
        //serao todos recebidos no arquivo UsuarioControladora.php para dar andamento na validacao do login
        data: { valor_Usuario: valor_Usuario, valor_Senha: valor_Senha, processo_usuario: "verificacao_acesso" },
        success: function (retorno) {
            debugger;
            //valida se o valor do retorno e igual a validado e caso for encaminha o usuario para a pagina inicial
            if (retorno) {
                var url_inicio = "../../visao/template/";
                $(window.document.location).attr("href", url_inicio);
                //caso nao foi validado ira informar um alert e após dar foco no campos de digitar usuario e dar um return, sera implementado uma mensagem ao invez de alert    
            } else {
                $("#corpo-mensagem-erro-ao-logar").html("Falha ao tentar logar, favor verificar os campos!");
                $("#mensagem-erro-ao-logar").show();
                $("#mensagem-erro-ao-logar").fadeOut(4000);
            }
        //caso ocorra problema na requisicao ajax sera exibida a mensagem, após e ocultada a mensagem
        },
        error: function (xhr,status,error) {
            $("#corpo-mensagem-erro-ao-logar").html("Falha ao tentar logar:"+error);
            $("#mensagem-erro-ao-logar").show();
            $("#mensagem-erro-ao-logar").fadeOut(6000);
        }
    });
});