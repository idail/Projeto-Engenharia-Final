let recebe_nivel_orcamento_incrementado;
                    await executaBuscaNivelOrcamento();
                    await executarBuscaEtapa();
                    await executarBuscaSubEtapa();
                    await executarBuscaSubEtapaOrcamentoReserva();
                    await executaBuscaNivelOrcamentoReserva();

                    // Executa a busca inicial
                    await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);


                    console.log(recebe_referencia_nivel_orcamento);
                    console.log(recebe_etapa_servico_orcamento);
                    console.log(recebe_subetapa_servico_orcamento);
                    console.log(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);
                    console.log(recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva);

                    console.log(recebe_nivel_anterior_servico_etapa_selecionado);

                    if (recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva >= 4) {
                      // Usa a referencia_orcamento diretamente e adiciona .001
                      let novaReferencia = `${referencia_orcamento}.001`;

                      await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                      console.log(recebe_registros_abaixo_etapa_selecionado);

                      // function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                      //   if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                      //   const [grupo, etapa] = referenciaBase.split('.'); // "01", "001"

                      //   const servicosDiretosDaEtapa = arrayServicos.filter(item => {
                      //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                      //     const partes = item.referencia_orcamento_reserva.split('.');

                      //     return (
                      //       partes.length === 4 &&          // serviço
                      //       partes[0] === grupo &&          // 01
                      //       partes[1] === etapa &&          // 001
                      //       partes[2] === '000'             // 🔥 SOMENTE serviço direto da etapa
                      //     );
                      //   });

                      //   if (servicosDiretosDaEtapa.length === 0) return null;

                      //   // Ordena pelo último nível (xxx)
                      //   servicosDiretosDaEtapa.sort((a, b) => {
                      //     const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                      //     const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                      //     return numA - numB;
                      //   });

                      //   const ultimoServico = servicosDiretosDaEtapa[servicosDiretosDaEtapa.length - 1];

                      //   return {
                      //     nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                      //     referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                      //   };
                      // }

                      function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                        if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                        const partesBase = referenciaBase.split('.');

                        // 🔒 garante subetapa (01.002.001)
                        if (partesBase.length < 3) return null;

                        const [grupo, etapa, subetapa] = partesBase;

                        const servicosDiretosDaSubetapa = arrayServicos.filter(item => {
                          if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                          const partes = item.referencia_orcamento_reserva.split('.');

                          return (
                            partes.length === 4 &&      // serviço
                            partes[0] === grupo &&      // 01
                            partes[1] === etapa &&      // 002
                            partes[2] === subetapa      // 🔥 001 (subetapa atual)
                          );
                        });

                        if (servicosDiretosDaSubetapa.length === 0) return null;

                        // 🔹 Ordena pelo número do serviço (xxx)
                        servicosDiretosDaSubetapa.sort((a, b) => {
                          const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                          const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                          return numA - numB;
                        });

                        const ultimoServico =
                          servicosDiretosDaSubetapa[servicosDiretosDaSubetapa.length - 1];

                        return {
                          nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                          referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                        };
                      }




                      // ----------------------------------------------
                      // Função: encontra serviços posteriores (ou do mesmo ramo) para possível reajuste
                      // ----------------------------------------------
                      function encontrarServicosPosteriores(lista, ramoSelecionado) {
                        function normalizarRamo(ramo) {
                          let partes = ramo.split('.');
                          while (partes.length < 3) partes.push('000');
                          return partes.slice(0, 3).join('.');
                        }

                        function referenciaParaNumero(ref) {
                          // converte "02.001.001" -> "002001001" -> número para comparar
                          return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                        }

                        const ramoBase = normalizarRamo(ramoSelecionado);
                        const baseNum = referenciaParaNumero(ramoBase);

                        return lista.filter(item => {
                          if (typeof item.referencia_orcamento_reserva !== 'string') return false;
                          const partes = item.referencia_orcamento_reserva.split('.');
                          if (partes.length !== 4) return false; // queremos só serviços (4 blocos)
                          const ref3Blocos = partes.slice(0, 3).join('.');
                          const refNum = referenciaParaNumero(ref3Blocos);
                          return refNum >= baseNum; // mesmo ramo ou posteriores
                        });
                      }

                      // usa as funções acima
                      let resultado = obterInfoPorPrefixo(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);
                      servicosPosteriores = encontrarServicosPosteriores(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);


                      // Incremento de nível (mantido caso precise usar em outra lógica)
                      // if (
                      //   !recebe_nivel_anterior_servico_etapa_selecionado ||
                      //   recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva === undefined
                      // ) {
                      //   recebe_nivel_orcamento_incrementado = 4;
                      // } else {
                      //   recebe_nivel_orcamento_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;
                      // }

                      // Salva a nova referência
                      // let recebe_referencia_orcamento_valor_total = novaReferencia;
                      // let codigoServico = novaReferencia;

                      // console.log("Nova referência gerada:", codigoServico);

                      ordenar_por_referencia_servicos_abaixo =
                        servicosPosteriores.sort((a, b) => {
                          const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                          const partesB = b.referencia_orcamento_reserva.split('.').map(Number);

                          for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                            const valA = partesA[i] || 0;
                            const valB = partesB[i] || 0;
                            if (valA !== valB) return valA - valB;
                          }
                          return 0;
                        });

                      console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);

                      let ultimoServicoNivel;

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
                      //   // existe serviço(s) na subetapa (via busca direta)
                      //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                      // } else {
                      //   // 🔹 NÃO há serviços diretos retornados → procurar manualmente

                      //   const prefixoSubetapa = referencia_orcamento; // ex: "01.002.001"

                      //   // 🔍 filtra apenas serviços FILHOS da subetapa clicada
                      //   const servicosFilhosDaSubetapa = (recebe_registros_abaixo_etapa_selecionado || [])
                      //     .filter(item => {
                      //       if (
                      //         typeof item.referencia_orcamento_reserva !== 'string' ||
                      //         !Number.isFinite(Number(item.nivel_orcamento_reserva))
                      //       ) {
                      //         return false;
                      //       }

                      //       // deve começar com "01.002.001."
                      //       return item.referencia_orcamento_reserva.startsWith(
                      //         `${prefixoSubetapa}.`
                      //       );
                      //     });

                      //   if (servicosFilhosDaSubetapa.length > 0) {
                      //     // 🔹 pega o serviço com MAIOR número (.xxx)
                      //     servicosFilhosDaSubetapa.sort((a, b) => {
                      //       const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                      //       const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                      //       return numA - numB;
                      //     });

                      //     const ultimoServicoFilho =
                      //       servicosFilhosDaSubetapa[servicosFilhosDaSubetapa.length - 1];

                      //     ultimoServicoNivel = Number(
                      //       ultimoServicoFilho.nivel_orcamento_reserva
                      //     );

                      //   } else if (
                      //     recebe_nivel_anterior_servico_etapa_selecionado &&
                      //     Number.isFinite(
                      //       Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                      //     )
                      //   ) {
                      //     // 🔹 fallback intermediário: nível do serviço anterior
                      //     ultimoServicoNivel = Number(
                      //       recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                      //     );

                      //   } else {
                      //     // 🔹 fallback absoluto
                      //     ultimoServicoNivel = 3;
                      //   }
                      // }

                      if (resultado) {
                        // existe serviço(s) na subetapa: usa o nível do último
                        ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                      } else {
                        // 🔹 estamos tratando ETAPA (ex: 01.002)

                        if (
                          recebe_nivel_anterior_servico_etapa_selecionado &&
                          Number.isFinite(
                            Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                          )
                        ) {
                          // usa o nível da própria etapa selecionada
                          ultimoServicoNivel = Number(
                            recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                          );
                        } else {
                          // fallback mínimo e seguro (não deveria ocorrer)
                          ultimoServicoNivel = 3; // para gerar o 4
                        }
                      }


                      // let recebe_nivel_referencia_incrementado;
                      // nível do novo serviço
                      recebe_nivel_orcamento_incrementado = Number(ultimoServicoNivel) + 1;

                      console.log("Último serviço (subetapa):", resultado);
                      console.log("Último serviço nível usado para cálculo:", ultimoServicoNivel);
                      console.log("Novo nível incrementado:", recebe_nivel_orcamento_incrementado);


                      // -------------------------------
                      // MONTA A NOVA REFERÊNCIA (.001, .002 ou .00N conforme o caso)
                      // -------------------------------
                      // const referenciaAtual = referencia_orcamento || null;
                      // const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                      // // pega a última referência (se houver) somente para calcular o sufixo
                      // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;
                      // const prefixoUltimo = ultimaReferenciaServico ? ultimaReferenciaServico.split('.').slice(0, 3).join('.') : '';

                      // let numeroServico = 1;
                      // if (ultimaReferenciaServico && prefixoUltimo === prefixoAtual) {
                      //   const partes = ultimaReferenciaServico.split('.');
                      //   const numeroUltimo = parseInt(partes[3], 10);
                      //   numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                      // } else {
                      //   // se não há ultimo na subetapa, começamos em 1 ( .001 )
                      //   numeroServico = 1;
                      // }

                      // const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                      // console.log("Nova referência do serviço:", codigoServico);

                      // -------------------------------
                      // MONTA A NOVA REFERÊNCIA (ETAPA)
                      // -------------------------------
                      // const referenciaAtual = referencia_orcamento || null;

                      // const prefixoAtual = referenciaAtual;

                      // const [grupoAtual, etapaAtual] = referenciaAtual
                      //   ? referenciaAtual.split('.')
                      //   : [];

                      // let numeroServico = 1;

                      // // resultado deve vir da função que busca o ÚLTIMO SERVIÇO DIRETO DA ETAPA
                      // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                      // if (ultimaReferenciaServico) {
                      //   const partes = ultimaReferenciaServico.split('.');

                      //   const pertenceEtapa =
                      //     partes[0] === grupoAtual &&
                      //     partes[1] === etapaAtual &&
                      //     partes[2] === '000'; // 🔥 serviço direto da etapa

                      //   if (pertenceEtapa) {
                      //     const ultimoNumero = parseInt(partes[3], 10);
                      //     if (!isNaN(ultimoNumero)) {
                      //       numeroServico = ultimoNumero + 1;
                      //     }
                      //   }
                      // }
                      // // ⚠️ NÃO precisa de else!
                      // // Se não entrou no if → numeroServico já é 1 (caso da etapa sem serviço)

                      // const codigoServico = `${grupoAtual}.${etapaAtual}.000.${numeroServico
                      //   .toString()
                      //   .padStart(3, '0')}`;

                      const referenciaAtual = referencia_orcamento || null;

                      const partesReferencia = referenciaAtual
                        ? referenciaAtual.split('.')
                        : [];

                      const grupoAtual = partesReferencia[0] ?? null;
                      const etapaAtual = partesReferencia[1] ?? null;
                      const subetapaAtual = partesReferencia[2] ?? '000'; // 🔥 agora respeita subetapa

                      let numeroServico = 1;

                      // último serviço encontrado (da subetapa)
                      const ultimaReferenciaServico =
                        resultado?.referencia_orcamento_reserva ?? null;

                      if (ultimaReferenciaServico) {
                        const partes = ultimaReferenciaServico.split('.');

                        const pertenceSubetapa =
                          partes[0] === grupoAtual &&
                          partes[1] === etapaAtual &&
                          partes[2] === subetapaAtual; // 🔥 subetapa correta

                        if (pertenceSubetapa) {
                          const ultimoNumero = parseInt(partes[3], 10);
                          if (!isNaN(ultimoNumero)) {
                            numeroServico = ultimoNumero + 1;
                          }
                        }
                      }

                      const codigoServico = `${grupoAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
                        .toString()
                        .padStart(3, '0')}`;


                      console.log("Nova referência do serviço:", codigoServico);


                      // armazena resultado para ser enviado
                      recebe_referencia_orcamento_valor_total = codigoServico;


                      // Armazena o resultado
                      recebe_referencia_orcamento_valor_total = codigoServico;

                      let registro_gerado_apos_selacao = Array();

                      let recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                      let recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                      let recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                      let recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                      const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, ''); // Remove tudo que não for número
                      console.log(apenasNumeros); // Saída: 2222222222

                      const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.'));
                      console.log(preco_unitario_orcamento_com_decimal); // Saída: 222222.2222 (número tipo float)

                      let recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                      // let recebe_preco_total_orcamento = recebe_preco_total_orcamento_servico;
                      let recebe_codigo_servico_orcamento = $("#codigo-servico-orcamento-obra").val();

                      recebe_codigo_obra_controla_registro_reserva = $("#numero-obra").val();

                      // await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

                      registro_gerado_apos_selacao.push({
                        nivel: recebe_nivel_orcamento_incrementado,
                        referencia: recebe_referencia_orcamento_valor_total,
                        descricao: recebe_descricao_orcamento_servico,
                        quantidade: recebe_quantidade_orcamento,
                        unidade: recebe_sigla_unidade_orcamento,
                        preco_unitario: apenasNumeros,
                        preco_total: recebe_preco_total_orcamento_servico,
                        codigo_servico: recebe_codigo_servico_orcamento,
                        codigo_obra: recebe_codigo_obra,
                        nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                        // registro_colado: "",
                        // registro_pai_colado:"",
                        registro_selecionado: 1,
                        pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                      });





                      if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                        let registros_servicos_abaixo_selecionado_reorganizados = [];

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

                        const prefixoAtualComparacao = referenciaAtual; // "01.002.001"

                        ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                          debugger;
                          const partes = servico.referencia_orcamento_reserva.split('.');

                          if (partes.length !== 4) return;

                          // 🔹 prefixo completo do serviço (grupo.etapa.subetapa)
                          const prefixoServicoSubetapa = `${partes[0]}.${partes[1]}.${partes[2]}`;

                          // 🔥 ignora APENAS serviços filhos da subetapa atual
                          const ehServicoFilhoDaSubetapa =
                            prefixoServicoSubetapa === prefixoAtualComparacao;

                          if (ehServicoFilhoDaSubetapa) return;

                          // 🔹 compara pela referência COMPLETA
                          if (
                            servico.referencia_orcamento_reserva >
                            `${prefixoAtualComparacao}.000`
                          ) {
                            registros_servicos_abaixo_selecionado_reorganizados.push({
                              novo_nivel_servico_atualizado_abaixo_selecionado:
                                Number(servico.nivel_orcamento_reserva) + 1,

                              referencia_servico_atualizado_abaixo_selecionado:
                                servico.referencia_orcamento_reserva,

                              codigo_servico_atualizado_abaixo_selecionado:
                                servico.codigo_orcamento_reserva
                            });
                          }
                        });




                        // for (let index = 0; index < recebe_registros_abaixo_etapa_selecionado.length; index++) {
                        //   // pré-incremento correto
                        //   let recebe_incremento_servico_reorganizado = ++recebe_nivel_orcamento_incrementado;

                        //   registros_servicos_abaixo_selecionado_reorganizados.push({
                        //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                        //     referencia_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].referencia_orcamento_reserva,
                        //     codigo_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].codigo_orcamento_reserva
                        //   });
                        // }

                        $.ajax({
                          url: "../../API/OrcamentoAPI.php",
                          type: 'POST',
                          dataType: "json",
                          data: {
                            processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                            valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                          },
                          success: function (retorno) {
                            console.log(retorno);
                          },
                          error: function (xhr, status, error) {
                            console.log("Falha ao atualizar registros:" + error);
                          },
                        });
                      }

                      $.ajax({
                        url: "../../API/OrcamentoAPI.php",
                        type: "post",
                        dataType: "json",
                        data: {
                          valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                          valor_gravacao_registros_reserva:
                            recebe_controle_reserva,
                          processo_orcamento: "inserir_orcamento_apos_selecionado",
                          valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                        },
                        success: async function (retorno_orcamento) {
                          debugger;

                          busca_orcamentos();

                          $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                          const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                          mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                          mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                          console.log(retorno_orcamento);

                          informacoes_orcamento_niveis.length = 0;

                          let select_nivel_orcamento = document.querySelector(
                            "#nivel-orcamento"
                          );

                          select_nivel_orcamento.selectedIndex = 0;

                          $("#descricao-nivel-orcamento").val("");

                          houveCliqueNaTabela = false;

                          linhaSelecionada = 0;

                          // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                          function formatarTotais(valor) {
                            if (isNaN(valor)) return "";
                            let numero = parseFloat(valor).toFixed(2); // 2 casas
                            let partes = numero.split(".");
                            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            return "R$ " + partes.join(",");
                          }

                          let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                          let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                          $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));

                          if (retorno_orcamento > 0) {

                            //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                            // trata_busca_cadastramento_obra_reserva(
                            //   event,
                            //   recebe_codigo_obra_controla_registro_reserva
                            // );

                            // trata_busca_cadastramento_unidade_construtiva_reserva(
                            //   event,
                            //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                            // );

                            // trata_busca_cadastramento_insumo_reserva(event);

                            // trata_busca_cadastramento_tabela_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                            // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                            //   event
                            // );

                            // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                            // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                            // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                            // trata_busca_cadastramento_tabela_servico_reserva(event);

                            // trata_busca_cadastramento_tabela_composicao_reserva(event);

                            informacoes_orcamento_niveis.length = 0;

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

                            //     if (retorno_controla_registro_reserva != "") {
                            //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //         "Serviço gravado com sucesso"
                            //       );
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                            //       busca_orcamentos();
                            //     }
                            //   },
                            //   error: function (xhr, status, error) { },
                            // });
                          }
                        },
                        error: function (xhr, status, error) {
                          $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                            "Falha ao gravar serviço:" + error
                          );
                          $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                          $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                        },
                      });


                    } else {

                      // Usa a referencia_orcamento diretamente e adiciona .001
                      let novaReferencia = `${referencia_orcamento}.001`;

                      await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                      console.log(recebe_registros_abaixo_etapa_selecionado);

                      // function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                      //   if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                      //   const [grupo, etapa] = referenciaBase.split('.'); // "01", "001"

                      //   const servicosDiretosDaEtapa = arrayServicos.filter(item => {
                      //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                      //     const partes = item.referencia_orcamento_reserva.split('.');

                      //     return (
                      //       partes.length === 4 &&          // serviço
                      //       partes[0] === grupo &&          // 01
                      //       partes[1] === etapa &&          // 001
                      //       partes[2] === '000'             // 🔥 SOMENTE serviço direto da etapa
                      //     );
                      //   });

                      //   if (servicosDiretosDaEtapa.length === 0) return null;

                      //   // Ordena pelo último nível (xxx)
                      //   servicosDiretosDaEtapa.sort((a, b) => {
                      //     const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                      //     const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                      //     return numA - numB;
                      //   });

                      //   const ultimoServico = servicosDiretosDaEtapa[servicosDiretosDaEtapa.length - 1];

                      //   return {
                      //     nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                      //     referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                      //   };
                      // }

                      function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                        if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                        const partesBase = referenciaBase.split('.');

                        // 🔒 garante subetapa (01.002.001)
                        if (partesBase.length < 3) return null;

                        const [grupo, etapa, subetapa] = partesBase;

                        const servicosDiretosDaSubetapa = arrayServicos.filter(item => {
                          if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                          const partes = item.referencia_orcamento_reserva.split('.');

                          return (
                            partes.length === 4 &&      // serviço
                            partes[0] === grupo &&      // 01
                            partes[1] === etapa &&      // 002
                            partes[2] === subetapa      // 🔥 001 (subetapa atual)
                          );
                        });

                        if (servicosDiretosDaSubetapa.length === 0) return null;

                        // 🔹 Ordena pelo número do serviço (xxx)
                        servicosDiretosDaSubetapa.sort((a, b) => {
                          const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                          const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                          return numA - numB;
                        });

                        const ultimoServico =
                          servicosDiretosDaSubetapa[servicosDiretosDaSubetapa.length - 1];

                        return {
                          nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                          referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                        };
                      }




                      // ----------------------------------------------
                      // Função: encontra serviços posteriores (ou do mesmo ramo) para possível reajuste
                      // ----------------------------------------------
                      function encontrarServicosPosteriores(lista, ramoSelecionado) {
                        function normalizarRamo(ramo) {
                          let partes = ramo.split('.');
                          while (partes.length < 3) partes.push('000');
                          return partes.slice(0, 3).join('.');
                        }

                        function referenciaParaNumero(ref) {
                          // converte "02.001.001" -> "002001001" -> número para comparar
                          return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                        }

                        const ramoBase = normalizarRamo(ramoSelecionado);
                        const baseNum = referenciaParaNumero(ramoBase);

                        return lista.filter(item => {
                          if (typeof item.referencia_orcamento_reserva !== 'string') return false;
                          const partes = item.referencia_orcamento_reserva.split('.');
                          if (partes.length !== 4) return false; // queremos só serviços (4 blocos)
                          const ref3Blocos = partes.slice(0, 3).join('.');
                          const refNum = referenciaParaNumero(ref3Blocos);
                          return refNum >= baseNum; // mesmo ramo ou posteriores
                        });
                      }

                      // usa as funções acima
                      let resultado = obterInfoPorPrefixo(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);
                      servicosPosteriores = encontrarServicosPosteriores(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);


                      // Incremento de nível (mantido caso precise usar em outra lógica)
                      // if (
                      //   !recebe_nivel_anterior_servico_etapa_selecionado ||
                      //   recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva === undefined
                      // ) {
                      //   recebe_nivel_orcamento_incrementado = 4;
                      // } else {
                      //   recebe_nivel_orcamento_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;
                      // }

                      // Salva a nova referência
                      // let recebe_referencia_orcamento_valor_total = novaReferencia;
                      // let codigoServico = novaReferencia;

                      // console.log("Nova referência gerada:", codigoServico);

                      ordenar_por_referencia_servicos_abaixo =
                        servicosPosteriores.sort((a, b) => {
                          const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                          const partesB = b.referencia_orcamento_reserva.split('.').map(Number);

                          for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                            const valA = partesA[i] || 0;
                            const valB = partesB[i] || 0;
                            if (valA !== valB) return valA - valB;
                          }
                          return 0;
                        });

                      console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);

                      let ultimoServicoNivel;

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
                      //   // existe serviço(s) na subetapa (via busca direta)
                      //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                      // } else {
                      //   // 🔹 NÃO há serviços diretos retornados → procurar manualmente

                      //   const prefixoSubetapa = referencia_orcamento; // ex: "01.002.001"

                      //   // 🔍 filtra apenas serviços FILHOS da subetapa clicada
                      //   const servicosFilhosDaSubetapa = (recebe_registros_abaixo_etapa_selecionado || [])
                      //     .filter(item => {
                      //       if (
                      //         typeof item.referencia_orcamento_reserva !== 'string' ||
                      //         !Number.isFinite(Number(item.nivel_orcamento_reserva))
                      //       ) {
                      //         return false;
                      //       }

                      //       // deve começar com "01.002.001."
                      //       return item.referencia_orcamento_reserva.startsWith(
                      //         `${prefixoSubetapa}.`
                      //       );
                      //     });

                      //   if (servicosFilhosDaSubetapa.length > 0) {
                      //     // 🔹 pega o serviço com MAIOR número (.xxx)
                      //     servicosFilhosDaSubetapa.sort((a, b) => {
                      //       const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                      //       const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                      //       return numA - numB;
                      //     });

                      //     const ultimoServicoFilho =
                      //       servicosFilhosDaSubetapa[servicosFilhosDaSubetapa.length - 1];

                      //     ultimoServicoNivel = Number(
                      //       ultimoServicoFilho.nivel_orcamento_reserva
                      //     );

                      //   } else if (
                      //     recebe_nivel_anterior_servico_etapa_selecionado &&
                      //     Number.isFinite(
                      //       Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                      //     )
                      //   ) {
                      //     // 🔹 fallback intermediário: nível do serviço anterior
                      //     ultimoServicoNivel = Number(
                      //       recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                      //     );

                      //   } else {
                      //     // 🔹 fallback absoluto
                      //     ultimoServicoNivel = 3;
                      //   }
                      // }

                      if (resultado) {
                        // existe serviço(s) na subetapa: usa o nível do último
                        ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                      } else {
                        // 🔹 estamos tratando ETAPA (ex: 01.002)

                        if (
                          recebe_nivel_anterior_servico_etapa_selecionado &&
                          Number.isFinite(
                            Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                          )
                        ) {
                          // usa o nível da própria etapa selecionada
                          ultimoServicoNivel = Number(
                            recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                          );
                        } else {
                          // fallback mínimo e seguro (não deveria ocorrer)
                          ultimoServicoNivel = 3; // para gerar o 4
                        }
                      }


                      // let recebe_nivel_referencia_incrementado;
                      // nível do novo serviço
                      recebe_nivel_orcamento_incrementado = Number(ultimoServicoNivel) + 1;

                      console.log("Último serviço (subetapa):", resultado);
                      console.log("Último serviço nível usado para cálculo:", ultimoServicoNivel);
                      console.log("Novo nível incrementado:", recebe_nivel_orcamento_incrementado);


                      // -------------------------------
                      // MONTA A NOVA REFERÊNCIA (.001, .002 ou .00N conforme o caso)
                      // -------------------------------
                      // const referenciaAtual = referencia_orcamento || null;
                      // const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                      // // pega a última referência (se houver) somente para calcular o sufixo
                      // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;
                      // const prefixoUltimo = ultimaReferenciaServico ? ultimaReferenciaServico.split('.').slice(0, 3).join('.') : '';

                      // let numeroServico = 1;
                      // if (ultimaReferenciaServico && prefixoUltimo === prefixoAtual) {
                      //   const partes = ultimaReferenciaServico.split('.');
                      //   const numeroUltimo = parseInt(partes[3], 10);
                      //   numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                      // } else {
                      //   // se não há ultimo na subetapa, começamos em 1 ( .001 )
                      //   numeroServico = 1;
                      // }

                      // const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                      // console.log("Nova referência do serviço:", codigoServico);

                      // -------------------------------
                      // MONTA A NOVA REFERÊNCIA (ETAPA)
                      // -------------------------------
                      // const referenciaAtual = referencia_orcamento || null;

                      // const prefixoAtual = referenciaAtual;

                      // const [grupoAtual, etapaAtual] = referenciaAtual
                      //   ? referenciaAtual.split('.')
                      //   : [];

                      // let numeroServico = 1;

                      // // resultado deve vir da função que busca o ÚLTIMO SERVIÇO DIRETO DA ETAPA
                      // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                      // if (ultimaReferenciaServico) {
                      //   const partes = ultimaReferenciaServico.split('.');

                      //   const pertenceEtapa =
                      //     partes[0] === grupoAtual &&
                      //     partes[1] === etapaAtual &&
                      //     partes[2] === '000'; // 🔥 serviço direto da etapa

                      //   if (pertenceEtapa) {
                      //     const ultimoNumero = parseInt(partes[3], 10);
                      //     if (!isNaN(ultimoNumero)) {
                      //       numeroServico = ultimoNumero + 1;
                      //     }
                      //   }
                      // }
                      // // ⚠️ NÃO precisa de else!
                      // // Se não entrou no if → numeroServico já é 1 (caso da etapa sem serviço)

                      // const codigoServico = `${grupoAtual}.${etapaAtual}.000.${numeroServico
                      //   .toString()
                      //   .padStart(3, '0')}`;

                      const referenciaAtual = referencia_orcamento || null;

                      const partesReferencia = referenciaAtual
                        ? referenciaAtual.split('.')
                        : [];

                      const grupoAtual = partesReferencia[0] ?? null;
                      const etapaAtual = partesReferencia[1] ?? null;
                      const subetapaAtual = partesReferencia[2] ?? '000'; // 🔥 agora respeita subetapa

                      let numeroServico = 1;

                      // último serviço encontrado (da subetapa)
                      const ultimaReferenciaServico =
                        resultado?.referencia_orcamento_reserva ?? null;

                      if (ultimaReferenciaServico) {
                        const partes = ultimaReferenciaServico.split('.');

                        const pertenceSubetapa =
                          partes[0] === grupoAtual &&
                          partes[1] === etapaAtual &&
                          partes[2] === subetapaAtual; // 🔥 subetapa correta

                        if (pertenceSubetapa) {
                          const ultimoNumero = parseInt(partes[3], 10);
                          if (!isNaN(ultimoNumero)) {
                            numeroServico = ultimoNumero + 1;
                          }
                        }
                      }

                      const codigoServico = `${grupoAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
                        .toString()
                        .padStart(3, '0')}`;


                      console.log("Nova referência do serviço:", codigoServico);


                      // armazena resultado para ser enviado
                      recebe_referencia_orcamento_valor_total = codigoServico;


                      // Armazena o resultado
                      recebe_referencia_orcamento_valor_total = codigoServico;

                      let registro_gerado_apos_selacao = Array();

                      let recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                      let recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                      let recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                      let recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                      const apenasNumeros = recebe_preco_unitario_orcamento.replace(/\D/g, ''); // Remove tudo que não for número
                      console.log(apenasNumeros); // Saída: 2222222222

                      const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.'));
                      console.log(preco_unitario_orcamento_com_decimal); // Saída: 222222.2222 (número tipo float)

                      let recebe_preco_total_orcamento_servico = recebe_quantidade_orcamento * preco_unitario_orcamento_com_decimal;

                      // let recebe_preco_total_orcamento = recebe_preco_total_orcamento_servico;
                      let recebe_codigo_servico_orcamento = $("#codigo-servico-orcamento-obra").val();

                      recebe_codigo_obra_controla_registro_reserva = $("#numero-obra").val();

                      // await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

                      registro_gerado_apos_selacao.push({
                        nivel: recebe_nivel_orcamento_incrementado,
                        referencia: recebe_referencia_orcamento_valor_total,
                        descricao: recebe_descricao_orcamento_servico,
                        quantidade: recebe_quantidade_orcamento,
                        unidade: recebe_sigla_unidade_orcamento,
                        preco_unitario: apenasNumeros,
                        preco_total: recebe_preco_total_orcamento_servico,
                        codigo_servico: recebe_codigo_servico_orcamento,
                        codigo_obra: recebe_codigo_obra,
                        nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                        // registro_colado: "",
                        // registro_pai_colado:"",
                        registro_selecionado: 1,
                        pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                      });





                      if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                        let registros_servicos_abaixo_selecionado_reorganizados = [];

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

                        const prefixoAtualComparacao = referenciaAtual; // "01.002.001"

                        ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                          debugger;
                          const partes = servico.referencia_orcamento_reserva.split('.');

                          if (partes.length !== 4) return;

                          // 🔹 prefixo completo do serviço (grupo.etapa.subetapa)
                          const prefixoServicoSubetapa = `${partes[0]}.${partes[1]}.${partes[2]}`;

                          // 🔥 ignora APENAS serviços filhos da subetapa atual
                          const ehServicoFilhoDaSubetapa =
                            prefixoServicoSubetapa === prefixoAtualComparacao;

                          if (ehServicoFilhoDaSubetapa) return;

                          // 🔹 compara pela referência COMPLETA
                          if (
                            servico.referencia_orcamento_reserva >
                            `${prefixoAtualComparacao}.000`
                          ) {
                            registros_servicos_abaixo_selecionado_reorganizados.push({
                              novo_nivel_servico_atualizado_abaixo_selecionado:
                                Number(servico.nivel_orcamento_reserva) + 1,

                              referencia_servico_atualizado_abaixo_selecionado:
                                servico.referencia_orcamento_reserva,

                              codigo_servico_atualizado_abaixo_selecionado:
                                servico.codigo_orcamento_reserva
                            });
                          }
                        });




                        // for (let index = 0; index < recebe_registros_abaixo_etapa_selecionado.length; index++) {
                        //   // pré-incremento correto
                        //   let recebe_incremento_servico_reorganizado = ++recebe_nivel_orcamento_incrementado;

                        //   registros_servicos_abaixo_selecionado_reorganizados.push({
                        //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                        //     referencia_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].referencia_orcamento_reserva,
                        //     codigo_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].codigo_orcamento_reserva
                        //   });
                        // }

                        $.ajax({
                          url: "../../API/OrcamentoAPI.php",
                          type: 'POST',
                          dataType: "json",
                          data: {
                            processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                            valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                          },
                          success: function (retorno) {
                            console.log(retorno);
                          },
                          error: function (xhr, status, error) {
                            console.log("Falha ao atualizar registros:" + error);
                          },
                        });
                      }

                      $.ajax({
                        url: "../../API/OrcamentoAPI.php",
                        type: "post",
                        dataType: "json",
                        data: {
                          valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                          valor_gravacao_registros_reserva:
                            recebe_controle_reserva,
                          processo_orcamento: "inserir_orcamento_apos_selecionado",
                          valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                        },
                        success: async function (retorno_orcamento) {
                          debugger;

                          busca_orcamentos();

                          $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                          const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                          mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                          mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                          console.log(retorno_orcamento);

                          informacoes_orcamento_niveis.length = 0;

                          let select_nivel_orcamento = document.querySelector(
                            "#nivel-orcamento"
                          );

                          select_nivel_orcamento.selectedIndex = 0;

                          $("#descricao-nivel-orcamento").val("");

                          houveCliqueNaTabela = false;

                          linhaSelecionada = 0;

                          // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                          function formatarTotais(valor) {
                            if (isNaN(valor)) return "";
                            let numero = parseFloat(valor).toFixed(2); // 2 casas
                            let partes = numero.split(".");
                            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            return "R$ " + partes.join(",");
                          }

                          let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                          let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                          $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));

                          if (retorno_orcamento > 0) {

                            //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                            // trata_busca_cadastramento_obra_reserva(
                            //   event,
                            //   recebe_codigo_obra_controla_registro_reserva
                            // );

                            // trata_busca_cadastramento_unidade_construtiva_reserva(
                            //   event,
                            //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                            // );

                            // trata_busca_cadastramento_insumo_reserva(event);

                            // trata_busca_cadastramento_tabela_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                            // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                            // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                            //   event
                            // );

                            // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                            // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                            // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                            // trata_busca_cadastramento_tabela_servico_reserva(event);

                            // trata_busca_cadastramento_tabela_composicao_reserva(event);

                            informacoes_orcamento_niveis.length = 0;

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

                            //     if (retorno_controla_registro_reserva != "") {
                            //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                            //         "Serviço gravado com sucesso"
                            //       );
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                            //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                            //       busca_orcamentos();
                            //     }
                            //   },
                            //   error: function (xhr, status, error) { },
                            // });
                          }
                        },
                        error: function (xhr, status, error) {
                          $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                            "Falha ao gravar serviço:" + error
                          );
                          $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                          $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                        },
                      });

                    }



                    // let recebe_nivel_orcamento_incrementado;
                    // await executaBuscaNivelOrcamento();
                    // await executarBuscaEtapa();
                    // await executarBuscaSubEtapa();
                    // await executarBuscaSubEtapaOrcamentoReserva();
                    // await executaBuscaNivelOrcamentoReserva();

                    // // Executa a busca inicial
                    // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    // await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);

                    // if (recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva >= 4) {


                    //   console.log(recebe_referencia_nivel_orcamento);
                    //   console.log(recebe_etapa_servico_orcamento);
                    //   console.log(recebe_subetapa_servico_orcamento);
                    //   console.log(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);
                    //   console.log(recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva);

                    //   console.log(recebe_nivel_anterior_servico_etapa_selecionado);

                    //   // Usa a referencia_orcamento diretamente e adiciona .001
                    //   let novaReferencia = `${referencia_orcamento}.001`;

                    //   await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                    //   console.log(recebe_registros_abaixo_etapa_selecionado);

                    //   // function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                    //   //   if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                    //   //   const [grupo, etapa] = referenciaBase.split('.'); // "01", "001"

                    //   //   const servicosDiretosDaEtapa = arrayServicos.filter(item => {
                    //   //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //   //     const partes = item.referencia_orcamento_reserva.split('.');

                    //   //     return (
                    //   //       partes.length === 4 &&          // serviço
                    //   //       partes[0] === grupo &&          // 01
                    //   //       partes[1] === etapa &&          // 001
                    //   //       partes[2] === '000'             // 🔥 SOMENTE serviço direto da etapa
                    //   //     );
                    //   //   });

                    //   //   if (servicosDiretosDaEtapa.length === 0) return null;

                    //   //   // Ordena pelo último nível (xxx)
                    //   //   servicosDiretosDaEtapa.sort((a, b) => {
                    //   //     const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                    //   //     const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                    //   //     return numA - numB;
                    //   //   });

                    //   //   const ultimoServico = servicosDiretosDaEtapa[servicosDiretosDaEtapa.length - 1];

                    //   //   return {
                    //   //     nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                    //   //     referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                    //   //   };
                    //   // }

                    //   function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                    //     if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                    //     const partesBase = referenciaBase.split('.');

                    //     // 🔒 garante subetapa (01.002.001)
                    //     if (partesBase.length < 3) return null;

                    //     const [grupo, etapa, subetapa] = partesBase;

                    //     const servicosDiretosDaSubetapa = arrayServicos.filter(item => {
                    //       if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                    //       const partes = item.referencia_orcamento_reserva.split('.');

                    //       return (
                    //         partes.length === 4 &&      // serviço
                    //         partes[0] === grupo &&      // 01
                    //         partes[1] === etapa &&      // 002
                    //         partes[2] === subetapa      // 🔥 001 (subetapa atual)
                    //       );
                    //     });

                    //     if (servicosDiretosDaSubetapa.length === 0) return null;

                    //     // 🔹 Ordena pelo número do serviço (xxx)
                    //     servicosDiretosDaSubetapa.sort((a, b) => {
                    //       const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                    //       const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                    //       return numA - numB;
                    //     });

                    //     const ultimoServico =
                    //       servicosDiretosDaSubetapa[servicosDiretosDaSubetapa.length - 1];

                    //     return {
                    //       nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                    //       referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                    //     };
                    //   }




                    //   // ----------------------------------------------
                    //   // Função: encontra serviços posteriores (ou do mesmo ramo) para possível reajuste
                    //   // ----------------------------------------------
                    //   function encontrarServicosPosteriores(lista, ramoSelecionado) {
                    //     function normalizarRamo(ramo) {
                    //       let partes = ramo.split('.');
                    //       while (partes.length < 3) partes.push('000');
                    //       return partes.slice(0, 3).join('.');
                    //     }

                    //     function referenciaParaNumero(ref) {
                    //       // converte "02.001.001" -> "002001001" -> número para comparar
                    //       return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                    //     }

                    //     const ramoBase = normalizarRamo(ramoSelecionado);
                    //     const baseNum = referenciaParaNumero(ramoBase);

                    //     return lista.filter(item => {
                    //       if (typeof item.referencia_orcamento_reserva !== 'string') return false;
                    //       const partes = item.referencia_orcamento_reserva.split('.');
                    //       if (partes.length !== 4) return false; // queremos só serviços (4 blocos)
                    //       const ref3Blocos = partes.slice(0, 3).join('.');
                    //       const refNum = referenciaParaNumero(ref3Blocos);
                    //       return refNum >= baseNum; // mesmo ramo ou posteriores
                    //     });
                    //   }

                    //   // usa as funções acima
                    //   let resultado = obterInfoPorPrefixo(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);
                    //   servicosPosteriores = encontrarServicosPosteriores(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);


                    //   // Incremento de nível (mantido caso precise usar em outra lógica)
                    //   // if (
                    //   //   !recebe_nivel_anterior_servico_etapa_selecionado ||
                    //   //   recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva === undefined
                    //   // ) {
                    //   //   recebe_nivel_orcamento_incrementado = 4;
                    //   // } else {
                    //   //   recebe_nivel_orcamento_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;
                    //   // }

                    //   // Salva a nova referência
                    //   // let recebe_referencia_orcamento_valor_total = novaReferencia;
                    //   // let codigoServico = novaReferencia;

                    //   // console.log("Nova referência gerada:", codigoServico);

                    //   ordenar_por_referencia_servicos_abaixo =
                    //     servicosPosteriores.sort((a, b) => {
                    //       const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                    //       const partesB = b.referencia_orcamento_reserva.split('.').map(Number);

                    //       for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                    //         const valA = partesA[i] || 0;
                    //         const valB = partesB[i] || 0;
                    //         if (valA !== valB) return valA - valB;
                    //       }
                    //       return 0;
                    //     });

                    //   console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);

                    //   let ultimoServicoNivel;

                    //   // if (resultado) {
                    //   //   // existe serviço(s) na subetapa: usa o nível do último
                    //   //   ultimoServicoNivel = resultado.nivel_orcamento_reserva;
                    //   // } else {
                    //   //   // não há serviços na subetapa:
                    //   //   // -> procura o maior nível global em recebe_servicos_abaixo_selecionado
                    //   //   const niveisExistentes = (recebe_servicos_abaixo_selecionado || [])
                    //   //     .filter(item => Number.isFinite(Number(item.nivel_orcamento_reserva)))
                    //   //     .map(item => Number(item.nivel_orcamento_reserva));

                    //   //   if (niveisExistentes.length > 0) {
                    //   //     const maiorNivelGlobal = Math.max(...niveisExistentes);
                    //   //     ultimoServicoNivel = maiorNivelGlobal;
                    //   //   } else {
                    //   //     // não existe nenhum serviço no sistema: começar do 3 para gerar 4
                    //   //     ultimoServicoNivel = 3;
                    //   //   }
                    //   // }


                    //   // if (resultado) {
                    //   //   // existe serviço(s) na subetapa (via busca direta)
                    //   //   ultimoServicoNivel = Number(resultado.nivel_orcamento_reserva);

                    //   // } else {
                    //   //   // 🔹 NÃO há serviços diretos retornados → procurar manualmente

                    //   //   const prefixoSubetapa = referencia_orcamento; // ex: "01.002.001"

                    //   //   // 🔍 filtra apenas serviços FILHOS da subetapa clicada
                    //   //   const servicosFilhosDaSubetapa = (recebe_registros_abaixo_etapa_selecionado || [])
                    //   //     .filter(item => {
                    //   //       if (
                    //   //         typeof item.referencia_orcamento_reserva !== 'string' ||
                    //   //         !Number.isFinite(Number(item.nivel_orcamento_reserva))
                    //   //       ) {
                    //   //         return false;
                    //   //       }

                    //   //       // deve começar com "01.002.001."
                    //   //       return item.referencia_orcamento_reserva.startsWith(
                    //   //         `${prefixoSubetapa}.`
                    //   //       );
                    //   //     });

                    //   //   if (servicosFilhosDaSubetapa.length > 0) {
                    //   //     // 🔹 pega o serviço com MAIOR número (.xxx)
                    //   //     servicosFilhosDaSubetapa.sort((a, b) => {
                    //   //       const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                    //   //       const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                    //   //       return numA - numB;
                    //   //     });

                    //   //     const ultimoServicoFilho =
                    //   //       servicosFilhosDaSubetapa[servicosFilhosDaSubetapa.length - 1];

                    //   //     ultimoServicoNivel = Number(
                    //   //       ultimoServicoFilho.nivel_orcamento_reserva
                    //   //     );

                    //   //   } else if (
                    //   //     recebe_nivel_anterior_servico_etapa_selecionado &&
                    //   //     Number.isFinite(
                    //   //       Number(recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva)
                    //   //     )
                    //   //   ) {
                    //   //     // 🔹 fallback intermediário: nível do serviço anterior
                    //   //     ultimoServicoNivel = Number(
                    //   //       recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva
                    //   //     );

                    //   //   } else {
                    //   //     // 🔹 fallback absoluto
                    //   //     ultimoServicoNivel = 3;
                    //   //   }
                    //   // }

                    //   // // let recebe_nivel_referencia_incrementado;
                    //   // // nível do novo serviço
                    //   // recebe_nivel_orcamento_incrementado = Number(ultimoServicoNivel) + 1;

                    //   console.log("Último serviço (subetapa):", resultado);
                    //   console.log("Último serviço nível usado para cálculo:", ultimoServicoNivel);
                    //   console.log("Novo nível incrementado:", recebe_nivel_orcamento_incrementado);


                    //   // -------------------------------
                    //   // MONTA A NOVA REFERÊNCIA (.001, .002 ou .00N conforme o caso)
                    //   // -------------------------------
                    //   // const referenciaAtual = referencia_orcamento || null;
                    //   // const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                    //   // // pega a última referência (se houver) somente para calcular o sufixo
                    //   // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;
                    //   // const prefixoUltimo = ultimaReferenciaServico ? ultimaReferenciaServico.split('.').slice(0, 3).join('.') : '';

                    //   // let numeroServico = 1;
                    //   // if (ultimaReferenciaServico && prefixoUltimo === prefixoAtual) {
                    //   //   const partes = ultimaReferenciaServico.split('.');
                    //   //   const numeroUltimo = parseInt(partes[3], 10);
                    //   //   numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                    //   // } else {
                    //   //   // se não há ultimo na subetapa, começamos em 1 ( .001 )
                    //   //   numeroServico = 1;
                    //   // }

                    //   // const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                    //   // console.log("Nova referência do serviço:", codigoServico);

                    //   // -------------------------------
                    //   // MONTA A NOVA REFERÊNCIA (ETAPA)
                    //   // -------------------------------
                    //   // const referenciaAtual = referencia_orcamento || null;

                    //   // const prefixoAtual = referenciaAtual;

                    //   // const [grupoAtual, etapaAtual] = referenciaAtual
                    //   //   ? referenciaAtual.split('.')
                    //   //   : [];

                    //   // let numeroServico = 1;

                    //   // // resultado deve vir da função que busca o ÚLTIMO SERVIÇO DIRETO DA ETAPA
                    //   // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                    //   // if (ultimaReferenciaServico) {
                    //   //   const partes = ultimaReferenciaServico.split('.');

                    //   //   const pertenceEtapa =
                    //   //     partes[0] === grupoAtual &&
                    //   //     partes[1] === etapaAtual &&
                    //   //     partes[2] === '000'; // 🔥 serviço direto da etapa

                    //   //   if (pertenceEtapa) {
                    //   //     const ultimoNumero = parseInt(partes[3], 10);
                    //   //     if (!isNaN(ultimoNumero)) {
                    //   //       numeroServico = ultimoNumero + 1;
                    //   //     }
                    //   //   }
                    //   // }
                    //   // // ⚠️ NÃO precisa de else!
                    //   // // Se não entrou no if → numeroServico já é 1 (caso da etapa sem serviço)

                    //   // const codigoServico = `${grupoAtual}.${etapaAtual}.000.${numeroServico
                    //   //   .toString()
                    //   //   .padStart(3, '0')}`;

                    //   const referenciaAtual = referencia_orcamento || null;

                    //   const partesReferencia = referenciaAtual
                    //     ? referenciaAtual.split('.')
                    //     : [];

                    //   const grupoAtual = partesReferencia[0] ?? null;
                    //   const etapaAtual = partesReferencia[1] ?? null;
                    //   const subetapaAtual = partesReferencia[2] ?? '000'; // 🔥 agora respeita subetapa

                    //   let numeroServico = 1;

                    //   // último serviço encontrado (da subetapa)
                    //   const ultimaReferenciaServico =
                    //     resultado?.referencia_orcamento_reserva ?? null;

                    //   if (ultimaReferenciaServico) {
                    //     const partes = ultimaReferenciaServico.split('.');

                    //     const pertenceSubetapa =
                    //       partes[0] === grupoAtual &&
                    //       partes[1] === etapaAtual &&
                    //       partes[2] === subetapaAtual; // 🔥 subetapa correta

                    //     if (pertenceSubetapa) {
                    //       const ultimoNumero = parseInt(partes[3], 10);
                    //       if (!isNaN(ultimoNumero)) {
                    //         numeroServico = ultimoNumero + 1;
                    //       }
                    //     }
                    //   }

                    //   const codigoServico = `${grupoAtual}.${etapaAtual}.${subetapaAtual}.${numeroServico
                    //     .toString()
                    //     .padStart(3, '0')}`;


                    //   console.log("Nova referência do serviço:", codigoServico);


                    //   // armazena resultado para ser enviado
                    //   recebe_referencia_orcamento_valor_total = codigoServico;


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

                    //   // await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

                    //   registro_gerado_apos_selacao.push({
                    //     nivel: recebe_nivel_orcamento_incrementado,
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





                    //   if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //     let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //     // const prefixoAtualComparacao = referenciaAtual; // "01.001"

                    //     // ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                    //     //   debugger;
                    //     //   const partes = servico.referencia_orcamento_reserva.split('.');

                    //     //   const prefixoServicoEtapa = `${partes[0]}.${partes[1]}`;

                    //     //   const ehServicoDiretoDaEtapa =
                    //     //     prefixoServicoEtapa === prefixoAtualComparacao &&
                    //     //     partes[2] === '000';

                    //     //   // 🔹 ignora APENAS serviços diretos da etapa
                    //     //   if (ehServicoDiretoDaEtapa) return;

                    //     //   // 🔹 compara pela referência COMPLETA
                    //     //   if (servico.referencia_orcamento_reserva > `${prefixoAtualComparacao}.000.000`) {
                    //     //     registros_servicos_abaixo_selecionado_reorganizados.push({
                    //     //       novo_nivel_servico_atualizado_abaixo_selecionado:
                    //     //         Number(servico.nivel_orcamento_reserva) + 1,

                    //     //       referencia_servico_atualizado_abaixo_selecionado:
                    //     //         servico.referencia_orcamento_reserva,

                    //     //       codigo_servico_atualizado_abaixo_selecionado:
                    //     //         servico.codigo_orcamento_reserva
                    //     //     });
                    //     //   }
                    //     // });

                    //     const prefixoAtualComparacao = referenciaAtual; // "01.002.001"

                    //     ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                    //       debugger;
                    //       const partes = servico.referencia_orcamento_reserva.split('.');

                    //       if (partes.length !== 4) return;

                    //       // 🔹 prefixo completo do serviço (grupo.etapa.subetapa)
                    //       const prefixoServicoSubetapa = `${partes[0]}.${partes[1]}.${partes[2]}`;

                    //       // 🔥 ignora APENAS serviços filhos da subetapa atual
                    //       const ehServicoFilhoDaSubetapa =
                    //         prefixoServicoSubetapa === prefixoAtualComparacao;

                    //       if (ehServicoFilhoDaSubetapa) return;

                    //       // 🔹 compara pela referência COMPLETA
                    //       if (
                    //         servico.referencia_orcamento_reserva >
                    //         `${prefixoAtualComparacao}.000`
                    //       ) {
                    //         registros_servicos_abaixo_selecionado_reorganizados.push({
                    //           novo_nivel_servico_atualizado_abaixo_selecionado:
                    //             Number(servico.nivel_orcamento_reserva) + 1,

                    //           referencia_servico_atualizado_abaixo_selecionado:
                    //             servico.referencia_orcamento_reserva,

                    //           codigo_servico_atualizado_abaixo_selecionado:
                    //             servico.codigo_orcamento_reserva
                    //         });
                    //       }
                    //     });




                    //     // for (let index = 0; index < recebe_registros_abaixo_etapa_selecionado.length; index++) {
                    //     //   // pré-incremento correto
                    //     //   let recebe_incremento_servico_reorganizado = ++recebe_nivel_orcamento_incrementado;

                    //     //   registros_servicos_abaixo_selecionado_reorganizados.push({
                    //     //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //     //     referencia_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].referencia_orcamento_reserva,
                    //     //     codigo_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].codigo_orcamento_reserva
                    //     //   });
                    //     // }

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
                    //         console.log("Falha ao atualizar registros:" + error);
                    //       },
                    //     });
                    //   }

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

                    //       busca_orcamentos();

                    //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                    //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //       console.log(retorno_orcamento);

                    //       informacoes_orcamento_niveis.length = 0;

                    //       let select_nivel_orcamento = document.querySelector(
                    //         "#nivel-orcamento"
                    //       );

                    //       select_nivel_orcamento.selectedIndex = 0;

                    //       $("#descricao-nivel-orcamento").val("");

                    //       houveCliqueNaTabela = false;

                    //       linhaSelecionada = 0;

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

                    //       if (retorno_orcamento > 0) {

                    //         //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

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

                    //         //       busca_orcamentos();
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