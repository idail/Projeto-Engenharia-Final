if (!empty($comp["codigo_composicao_insumos"])) {
                                $codigoSinapi = $comp["codigo_composicao_insumos"];
                                if (isset($mapaInsumosCodigo[$codigoSinapi])) {
                                    $codigoInsumo = $mapaInsumosCodigo[$codigoSinapi];
                                }
                            }

                            // 2) se ainda não achou, tenta casar pela descrição normalizada (exata)
                            if ($codigoInsumo === null) {
                                $descricaoComp = $comp["descricao_composicao"] ?? '';
                                if ($descricaoComp !== '') {
                                    $chaveDescricao = normalizaTexto($descricaoComp);
                                    if (isset($mapaInsumos[$chaveDescricao])) {
                                        $codigoInsumo = $mapaInsumos[$chaveDescricao];
                                    } else {
                                        // 3) se ainda não achou, faz uma busca aproximada por substring
                                        $codigoAprox = buscarInsumoAproximado($chaveDescricao, $mapaInsumos);
                                        if ($codigoAprox !== null) {
                                            $codigoInsumo = $codigoAprox;
                                        }
                                    }
                                }
                            }

                            // 3) regra extra: se a SINAPI indicou que é insumo (codigo_composicao_insumos preenchido)
                            //    mas não encontramos correspondente em insumos, NÃO grava nada para essa linha
                            if (!empty($comp["codigo_composicao_insumos"]) && $codigoInsumo === null) {
                                continue;
                            }

                            // 4) se achou insumo, grava em codigo_composicao_insumos; caso contrário, trata como serviço
                            if ($codigoInsumo !== null) {
                                $codigoServico = null;
                            } else {
                                $codigoServico = $comp["codigo_composicao_servicos"] ?? null;
                            }