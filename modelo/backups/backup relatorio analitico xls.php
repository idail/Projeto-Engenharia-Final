public function gerar_relatorio_emissao_orcamento_analitico_xls()
    {
        $codigoObra = $this->getCodigo_Obra();
        $unidadeConstrutiva = $this->getNome_Unidade_Construtiva();
        $dataHora = $this->getData_Hora();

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

            SUM(CASE WHEN ins.tipo_do_insumo = 'mao_de_obra'
                THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
                ELSE 0 END) AS total_mao_de_obra,

            SUM(CASE WHEN ins.tipo_do_insumo = 'material'
                THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
                ELSE 0 END) AS total_materiais,

            SUM(CASE WHEN ins.tipo_do_insumo = 'equipamento_de_obra'
                THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
                ELSE 0 END) AS total_equipamentos,

            SUM(CASE WHEN ins.tipo_do_insumo = 'verba'
                THEN (cmp.total_composicao * ore.quantidade_orcada_orcamento_reserva)
                ELSE 0 END) AS total_verbas

        FROM orcamento_reserva ore
        LEFT JOIN composicao cmp 
            ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        LEFT JOIN insumos ins 
            ON ins.codigo_insumos_formulario = cmp.codigo_composicao_insumos
        INNER JOIN controle_registro_reserva cr 
            ON cr.codigo_obra_registro_reserva = ore.codigo_obra_orcamento_reserva
        WHERE ore.codigo_obra_orcamento_reserva = :obra
    ";

            // Aplica o filtro da unidade construtiva no campo correto da tabela `orcamento_reserva`
            if ($unidadeConstrutiva) {
                $sqlDados .= " 
            AND TRIM(ore.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)
        ";
            }

            $sqlDados .= "
        GROUP BY
            ore.codigo_orcamento_reserva,
            ore.referencia_orcamento_reserva,
            ore.descricao_orcamento_reserva,
            ore.unidade_orcamento_reserva,
            ore.quantidade_orcada_orcamento_reserva
        ORDER BY ore.referencia_orcamento_reserva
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

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Caminho absoluto da imagem da logo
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

        // Título centralizado
        $sheet->mergeCells('A2:H2');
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

        // Cabeçalho da tabela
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
        foreach ($headers as $col => $text) {
            $sheet->setCellValue("{$col}{$linha}", $text);
        }

        $sheet->getStyle("A{$linha}:H{$linha}")->getFont()->setBold(true);
        $sheet->getStyle("A{$linha}:H{$linha}")->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $linha++;

        $grupoAnterior = null;
        $subtotal = ["mao" => 0, "mat" => 0, "equip" => 0, "verba" => 0];

        foreach ($dados as $linhaDados) {
            $grupoAtual = explode('.', $linhaDados['referencia'])[0];

            if ($grupoAtual !== $grupoAnterior && $grupoAnterior !== null) {
                $sheet->setCellValue("A{$linha}", "Total {$grupoAnterior}");
                $sheet->mergeCells("A{$linha}:D{$linha}");
                $sheet->getStyle("A{$linha}:D{$linha}")->getFont()->setBold(true);
                $sheet->setCellValue("E{$linha}", number_format($subtotal['mao'], 2, ',', '.'));
                $sheet->setCellValue("F{$linha}", number_format($subtotal['mat'], 2, ',', '.'));
                $sheet->setCellValue("G{$linha}", number_format($subtotal['equip'], 2, ',', '.'));
                $sheet->setCellValue("H{$linha}", number_format($subtotal['verba'], 2, ',', '.'));

                $sheet->getStyle("A{$linha}:H{$linha}")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFDDDDDD');

                $linha++;
                $subtotal = ["mao" => 0, "mat" => 0, "equip" => 0, "verba" => 0];
            }

            $subtotal['mao'] += $linhaDados['total_mao_de_obra'];
            $subtotal['mat'] += $linhaDados['total_materiais'];
            $subtotal['equip'] += $linhaDados['total_equipamentos'];
            $subtotal['verba'] += $linhaDados['total_verbas'];

            $sheet->setCellValue("A{$linha}", $linhaDados['referencia']);
            $sheet->setCellValue("B{$linha}", $linhaDados['descricao']);
            $sheet->setCellValue("C{$linha}", $linhaDados['unidade']);
            $sheet->setCellValue("D{$linha}", number_format($linhaDados['quantidade_orcada'], 2, ',', '.'));
            $sheet->setCellValue("E{$linha}", number_format($linhaDados['total_mao_de_obra'], 2, ',', '.'));
            $sheet->setCellValue("F{$linha}", number_format($linhaDados['total_materiais'], 2, ',', '.'));
            $sheet->setCellValue("G{$linha}", number_format($linhaDados['total_equipamentos'], 2, ',', '.'));
            $sheet->setCellValue("H{$linha}", number_format($linhaDados['total_verbas'], 2, ',', '.'));

            $linha++;
            $grupoAnterior = $grupoAtual;
        }

        if (!empty($grupoAnterior)) {
            $sheet->setCellValue("A{$linha}", "Total {$grupoAnterior}");
            $sheet->mergeCells("A{$linha}:D{$linha}");
            $sheet->getStyle("A{$linha}:D{$linha}")->getFont()->setBold(true);
            $sheet->setCellValue("E{$linha}", number_format($subtotal['mao'], 2, ',', '.'));
            $sheet->setCellValue("F{$linha}", number_format($subtotal['mat'], 2, ',', '.'));
            $sheet->setCellValue("G{$linha}", number_format($subtotal['equip'], 2, ',', '.'));
            $sheet->setCellValue("H{$linha}", number_format($subtotal['verba'], 2, ',', '.'));

            $sheet->getStyle("A{$linha}:H{$linha}")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFDDDDDD');
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_orcamento_analitico.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }