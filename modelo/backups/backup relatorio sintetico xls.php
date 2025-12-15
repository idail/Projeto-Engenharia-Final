public function gerar_relatorio_emissao_orcamento_sintetico_xls()
    {
        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

        if (!$codigoObra) {
            die("Código da obra não informado.");
        }

        try {
            $con = Conexao::Obtem();

            //         $sqlDados = "
            //     SELECT
            //         ore.referencia_orcamento_reserva AS referencia,
            //         ore.descricao_orcamento_reserva AS descricao,
            //         ore.unidade_orcamento_reserva AS unidade,
            //         ore.quantidade_orcada_orcamento_reserva AS quantidade_orcada,
            //         SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) AS preco_total,
            //         CASE 
            //             WHEN ore.quantidade_orcada_orcamento_reserva > 0 THEN
            //                 SUM(cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva) / ore.quantidade_orcada_orcamento_reserva
            //             ELSE 0
            //         END AS preco_unitario,
            //         SUBSTRING_INDEX(ore.referencia_orcamento_reserva, '.', 1) AS codigo_pai
            //     FROM orcamento_reserva ore
            //     LEFT JOIN composicao cmp 
            //         ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
            //     INNER JOIN controle_registro_reserva cr 
            //         ON cr.codigo_obra_registro_reserva = ore.codigo_obra_orcamento_reserva
            //     WHERE ore.codigo_obra_orcamento_reserva = :obra
            // ";

            //         // Se unidade construtiva for informada, aplica filtro correto
            //         if ($unidadeConstrutiva) {
            //             $sqlDados .= "
            //         AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)
            //     ";
            //         }

            //         $sqlDados .= "
            //     GROUP BY
            //         ore.codigo_orcamento_reserva,
            //         ore.referencia_orcamento_reserva,
            //         ore.descricao_orcamento_reserva,
            //         ore.unidade_orcamento_reserva,
            //         ore.quantidade_orcada_orcamento_reserva
            //     ORDER BY
            //         codigo_pai, referencia
            // ";

            $sqlDados = "
                SELECT
                    o.referencia_orcamento AS referencia,
                    o.descricao_orcamento AS descricao,
                    o.unidade_orcamento AS unidade,
                    o.quantidade_orcada_orcamento AS quantidade_orcada,
                    SUM(c.total_composicao * o.quantidade_orcada_orcamento) AS preco_total,
                    CASE 
                        WHEN o.quantidade_orcada_orcamento > 0 THEN
                            SUM(c.total_composicao * o.quantidade_orcada_orcamento) / o.quantidade_orcada_orcamento
                        ELSE 0
                    END AS preco_unitario,
                    SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS codigo_pai
                FROM orcamento o
                LEFT JOIN composicao c 
                    ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
                INNER JOIN controle_registro_reserva cr 
                    ON cr.codigo_obra_registro_reserva = o.codigo_obra
                WHERE o.codigo_obra = :obra
        ";

            // Se unidade construtiva for informada, aplica filtro correto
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
                o.quantidade_orcada_orcamento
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

        // Criação da planilha
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Logo
        $logoPath = realpath(__DIR__ . '/../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        if ($logoPath && file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Logo RD Construções');
            $drawing->setPath($logoPath);
            $drawing->setHeight(80);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);

            $sheet->getRowDimension(1)->setRowHeight(80);
        }

        // Título
        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'Orçamento');
        $sheet->getStyle('A2')->getFont()->setSize(16)->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

        // Dados da obra
        $linha = 4;
        $sheet->setCellValue("A{$linha}", "Obra:");
        $sheet->setCellValue("B{$linha}", "{$codigoObra} - {$obra['nome_obra']}");
        $linha++;

        if ($unidadeConstrutiva) {
            $sheet->setCellValue("A{$linha}", "Unidade Construtiva:");
            $sheet->setCellValue("B{$linha}", $unidadeConstrutiva);
            $linha++;
        }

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

        // Cabeçalhos
        $headers = [
            'A' => 'Código',
            'B' => 'Descrição',
            'C' => 'Unidade',
            'D' => 'Quantidade Orçada',
            'E' => 'Preço Unitário',
            'F' => 'Preço Total',
        ];

        foreach ($headers as $col => $text) {
            $sheet->setCellValue("{$col}{$linha}", $text);
        }

        $sheet->getStyle("A{$linha}:F{$linha}")->getFont()->setBold(true);
        $sheet->getStyle("A{$linha}:F{$linha}")->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $linha++;

        $codigoAnterior = null;
        $subtotal = 0;

        foreach ($dados as $item) {
            $codigoAtual = $item['codigo_pai'];

            if ($codigoAnterior !== null && $codigoAtual !== $codigoAnterior) {
                $sheet->setCellValue("A{$linha}", "Total {$codigoAnterior}");
                $sheet->mergeCells("A{$linha}:E{$linha}");
                $sheet->getStyle("A{$linha}:F{$linha}")->getFont()->setBold(true);
                $sheet->setCellValue("F{$linha}", number_format($subtotal, 2, ',', '.'));
                $sheet->getStyle("A{$linha}:F{$linha}")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFEEEEEE');
                $linha++;
                $subtotal = 0;
            }

            $subtotal += $item['preco_total'];

            $sheet->setCellValue("A{$linha}", $item['referencia']);
            $sheet->setCellValue("B{$linha}", $item['descricao']);
            $sheet->setCellValue("C{$linha}", $item['unidade']);
            $sheet->setCellValue("D{$linha}", number_format($item['quantidade_orcada'], 2, ',', '.'));
            $sheet->setCellValue("E{$linha}", number_format($item['preco_unitario'], 2, ',', '.'));
            $sheet->setCellValue("F{$linha}", number_format($item['preco_total'], 2, ',', '.'));
            $linha++;
            $codigoAnterior = $codigoAtual;
        }

        if (!empty($codigoAnterior)) {
            $sheet->setCellValue("A{$linha}", "Total {$codigoAnterior}");
            $sheet->mergeCells("A{$linha}:E{$linha}");
            $sheet->getStyle("A{$linha}:F{$linha}")->getFont()->setBold(true);
            $sheet->setCellValue("F{$linha}", number_format($subtotal, 2, ',', '.'));
            $sheet->getStyle("A{$linha}:F{$linha}")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFEEEEEE');
        }

        // Autoajuste colunas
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