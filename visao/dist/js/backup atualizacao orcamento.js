$.ajax({
    url: "../../API/OrcamentoAPI.php",
    type: "POST",
    dataType: "json",
    data: {
      processo_orcamento: "buscar_orcamentos_por_unidade",
      unidades_construtivas: unidadesSelecionadas
    },
    success: function (retorno) {

      selectOrcamentos.html("");

      if (retorno.length === 0) {
        selectOrcamentos.append("<option>Nenhum orçamento encontrado</option>");
        return;
      }

      retorno.forEach(function (orcamento) {
        selectOrcamentos.append(
          "<option value='" + orcamento.codigo_orcamento + "'>" +
          "Orçamento " + orcamento.codigo_orcamento +
          " - " + orcamento.descricao_orcamento +
          "</option>"
        );
      });

      selectOrcamentos.prop("disabled", false);
    },
    error: function () {
      selectOrcamentos.html("<option>Erro ao buscar orçamentos</option>");
    }
  });



  $.ajax({
      url: "../../API/ControleRegistroReservaAPI.php",
      type: "get",
      dataType: "json",
      data: {
        processo_controle_registro_reserva: "controle_registro_reserva",
        valor_codigo_obra_orcamento_registro_reserva:
          recebe_codigo_obra_atualiza_orcamento,
        valor_codigo_unidade_construtiva_registro_reserva:
          recebe_codigo_unidade_construtiva_atualiza_orcamento,
        valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_atualiza_orcamento,
      },
      success: function (retorno_registro_reserva) {
        debugger;
        console.log(retorno_registro_reserva);

        let recebe_registro_reserva;

        if (retorno_registro_reserva.controle_registro_reserva === 1) {
          let recebe_controle_registro_reserva_atualiza_orcamento = true;

          $.ajax({
            url: "../../API/OrcamentoAPI.php",
            type: "get",
            dataType: "json",
            data: {
              processo_orcamento: "buscar_orcamento_atualizar_orcamento",
              valor_controle_registro_reserva_atualiza_orcamento:
                recebe_controle_registro_reserva_atualiza_orcamento,
              valor_codigo_obra_atualiza_orcamento:
                recebe_codigo_obra_atualiza_orcamento,
              valor_nome_unidade_construtiva_atualiza_orcamento: recebe_nome_unidade_construtiva_atualiza_orcamento,
            },
            success: function (retorno_orcamento_atualiza) {
              debugger;
              console.log(retorno_orcamento_atualiza);

              if (retorno_orcamento_atualiza.length > 0) {
                $.ajax({
                  url: "../../API/OrcamentoAPI.php",
                  type: "DELETE",
                  dataType: "json",
                  data: {
                    nome_unidade_construtiva_atualiza_orcamento: recebe_nome_unidade_construtiva_atualiza_orcamento.trim(),
                    codigo_obra_atualiza_orcamento: recebe_codigo_obra_atualiza_orcamento.trim(),
                  },
                  success: function (retorno) {
                    debugger;
                    console.log(retorno);

                    if (retorno) {
                      $.ajax({
                        url: "../../API/OrcamentoAPI.php",
                        type: "post",
                        dataType: "json",
                        data: {
                          processo_orcamento: "inserir_registros_orcamento_principal_apos_exclusao_registros_antigos",
                          valor_gravacao_registros_reserva: recebe_controle_registro_reserva_atualiza_orcamento,
                          valor_registros_orcamento_principal: retorno_orcamento_atualiza
                        },
                        success: function (retorno_orcamento) {
                          debugger;

                          console.log(retorno_orcamento);

                          if (retorno > 0) {
                            $.ajax({
                              url: "../../API/OrcamentoAPI.php",
                              type: "DELETE",
                              dataType: "json",
                              data: {
                                nome_unidade_construtiva_apos_atualiza_orcamento: recebe_nome_unidade_construtiva_atualiza_orcamento.trim(),
                                codigo_obra_apos_atualiza_orcamento: recebe_codigo_obra_atualiza_orcamento.trim(),
                              },
                              success: function (retorno_excluir_orcamento_reserva) {
                                debugger;

                                console.log(retorno_excluir_orcamento_reserva);

                                if (retorno_excluir_orcamento_reserva) {


                                  $.ajax({
                                    url: "../../API/ControleRegistroReservaAPI.php",
                                    type: "post",
                                    dataType: "json",
                                    data: {
                                      processo_controle_registro_reserva: "atualizar_controle_registro_reserva_apos_atualizar_orcamento",
                                      valor_gravacao_registros_reserva: recebe_controle_registro_reserva_atualiza_orcamento,
                                      valor_codigo_obra_atualizar_registro_reserva: recebe_codigo_obra_atualiza_orcamento.trim(),
                                      valor_codigo_unidade_construtiva_atualizar_registro_reserva: recebe_codigo_unidade_construtiva_atualiza_orcamento.trim(),
                                    },
                                    success: function (retorno_registro_reserva) {
                                      debugger;

                                      console.log(retorno_registro_reserva);

                                      if (retorno_registro_reserva) {
                                        $("#mensagem-orcamento-atualizado").html("Orçamento atualizado com sucesso");

                                        const mensagem = $("#exibi-mensagem-orcamento-atualizado");

                                        mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                                        mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                                      }
                                    },
                                    error: function (xhr, status, error) {
                                      $("#mensagem-erro-orcamento-atualizado").html("Orçamento não foi atualizado com sucesso");

                                      const mensagem = $("#exibi-mensagem-erro-orcamento-atualizado");

                                      mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                                      mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                                    },
                                  });


                                }
                              },
                              error: function (xhr, status, error) {
                                console.log(error);
                              },
                            });
                          }
                        },
                        error: function (xhr, status, error) {
                          console.log(error);
                        },
                      });
                    }

                    // if (retorno) {
                    //   $("#corpo-mensagem-registro-excluido-orcamento").html("Registro excluído com sucesso");

                    //   const mensagem = $("#exibi-mensagem-registro-excluido-orcamento");

                    //   mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //   mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //   busca_orcamentos();
                    // }
                  },
                  error: function (error) {
                    $("#mensagem-falha-excluir-servico").html("Falha ao excluir serviço:" + error);
                    $("#falha-excluir-servico").show();
                    $("#falha-excluir-servico").fadeOut(4000);
                  },
                });
              }

            },
            error: function (xhr, status, error) {

            },
          });

        }
      },
      error: function (xhr, status, error) {

      },
    });


    // const select = document.getElementById("orcamentos-atualiza-orcamento");

              // // 1️⃣ Habilita
              // select.disabled = false;

              // // 2️⃣ Limpa
              // select.innerHTML = "";

              // // 3️⃣ Option padrão
              // const optionPadrao = document.createElement("option");
              // optionPadrao.text = "Selecione a(s) unidade(s) construtiva(s)";
              // optionPadrao.disabled = true;
              // optionPadrao.selected = true;
              // select.add(optionPadrao);

              // // 🔄 Zera o mapa global
              // mapaOrcamentosPorUnidade = {};

              // // 4️⃣ Processa registros
              // retorno_orcamentos_reserva.forEach(item => {
              //   const nomeUnidade = item.nome_unidade_construtiva;

              //   if (!mapaOrcamentosPorUnidade[nomeUnidade]) {
              //     mapaOrcamentosPorUnidade[nomeUnidade] = {
              //       codigoObra: item.codigo_obra,
              //       codigosOrcamento: [],
              //       registros: [] // todos os dados do orcamento_reserva
              //     };
              //   }

              //   // Adiciona código se não estiver
              //   if (!mapaOrcamentosPorUnidade[nomeUnidade].codigosOrcamento.includes(item.codigo)) {
              //     mapaOrcamentosPorUnidade[nomeUnidade].codigosOrcamento.push(item.codigo);
              //   }

              //   // Adiciona o registro completo
              //   mapaOrcamentosPorUnidade[nomeUnidade].registros.push(item);
              // });

              // // 5️⃣ Popula select com apenas 1 option por unidade
              // Object.keys(mapaOrcamentosPorUnidade).forEach(nomeUnidade => {
              //   const dados = mapaOrcamentosPorUnidade[nomeUnidade];

              //   const option = document.createElement("option");
              //   option.text = nomeUnidade;

              //   // Guarda TODOS os códigos no dataset
              //   option.dataset.codigosOrcamento = dados.codigosOrcamento.join(",");
              //   option.dataset.codigoObra = dados.codigoObra;

              //   select.add(option);
              // });

              // console.log("Mapa de orçamentos por unidade:", mapaOrcamentosPorUnidade);

              // const select = document.getElementById("orcamentos-atualiza-orcamento");

              // // 1️⃣ Habilita select
              // select.disabled = false;

              // // 2️⃣ Limpa select
              // select.innerHTML = "";

              // // 3️⃣ Option padrão
              // const optionPadrao = document.createElement("option");
              // optionPadrao.text = "Selecione a(s) unidade(s) construtiva(s)";
              // optionPadrao.disabled = true;
              // optionPadrao.selected = true;
              // select.add(optionPadrao);

              // // 🔄 Zera o mapa global
              // mapaOrcamentosPorUnidade = {};

              // // 🔄 Nova variável global para enviar registros depois
              // // let registrosParaInsercao = [];

              // retorno_orcamentos_reserva.forEach(item => {
              //   const nomeUnidade = item.nome_unidade_construtiva;

              //   // Se ainda não existe, cria
              //   if (!mapaOrcamentosPorUnidade[nomeUnidade]) {
              //     mapaOrcamentosPorUnidade[nomeUnidade] = {
              //       registros: []
              //     };

              //     // ➕ cria a option UMA ÚNICA VEZ
              //     const option = document.createElement("option");
              //     option.value = nomeUnidade;
              //     option.text = nomeUnidade;
              //     select.add(option);
              //   }

              //   // adiciona registro
              //   mapaOrcamentosPorUnidade[nomeUnidade].registros.push(item);
              //   registrosParaInsercao.push(item);
              // });


              // // 5️⃣ Popula select com apenas 1 option por unidade
              // // Object.keys(mapaOrcamentosPorUnidade).forEach(nomeUnidade => {
              // //   const option = document.createElement("option");
              // //   option.text = nomeUnidade;
              // //   select.add(option);

              // //   // Adiciona todos os registros da unidade na variável global de inserção
              // //   registrosParaInsercao.push(...mapaOrcamentosPorUnidade[nomeUnidade].registros);
              // // });

              // console.log("Mapa de orçamentos por unidade:", mapaOrcamentosPorUnidade);
              // console.log("Registros prontos para inserção:", registrosParaInsercao);

              // const select = document.getElementById("orcamentos-atualiza-orcamento");

              // // 1️⃣ Habilita select
              // select.disabled = false;

              // // 2️⃣ Limpa select
              // select.innerHTML = "";

              // // 3️⃣ Option padrão
              // const optionPadrao = document.createElement("option");
              // optionPadrao.text = "Selecione a(s) unidade(s) construtiva(s)";
              // optionPadrao.disabled = true;
              // optionPadrao.selected = true;
              // select.add(optionPadrao);

              // // 🔄 Zera estruturas
              // // mapaOrcamentosPorUnidade = {};
              // // const nomesUnidades = []; // 👈 AQUI está a correção

              // // 🔄 NÃO mexe no registrosParaInsercao (já está correto)

              // // 4️⃣ Processa dados
              // retorno_orcamentos_reserva.forEach(item => {
              //   const nomeUnidade = item.nome_unidade_construtiva;

              //   // Cria estrutura se não existir
              //   if (!mapaOrcamentosPorUnidade[nomeUnidade]) {
              //     mapaOrcamentosPorUnidade[nomeUnidade] = { registros: [] };

              //     // guarda o nome apenas uma vez
              //     nomesUnidades.push(nomeUnidade);
              //   }

              //   // adiciona registros
              //   mapaOrcamentosPorUnidade[nomeUnidade].registros.push(item);
              //   registrosParaInsercao.push(item);
              // });

              // // 5️⃣ Exibe TODAS as unidades no select
              // nomesUnidades.forEach(nomeUnidade => {
              //   const option = document.createElement("option");
              //   option.value = nomeUnidade;
              //   option.text = nomeUnidade;
              //   select.add(option);
              // });

              // console.log("Mapa de orçamentos por unidade:", mapaOrcamentosPorUnidade);
              // console.log("Unidades exibidas:", nomesUnidades);
              // console.log("Registros prontos para inserção:", registrosParaInsercao);


    // let recebe_atualiza_orcamento = $("#atualiza-orcamento").val();

  // let recebe_codigo_obra_atualiza_orcamento = $("#codigo-obra-atualiza-orcamento").val();

  // let recebe_codigo_unidade_construtiva_atualiza_orcamento = $("#codigo-unidade-construtiva-atualiza-orcamento").val();

  // let recebe_nome_unidade_construtiva_atualiza_orcamento = $("#nome-unidade-construtiva-atualiza-orcamento").val();

  // if (recebe_codigo_obra_atualiza_orcamento === "" &&
  //   recebe_codigo_unidade_construtiva_atualiza_orcamento === "" &&
  //   recebe_nome_unidade_construtiva_atualiza_orcamento === "") {
  //   $("#corpo-mensagem-campo-vazio-busca-unidade-construtiva-atualiza-orcamento").html("Favor selecionar a obra e unidade construtiva para atualizar o orçamento");

  //   const mensagem = $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-atualiza-orcamento");

  //   mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
  //   mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
  // } else {

  // }

  // const codigoObra = $("#codigo-obra-atualiza-orcamento").val();
  // const select = document.getElementById("orcamentos-atualiza-orcamento");

  // let codigosOrcamento = [];
  // let nomesUnidades = [];
  // let codigosObra = [];

  // // 🔎 Percorre apenas os selecionados
  // for (const option of select.selectedOptions) {

  //   codigosOrcamento.push(option.value);
  //   nomesUnidades.push(option.dataset.nomeUnidade);
  //   codigosObra.push(option.dataset.codigoObra);
  // }

  // // ❌ Validação
  // if (!codigoObra || codigosOrcamento.length === 0) {

  //   $("#corpo-mensagem-campo-vazio-busca-unidade-construtiva-atualiza-orcamento")
  //     .html("Favor selecionar a obra e pelo menos um orçamento para atualização");

  //   const mensagem = $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-atualiza-orcamento");
  //   mensagem.stop(true, true).show().css("opacity", 1);
  //   mensagem.delay(50).fadeOut(4000);

  //   return;
  // }

  // // ✅ DEBUG
  // console.log("Código da obra:", codigoObra);
  // console.log("Códigos dos orçamentos:", codigosOrcamento);
  // console.log("Nomes das unidades:", nomesUnidades);

  // // 👉 Aqui você já pode chamar a API de atualização
  // // atualizarOrcamentoReserva(codigoObra, codigosOrcamento, nomesUnidades);

  // const codigoObra = $("#codigo-obra-atualiza-orcamento").val();
  // const select = document.getElementById("orcamentos-atualiza-orcamento");

  // let codigosOrcamento = [];

  // // 🔎 Percorre apenas os orçamentos selecionados
  // for (const option of select.selectedOptions) {
  //   codigosOrcamento.push(option.value);
  // }

  // // ❌ Validação
  // if (!codigoObra || codigosOrcamento.length === 0) {

  //   $("#corpo-mensagem-campo-vazio-busca-unidade-construtiva-atualiza-orcamento")
  //     .html("Favor selecionar a obra e pelo menos um orçamento para atualização");

  //   const mensagem = $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-atualiza-orcamento");
  //   mensagem.stop(true, true).show().css("opacity", 1);
  //   mensagem.delay(50).fadeOut(4000);

  //   return;
  // }

  // // ✅ DEBUG
  // console.log("Código da obra:", codigoObra);
  // console.log("Códigos dos orçamentos:", codigosOrcamento);

  // // 🚀 CHAMADA AJAX CORRETA (DELETE)
  // $.ajax({
  //   url: "../../API/OrcamentoAPI.php",
  //   type: "DELETE",
  //   dataType: "json",
  //   data: {
  //     codigo_obra_atualiza_orcamento: codigoObra,
  //     codigos_orcamento_reserva: codigosOrcamento
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log("Orçamentos excluídos com sucesso:", retorno);

  //     // Aqui você pode:
  //     // - liberar botão de atualização
  //     // - mostrar mensagem de sucesso
  //     // - iniciar processo de atualização do orçamento
  //   },
  //   error: function (xhr, status, error) {
  //     console.error("Erro ao excluir orçamentos:", error);
  //   }
  // });

  // const codigoObra = $("#codigo-obra-atualiza-orcamento").val();
  // const select = document.getElementById("orcamentos-atualiza-orcamento");

  // let codigosOrcamento = [];

  // // 🔎 Percorre os selecionados
  // for (const option of select.selectedOptions) {

  //   const codigos = option.dataset.codigosOrcamento.split(",");

  //   codigos.forEach(codigo => {
  //     if (!codigosOrcamento.includes(codigo)) {
  //       codigosOrcamento.push(codigo);
  //     }
  //   });
  // }

  // // ❌ Validação
  // if (!codigoObra || codigosOrcamento.length === 0) {

  //   $("#corpo-mensagem-campo-vazio-busca-unidade-construtiva-atualiza-orcamento")
  //     .html("Favor selecionar a obra e pelo menos um orçamento para atualização");

  //   const mensagem = $("#mensagem-falha-campo-vazio-busca-unidade-construtiva-atualiza-orcamento");
  //   mensagem.stop(true, true).show().css("opacity", 1);
  //   mensagem.delay(50).fadeOut(4000);

  //   return;
  // }

  // // ✅ DEBUG
  // console.log("Código da obra:", codigoObra);
  // console.log("Códigos dos orçamentos:", codigosOrcamento);

  // // 🚀 AJAX
  // $.ajax({
  //   url: "../../API/OrcamentoAPI.php",
  //   type: "DELETE",
  //   dataType: "json",
  //   data: {
  //     codigo_obra_atualiza_orcamento: codigoObra,
  //     codigos_orcamento_reserva: codigosOrcamento
  //   },
  //   success: function (retorno) {
  //     debugger;
  //     console.log("Orçamentos excluídos com sucesso:", retorno);
  //   },
  //   error: function (xhr, status, error) {
  //     console.error("Erro ao excluir orçamentos:", error);
  //   }
  // });