<?php
require("Conexao.php");
require("../vendor/autoload.php"); // Dompdf via Composer
class ImportacaoSINAPI
{
    private $dados_insumo_sinapi;
    private $dados_servicos_sinapi;

    public function setDados_Insumo_Sinapi($dados_insumo_sinapi)
    {
        $this->dados_insumo_sinapi = $dados_insumo_sinapi;
    }

    public function getDados_Insumo_Sinapi()
    {
        return $this->dados_insumo_sinapi;
    }

    public function setDados_Servicos_Sinapi($dados_servicos_sinapi)
    {
        $this->dados_servicos_sinapi = $dados_servicos_sinapi;
    }

    public function getDados_Servicos_Sinapi()
    {
        return $this->dados_servicos_sinapi;
    }

    public function inserirDadosInsumosSinapi()
    {
        $pdo = Conexao::Obtem();  // apenas uma vez
        // -----------------------------
        // FUNÇÃO PARA NORMALIZAR STRINGS
        // -----------------------------
        $normalizar = function ($str) {
            return mb_strtolower(trim($str));
        };

        $classificarTipoInsumo = function ($item) use ($normalizar) {

            $descricao = $normalizar($item["descricao"]);
            $unidade   = $normalizar($item["unidade"]);
            $tipoBruto = $normalizar($item["tipo_insumo"]); // vinda da API (classificação preliminar)

            // ---------------------------------------
            // 0) REGRAS CRÍTICAS E PRIORITÁRIAS
            // ---------------------------------------

            // 0.1 — concreto usinado SEMPRE é material
            if (strpos($descricao, "concreto usinado") !== false) {
                return "material";
            }

            // 0.2 — conexões hidráulicas SEMPRE material
            $conexoes = ["tê", "tee", "luva", "joelho", "união", "cap", "ppr", "pead", "pvc"];
            foreach ($conexoes as $c) {
                if (strpos($descricao, $c) !== false) {
                    return "material";
                }
            }

            // 0.3 — vidro sempre MATERIAL
            if (strpos($descricao, "vidro") !== false) {
                return "material";
            }

            // 0.4 — itens de vigilância / pessoal
            if (
                strpos($descricao, "vigia") !== false ||
                strpos($descricao, "segurança") !== false ||
                strpos($descricao, "porteiro") !== false ||
                strpos($descricao, "auxiliar de serviços") !== false
            ) {
                return "mão de obra";
            }

            // 0.5 — itens metálicos = MATERIAL  ← COLOQUE AQUI
            if (
                strpos($descricao, "aço") !== false ||
                strpos($descricao, "galvanizado") !== false ||
                strpos($descricao, "alça") !== false ||
                strpos($descricao, "perfil") !== false ||
                strpos($descricao, "suporte") !== false ||
                strpos($descricao, "grampo") !== false
            ) {
                return "material";
            }

            // ---------------------------------------
            // 1) Se o tipo veio da API/sinapi e está correto, usa
            // ---------------------------------------

            if (in_array($tipoBruto, ["material", "mão de obra", "equipamento", "equipamento de obra", "serviço"])) {
                return $tipoBruto;
            }

            // ---------------------------------------
            // 2) MÃO DE OBRA POR UNIDADE
            // ---------------------------------------
            $unidadesMaoObra = ["h", "hh", "hora", "dia", "diária", "mes", "mês"];
            if (in_array($unidade, $unidadesMaoObra)) {
                return "mão de obra";
            }

            // ---------------------------------------
            // 3) MÃO DE OBRA POR PALAVRA
            // ---------------------------------------
            $indicadoresMO = [
                "encargos sociais",
                "custo horário",
                "equipe",
                "servente",
                "pedreiro",
                "carpinteiro",
                "operador",
                "eletricista",
                "pintor",
                "armador",
                "ajudante",
                "técnico",
                "engenheiro",
                "mestre"
            ];
            foreach ($indicadoresMO as $p) {
                if (strpos($descricao, $p) !== false) {
                    return "mão de obra";
                }
            }

            // ---------------------------------------
            // 4) EQUIPAMENTO / LOCAÇÃO
            // ---------------------------------------
            $equipamentos = [
                "betoneira",
                "escavadeira",
                "rompedor",
                "guindaste",
                "plataforma",
                "motoniveladora",
                "compactador"
            ];
            foreach ($equipamentos as $p) {
                if (strpos($descricao, $p) !== false) {
                    return "equipamento de obra";
                }
            }

            if (strpos($descricao, "locação") !== false || strpos($descricao, "aluguel") !== false) {
                return "equipamento de obra";
            }

            // ---------------------------------------
            // 5) SERVIÇOS
            // ---------------------------------------
            if (
                strpos($descricao, "execução") !== false ||
                strpos($descricao, "aplicação") !== false ||
                strpos($descricao, "serviço") !== false
            ) {
                return "serviço";
            }

            // ---------------------------------------
            // 6) PADRÃO
            // ---------------------------------------
            return "material";
        };

        try {

            // -----------------------------
            // BUSCA TABELAS
            // -----------------------------
            $mapaTabelas = [];
            $sql = "SELECT numero_tabela, nome_tabela FROM tabelas";
            $rs = Conexao::Obtem()->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rs as $t) {
                $mapaTabelas[$normalizar($t['nome_tabela'])] = $t['numero_tabela'];
            }

            // -----------------------------
            // BUSCA GRUPOS
            // -----------------------------
            $mapaGrupos = [];
            $sql = "SELECT numero_grupo_principal, nome_grupo_principal FROM grupo_principal";
            $rs = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rs as $g) {
                $mapaGrupos[$normalizar($g['nome_grupo_principal'])] = $g['numero_grupo_principal'];
            }

