// console.log(retorno_referencia_orcamento.referencia_orcamento);

// // Pegamos o nível atual do orçamento
// let nivelAtual = recebe_referencia_nivel_orcamento;

// // Se ainda não tiver o nível, usamos o que veio da busca
// if (!nivelAtual) {
//   nivelAtual = retorno_referencia_orcamento.referencia_orcamento; // Ex: "01"
// }

// // Agora pegamos as etapas anteriores, tanto do orçamento quanto da reserva
// let etapa1 = recebe_etapa_servico_orcamento;                   // Ex: "01.001"
// let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva;  // Ex: "01.002"

// // Função simples para pegar o número final da etapa (001, 002, etc.)
// function pegarNumero(etapa) {
//   if (etapa && etapa.startsWith(nivelAtual)) {
//     let partes = etapa.split(".");
//     return parseInt(partes[1]);
//   }
//   return 0;
// }

// // Pegamos o número das duas etapas (0 se estiver vazio)
// let numero1 = pegarNumero(etapa1);
// let numero2 = pegarNumero(etapa2);

// // Descobrimos qual é o maior número entre os dois
// let maiorNumero = Math.max(numero1, numero2);

// // Incrementamos para criar a próxima etapa
// let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
// let novaEtapa = `${nivelAtual}.${novoNumero}`;

// // Salvamos o novo valor
// recebe_referencia_orcamento_novo_valor = novaEtapa;
// recebe_referencia_orcamento_valor_total = novaEtapa;

// // Salvamos no array de informações
// informacoes_orcamento_niveis.push(
//   2,
//   recebe_referencia_orcamento_valor_total
// );

// // Mostra no console
// console.log("Nível atual:", nivelAtual);
// console.log("Nova etapa:", novaEtapa);











// console.log(retorno_referencia_orcamento.referencia_orcamento);


// let nivelAtual = recebe_referencia_nivel_orcamento;     // pode estar vazio no primeiro uso
// let etapaAtual = recebe_etapa_servico_orcamento;        // pode estar vazio no primeiro uso

// // 🔄 Pega nível da tabela orcamento se orcamento_reserva ainda está vazio
// if (!nivelAtual) {
//   nivelAtual = retorno_referencia_orcamento.referencia_orcamento; // Ex: "01"
// }

// // 🔄 Caso não tenha etapa ainda, inicia em XX.001
// if (!etapaAtual || !etapaAtual.startsWith(nivelAtual)) {
//   etapaAtual = `${nivelAtual}.001`;
// } else {
//   // Incrementa etapa: Ex: 05.002 → 05.003
//   let numeroEtapa = parseInt(etapaAtual.split(".")[1]);
//   let proximoNumero = (numeroEtapa + 1).toString().padStart(3, "0");
//   etapaAtual = `${nivelAtual}.${proximoNumero}`;
// }

// recebe_referencia_orcamento_novo_valor = etapaAtual;
// recebe_referencia_orcamento_valor_total = etapaAtual;

// informacoes_orcamento_niveis.push(
//   2,
//   recebe_referencia_orcamento_valor_total
// );

// console.log("Nível atual:", nivelAtual);
// console.log("Nova etapa:", etapaAtual);


