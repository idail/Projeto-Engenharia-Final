// if (nivelReferencia === 1) {
                      //   recebe_nivel_referencia_incrementado = nivelReferencia + 3;
                      // } else if (nivelReferencia === 2) {
                      //   recebe_nivel_referencia_incrementado = nivelReferencia + 2;
                      // } else if (nivelReferencia === 3) {
                      //   recebe_nivel_referencia_incrementado = nivelReferencia + 1;
                      // } else {
                      //   recebe_nivel_referencia_incrementado = nivelReferencia + 1;
                      // }

                      // // Execução das buscas de nível e etapas
                      // await executaBuscaNivelOrcamento();
                      // await executaBuscaNivelOrcamentoReserva();
                      // await executarBuscaEtapa();
                      // await executaBuscaNivelEtapaOrcamentoReserva();
                      // await executarBuscaSubEtapa();
                      // await executarBuscaSubEtapaOrcamentoReserva();

                      // console.log(recebe_nivel_referencia_incrementado);
                      // console.log(recebe_referencia_servico_orcamento_reserva);

                      // novo_servico_gerado_abaixo_celula_construtiva = false;

                      // // Definindo o nível atual
                      // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || "01";

                      // // Pega a referência anterior e extrai o nível
                      // // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;

                      // let referenciaAnterior = referencia_orcamento;
                      // let nivelAnterior = null;
                      // if (referenciaAnterior) {
                      //   const partes = referenciaAnterior.split('.');
                      //   if (partes.length === 4) nivelAnterior = partes[0];
                      // }

                      // const mudouNivel = nivelAtual !== nivelAnterior;

                      // // Etapa e subetapa recebidas
                      // let etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva || recebe_etapa_servico_orcamento;
                      // let subetapaRecebida = recebe_referencia_nivel_subetapa_orcamento_reserva || recebe_subetapa_servico_orcamento;

                      // // Validação das etapas e subetapas
                      // let etapaValida = etapaRecebida?.startsWith(`${nivelAtual}.`);
                      // let subetapaValida = subetapaRecebida?.startsWith(`${nivelAtual}.`);

                      // let etapaAtual = etapaValida ? etapaRecebida.split('.')[1] : '000';
                      // let subetapaAtual = subetapaValida ? subetapaRecebida.split('.')[2] : '000';

                      // // Monta subetapa corrigida
                      // const subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                      // // Define número do serviço
                      // let numeroServico = 1;

                      // if (referenciaAnterior) {
                      //   const partes = referenciaAnterior.split('.');
                      //   if (partes.length === 4) {
                      //     const nivelAnterior = partes[0];
                      //     const etapaAnterior = partes[1];
                      //     const subetapaAnterior = partes[2];
                      //     const numeroAnterior = parseInt(partes[3]);

                      //     const referenciaAnteriorCompleta = `${nivelAnterior}.${etapaAnterior}.${subetapaAnterior}`;
                      //     const referenciaAtualCompleta = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                      //     if (referenciaAnteriorCompleta === referenciaAtualCompleta && !isNaN(numeroAnterior)) {
                      //       numeroServico = numeroAnterior + 1; // incrementa se mesma referência
                      //     }
                      //     // se mudou, deixa como 1
                      //   }
                      // }


                      // // Monta o código final
                      // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;


                      // // Essa parte permanece como está
                    // if (
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 1 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 2 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 3 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva >= 4
                    // ) {
                    //   if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 1) {
                    //     recebe_nivel_referencia_incrementado = recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 3;
                    //   } else if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 2) {
                    //     recebe_nivel_referencia_incrementado = recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 2;
                    //   } else if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 3) {
                    //     recebe_nivel_referencia_incrementado = recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 1;
                    //   } else {
                    //     recebe_nivel_referencia_incrementado = recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 1;
                    //   }