            // -----------------------------
            // BUSCA UNIDADES DE MEDIDA
            // -----------------------------
            $mapaUnidades = [];
            $sql = "SELECT sigla_unidade_medida, descricao_unidade_medida FROM unidade_medida";
            $rs = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rs as $u) {
                $sig = $normalizar($u["sigla_unidade_medida"]);
                $des = $normalizar($u["descricao_unidade_medida"]);

                // indexa por sigla
                $mapaUnidades[$sig] = [
                    "sigla" => $u["sigla_unidade_medida"],
                    "descricao" => $u["descricao_unidade_medida"]
                ];

                // indexa por nome completo
                $mapaUnidades[$des] = [
                    "sigla" => $u["sigla_unidade_medida"],
                    "descricao" => $u["descricao_unidade_medida"]
                ];
            }

            // -----------------------------
            // BUSCA INSUMOS SINAPI
            // -----------------------------
            $dadosSinapi = $this->getDados_Insumo_Sinapi();


            // -----------------------------
            // CHECAGEM DE DUPLICIDADE
            // -----------------------------
            $sqlDup = "SELECT COUNT(*) FROM insumos WHERE codigo_insumos_formulario = :cod";
            $checkDup = $pdo->prepare($sqlDup);


            // -----------------------------
            // PREPARA INSERT
            // -----------------------------
            $sqlInsert = "
        INSERT INTO insumos (
            codigo_tabela_insumos,
            nome_tabela_insumos,
            descricao_insumo,
            sinonimo_insumo,
            grupo_insumo,
            tipo_insumo,
            sigla_unidade_medida_insumo,
            descricao_unidade_medida,
            preco_insumo,
            tipo_do_insumo,
            codigo_insumos_formulario
        ) VALUES (
            :codigo_tabela_insumos,
            :nome_tabela_insumos,
            :descricao_insumo,
            :sinonimo_insumo,
            :grupo_insumo,
            :tipo_insumo,
            :sigla_unidade_medida_insumo,
            :descricao_unidade_medida,
            :preco_insumo,
            :tipo_do_insumo,
            :codigo_insumos_formulario
        )";
            $stmtInsert = $pdo->prepare($sqlInsert);


            // -----------------------------
            // LOOP PRINCIPAL
            // -----------------------------
            foreach ($dadosSinapi as $item) {

                // -----------------------------
                // 1) CHECA DUPLICIDADE
                // -----------------------------
                $checkDup->execute([":cod" => $item["codigo"]]);
                if ($checkDup->fetchColumn() > 0) {
                    continue; // já existe → ignora
                }

                if (!isset($item["tabela_sugerida"]) || empty($item["tabela_sugerida"])) {
                    continue; // pula porque não tem tabela
                }

                $tabelaNome = $normalizar($item["tabela_sugerida"]);
                $codigoTabela = $mapaTabelas[$tabelaNome] ?? null;

                if (!$codigoTabela) {
                    continue;
                }


                // -----------------------------
                // 3) GRUPO
                // -----------------------------
                $grupoNome = $normalizar($item["grupo_sugerido"]);
                $codigoGrupo = $mapaGrupos[$grupoNome] ?? 0;

                // -----------------------------
                // 4) UNIDADE DE MEDIDA
                // -----------------------------
                $uniSigla = $normalizar($item["unidade"]);
                $uniNome  = $normalizar($item["unidade_nome"]);

                if (isset($mapaUnidades[$uniSigla])) {
                    $siglaFinal = $mapaUnidades[$uniSigla]["sigla"];
                    $descFinal  = $mapaUnidades[$uniSigla]["descricao"];
                } elseif (isset($mapaUnidades[$uniNome])) {
                    $siglaFinal = $mapaUnidades[$uniNome]["sigla"];
                    $descFinal  = $mapaUnidades[$uniNome]["descricao"];
                } else {
                    $siglaFinal = "NC";
                    $descFinal  = "NÃO COMPATÍVEL";
                }

                $tipoClassificado = $classificarTipoInsumo($item);
                // -----------------------------
                // EXECUTA INSERT
                // -----------------------------
                $stmtInsert->execute([
                    ":codigo_tabela_insumos"       => $codigoTabela,
                    ":nome_tabela_insumos"         => $item["tabela_sugerida"],
                    ":descricao_insumo"            => $item["descricao"],
                    ":sinonimo_insumo"             => $item["descricao"],
                    ":grupo_insumo"                => $codigoGrupo,
                    ":tipo_insumo"                 => $tipoClassificado,
                    ":sigla_unidade_medida_insumo" => $siglaFinal,
                    ":descricao_unidade_medida"    => $descFinal,
                    ":preco_insumo"                => $item["preco"],
                    ":tipo_do_insumo"              => $tipoClassificado,
                    ":codigo_insumos_formulario"   => $item["codigo"]
                ]);
            }

            return ["status" => "ok", "msg" => "Insumos SINAPI importados com sucesso!"];
        } catch (PDOException $pdo) {
            return ["status" => "erro", "msg" => $pdo->getMessage()];
        } catch (Exception $ex) {
            return ["status" => "erro", "msg" => $ex->getMessage()];
        }
    }


    // public function inserirDadosInsumosSinapi()
    // {
    //     try {

    //         // -----------------------------
    //         // BUSCA TABELAS
    //         // -----------------------------
    //         $sqlTabelas = "SELECT numero_tabela, nome_tabela FROM tabelas";
    //         $cmdTabelas = Conexao::Obtem()->prepare($sqlTabelas);
    //         $cmdTabelas->execute();
    //         $resultado_busca_tabelas = $cmdTabelas->fetchAll(PDO::FETCH_ASSOC);

    //         // -----------------------------
    //         // BUSCA GRUPOS
    //         // -----------------------------
    //         $sqlGrupos = "SELECT numero_grupo_principal, nome_grupo_principal FROM grupo_principal";
    //         $cmdGrupos = Conexao::Obtem()->prepare($sqlGrupos);
    //         $cmdGrupos->execute();
    //         $resultado_busca_grupos_insumos = $cmdGrupos->fetchAll(PDO::FETCH_ASSOC);

    //         // -----------------------------
    //         // BUSCA UNIDADE DE MEDIDAS
    //         // -----------------------------
    //         $sqlUnidadeMedidas = "SELECT sigla_unidade_medida, descricao_unidade_medida FROM unidade_medida";
    //         $cmdUnidadeMedidas = Conexao::Obtem()->prepare($sqlUnidadeMedidas);
    //         $cmdUnidadeMedidas->execute();
    //         $resultado_busca_unidade_medida = $cmdUnidadeMedidas->fetchAll(PDO::FETCH_ASSOC);

    //         // -----------------------------
    //         // MAPA TABELAS
    //         // -----------------------------
    //         $mapaTabelas = [];
    //         foreach ($resultado_busca_tabelas as $tabela) {
    //             $mapaTabelas[mb_strtolower(trim($tabela['nome_tabela']))] = $tabela['numero_tabela'];
    //         }

    //         // -----------------------------
    //         // MAPA GRUPOS
    //         // -----------------------------
    //         $mapaGrupos = [];
    //         foreach ($resultado_busca_grupos_insumos as $grupo) {
    //             $mapaGrupos[mb_strtolower(trim($grupo['nome_grupo_principal']))] = $grupo['numero_grupo_principal'];
    //         }

    //         // -----------------------------
    //         // MAPA UNIDADE DE MEDIDA  
    //         // (compatibilização automática)
    //         // -----------------------------
    //         $mapaUnidades = [];

    //         foreach ($resultado_busca_unidade_medida as $un) {
    //             $sigla = mb_strtolower(trim($un['sigla_unidade_medida']));
    //             $desc  = mb_strtolower(trim($un['descricao_unidade_medida']));

    //             // mapping both sigla and description for matching
    //             $mapaUnidades[$sigla] = [
    //                 "sigla" => $un['sigla_unidade_medida'],
    //                 "descricao" => $un['descricao_unidade_medida']
    //             ];

    //             $mapaUnidades[$desc] = [
    //                 "sigla" => $un['sigla_unidade_medida'],
    //                 "descricao" => $un['descricao_unidade_medida']
    //             ];
    //         }

    //         // BUSCA DADOS DA SINAPI
    //         $dadosSinapi = $this->getDados_Insumo_Sinapi();

    //         // PREPARA INSERT
    //         $sqlInsert = "INSERT INTO insumos (
    //         codigo_tabela_insumos,
    //         nome_tabela_insumos,
    //         descricao_insumo,
    //         sinonimo_insumo,
    //         grupo_insumo,
    //         tipo_insumo,
    //         sigla_unidade_medida_insumo,
    //         descricao_unidade_medida,
    //         preco_insumo,
    //         tipo_do_insumo,
    //         codigo_insumos_formulario
    //     ) VALUES (
    //         :codigo_tabela_insumos,
    //         :nome_tabela_insumos,
    //         :descricao_insumo,
    //         :sinonimo_insumo,
    //         :grupo_insumo,
    //         :tipo_insumo,
    //         :sigla_unidade_medida_insumo,
    //         :descricao_unidade_medida,
    //         :preco_insumo,
    //         :tipo_do_insumo,
    //         :codigo_insumos_formulario
    //     )";

    //         $stmt = Conexao::Obtem()->prepare($sqlInsert);

    //         // LOOP
    //         foreach ($dadosSinapi as $item) {

    //             // -----------------------------
    //             // 1) TABELA
    //             // -----------------------------
    //             $nomeTabela = mb_strtolower(trim($item['tabela_sugerida']));
    //             $codigoTabela = $mapaTabelas[$nomeTabela] ?? null;

    //             if (!$codigoTabela) {
    //                 continue; // tabela não encontrada → ignora
    //             }

    //             // -----------------------------
    //             // 2) GRUPO
    //             // -----------------------------
    //             $nomeGrupo = mb_strtolower(trim($item['grupo_sugerido']));
    //             $codigoGrupo = $mapaGrupos[$nomeGrupo] ?? 0;

    //             // -----------------------------
    //             // 3) UNIDADE DE MEDIDA
    //             // -----------------------------
    //             $siglaSinapi = mb_strtolower(trim($item['unidade']));
    //             $nomeSinapi  = mb_strtolower(trim($item['unidade_nome']));

    //             $siglaFinal = null;
    //             $descFinal  = null;

    //             // Tenta match pela sigla
    //             if (isset($mapaUnidades[$siglaSinapi])) {

    //                 $siglaFinal = $mapaUnidades[$siglaSinapi]["sigla"];
    //                 $descFinal  = $mapaUnidades[$siglaSinapi]["descricao"];
    //             } elseif (isset($mapaUnidades[$nomeSinapi])) {

    //                 // Tenta match pela descrição completa
    //                 $siglaFinal = $mapaUnidades[$nomeSinapi]["sigla"];
    //                 $descFinal  = $mapaUnidades[$nomeSinapi]["descricao"];
    //             } else {
    //                 // ⚠️ Unidade não encontrada → marca como NÃO COMPATÍVEL
    //                 $siglaFinal = "NC";
    //                 $descFinal  = "NÃO COMPATÍVEL";
    //             }

    //             // -----------------------------
    //             // INSERT
    //             // -----------------------------
    //             $stmt->execute([
    //                 ':codigo_tabela_insumos' => $codigoTabela,
    //                 ':nome_tabela_insumos' => $item['tabela_sugerida'],
    //                 ':descricao_insumo' => $item['descricao'],
    //                 ':sinonimo_insumo' => $item['descricao'],
    //                 ':grupo_insumo' => $codigoGrupo,
    //                 ':tipo_insumo' => $item['tipo_insumo'],
    //                 ':sigla_unidade_medida_insumo' => $siglaFinal,
    //                 ':descricao_unidade_medida' => $descFinal,
    //                 ':preco_insumo' => $item['preco'],
    //                 ':tipo_do_insumo' => $item['tipo_insumo'],
    //                 ':codigo_insumos_formulario' => $item['codigo']
    //             ]);
    //         }

    //         return ["status" => "ok", "msg" => "Insumos SINAPI importados com sucesso!"];
    //     } catch (PDOException $pdo) {
    //         return ["status" => "erro", "msg" => $pdo->getMessage()];
    //     } catch (Exception $ex) {
    //         return ["status" => "erro", "msg" => $ex->getMessage()];
    //     }
    // }


    // public function inserirDadosInsumosSinapi()
    // {
    //     try {

    //         // Busca tabelas
    //         $sqlTabelas = "SELECT numero_tabela, nome_tabela FROM tabelas";
    //         $cmdTabelas = Conexao::Obtem()->prepare($sqlTabelas);
    //         $cmdTabelas->execute();
    //         $resultado_busca_tabelas = $cmdTabelas->fetchAll(PDO::FETCH_ASSOC);

    //         // Busca grupos
    //         $sqlGrupos = "SELECT numero_grupo_principal , nome_grupo_principal FROM grupo_principal";
    //         $cmdGrupos = Conexao::Obtem()->prepare($sqlGrupos);
    //         $cmdGrupos->execute();
    //         $resultado_busca_grupos_insumos = $cmdGrupos->fetchAll(PDO::FETCH_ASSOC);

    //         $sqlUnidadeMedidas = "select sigla_unidade_medida , descricao_unidade_medida from unidade_medida";
    //         $cmdUnidadeMedidas = Conexao::Obtem()->prepare($sqlUnidadeMedidas);
    //         $cmdUnidadeMedidas->execute();
    //         $resultado_busca_unidade_medida = $cmdUnidadeMedidas->fetchAll(PDO::FETCH_ASSOC);

    //         // Mapa tabelas (nome -> numero)
    //         $mapaTabelas = [];
    //         foreach ($resultado_busca_tabelas as $tabela) {
    //             $mapaTabelas[mb_strtolower(trim($tabela['nome_tabela']))] = $tabela['numero_tabela'];
    //         }

    //         // Mapa grupos (nome -> numero)
    //         $mapaGrupos = [];
    //         foreach ($resultado_busca_grupos_insumos as $grupo) {
    //             $mapaGrupos[mb_strtolower(trim($grupo['nome_grupo_principal']))] = $grupo['numero_grupo_principal'];
    //         }

    //         // Busca insumos SINAPI
    //         $dadosSinapi = $this->getDados_Insumo_Sinapi();

    //         $sqlInsert = "INSERT INTO insumos (
    //         codigo_tabela_insumos,
    //         nome_tabela_insumos,
    //         descricao_insumo,
    //         sinonimo_insumo,
    //         grupo_insumo,
    //         tipo_insumo,
    //         sigla_unidade_medida_insumo,
    //         descricao_unidade_medida,
    //         preco_insumo,
    //         tipo_do_insumo,
    //         codigo_insumos_formulario
    //     ) VALUES (
    //         :codigo_tabela_insumos,
    //         :nome_tabela_insumos,
    //         :descricao_insumo,
    //         :sinonimo_insumo,
    //         :grupo_insumo,
    //         :tipo_insumo,
    //         :sigla_unidade_medida_insumo,
    //         :descricao_unidade_medida,
    //         :preco_insumo,
    //         :tipo_do_insumo,
    //         :codigo_insumos_formulario
    //     )";

    //         $stmt = Conexao::Obtem()->prepare($sqlInsert);

    //         foreach ($dadosSinapi as $item) {

    //             // Encontrar código da tabela
    //             $nomeTabela = mb_strtolower(trim($item['tabela_sugerida']));
    //             $codigoTabela = $mapaTabelas[$nomeTabela] ?? null;

    //             if (!$codigoTabela) {
    //                 // Se nao encontrar tabela, pula ou loga
    //                 continue;
    //             }

    //             // Encontrar código do grupo
    //             $nomeGrupo = mb_strtolower(trim($item['grupo_sugerido']));
    //             $codigoGrupo = $mapaGrupos[$nomeGrupo] ?? null;

    //             if (!$codigoGrupo) {
    //                 // Se não encontrar grupo, seta como "0" ou pula
    //                 $codigoGrupo = 0;
    //             }

    //             $stmt->execute([
    //                 ':codigo_tabela_insumos' => $codigoTabela,
    //                 ':nome_tabela_insumos' => $item['tabela_sugerida'],
    //                 ':descricao_insumo' => $item['descricao'],
    //                 ':sinonimo_insumo' => $item['descricao'],
    //                 ':grupo_insumo' => $codigoGrupo,
    //                 ':tipo_insumo' => $item['tipo_insumo'],
    //                 ':sigla_unidade_medida_insumo' => $item['unidade'],
    //                 ':descricao_unidade_medida' => $item['unidade_nome'],
    //                 ':preco_insumo' => $item['preco'],
    //                 ':tipo_do_insumo' => $item['tipo_insumo'],
    //                 ':codigo_insumos_formulario' => $item['codigo']
    //             ]);
    //         }

    //         return ["status" => "ok", "msg" => "Insumos SINAPI importados com sucesso!"];
    //     } catch (PDOException $pdo) {
    //         return ["status" => "erro", "msg" => $pdo->getMessage()];
    //     } catch (Exception $ex) {
    //         return ["status" => "erro", "msg" => $ex->getMessage()];
    //     }
    // }

    // public function inserirDadosServicosSinapi()
    // {
    //     // Busca tabelas
    //     $sqlTabelas = "SELECT numero_tabela, nome_tabela FROM tabelas";
    //     $cmdTabelas = Conexao::Obtem()->prepare($sqlTabelas);
    //     $cmdTabelas->execute();
    //     $resultado_busca_tabelas = $cmdTabelas->fetchAll(PDO::FETCH_ASSOC);

    //     $sqlUnidadeMedidas = "select sigla_unidade_medida_servicos,descricao_unidade_medida_servicos from unidade_medida_servicos";
    //     $comando_busca_unidade_medida = Conexao::Obtem()->prepare($sqlUnidadeMedidas);
    //     $comando_busca_unidade_medida->execute();
    //     $resultado_busca_unidade_medida = $comando_busca_unidade_medida->fetchAll(PDO::FETCH_ASSOC);


    //     $data = $this->getDados_Servicos_Sinapi();
    //     $servicos_final = $data["servicos"] ?? $data; // se vier formatado, pega só "servicos", senão usa tudo
    //     $conn = Conexao::Obtem();

    //     $totalServicos = 0;
    //     $totalComposicoes = 0;

    //     // Caminho do log
    //     $logFile = __DIR__ . "/sinapi_import.log";
    //     if (!file_exists(dirname($logFile))) {
    //         mkdir(dirname($logFile), 0777, true);
    //     }

    //     // Função interna para log
    //     $log = function ($msg) use ($logFile) {
    //         $line = "[" . date("Y-m-d H:i:s") . "] " . $msg . PHP_EOL;
    //         file_put_contents($logFile, $line, FILE_APPEND);
    //     };

    //     try {
    //         // $conn->beginTransaction();

    //         $sqlServ = $conn->prepare("
    //             INSERT INTO servicos (
    //                 codigo_tabela_servicos, nome_tabela_servicos,
    //                 descricao_servicos, complemento_servicos, sinonimo_servicos,
    //                 sigla_unidade_medida_servicos, descricao_unidade_medida_servicos,
    //                 grupo_servicos, grupo_tipo_servicos,
    //                 descritivo_servico, memorial_executivo_servico,
    //                 codigo_servicos_formulario
    //             ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
    //         ");

    //         $sqlComp = $conn->prepare("
    //         INSERT INTO composicao (
    //             descricao_composicao, unidade_composicao, quantidade_composicao,
    //             preco_unitario_composicao, total_composicao, data_composicao,
    //             codigo_composicao_insumos, codigo_composicao_servicos, codigo_servicos
    //         ) VALUES (?,?,?,?,?,?,?,?,?)
    //     ");

    //         // Função de classificação da tabela
    //         function classificarTabelaSinapi($descricao, $tabelas)
    //         {
    //             $descricao = strtolower($descricao);

    //             $regras = [
    //                 'hidráulica' => ['hidr', 'água', 'esgoto', 'tubo', 'rede'],
    //                 'instalação elétrica' => ['elétr', 'cabo', 'fio', 'quadro', 'tomada'],
    //                 'pintura' => ['pint', 'tinta', 'verniz'],
    //                 'estrutura' => ['concreto', 'armadura', 'forma', 'viga', 'pilar', 'laje'],
    //                 'fundação' => ['funda', 'estaca', 'sapata'],
    //                 'acabamento' => ['revest', 'acabamento', 'piso', 'azulejo'],
    //                 'reforma' => ['reforma', 'restaura'],
    //                 'paisagismo' => ['grama', 'paisag'],
    //                 'engenharia' => ['engenharia'],
    //                 'obra' => ['obra', 'constru']
    //             ];

    //             foreach ($regras as $nomeTabela => $palavras) {
    //                 foreach ($palavras as $palavra) {
    //                     if (str_contains($descricao, $palavra)) {
    //                         // Procura tabela correspondente no banco
    //                         foreach ($tabelas as $t) {
    //                             if (strtolower($t['nome_tabela']) == $nomeTabela) {
    //                                 return $t;
    //                             }
    //                         }
    //                     }
    //                 }
    //             }

    //             return null; // não encontrado
    //         }


    //         foreach ($servicos_final as $index => $servico) {

    //             $classificacao = classificarTabelaSinapi($servico["nome_tabela_servicos"], $resultado_busca_tabelas);

    //             if (!$classificacao) {
    //                 $log("⚠️ Não foi possível classificar tabela para: " . $servico["nome_tabela_servicos"]);
    //                 continue;
    //             }

    //             $numeroTabela = $classificacao["numero_tabela"];
    //             $nomeTabela = $classificacao["nome_tabela"];


    //             try {
    //                 $paramsServ = [
    //                     $numeroTabela,                             // codigo_tabela_servicos ✅
    //                     $nomeTabela,                               // nome_tabela_servicos ✅
    //                     $servico["descricao_servicos"] ?? null,
    //                     $servico["complemento_servicos"] ?? null,
    //                     $servico["sinonimo_servicos"] ?? null,
    //                     $servico["sigla_unidade_medida_servicos"] ?? null,
    //                     $servico["descricao_unidade_medida_servicos"] ?? null,
    //                     $servico["grupo_servicos"] ?? null,
    //                     $servico["grupo_tipo_servicos"] ?? null,
    //                     $servico["descritivo_servico"] ?? null,
    //                     $servico["memorial_executivo_servico"] ?? null,
    //                     $servico["codigo_servicos_formulario"] ?? null
    //                 ];


    //                 $sqlServ->execute($paramsServ);
    //                 $idServico = $conn->lastInsertId();
    //                 $totalServicos++;

    //                 if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {
    //                     foreach ($servico["composicoes"] as $comp) {

    //                         if (!is_array($comp)) continue;

    //                         $paramsComp = [
    //                             $comp["descricao_composicao"] ?? null,
    //                             $comp["unidade_composicao"] ?? null,
    //                             $comp["quantidade_composicao"] ?? null,
    //                             $comp["preco_unitario_composicao"] ?? null,
    //                             $comp["total_composicao"] ?? null,
    //                             !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
    //                             $comp["codigo_composicao_insumos"] ?? null,
    //                             $comp["codigo_composicao_servicos"] ?? null,
    //                             $idServico
    //                         ];

    //                         $sqlComp->execute($paramsComp);
    //                         $totalComposicoes++;
    //                     }
    //                 }
    //             } catch (PDOException $itemError) {
    //                 $log("❌ ERRO NO ITEM $index: " . $itemError->getMessage());
    //                 $log("➡️ Serviço: " . json_encode($servico, JSON_UNESCAPED_UNICODE));
    //                 $log("➡️ Params: " . json_encode($paramsServ, JSON_UNESCAPED_UNICODE));
    //                 continue;
    //             }
    //         }

    //         // $conn->commit();

    //         echo "✅ Importação concluída\n";
    //         echo "📌 Serviços: $totalServicos\n";
    //         echo "📌 Composições: $totalComposicoes\n";
    //         echo "📁 Logs: " . $logFile . "\n";

    //         $log("✅ Importação finalizada — Serviços: $totalServicos, Composições: $totalComposicoes");
    //     } catch (Throwable $ex) {

    //         if ($conn->inTransaction()) {
    //             $conn->rollBack();
    //         }

    //         $log("🔥 ERRO GERAL: " . $ex->getMessage());
    //         echo "❌ Erro geral — consulte o log\n";
    //     }
    // }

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

        // Função interna para log
        $log = function ($msg) use ($logFile) {
            $line = "[" . date("Y-m-d H:i:s") . "] " . $msg . PHP_EOL;
            file_put_contents($logFile, $line, FILE_APPEND);
        };

        try {
            // $conn->beginTransaction();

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
                    $log("⚠️ Não foi possível classificar serviço: " . ($servico["descricao_servicos"] ?? ''));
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

                    if (!empty($servico["composicoes"]) && is_array($servico["composicoes"])) {
                        foreach ($servico["composicoes"] as $comp) {
                            if (!is_array($comp)) continue;

                            // 🔴 A DECISÃO CORRETA É AQUI
                            // 1) tenta casar pelo código da composição (SINAPI) com o codigo_insumos_formulario já existente em insumos
                            $codigoInsumo = null;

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

                            // 🔹 Agora monta os parâmetros corretamente
                            $paramsComp = [
                                $comp["descricao_composicao"] ?? null,
                                $comp["unidade_composicao"] ?? null,
                                $comp["quantidade_composicao"] ?? 0,   // coeficiente
                                $comp["preco_unitario_composicao"] ?? 0,
                                $comp["total_composicao"] ?? 0,
                                !empty($comp["data_composicao"]) ? $comp["data_composicao"] : null,
                                $codigoInsumo,
                                $codigoServico,
                                $idServico
                            ];

                            $sqlComp->execute($paramsComp);

                            // grava os mesmos dados na tabela de reserva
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
                    }
                } catch (PDOException $itemError) {
                    $log("❌ ERRO NO ITEM $index: " . $itemError->getMessage());
                    $log("➡️ Serviço: " . json_encode($servico, JSON_UNESCAPED_UNICODE));
                    continue;
                }
            }

            // $conn->commit();

            echo "✅ Importação concluída\n";
            echo "📌 Serviços: $totalServicos\n";
            echo "📌 Composições: $totalComposicoes\n";
            echo "📁 Logs: " . $logFile . "\n";

            $log("✅ Importação finalizada — Serviços: $totalServicos, Composições: $totalComposicoes");
        } catch (Throwable $ex) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $log("🔥 ERRO GERAL: " . $ex->getMessage());
            echo "❌ Erro geral — consulte o log\n";
        }
    }
}
