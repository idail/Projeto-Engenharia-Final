// for (let filhos = 0; filhos < retorno_filhos_reorganizar.length; filhos++) {
                //   let recebe_codigo_orcamento_filho_reorganizar = retorno_filhos_reorganizar[filhos].codigo_orcamento_reserva;

                //   if (retorno_filhos_reorganizar[filhos].referencia_orcamento_reserva.length === 14) {
                //     let recebe_nivel_orcamento_filho = retorno_filhos_reorganizar[filhos].nivel_orcamento_reserva;

                //     let recebe_referencia_orcamento_filho = retorno_filhos_reorganizar[filhos].referencia_orcamento_reserva;

                //     if (recebe_novo_nivel_orcamento_servico === recebe_nivel_orcamento_filho) {
                //       recebe_novo_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico + 1;
                //     } else {
                //       recebe_novo_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico + 1;
                //     }

                //     let recebe_nivel_referencia_orcamento_filho = recebe_referencia_orcamento_filho.substring(13, 14);

                //     let recebe_nveil_referencia_orcamento_filho_inteiro = parseInt(recebe_nivel_referencia_orcamento_filho);

                //     let recebe_nivel_etapa_subetapa_orcamento_filho = recebe_referencia_orcamento_filho.substring(0, 10);

                //     let recebe_novo_servico_orcamento_reorganizado;

                //     if (recebe_novo_nivel_orcamento_selecionado === recebe_nveil_referencia_orcamento_filho_inteiro) {
                //       recebe_nveil_referencia_orcamento_filho_inteiro = recebe_nveil_referencia_orcamento_filho_inteiro + 1;

                //       recebe_novo_servico_orcamento_reorganizado =
                //         recebe_nivel_etapa_subetapa_orcamento_filho + ".00" + recebe_nveil_referencia_orcamento_filho_inteiro;

                //       console.log(recebe_novo_servico_orcamento_reorganizado);
                //     } else {
                //       recebe_nveil_referencia_orcamento_filho_inteiro = recebe_nveil_referencia_orcamento_filho_inteiro + 1;

                //       recebe_novo_servico_orcamento_reorganizado =
                //         recebe_nivel_etapa_subetapa_orcamento_filho + ".00" + recebe_nveil_referencia_orcamento_filho_inteiro;

                //       console.log(recebe_novo_servico_orcamento_reorganizado);
                //     }

                //     recebe_registros_filhos_reorganizar.push({
                //       novo_nivel_colado_reorganizado: recebe_novo_nivel_orcamento_servico,
                //       referencia_registro_colado_reorganizado: recebe_novo_servico_orcamento_reorganizado,
                //       codigo_servico_colado_gravado: recebe_codigo_orcamento_filho_reorganizar,
                //       tamanho_referencia_registro_reorganizar: 14
                //     });

                //     console.log(recebe_registros_filhos_reorganizar);
                //   }
                // }

                // if (verifica_registros_iguais) {

                // } else {

                // }


                // $.ajax({
                //   url: "../../API/OrcamentoAPI.php",
                //   type: 'POST',
                //   dataType: "json",
                //   data: {
                //     processo_orcamento: "atualizar_registros_filhos_reorganizar",
                //     valores_registros_filhos_reorganizar_orcamento: recebe_registros_filhos_reorganizar,
                //   },
                //   success: function (retorno_atualizar_registros_filhos) {
                //     debugger;

                //     console.log(retorno_atualizar_registros_filhos);

                //     if (retorno_atualizar_registros_filhos[0] === true) {
                //       busca_orcamentos();
                //     }
                //   },
                //   error: function (xhr, status, error) {
                //     console.log(error);
                //   },
                // });

                // for (let index = 0; index < retorno_filhos_reorganizar.length; index++) {
                //   // let recebe_nivel_registro_servico_abaixo_selecionado_convertido_inteiro = parseInt(retorno_filhos_reorganizar[index].nivel_orcamento_reserva);

                //   let recebe_novo_nivel_servico_orcamento = recebe_maior_nivel_registros_copiados + 1;

                //   registros_servicos_abaixo_reorganizados.push({
                //     novo_nivel_servico_atualizado_abaixo_selecionado: recebe_novo_nivel_servico_orcamento,
                //     referencia_servico_atualizado_abaixo_selecionado: retorno_filhos_reorganizar[index].referencia_orcamento_reserva,
                //     codigo_servico_atualizado_abaixo_selecionado: retorno_filhos_reorganizar[index].codigo_orcamento_reserva
                //   });

                //   recebe_maior_nivel_registros_copiados++;
                // }