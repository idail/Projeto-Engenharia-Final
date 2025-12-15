//chamada ajax que ira solicitar todos os registros de detalhes e popular a tabela com todos os registros
  // $.ajax({
  //   url: "http://localhost/Projeto-Controle-Engenharia/API/DetalhesAPI.php",
  //   type: "post",
  //   dataType: "json",
  //   data: {
  //     valor_FiltroD: "todos",
  //     valor_BuscaD: "todos",
  //     processo_acao: "BuscarD",
  //   },
  //   success: function (retorno) {
  //     //debugger;
  //     console.log(retorno);
  //     //e criada a variavel tabela_detalhes que ira receber o elemento informado no seletor
  //     var tabela_detalhes = document.querySelector("#registros-detalhes");

  //     if (tabela_detalhes != null) {
  //       var ativo = "";
  //       //e verificado caso o retorno vindo do lado do servidor esteja diferente de null ou o comprimento seja maior que 0 sera efetuada a montagem das linhas com exibição dos registros para exibição
  //       if (
  //         retorno != null &&
  //         retorno.length > 0 &&
  //         !retorno == "Nenhum registro localizado"
  //       ) {
  //         //e declarada a variavel quantidade_registros_detalhes que ira receber a quantidade de registros de detalhes no banco de dados
  //         var quantidade_registros_detalhes = retorno.length;
  //         for (var indice = 0; indice < retorno.length; indice++) {
  //           //e verificado se o status e igual a 1 e caso seja o detalhe esta ativo senao sera inativo
  //           if (retorno[indice].status_detalhe == 1) ativo = "checked";
  //           else ativo = "";

  //           //e efetuada a montagem das linhas e colunas e incrementando na variavel tabela_detalhes
  //           tabela_detalhes.innerHTML +=
  //             "<tr id='codigo_auxiliar_detalhes" +
  //             retorno[indice].codigo_auxiliar +
  //             "'>" +
  //             "<td><input type='text' name='campo-codigo-detalhe' id='codauxdetalhes' value='" +
  //             retorno[indice].codigo_auxiliar +
  //             "' disabled/></td>" +
  //             "<td><input type='text' name='campo-descricao-detalhe' class='form-control' id='descricao-detalhe' value='" +
  //             retorno[indice].descricao_detalhe +
  //             "'/></td>" +
  //             // "<td><input type='checkbox' name='campo-status-detalhe' id='status-detalhe' " + ativo + "/></td>" +
  //             "<td>" +
  //             "<i class='icon-trash' id='' title='Excluir linha'></i>" +
  //             "</td>" +
  //             "</tr>";
  //           //a cada registro percorrido no laço de repetição e adicionado o registro codigo auxiliar no array lista_UltimoCD
  //           lista_TodosCodD.push(retorno[indice].codigo_auxiliar);
  //         }
  //         //com o seletor do jquery e atribuido ao elemento total-registros-detalhes o valor informado
  //         $("#total-registros-detalhes").html(
  //           "Quantidade registros detalhes:" + quantidade_registros_detalhes
  //         );
  //         //com o seletor do jquery e atribuido ao corpo da tabela as informações da variavel tabela_detalhes
  //         $("#registros-detalhes").append(tabela_detalhes);
  //       } else {
  //         //caso nao tenha registros retornados e atribuido ao corpo da tabela a informação abaixo
  //         $("#registros-detalhes").append(
  //           "<td colspan='2' class='text-center'>Nenhum registro localizado</td>"
  //         );
  //       }
  //     }
  //   },
  //   error: function () {
  //     $("#corpo-mensagem-falha-ao-buscar-detalhe").html(
  //       "Falha ao buscar detalhes"
  //     );
  //     $("#exibi-mensagem-falha-ao-buscar-detalhe").show();
  //     $("#exibi-mensagem-falha-ao-buscar-detalhe").fadeOut(4000);
  //   },
  // });

  // $("#registros-detalhes-precos tr").click(function (e) {
    //   e.preventDefault();
    //   debugger;
    //   // Remove a classe de seleção de todas as linhas
    //   //$("#registros-detalhes-precos tr").removeClass("linhaSelecionada");

    //   // Adiciona a classe de seleção à linha clicada
    //   //$(this).addClass("linhaSelecionada");

    //   // Obtém os valores da linha clicada
    //   var id = $(this).find("td:first").text();
    //   var nome = $(this).find("td:nth-child(2)").text();

    //   console.log("Linha clicada - ID: " + id + ", Nome: " + nome);
    // });


    // if (linhaContagemTabelaDetalhesAlteracao == 0 && recebeCodigoAuxiliarDetalhesPrecosZerado == 0) {
    //   recebeCorpoDetalhesPrecosAlteracao = gerarLCDetalhesAlteracao(
    //     recebeCodigoAuxiliarDetalhesZerado,
    //     recebeTabelaDetalhesAlteracao,
    //     listaTodosCodDetalhesAlteracao
    //   );

    //   if (recebeCorpoDetalhesAlteracao != null) {
    //     $("#registros-detalhes-precos").append(recebeCorpoDetalhesPrecosAlteracao);
    //   }
    // } else {
    //   if (recebeCodigoAuxiliarDetalhesPrecosZerado == 0) {
    //     if (
    //       dadosDescricaoDetalhesPrecosAlteracao.length > 0 &&
    //       linhaContagemTabelaDetalhesAlteracao > 0
    //     ) {
    //       recebe_CorpoDetalhePrecosRepopuladoAlteracao =
    //         repopularLCDetalhesPrecosAlteracao(recebeTabelaDetalhesAlteracao);

    //       if (recebe_CorpoDetalhePrecosRepopuladoAlteracao != null) {
    //         $("#registros-detalhes-precos").append(
    //           recebe_CorpoDetalhePrecosRepopuladoAlteracao
    //         );

    //         recebeCorpoDetalhesPrecosAlteracao = gerarLCDetalhesAlteracao(
    //           recebeCodigoAuxiliarDetalhesPrecosZerado,
    //           recebeTabelaDetalhesAlteracao,
    //           listaTodosCodDetalhesAlteracao
    //         );

    //         if (recebeCorpoDetalhesPrecosAlteracao != null) {
    //           $("#registros-detalhes-precos").append(
    //             recebeCorpoDetalhesPrecosAlteracao
    //           );
    //         }
    //       }
    //     }
    //   } else {
    //     if (
    //       dadosDescricaoDetalhesPrecosAlteracao.length > 0 &&
    //       linhaContagemTabelaDetalhesAlteracao > 0
    //     ) {
    //       recebe_CorpoDetalhePrecosRepopuladoAlteracao =
    //         repopularLCDetalhesPrecosAlteracao(recebeTabelaDetalhesAlteracao);

    //       if (recebe_CorpoDetalhePrecosRepopuladoAlteracao != null) {
    //         $("#registros-detalhes-precos").append(
    //           recebe_CorpoDetalhePrecosRepopuladoAlteracao
    //         );

    //         recebeCorpoDetalhesPrecosAlteracao = gerarLCDetalhesAlteracao(
    //           recebeCodigoAuxiliarDetalhesPrecosZerado,
    //           recebeTabelaDetalhesAlteracao,
    //           listaTodosCodDetalhesAlteracao
    //         );
    //       }
    //     } else {
    //       recebeCorpoDetalhesPrecosAlteracao = gerarLCDetalhesAlteracao(
    //         recebeCodigoAuxiliarDetalhesPrecosZerado,
    //         recebeTabelaDetalhesAlteracao,
    //         listaTodosCodDetalhesAlteracao
    //       );
    //     }
    //   }
    // }


    //   let valor = document.querySelectorAll(".detalhes-preco");

    // valores = [].map.call(valor, function (input) {
    //   debugger;
    //   console.log(input.length);

    //   // if(input.id === "campo-codigo-detalhe"){
    //   //   recebe_valor_codigo = input.value;
    //   // }else if(input.id === "descricao-detalhe"){
    //   //   recebe_valor_descricao = input.value;
    //   // }else if(input.id === "campo-memorial-descritivo"){
    //   //   recebe_valor_memorial = input.value;
    //   // }else if(input.id === "preco-unitario"){
    //   //   recebe_valor_preco = input.value;
    //   // }else if(input.id === "campo-data-preco"){
    //   //   recebe_valor_data = input.value;
    //   // }

    //   // dados_dp = {
    //   //   "codigo":recebe_valor_codigo,
    //   //   "descricao":recebe_valor_descricao,
    //   //   "memorial":recebe_valor_memorial,
    //   //   "preco":recebe_valor_preco,
    //   //   "data":recebe_valor_data,
    //   // }

    //   //  return dados_dp;

    //   return input.value;
    // });

    // console.log(registros_codigos_auxiliares);

    // var colunas = $("#registros-detalhes-precos tr td").length;
    // var indice_detalhe_preco = "";
    // if(colunas > 0)
    // {
    //   console.log(colunas);
    //   var valores = {};

    //   for (let index = 0; index < colunas; index++) {
    //     if(index === 5)
    //     {
    //       for (let indice_id = 0; indice_id < registros_codigos_auxiliares.length; indice_id++) {
    //         //const element = array[index];
    //         indice_detalhe_preco = registros_codigos_auxiliares[indice_id];
    //         if(index === 5)
    //         {
    //           index = 0;
    //         }
    //         console.log(indice_detalhe_preco);
    //       }
    //     }else{
    //       indice_detalhe_preco = registros_codigos_auxiliares[0];
    //       console.log(indice_detalhe_preco);
    //     }

    //     var recebe = $(".detalhe-preco-"+indice_detalhe_preco);
    //     var recebe_indice = index;

    //     if(recebe[recebe_indice].id === "campo-codigo-detalhe")
    //     {
    //       console.log(recebe[recebe_indice].value);
    //       valores.codigo_detalhe_valor = recebe[recebe_indice].value;
    //     }

    //     if(recebe[recebe_indice].id === "descricao-detalhe")
    //     {
    //       console.log(recebe[recebe_indice].value);
    //       valores.descricao_valor = recebe[recebe_indice].value;
    //     }

    //     if(recebe[recebe_indice].id === "campo-memorial-descritivo")
    //     {
    //       console.log(recebe[recebe_indice].value);
    //       valores.memorial_valor = recebe[recebe_indice].value;
    //     }

    //     if(recebe[recebe_indice].id === "preco-unitario")
    //     {
    //       console.log(recebe[recebe_indice].value);
    //       valores.preco_unitario_valor = recebe[recebe_indice].value;
    //     }

    //     if(recebe[recebe_indice].id === "campo-data-preco")
    //     {
    //       console.log(recebe[recebe_indice].value);
    //       valores.data_preco_valor = recebe[recebe_indice].value;
    //     }
    //   }

    //   if(valores != "")
    //   {
    //     dados_descricao_detalhe.push(valores);
    //   }
    //   console.log(dados_descricao_detalhe);

    // }


    // var dados_detalhes_precos = {
            //   "codigo-auxiliar": $("#campo-codigo-detalhe").val(),
            //   "descricao-detalhe": $("#descricao-detalhe").val(),
            //   "memorial-descritivo": $("#campo-memorial-descritivo").val(),
            //   "preco-unitario": $("#preco-unitario").val(),
            //   "data-preco": $("#campo-data-preco").val(),
            // };
            // dados_descricao_detalhe.push(dados_detalhes_precos);


            //e atribuido a variavel codigo_auxiliar o valor da variavel valor_final que esta incrementado
      // recebeListaCodigosAuxDetalhesEdicao.splice(
      //   0,
      //   recebeListaCodigosAuxDetalhesEdicao.length
      // );

      // recebeListaCodigosAuxDetalhesEdicao.push(valorFinalAlteracao);

      // $(document).on("blur","#campo-codigo-detalhe",function(e){
