// $(document).ready(function (e) {
//   //ao carregar o documento html e ocultada a mensagem de tabela de preços populada
//   $("#exibi-mensagem-ao-popular-precos").hide();

//   //ao carregar o documento html e ocultada a mensagem de falha ao inserir preços
//   $("#exibi-mensagem-falha-ao-inserir-precos").hide();

//   //ao carregar o documento html e ocultada a mensagem de falha ao buscar preços
//   $("#exibi-mensagem-falha-ao-buscar-precos").hide();

//   //ao carregar o documento html e ocultada a mensagem para preenchimento de campos em precos
//   $("#exibi-mensagem-preencher-campo-preco").hide();

//   // $.ajax({
//   //   url: "http://localhost/Projeto-Controle-Engenharia/API/PrecosAPI.php",
//   //   type: "post",
//   //   dataType: "get",
//   //   data: { processo_precos: "BuscarP" },
//   //   success: function (retorno) {
//   //     debugger;
//   //     console.log("Registros:" + retorno);

//   //     lista_TodosCodAuxP.length = 0;

//   //     var corpo_tabela_precos = document.querySelector("#registros-precos");
//   //     if (corpo_tabela_precos != null) {
//   //       if (retorno != null && retorno.length > 0) {
//   //         //e declarada a variavel quantidade_registros_precos que ira receber a quantidade de registros de detalhes no banco de dados
//   //         var quantidade_registros_precos = retorno.length;
//   //         for (indice = 0; indice < retorno.length; indice++) {
//   //           //e atribuido a variavel declarada recebe_data_preco a data em formato americano
//   //           var recebe_data_preco = new Date(retorno[indice].data_preco);
//   //           //e atribuido a variavel declarada recebe_data_preco_formato_brasileiro a data em formato brasileiro
//   //           var recebe_data_preco_formato_brasileiro =
//   //             recebe_data_preco.toLocaleDateString("pt-BR", {
//   //               timeZone: "UTC",
//   //             });

//   //           //e efetuada a montagem das linhas e colunas e incrementando na variavel corpo_tabela_precos para montagem do corpo de preços
//   //           corpo_tabela_precos.innerHTML +=
//   //             "<tr id='codigo_auxiliar_precos" +
//   //             retorno[indice].codigo_auxiliar +
//   //             "'>" +
//   //             "<td><input type='text' name='campo-codigo-preco' id='" +
//   //             retorno[indice].codigo_auxiliar_precos +
//   //             "' value='" +
//   //             retorno[indice].codigo_auxiliar_precos +
//   //             "' disabled/></td>" +
//   //             "<td><input type='text' name='campo-descricao-detalhe-preco' class='form-control' id='descricao-detalhe-preco' value='" +
//   //             retorno[indice].descricao_detalhe +
//   //             "'/></td>" +
//   //             "<td><textarea name='campo-memorial-descritivo' id='memorial-descritivo' rows='2' class='form-control'>" +
//   //             retorno[indice].memorial_descritivo +
//   //             "</textarea></td>" +
//   //             "<td><input type='text' name='campo-preco-unitario' id='preco-unitario' class='form-control' value='" +
//   //             retorno[indice].preco_unitario +
//   //             "'/></td>" +
//   //             "<td><input type='date' name='campo-data-preco' id='data-preco' class='form-control' value='" +
//   //             recebe_data_preco_formato_brasileiro +
//   //             "'/></td>" +
//   //             "<td><i class='icon-trash' id='excluir-detalhe' title='Excluir linha'></i></td>" +
//   //             "</td>" +
//   //             "</tr>";

