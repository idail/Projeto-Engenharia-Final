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
                  //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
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


                  // let recebe_nivel_referencia_incrementado;

                    // // Executa a busca inicial
                    // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    // await executaBuscaNivelOrcamentoGeracaoServicoCelulaConstrutiva();

                    // console.log(recebe_referencia_servico_orcamento_reserva);

                    // console.log(recebe_nivel_orcamento_geracao_servico_celula_construtiva);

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

                    //   // Execução das buscas de nível e etapas
                    //   await executaBuscaNivelOrcamento();
                    //   await executaBuscaNivelOrcamentoReserva();
                    //   await executarBuscaEtapa();
                    //   await executaBuscaNivelEtapaOrcamentoReserva();
                    //   await executarBuscaSubEtapa();
                    //   await executarBuscaSubEtapaOrcamentoReserva();

                    //   console.log(recebe_nivel_referencia_incrementado);
                    //   console.log(recebe_referencia_servico_orcamento_reserva);

                    //   novo_servico_gerado_abaixo_celula_construtiva = false;

                    //   // Definindo o nível atual
                    //   let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || "01";

                    //   // Pega a referência anterior e extrai o nível
                    //   // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;

                    //   let referenciaAnterior = referencia_orcamento;
                    //   let nivelAnterior = null;
                    //   if (referenciaAnterior) {
                    //     const partes = referenciaAnterior.split('.');
                    //     if (partes.length === 4) nivelAnterior = partes[0];
                    //   }

                    //   const mudouNivel = nivelAtual !== nivelAnterior;

                    //   // Etapa e subetapa recebidas
                    //   let etapaRecebida = recebe_referencia_nivel_etapa_orcamento_reserva || recebe_etapa_servico_orcamento;
                    //   let subetapaRecebida = recebe_referencia_nivel_subetapa_orcamento_reserva || recebe_subetapa_servico_orcamento;

                    //   // Validação das etapas e subetapas
                    //   let etapaValida = etapaRecebida?.startsWith(`${nivelAtual}.`);
                    //   let subetapaValida = subetapaRecebida?.startsWith(`${nivelAtual}.`);

                    //   let etapaAtual = etapaValida ? etapaRecebida.split('.')[1] : '000';
                    //   let subetapaAtual = subetapaValida ? subetapaRecebida.split('.')[2] : '000';

                    //   // Monta subetapa corrigida
                    //   const subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                    //   // Define número do serviço
                    //   let numeroServico = 1;

                    //   if (referenciaAnterior) {
                    //     const partes = referenciaAnterior.split('.');
                    //     if (partes.length === 4) {
                    //       const nivelAnterior = partes[0];
                    //       const etapaAnterior = partes[1];
                    //       const subetapaAnterior = partes[2];
                    //       const numeroAnterior = parseInt(partes[3]);

                    //       const referenciaAnteriorCompleta = `${nivelAnterior}.${etapaAnterior}.${subetapaAnterior}`;
                    //       const referenciaAtualCompleta = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                    //       if (referenciaAnteriorCompleta === referenciaAtualCompleta && !isNaN(numeroAnterior)) {
                    //         numeroServico = numeroAnterior + 1; // incrementa se mesma referência
                    //       }
                    //       // se mudou, deixa como 1
                    //     }
                    //   }


                    //   // Monta o código final
                    //   const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;

                    //   // Armazena o resultado
                    //   recebe_referencia_orcamento_valor_total = codigoServico;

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

                    //   await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_controla_registro_reserva,recebe_nome_unidade_construtiva_geral);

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
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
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

                    //       informacoes_orcamento_niveis.length = 0;

                    //       let select_nivel_orcamento = document.querySelector(
                    //         "#nivel-orcamento"
                    //       );

                    //       select_nivel_orcamento.selectedIndex = 0;

                    //       $("#descricao-nivel-orcamento").val("");

                    //       houveCliqueNaTabela = false;

                    //       linhaSelecionada = 0;

                    //       if (retorno_orcamento > 0) {

                    //         busca_orcamentos();


                    //         trata_busca_cadastramento_obra_reserva(
                    //           event,
                    //           recebe_codigo_obra_controla_registro_reserva
                    //         );

                    //         trata_busca_cadastramento_unidade_construtiva_reserva(
                    //           event,
                    //           recebe_codigo_unidade_construtiva_controla_registro_reserva
                    //         );

                    //         trata_busca_cadastramento_insumo_reserva(event);

                    //         trata_busca_cadastramento_tabela_reserva(event);

                    //         trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                    //         trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                    //         trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                    //         trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                    //           event
                    //         );

                    //         trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                    //         trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                    //         trata_busca_cadastramento_tabela_detalhes_reserva(event);

                    //         trata_busca_cadastramento_tabela_servico_reserva(event);

                    //         trata_busca_cadastramento_tabela_composicao_reserva(event);

                    //         informacoes_orcamento_niveis.length = 0;

                    //         $.ajax({
                    //           url: "http://localhost/Projeto-Controle-Engenharia/API/ControleRegistroReservaAPI.php",
                    //           type: "post",
                    //           dataType: "json",
                    //           data: {
                    //             //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                    //             valor_codigo_obra_orcamento: recebe_codigo_obra,
                    //             valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //             valor_gravacao_registros_reserva:
                    //               recebe_controle_reserva,
                    //             valor_codigo_unidade_construtiva_registro_reserva:
                    //               recebe_codigo_unidade_construtiva_controle_registro_reserva,
                    //             processo_controle_registro_reserva:
                    //               "inserir_controle_registro_reserva",
                    //             valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                    //           },
                    //           success: function (retorno_controla_registro_reserva) {
                    //             debugger;

                    //             if (retorno_controla_registro_reserva != "") {
                    //               $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                    //                 "Serviço gravado com sucesso"
                    //               );
                    //               $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                    //               $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                    //             }
                    //           },
                    //           error: function (xhr, status, error) { },
                    //         });
                    //       }
                    //     },
                    //     error: function (xhr, status, error) {

                    //     },
                    //   });
                    // }


                    // let recebe_nivel_etapa_selecionada = referencia_orcamento.substring(1,2);

                    // // Pegamos o nível da célula construtiva mais recente
                    // // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // let nivelAtual = recebe_nivel_etapa_selecionada;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   // nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
                    //   nivelAtual = referencia_orcamento;
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // recebe_referencia_orcamento_valor_total = novaEtapa;

                    // informacoes_orcamento_niveis.push(2, novaEtapa);

                    // // Logs para debug
                    // console.log("Nível atual:", nivelAtual);
                    // console.log("Nova etapa:", novaEtapa);


                    // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executaBuscaNivelOrcamentoReserva();

                    // await executaBuscaNivelEtapaOrcamentoReserva();

                    // await executaBuscaNivelInicialEtapaOrcamentoReserva();



                    // console.log(referencia_orcamento);

                    // // Pegamos o nível da célula construtiva mais recente
                    // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa1 = referencia_orcamento;
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // recebe_referencia_orcamento_valor_total = novaEtapa;

                    // informacoes_orcamento_niveis.push(2, novaEtapa);

                    // // Logs para debug
                    // console.log("Nível atual:", nivelAtual);
                    // console.log("Nova etapa:", novaEtapa);

                    // let registro_gerado_apos_selacao = Array();

                    // registro_gerado_apos_selacao.push({
                    //   nivel: 2,
                    //   referencia: recebe_referencia_orcamento_valor_total,
                    //   descricao: recebe_descricao_nivel_orcamento,
                    //   codigo_obra: recebe_codigo_obra,
                    //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //   registro_selecionado: 1,
                    //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    // });

                    // // console.log(registro_gerado_apos_selacao);

                    // // let registro_filho_reorganizado = Array();

                    // $.ajax({
                    //   url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //   type: "post",
                    //   dataType: "json",
                    //   data: {
                    //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //     valor_gravacao_registros_reserva:
                    //       recebe_controle_reserva,
                    //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //   },
                    //   success: function (retorno_orcamento) {
                    //     debugger;

                    //     console.log(retorno_orcamento);

                    //     busca_orcamentos();
                    //   },
                    //   error: function (xhr, status, error) {

                    //   },
                    // });


                    // // Se ainda não veio nada, assume um padrão (evita null)
                    // if (!nivel) nivel = "01";

                    // // Etapa deve iniciar com o nível atual
                    // let etapa = recebe_referencia_nivel_etapa_orcamento_reserva;
                    // if (!etapa || !etapa.startsWith(nivel)) {
                    //   etapa = `${nivel}.001`;
                    // }

                    // // Subetapa atual vinda da reserva
                    // let subetapa = recebe_referencia_nivel_subetapa_orcamento_reserva;

                    // // Função para extrair o número final da subetapa (último grupo)
                    // function pegarNumeroSubetapa(sub, etapaAtual) {
                    //   if (sub && sub.startsWith(etapaAtual)) {
                    //     let partes = sub.split(".");
                    //     return parseInt(partes[2]);
                    //   }
                    //   return 0;
                    // }

                    // // Pega o número atual da subetapa com base na etapa correta
                    // let numeroSubetapa = pegarNumeroSubetapa(subetapa, etapa);

                    // // Incrementa subetapa
                    // let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
                    // let novaSubetapa = `${etapa}.${novoNumero}`;

                    // // Salva os valores finais
                    // recebe_referencia_orcamento_novo_valor = novaSubetapa;
                    // recebe_referencia_orcamento_valor_total = novaSubetapa;

                    // informacoes_orcamento_niveis.push(3, novaSubetapa);

                    // // Log de conferência
                    // console.log("Nível:", nivel);
                    // console.log("Etapa:", etapa);
                    // console.log("Nova subetapa:", novaSubetapa);

                    // // recebe_referencia_orcamento_valor_total =
                    // //   recebe_nivel_etapa_subetapa_menos_ultimo_numero + recebe_numero_incrementado_subetapa;

                    // recebe_referencia_orcamento_valor_total = novaSubetapa;

                    // await executarBuscaEtapa();

                    // await executarBuscaSubEtapa();

                    // console.log(recebe_etapa_servico_orcamento);

                    // console.log(recebe_subetapa_servico_orcamento);



                    // let novaSubetapa = "";

                    // let etapaBase = recebe_etapa_servico_orcamento; // Ex: "01.001"

                    // if (!recebe_subetapa_servico_orcamento || recebe_subetapa_servico_orcamento.length === 0) {
                    //   // Nenhuma subetapa existente, começa com 001
                    //   novaSubetapa = `${etapaBase}.001`;
                    // } else {
                    //   // Subetapas existentes, encontrar a maior e incrementar
                    //   let subetapasDaEtapa = recebe_subetapa_servico_orcamento.filter(item => item.startsWith(etapaBase));

                    //   // let subetapasDaEtapa = recebe_subetapa_servico_orcamento.startsWith(etapaBase);

                    //   let ultimosNumeros = subetapasDaEtapa.map(item => {
                    //     let partes = item.split(".");
                    //     return parseInt(partes[2]); // pega a última parte numérica
                    //   });

                    //   let maiorNumero = Math.max(...ultimosNumeros);
                    //   let proximoNumero = String(maiorNumero + 1).padStart(3, '0');

                    //   novaSubetapa = `${etapaBase}.${proximoNumero}`;
                    // }

                    // console.log("Nova subetapa:", novaSubetapa);


                    // let recebe_nivel_etapa_selecionada = referencia_orcamento.substring(1,2);

                    // // Pegamos o nível da célula construtiva mais recente
                    // // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // let nivelAtual = recebe_nivel_etapa_selecionada;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   // nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
                    //   nivelAtual = referencia_orcamento;
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // recebe_referencia_orcamento_valor_total = novaEtapa;

                    // informacoes_orcamento_niveis.push(2, novaEtapa);

                    // // Logs para debug
                    // console.log("Nível atual:", nivelAtual);
                    // console.log("Nova etapa:", novaEtapa);


                    // let nivelAtual = referencia_orcamento?.split(".")[0] || "01"; // Ex: "01"

                    // // Se ainda não tiver o nível, usamos a referência completa como fallback
                    // if (!nivelAtual) {
                    //   nivelAtual = referencia_orcamento;
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento || "";                  // Ex: "01.001" ou ""
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva || ""; // Ex: "02.002" ou ""

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");

                    // // Montamos a nova referência
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;


                    // if (
                        //   recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 1 ||
                        //   recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 2 ||
                        //   recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 3 ||
                        //   recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva >= 4
                        // ) {
                        //   // Lógica de incremento baseada no nível
                        //   if (recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 1) {
                        //     recebe_nivel_referencia_incrementado =
                        //       recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva + 3;
                        //   } else if (recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 2) {
                        //     recebe_nivel_referencia_incrementado =
                        //       recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva + 2;
                        //   } else if (recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva === 3) {
                        //     recebe_nivel_referencia_incrementado =
                        //       recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva + 1;
                        //   } else {
                        //     recebe_nivel_referencia_incrementado =
                        //       recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva + 1;
                        //   }

                        // await executaBuscaNivelOrcamento();
                        // await executarBuscaEtapa();
                        // await executaBuscaNivelOrcamentoReserva();
                        // await executaBuscaNivelEtapaOrcamentoReserva();
                        // await executarBuscaSubEtapaOrcamentoReserva();

                        // novo_servico_gerado_abaixo_celula_construtiva = false;

                        // // 🔹 Extrair apenas o NÍVEL (ex: "01" de "01.002")
                        // function extrairNivel(valor) {
                        //   if (!valor) return "00";
                        //   const partes = valor.split(".");
                        //   return partes[0].padStart(2, '0');
                        // }

                        // // 🔹 Extrair apenas a ETAPA (ex: "002" de "01.002")
                        // function extrairEtapa(valor) {
                        //   if (!valor) return "000";
                        //   const partes = valor.split(".");
                        //   return partes.length > 1 ? partes[1].padStart(3, '0') : valor.padStart(3, '0');
                        // }

                        // // 🔹 Nível: maior entre as duas variáveis
                        // const nivel1 = extrairNivel(recebe_referencia_nivel_orcamento);
                        // const nivel2 = extrairNivel(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);
                        // const nivelAtual = (parseInt(nivel1) > parseInt(nivel2) ? nivel1 : nivel2);

                        // // 🔹 Etapa: maior entre as duas
                        // const etapa1 = extrairEtapa(recebe_etapa_servico_orcamento);
                        // const etapa2 = extrairEtapa(recebe_referencia_nivel_etapa_orcamento_reserva);
                        // const novaEtapa = (parseInt(etapa1) > parseInt(etapa2) ? etapa1 : etapa2);

                        // // 🔹 Subetapa
                        // const novaSubetapa = (recebe_referencia_nivel_subetapa_orcamento_reserva || "000").padStart(3, '0');

                        // // 🔹 Número do serviço (default = 1)
                        // let numeroServico = 1;
                        // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;

                        // if (referenciaAnterior) {
                        //   const partes = referenciaAnterior.split('.');

                        //   if (partes.length === 4) {
                        //     const ultimoNivel = partes[0];
                        //     const ultimaEtapa = partes[1];
                        //     const ultimaSubetapa = partes[2];
                        //     const ultimoNumero = parseInt(partes[3]);

                        //     if (
                        //       nivelAtual === ultimoNivel &&
                        //       novaEtapa === ultimaEtapa &&
                        //       novaSubetapa === ultimaSubetapa
                        //     ) {
                        //       if (!isNaN(ultimoNumero)) {
                        //         numeroServico = ultimoNumero + 1;
                        //       }
                        //     }
                        //   }
                        // }

                        // // 🔹 Monta nova referência final
                        // const novaReferencia = `${nivelAtual}.${novaEtapa}.${novaSubetapa}.${numeroServico.toString().padStart(3, '0')}`;





                        


                    // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executarBuscaSubEtapa();

                    // await executaBuscaNivelOrcamentoReserva();

                    // await executaBuscaNivelEtapaOrcamentoReserva();

                    // await executarBuscaSubEtapaOrcamentoReserva();

                    // console.log(recebe_referencia_nivel_orcamento);

                    // console.log(recebe_etapa_servico_orcamento);

                    // console.log(recebe_subetapa_servico_orcamento);

                    // let recebe_referencia_subetapa;

                    // if (recebe_referencia_nivel_subetapa_orcamento_reserva !== undefined) {
                    //   recebe_referencia_subetapa = recebe_referencia_subetapa;
                    // } else {
                    //   recebe_referencia_subetapa = recebe_subetapa_servico_orcamento;
                    // }

                    // let recebe_nova_referencia_subetapa =
                    //   recebe_referencia_nivel_orcamento + ".001.001";

                    // //antes estava
                    // // if (
                    // //   recebe_nova_referencia_subetapa ===
                    // //   referencia_orcamento
                    // // ) {
                    // //   // let recebe_ultimo_numero_referencia_orcamento =
                    // //   //   recebe_subetapa_servico_orcamento.substring(9);

                    // //   let recebe_ultimo_numero_referencia_orcamento =
                    // //     referencia_orcamento.substring(9);

                    // //   recebe_referencia_orcamento_int = parseInt(
                    // //     recebe_ultimo_numero_referencia_orcamento
                    // //   );

                    // //   recebe_referencia_orcamento_incrementado =
                    // //     recebe_referencia_orcamento_int + 1;

                    // //   // let recebe_ultimos_numeros_referencia_orcamento =
                    // //   //   recebe_subetapa_servico_orcamento.substring(0, 9);

                    // //   let recebe_ultimos_numeros_referencia_orcamento =
                    // //     referencia_orcamento.substring(0, 9);

                    // if (
                    //   recebe_nova_referencia_subetapa ===
                    //   recebe_referencia_subetapa
                    // ) {
                    //   // let recebe_ultimo_numero_referencia_orcamento =
                    //   //   recebe_subetapa_servico_orcamento.substring(9);

                    //   let recebe_ultimo_numero_referencia_orcamento =
                    //     recebe_referencia_subetapa.substring(9);

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_ultimo_numero_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   // let recebe_ultimos_numeros_referencia_orcamento =
                    //   //   recebe_subetapa_servico_orcamento.substring(0, 9);

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     recebe_referencia_subetapa.substring(0, 9);

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_ultimos_numeros_referencia_orcamento +
                    //     recebe_referencia_orcamento_incrementado;

                    //   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

                    //   console.log(recebe_referencia_orcamento_novo_valor);

                    //   informacoes_orcamento_niveis.push(
                    //     3,
                    //     recebe_referencia_orcamento_novo_valor
                    //   );

                    //   let registro_gerado_apos_selacao = Array();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: 3,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_nivel_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   // console.log(registro_gerado_apos_selacao);

                    //   $.ajax({
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       resolve();

                    //       busca_orcamentos();
                    //     },
                    //     error: function (xhr, status, error) {

                    //     },
                    //   });
                    // } else {

                    //   let recebe_referencia_subetapa;

                    //   if (recebe_referencia_nivel_subetapa_orcamento_reserva !== undefined) {
                    //     recebe_referencia_subetapa = recebe_referencia_subetapa;
                    //   } else {
                    //     recebe_referencia_subetapa = recebe_subetapa_servico_orcamento;
                    //   }

                    //   // recebe_nivel_orcamento_na_referencia_orcamento =
                    //   //   referencia_orcamento.substring(
                    //   //     9,
                    //   //     10
                    //   //   );

                    //   recebe_nivel_orcamento_na_referencia_orcamento =
                    //     recebe_referencia_subetapa.substring(
                    //       9,
                    //       10
                    //     );

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_nivel_orcamento_na_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_referencia_orcamento_incrementado;

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     referencia_orcamento.substring(
                    //       2,
                    //       6
                    //     );

                    //   let recebe_nivel_orcamento_selecionado = referencia_orcamento?.split(".")[0];

                    //   let recebe_casas_etapa_orcamento =
                    //     referencia_orcamento.substring(3, 6);

                    //   recebe_referencia_orcamento_valor_total =
                    //     recebe_nivel_orcamento_selecionado +
                    //     "." +
                    //     recebe_casas_etapa_orcamento +
                    //     ".00" +
                    //     recebe_referencia_orcamento_incrementado;

                    //   // recebe_referencia_orcamento_valor_total = recebe_referencia_nivel_orcamento +
                    //   // recebe_ultimos_numeros_referencia_orcamento + ".001";

                    //   // recebe_referencia_orcamento_valor_total =
                    //   //   recebe_referencia_nivel_orcamento +
                    //   //   recebe_referencia_orcamento_novo_valor;

                    //   informacoes_orcamento_niveis.push(
                    //     3,
                    //     recebe_referencia_orcamento_valor_total
                    //   );

                    //   console.log(recebe_ultimos_numeros_referencia_orcamento);

                    //   let registro_gerado_apos_selacao = Array();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: 3,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_nivel_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   // console.log(registro_gerado_apos_selacao);

                    //   $.ajax({
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       resolve();

                    //       busca_orcamentos();
                    //     },
                    //     error: function (xhr, status, error) {

                    //     },
                    //   });
                    // }


                    // let registro_gerado_apos_selacao = Array();

                    // recebe_referencia_orcamento_valor_total = referencia_orcamento + ".001";

                    // registro_gerado_apos_selacao.push({
                    //   nivel: 2,
                    //   referencia: recebe_referencia_orcamento_valor_total,
                    //   descricao: retorno_filhos_reorganizar[index].descricao_orcamento_reserva,
                    //   codigo_obra: recebe_codigo_obra,
                    //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //   registro_selecionado: 1,
                    //   pai_selecionado: retorno_filhos_reorganizar[index].codigo_orcamento_reserva
                    // });

                    // $.ajax({
                    //   url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //   type: "post",
                    //   dataType: "json",
                    //   data: {
                    //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //     valor_gravacao_registros_reserva:
                    //       recebe_controle_reserva,
                    //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //   },
                    //   success: function (retorno_orcamento) {
                    //     debugger;

                    //     console.log(retorno_orcamento);
                    //   },
                    //   error: function (xhr, status, error) {

                    //   },
                    // });


                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   nivelAtual = recebe_referencia_nivel_orcamento || retorno_referencia_orcamento.referencia_orcamento; // Ex: "01"
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // recebe_referencia_orcamento_valor_total = novaEtapa;

                    // Pegamos o nível da célula construtiva mais recente
                    // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   // nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
                    //   nivelAtual = referencia_orcamento?.split(".")[0] || "01"; // Ex: "01"
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;


                    // await executarBuscaEtapa();

                    // await executarBuscaSubEtapa();

                    // console.log(recebe_etapa_servico_orcamento);

                    // console.log(recebe_subetapa_servico_orcamento);



                    // let novaSubetapa = "";

                    // let etapaBase = recebe_etapa_servico_orcamento; // Ex: "01.001"

                    // if (!recebe_subetapa_servico_orcamento || recebe_subetapa_servico_orcamento.length === 0) {
                    //   // Nenhuma subetapa existente, começa com 001
                    //   novaSubetapa = `${etapaBase}.001`;
                    // } else {
                    //   // Subetapas existentes, encontrar a maior e incrementar
                    //   let subetapasDaEtapa = recebe_subetapa_servico_orcamento.filter(item => item.startsWith(etapaBase));

                    //   let ultimosNumeros = subetapasDaEtapa.map(item => {
                    //     let partes = item.split(".");
                    //     return parseInt(partes[2]); // pega a última parte numérica
                    //   });

                    //   let maiorNumero = Math.max(...ultimosNumeros);
                    //   let proximoNumero = String(maiorNumero + 1).padStart(3, '0');

                    //   novaSubetapa = `${etapaBase}.${proximoNumero}`;
                    // }

                    // console.log("Nova subetapa:", novaSubetapa);

                    // // Agora você pode usar `novaSubetapa` como quiser, salvar no banco, enviar para API, etc.

                    // recebe_referencia_orcamento_valor_total = novaSubetapa;

// async function monta_nivel_etapa_selecionado() {
                    //   return new Promise((resolve, reject) => {
                    //     $.ajax({
                    //       url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //       type: "get",
                    //       dataType: "json",
                    //       data: {
                    //         processo_orcamento: "buscar_registros_filhos_orcamento_etapa_selecionado",
                    //       },
                    //       success: async function (retorno_filhos_reorganizar) {

                    //         debugger;

                    //         console.log(retorno_filhos_reorganizar);

                    //         if (retorno_filhos_reorganizar.length > 0) {
                    //         } else {


                    //         }
                    //       },
                    //       error: function (xhr, status, error) {
                    //         console.log(reject);
                    //       },
                    //     });
                    //   });
                    // }


                    // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executarBuscaSubEtapa();

                    // console.log(recebe_referencia_nivel_orcamento);

                    // console.log(recebe_etapa_servico_orcamento);

                    // console.log(recebe_subetapa_servico_orcamento);

                    // let recebe_nova_referencia_subetapa =
                    //   referencia_orcamento + ".001.001";

                    // if (
                    //   recebe_nova_referencia_subetapa ===
                    //   referencia_orcamento
                    // ) {
                    //   let recebe_ultimo_numero_referencia_orcamento =
                    //     recebe_subetapa_servico_orcamento.substring(9);

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_ultimo_numero_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     recebe_subetapa_servico_orcamento.substring(0, 9);

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_ultimos_numeros_referencia_orcamento +
                    //     recebe_referencia_orcamento_incrementado;

                    //   console.log(recebe_referencia_orcamento_novo_valor);

                    //   informacoes_orcamento_niveis.push(
                    //     3,
                    //     recebe_referencia_orcamento_novo_valor
                    //   );
                    // } else {
                    //   recebe_nivel_orcamento_na_referencia_orcamento =
                    //     referencia_orcamento.referencia_orcamento.substring(
                    //       9,
                    //       10
                    //     );

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_nivel_orcamento_na_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_referencia_orcamento_incrementado;

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     referencia_orcamento.referencia_orcamento.substring(
                    //       2,
                    //       6
                    //     );

                    //   let recebe_casas_etapa_orcamento =
                    //     recebe_etapa_servico_orcamento.substring(3, 6);

                    //   recebe_referencia_orcamento_valor_total =
                    //     referencia_orcamento +
                    //     "." +
                    //     recebe_casas_etapa_orcamento +
                    //     ".00" +
                    //     recebe_referencia_orcamento_incrementado;

                    //   // recebe_referencia_orcamento_valor_total = recebe_referencia_nivel_orcamento +
                    //   // recebe_ultimos_numeros_referencia_orcamento + ".001";

                    //   // recebe_referencia_orcamento_valor_total =
                    //   //   recebe_referencia_nivel_orcamento +
                    //   //   recebe_referencia_orcamento_novo_valor;

                    //   // informacoes_orcamento_niveis.push(
                    //   //   3,
                    //   //   recebe_referencia_orcamento_valor_total
                    //   // );

                    //   // console.log(recebe_ultimos_numeros_referencia_orcamento);

                    //   let registro_gerado_apos_selacao = Array();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: 3,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_nivel_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   $.ajax({
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       resolve();
                    //     },
                    //     error: function (xhr, status, error) {
                    //       console.log("Erro ao inserir orcamento reserva" + error);
                    //       reject();
                    //     },
                    //   });
                    // }





                    // await executarBuscaEtapa();
                    // await executarBuscaSubEtapa();

                    // console.log("Etapa recebida:", recebe_etapa_servico_orcamento); // Ex: "01.002"
                    // console.log("Subetapa recebida:", recebe_subetapa_servico_orcamento); // Ex: "01.001.001"

                    // // Garantir que seja um array
                    // let subetapasArray = [];

                    // if (Array.isArray(recebe_subetapa_servico_orcamento)) {
                    //   subetapasArray = recebe_subetapa_servico_orcamento;
                    // } else if (typeof recebe_subetapa_servico_orcamento === 'string' && recebe_subetapa_servico_orcamento !== '') {
                    //   subetapasArray = [recebe_subetapa_servico_orcamento];
                    // } else {
                    //   subetapasArray = [];
                    // }

                    // let novaSubetapa = "";
                    // let etapaBase = recebe_etapa_servico_orcamento; // Ex: "01.002"

                    // if (subetapasArray.length === 0) {
                    //   // Nenhuma subetapa existente, começa com 001
                    //   novaSubetapa = `${etapaBase}.001`;
                    // } else {
                    //   // Encontrar a subetapa "base" correta (a última etapa principal que contém subetapas)
                    //   let blocosExistentes = subetapasArray.map(item => {
                    //     let partes = item.split(".");
                    //     return `${partes[0]}.${partes[1]}`; // Ex: "01.001"
                    //   });

                    //   // Pega o "último" bloco (ou o correto, se tiver lógica específica)
                    //   // Aqui, se quer seguir o "último bloco existente" (exemplo: "01.001"), vamos pegar o maior
                    //   let blocosUnicos = [...new Set(blocosExistentes)];
                    //   blocosUnicos.sort(); // Ordena para garantir ordem crescente

                    //   let blocoSelecionado = blocosUnicos[blocosUnicos.length - 1]; // Ex: "01.001"

                    //   // Filtrar subetapas desse bloco
                    //   let subetapasDoBloco = subetapasArray.filter(item => item.startsWith(blocoSelecionado));

                    //   let ultimosNumeros = subetapasDoBloco.map(item => {
                    //     let partes = item.split(".");
                    //     return parseInt(partes[2], 10);
                    //   });

                    //   let maiorNumero = Math.max(...ultimosNumeros);
                    //   let proximoNumero = String(maiorNumero + 1).padStart(3, '0');

                    //   novaSubetapa = `${blocoSelecionado}.${proximoNumero}`;
                    // }

                    // console.log("Nova subetapa:", novaSubetapa);

                    // // Agora você pode usar `novaSubetapa` como quiser
                    // recebe_referencia_orcamento_valor_total = novaSubetapa;


                    // if (
                  //   nivel === 1 ||
                  //   nivel === 2 ||
                  //   nivel === 3 ||
                  //   nivel >= 4
                  // ) {
                  //   if (nivel === 1) {
                  //     recebe_nivel_referencia_incrementado =
                  //       nivel + 3;
                  //   } else if (retorno_referencia_orcamento.nivel === 2) {
                  //     recebe_nivel_referencia_incrementado =
                  //       nivel + 2;
                  //   } else if (retorno_referencia_orcamento.nivel === 3) {
                  //     recebe_nivel_referencia_incrementado =
                  //       nivel + 1;
                  //   } else {
                  //     recebe_nivel_referencia_incrementado =
                  //       nivel + 1;
                  //   }

                  //   console.log(recebe_nivel_referencia_incrementado);

                  //   let recebe_referencia_orcamento_novo_valor = ".000.000.001";

                  //   let recebe_referencia_orcamento_valor_total =
                  //     referencia_orcamento +
                  //     recebe_referencia_orcamento_novo_valor;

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
                  //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                  //     // registro_colado: "",
                  //     // registro_pai_colado:"",
                  //     registro_selecionado: 1,
                  //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                  //   });

                  //   $.ajax({
                  //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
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

                  //       if (retorno_orcamento > 0) {
                  //         trata_busca_cadastramento_obra_reserva(
                  //           event,
                  //           recebe_codigo_obra_controla_registro_reserva
                  //         );

                  //         trata_busca_cadastramento_unidade_construtiva_reserva(
                  //           event,
                  //           recebe_codigo_unidade_construtiva_controla_registro_reserva
                  //         );

                  //         trata_busca_cadastramento_insumo_reserva(event);

                  //         trata_busca_cadastramento_tabela_reserva(event);

                  //         trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                  //         trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                  //         trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                  //         trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                  //           event
                  //         );

                  //         trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                  //         trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                  //         trata_busca_cadastramento_tabela_detalhes_reserva(event);

                  //         trata_busca_cadastramento_tabela_servico_reserva(event);

                  //         trata_busca_cadastramento_tabela_composicao_reserva(event);

                  //         $.ajax({
                  //           url: "http://localhost/Projeto-Controle-Engenharia/API/ControleRegistroReservaAPI.php",
                  //           type: "post",
                  //           dataType: "json",
                  //           data: {
                  //             //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                  //             valor_codigo_obra_orcamento: recebe_codigo_obra,
                  //             valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                  //             valor_gravacao_registros_reserva:
                  //               recebe_controle_reserva,
                  //             valor_codigo_unidade_construtiva_registro_reserva:
                  //               recebe_codigo_unidade_construtiva_controle_registro_reserva,
                  //             processo_controle_registro_reserva:
                  //               "inserir_controle_registro_reserva",
                  //             valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral_parametro
                  //           },
                  //           success: function (retorno_controla_registro_reserva) {
                  //             debugger;

                  //             if (retorno_controla_registro_reserva != "") {
                  //               $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                  //                 "Serviço gravado com sucesso"
                  //               );
                  //               $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                  //               $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                  //             }
                  //           },
                  //           error: function (xhr, status, error) { },
                  //         });
                  //       }
                  //     },
                  //     error: function (xhr, status, error) {

                  //     },
                  //   });
                  // }

                   // await executaBuscaNivelOrcamento();

                        // await executaBuscaNivelOrcamentoReserva();

                        // await executarBuscaEtapa();

                        // await executaBuscaNivelEtapaOrcamentoReserva();

                        // await executarBuscaSubEtapa();

                        // await executarBuscaSubEtapaOrcamentoReserva();



                        // console.log(recebe_nivel_referencia_incrementado);

                        // console.log(recebe_referencia_servico_orcamento_reserva);

                        // // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva;

                        // let nivelAtual;

                        // // if (recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.length === 15) {
                        // //   nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.substring(0, 3);
                        // // } else if (recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.length === 14) {
                        // //   nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.substring(0, 2);
                        // // } else if (recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva.length === 2) {
                        // //   nivelAtual = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;
                        // // }

                        // // if (recebe_maior_referencia_orcamento.referencia_orcamento_reserva.length === 15) {
                        // //   nivelAtual = recebe_maior_referencia_orcamento.referencia_orcamento_reserva.substring(0, 3);
                        // // } else if (recebe_maior_referencia_orcamento.referencia_orcamento_reserva.length === 14) {
                        // //   nivelAtual = recebe_maior_referencia_orcamento.referencia_orcamento_reserva.substring(0, 3);
                        // // } else if (recebe_maior_referencia_orcamento.referencia_orcamento_reserva.length === 2) {
                        // //   nivelAtual = recebe_maior_referencia_orcamento.referencia_orcamento_reserva.substring(0, 3);
                        // // } 

                        // nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                        // if (!nivelAtual) nivelAtual = "01";

                        // // 2. Referência anterior
                        // // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;
                        // let referenciaAnterior = recebe_maior_referencia_orcamento.referencia_orcamento_reserva;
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

                        // // 6. Monta subetapa corrigida
                        // const subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

                        // // // 7. Define número do serviço
                        // // let numeroServico = 1;
                        // // if (!mudouNivel && referenciaAnterior) {
                        // //   const partes = referenciaAnterior.split('.');
                        // //   const subetapaCorrigidaPartes = subetapaCorrigida.split('.');

                        // //   // Verifica se a subetapa anterior é igual à subetapaCorrigida
                        // //   if (partes.length === 4 && partes[0] === subetapaCorrigidaPartes[0] && partes[1] === subetapaCorrigidaPartes[1] && partes[2] === subetapaCorrigidaPartes[2]) {
                        // //     // Incrementa o número final
                        // //     const ultimoNumero = parseInt(partes[3]);
                        // //     if (!isNaN(ultimoNumero)) {
                        // //       numeroServico = ultimoNumero + 1;
                        // //     }
                        // //   }
                        // // }

                        // // // 8. Monta o código final
                        // // const codigoServico = `${subetapaCorrigida}.${numeroServico.toString().padStart(3, '0')}`;

                        // // // 9. Armazena
                        // // recebe_referencia_orcamento_valor_total = codigoServico;


                        // //esse daqui resolveu a incrementação ja tendo o nivel 001

                        // // // 7. Define número do serviço
                        // // let numeroServico = 1;
                        // // if (!mudouNivel && referenciaAnterior) {
                        // //   const partes = referenciaAnterior.split('.');

                        // //   // Verifica se estamos lidando com uma referência com 4 partes
                        // //   if (partes.length === 4) {
                        // //     // A referência anterior tem a estrutura '01.005.002.001', ou seja, 4 partes
                        // //     const ultimoNumero = parseInt(partes[3]);

                        // //     // Se o número final for válido, incrementa ele
                        // //     if (!isNaN(ultimoNumero)) {
                        // //       numeroServico = ultimoNumero + 1;
                        // //     }
                        // //   }
                        // // }

                        // // // 8. Monta o código final
                        // // const codigoServico = `${subetapaCorrigida}.${numeroServico.toString().padStart(3, '0')}`;

                        // // // 9. Armazena
                        // // recebe_referencia_orcamento_valor_total = codigoServico;



                        // // 7. Define número do serviço
                        // let numeroServico = 1;
                        // if (!mudouNivel && referenciaAnterior) {
                        //   const partes = referenciaAnterior.split('.');

                        //   // Verifica se estamos lidando com uma referência com 4 partes
                        //   if (partes.length === 4) {
                        //     // Caso de mudança de nível, reinicia a numeração da última parte
                        //     if (partes[0] !== nivelAtual) {
                        //       numeroServico = 1; // Reinicia o contador se o nível mudou
                        //     } else {
                        //       // Se o nível não mudou, incrementa o número final
                        //       const ultimoNumero = parseInt(partes[3]);
                        //       if (!isNaN(ultimoNumero)) {
                        //         numeroServico = ultimoNumero + 1;
                        //       }
                        //     }
                        //   }
                        // } else {
                        //   // Caso haja mudança de nível, iniciamos com 001
                        //   numeroServico = 1;
                        // }

                        // // 8. Monta o código final
                        // codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;


                        // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executarBuscaSubEtapa();

                    // console.log(recebe_referencia_nivel_orcamento);

                    // console.log(recebe_etapa_servico_orcamento);

                    // console.log(recebe_subetapa_servico_orcamento);

                    // let recebe_nova_referencia_subetapa =
                    //   referencia_orcamento + ".001.001";

                    // if (
                    //   recebe_nova_referencia_subetapa ===
                    //   recebe_subetapa_servico_orcamento
                    // ) {
                    //   let recebe_ultimo_numero_referencia_orcamento =
                    //     recebe_subetapa_servico_orcamento.substring(9);

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_ultimo_numero_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     recebe_subetapa_servico_orcamento.substring(0, 9);

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_ultimos_numeros_referencia_orcamento +
                    //     recebe_referencia_orcamento_incrementado;

                    //   console.log(recebe_referencia_orcamento_novo_valor);

                    //   recebe_referencia_orcamento_valor_total = recebe_referencia_orcamento_novo_valor;

                    //   informacoes_orcamento_niveis.push(
                    //     3,
                    //     recebe_referencia_orcamento_novo_valor
                    //   );

                    //   let registro_gerado_apos_selacao = Array();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: 3,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_nivel_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   $.ajax({
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       resolve();
                    //     },
                    //     error: function (xhr, status, error) {
                    //       console.log("Erro ao inserir orcamento reserva" + error);
                    //       reject();
                    //     },
                    //   });
                    // } else {
                    //   recebe_nivel_orcamento_na_referencia_orcamento =
                    //     recebe_subetapa_servico_orcamento.substring(
                    //       9,
                    //       10
                    //     );

                    //   recebe_referencia_orcamento_int = parseInt(
                    //     recebe_nivel_orcamento_na_referencia_orcamento
                    //   );

                    //   recebe_referencia_orcamento_incrementado =
                    //     recebe_referencia_orcamento_int + 1;

                    //   recebe_referencia_orcamento_novo_valor =
                    //     recebe_referencia_orcamento_incrementado;

                    //   let recebe_ultimos_numeros_referencia_orcamento =
                    //     referencia_orcamento.referencia_orcamento.substring(
                    //       2,
                    //       6
                    //     );

                    //   let recebe_casas_etapa_orcamento =
                    //     recebe_etapa_servico_orcamento.substring(3, 6);

                    //   recebe_referencia_orcamento_valor_total =
                    //     referencia_orcamento +
                    //     "." +
                    //     recebe_casas_etapa_orcamento +
                    //     ".00" +
                    //     recebe_referencia_orcamento_incrementado;

                    //   let registro_gerado_apos_selacao = Array();

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: 3,
                    //     referencia: recebe_referencia_orcamento_valor_total,
                    //     descricao: recebe_descricao_nivel_orcamento,
                    //     codigo_obra: recebe_codigo_obra,
                    //     nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //     registro_selecionado: 1,
                    //     pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    //   });

                    //   $.ajax({
                    //     url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //     type: "post",
                    //     dataType: "json",
                    //     data: {
                    //       valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       valor_gravacao_registros_reserva:
                    //         recebe_controle_reserva,
                    //       processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //       valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //     },
                    //     success: function (retorno_orcamento) {
                    //       debugger;

                    //       console.log(retorno_orcamento);

                    //       resolve();
                    //     },
                    //     error: function (xhr, status, error) {
                    //       console.log("Erro ao inserir orcamento reserva" + error);
                    //       reject();
                    //     },
                    //   });

                    //   // recebe_referencia_orcamento_valor_total = recebe_referencia_nivel_orcamento +
                    //   // recebe_ultimos_numeros_referencia_orcamento + ".001";

                    //   // recebe_referencia_orcamento_valor_total =
                    //   //   recebe_referencia_nivel_orcamento +
                    //   //   recebe_referencia_orcamento_novo_valor;

                    //   // informacoes_orcamento_niveis.push(
                    //   //   3,
                    //   //   recebe_referencia_orcamento_valor_total
                    //   // );

                    //   // console.log(recebe_ultimos_numeros_referencia_orcamento);
                    // }


                    //o codigo abaixo estava sendo utilizado

                    // Pegamos o nível da célula construtiva mais recente
                    // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   // nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
                    //   nivelAtual = referencia_orcamento;
                    // }

                    // // Pegamos as etapas relacionadas ao nível atual
                    // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // function pegarNumero(etapa, nivel) {
                    //   if (etapa && etapa.startsWith(nivel)) {
                    //     let partes = etapa.split(".");
                    //     return parseInt(partes[1]);
                    //   }
                    //   return 0;
                    // }

                    // // Pegamos o maior número de etapa baseado no nível atual
                    // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // let maiorNumero = Math.max(numero1, numero2);
                    // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // Salvamos os novos valores
                    // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // recebe_referencia_orcamento_valor_total = novaEtapa;

                    // informacoes_orcamento_niveis.push(2, novaEtapa);

                    // // Logs para debug
                    // console.log("Nível atual:", nivelAtual);
                    // console.log("Nova etapa:", novaEtapa);

                    // let registro_gerado_apos_selacao = Array();

                    // registro_gerado_apos_selacao.push({
                    //   nivel: 2,
                    //   referencia: recebe_referencia_orcamento_valor_total,
                    //   descricao: recebe_descricao_nivel_orcamento,
                    //   codigo_obra: recebe_codigo_obra,
                    //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //   registro_selecionado: 1,
                    //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    // });

                    // $.ajax({
                    //   url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //   type: "post",
                    //   dataType: "json",
                    //   data: {
                    //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //     valor_gravacao_registros_reserva:
                    //       recebe_controle_reserva,
                    //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //   },
                    //   success: function (retorno_orcamento) {
                    //     debugger;

                    //     console.log(retorno_orcamento);

                    //     resolve();

                    //     busca_orcamentos();
                    //   },
                    //   error: function (xhr, status, error) {
                    //     console.log("Erro ao inserir orcamento reserva" + error);
                    //     reject();
                    //   },
                    // });



                    // let verifica_numeracao_referencia_orcamento =
                    //   referencia_orcamento.substring(1);

                    // let valor_inicial_referencia_orcamento = 1;

                    // recebe_referencia_orcamento_int = parseInt(
                    //   verifica_numeracao_referencia_orcamento
                    // );

                    // recebe_referencia_orcamento_novo_valor =
                    //   "00" + valor_inicial_referencia_orcamento;

                    // // if(recebe_referencia_orcamento_novo_valor === "001")
                    // // {
                    // //   let recebe_ultima_numeracao_referencia_etapa = recebe_referencia_orcamento_novo_valor.substring(2);
                    // //   let recebe_numeracao_inteira = parseInt(recebe_ultima_numeracao_referencia_etapa);
                    // //   let recebe_numeracao_referencia_incrementada = recebe_numeracao_inteira + 1;
                    // //   recebe_referencia_orcamento_novo_valor = "00" + recebe_numeracao_referencia_incrementada;
                    // // }

                    // recebe_referencia_orcamento_valor_total =
                    //   "0" +
                    //   retorno_referencia_orcamento.nivel_orcamento +
                    //   "." +
                    //   recebe_referencia_orcamento_novo_valor;

                    // let registro_gerado_apos_selacao = Array();

                    // registro_gerado_apos_selacao.push({
                    //   nivel: 1,
                    //   referencia: recebe_referencia_orcamento_valor_total,
                    //   descricao: recebe_descricao_nivel_orcamento,
                    //   codigo_obra: recebe_codigo_obra,
                    //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                    //   registro_selecionado: 1,
                    //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    // });

                    // $.ajax({
                    //   url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                    //   type: "post",
                    //   dataType: "json",
                    //   data: {
                    //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //     valor_gravacao_registros_reserva:
                    //       recebe_controle_reserva,
                    //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                    //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                    //   },
                    //   success: function (retorno_orcamento) {
                    //     debugger;

                    //     console.log(retorno_orcamento);

                    //     resolve();
                    //   },
                    //   error: function (xhr, status, error) {
                    //     console.log("Erro ao inserir orcamento reserva" + error);
                    //     reject();
                    //   },
                    // });


                    // let recebe_referencia_orcamento_inicial = referencia_orcamento + ".000.000.001";

                      // let recebe_referencia_orcamento_novo_valor = ".000.000.001";

                      // let recebe_referencia_orcamento_valor_total =
                      //   referencia_orcamento +
                      //   recebe_referencia_orcamento_novo_valor;

                      // let registro_gerado_apos_selacao = Array();

                      // let recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                      // let recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                      // let recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                      // let recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                      // const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, ''); // Remove tudo que não for número
                      // console.log(apenasNumeros); // Saída: 2222222222

                      // const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.'));
                      // console.log(preco_unitario_orcamento_com_decimal); // Saída: 222222.2222 (número tipo float)

                      // let recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                      // // let recebe_preco_total_orcamento = recebe_preco_total_orcamento_servico;
                      // let recebe_codigo_servico_orcamento = $("#codigo-servico-orcamento-obra").val();

                      // recebe_codigo_obra_controla_registro_reserva = $("#numero-obra").val();

                      // registro_gerado_apos_selacao.push({
                      //   nivel: recebe_nivel_referencia_incrementado,
                      //   referencia: recebe_referencia_orcamento_valor_total,
                      //   descricao: recebe_descricao_orcamento_servico,
                      //   quantidade: recebe_quantidade_orcamento,
                      //   unidade: recebe_sigla_unidade_orcamento,
                      //   preco_unitario: apenasNumeros,
                      //   preco_total: recebe_preco_total_orcamento_servico,
                      //   codigo_servico: recebe_codigo_servico_orcamento,
                      //   codigo_obra: recebe_codigo_obra,
                      //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral_parametro,
                      //   // registro_colado: "",
                      //   // registro_pai_colado:"",
                      //   registro_selecionado: 1,
                      //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                      // });

                      // $.ajax({
                      //   url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
                      //   type: "post",
                      //   dataType: "json",
                      //   data: {
                      //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                      //     valor_gravacao_registros_reserva:
                      //       recebe_controle_reserva,
                      //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                      //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                      //   },
                      //   success: async function (retorno_orcamento) {
                      //     debugger;

                      //     console.log(retorno_orcamento);

                      //     if (retorno_orcamento > 0) {
                      //       trata_busca_cadastramento_obra_reserva(
                      //         event,
                      //         recebe_codigo_obra_controla_registro_reserva
                      //       );

                      //       trata_busca_cadastramento_unidade_construtiva_reserva(
                      //         event,
                      //         recebe_codigo_unidade_construtiva_controla_registro_reserva
                      //       );

                      //       trata_busca_cadastramento_insumo_reserva(event);

                      //       trata_busca_cadastramento_tabela_reserva(event);

                      //       trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                      //       trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                      //       trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                      //       trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                      //         event
                      //       );

                      //       trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                      //       trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                      //       trata_busca_cadastramento_tabela_detalhes_reserva(event);

                      //       trata_busca_cadastramento_tabela_servico_reserva(event);

                      //       trata_busca_cadastramento_tabela_composicao_reserva(event);

                      //       $.ajax({
                      //         url: "http://localhost/Projeto-Controle-Engenharia/API/ControleRegistroReservaAPI.php",
                      //         type: "post",
                      //         dataType: "json",
                      //         data: {
                      //           //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                      //           valor_codigo_obra_orcamento: recebe_codigo_obra,
                      //           valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                      //           valor_gravacao_registros_reserva:
                      //             recebe_controle_reserva,
                      //           valor_codigo_unidade_construtiva_registro_reserva:
                      //             recebe_codigo_unidade_construtiva_controle_registro_reserva,
                      //           processo_controle_registro_reserva:
                      //             "inserir_controle_registro_reserva",
                      //           valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral_parametro
                      //         },
                      //         success: function (retorno_controla_registro_reserva) {
                      //           debugger;

                      //           if (retorno_controla_registro_reserva != "") {
                      //             $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                      //               "Serviço gravado com sucesso"
                      //             );
                      //             $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                      //             $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);
                      //           }
                      //         },
                      //         error: function (xhr, status, error) { },
                      //       });
                      //     }
                      //   },
                      //   error: function (xhr, status, error) {

                      //   },
                      // });