//   debugger;

// });

// $(document).on("blur","#descricao-detalhe",function(e){
//   e.preventDefault();
//   debugger;
//   var teste_descricao_detalhe = {
//     "descricao_valor":$(this).val(),
//   }
//   dados_descricao_detalhe.push(teste_descricao_detalhe);
// });

// $(document).on("blur","#campo-memorial-descritivo",function(e){
//   e.preventDefault();
//   debugger;
//   var teste_memorial_descritivo = {
//     "memorial_valor":$(this).val(),
//   }
//   dados_descricao_detalhe.push(teste_memorial_descritivo);
// });

// $(document).on("blur","#preco-unitario",function(e){
//   e.preventDefault();
//   debugger;
//   var teste_preco_unitario = {
//     "preco_unitario_valor":$(this).val(),
//   };
//   dados_descricao_detalhe.push(teste_preco_unitario);
// });


//var verificando_linha = $("#registros-detalhes-precos tr").find("td:first").text();

  // var linhasTabela = document.querySelectorAll("#registros-detalhes-precos tr");

  // linhasTabela.forEach(function (linha) {
  //   linha.addEventListener("click", function () {
  //     // Remove a classe de seleção de todas as linhas
  //     // linhasTabela.forEach(function (linha) {
  //     //   linha.classList.remove("linhaSelecionada");
  //     // });

  //     // Adiciona a classe de seleção à linha clicada
  //     //linha.classList.add("linhaSelecionada");

  //     // Obtém os valores da linha clicada
  //     var id = linha.cells[0].textContent;
  //     var nome = linha.cells[1].textContent;

  //     console.log("Linha clicada - ID: " + id + ", Nome: " + nome);
  //   });
  // });

  //console.log(verificando_linha);


  //var verificando_linha = $("#registros-detalhes-precos tr").find("td:first").text();

  // var linhasTabela = document.querySelectorAll("#registros-detalhes-precos tr");

  // linhasTabela.forEach(function (linha) {
  //   linha.addEventListener("click", function () {
  //     // Remove a classe de seleção de todas as linhas
  //     // linhasTabela.forEach(function (linha) {
  //     //   linha.classList.remove("linhaSelecionada");
  //     // });

  //     // Adiciona a classe de seleção à linha clicada
  //     //linha.classList.add("linhaSelecionada");

  //     // Obtém os valores da linha clicada
  //     var id = linha.cells[0].textContent;
  //     var nome = linha.cells[1].textContent;

  //     console.log("Linha clicada - ID: " + id + ", Nome: " + nome);
  //   });
  // });

  //console.log(verificando_linha);

  // $(document).on("blur","#campo-data-preco",function(e){
