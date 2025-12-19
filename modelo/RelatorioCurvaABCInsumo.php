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

class RelatorioCurvaABCInsumo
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

    //     public function gerar_relatori_curva_abc_insumos()
    //     {
    //         $codigoObra = $this->getCodigo_Obra();
    //         $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //         if (!$codigoObra) {
    //             throw new Exception("O código da obra é obrigatório.");
    //         }

    //         // Consulta para validar a obra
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

    //         // SQL da Curva ABC com filtro condicional
    //         $sql = "
    // WITH RECURSIVE composicoes_servico AS (
    //     SELECT 
    //         o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
    //         o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
    //         1 AS nivel
    //     FROM orcamento_reserva o
    //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    // ";

    //         // Aplica filtro condicional pela unidade construtiva
    //         if ($nomeUnidade) {
    //             $sql .= " 
    //         AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
    //     ";
    //         }

    //         $sql .= "
    //     UNION ALL
    //     SELECT 
    //         c.codigo_composicao_servicos AS codigo_servico,
    //         cs.qtd_orcada * c.quantidade_composicao AS qtd_orcada,
    //         cs.nivel + 1
    //     FROM composicao c
    //     INNER JOIN composicoes_servico cs 
    //         ON cs.codigo_servico = c.codigo_servicos
    //     WHERE c.codigo_composicao_servicos IS NOT NULL
    // ),
    // insumos_detalhados AS (
    //     SELECT 
    //         i.codigo_insumo,
    //         i.descricao_insumo AS descricao,
    //         i.sigla_unidade_medida_insumo AS unidade,
    //         i.preco_insumo AS preco_unitario,
    //         SUM(cs.qtd_orcada * c.quantidade_composicao) AS quantidade,
    //         SUM(cs.qtd_orcada * c.quantidade_composicao * i.preco_insumo) AS total
    //     FROM composicoes_servico cs
    //     INNER JOIN composicao c 
    //         ON c.codigo_servicos = cs.codigo_servico
    //     INNER JOIN insumos i 
    //         ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    //     WHERE c.codigo_composicao_insumos IS NOT NULL
    //     GROUP BY i.codigo_insumo
    // ),
    // total_geral AS (
    //     SELECT SUM(total) AS valor_total FROM insumos_detalhados
    // )
    // SELECT 
    //     id.codigo_insumo AS codigo,
    //     id.descricao,
    //     id.unidade,
    //     id.quantidade,
    //     id.preco_unitario,
    //     id.total,
    //     ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
    // FROM insumos_detalhados id, total_geral tg
    // ORDER BY id.total DESC
    // ";

    //         // Prepara e executa
    //         $stmt = Conexao::Obtem()->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);

    //         if ($nomeUnidade) {
    //             $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         }

    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);


    //         // Cálculo do percentual acumulado
    //         $acumulado = 0;
    //         foreach ($dados as &$linha) {
    //             $acumulado += $linha['percentual'];
    //             $linha['acumulado'] = round($acumulado, 2);
    //         }

    //         // Logo base64
    //         $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
    //         $logoBase64 = base64_encode(file_get_contents($logoPath));
    //         $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

    //         // HTML
    //         $html = "
    //     <style>
    //         body {
    //             font-family: Arial, sans-serif;
    //             font-size: 11px;
    //         }

    //         .header, .info {
    //             width: 100%;
    //             border-collapse: collapse;
    //             margin-bottom: 10px;
    //         }

    //         .header td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //             vertical-align: middle;
    //         }

    //         .header .titulo {
    //             text-align: center;
    //             font-size: 20px;
    //             font-weight: bold;
    //         }

    //         .info td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //         }

    //         .info .label {
    //             background-color: #eee;
    //             font-weight: bold;
    //             width: 160px;
    //         }

    //         table.main {
    //             width: 100%;
    //             border-collapse: collapse;
    //         }

    //         table.main th, table.main td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //             font-size: 11px;
    //         }

    //         table.main thead {
    //             background-color: #f0f0f0;
    //         }

    //         .info .label {
    //     background-color: #eee;
    //     font-weight: bold;
    // }

    //     </style>

    //     <table class='header'>
    //         <tr>
    //             <td style='width: 160px;'><img src='{$logoDataUri}' width='140'></td>
    //             <td class='titulo'>Curva ABC de Insumos</td>
    //         </tr>
    //     </table>

    //     <table class='info'>
    //         <tr>
    //     <td class='label'>Nome da Obra:</td>
    //     <td class='label'>{$obra['nome_obra']}</td>
    // </tr>
    // <tr>
    //     <td class='label'>Tipo da Obra:</td>
    //     <td class='label'>{$obra['tipo_registro_obra']}</td>
    // </tr>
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

    //         // Geração do PDF
    //         $options = new Options();
    //         $options->set('isRemoteEnabled', true);
    //         $options->set('defaultFont', 'Arial');

    //         $dompdf = new Dompdf($options);
    //         $dompdf->loadHtml($html);
    //         $dompdf->setPaper('A4', 'portrait');
    //         $dompdf->render();
    //         $dompdf->stream("relatorio_curva_abc_insumos.pdf", ["Attachment" => false]);
    //     }

    //     public function gerar_relatori_curva_abc_insumos()
    //     {
    //         $codigoObra = $this->getCodigo_Obra();
    //         $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //         if (!$codigoObra) {
    //             throw new Exception("O código da obra é obrigatório.");
    //         }

    //         // Valida obra
    //         $obraStmt = Conexao::Obtem()->prepare("
    //         SELECT nome_obra, tipo_registro_obra 
    //         FROM obra 
    //         WHERE codigo_obra = :codigo_obra
    //     ");
    //         $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         $obraStmt->execute();
    //         $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

    //         if (!$obra) {
    //             throw new Exception("Obra não encontrada.");
    //         }

    //         // SQL correto - usando tabelas *_reserva
    // $sql = "
    // WITH RECURSIVE composicoes_servico AS (
    //     SELECT 
    //         o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
    //         o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
    //         1 AS nivel
    //     FROM orcamento_reserva o
    //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    //       AND o.codigo_servicos_composicao_orcamento_reserva IS NOT NULL
    // ";

    // // SE veio nome da unidade → aplica filtro
    // if ($nomeUnidade) {
    //     $sql .= "
    //       AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
    //     ";
    // }

    // // Fecha CTE
    // $sql .= "
    // ),
    // composicoes_expandida AS (
    //     SELECT * FROM composicoes_servico

    //     UNION ALL

    //     SELECT 
    //         c.codigo_composicao_servicos_reserva AS codigo_servico,
    //         (cs.qtd_orcada * c.quantidade_composicao_reserva) AS qtd_orcada,
    //         cs.nivel + 1
    //     FROM composicoes_expandida cs
    //     INNER JOIN composicao_reserva c
    //         ON cs.codigo_servico = c.codigo_servicos_reserva
    // ),
    // insumos_detalhados AS (
    //     SELECT
    //         i.codigo_insumo_reserva AS codigo_insumo,
    //         i.descricao_insumo_reserva AS descricao,
    //         i.sigla_unidade_medida_insumo_reserva AS unidade,
    //         i.preco_insumo_reserva AS preco_unitario,

    //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva) AS quantidade,

    //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) AS total
    //     FROM composicoes_expandida ce
    //     INNER JOIN composicao_reserva c
    //         ON ce.codigo_servico = c.codigo_servicos_reserva
    //     INNER JOIN insumos_reserva i
    //         ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
    //     WHERE c.codigo_composicao_insumos_reserva IS NOT NULL
    //     GROUP BY i.codigo_insumo_reserva
    // ),
    // total_geral AS (
    //     SELECT SUM(total) AS valor_total FROM insumos_detalhados
    // )

    // SELECT 
    //     id.codigo_insumo AS codigo,
    //     id.descricao,
    //     id.unidade,
    //     id.quantidade,
    //     id.preco_unitario,
    //     id.total,
    //     ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
    // FROM insumos_detalhados id
    // CROSS JOIN total_geral tg
    // ORDER BY id.total DESC
    // ";


    //         // Executa a query
    //         $stmt = Conexao::Obtem()->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);

    //         if ($nomeUnidade) {
    //             $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         }

    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         // Percentual acumulado da ABC
    //         $acumulado = 0;
    //         foreach ($dados as &$linha) {
    //             $acumulado += $linha['percentual'];
    //             $linha['acumulado'] = round($acumulado, 2);
    //         }

    //         // Logo base64
    //         $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
    //         $logoBase64 = base64_encode(file_get_contents($logoPath));
    //         $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

    //         // HTML
    //         $html = "
    //     <style>
    //         body {
    //             font-family: Arial, sans-serif;
    //             font-size: 11px;
    //         }

    //         .header, .info {
    //             width: 100%;
    //             border-collapse: collapse;
    //             margin-bottom: 10px;
    //         }

    //         .header td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //             vertical-align: middle;
    //         }

    //         .header .titulo {
    //             text-align: center;
    //             font-size: 20px;
    //             font-weight: bold;
    //         }

    //         .info td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //         }

    //         .info .label {
    //             background-color: #eee;
    //             font-weight: bold;
    //             width: 160px;
    //         }

    //         table.main {
    //             width: 100%;
    //             border-collapse: collapse;
    //         }

    //         table.main th, table.main td {
    //             border: 1px solid #000;
    //             padding: 5px;
    //             font-size: 11px;
    //         }

    //         table.main thead {
    //             background-color: #f0f0f0;
    //         }

    //         .info .label {
    //     background-color: #eee;
    //     font-weight: bold;
    // }

    //     </style>

    //     <table class='header'>
    //         <tr>
    //             <td style='width: 160px;'><img src='{$logoDataUri}' width='140'></td>
    //             <td class='titulo'>Curva ABC de Insumos</td>
    //         </tr>
    //     </table>

    //     <table class='info'>
    //         <tr>
    //     <td class='label'>Nome da Obra:</td>
    //     <td class='label'>{$obra['nome_obra']}</td>
    // </tr>
    // <tr>
    //     <td class='label'>Tipo da Obra:</td>
    //     <td class='label'>{$obra['tipo_registro_obra']}</td>
    // </tr>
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

    //         // Geração do PDF
    //         $options = new Options();
    //         $options->set('isRemoteEnabled', true);
    //         $options->set('defaultFont', 'Arial');

    //         $dompdf = new Dompdf($options);
    //         $dompdf->loadHtml($html);
    //         $dompdf->setPaper('A4', 'portrait');
    //         $dompdf->render();
    //         $dompdf->stream("relatorio_curva_abc_insumos.pdf", ["Attachment" => false]);
    //     }

    public function gerar_relatori_curva_abc_insumos()
    {
        $codigoObra = $this->getCodigo_Obra();
        $nomeUnidade = $this->getNome_Unidade_Construtiva();

        if (!$codigoObra) {
            throw new Exception("O código da obra é obrigatório.");
        }

        // Valida obra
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

        // Logo em base64
        $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        $logoBase64 = base64_encode(file_get_contents($logoPath));
        $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

        $htmlFinal = ""; // Acumula TODAS as páginas

        /*
     * ===============================================================
     * SE NÃO FOI SELECIONADA NENHUMA UNIDADE → LISTAR TODAS
     * ===============================================================
     */
        // if (!$nomeUnidade) {

        //     // Buscar todas as unidades construtivas da obra
        //     $uniStmt = Conexao::Obtem()->prepare("
        //     SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento_reserva) AS unidade
        //     FROM orcamento_reserva
        //     WHERE codigo_obra_orcamento_reserva = :codigo_obra
        //       AND nome_unidade_construtiva_orcamento_reserva IS NOT NULL
        //       AND nome_unidade_construtiva_orcamento_reserva <> ''
        // ");
        //     $uniStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        //     $uniStmt->execute();
        //     $unidades = $uniStmt->fetchAll(PDO::FETCH_COLUMN);

        //     // Para cada unidade → gera um bloco completo
        //     foreach ($unidades as $unidade) {
        //         $htmlFinal .= $this->gerarBlocoCurvaABC($codigoObra, $obra, $logoDataUri, $unidade);
        //         $htmlFinal .= "<div style='page-break-after: always;'></div>";
        //     }
        // }

        if (!$nomeUnidade) {

            // Buscar todas as unidades construtivas da obra
            $uniStmt = Conexao::Obtem()->prepare("
        SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento) AS unidade
        FROM orcamento
        WHERE codigo_obra = :codigo_obra
          AND nome_unidade_construtiva_orcamento IS NOT NULL
          AND nome_unidade_construtiva_orcamento <> ''
    ");

            $uniStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
            $uniStmt->execute();

            $unidades = $uniStmt->fetchAll(PDO::FETCH_COLUMN);

            // Para cada unidade → gera um bloco completo
            foreach ($unidades as $unidade) {
                $htmlFinal .= $this->gerarBlocoCurvaABC(
                    $codigoObra,
                    $obra,
                    $logoDataUri,
                    $unidade
                );

                $htmlFinal .= "<div style='page-break-after: always;'></div>";
            }
        }


        /*
     * ===============================================================
     * SE UMA UNIDADE FOI ESCOLHIDA → GERAR APENAS ELA
     * ===============================================================
     */ else {
            $htmlFinal .= $this->gerarBlocoCurvaABC($codigoObra, $obra, $logoDataUri, $nomeUnidade);
        }

        // Gera o PDF
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($htmlFinal);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("relatorio_curva_abc_insumos.pdf", ["Attachment" => false]);
    }

    private function gerarBlocoCurvaABC($codigoObra, $obra, $logoDataUri, $nomeUnidade)
    {
        // SQL com filtro da unidade
        //         $sql = "
        //     WITH RECURSIVE composicoes_servico AS (
        //         SELECT 
        //             o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
        //             o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
        //             1 AS nivel
        //         FROM orcamento_reserva o
        //         WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
        //           AND o.codigo_servicos_composicao_orcamento_reserva IS NOT NULL
        //           AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
        //     ),
        //     composicoes_expandida AS (
        //         SELECT * FROM composicoes_servico

        //         UNION ALL

        //         SELECT 
        //             c.codigo_composicao_servicos_reserva AS codigo_servico,
        //             (cs.qtd_orcada * c.quantidade_composicao_reserva) AS qtd_orcada,
        //             cs.nivel + 1
        //         FROM composicoes_expandida cs
        //         INNER JOIN composicao_reserva c
        //             ON cs.codigo_servico = c.codigo_servicos_reserva
        //     ),
        // insumos_detalhados AS (
        //     SELECT
        //         i.codigo_insumo_reserva AS codigo_insumo,
        //         i.descricao_insumo_reserva AS descricao,
        //         i.sigla_unidade_medida_insumo_reserva AS unidade,
        //         i.preco_insumo_reserva AS preco_unitario,
        //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva) AS quantidade,
        //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) AS total
        //     FROM composicoes_expandida ce
        //     INNER JOIN composicao_reserva c
        //         ON ce.codigo_servico = c.codigo_servicos_reserva
        //     INNER JOIN insumos_reserva i
        //         ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
        //     GROUP BY 
        //     i.codigo_insumo_reserva_formulario,
        //     i.codigo_insumo_reserva,
        //     i.descricao_insumo_reserva,
        //     i.sigla_unidade_medida_insumo_reserva,
        //     i.preco_insumo_reserva
        // HAVING SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) > 0
        // ),
        //     total_geral AS (
        //         SELECT SUM(total) AS valor_total FROM insumos_detalhados
        //     )

        //     SELECT DISTINCT
        //         id.codigo_insumo AS codigo,
        //         id.descricao,
        //         id.unidade,
        //         id.quantidade,
        //         id.preco_unitario,
        //         id.total,
        //         ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
        //     FROM insumos_detalhados id
        //     CROSS JOIN total_geral tg
        //     ORDER BY id.total DESC
        //     ";

        //         // Executa SQL
        //         $stmt = Conexao::Obtem()->prepare($sql);
        //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        //         $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
        //         $stmt->execute();
        //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);


        //ajustei ali abaixo ON i.codigo_insumo_formulario = c.codigo_composicao_insumos


        $sql = "
            WITH RECURSIVE composicoes_servico AS (
    -- 🔹 Serviços diretos do orçamento
    SELECT 
        o.codigo_servicos_composicao_orcamento AS codigo_servico,
        o.quantidade_orcada_orcamento AS qtd_orcada,
        1 AS nivel
    FROM orcamento o
    WHERE o.codigo_obra = :codigo_obra
      AND o.codigo_servicos_composicao_orcamento IS NOT NULL
      AND TRIM(o.nome_unidade_construtiva_orcamento) LIKE TRIM(:nome_unidade)
),

composicoes_expandida AS (
    -- 🔹 Nível inicial
    SELECT * FROM composicoes_servico

    UNION ALL

    -- 🔹 Expansão recursiva das composições
    SELECT 
        c.codigo_composicao_servicos AS codigo_servico,
        (ce.qtd_orcada * c.quantidade_composicao) AS qtd_orcada,
        ce.nivel + 1
    FROM composicoes_expandida ce
    INNER JOIN composicao c
        ON ce.codigo_servico = c.codigo_servicos
),

insumos_detalhados AS (
    SELECT
        i.codigo_insumo AS codigo_insumo,
        i.descricao_insumo AS descricao,
        i.sigla_unidade_medida_insumo AS unidade,
        i.preco_insumo AS preco_unitario,

        SUM(ce.qtd_orcada * c.quantidade_composicao) AS quantidade,
        SUM(
            ce.qtd_orcada *
            c.quantidade_composicao *
            i.preco_insumo
        ) AS total

    FROM composicoes_expandida ce
    INNER JOIN composicao c
        ON ce.codigo_servico = c.codigo_servicos
    INNER JOIN insumos i
        ON i.codigo_insumos_formulario = c.codigo_composicao_insumos

    GROUP BY
        i.codigo_insumos_formulario,
        i.codigo_insumo,
        i.descricao_insumo,
        i.sigla_unidade_medida_insumo,
        i.preco_insumo

    HAVING
        SUM(
            ce.qtd_orcada *
            c.quantidade_composicao *
            i.preco_insumo
        ) > 0
),

total_geral AS (
    SELECT SUM(total) AS valor_total
    FROM insumos_detalhados
)

SELECT
    id.codigo_insumo AS codigo,
    id.descricao,
    id.unidade,
    id.quantidade,
    id.preco_unitario,
    id.total,
    ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
FROM insumos_detalhados id
CROSS JOIN total_geral tg
ORDER BY id.total DESC

        ";

        $stmt = Conexao::Obtem()->prepare($sql);
        $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
        $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
        $stmt->execute();

        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // Percentual acumulado
        $acumulado = 0;
        foreach ($dados as &$linha) {
            $acumulado += $linha['percentual'];
            $linha['acumulado'] = round($acumulado, 2);
        }

        // Montagem do HTML do bloco
        $html = "
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header, .info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .header td { border: 1px solid #000; padding: 5px; }
        .titulo { text-align: center; font-size: 20px; font-weight: bold; }
        .info td { border: 1px solid #000; padding: 5px; }
        .label { background-color: #eee; font-weight: bold; width: 160px; }
        table.main { width: 100%; border-collapse: collapse; }
        table.main th, table.main td { border: 1px solid #000; padding: 5px; }
        table.main thead { background-color: #f0f0f0; }
    </style>

    <table class='header'>
        <tr>
            <td style='width: 160px;'><img src='{$logoDataUri}' width='140'></td>
            <td class='titulo'>Curva ABC de Insumos</td>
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
                <th>Preço Unitário</th>
                <th>Total</th>
                <th>% Parcial</th>
                <th>% Acumulado</th>
            </tr>
        </thead>
        <tbody>
    ";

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



    // public function gerar_relatori_curva_abc_insumos_excel()
    // {
    //     $codigoObra = $this->getCodigo_Obra();
    //     $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //     if (!$codigoObra) {
    //         throw new Exception("O código da obra é obrigatório.");
    //     }

    //     // Buscar dados da obra
    //     $obraStmt = Conexao::Obtem()->prepare("SELECT nome_obra, tipo_registro_obra FROM obra WHERE codigo_obra = :codigo_obra");
    //     $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //     $obraStmt->execute();
    //     $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

    //     if (!$obra) {
    //         throw new Exception("Obra não encontrada.");
    //     }

    //     // Consulta SQL da Curva ABC
    //     $sql = "WITH RECURSIVE composicoes_servico AS (
    //     SELECT 
    //         o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
    //         o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
    //         1 AS nivel
    //     FROM orcamento_reserva o
    //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    //     " . ($nomeUnidade ? "AND o.nome_unidade_construtiva_orcamento_reserva LIKE :nome_unidade" : "") . "
    //     UNION ALL
    //     SELECT 
    //         c.codigo_composicao_servicos AS codigo_servico,
    //         cs.qtd_orcada * c.quantidade_composicao AS qtd_orcada,
    //         cs.nivel + 1
    //     FROM composicao c
    //     INNER JOIN composicoes_servico cs ON cs.codigo_servico = c.codigo_servicos
    //     WHERE c.codigo_composicao_servicos IS NOT NULL
    // ),
    // insumos_detalhados AS (
    //     SELECT 
    //         i.codigo_insumo,
    //         i.descricao_insumo AS descricao,
    //         i.sigla_unidade_medida_insumo AS unidade,
    //         i.preco_insumo AS preco_unitario,
    //         SUM(cs.qtd_orcada * c.quantidade_composicao) AS quantidade,
    //         SUM(cs.qtd_orcada * c.quantidade_composicao * i.preco_insumo) AS total
    //     FROM composicoes_servico cs
    //     INNER JOIN composicao c ON c.codigo_servicos = cs.codigo_servico
    //     INNER JOIN insumos i ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    //     WHERE c.codigo_composicao_insumos IS NOT NULL
    //     GROUP BY i.codigo_insumo
    // ),
    // total_geral AS (
    //     SELECT SUM(total) AS valor_total FROM insumos_detalhados
    // )
    // SELECT 
    //     id.codigo_insumo AS codigo,
    //     id.descricao,
    //     id.unidade,
    //     id.quantidade,
    //     id.preco_unitario,
    //     id.total,
    //     ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
    // FROM insumos_detalhados id, total_geral tg
    // ORDER BY id.total DESC";

    //     $stmt = Conexao::Obtem()->prepare($sql);
    //     $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //     if ($nomeUnidade) {
    //         $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //     }
    //     $stmt->execute();
    //     $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     // Calcular acumulado
    //     $acumulado = 0;
    //     foreach ($dados as &$linha) {
    //         $acumulado += $linha['percentual'];
    //         $linha['acumulado'] = round($acumulado, 2);
    //     }

    //     // Criar planilha
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $sheet->setTitle('Curva ABC');

    //     // Inserir logo no topo
    //     $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg'); // ajuste se necessário
    //     if ($logoPath && file_exists($logoPath)) {
    //         $drawing = new Drawing();
    //         $drawing->setName('Logo');
    //         $drawing->setDescription('Logo da Empresa');
    //         $drawing->setPath($logoPath);
    //         $drawing->setHeight(60);
    //         $drawing->setCoordinates('A1');
    //         $drawing->setWorksheet($sheet);
    //     }

    //     // Estilos
    //     $styleHeader = [
    //         'font' => ['bold' => true],
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    //         'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']]
    //     ];

    //     $styleTableHeader = [
    //         'font' => ['bold' => true],
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    //         'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //         'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0F0F0']]
    //     ];

    //     $styleTableBody = [
    //         'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    //         'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    //     ];

    //     $row = 6;

    //     // Título
    //     $sheet->setCellValue("A{$row}", "Curva ABC de Insumos");
    //     $sheet->mergeCells("A{$row}:H{$row}");
    //     $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(14);
    //     $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $row++;

    //     // Informações da obra
    //     $sheet->setCellValue("A{$row}", "Nome da Obra:");
    //     $sheet->setCellValue("B{$row}", $obra['nome_obra']);
    //     $sheet->getStyle("A{$row}:B{$row}")->applyFromArray($styleHeader);
    //     $row++;

    //     $sheet->setCellValue("A{$row}", "Tipo da Obra:");
    //     $sheet->setCellValue("B{$row}", $obra['tipo_registro_obra']);
    //     $sheet->getStyle("A{$row}:B{$row}")->applyFromArray($styleHeader);
    //     $row += 2;

    //     // Cabeçalhos
    //     $headers = ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unitário (R$)', 'Preço Total (R$)', '% Parcial', '% Acumulado'];
    //     foreach ($headers as $colIndex => $header) {
    //         $cell = chr(65 + $colIndex) . $row;
    //         $sheet->setCellValue($cell, $header);
    //     }
    //     $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableHeader);
    //     $row++;

    //     // Dados
    //     foreach ($dados as $linha) {
    //         $sheet->setCellValue("A{$row}", $linha['codigo']);
    //         $sheet->setCellValue("B{$row}", $linha['descricao']);
    //         $sheet->setCellValue("C{$row}", $linha['unidade']);
    //         $sheet->setCellValue("D{$row}", number_format($linha['quantidade'], 2, ',', '.'));
    //         $sheet->setCellValue("E{$row}", number_format($linha['preco_unitario'], 2, ',', '.'));
    //         $sheet->setCellValue("F{$row}", number_format($linha['total'], 2, ',', '.'));
    //         $sheet->setCellValue("G{$row}", number_format($linha['percentual'], 2, ',', '.') . '%');
    //         $sheet->setCellValue("H{$row}", number_format($linha['acumulado'], 2, ',', '.') . '%');

    //         $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableBody);
    //         $row++;
    //     }

    //     // Autoajuste de colunas
    //     foreach (range('A', 'H') as $col) {
    //         $sheet->getColumnDimension($col)->setAutoSize(true);
    //     }

    //     // Exportar
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment;filename="curva_abc_insumos.xlsx"');
    //     header('Cache-Control: max-age=0');

    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save('php://output');
    //     exit;
    // }

    // public function gerar_relatori_curva_abc_insumos_excel()
    // {
    //     $codigoObra = $this->getCodigo_Obra();
    //     $nomeUnidade = $this->getNome_Unidade_Construtiva();

    //     if (!$codigoObra) {
    //         throw new Exception("O código da obra é obrigatório.");
    //     }

    //     // Buscar dados da obra
    //     $obraStmt = Conexao::Obtem()->prepare("
    //     SELECT nome_obra, tipo_registro_obra 
    //     FROM obra 
    //     WHERE codigo_obra = :codigo_obra
    // ");
    //     $obraStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //     $obraStmt->execute();
    //     $obra = $obraStmt->fetch(PDO::FETCH_ASSOC);

    //     if (!$obra) {
    //         throw new Exception("Obra não encontrada.");
    //     }

    //     /*
    //  * ===================================================================
    //  * SE NENHUMA UNIDADE FOI SELECIONADA → LISTA TODAS AS UNIDADES
    //  * ===================================================================
    //  */
    //     if (!$nomeUnidade) {
    //         $uniStmt = Conexao::Obtem()->prepare("
    //         SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento_reserva) AS unidade
    //         FROM orcamento_reserva
    //         WHERE codigo_obra_orcamento_reserva = :codigo_obra
    //           AND nome_unidade_construtiva_orcamento_reserva IS NOT NULL
    //           AND nome_unidade_construtiva_orcamento_reserva <> ''
    //     ");
    //         $uniStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         $uniStmt->execute();
    //         $unidades = $uniStmt->fetchAll(PDO::FETCH_COLUMN);
    //     } else {
    //         $unidades = [$nomeUnidade];
    //     }

    //     // Criar planilha
    //     $spreadsheet = new Spreadsheet();

    //     $sheetIndex = 0;

    //     foreach ($unidades as $unidadeAtual) {

    //         if ($sheetIndex == 0) {
    //             $sheet = $spreadsheet->getActiveSheet();
    //         } else {
    //             $sheet = $spreadsheet->createSheet();
    //         }

    //         $sheet->setTitle(substr($unidadeAtual, 0, 25));

    //         /*
    //      * ======================
    //      * SQL IDÊNTICO AO DO PDF
    //      * ======================
    //      */
    //         $sql = "
    //         WITH RECURSIVE composicoes_servico AS (
    //             SELECT 
    //                 o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
    //                 o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
    //                 1 AS nivel
    //             FROM orcamento_reserva o
    //             WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    //               AND o.codigo_servicos_composicao_orcamento_reserva IS NOT NULL
    //               AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
    //         ),
    //         composicoes_expandida AS (
    //             SELECT * FROM composicoes_servico

    //             UNION ALL

    //             SELECT 
    //                 c.codigo_composicao_servicos_reserva AS codigo_servico,
    //                 (cs.qtd_orcada * c.quantidade_composicao_reserva) AS qtd_orcada,
    //                 cs.nivel + 1
    //             FROM composicoes_expandida cs
    //             INNER JOIN composicao_reserva c
    //                 ON cs.codigo_servico = c.codigo_servicos_reserva
    //         ),
    //         insumos_detalhados AS (
    //             SELECT
    //                 i.codigo_insumo_reserva AS codigo_insumo,
    //                 i.descricao_insumo_reserva AS descricao,
    //                 i.sigla_unidade_medida_insumo_reserva AS unidade,
    //                 i.preco_insumo_reserva AS preco_unitario,
    //                 SUM(ce.qtd_orcada * c.quantidade_composicao_reserva) AS quantidade,
    //                 SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) AS total
    //             FROM composicoes_expandida ce
    //             INNER JOIN composicao_reserva c
    //                 ON ce.codigo_servico = c.codigo_servicos_reserva
    //             INNER JOIN insumos_reserva i
    //                 ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
    //             GROUP BY 
    //                 i.codigo_insumo_reserva,
    //                 i.descricao_insumo_reserva,
    //                 i.sigla_unidade_medida_insumo_reserva,
    //                 i.preco_insumo_reserva
    //             HAVING SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) > 0
    //         ),
    //         total_geral AS (
    //             SELECT SUM(total) AS valor_total FROM insumos_detalhados
    //         )

    //         SELECT 
    //             id.codigo_insumo AS codigo,
    //             id.descricao,
    //             id.unidade,
    //             id.quantidade,
    //             id.preco_unitario,
    //             id.total,
    //             ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
    //         FROM insumos_detalhados id
    //         CROSS JOIN total_geral tg
    //         ORDER BY id.total DESC
    //     ";

    //         $stmt = Conexao::Obtem()->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         $stmt->bindValue(':nome_unidade', "%$unidadeAtual%", PDO::PARAM_STR);
    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         /*
    //      * ======================
    //      * Percentual acumulado
    //      * ======================
    //      */
    //         $acumulado = 0;
    //         foreach ($dados as &$linha) {
    //             $acumulado += $linha['percentual'];
    //             $linha['acumulado'] = round($acumulado, 2);
    //         }

    //         /*
    //      * ======================
    //      * CABEÇALHO E DADOS
    //      * ======================
    //      */
    //         $row = 1;

    //         $sheet->setCellValue("A{$row}", "Curva ABC - Unidade: $unidadeAtual");
    //         $sheet->mergeCells("A{$row}:H{$row}");
    //         $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(14);
    //         $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal('center');
    //         $row += 2;

    //         // Cabeçalhos
    //         $headers = ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unitário', 'Total', '% Parcial', '% Acumulado'];
    //         foreach ($headers as $colIndex => $header) {
    //             $sheet->setCellValue(chr(65 + $colIndex) . $row, $header);
    //         }
    //         $row++;

    //         // Dados
    //         foreach ($dados as $linha) {
    //             $sheet->setCellValue("A{$row}", $linha['codigo']);
    //             $sheet->setCellValue("B{$row}", $linha['descricao']);
    //             $sheet->setCellValue("C{$row}", $linha['unidade']);
    //             $sheet->setCellValue("D{$row}", $linha['quantidade']);
    //             $sheet->setCellValue("E{$row}", $linha['preco_unitario']);
    //             $sheet->setCellValue("F{$row}", $linha['total']);
    //             $sheet->setCellValue("G{$row}", $linha['percentual'] . '%');
    //             $sheet->setCellValue("H{$row}", $linha['acumulado'] . '%');
    //             $row++;
    //         }

    //         foreach (range('A', 'H') as $col) {
    //             $sheet->getColumnDimension($col)->setAutoSize(true);
    //         }

    //         $sheetIndex++;
    //     }

    //     // Saída
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment;filename="curva_abc_insumos.xlsx"');
    //     header('Cache-Control: max-age=0');

    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save('php://output');
    //     exit;
    // }

    public function gerar_relatori_curva_abc_insumos_excel()
    {
        $codigoObra = $this->getCodigo_Obra();
        $nomeUnidade = $this->getNome_Unidade_Construtiva();

        if (!$codigoObra) {
            throw new Exception("O código da obra é obrigatório.");
        }

        // Buscar dados da obra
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

        /*
     * =========================================
     * SE NÃO ESCOLHER UNIDADE → BUSCA TODAS
     * =========================================
     */
        if (!$nomeUnidade) {
            //     $uniStmt = Conexao::Obtem()->prepare("
            //     SELECT DISTINCT TRIM(nome_unidade_construtiva_orcamento_reserva) AS unidade
            //     FROM orcamento_reserva
            //     WHERE codigo_obra_orcamento_reserva = :codigo_obra
            //       AND nome_unidade_construtiva_orcamento_reserva IS NOT NULL
            //       AND nome_unidade_construtiva_orcamento_reserva <> ''
            // ");
            $uniStmt = Conexao::Obtem()->prepare("SELECT DISTINCT
    TRIM(nome_unidade_construtiva_orcamento) AS unidade
FROM orcamento
WHERE codigo_obra = :codigo_obra
  AND nome_unidade_construtiva_orcamento IS NOT NULL
  AND nome_unidade_construtiva_orcamento <> ''

            ");
            $uniStmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
            $uniStmt->execute();
            $unidades = $uniStmt->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $unidades = [$nomeUnidade];
        }

        // Criar planilha
        $spreadsheet = new Spreadsheet();
        $sheetIndex = 0;

        foreach ($unidades as $unidadeAtual) {

            if ($sheetIndex == 0) {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = $spreadsheet->createSheet();
            }

            $sheet->setTitle(substr($unidadeAtual, 0, 25));

            /*
         * ============================================
         * SQL — IGUAL AO PDF (SEM DUPLICAÇÕES)
         * ============================================
         */
            //     $sql = "
            //     WITH RECURSIVE composicoes_servico AS (
            //         SELECT 
            //             o.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            //             o.quantidade_orcada_orcamento_reserva AS qtd_orcada,
            //             1 AS nivel
            //         FROM orcamento_reserva o
            //         WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
            //           AND o.codigo_servicos_composicao_orcamento_reserva IS NOT NULL
            //           AND TRIM(o.nome_unidade_construtiva_orcamento_reserva) LIKE TRIM(:nome_unidade)
            //     ),
            //     composicoes_expandida AS (
            //         SELECT * FROM composicoes_servico

            //         UNION ALL

            //         SELECT 
            //             c.codigo_composicao_servicos_reserva AS codigo_servico,
            //             (cs.qtd_orcada * c.quantidade_composicao_reserva) AS qtd_orcada,
            //             cs.nivel + 1
            //         FROM composicoes_expandida cs
            //         INNER JOIN composicao_reserva c
            //             ON cs.codigo_servico = c.codigo_servicos_reserva
            //     ),
            //     insumos_detalhados AS (
            //         SELECT
            //             i.codigo_insumo_reserva AS codigo_insumo,
            //             i.descricao_insumo_reserva AS descricao,
            //             i.sigla_unidade_medida_insumo_reserva AS unidade,
            //             i.preco_insumo_reserva AS preco_unitario,
            //             SUM(ce.qtd_orcada * c.quantidade_composicao_reserva) AS quantidade,
            //             SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) AS total
            //         FROM composicoes_expandida ce
            //         INNER JOIN composicao_reserva c
            //             ON ce.codigo_servico = c.codigo_servicos_reserva
            //         INNER JOIN insumos_reserva i
            //             ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
            //         GROUP BY 
            //             i.codigo_insumo_reserva,
            //             i.descricao_insumo_reserva,
            //             i.sigla_unidade_medida_insumo_reserva,
            //             i.preco_insumo_reserva
            //         HAVING SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) > 0
            //     ),
            //     total_geral AS (
            //         SELECT SUM(total) AS valor_total FROM insumos_detalhados
            //     )
            //     SELECT 
            //         id.codigo_insumo AS codigo,
            //         id.descricao,
            //         id.unidade,
            //         id.quantidade,
            //         id.preco_unitario,
            //         id.total,
            //         ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
            //     FROM insumos_detalhados id
            //     CROSS JOIN total_geral tg
            //     ORDER BY id.total DESC
            // ";

            //             $sql = "
            // WITH RECURSIVE composicoes_servico AS (
            //     SELECT 
            //         o.codigo_servicos_composicao_orcamento AS codigo_servico,
            //         o.quantidade_orcada_orcamento AS qtd_orcada,
            //         1 AS nivel
            //     FROM orcamento o
            //     WHERE o.codigo_obra = :codigo_obra
            //       AND o.codigo_servicos_composicao_orcamento IS NOT NULL
            //       AND TRIM(o.nome_unidade_construtiva_orcamento) LIKE TRIM(:nome_unidade)
            // ),

            // composicoes_expandida AS (
            //     SELECT * FROM composicoes_servico

            //     UNION ALL

            //     SELECT 
            //         c.codigo_composicao_servicos_reserva AS codigo_servico,
            //         (cs.qtd_orcada * c.quantidade_composicao_reserva) AS qtd_orcada,
            //         cs.nivel + 1
            //     FROM composicoes_expandida cs
            //     INNER JOIN composicao_reserva c
            //         ON cs.codigo_servico = c.codigo_servicos_reserva
            // ),

            // insumos_detalhados AS (
            //     SELECT
            //         i.codigo_insumo_reserva AS codigo_insumo,
            //         i.descricao_insumo_reserva AS descricao,
            //         i.sigla_unidade_medida_insumo_reserva AS unidade,
            //         i.preco_insumo_reserva AS preco_unitario,
            //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva) AS quantidade,
            //         SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) AS total
            //     FROM composicoes_expandida ce
            //     INNER JOIN composicao_reserva c
            //         ON ce.codigo_servico = c.codigo_servicos_reserva
            //     INNER JOIN insumos_reserva i
            //         ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
            //     GROUP BY 
            //         i.codigo_insumo_reserva,
            //         i.descricao_insumo_reserva,
            //         i.sigla_unidade_medida_insumo_reserva,
            //         i.preco_insumo_reserva
            //     HAVING SUM(ce.qtd_orcada * c.quantidade_composicao_reserva * i.preco_insumo_reserva) > 0
            // ),

            // total_geral AS (
            //     SELECT SUM(total) AS valor_total FROM insumos_detalhados
            // )

            // SELECT 
            //     id.codigo_insumo AS codigo,
            //     id.descricao,
            //     id.unidade,
            //     id.quantidade,
            //     id.preco_unitario,
            //     id.total,
            //     ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
            // FROM insumos_detalhados id
            // CROSS JOIN total_geral tg
            // ORDER BY id.total DESC
            // ";

            $sql = "
WITH RECURSIVE composicoes_servico AS (
    SELECT 
        o.codigo_servicos_composicao_orcamento AS codigo_servico,
        o.quantidade_orcada_orcamento AS qtd_orcada,
        1 AS nivel
    FROM orcamento o
    WHERE o.codigo_obra = :codigo_obra
      AND o.codigo_servicos_composicao_orcamento IS NOT NULL
      AND TRIM(o.nome_unidade_construtiva_orcamento) LIKE TRIM(:nome_unidade)
),

composicoes_expandida AS (
    SELECT * FROM composicoes_servico

    UNION ALL

    SELECT 
        c.codigo_composicao_servicos AS codigo_servico,
        (cs.qtd_orcada * c.quantidade_composicao) AS qtd_orcada,
        cs.nivel + 1
    FROM composicoes_expandida cs
    INNER JOIN composicao c
        ON cs.codigo_servico = c.codigo_servicos
),

insumos_detalhados AS (
    SELECT
        i.codigo_insumo AS codigo_insumo,
        i.descricao_insumo AS descricao,
        i.sigla_unidade_medida_insumo AS unidade,
        i.preco_insumo AS preco_unitario,
        SUM(ce.qtd_orcada * c.quantidade_composicao) AS quantidade,
        SUM(ce.qtd_orcada * c.quantidade_composicao * i.preco_insumo) AS total
    FROM composicoes_expandida ce
    INNER JOIN composicao c
        ON ce.codigo_servico = c.codigo_servicos
    INNER JOIN insumos i
        ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    GROUP BY 
        i.codigo_insumo,
        i.descricao_insumo,
        i.sigla_unidade_medida_insumo,
        i.preco_insumo
    HAVING SUM(ce.qtd_orcada * c.quantidade_composicao * i.preco_insumo) > 0
),

total_geral AS (
    SELECT SUM(total) AS valor_total FROM insumos_detalhados
)

SELECT 
    id.codigo_insumo AS codigo,
    id.descricao,
    id.unidade,
    id.quantidade,
    id.preco_unitario,
    id.total,
    ROUND((id.total / tg.valor_total) * 100, 2) AS percentual
FROM insumos_detalhados id
CROSS JOIN total_geral tg
ORDER BY id.total DESC
";



            $stmt = Conexao::Obtem()->prepare($sql);
            $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
            $stmt->bindValue(':nome_unidade', "%$unidadeAtual%", PDO::PARAM_STR);
            $stmt->execute();
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            /*
         * ==========
         * ACUMULADO
         * ==========
         */
            $acumulado = 0;
            foreach ($dados as &$linha) {
                $acumulado += $linha['percentual'];
                $linha['acumulado'] = round($acumulado, 2);
            }

            /*
         * ============================
         * FORMATAÇÃO ORIGINAL
         * ============================
         */

            // LOGO
            $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
            if ($logoPath && file_exists($logoPath)) {
                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Logo da Empresa');
                $drawing->setPath($logoPath);
                $drawing->setHeight(60);
                $drawing->setCoordinates('A1');
                $drawing->setWorksheet($sheet);
            }

            // ESTILOS
            $styleHeader = [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']]
            ];

            $styleTableHeader = [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0F0F0']]
            ];

            $styleTableBody = [
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ];

            $row = 6;

            /*
         * TITULO
         */
            $sheet->setCellValue("A{$row}", "Curva ABC de Insumos - Unidade: $unidadeAtual");
            $sheet->mergeCells("A{$row}:H{$row}");
            $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;

            /*
         * INFO DA OBRA
         */
            $sheet->setCellValue("A{$row}", "Nome da Obra:");
            $sheet->setCellValue("B{$row}", $obra['nome_obra']);
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray($styleHeader);
            $row++;

            $sheet->setCellValue("A{$row}", "Tipo da Obra:");
            $sheet->setCellValue("B{$row}", $obra['tipo_registro_obra']);
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray($styleHeader);
            $row += 2;

            /*
         * CABEÇALHO DA TABELA
         */
            $headers = ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unitário (R$)', 'Preço Total (R$)', '% Parcial', '% Acumulado'];
            foreach ($headers as $colIndex => $header) {
                $cell = chr(65 + $colIndex) . $row;
                $sheet->setCellValue($cell, $header);
            }
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableHeader);
            $row++;

            /*
         * DADOS DA TABELа
         */
            foreach ($dados as $linha) {
                $sheet->setCellValue("A{$row}", $linha['codigo']);
                $sheet->setCellValue("B{$row}", $linha['descricao']);
                $sheet->setCellValue("C{$row}", $linha['unidade']);
                $sheet->setCellValue("D{$row}", number_format($linha['quantidade'], 2, ',', '.'));
                $sheet->setCellValue("E{$row}", number_format($linha['preco_unitario'], 2, ',', '.'));
                $sheet->setCellValue("F{$row}", number_format($linha['total'], 2, ',', '.'));
                $sheet->setCellValue("G{$row}", number_format($linha['percentual'], 2, ',', '.') . '%');
                $sheet->setCellValue("H{$row}", number_format($linha['acumulado'], 2, ',', '.') . '%');

                $sheet->getStyle("A{$row}:H{$row}")->applyFromArray($styleTableBody);
                $row++;
            }

            // Ajuste automático
            foreach (range('A', 'H') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheetIndex++;
        }

        // Exportar
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="curva_abc_insumos.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
