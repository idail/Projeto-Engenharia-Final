 if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            $sqlDados = "
            SELECT
                ore.referencia_orcamento_reserva AS referencia,
                ore.descricao_orcamento_reserva AS descricao,
                ore.unidade_orcamento_reserva AS unidade,
                ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
                SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
                CASE 
                    WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
                        SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) / ore.quantidade_orcada_orcamento_reserva
                    ELSE 0
                END AS preco_unitario,
                SUBSTRING_INDEX(ore.referencia_orcamento_reserva, '.', 1) AS codigo_pai
            FROM orcamento_reserva ore
            LEFT JOIN composicao cmp ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
            INNER JOIN controle_registro_reserva cr ON cr.codigo_obra_registro_reserva = ore.codigo_obra_orcamento_reserva
            WHERE ore.codigo_obra_orcamento_reserva = :obra
        ";

            if ($unidadeConstrutiva) {
                $sqlDados .= " AND cr.nome_unidade_construtiva_registro_reserva = :unidade";
            }

            $sqlDados .= "
            GROUP BY
                ore.codigo_orcamento_reserva,
                ore.referencia_orcamento_reserva,
                ore.descricao_orcamento_reserva,
                ore.unidade_orcamento_reserva,
                ore.quantidade_orcada_orcamento_reserva
            ORDER BY
                codigo_pai, referencia
        ";

            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            if ($unidadeConstrutiva) {
                $stmt->bindValue(':unidade', $unidadeConstrutiva, PDO::PARAM_STR);
            }
            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $sqlObra = "SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra FROM obra WHERE codigo_obra = :obra";
            $stmtObra = $con->prepare($sqlObra);
            $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtObra->execute();
            $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);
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
                $codigoAnterior = null;
                $subtotal = 0;

                foreach ($dados as $linha):
                    $codigoPai = $linha['codigo_pai'];

                    // Exibe subtotal quando troca de grupo (célula construtiva)
                    if ($codigoAnterior !== null && $codigoPai !== $codigoAnterior):
                ?>
                        <tr style="background:#f2f2f2; font-weight:bold">
                            <td colspan="5">Total <?= htmlspecialchars($codigoAnterior) ?></td>
                            <td><?= number_format($subtotal, 2, ',', '.') ?></td>
                        </tr>
                    <?php
                        $subtotal = 0;
                    endif;

                    $subtotal += $linha['preco_total'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($linha['referencia']) ?></td>
                        <td class="desc"><?= htmlspecialchars($linha['descricao']) ?></td>
                        <td><?= htmlspecialchars($linha['unidade']) ?></td>
                        <td><?= number_format($linha['quantidade_orcada'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['preco_unitario'], 2, ',', '.') ?></td>
                        <td><?= number_format($linha['preco_total'], 2, ',', '.') ?></td>
                    </tr>
                <?php
                    $codigoAnterior = $codigoPai;
                endforeach;

                // Último subtotal
                if ($codigoAnterior !== null):
                ?>
                    <tr style="background:#f2f2f2; font-weight:bold">
                        <td colspan="5">Total <?= htmlspecialchars($codigoAnterior) ?></td>
                        <td><?= number_format($subtotal, 2, ',', '.') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

<?php
        $html = ob_get_clean();

        // $options = new Options();
        // $options->set('isHtml5ParserEnabled', true);
        // $options->set('defaultFont', 'Arial');
        // $dompdf = new Dompdf($options);
        // $dompdf->loadHtml($html);
        // $dompdf->setPaper('A4', 'landscape');
        // $dompdf->render();

        header("Content-type: application/pdf");
        header("Content-Disposition: inline; filename=relatorio_orcamento_sintetico.pdf");
        echo $dompdf->output();
        exit;