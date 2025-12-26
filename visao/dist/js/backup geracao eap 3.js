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