//   e.preventDefault();
//   debugger;
//   var teste_data_preco = {
//     "data_preco_valor":$(this).val(),
//   }
//   dados_descricao_detalhe.push(teste_data_preco);
// });

// debugger;

// console.log(dados_descricao_detalhe);

// $(document).on("blur", "#campo-data-preco", function (e) {
//   e.preventDefault();
//   debugger;

// //   /*var dados_detalhes_precos = {
// //     "codigo-auxiliar": $("#campo-codigo-detalhe").val(),
// //     "descricao-detalhe": $("#descricao-detalhe").val(),
// //     "memorial-descritivo": $("#campo-memorial-descritivo").val(),
// //     "preco-unitario": $("#preco-unitario").val(),
// //     "data-preco": $("#campo-data-preco").val(),
// //   };
// //   dados_descricao_detalhe.push(dados_detalhes_precos);*/

//   let valor = document.querySelectorAll(".detalhes-preco");

//   valores = [].map.call(valor, function (input) {
//     debugger;
//     console.log(input.length);

//     // if(input.id === "campo-codigo-detalhe"){
//     //   recebe_valor_codigo = input.value;
//     // }else if(input.id === "descricao-detalhe"){
//     //   recebe_valor_descricao = input.value;
//     // }else if(input.id === "campo-memorial-descritivo"){
//     //   recebe_valor_memorial = input.value;
//     // }else if(input.id === "preco-unitario"){
//     //   recebe_valor_preco = input.value;
//     // }else if(input.id === "campo-data-preco"){
//     //   recebe_valor_data = input.value;
//     // }

