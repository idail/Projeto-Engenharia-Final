$(document).ready(function(e){ 
$("#exibi-mensagem-preencher-campo-vazio-busca-insumos").hide();
});

// $("#filtrar-insumos").click(function (e) {
//   e.preventDefault();
//   debugger;

//   let valorcodigoTabela = $("#numero-tabela-insumos").val();
//   let valorcodigoGrupo = $("#numero-grupo-insumo").val();
//   let valordescricaoInsumo = $("#descricao-sinonimo").val();
//   let valorfiltroOrdenacao = $("#campo-ordenacao option:selected").val();
//   let valorcodigoInsumo = $("#codigo-insumo").val();
//   let valorparametrosConsulta = "";
//   var valorOrdenacao = "";
//   let valorbuscaConsulta = "";

//   if (valorcodigoTabela != "") {
//     valorparametrosConsulta = "codigoBuscaTabela";
//     valorbuscaConsulta = valorcodigoTabela;
//   } else if (valorcodigoGrupo != "") {
//     valorparametrosConsulta = "GrupoInsumos";
//     valorbuscaConsulta = valorcodigoGrupo;
//   } else if (valordescricaoInsumo != "") {
//     valorparametrosConsulta = "DescricaoInsumos";
//     valorbuscaConsulta = valordescricaoInsumo;
//   } else if (valorcodigoInsumo != "") {
//     valorparametrosConsulta = "CodigoInsumo";
//     valorbuscaConsulta = valorcodigoInsumo;
//   }

//   if (valorcodigoTabela == "") { 
//     $("#corpo-mensagem-preencher-campo-vazio-busca-insumos").html("Favor selecionar a tabela");
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").show();
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").fadeOut(6000);
//   } else if ( valorcodigoGrupo == ""){
//     $("#corpo-mensagem-preencher-campo-vazio-busca-insumos").html("Favor selecionar o grupo");
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").show();
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").fadeOut(6000);
//   } else if ( valordescricaoInsumo == "") {
//     $("#corpo-mensagem-preencher-campo-vazio-busca-insumos").html("Favor preencher a descrição do insumo");
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").show();
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").fadeOut(6000);
//   } else if (valorcodigoInsumo == "") {
//     $("#corpo-mensagem-preencher-campo-vazio-busca-insumos").html("Favor preencher código do insumo");
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").show();
//     $("#exibi-mensagem-preencher-campo-vazio-busca-insumos").fadeOut(6000);
//   }

//   if (valorOrdenacao != "") {valorOrdenacao = valorfiltroOrdenacao};
//     alert(valorOrdenacao);

// });

 