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

                            //     busca_orcamentos();

                            //     if (retorno_controla_registro_reserva != "") {
                            //       // $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //       //   "Serviço gravado com sucesso"
                            //       // );
                            //       // $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //       // $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                            //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                            //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                            //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                            //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                            //     }
                            //   },
                            //   error: function (xhr, status, error) { },
                            // });

                            // $.ajax({
                            //   url: "../../API/ControleRegistroReservaAPI.php",
                            //   type: "get",
                            //   dataType: "json",
                            //   data: {
                            //     processo_controle_registro_reserva: "controle_registro_reserva",
                            //     valor_codigo_obra_orcamento_registro_reserva:
                            //       recebe_codigo_obra_orcamento_geral,
                            //     valor_codigo_unidade_construtiva_registro_reserva:
                            //       recebe_codigo_unidade_construtiva_geral_parametro,
                            //     valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral,
                            //   },
                            //   success: function (retorno_registro_reserva) {
                            //     debugger;
                            //     console.log(retorno_registro_reserva);

                            //     let recebe_registro_reserva;

                            //     if (retorno_registro_reserva.controle_registro_reserva === 1) {
                            //       recebe_controle_registro_reserva_geral = true;
                            //     }
                            //     else {
                            //       recebe_controle_registro_reserva_geral = false;
                            //       $.ajax({
                            //         url: "../../API/ControleRegistroReservaAPI.php",
                            //         type: "post",
                            //         dataType: "json",
                            //         data: {
                            //           //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                            //           valor_codigo_obra_orcamento: recebe_codigo_obra_orcamento,
                            //           valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                            //           valor_gravacao_registros_reserva:
                            //             recebe_gravar_registros_tabelas_reserva,
                            //           valor_codigo_unidade_construtiva_registro_reserva:
                            //             recebe_codigo_unidade_construtiva_controla_registro_reserva,
                            //           processo_controle_registro_reserva:
                            //             "inserir_controle_registro_reserva",
                            //           valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                            //         },
                            //         success: function (retorno_controla_registro_reserva) {
                            //           debugger;

                            //           if (retorno_controla_registro_reserva != "") {
                            //             busca_orcamentos();

                            //             $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                            //             const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                            //             mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                            //             mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                            //             // $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //             //   "Serviço gravado com sucesso"
                            //             // );
                            //             // $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //             // $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                            //           }
                            //         },
                            //         error: function (xhr, status, error) {
                            //           $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                            //             "Falha ao gravar serviço:" + error
                            //           );
                            //           $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                            //           $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                            //         },
                            //       });
                            //       let recebe_controle_registro_reserva_atualiza_orcamento = true;
                            //       $.ajax({
                            //         url: "../../API/ControleRegistroReservaAPI.php",
                            //         type: "post",
                            //         dataType: "json",
                            //         data: {
                            //           processo_controle_registro_reserva: "atualizar_controle_registro_reserva_apos_atualizar_orcamento",
                            //           valor_gravacao_registros_reserva: recebe_controle_registro_reserva_atualiza_orcamento,
                            //           valor_codigo_obra_atualizar_registro_reserva: recebe_codigo_unidade_construtiva_geral_parametro,
                            //           valor_codigo_unidade_construtiva_atualizar_registro_reserva: codigo_unidade_construtivas_selecionadas,
                            //         },
                            //         success: function (retorno_registro_reserva) {
                            //           debugger;

                            //           console.log(retorno_registro_reserva);

                            //           if (retorno_registro_reserva) {
                            //             $("#mensagem-orcamento-atualizado").html("Orçamento atualizado com sucesso");

                            //             const mensagem = $("#exibi-mensagem-orcamento-atualizado");

                            //             mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                            //             mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                            //           }
                            //         },
                            //         error: function (xhr, status, error) {
                            //           $("#mensagem-erro-orcamento-atualizado").html("Orçamento não foi atualizado com sucesso");

                            //           const mensagem = $("#exibi-mensagem-erro-orcamento-atualizado");

                            //           mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                            //           mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                            //         },
                            //       });
                            //     }

                            //   },
                            //   error: function (xhr, status, error) {

                            //   },
                            // });


                            // trata_busca_cadastramento_obra_reserva(
                            //   event,
                            //   recebe_codigo_obra_controla_registro_reserva
                            // );

                            // await trata_busca_cadastramento_unidade_construtiva_reserva(recebe_codigo_unidade_construtiva_controla_registro_reserva);

                            // // trata_busca_cadastramento_insumo_reserva(event);

                            // await trata_busca_cadastramento_insumo_reserva();

                            // trata_busca_cadastramento_tabela_reserva(event);

                            // // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                            // await trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva();

                            // // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                            // await trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva();

                            // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                            // await trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva();

                            // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                            //   event
                            // );

                            // await trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva();

                            // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                            // await trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva();

                            // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                            // await trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva();

                            // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                            // await trata_busca_cadastramento_tabela_detalhes_reserva();

                            // trata_busca_cadastramento_tabela_servico_reserva(event);

                            // await trata_busca_cadastramento_tabela_servico_reserva();

                            // trata_busca_cadastramento_tabela_composicao_reserva(event);

                            // await trata_busca_cadastramento_tabela_composicao_reserva();

                            // let recebe_nivel_orcamento_incrementado =
                        //   retorno_referencia_orcamento.nivel + 1;


                        // if (resultado) {
                        //   // existe serviço(s) na subetapa: usa o nível do último
                        //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                        // } else {
                        //   // 🔹 estamos tratando ETAPA (ex: 01.002)

                        //   if (
                        //     recebe_nivel_anterior_servico_etapa_selecionado &&
                        //     Number.isFinite(
                        //       Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                        //     )
                        //   ) {
                        //     // usa o nível da própria etapa selecionada
                        //     ultimoServicoNivel = Number(
                        //       recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                        //     );
                        //   } else {
                        //     // fallback mínimo e seguro (não deveria ocorrer)
                        //     ultimoServicoNivel = 3; // para gerar o 4
                        //   }
                        // }

                        // recebe_nivel_orcamento_incrementado = Number(ultimoServicoNivel) + 1;

                        // const referenciaAtual = referencia_orcamento || null;

                        // const partesReferencia = referenciaAtual
                        //   ? referenciaAtual.split('.')
                        //   : [];

                        // const grupoAtual = partesReferencia[0] ?? null;
                        // const etapaAtual = partesReferencia[1] ?? null;
                        // const subetapaAtual = partesReferencia[2] ?? '000'; // 🔥 agora respeita subetapa

                        // let numeroServico = 1;

                        // // último serviço encontrado (da subetapa)
                        // const ultimaReferenciaServico =
                        //   resultado?.referencia_orcamento_reserva ?? null;

                        // if (ultimaReferenciaServico) {
                        //   const partes = ultimaReferenciaServico.split('.');

                        //   const pertenceSubetapa =
                        //     partes[0] === grupoAtual &&
                        //     partes[1] === etapaAtual &&
                        //     partes[2] === subetapaAtual; // 🔥 subetapa correta

                        //   if (pertenceSubetapa) {
                        //     const ultimoNumero = parseInt(partes[3], 10);
                        //     if (!isNaN(ultimoNumero)) {
                        //       numeroServico = ultimoNumero + 1;
                        //     }
                        //   }
                        // }

                        // const codigoServico = `${grupoAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
                        //   .toString()
                        //   .padStart(3, '0')}`;


                        // const prefixoAtualComparacao = referenciaAtual; // "01.001"

                          // ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                          //   debugger;
                          //   const partes = servico.referencia_orcamento_reserva.split('.');

                          //   const prefixoServicoEtapa = `${partes[0]}.${partes[1]}`;

                          //   const ehServicoDiretoDaEtapa =
                          //     prefixoServicoEtapa === prefixoAtualComparacao &&
                          //     partes[2] === '000';

                          //   // 🔹 ignora APENAS serviços diretos da etapa
                          //   if (ehServicoDiretoDaEtapa) return;

                          //   // 🔹 compara pela referência COMPLETA
                          //   if (servico.referencia_orcamento_reserva > `${prefixoAtualComparacao}.000.000`) {
                          //     registros_servicos_abaixo_selecionado_reorganizados.push({
                          //       novo_nivel_servico_atualizado_abaixo_selecionado:
                          //         Number(servico.nivel_orcamento_reserva) + 1,

                          //       referencia_servico_atualizado_abaixo_selecionado:
                          //         servico.referencia_orcamento_reserva,

                          //       codigo_servico_atualizado_abaixo_selecionado:
                          //         servico.codigo_orcamento_reserva
                          //     });
                          //   }
                          // });