//     // dados_dp = {
//     //   "codigo":recebe_valor_codigo,
//     //   "descricao":recebe_valor_descricao,
//     //   "memorial":recebe_valor_memorial,
//     //   "preco":recebe_valor_preco,
//     //   "data":recebe_valor_data,
//     // }

//     //  return dados_dp;

//     return input.value;
//   });

//   console.log(valores);

// //   // for (let index = 0; index < valores.length; index++) {
// //   //   const element = valores[index];
// //   //   console.log(element);
// //   // }

// //   //dados_descricao_detalhe.push(valores);

// //   //console.log(dados_descricao_detalhe);

// //   // for (let index = 0; index < valores.length; index++) {
// //   //   debugger;
// //   //   const element = valores[index];
// //   //   console.log(element);

// //   //     var valor_codigo = element;
// //   //     recebimentos.codigo =  valor_codigo;

// //   //     var valor_descricao = element;
// //   //     recebimentos.descricao = valor_descricao;

// //   //     var valor_memorial = element;
// //   //     recebimentos.memorial = valor_memorial;

// //   //     var valor_preco = element;
// //   //     recebimentos.preco = valor_preco;

// //   //     var valor_data = element;
// //   //     recebimentos.data = valor_data;

// //   //   // var dados_verificando = {
// //   //   //   "codigo":valor_codigo,
// //   //   //   "descricao":valor_descricao,
// //   //   //   "memorial":valor_memorial,
// //   //   //   "preco":valor_preco,
// //   //   //   "data":valor_data,
// //   //   // }
// //   // }

