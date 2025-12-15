$(document).ready(function(e){
    $("#exibi-mensagem-usuario-quando-inserido").hide();
    $("#exibi-mensagem-usuario-quando-alterado").hide();
    $("#exibi-mensagem-erro-inserir-usuario").hide();
    $("#exibi-mensagem-erro-buscar-usuario-alteracao").hide();
    $("#exibi-mensagem-preencher-campo-vazio-busca-usuario").hide();
    $("#usuario-excluido").hide();
    $("#falha-excluir-usuario").hide();
});

$("#perfil-usuario").click(function(e){
    e.preventDefault();

    alert("Em implementação");
});