if (recebe_referencia_nivel_orcamento !== "") {

    // let nivelAtual = recebe_referencia_nivel_orcamento; // "05"
    // let ultimaEtapa = recebe_etapa_servico_orcamento;   // "04.003"
    // let etapaInicial = `${nivelAtual}.001`;

    // // Verifica se a última etapa pertence ao nível atual
    // let prefixoUltimaEtapa = ultimaEtapa.split(".")[0];

    // if (prefixoUltimaEtapa !== nivelAtual) {
    //   // Iniciando nova célula construtiva → cria 05.001
    //   recebe_referencia_orcamento_novo_valor = etapaInicial;
    // } else {
    //   // Já existem etapas nesse nível → incrementa
    //   let numeroUltimaEtapa = parseInt(ultimaEtapa.split(".")[1]);
    //   let proximoNumero = (numeroUltimaEtapa + 1).toString().padStart(3, "0");
    //   recebe_referencia_orcamento_novo_valor = `${nivelAtual}.${proximoNumero}`;
    // }

    // recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

    // console.log("Nova referência de orçamento:", recebe_referencia_orcamento_valor_total);

    // informacoes_orcamento_niveis.push(
    //   2,
    //   recebe_referencia_orcamento_valor_total
    // );


    // let recebe_ultima_numeracao_referencia_etapa = recebe_etapa_servico_orcamento.substring(3);

    // await executaBuscaNivelInicialEtapaOrcamentoReserva();

    // let recebe_ultima_numeracao_referencia_inicial_etapa = recebe_inicial_etapa_servico_orcamento.substring(3);

    // console.log(recebe_ultima_numeracao_referencia_etapa);

    // if(recebe_ultima_numeracao_referencia_inicial_etapa === "001")
    // {
    //   recebe_referencia_orcamento_novo_valor =
    //   recebe_referencia_nivel_orcamento + ".001";

    //   if(recebe_etapa_servico_orcamento !== recebe_inicial_etapa_servico_orcamento)
    //   {
    //     let recebe_ultima_numeracao_etapa_inteiro = parseInt(recebe_ultima_numeracao_referencia_etapa);

    //       let recebe_ultima_numeracao_incrementada = recebe_ultima_numeracao_etapa_inteiro + 1;

    //       let recebe_ultimas_casas_referencia_orcamento_etapa = recebe_etapa_servico_orcamento.substring(0,5);

    //       recebe_referencia_orcamento_novo_valor = recebe_ultimas_casas_referencia_orcamento_etapa + recebe_ultima_numeracao_incrementada;

    //       recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

    //       console.log(recebe_referencia_orcamento_valor_total);

    //       informacoes_orcamento_niveis.push(
    //          2,
    //          recebe_referencia_orcamento_valor_total
    //       );
    //   }else{
    //     console.log("aqui pois a etapa ja e diferente do nivel inicial da etapa");
    //   }

    //   // if(recebe_referencia_orcamento_novo_valor === recebe_etapa_servico_orcamento)
    //   // {
    //   //   let recebe_ultima_numeracao_etapa_inteiro = parseInt(recebe_ultima_numeracao_referencia_etapa);

    //   //   let recebe_ultima_numeracao_incrementada = recebe_ultima_numeracao_etapa_inteiro + 1;

    //   //   let recebe_ultimas_casas_referencia_orcamento_etapa = recebe_etapa_servico_orcamento.substring(0,5);

    //   //   recebe_referencia_orcamento_novo_valor = recebe_ultimas_casas_referencia_orcamento_etapa + recebe_ultima_numeracao_incrementada;

    //   //   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

    //   //   informacoes_orcamento_niveis.push(
    //   //     2,
    //   //     recebe_referencia_orcamento_valor_total
    //   //   );
    //   // }else{
    //   //   recebe_referencia_orcamento_valor_total =
    //   //   recebe_referencia_orcamento_novo_valor;

    //   //   informacoes_orcamento_niveis.push(
    //   //       2,
    //   //       recebe_referencia_orcamento_valor_total
    //   //   );
    //   // }
    // }else{
    //   let recebe_ultima_numeracao_etapa_inteiro = parseInt(recebe_ultima_numeracao_referencia_etapa);

    //   let recebe_ultima_numeracao_incrementada = recebe_ultima_numeracao_etapa_inteiro + 1;

    //   let recebe_ultimas_casas_referencia_orcamento_etapa = recebe_etapa_servico_orcamento.substring(0,5);

    //   recebe_referencia_orcamento_novo_valor = recebe_ultimas_casas_referencia_orcamento_etapa + recebe_ultima_numeracao_incrementada;

    //   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

    //   informacoes_orcamento_niveis.push(
    //     2,
    //     recebe_referencia_orcamento_valor_total
    //   );
    // }




    // if(recebe_etapa_servico_orcamento !== recebe_novo_nivel_celula_construtiva_orcamento)
    // {
    //   console.log(recebe_etapa_servico_orcamento);



    //   let recebe_ultima_numeracao_etapa_inteiro = parseInt(recebe_ultima_numeracao_referencia_etapa);

    //   let recebe_ultima_numeracao_incrementada = recebe_ultima_numeracao_etapa_inteiro + 1;

    //   let recebe_ultimas_casas_referencia_orcamento_etapa = recebe_etapa_servico_orcamento.substring(0,5);

    //   recebe_referencia_orcamento_novo_valor = recebe_ultimas_casas_referencia_orcamento_etapa + recebe_ultima_numeracao_incrementada;

    //   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

    //   informacoes_orcamento_niveis.push(
    //     2,
    //     recebe_referencia_orcamento_valor_total
    //   );
    // }else{
    //   recebe_referencia_orcamento_novo_valor =
    //   recebe_referencia_nivel_orcamento + ".001";

    //   recebe_referencia_orcamento_valor_total =
    //     recebe_referencia_orcamento_novo_valor;

    //   informacoes_orcamento_niveis.push(
    //       2,
    //       recebe_referencia_orcamento_valor_total
    //   );
    // }
} else if (recebe_novo_nivel_celula_construtiva_orcamento === "") {
    // recebe_referencia_orcamento_novo_valor =
    // recebe_referencia_nivel_orcamento + ".001";

    // recebe_referencia_orcamento_valor_total =
    //   recebe_referencia_orcamento_novo_valor;

    // informacoes_orcamento_niveis.push(
    //     2,
    //     recebe_referencia_orcamento_valor_total
    // );
}

