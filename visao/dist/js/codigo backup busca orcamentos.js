$.ajax({
        url: "http://localhost/Projeto-Controle-Engenharia/API/OrcamentoAPI.php",
        type: "get",
        dataType: "json",
        data: {
          processo_orcamento: "busca_orcamentos",
          valor_codigo_obra: recebe_codigo_obra_orcamento_geral,
          valor_nome_unidade_construtiva: recebe_nome_unidade_construtiva_geral,
          valor_controle_registro_reserva: recebe_controle_registro_reserva_geral,
        },
        success: function (retorno_orcamento) {
          debugger;
          if (retorno_orcamento.length > 0) {
            let tabela = "";
            registros = []; // Limpar registros antes de preenchê-los

            for (let i = 0; i < retorno_orcamento.length; i++) {
              $("#quantidade-registros-orcamentos").html(retorno_orcamento.length);

              //let recebe_quantidade_total_orcado_planilha_orcamento_atual;
              //let recebe_preco_unitario_total_orcado_planilha_orcamento_atual;
              let recebe_total_planilha_orcamento_atual;
              let recebe_total_orcamento_obra;
              // if(orcamento.quantidade_orcada_orcamento !== "")
              //   recebe_quantidade_total_orcado_planilha_orcamento_atual = orcamento.quantidade_orcada_orcamento;

              // if(orcamento.preco_unitario_orcamento !== "")
              //   recebe_preco_unitario_total_orcado_planilha_orcamento_atual =

              if (
                retorno_orcamento[i].preco_total !== "" &&
                retorno_orcamento[i].preco_total !== null
              )
                recebe_total_planilha_orcamento_atual =
                  retorno_orcamento[i].preco_total;
              else recebe_total_planilha_orcamento_atual = 0;

              if (
                retorno_orcamento[i].preco_total !== "" &&
                retorno_orcamento[i].preco_total !== null
              )
                recebe_total_orcamento_obra = retorno_orcamento[i].preco_total;
              else recebe_total_orcamento_obra = 0;

              $("#total-orcado-planilha-orcamento-atual-obra").val(
                recebe_total_planilha_orcamento_atual
              );
              $("#total-orcado-planilhas-orcamento-obra").val(
                recebe_total_orcamento_obra
              );

              let totalAtual =
                parseFloat(
                  $("#total-orcado-planilha-orcamento-atual-obra").val()
                ) || 0;
              let totalObra =
                parseFloat($("#total-orcado-planilhas-orcamento-obra").val()) || 0;

              $("#total-orcado-planilha-orcamento-atual-obra")
                .maskMoney({
                  prefix: "R$ ",
                  thousands: ".",
                  decimal: ",",
                  precision: 4,
                })
                .maskMoney("mask", totalAtual);

              $("#total-orcado-planilhas-orcamento-obra")
                .maskMoney({
                  prefix: "R$ ",
                  thousands: ".",
                  decimal: ",",
                  precision: 4,
                })
                .maskMoney("mask", totalObra);

              let orcamento = retorno_orcamento[i];
              registros.push({
                id: orcamento.codigo,
                selecionado: false,
                index: i,
              });

              let recebe_td_alteracao_composicao_orcamento;

              if (retorno_orcamento[i].quantidade !== null) {
                recebe_td_alteracao_composicao_orcamento = "<td><a href='#' id='busca-servico-composicao-orcamento' data-codigo-servico-orcamento='" +
                  (orcamento.codigo_servico
                    ? orcamento.codigo_servico
                    : "") +
                  "'><i class='fas fa-pencil-alt' title='Alterar Composição'></i></td>";
              } else {
                recebe_td_alteracao_composicao_orcamento = "";
              }

              tabela +=
                "<tr data-index='" +
                i +
                "' onclick='selecionarRegistro(" +
                i +
                ")' data-nivel-orcamento='" + orcamento.nivel + "'" +
                "data-codigo-orcamento='" + orcamento.codigo + "' data-codigo-servico='" + orcamento.codigo_servico + "' data-referencia-orcamento='" + orcamento.referencia + "'>" +
                "<td><input type='checkbox' name='valor_registro_orcamento' value='" +
                orcamento.codigo +
                "' class='checkbox-orcamento' onclick='marcarManual(" +
                i +
                "); desmarcarManual(" +
                i +
                ")'></td>" +
                "<td><b>" +
                orcamento.nivel +
                "</b></td>" +
                "<td><b>" +
                orcamento.referencia +
                "</b></td>" +
                "<td><b>" +
                orcamento.descricao +
                "</b></td>" +
                "<td>" +
                (orcamento.quantidade ? orcamento.quantidade : "") +
                "</td>" +
                "<td>" +
                (orcamento.unidade ? orcamento.unidade : "") +
                "</td>" +
                "<td>" +
                (orcamento.preco_unitario ? orcamento.preco_unitario : "") +
                "</td>" +
                "<td>" +
                (orcamento.preco_total ? orcamento.preco_total : "") +
                "</td>" +
                recebe_td_alteracao_composicao_orcamento +
                "<td><a href='#'><i class='fas fa-trash' title='Excluir Registro'></i></a></td>" +
                "</tr>";
            }

            document.getElementById("registros-orcamentos").innerHTML = tabela;
          } else {
            document.getElementById("registros-orcamentos").innerHTML =
              "<tr style='text-align: center; vertical-align: middle;'><td colspan='10' style='text-align: center;'>Nenhum registro localizado</td></tr>";
          }
        },
        error: function (xhr, status, error) {
          $("#corpo-mensagem-falha-falha-busca-orcamento").html(
            "Falha ao buscar orçamentos: " + error
          );
          $("#exibi-mensagem-falha-falha-busca-orcamento").show().fadeOut(4000);
        },
      });