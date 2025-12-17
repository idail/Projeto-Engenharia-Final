<?php
require("Conexao.php");
require("../vendor/autoload.php"); // Dompdf via Composer

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class Relatorio_Emissao_Orcamento
{
    private $codigo_obra;
    private $nome_unidade_construtiva;
    private $data_hora;

    public function setCodigo_Obra($codigo_obra)
    {
        $this->codigo_obra = $codigo_obra;
    }

    public function getCodigo_Obra()
    {
        return $this->codigo_obra;
    }

    public function setNome_Unidade_Construtiva($nome_unidade_construtiva)
    {
        $this->nome_unidade_construtiva = $nome_unidade_construtiva;
    }

    public function getNome_Unidade_Construtiva()
    {
        return $this->nome_unidade_construtiva;
    }

    public function setData_Hora($data_hora)
    {
        $this->data_hora = $data_hora;
    }

    public function getData_Hora()
    {
        return $this->data_hora;
    }

    public function gerar_relatorio_emissao_orcamento_analitico()
    {
        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            //caso seja necessario buscar dados de orcamento_reserva

            //         $sqlDados = "
            //     SELECT
            // ore.referencia_orcamento_reserva AS referencia,
            // ore.descricao_orcamento_reserva AS descricao,
            // ore.unidade_orcamento_reserva AS unidade,
            // ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
            // ore.nome_unidade_construtiva_orcamento_reserva AS unidade_construtiva,

            // SUM(CASE WHEN ins.tipo_do_insumo = 'mao_de_obra'
            //     THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //     ELSE 0 END) AS total_mao_de_obra,

            // SUM(CASE WHEN ins.tipo_do_insumo = 'material'
            //     THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //     ELSE 0 END) AS total_materiais,

            // SUM(CASE WHEN ins.tipo_do_insumo = 'equipamento_de_obra'
            //     THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //     ELSE 0 END) AS total_equipamentos,

            // SUM(CASE WHEN ins.tipo_do_insumo = 'verba'
            //     THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //     ELSE 0 END) AS total_verbas


            //     FROM orcamento_reserva ore
            //     LEFT JOIN composicao cmp 
            //         ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
            //     LEFT JOIN insumos ins 
            //         ON ins.codigo_insumos_formulario = cmp.codigo_composicao_insumos
            //     INNER JOIN controle_registro_reserva cr 
            //         ON cr.codigo_obra_registro_reserva = ore.codigo_obra_orcamento_reserva
            //     WHERE ore.codigo_obra_orcamento_reserva = :obra
            // ";

            //         if ($unidadeConstrutiva) {
            //             // Ajuste do filtro: agora usando o campo correto de orcamento_reserva
            //             $sqlDados .= " AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)";
            //         }

            //         $sqlDados .= "
            //     GROUP BY
            //         ore.codigo_orcamento_reserva,
            //         ore.referencia_orcamento_reserva,
            //         ore.descricao_orcamento_reserva,
            //         ore.unidade_orcamento_reserva,
            //         ore.quantidade_orcada_orcamento_reserva
            //     ORDER BY ore.referencia_orcamento_reserva
            // ";

            //         $stmt = $con->prepare($sqlDados);
            //         $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            //         if ($unidadeConstrutiva) {
            //             $stmt->bindValue(':unidade', $unidadeConstrutiva, PDO::PARAM_STR);
            //         }
            //         $stmt->execute();
            //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //         // Agrupar por unidade construtiva
            //         $listaUnidades = [];
            //         foreach ($dados as $linha) {
            //             $u = $linha["unidade_construtiva"] ?: "SEM_UNIDADE";
            //             if (!isset($listaUnidades[$u])) {
            //                 $listaUnidades[$u] = [];
            //             }
            //             $listaUnidades[$u][] = $linha;
            //         }

            //         // Ordenar as unidades pela ordem em que aparecem no banco
            //         $ordemUnidades = array_unique(array_column($dados, "unidade_construtiva"));
            //         $listaUnidadesOrdenada = [];

            //         foreach ($ordemUnidades as $u) {
            //             if (isset($listaUnidades[$u])) {
            //                 $listaUnidadesOrdenada[$u] = $listaUnidades[$u];
            //             }
            //         }

            $sqlDados = "
    SELECT
        o.referencia_orcamento AS referencia,
        o.descricao_orcamento AS descricao,
        o.unidade_orcamento AS unidade,
        o.quantidade_orcada_orcamento AS quantidade_orcada,
        o.nome_unidade_construtiva_orcamento AS unidade_construtiva,

        SUM(
            CASE 
                WHEN ins.tipo_do_insumo = 'mao_de_obra'
                THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                ELSE 0 
            END
        ) AS total_mao_de_obra,

        SUM(
            CASE 
                WHEN ins.tipo_do_insumo = 'material'
                THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                ELSE 0 
            END
        ) AS total_materiais,

        SUM(
            CASE 
                WHEN ins.tipo_do_insumo = 'equipamento_de_obra'
                THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                ELSE 0 
            END
        ) AS total_equipamentos,

        SUM(
            CASE 
                WHEN ins.tipo_do_insumo = 'verba'
                THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                ELSE 0 
            END
        ) AS total_verbas

    FROM orcamento o

    LEFT JOIN composicao cmp 
        ON cmp.codigo_servicos = o.codigo_servicos_composicao_orcamento

    LEFT JOIN insumos ins 
        ON ins.codigo_insumos_formulario = cmp.codigo_composicao_insumos

    INNER JOIN controle_registro_reserva cr 
        ON cr.codigo_obra_registro_reserva = o.codigo_obra

    WHERE o.codigo_obra = :obra
";

            if ($unidadeConstrutiva) {
                $sqlDados .= "
        AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:unidade)
    ";
            }

            $sqlDados .= "
    GROUP BY
        o.codigo_orcamento,
        o.referencia_orcamento,
        o.descricao_orcamento,
        o.unidade_orcamento,
        o.quantidade_orcada_orcamento,
        o.nome_unidade_construtiva_orcamento
    ORDER BY o.referencia_orcamento
";

            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);

            if ($unidadeConstrutiva) {
                $stmt->bindValue(':unidade', $unidadeConstrutiva, PDO::PARAM_STR);
            }

            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Agrupar por unidade construtiva
            $listaUnidades = [];
            foreach ($dados as $linha) {
                $u = $linha['unidade_construtiva'] ?: 'SEM_UNIDADE';

                if (!isset($listaUnidades[$u])) {
                    $listaUnidades[$u] = [];
                }

                $listaUnidades[$u][] = $linha;
            }

            // Ordenar as unidades pela ordem em que aparecem no banco
            $ordemUnidades = array_unique(array_column($dados, 'unidade_construtiva'));
            $listaUnidadesOrdenada = [];

            foreach ($ordemUnidades as $u) {
                if (isset($listaUnidades[$u])) {
                    $listaUnidadesOrdenada[$u] = $listaUnidades[$u];
                }
            }

            // Substitui a lista original pela lista ordenada
            $listaUnidades = $listaUnidadesOrdenada;
            ksort($listaUnidades, SORT_NATURAL | SORT_FLAG_CASE);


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

            th.group-header {
                text-align: center;
                background-color: #ccc;
            }
        </style>

        <?php
        foreach ($listaUnidades as $unidade => $dadosUnidade):

            // Quebra de página entre unidades, menos a primeira
            if ($unidade !== array_key_first($listaUnidades)) {
                echo "<div style='page-break-before: always;'></div>";
            }
        ?>

            <!-- CABEÇALHO -->
            <table>
                <tr>
                    <td style="width: 150px;"><img src="<?= $logoDataUri ?>" alt="Logo" width="140"></td>
                    <td style="text-align: center; font-size: 20px; font-weight: bold;">
                        Orçamento - Unidade: <?= htmlspecialchars($unidade) ?>
                    </td>
                </tr>
            </table>

            <table>
                <tr class="header-table">
                    <td>Obra:</td>
                    <td><?= htmlspecialchars($codigoObra) ?> - <?= $obra['nome_obra'] ?? '' ?></td>
                </tr>
                <tr class="header-table">
                    <td>Unidade Construtiva:</td>
                    <td><?= htmlspecialchars($unidade) ?></td>
                </tr>
                <tr class="header-table">
                    <td>Tipo da Obra:</td>
                    <td><?= $obra['tipo_registro_obra'] ?? '' ?></td>
                </tr>
                <tr class="header-table">
                    <td>Endereço da Obra:</td>
                    <td><?= $obra['municipio_obra'] ?? '' ?></td>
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

            <!-- TABELA -->
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Código</th>
                        <th rowspan="2" class="desc">Descrição</th>
                        <th rowspan="2">Unidade</th>
                        <th rowspan="2">Quantidade orçada</th>
                        <th colspan="4" class="group-header">Preço total por tipo de insumo</th>
                    </tr>
                    <tr>
                        <th>Mão de Obra</th>
                        <th>Materiais</th>
                        <th>Equipamentos</th>
                        <th>Verbas</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    // montar lista de valores
                    $valores = [];
                    foreach ($dadosUnidade as $l) {
                        $valores[$l["referencia"]] = [
                            "mao" => $l["total_mao_de_obra"],
                            "mat" => $l["total_materiais"],
                            "equip" => $l["total_equipamentos"],
                            "verba" => $l["total_verbas"]
                        ];
                    }

                    // imprimir linhas com totalização
                    foreach ($dadosUnidade as $linha):

                        $ref = $linha["referencia"];
                        $partes = explode(".", $ref);
                        $nivel = count($partes);

                        $prefixo = $ref . ".";
                        $totMao = $totMat = $totEquip = $totVerba = 0;

                        if ($nivel <= 3) {
                            foreach ($valores as $codigo => $V) {
                                if (str_starts_with($codigo, $prefixo)) {
                                    $totMao   += $V["mao"];
                                    $totMat   += $V["mat"];
                                    $totEquip += $V["equip"];
                                    $totVerba += $V["verba"];
                                }
                            }
                        } else {
                            $totMao   = $linha["total_mao_de_obra"];
                            $totMat   = $linha["total_materiais"];
                            $totEquip = $linha["total_equipamentos"];
                            $totVerba = $linha["total_verbas"];
                        }

                        // Negrito por nível
                        $bold = "";
                        if ($nivel == 1) $bold = "font-weight:bold;background:#f9f9f9";
                        if ($nivel == 2) $bold = "font-weight:bold;background:#f3f3f3";
                        if ($nivel == 3) $bold = "font-weight:bold;background:#ededed";
                    ?>
                        <tr style="<?= $bold ?>">
                            <td style="text-align:left"><?= $ref ?></td>
                            <td class="desc"><?= $linha['descricao'] ?></td>
                            <td><?= $linha['unidade'] ?></td>
                            <td><?= number_format($linha['quantidade_orcada'], 2, ',', '.') ?></td>
                            <td><?= number_format($totMao, 2, ',', '.') ?></td>
                            <td><?= number_format($totMat, 2, ',', '.') ?></td>
                            <td><?= number_format($totEquip, 2, ',', '.') ?></td>
                            <td><?= number_format($totVerba, 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endforeach; ?>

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
        header("Content-Disposition: inline; filename=relatorio_orcamento_analitico.pdf");
        echo $dompdf->output();
        exit;
    }

    public function gerar_relatorio_emissao_orcamento_analitico_xls()
    {
        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutivaFiltro = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            //     // === BUSCA DOS DADOS =====================================================
            //     $sqlDados = "
            //     SELECT
            //         ore.referencia_orcamento_reserva AS referencia,
            //         ore.descricao_orcamento_reserva AS descricao,
            //         ore.unidade_orcamento_reserva AS unidade,
            //         ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
            //         ore.nome_unidade_construtiva_orcamento_reserva AS unidade_construtiva,

            //         SUM(CASE WHEN ins.tipo_do_insumo = 'mao_de_obra'
            //             THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //             ELSE 0 END) AS total_mao_de_obra,

            //         SUM(CASE WHEN ins.tipo_do_insumo = 'material'
            //             THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //             ELSE 0 END) AS total_materiais,

            //         SUM(CASE WHEN ins.tipo_do_insumo = 'equipamento_de_obra'
            //             THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //             ELSE 0 END) AS total_equipamentos,

            //         SUM(CASE WHEN ins.tipo_do_insumo = 'verba'
            //             THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
            //             ELSE 0 END) AS total_verbas

            //     FROM orcamento_reserva ore
            //     LEFT JOIN composicao cmp 
            //         ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
            //     LEFT JOIN insumos ins 
            //         ON ins.codigo_insumos_formulario = cmp.codigo_composicao_insumos
            //     WHERE ore.codigo_obra_orcamento_reserva = :obra
            // ";

            //     if ($unidadeConstrutivaFiltro) {
            //         $sqlDados .= " AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)";
            //     }

            //     $sqlDados .= "
            //     GROUP BY
            //         ore.codigo_orcamento_reserva,
            //         ore.referencia_orcamento_reserva,
            //         ore.descricao_orcamento_reserva,
            //         ore.unidade_orcamento_reserva,
            //         ore.quantidade_orcada_orcamento_reserva
            //     ORDER BY ore.referencia_orcamento_reserva
            // ";

            //     $stmt = $con->prepare($sqlDados);
            //     $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);

            //     if ($unidadeConstrutivaFiltro) {
            //         $stmt->bindValue(':unidade', $unidadeConstrutivaFiltro, PDO::PARAM_STR);
            //     }

            //     $stmt->execute();
            //     $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            //     // AGRUPAR POR UNIDADE CONSTRUTIVA
            //     $listaUnidades = [];
            //     foreach ($dados as $linha) {
            //         $u = $linha["unidade_construtiva"] ?: "SEM_UNIDADE";
            //         $listaUnidades[$u][] = $linha;
            //     }

            //     ksort($listaUnidades, SORT_NATURAL | SORT_FLAG_CASE);

            // === BUSCA DOS DADOS =====================================================
            $sqlDados = "
                SELECT
                    o.referencia_orcamento AS referencia,
                    o.descricao_orcamento AS descricao,
                    o.unidade_orcamento AS unidade,
                    o.quantidade_orcada_orcamento AS quantidade_orcada,
                    o.nome_unidade_construtiva_orcamento AS unidade_construtiva,

                    SUM(CASE WHEN ins.tipo_do_insumo = 'mao_de_obra'
                        THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                        ELSE 0 END) AS total_mao_de_obra,

                    SUM(CASE WHEN ins.tipo_do_insumo = 'material'
                        THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                        ELSE 0 END) AS total_materiais,

                    SUM(CASE WHEN ins.tipo_do_insumo = 'equipamento_de_obra'
                        THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                        ELSE 0 END) AS total_equipamentos,

                    SUM(CASE WHEN ins.tipo_do_insumo = 'verba'
                        THEN (cmp.total_composicao * o.quantidade_orcada_orcamento)
                        ELSE 0 END) AS total_verbas

                FROM orcamento o

                LEFT JOIN composicao cmp 
                    ON cmp.codigo_servicos = o.codigo_servicos_composicao_orcamento

                LEFT JOIN insumos ins 
                    ON ins.codigo_insumos_formulario = cmp.codigo_composicao_insumos

                WHERE o.codigo_obra = :obra
            ";

            if ($unidadeConstrutivaFiltro) {
                $sqlDados .= "
                    AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:unidade)
                ";
            }

            $sqlDados .= "
                GROUP BY
                    o.codigo_orcamento,
                    o.referencia_orcamento,
                    o.descricao_orcamento,
                    o.unidade_orcamento,
                    o.quantidade_orcada_orcamento,
                    o.nome_unidade_construtiva_orcamento
                ORDER BY o.referencia_orcamento
            ";

            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);

            if ($unidadeConstrutivaFiltro) {
                $stmt->bindValue(':unidade', $unidadeConstrutivaFiltro, PDO::PARAM_STR);
            }

            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // AGRUPAR POR UNIDADE CONSTRUTIVA
            $listaUnidades = [];
            foreach ($dados as $linha) {
                $u = $linha["unidade_construtiva"] ?: "SEM_UNIDADE";
                $listaUnidades[$u][] = $linha;
            }

            ksort($listaUnidades, SORT_NATURAL | SORT_FLAG_CASE);


            // DADOS DA OBRA --------------------------------------------
            $sqlObra = "
            SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra 
            FROM obra 
            WHERE codigo_obra = :obra
        ";
            $stmtObra = $con->prepare($sqlObra);
            $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtObra->execute();
            $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erro ao consultar: " . $e->getMessage());
        }

        // ====================================================================
        // ===   INÍCIO DO EXCEL
        // ====================================================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        foreach ($listaUnidades as $unidade => $dadosUnidade) {

            if ($sheet->getHighestRow() > 1) {
                $sheet = $spreadsheet->createSheet();
            }

            $spreadsheet->setActiveSheetIndex($spreadsheet->getIndex($sheet));
            $sheet->setTitle(substr($unidade, 0, 30));

            // LOGO ---------------------------------------------------------------
            $logoPath = realpath(__DIR__ . '/../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');

            if ($logoPath && file_exists($logoPath)) {
                $drawing = new Drawing();
                $drawing->setName('Logo RD Construções');
                $drawing->setDescription('Logo RD Construções');
                $drawing->setPath($logoPath);
                $drawing->setHeight(80);
                $drawing->setCoordinates('A1');
                $drawing->setWorksheet($sheet);

                $sheet->getRowDimension(1)->setRowHeight(80);
            }

            // TÍTULO -------------------------------------------------------------
            $sheet->mergeCells('A2:H2');
            $sheet->setCellValue('A2', "Orçamento - Unidade: {$unidade}");
            $sheet->getStyle('A2')->getFont()->setSize(16)->setBold(true);
            $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

            // CABEÇALHO DA OBRA --------------------------------------------------
            $linha = 4;

            $sheet->setCellValue("A{$linha}", "Obra:");
            $sheet->setCellValue("B{$linha}", "{$codigoObra} - {$obra['nome_obra']}");
            $linha++;

            $sheet->setCellValue("A{$linha}", "Unidade Construtiva:");
            $sheet->setCellValue("B{$linha}", $unidade);
            $linha++;

            $sheet->setCellValue("A{$linha}", "Tipo da Obra:");
            $sheet->setCellValue("B{$linha}", $obra['tipo_registro_obra']);
            $linha++;

            $sheet->setCellValue("A{$linha}", "Município:");
            $sheet->setCellValue("B{$linha}", $obra['municipio_obra']);
            $linha++;

            $sheet->setCellValue("A{$linha}", "Versão do orçamento:");
            $sheet->setCellValue("B{$linha}", $dataHora);
            $linha++;

            $sheet->setCellValue("A{$linha}", "BDI:");
            $sheet->setCellValue("B{$linha}", "Não aplicado");

            $linha += 2;

            // CABEÇALHO DA TABELA ------------------------------------------------
            $headers = [
                'A' => 'Código',
                'B' => 'Descrição',
                'C' => 'Unidade',
                'D' => 'Quantidade Orçada',
                'E' => 'Mão de Obra',
                'F' => 'Materiais',
                'G' => 'Equipamentos de Obra',
                'H' => 'Verbas',
            ];

            foreach ($headers as $col => $txt) {
                $sheet->setCellValue("{$col}{$linha}", $txt);
            }

            $sheet->getStyle("A{$linha}:H{$linha}")->getFont()->setBold(true);
            $sheet->getStyle("A{$linha}:H{$linha}")
                ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFD9D9D9');

            $linha++;

            // MONTAR MAPA DE VALORES (para totalizar filhos)
            $valores = [];
            foreach ($dadosUnidade as $l) {
                $valores[$l["referencia"]] = [
                    "mao"   => $l["total_mao_de_obra"],
                    "mat"   => $l["total_materiais"],
                    "equip" => $l["total_equipamentos"],
                    "verba" => $l["total_verbas"],
                ];
            }

            // PERCORRER LINHAS
            foreach ($dadosUnidade as $l) {

                $ref = $l["referencia"];
                $partes = explode(".", $ref);
                $nivel = count($partes);

                $totMao = $totMat = $totEquip = $totVerba = 0;

                if ($nivel <= 3) {
                    $prefixo = $ref . ".";
                    foreach ($valores as $codigo => $v) {
                        if (str_starts_with($codigo, $prefixo)) {
                            $totMao   += $v["mao"];
                            $totMat   += $v["mat"];
                            $totEquip += $v["equip"];
                            $totVerba += $v["verba"];
                        }
                    }
                } else {
                    $totMao   = $l["total_mao_de_obra"];
                    $totMat   = $l["total_materiais"];
                    $totEquip = $l["total_equipamentos"];
                    $totVerba = $l["total_verbas"];
                }

                // NEGRITO POR NÍVEL EXATAMENTE IGUAL AO PDF
                $isBold = (in_array($nivel, [1, 2, 3]));

                if ($isBold) {
                    $sheet->getStyle("A{$linha}:H{$linha}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$linha}:H{$linha}")
                        ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($nivel == 1 ? 'FFF9F9F9' : ($nivel == 2 ? 'FFF3F3F3' : 'FFEDEDED'));
                }

                // PRINTAR LINHA
                $sheet->setCellValue("A{$linha}", $ref);
                $sheet->setCellValue("B{$linha}", $l["descricao"]);
                $sheet->setCellValue("C{$linha}", $l["unidade"]);
                $sheet->setCellValue("D{$linha}", number_format($l["quantidade_orcada"], 2, ',', '.'));
                $sheet->setCellValue("E{$linha}", number_format($totMao, 2, ',', '.'));
                $sheet->setCellValue("F{$linha}", number_format($totMat, 2, ',', '.'));
                $sheet->setCellValue("G{$linha}", number_format($totEquip, 2, ',', '.'));
                $sheet->setCellValue("H{$linha}", number_format($totVerba, 2, ',', '.'));

                $linha++;
            }

            // AUTO SIZE
            foreach (range('A', 'H') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // EXPORTAR -----------------------------------------------------------------
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_orcamento_analitico.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    public function gerar_relatorio_emissao_orcamento_sintetico()
    {

        // ----------------------------------------------------------
        // Função para descobrir tipo pela quantidade de pontos
        // ----------------------------------------------------------
        // function tipoReferencia($ref)
        // {
        //     $pontos = substr_count($ref, '.');
        //     if ($pontos == 0) return 'celula';
        //     if ($pontos == 1) return 'etapa';
        //     if ($pontos == 2) return 'subetapa';
        //     return 'servico';
        // }

        // $codigoObra = $this->getCodigo_Obra();
        // $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        // $dataHora = $this->getData_Hora();

        // if (!$codigoObra) {
        //     die("Código da obra não informado.");
        // }

        // try {
        //     $con = Conexao::Obtem();

        //     // ---------------------------------------------------------------------
        //     // SE O USUÁRIO NÃO SELECIONOU NENHUMA UNIDADE
        //     // → DEVEMOS BUSCAR TODOS OS ORÇAMENTOS DA OBRA SEPARADOS POR UNIDADE
        //     // ---------------------------------------------------------------------
        //     if ($unidadeConstrutiva === "") {

        //         // 1) Buscar TODAS as unidades construtivas distintas da obra
        //         $sqlUCs = "
        //         SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento_reserva) AS uc
        //         FROM orcamento_reserva
        //         WHERE codigo_obra_orcamento_reserva = :obra
        //         ORDER BY uc
        //     ";
        //         $stmtUC = $con->prepare($sqlUCs);
        //         $stmtUC->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //         $stmtUC->execute();
        //         $listaUCs = $stmtUC->fetchAll(PDO::FETCH_COLUMN);
        //     } else {
        //         // Se selecionou uma unidade exata, criar lista com 1 unidade
        //         $listaUCs = [$unidadeConstrutiva];
        //     }

        //     // ---------------------------------------------------------------------
        //     // Buscar dados gerais da obra
        //     // ---------------------------------------------------------------------
        //     $sqlObra = "SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra 
        //             FROM obra 
        //             WHERE codigo_obra = :obra";
        //     $stmtObra = $con->prepare($sqlObra);
        //     $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //     $stmtObra->execute();
        //     $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);

        //     // Logo → converter para base64
        //     $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        //     $logoBase64 = base64_encode(file_get_contents($logoPath));
        //     $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;
        // } catch (Exception $e) {
        //     die("Erro ao consultar: " . $e->getMessage());
        // }

        // // -------------------------------------------------------------------------
        // // INÍCIO DO HTML
        // // -------------------------------------------------------------------------
        // ob_start();

        // ----------------------------------------------------------
        // Função para descobrir tipo pela quantidade de pontos
        // ----------------------------------------------------------
        function tipoReferencia($ref)
        {
            $pontos = substr_count($ref, '.');
            if ($pontos == 0) return 'celula';
            if ($pontos == 1) return 'etapa';
            if ($pontos == 2) return 'subetapa';
            return 'servico';
        }

        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            // ---------------------------------------------------------------------
            // SE O USUÁRIO NÃO SELECIONOU NENHUMA UNIDADE
            // ---------------------------------------------------------------------
            if ($unidadeConstrutiva === "") {

                $sqlUCs = "
            SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento) AS uc
            FROM orcamento
            WHERE codigo_obra = :obra
            ORDER BY uc
        ";
                $stmtUC = $con->prepare($sqlUCs);
                $stmtUC->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
                $stmtUC->execute();
                $listaUCs = $stmtUC->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $listaUCs = [$unidadeConstrutiva];
            }

            // ---------------------------------------------------------------------
            // Buscar dados gerais da obra
            // ---------------------------------------------------------------------
            $sqlObra = "
        SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra
        FROM obra
        WHERE codigo_obra = :obra
    ";
            $stmtObra = $con->prepare($sqlObra);
            $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtObra->execute();
            $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);

            // Logo → base64
            $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
            $logoBase64 = base64_encode(file_get_contents($logoPath));
            $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;
        } catch (Exception $e) {
            die("Erro ao consultar: " . $e->getMessage());
        }

        // -------------------------------------------------------------------------
        // INÍCIO DO HTML
        // -------------------------------------------------------------------------
        ob_start();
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

            .page-break {
                page-break-before: always;
            }
        </style>
        <?php

        // // função declarada somente uma vez (fora do loop)
        // if (!function_exists('tipoReferencia')) {
        //     function tipoReferencia($ref)
        //     {
        //         $pontos = substr_count($ref, '.');
        //         if ($pontos == 0) return 'celula';
        //         if ($pontos == 1) return 'etapa';
        //         if ($pontos == 2) return 'subetapa';
        //         return 'servico';
        //     }
        // }

        // // =========================================================================
        // // LOOP POR TODAS AS UNIDADES CONSTRUTIVAS
        // // =========================================================================
        // foreach ($listaUCs as $idxUC => $ucAtual):

        //     // -------------------------------------------------------------
        //     // Buscar orçamento somente da unidade atual
        //     // -------------------------------------------------------------
        //     $sqlDados = "
        //     SELECT
        //         ore.referencia_orcamento_reserva AS referencia,
        //         ore.descricao_orcamento_reserva AS descricao,
        //         ore.unidade_orcamento_reserva AS unidade,
        //         ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
        //         SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
        //         CASE 
        //             WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
        //                 SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) 
        //                 / ore.quantidade_orcada_orcamento_reserva
        //             ELSE 0
        //         END AS preco_unitario,
        //         SUBSTRING_INDEX(ore.referencia_orcamento_reserva, '.', 1) AS codigo_pai
        //     FROM orcamento_reserva ore
        //     LEFT JOIN composicao cmp 
        //         ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        //     WHERE ore.codigo_obra_orcamento_reserva = :obra
        //       AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:uc)
        //     GROUP BY
        //         ore.codigo_orcamento_reserva,
        //         ore.referencia_orcamento_reserva,
        //         ore.descricao_orcamento_reserva,
        //         ore.unidade_orcamento_reserva,
        //         ore.quantidade_orcada_orcamento_reserva
        //     ORDER BY codigo_pai, referencia
        // ";

        //     $stmt = $con->prepare($sqlDados);
        //     $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //     $stmt->bindValue(':uc', $ucAtual, PDO::PARAM_STR);
        //     $stmt->execute();
        //     $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        //     if ($idxUC > 0) {
        //         echo "<div class='page-break'></div>";
        //     }

        // =========================================================================
        // LOOP POR TODAS AS UNIDADES CONSTRUTIVAS
        // =========================================================================
        foreach ($listaUCs as $idxUC => $ucAtual):

            // -------------------------------------------------------------
            // Buscar orçamento somente da unidade atual
            // -------------------------------------------------------------
            $sqlDados = "
        SELECT
            o.referencia_orcamento AS referencia,
            o.descricao_orcamento AS descricao,
            o.unidade_orcamento AS unidade,
            o.quantidade_orcada_orcamento AS quantidade_orcada,
            SUM(cmp.total_composicao * o.quantidade_orcada_orcamento) AS preco_total,
            CASE 
                WHEN o.quantidade_orcada_orcamento > 0 THEN
                    SUM(cmp.total_composicao * o.quantidade_orcada_orcamento)
                    / o.quantidade_orcada_orcamento
                ELSE 0
            END AS preco_unitario,
            SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS codigo_pai
        FROM orcamento o
        LEFT JOIN composicao cmp 
            ON cmp.codigo_servicos = o.codigo_servicos_composicao_orcamento
        WHERE o.codigo_obra = :obra
          AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:uc)
        GROUP BY
            o.codigo_orcamento,
            o.referencia_orcamento,
            o.descricao_orcamento,
            o.unidade_orcamento,
            o.quantidade_orcada_orcamento
        ORDER BY codigo_pai, referencia
    ";

            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmt->bindValue(':uc', $ucAtual, PDO::PARAM_STR);
            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($idxUC > 0) {
                echo "<div class='page-break'></div>";
            }
        ?>

            <!-- ================================================================ -->
            <!-- CABEÇALHO DO RELATÓRIO -->
            <!-- ================================================================ -->

            <table>
                <tr>
                    <td style="width:150px">
                        <img src="<?= $logoDataUri ?>" width="140">
                    </td>
                    <td style="text-align:center; font-size:20px; font-weight:bold;">
                        Orçamento
                    </td>
                </tr>
            </table>

            <table>
                <tr class="header-table">
                    <td>Obra:</td>
                    <td><?= htmlspecialchars($codigoObra) ?> - <?= htmlspecialchars($obra['nome_obra']) ?></td>
                </tr>

                <tr class="header-table">
                    <td>Unidade Construtiva:</td>
                    <td><?= htmlspecialchars($ucAtual) ?></td>
                </tr>

                <tr class="header-table">
                    <td>Tipo da Obra:</td>
                    <td><?= htmlspecialchars($obra['tipo_registro_obra']) ?></td>
                </tr>

                <tr class="header-table">
                    <td>Endereço da Obra:</td>
                    <td><?= htmlspecialchars($obra['municipio_obra']) ?></td>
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

            <!-- ================================================================ -->
            <!-- TABELA DO ORÇAMENTO DA UNIDADE -->
            <!-- ================================================================ -->
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th class="desc">Descrição</th>
                        <th>Unidade</th>
                        <th>Quantidade</th>
                        <th>Preço Unit.</th>
                        <th>Preço Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php

                    foreach ($dados as $index => $linha):

                        $tipo = tipoReferencia($linha['referencia']);
                        $ref = $linha['referencia'];

                        $estilo = ($tipo !== 'servico' ? "font-weight:bold" : "");

                        // Para serviços: valor direto
                        $precoTotalExibir = $linha['preco_total'];

                        // ====================================================================
                        // SOMA TOTAL PARA CÉLULA CONSTRUTIVA
                        // ====================================================================
                        if ($tipo === 'celula') {

                            $subtotal = 0;

                            for ($i = $index + 1; $i < count($dados); $i++) {

                                $prox = $dados[$i];
                                $refProx = $prox['referencia'];
                                $tipoProx = tipoReferencia($refProx);

                                if ($tipoProx === 'celula') break;

                                // Serviço direto
                                if ($tipoProx === 'servico' && str_starts_with($refProx, $ref . ".")) {
                                    $subtotal += $prox['preco_total'];
                                    continue;
                                }

                                // Etapa filha
                                if ($tipoProx === 'etapa' && str_starts_with($refProx, $ref . ".")) {

                                    for ($j = $i + 1; $j < count($dados); $j++) {

                                        $prox2 = $dados[$j];
                                        $refProx2 = $prox2['referencia'];
                                        $tipoProx2 = tipoReferencia($refProx2);

                                        if ($tipoProx2 === 'etapa' || $tipoProx2 === 'celula') break;

                                        // Serviço da etapa
                                        if ($tipoProx2 === 'servico' && str_starts_with($refProx2, $refProx . ".")) {
                                            $subtotal += $prox2['preco_total'];
                                            continue;
                                        }

                                        // Subetapa
                                        if ($tipoProx2 === 'subetapa' && str_starts_with($refProx2, $refProx . ".")) {

                                            for ($k = $j + 1; $k < count($dados); $k++) {

                                                $prox3 = $dados[$k];
                                                $refProx3 = $prox3['referencia'];
                                                $tipoProx3 = tipoReferencia($refProx3);

                                                if ($tipoProx3 !== 'servico') break;
                                                if (!str_starts_with($refProx3, $refProx2 . ".")) break;

                                                $subtotal += $prox3['preco_total'];
                                            }

                                            $j = $k - 1;
                                        }
                                    }

                                    $i = $j - 1;
                                }
                            }

                            $precoTotalExibir = $subtotal;
                        }

                        // ====================================================================
                        // SUBETAPA → SOMA SOMENTE SERVIÇOS FILHOS
                        // ====================================================================
                        if ($tipo === 'subetapa') {

                            $subtotal = 0;

                            for ($i = $index + 1; $i < count($dados); $i++) {

                                $prox = $dados[$i];
                                $refProx = $prox['referencia'];
                                $tipoProx = tipoReferencia($refProx);

                                if ($tipoProx !== 'servico') break;
                                if (!str_starts_with($refProx, $ref . ".")) break;

                                $subtotal += $prox['preco_total'];
                            }

                            $precoTotalExibir = $subtotal;
                        }

                        // ====================================================================
                        // ETAPA → SOMA SERVIÇOS DIRETOS + SERVIÇOS DAS SUBETAPAS FILHAS
                        // ====================================================================
                        if ($tipo === 'etapa') {

                            $subtotal = 0;

                            for ($i = $index + 1; $i < count($dados); $i++) {

                                $prox = $dados[$i];
                                $refProx = $prox['referencia'];
                                $tipoProx = tipoReferencia($refProx);

                                if ($tipoProx === 'etapa' || $tipoProx === 'celula') break;

                                // Serviço direto da etapa
                                if ($tipoProx === 'servico' && str_starts_with($refProx, $ref . ".")) {
                                    $subtotal += $prox['preco_total'];
                                    continue;
                                }

                                // Subetapa filha
                                if ($tipoProx === 'subetapa' && str_starts_with($refProx, $ref . ".")) {

                                    for ($j = $i + 1; $j < count($dados); $j++) {

                                        $prox2 = $dados[$j];
                                        $refProx2 = $prox2['referencia'];
                                        $tipoProx2 = tipoReferencia($refProx2);

                                        if ($tipoProx2 !== 'servico') break;
                                        if (!str_starts_with($refProx2, $refProx . ".")) break;

                                        $subtotal += $prox2['preco_total'];
                                    }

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

<?php endforeach;

        // -------------------------------------------------------------------------
        // FINALIZAR PDF
        // -------------------------------------------------------------------------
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


    public function gerar_relatorio_emissao_orcamento_sintetico_xls()
    {
        // função utilitária (declara apenas se não existir)
        //         if (!function_exists('tipoReferencia')) {
        //             function tipoReferencia($ref)
        //             {
        //                 $pontos = substr_count($ref, '.');
        //                 if ($pontos == 0) return 'celula';
        //                 if ($pontos == 1) return 'etapa';
        //                 if ($pontos == 2) return 'subetapa';
        //                 return 'servico';
        //             }
        //         }

        //         $codigoObra = $this->getCodigo_Obra();
        //         $unidadeConstrutiva = trim($this->getNome_Unidade_Construtiva());
        //         $dataHora = $this->getData_Hora();

        //         if (!$codigoObra) {
        //             die("Código da obra não informado.");
        //         }

        //         try {
        //             $con = Conexao::Obtem();

        //             // lista de UCs (se vazio: todas; se informado: só a informada)
        //             if ($unidadeConstrutiva === "") {
        //                 //     $sqlUCs = "
        //                 //     SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento) AS uc
        //                 //     FROM orcamento
        //                 //     WHERE codigo_obra = :obra
        //                 //     ORDER BY uc
        //                 // ";
        //                 $sqlUCs = "
        //     SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento_reserva) AS uc
        //     FROM orcamento_reserva
        //     WHERE codigo_obra_orcamento_reserva = :obra
        //     ORDER BY uc
        // ";
        //                 $stmtUC = $con->prepare($sqlUCs);
        //                 $stmtUC->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //                 $stmtUC->execute();
        //                 $listaUCs = $stmtUC->fetchAll(PDO::FETCH_COLUMN);
        //             } else {
        //                 $listaUCs = [$unidadeConstrutiva];
        //             }

        //             // dados da obra
        //             $sqlObra = "SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra 
        //                     FROM obra WHERE codigo_obra = :obra";
        //             $stmtObra = $con->prepare($sqlObra);
        //             $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //             $stmtObra->execute();
        //             $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);
        //         } catch (Exception $e) {
        //             die("Erro ao consultar: " . $e->getMessage());
        //         }

        //         // ---------- inicia PhpSpreadsheet ----------
        //         $spreadsheet = new Spreadsheet();
        //         $sheet = $spreadsheet->getActiveSheet();
        //         $sheet->setTitle('Orçamento');

        //         // formata número (usar padrão com 2 decimais)
        //         $numFormat = '#,##0.00';

        //         // caminho da logo (respeita o caminho que você já usa)
        //         $logoPath = realpath(__DIR__ . '/../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        //         $row = 1;

        //         foreach ($listaUCs as $idxUC => $ucAtual) {

        //             // buscar dados da unidade atual (usando a tabela orcamento, como na sua versão XLS)
        //             //     $sqlDados = "
        //             //     SELECT
        //             //         o.referencia_orcamento AS referencia,
        //             //         o.descricao_orcamento AS descricao,
        //             //         o.unidade_orcamento AS unidade,
        //             //         o.quantidade_orcada_orcamento AS quantidade_orcada,
        //             //         SUM(c.total_composicao * o.quantidade_orcada_orcamento) AS preco_total,
        //             //         CASE 
        //             //             WHEN o.quantidade_orcada_orcamento > 0 THEN
        //             //                 SUM(c.total_composicao * o.quantidade_orcada_orcamento) / o.quantidade_orcada_orcamento
        //             //             ELSE 0
        //             //         END AS preco_unitario
        //             //     FROM orcamento o
        //             //     LEFT JOIN composicao c 
        //             //         ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
        //             //     WHERE o.codigo_obra = :obra
        //             //       AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:uc)
        //             //     GROUP BY
        //             //         o.codigo_orcamento, o.referencia_orcamento, o.descricao_orcamento,
        //             //         o.unidade_orcamento, o.quantidade_orcada_orcamento
        //             //     ORDER BY referencia
        //             // ";

        //             $sqlDados = "
        //     SELECT
        //         ore.referencia_orcamento_reserva AS referencia,
        //         ore.descricao_orcamento_reserva AS descricao,
        //         ore.unidade_orcamento_reserva AS unidade,
        //         ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
        //         SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
        //         CASE 
        //             WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
        //                 SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) 
        //                 / ore.quantidade_orcada_orcamento_reserva
        //             ELSE 0
        //         END AS preco_unitario
        //     FROM orcamento_reserva ore
        //     LEFT JOIN composicao cmp 
        //         ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        //     WHERE ore.codigo_obra_orcamento_reserva = :obra
        //       AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:uc)
        //     GROUP BY
        //         ore.codigo_orcamento_reserva,
        //         ore.referencia_orcamento_reserva,
        //         ore.descricao_orcamento_reserva,
        //         ore.unidade_orcamento_reserva,
        //         ore.quantidade_orcada_orcamento_reserva
        //     ORDER BY referencia
        // ";


        //             $stmt = $con->prepare($sqlDados);
        //             $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
        //             $stmt->bindValue(':uc', $ucAtual, PDO::PARAM_STR);
        //             $stmt->execute();
        //             $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // função utilitária (declara apenas se não existir)
        if (!function_exists('tipoReferencia')) {
            function tipoReferencia($ref)
            {
                $pontos = substr_count($ref, '.');
                if ($pontos == 0) return 'celula';
                if ($pontos == 1) return 'etapa';
                if ($pontos == 2) return 'subetapa';
                return 'servico';
            }
        }

        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = trim($this->getNome_Unidade_Construtiva());
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            // ---------------------------------------------------------------------
            // Lista de unidades construtivas
            // ---------------------------------------------------------------------
            if ($unidadeConstrutiva === "") {
                $sqlUCs = "
            SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento) AS uc
            FROM orcamento
            WHERE codigo_obra = :obra
            ORDER BY uc
        ";
                $stmtUC = $con->prepare($sqlUCs);
                $stmtUC->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
                $stmtUC->execute();
                $listaUCs = $stmtUC->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $listaUCs = [$unidadeConstrutiva];
            }

            // ---------------------------------------------------------------------
            // Dados da obra
            // ---------------------------------------------------------------------
            $sqlObra = "
        SELECT nome_obra, tipo_registro_obra, endereco_obra, municipio_obra
        FROM obra
        WHERE codigo_obra = :obra
    ";
            $stmtObra = $con->prepare($sqlObra);
            $stmtObra->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtObra->execute();
            $obra = $stmtObra->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erro ao consultar: " . $e->getMessage());
        }

        // -------------------------------------------------------------------------
        // PhpSpreadsheet
        // -------------------------------------------------------------------------
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Orçamento');

        // formato numérico padrão
        $numFormat = '#,##0.00';

        // caminho da logo
        $logoPath = realpath(__DIR__ . '/../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');

        $row = 1;

        // =========================================================================
        // LOOP POR UNIDADE CONSTRUTIVA
        // =========================================================================
        foreach ($listaUCs as $idxUC => $ucAtual) {

            // -------------------------------------------------------------
            // Buscar dados do orçamento da unidade atual
            // -------------------------------------------------------------
            $sqlDados = "
        SELECT
            o.referencia_orcamento AS referencia,
            o.descricao_orcamento AS descricao,
            o.unidade_orcamento AS unidade,
            o.quantidade_orcada_orcamento AS quantidade_orcada,
            SUM(c.total_composicao * o.quantidade_orcada_orcamento) AS preco_total,
            CASE 
                WHEN o.quantidade_orcada_orcamento > 0 THEN
                    SUM(c.total_composicao * o.quantidade_orcada_orcamento)
                    / o.quantidade_orcada_orcamento
                ELSE 0
            END AS preco_unitario
        FROM orcamento o
        LEFT JOIN composicao c
            ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
        WHERE o.codigo_obra = :obra
          AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:uc)
        GROUP BY
            o.codigo_orcamento,
            o.referencia_orcamento,
            o.descricao_orcamento,
            o.unidade_orcamento,
            o.quantidade_orcada_orcamento
        ORDER BY referencia
    ";

            $stmt = $con->prepare($sqlDados);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmt->bindValue(':uc', $ucAtual, PDO::PARAM_STR);
            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // aqui segue sua lógica de escrita no XLS (linhas, estilos, totais etc.)


            // se não for a primeira unidade, deixa duas linhas em branco antes e incrementa row
            if ($idxUC > 0) $row += 2;

            // --- Desenha logo na linha atual
            if ($logoPath && file_exists($logoPath)) {
                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Logo');
                $drawing->setPath($logoPath);
                $drawing->setHeight(60);
                $drawing->setCoordinates('A' . $row);
                $drawing->setWorksheet($sheet);
                // ajusta altura da linha da logo (linha onde o desenho está)
                $sheet->getRowDimension($row)->setRowHeight(60);
            }

            // título centralizado (mescla algumas colunas)
            $sheet->mergeCells("B{$row}:F{$row}");
            $sheet->setCellValue("B{$row}", "Orçamento");
            $sheet->getStyle("B{$row}")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $row += 2;

            // Dados da obra / unidade
            $sheet->setCellValue("A{$row}", "Obra:");
            $sheet->setCellValue("B{$row}", "{$codigoObra} - {$obra['nome_obra']}");
            $row++;

            $sheet->setCellValue("A{$row}", "Unidade Construtiva:");
            $sheet->setCellValue("B{$row}", $ucAtual);
            $row++;

            $sheet->setCellValue("A{$row}", "Tipo da Obra:");
            $sheet->setCellValue("B{$row}", $obra['tipo_registro_obra']);
            $row++;

            $sheet->setCellValue("A{$row}", "Endereço da Obra:");
            $sheet->setCellValue("B{$row}", $obra['municipio_obra']);
            $row++;

            $sheet->setCellValue("A{$row}", "Versão do orçamento:");
            $sheet->setCellValue("B{$row}", $dataHora);
            $row++;

            $sheet->setCellValue("A{$row}", "BDI:");
            $sheet->setCellValue("B{$row}", "Não aplicado");
            $row += 2;

            // Cabeçalho da tabela
            $headers = [
                'A' => 'Código',
                'B' => 'Descrição',
                'C' => 'Unidade',
                'D' => 'Quantidade',
                'E' => 'Preço Unit.',
                'F' => 'Preço Total'
            ];

            foreach ($headers as $col => $text) {
                $sheet->setCellValue("{$col}{$row}", $text);
            }
            $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
            $sheet->getStyle("A{$row}:F{$row}")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFD9D9D9');

            $row++;

            // Percorre linhas de dados e aplica a lógica de somatórios (igual ao PDF)
            $totalLinhas = count($dados);
            for ($index = 0; $index < $totalLinhas; $index++) {

                $linha = $dados[$index];
                $ref = $linha['referencia'];
                $tipo = tipoReferencia($ref);

                // estilo negrito para celula/etapa/subetapa
                $isBold = ($tipo !== 'servico');

                // valor padrão (serviço)
                $precoTotalExibir = (float)$linha['preco_total'];

                // ===========================
                // CÉLULA
                // ===========================
                if ($tipo === 'celula') {
                    $subtotal = 0.0;
                    for ($i = $index + 1; $i < $totalLinhas; $i++) {
                        $prox = $dados[$i];
                        $refProx = $prox['referencia'];
                        $tipoProx = tipoReferencia($refProx);

                        if ($tipoProx === 'celula') break;

                        // serviço direto da célula
                        if ($tipoProx === 'servico' && str_starts_with($refProx, $ref . ".")) {
                            $subtotal += (float)$prox['preco_total'];
                            continue;
                        }

                        // etapa filha
                        if ($tipoProx === 'etapa' && str_starts_with($refProx, $ref . ".")) {
                            for ($j = $i + 1; $j < $totalLinhas; $j++) {
                                $prox2 = $dados[$j];
                                $refProx2 = $prox2['referencia'];
                                $tipoProx2 = tipoReferencia($refProx2);

                                if ($tipoProx2 === 'etapa' || $tipoProx2 === 'celula') break;

                                // serviço direto da etapa
                                if ($tipoProx2 === 'servico' && str_starts_with($refProx2, $refProx . ".")) {
                                    $subtotal += (float)$prox2['preco_total'];
                                    continue;
                                }

                                // subetapa da etapa
                                if ($tipoProx2 === 'subetapa' && str_starts_with($refProx2, $refProx . ".")) {
                                    for ($k = $j + 1; $k < $totalLinhas; $k++) {
                                        $prox3 = $dados[$k];
                                        $refProx3 = $prox3['referencia'];
                                        $tipoProx3 = tipoReferencia($refProx3);

                                        if ($tipoProx3 !== 'servico') break;
                                        if (!str_starts_with($refProx3, $refProx2 . ".")) break;

                                        $subtotal += (float)$prox3['preco_total'];
                                    }
                                    $j = $k - 1;
                                }
                            }
                            $i = $j - 1;
                        }
                    }
                    $precoTotalExibir = $subtotal;
                }

                // ===========================
                // SUBETAPA
                // ===========================
                if ($tipo === 'subetapa') {
                    $subtotal = 0.0;
                    for ($i = $index + 1; $i < $totalLinhas; $i++) {
                        $prox = $dados[$i];
                        $refProx = $prox['referencia'];
                        $tipoProx = tipoReferencia($refProx);

                        if ($tipoProx !== 'servico') break;
                        if (!str_starts_with($refProx, $ref . ".")) break;

                        $subtotal += (float)$prox['preco_total'];
                    }
                    $precoTotalExibir = $subtotal;
                }

                // ===========================
                // ETAPA
                // ===========================
                if ($tipo === 'etapa') {
                    $subtotal = 0.0;
                    for ($i = $index + 1; $i < $totalLinhas; $i++) {
                        $prox = $dados[$i];
                        $refProx = $prox['referencia'];
                        $tipoProx = tipoReferencia($refProx);

                        if ($tipoProx === 'etapa' || $tipoProx === 'celula') break;

                        // serviço direto da etapa
                        if ($tipoProx === 'servico' && str_starts_with($refProx, $ref . ".")) {
                            $subtotal += (float)$prox['preco_total'];
                            continue;
                        }

                        // subetapa filha
                        if ($tipoProx === 'subetapa' && str_starts_with($refProx, $ref . ".")) {
                            for ($j = $i + 1; $j < $totalLinhas; $j++) {
                                $prox2 = $dados[$j];
                                $refProx2 = $prox2['referencia'];
                                $tipoProx2 = tipoReferencia($refProx2);

                                if ($tipoProx2 !== 'servico') break;
                                if (!str_starts_with($refProx2, $refProx . ".")) break;

                                $subtotal += (float)$prox2['preco_total'];
                            }
                            $i = $j - 1;
                            continue;
                        }
                    }
                    $precoTotalExibir = $subtotal;
                }

                // --- escreve linha no excel
                $sheet->setCellValueExplicit("A{$row}", $ref, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue("B{$row}", $linha['descricao']);
                $sheet->setCellValue("C{$row}", $linha['unidade']);
                // quantidade e preços como números
                $sheet->setCellValue("D{$row}", (float)$linha['quantidade_orcada']);
                $sheet->setCellValue("E{$row}", (float)$linha['preco_unitario']);
                $sheet->setCellValue("F{$row}", (float)$precoTotalExibir);

                // formata células numéricas
                $sheet->getStyle("D{$row}:F{$row}")
                    ->getNumberFormat()->setFormatCode($numFormat);

                // alinhamentos
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("B{$row}:F{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

                // bold para níveis (célula/etapa/subetapa)
                if ($isBold) {
                    $sheet->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
                }

                $row++;
            } // end dados loop

            // após cada unidade, dá duas linhas de espaço
            $row += 1;
        } // end listaUCs

        // Autoajusta colunas A..F
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Headers para download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_orcamento_sintetico.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
?>