// //   // dados_descricao_detalhe.push(recebimentos);

// //   // console.log(dados_descricao_detalhe);

// //   //dados_descricao_detalhe.push(valores);

// //   // var localizou_identica = false;
// //   // var localizacao_geral_identica = false;
// //   // //verificacao se ha alguma descricao igual a outra, entrara no if caso o input esteja preenchido e caso o array com as descricoes armazenadas seja maior que 1 por causa que mesmo com apenas um registro ele ja ira retornar true entao e
// //   // //feita a verificação no momento que constam dois registros no array
// //   // if ($(this).val() != "" && dados_descricao_detalhe.length > 0) {
// //   //   var descricao_preenchida = $(this).val();
// //   //   console.log(descricao_preenchida);
// //   //   $(dados_descricao_detalhe).each(function (indice, valor) {
// //   //     if (descricao_preenchida == valor["descricao-detalhe"]) {
// //   //       debugger;
// //   //       localizou_identica = true;
// //   //       localizacao_geral_identica = true;
// //   //       alert("Ja consta esse detalhe");
// //   //     }
// //   //   });
// //   // }

// //   // if (localizou_identica) $(this).val("");
// //   // else {
// //   //   if ($(this).val() != "") {
// //   //     contagem++;
// //   //     var dados_detalhes_precos = {
// //   //       "codigo-auxiliar": contagem,
// //   //       "descricao-detalhe": $(this).val(),
// //   //       "memorial-descritivo": $("#campo-memorial-descritivo").val(),
// //   //       "preco-unitario": $("#preco-unitario").val(),
// //   //       "data-preco": $("#campo-data-preco").val(),
// //   //     };
// //   //     dados_descricao_detalhe.push(dados_detalhes_precos);
// //   //   } else {
// //   //     alert("Favor preencher o campo detalhe");
// //   //   }
// //   // }
// });


//com o seletor do jquery e percorrido com laço de repetição each o elemento que contem as descrições e atribuidos ao array valores_DescDetalhes seu valor
  // $("input[name='campo-status-detalhe']").each(function (indice, valor) {
  //     //e verificado se foi checado o checkbox e ira retornar true ou false , entrando no if e por causa que foi checado e foi declarada a variavel valor que ira receber 1 e sera atribuido o valor da variavel valor ao array valores_StatusDetalhes
  //     if (this.checked) {
  //         valor = 1;
  //         valores_StatusDetalhes.push(valor);
  //         //senao foi checado entrara no else e sera atribuido a variavel valor o valor de 0 e sera atribuido esse valor no array valores_StatusDetalhes
  //     } else {
  //         valor = 0;
  //         valores_StatusDetalhes.push(valor);
  //     }
  // });

  //e percorrido com laço de repetição o array que contem os codigos auxiliares e sera repetido o codigo da tabela e atribuido ao array valor_CodTabelas enquanto houver registro no array codigos auxiliares
  // $(valores_CodigosAuxDetalhes).each(function () {
  //     valor_CodTabelas.push($("#exibicao-numero-tabela-detalhes").val());
  // });

  //console.log(valores_DescDetalhes);

  //console.log(valores_MemorialDescritivo);


  // function removeLTPrecos(registros_precos) {
//     debugger;
//     //e verificado a quantidade de registros dentro do array lista_UltimoCD e atribuido a variavel quantidade_registros_detalhes
//     //quantidade_registros_detalhes = registros_precos.length;
//     //e efetuado um laço de repetição ate a quantidade de registros que contem no array lista_UltimoCD e efetuado a remoção das linhas que foram populadas na tabela de detalhes pelo seletor do jquery usando o id de cada linha
//     for (indice = 0; indice < registros_precos.length; indice++) {
//         $("#codigo_auxiliar_precos" + lista_TodosCodAuxP[indice]).remove();
//     }
//     //e atribuido a quantidade de linhas que contem no corpo da tabela detalhes
//     quantidade_registros_precos = $("#tabela-precos tbody tr").length;
//     //caso a variavel quantidade_registros_detalhes esteja com o valor 0 que e preciso que esteja essa quantidade a variavel booleana passa a ser verdadeira
//     if (quantidade_registros_precos == 0)
//         removeu_linhas_tprecos = true;
// }


