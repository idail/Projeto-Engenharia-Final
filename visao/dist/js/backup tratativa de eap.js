// console.log(linhaSelecionada);

                    // await executaBuscarServicosAbaixoRegistroSelecionado(registro_pai);

                    // // await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                    // console.log(recebe_servicos_abaixo_selecionado);

                    // // function obterInfoPorPrefixo(registros, referencia_orcamento) {
                    // //   if (!Array.isArray(registros) || !referencia_orcamento) return null;

                    // //   // Procura o primeiro registro cujo prefixo combine
                    // //   const encontrado = registros.find(item =>
                    // //     item.referencia_orcamento_reserva?.startsWith(referencia_orcamento + '.')
                    // //   );

                    // //   // Retorna os dados desejados ou null
                    // //   if (encontrado) {
                    // //     return {
                    // //       nivel_orcamento_reserva: encontrado.nivel_orcamento_reserva,
                    // //       referencia_orcamento_reserva: encontrado.referencia_orcamento_reserva
                    // //     };
                    // //   }

                    // //   return null;
                    // // }


                    // function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                    //   if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                    //   const prefixoBase = referenciaBase.split('.').slice(0, 3).join('.'); // Ex: "02.001.001"

                    //   // 🔹 Filtra apenas os serviços da mesma subetapa
                    //   const servicosDaSubetapa = arrayServicos.filter(item =>
                    //     item.referencia_orcamento_reserva?.startsWith(prefixoBase + '.')
                    //   );

                    //   if (servicosDaSubetapa.length === 0) return null;

                    //   // 🔹 Ordena pelos números finais (para pegar o último serviço irmão)
                    //   servicosDaSubetapa.sort((a, b) => {
                    //     const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3] || '0', 10);
                    //     const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3] || '0', 10);
                    //     return numA - numB;
                    //   });

                    //   // 🔹 Retorna o último (maior) serviço da subetapa
                    //   const ultimoServico = servicosDaSubetapa[servicosDaSubetapa.length - 1];
                    //   return {
                    //     nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                    //     referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                    //   };
                    // }


                    // let resultado = obterInfoPorPrefixo(recebe_servicos_abaixo_selecionado, referencia_orcamento);

                    // servicosPosteriores = encontrarServicosPosteriores(recebe_servicos_abaixo_selecionado, referencia_orcamento);

                    // console.log(servicosPosteriores);

                    // function encontrarServicosPosteriores(lista, ramoSelecionado) {
                    //   // Normaliza o ramo selecionado para 3 blocos
                    //   function normalizarRamo(ramo) {
                    //     let partes = ramo.split('.');
                    //     while (partes.length < 3) {
                    //       partes.push('000');
                    //     }
                    //     return partes.slice(0, 3).join('.');
                    //   }

                    //   const ramoBase = normalizarRamo(ramoSelecionado);

                    //   // Converte referência em número para facilitar comparação
                    //   function referenciaParaNumero(ref) {
                    //     return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                    //   }

                    //   const baseNum = referenciaParaNumero(ramoBase);

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //     // Pega só serviços (4 blocos)
                    //     const partes = item.referencia_orcamento_reserva.split('.');
                    //     if (partes.length !== 4) return false;

                    //     // Normaliza os 3 primeiros blocos para comparar
                    //     const ref3Blocos = partes.slice(0, 3).join('.');
                    //     const refNum = referenciaParaNumero(ref3Blocos);

                    //     // Retorna se for o próprio ramo (mesmo 3 blocos) OU qualquer serviço posterior
                    //     return refNum >= baseNum;
                    //   });
                    // }

                    // ordenar_por_referencia_servicos_abaixo =
                    //   servicosPosteriores.sort((a, b) => {
                    //     const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                    //     const partesB = b.referencia_orcamento_reserva.split('.').map(Number);

                    //     for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                    //       const valA = partesA[i] || 0;
                    //       const valB = partesB[i] || 0;
                    //       if (valA !== valB) return valA - valB;
                    //     }
                    //     return 0;
                    //   });

                    // console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);



                    // // Caso não encontre, define valores padrão
                    // const ultimoServicoNivel = resultado?.nivel_orcamento_reserva ?? nivel;
                    // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                    // console.log("Último serviço da subetapa clicada:", resultado);

                    // if (typeof ultimoServicoNivel === 'number') {

                    //   // 🔹 Incrementa o nível do novo serviço baseado no último
                    //   recebe_nivel_referencia_incrementado = ultimoServicoNivel + 1;

                    //   console.log("Novo nível incrementado:", recebe_nivel_referencia_incrementado);

                    //   // 🔹 Define prefixo da subetapa atual (ex: 01.001.001)
                    //   const referenciaAtual = referencia_orcamento || null;
                    //   const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                    //   // 🔹 Usa a última referência obtida do último serviço encontrado
                    //   const ultimaReferencia = ultimaReferenciaServico;
                    //   const prefixoUltimo = ultimaReferencia ? ultimaReferencia.split('.').slice(0, 3).join('.') : '';

                    //   // 🔹 Calcula número do novo serviço dentro da subetapa
                    //   let numeroServico = 1;
                    //   if (ultimaReferencia && prefixoUltimo === prefixoAtual) {
                    //     const partes = ultimaReferencia.split('.');
                    //     const numeroUltimo = parseInt(partes[3], 10);
                    //     numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                    //   }

                    //   // 🔹 Monta a nova referência completa (ex: 01.001.001.003)
                    //   const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                    //   console.log("Nova referência do serviço:", codigoServico);

                    //   // Armazena referência
                    //   recebe_referencia_orcamento_valor_total = codigoServico;

                    //   // 🔹 Continua o fluxo normal de gravação (mantém seu código original)
                    //   const registro_gerado_apos_selacao = [];

                    //   const recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                    //   const recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                    //   const recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                    //   const recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                    //   const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, '');
                    //   const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.')) || 0;
                    //   const recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: recebe_nivel_referencia_incrementado,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_orcamento_servico,
                    //     quantidade: recebe_quantidade_orcamento,
                    //     unidade: recebe_sigla_unidade_orcamento,
                    //     preco_unitario: apenasNumeros,
                    //     preco_total: recebe_preco_total_orcamento_servico,
                    //     codigo_servico: $("#codigo-servico-orcamento-obra").val(),
                    //     codigo_obra: $("#numero-obra").val(),
                    //     nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   // 🔹 Chamada AJAX e reajuste de outras subetapas
                    //   // (mantém a mesma estrutura que você já tinha)
                    //   $.ajax({
                    //     url: "../../API/OrcamentoAPI.php",
                    //     type: "POST",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva: recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: async function (retorno_orcamento) {
                    //       console.log("Novo serviço inserido:", retorno_orcamento);
                    //       busca_orcamentos();

                    //       // 🔹 Reajusta apenas serviços de outras subetapas
                    //       if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //         const registros_reajustar = [];
                    //         const prefixoAtual = referencia_orcamento.split('.').slice(0, 3).join('.');

                    //         ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                    //           const prefixoServico = servico.referencia_orcamento_reserva.split('.').slice(0, 3).join('.');

                    //           // ⛔ Ignora serviços da subetapa clicada
                    //           if (prefixoServico === prefixoAtual) return;

                    //           // ✅ Reajusta apenas subetapas posteriores
                    //           if (prefixoServico > prefixoAtual) {
                    //             registros_reajustar.push({
                    //               novo_nivel_servico_atualizado_abaixo_selecionado: servico.nivel_orcamento_reserva + 1,
                    //               referencia_servico_atualizado_abaixo_selecionado: servico.referencia_orcamento_reserva,
                    //               codigo_servico_atualizado_abaixo_selecionado: servico.codigo_orcamento_reserva
                    //             });
                    //           }
                    //         });

                    //         if (registros_reajustar.length > 0) {
                    //           $.ajax({
                    //             url: "../../API/OrcamentoAPI.php",
                    //             type: "POST",
                    //             dataType: "json",
                    //             data: {
                    //               processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //               valores_registros_servicos_abaixo_selecionado: registros_reajustar,
                    //             },
                    //             success: function (retorno) {
                    //               console.log("Serviços reajustados:", retorno);
                    //               busca_orcamentos();
                    //             },
                    //             error: function (xhr, status, error) {
                    //               console.log("Erro ao reajustar serviços:", error);
                    //             },
                    //           });
                    //         }
                    //       }

                    //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravado com sucesso");
                    //       $("#exibi-mensagem-orcamento-cadastrado").stop(true, true).show().delay(50).fadeOut(4000);
                    //     },
                    //     error: function (xhr, status, error) {
                    //       console.log("Erro ao gravar novo serviço:", error);
                    //       $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html("Falha ao gravar serviço: " + error);
                    //       $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show().fadeOut(4000);
                    //     },
                    //   });
                    // }




                    // // $.ajax({
                    // //   url: "../../API/OrcamentoAPI.php",
                    // //   type: 'POST',
                    // //   dataType: "json",
                    // //   data: {
                    // //     processo_orcamento: "buscar_orcamento_reorganizar_filhos",
                    // //     valores_busca_orcamento_reorganizar_filhos: registro_pai,
                    // //   },
                    // //   success: function (retorno_filhos_reorganizar) {
                    // //     debugger;

                    // //     console.log(retorno_filhos_reorganizar);

                    // //     servicosPosteriores = encontrarServicosPosteriores(retorno_filhos_reorganizar, referencia_orcamento);

                    // //     console.log(servicosPosteriores);

                    // //     ordenar_por_referencia_servicos_abaixo =
                    // //       servicosPosteriores.sort((a, b) => {
                    // //         const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                    // //         const partesB = b.referencia_orcamento_reserva.split('.').map(Number);

                    // //         for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                    // //           const valA = partesA[i] || 0;
                    // //           const valB = partesB[i] || 0;
                    // //           if (valA !== valB) return valA - valB;
                    // //         }
                    // //         return 0;
                    // //       });

                    // //     console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);
                    // //   },
                    // //   error: function (xhr, status, error) {

                    // //   },
                    // // });

                    // let recebe_nivel_referencia_incrementado;

                    // // Executa a busca inicial
                    // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    // await executaBuscaNivelOrcamentoGeracaoServicoCelulaConstrutiva();

                    // await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);

                    // console.log(recebe_referencia_servico_orcamento_reserva);

                    // console.log(recebe_nivel_orcamento_geracao_servico_celula_construtiva);

                    // await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);

                    // console.log(recebe_nivel_anterior_servico_etapa_selecionado);

                    // await executaBuscaNivelOrcamento();

                    // await executaBuscaNivelOrcamentoReserva();

                    // console.log(recebe_referencia_nivel_orcamento);

                    // console.log(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);

                    // console.log(recebe_referencia_servico_orcamento_reserva);
                    // console.log(recebe_nivel_orcamento_geracao_servico_celula_construtiva);

                    // console.log(nivel);

                    // console.log(recebe_referencia_servico_orcamento_reserva);
                    // console.log(recebe_nivel_orcamento_geracao_servico_celula_construtiva);

                    // // Determina o nível a ser usado
                    // let nivelReferencia = (
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva?.nivel_orcamento_reserva ??
                    //   recebe_referencia_servico_orcamento_reserva?.nivel_orcamento_reserva ?? nivel
                    // );



                    // if (typeof nivelReferencia === 'number') {

                    //   // 🔹 Define o novo nível (incrementa +1 em relação ao último conhecido)
                    //   recebe_nivel_referencia_incrementado = (
                    //     recebe_nivel_orcamento_geracao_servico_celula_construtiva?.nivel_orcamento_reserva ??
                    //     recebe_referencia_servico_orcamento_reserva?.nivel_orcamento_reserva ??
                    //     nivel
                    //   ) + 1;

                    //   // Executa buscas necessárias
                    //   await executaBuscaNivelOrcamento();
                    //   await executaBuscaNivelOrcamentoReserva();
                    //   await executarBuscaEtapa();
                    //   await executaBuscaNivelEtapaOrcamentoReserva();
                    //   await executarBuscaSubEtapa();
                    //   await executarBuscaSubEtapaOrcamentoReserva();

                    //   console.log("Nível incrementado:", recebe_nivel_referencia_incrementado);
                    //   console.log("Última referência conhecida:", recebe_referencia_servico_orcamento_reserva);

                    //   novo_servico_gerado_abaixo_celula_construtiva = false;

                    //   // 🔹 Define prefixo da subetapa atual (ex: 01.001.001)
                    //   const referenciaAtual = referencia_orcamento || null;
                    //   const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                    //   // 🔹 Último serviço conhecido
                    //   const ultimaReferencia = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;
                    //   const prefixoUltimo = ultimaReferencia ? ultimaReferencia.split('.').slice(0, 3).join('.') : '';

                    //   // 🔹 Calcula número do novo serviço
                    //   let numeroServico = 1;
                    //   if (ultimaReferencia && prefixoUltimo === prefixoAtual) {
                    //     const partes = ultimaReferencia.split('.');
                    //     const numeroUltimo = parseInt(partes[3], 10);
                    //     numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                    //   }

                    //   // 🔹 Monta a nova referência do serviço
                    //   const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                    //   console.log("Novo código de serviço:", codigoServico);

                    //   // Armazena a nova referência
                    //   recebe_referencia_orcamento_valor_total = codigoServico;

                    //   // 🔹 Prepara dados para inserção do novo serviço
                    //   const registro_gerado_apos_selacao = [];

                    //   const recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                    //   const recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                    //   const recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                    //   const recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                    //   const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, '');
                    //   const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.')) || 0;
                    //   const recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: recebe_nivel_referencia_incrementado,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_orcamento_servico,
                    //     quantidade: recebe_quantidade_orcamento,
                    //     unidade: recebe_sigla_unidade_orcamento,
                    //     preco_unitario: apenasNumeros,
                    //     preco_total: recebe_preco_total_orcamento_servico,
                    //     codigo_servico: $("#codigo-servico-orcamento-obra").val(),
                    //     codigo_obra: $("#numero-obra").val(),
                    //     nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   // 🔹 Grava o novo serviço
                    //   $.ajax({
                    //     url: "../../API/OrcamentoAPI.php",
                    //     type: "POST",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva: recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: async function (retorno_orcamento) {
                    //       console.log("Novo serviço inserido:", retorno_orcamento);

                    //       // 🔹 Reajusta os serviços de outras subetapas
                    //       if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //         const registros_reajustar = [];

                    //         const prefixoAtual = referencia_orcamento.split('.').slice(0, 3).join('.');

                    //         ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                    //           const prefixoServico = servico.referencia_orcamento_reserva.split('.').slice(0, 3).join('.');

                    //           // ⛔ Ignora o serviço da subetapa clicada e o último serviço dela
                    //           if (prefixoServico === prefixoAtual) return;

                    //           // ✅ Reajusta apenas os serviços de subetapas posteriores
                    //           if (prefixoServico > prefixoAtual) {
                    //             registros_reajustar.push({
                    //               novo_nivel_servico_atualizado_abaixo_selecionado: servico.nivel_orcamento_reserva + 1,
                    //               referencia_servico_atualizado_abaixo_selecionado: servico.referencia_orcamento_reserva,
                    //               codigo_servico_atualizado_abaixo_selecionado: servico.codigo_orcamento_reserva
                    //             });
                    //           }
                    //         });

                    //         if (registros_reajustar.length > 0) {
                    //           $.ajax({
                    //             url: "../../API/OrcamentoAPI.php",
                    //             type: "POST",
                    //             dataType: "json",
                    //             data: {
                    //               processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //               valores_registros_servicos_abaixo_selecionado: registros_reajustar,
                    //             },
                    //             success: function (retorno) {
                    //               console.log("Serviços reajustados:", retorno);
                    //               busca_orcamentos();
                    //             },
                    //             error: function (xhr, status, error) {
                    //               console.log("Erro ao reajustar serviços:", error);
                    //             },
                    //           });
                    //         }
                    //       }

                    //       // Atualiza totais e mensagens
                    //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravado com sucesso");
                    //       $("#exibi-mensagem-orcamento-cadastrado").stop(true, true).show().delay(50).fadeOut(4000);

                    //     },
                    //     error: function (xhr, status, error) {
                    //       console.log("Erro ao gravar novo serviço:", error);
                    //       $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html("Falha ao gravar serviço: " + error);
                    //       $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show().fadeOut(4000);
                    //     },
                    //   });
                    // }



                    // Verifica se temos um nível numérico válido
                    // if (typeof nivelReferencia === 'number') {

                    //   // recebe_nivel_referencia_incrementado = (
                    //   //   recebe_nivel_anterior_servico_etapa_selecionado?.nivel_orcamento_reserva ?? nivel
                    //   // ) + 1;

                    //   recebe_nivel_referencia_incrementado = (
                    //     recebe_nivel_orcamento_geracao_servico_celula_construtiva?.nivel_orcamento_reserva ??
                    //     recebe_referencia_servico_orcamento_reserva?.nivel_orcamento_reserva ?? nivel
                    //   ) + 1;

                    //   // Execução das buscas
                    //   await executaBuscaNivelOrcamento();
                    //   await executaBuscaNivelOrcamentoReserva();
                    //   await executarBuscaEtapa();
                    //   await executaBuscaNivelEtapaOrcamentoReserva();
                    //   await executarBuscaSubEtapa();
                    //   await executarBuscaSubEtapaOrcamentoReserva();

                    //   console.log(recebe_nivel_referencia_incrementado);
                    //   console.log(recebe_referencia_servico_orcamento_reserva);

                    //   novo_servico_gerado_abaixo_celula_construtiva = false;

                    //   // 🔹 Referência da subetapa clicada
                    //   const referenciaAtual = referencia_orcamento || null;
                    //   const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                    //   // 🔹 Último serviço registrado globalmente
                    //   const ultimaReferencia = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;
                    //   const prefixoUltimo = ultimaReferencia ? ultimaReferencia.split('.').slice(0, 3).join('.') : '';

                    //   let numeroServico = 1; // valor padrão inicial

                    //   if (linhaSelecionada && linhaSelecionada.length > 0) {
                    //     // Verifica se o último serviço pertence à mesma subetapa selecionada
                    //     if (ultimaReferencia && prefixoUltimo === prefixoAtual) {
                    //       const partes = ultimaReferencia.split('.');
                    //       const numeroUltimo = parseInt(partes[3], 10);
                    //       if (!isNaN(numeroUltimo)) {
                    //         numeroServico = numeroUltimo + 1; // incrementa
                    //       }
                    //     } else {
                    //       // Subetapa diferente → inicializa com .001
                    //       numeroServico = 1;
                    //     }
                    //   } else {
                    //     // Nenhuma linha selecionada → inicia primeiro serviço
                    //     numeroServico = 1;
                    //   }

                    //   // Monta código final do serviço
                    //   const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                    //   console.log("Novo código de serviço:", codigoServico);

                    //   // Armazena o resultado
                    //   recebe_referencia_orcamento_valor_total = codigoServico;

                    //   // novo_servico_gerado_abaixo_celula_construtiva = false;

                    //   // // 🔍 Pega a última referência de serviço existente (ex: "02.001.001.001")
                    //   // let ultimaReferencia = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;

                    //   // let codigoServico = '';

                    //   // if (ultimaReferencia) {
                    //   //   const partes = ultimaReferencia.split('.');
                    //   //   const prefixo = partes.slice(0, 3).join('.'); // "02.001.001"
                    //   //   const numeroUltimo = parseInt(partes[3], 10);

                    //   //   // incrementa o último número
                    //   //   const proximoNumero = isNaN(numeroUltimo) ? 1 : numeroUltimo + 1;

                    //   //   codigoServico = `${prefixo}.${proximoNumero.toString().padStart(3, '0')}`;
                    //   // } else {
                    //   //   // 🚀 Caso ainda não exista nenhum serviço gravado, começa no .001
                    //   //   const prefixoBase = referencia_orcamento
                    //   //     ? referencia_orcamento.split('.').slice(0, 3).join('.')
                    //   //     : '00.000.000';
                    //   //   codigoServico = `${prefixoBase}.001`;
                    //   // }

                    //   // console.log("Novo código de serviço:", codigoServico);



                    //   //CASO NECESSARIO ESSE DAQUI DEVIA ESTAR SENDO USADO ANTES
                    //   // // Armazena o resultado para uso posterior
                    //   // // recebe_referencia_orcamento_valor_total = codigoServico;

                    //   // // Exemplo de referencia_orcamento atual
                    //   // // Pode ser undefined/null se for o primeiro serviço
                    //   // // Ex: "02.001.001.001"
                    //   // // let referenciaAtual = referencia_orcamento || null;

                    //   // // // Se não tiver referência atual, começa do zero
                    //   // // let numeroServico = 1;

                    //   // // if (referenciaAtual) {
                    //   // //   const partes = referenciaAtual.split('.');
                    //   // //   if (partes.length === 4) {
                    //   // //     const prefixoAtual = partes.slice(0, 3).join('.'); // Ex: "02.001.001"
                    //   // //     const numeroAtual = parseInt(partes[3], 10);

                    //   // //     if (!isNaN(numeroAtual)) {
                    //   // //       // Incrementa o número da última referência
                    //   // //       numeroServico = numeroAtual + 1;
                    //   // //     }
                    //   // //   }
                    //   // // }

                    //   // // // Pega prefixo da referencia_orcamento (3 primeiros blocos)
                    //   // // const prefixo = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '00.000.000';

                    //   // // // Monta código final do serviço
                    //   // // const codigoServico = `${prefixo}.${numeroServico.toString().padStart(3, '0')}`;

                    //   // console.log("Novo código de serviço:", codigoServico);


                    //   // console.log("Novo código de serviço:", codigoServico);






                    //   // // Armazena o resultado
                    //   // recebe_referencia_orcamento_valor_total = codigoServico;

                    //   let registro_gerado_apos_selacao = Array();

                    //   let recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                    //   let recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                    //   let recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                    //   let recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                    //   const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, ''); // Remove tudo que não for número
                    //   console.log(apenasNumeros); // Saída: 2222222222

                    //   const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.'));
                    //   console.log(preco_unitario_orcamento_com_decimal); // Saída: 222222.2222 (número tipo float)

                    //   let recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                    //   // let recebe_preco_total_orcamento = recebe_preco_total_orcamento_servico;
                    //   let recebe_codigo_servico_orcamento = $("#codigo-servico-orcamento-obra").val();

                    //   recebe_codigo_obra_controla_registro_reserva = $("#numero-obra").val();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: recebe_nivel_referencia_incrementado,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_orcamento_servico,
                    //     quantidade: recebe_quantidade_orcamento,
                    //     unidade: recebe_sigla_unidade_orcamento,
                    //     preco_unitario: apenasNumeros,
                    //     preco_total: recebe_preco_total_orcamento_servico,
                    //     codigo_servico: recebe_codigo_servico_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                    //     // registro_colado: "",
                    //     // registro_pai_colado:"",
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   $.ajax({
                    //     url: "../../API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: async function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                    //       function formatarTotais(valor) {
                    //         if (isNaN(valor)) return "";
                    //         let numero = parseFloat(valor).toFixed(2); // 2 casas
                    //         let partes = numero.split(".");
                    //         partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    //         return "R$ " + partes.join(",");
                    //       }

                    //       let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                    //       let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                    //       $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));

                    //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                    //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //       informacoes_orcamento_niveis.length = 0;

                    //       let select_nivel_orcamento = document.querySelector(
                    //         "#nivel-orcamento"
                    //       );

                    //       select_nivel_orcamento.selectedIndex = 0;

                    //       $("#descricao-nivel-orcamento").val("");

                    //       houveCliqueNaTabela = false;

                    //       linhaSelecionada = 0;

                    //       let registros_servicos_abaixo_reorganizados = [];

                    //       let recebe_referencia_registros_irmaos_servicos_reajustados = Array();

                    //       if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //         let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //         for (let index = 0; index < ordenar_por_referencia_servicos_abaixo.length; index++) {
                    //           let referenciaAtual = ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento_reserva;

                    //           // Verifica se a referência já está no array de referências reajustadas
                    //           let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(referenciaAtual);

                    //           if (!jaExiste) {
                    //             // let recebe_incremento_servico_reorganizado = ++recebe_nivel_referencia_incrementado;
                    //             // let recebe_incremento_servico_reorganizado = ordenar_por_referencia_servicos_abaixo.nivel_orcamento_reserva;
                    //             let recebe_incremento_servico_reorganizado = ordenar_por_referencia_servicos_abaixo[index].nivel_orcamento_reserva;
                    //             registros_servicos_abaixo_selecionado_reorganizados.push({
                    //               novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //               referencia_servico_atualizado_abaixo_selecionado: referenciaAtual,
                    //               codigo_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento_reserva
                    //             });

                    //             $.ajax({
                    //               url: "../../API/OrcamentoAPI.php",
                    //               type: 'POST',
                    //               dataType: "json",
                    //               data: {
                    //                 processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //                 valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                    //               },
                    //               success: function (retorno) {
                    //                 debugger;
                    //                 console.log(retorno);
                    //                 recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                    //               },
                    //               error: function (xhr, status, error) {
                    //                 console.log(error);
                    //                 reject(error);
                    //               },
                    //             });
                    //           }
                    //         }

                    //       }


                    //       // if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //       //   console.log("Nivel do servico atual", recebe_nivel_referencia_incrementado);

                    //       //   for (let index = 0; index < ordenar_por_referencia_servicos_abaixo.length; index++) {
                    //       //     // let recebe_nivel_registro_servico_abaixo_selecionado_convertido_inteiro = parseInt(retorno_filhos_reorganizar[index].nivel_orcamento_reserva);

                    //       //     let recebe_novo_nivel_servico_orcamento = recebe_nivel_referencia_incrementado + 1;

                    //       //     registros_servicos_abaixo_reorganizados.push({
                    //       //       novo_nivel_servico_atualizado_abaixo_selecionado: recebe_novo_nivel_servico_orcamento,
                    //       //       referencia_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento_reserva,
                    //       //       codigo_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento_reserva
                    //       //     });

                    //       //     // recebe_nivel_ultimo_servico_antes_do_item_selecionado.nivel_orcamento_reserva++;
                    //       //     recebe_nivel_referencia_incrementado++;
                    //       //   }

                    //       //   $.ajax({
                    //       //     url: "../../API/OrcamentoAPI.php",
                    //       //     type: 'POST',
                    //       //     dataType: "json",
                    //       //     data: {
                    //       //       processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                    //       //       valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_reorganizados,
                    //       //     },
                    //       //     success: function (retorno_atualizar_registros_servicos_abaixo_selecionado) {

                    //       //       debugger;

                    //       //       console.log(retorno_atualizar_registros_servicos_abaixo_selecionado);

                    //       //       registros_copiados_para_salvar.length = 0;
                    //       //       registros_filhos.length = 0;
                    //       //       registro_pai.length = 0;

                    //       //       busca_orcamentos();

                    //       //     },
                    //       //     error: function (xhr, status, error) {
                    //       //       console.log(error);
                    //       //     },
                    //       //   });
                    //       // }



                    //       if (retorno_orcamento > 0) {

                    //         busca_orcamentos();


                    //         //COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                    //         // trata_busca_cadastramento_obra_reserva(
                    //         //   event,
                    //         //   recebe_codigo_obra_controla_registro_reserva
                    //         // );

                    //         // trata_busca_cadastramento_unidade_construtiva_reserva(
                    //         //   event,
                    //         //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                    //         // );

                    //         // trata_busca_cadastramento_insumo_reserva(event);

                    //         // trata_busca_cadastramento_tabela_reserva(event);

                    //         // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                    //         // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                    //         // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                    //         // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                    //         //   event
                    //         // );

                    //         // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                    //         // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                    //         // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                    //         // trata_busca_cadastramento_tabela_servico_reserva(event);

                    //         // trata_busca_cadastramento_tabela_composicao_reserva(event);

                    //         informacoes_orcamento_niveis.length = 0;


                    //         // $.ajax({
                    //         //   url: "../../API/ControleRegistroReservaAPI.php",
                    //         //   type: "post",
                    //         //   dataType: "json",
                    //         //   data: {
                    //         //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                    //         //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                    //         //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //         //     valor_gravacao_registros_reserva:
                    //         //       recebe_controle_reserva,
                    //         //     valor_codigo_unidade_construtiva_registro_reserva:
                    //         //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                    //         //     processo_controle_registro_reserva:
                    //         //       "inserir_controle_registro_reserva",
                    //         //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                    //         //   },
                    //         //   success: function (retorno_controla_registro_reserva) {
                    //         //     debugger;

                    //         //     if (retorno_controla_registro_reserva != "") {
                    //         //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                    //         //         "Serviço gravado com sucesso"
                    //         //       );
                    //         //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                    //         //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                    //         //     }
                    //         //   },
                    //         //   error: function (xhr, status, error) { },
                    //         // });
                    //       }
                    //     },
                    //     error: function (xhr, status, error) {
                    //       $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                    //         "Falha ao gravar serviço:" + error
                    //       );
                    //       $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                    //       $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                    //     },
                    //   });
                    // }