// if(recebe_referencia_nivel_orcamento !== "")
// {
//   recebe_referencia_orcamento_novo_valor =
//   recebe_referencia_nivel_orcamento + ".001";

//   recebe_referencia_orcamento_valor_total =
//     recebe_referencia_orcamento_novo_valor;

//   informacoes_orcamento_niveis.push(
//       2,
//       recebe_referencia_orcamento_valor_total
//   );
// }

// let recebe_ultimo_numero_etapa_orcamento_reserva =
//   recebe_etapa_servico_orcamento.substring(5, 6);

// recebe_referencia_orcamento_int = parseInt(
//   recebe_ultimo_numero_etapa_orcamento_reserva
// );

// recebe_referencia_orcamento_incrementado =
//   recebe_referencia_orcamento_int + 1;

// recebe_referencia_orcamento_novo_valor =
//   recebe_referencia_nivel_celula_construtiva_orcamento_reserva +
//   ".00" +
//   recebe_referencia_orcamento_incrementado;

// informacoes_orcamento_niveis.push(
//   2,
//   recebe_referencia_orcamento_novo_valor
// );

// console.log(informacoes_orcamento_niveis);


// let recebe_nova_referencia_etapa =
//   recebe_referencia_nivel_orcamento + ".001";

// if (
//   recebe_nova_referencia_etapa === recebe_etapa_servico_orcamento
// ) {
//   let recebe_ultimo_numero_etapa_orcamento =
//     recebe_etapa_servico_orcamento.substring(5, 6);

//   let recebe_casas_etapa_orcamento =
//     recebe_etapa_servico_orcamento.substring(3, 5);

//   recebe_referencia_orcamento_int = parseInt(
//     recebe_ultimo_numero_etapa_orcamento
//   );

//   recebe_referencia_orcamento_incrementado =
//     recebe_referencia_orcamento_int + 1;

//   recebe_referencia_orcamento_novo_valor =
//     recebe_referencia_nivel_orcamento +
//     "." +
//     recebe_casas_etapa_orcamento +
//     recebe_referencia_orcamento_incrementado;

//   informacoes_orcamento_niveis.push(
//     2,
//     recebe_referencia_orcamento_novo_valor
//   );

//   console.log(
//     recebe_ultimo_numero_etapa_orcamento +
//     " - " +
//     recebe_casas_etapa_orcamento
//   );
// } else {
//   let verifica_numeracao_referencia_orcamento =
//     retorno_referencia_orcamento.referencia_orcamento.substring(
//       1,
//       2
//     );

//   recebe_referencia_orcamento_int = parseInt(
//     verifica_numeracao_referencia_orcamento
//   );

//   recebe_referencia_orcamento_incrementado =
//     recebe_referencia_orcamento_int + 1;

//   let recebe_primeiras_numeracoes_referencia_orcamento =
//     retorno_referencia_orcamento.referencia_orcamento.substring(
//       0,
//       1
//     );

//   let recebe_ultimos_numeros_referencia_orcamento =
//     retorno_referencia_orcamento.referencia_orcamento.substring(
//       2,
//       6
//     );

//   let recebe_ultimas_casas_referencia_orcamento_etapa =
//     retorno_referencia_orcamento.referencia_orcamento.substring(
//       7
//     );

//   recebe_referencia_orcamento_novo_valor =
//     recebe_referencia_nivel_orcamento +
//     recebe_ultimos_numeros_referencia_orcamento;

//   // recebe_referencia_orcamento_novo_valor = recebe_primeiras_numeracoes_referencia_orcamento +
//   // recebe_referencia_nivel_orcamento + recebe_ultimos_numeros_referencia_orcamento;

//   // recebe_referencia_orcamento_novo_valor =
//   // recebe_primeiras_numeracoes_referencia_orcamento + recebe_referencia_orcamento_incrementado +
//   //       ".000" + "." + recebe_ultimas_casas_referencia_orcamento_etapa;

