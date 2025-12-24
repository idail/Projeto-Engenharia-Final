// if (nivel >= 4) {
                  //   recebe_nivel_referencia_incrementado =
                  //     nivel + 1;

                  //   await executaBuscaNivelOrcamento();

                  //   await executaBuscaNivelOrcamentoReserva();

                  //   await executarBuscaEtapa();

                  //   await executaBuscaNivelEtapaOrcamentoReserva();

                  //   await executarBuscaSubEtapa();

                  //   await executarBuscaSubEtapaOrcamentoReserva();



                  //   console.log(recebe_nivel_referencia_incrementado);

                  //   console.log(recebe_referencia_servico_orcamento_reserva);

                  //   console.log(recebe_maior_referencia_orcamento);

                  //   // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva;

                  //   // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                  //   let nivelAtual;

                  //   // if (recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.length === 15) {
                  //   //   nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.substring(0, 3);
                  //   // } else if (recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.length === 14) {
                  //   //   nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.substring(0, 2);
                  //   // }

                  //   if (referencia_orcamento.length === 15) {
                  //     nivelAtual = referencia_orcamento.substring(0, 3);
                  //   } else {
                  //     nivelAtual = referencia_orcamento.substring(0, 2);
                  //   }

                  //   //  let nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;

                  //   if (!nivelAtual) nivelAtual = "01";

                  //   // 2. Referência anterior
                  //   // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;
                  //   let referenciaAnterior = recebe_maior_referencia_orcamento.referencia_orcamento_reserva;
                  //   let nivelAnterior = null;
                  //   if (referenciaAnterior) {
                  //     const partes = referenciaAnterior.split('.');
                  //     if (partes.length === 4) nivelAnterior = partes[0];
                  //   }
                  //   const mudouNivel = nivelAtual !== nivelAnterior;

                  //   // 3. Etapa e subetapa recebidas
                  //   let etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva || recebe_etapa_servico_orcamento;
                  //   let subetapaRecebida = recebe_referencia_nivel_subetapa_orcamento_reserva || recebe_subetapa_servico_orcamento;

                  //   // 4. Verifica se são válidas para o novo nível
                  //   let etapaValida = etapaRecebida && etapaRecebida.startsWith(`${nivelAtual}.`);
                  //   let subetapaValida = subetapaRecebida && subetapaRecebida.startsWith(`${nivelAtual}.`);

                  //   let etapaAtual = '000';
                  //   let subetapaAtual = '000';

                  //   // Se a referência anterior tiver etapa diferente de 000, aí sim use
                  //   if (referenciaAnterior) {
                  //     const partesAnterior = referenciaAnterior.split('.');

                  //     // Se a etapa anterior for diferente de '000', é porque estamos em uma etapa real
                  //     if (partesAnterior[1] !== '000') {
                  //       if (etapaValida) {
                  //         etapaAtual = etapaRecebida.split('.')[1];
                  //       }
                  //       if (subetapaValida) {
                  //         subetapaAtual = subetapaRecebida.split('.')[2];
                  //       }
                  //     }
                  //   }


                  //   // 6. Monta subetapa corrigida
                  //   let subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                  //   // // 7. Define número do serviço
                  //   // let numeroServico = 1;
                  //   // if (!mudouNivel && referenciaAnterior) {
                  //   //   const partes = referenciaAnterior.split('.');
                  //   //   const subetapaCorrigidaPartes = subetapaCorrigida.split('.');

                  //   //   // Verifica se a subetapa anterior é igual à subetapaCorrigida
                  //   //   if (partes.length === 4 && partes[0] === subetapaCorrigidaPartes[0] && partes[1] === subetapaCorrigidaPartes[1] && partes[2] === subetapaCorrigidaPartes[2]) {
                  //   //     // Incrementa o número final
                  //   //     const ultimoNumero = parseInt(partes[3]);
                  //   //     if (!isNaN(ultimoNumero)) {
                  //   //       numeroServico = ultimoNumero + 1;
                  //   //     }
                  //   //   }
                  //   // }

                  //   // // 8. Monta o código final
                  //   // const codigoServico = `${subetapaCorrigida}.${numeroServico.toString().padStart(3, '0')}`;

                  //   // // 9. Armazena
                  //   // recebe_referencia_orcamento_valor_total = codigoServico;


                  //   //esse daqui resolveu a incrementação ja tendo o nivel 001

                  //   // // 7. Define número do serviço
                  //   // let numeroServico = 1;
                  //   // if (!mudouNivel && referenciaAnterior) {
                  //   //   const partes = referenciaAnterior.split('.');

                  //   //   // Verifica se estamos lidando com uma referência com 4 partes
                  //   //   if (partes.length === 4) {
                  //   //     // A referência anterior tem a estrutura '01.005.002.001', ou seja, 4 partes
                  //   //     const ultimoNumero = parseInt(partes[3]);

                  //   //     // Se o número final for válido, incrementa ele
                  //   //     if (!isNaN(ultimoNumero)) {
                  //   //       numeroServico = ultimoNumero + 1;
                  //   //     }
                  //   //   }
                  //   // }

                  //   // // 8. Monta o código final
                  //   // const codigoServico = `${subetapaCorrigida}.${numeroServico.toString().padStart(3, '0')}`;

                  //   // // 9. Armazena
                  //   // recebe_referencia_orcamento_valor_total = codigoServico;



                  //   // 7. Define número do serviço
                  //   let numeroServico = 1;
                  //   if (!mudouNivel && referenciaAnterior) {
                  //     const partes = referenciaAnterior.split('.');

                  //     // Verifica se estamos lidando com uma referência com 4 partes
                  //     if (partes.length === 4) {
                  //       // Caso de mudança de nível, reinicia a numeração da última parte
                  //       if (partes[0] !== nivelAtual) {
                  //         numeroServico = 1; // Reinicia o contador se o nível mudou
                  //       } else {
                  //         // Se o nível não mudou, incrementa o número final
                  //         const ultimoNumero = parseInt(partes[3]);
                  //         if (!isNaN(ultimoNumero)) {
                  //           numeroServico = ultimoNumero + 1;
                  //         }
                  //       }
                  //     }
                  //   } else {
                  //     // Caso haja mudança de nível, iniciamos com 001
                  //     numeroServico = 1;
                  //   }

                  //   // 8. Monta o código final
                  //   codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;
                  // }

                  // if (novo_servico_gerado_abaixo_celula_construtiva) {

                  //   // 1. Descobre o nível mais alto entre os dois
                  //   let nivelA = parseInt(recebe_referencia_nivel_orcamento || 0);
                  //   let nivelB = parseInt(recebe_referencia_nivel_celula_construtiva_orcamento_reserva || 0);

                  //   // 2. Define o nível atual com 3 dígitos (ex: 3 → "003")
                  //   let nivelAtual = Math.max(nivelA, nivelB).toString().padStart(2, '0');

                  //   await executaBuscaReferenciaServicoOrcamentoReserva(nivelAtual);
                  //   await executaBuscarMaiorReferenciaOrcamento();


                  //   if (nivel >= 4) {
                  //     recebe_nivel_referencia_incrementado = nivel + 1;

                  //     await executaBuscaNivelOrcamento();
                  //     await executaBuscaNivelOrcamentoReserva();
                  //     await executarBuscaEtapa();
                  //     await executaBuscaNivelEtapaOrcamentoReserva();
                  //     await executarBuscaSubEtapa();
                  //     await executarBuscaSubEtapaOrcamentoReserva();

                  //     let etapaAtual = "000";
                  //     let subetapaAtual = "000";
                  //     let numeroServico = 1;

                  //     const referenciaAnterior = recebe_maior_referencia_orcamento?.referencia_orcamento_reserva;

                  //     if (referenciaAnterior && referenciaAnterior.startsWith(`${nivelAtual}.000.000.`)) {
                  //       const partes = referenciaAnterior.split('.');
                  //       const ultimoNumero = parseInt(partes[3]);

                  //       if (!isNaN(ultimoNumero)) {
                  //         numeroServico = ultimoNumero + 1;
                  //       }
                  //     }

                  //     codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;

                  //     // recebe_referencia_orcamento_valor_total = codigoServico;

                  //   }
                  // }
                  // else {

                  //   // let recebe_nivel_referencia_incrementado;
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
                  //           console.log(retorno);
                  //         },
                  //         error: function (xhr, status, error) {
                  //           console.log(error);
                  //           reject(error);
                  //         },
                  //       });
                  //     }
                  //   }

                  // }

                  // if (recebe_registros_abaixo_etapa_selecionado.length > 0) {
                  //   let registros_servicos_abaixo_selecionado_reorganizados = Array();

                  //   for (let index = 0; index < recebe_registros_abaixo_etapa_selecionado.length; index++) {
                  //     // pré-incremento correto
                  //     let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;

                  //     registros_servicos_abaixo_selecionado_reorganizados.push({
                  //       novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                  //       referencia_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].referencia_orcamento_reserva,
                  //       codigo_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].codigo_orcamento_reserva
                  //     });
                  //   }

                  //   $.ajax({
                  //     url: "../../API/OrcamentoAPI.php",
                  //     type: 'POST',
                  //     dataType: "json",
                  //     data: {
                  //       processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                  //       valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                  //     },
                  //     success: function (retorno) {
                  //       console.log(retorno);
                  //     },
                  //     error: function (xhr, status, error) {
                  //       console.log(error);
                  //     },
                  //   });
                  // }

                  // if (recebe_servicos_abaixo_selecionado_sem_retornar_outros_servicos.length > 0) {
                  //   let registros_servicos_abaixo_selecionado_reorganizados = Array();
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