//   //         //a cada registro percorrido no laço de repetição e adicionado o registro codigo auxiliar no array lista_TodosCodAuxP
//   //         //lista_TodosCodAuxP.push(retorno[indice].codigo_auxiliar_precos);
//   //         }
//   //         //com o seletor do jquery e atribuido ao elemento #total-registros-precos o valor informado
//   //         $("#total-registros-precos").html(
//   //           "Quantidade registros detalhes:" + quantidade_registros_precos
//   //         );
//   //         //com o seletor do jquery e atribuido ao corpo da tabela as informações da variavel corpo_tabela_preco
//   //         $("#registros-precos").append(corpo_tabela_precos);
//   //         //com o seletor do jquery e atribuido ao id mensagem-tabela-populada a mensagem abaixo
//   //         $("#mensagem-tabela-populada").html(
//   //           "Tabela preços preenchida com detalhes cadastrados"
//   //         );
//   //         //com o seletor do jquery e exibida a div de mensagem informando que a tabela de preços foi populada corretamente
//   //         $("#exibi-mensagem-ao-popular-precos").show();
//   //         //com o seletor do jquery e ocultada a div de mensagem de tabela de preços populada
//   //         $("#exibi-mensagem-ao-popular-precos").fadeOut(4000);
//   //       } else {
//   //         //caso nao tenha registros retornados e atribuido ao corpo da tabela a informação abaixo
//   //         $("#registros-precos").append(
//   //           "<td colspan='5' class='text-center'>Nenhum registro localizado</td>"
//   //         );
//   //       }
//   //     }
//   //   },
//   //   error: function () {
//   //     $("#corpo-mensagem-falha-ao-buscar-precos").html(
//   //       "Falha ao buscar preços"
//   //     );
//   //     $("#exibi-mensagem-falha-ao-buscar-precos").show();
//   //     $("#exibi-mensagem-falha-ao-buscar-precos").fadeOut(4000);
//   //   },
//   // });

// //   $("#filtrar-desc-precos").click(function (e) {
// //     e.preventDefault();
// //     let recebe_valor_FDescP = $("#pesquisa-desc-precos").val();

// //     $.ajax({
// //       url: "http://localhost/Projeto-Controle-Engenharia/API/PrecosAPI.php",
// //       type: "post",
// //       dataType: "get",
// //       data: { valor_Busca_P: recebe_valor_FDescP, processo_precos: "BuscarP" },
// //       success: function (retorno) {
// //         debugger;
// //         console.log(retorno);
// //       },
// //       error: function (retorno) {},
// //     });
// //   });
// // });

// verifica_preenchimento_campo_precos = false;


// $("#inserir-precos").on("click", function (e) {
//   e.preventDefault();
//   debugger;
//   valores_CodAuxPreco = Array();
//   valores_DescDetalheP = Array();
//   valores_MemorialD = Array();
//   valores_PrecoUnit = Array();
//   valores_DataPreco = Array();
//   valores_CodTabela = Array();

//   $("input[name='campo-codigo-auxiliar-preco']").each(function (indice, valor) {
//     valores_CodAuxPreco.push(this.value);
//   });

//   $("input[name='campo-descricao-detalhe-preco']").each(function (
//     indice,
//     valor
//   ) {
//     valores_DescDetalheP.push(this.value);
//   });

//   $("textarea[name='campo-memorial-descritivo']").each(function (
//     indice,
//     valor
//   ) {
//     debugger;
//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher a descrição do detalhe");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       valores_MemorialD.push(this.value);
//     }
//   });


//   $("input[name='campo-preco-unitario']").each(function (indice, valor) {
//     debugger;
//     console.log(valor);
//     console.log(this.value);

//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher o preço unitario");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       valores_PrecoUnit.push(this.value);
//     }
//   });

//   $("input[name='campo-data-preco']").each(function (indice, valor) {
//     if (this.value == "") {
//       verifica_preenchimento_precos("Favor preencher a data do preço");
//     } else {
//       verifica_preenchimento_campo_precos = false;
//       // Divido a string pelo único espaço que tem, depois divido o primeiro item do array pela barra '/', reverto a string e, finalmente, junto todos os itens da matriz com um hífen.
//       data_convertida_formato_americano = this.value
//         .split(" ")[0]
//         .split("/")
//         .reverse()
//         .join("-");
//       valores_DataPreco.push(data_convertida_formato_americano);
//     }
//   });