//   // recebe_referencia_orcamento_valor_total =
//   //       recebe_referencia_orcamento_novo_valor +
//   //       recebe_referencia_orcamento_incrementado;

//   recebe_referencia_orcamento_valor_total =
//     recebe_referencia_orcamento_novo_valor;

//   console.log(recebe_referencia_orcamento_valor_total);

//   informacoes_orcamento_niveis.push(
//     2,
//     recebe_referencia_orcamento_valor_total
//   );
// }

// //await executarBuscaSubEtapa();

// console.log(recebe_referencia_nivel_orcamento);

// console.log(recebe_etapa_servico_orcamento);

// console.log(recebe_subetapa_servico_orcamento);


// await executaBuscaNivelOrcamento();

// await executarBuscaEtapa();

// console.log(recebe_referencia_nivel_orcamento);

// console.log(recebe_etapa_servico_orcamento);

// // Supondo que a etapa vem no formato "01.001"
// let etapaAtual = recebe_etapa_servico_orcamento; // ou use `recebe_etapa_servico_orcamento` se for o correto

// let partes = etapaAtual.split('.'); // ["01", "001"]
// let parteFixa = partes[0];
// let parteNumerica = partes[1];

// // Converte, incrementa e adiciona zeros à esquerda para manter o formato com 3 dígitos
// let parteIncrementada = String(parseInt(parteNumerica) + 1).padStart(3, '0');

// let nova_etapa = `${parteFixa}.${parteIncrementada}`;

// console.log("Nova etapa:", nova_etapa);

// recebe_referencia_orcamento_novo_valor = nova_etapa;
// recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

// informacoes_orcamento_niveis.push(
//   2,
//   recebe_referencia_orcamento_valor_total
// );


// // Pegamos os dados que podem vir do orçamento ou da reserva
// let nivel = recebe_referencia_nivel_orcamento || recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
// let etapa = recebe_etapa_servico_orcamento || recebe_referencia_nivel_etapa_orcamento_reserva;
// let subetapa = recebe_subetapa_servico_orcamento || recebe_referencia_nivel_subetapa_orcamento_reserva;

// // Se ainda não tiver etapa, assumimos que a primeira será .001
// if (!etapa || !etapa.startsWith(nivel)) {
//   etapa = `${nivel}.001`;
// }

// // Função para extrair número final da subetapa (ex: "001" em "01.001.001")
// function pegarNumeroSubetapa(sub) {
//   if (sub && sub.startsWith(etapa)) {
//     let partes = sub.split(".");
//     return parseInt(partes[2]);
//   }
//   return 0;
// }

// // Pega o número da última subetapa, se houver
// let numeroSubetapa = pegarNumeroSubetapa(subetapa);

// // Incrementa para criar a nova subetapa
// let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
// let novaSubetapa = `${etapa}.${novoNumero}`;

// // Define os valores finais
// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// // Adiciona na estrutura de níveis
// informacoes_orcamento_niveis.push(3, novaSubetapa);

// // Mostra no console para conferência
// console.log("Nova subetapa:", novaSubetapa);





// let recebe_nivel_atual = recebe_referencia_nivel_orcamento;

// let recebe_ultima_etapa = recebe_etapa_servico_orcamento;

// let recebe_ultima_subetapa = recebe_subetapa_servico_orcamento;

// let recebe_etapa_inicial_subetapa = recebe_ultima_etapa + ".001";

// let recebe_prefixo_ultima_subetapa = recebe_ultima_subetapa.split(".")[1];

// if(recebe_prefixo_ultima_subetapa !== recebe_ultima_subetapa)
// {
//   recebe_referencia_orcamento_novo_valor = recebe_etapa_inicial_subetapa;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }else{
//   let numeroUltimaSubEtapa = parseInt(recebe_ultima_subetapa.split(".")[1]);
//   let proximoNumero = (numeroUltimaSubEtapa + 1).toString().padStart(3, "0");
//   recebe_referencia_orcamento_novo_valor = `${recebe_ultima_etapa}.${proximoNumero}`;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }

// let nivelAtual = recebe_referencia_nivel_orcamento;         // "05"
// let etapaAtual = recebe_etapa_servico_orcamento;           // "05.001"
// let subetapaAnterior = recebe_subetapa_servico_orcamento;  // "04.003.005" ou ""

// let novaSubetapa = "";

