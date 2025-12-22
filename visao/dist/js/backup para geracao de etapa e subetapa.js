const referenciaAnterior = retorno_referencia_orcamento?.referencia;

            // Etapa e subetapa recebidas
            let etapaRecebida =
              recebe_referencia_nivel_etapa_orcamento_reserva ||
              recebe_etapa_servico_orcamento; // ex: "01.002"

            let subetapaRecebida =
              recebe_referencia_nivel_subetapa_orcamento_reserva ||
              recebe_subetapa_servico_orcamento; // ex: "01.002.001"

            // Quebra valores atuais
            let nivelAtual = etapaRecebida?.split('.')[0] || '01';
            let etapaAtual = etapaRecebida?.split('.')[1] || '000';

            // Se não existe subetapa → 000
            let subetapaAtual = subetapaRecebida
              ? subetapaRecebida.split('.')[2]
              : '000';

            let numeroServico = 1;

            if (referenciaAnterior) {
              const partes = referenciaAnterior.split('.');

              if (partes.length === 4) {
                const nivelAnterior = partes[0];
                const etapaAnterior = partes[1];
                const subetapaAnterior = partes[2];
                const ultimoServico = parseInt(partes[3]);

                // 1️⃣ Mesma etapa
                if (
                  nivelAnterior === nivelAtual &&
                  etapaAnterior === etapaAtual
                ) {
                  // 2️⃣ Mesma subetapa
                  if (subetapaAnterior === subetapaAtual) {
                    if (!isNaN(ultimoServico)) {
                      numeroServico = ultimoServico + 1;
                    }
                  }
                  // 3️⃣ Nova subetapa → reinicia serviço
                  else {
                    numeroServico = 1;
                  }
                }
                // 4️⃣ Nova etapa → reinicia tudo
                else {
                  numeroServico = 1;
                }
              }
            }

            // Código final
            const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
              .toString()
              .padStart(3, '0')}`;

            recebe_referencia_orcamento_valor_total = codigoServico;