//   $(valores_CodAuxPreco).each(function () {
//     valores_CodTabela.push($("#exibicao-numero-tabela-precos").val());
//   });

  
//   var precoDigitado = $("#preco-unitario").val();
//   var precoFormatado = formatarValorParaBancoDeDados(precoDigitado);
  
//   function formatarValorParaBancoDeDados(valor) {
//     debugger;
//     // Remove o prefixo e substitui a vírgula por ponto para formar o valor numérico
//     var valorNumerico = valor
//       .replace('R$ ', '')  // Remove o prefixo
//       .replace(/\./g, '')  // Remove todos os pontos (separadores de milhares)
//       .replace(',', '.');  // Substitui a vírgula por ponto (separador decimal)
//     console.log("Valor preço unitario formatado:"+valorNumerico);
//     return parseFloat(valorNumerico);
//   }

//   if (verifica_preenchimento_campo_precos == false) {
//     if (valores_CodTabela.length > 0) {
//       $.ajax({
//         url: "http://localhost/Projeto-Controle-Engenharia/API/PrecosAPI.php",
//         type: "post",
//         dataType: "json",
//         data: {
//           valores_CodT: valores_CodTabela,
//           valores_CodAuxP: valores_CodAuxPreco,
//           valores_DescDP: valores_DescDetalheP,
//           valores_MD: valores_MemorialD,
//           valores_PU: precoFormatado,
//           // valores_PrecoUnitario: precoFormatado,
//           valores_DataP: valores_DataPreco,
//           processo_precos: "InserirPrecos",
//         },
//         success: function (retorno) {
//           debugger;
//           console.log(retorno);
//           if (!retorno == "") {
//             $("#corpo-mensagem-preco-inserido").html(
//               "Preço(s) inseridos com sucesso"
//             );
//             $("#exibi-mensagem-preco-quando-inserido").show();
//             $("#exibi-mensagem-preco-quando-inserido").fadeOut(4000);

//             desabilitar_campos_preco_inserido();
//           }
//         },
//         error: function (xhr, status, error) {
//           $("#corpo-mensagem-falha-ao-inserir-precos").html(
//             "Falha ao inserir os preço(s)"
//           );
//           $("#exibi-mensagem-falha-ao-inserir-precos").show();
//           $("#exibi-mensagem-falha-ao-inserir-precos").fadeOut(4000);
//         },
//       });
//     }
//   }
// });

// //sera analisado se sera preciso o metodo abaixo, verificar
// //decladarado o metodo gerarLCPrecos que recebe como parametro o codigo auxiliar, o tabela precos, a lista com os codigos auxiliares
// // function gerarLCPrecos(codigo, tabela, lista) {
// //   //debugger;
// //   //console.log(codigo);

// //   //caso codigo_auxiliar seja maior que 0 entrara no if
// //   if (codigo > 0) {
// //     //caso o array de codigos auxiliares a quantidade de itens for maior que 0 entrara no if
// //     if (lista.length > 0) {
// //       //e atribuido a variavel valor_final o valor de 0
// //       valor_final = 0;

// //       //e atribuido a variavel ultimo_codigo o ultimo item do array de codigos_auxiliares
// //       ultimo_codigo = lista[lista.length - 1];

// //       //e efetuado a limpeza do array codigos_auxiliares
// //       lista.splice(0, lista.length);

// //       //e alimentado o array codigos_auxiliares com o ultimo item que havia nele antes de ser limpo
// //       lista.splice(0, 0, ultimo_codigo);

// //       //e percorrido o array de codigos_auxiliares
// //       $(lista).each(function (index, valor) {
// //         console.log("Indice:" + index + " - Valor:" + valor);
// //         //e atribuido a variavel valor_final a incrementação de valor + 1
// //         valor_final = valor + 1;

