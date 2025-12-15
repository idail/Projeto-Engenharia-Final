// function buscarServicoMaisProximo(registros, etapa) {
  //   const etapaComPonto = etapa.endsWith('.') ? etapa : etapa + '.';

  //   // 1. Tenta encontrar o primeiro serviço que pertence exatamente à etapa
  //   const servicoNaEtapa = registros.find(reg =>
  //     reg.referencia_orcamento_reserva?.startsWith(etapaComPonto) &&
  //     /^\d{2}\.\d{3}\.\d{3}\.\d{3}$/.test(reg.referencia_orcamento_reserva)
  //   );
  //   if (servicoNaEtapa) return servicoNaEtapa;

  //   // 2. Tenta encontrar o último serviço anterior à etapa
  //   for (let i = registros.length - 1; i >= 0; i--) {
  //     const ref = registros[i].referencia_orcamento_reserva;
  //     if (
  //       ref &&
  //       ref < etapa &&
  //       /^\d{2}\.\d{3}\.\d{3}\.\d{3}$/.test(ref)
  //     ) {
  //       return registros[i];
  //     }
  //   }

  //   // 3. Tenta encontrar o primeiro serviço depois da etapa
  //   const servicoPosterior = registros.find(reg =>
  //     reg.referencia_orcamento_reserva &&
  //     reg.referencia_orcamento_reserva > etapa &&
  //     /^\d{2}\.\d{3}\.\d{3}\.\d{3}$/.test(reg.referencia_orcamento_reserva)
  //   );
  //   if (servicoPosterior) return servicoPosterior;

  //   // Nada encontrado
  //   return null;
  // }


  // recebe_nivel_orcamento_servico = recebe_nivel_ultimo_servico_selecionado_antes_do_item_selecionado_recortar.nivel_orcamento_reserva + 1;





                      // if (registrosRecortados[orcamento].nivel_orcamento < recebe_maior_nivel_registros_recortados) {
                      //   // recebe_novo_nivel_orcamento_servico = retorno_referencia_orcamento.nivel + 1;
                      //   recebe_novo_nivel_orcamento_servico = recebe_maior_nivel_registros_recortados + 1;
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
                      //   } else {
                      //     recebe_nivel_orcamento_servico = registrosRecortados[orcamento].nivel_orcamento;
                      //     console.log(recebe_nivel_orcamento_servico);
                      //   }
                      // }

                      // if (registrosRecortados[orcamento].nivel_orcamento < recebe_maior_nivel_registros_recortados) {
                      //   // recebe_novo_nivel_orcamento_servico = retorno_referencia_orcamento.nivel + 1;
                      //   recebe_novo_nivel_orcamento_servico = recebe_maior_nivel_registros_recortados + 1;
                      //   recebe_nivel_orcamento_servico = recebe_novo_nivel_orcamento_servico;
                      //   console.log(recebe_nivel_orcamento_servico);
                      // }

                      // let recebe_nivel_etapa_subetapa_orcamento_recortado = recebe_referencia_orcamento_recortado.substring(11, 14);

                      // let recebe_nivel_etapa_subetapa_orcamento_selecionado = retorno_referencia_orcamento.referencia.substring(0, 10);