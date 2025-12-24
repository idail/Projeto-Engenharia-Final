// if (resultado) {
                        //   // existe serviço(s) na subetapa: usa o nível do último
                        //   ultimoServicoNivel = resultado.nivel_orcamento_reserva;
                        // } else {
                        //   // não há serviços na subetapa:
                        //   // -> procura o maior nível global em recebe_servicos_abaixo_selecionado
                        //   const niveisExistentes = (recebe_servicos_abaixo_selecionado || [])
                        //     .filter(item => Number.isFinite(Number(item.nivel_orcamento_reserva)))
                        //     .map(item => Number(item.nivel_orcamento_reserva));

                        //   if (niveisExistentes.length > 0) {
                        //     const maiorNivelGlobal = Math.max(...niveisExistentes);
                        //     ultimoServicoNivel = maiorNivelGlobal;
                        //   } else {
                        //     // não existe nenhum serviço no sistema: começar do 3 para gerar 4
                        //     ultimoServicoNivel = 3;
                        //   }
                        // }

                        // if (resultado) {
                        //   // existe serviço(s) no contexto atual: usa o nível do último
                        //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);
                        // } else {
                        //   // ❗ NÃO existe serviço ainda nesse contexto
                        //   // regra: iniciar do 3 para gerar o primeiro serviço com nível 4
                        //   ultimoServicoNivel = 3;
                        // }



                        // if (resultado) {
                        //   // existe serviço(s) no mesmo ramo
                        //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                        // } else if (
                        //   recebe_nivel_orcamento_geracao_servico_celula_construtiva &&
                        //   Number.isFinite(
                        //     Number(recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva)
                        //   )
                        // ) {
                        //   // ❗ NÃO existe serviço nesse ramo,
                        //   // mas inserção NÃO é direta na célula → continua nível global
                        //   ultimoServicoNivel = Number(
                        //     recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva
                        //   );

                        // } else {
                        //   // ❗ Inserção direta em uma célula construtiva (01, 02, 03, 04...)
                        //   // Reinicia o nível local
                        //   ultimoServicoNivel = 3;
                        // }


                        // -------------------------------
                        // DEFINE SE É CÉLULA CONSTRUTIVA DIRETA
                        // -------------------------------
                        // const ehCelulaConstrutivaDireta =
                        //   typeof referencia_orcamento === 'string' &&
                        //   !referencia_orcamento.includes('.');

                        // // -------------------------------
                        // // DEFINE O ÚLTIMO NÍVEL PARA CÁLCULO
                        // // -------------------------------
                        // // let ultimoServicoNivel;

                        // if (resultado) {
                        //   // ✔ Já existe serviço no mesmo ramo
                        //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                        // } else if (ehCelulaConstrutivaDireta) {
                        //   // ✔ Inserção direta na célula construtiva (01, 02...)
                        //   // começa do 3 para gerar nível 4
                        //   ultimoServicoNivel = 3;

                        // } else if (
                        //   recebe_nivel_orcamento_geracao_servico_celula_construtiva &&
                        //   Number.isFinite(
                        //     Number(recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva)
                        //   )
                        // ) {
                        //   // ✔ Etapa ou subetapa → continua nível global
                        //   ultimoServicoNivel = Number(
                        //     recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva
                        //   );

                        // } else {
                        //   // fallback seguro
                        //   ultimoServicoNivel = 3;
                        // }

                        // // incremento final
                        // recebe_nivel_orcamento_incrementado = ultimoServicoNivel + 1;

                        // let ultimoServicoNivel;


                        // let recebe_nivel_referencia_incrementado;

                    // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    // await executaBuscaNivelOrcamentoGeracaoServicoCelulaConstrutiva();

                    // console.log(recebe_nivel_orcamento_geracao_servico_celula_construtiva);

                    // if (
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 1 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 2 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 3 ||
                    //   recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva >= 4
                    // ) {
                    //   if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 1) {
                    //     recebe_nivel_referencia_incrementado =
                    //       recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 3;
                    //   } else if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 2) {
                    //     recebe_nivel_referencia_incrementado =
                    //       recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 2;
                    //   } else if (recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva === 3) {
                    //     recebe_nivel_referencia_incrementado =
                    //       recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 1;
                    //   } else {
                    //     recebe_nivel_referencia_incrementado =
                    //       recebe_nivel_orcamento_geracao_servico_celula_construtiva.nivel_orcamento_reserva + 1;
                    //   }

                    //   await executaBuscaNivelOrcamento();

                    //   await executaBuscaNivelOrcamentoReserva();

                    //   await executarBuscaEtapa();

                    //   await executaBuscaNivelEtapaOrcamentoReserva();

                    //   await executarBuscaSubEtapa();

                    //   await executarBuscaSubEtapaOrcamentoReserva();



                    //   console.log(recebe_nivel_referencia_incrementado);

                    //   console.log(recebe_referencia_servico_orcamento_reserva);

                    //   // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva;

                    //   let nivelAtual = referencia_orcamento;

                    //   if (!nivelAtual) nivelAtual = "01";

                    //   // 2. Referência anterior
                    //   const referenciaAnterior = recebe_referencia_servico_orcamento_reserva.referencia_orcamento_reserva;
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

                    //   // 5. Define etapa/subetapa com base nas regras
                    //   if (etapaValida) {
                    //     etapaAtual = etapaRecebida.split('.')[1]; // só o número
                    //   }
                    //   if (subetapaValida) {
                    //     subetapaAtual = subetapaRecebida.split('.')[2]; // só o número
                    //   }

                    //   // 6. Monta subetapa corrigida
                    //   const subetapaCorrigida = `${nivelAtual}.${etapaAtual}.${subetapaAtual}`;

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
                    //   const codigoServico = `${nivelAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico.toString().padStart(3, '0')}`;

                    //   // 9. Armazena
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

                    //   await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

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

                    //       if (retorno_orcamento > 0) {

                    //         // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                    //         function formatarTotais(valor) {
                    //           if (isNaN(valor)) return "";
                    //           let numero = parseFloat(valor).toFixed(2); // 2 casas
                    //           let partes = numero.split(".");
                    //           partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    //           return "R$ " + partes.join(",");
                    //         }

                    //         let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                    //         let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                    //         $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));


                    //         busca_orcamentos();

                    //         // $("#corpo-mensagem-servico-orcamento-cadastrado").html("Serviço gravado com sucesso");

                    //         // const mensagem = $("#exibi-mensagem-servico-orcamento-cadastrado");

                    //         // mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //         // mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //         $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravado com sucesso");

                    //         const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //         mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //         mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //         houveCliqueNaTabela = false;

                    //         informacoes_orcamento_niveis.length = 0;

                    //         let select_nivel_orcamento = document.querySelector(
                    //           "#nivel-orcamento"
                    //         );

                    //         select_nivel_orcamento.selectedIndex = 0;

                    //         $("#descricao-nivel-orcamento").val("");

                    //         linhaSelecionada = 0;

                    //         //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA, SE NECESSARIO DESCOMENTAR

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

                    //         // informacoes_orcamento_niveis.length = 0;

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
                    //         //     valor_nome_unidade_construtiva_registro_reserva: recebe_nome_unidade_construtiva_geral_parametro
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