// if (
//   !subetapaAnterior ||                          // não existe subetapa
//   !subetapaAnterior.startsWith(etapaAtual)     // subetapa de outra etapa/célula
// ) {
//   novaSubetapa = `${etapaAtual}.001`;          // inicia nova subetapa
// } else {
//   let partes = subetapaAnterior.split(".");
//   let numeroSubetapa = parseInt(partes[2]);     // pega o final (ex: "005")
//   let proximoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
//   novaSubetapa = `${etapaAtual}.${proximoNumero}`;
// }

// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// informacoes_orcamento_niveis.push(
//   3,
//   recebe_referencia_orcamento_valor_total
// );

// //console.log(recebe_prefixo_ultima_subetapa);

// console.log(recebe_referencia_orcamento_novo_valor);

// // Pegamos os dados que podem vir do orçamento ou da reserva
// let nivel = recebe_referencia_nivel_orcamento || recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
// let etapa = recebe_etapa_servico_orcamento || recebe_referencia_nivel_etapa_orcamento_reserva;
// let subetapa = recebe_subetapa_servico_orcamento || recebe_referencia_nivel_subetapa_orcamento_reserva;

// // Se ainda não tiver etapa, assumimos que a primeira será .001
// if (!etapa || !etapa.startsWith(nivel)) {
//   etapa = `${nivel}.001`;
// }

// // Função para extrair número final da subetapa (ex: "001" em "01.001.001")
// function pegarNumeroSubetapa(sub) {
//   if (sub && sub.startsWith(etapa)) {
//     let partes = sub.split(".");
//     return parseInt(partes[2]);
//   }
//   return 0;
// }

// // Pega o número da última subetapa, se houver
// let numeroSubetapa = pegarNumeroSubetapa(subetapa);

// // Incrementa para criar a nova subetapa
// let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
// let novaSubetapa = `${etapa}.${novoNumero}`;

// // Define os valores finais
// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// // Adiciona na estrutura de níveis
// informacoes_orcamento_niveis.push(3, novaSubetapa);

// // Mostra no console para conferência
// console.log("Nova subetapa:", novaSubetapa);





// let recebe_nivel_atual = recebe_referencia_nivel_orcamento;

// let recebe_ultima_etapa = recebe_etapa_servico_orcamento;

// let recebe_ultima_subetapa = recebe_subetapa_servico_orcamento;

// let recebe_etapa_inicial_subetapa = recebe_ultima_etapa + ".001";

// let recebe_prefixo_ultima_subetapa = recebe_ultima_subetapa.split(".")[1];

// if(recebe_prefixo_ultima_subetapa !== recebe_ultima_subetapa)
// {
//   recebe_referencia_orcamento_novo_valor = recebe_etapa_inicial_subetapa;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }else{
//   let numeroUltimaSubEtapa = parseInt(recebe_ultima_subetapa.split(".")[1]);
//   let proximoNumero = (numeroUltimaSubEtapa + 1).toString().padStart(3, "0");
//   recebe_referencia_orcamento_novo_valor = `${recebe_ultima_etapa}.${proximoNumero}`;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }

// let nivelAtual = recebe_referencia_nivel_orcamento;         // "05"
// let etapaAtual = recebe_etapa_servico_orcamento;           // "05.001"
// let subetapaAnterior = recebe_subetapa_servico_orcamento;  // "04.003.005" ou ""

// let novaSubetapa = "";

// if (
//   !subetapaAnterior ||                          // não existe subetapa
//   !subetapaAnterior.startsWith(etapaAtual)     // subetapa de outra etapa/célula
// ) {
//   novaSubetapa = `${etapaAtual}.001`;          // inicia nova subetapa
// } else {
//   let partes = subetapaAnterior.split(".");
//   let numeroSubetapa = parseInt(partes[2]);     // pega o final (ex: "005")
//   let proximoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
//   novaSubetapa = `${etapaAtual}.${proximoNumero}`;
// }

// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// informacoes_orcamento_niveis.push(
//   3,
//   recebe_referencia_orcamento_valor_total
// );

// //console.log(recebe_prefixo_ultima_subetapa);

// console.log(recebe_referencia_orcamento_novo_valor);

// recebe_nivel_orcamento_na_referencia_orcamento =
//   retorno_referencia_orcamento.referencia_orcamento.substring(
//     1,
//     2
//   );

// let verifica_numeracao_referencia_orcamento =
//   retorno_referencia_orcamento.referencia_orcamento.substring(
//     5,
//     6
//   );

