<?php
require("Conexao.php");
require("../vendor/autoload.php"); // Dompdf via Composer

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RelatorioCurvaABCServico
{
    private $codigo_obra;
    private $nome_unidade_construtiva;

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

    //     public function gerar_relatorio_curva_abc_servicos()
    //     {
    //         $codigoObra = $this->getCodigo_Obra();
    //         $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //         if (!$codigoObra) {
    //             throw new Exception("O código da obra é obrigatório.");
    //         }

    //         // Verifica se a obra existe
    //         $obraStmt = Conexao::Obtem()->prepare("
    //     SELECT nome_obra, tipo_registro_obra 
    //     FROM obra 
    //     WHERE codigo_obra = :codigo_obra
    // ");
    //         $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         $obraStmt->execute();
    //         $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

    //         if (!$obra) {
    //             throw new Exception("Obra não encontrada.");
    //         }

    //         // Monta SQL com filtro condicional por unidade construtiva
    // //         $sql = "
    // //     SELECT 
    // //         o.codigo_servicos_composicao_orcamento_reserva AS codigo,
    // //         s.descricao_servicos AS descricao,
    // //         s.sigla_unidade_medida_servicos AS unidade,
    // //         SUM(o.quantidade_orcada_orcamento_reserva) AS quantidade,
    // //         o.preco_unitario_orcamento_reserva AS preco_unitario,
    // //         SUM(o.quantidade_orcada_orcamento_reserva * o.preco_unitario_orcamento_reserva) AS total
    // //     FROM orcamento_reserva o
    // //     INNER JOIN servicos s 
    // //         ON s.codigo_servicos = o.codigo_servicos_composicao_orcamento_reserva
    // //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    // // ";

    // //         // Se o nome da unidade foi informado, adiciona o filtro com LIKE
    // //         if ($nomeUnidade) {
    // //             $sql .= "
    // //         AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
    // //     ";
    // //         }

    // //         $sql .= "
    // //     GROUP BY o.codigo_servicos_composicao_orcamento_reserva
    // //     ORDER BY total DESC
    // // ";

    //         $sql = "
    //             SELECT 
    //                 o.codigo_servicos_composicao_orcamento AS codigo,
    //                 s.descricao_servicos AS descricao,
    //                 s.sigla_unidade_medida_servicos AS unidade,
    //                 SUM(o.quantidade_orcada_orcamento) AS quantidade,
    //                 o.preco_unitario_orcamento AS preco_unitario,
    //                 SUM(o.quantidade_orcada_orcamento * o.preco_unitario_orcamento) AS total
    //             FROM orcamento o
    //             INNER JOIN servicos s 
    //                 ON s.codigo_servicos = o.codigo_servicos_composicao_orcamento
    //             WHERE o.codigo_obra_orcamento = :codigo_obra
    //         ";

    //         if ($nomeUnidade) {
    //             $sql .= "
    //                 AND TRIM(o.nome_unidade_construtiva_orcamento) LIKE TRIM(:nome_unidade)
    //             ";
    //         }

    //         $sql .= "
    //             GROUP BY o.codigo_servicos_composicao_orcamento
    //             ORDER BY total DESC
    //         ";

    //         // Executa a query
    //         $stmt = Conexao::Obtem()->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);

    //         if ($nomeUnidade) {
    //             $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         }

    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         // Calcula valor total geral (soma dos totais)
    //         $valorTotalGeral = array_sum(array_column($dados, 'total'));

    //         // Evita divisão por zero
    //         $acumulado = 0;
    //         if ($valorTotalGeral > 0) {
    //             foreach ($dados as &$linha) {
    //                 $percentual = ($linha['total'] / $valorTotalGeral) * 100;
    //                 $linha['percentual'] = round($percentual, 2);
    //                 $acumulado += $linha['percentual'];
    //                 $linha['acumulado'] = round($acumulado, 2);
    //             }
    //         } else {
    //             // Se não houver dados, inicializa com 0
    //             foreach ($dados as &$linha) {
    //                 $linha['percentual'] = 0;
    //                 $linha['acumulado'] = 0;
    //             }
    //         }


    //         $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
    //         $logoBase64 = base64_encode(file_get_contents($logoPath));
    //         $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

    //         $html = "
    //     <style>
    //         body { font-family: Arial, sans-serif; font-size: 11px; }
    //         .header, .info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    //         .header td { border: 1px solid #000; padding: 5px; vertical-align: middle; }
    //         .header .titulo { text-align: center; font-size: 20px; font-weight: bold; }
    //         .info td { border: 1px solid #000; padding: 5px; }
    //         .info .label { background-color: #eee; font-weight: bold; width: 160px; }
    //         table.main { width: 100%; border-collapse: collapse; }
    //         table.main th, table.main td { border: 1px solid #000; padding: 5px; font-size: 11px; }
    //         table.main thead { background-color: #f0f0f0; }
    //     </style>

    //     <table class='header'>
    //         <tr>
    //             <td style='width: 160px;'><img src='{$logoDataUri}' width='140'></td>
    //             <td class='titulo'>Curva ABC de Serviços</td>
    //         </tr>
    //     </table>

    //     <table class='info'>
    //         <tr>
    //             <td class='label'>Nome da Obra:</td>
    //             <td class='label'>{$obra['nome_obra']}</td>
    //         </tr>
    //         <tr>
    //             <td class='label'>Tipo da Obra:</td>
    //             <td class='label'>{$obra['tipo_registro_obra']}</td>
    //         </tr>
    //     </table>

    //     <table class='main'>
    //         <thead>
    //             <tr>
    //                 <th>Código</th>
    //                 <th>Descrição</th>
    //                 <th>Unidade</th>
    //                 <th>Quantidade</th>
    //                 <th>Preço Unitário (R$)</th>
    //                 <th>Preço Total (R$)</th>
    //                 <th>% Parcial</th>
    //                 <th>% Acumulado</th>
    //             </tr>
    //         </thead>
    //         <tbody>";

    //         foreach ($dados as $linha) {
    //             $html .= "<tr>
    //             <td>{$linha['codigo']}</td>
    //             <td>{$linha['descricao']}</td>
    //             <td>{$linha['unidade']}</td>
    //             <td>" . number_format($linha['quantidade'], 2, ',', '.') . "</td>
    //             <td>R$ " . number_format($linha['preco_unitario'], 2, ',', '.') . "</td>
    //             <td>R$ " . number_format($linha['total'], 2, ',', '.') . "</td>
    //             <td>" . number_format($linha['percentual'], 2, ',', '.') . "%</td>
    //             <td>" . number_format($linha['acumulado'], 2, ',', '.') . "%</td>
    //         </tr>";
    //         }

    //         $html .= "</tbody></table>";

    //         $options = new Options();
    //         $options->set('isRemoteEnabled', true);
    //         $options->set('defaultFont', 'Arial');

    //         $dompdf = new Dompdf($options);
    //         $dompdf->loadHtml($html);
    //         $dompdf->setPaper('A4', 'portrait');
    //         $dompdf->render();
    //         $dompdf->stream("relatorio_curva_abc_servicos.pdf", ["Attachment" => false]);
    //     }

    public function gerar_relatorio_curva_abc_servicos()
    {
        $codigoObra   = $this->getCodigo_Obra();
        $nomeUnidade  = $this->getNome_Unidade_Construtiva();

        if (!$codigoObra) {
            throw new Exception("O código da obra é obrigatório.");
        }

        // ----- BUSCA A OBRA -----
        $obraStmt = Conexao::Obtem()->prepare("
        SELECT nome_obra, tipo_registro_obra
        FROM obra 
        WHERE codigo_obra = :codigo_obra
    ");
        $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        $obraStmt->execute();
        $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

        if (!$obra) {
            throw new Exception("Obra não encontrada.");
        }

        // Logo
        $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        $logoBase64 = base64_encode(file_get_contents($logoPath));
        $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

        // Se não selecionar unidade → listar todas separadas
        if (!$nomeUnidade) {

            // Buscar todas as unidades da obra
            //     $unidadesStmt = Conexao::Obtem()->prepare("
            //     SELECT DISTINCT nome_unidade_construtiva_orcamento_reserva AS unidade
            //     FROM orcamento_reserva
            //     WHERE codigo_obra_orcamento_reserva = :codigo_obra
            //     ORDER BY unidade
            // ");

            $unidadesStmt = Conexao::Obtem()->prepare("
            SELECT DISTINCT nome_unidade_construtiva_orcamento AS unidade
FROM orcamento
WHERE codigo_obra = :codigo_obra
ORDER BY unidade

        ");

            $unidadesStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
            $unidadesStmt->execute();

            $listaUnidades = $unidadesStmt->fetchAll(PDO::FETCH_COLUMN);

            $htmlFinal = "";

            foreach ($listaUnidades as $u) {
                $htmlFinal .= $this->montar_relatorio_unidade($codigoObra, $obra, $u, $logoDataUri);
                $htmlFinal .= "<div style='page-break-after: always;'></div>";
            }
        } else {

            // Apenas unidade selecionada
            $htmlFinal = $this->montar_relatorio_unidade($codigoObra, $obra, $nomeUnidade, $logoDataUri);
        }

        // Renderização PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($htmlFinal);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("relatorio_curva_abc_servicos.pdf", ["Attachment" => false]);
    }


    private function montar_relatorio_unidade($codigoObra, $obra, $nomeUnidade, $logoDataUri)
    {
        // Buscar dados da unidade
        //         $sql = "
        //         SELECT 
        //     o.codigo_servicos_composicao_orcamento_reserva AS codigo,
        //     s.descricao_servicos_reserva AS descricao,
        //     s.sigla_unidade_medida_servicos_reserva AS unidade,
        //     SUM(o.quantidade_orcada_orcamento_reserva) AS quantidade,
        //     o.preco_unitario_orcamento_reserva AS preco_unitario,
        //     SUM(o.quantidade_orcada_orcamento_reserva * o.preco_unitario_orcamento_reserva) AS total
        // FROM orcamento_reserva o
        // INNER JOIN servicos_reserva s
        //     ON s.codigo_servicos_reserva = o.codigo_servicos_composicao_orcamento_reserva
        // WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
        //   AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)
        // GROUP BY o.codigo_servicos_composicao_orcamento_reserva
        // ORDER BY total DESC
        //     ";

        $sql = "SELECT 
    o.codigo_servicos_composicao_orcamento AS codigo,
    s.descricao_servicos AS descricao,
    s.sigla_unidade_medida_servicos AS unidade,
    SUM(o.quantidade_orcada_orcamento) AS quantidade,
    o.preco_unitario_orcamento AS preco_unitario,
    SUM(o.quantidade_orcada_orcamento * o.preco_unitario_orcamento) AS total
FROM orcamento o
INNER JOIN servicos s
    ON s.codigo_servicos = o.codigo_servicos_composicao_orcamento
WHERE o.codigo_obra = :codigo_obra
  AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:unidade)
GROUP BY o.codigo_servicos_composicao_orcamento
ORDER BY total DESC";

        $stmt = Conexao::Obtem()->prepare($sql);
        $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        $stmt->bindValue(':unidade', $nomeUnidade, PDO::PARAM_STR);
        $stmt->execute();

        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cálculos
        $valorTotalGeral = array_sum(array_column($dados, 'total'));
        $acumulado = 0;

        foreach ($dados as &$linha) {
            $perc = ($linha['total'] / $valorTotalGeral) * 100;
            $linha['percentual'] = round($perc, 2);
            $acumulado += $linha['percentual'];
            $linha['acumulado'] = round($acumulado, 2);
        }


        // Montar HTML da unidade
        $html = "
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header, .info { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .header td { border: 1px solid #000; padding: 5px; }
        .header .titulo { text-align: center; font-size: 20px; font-weight: bold; }
        .info td { border: 1px solid #000; padding: 4px; }
        .info .label { background-color: #eee; font-weight: bold; width: 180px; }
        table.main { width: 100%; border-collapse: collapse; margin-top: 5px; }
        table.main th, table.main td { border: 1px solid #000; padding: 4px; }
        table.main thead { background-color: #f0f0f0; }
    </style>

    <table class='header'>
        <tr>
            <td style='width: 160px;'><img src='{$logoDataUri}' width='140'></td>
            <td class='titulo'>Curva ABC de Serviços</td>
        </tr>
    </table>

    <table class='info'>
        <tr><td class='label'>Nome da Obra:</td><td>{$obra['nome_obra']}</td></tr>
        <tr><td class='label'>Tipo da Obra:</td><td>{$obra['tipo_registro_obra']}</td></tr>
        <tr><td class='label'>Unidade Construtiva:</td><td>{$nomeUnidade}</td></tr>
    </table>

    <table class='main'>
        <thead>
            <tr>
                <th>Código</th>
                <th>Descrição</th>
                <th>Unidade</th>
                <th>Quantidade</th>
                <th>Preço Unitário (R$)</th>
                <th>Preço Total (R$)</th>
                <th>% Parcial</th>
                <th>% Acumulado</th>
            </tr>
        </thead>
        <tbody>";

        foreach ($dados as $linha) {
            $html .= "
        <tr>
            <td>{$linha['codigo']}</td>
            <td>{$linha['descricao']}</td>
            <td>{$linha['unidade']}</td>
            <td>" . number_format($linha['quantidade'], 2, ',', '.') . "</td>
            <td>R$ " . number_format($linha['preco_unitario'], 2, ',', '.') . "</td>
            <td>R$ " . number_format($linha['total'], 2, ',', '.') . "</td>
            <td>{$linha['percentual']}%</td>
            <td>{$linha['acumulado']}%</td>
        </tr>";
        }

        $html .= "</tbody></table>";

        return $html;
    }



    //     public function gerar_relatorio_curva_abc_servicos_excel()
    //     {
    //         $codigoObra = $this->getCodigo_Obra();
    //         $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //         if (!$codigoObra) {
    //             throw new Exception("O código da obra é obrigatório.");
    //         }

    //         // Valida se a obra existe
    //         $obraStmt = Conexao::Obtem()->prepare("
    //     SELECT nome_obra, tipo_registro_obra 
    //     FROM obra 
    //     WHERE codigo_obra = :codigo_obra
    // ");
    //         $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         $obraStmt->execute();
    //         $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

    //         if (!$obra) {
    //             throw new Exception("Obra não encontrada.");
    //         }

    //         // Monta SQL com filtro condicional pela unidade construtiva
    //         $sql = "
    //     SELECT 
    //         o.codigo_servicos_composicao_orcamento_reserva AS codigo,
    //         s.descricao_servicos AS descricao,
    //         s.sigla_unidade_medida_servicos AS unidade,
    //         SUM(o.quantidade_orcada_orcamento_reserva) AS quantidade,
    //         o.preco_unitario_orcamento_reserva AS preco_unitario,
    //         SUM(o.quantidade_orcada_orcamento_reserva * o.preco_unitario_orcamento_reserva) AS total
    //     FROM orcamento_reserva o
    //     INNER JOIN servicos s 
    //         ON s.codigo_servicos = o.codigo_servicos_composicao_orcamento_reserva
    //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    // ";

    //         // Se o nome da unidade for informado, adiciona filtro com LIKE e TRIM
    //         if ($nomeUnidade) {
    //             $sql .= " 
    //         AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
    //     ";
    //         }

    //         $sql .= "
    //     GROUP BY o.codigo_servicos_composicao_orcamento_reserva
    //     ORDER BY total DESC
    // ";

    //         // Prepara e executa a query
    //         $stmt = Conexao::Obtem()->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);

    //         if ($nomeUnidade) {
    //             $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         }

    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         // Calcula valor total geral
    //         $valorTotalGeral = array_sum(array_column($dados, 'total'));

    //         // Previne divisão por zero
    //         $acumulado = 0;
    //         if ($valorTotalGeral > 0) {
    //             foreach ($dados as &$linha) {
    //                 $percentual = ($linha['total'] / $valorTotalGeral) * 100;
    //                 $linha['percentual'] = round($percentual, 2);
    //                 $acumulado += $linha['percentual'];
    //                 $linha['acumulado'] = round($acumulado, 2);
    //             }
    //         } else {
    //             // Se não houver dados ou total for zero, inicializa valores
    //             foreach ($dados as &$linha) {
    //                 $linha['percentual'] = 0;
    //                 $linha['acumulado'] = 0;
    //             }
    //         }


    //         // Criar planilha
    //         $spreadsheet = new Spreadsheet();
    //         $sheet = $spreadsheet->getActiveSheet();
    //         $sheet->setTitle('Curva ABC Serviços');

    //         // Inserir logo
    //         $logoPath = '../visao/template/imagens/logo_rd_construcoes_engenharia.jpg';
    //         if (file_exists($logoPath)) {
    //             $drawing = new Drawing();
    //             $drawing->setName('Logo');
    //             $drawing->setPath($logoPath);
    //             $drawing->setHeight(70); // Altura ajustada
    //             $drawing->setCoordinates('A1');
    //             $drawing->setOffsetY(5); // Pequeno deslocamento para baixo
    //             $drawing->setWorksheet($sheet);
    //             // Aumentar altura da linha para acomodar imagem
    //             $sheet->getRowDimension(1)->setRowHeight(60);
    //         }

    //         // Cabeçalho centralizado
    //         $sheet->setCellValue('C3', 'Curva ABC de Serviços');
    //         $sheet->mergeCells('C3:H3');
    //         $sheet->getStyle('C3')->getFont()->setBold(true)->setSize(14);
    //         $sheet->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    //         // Dados da obra (reposicionados)
    //         $sheet->setCellValue('A6', 'Nome da Obra:');
    //         $sheet->setCellValue('B6', $obra['nome_obra']);
    //         $sheet->setCellValue('A7', 'Tipo da Obra:');
    //         $sheet->setCellValue('B7', $obra['tipo_registro_obra']);

    //         // Cabeçalho das colunas (também ajustado)
    //         $headers = ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unitário (R$)', 'Preço Total (R$)', '% Parcial', '% Acumulado'];
    //         $col = 'A';
    //         foreach ($headers as $header) {
    //             $sheet->setCellValue($col . '9', $header); // agora linha 9
    //             $sheet->getStyle($col . '9')->getFont()->setBold(true);
    //             $sheet->getStyle($col . '9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
    //             $sheet->getStyle($col . '9')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //             $col++;
    //         }

    //         // Preencher dados a partir da linha 10
    //         $row = 10;
    //         foreach ($dados as $linha) {
    //             $sheet->setCellValue('A' . $row, $linha['codigo']);
    //             $sheet->setCellValue('B' . $row, $linha['descricao']);
    //             $sheet->setCellValue('C' . $row, $linha['unidade']);
    //             $sheet->setCellValue('D' . $row, $linha['quantidade']);
    //             $sheet->setCellValue('E' . $row, $linha['preco_unitario']);
    //             $sheet->setCellValue('F' . $row, $linha['total']);
    //             $sheet->setCellValue('G' . $row, $linha['percentual'] . '%');
    //             $sheet->setCellValue('H' . $row, $linha['acumulado'] . '%');

    //             $sheet->getStyle("D{$row}:F{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
    //             $sheet->getStyle("A{$row}:H{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //             $row++;
    //         }


    //         // Auto ajustar largura das colunas
    //         foreach (range('A', 'H') as $columnID) {
    //             $sheet->getColumnDimension($columnID)->setAutoSize(true);
    //         }

    //         // Enviar como download
    //         header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //         header('Content-Disposition: attachment;filename="relatorio_curva_abc_servicos.xlsx"');
    //         header('Cache-Control: max-age=0');

    //         $writer = new Xlsx($spreadsheet);
    //         $writer->save('php://output');
    //         exit;
    //     }

    public function gerar_relatorio_curva_abc_servicos_excel()
    {
        $codigoObra = $this->getCodigo_Obra();
        $nomeUnidade = $this->getNome_Unidade_Construtiva();

        if (!$codigoObra) {
            throw new Exception("O código da obra é obrigatório.");
        }

        // ---- BUSCA A OBRA ----
        $obraStmt = Conexao::Obtem()->prepare("
        SELECT nome_obra, tipo_registro_obra
        FROM obra 
        WHERE codigo_obra = :codigo_obra
    ");
        $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        $obraStmt->execute();
        $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

        if (!$obra) {
            throw new Exception("Obra não encontrada.");
        }


        // ====== SE NÃO INFORMAR UNIDADE → GERA UMA ABA POR UNIDADE ======
        if (!$nomeUnidade) {

            $unidadesStmt = Conexao::Obtem()->prepare("
            SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento) AS unidade
FROM orcamento
WHERE codigo_obra = :codigo_obra
ORDER BY unidade

        ");
            $unidadesStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
            $unidadesStmt->execute();
            $listaUnidades = $unidadesStmt->fetchAll(PDO::FETCH_COLUMN);

            $spreadsheet = new Spreadsheet();
            $primeira = true;

            foreach ($listaUnidades as $unidade) {
                if ($primeira) {
                    $sheet = $spreadsheet->getActiveSheet();
                    $sheet->setTitle($unidade);
                    $primeira = false;
                } else {
                    $sheet = $spreadsheet->createSheet();
                    $sheet->setTitle($unidade);
                }

                $this->montar_aba_excel_curva_abc($sheet, $codigoObra, $obra, $unidade);
            }
        } else {
            // ====== APENAS A UNIDADE SELECIONADA ======
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle($nomeUnidade);

            $this->montar_aba_excel_curva_abc($sheet, $codigoObra, $obra, $nomeUnidade);
        }


        // ---- DOWNLOAD ----
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_curva_abc_servicos.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    /* ============================================================
   FUNÇÃO QUE MONTA UMA ABA COMPLETA – ALINHADA COM O PDF
   ============================================================ */
    private function montar_aba_excel_curva_abc($sheet, $codigoObra, $obra, $unidade)
    {
        // ===== BUSCA DOS SERVIÇOS (USANDO servicos_reserva | mesmíssimo SQL do PDF) =====
        //     $sql = "
        //     SELECT 
        //         o.codigo_servicos_composicao_orcamento_reserva AS codigo,
        //         s.descricao_servicos_reserva AS descricao,
        //         s.sigla_unidade_medida_servicos_reserva AS unidade,
        //         SUM(o.quantidade_orcada_orcamento_reserva) AS quantidade,
        //         o.preco_unitario_orcamento_reserva AS preco_unitario,
        //         SUM(o.quantidade_orcada_orcamento_reserva * o.preco_unitario_orcamento_reserva) AS total
        //     FROM orcamento_reserva o
        //     INNER JOIN servicos_reserva s
        //         ON s.codigo_servicos_reserva = o.codigo_servicos_composicao_orcamento_reserva
        //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
        //       AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) = TRIM(:unidade)
        //     GROUP BY o.codigo_servicos_composicao_orcamento_reserva
        //     ORDER BY total DESC
        // ";

        $sql = "SELECT 
    o.codigo_servicos_composicao_orcamento AS codigo,
    s.descricao_servicos AS descricao,
    s.sigla_unidade_medida_servicos AS unidade,
    SUM(o.quantidade_orcada_orcamento) AS quantidade,
    o.preco_unitario_orcamento AS preco_unitario,
    SUM(o.quantidade_orcada_orcamento * o.preco_unitario_orcamento) AS total
FROM orcamento o
INNER JOIN servicos s
    ON s.codigo_servicos = o.codigo_servicos_composicao_orcamento
WHERE o.codigo_obra = :codigo_obra
  AND TRIM(o.nome_unidade_construtiva_orcamento) = TRIM(:unidade)
GROUP BY o.codigo_servicos_composicao_orcamento
ORDER BY total DESC
";

        $stmt = Conexao::Obtem()->prepare($sql);
        $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        $stmt->bindValue(':unidade', $unidade, PDO::PARAM_STR);
        $stmt->execute();

        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // ===== CÁLCULO DOS PERCENTUAIS =====
        $totalGeral = array_sum(array_column($dados, 'total'));
        $acumulado = 0;

        foreach ($dados as &$linha) {
            $linha['percentual'] = ($totalGeral > 0) ? round(($linha['total'] / $totalGeral) * 100, 2) : 0;
            $acumulado += $linha['percentual'];
            $linha['acumulado'] = round($acumulado, 2);
        }


        // ======== INSERÇÃO DO LOGO ========
        $logoPath = '../visao/template/imagens/logo_rd_construcoes_engenharia.jpg';
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($sheet);
            $sheet->getRowDimension(1)->setRowHeight(60);
        }


        // ======== CABEÇALHO ========
        $sheet->setCellValue('C3', 'Curva ABC de Serviços');
        $sheet->mergeCells('C3:H3');
        $sheet->getStyle('C3')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('C3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


        // ======== INFORMAÇÕES DA OBRA ========
        $sheet->setCellValue('A6', 'Nome da Obra:');
        $sheet->setCellValue('B6', $obra['nome_obra']);

        $sheet->setCellValue('A7', 'Tipo da Obra:');
        $sheet->setCellValue('B7', $obra['tipo_registro_obra']);

        $sheet->setCellValue('A8', 'Unidade Construtiva:');
        $sheet->setCellValue('B8', $unidade);


        // ======== TÍTULO DAS COLUNAS ========
        $headers = [
            'Código',
            'Descrição',
            'Unidade',
            'Quantidade',
            'Preço Unitário (R$)',
            'Preço Total (R$)',
            '% Parcial',
            '% Acumulado'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '10', $header);
            $sheet->getStyle($col . '10')->getFont()->setBold(true);
            $sheet->getStyle($col . '10')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
            $sheet->getStyle($col . '10')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $col++;
        }


        // ======== DADOS ========
        $linhaExcel = 11;

        foreach ($dados as $linha) {

            $sheet->setCellValue('A' . $linhaExcel, $linha['codigo']);
            $sheet->setCellValue('B' . $linhaExcel, $linha['descricao']);
            $sheet->setCellValue('C' . $linhaExcel, $linha['unidade']);
            $sheet->setCellValue('D' . $linhaExcel, $linha['quantidade']);
            $sheet->setCellValue('E' . $linhaExcel, $linha['preco_unitario']);
            $sheet->setCellValue('F' . $linhaExcel, $linha['total']);
            $sheet->setCellValue('G' . $linhaExcel, $linha['percentual'] . '%');
            $sheet->setCellValue('H' . $linhaExcel, $linha['acumulado'] . '%');

            // Formatação numérica
            $sheet->getStyle("D{$linhaExcel}:F{$linhaExcel}")
                ->getNumberFormat()->setFormatCode('#,##0.00');

            // Bordas
            $sheet->getStyle("A{$linhaExcel}:H{$linhaExcel}")
                ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $linhaExcel++;
        }


        // Ajusta largura
        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
    }
}
