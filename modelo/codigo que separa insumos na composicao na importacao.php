public function inserirDadosServicosSinapi()
    {

        // function normalizaTexto($texto)
        // {
        //     if (!$texto) return '';

        //     $texto = mb_strtolower($texto, 'UTF-8');

        //     $mapa = [
        //         'á' => 'a',
        //         'à' => 'a',
        //         'ã' => 'a',
        //         'â' => 'a',
        //         'é' => 'e',
        //         'ê' => 'e',
        //         'í' => 'i',
        //         'ó' => 'o',
        //         'ô' => 'o',
        //         'õ' => 'o',
        //         'ú' => 'u',
        //         'ç' => 'c'
        //     ];

        //     return strtr($texto, $mapa);
        // }

        // Busca tabelas
        $sqlTabelas = "SELECT numero_tabela, nome_tabela FROM tabelas";
        $cmdTabelas = Conexao::Obtem()->prepare($sqlTabelas);
        $cmdTabelas->execute();
        $resultado_busca_tabelas = $cmdTabelas->fetchAll(PDO::FETCH_ASSOC);

        // Busca unidades de medida
        $sqlUnidadeMedidas = "SELECT sigla_unidade_medida_servicos, descricao_unidade_medida_servicos FROM unidade_medida_servicos";
        $comando_busca_unidade_medida = Conexao::Obtem()->prepare($sqlUnidadeMedidas);
        $comando_busca_unidade_medida->execute();
        $resultado_busca_unidade_medida = $comando_busca_unidade_medida->fetchAll(PDO::FETCH_ASSOC);

        $sqlInsumos = "select * from insumos";
        $cmdInsumos = Conexao::Obtem()->prepare($sqlInsumos);
        $cmdInsumos->execute();
        $resultadoInsumos = $cmdInsumos->fetchAll(PDO::FETCH_ASSOC);

        $data = $this->getDados_Servicos_Sinapi();
        $servicos_final = $data["servicos"] ?? $data; // se vier formatado, pega só "servicos", senão usa tudo
        $conn = Conexao::Obtem();

        $totalServicos = 0;
        $totalComposicoes = 0;

        // Caminho do log
        $logFile = __DIR__ . "/sinapi_import.log";
        if (!file_exists(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }

        // Função interna para log (uso moderado dentro do loop para não sobrecarregar I/O)
        $log = function ($msg) use ($logFile) {
            $line = "[" . date("Y-m-d H:i:s") . "] " . $msg . PHP_EOL;
            file_put_contents($logFile, $line, FILE_APPEND);
        };

        try {
            // Controle de transação em lote para reduzir overload na hospedagem compartilhada
            $batchSize = 200; // quantidade de serviços por commit
            $processedInBatch = 0;
            $conn->beginTransaction();

            // contadores de erro para reduzir volume de logs
            $errosClassificacao = 0;
            $errosItens = 0;

            $sqlServ = $conn->prepare("
            INSERT INTO servicos (
                codigo_tabela_servicos, nome_tabela_servicos,
                descricao_servicos, complemento_servicos, sinonimo_servicos,
                sigla_unidade_medida_servicos, descricao_unidade_medida_servicos,
                grupo_servicos, grupo_tipo_servicos,
                descritivo_servico, memorial_executivo_servico,
                codigo_servicos_formulario
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
        ");

            $sqlServReserva = $conn->prepare("
            INSERT INTO servicos_reserva (
                codigo_tabela_servicos_reserva, nome_tabela_servicos_reserva,
                descricao_servicos_reserva, complemento_servicos_reserva, sinonimo_servicos_reserva,
                sigla_unidade_medida_servicos_reserva, descricao_unidade_medida_servicos_reserva,
                grupo_servicos_reserva, grupo_tipo_servicos_reserva,
                descritivo_servicos_reserva, memorial_executivo_servicos_reserva,
                codigo_servicos_reserva_formulario
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
        ");

            $sqlComp = $conn->prepare("
            INSERT INTO composicao (
                descricao_composicao, unidade_composicao, quantidade_composicao,
                preco_unitario_composicao, total_composicao, data_composicao,
                codigo_composicao_insumos, codigo_composicao_servicos, codigo_servicos
            ) VALUES (?,?,?,?,?,?,?,?,?)
        ");

            $sqlCompReserva = $conn->prepare("
            INSERT INTO composicao_reserva (
                descricao_composicao_reserva, unidade_composicao_reserva, quantidade_composicao_reserva,
                preco_unitario_composicao_reserva, total_composicao_reserva, data_composicao_reserva,
                codigo_composicao_insumos_reserva, codigo_composicao_servicos_reserva, codigo_servicos_reserva
            ) VALUES (?,?,?,?,?,?,?,?,?)
        ");

            // Função de classificação da tabela
            function classificarTabelaSinapi($descricao, $tabelas)
            {
                $descricao = strtolower($descricao);

                $regras = [
                    'hidráulica' => ['hidr', 'água', 'esgoto', 'tubo', 'rede'],
                    'instalação elétrica' => ['elétr', 'cabo', 'fio', 'quadro', 'tomada'],
                    'pintura' => ['pint', 'tinta', 'verniz'],
                    'estrutura' => ['concreto', 'armadura', 'forma', 'viga', 'pilar', 'laje'],
                    'fundação' => ['funda', 'estaca', 'sapata'],
                    'acabamento' => ['revest', 'acabamento', 'piso', 'azulejo'],
                    'reforma' => ['reforma', 'restaura'],
                    'paisagismo' => ['grama', 'paisag'],
                    'engenharia' => ['engenharia'],
                    'obra' => ['obra', 'constru']
                ];

                foreach ($regras as $nomeTabela => $palavras) {
                    foreach ($palavras as $palavra) {
                        if (str_contains($descricao, $palavra)) {
                            // Procura tabela correspondente no banco
                            foreach ($tabelas as $t) {
                                if (strtolower($t['nome_tabela']) == $nomeTabela) {
                                    return $t;
                                }
                            }
                        }
                    }
                }

                return null; // não encontrado
            }

            $mapaInsumos = [];
            $mapaInsumosCodigo = [];

            function normalizaTexto($texto)
            {
                $texto = mb_strtolower($texto);
                $texto = preg_replace('/[^a-z0-9 ]/u', '', $texto);
                $texto = preg_replace('/\s+/', ' ', $texto);
                return trim($texto);
            }

            foreach ($resultadoInsumos as $ins) {
                $chave = normalizaTexto($ins['descricao_insumo']);
                $mapaInsumos[$chave] = $ins['codigo_insumos_formulario'];

                if (!empty($ins['codigo_insumos_formulario'])) {
                    $mapaInsumosCodigo[$ins['codigo_insumos_formulario']] = $ins['codigo_insumos_formulario'];
                }
            }

            function buscarInsumoAproximado($descricaoNormalizada, $mapaInsumos)
            {
                if ($descricaoNormalizada === '') {
                    return null;
                }

                // quebra em palavras e pega somente termos mais relevantes
                $palavrasDesc = array_filter(
                    explode(' ', $descricaoNormalizada),
                    function ($p) {
                        return strlen($p) >= 4;
                    }
                );

                if (empty($palavrasDesc)) {
                    return null;
                }

                $melhorCodigo = null;
                $melhorScore = 0;

                foreach ($mapaInsumos as $descInsumo => $codigo) {
                    $palavrasInsumo = array_filter(
                        explode(' ', $descInsumo),
                        function ($p) {
                            return strlen($p) >= 4;
                        }
                    );

                    if (empty($palavrasInsumo)) {
                        continue;
                    }

                    // conta quantas palavras relevantes coincidem
                    $intersecao = array_intersect($palavrasDesc, $palavrasInsumo);
                    $score = count($intersecao);

                    if ($score > $melhorScore) {
                        $melhorScore = $score;
                        $melhorCodigo = $codigo;
                    }
                }

                // exige pelo menos 2 palavras relevantes em comum para considerar match
                if ($melhorScore >= 2) {
                    return $melhorCodigo;
                }

                return null;
            }



            foreach ($servicos_final as $index => $servico) {

                // $classificacao = classificarTabelaSinapi($servico["nome_tabela_servicos"], $resultado_busca_tabelas);


                // $numeroTabela = $servico["codigo_tabela_servicos"] ?? 0;
                // $nomeTabela   = $servico["nome_tabela_servicos"] ?? 'SINAPI';


                // if (!$classificacao) {
                //     $log("⚠️ Não foi possível classificar tabela para: " . $servico["nome_tabela_servicos"]);
                //     continue;
                // }

                // $numeroTabela = $classificacao["numero_tabela"];
                // $nomeTabela = $classificacao["nome_tabela"];

                $classificacao = classificarTabelaSinapi(
                    $servico["descricao_servicos"] ?? '',
                    $resultado_busca_tabelas
                );

                if ($classificacao) {
                    $numeroTabela = $classificacao["numero_tabela"];
                    $nomeTabela   = $classificacao["nome_tabela"];
                } else {
                    $numeroTabela = 0;
                    $nomeTabela   = 'SINAPI';

                    // evita excesso de escrita em log, limitando a algumas ocorrências
                    $errosClassificacao++;
                    if ($errosClassificacao <= 20) {
                        $log("⚠️ Não foi possível classificar serviço: " . ($servico["descricao_servicos"] ?? ''));
                    }
                }



                // 🔍 Busca a descrição correta da unidade de medida com base na sigla
                $sigla = $servico["sigla_unidade_medida_servicos"] ?? null;
                $descricaoUnidade = null;

                if ($sigla) {
                    foreach ($resultado_busca_unidade_medida as $unidade) {
                        if (strtolower(trim($unidade["sigla_unidade_medida_servicos"])) == strtolower(trim($sigla))) {
                            $descricaoUnidade = $unidade["descricao_unidade_medida_servicos"];
                            break;
                        }
                    }
                }

                // Se não encontrou, mantém o que veio ou a própria sigla
                if (!$descricaoUnidade) {
                    $descricaoUnidade = $servico["descricao_unidade_medida_servicos"] ?? $sigla;
                }

                try {
                    $paramsServ = [
                        $numeroTabela,                             // codigo_tabela_servicos ✅
                        $nomeTabela,                               // nome_tabela_servicos ✅
                        $servico["descricao_servicos"] ?? null,
                        $servico["complemento_servicos"] ?? null,
                        $servico["sinonimo_servicos"] ?? null,
                        $sigla,
                        $descricaoUnidade,                         // ✅ unidade tratada
                        $servico["grupo_servicos"] ?? null,
                        $servico["grupo_tipo_servicos"] ?? null,
                        $servico["descritivo_servico"] ?? null,
                        $servico["memorial_executivo_servico"] ?? null,
                        $servico["codigo_servicos_formulario"] ?? null
                    ];

                    $sqlServ->execute($paramsServ);
                    $idServico = $conn->lastInsertId();
                    $totalServicos++;

                    // grava o mesmo serviço na tabela de reserva
                    $paramsServReserva = [
                        $numeroTabela,                              // codigo_tabela_servicos_reserva
                        $nomeTabela,                                // nome_tabela_servicos_reserva
                        $servico["descricao_servicos"] ?? null,   // descricao_servicos_reserva
                        $servico["complemento_servicos"] ?? null, // complemento_servicos_reserva
                        $servico["sinonimo_servicos"] ?? null,    // sinonimo_servicos_reserva
                        $sigla,                                     // sigla_unidade_medida_servicos_reserva
                        $descricaoUnidade,                          // descricao_unidade_medida_servicos_reserva
                        $servico["grupo_servicos"] ?? null,       // grupo_servicos_reserva
                        $servico["grupo_tipo_servicos"] ?? null,  // grupo_tipo_servicos_reserva
                        $servico["descritivo_servico"] ?? null,   // descritivo_servicos_reserva
                        $servico["memorial_executivo_servico"] ?? null, // memorial_executivo_servicos_reserva
                        $servico["codigo_servicos_formulario"] ?? null  // codigo_servicos_reserva_formulario
                    ];

                    $sqlServReserva->execute($paramsServReserva);

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {
                    //     foreach ($servico["composicoes"] as $comp) {
                    //         if (!is_array($comp)) continue;

                    //         $paramsComp = [
                    //             $comp["descricao_composicao"] ?? null,
                    //             $comp["unidade_composicao"] ?? null,
                    //             $comp["quantidade_composicao"] ?? null,
                    //             $comp["preco_unitario_composicao"] ?? null,
                    //             $comp["total_composicao"] ?? null,
                    //             !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                    //             $comp["codigo_composicao_insumos"] ?? null,
                    //             $comp["codigo_composicao_servicos"] ?? null,
                    //             $idServico
                    //         ];

                    //         $sqlComp->execute($paramsComp);
                    //         $totalComposicoes++;
                    //     }
                    // }

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {

                    //     foreach ($servico["composicoes"] as $comp) {
                    //         if (!is_array($comp)) continue;

                    //         // =====================
                    //         // INSUMOS DA COMPOSIÇÃO
                    //         // =====================
                    //         if (!empty($comp["insumos"]) && is_array($comp["insumos"])) {
                    //             foreach ($comp["insumos"] as $insumo) {

                    //                 $paramsComp = [
                    //                     $comp["descricao_composicao"] ?? null,
                    //                     $comp["unidade_composicao"] ?? null,
                    //                     $insumo["quantidade"] ?? 1,                          // coeficiente
                    //                     $insumo["preco_unitario"] ?? 0,
                    //                     ($insumo["quantidade"] ?? 1) * ($insumo["preco_unitario"] ?? 0),
                    //                     !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                    //                     $insumo["codigo_insumo"],                             // ✅ só insumo
                    //                     '',                                                   // ❌ serviço vazio
                    //                     $idServico
                    //                 ];

                    //                 $sqlComp->execute($paramsComp);
                    //                 $totalComposicoes++;
                    //             }
                    //         }

                    //         // =====================
                    //         // SERVIÇOS DA COMPOSIÇÃO
                    //         // =====================
                    //         if (!empty($comp["servicos"]) && is_array($comp["servicos"])) {
                    //             foreach ($comp["servicos"] as $srv) {

                    //                 $paramsComp = [
                    //                     $comp["descricao_composicao"] ?? null,
                    //                     $comp["unidade_composicao"] ?? null,
                    //                     $srv["quantidade"] ?? 1,                             // coeficiente
                    //                     $srv["preco_unitario"] ?? 0,
                    //                     ($srv["quantidade"] ?? 1) * ($srv["preco_unitario"] ?? 0),
                    //                     !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                    //                     '',                                                   // ❌ insumo vazio
                    //                     $srv["codigo_servico"],                               // ✅ só serviço
                    //                     $idServico
                    //                 ];

                    //                 $sqlComp->execute($paramsComp);
                    //                 $totalComposicoes++;
                    //             }
                    //         }
                    //     }
                    // }

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {

                    //     foreach ($servico["composicoes"] as $comp) {
                    //         if (!is_array($comp)) continue;

                    //         // Define se é insumo ou serviço
                    //         $codigoInsumo  = !empty($comp["codigo_composicao_insumos"])  ? $comp["codigo_composicao_insumos"]  : null;
                    //         $codigoServico = !empty($comp["codigo_composicao_servicos"]) ? $comp["codigo_composicao_servicos"] : null;

                    //         // ⚠️ segurança: nunca grava os dois
                    //         if ($codigoInsumo && $codigoServico) {
                    //             continue;
                    //         }

                    //         $quantidade = $comp["quantidade_composicao"] ?? 1;
                    //         $precoUnit  = $comp["preco_unitario_composicao"] ?? 0;
                    //         $total      = $quantidade * $precoUnit;

                    //         $paramsComp = [
                    //             $comp["descricao_composicao"],
                    //             $comp["unidade_composicao"],
                    //             $quantidade,                    // coeficiente
                    //             $precoUnit,
                    //             $total,
                    //             !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                    //             $codigoInsumo,                  // ✅ ou insumo
                    //             $codigoServico,                 // ✅ ou serviço
                    //             $idServico
                    //         ];

                    //         $sqlComp->execute($paramsComp);
                    //         $totalComposicoes++;
                    //     }
                    // }

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {

                    //     foreach ($servico["composicoes"] as $comp) {

                    //         // ======================
                    //         // INSUMOS
                    //         // ======================
                    //         if (!empty($comp["insumos"]) && is_array($comp["insumos"])) {
                    //             foreach ($comp["insumos"] as $insumo) {

                    //                 $quantidade = $insumo["quantidade"] ?? 1;
                    //                 $precoUnit  = $insumo["preco_unitario"] ?? 0;

                    //                 $paramsComp = [
                    //                     $comp["descricao_composicao"],
                    //                     $comp["unidade_composicao"],
                    //                     $quantidade,                         // coeficiente
                    //                     $precoUnit,
                    //                     $quantidade * $precoUnit,
                    //                     null,                                // data
                    //                     $insumo["codigo_insumo"],            // ✅ insumo
                    //                     null,                                // ❌ serviço
                    //                     $idServico
                    //                 ];

                    //                 $sqlComp->execute($paramsComp);
                    //                 $totalComposicoes++;
                    //             }
                    //         }

                    //         // ======================
                    //         // SERVIÇOS
                    //         // ======================
                    //         if (!empty($comp["servicos"]) && is_array($comp["servicos"])) {
                    //             foreach ($comp["servicos"] as $srv) {

                    //                 $quantidade = $srv["quantidade"] ?? 1;
                    //                 $precoUnit  = $srv["preco_unitario"] ?? 0;

                    //                 $paramsComp = [
                    //                     $comp["descricao_composicao"],
                    //                     $comp["unidade_composicao"],
                    //                     $quantidade,                         // coeficiente
                    //                     $precoUnit,
                    //                     $quantidade * $precoUnit,
                    //                     null,
                    //                     null,                                // ❌ insumo
                    //                     $srv["codigo_servico"],              // ✅ serviço
                    //                     $idServico
                    //                 ];

                    //                 $sqlComp->execute($paramsComp);
                    //                 $totalComposicoes++;
                    //             }
                    //         }
                    //     }
                    // }


                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {

                    //     foreach ($servico["composicoes"] as $comp) {
                    //         if (!is_array($comp)) continue;

                    //         $descricao = $comp["descricao_composicao"] ?? null;
                    //         $unidade   = $comp["unidade_composicao"] ?? null;
                    //         $quant     = $comp["quantidade_composicao"] ?? 1;
                    //         $preco     = $comp["preco_unitario_composicao"] ?? 0;
                    //         $total     = $quant * $preco;
                    //         $data      = !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null;

                    //         $codigoInsumo  = $comp["codigo_composicao_insumos"]  ?? null;
                    //         $codigoServico = $comp["codigo_composicao_servicos"] ?? null;

                    //         // ======================
                    //         // LINHA DE INSUMO
                    //         // ======================
                    //         if (!empty($codigoInsumo)) {
                    //             $paramsComp = [
                    //                 $descricao,
                    //                 $unidade,
                    //                 $quant,
                    //                 $preco,
                    //                 $total,
                    //                 $data,
                    //                 $codigoInsumo,   // ✅ insumo
                    //                 null,            // ❌ serviço
                    //                 $idServico
                    //             ];

                    //             $sqlComp->execute($paramsComp);
                    //             $totalComposicoes++;
                    //         }

                    //         // ======================
                    //         // LINHA DE SERVIÇO
                    //         // ======================
                    //         if (!empty($codigoServico)) {
                    //             $paramsComp = [
                    //                 $descricao,
                    //                 $unidade,
                    //                 $quant,
                    //                 $preco,
                    //                 $total,
                    //                 $data,
                    //                 null,             // ❌ insumo
                    //                 $codigoServico,   // ✅ serviço
                    //                 $idServico
                    //             ];

                    //             $sqlComp->execute($paramsComp);
                    //             $totalComposicoes++;
                    //         }
                    //     }
                    // }

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {

                    //     foreach ($servico["composicoes"] as $comp) {

                    //         if (!is_array($comp)) continue;

                    //         $descricao = $comp["descricao_composicao"] ?? '';
                    //         if ($descricao === '') continue;

                    //         $chaveDescricao = normalizaTexto($descricao);

                    //         $unidade = $comp["unidade_composicao"] ?? null;
                    //         $quant   = $comp["quantidade_composicao"] ?? 1;
                    //         $preco   = $comp["preco_unitario_composicao"] ?? 0;
                    //         $total   = $quant * $preco;
                    //         $data    = !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null;

                    //         // 🔍 CLASSIFICAÇÃO
                    //         if (isset($mapaInsumos[$chaveDescricao])) {
                    //             // ✅ É INSUMO
                    //             $codigoInsumo  = $mapaInsumos[$chaveDescricao];
                    //             $codigoServico = null;
                    //         } else {
                    //             // ✅ É SERVIÇO
                    //             $codigoInsumo  = null;
                    //             $codigoServico = $comp["codigo_composicao_servicos"] ?? null;
                    //         }

                    //         $paramsComp = [
                    //             $descricao,
                    //             $unidade,
                    //             $quant,
                    //             $preco,
                    //             $total,
                    //             $data,
                    //             $codigoInsumo,
                    //             $codigoServico,
                    //             $idServico
                    //         ];

                    //         $sqlComp->execute($paramsComp);
                    //         $totalComposicoes++;
                    //     }
                    // }

                    // if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {
                    //     foreach ($servico["composicoes"] as $comp) {
                    //         if (!is_array($comp)) continue;

                    //         // 🔴 A DECISÃO CORRETA É AQUI
                    //         // 1) tenta casar pelo código da composição (SINAPI) com o codigo_insumos_formulario já existente em insumos
                    //         $codigoInsumo = null;
                    //         $codigoServico = null;

                    //         // Se a SINAPI indicou que é insumo
                    //         if (!empty($comp["codigo_composicao_insumos"])) {

                    //             // tenta casar com insumo cadastrado
                    //             if (isset($mapaInsumosCodigo[$comp["codigo_composicao_insumos"]])) {
                    //                 $codigoInsumo = $mapaInsumosCodigo[$comp["codigo_composicao_insumos"]];
                    //             }

                    //             // se não achou, deixa NULL mesmo
                    //         }
                    //         // Se for serviço
                    //         else if (!empty($comp["codigo_composicao_servicos"])) {
                    //             $codigoServico = $comp["codigo_composicao_servicos"];
                    //         }


                    //         // if (!empty($comp["codigo_composicao_insumos"])) {
                    //         //     $codigoSinapi = $comp["codigo_composicao_insumos"];
                    //         //     if (isset($mapaInsumosCodigo[$codigoSinapi])) {
                    //         //         $codigoInsumo = $mapaInsumosCodigo[$codigoSinapi];
                    //         //     }
                    //         // }

                    //         // // 2) se ainda não achou, tenta casar pela descrição normalizada (exata)
                    //         // if ($codigoInsumo === null) {
                    //         //     $descricaoComp = $comp["descricao_composicao"] ?? '';
                    //         //     if ($descricaoComp !== '') {
                    //         //         $chaveDescricao = normalizaTexto($descricaoComp);
                    //         //         if (isset($mapaInsumos[$chaveDescricao])) {
                    //         //             $codigoInsumo = $mapaInsumos[$chaveDescricao];
                    //         //         } else {
                    //         //             // 3) se ainda não achou, faz uma busca aproximada por substring
                    //         //             $codigoAprox = buscarInsumoAproximado($chaveDescricao, $mapaInsumos);
                    //         //             if ($codigoAprox !== null) {
                    //         //                 $codigoInsumo = $codigoAprox;
                    //         //             }
                    //         //         }
                    //         //     }
                    //         // }

                    //         // // 3) regra extra: se a SINAPI indicou que é insumo (codigo_composicao_insumos preenchido)
                    //         // //    mas não encontramos correspondente em insumos, NÃO grava nada para essa linha
                    //         // if (!empty($comp["codigo_composicao_insumos"]) && $codigoInsumo === null) {
                    //         //     continue;
                    //         // }

                    //         // // 4) se achou insumo, grava em codigo_composicao_insumos; caso contrário, trata como serviço
                    //         // if ($codigoInsumo !== null) {
                    //         //     $codigoServico = null;
                    //         // } else {
                    //         //     $codigoServico = $comp["codigo_composicao_servicos"] ?? null;
                    //         // }

                    //         // 🔹 Agora monta os parâmetros corretamente
                    //         $paramsComp = [
                    //             $comp["descricao_composicao"] ?? null,
                    //             $comp["unidade_composicao"] ?? null,
                    //             $comp["quantidade_composicao"] ?? 0,   // coeficiente
                    //             $comp["preco_unitario_composicao"] ?? 0,
                    //             $comp["total_composicao"] ?? 0,
                    //             !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                    //             $codigoInsumo,
                    //             $codigoServico,
                    //             $idServico
                    //         ];

                    //         $sqlComp->execute($paramsComp);

                    //         // grava os mesmos dados na tabela de reserva
                    //         $paramsCompReserva = [
                    //             $comp["descricao_composicao"] ?? null,                           // descricao_composicao_reserva
                    //             $comp["unidade_composicao"] ?? null,                             // unidade_composicao_reserva
                    //             $comp["quantidade_composicao"] ?? 0,                             // quantidade_composicao_reserva
                    //             $comp["preco_unitario_composicao"] ?? 0,                         // preco_unitario_composicao_reserva
                    //             $comp["total_composicao"] ?? 0,                                  // total_composicao_reserva
                    //             !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null, // data_composicao_reserva
                    //             $codigoInsumo,                                                     // codigo_composicao_insumos_reserva
                    //             $codigoServico,                                                    // codigo_composicao_servicos_reserva
                    //             $idServico                                                         // codigo_servicos_reserva
                    //         ];

                    //         $sqlCompReserva->execute($paramsCompReserva);
                    //     }
                    // }

                    foreach ($servico["composicoes"] as $comp) {

                        $codigoInsumo  = null;
                        $codigoServico = null;

                        if (!empty($comp["codigo_composicao_insumos"])) {
                            $codigoInsumo = $comp["codigo_composicao_insumos"];
                        } elseif (!empty($comp["codigo_composicao_servicos"])) {
                            $codigoServico = $comp["codigo_composicao_servicos"];
                        }

                        $quantidade = $comp["quantidade_composicao"] ?? 0;
                        $preco      = $comp["preco_unitario_composicao"] ?? 0;

                        $paramsComp = [
                            $comp["descricao_composicao"] ?? null,
                            $comp["unidade_composicao"] ?? null,
                            $quantidade,
                            $preco,
                            $quantidade * $preco,
                            !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                            $codigoInsumo,
                            $codigoServico,
                            $idServico
                        ];

                        $sqlComp->execute($paramsComp);

                        $paramsCompReserva = [
                            $comp["descricao_composicao"] ?? null,                           // descricao_composicao_reserva
                            $comp["unidade_composicao"] ?? null,                             // unidade_composicao_reserva
                            $comp["quantidade_composicao"] ?? 0,                             // quantidade_composicao_reserva
                            $comp["preco_unitario_composicao"] ?? 0,                         // preco_unitario_composicao_reserva
                            $comp["total_composicao"] ?? 0,                                  // total_composicao_reserva
                            !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null, // data_composicao_reserva
                            $codigoInsumo,                                                     // codigo_composicao_insumos_reserva
                            $codigoServico,                                                    // codigo_composicao_servicos_reserva
                            $idServico                                                         // codigo_servicos_reserva
                        ];

                        $sqlCompReserva->execute($paramsCompReserva);
                    }
                } catch (PDOException $itemError) {
                    // limita volume de logs de erro de item
                    $errosItens++;
                    if ($errosItens <= 20) {
                        $log("❌ ERRO NO ITEM $index: " . $itemError->getMessage());
                        $log("➡️ Serviço: " . json_encode($servico, JSON_UNESCAPED_UNICODE));
                    }
                    continue;
                }

                // controle de batch/commit em lote
                $processedInBatch++;
                if ($processedInBatch >= $batchSize) {
                    if ($conn->inTransaction()) {
                        $conn->commit();
                    }
                    $conn->beginTransaction();
                    $processedInBatch = 0;
                }
            }

            if ($conn->inTransaction()) {
                $conn->commit();
            }

            echo "✅ Importação concluída\n";
            echo "📌 Serviços: $totalServicos\n";
            echo "📌 Composições: $totalComposicoes\n";
            echo "📁 Logs: " . $logFile . "\n";

            $log("✅ Importação finalizada — Serviços: $totalServicos, Composições: $totalComposicoes");
            if ($errosClassificacao > 20) {
                $log("ℹ️ Erros de classificação adicionais (não logados individualmente): " . ($errosClassificacao - 20));
            }
            if ($errosItens > 20) {
                $log("ℹ️ Erros de itens adicionais (não logados individualmente): " . ($errosItens - 20));
            }
        } catch (Throwable $ex) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $log("🔥 ERRO GERAL: " . $ex->getMessage());
            echo "❌ Erro geral — consulte o log\n";
        }
    }