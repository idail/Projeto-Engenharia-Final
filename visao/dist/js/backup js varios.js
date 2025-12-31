// $.ajax({
                            //   url: "../../API/ControleRegistroReservaAPI.php",
                            //   type: "post",
                            //   dataType: "json",
                            //   data: {
                            //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                            //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                            //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                            //     valor_gravacao_registros_reserva:
                            //       recebe_controle_reserva,
                            //     valor_codigo_unidade_construtiva_registro_reserva:
                            //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                            //     processo_controle_registro_reserva:
                            //       "inserir_controle_registro_reserva",
                            //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                            //   },
                            //   success: function (retorno_controla_registro_reserva) {
                            //     debugger;

                            //     if (retorno_controla_registro_reserva != "") {
                            //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //         "Serviço gravado com sucesso"
                            //       );
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                            //       busca_orcamentos();
                            //     }
                            //   },
                            //   error: function (xhr, status, error) {
                            //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                            //       "Falha ao gravar controle reserva:" + error
                            //     );
                            //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                            //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                            //   },
                            // });



                            // $.ajax({
                            //   url: "../../API/ControleRegistroReservaAPI.php",
                            //   type: "post",
                            //   dataType: "json",
                            //   data: {
                            //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                            //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                            //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                            //     valor_gravacao_registros_reserva:
                            //       recebe_controle_reserva,
                            //     valor_codigo_unidade_construtiva_registro_reserva:
                            //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                            //     processo_controle_registro_reserva:
                            //       "inserir_controle_registro_reserva",
                            //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                            //   },
                            //   success: function (retorno_controla_registro_reserva) {
                            //     debugger;

                            //     if (retorno_controla_registro_reserva != "") {
                            //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //         "Serviço gravado com sucesso"
                            //       );
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                            //       busca_orcamentos();
                            //     }
                            //   },
                            //   error: function (xhr, status, error) {
                            //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                            //       "Falha ao gravar controle reserva:" + error
                            //     );
                            //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                            //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                            //   },
                            // });



                            // trata_busca_cadastramento_obra_reserva(
                            //   event,
                            //   recebe_codigo_obra_controla_registro_reserva
                            // );

                            // await trata_busca_cadastramento_unidade_construtiva_reserva(recebe_codigo_unidade_construtiva_controla_registro_reserva);

                            // await trata_busca_cadastramento_insumo_reserva();

                            // await trata_busca_cadastramento_tabela_reserva();

                            // await trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva();

                            // await trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva();

                            // await trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva();

                            // await trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(

                            // );

                            // await trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva();

                            // await trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva();

                            // await trata_busca_cadastramento_tabela_detalhes_reserva();

                            // await trata_busca_cadastramento_tabela_servico_reserva();

                            // await trata_busca_cadastramento_tabela_composicao_reserva();



                             //esse daqui estava sendo usada antes
                    // function encontrarServicosPosteriores(lista, ramoSelecionado) {
                    //   // Normaliza o ramo selecionado, garantindo que tem exatamente 3 blocos (xxx.xxx.xxx)
                    //   function normalizarRamo(ramo) {
                    //     let partes = ramo.split('.');
                    //     while (partes.length < 3) {
                    //       partes.push('000');
                    //     }
                    //     return partes.join('.');
                    //   }

                    //   const ramoBase = normalizarRamo(ramoSelecionado);

                    //   // Função para comparar referências normalizadas numericamente
                    //   function ehRamoPosterior(ref, base) {
                    //     // converte em arrays de números
                    //     const refNums = ref.split('.').map(x => parseInt(x, 10));
                    //     const baseNums = base.split('.').map(x => parseInt(x, 10));

                    //     for (let i = 0; i < 3; i++) {
                    //       if (refNums[i] > baseNums[i]) return true;
                    //       if (refNums[i] < baseNums[i]) return false;
                    //     }
                    //     // Igual
                    //     return false;
                    //   }

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //     // Normaliza a referência do serviço para 3 blocos
                    //     let refNormalizada = item.referencia_orcamento_reserva.split('.').slice(0, 3);
                    //     while (refNormalizada.length < 3) {
                    //       refNormalizada.push('000');
                    //     }
                    //     refNormalizada = refNormalizada.join('.');

                    //     // Ignora se for do mesmo ramo (exato)
                    //     if (refNormalizada === ramoBase) {
                    //       return false;
                    //     }

                    //     // Retorna somente se for posterior ao ramoBase
                    //     return ehRamoPosterior(refNormalizada, ramoBase);
                    //   });
                    // }

                    //                   function encontrarServicosPosteriores(lista, referenciaSelecionada) {
                    //                     debugger;
                    //   // Divide a referência em 4 blocos numéricos
                    //   function dividirEmBlocos(ref) {
                    //     return ref.split('.').map(x => parseInt(x, 10));
                    //   }

                    //   const base = dividirEmBlocos(referenciaSelecionada);

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //     const ref = dividirEmBlocos(item.referencia_orcamento_reserva);

                    //     // 💡 REGRAS:
                    //     // 1) Primeiros 3 blocos devem ser IGUAIS (significa que pertence ao mesmo ramo)
                    //     for (let i = 0; i < 3; i++) {
                    //       if (ref[i] !== base[i]) return false;
                    //     }

                    //     // 2) O último bloco deve ser MAIOR → é ramo posterior
                    //     return ref[3] > base[3];
                    //   });
                    // }



                    // if (recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos.length > 0) {

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos.length; index++) {
                    //     let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;

                    //     let recebe_ultima_numeracao_referencia_servico_orcamento = parseInt(codigoServico.substring(13, 14));

                    //     let recebe_ultima_numeracao_referencia_servico_orcamento_incrementada = recebe_ultima_numeracao_referencia_servico_orcamento + 1;

                    //     let recebe_referencia_orcamento_abaixo = recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos[index].referencia_orcamento_reserva;

                    //     let recebe_nivel_etapa_subetapa_referencia_orcamento_abaixo = recebe_referencia_orcamento_abaixo.substring(0, 11);

                    //     let recebe_referencia_orcamento_abaixo_reajustada = recebe_nivel_etapa_subetapa_referencia_orcamento_abaixo + "00" + recebe_ultima_numeracao_referencia_servico_orcamento_incrementada;

                    //     console.log(recebe_referencia_orcamento_abaixo_reajustada);

                    //     recebe_referencia_registros_irmaos_servicos_reajustados.push(recebe_referencia_orcamento_abaixo_reajustada);

                    //     registros_servicos_abaixo_selecionado_reorganizados.push({
                    //       novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //       referencia_servico_atualizado_abaixo_selecionado: recebe_referencia_orcamento_abaixo_reajustada,
                    //       codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos[index].codigo_orcamento_reserva
                    //     });

                    //     $.ajax({
                    //       url: "../../API/OrcamentoAPI.php",
                    //       type: 'POST',
                    //       dataType: "json",
                    //       data: {
                    //         processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //         valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //       },
                    //       success: function (retorno) {
                    //         console.log(retorno);
                    //       },
                    //       error: function (xhr, status, error) {
                    //         console.log(error);
                    //         reject(error);
                    //       },
                    //     });
                    //   }
                    // }


                     // if (recebe_servicos_abaixo_selecionado.length > 0) {
                    //   let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado.length; index++) {
                    //     let referenciaAtual = recebe_servicos_abaixo_selecionado[index].referencia_orcamento_reserva;

                    //     // Verifica se a referência já está no array de referências reajustadas
                    //     let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(referenciaAtual);

                    //     if (!jaExiste) {
                    //       let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;

                    //       registros_servicos_abaixo_selecionado_reorganizados.push({
                    //         novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //         referencia_servico_atualizado_abaixo_selecionado: referenciaAtual,
                    //         codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado[index].codigo_orcamento_reserva
                    //       });

                    //       $.ajax({
                    //         url: "../../API/OrcamentoAPI.php",
                    //         type: 'POST',
                    //         dataType: "json",
                    //         data: {
                    //           processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //           valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //         },
                    //         success: function (retorno) {
                    //           debugger;
                    //           console.log(retorno);
                    //           recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                    //         },
                    //         error: function (xhr, status, error) {
                    //           console.log("Falha ao atualizar registros:" + error);
                    //           reject(error);
                    //         },
                    //       });
                    //     }
                    //   }

                    // }

                    // if (recebe_servicos_abaixo_selecionado.length > 0) {

                    //   let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado.length; index++) {

                    //     let referenciaAtual = recebe_servicos_abaixo_selecionado[index].referencia_orcamento_reserva;

                    //     // 🔹 Incrementa SOMENTE o último grupo da referência
                    //     // let partes = referenciaAtual.split(".");
                    //     // let ultimo = parseInt(partes[3]);

                    //     // if (!isNaN(ultimo)) {
                    //     //   ultimo += 1; // incrementa referência
                    //     // } else {
                    //     //   ultimo = 1;
                    //     // }

                    //     // // 🔹 Recompoe a referência ajustada
                    //     // let novaReferenciaIncrementada = `${partes[0]}.${partes[1]}.${partes[2]}.${ultimo
                    //     //   .toString()
                    //     //   .padStart(3, "0")}`;

                    //     // // 🔹 Evita duplicação
                    //     // let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(novaReferenciaIncrementada);
                    //     // if (jaExiste) continue;

                    //     let partes = referenciaAtual.split(".");

                    //     // pega sempre o último grupo
                    //     let indiceUltimo = partes.length - 1;
                    //     let ultimo = parseInt(partes[indiceUltimo], 10);

                    //     // 🔹 REGRA CORRETA:
                    //     // só inicializa se NÃO existir número
                    //     if (isNaN(ultimo)) {
                    //       partes[indiceUltimo] = "001";
                    //     }

                    //     // 🔹 se existir, NÃO mexe na referência
                    //     let novaReferenciaIncrementada = partes.join(".");


                    //     // 🔹 Incrementa o nível também
                    //     let novoNivelIncrementado = ++recebe_nivel_referencia_incrementado;

                    //     registros_servicos_abaixo_selecionado_reorganizados.push({
                    //       novo_nivel_servico_atualizado_abaixo_selecionado: novoNivelIncrementado,
                    //       referencia_servico_atualizado_abaixo_selecionado: novaReferenciaIncrementada,
                    //       codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado[index].codigo_orcamento_reserva
                    //     });

                    //     $.ajax({
                    //       url: "../../API/OrcamentoAPI.php",
                    //       type: "POST",
                    //       dataType: "json",
                    //       data: {
                    //         processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //         valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //       },
                    //       success: function (retorno) {
                    //         debugger;
                    //         console.log(retorno);
                    //         recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                    //       },
                    //       error: function (xhr, status, error) {
                    //         console.log("Falha ao atualizar registros: " + error);
                    //         reject(error);
                    //       },
                    //     });
                    //   }
                    // }



                    // $.ajax({
                          //   url: "../../API/ControleRegistroReservaAPI.php",
                          //   type: "post",
                          //   dataType: "json",
                          //   data: {
                          //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                          //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                          //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                          //     valor_gravacao_registros_reserva:
                          //       recebe_controle_reserva,
                          //     valor_codigo_unidade_construtiva_registro_reserva:
                          //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                          //     processo_controle_registro_reserva:
                          //       "inserir_controle_registro_reserva",
                          //     valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral_parametro
                          //   },
                          //   success: function (retorno_controla_registro_reserva) {
                          //     debugger;

                          //     if (retorno_controla_registro_reserva != "") {
                          //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                          //         "Serviço gravado com sucesso"
                          //       );
                          //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                          //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                          //     }
                          //   },
                          //   error: function (xhr, status, error) { },
                          // });


                           // $.ajax({
                          //   url: "../../API/ControleRegistroReservaAPI.php",
                          //   type: "post",
                          //   dataType: "json",
                          //   data: {
                          //     processo_controle_registro_reserva: "atualizar_controle_registro_reserva_apos_atualizar_orcamento",
                          //     valor_gravacao_registros_reserva: true,
                          //     valor_codigo_obra_atualizar_registro_reserva: recebe_codigo_obra_orcamento_geral,
                          //     valor_acao: "alteracoes_orcamento_final",
                          //     "valor_codigo_unidade_construtiva_atualizar_registro_reserva[]": recebe_codigo_unidade_construtiva,
                          //   },
                          //   success: async function (retorno_registro_reserva) {
                          //     debugger;

                          //     console.log(retorno_registro_reserva);

                          //     if (retorno_registro_reserva) {
                          //       $("#mensagem-orcamento-atualizado").html("Orçamento atualizado com sucesso");

                          //       const mensagem = $("#exibi-mensagem-orcamento-atualizado");

                          //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                          //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                          //     }

                          //     busca_orcamentos();


                          //   },
                          //   error: function (xhr, status, error) {
                          //     $("#mensagem-erro-orcamento-atualizado").html("Orçamento não foi atualizado com sucesso");

                          //     const mensagem = $("#exibi-mensagem-erro-orcamento-atualizado");

                          //     mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                          //     mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                          //   },
                          // });

                          // informacoes_orcamento_niveis.length = 0;

                          // $.ajax({
                          //   url: "../../API/ControleRegistroReservaAPI.php",
                          //   type: "post",
                          //   dataType: "json",
                          //   data: {
                          //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                          //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                          //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                          //     valor_gravacao_registros_reserva:
                          //       recebe_controle_reserva,
                          //     valor_codigo_unidade_construtiva_registro_reserva:
                          //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                          //     processo_controle_registro_reserva:
                          //       "inserir_controle_registro_reserva",
                          //     valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral_parametro
                          //   },
                          //   success: function (retorno_controla_registro_reserva) {
                          //     debugger;

                          //     if (retorno_controla_registro_reserva != "") {
                          //       $("#corpo-mensagem-servico-orcamento-cadastrado").html("Serviço gravado com sucesso");

                          //       const mensagem = $("#exibi-mensagem-servico-orcamento-cadastrado");

                          //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                          //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                          //     }

                          //   },
                          //   error: function (xhr, status, error) { },
                          // });


                          // if (recebe_servicos_abaixo_selecionado.length > 0) {
                    //   let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado.length; index++) {
                    //     let referenciaAtual = recebe_servicos_abaixo_selecionado[index].referencia_orcamento_reserva;

                    //     // Verifica se a referência já está no array de referências reajustadas
                    //     let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(referenciaAtual);

                    //     if (!jaExiste) {
                    //       let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;

                    //       registros_servicos_abaixo_selecionado_reorganizados.push({
                    //         novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //         referencia_servico_atualizado_abaixo_selecionado: referenciaAtual,
                    //         codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado[index].codigo_orcamento_reserva
                    //       });

                    //       $.ajax({
                    //         url: "../../API/OrcamentoAPI.php",
                    //         type: 'POST',
                    //         dataType: "json",
                    //         data: {
                    //           processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //           valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //         },
                    //         success: function (retorno) {
                    //           debugger;
                    //           console.log(retorno);
                    //           recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                    //         },
                    //         error: function (xhr, status, error) {
                    //           console.log("Falha ao atualizar registros:" + error);
                    //           reject(error);
                    //         },
                    //       });
                    //     }
                    //   }

                    // }

                    // if (recebe_servicos_abaixo_selecionado.length > 0) {

                    //   let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado.length; index++) {

                    //     let referenciaAtual = recebe_servicos_abaixo_selecionado[index].referencia_orcamento_reserva;

                    //     // 🔹 Incrementa SOMENTE o último grupo da referência
                    //     // let partes = referenciaAtual.split(".");
                    //     // let ultimo = parseInt(partes[3]);

                    //     // if (!isNaN(ultimo)) {
                    //     //   ultimo += 1; // incrementa referência
                    //     // } else {
                    //     //   ultimo = 1;
                    //     // }

                    //     // // 🔹 Recompoe a referência ajustada
                    //     // let novaReferenciaIncrementada = `${partes[0]}.${partes[1]}.${partes[2]}.${ultimo
                    //     //   .toString()
                    //     //   .padStart(3, "0")}`;

                    //     // // 🔹 Evita duplicação
                    //     // let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(novaReferenciaIncrementada);
                    //     // if (jaExiste) continue;

                    //     let partes = referenciaAtual.split(".");

                    //     // pega sempre o último grupo
                    //     let indiceUltimo = partes.length - 1;
                    //     let ultimo = parseInt(partes[indiceUltimo], 10);

                    //     // 🔹 REGRA CORRETA:
                    //     // só inicializa se NÃO existir número
                    //     if (isNaN(ultimo)) {
                    //       partes[indiceUltimo] = "001";
                    //     }

                    //     // 🔹 se existir, NÃO mexe na referência
                    //     let novaReferenciaIncrementada = partes.join(".");


                    //     // 🔹 Incrementa o nível também
                    //     let novoNivelIncrementado = ++recebe_nivel_referencia_incrementado;

                    //     registros_servicos_abaixo_selecionado_reorganizados.push({
                    //       novo_nivel_servico_atualizado_abaixo_selecionado: novoNivelIncrementado,
                    //       referencia_servico_atualizado_abaixo_selecionado: novaReferenciaIncrementada,
                    //       codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado[index].codigo_orcamento_reserva
                    //     });

                    //     $.ajax({
                    //       url: "../../API/OrcamentoAPI.php",
                    //       type: "POST",
                    //       dataType: "json",
                    //       data: {
                    //         processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //         valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //       },
                    //       success: function (retorno) {
                    //         debugger;
                    //         console.log(retorno);
                    //         recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                    //       },
                    //       error: function (xhr, status, error) {
                    //         console.log("Falha ao atualizar registros: " + error);
                    //         reject(error);
                    //       },
                    //     });
                    //   }
                    // }



                    // if (recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos.length > 0) {

                    //   for (let index = 0; index < recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos.length; index++) {
                    //     let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;

                    //     let recebe_ultima_numeracao_referencia_servico_orcamento = parseInt(codigoServico.substring(13, 14));

                    //     let recebe_ultima_numeracao_referencia_servico_orcamento_incrementada = recebe_ultima_numeracao_referencia_servico_orcamento + 1;

                    //     let recebe_referencia_orcamento_abaixo = recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos[index].referencia_orcamento_reserva;

                    //     let recebe_nivel_etapa_subetapa_referencia_orcamento_abaixo = recebe_referencia_orcamento_abaixo.substring(0, 11);

                    //     let recebe_referencia_orcamento_abaixo_reajustada = recebe_nivel_etapa_subetapa_referencia_orcamento_abaixo + "00" + recebe_ultima_numeracao_referencia_servico_orcamento_incrementada;

                    //     console.log(recebe_referencia_orcamento_abaixo_reajustada);

                    //     recebe_referencia_registros_irmaos_servicos_reajustados.push(recebe_referencia_orcamento_abaixo_reajustada);

                    //     registros_servicos_abaixo_selecionado_reorganizados.push({
                    //       novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //       referencia_servico_atualizado_abaixo_selecionado: recebe_referencia_orcamento_abaixo_reajustada,
                    //       codigo_servico_atualizado_abaixo_selecionado: recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos[index].codigo_orcamento_reserva
                    //     });

                    //     $.ajax({
                    //       url: "../../API/OrcamentoAPI.php",
                    //       type: 'POST',
                    //       dataType: "json",
                    //       data: {
                    //         processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //         valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //       },
                    //       success: function (retorno) {
                    //         console.log(retorno);
                    //       },
                    //       error: function (xhr, status, error) {
                    //         console.log(error);
                    //         reject(error);
                    //       },
                    //     });
                    //   }
                    // }



                    //esse daqui estava sendo usada antes
                    // function encontrarServicosPosteriores(lista, ramoSelecionado) {
                    //   // Normaliza o ramo selecionado, garantindo que tem exatamente 3 blocos (xxx.xxx.xxx)
                    //   function normalizarRamo(ramo) {
                    //     let partes = ramo.split('.');
                    //     while (partes.length < 3) {
                    //       partes.push('000');
                    //     }
                    //     return partes.join('.');
                    //   }

                    //   const ramoBase = normalizarRamo(ramoSelecionado);

                    //   // Função para comparar referências normalizadas numericamente
                    //   function ehRamoPosterior(ref, base) {
                    //     // converte em arrays de números
                    //     const refNums = ref.split('.').map(x => parseInt(x, 10));
                    //     const baseNums = base.split('.').map(x => parseInt(x, 10));

                    //     for (let i = 0; i < 3; i++) {
                    //       if (refNums[i] > baseNums[i]) return true;
                    //       if (refNums[i] < baseNums[i]) return false;
                    //     }
                    //     // Igual
                    //     return false;
                    //   }

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //     // Normaliza a referência do serviço para 3 blocos
                    //     let refNormalizada = item.referencia_orcamento_reserva.split('.').slice(0, 3);
                    //     while (refNormalizada.length < 3) {
                    //       refNormalizada.push('000');
                    //     }
                    //     refNormalizada = refNormalizada.join('.');

                    //     // Ignora se for do mesmo ramo (exato)
                    //     if (refNormalizada === ramoBase) {
                    //       return false;
                    //     }

                    //     // Retorna somente se for posterior ao ramoBase
                    //     return ehRamoPosterior(refNormalizada, ramoBase);
                    //   });
                    // }

                    //                   function encontrarServicosPosteriores(lista, referenciaSelecionada) {
                    //                     debugger;
                    //   // Divide a referência em 4 blocos numéricos
                    //   function dividirEmBlocos(ref) {
                    //     return ref.split('.').map(x => parseInt(x, 10));
                    //   }

                    //   const base = dividirEmBlocos(referenciaSelecionada);

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //     const ref = dividirEmBlocos(item.referencia_orcamento_reserva);

                    //     // 💡 REGRAS:
                    //     // 1) Primeiros 3 blocos devem ser IGUAIS (significa que pertence ao mesmo ramo)
                    //     for (let i = 0; i < 3; i++) {
                    //       if (ref[i] !== base[i]) return false;
                    //     }

                    //     // 2) O último bloco deve ser MAIOR → é ramo posterior
                    //     return ref[3] > base[3];
                    //   });
                    // }