// recebe_nivel_referencia_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;


                        // // // Armazena a nova referência
                        // // recebe_referencia_orcamento_valor_total = novaReferencia;
                        // // console.log("Nova referência de serviço:", novaReferencia);

                        // await executaBuscaNivelOrcamento();
                        // await executarBuscaEtapa();
                        // await executaBuscaNivelOrcamentoReserva();
                        // await executaBuscaNivelEtapaOrcamentoReserva();
                        // await executarBuscaSubEtapaOrcamentoReserva();

                        // await executaBuscarMaiorServicoAposEtapaSelecionado(referencia_orcamento);

                        // // novo_servico_gerado_abaixo_celula_construtiva = false;

                        // // 🔹 Extrair Nível e Etapa a partir do registro selecionado (ex: "09.001")
                        // function extrairNivel(valor) {
                        //   if (!valor) return "00";
                        //   const partes = valor.split(".");
                        //   return partes[0].padStart(2, '0');
                        // }

                        // function extrairEtapa(valor) {
                        //   if (!valor) return "000";
                        //   const partes = valor.split(".");
                        //   return partes.length > 1 ? partes[1].padStart(3, '0') : "000";
                        // }

                        // const nivelAtual = extrairNivel(referencia_orcamento);   // ← Pega do registro selecionado
                        // const novaEtapa = extrairEtapa(referencia_orcamento);    // ← Pega do registro selecionado
                        // const novaSubetapa = "000"; // Por padrão, assume "000" se estiver gerando diretamente abaixo da etapa

                        // // 🔹 Número do serviço (default = 1)
                        // let numeroServico = 1;
                        // // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;
                        // let referenciaAnterior = recebe_maior_servico_apos_etapa_selecionado.referencia_orcamento_reserva;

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

                        // // 🔹 Armazena a nova referência
                        // recebe_referencia_orcamento_valor_total = novaReferencia;
                        // console.log("Nova referência de serviço:", novaReferencia);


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
                        //   nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                        //   // registro_colado: "",
                        //   // registro_pai_colado:"",
                        //   registro_selecionado: 1,
                        //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                        // });

                        // await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                        // console.log(recebe_registros_abaixo_etapa_selecionado);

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
                        //     url: "../../API/OrcamentoAPI.php",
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
                        //       console.log("Erro ao atualizar registros:" + error);
                        //     },
                        //   });
                        // }


                        // $.ajax({
                        //   url: "../../API/OrcamentoAPI.php",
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

                        //     houveCliqueNaTabela = false;

                        //     linhaSelecionada = 0;

                        //     let select_nivel_orcamento = document.querySelector(
                        //       "#nivel-orcamento"
                        //     );

                        //     select_nivel_orcamento.selectedIndex = 0;

                        //     $("#descricao-nivel-orcamento").val("");

                        //     informacoes_orcamento_niveis.length = 0;

                        //     if (retorno_orcamento > 0) {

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

                        //       busca_orcamentos();

                        //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                        //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                        //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                        //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade


                        //       //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                        //       // trata_busca_cadastramento_obra_reserva(
                        //       //   event,
                        //       //   recebe_codigo_obra_controla_registro_reserva
                        //       // );

                        //       // trata_busca_cadastramento_unidade_construtiva_reserva(
                        //       //   event,
                        //       //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                        //       // );

                        //       // trata_busca_cadastramento_insumo_reserva(event);

                        //       // trata_busca_cadastramento_tabela_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                        //       //   event
                        //       // );

                        //       // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                        //       // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                        //       // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                        //       // trata_busca_cadastramento_tabela_servico_reserva(event);

                        //       // trata_busca_cadastramento_tabela_composicao_reserva(event);

                        //       // informacoes_orcamento_niveis.length = 0;

                        //       // $.ajax({
                        //       //   url: "../../API/ControleRegistroReservaAPI.php",
                        //       //   type: "post",
                        //       //   dataType: "json",
                        //       //   data: {
                        //       //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                        //       //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                        //       //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                        //       //     valor_gravacao_registros_reserva:
                        //       //       recebe_controle_reserva,
                        //       //     valor_codigo_unidade_construtiva_registro_reserva:
                        //       //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                        //       //     processo_controle_registro_reserva:
                        //       //       "inserir_controle_registro_reserva",
                        //       //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                        //       //   },
                        //       //   success: function (retorno_controla_registro_reserva) {
                        //       //     debugger;

                        //       //     if (retorno_controla_registro_reserva != "") {
                        //       //       // $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                        //       //       //   "Serviço gravado com sucesso"
                        //       //       // );
                        //       //       // $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                        //       //       // $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                        //       //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                        //       //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                        //       //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                        //       //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                        //       //     }
                        //       //   },
                        //       //   error: function (xhr, status, error) { },
                        //       // });
                        //     }
                        //   },
                        //   error: function (xhr, status, error) {
                        //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                        //       "Falha ao gravar serviço:" + error
                        //     );
                        //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                        //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                        //   },
                        // });



                        // recebe_nivel_referencia_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;

                        // recebe_nivel_referencia_incrementado = recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva;

                        // // // Armazena a nova referência
                        // // recebe_referencia_orcamento_valor_total = novaReferencia;
                        // // console.log("Nova referência de serviço:", novaReferencia);

                        // await executaBuscaNivelOrcamento();
                        // await executarBuscaEtapa();
                        // await executaBuscaNivelOrcamentoReserva();
                        // await executaBuscaNivelEtapaOrcamentoReserva();
                        // await executarBuscaSubEtapaOrcamentoReserva();

                        // await executaBuscarMaiorServicoAposEtapaSelecionado(referencia_orcamento);

                        // // novo_servico_gerado_abaixo_celula_construtiva = false;

                        // // 🔹 Extrair Nível e Etapa a partir do registro selecionado (ex: "09.001")
                        // function extrairNivel(valor) {
                        //   if (!valor) return "00";
                        //   const partes = valor.split(".");
                        //   return partes[0].padStart(2, '0');
                        // }

                        // function extrairEtapa(valor) {
                        //   if (!valor) return "000";
                        //   const partes = valor.split(".");
                        //   return partes.length > 1 ? partes[1].padStart(3, '0') : "000";
                        // }

                        // const nivelAtual = extrairNivel(referencia_orcamento);   // ← Pega do registro selecionado
                        // const novaEtapa = extrairEtapa(referencia_orcamento);    // ← Pega do registro selecionado
                        // const novaSubetapa = "000"; // Por padrão, assume "000" se estiver gerando diretamente abaixo da etapa

                        // // 🔹 Número do serviço (default = 1)
                        // let numeroServico = 1;
                        // // const referenciaAnterior = recebe_referencia_servico_orcamento_reserva?.referencia_orcamento_reserva;
                        // let referenciaAnterior = recebe_maior_servico_apos_etapa_selecionado.referencia_orcamento_reserva;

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

                        // // 🔹 Armazena a nova referência
                        // recebe_referencia_orcamento_valor_total = novaReferencia;
                        // console.log("Nova referência de serviço:", novaReferencia);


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
                        //   nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                        //   // registro_colado: "",
                        //   // registro_pai_colado:"",
                        //   registro_selecionado: 1,
                        //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                        // });

                        // await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                        // console.log(recebe_registros_abaixo_etapa_selecionado);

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
                        //     url: "../../API/OrcamentoAPI.php",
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
                        //       console.log("Erro ao atualizar registros:" + error);
                        //     },
                        //   });
                        // }


                        // $.ajax({
                        //   url: "../../API/OrcamentoAPI.php",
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

                        //     houveCliqueNaTabela = false;

                        //     linhaSelecionada = 0;

                        //     let select_nivel_orcamento = document.querySelector(
                        //       "#nivel-orcamento"
                        //     );

                        //     select_nivel_orcamento.selectedIndex = 0;

                        //     $("#descricao-nivel-orcamento").val("");

                        //     informacoes_orcamento_niveis.length = 0;

                        //     if (retorno_orcamento > 0) {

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

                        //       busca_orcamentos();

                        //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                        //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                        //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                        //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade


                        //       //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                        //       // trata_busca_cadastramento_obra_reserva(
                        //       //   event,
                        //       //   recebe_codigo_obra_controla_registro_reserva
                        //       // );

                        //       // trata_busca_cadastramento_unidade_construtiva_reserva(
                        //       //   event,
                        //       //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                        //       // );

                        //       // trata_busca_cadastramento_insumo_reserva(event);

                        //       // trata_busca_cadastramento_tabela_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                        //       // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                        //       //   event
                        //       // );

                        //       // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                        //       // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                        //       // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                        //       // trata_busca_cadastramento_tabela_servico_reserva(event);

                        //       // trata_busca_cadastramento_tabela_composicao_reserva(event);

                        //       // informacoes_orcamento_niveis.length = 0;

                        //       // $.ajax({
                        //       //   url: "../../API/ControleRegistroReservaAPI.php",
                        //       //   type: "post",
                        //       //   dataType: "json",
                        //       //   data: {
                        //       //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                        //       //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                        //       //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                        //       //     valor_gravacao_registros_reserva:
                        //       //       recebe_controle_reserva,
                        //       //     valor_codigo_unidade_construtiva_registro_reserva:
                        //       //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                        //       //     processo_controle_registro_reserva:
                        //       //       "inserir_controle_registro_reserva",
                        //       //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                        //       //   },
                        //       //   success: function (retorno_controla_registro_reserva) {
                        //       //     debugger;

                        //       //     if (retorno_controla_registro_reserva != "") {
                        //       //       // $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                        //       //       //   "Serviço gravado com sucesso"
                        //       //       // );
                        //       //       // $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                        //       //       // $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                        //       //       $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                        //       //       const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                        //       //       mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                        //       //       mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade
                        //       //     }
                        //       //   },
                        //       //   error: function (xhr, status, error) { },
                        //       // });
                        //     }
                        //   },
                        //   error: function (xhr, status, error) {
                        //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                        //       "Falha ao gravar serviço:" + error
                        //     );
                        //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                        //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                        //   },
                        // });


                        // // Pegamos o nível da célula construtiva primeiro (mais atual)
                    // let nivel = recebe_referencia_nivel_celula_construtiva_orcamento_reserva || recebe_referencia_nivel_orcamento;

                    // // Se ainda não veio nada, assume um padrão (evita null)
                    // if (!nivel) nivel = "01";

                    // // Etapa deve iniciar com o nível atual
                    // // let etapa = recebe_referencia_nivel_etapa_orcamento_reserva;
                    // // let etapa = recebe_referencia_nivel_etapa_orcamento_reserva;

                    // let etapa = referencia_orcamento;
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

                    // --- NÍVEL CORRETO ---
                    // Extrai nível da referência selecionada
                    // let nivelReferencia = referencia_orcamento ? referencia_orcamento.split(".")[0] : null;
                    // // Nível vindo da célula
                    // let nivelCelula = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
                    // // NÍVEL FINAL
                    // let nivel = nivelReferencia || nivelCelula || "01";

                    // // --- ETAPA ---
                    // // Ex.: 03.001
                    // let etapa = referencia_orcamento;
                    // if (!etapa || !etapa.startsWith(nivel)) {
                    //   etapa = `${nivel}.001`;
                    // }

                    // // --- SUBETAPA ---
                    // let subetapa = recebe_referencia_nivel_subetapa_orcamento_reserva;

                    // function pegarNumeroSubetapa(sub, etapaAtual) {
                    //   if (sub && sub.startsWith(etapaAtual)) {
                    //     let partes = sub.split(".");
                    //     return parseInt(partes[2]);
                    //   }
                    //   return 0;
                    // }

                    // let numeroSubetapa = pegarNumeroSubetapa(subetapa, etapa);

                    // // Gera a próxima subetapa incremental
                    // let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
                    // let novaSubetapa = `${etapa}.${novoNumero}`;

                    // --- NÍVEL CORRETO ---
                    // let nivelReferencia = referencia_orcamento ? referencia_orcamento.split(".")[0] : null;
                    // let nivelCelula = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;

                    // let nivel = nivelReferencia || nivelCelula || "01";

                    // // --- ETAPA ---
                    // let etapa = referencia_orcamento;
                    // if (!etapa || !etapa.startsWith(nivel)) {
                    //   etapa = `${nivel}.001`;
                    // }

                    // // --- SUBETAPA ---

                    // // 1) Sempre usar a última subetapa existente (a real!)
                    // let ultimaSubetapaExistente = recebe_subetapa_servico_orcamento;

                    // // 2) Se não existir nenhuma, usar o valor vindo da reserva
                    // if (!ultimaSubetapaExistente) {
                    //   ultimaSubetapaExistente = recebe_referencia_nivel_subetapa_orcamento_reserva;
                    // }

                    // // 3) Se mesmo assim não existir, inicializa
                    // if (!ultimaSubetapaExistente) {
                    //   ultimaSubetapaExistente = `${etapa}.000`;
                    // }

                    // function pegarNumeroSubetapa(sub, etapaAtual) {
                    //   if (sub && sub.startsWith(etapaAtual)) {
                    //     let partes = sub.split(".");
                    //     return parseInt(partes[2]);
                    //   }
                    //   return 0;
                    // }

                    // // Agora sim: pegar o número correto
                    // let numeroSubetapa = pegarNumeroSubetapa(ultimaSubetapaExistente, etapa);

                    // // Gera a próxima subetapa
                    // let novoNumero = (numeroSubetapa + 1).toString().padStart(3, "0");
                    // let novaSubetapa = `${etapa}.${novoNumero}`;


                    // debugger;

                    // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executaBuscaNivelOrcamentoReserva();

                    // await executaBuscaNivelEtapaOrcamentoReserva();

                    // await executaBuscaNivelInicialEtapaOrcamentoReserva();


                    // // console.log(retorno_referencia_orcamento.referencia_orcamento);

                    // // Pegamos o nível da célula construtiva mais recente
                    // // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
                    // let nivelAtual = referencia_orcamento;

                    // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // if (!nivelAtual) {
                    //   nivelAtual = recebe_referencia_nivel_orcamento || referencia_orcamento; // Ex: "01"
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
                    //   url: "../../API/OrcamentoAPI.php",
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

                    //     informacoes_orcamento_niveis.length = 0;

                    //     let select_nivel_orcamento = document.querySelector(
                    //       "#nivel-orcamento"
                    //     );

                    //     select_nivel_orcamento.selectedIndex = 0;

                    //     $("#descricao-nivel-orcamento").val("");

                    //     busca_orcamentos();


                    //     $("#corpo-mensagem-orcamento-cadastrado").html("Etapa gravada com sucesso");

                    //     const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //     mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //     mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //     linhaSelecionada = 0;

                    //     houveCliqueNaTabela = false;

                    //     resolve();
                    //   },
                    //   error: function (xhr, status, error) {
                    //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                    //       "Falha ao gravar etapa:" + error
                    //     );
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                    //     reject();
                    //   },
                    // });


                    debugger;


                    // await executaBuscaNivelOrcamento();

                    // await executarBuscaEtapa();

                    // await executaBuscaNivelOrcamentoReserva();

                    // await executaBuscaNivelEtapaOrcamentoReserva();

                    // await executaBuscaNivelInicialEtapaOrcamentoReserva();



                    // console.log(referencia_orcamento);

                    // // Pegamos o nível da célula construtiva mais recente
                    // // let nivelAtual = recebe_referencia_nivel_celula_construtiva_orcamento_reserva;
                    // // let nivelAtual = referencia_orcamento;

                    // // // Se ainda não tiver o nível da célula construtiva, usamos o do orçamento
                    // // if (!nivelAtual) {
                    // //   nivelAtual = recebe_referencia_nivel_orcamento || retorno_referencia_orcamento.referencia_orcamento; // Ex: "01"
                    // // }

                    // // // Pegamos as etapas relacionadas ao nível atual
                    // // let etapa1 = recebe_etapa_servico_orcamento;                  // Ex: "01.001"
                    // // let etapa2 = recebe_referencia_nivel_etapa_orcamento_reserva; // Ex: "02.002"

                    // // // Função para extrair número da etapa (somente se for do mesmo nível)
                    // // function pegarNumero(etapa, nivel) {
                    // //   if (etapa && etapa.startsWith(nivel)) {
                    // //     let partes = etapa.split(".");
                    // //     return parseInt(partes[1]);
                    // //   }
                    // //   return 0;
                    // // }

                    // // // Pegamos o maior número de etapa baseado no nível atual
                    // // let numero1 = pegarNumero(etapa1, nivelAtual);
                    // // let numero2 = pegarNumero(etapa2, nivelAtual);

                    // // let maiorNumero = Math.max(numero1, numero2);
                    // // let novoNumero = (maiorNumero + 1).toString().padStart(3, "0");
                    // // let novaEtapa = `${nivelAtual}.${novoNumero}`;

                    // // // Salvamos os novos valores
                    // // recebe_referencia_orcamento_novo_valor = novaEtapa;
                    // // recebe_referencia_orcamento_valor_total = novaEtapa;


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
                    //   nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral,
                    //   registro_selecionado: 1,
                    //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    // });

                    // // console.log(registro_gerado_apos_selacao);

                    // $.ajax({
                    //   url: "../../API/OrcamentoAPI.php",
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

                    //     let select_nivel_orcamento = document.querySelector(
                    //       "#nivel-orcamento"
                    //     );

                    //     select_nivel_orcamento.selectedIndex = 0;

                    //     $("#descricao-nivel-orcamento").val("");

                    //     busca_orcamentos();

                    //     $("#corpo-mensagem-orcamento-cadastrado").html("Etapa gravada com sucesso");

                    //     const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //     mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //     mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //     houveCliqueNaTabela = false;

                    //     linhaSelecionada = 0;

                    //     informacoes_orcamento_niveis.length = 0;

                    //     resolve();
                    //   },
                    //   error: function (xhr, status, error) {
                    //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                    //       "Falha ao gravar etapa:" + error
                    //     );
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                    //   },
                    // });

                    // let recebe_nivel_orcamento_incrementado;
                    // await executaBuscaNivelOrcamento();
                    // await executarBuscaEtapa();
                    // await executarBuscaSubEtapa();
                    // await executarBuscaSubEtapaOrcamentoReserva();
                    // await executaBuscaNivelOrcamentoReserva();

                    // // Executa a busca inicial
                    // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                    // await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);


                    // console.log(recebe_referencia_nivel_orcamento);
                    // console.log(recebe_etapa_servico_orcamento);
                    // console.log(recebe_subetapa_servico_orcamento);
                    // console.log(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);
                    // console.log(recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva);

                    // console.log(recebe_nivel_anterior_servico_etapa_selecionado);

                    // // Usa a referencia_orcamento diretamente e adiciona .001
                    // let novaReferencia = `${referencia_orcamento}.000.001`;

                    // await executaBuscarApenasServicosAbaixoDoRegistroSelecionado(registro_pai);

                    // console.log(recebe_registros_abaixo_etapa_selecionado);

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



                    // // ----------------------------------------------
                    // // Função: encontra serviços posteriores (ou do mesmo ramo) para possível reajuste
                    // // ----------------------------------------------
                    // function encontrarServicosPosteriores(lista, ramoSelecionado) {
                    //   function normalizarRamo(ramo) {
                    //     let partes = ramo.split('.');
                    //     while (partes.length < 3) partes.push('000');
                    //     return partes.slice(0, 3).join('.');
                    //   }

                    //   function referenciaParaNumero(ref) {
                    //     // converte "02.001.001" -> "002001001" -> número para comparar
                    //     return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                    //   }

                    //   const ramoBase = normalizarRamo(ramoSelecionado);
                    //   const baseNum = referenciaParaNumero(ramoBase);

                    //   return lista.filter(item => {
                    //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;
                    //     const partes = item.referencia_orcamento_reserva.split('.');
                    //     if (partes.length !== 4) return false; // queremos só serviços (4 blocos)
                    //     const ref3Blocos = partes.slice(0, 3).join('.');
                    //     const refNum = referenciaParaNumero(ref3Blocos);
                    //     return refNum >= baseNum; // mesmo ramo ou posteriores
                    //   });
                    // }

                    // // usa as funções acima
                    // let resultado = obterInfoPorPrefixo(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);
                    // servicosPosteriores = encontrarServicosPosteriores(recebe_registros_abaixo_etapa_selecionado, referencia_orcamento);


                    // // Incremento de nível (mantido caso precise usar em outra lógica)
                    // // if (
                    // //   !recebe_nivel_anterior_servico_etapa_selecionado ||
                    // //   recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva === undefined
                    // // ) {
                    // //   recebe_nivel_orcamento_incrementado = 4;
                    // // } else {
                    // //   recebe_nivel_orcamento_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;
                    // // }

                    // // Salva a nova referência
                    // // let recebe_referencia_orcamento_valor_total = novaReferencia;
                    // // let codigoServico = novaReferencia;

                    // // console.log("Nova referência gerada:", codigoServico);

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

                    // let ultimoServicoNivel;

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
                    // recebe_nivel_orcamento_incrementado = Number(ultimoServicoNivel) + 1;

                    // console.log("Último serviço (subetapa):", resultado);
                    // console.log("Último serviço nível usado para cálculo:", ultimoServicoNivel);
                    // console.log("Novo nível incrementado:", recebe_nivel_orcamento_incrementado);


                    // // -------------------------------
                    // // MONTA A NOVA REFERÊNCIA (.001, .002 ou .00N conforme o caso)
                    // // -------------------------------
                    // // const referenciaAtual = referencia_orcamento || null;
                    // // const prefixoAtual = referenciaAtual ? referenciaAtual.split('.').slice(0, 3).join('.') : '';

                    // // // pega a última referência (se houver) somente para calcular o sufixo
                    // // const ultimaReferenciaServico = resultado?.referencia_orcamento_reserva ?? null;
                    // // const prefixoUltimo = ultimaReferenciaServico ? ultimaReferenciaServico.split('.').slice(0, 3).join('.') : '';

                    // // let numeroServico = 1;
                    // // if (ultimaReferenciaServico && prefixoUltimo === prefixoAtual) {
                    // //   const partes = ultimaReferenciaServico.split('.');
                    // //   const numeroUltimo = parseInt(partes[3], 10);
                    // //   numeroServico = !isNaN(numeroUltimo) ? numeroUltimo + 1 : 1;
                    // // } else {
                    // //   // se não há ultimo na subetapa, começamos em 1 ( .001 )
                    // //   numeroServico = 1;
                    // // }

                    // // const codigoServico = `${prefixoAtual}.${numeroServico.toString().padStart(3, '0')}`;
                    // // console.log("Nova referência do serviço:", codigoServico);

                    // // -------------------------------
                    // // MONTA A NOVA REFERÊNCIA (ETAPA)
                    // // -------------------------------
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

                    // console.log("Nova referência do serviço:", codigoServico);


                    // // armazena resultado para ser enviado
                    // recebe_referencia_orcamento_valor_total = codigoServico;


                    // // Armazena o resultado
                    // recebe_referencia_orcamento_valor_total = codigoServico;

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

                    // // await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

                    // registro_gerado_apos_selacao.push({
                    //   nivel: recebe_nivel_orcamento_incrementado,
                    //   referencia: recebe_referencia_orcamento_valor_total,
                    //   descricao: recebe_descricao_orcamento_servico,
                    //   quantidade: recebe_quantidade_orcamento,
                    //   unidade: recebe_sigla_unidade_orcamento,
                    //   preco_unitario: apenasNumeros,
                    //   preco_total: recebe_preco_total_orcamento_servico,
                    //   codigo_servico: recebe_codigo_servico_orcamento,
                    //   codigo_obra: recebe_codigo_obra,
                    //   nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                    //   // registro_colado: "",
                    //   // registro_pai_colado:"",
                    //   registro_selecionado: 1,
                    //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                    // });





                    // if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                    //   let registros_servicos_abaixo_selecionado_reorganizados = [];

                    //   const prefixoAtualComparacao = prefixoAtual; // "01.001"

                    //   ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                    //     debugger;
                    //     const partes = servico.referencia_orcamento_reserva.split('.');

                    //     const prefixoServicoEtapa = `${partes[0]}.${partes[1]}`;

                    //     const ehServicoDiretoDaEtapa =
                    //       prefixoServicoEtapa === prefixoAtualComparacao &&
                    //       partes[2] === '000';

                    //     // 🔹 ignora APENAS serviços diretos da etapa
                    //     if (ehServicoDiretoDaEtapa) return;

                    //     // 🔹 compara pela referência COMPLETA
                    //     if (servico.referencia_orcamento_reserva > `${prefixoAtualComparacao}.000.000`) {
                    //       registros_servicos_abaixo_selecionado_reorganizados.push({
                    //         novo_nivel_servico_atualizado_abaixo_selecionado:
                    //           Number(servico.nivel_orcamento_reserva) + 1,

                    //         referencia_servico_atualizado_abaixo_selecionado:
                    //           servico.referencia_orcamento_reserva,

                    //         codigo_servico_atualizado_abaixo_selecionado:
                    //           servico.codigo_orcamento_reserva
                    //       });
                    //     }
                    //   });



                    //   // for (let index = 0; index < recebe_registros_abaixo_etapa_selecionado.length; index++) {
                    //   //   // pré-incremento correto
                    //   //   let recebe_incremento_servico_reorganizado = ++recebe_nivel_orcamento_incrementado;

                    //   //   registros_servicos_abaixo_selecionado_reorganizados.push({
                    //   //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                    //   //     referencia_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].referencia_orcamento_reserva,
                    //   //     codigo_servico_atualizado_abaixo_selecionado: recebe_registros_abaixo_etapa_selecionado[index].codigo_orcamento_reserva
                    //   //   });
                    //   // }

                    //   $.ajax({
                    //     url: "../../API/OrcamentoAPI.php",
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
                    //       console.log("Falha ao atualizar registros:" + error);
                    //     },
                    //   });
                    // }

                    // $.ajax({
                    //   url: "../../API/OrcamentoAPI.php",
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

                    //     busca_orcamentos();

                    //     $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                    //     const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                    //     mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                    //     mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                    //     console.log(retorno_orcamento);

                    //     informacoes_orcamento_niveis.length = 0;

                    //     let select_nivel_orcamento = document.querySelector(
                    //       "#nivel-orcamento"
                    //     );

                    //     select_nivel_orcamento.selectedIndex = 0;

                    //     $("#descricao-nivel-orcamento").val("");

                    //     houveCliqueNaTabela = false;

                    //     linhaSelecionada = 0;

                    //     // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                    //     function formatarTotais(valor) {
                    //       if (isNaN(valor)) return "";
                    //       let numero = parseFloat(valor).toFixed(2); // 2 casas
                    //       let partes = numero.split(".");
                    //       partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    //       return "R$ " + partes.join(",");
                    //     }

                    //     let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                    //     let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                    //     $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));

                    //     if (retorno_orcamento > 0) {

                    //       //ESTOU COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA

                    //       // trata_busca_cadastramento_obra_reserva(
                    //       //   event,
                    //       //   recebe_codigo_obra_controla_registro_reserva
                    //       // );

                    //       // trata_busca_cadastramento_unidade_construtiva_reserva(
                    //       //   event,
                    //       //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                    //       // );

                    //       // trata_busca_cadastramento_insumo_reserva(event);

                    //       // trata_busca_cadastramento_tabela_reserva(event);

                    //       // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                    //       // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                    //       // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                    //       // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                    //       //   event
                    //       // );

                    //       // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                    //       // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                    //       // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                    //       // trata_busca_cadastramento_tabela_servico_reserva(event);

                    //       // trata_busca_cadastramento_tabela_composicao_reserva(event);

                    //       informacoes_orcamento_niveis.length = 0;

                    //       // $.ajax({
                    //       //   url: "../../API/ControleRegistroReservaAPI.php",
                    //       //   type: "post",
                    //       //   dataType: "json",
                    //       //   data: {
                    //       //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                    //       //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                    //       //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                    //       //     valor_gravacao_registros_reserva:
                    //       //       recebe_controle_reserva,
                    //       //     valor_codigo_unidade_construtiva_registro_reserva:
                    //       //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                    //       //     processo_controle_registro_reserva:
                    //       //       "inserir_controle_registro_reserva",
                    //       //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                    //       //   },
                    //       //   success: function (retorno_controla_registro_reserva) {
                    //       //     debugger;

                    //       //     if (retorno_controla_registro_reserva != "") {
                    //       //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                    //       //         "Serviço gravado com sucesso"
                    //       //       );
                    //       //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                    //       //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                    //       //       busca_orcamentos();
                    //       //     }
                    //       //   },
                    //       //   error: function (xhr, status, error) { },
                    //       // });
                    //     }
                    //   },
                    //   error: function (xhr, status, error) {
                    //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                    //       "Falha ao gravar serviço:" + error
                    //     );
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                    //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                    //   },
                    // });


                    // console.log(linhaSelecionada);

                      // // busca todos os serviços abaixo do registro selecionado (popula recebe_servicos_abaixo_selecionado)
                      // await executaBuscarServicosAbaixoRegistroSelecionado(registro_pai);
                      // console.log(recebe_servicos_abaixo_selecionado);

                      // // ----------------------------------------------
                      // // Função: retorna o *último* serviço (maior sufixo) da subetapa informada
                      // // ----------------------------------------------
                      // function obterInfoPorPrefixo(arrayServicos, referenciaBase) {
                      //   if (!Array.isArray(arrayServicos) || !referenciaBase) return null;

                      //   const prefixoBase = referenciaBase.split('.').slice(0, 3).join('.'); // ex: "02.001.001"

                      //   // filtra apenas serviços que começam com prefixoBase + '.'
                      //   const servicosDaSubetapa = arrayServicos.filter(item =>
                      //     typeof item.referencia_orcamento_reserva === 'string' &&
                      //     item.referencia_orcamento_reserva.startsWith(prefixoBase + '.')
                      //   );

                      //   if (servicosDaSubetapa.length === 0) return null;

                      //   // ordena pelo sufixo numérico (.001, .002, ...)
                      //   servicosDaSubetapa.sort((a, b) => {
                      //     const numA = parseInt(a.referencia_orcamento_reserva.split('.')[3] || '0', 10);
                      //     const numB = parseInt(b.referencia_orcamento_reserva.split('.')[3] || '0', 10);
                      //     return numA - numB;
                      //   });

                      //   const ultimoServico = servicosDaSubetapa[servicosDaSubetapa.length - 1];
                      //   return {
                      //     nivel_orcamento_reserva: ultimoServico.nivel_orcamento_reserva,
                      //     referencia_orcamento_reserva: ultimoServico.referencia_orcamento_reserva
                      //   };
                      // }

                      // // ----------------------------------------------
                      // // Função: encontra serviços posteriores (ou do mesmo ramo) para possível reajuste
                      // // ----------------------------------------------
                      // function encontrarServicosPosteriores(lista, ramoSelecionado) {
                      //   function normalizarRamo(ramo) {
                      //     let partes = ramo.split('.');
                      //     while (partes.length < 3) partes.push('000');
                      //     return partes.slice(0, 3).join('.');
                      //   }

                      //   function referenciaParaNumero(ref) {
                      //     // converte "02.001.001" -> "002001001" -> número para comparar
                      //     return parseInt(ref.split('.').map(x => x.padStart(3, '0')).join(''), 10);
                      //   }

                      //   const ramoBase = normalizarRamo(ramoSelecionado);
                      //   const baseNum = referenciaParaNumero(ramoBase);

                      //   return lista.filter(item => {
                      //     if (typeof item.referencia_orcamento_reserva !== 'string') return false;
                      //     const partes = item.referencia_orcamento_reserva.split('.');
                      //     if (partes.length !== 4) return false; // queremos só serviços (4 blocos)
                      //     const ref3Blocos = partes.slice(0, 3).join('.');
                      //     const refNum = referenciaParaNumero(ref3Blocos);
                      //     return refNum >= baseNum; // mesmo ramo ou posteriores
                      //   });
                      // }

                      // // usa as funções acima
                      // let resultado = obterInfoPorPrefixo(recebe_servicos_abaixo_selecionado, referencia_orcamento);
                      // servicosPosteriores = encontrarServicosPosteriores(recebe_servicos_abaixo_selecionado, referencia_orcamento);

                      // console.log("Serviços posteriores/encontrados:", servicosPosteriores);

                      // // ordena por referência para manter sequência lógica
                      // ordenar_por_referencia_servicos_abaixo = servicosPosteriores.sort((a, b) => {
                      //   const partesA = a.referencia_orcamento_reserva.split('.').map(Number);
                      //   const partesB = b.referencia_orcamento_reserva.split('.').map(Number);
                      //   for (let i = 0; i < Math.max(partesA.length, partesB.length); i++) {
                      //     const valA = partesA[i] || 0;
                      //     const valB = partesB[i] || 0;
                      //     if (valA !== valB) return valA - valB;
                      //   }
                      //   return 0;
                      // });

                      // console.log("Ordenados", ordenar_por_referencia_servicos_abaixo);

                      // // -------------------------------
                      // // CÁLCULO INTELIGENTE DO NÍVEL
                      // // -------------------------------
                      // let ultimoServicoNivel;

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
                      // let recebe_nivel_referencia_incrementado;
                      // // nível do novo serviço
                      // recebe_nivel_referencia_incrementado = Number(ultimoServicoNivel) + 1;

                      // console.log("Último serviço (subetapa):", resultado);
                      // console.log("Último serviço nível usado para cálculo:", ultimoServicoNivel);
                      // console.log("Novo nível incrementado:", recebe_nivel_referencia_incrementado);

                      // // -------------------------------
                      // // MONTA A NOVA REFERÊNCIA (.001, .002 ou .00N conforme o caso)
                      // // -------------------------------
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

                      // // armazena resultado para ser enviado
                      // recebe_referencia_orcamento_valor_total = codigoServico;

                      // // -------------------------------
                      // // PREPARA O REGISTRO E FAZ A GRAVAÇÃO (AJAX existente)
                      // // -------------------------------
                      // const registro_gerado_apos_selacao = [];

                      // const recebe_descricao_orcamento_servico = $("#nome-servico-orcamento").val();
                      // const recebe_quantidade_orcamento = $("#quantidade-orcada-servico-orcamento").val();
                      // const recebe_sigla_unidade_orcamento = $("#sigla-um-servico-orcamento").val();
                      // const recebe_preco_unitario_orcamento = $("#pu-servico-orcamento").val();

                      // const apenasNumeros = (recebe_preco_unitario_orcamento || '').replace(/\D/g, '');
                      // const preco_unitario_orcamento_com_decimal = parseFloat(apenasNumeros.replace(',', '.')) || 0;
                      // const recebe_preco_total_orcamento_servico = (Number(recebe_quantidade_orcamento) || 0) * preco_unitario_orcamento_com_decimal;

                      // registro_gerado_apos_selacao.push({
                      //   nivel: recebe_nivel_referencia_incrementado,
                      //   referencia: recebe_referencia_orcamento_valor_total,
                      //   descricao: recebe_descricao_orcamento_servico,
                      //   quantidade: recebe_quantidade_orcamento,
                      //   unidade: recebe_sigla_unidade_orcamento,
                      //   preco_unitario: apenasNumeros,
                      //   preco_total: recebe_preco_total_orcamento_servico,
                      //   codigo_servico: $("#codigo-servico-orcamento-obra").val(),
                      //   codigo_obra: $("#numero-obra").val(),
                      //   nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                      //   registro_selecionado: 1,
                      //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                      // });

                      // // envia novo serviço para o backend
                      // $.ajax({
                      //   url: "../../API/OrcamentoAPI.php",
                      //   type: "POST",
                      //   dataType: "json",
                      //   data: {
                      //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                      //     valor_gravacao_registros_reserva: recebe_controle_reserva,
                      //     processo_orcamento: "inserir_orcamento_apos_selecionado",
                      //     valor_orcamento_apos_selecionado: registro_gerado_apos_selacao
                      //   },
                      //   success: async function (retorno_orcamento) {
                      //     console.log("Novo serviço inserido:", retorno_orcamento);
                      //     // recarrega a listagem

                      //     // ------------------------------------
                      //     // REAJUSTE: apenas serviços de SUBETAPAS POSTERIORES
                      //     // ------------------------------------
                      //     if (ordenar_por_referencia_servicos_abaixo && ordenar_por_referencia_servicos_abaixo.length > 0) {
                      //       const registros_reajustar = [];
                      //       const prefixoAtualComparacao = prefixoAtual; // ex: "02.001.001"

                      //       ordenar_por_referencia_servicos_abaixo.forEach(servico => {
                      //         const prefixoServico = servico.referencia_orcamento_reserva.split('.').slice(0, 3).join('.');

                      //         // ignora serviços da subetapa clicada
                      //         if (prefixoServico === prefixoAtualComparacao) return;

                      //         // só reajusta se for posterior (string compare funciona graças aos blocos já zero-padded)
                      //         if (prefixoServico > prefixoAtualComparacao) {
                      //           registros_reajustar.push({
                      //             novo_nivel_servico_atualizado_abaixo_selecionado: Number(servico.nivel_orcamento_reserva) + 1,
                      //             referencia_servico_atualizado_abaixo_selecionado: servico.referencia_orcamento_reserva,
                      //             codigo_servico_atualizado_abaixo_selecionado: servico.codigo_orcamento_reserva
                      //           });
                      //         }
                      //       });

                      //       if (registros_reajustar.length > 0) {
                      //         $.ajax({
                      //           url: "../../API/OrcamentoAPI.php",
                      //           type: "POST",
                      //           dataType: "json",
                      //           data: {
                      //             processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                      //             valores_registros_servicos_abaixo_selecionado: registros_reajustar,
                      //           },
                      //           success: function (retorno) {
                      //             console.log("Serviços reajustados:", retorno);
                      //             busca_orcamentos();
                      //           },
                      //           error: function (xhr, status, error) {
                      //             console.log("Erro ao reajustar serviços:", error);
                      //           },
                      //         });
                      //       }
                      //     }

                      //     // mensagem visual
                      //     $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravado com sucesso");
                      //     $("#exibi-mensagem-orcamento-cadastrado").stop(true, true).show().delay(50).fadeOut(4000);
                      //   },
                      //   error: function (xhr, status, error) {
                      //     console.log("Erro ao gravar novo serviço:", error);
                      //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html("Falha ao gravar serviço: " + error);
                      //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show().fadeOut(4000);
                      //   },
                      // });


                      //convesar com o henrique se tem necessidade de gerar serviços abaixo de subetapas que ja possuem serviços ou nao precisa
                      // let recebe_nivel_orcamento_incrementado;

                      // await executaBuscaNivelOrcamento();
                      // await executarBuscaEtapa();
                      // await executarBuscaSubEtapa();
                      // await executarBuscaSubEtapaOrcamentoReserva();
                      // await executaBuscaNivelOrcamentoReserva();

                      // // Executa a busca inicial
                      // await executaBuscaReferenciaServicoOrcamentoReserva(nivel);

                      // await executaBuscarServicosAbaixoRegistroSelecionado(registro_pai);


                      // console.log(recebe_referencia_nivel_orcamento);
                      // console.log(recebe_etapa_servico_orcamento);
                      // console.log(recebe_subetapa_servico_orcamento);
                      // console.log(recebe_referencia_nivel_celula_construtiva_orcamento_reserva);
                      // console.log(recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva);

                      // await executaBuscarNivelServicoAnteriorEtapaSelecionado(referencia_orcamento);

                      // console.log(recebe_nivel_anterior_servico_etapa_selecionado);

                      // console.log(recebe_servicos_abaixo_selecionado);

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

                      // // Usa a referencia_orcamento diretamente e adiciona .001
                      // let novaReferencia = `${referencia_orcamento}.001`;

                      // // Incremento de nível (mantido caso precise usar em outra lógica)
                      // // recebe_nivel_orcamento_incrementado = recebe_referencia_servico_orcamento_reserva.nivel_orcamento_reserva + 1;
                      // recebe_nivel_orcamento_incrementado = recebe_nivel_anterior_servico_etapa_selecionado.nivel_orcamento_reserva + 1;

                      // // Salva a nova referência
                      // let recebe_referencia_orcamento_valor_total = novaReferencia;
                      // let codigoServico = novaReferencia;

                      // console.log("Nova referência gerada:", codigoServico);


                      // // Armazena o resultado
                      // recebe_referencia_orcamento_valor_total = codigoServico;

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

                      // // await trata_busca_cadastramento_orcamentos_reserva(recebe_codigo_obra_orcamento_geral, recebe_nome_unidade_construtiva_geral);

                      // registro_gerado_apos_selacao.push({
                      //   nivel: recebe_nivel_orcamento_incrementado,
                      //   referencia: recebe_referencia_orcamento_valor_total,
                      //   descricao: recebe_descricao_orcamento_servico,
                      //   quantidade: recebe_quantidade_orcamento,
                      //   unidade: recebe_sigla_unidade_orcamento,
                      //   preco_unitario: apenasNumeros,
                      //   preco_total: recebe_preco_total_orcamento_servico,
                      //   codigo_servico: recebe_codigo_servico_orcamento,
                      //   codigo_obra: recebe_codigo_obra,
                      //   nome_unidade_construtiva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro),
                      //   // registro_colado: "",
                      //   // registro_pai_colado:"",
                      //   registro_selecionado: 1,
                      //   pai_selecionado: recebe_codigo_orcamento_registro_selecionado
                      // });

                      // $.ajax({
                      //   url: "../../API/OrcamentoAPI.php",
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

                      //     // 👉 Totais (Preço Total, Unidade, Obra): 2 casas decimais
                      //     function formatarTotais(valor) {
                      //       if (isNaN(valor)) return "";
                      //       let numero = parseFloat(valor).toFixed(2); // 2 casas
                      //       let partes = numero.split(".");
                      //       partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                      //       return "R$ " + partes.join(",");
                      //     }

                      //     let recebe_total_orcado_novo_servico = apenasNumeros * recebe_quantidade_orcamento * numeroRepeticoes;

                      //     let recebe_total_orcado_unidade_construtiva_atualizado = totalOrcadoUnidade + recebe_total_orcado_novo_servico;

                      //     let registros_servicos_abaixo_reorganizados = [];

                      //     let recebe_referencia_registros_irmaos_servicos_reajustados = Array();

                      //     $("#corpo-mensagem-orcamento-cadastrado").html("Serviço gravada com sucesso");

                      //     const mensagem = $("#exibi-mensagem-orcamento-cadastrado");

                      //     mensagem.stop(true, true).show().css("opacity", 1); // Para animações pendentes
                      //     mensagem.delay(50).fadeOut(4000); // Pequeno delay para garantir exibição antes do fade

                      //     $("#total-orcado-planilha-orcamento-atual-obra").val(formatarTotais(recebe_total_orcado_unidade_construtiva_atualizado));

                      //     if (ordenar_por_referencia_servicos_abaixo.length > 0) {
                      //       let registros_servicos_abaixo_selecionado_reorganizados = [];

                      //       for (let index = 0; index < ordenar_por_referencia_servicos_abaixo.length; index++) {
                      //         let referenciaAtual = ordenar_por_referencia_servicos_abaixo[index].referencia_orcamento_reserva;

                      //         // Verifica se a referência já está no array de referências reajustadas
                      //         let jaExiste = recebe_referencia_registros_irmaos_servicos_reajustados.includes(referenciaAtual);

                      //         if (!jaExiste) {
                      //           let recebe_incremento_servico_reorganizado = ++recebe_nivel_orcamento_incrementado;

                      //           registros_servicos_abaixo_selecionado_reorganizados.push({
                      //             novo_nivel_servico_atualizado_abaixo_selecionado: recebe_incremento_servico_reorganizado,
                      //             referencia_servico_atualizado_abaixo_selecionado: referenciaAtual,
                      //             codigo_servico_atualizado_abaixo_selecionado: ordenar_por_referencia_servicos_abaixo[index].codigo_orcamento_reserva
                      //           });

                      //           $.ajax({
                      //             url: "../../API/OrcamentoAPI.php",
                      //             type: 'POST',
                      //             dataType: "json",
                      //             data: {
                      //               processo_orcamento: "atualizar_registros_servicos_abaixo_selecionado",
                      //               valores_registros_servicos_abaixo_selecionado: registros_servicos_abaixo_selecionado_reorganizados,
                      //             },
                      //             success: function (retorno) {
                      //               debugger;
                      //               console.log(retorno);
                      //               recebe_referencia_registros_irmaos_servicos_reajustados.length = 0;
                      //             },
                      //             error: function (xhr, status, error) {
                      //               console.log("Erro ao atualizar registros:" + error);
                      //               reject(error);
                      //             },
                      //           });
                      //         }
                      //       }

                      //     }

                      //     busca_orcamentos();

                      //     console.log(retorno_orcamento);

                      //     informacoes_orcamento_niveis.length = 0;

                      //     let select_nivel_orcamento = document.querySelector(
                      //       "#nivel-orcamento"
                      //     );

                      //     select_nivel_orcamento.selectedIndex = 0;

                      //     $("#descricao-nivel-orcamento").val("");

                      //     houveCliqueNaTabela = false;

                      //     linhaSelecionada = 0;

                      //     if (retorno_orcamento > 0) {

                      //       //COMENTANDO POIS ESTA DENTRO DE CONTROLE REGISTRO RESERVA
                      //       // trata_busca_cadastramento_obra_reserva(
                      //       //   event,
                      //       //   recebe_codigo_obra_controla_registro_reserva
                      //       // );

                      //       // trata_busca_cadastramento_unidade_construtiva_reserva(
                      //       //   event,
                      //       //   recebe_codigo_unidade_construtiva_controla_registro_reserva
                      //       // );

                      //       // trata_busca_cadastramento_insumo_reserva(event);

                      //       // trata_busca_cadastramento_tabela_reserva(event);

                      //       // trata_busca_cadastramento_tabela_grupo_insumos_principal_reserva(event);

                      //       // trata_busca_cadastramento_tabela_grupo_insumos_secundarios_reserva(event);

                      //       // trata_busca_cadastramento_tabela_grupo_servicos_principal_reserva(event);

                      //       // trata_busca_cadastramento_tabela_grupos_servicos_secundarios_reserva(
                      //       //   event
                      //       // );

                      //       // trata_busca_cadastramento_tabela_unidade_medida_insumos_reserva(event);

                      //       // trata_busca_cadastramento_tabela_unidade_medida_servicos_reserva(event);

                      //       // trata_busca_cadastramento_tabela_detalhes_reserva(event);

                      //       // trata_busca_cadastramento_tabela_servico_reserva(event);

                      //       // trata_busca_cadastramento_tabela_composicao_reserva(event);

                      //       informacoes_orcamento_niveis.length = 0;

                      //       // $.ajax({
                      //       //   url: "../../API/ControleRegistroReservaAPI.php",
                      //       //   type: "post",
                      //       //   dataType: "json",
                      //       //   data: {
                      //       //     //valor_controle_registro_reserva:recebe_gravar_registros_tabelas_reserva,
                      //       //     valor_codigo_obra_orcamento: recebe_codigo_obra,
                      //       //     valor_tipo_nivel_orcamento: recebe_tipo_nivel_orcamento,
                      //       //     valor_gravacao_registros_reserva:
                      //       //       recebe_controle_reserva,
                      //       //     valor_codigo_unidade_construtiva_registro_reserva:
                      //       //       recebe_codigo_unidade_construtiva_controle_registro_reserva,
                      //       //     processo_controle_registro_reserva:
                      //       //       "inserir_controle_registro_reserva",
                      //       //     valor_nome_unidade_construtiva_registro_reserva: decodeURIComponent(recebe_nome_unidade_construtiva_geral_parametro)
                      //       //   },
                      //       //   success: function (retorno_controla_registro_reserva) {
                      //       //     debugger;

                      //       //     if (retorno_controla_registro_reserva != "") {
                      //       //       $("#corpo-mensagem-servico-orcamento-cadastrado").html(
                      //       //         "Serviço gravado com sucesso"
                      //       //       );
                      //       //       $("#exibi-mensagem-servico-orcamento-cadastrado").show();
                      //       //       $("#exibi-mensagem-servico-orcamento-cadastrado").fadeOut(4000);

                      //       //       busca_orcamentos();
                      //       //     }
                      //       //   },
                      //       //   error: function (xhr, status, error) { },
                      //       // });
                      //     }
                      //   },
                      //   error: function (xhr, status, error) {
                      //     $("#corpo-mensagem-falha-ao-cadastrar-orcamento").html(
                      //       "Falha ao gravar serviço:" + error
                      //     );
                      //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").show();
                      //     $("#exibi-mensagem-falha-ao-cadastrar-orcamento").fadeOut(4000);
                      //   },
                      // });