// //         console.log("Valor atualizado:" + valor_final);
// //         //e efetuado a montagem do corpo da tabela
// //         tabela.innerHTML +=
// //           "<tr>" +
// //           "<td>" +
// //           "<input type='text' name='campo-codigo-detalhe' id='" +
// //           valor_final +
// //           "' value='" +
// //           valor_final +
// //           "' disabled/>" +
// //           "</td>" +
// //           "<td>" +
// //           "<input type='text' name='campo-descricao-detalhe' class='form-control' id='descricao-detalhe' value='Cimento'/>" +
// //           "</td>" +
// //           "<td>" +
// //           "<input type='checkbox' name='campo-status-detalhe' id='status-detalhe'/>" +
// //           "</td>" +
// //           "<td>" +
// //           "<i class='icon-trash' id='excluir-detalhe-preco' title='Excluir linha'></i>" +
// //           "</td>" +
// //           "</tr>";
// //       });

// //       //e efetuado a limpeza do array codigos_auxiliares
// //       lista.splice(0, lista.length);
// //       //e alimentado o array codigos_auxiliares com o valor da variavel valor_final que esta incrementado
// //       lista.splice(0, 0, valor_final);

// //       //e atribuido a variavel codigo_auxiliar o valor da variavel valor_final que esta incrementado
// //       codigo_auxiliar = valor_final;
// //     }
// //     //caso o codigo_auxiliar recebido seja igual a 0 entrara no else
// //   } else {
// //     //atribuido a variavel valor_final o valor de 0 e após e atribuido a ela mesma o valor do codigo que e 0 + 1 ficando 1 pois esta incrementando o valor, e adicionado o codigo 1 ao array lista pelo metodo push,
// //     //e feito a limpeza do corpo da tabela , e percorrido os codigos do array lista nesse caso o numero 1 e a atribuido o valor de 1 nos atributos ID e VALUE do elemento input de codigo auxiliar.
// //     //após sair do laço de repetição e atribuido a variavel codigo_auxiliar o valor de 2 pois foi efetuado a incrementação  da variavel codigo que tem seu valor = 0 + 1 ficando = 1, e retornado a variavel tabela com o corpo da tabela montado
// //     valor_final = 0;
// //     valor_final = codigo + 1;
// //     lista.push(valor_final);
// //     $("#registros-detalhes").html("");
// //     $(lista).each(function (index, valor) {
// //       console.log("Indice:" + index + " - Valor:" + valor);
// //       tabela.innerHTML +=
// //         "<tr>" +
// //         "<td>" +
// //         "<input type='text' name='campo-codigo-preco' id='" +
// //         valor_final +
// //         "' value='" +
// //         valor_final +
// //         "' disabled/>" +
// //         "</td>" +
// //         "<td>" +
// //         "<input type='text' name='campo-descricao-dp' class='form-control' id='' value='Cimento'/>" +
// //         "</td>" +
// //         "<td>" +
// //         "<input type='text' name='campo-memorial-descritivo-preco' id='' value='Informações'/>" +
// //         "</td>" +
// //         "<td>" +
// //         "<input type='number' name='campo-preco-unitario' id='' value='2.99'/>" +
// //         "</td>" +
// //         "<td>" +
// //         "<input type='date' name='campo-data-preco' id=''/ value='22/09/2022'>" +
// //         "</td>" +
// //         "<td>" +
// //         "<i class='icon-trash' id='excluir-detalhe' title='Excluir linha'></i>" +
// //         "</td>" +
// //         "</tr>";
// //     });
// //     codigo_auxiliar = codigo + 1;
// //   }

// //   return tabela;
// // }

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

// function verifica_preenchimento_precos(mensagem) {
//   $("#corpo-mensagem-preencher-campo-preco").html(mensagem);
//   $("#exibi-mensagem-preencher-campo-preco").show();
//   $("#exibi-mensagem-preencher-campo-preco").fadeOut(4000);
//   verifica_preenchimento_campo_precos = true;
// }});