// recebe_referencia_orcamento_int = parseInt(
//   verifica_numeracao_referencia_orcamento
// );

// recebe_referencia_orcamento_incrementado =
//   recebe_referencia_orcamento_int + 1;

// let recebe_referencia_orcamento_aumentada = "001";

// recebe_referencia_orcamento_novo_valor =
//   recebe_referencia_orcamento_aumentada;

// // "00" + recebe_referencia_orcamento_incrementado;

// recebe_referencia_orcamento_valor_total =
//   retorno_referencia_orcamento.referencia_orcamento +
//   "." +
//   recebe_referencia_orcamento_novo_valor;

// // "0" +
// // recebe_nivel_orcamento_na_referencia_orcamento +
// // "." +
// // recebe_referencia_orcamento_novo_valor;

// informacoes_orcamento_niveis.push(
//   3,
//   recebe_referencia_orcamento_valor_total
// );

// console.log(recebe_referencia_orcamento_valor_total);


// // Pegamos os dados que podem vir do orçamento ou da reserva
// let nivel = recebe_referencia_nivel_orcamento || recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
// let etapa = recebe_etapa_servico_orcamento || recebe_referencia_nivel_etapa_orcamento_reserva;
// let subetapa = recebe_subetapa_servico_orcamento || recebe_referencia_nivel_subetapa_orcamento_reserva;

// // Se ainda não tiver etapa, assumimos que a primeira será .001
// if (!etapa || !etapa.startsWith(nivel)) {
//   etapa = `${nivel}.001`;
// }

// // Função para extrair número final da subetapa (ex: "001" em "01.001.001")
// function pegarNumeroSubetapa(sub) {
//   if (sub && sub.startsWith(etapa)) {
//     let partes = sub.split(".");
//     return parseInt(partes[2]);
//   }
//   return 0;
// }

// // Pega o número da última subetapa, se houver
// let numeroSubetapa = pegarNumeroSubetapa(subetapa);

// // Incrementa para criar a nova subetapa
// let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
// let novaSubetapa = `${etapa}.${novoNumero}`;

// // Define os valores finais
// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// // Adiciona na estrutura de níveis
// informacoes_orcamento_niveis.push(3, novaSubetapa);

// // Mostra no console para conferência
// console.log("Nova subetapa:", novaSubetapa);





// let recebe_nivel_atual = recebe_referencia_nivel_orcamento;

// let recebe_ultima_etapa = recebe_etapa_servico_orcamento;

// let recebe_ultima_subetapa = recebe_subetapa_servico_orcamento;

// let recebe_etapa_inicial_subetapa = recebe_ultima_etapa + ".001";

// let recebe_prefixo_ultima_subetapa = recebe_ultima_subetapa.split(".")[1];

// if(recebe_prefixo_ultima_subetapa !== recebe_ultima_subetapa)
// {
//   recebe_referencia_orcamento_novo_valor = recebe_etapa_inicial_subetapa;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }else{
//   let numeroUltimaSubEtapa = parseInt(recebe_ultima_subetapa.split(".")[1]);
//   let proximoNumero = (numeroUltimaSubEtapa + 1).toString().padStart(3, "0");
//   recebe_referencia_orcamento_novo_valor = `${recebe_ultima_etapa}.${proximoNumero}`;
//   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;
// }

// let nivelAtual = recebe_referencia_nivel_orcamento;         // "05"
// let etapaAtual = recebe_etapa_servico_orcamento;           // "05.001"
// let subetapaAnterior = recebe_subetapa_servico_orcamento;  // "04.003.005" ou ""

// let novaSubetapa = "";

// if (
//   !subetapaAnterior ||                          // não existe subetapa
//   !subetapaAnterior.startsWith(etapaAtual)     // subetapa de outra etapa/célula
// ) {
//   novaSubetapa = `${etapaAtual}.001`;          // inicia nova subetapa
// } else {
//   let partes = subetapaAnterior.split(".");
//   let numeroSubetapa = parseInt(partes[2]);     // pega o final (ex: "005")
//   let proximoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
//   novaSubetapa = `${etapaAtual}.${proximoNumero}`;
// }

// recebe_referencia_orcamento_novo_valor = novaSubetapa;
// recebe_referencia_orcamento_valor_total = novaSubetapa;

// informacoes_orcamento_niveis.push(
//   3,
//   recebe_referencia_orcamento_valor_total
// );

// //console.log(recebe_prefixo_ultima_subetapa);

// console.log(recebe_referencia_orcamento_novo_valor);