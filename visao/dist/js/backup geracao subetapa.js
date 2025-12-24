// let verifica_numeracao_referencia_subetapa_inicio_orcamento =
                  //   retorno_referencia_orcamento.referencia_orcamento.substring(
                  //     0,
                  //     10
                  //   );

                  // let recebe_ultimo_numero_referencia_subetapa_novo_indice =
                  //   verifica_numeracao_referencia_subetapa_inicio_orcamento.substring(
                  //     8,
                  //     9
                  //   );

                  // recebe_referencia_orcamento_int = parseInt(
                  //   recebe_ultimo_numero_referencia_subetapa_novo_indice
                  // );

                  // let recebe_nova_referencia_subetapa =
                  //   recebe_referencia_orcamento_int + 1;

                  // let recebe_ultimas_casas_nova_verificacao_nova_subetapa =
                  //   retorno_referencia_orcamento.referencia_orcamento.substring(
                  //     0,
                  //     9
                  //   );

                  // let recebe_referencia_nova_subetapa =
                  //   recebe_etapa_servico_orcamento +
                  //   ".00" +
                  //   recebe_nova_referencia_subetapa;

                  // 🔹 Array recebido (exemplo)
                  // recebe_etapa_servico_orcamento = [
                  //   { referencia: "01.002" },
                  //   { referencia: "01.001" },
                  //   { referencia: "01.001" }
                  // ];

                  // 1️⃣ Pega a referência mais recente (primeira posição)
                  // let referenciaMaisRecente =
                  //   recebe_etapa_servico_orcamento[0].referencia;

                  // // 2️⃣ Separa etapa e subetapa
                  // let partesReferencia = referenciaMaisRecente.split(".");
                  // let etapaAtual = partesReferencia[0]; // "01"
                  // let subetapaAtual = parseInt(partesReferencia[1]); // 2

                  // // 3️⃣ Incrementa a subetapa
                  // let recebe_nova_referencia_subetapa = subetapaAtual + 1;

                  // // 4️⃣ Monta a nova referência com 3 casas (001, 002, 003...)
                  // let recebe_referencia_nova_subetapa =
                  //   etapaAtual +
                  //   "." +
                  //   recebe_nova_referencia_subetapa.toString().padStart(3, "0");

                  // // 🔹 Resultado final
                  // console.log(recebe_referencia_nova_subetapa);
                  // 01.003

                  // 🔹 Exemplo do array de etapas
                  // recebe_etapa_servico_orcamento = [
                  //   { referencia: "01.002" },
                  //   { referencia: "01.001" }
                  // ];