// var precoDigitado = $("#preco-unitario").val();

  // if(precoDigitado != "")
  // {
  //   $(this).val(formatarValorParaBancoDeDados(precoDigitado));
  // }else{
  //   return;
  // }


  // function formatarValorParaBancoDeDados(valor) {
  //   debugger;
  //   // Remove o prefixo e substitui a vírgula por ponto para formar o valor numérico
  //   var valorNumerico = valor
  //     .replace('R$ ', '')  // Remove o prefixo
  //     .replace(/\./g, '')  // Remove todos os pontos (separadores de milhares)
  //     .replace(',', '.');  // Substitui a vírgula por ponto (separador decimal)
  //   //$("#preco-unitario").html(valorNumerico);
  //   return parseFloat(valorNumerico);
  // }


  //debugger;
  // var precoDigitado = $("#preco-unitario").val();

  // if(precoDigitado != "")
  // {
  //   $(this).val(formatarValorParaBancoDeDados(precoDigitado));
  // }else{
  //   return;
  // }


  // function formatarValorParaBancoDeDados(valor) {
  //   debugger;
  //   // Remove o prefixo e substitui a vírgula por ponto para formar o valor numérico
  //   var valorNumerico = valor
  //     .replace('R$ ', '')  // Remove o prefixo
  //     .replace(/\./g, '')  // Remove todos os pontos (separadores de milhares)
  //     .replace(',', '.');  // Substitui a vírgula por ponto (separador decimal)
  //   //$("#preco-unitario").html(valorNumerico);
  //   return parseFloat(valorNumerico);
  // }


  //controle do campo preço unitario
    // $(document).on("keypress", "#preco-unitario", function () {
    //   debugger;
    //   $(this).maskMoney({
    //     prefix:'',
    //     thousands: '.',
    //     decimal: ','
    //   });
    // });

    
    // $("#modal-cadastrar-tabela").click(function (e) {
    //   //ao clicar no icone para chamar a modal adicionar tabela e chamada a modal
    //   $("#modal-add-tabela").modal("show");
    // });

    // $("#modal-cadastrar-umedida").click(function (e) {
    //   $("#modal-add-unidade-medida").modal("show");
    // });


    // function desabilitar_campos_preco_inserido() {
//   $("input[name='campo-descricao-detalhe-preco']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("textarea[name='campo-memorial-descritivo']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("input[name='campo-preco-unitario']").each(function (indice, valor) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("input[name='campo-data-preco']").each(function (indice, valor) {
//     debugger;
//     $(this).prop("disabled", true);
//   });

//   $("#inserir-precos").prop("disabled",true);
// }

// $.ajax({
          //   url: "http://localhost/Projeto-Controle-Engenharia/API/UnidadeConstrutivaAPI.php",
          //   type: "get",
          //   dataType: "json",
          //   data: {
          //     processo_unidade_construtiva:
          //       "buscar_repeticoes_unidade_construtiva_obra",
          //     valor_codigo_obra: recebe_codigo_obra_orcamento,
          //     valor_nome_unidade_construtiva: recebe_nome_unidade_construtiva,
          //   },
          //   success: function (retorno_unidade_construtiva) {
          //     debugger;

          //     if (retorno_unidade_construtiva != "") {
          //       $("#numero-repeticao-unidade-construtiva").val(
          //         retorno_unidade_construtiva.repeticoes
          //       );
          //     } else {
          //       $("#corpo-mensagem-falha-buscar-unidade-construtiva-obra").html(
          //         "Falha ao buscar informações:" + retorno_unidade_construtiva
          //       );
          //       $(
          //         "#exibi-mensagem-falha-buscar-unidade-construtiva-obra"
          //       ).show();
          //       $(
          //         "#exibi-mensagem-falha-buscar-unidade-construtiva-obra"
          //       ).fadeOut(4000);
          //     }
          //   },
          //   error: function (xhr, status, error) {
          //     $("#corpo-mensagem-falha-buscar-unidade-construtiva-obra").html(
          //       "Falha ao buscar informações:" + error
          //     );
          //     $("#exibi-mensagem-falha-buscar-unidade-construtiva-obra").show();
          //     $(
          //       "#exibi-mensagem-falha-buscar-unidade-construtiva-obra"
          //     ).fadeOut(4000);
          //   },
          // });