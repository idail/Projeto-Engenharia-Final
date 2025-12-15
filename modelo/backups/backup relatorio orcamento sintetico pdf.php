public function gerar_relatorio_emissao_orcamento_sintetico()
    {
        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();


            if ($unidadeConstrutiva === "") {

                $sqlDados = "
        SELECT
            ore.nome_unidade_construtiva_orcamento_reserva AS unidade_construtiva,
            ore.referencia_orcamento_reserva AS referencia,
            ore.descricao_orcamento_reserva AS descricao,
            ore.unidade_orcamento_reserva AS unidade,
            ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
            SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
            CASE 
                WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
                    SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) 
                        / ore.quantidade_orcada_orcamento_reserva
                ELSE 0
            END AS preco_unitario,
            SUBSTRING_INDEX(ore.referencia_orcamento_reserva, '.', 1) AS codigo_pai
        FROM orcamento_reserva ore
        LEFT JOIN composicao cmp 
            ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        WHERE ore.codigo_obra_orcamento_reserva = :obra
        GROUP BY
            ore.nome_unidade_construtiva_orcamento_reserva,
            ore.codigo_orcamento_reserva,
            ore.referencia_orcamento_reserva,
            ore.descricao_orcamento_reserva,
            ore.unidade_orcamento_reserva,
            ore.quantidade_orcada_orcamento_reserva
        ORDER BY
            codigo_pai, referencia
    ";
            } else {

                $sqlDados = "
        SELECT
            ore.referencia_orcamento_reserva AS referencia,
            ore.descricao_orcamento_reserva AS descricao,
            ore.unidade_orcamento_reserva AS unidade,
            ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
            SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
            CASE 
                WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
                    SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) 
                        / ore.quantidade_orcada_orcamento_reserva
                ELSE 0
            END AS preco_unitario,
            SUBSTRING_INDEX(ore.referencia_orcamento_reserva, '.', 1) AS codigo_pai
        FROM orcamento_reserva ore
        LEFT JOIN composicao cmp 
            ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        WHERE ore.codigo_obra_orcamento_reserva = :obra
          AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)
        GROUP BY
            ore.codigo_orcamento_reserva,
            ore.referencia_orcamento_reserva,
            ore.descricao_orcamento_reserva,
            ore.unidade_orcamento_reserva,
            ore.quantidade_orcada_orcamento_reserva
        ORDER BY
            codigo_pai, referencia
    ";
            }

            // esse sql retorna dados da tabela orcamento_reserva

            //     $sqlDados = "
            //         SELECT
            //             o.referencia_orcamento AS referencia,
            //             o.descricao_orcamento AS descricao,
            //             o.unidade_orcamento AS unidade,
            //             o.quantidade_orcada_orcamento AS quantidade_orcada,
            //             SUM(cmp.total_composicao * o.quantidade_orcada_orcamento) AS preco_total,
            //             CASE 
            //                 WHEN o.quantidade_orcada_orcamento > 0 THEN
            //                     SUM(cmp.total_composicao * o.quantidade_orcada_orcamento) / o.quantidade_orcada_orcamento
            //                 ELSE 0
            //             END AS preco_unitario,
            //             SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS codigo_pai
            //         FROM orcamento o
            //         LEFT JOIN composicao cmp 
            //             ON cmp.codigo_servicos = o.codigo_servicos_composicao_orcamento
            //         INNER JOIN controle_registro_reserva cr 
            //             ON cr.codigo_obra_registro_reserva = o.codigo_obra
            //         WHERE o.codigo_obra = :obra
            //     ";

            // if ($unidadeConstrutiva) {
            //     $sqlDados .= " 
            //         AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:unidade)
            //     ";
            // }

            // $sqlDados .= "
            //         GROUP BY
            //             o.codigo_orcamento,
            //             o.referencia_orcamento,
            //             o.descricao_orcamento,
            //             o.unidade_orcamento,
            //             o.quantidade_orcada_orcamento
            //         ORDER BY
            //             codigo_pai, referencia
            //     ";


            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);

            if ($unidadeConstrutiva !== "") {
                $stmt->bindValue(':unidade', $unidadeConstrutiva, PDO::PARAM_STR);
            }

            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $grupos = [];

            foreach ($dados as $d) {
                $uc = trim($d['unidade_construtiva'] ?? 'SEM UNIDADE');
                $grupos[$uc][] = $d;
            }



            $sqlObra = "SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra FROM obra WHERE codigo_obra = :obra";
            $stmtObra = $con->prepare($sqlObra);
            $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtObra->execute();
            $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);

            // var_dump($dados);
        } catch (Exception $e) {
            die("Erro ao consultar: " . $e->getMessage());
        }

        ob_start();
        $dataHoje = date("d/m/Y H:i:s");

        $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        $logoBase64 = base64_encode(file_get_contents($logoPath));
        $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;
    ?>

        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 11px;
            }

            .header-table td {
                background-color: #eee;
                font-weight: bold;
                text-align: left;
                padding: 4px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 4px;
                text-align: right;
            }

            th {
                background-color: #eee;
            }

            td.desc,
            th.desc {
                text-align: left;
            }
        </style>

        <table>
            <tr>
                <td style="width: 150px;"><img src="<?= $logoDataUri ?>" alt="Logo" width="140"></td>
                <td style="text-align: center; font-size: 20px; font-weight: bold;">Orçamento</td>
            </tr>
        </table>

        <table>
            <tr class="header-table">
                <td>Obra:</td>
                <td><?= htmlspecialchars($codigoObra) ?> - <?= htmlspecialchars($obra['nome_obra'] ?? '') ?></td>
            </tr>
            <?php if ($unidadeConstrutiva): ?>
                <tr class="header-table">
                    <td>Unidade Construtiva:</td>
                    <td><?= htmlspecialchars($unidadeConstrutiva) ?></td>
                </tr>
            <?php endif; ?>
            <tr class="header-table">
                <td>Tipo da Obra:</td>
                <td><?= htmlspecialchars($obra['tipo_registro_obra'] ?? '') ?></td>
            </tr>
            <tr class="header-table">
                <td>Endereço da Obra:</td>
                <td><?= htmlspecialchars($obra['municipio_obra'] ?? '') ?></td>
            </tr>
            <tr class="header-table">
                <td>Versão do orçamento:</td>
                <td><?= $dataHora ?></td>
            </tr>
            <tr class="header-table">
                <td>BDI:</td>
                <td>Não aplicado</td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th class="desc">Descrição</th>
                    <th>Unidade</th>
                    <th>Quantidade orçada</th>
                    <th>Preço unitário</th>
                    <th>Preço total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                function tipoReferencia($ref)
                {
                    $pontos = substr_count($ref, '.');
                    if ($pontos == 0) return 'celula';
                    if ($pontos == 1) return 'etapa';
                    if ($pontos == 2) return 'subetapa';
                    return 'servico';
                }

                foreach ($dados as $index => $linha):

                    $tipo = tipoReferencia($linha['referencia']);
                    $ref = $linha['referencia'];

                    // Define estilo (negrito para célula, etapa e subetapa)
                    $estilo = ($tipo !== 'servico') ? "font-weight:bold" : "";

                    // Valor padrão (para serviços)
                    $precoTotalExibir = $linha['preco_total'];

                    if ($tipo === 'celula') {

                        $subtotal = 0;

                        // percorre tudo abaixo da célula
                        for ($i = $index + 1; $i < count($dados); $i++) {

                            $prox = $dados[$i];
                            $refProx = $prox['referencia'];
                            $tipoProx = tipoReferencia($refProx);

                            // Sai quando encontrar a próxima célula
                            if ($tipoProx === 'celula') break;

                            // ------------------------------------------
                            // 1) Serviço direto da célula 01.000.xxx
                            // ------------------------------------------
                            if (
                                $tipoProx === 'servico' &&
                                str_starts_with($refProx, $ref . ".")
                            ) {
                                $subtotal += $prox['preco_total'];
                                continue;
                            }

                            // ------------------------------------------
                            // 2) ETAPA filha (ex.: 01.001)
                            //    Somar serviços FELHOS E serviços das SUBETAPAS
                            // ------------------------------------------
                            if (
                                $tipoProx === 'etapa' &&
                                str_starts_with($refProx, $ref . ".")
                            ) {

                                for ($j = $i + 1; $j < count($dados); $j++) {

                                    $prox2 = $dados[$j];
                                    $refProx2 = $prox2['referencia'];
                                    $tipoProx2 = tipoReferencia($refProx2);

                                    // Sai ao encontrar outra etapa, célula
                                    if ($tipoProx2 === 'etapa' || $tipoProx2 === 'celula') break;

                                    // Serviço direto da etapa
                                    if (
                                        $tipoProx2 === 'servico' &&
                                        str_starts_with($refProx2, $refProx . ".")
                                    ) {
                                        $subtotal += $prox2['preco_total'];
                                        continue;
                                    }

                                    // SUBETAPA filha da etapa
                                    if (
                                        $tipoProx2 === 'subetapa' &&
                                        str_starts_with($refProx2, $refProx . ".")
                                    ) {

                                        // percorre os serviços da subetapa
                                        for ($k = $j + 1; $k < count($dados); $k++) {

                                            $prox3 = $dados[$k];
                                            $refProx3 = $prox3['referencia'];
                                            $tipoProx3 = tipoReferencia($refProx3);

                                            if ($tipoProx3 !== 'servico') break;
                                            if (!str_starts_with($refProx3, $refProx2 . ".")) break;

                                            $subtotal += $prox3['preco_total'];
                                        }

                                        // pula serviços da subetapa
                                        $j = $k - 1;
                                    }
                                }

                                // pula serviços e subetapas já processados dentro da etapa
                                $i = $j - 1;
                                continue;
                            }

                            // ------------------------------------------
                            // 3) SUBETAPA direta da CÉLULA (caso raro)
                            // ------------------------------------------
                            if (
                                $tipoProx === 'subetapa' &&
                                str_starts_with($refProx, $ref . ".")
                            ) {

                                for ($j = $i + 1; $j < count($dados); $j++) {

                                    $prox2 = $dados[$j];
                                    $refProx2 = $prox2['referencia'];
                                    $tipoProx2 = tipoReferencia($refProx2);

                                    if ($tipoProx2 !== 'servico') break;
                                    if (!str_starts_with($refProx2, $refProx . ".")) break;

                                    $subtotal += $prox2['preco_total'];
                                }

                                // pula serviços da subetapa
                                $i = $j - 1;
                                continue;
                            }
                        }

                        // valor final da célula
                        $precoTotalExibir = $subtotal;
                    }


                    /**
                     * 1️⃣ SUBETAPA → soma serviços filhos
                     */
                    if ($tipo === 'subetapa') {
                        $subtotal = 0;

                        for ($i = $index + 1; $i < count($dados); $i++) {
                            $prox = $dados[$i];
                            $tipoProx = tipoReferencia($prox['referencia']);

                            if ($tipoProx !== 'servico') break;
                            if (!str_starts_with($prox['referencia'], $ref . ".")) break;

                            $subtotal += $prox['preco_total'];
                        }

                        $precoTotalExibir = $subtotal;
                    }

                    /**
                     * 2️⃣ ETAPA → soma:
                     *     serviços diretos + total das subetapas + serviços das subetapas
                     */
                    if ($tipo === 'etapa') {

                        $subtotal = 0;

                        for ($i = $index + 1; $i < count($dados); $i++) {

                            $prox = $dados[$i];
                            $refProx = $prox['referencia'];
                            $tipoProx = tipoReferencia($refProx);

                            // Sai ao encontrar outra etapa ou célula construtiva
                            if ($tipoProx === 'etapa' || $tipoProx === 'celula') break;

                            // 1) Serviço direto da etapa (ex.: 01.002.000.xxx)
                            if ($tipoProx === 'servico' && str_starts_with($refProx, $ref . ".")) {
                                $subtotal += $prox['preco_total'];
                                continue;
                            }

                            // 2) Subetapa filha → percorre apenas os serviços dela e PULA eles depois
                            if ($tipoProx === 'subetapa' && str_starts_with($refProx, $ref . ".")) {

                                // percorre serviços filhos da SUBETAPA
                                for ($j = $i + 1; $j < count($dados); $j++) {

                                    $prox2 = $dados[$j];
                                    $refProx2 = $prox2['referencia'];
                                    $tipoProx2 = tipoReferencia($refProx2);

                                    // termina ao encontrar outra subetapa/etapa/célula
                                    if ($tipoProx2 !== 'servico') break;
                                    if (!str_starts_with($refProx2, $refProx . ".")) break;

                                    // soma somente serviços da subetapa
                                    $subtotal += $prox2['preco_total'];
                                }

                                // Pula no loop externo até o último item já processado da subetapa
                                // assim não vamos somar esses serviços novamente quando o loop continuar
                                $i = $j - 1;
                                continue;
                            }
                        }

                        $precoTotalExibir = $subtotal;
                    }




                ?>
                    <tr style="<?= $estilo ?>">
                        <td style="text-align:left"><?= htmlspecialchars($linha['referencia']) ?></td>
                        <td class="desc"><?= htmlspecialchars($linha['descricao']) ?></td>
                        <td><?= htmlspecialchars($linha['unidade']) ?></td>
                        <td><?= number_format($linha['quantidade_orcada'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['preco_unitario'], 2, ',', '.') ?></td>
                        <td><?= number_format($precoTotalExibir, 2, ',', '.') ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>



        </table>

<?php
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        header("Content-type: application/pdf");
        header("Content-Disposition: inline; filename=relatorio_orcamento_sintetico.pdf");
        echo $dompdf->output();
        exit;
    }