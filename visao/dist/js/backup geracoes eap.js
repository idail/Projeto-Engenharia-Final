// await executaBuscarMaiorReferenciaOrcamento();

            // 1. Determina o nível atual
            // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva
            //   || recebe_referencia_nivel_orcamento
            //   || retorno_referencia_orcamento.referencia_orcamento;

            // if (!nivelAtual) nivelAtual = "01";

            // 2. Referência anterior
            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;
            // let nivelAnterior = null;
            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');
            //   if (partes.length === 4) nivelAnterior = partes[0];
            // }
            // const mudouNivel = nivelAtual !== nivelAnterior;

            // // 3. Etapa e subetapa recebidas
            // let etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva || recebe_etapa_servico_orcamento;
            // let subetapaRecebida = recebe_referencia_nivel_subetapa_orcamento_reserva || recebe_subetapa_servico_orcamento;

            // // 4. Verifica se são válidas para o novo nível
            // let etapaValida = etapaRecebida && etapaRecebida.startsWith(`${nivelAtual}.`);
            // let subetapaValida = subetapaRecebida && subetapaRecebida.startsWith(`${nivelAtual}.`);

            // let etapaAtual = '000';
            // let subetapaAtual = '000';

            // // 5. Define etapa/subetapa com base nas regras
            // if (etapaValida) {
            //   etapaAtual = etapaRecebida.split('.')[1]; // só o número
            // }
            // if (subetapaValida) {
            //   subetapaAtual = subetapaRecebida.split('.')[2]; // só o número
            // }

            // // 6. Monta a subetapa corrigida
            // const subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

            // // 7. Define número do serviço (corrigido)
            // let numeroServico = 1;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');
            //   const subetapaCorrigidaPartes = subetapaCorrigida.split('.');

            //   if (
            //     partes.length === 4 &&
            //     partes[0] === subetapaCorrigidaPartes[0] &&
            //     partes[1] === subetapaCorrigidaPartes[1] &&
            //     partes[2] === subetapaCorrigidaPartes[2]
            //   ) {
            //     const ultimoNumero = parseInt(partes[3]);
            //     if (!isNaN(ultimoNumero)) {
            //       numeroServico = ultimoNumero + 1;
            //     }
            //   }
            // }

            // // 8. Monta o código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;

            // // 9. Armazena
            // recebe_referencia_orcamento_valor_total = codigoServico;


            // // Referência anterior
            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa recebida (ex: "01.002")
            // let etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva || recebe_etapa_servico_orcamento;

            // // Fallbacks
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // // Regra: se não existe subetapa explícita → usa 000
            // let subetapaAtual = '000';

            // let numeroServico = 1;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3]);

            //     // ✅ REGRA-CHAVE: compara SOMENTE A ETAPA
            //     if (
            //       nivelAnterior === nivelAtual &&
            //       etapaAnterior === etapaAtual
            //     ) {
            //       if (!isNaN(ultimoServico)) {
            //         numeroServico = ultimoServico + 1;
            //       }
            //     }
            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // // Armazena
            // recebe_referencia_orcamento_valor_total = codigoServico;

            // Referência anterior
            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa e subetapa recebidas
            // let etapaRecebida =
            //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            //   recebe_etapa_servico_orcamento; // ex: "01.002"

            // let subetapaRecebida =
            //   recebe_referencia_nivel_subetapa_orcamento_reserva ||
            //   recebe_subetapa_servico_orcamento; // ex: "01.002.001"

            // // Quebra valores atuais
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // // Se não existe subetapa → 000
            // let subetapaAtual = subetapaRecebida
            //   ? subetapaRecebida.split('.')[2]
            //   : '000';

            // let numeroServico = 1;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3]);

            //     // 1️⃣ Mesma etapa
            //     if (
            //       nivelAnterior === nivelAtual &&
            //       etapaAnterior === etapaAtual
            //     ) {
            //       // 2️⃣ Mesma subetapa
            //       if (subetapaAnterior === subetapaAtual) {
            //         if (!isNaN(ultimoServico)) {
            //           numeroServico = ultimoServico + 1;
            //         }
            //       }
            //       // 3️⃣ Nova subetapa → reinicia serviço
            //       else {
            //         numeroServico = 1;
            //       }
            //     }
            //     // 4️⃣ Nova etapa → reinicia tudo
            //     else {
            //       numeroServico = 1;
            //     }
            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            //             const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa e subetapa recebidas
            // let etapaRecebida =
            //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            //   recebe_etapa_servico_orcamento; // ex: "01.003"

            // let subetapaRecebida =
            //   recebe_referencia_nivel_subetapa_orcamento_reserva ||
            //   recebe_subetapa_servico_orcamento; // ex: "01.003.001"

            // // Quebra valores atuais
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // // Defaults
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // Dados anteriores
            // let nivelAnterior = null;
            // let etapaAnterior = null;
            // let subetapaAnterior = null;
            // let ultimoServico = null;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');
            //   if (partes.length === 4) {
            //     nivelAnterior = partes[0];
            //     etapaAnterior = partes[1];
            //     subetapaAnterior = partes[2];
            //     ultimoServico = parseInt(partes[3]);
            //   }
            // }

            // // 🔹 Detecta mudança de etapa
            // const mudouEtapa =
            //   nivelAnterior !== nivelAtual ||
            //   etapaAnterior !== etapaAtual;

            // // 🔹 Se NÃO mudou etapa, aí sim podemos usar subetapa
            // if (!mudouEtapa) {
            //   if (subetapaRecebida) {
            //     subetapaAtual = subetapaRecebida.split('.')[2];
            //   }

            //   // Mesma subetapa → incrementa
            //   if (
            //     subetapaAnterior === subetapaAtual &&
            //     !isNaN(ultimoServico)
            //   ) {
            //     numeroServico = ultimoServico + 1;
            //   } else {
            //     // Nova subetapa dentro da mesma etapa
            //     numeroServico = 1;
            //   }
            // }
            // // 🔹 Se mudou etapa → força 000.001
            // else {
            //   subetapaAtual = '000';
            //   numeroServico = 1;
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;


            // recebe_referencia_orcamento_valor_total = codigoServico;

            //             const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa recebida
            // let etapaRecebida =
            //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            //   recebe_etapa_servico_orcamento; // ex: "01.003"

            // // Flag REAL: existe subetapa no banco para essa etapa?
            // // ⚠️ ESSENCIAL
            // let existeSubetapaNaEtapaAtual = Boolean(
            //   listaSubetapasDaEtapaAtual?.length // ajuste para sua variável real
            // );

            // // Quebra valores
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // Dados anteriores
            // let nivelAnterior = null;
            // let etapaAnterior = null;
            // let subetapaAnterior = null;
            // let ultimoServico = null;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');
            //   if (partes.length === 4) {
            //     nivelAnterior = partes[0];
            //     etapaAnterior = partes[1];
            //     subetapaAnterior = partes[2];
            //     ultimoServico = parseInt(partes[3]);
            //   }
            // }

            // // Detecta mudança de etapa
            // const mudouEtapa =
            //   nivelAnterior !== nivelAtual ||
            //   etapaAnterior !== etapaAtual;

            // // 🔹 NOVA ETAPA → força 000
            // if (mudouEtapa) {
            //   subetapaAtual = '000';
            //   numeroServico = 1;
            // }
            // // 🔹 MESMA ETAPA
            // else {
            //   // Só usa subetapa se ela EXISTIR
            //   if (existeSubetapaNaEtapaAtual) {
            //     const subetapaRecebida =
            //       recebe_referencia_nivel_subetapa_orcamento_reserva ||
            //       recebe_subetapa_servico_orcamento;

            //     if (subetapaRecebida) {
            //       subetapaAtual = subetapaRecebida.split('.')[2];
            //     }
            //   }

            //   // Incremento correto
            //   if (
            //     subetapaAnterior === subetapaAtual &&
            //     !isNaN(ultimoServico)
            //   ) {
            //     numeroServico = ultimoServico + 1;
            //   } else {
            //     numeroServico = 1;
            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;


            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa recebida (ex: "01.003")
            // let etapaRecebida =
            //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            //   recebe_etapa_servico_orcamento;

            // // Subetapa EXISTENTE no banco (ex: "01.002.001" ou null)
            // let referenciaSubetapaExistente = referencia_orcamento_reserva || null;

            // // Quebra valores
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // // 🔴 REGRA: só usa subetapa se ela EXISTIR
            // let subetapaAtual = referenciaSubetapaExistente
            //   ? referenciaSubetapaExistente.split('.')[2]
            //   : '000';

            // let numeroServico = 1;

            // // Dados anteriores
            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3]);

            //     const mesmaEtapa =
            //       nivelAnterior === nivelAtual &&
            //       etapaAnterior === etapaAtual;

            //     // 🔹 Nova etapa → reinicia tudo
            //     if (!mesmaEtapa) {
            //       subetapaAtual = '000';
            //       numeroServico = 1;
            //     }
            //     // 🔹 Mesma etapa
            //     else {
            //       // Se não existe subetapa → força 000
            //       if (!referenciaSubetapaExistente) {
            //         subetapaAtual = '000';
            //       }

            //       // Incremento correto
            //       if (
            //         subetapaAnterior === subetapaAtual &&
            //         !isNaN(ultimoServico)
            //       ) {
            //         numeroServico = ultimoServico + 1;
            //       } else {
            //         numeroServico = 1;
            //       }
            //     }
            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;

            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa recebida (ex: "01.003")
            // let etapaRecebida =
            //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            //   recebe_etapa_servico_orcamento;

            // // Subetapa EXISTENTE (ex: "01.003.001" ou null)
            // let subetapaExistente =
            //   recebe_referencia_nivel_subetapa_orcamento_reserva || null;

            // // Quebra da etapa
            // let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // // 🔴 REGRA: só usa subetapa se ela existir
            // let subetapaAtual = subetapaExistente
            //   ? subetapaExistente.split('.')[2]
            //   : '000';

            // let numeroServico = 1;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3]);

            //     const mesmaEtapa =
            //       nivelAnterior === nivelAtual &&
            //       etapaAnterior === etapaAtual;

            //     // 🔹 Nova etapa → reinicia tudo
            //     if (!mesmaEtapa) {
            //       subetapaAtual = '000';
            //       numeroServico = 1;
            //     }
            //     // 🔹 Mesma etapa
            //     else {
            //       // Se não existe subetapa → força 000
            //       if (!subetapaExistente) {
            //         subetapaAtual = '000';
            //       }

            //       // Incrementa apenas se tudo bater
            //       if (
            //         subetapaAnterior === subetapaAtual &&
            //         !isNaN(ultimoServico)
            //       ) {
            //         numeroServico = ultimoServico + 1;
            //       } else {
            //         numeroServico = 1;
            //       }
            //     }
            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;


            // const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // // Etapa recebida (ex: "01.003")
            // // let etapaRecebida =
            // //   recebe_referencia_nivel_etapa_orcamento_reserva ||
            // //   recebe_etapa_servico_orcamento;

            // // let etapaRecebida = null;

            // // 1️⃣ prioridade: referência direta (string)
            // // if (typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
            // //   etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva;

            // //   // 2️⃣ fallback: array de etapas
            // // } else if (
            // //   Array.isArray(recebe_etapa_servico_orcamento) &&
            // //   recebe_etapa_servico_orcamento.length > 0 &&
            // //   typeof recebe_etapa_servico_orcamento[0].referencia === 'string'
            // // ) {
            // //   // pega a primeira (ou a correta, se houver critério)
            // //   etapaRecebida = recebe_etapa_servico_orcamento[0].referencia;
            // // }

            // let etapaRecebida = null;

            // if (
            //   retorno_referencia_orcamento?.referencia &&
            //   typeof retorno_referencia_orcamento.referencia === 'string'
            // ) {
            //   const partes = retorno_referencia_orcamento.referencia.split('.');
            //   if (partes.length === 4) {
            //     etapaRecebida = `${partes[0]}.${partes[1]}`;
            //   }
            // }



            // // Subetapa existente (pode ser de outra etapa!)
            // // let subetapaExistente =
            // //   recebe_referencia_nivel_subetapa_orcamento_reserva || null;

            // let subetapaExistente = null;

            // if (
            //   retorno_referencia_orcamento?.referencia &&
            //   typeof retorno_referencia_orcamento.referencia === 'string'
            // ) {
            //   const partes = retorno_referencia_orcamento.referencia.split('.');
            //   if (partes.length === 4) {
            //     subetapaExistente = `${partes[0]}.${partes[1]}.${partes[2]}`;
            //   }
            // }


            // // Quebra da etapa
            // // let nivelAtual = etapaRecebida?.split('.')[0] || '01';

            // let nivelAtual =
            //   recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //   recebe_referencia_nivel_orcamento ||
            //   etapaRecebida?.split('.')[0] ||
            //   '01';


            // // let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // let etapaAtual = '000';

            // if (
            //   etapaRecebida &&
            //   etapaRecebida.split('.')[0] === nivelAtual
            // ) {
            //   etapaAtual = etapaRecebida.split('.')[1] || '000';
            // }


            // // 🔴 REGRA CORRETA: só aceita subetapa se ela pertencer à etapa atual
            // // let subetapaAtual = '000';

            // // if (
            // //   subetapaExistente &&
            // //   subetapaExistente.startsWith(`${nivelAtual}.${etapaAtual}.`)
            // // ) {
            // //   subetapaAtual = subetapaExistente.split('.')[2];
            // // }

            // let subetapaAtual = '000';

            // if (
            //   subetapaExistente &&
            //   subetapaExistente.startsWith(`${nivelAtual}.${etapaAtual}.`)
            // ) {
            //   subetapaAtual = subetapaExistente.split('.')[2];
            // }


            // let numeroServico = 1;

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3]);

            //     // const mesmaEtapa =
            //     //   nivelAnterior === nivelAtual &&
            //     //   etapaAnterior === etapaAtual;

            //     const mesmaCelula = nivelAnterior === nivelAtual;
            //     const mesmaEtapa = mesmaCelula && etapaAnterior === etapaAtual;


            //     // 🔹 Nova etapa → reinicia tudo
            //     // if (!mesmaEtapa) {
            //     //   subetapaAtual = '000';
            //     //   numeroServico = 1;
            //     // }
            //     // if (!mesmaEtapa) {
            //     //   // 🔹 Nova etapa
            //     //   // Se já existe subetapa para essa etapa, usa ela
            //     //   if (
            //     //     subetapaExistente &&
            //     //     subetapaExistente.startsWith(`${nivelAtual}.${etapaAtual}.`)
            //     //   ) {
            //     //     subetapaAtual = subetapaExistente.split('.')[2];
            //     //   } else {
            //     //     subetapaAtual = '000';
            //     //   }

            //     //   numeroServico = 1;
            //     // }

            //     // // 🔹 Mesma etapa
            //     // else {
            //     //   // Se estava em subetapa diferente → reinicia serviço
            //     //   if (
            //     //     subetapaAnterior === subetapaAtual &&
            //     //     !isNaN(ultimoServico)
            //     //   ) {
            //     //     numeroServico = ultimoServico + 1;
            //     //   } else {
            //     //     numeroServico = 1;
            //     //   }
            //     // }

            //     if (!mesmaCelula) {
            //       // 🔹 Mudou célula construtiva
            //       etapaAtual = '000';
            //       subetapaAtual = '000';
            //       numeroServico = 1;

            //     } else if (!mesmaEtapa) {
            //       // 🔹 Mesma célula, nova etapa
            //       subetapaAtual = '000';
            //       numeroServico = 1;

            //     } else {
            //       // 🔹 Mesma célula + mesma etapa
            //       if (subetapaAnterior === subetapaAtual && !isNaN(ultimoServico)) {
            //         numeroServico = ultimoServico + 1;
            //       } else {
            //         numeroServico = 1;
            //       }
            //     }

            //   }
            // }

            // // Código final
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // =====================================
            // REFERÊNCIA ANTERIOR (último serviço)
            // =====================================
            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;


            // // =====================================
            // // 1️⃣ DEFINIÇÃO DO ALVO DO USUÁRIO
            // // prioridade: subetapa > etapa > célula
            // // =====================================
            // let nivelAtual = null;
            // let etapaAtual = '000';
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // const alvoEhSubetapa =
            //   typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string';

            // const alvoEhEtapa =
            //   !alvoEhSubetapa &&
            //   typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string';


            // // 🔹 ALVO = SUBETAPA
            // if (alvoEhSubetapa) {
            //   const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');
            //   nivelAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = partes[2];

            //   // 🔹 ALVO = ETAPA
            // } else if (alvoEhEtapa) {
            //   const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');
            //   nivelAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = '000';

            //   // 🔹 ALVO = CÉLULA CONSTRUTIVA
            // } else {
            //   nivelAtual =
            //     recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //     recebe_referencia_nivel_orcamento ||
            //     '01';

            //   etapaAtual = '000';
            //   subetapaAtual = '000';
            // }


            // // =====================================
            // // 2️⃣ INCREMENTO DO NÚMERO DO SERVIÇO
            // // (somente se alvo já possui serviço)
            // // =====================================
            // if (referenciaAnterior && !alvoEhSubetapa) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const nivelAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const ultimoServico = parseInt(partes[3], 10);

            //     const mesmaCelula = nivelAnterior === nivelAtual;
            //     const mesmaEtapa = mesmaCelula && etapaAnterior === etapaAtual;
            //     const mesmaSubetapa =
            //       mesmaEtapa && subetapaAnterior === subetapaAtual;

            //     if (mesmaSubetapa && !isNaN(ultimoServico)) {
            //       numeroServico = ultimoServico + 1;
            //     }
            //   }
            // }


            // // =====================================
            // // 3️⃣ CÓDIGO FINAL DO SERVIÇO
            // // =====================================
            // const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // // saída final
            // recebe_referencia_orcamento_valor_total = codigoServico;

            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // // =====================================
            // // 1️⃣ DEFINIÇÃO DO CONTEXTO ATUAL
            // // prioridade: subetapa > etapa > célula
            // // =====================================
            // let celulaAtual = '01';
            // let etapaAtual = '000';
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // flags
            // const alvoEhSubetapa =
            //   typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string';

            // const alvoEhEtapa =
            //   !alvoEhSubetapa &&
            //   typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string';

            // // 🔹 ALVO = SUBETAPA (02.001.001)
            // if (alvoEhSubetapa) {
            //   const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = partes[2];

            //   // 🔹 ALVO = ETAPA (02.001)
            //   // 👉 subetapa SEMPRE 000 ao inserir serviço
            // } else if (alvoEhEtapa) {
            //   const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = '000';

            //   // 🔹 ALVO = CÉLULA CONSTRUTIVA
            // } else {
            //   celulaAtual =
            //     recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //     recebe_referencia_nivel_orcamento ||
            //     '01';

            //   etapaAtual = '000';
            //   subetapaAtual = '000';
            // }

            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // // =====================================
            // // 1️⃣ DEFINIÇÃO DO CONTEXTO ATUAL
            // // =====================================
            // let celulaAtual = '01';
            // let etapaAtual = '000';
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // ===============================
            // // 🔥 DEFINIÇÃO CORRETA DO ALVO
            // // ===============================

            // // ETAPA ATIVA TEM PRIORIDADE
            // const existeEtapaAtiva =
            //   typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string';

            // // SUBETAPA SÓ VALE SE NÃO HOUVER ETAPA ATIVA
            // const existeSubetapaAtiva =
            //   !existeEtapaAtiva &&
            //   typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string';

            // // 🔹 CONTEXTO = SUBETAPA
            // if (existeSubetapaAtiva) {
            //   const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = partes[2];

            //   // 🔹 CONTEXTO = ETAPA
            // } else if (existeEtapaAtiva) {
            //   const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];

            //   // 🔥 FORÇA SUBETAPA 000
            //   subetapaAtual = '000';

            //   // 🔹 CONTEXTO = CÉLULA
            // } else {
            //   celulaAtual =
            //     recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //     recebe_referencia_nivel_orcamento ||
            //     '01';

            //   etapaAtual = '000';
            //   subetapaAtual = '000';
            // }

            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // // =====================================
            // // 1️⃣ VALORES PADRÃO
            // // =====================================
            // // let celulaAtual = '01';
            // // let etapaAtual = '000';
            // // let subetapaAtual = '000';
            // // let numeroServico = 1;

            // // // =====================================
            // // // 2️⃣ CONTEXTO BASEADO NO ÚLTIMO ITEM
            // // // =====================================
            // // let ultimoEhSubetapa = false;
            // // let ultimoEhEtapa = false;

            // // if (referenciaAnterior) {
            // //   const partes = referenciaAnterior.split('.');

            // //   if (partes.length === 4) {
            // //     celulaAtual = partes[0];
            // //     etapaAtual = partes[1];
            // //     subetapaAtual = partes[2];

            // //     // 🔑 quem manda é o valor da subetapa
            // //     if (subetapaAtual !== '000') {
            // //       ultimoEhSubetapa = true;
            // //     } else {
            // //       ultimoEhEtapa = true;
            // //     }

            // //     const ultimoServico = parseInt(partes[3], 10);
            // //     if (!isNaN(ultimoServico)) {
            // //       numeroServico = ultimoServico + 1;
            // //     }
            // //   }
            // // }



            // // =====================================
            // // 2️⃣ INCREMENTO DO SERVIÇO
            // // =====================================
            // // if (referenciaAnterior) {
            // //   const partes = referenciaAnterior.split('.');

            // //   if (partes.length === 4) {
            // //     const celulaAnterior = partes[0];
            // //     const etapaAnterior = partes[1];
            // //     const subetapaAnterior = partes[2];
            // //     const servicoAnterior = parseInt(partes[3], 10);

            // //     const mesmoContexto =
            // //       celulaAnterior === celulaAtual &&
            // //       etapaAnterior === etapaAtual &&
            // //       subetapaAnterior === subetapaAtual;

            // //     // 🔹 mesmo nível → incrementa
            // //     if (mesmoContexto && !isNaN(servicoAnterior)) {
            // //       numeroServico = servicoAnterior + 1;
            // //     }
            // //   }
            // // }

            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const celulaAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const servicoAnterior = parseInt(partes[3], 10);

            //     const mesmoContexto =
            //       celulaAnterior === celulaAtual &&
            //       etapaAnterior === etapaAtual &&
            //       subetapaAnterior === subetapaAtual;

            //     if (mesmoContexto && !isNaN(servicoAnterior)) {
            //       numeroServico = servicoAnterior + 1;
            //     } else {
            //       // 🔥 CONTEXTO MUDOU → REINICIA
            //       numeroServico = 1;
            //     }
            //   }
            // }


            // // =====================================
            // // 3️⃣ CÓDIGO FINAL
            // // =====================================
            // const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // // saída final
            // recebe_referencia_orcamento_valor_total = codigoServico;



            // recebe_referencia_orcamento_valor_total = codigoServico;


            const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            let celulaAtual = '01';
            let etapaAtual = '000';
            let subetapaAtual = '000';
            let numeroServico = 1;

            let contexto = 'CELULA'; // CELULA | ETAPA | SUBETAPA

            if (referenciaAnterior) {
              const partes = referenciaAnterior.split('.');

              if (partes.length === 4) {
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = partes[2];

                if (subetapaAtual !== '000') {
                  contexto = 'SUBETAPA';
                } else if (etapaAtual !== '000') {
                  contexto = 'ETAPA';
                  subetapaAtual = '000';
                } else {
                  contexto = 'CELULA';
                  etapaAtual = '000';
                  subetapaAtual = '000';
                }

                const ultimoServico = parseInt(partes[3], 10);
                if (!isNaN(ultimoServico)) {
                  numeroServico = ultimoServico + 1;
                }
              }
            }

            // 🔹 ALVO SUBETAPA
            if (typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string') {
              const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');

              if (
                contexto !== 'SUBETAPA' ||
                partes[0] !== celulaAtual ||
                partes[1] !== etapaAtual ||
                partes[2] !== subetapaAtual
              ) {
                // 🔥 mudou contexto → reinicia
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = partes[2];
                numeroServico = 1;
              }

              // 🔹 ALVO ETAPA
            } else if (typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
              const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');

              if (
                contexto !== 'ETAPA' ||
                partes[0] !== celulaAtual ||
                partes[1] !== etapaAtual
              ) {
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = '000';
                numeroServico = 1;
              }

              // 🔹 ALVO CÉLULA
            } else {
              const novaCelula =
                recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
                recebe_referencia_nivel_orcamento ||
                '01';

              if (contexto !== 'CELULA' || novaCelula !== celulaAtual) {
                celulaAtual = novaCelula;
                etapaAtual = '000';
                subetapaAtual = '000';
                numeroServico = 1;
              }
            }

            const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;

            const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // ================================
            // 1️⃣ CONTEXTO PADRÃO
            // ================================
            let celulaAtual = '01';
            let etapaAtual = '000';
            let subetapaAtual = '000';
            let numeroServico = 1;

            // ================================
            // 2️⃣ DADOS DO ÚLTIMO SERVIÇO
            // ================================
            let celulaAnt = null;
            let etapaAnt = null;
            let subetapaAnt = null;
            let servicoAnt = null;

            if (referenciaAnterior) {
              const p = referenciaAnterior.split('.');
              if (p.length === 4) {
                celulaAnt = p[0];
                etapaAnt = p[1];
                subetapaAnt = p[2];
                servicoAnt = parseInt(p[3], 10);
              }
            }

            // ================================
            // 3️⃣ TENTAR SUBETAPA
            // ================================
            let contextoDefinido = false;

            if (
              typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string'
            ) {
              const p = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');

              if (
                p[0] === celulaAnt &&
                p[1] === etapaAnt &&
                p[2] === subetapaAnt
              ) {
                celulaAtual = p[0];
                etapaAtual = p[1];
                subetapaAtual = p[2];
                numeroServico = !isNaN(servicoAnt) ? servicoAnt + 1 : 1;
                contextoDefinido = true;
              }
            }

            // ================================
            // 4️⃣ TENTAR ETAPA
            // ================================
            if (
              !contextoDefinido &&
              typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string'
            ) {
              const p = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');

              if (
                p[0] === celulaAnt &&
                p[1] === etapaAnt
              ) {
                celulaAtual = p[0];
                etapaAtual = p[1];
                subetapaAtual = '000';
                numeroServico = !isNaN(servicoAnt) ? servicoAnt + 1 : 1;
                contextoDefinido = true;
              } else {
                // nova etapa
                celulaAtual = p[0];
                etapaAtual = p[1];
                subetapaAtual = '000';
                numeroServico = 1;
                contextoDefinido = true;
              }
            }

            // ================================
            // 5️⃣ TENTAR CÉLULA
            // ================================
            if (!contextoDefinido) {
              const novaCelula =
                recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
                recebe_referencia_nivel_orcamento ||
                '01';

              celulaAtual = novaCelula;
              etapaAtual = '000';
              subetapaAtual = '000';
              numeroServico = 1;
            }

            // ================================
            // 6️⃣ CÓDIGO FINAL
            // ================================
            const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;

            const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // =====================================
            // 1️⃣ PADRÕES
            // =====================================
            let celulaAtual = '01';
            let etapaAtual = '000';
            let subetapaAtual = '000';
            let numeroServico = 1;

            // =====================================
            // 2️⃣ DADOS DO ÚLTIMO SERVIÇO
            // =====================================
            let celulaAnterior = null;
            let etapaAnterior = null;
            let subetapaAnterior = null;
            let servicoAnterior = null;

            if (referenciaAnterior) {
              const partes = referenciaAnterior.split('.');

              if (partes.length === 4) {
                celulaAnterior = partes[0];
                etapaAnterior = partes[1];
                subetapaAnterior = partes[2];
                servicoAnterior = parseInt(partes[3], 10);
              }
            }

            // =====================================
            // 3️⃣ DADOS ATUAIS (ALVOS)
            // =====================================
            const temCelula =
              recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
              recebe_referencia_nivel_orcamento;

            const temEtapa = recebe_referencia_nivel_etapa_orcamento_reserva;
            const temSubetapa = recebe_referencia_nivel_subetapa_orcamento_reserva;

            // =====================================
            // 4️⃣ DEFINIÇÃO DO CONTEXTO CORRETO
            // =====================================

            // 🔥 PRIORIDADE 1 — SUBETAPA
            if (
              temSubetapa &&
              celulaAnterior &&
              etapaAnterior &&
              subetapaAnterior
            ) {
              const partes = temSubetapa.split('.');

              if (
                partes[0] === celulaAnterior &&
                partes[1] === etapaAnterior &&
                partes[2] === subetapaAnterior
              ) {
                // mantém contexto
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = partes[2];
                numeroServico = !isNaN(servicoAnterior) ? servicoAnterior + 1 : 1;
              } else {
                // nova subetapa
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = partes[2];
                numeroServico = 1;
              }

              // 🔥 PRIORIDADE 2 — ETAPA
            } else if (temEtapa) {
              const partes = temEtapa.split('.');

              if (
                partes[0] === celulaAnterior &&
                partes[1] === etapaAnterior
              ) {
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = '000';
                numeroServico = !isNaN(servicoAnterior) ? servicoAnterior + 1 : 1;
              } else {
                // nova etapa
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = '000';
                numeroServico = 1;
              }

              // 🔥 PRIORIDADE 3 — CÉLULA
            } else if (temCelula) {
              const novaCelula = temCelula;

              if (novaCelula === celulaAnterior) {
                celulaAtual = novaCelula;
                etapaAtual = '000';
                subetapaAtual = '000';
                numeroServico = !isNaN(servicoAnterior) ? servicoAnterior + 1 : 1;
              } else {
                // nova célula
                celulaAtual = novaCelula;
                etapaAtual = '000';
                subetapaAtual = '000';
                numeroServico = 1;
              }
            }

            // =====================================
            // 5️⃣ CÓDIGO FINAL
            // =====================================
            const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;

            const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // =====================================
            // 1️⃣ VALORES PADRÃO
            // =====================================
            let celulaAtual = '01';
            let etapaAtual = '000';
            let subetapaAtual = '000';
            let numeroServico = 1;

            // =====================================
            // 2️⃣ ÚLTIMO SERVIÇO GERADO
            // =====================================
            let celulaUltimo = null;
            let etapaUltimo = null;
            let subetapaUltimo = null;
            let servicoUltimo = null;

            if (referenciaAnterior) {
              const partes = referenciaAnterior.split('.');
              if (partes.length === 4) {
                celulaUltimo = partes[0];
                etapaUltimo = partes[1];
                subetapaUltimo = partes[2];
                servicoUltimo = parseInt(partes[3], 10);
              }
            }

            // =====================================
            // 3️⃣ DEFINIÇÃO DO ALVO REAL
            // (comparando com o último serviço)
            // =====================================

            // 🔹 existe subetapa
            if (typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string') {
              const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');

              // só usa subetapa se bater com o último serviço
              if (
                partes[0] === celulaUltimo &&
                partes[1] === etapaUltimo &&
                partes[2] === subetapaUltimo
              ) {
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = partes[2];
              }
            }

            // 🔹 senão, tenta etapa
            if (subetapaAtual === '000' && typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
              const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');

              if (
                partes[0] === celulaUltimo &&
                partes[1] === etapaUltimo
              ) {
                celulaAtual = partes[0];
                etapaAtual = partes[1];
                subetapaAtual = '000';
              }
            }

            // 🔹 senão, usa célula
            if (etapaAtual === '000') {
              celulaAtual =
                recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
                recebe_referencia_nivel_orcamento ||
                '01';

              etapaAtual = '000';
              subetapaAtual = '000';
            }

            // =====================================
            // 4️⃣ INCREMENTO OU RESET DO SERVIÇO
            // =====================================
            const mesmoContexto =
              celulaAtual === celulaUltimo &&
              etapaAtual === etapaUltimo &&
              subetapaAtual === subetapaUltimo;

            if (mesmoContexto && !isNaN(servicoUltimo)) {
              numeroServico = servicoUltimo + 1;
            } else {
              numeroServico = 1;
            }

            // =====================================
            // 5️⃣ CÓDIGO FINAL
            // =====================================
            const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;

            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // // =====================================
            // // 1️⃣ DEFINIÇÃO DO ALVO ATUAL
            // // =====================================
            // let celulaAtual = '01';
            // let etapaAtual = '000';
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // 👉 Define alvo explicitamente
            // let alvo = 'CELULA'; // CELULA | ETAPA | SUBETAPA

            // if (typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
            //   alvo = 'ETAPA';
            // }

            // if (typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string') {
            //   alvo = 'SUBETAPA';
            // }

            // // 🔹 Aplica valores conforme alvo
            // if (alvo === 'SUBETAPA') {
            //   const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = partes[2];
            // }

            // if (alvo === 'ETAPA') {
            //   const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = '000';
            // }

            // if (alvo === 'CELULA') {
            //   celulaAtual =
            //     recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //     recebe_referencia_nivel_orcamento ||
            //     '01';

            //   etapaAtual = '000';
            //   subetapaAtual = '000';
            // }

            // // =====================================
            // // 2️⃣ COMPARAÇÃO COM ÚLTIMO SERVIÇO
            // // =====================================
            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const celulaAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const servicoAnterior = parseInt(partes[3], 10);

            //     const mesmoContexto =
            //       celulaAnterior === celulaAtual &&
            //       etapaAnterior === etapaAtual &&
            //       subetapaAnterior === subetapaAtual;

            //     if (mesmoContexto && !isNaN(servicoAnterior)) {
            //       numeroServico = servicoAnterior + 1;
            //     } else {
            //       // 🔥 mudou célula, etapa ou subetapa
            //       numeroServico = 1;
            //     }
            //   }
            // }

            // // =====================================
            // // 3️⃣ CÓDIGO FINAL
            // // =====================================
            // const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;




            // const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // // =====================================
            // // 1️⃣ CONTEXTO ATUAL (VEM DO ALVO)
            // // =====================================
            // let celulaAtual = '01';
            // let etapaAtual = '000';
            // let subetapaAtual = '000';
            // let numeroServico = 1;

            // // 🔹 SUBETAPA ATIVA (ex: 03.001.001)
            // if (typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string') {
            //   const partes = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = partes[2];

            //   // 🔹 ETAPA ATIVA (ex: 02.001)
            // } else if (typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
            //   const partes = recebe_referencia_nivel_etapa_orcamento_reserva.split('.');
            //   celulaAtual = partes[0];
            //   etapaAtual = partes[1];
            //   subetapaAtual = '000';

            //   // 🔹 CÉLULA ATIVA (ex: 03)
            // } else {
            //   celulaAtual =
            //     recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
            //     recebe_referencia_nivel_orcamento ||
            //     '01';

            //   etapaAtual = '000';
            //   subetapaAtual = '000';
            // }

            // // =====================================
            // // 2️⃣ INCREMENTO / RESET DO SERVIÇO
            // // =====================================
            // if (referenciaAnterior) {
            //   const partes = referenciaAnterior.split('.');

            //   if (partes.length === 4) {
            //     const celulaAnterior = partes[0];
            //     const etapaAnterior = partes[1];
            //     const subetapaAnterior = partes[2];
            //     const servicoAnterior = parseInt(partes[3], 10);

            //     const mesmoContexto =
            //       celulaAnterior === celulaAtual &&
            //       etapaAnterior === etapaAtual &&
            //       subetapaAnterior === subetapaAtual;

            //     if (mesmoContexto && !isNaN(servicoAnterior)) {
            //       numeroServico = servicoAnterior + 1;
            //     } else {
            //       // 🔥 mudou célula, etapa ou subetapa → reinicia
            //       numeroServico = 1;
            //     }
            //   }
            // }

            // // =====================================
            // // 3️⃣ CÓDIGO FINAL
            // // =====================================
            // const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
            //   .toString()
            //   .padStart(3, '0')}`;

            // recebe_referencia_orcamento_valor_total = codigoServico;

            const referenciaAnterior = retorno_referencia_orcamento?.referencia || null;

            // ===============================
            // 1️⃣ PADRÕES
            // ===============================
            let celulaAtual = '01';
            let etapaAtual = '000';
            let subetapaAtual = '000';
            let numeroServico = 1;

            // ===============================
            // 2️⃣ DADOS DO ÚLTIMO SERVIÇO
            // ===============================
            let celulaServico = null;
            let etapaServico = null;
            let subetapaServico = null;
            let ultimoServicoNumero = null;

            if (referenciaAnterior) {
              const partes = referenciaAnterior.split('.');
              if (partes.length === 4) {
                celulaServico = partes[0];
                etapaServico = partes[1];
                subetapaServico = partes[2];
                ultimoServicoNumero = parseInt(partes[3], 10);
              }
            }

            // ===============================
            // 3️⃣ DADOS DOS ÚLTIMOS NÍVEIS GERADOS
            // ===============================
            let celulaNova =
              recebe_referencia_nivel_celula_construtiva_orcamento_reserva ||
              recebe_referencia_nivel_orcamento ||
              '01';

            let etapaNova = null;
            if (typeof recebe_referencia_nivel_etapa_orcamento_reserva === 'string') {
              etapaNova = recebe_referencia_nivel_etapa_orcamento_reserva.split('.')[1];
            }

            let subetapaNova = null;
            if (typeof recebe_referencia_nivel_subetapa_orcamento_reserva === 'string') {
              subetapaNova = recebe_referencia_nivel_subetapa_orcamento_reserva.split('.')[2];
            }

            // ===============================
            // 4️⃣ DECISÃO FINAL (AQUI ESTAVA O ERRO)
            // ===============================

            // 🔥 PRIORIDADE REAL: SUBETAPA → ETAPA → CÉLULA

            if (
              subetapaNova &&
              celulaNova === celulaServico &&
              etapaNova === etapaServico &&
              subetapaNova === subetapaServico
            ) {
              // ➜ continua na subetapa
              celulaAtual = celulaNova;
              etapaAtual = etapaNova;
              subetapaAtual = subetapaNova;
              numeroServico = ultimoServicoNumero + 1;

            } else if (
              etapaNova &&
              celulaNova === celulaServico &&
              etapaNova === etapaServico
            ) {
              // ➜ serviço na etapa
              celulaAtual = celulaNova;
              etapaAtual = etapaNova;
              subetapaAtual = '000';
              numeroServico = 1;

            } else if (celulaNova === celulaServico) {
              // ➜ serviço direto na célula
              celulaAtual = celulaNova;
              etapaAtual = '000';
              subetapaAtual = '000';
              numeroServico = 1;

            } else {
              // ➜ tudo mudou
              celulaAtual = celulaNova;
              etapaAtual = '000';
              subetapaAtual = '000';
              numeroServico = 1;
            }

            // ===============================
            // 5️⃣ CÓDIGO FINAL
            // ===============================
            const codigoServico = `${celulaAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;