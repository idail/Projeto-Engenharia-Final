<?php
//é importado a classe unidademedidacontroladora.php
require("../controladora/OrcamentoControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");

$orcamento_controladora = new OrcamentoControladora();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $processo_orcamento = $_POST["processo_orcamento"];

    if (!empty($_POST["valor_gravacao_registros_reserva"]))
        $recebe_gravacao_registros_reserva = $_POST["valor_gravacao_registros_reserva"];

    if (!empty($recebe_gravacao_registros_reserva)) {
        $recebe_gravacao_registros_reserva_convertido_booleana = filter_var($recebe_gravacao_registros_reserva, FILTER_VALIDATE_BOOL);

        if ($recebe_gravacao_registros_reserva_convertido_booleana) {
            if ($processo_orcamento === "inserir_orcamento") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                if ($recebe_tipo_nivel_orcamento === "celula_construtiva") {
                    $recebe_nivel_orcamento = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_codigo_servico_orcamento = $_POST["valor_codigo_servico_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (!empty($recebe_nivel_orcamento) && !empty($recebe_referencia_orcamento) && !empty($recebe_descricao_orcamento) && !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento)) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva = $orcamento_controladora->cadastrarOrcamento(
                            $recebe_nivel_orcamento,
                            $recebe_referencia_orcamento,
                            $recebe_descricao_orcamento,
                            "",
                            "",
                            "",
                            "",
                            $recebe_tipo_nivel_orcamento,
                            $recebe_codigo_obra_orcamento,
                            $recebe_codigo_servico_orcamento,
                            $recebe_gravacao_registros_reserva_convertido_booleana,
                            $recebe_nome_unidade_construtiva_orcamento,
                            ""
                        );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "etapa") {
                    $recebe_nivel_orcamento_etapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_etapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_etapa = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento_etapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_codigo_servico_orcamento = $_POST["valor_codigo_servico_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (!empty($recebe_nivel_orcamento_etapa) && !empty($recebe_referencia_orcamento_etapa) && !empty($recebe_descricao_orcamento_etapa) && !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento_etapa)) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva = $orcamento_controladora->cadastrarOrcamento(
                            $recebe_nivel_orcamento_etapa,
                            $recebe_referencia_orcamento_etapa,
                            $recebe_descricao_orcamento_etapa,
                            "",
                            "",
                            "",
                            "",
                            $recebe_tipo_nivel_orcamento,
                            $recebe_codigo_obra_orcamento_etapa,
                            $recebe_codigo_servico_orcamento,
                            $recebe_gravacao_registros_reserva_convertido_booleana,
                            $recebe_nome_unidade_construtiva_orcamento,
                            ""
                        );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "subetapa") {
                    $recebe_nivel_orcamento_subetapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_subetapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_subetapa = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento_subetapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_codigo_servico_orcamento = $_POST["valor_codigo_servico_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (!empty($recebe_nivel_orcamento_subetapa) && !empty($recebe_referencia_orcamento_subetapa) && !empty($recebe_descricao_orcamento_subetapa) && !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento_subetapa)) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento_subetapa,
                                $recebe_referencia_orcamento_subetapa,
                                $recebe_descricao_orcamento_subetapa,
                                "",
                                "",
                                "",
                                "",
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento_subetapa,
                                $recebe_codigo_servico_orcamento,
                                $recebe_gravacao_registros_reserva_convertido_booleana,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "servico") {
                    $recebe_nivel_orcamento_subetapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_subetapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_subetapa = $_POST["valor_descricao_orcamento"];
                    $recebe_quantidade_orcada_orcamento = $_POST["valor_quantidade_orcamento"];
                    $recebe_sigla_orcamento = $_POST["valor_unidade_orcamento"];
                    $recebe_preco_unitario_orcamento = $_POST["valor_preco_unitario_orcamento"];
                    $recebe_preco_total_orcamento = $_POST["valor_preco_total_orcamento"];
                    $recebe_codigo_obra_orcamento_subetapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_codigo_servico_orcamento = $_POST["valor_codigo_servico_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (
                        !empty($recebe_nivel_orcamento_subetapa) && !empty($recebe_referencia_orcamento_subetapa) && !empty($recebe_descricao_orcamento_subetapa) && !empty($recebe_tipo_nivel_orcamento)
                        && !empty($recebe_sigla_orcamento) && !empty($recebe_preco_unitario_orcamento) && !empty($recebe_preco_total_orcamento) && !empty($recebe_codigo_obra_orcamento_subetapa && !empty($recebe_codigo_servico_orcamento))
                    ) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento_subetapa,
                                $recebe_referencia_orcamento_subetapa,
                                $recebe_descricao_orcamento_subetapa,
                                $recebe_quantidade_orcada_orcamento,
                                $recebe_sigla_orcamento,
                                $recebe_preco_unitario_orcamento,
                                $recebe_preco_total_orcamento,
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento_subetapa,
                                $recebe_codigo_servico_orcamento,
                                $recebe_gravacao_registros_reserva_convertido_booleana,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                }
            } else if ($processo_orcamento === "inserir_orcamento_apos_selecionado") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                $recebe_gravacao_registro_reserva = filter_var($_POST["valor_gravacao_registros_reserva"], FILTER_VALIDATE_BOOLEAN);
                $recebe_valor_orcamento_apos_selecionado = $_POST["valor_orcamento_apos_selecionado"];

                $resultado_cadastrar_orcamento_apos_selecionado = $orcamento_controladora->cadastrarOrcamentoGeradoAposSelecionado(
                    $recebe_tipo_nivel_orcamento,
                    $recebe_gravacao_registro_reserva,
                    $recebe_valor_orcamento_apos_selecionado
                );
                echo json_encode($resultado_cadastrar_orcamento_apos_selecionado);
            } else if ($processo_orcamento === "reorganizar_registro_filho_apos_gravar_selecionado") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                $recebe_gravacao_registro_reserva = $_POST["valor_gravacao_registros_reserva"];
                $recebe_valor_reorganizar_filho = $_POST["valor_reorganizar_filho"];

                $resultado_atualizar_registro_filho_apos_selecionado = $orcamento_controladora->atualizarRegistroFilhoAposGravacaoSelecionado(
                    $recebe_tipo_nivel_orcamento,
                    $recebe_valor_reorganizar_filho,
                    $recebe_gravacao_registro_reserva
                );

                echo json_encode($resultado_atualizar_registro_filho_apos_selecionado);
            } else if ($processo_orcamento === "inserir_registros_orcamento_principal_apos_exclusao_registros_antigos") {
                $recebe_registros_orcamento_principal = $_POST["valor_registros_orcamento_principal"];
                $resultado_cadatrar_registros_orcamento_principal = $orcamento_controladora->cadastrarOrcamentoReservaNoOrcamentoPrincipal($recebe_registros_orcamento_principal);
                echo json_encode($resultado_cadatrar_registros_orcamento_principal);
            } else if ($processo_orcamento === "cadastrar_orcamento_vindos_do_orcamento_principal_para_reserva") {
                $recebe_dados_gravar_orcamento_para_orcamento_reserva = $_POST["valor_dados_gravar_orcamento_para_orcamento_reserva"];
                $resultado_gravar_orcamento_para_orcamento_reserva =
                    $orcamento_controladora->cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva($recebe_dados_gravar_orcamento_para_orcamento_reserva);
                echo json_encode($resultado_gravar_orcamento_para_orcamento_reserva);
            }
        } else if ($recebe_gravacao_registros_reserva_convertido_booleana === false) {
            if ($processo_orcamento === "inserir_orcamento") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                if ($recebe_tipo_nivel_orcamento === "celula_construtiva") {
                    $recebe_nivel_orcamento = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (!empty($recebe_nivel_orcamento) && !empty($recebe_referencia_orcamento) && !empty($recebe_descricao_orcamento) && !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento)) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento,
                                $recebe_referencia_orcamento,
                                $recebe_descricao_orcamento,
                                "",
                                "",
                                "",
                                "",
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento,
                                "",
                                $recebe_gravacao_registros_reserva_convertido_booleana,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "etapa") {
                    $recebe_nivel_orcamento_etapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_etapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_etapa = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento_etapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (!empty($recebe_nivel_orcamento_etapa) && !empty($recebe_referencia_orcamento_etapa) && !empty($recebe_descricao_orcamento_etapa) && !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento_etapa)) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento_etapa,
                                $recebe_referencia_orcamento_etapa,
                                $recebe_descricao_orcamento_etapa,
                                "",
                                "",
                                "",
                                "",
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento_etapa,
                                "",
                                $recebe_gravacao_registros_reserva_convertido_booleana,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "subetapa") {
                    $recebe_nivel_orcamento_subetapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_subetapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_subetapa = $_POST["valor_descricao_orcamento"];
                    $recebe_codigo_obra_orcamento_subetapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    $verificaoes = $recebe_nivel_orcamento_subetapa . "-" . $recebe_referencia_orcamento_subetapa . "-" . $recebe_descricao_orcamento_subetapa .
                        "-" . $recebe_codigo_obra_orcamento_subetapa . "-" . $recebe_nome_unidade_construtiva_orcamento;

                    if (
                        !empty($recebe_nivel_orcamento_subetapa) && !empty($recebe_referencia_orcamento_subetapa) && !empty($recebe_descricao_orcamento_subetapa) &&
                        !empty($recebe_tipo_nivel_orcamento) && !empty($recebe_codigo_obra_orcamento_subetapa)
                    ) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento_subetapa,
                                $recebe_referencia_orcamento_subetapa,
                                $recebe_descricao_orcamento_subetapa,
                                "",
                                "",
                                "",
                                "",
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento_subetapa,
                                "",
                                $recebe_gravacao_registros_reserva_convertido_booleana,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                } else if ($recebe_tipo_nivel_orcamento === "servico") {
                    $recebe_nivel_orcamento_subetapa = $_POST["valor_nivel_orcamento"];
                    $recebe_referencia_orcamento_subetapa = $_POST["valor_referencia_orcamento"];
                    $recebe_descricao_orcamento_subetapa = $_POST["valor_descricao_orcamento"];
                    $recebe_quantidade_orcada_orcamento = $_POST["valor_quantidade_orcamento"];
                    $recebe_sigla_orcamento = $_POST["valor_unidade_orcamento"];
                    $recebe_preco_unitario_orcamento = $_POST["valor_preco_unitario_orcamento"];
                    $recebe_preco_total_orcamento = $_POST["valor_preco_total_orcamento"];
                    $recebe_codigo_obra_orcamento_subetapa = $_POST["valor_codigo_obra_orcamento"];
                    $recebe_codigo_servico_orcamento = $_POST["valor_codigo_servico_orcamento"];
                    $recebe_nome_unidade_construtiva_orcamento = $_POST["valor_nome_unidade_construtiva_orcamento"];

                    if (
                        !empty($recebe_nivel_orcamento_subetapa) && !empty($recebe_referencia_orcamento_subetapa) && !empty($recebe_descricao_orcamento_subetapa) && !empty($recebe_tipo_nivel_orcamento)
                        && !empty($recebe_sigla_orcamento) && !empty($recebe_preco_unitario_orcamento) && !empty($recebe_preco_total_orcamento) && !empty($recebe_codigo_obra_orcamento_subetapa && !empty($recebe_codigo_servico_orcamento))
                    ) {
                        $resultadoCadastrarOrcamentoCelulaConstrutiva =
                            $orcamento_controladora->cadastrarOrcamento(
                                $recebe_nivel_orcamento_subetapa,
                                $recebe_referencia_orcamento_subetapa,
                                $recebe_descricao_orcamento_subetapa,
                                $recebe_quantidade_orcada_orcamento,
                                $recebe_sigla_orcamento,
                                $recebe_preco_unitario_orcamento,
                                $recebe_preco_total_orcamento,
                                $recebe_tipo_nivel_orcamento,
                                $recebe_codigo_obra_orcamento_subetapa,
                                $recebe_codigo_servico_orcamento,
                                $recebe_gravacao_registros_reserva,
                                $recebe_nome_unidade_construtiva_orcamento,
                                ""
                            );

                        echo json_encode($resultadoCadastrarOrcamentoCelulaConstrutiva);
                    } else {
                        echo json_encode("Favor verificar o preenchimento dos campos");
                    }
                }
            } else if ($processo_orcamento === "inserir_orcamento_apos_selecionado") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                $recebe_gravacao_registro_reserva = filter_var($_POST["valor_gravacao_registros_reserva"], FILTER_VALIDATE_BOOLEAN);
                $recebe_valor_orcamento_apos_selecionado = $_POST["valor_orcamento_apos_selecionado"];

                $resultado_cadastrar_orcamento_apos_selecionado = $orcamento_controladora->cadastrarOrcamentoGeradoAposSelecionado(
                    $recebe_tipo_nivel_orcamento,
                    $recebe_gravacao_registro_reserva,
                    $recebe_valor_orcamento_apos_selecionado
                );
                echo json_encode($resultado_cadastrar_orcamento_apos_selecionado);
            } else if ($processo_orcamento === "reorganizar_registro_filho_apos_gravar_selecionado") {
                $recebe_tipo_nivel_orcamento = $_POST["valor_tipo_nivel_orcamento"];
                $recebe_gravacao_registro_reserva = $_POST["valor_gravacao_registros_reserva"];
                $recebe_valor_reorganizar_filho = $_POST["valor_reorganizar_filho"];

                $recebe_verificacao_gravacao_registro_reserva = filter_var($recebe_valor_reorganizar_filho, FILTER_VALIDATE_BOOL);

                // if($recebe_verificacao_gravacao_registro_reserva)
                //     $verifica_nome_tabela_orcamento = "orcamento_reserva";
                // else
                //     $verifica_nome_tabela_orcamento = "orcamento";

                $resultado_atualizar_registro_filho_apos_selecionado = $orcamento_controladora->atualizarRegistroFilhoAposGravacaoSelecionado(
                    $recebe_tipo_nivel_orcamento,
                    $recebe_valor_reorganizar_filho,
                    $recebe_gravacao_registro_reserva
                );


                echo json_encode($resultado_atualizar_registro_filho_apos_selecionado);
            } else if ($processo_orcamento === "cadastrar_orcamento_vindos_do_orcamento_principal_para_reserva") {
                $recebe_dados_gravar_orcamento_para_orcamento_reserva = $_POST["valor_dados_gravar_orcamento_para_orcamento_reserva"];
                $resultado_gravar_orcamento_para_orcamento_reserva =
                    $orcamento_controladora->cadastrarOrcamentoVindosDoOrcamentoPrincipalParaReserva($recebe_dados_gravar_orcamento_para_orcamento_reserva);
                echo json_encode($resultado_gravar_orcamento_para_orcamento_reserva);
            }
        }
    } else if ($processo_orcamento === "buscar_orcamento_reorganizar_filhos") {
        $valores_busca_orcamento_pai = $_POST["valores_busca_orcamento_reorganizar_filhos"];

        $resultado_busca_orcamento_pai = $orcamento_controladora->buscaOrcamentoReorganizar($valores_busca_orcamento_pai);

        echo json_encode($resultado_busca_orcamento_pai);
    } else if ($processo_orcamento === "buscar_apenas_servicos_abaixo_do_registro_selecionado") {
        $valores_busca_apenas_servicos_abaixo_do_registro_selecionado = $_POST["valores_registros_filhos_abaixo_do_selecioando_reorganizar_orcamento"];

        $recebe_controle_registro_reserva = $_POST["valor_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_apenas_servicos_abaixo_do_registro_selecionado =
            $orcamento_controladora->buscarApenasServicosOrcamentosAbaixoDoRegistroSelecionado(
                $recebe_booleano_controle_registro_reserva,
                $valores_busca_apenas_servicos_abaixo_do_registro_selecionado
            );
        echo json_encode($resultado_busca_apenas_servicos_abaixo_do_registro_selecionado);
    } else if ($processo_orcamento === "inserir_orcamentos_colados") {
        $valores_orcamentos_colados = $_POST["valores_copiados_para_salvar"];

        $resultado_grava_orcamentos_colados = $orcamento_controladora->cadastrarOrcamentosCopiados($valores_orcamentos_colados);
        echo json_encode($resultado_grava_orcamentos_colados);
    } else if ($processo_orcamento === "atualizar_registros_colados_reorganizar") {
        $valores_registros_colados_reorganizados = $_POST["valores_registros_colados_reorganizados_orcamentos"];

        $recebe_controle_registro_reserva = $_POST["controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_atualizar_registros_colados_reorganizados =
            $orcamento_controladora->atualizarOrcamentosReorganizadosColados($recebe_booleano_controle_registro_reserva,$valores_registros_colados_reorganizados);
        echo json_encode($resultado_atualizar_registros_colados_reorganizados);
    } else if ($processo_orcamento === "atualizar_registros_servicos_abaixo_selecionado") {
        $valores_registros_servicos_abaixo_selecionado = $_POST["valores_registros_servicos_abaixo_selecionado"];

        $recebe_controle_registro_reserva = $_POST["valor_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_atualizar_registros_servicos_abaixo_selecionado =
            $orcamento_controladora->atualizarRegistrosServicosOrcamentosAbaixoRegistroSelecionado($recebe_booleano_controle_registro_reserva, $valores_registros_servicos_abaixo_selecionado);
        echo json_encode($resultado_atualizar_registros_servicos_abaixo_selecionado);
    } else if ($processo_orcamento === "atualizar_registros_filhos_reorganizar") {
        $valores_registros_filhos_reorganizar = $_POST["valores_registros_filhos_reorganizar_orcamento"];

        $resultado_atualizar_registros_filhos_reorganizar =
            $orcamento_controladora->atualizarOrcamentosReorganizadosFilhos($valores_registros_filhos_reorganizar);
        echo json_encode($resultado_atualizar_registros_filhos_reorganizar);
    } else if ($processo_orcamento === "inserir_orcamentos_recortados") {
        $valores_orcamentos_recortados = $_POST["valores_recortados_para_salvar"];

        $resultado_grava_orcamentos_recortados = $orcamento_controladora->cadastrarOrcamentosRecortados($valores_orcamentos_recortados);
        echo json_encode($resultado_grava_orcamentos_recortados);
    } else if ($processo_orcamento === "excluir_orcamentos_originais_apos_recortar") {
        $valores_orcamentos_originais = $_POST["valores_orcamentos_recortados_excluir"];

        $recebe_controle_registro_reserva = $_POST["controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_excluir_orcamentos_originais_apos_recortar = $orcamento_controladora->excluirRegistrosOriginaisAoAposRecortar($recebe_booleano_controle_registro_reserva,$valores_orcamentos_originais);

        echo json_encode($resultado_excluir_orcamentos_originais_apos_recortar);
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_orcamento = $_GET["processo_orcamento"];

    if ($processo_orcamento === "busca_contagem_nivel_orcamento") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultadoBuscaNivelOrcamento =
            $orcamento_controladora->verificaContagemNivelOrcamento($recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultadoBuscaNivelOrcamento);
    } else if ($processo_orcamento === "busca_contagem_referencia_orcamento") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultadoBuscaReferenciaOrcamento =
            $orcamento_controladora->verificaContagemReferenciaOrcamento($recebe_codigo_obra, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultadoBuscaReferenciaOrcamento);
    } else if ($processo_orcamento === "busca_contagem_referencia_subetapa_servico_orcamento") {
        $recebe_nivel_servico_orcamento = $_GET["valor_nivel_orcamento"];

        $recebe_codigo_obra_servico_orcamento = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultadoBuscaNivelServicoOrcamento = $orcamento_controladora->verificaContagemReferenciaSubEtapaServicoOrcamento($recebe_nivel_servico_orcamento, $recebe_codigo_obra_servico_orcamento, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultadoBuscaNivelServicoOrcamento);
    } else if ($processo_orcamento === "busca_contagem_referencia_etapa_servico_orcamento") {
        $recebe_nivel_servico_orcamento = $_GET["valor_nivel_orcamento"];

        $recebe_codigo_obra_servico_orcamento = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultadoBuscaNivelServicoOrcamento = $orcamento_controladora->verificaContagemReferenciaEtapaServicoOrcamento($recebe_nivel_servico_orcamento, $recebe_codigo_obra_servico_orcamento, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultadoBuscaNivelServicoOrcamento);
    } else if ($processo_orcamento === "busca_contagem_referencia_nivel_orcamento") {
        $recebe_nivel_orcamento = $_GET["valor_nivel_orcamento"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultadoBuscaReferenciaNivelServicoOrcamento = $orcamento_controladora->verificaContagemReferenciaNivelServicoOrcamento($recebe_nivel_orcamento, $recebe_codigo_obra_orcamento, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultadoBuscaReferenciaNivelServicoOrcamento);
    } else if ($processo_orcamento === "busca_contagem_referencia_nivel_orcamento_reserva") {
        $recebe_nivel_orcamento_reserva = $_GET["valor_nivel_orcamento_reserva"];

        $recebe_codigo_obra_orcamento_reserva = $_GET["valor_codigo_obra_orcamento_reserva"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultado_busca_referencia_nivel_orcamento_reserva =
            $orcamento_controladora->verificaContagemReferenciaNivelCelulaConstrutivaOrcamentoReserva($recebe_nivel_orcamento_reserva, $recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_busca_referencia_nivel_orcamento_reserva);
    } else if ($processo_orcamento === "busca_contagem_referencia_nivel_etapa_orcamento_reserva") {
        $recebe_codigo_obra_orcamento_reserva = $_GET["valor_codigo_obra_orcamento_reserva"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultado_busca_referencia_nivel_etapa_orcamento_reserva =
            $orcamento_controladora->verificaContagemReferenciaNivelEtapaOrcamentoReserva($recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_busca_referencia_nivel_etapa_orcamento_reserva);
    } else if ($processo_orcamento === "busca_contagem_referencia_inicial_nivel_etapa_orcamento_reserva") {
        $recebe_codigo_obra_orcamento_reserva = $_GET["valor_codigo_obra_orcamento_reserva"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultado_busca_referencia_inicial_nivel_etapa_orcamento_reserva =
            $orcamento_controladora->verificaContagemReferenciaInicialEtapaOrcamentoReserva($recebe_codigo_obra_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento);

        echo json_encode($resultado_busca_referencia_inicial_nivel_etapa_orcamento_reserva);
    } else if ($processo_orcamento === "busca_contagem_referencia_inicial_nivel_etapa_orcamento_principal") {
        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra_orcamento"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultado_busca_referencia_inicial_nivel_etapa_orcamento_principal =
            $orcamento_controladora->verificaContagemReferenciaInicialEtapaOrcamentoPrincipal(
                $recebe_codigo_obra_orcamento,
                $recebe_nome_unidade_construtiva_orcamento
            );
        echo json_encode($resultado_busca_referencia_inicial_nivel_etapa_orcamento_principal);
    } else if ($processo_orcamento === "busca_contagem_referencia_nivel_subetapa_orcamento_reserva") {
        $recebe_nivel_subetapa_orcamento_reserva = $_GET["valor_nivel_orcamento_reserva"];

        $recebe_codigo_subetapa_obra_orcamento_reserva = $_GET["valor_codigo_obra_orcamento_reserva"];

        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $resultado_busca_referencia_nivel_subetapa_orcamento_reserva = $orcamento_controladora->verificaContagemReferenciaSubEtapaOrcamentoReserva(
            $recebe_codigo_subetapa_obra_orcamento_reserva,
            $recebe_nivel_subetapa_orcamento_reserva,
            $recebe_nome_unidade_construtiva_orcamento
        );

        echo json_encode($resultado_busca_referencia_nivel_subetapa_orcamento_reserva);
    } else if ($processo_orcamento === "busca_orcamentos") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra"];

        $recebe_controle_registro_reserva = $_GET["valor_controle_registro_reserva"];

        if (!empty($_GET["valor_descricao_orcamento"]))
            $recebe_descricao_orcamento = $_GET["valor_descricao_orcamento"];
        else
            $recebe_descricao_orcamento = "";

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultadoBuscaOrcamentos = $orcamento_controladora->buscaOrcamentos($recebe_nome_unidade_construtiva, $recebe_codigo_obra_orcamento, $recebe_booleano_controle_registro_reserva, $recebe_descricao_orcamento);

        echo json_encode($resultadoBuscaOrcamentos);
    } else if ($processo_orcamento === "buscar_totalizador_todas_unidades_construtivas_obra") {
        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra"];

        $recebe_controle_registro_reserva = $_GET["valor_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_totalizador_todas_unidades_construtivas_obra =
            $orcamento_controladora->buscarTotalOrcamentosObraInformativoTotalObra($recebe_codigo_obra_orcamento, $recebe_booleano_controle_registro_reserva);

        echo json_encode($resultado_totalizador_todas_unidades_construtivas_obra);
    } else if ($processo_orcamento === "buscar_todos_registros_abaixo_celula_construtiva_selecionada") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];

        $resultado_busca_todos_registros_abaixo_celula_construtiva_selecionada =
            $orcamento_controladora->buscarTodosRegistrosAbaixoCelulaConstrutivaSelecionada($recebe_nome_unidade_construtiva, $recebe_codigo_obra, $recebe_referencia_orcamento);

        echo json_encode($resultado_busca_todos_registros_abaixo_celula_construtiva_selecionada);
    } else if ($processo_orcamento === "buscar_todos_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];

        $resultado_busca_todos_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva =
            $orcamento_controladora->buscarTodosRegistrosAbaixoCelulaConstrutivaOrcamentoReservaSelecionada($recebe_nome_unidade_construtiva, $recebe_codigo_obra, $recebe_referencia_orcamento);

        echo json_encode($resultado_busca_todos_registros_abaixo_celula_construtiva_selecionada_orcamento_reserva);
    } else if ($processo_orcamento === "busca_orcamento_selecionado_reorganizacao_orcamentos_colados") {
        $recebe_codigo_obra_registro_selecionado = $_GET["valor_codigo_obra_registro_selecionado"];

        $recebe_nome_unidade_construtiva_registro_selecionado = $_GET["valor_nome_unidade_construtiva_registro_selecionado"];

        $recebe_codigo_orcamento_registro_selecionado = $_GET["valor_codigo_orcamento_registro_selecionado"];

        $recebe_nivel_orcamento_registro_selecionado = $_GET["valor_nivel_orcamento_selecionado"];

        $resultado_busca_orcamento_selecionado =
            $orcamento_controladora->buscarOrcamentoSelecionadoNaTabelaPaiParaReorganizacaoAposColarOrcamento(
                $recebe_codigo_obra_registro_selecionado,
                $recebe_nome_unidade_construtiva_registro_selecionado,
                $recebe_codigo_orcamento_registro_selecionado,
                $recebe_nivel_orcamento_registro_selecionado
            );
        echo json_encode($resultado_busca_orcamento_selecionado);
    } else if ($processo_orcamento === "buscar_orcamentos_apos_reajustar_copia") {
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra_orcamento"];

        $recebe_codigo_orcamento = $_GET["valor_codigo_orcamento"];

        $resultado_buscar_orcamentos_apos_reajustar_copia =
            $orcamento_controladora->buscarOrcamentosAposCopiarReajustar(
                $recebe_nome_unidade_construtiva_orcamento,
                $recebe_codigo_obra_orcamento,
                $recebe_codigo_orcamento
            );

        echo json_encode($resultado_buscar_orcamentos_apos_reajustar_copia);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_reserva_etapa_selecionado") {
        $resultado_buscar_registros_filhos_orcamento_etapa_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosEtapaOrcamentoReservaSelecionado();
        echo json_encode($resultado_buscar_registros_filhos_orcamento_etapa_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_celula_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $resultado_buscar_registros_filhos_orcamento_celula_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosCelulaOrcamentoSelecionado($recebe_referencia_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcamento_celula_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_etapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_buscar_registros_filhos_orcamento_etapa_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosEtapaOrcamentoSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcamento_etapa_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_principal_etapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_buscar_registros_filhos_orcamento_principal_etapa_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosEtapaOrcamentoPrincipalSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcamento_principal_etapa_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_subetapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_buscar_registros_filhos_orcamento_subetapa_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosSubEtapaOrcamentoSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcamento_subetapa_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_reserva_subetapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_buscar_registros_filhos_orcamento_reserva_subetapa_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosSubEtapaOrcamentoReservaSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcamento_reserva_subetapa_selecionado);
    } else if ($processo_orcamento === "buscar_registros_filhos_orcamento_reserva_celula_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_buscar_registros_filhos_orcammento_reserva_celula_selecionado =
            $orcamento_controladora->buscarRegistrosFilhosCelulaOrcamentoReservaSelecionado($recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_buscar_registros_filhos_orcammento_reserva_celula_selecionado);
    } else if ($processo_orcamento === "buscar_referencia_servico_orcamento_reserva") {
        $recebe_nivel_orcamento_reserva = $_GET["valor_referencia_nivel_orcamento_reserva"];
        $recebe_nome_unidade_construtiva_orcamento_reserva = $_GET["valor_nome_unidade_construtiva_orcamento_reserva"];
        $resultado_buscar_referencia_servico_orcamento_reserva =
            $orcamento_controladora->buscarReferenciaServicoOrcamentoReserva($recebe_nivel_orcamento_reserva, $recebe_nome_unidade_construtiva_orcamento_reserva);
        echo json_encode($resultado_buscar_referencia_servico_orcamento_reserva);
    } else if ($processo_orcamento === "busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva") {
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];
        $resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva =
            $orcamento_controladora->buscarNivelOrcamentoReservaGeracaoServicoCelulaConstrutiva($recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_busca_nivel_orcamento_reserva_geracao_servico_celula_construtiva);
    } else if ($processo_orcamento === "buscar_maior_referencia_orcamento_reserva") {
        $resultado_busca_maior_referencia_orcamento =
            $orcamento_controladora->buscarMaiorReferenciaOrcamento();
        echo json_encode($resultado_busca_maior_referencia_orcamento);
    } else if ($processo_orcamento === "buscar_nivel_servico_anterior_etapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $recebe_nome_unidade_construtiva_orcamento = $_GET["valor_nome_unidade_construtiva_orcamento"];

        $recebe_controle_registro_reserva = $_GET["valor_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_nivel_servico_anterior_etapa_selecionado =
            $orcamento_controladora->buscarNivelServicoAnteriorEtapaSelecionadoOrcamento($recebe_booleano_controle_registro_reserva, $recebe_referencia_orcamento, $recebe_nome_unidade_construtiva_orcamento);
        echo json_encode($resultado_busca_nivel_servico_anterior_etapa_selecionado);
    } else if ($processo_orcamento === "buscar_maior_servico_apos_etapa_selecionado") {
        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];
        $resultado_buscar_maior_servico_apos_etapa_selecionado =
            $orcamento_controladora->buscarMaiorServicoAposSelecionadoEtapa($recebe_referencia_orcamento);
        echo json_encode($resultado_buscar_maior_servico_apos_etapa_selecionado);
    } else if ($processo_orcamento === "buscar_servicos_apos_selecionado") {
        $recebe_valor_dados_pai = $_GET["valor_busca_servicos_reorganizar"];

        $recebe_controle_registro_reserva = $_GET["valor_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_servicos_abaixo_selecionado = $orcamento_controladora->buscarOrcamentosAbaixoAposSelecionado($recebe_booleano_controle_registro_reserva,$recebe_valor_dados_pai);

        echo json_encode($resultado_busca_servicos_abaixo_selecionado);
    } else if ($processo_orcamento === "buscar_apenas_servicos_abaixo_do_servico_selecionado_sem_retornar_outros") {
        $recebe_valor_dados_pai = $_GET["valor_busca_servicos_reorganizar"];

        $resultado_buscar_servicos_abaixo_do_servico_selecionado_sem_retornar_outros =
            $orcamento_controladora->buscarApenasServicosAbaixoDoServicoSelecionadoSemRetornarOutros($recebe_valor_dados_pai);
        echo json_encode($resultado_buscar_servicos_abaixo_do_servico_selecionado_sem_retornar_outros);
    } else if ($processo_orcamento === "buscar_orcamentos_servicos_abaixo_selecionado_orcamento_reserva") {
        $recebe_valor_dados_pai = $_GET["valor_busca_servicos_reorganizar"];

        $recebe_controle_registro_reserva = $_GET["recebe_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_buscar_orcamentos_servicos_abaixo_selecionado_orcamento_reserva =
            $orcamento_controladora->buscarOrcamentosServicosAbaixoDoSelecionadoOrcamentoReserva($recebe_booleano_controle_registro_reserva,$recebe_valor_dados_pai);

        echo json_encode($resultado_buscar_orcamentos_servicos_abaixo_selecionado_orcamento_reserva);
    } else if ($processo_orcamento === "buscar_orcamentos_gravar_orcamento_reserva") {
        $recebe_codigo_obra = $_GET["valor_codigo_obra"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $resultado_buscar_orcamentos_gravar_orcamento_reserva =
            $orcamento_controladora->buscarOrcamentosGravarOrcamentoReserva($recebe_codigo_obra, $recebe_nome_unidade_construtiva);
        echo json_encode($resultado_buscar_orcamentos_gravar_orcamento_reserva);
    } else if ($processo_orcamento === "buscar_descendentes_celula_selecionada_reserva") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra_orcamento"];

        $recebe_controle_registro_reserva = $_GET["recebe_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_descendentes_celula_selecionada =
            $orcamento_controladora->buscarTodosDescendentesCelulaSelecionadaReserva($recebe_booleano_controle_registro_reserva, $recebe_codigo_obra_orcamento, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento);

        echo json_encode($resultado_busca_descendentes_celula_selecionada);
    } else if ($processo_orcamento === "buscar_todos_descendentes_etapa_selecionada_reserva") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra_orcamento"];

        $recebe_controle_registro_reserva = $_GET["recebe_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_descendentes_celula_selecionada =
            $orcamento_controladora->buscarTodosDescendentesEtapaSelecionadaReserva($recebe_booleano_controle_registro_reserva, $recebe_codigo_obra_orcamento, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento);

        echo json_encode($resultado_busca_descendentes_celula_selecionada);
    } else if ($processo_orcamento === "buscar_todos_descendentes_subetapa_selecionada_reserva") {
        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva"];

        $recebe_referencia_orcamento = $_GET["valor_referencia_orcamento"];

        $recebe_codigo_obra_orcamento = $_GET["valor_codigo_obra_orcamento"];

        $recebe_controle_registro_reserva = $_GET["recebe_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_busca_descendentes_celula_selecionada =
            $orcamento_controladora->buscarTodosDescendentesSubetapaSelecionadaReserva($recebe_booleano_controle_registro_reserva, $recebe_codigo_obra_orcamento, $recebe_nome_unidade_construtiva, $recebe_referencia_orcamento);
        echo json_encode($resultado_busca_descendentes_celula_selecionada);
    } else if ($processo_orcamento === "buscar_orcamento_atualizar_orcamento") {
        $recebe_controle_registro_reserva_atualizar_orcamento = $_GET["valor_controle_registro_reserva_atualiza_orcamento"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva_atualizar_orcamento, FILTER_VALIDATE_BOOLEAN);

        $recebe_codigo_obra_atualizar_orcamento = $_GET["valor_codigo_obra_atualiza_orcamento"];

        $recebe_nome_unidade_construtiva_atualiza_orcamento = $_GET["valor_nome_unidade_construtiva_atualiza_orcamento"];

        $resultado_busca_orcamento_atualiza_orcamento = $orcamento_controladora->buscarOrcamentoReservaAtualizacaoOrcamento(
            $recebe_nome_unidade_construtiva_atualiza_orcamento,
            $recebe_codigo_obra_atualizar_orcamento,
            $recebe_booleano_controle_registro_reserva
        );
        echo json_encode($resultado_busca_orcamento_atualiza_orcamento);
    } else if ($processo_orcamento === "buscar_codigos_orcamento_limpar_orcamento_principal") {
        // Recupera parâmetros
        $codigoObra = isset($_GET['valor_codigo_obra_orcamento'])
            ? $_GET['valor_codigo_obra_orcamento']
            : null;

        $nomesUnidades = isset($_GET['valor_nome_unidade_construtiva'])
            ? $_GET['valor_nome_unidade_construtiva']
            : [];

        // Chama a function da controladora
        $retorno = $orcamento_controladora->buscarOrcamentosPorUnidades(
            $nomesUnidades,
            $codigoObra
        );

        // Retorna para o front
        echo json_encode($retorno);
    } else if ($processo_orcamento === "buscar_orcamentos_reserva_atualizar_orcamento") {
        // Recupera parâmetros
        $codigoObra = isset($_GET['valor_codigo_obra_orcamento_registro_reserva'])
            ? $_GET['valor_codigo_obra_orcamento_registro_reserva']
            : null;

        $nomesUnidades = isset($_GET['valor_nome_unidade_construtiva_registro_reserva'])
            ? $_GET['valor_nome_unidade_construtiva_registro_reserva']
            : null;

        // Chama a function da controladora
        $retorno = $orcamento_controladora->buscarOrcamentosReservaPorUnidades(
            $nomesUnidades,
            $codigoObra
        );

        // Retorna para o front
        echo json_encode($retorno);
    } else if ($processo_orcamento === "buscar_servicos_orcamento_reserva") {
        $recebe_controle_registro_reserva = $_GET["valor_booleano_controle_registro_reserva"];

        $recebe_codigo_obra = $_GET["valor_codigo_obra_busca_servicos_orcamento"];

        $recebe_nome_unidade_construtiva = $_GET["valor_nome_unidade_construtiva_busca_servicos_orcamento"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $retorno_busca_servicos_orcamento = $orcamento_controladora->buscar_servicos_orcamento_reserva($recebe_booleano_controle_registro_reserva, $recebe_codigo_obra, $recebe_nome_unidade_construtiva);

        echo json_encode($retorno_busca_servicos_orcamento);
    } else if ($processo_orcamento === "buscar_orcamento_reserva_checagem_repopular_orcamento_reserva") {
        // Recupera parâmetros
        $codigoObra = isset($_GET['valor_codigo_obra_orcamento_reserva'])
            ? $_GET['valor_codigo_obra_orcamento_reserva']
            : null;

        $nomesUnidades = isset($_GET['valor_nome_unidade_construtiva_reserva'])
            ? $_GET['valor_nome_unidade_construtiva_reserva']
            : null;

        // Chama a function da controladora
        $retorno = $orcamento_controladora->getOrcamentosReservaPorUnidadeChecagemRepopularOrcamentoReserva(
            $nomesUnidades,
            $codigoObra
        );

        // Retorna para o front
        echo json_encode($retorno);
    }
} else if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    parse_str(file_get_contents("php://input"), $_DELETE);

    // if (isset($_DELETE["codigo_orcamento_reserva"])) {
    //     $resultado_exclui_registro_orcamento_reserva = $orcamento_controladora->excluirRegistroOrcamentoReserva($_DELETE["codigo_orcamento_reserva"]);

    //     echo json_encode($resultado_exclui_registro_orcamento_reserva);
    // }
    if (
        isset($_DELETE['codigo_obra_atualiza_orcamento']) &&
        isset($_DELETE['codigos_orcamento_reserva'])
    ) {

        $codigoObra = $_DELETE['codigo_obra_atualiza_orcamento'];
        $codigosOrcamentoReserva = $_DELETE['codigos_orcamento_reserva']; // array

        $resultado =
            $orcamento_controladora->excluirOrcamentosAntesDaAtualizacao(
                $codigoObra,
                $codigosOrcamentoReserva
            );

        echo json_encode($resultado);
        exit;
    } else if (
        isset($_DELETE["codigo_orcamento_reserva"]) &&
        isset($_DELETE["codigo_obra"])
    ) {
        // $resultado_exclui_orcamentos_reserva =
        //     $orcamento_controladora->excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado($_DELETE["nome_unidade_construtiva_apos_atualiza_orcamento"], $_DELETE["codigo_obra_apos_atualiza_orcamento"]);
        // echo json_encode($resultado_exclui_orcamentos_reserva);
        // Garante array
        $codigos = $_DELETE["codigo_orcamento_reserva"];
        if (!is_array($codigos)) {
            $codigos = [$codigos];
        }

        // Força inteiro
        $codigos = array_map('intval', $codigos);

        // 🔥 CORREÇÃO AQUI
        $codigo_obra = (int)$_DELETE["codigo_obra"];

        $resultado = $orcamento_controladora
            ->excluirOrcamentoReservaAposOrcamentoPrincipalAtualizado(
                $codigos,
                $codigo_obra
            );
        //$retorno = "entrou para excluir registros orcamento reserva";

        echo json_encode($resultado);
    } else if ($_DELETE["codigo_orcamento_reserva_exclusao"]) {
        $recebe_controle_registro_reserva = $_DELETE["recebe_controle_registro_reserva"];

        $recebe_booleano_controle_registro_reserva = filter_var($recebe_controle_registro_reserva, FILTER_VALIDATE_BOOLEAN);

        $resultado_exclui_registro_orcamento_reserva =
            $orcamento_controladora->excluirRegistroEspecificoOrcamento($recebe_booleano_controle_registro_reserva, $_DELETE["codigo_orcamento_reserva_exclusao"]);

        echo json_encode($resultado_exclui_registro_orcamento_reserva);
    }
}
