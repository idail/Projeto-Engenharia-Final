async function monta_nivel_etapa() {
                      debugger;
                      let recebe_nivel_referencia_incrementado;

                      await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                      await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);

                      if (recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva >= 4) {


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

                        // Usa a referencia_orcamento diretamente e adiciona .001
                        let novaReferencia = `${referencia_orcamento}.000.001`;

                        await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                        console.log(recebe_registros_abaixo_etapa_selecionado);

                        function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                          if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                          const [grupo, etapa] = referenciaBase.split('.'); // "01", "001"

                          const servicosDiretosDaEtapa = arrayServicos.filter(item => {
                            if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                            const partes = item.referencia_orcamento_reserva.split('.');

                            return (
                              partes.length === 4 &&          // serviço
                              partes[0] === grupo &&          // 01
                              partes[1] === etapa &&          // 001
                              partes[2] === '000'             // 🔥 SOMENTE serviço direto da etapa
                            );
                          });

                          if (servicosDiretosDaEtapa.length === 0) return null;

                          // Ordena pelo último nível (xxx)
                          servicosDiretosDaEtapa.sort((a, b) => {
                            const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                            const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                            return numA - numB;
                          });

                          const ultimoServico = servicosDiretosDaEtapa[servicosDiretosDaEtapa.length - 1];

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
                        // // let recebe_nivel_referencia_incrementado;
                        // // nível do novo serviço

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
                        const referenciaAtual = referencia_orcamento || null;

                        const prefixoAtual = referenciaAtual;

                        const [grupoAtual, etapaAtual] = referenciaAtual
                          ? referenciaAtual.split('.')
                          : [];

                        let numeroServico = 1;

                        // resultado deve vir da função que busca o ÚLTIMO SERVIÇO DIRETO DA ETAPA
                        const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                        if (ultimaReferenciaServico) {
                          const partes = ultimaReferenciaServico.split('.');

                          const pertenceEtapa =
                            partes[0] === grupoAtual &&
                            partes[1] === etapaAtual &&
                            partes[2] === '000'; // 🔥 serviço direto da etapa

                          if (pertenceEtapa) {
                            const ultimoNumero = parseInt(partes[3], 10);
                            if (!isNaN(ultimoNumero)) {
                              numeroServico = ultimoNumero + 1;
                            }
                          }
                        }
                        // ⚠️ NÃO precisa de else!
                        // Se não entrou no if → numeroServico já é 1 (caso da etapa sem serviço)

                        const codigoServico = `${grupoAtual}.${etapaAtual}.000.${numeroServico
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

                          const prefixoAtualComparacao = prefixoAtual; // "01.001"

                          ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                            debugger;
                            const partes = servico.referencia_orcamento_reserva.split('.');

                            const prefixoServicoEtapa = `${partes[0]}.${partes[1]}`;

                            const ehServicoDiretoDaEtapa =
                              prefixoServicoEtapa === prefixoAtualComparacao &&
                              partes[2] === '000';

                            // 🔹 ignora APENAS serviços diretos da etapa
                            if (ehServicoDiretoDaEtapa) return;

                            // 🔹 compara pela referência COMPLETA
                            if (servico.referencia_orcamento_reserva > `${prefixoAtualComparacao}.000.000`) {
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

                        // Usa a referencia_orcamento diretamente e adiciona .001
                        let novaReferencia = `${referencia_orcamento}.000.001`;

                        await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                        console.log(recebe_registros_abaixo_etapa_selecionado);

                        function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                          if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                          const [grupo, etapa] = referenciaBase.split('.'); // "01", "001"

                          const servicosDiretosDaEtapa = arrayServicos.filter(item => {
                            if (typeof item.referencia_orcamento_reserva !== 'string') return false;

                            const partes = item.referencia_orcamento_reserva.split('.');

                            return (
                              partes.length === 4 &&          // serviço
                              partes[0] === grupo &&          // 01
                              partes[1] === etapa &&          // 001
                              partes[2] === '000'             // 🔥 SOMENTE serviço direto da etapa
                            );
                          });

                          if (servicosDiretosDaEtapa.length === 0) return null;

                          // Ordena pelo último nível (xxx)
                          servicosDiretosDaEtapa.sort((a, b) => {
                            const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3], 10);
                            const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3], 10);
                            return numA - numB;
                          });

                          const ultimoServico = servicosDiretosDaEtapa[servicosDiretosDaEtapa.length - 1];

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

                        if (resultado) {
                          // existe serviço(s) na subetapa: usa o nível do último
                          ultimoServicoNivel = resultado.nivel_orcamento_reserva;
                        } else {
                          // não há serviços na subetapa:
                          // -> procura o maior nível global em recebe_servicos_abaixo_selecionado
                          const niveisExistentes = (recebe_servicos_abaixo_selecionado || [])
                            .filter(item => Number.isFinite(Number(item.nivel_orcamento_reserva)))
                            .map(item => Number(item.nivel_orcamento_reserva));

                          if (niveisExistentes.length > 0) {
                            const maiorNivelGlobal = Math.max(...niveisExistentes);
                            ultimoServicoNivel = maiorNivelGlobal;
                          } else {
                            // não existe nenhum serviço no sistema: começar do 3 para gerar 4
                            ultimoServicoNivel = 3;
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
                        const referenciaAtual = referencia_orcamento || null;

                        const prefixoAtual = referenciaAtual;

                        const [grupoAtual, etapaAtual] = referenciaAtual
                          ? referenciaAtual.split('.')
                          : [];

                        let numeroServico = 1;

                        // resultado deve vir da função que busca o ÚLTIMO SERVIÇO DIRETO DA ETAPA
                        const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;

                        if (ultimaReferenciaServico) {
                          const partes = ultimaReferenciaServico.split('.');

                          const pertenceEtapa =
                            partes[0] === grupoAtual &&
                            partes[1] === etapaAtual &&
                            partes[2] === '000'; // 🔥 serviço direto da etapa

                          if (pertenceEtapa) {
                            const ultimoNumero = parseInt(partes[3], 10);
                            if (!isNaN(ultimoNumero)) {
                              numeroServico = ultimoNumero + 1;
                            }
                          }
                        }
                        // ⚠️ NÃO precisa de else!
                        // Se não entrou no if → numeroServico já é 1 (caso da etapa sem serviço)

                        const codigoServico = `${grupoAtual}.${etapaAtual}.000.${numeroServico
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

                          const prefixoAtualComparacao = prefixoAtual; // "01.001"

                          ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                            debugger;
                            const partes = servico.referencia_orcamento_reserva.split('.');

                            const prefixoServicoEtapa = `${partes[0]}.${partes[1]}`;

                            const ehServicoDiretoDaEtapa =
                              prefixoServicoEtapa === prefixoAtualComparacao &&
                              partes[2] === '000';

                            // 🔹 ignora APENAS serviços diretos da etapa
                            if (ehServicoDiretoDaEtapa) return;

                            // 🔹 compara pela referência COMPLETA
                            if (servico.referencia_orcamento_reserva > `${prefixoAtualComparacao}.000.000`) {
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
                    }
                    await monta_nivel_etapa();


                    // if (verifica_registros_iguais) {
                      //   recebe_nivel_orcamento_servico = recebe_maior_nivel_caso_registros_sejam_iguais + 1;
                      //   console.log(recebe_nivel_orcamento_servico);
                      // } else {
                      //   if (retorno_referencia_orcamento.nivel < registrosCopiados[orcamento].nivel_orcamento) {
                      //     let recebe_nivel_orcamento_copiado_inteiro = parseInt(registrosCopiados[orcamento].nivel_orcamento);
                      //     recebe_novo_nivel_orcamento_servico = recebe_nivel_orcamento_copiado_inteiro + 1;
                      //     recebe_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico;
                      //     console.log(recebe_nivel_orcamento_servico);
                      //   }
                      // }

                      // recebe_nivel_orcamento_servico = recebe_maior_nivel_caso_registros_sejam_iguais + 1;



                      // let recebe_nivel_orcamento_copiado_convertido_inteiro = parseInt(registrosCopiados[orcamento].nivel_orcamento);

                      // recebe_nivel_orcamento_servico = recebe_maior_nivel_registros_copiados + 1;

                      // let recebe_nivel_orcamento_servico;
                      // let recebe_subetapa_referencia_orcamento_copiado;
                      // let recebe_nivel_etapa_subetapa_orcamento_copiado;
                      // let recebe_nivel_etapa_orcamento_selecionado;
                      // let recebe_nivel_orcamento_selecionado;
                      // let recebe_nivel_orcamento_copiado;
                      // let recebe_nivel_orcamento_selecionado_inteiro;
                      // let recebe_nivel_orcamento_copiado_inteiro;
                      // let novaNumeracaoFormatada;

                      // // ⚠️ MOVA ESTA LINHA PARA FORA DO BLOCO if
                      // // Pegue o número uma única vez fora do bloco de repetição
                      // if (recebe_ultima_referencia_ultimo_servico_copiar !== undefined) {
                      //   if (typeof contador_incremental_servico === "undefined") {
                      //     const ultimaRefNumerica = recebe_ultima_referencia_ultimo_servico_copiar.substring(13); // ex: "003"
                      //     recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro_copiar = parseInt(ultimaRefNumerica);
                      //     var contador_incremental_servico = recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro_copiar;
                      //   }
                      // }

                      // if (recebe_ultimo_nivel_ultimo_servico_copiar > 0) {
                      //   recebe_nivel_orcamento_servico = recebe_ultimo_nivel_ultimo_servico_copiar + 1;
                      //   contador_incremental_servico++; // 👈 incrementa a cada novo item
                      //   recebe_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 10);
                      //   recebe_apenas_referencia_orcamento_copiado = recebe_referencia_orcamento_copiado.substring(11, 13);
                      //   novaNumeracaoFormatada = String(contador_incremental_servico).padStart(1, "0");
                      //   // recebe_novo_servico_orcamento_reorganizado =
                      //   //   recebe_etapa_subetapa_orcamento_selecionado + ".000" + recebe_apenas_referencia_orcamento_copiado + novaNumeracaoFormatada;
                      //   recebe_novo_servico_orcamento_reorganizado =
                      //     recebe_etapa_subetapa_orcamento_selecionado + ".000" + ".00" + novaNumeracaoFormatada;
                      // } else {
                      //   recebe_nivel_orcamento_servico = recebe_nivel_ultimo_servico_antes_do_item_selecionado.nivel_orcamento_reserva + 1;

                      //   recebe_nivel_etapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 6);

                      //   recebe_subetapa_referencia_orcamento_copiado = recebe_referencia_orcamento_copiado.substring(7, 11);

                      //   recebe_novo_servico_orcamento_reorganizado =
                      //     recebe_nivel_etapa_orcamento_selecionado + ".000" + ".00" + contador_servico_etapa_copiar;
                      // }

                      // // console.log(recebe_nivel_orcamento_servico);

                      // // recebe_subetapa_referencia_orcamento_copiado = recebe_referencia_orcamento_copiado.substring(10, 14);

                      // // recebe_nivel_etapa_subetapa_orcamento_copiado = recebe_referencia_orcamento_copiado.substring(0, 14);



                      // // recebe_nivel_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(1, 2);

                      // // recebe_nivel_orcamento_copiado = recebe_referencia_orcamento_copiado.substring(13, 14);

                      // // recebe_nivel_orcamento_selecionado_inteiro = parseInt(recebe_nivel_orcamento_selecionado);

                      // // recebe_nivel_orcamento_copiado_inteiro = parseInt(recebe_nivel_orcamento_copiado);

                      // // recebe_novo_nivel_orcamento_selecionado = recebe_nivel_orcamento_selecionado_inteiro + 1;

                      // // // let recebe_novo_servico_orcamento_reorganizado =
                      // // //   recebe_nivel_etapa_orcamento_selecionado + "." + recebe_subetapa_referencia_orcamento_copiado;

                      // // let recebe_novo_servico_orcamento_reorganizado =
                      // //   recebe_nivel_etapa_orcamento_selecionado + ".000" + recebe_subetapa_referencia_orcamento_copiado;

                      // registros_colados_reorganizados.push({
                      //   novo_nivel_colado_reorganizado: recebe_nivel_orcamento_servico,
                      //   referencia_registro_colado_reorganizado: recebe_novo_servico_orcamento_reorganizado,
                      //   codigo_servico_colado_gravado: recebe_codigo_servico_colado_gravado,
                      //   tamanho_referencia_registro_reorganizar: 14
                      // });

                      // recebe_maior_nivel_caso_registros_sejam_iguais++;

                      // recebe_maior_nivel_registros_copiados++;

                      // recebe_nivel_ultimo_servico_antes_do_item_selecionado.nivel_orcamento_reserva++;

                      // contador_servico_etapa_copiar++;


                      // for (let index = 0; index < ordenar_por_referencia_servicos_abaixo.length; index++) {
                  //   // let recebe_nivel_registro_servico_abaixo_selecionado_convertido_inteiro = parseInt(retorno_filhos_reorganizar[index].nivel_orcamento_reserva);

                  //   let recebe_novo_nivel_servico_orcamento = recebe_maior_nivel_orcamento_reserva + 1;

                  //   registros_servicos_abaixo_reorganizados.push({
                  //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_novo_nivel_servico_orcamento,
                  //     referencia_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento_reserva ?? ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento,
                  //     codigo_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento_reserva ?? ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento
                  //   });

                  //   recebe_nivel_ultimo_servico_antes_do_item_selecionado.nivel_orcamento_reserva ?? recebe_nivel_ultimo_servico_antes_do_item_selecionado.nivel_orcamento++;
                  //   recebe_maior_nivel_orcamento_reserva++;
                  // }

                  // for (let index = 0; index < ordenar_por_referencia_servicos_abaixo.length; index++) {

                  //   let recebe_novo_nivel_servico_orcamento = recebe_maior_nivel_orcamento_reserva + 1;

                  //   let novaReferencia;

                  //   if (ehServicoSelecionado) {

                  //     maiorNumeroServicoRamo = 0;
                  //     prefixoRamo = null;

                  //     const analisarReferencia = (ref) => {
                  //       if (!ref) return;

                  //       const partes = ref.split('.').map(n => parseInt(n, 10));
                  //       if (partes.length !== 4) return;

                  //       const prefixoAtual = partes
                  //         .slice(0, 3)
                  //         .map((n, i) =>
                  //           i === 0
                  //             ? String(n).padStart(2, '0')
                  //             : String(n).padStart(3, '0')
                  //         )
                  //         .join('.');

                  //       // define o prefixo uma única vez
                  //       if (!prefixoRamo) {
                  //         prefixoRamo = prefixoAtual;
                  //       }

                  //       // só considera referências do mesmo ramo
                  //       if (prefixoAtual === prefixoRamo) {
                  //         maiorNumeroServicoRamo = Math.max(
                  //           maiorNumeroServicoRamo,
                  //           partes[3]
                  //         );
                  //       }
                  //     };

                  //     // 🔹 1) serviços que já existiam abaixo
                  //     ordenar_por_referencia_servicos_abaixo.forEach(item => {
                  //       analisarReferencia(
                  //         item.referencia_orcamento_reserva ?? item.referencia_orcamento
                  //       );
                  //     });

                  //     // 🔹 2) serviços já colados nesta operação
                  //     registros_colados_reorganizados.forEach(item => {
                  //       analisarReferencia(item.referencia_registro_colado_reorganizado);
                  //     });
                  //   }
                  //   else {
                  //     // comportamento antigo preservado
                  //     novaReferencia =
                  //       ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento_reserva ??
                  //       ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento;
                  //   }


                  //   registros_servicos_abaixo_reorganizados.push({
                  //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_novo_nivel_servico_orcamento,
                  //     referencia_servico_atualizado_abaixo_selecionado: novaReferencia,
                  //     codigo_servico_atualizado_abaixo_selecionado:
                  //       ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento_reserva ??
                  //       ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento
                  //   });

                  //   recebe_maior_nivel_orcamento_reserva++;
                  // }


                  // Caso não existam serviços abaixo
                        // const ultimoNivelAntes = recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar
                        //   ? recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva
                        //   : 0;

                        // const nivelRecortado = registrosRecortados[orcamento].nivel_orcamento;

                        // if (ultimoNivelAntes > nivelRecortado) {
                        //   // Se o último nível antes é maior que o recortado, incrementa
                        //   recebe_nivel_orcamento_servico = ultimoNivelAntes + 1;
                        // } else {
                        //   // Se for igual ou menor, mantém o nível do recortado
                        //   recebe_nivel_orcamento_servico = nivelRecortado;
                        // }
                        // if(recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva === registrosRecortados[orcamento].nivel_orcamento_reserva)
                        // {
                        //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento_reserva;
                        // }else{
                        //   recebe_nivel_orcamento_servico = recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva + 1; 
                        // }

                        // // Caso não existam serviços abaixo, verifica comparação com o último nível antes da referência
                        // if (!recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar) {
                        //   // Não existe serviço antes da referência -> mantém nível original do recortado
                        //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento_reserva;
                        // } else if (
                        //   recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva ===
                        //   registrosRecortados[orcamento].nivel_orcamento
                        // ) {
                        //   // Se níveis são iguais -> mantém o nível do recortado
                        //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento_reserva;
                        // } else {
                        //   // Se níveis são diferentes -> incrementa a partir do último nível antes da referência
                        //   recebe_nivel_orcamento_servico =
                        //     recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva;
                        // }


                        // let recebe_nivel_etapa_subetapa_orcamento_recortado;
                      // let recebe_nivel_etapa_subetapa_orcamento_selecionado;
                      // let recebe_novo_servico_orcamento_reorganizado;
                      // let recebe_ultima_numeracao_incrementada_servico;
                      // let recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro;


                      // if (recebe_ultimo_nivel_ultimo_servico > 0) {
                      //   recebe_nivel_orcamento_servico = recebe_ultimo_nivel_ultimo_servico + 1;

                      //   recebe_ultimo_numero_ultima_referencia_servico = recebe_ultimo_referencia_ultimo_servico.substring(13, 14);

                      //   recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro = parseInt(recebe_ultimo_numero_ultima_referencia_servico);

                      //   recebe_ultima_numeracao_incrementada_servico = recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro + 1;

                      //   recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(11, 13);
                      //   recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 10);
                      //   // recebe_novo_servico_orcamento_reorganizado = recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000.000.00" + recebe_nivel_etapa_subetapa_orcamento_recortado;
                      //   recebe_novo_servico_orcamento_reorganizado =
                      //     recebe_nivel_etapa_subetapa_orcamento_selecionado + "." + recebe_nivel_etapa_subetapa_orcamento_recortado + recebe_ultima_numeracao_incrementada_servico;
                      // } else {
                      //   recebe_nivel_orcamento_servico = recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva + 1;
                      //   recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(13, 14);
                      //   recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 2);
                      //   // recebe_novo_servico_orcamento_reorganizado = recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000.000.00" + recebe_nivel_etapa_subetapa_orcamento_recortado;
                      //   recebe_novo_servico_orcamento_reorganizado =
                      //     recebe_nivel_etapa_subetapa_orcamento_selecionado + "." + recebe_nivel_etapa_subetapa_orcamento_recortado;
                      // }





                      // console.log(recebe_novo_servico_orcamento_reorganizado);

                      // registros_colados_reorganizados.push({
                      //   novo_nivel_colado_reorganizado: recebe_nivel_orcamento_servico,
                      //   referencia_registro_colado_reorganizado: recebe_novo_servico_orcamento_reorganizado,
                      //   codigo_servico_colado_gravado: recebe_codigo_servico_colado_gravado,
                      //   tamanho_referencia_registro_reorganizar: 14
                      // });

                      // recebe_maior_nivel_registros_recortados++;
                      // recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva++;

                      // if (recebe_ultimo_nivel_ultimo_servico > 0) {
                      //   recebe_ultimo_nivel_ultimo_servico++;
                      //   recebe_ultima_numeracao_ultima_referencia_ultimo_servico_inteiro++;
                      // }


                      // if (!recebe_verifica_registros_recortados_iguais) {
                //   let recebe_registros_filhos_reorganizar = Array();
                //   for (let filhos = 0; filhos < retorno_filhos_reorganizar.length; filhos++) {
                //     let recebe_codigo_orcamento_filho_reorganizar = retorno_filhos_reorganizar[filhos].codigo_orcamento_reserva;

                //     if (retorno_filhos_reorganizar[filhos].referencia_orcamento_reserva.length === 14) {
                //       let recebe_nivel_orcamento_filho = retorno_filhos_reorganizar[filhos].nivel_orcamento_reserva;

                //       let recebe_referencia_orcamento_filho = retorno_filhos_reorganizar[filhos].referencia_orcamento_reserva;

                //       if (recebe_novo_nivel_orcamento_servico === recebe_nivel_orcamento_filho) {
                //         recebe_novo_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico + 1;
                //       } else {
                //         recebe_novo_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico + 1;
                //       }

                //       let recebe_nivel_referencia_orcamento_filho = recebe_referencia_orcamento_filho.substring(13, 14);

                //       let recebe_nveil_referencia_orcamento_filho_inteiro = parseInt(recebe_nivel_referencia_orcamento_filho);

                //       let recebe_nivel_etapa_subetapa_orcamento_filho = recebe_referencia_orcamento_filho.substring(0, 10);

                //       let recebe_novo_servico_orcamento_reorganizado;

                //       if (recebe_novo_nivel_orcamento_selecionado === recebe_nveil_referencia_orcamento_filho_inteiro) {
                //         recebe_nveil_referencia_orcamento_filho_inteiro = recebe_nveil_referencia_orcamento_filho_inteiro + 1;

                //         recebe_novo_servico_orcamento_reorganizado =
                //           recebe_nivel_etapa_subetapa_orcamento_filho + ".00" + recebe_nveil_referencia_orcamento_filho_inteiro;

                //         console.log(recebe_novo_servico_orcamento_reorganizado);
                //       } else {
                //         recebe_nveil_referencia_orcamento_filho_inteiro = recebe_nveil_referencia_orcamento_filho_inteiro + 1;

                //         recebe_novo_servico_orcamento_reorganizado =
                //           recebe_nivel_etapa_subetapa_orcamento_filho + ".00" + recebe_nveil_referencia_orcamento_filho_inteiro;

                //         console.log(recebe_novo_servico_orcamento_reorganizado);
                //       }

                //       recebe_registros_filhos_reorganizar.push({
                //         novo_nivel_colado_reorganizado: recebe_novo_nivel_orcamento_servico,
                //         referencia_registro_colado_reorganizado: recebe_novo_servico_orcamento_reorganizado,
                //         codigo_servico_colado_gravado: recebe_codigo_orcamento_filho_reorganizar,
                //         tamanho_referencia_registro_reorganizar: 14
                //       });

                //       console.log(recebe_registros_filhos_reorganizar);
                //     }
                //   }
                // } else {

                // }

                // if (recebe_ultimo_nivel_ultimo_servico > 0) {
                      //   recebe_nivel_orcamento_servico = recebe_ultimo_nivel_ultimo_servico + 1;

                      //   contador_incremental_servico++; // 👈 incrementa a cada novo item

                      //   recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(11, 13);
                      //   recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 10);

                      //   novaNumeracaoFormatada = String(contador_incremental_servico).padStart(3, "0");

                      //   // recebe_novo_servico_orcamento_reorganizado =
                      //   //   recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000." + recebe_nivel_etapa_subetapa_orcamento_recortado + novaNumeracaoFormatada;

                      //   recebe_novo_servico_orcamento_reorganizado =
                      //     recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000.000." + novaNumeracaoFormatada;
                      // } else {
                      //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento;
                      //   recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(13, 14);
                      //   recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 2);
                      //   recebe_novo_servico_orcamento_reorganizado = recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000.000.00" + contador_servico_celula_construtiva;
                      // }


                      // if (recebe_ultimo_nivel_ultimo_servico > 0) {
                      //   recebe_nivel_orcamento_servico = recebe_ultimo_nivel_ultimo_servico + 1;

                      //   recebe_ultimo_numero_ultima_referencia_servico = recebe_ultimo_referencia_ultimo_servico.substring(13, 14);
                      //   recebe_ultimo_numero_ultima_referencia_servico++;

                      //   recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(13, 14);
                      //   recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 2);
                      //   recebe_novo_servico_orcamento_reorganizado = recebe_nivel_etapa_subetapa_orcamento_selecionado + ".000.000.00" + recebe_nivel_etapa_subetapa_orcamento_recortado;
                      // } else {

                      // }

                      // if (registrosRecortados[orcamento].nivel_orcamento < recebe_maior_nivel_registros_recortados) {
                      //   // recebe_novo_nivel_orcamento_servico = retorno_referencia_orcamento.nivel + 1;
                      //   // recebe_novo_nivel_orcamento_servico = recebe_maior_nivel_registros_recortados + 1;
                      //   recebe_novo_nivel_orcamento_servico = recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva + 1;
                      //   recebe_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico;
                      //   console.log(recebe_nivel_orcamento_servico);
                      // } else {
                      //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento;
                      //   console.log(recebe_nivel_orcamento_servico);
                      // }

                      // if (recebe_verifica_registros_recortados_iguais) {
                      //   recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento;
                      // } else {
                      //   if (registrosRecortados[orcamento].nivel_orcamento < recebe_maior_nivel_registros_recortados) {
                      //     // recebe_novo_nivel_orcamento_servico = retorno_referencia_orcamento.nivel + 1;
                      //     recebe_novo_nivel_orcamento_servico = recebe_maior_nivel_registros_recortados + 1;
                      //     recebe_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico;
                      //     console.log(recebe_nivel_orcamento_servico);
                      //   }else{
                      //     recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento;
                      //     console.log(recebe_nivel_orcamento_servico);
                      //   }
                      // }