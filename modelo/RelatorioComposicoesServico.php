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

class RelatorioComposicoesServico
{
    private $codigo_obra;
    private $nome_unidade_construtiva;
    private $codigo_servico;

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

    public function setCodigo_Servico($codigo_servico)
    {
        $this->codigo_servico = $codigo_servico;
    }

    public function getCodigo_Servico()
    {
        return $this->codigo_servico;
    }

    //     public function gerar_relatorio_composicoes_servicos_obra()
    //     {
    //         $codigoObra = trim($this->getCodigo_Obra());
    //         $nomeUnidade = trim($this->getNome_Unidade_Construtiva());
    //         $codigoServico = trim($this->getCodigo_Servico());

    //         if (!$codigoObra) {
    //             throw new Exception("Código da obra obrigatório.");
    //         }

    //         if ($nomeUnidade === 'undefined' || $nomeUnidade === 'null') {
    //             $nomeUnidade = '';
    //         }
    //         if ($codigoServico === 'undefined' || $codigoServico === 'null') {
    //             $codigoServico = '';
    //         }

    //         $pdo = Conexao::Obtem();

    //         //     $whereExtras = '';
    //         //     if (!empty($nomeUnidade)) {
    //         //         $whereExtras .= " AND o.nome_unidade_construtiva_orcamento_reserva LIKE :nome_unidade";
    //         //     }
    //         //     if (!empty($codigoServico)) {
    //         //         $whereExtras .= " AND o.codigo_servicos_composicao_orcamento_reserva = :codigo_servico";
    //         //     }

    //         //     // SQL sem GROUP BY para pegar todos os registros e depois agrupar no PHP
    //         //     $sql = "
    //         //     SELECT 
    //         //         o.referencia_orcamento_reserva AS referencia,
    //         //         o.descricao_orcamento_reserva AS descricao_orcamento,
    //         //         o.quantidade_orcada_orcamento_reserva AS quantidade_composicao,
    //         //         o.unidade_orcamento_reserva AS unidade_composicao,
    //         //         o.preco_unitario_orcamento_reserva AS preco_unitario_composicao,
    //         //         o.preco_total_orcamento_reserva AS preco_total_composicao,
    //         //         i.tipo_do_insumo AS tipo,
    //         //         i.codigo_insumos_formulario AS codigo,
    //         //         i.descricao_insumo AS descricao_insumo,
    //         //         i.sigla_unidade_medida_insumo AS unidade
    //         //     FROM orcamento_reserva o
    //         //     INNER JOIN composicao c ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento_reserva
    //         //     INNER JOIN insumos i ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    //         //     WHERE o.codigo_obra_orcamento_reserva = :codigo_obra
    //         //       AND LENGTH(o.referencia_orcamento_reserva) = 14
    //         //       $whereExtras
    //         //     ORDER BY o.referencia_orcamento_reserva, i.tipo_do_insumo
    //         // ";

    //         //     $stmt = $pdo->prepare($sql);
    //         //     $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         //     if (!empty($nomeUnidade)) {
    //         //         $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         //     }
    //         //     if (!empty($codigoServico)) {
    //         //         $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
    //         //     }

    //         //     $stmt->execute();
    //         //     $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         $whereExtras = '';
    //         if (!empty($nomeUnidade)) {
    //             $whereExtras .= " AND o.nome_unidade_construtiva_orcamento LIKE :nome_unidade";
    //         }
    //         if (!empty($codigoServico)) {
    //             $whereExtras .= " AND o.codigo_servicos_composicao_orcamento = :codigo_servico";
    //         }

    //         // SQL sem GROUP BY para pegar todos os registros e depois agrupar no PHP
    //         $sql = "
    //     SELECT 
    //         o.referencia_orcamento AS referencia,
    //         o.descricao_orcamento AS descricao_orcamento,
    //         o.quantidade_orcada_orcamento AS quantidade_composicao,
    //         o.unidade_orcamento AS unidade_composicao,
    //         o.preco_unitario_orcamento AS preco_unitario_composicao,
    //         o.preco_total_orcamento AS preco_total_composicao,
    //         i.tipo_do_insumo AS tipo,
    //         i.codigo_insumos_formulario AS codigo,
    //         i.descricao_insumo AS descricao_insumo,
    //         i.sigla_unidade_medida_insumo AS unidade
    //     FROM orcamento o
    //     INNER JOIN composicao c ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
    //     INNER JOIN insumos i ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    //     WHERE o.codigo_obra = :codigo_obra
    //       AND LENGTH(o.referencia_orcamento) = 14
    //       $whereExtras
    //     ORDER BY o.referencia_orcamento, i.tipo_do_insumo
    // ";

    //         $stmt = $pdo->prepare($sql);
    //         $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //         if (!empty($nomeUnidade)) {
    //             $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //         }
    //         if (!empty($codigoServico)) {
    //             $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
    //         }

    //         $stmt->execute();
    //         $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);


    //         if (!$dados) {
    //             throw new Exception("Nenhum dado encontrado.");
    //         }

    //         $etapas = [];

    //         foreach ($dados as $item) {
    //             $refServico = $item['referencia'];
    //             $refSubetapa = substr($refServico, 0, 10);
    //             $refEtapa = substr($refServico, 0, 6);

    //             if (!isset($etapas[$refEtapa])) {
    //                 $stmtEtapa = $pdo->prepare("SELECT descricao_orcamento_reserva FROM orcamento_reserva WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 6 LIMIT 1");
    //                 $stmtEtapa->bindValue(':ref', $refEtapa);
    //                 $stmtEtapa->execute();
    //                 $descEtapa = $stmtEtapa->fetchColumn() ?: 'Etapa sem descrição';
    //                 $etapas[$refEtapa] = [
    //                     'descricao' => $descEtapa,
    //                     'subetapas' => []
    //                 ];
    //             }

    //             if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa])) {
    //                 $stmtSub = $pdo->prepare("SELECT descricao_orcamento_reserva FROM orcamento_reserva WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 10 LIMIT 1");
    //                 $stmtSub->bindValue(':ref', $refSubetapa);
    //                 $stmtSub->execute();
    //                 $descSub = $stmtSub->fetchColumn() ?: 'Subetapa sem descrição';
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa] = [
    //                     'descricao' => $descSub,
    //                     'composicoes' => []
    //                 ];
    //             }

    //             $tipoRaw = $item['tipo'] ?? 'nao_definido';
    //             switch ($tipoRaw) {
    //                 case 'mao_de_obra':
    //                     $tipo = 'Mão de Obra';
    //                     break;
    //                 case 'material':
    //                     $tipo = 'Materiais';
    //                     break;
    //                 case 'equipamento_de_obra':
    //                     $tipo = 'Equipamentos de Obra';
    //                     break;
    //                 case 'verba':
    //                     $tipo = 'Verbas';
    //                     break;
    //                 default:
    //                     $tipo = 'Outros';
    //             }

    //             if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico])) {
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico] = [
    //                     'descricao' => $item['descricao_orcamento'] ?? '',
    //                     'quantidade' => 0, // somaremos abaixo
    //                     'unidade' => $item['unidade_composicao'],
    //                     'preco_unitario' => 0, // pode não ser fixo para somar, ignorar para agora
    //                     'preco_total' => 0,    // somar total
    //                     'itens' => [],
    //                     'totais_tipo' => [],
    //                 ];
    //             }

    //             // Agrupar itens por código para evitar duplicidade
    //             $codigoInsumo = $item['codigo'];

    //             // Se já existe o insumo no grupo, soma quantidade e total, senão cria
    //             if (isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo])) {
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo]['quantidade'] += $item['quantidade_composicao'];
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo]['total_insumo'] += $item['preco_total_composicao'];
    //             } else {
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo] = [
    //                     'codigo' => $codigoInsumo,
    //                     'descricao' => $item['descricao_insumo'],
    //                     'unidade' => $item['unidade'],
    //                     'quantidade' => $item['quantidade_composicao'],
    //                     'preco_unitario' => $item['preco_unitario_composicao'],
    //                     'total_insumo' => $item['preco_total_composicao'],
    //                 ];
    //             }

    //             // Atualiza totais do serviço por tipo
    //             if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo])) {
    //                 $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo] = 0;
    //             }
    //             $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo] += $item['preco_total_composicao'];

    //             // Soma quantidade total para o serviço (opcional, se fizer sentido)
    //             $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['quantidade'] += $item['quantidade_composicao'];
    //             // Soma preço total total do serviço
    //             $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['preco_total'] += $item['preco_total_composicao'];
    //         }

    //         $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
    //         $logoBase64 = base64_encode(file_get_contents($logoPath));
    //         $logoDataUri = 'data:image/jpeg;base64,' . $logoBase64;

    //         $html = "
    //     <style>
    //         body { font-family: Arial, sans-serif; font-size: 11px; }
    //         table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    //         th, td { border: 1px solid #000; padding: 4px; text-align: right; }
    //         th { background-color: #eee; font-weight: bold; }
    //         td.desc, th.desc { text-align: left; }
    //         th.group-header { text-align: center; background-color: #ccc; font-weight: bold; }
    //         h2, h3, h4 { margin: 5px 0; font-weight: bold; }
    //         .highlight-row { background-color: #ccc; font-weight: bold; }
    //     </style>
    //     <table>
    //         <tr>
    //             <td style='width: 150px;'><img src='$logoDataUri' alt='Logo' width='140'></td>
    //             <td style='text-align: center; font-size: 20px; font-weight: bold;'>Composições de Serviços da Obra</td>
    //         </tr>
    //     </table>
    //     <table>
    //         <tr>
    //             <td class='desc'><strong>Obra:</strong> {$codigoObra}</td>
    //             <td class='desc'><strong>Unidade:</strong> " . ($nomeUnidade ?: 'Todas') . "</td>
    //             <td class='desc'><strong>Serviço:</strong> " . ($codigoServico ?: 'Todos') . "</td>
    //         </tr>
    //     </table>
    //     ";

    //         foreach ($etapas as $refEtapa => $etapa) {
    //             foreach ($etapa['subetapas'] as $refSubetapa => $subetapa) {
    //                 foreach ($subetapa['composicoes'] as $refComp => $comp) {
    //                     $html .= "
    //                 <table style='width:100%; border-collapse: collapse;'>
    //                     <tr style='background:#d9d9d9; font-weight: bold;'>
    //                         <td colspan='9' style='text-align:left; border:1px solid #000;'>Etapa: $refEtapa - {$etapa['descricao']}</td>
    //                     </tr>
    //                     <tr style='background:#d9d9d9; font-weight: bold;'>
    //                         <td colspan='9' style='text-align:left; border:1px solid #000;'>Subetapa: $refSubetapa - {$subetapa['descricao']}</td>
    //                     </tr>
    //                     <tr style='background:#d9d9d9; font-weight: bold;'>
    //                         <td colspan='9' style='text-align:left; border:1px solid #000;'>Serviço: $refComp - {$comp['descricao']}</td>
    //                     </tr>
    //                     <tr>
    //                         <th colspan='5'></th>
    //                         <th colspan='4' class='group-header'>Preço Total por Grupo</th>
    //                     </tr>
    //                     <tr>
    //                         <th class='desc'>Código</th>
    //                         <th class='desc'>Descrição</th>
    //                         <th>Unidade</th>
    //                         <th>Quantidade</th>
    //                         <th>Preço Unit.</th>
    //                         <th>Mão de Obra</th>
    //                         <th>Materiais</th>
    //                         <th>Equipamentos de Obra</th>
    //                         <th>Verbas</th>
    //                     </tr>";

    //                     $totaisTipo = ['Mão de Obra' => 0, 'Materiais' => 0, 'Equipamentos de Obra' => 0, 'Verbas' => 0];

    //                     foreach ($comp['itens'] as $tipo => $itens) {
    //                         foreach ($itens as $item) {
    //                             $valor = $item['total_insumo'];
    //                             $mao = ($tipo === 'Mão de Obra') ? $valor : 0;
    //                             $mat = ($tipo === 'Materiais') ? $valor : 0;
    //                             $equip = ($tipo === 'Equipamentos de Obra') ? $valor : 0;
    //                             $verba = ($tipo === 'Verbas') ? $valor : 0;

    //                             $totaisTipo['Mão de Obra'] += $mao;
    //                             $totaisTipo['Materiais'] += $mat;
    //                             $totaisTipo['Equipamentos de Obra'] += $equip;
    //                             $totaisTipo['Verbas'] += $verba;

    //                             $html .= "<tr>
    //                             <td class='desc'>{$item['codigo']}</td>
    //                             <td class='desc'>{$item['descricao']}</td>
    //                             <td>{$item['unidade']}</td>
    //                             <td>" . number_format($item['quantidade'], 4, ',', '.') . "</td>
    //                             <td>" . number_format($item['preco_unitario'], 4, ',', '.') . "</td>
    //                             <td>" . ($mao > 0 ? 'R$ ' . number_format($mao, 2, ',', '.') : '-') . "</td>
    //                             <td>" . ($mat > 0 ? 'R$ ' . number_format($mat, 2, ',', '.') : '-') . "</td>
    //                             <td>" . ($equip > 0 ? 'R$ ' . number_format($equip, 2, ',', '.') : '-') . "</td>
    //                             <td>" . ($verba > 0 ? 'R$ ' . number_format($verba, 2, ',', '.') : '-') . "</td>
    //                         </tr>";
    //                         }
    //                     }

    //                     $totalGeral = array_sum($totaisTipo);

    //                     $html .= "<tr style='font-weight:bold; background:#f2f2f2'>
    //                     <td colspan='5'>Total do Serviço:</td>
    //                     <td>" . number_format($totaisTipo['Mão de Obra'], 2, ',', '.') . "</td>
    //                     <td>" . number_format($totaisTipo['Materiais'], 2, ',', '.') . "</td>
    //                     <td>" . number_format($totaisTipo['Equipamentos de Obra'], 2, ',', '.') . "</td>
    //                     <td>" . number_format($totaisTipo['Verbas'], 2, ',', '.') . "</td>
    //                 </tr>";

    //                     $html .= "<tr style='font-weight:bold; background:#d9edf7'>
    //                     <td colspan='5'>Percentual por grupo:</td>
    //                     <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Mão de Obra'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
    //                     <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Materiais'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
    //                     <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Equipamentos de Obra'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
    //                     <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Verbas'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
    //                 </tr>
    //                 </table><br><br>";
    //                 }
    //             }
    //         }

    //         $options = new \Dompdf\Options();
    //         $options->set('defaultFont', 'Arial');
    //         $dompdf = new \Dompdf\Dompdf($options);
    //         $dompdf->loadHtml($html);
    //         $dompdf->setPaper('A4', 'portrait');
    //         $dompdf->render();
    //         $dompdf->stream("relatorio_composicoes_servicos_obra.pdf", ["Attachment" => false]);
    //     }

    public function gerar_relatorio_composicoes_servicos_obra()
    {
        $codigoObra = trim($this->getCodigo_Obra());
        $nomeUnidade = trim($this->getNome_Unidade_Construtiva());
        $codigoServico = trim($this->getCodigo_Servico());

        if (!$codigoObra) {
            throw new Exception("Código da obra obrigatório.");
        }

        if ($nomeUnidade === 'undefined' || $nomeUnidade === 'null') {
            $nomeUnidade = '';
        }
        if ($codigoServico === 'undefined' || $codigoServico === 'null') {
            $codigoServico = '';
        }

        $pdo = Conexao::Obtem();

        // ------------------------------------------------------
        // 1) Obter lista de unidades (quando não informado)
        // ------------------------------------------------------
        if (empty($nomeUnidade)) {
            //     $stmtU = $pdo->prepare("
            //     SELECT DISTINCT NULLIF(TRIM(nome_unidade_construtiva_orcamento), '') AS unidade
            //     FROM orcamento
            //     WHERE codigo_obra = :obra
            //     UNION
            //     SELECT DISTINCT NULLIF(TRIM(nome_unidade_construtiva_orcamento_reserva), '') AS unidade
            //     FROM orcamento_reserva
            //     WHERE codigo_obra_orcamento_reserva = :obra
            //     ORDER BY unidade
            // ");

            $stmtU = $pdo->prepare("
            SELECT DISTINCT NULLIF(TRIM(nome_unidade_construtiva_orcamento), '') AS unidade
FROM orcamento
WHERE codigo_obra = :obra
ORDER BY unidade

        ");

            $stmtU->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtU->execute();
            $listaUnidades = $stmtU->fetchAll(PDO::FETCH_COLUMN);

            // Normalizar: se existem valores vazios (NULL), substitui por marcador
            $listaFinal = [];
            foreach ($listaUnidades as $u) {
                if ($u === null || $u === '') {
                    $listaFinal[] = 'Sem unidade definida';
                } else {
                    $listaFinal[] = $u;
                }
            }

            // Se ainda vazio, inclui marcador único
            if (empty($listaFinal)) {
                $listaFinal = ['Sem unidade definida'];
            }

            $listaUnidades = array_values(array_unique($listaFinal));
        } else {
            $listaUnidades = [$nomeUnidade];
        }

        // ------------------------------------------------------
        // 2) Queries unificadas (aliases iguais para campos)
        // ------------------------------------------------------

        // -------------------------------------------------------------------------
        // Query para ORÇAMENTO normal (APENAS COMENTADO – NÃO SERÁ EXECUTADO)
        // -------------------------------------------------------------------------
        /*
$sqlOrcamento = "
    SELECT 
        o.referencia_orcamento AS referencia,
        o.descricao_orcamento AS descricao_orcamento,
        o.quantidade_orcada_orcamento AS quantidade_composicao,
        o.unidade_orcamento AS unidade_composicao,
        o.preco_unitario_orcamento AS preco_unitario_composicao,
        o.preco_total_orcamento AS preco_total_composicao,
        i.tipo_do_insumo AS tipo,
        i.codigo_insumos_formulario AS codigo,
        i.descricao_insumo AS descricao_insumo,
        i.sigla_unidade_medida_insumo AS unidade
    FROM orcamento o
    INNER JOIN composicao c ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
    INNER JOIN insumos i ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    WHERE o.codigo_obra = :obra
      AND LENGTH(o.referencia_orcamento) = 14
";
*/

        // -------------------------------------------------------------------------
        // Query para ORÇAMENTO_RESERVA (ATIVA / FUNCIONANDO)
        // -------------------------------------------------------------------------
        //         $sqlReserva = "
        //     SELECT 
        //         o.referencia_orcamento_reserva AS referencia,
        //         o.descricao_orcamento_reserva AS descricao_orcamento,
        //         o.quantidade_orcada_orcamento_reserva AS quantidade_composicao,
        //         o.unidade_orcamento_reserva AS unidade_composicao,
        //         o.preco_unitario_orcamento_reserva AS preco_unitario_composicao,
        //         o.preco_total_orcamento_reserva AS preco_total_composicao,
        //         i.tipo_insumo_reserva AS tipo,
        //         i.codigo_insumo_reserva_formulario AS codigo,
        //         i.descricao_insumo_reserva AS descricao_insumo,
        //         i.sigla_unidade_medida_insumo_reserva AS unidade
        //     FROM orcamento_reserva o
        //     INNER JOIN composicao_reserva c 
        //       ON c.codigo_servicos_reserva = o.codigo_servicos_composicao_orcamento_reserva
        //     INNER JOIN insumos_reserva i 
        //       ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
        //     WHERE o.codigo_obra_orcamento_reserva = :obra
        //       AND LENGTH(o.referencia_orcamento_reserva) = 14
        // ";

        $sqlReserva =
            "SELECT 
    o.referencia_orcamento AS referencia,
    o.descricao_orcamento AS descricao_orcamento,
    o.quantidade_orcada_orcamento AS quantidade_composicao,
    o.unidade_orcamento AS unidade_composicao,
    o.preco_unitario_orcamento AS preco_unitario_composicao,
    o.preco_total_orcamento AS preco_total_composicao,

    i.tipo_insumo AS tipo,
    i.codigo_insumos_formulario AS codigo,
    i.descricao_insumo AS descricao_insumo,
    i.sigla_unidade_medida_insumo AS unidade
FROM orcamento o
INNER JOIN composicao c
    ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
INNER JOIN insumos i
    ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
WHERE o.codigo_obra = :obra
  AND LENGTH(o.referencia_orcamento) = 14
";

        // -------------------------------------------------------------------------
        // 3) Buscar dados por unidade (AGORA SOMENTE RESERVA)
        // -------------------------------------------------------------------------
        $dadosPorUnidade = [];

        foreach ($listaUnidades as $unidadeAtual) {

            $dadosUnidade = [];

            // -----------------------------------------------------------------
            // ORÇAMENTO normal – BLOCO TOTALMENTE COMENTADO
            // -----------------------------------------------------------------
            /*
    $sql = $sqlOrcamento;
    if ($unidadeAtual === 'Sem unidade definida') {
        $sql .= " AND (o.nome_unidade_construtiva_orcamento IS NULL OR TRIM(o.nome_unidade_construtiva_orcamento) = '') ";
    } else {
        $sql .= " AND o.nome_unidade_construtiva_orcamento LIKE :unidade ";
    }
    if (!empty($codigoServico)) {
        $sql .= " AND o.codigo_servicos_composicao_orcamento = :codigo_servico ";
    }
    $sql .= " ORDER BY o.referencia_orcamento, i.tipo_do_insumo ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
    if ($unidadeAtual !== 'Sem unidade definida') {
        $stmt->bindValue(':unidade', "%$unidadeAtual%", PDO::PARAM_STR);
    }
    if (!empty($codigoServico)) {
        $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
    }
    $stmt->execute();
    $res1 = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($res1) $dadosUnidade = array_merge($dadosUnidade, $res1);
    */

            // -----------------------------------------------------------------
            // ORÇAMENTO_RESERVA – ATIVO / FUNCIONANDO
            // -----------------------------------------------------------------
            $sql = $sqlReserva;
            // if ($unidadeAtual === 'Sem unidade definida') {
            //     $sql .= " AND (o.nome_unidade_construtiva_orcamento_reserva IS NULL 
            //            OR TRIM(o.nome_unidade_construtiva_orcamento_reserva) = '') ";
            // } else {
            //     $sql .= " AND o.nome_unidade_construtiva_orcamento_reserva LIKE :unidade ";
            // }

            // if (!empty($codigoServico)) {
            //     $sql .= " AND o.codigo_servicos_composicao_orcamento_reserva = :codigo_servico ";
            // }

            if ($unidadeAtual === 'Sem unidade definida') {
                $sql .= " AND (o.nome_unidade_construtiva_orcamento IS NULL 
                       OR TRIM(o.nome_unidade_construtiva_orcamento) = '') ";
            } else {
                $sql .= " AND o.nome_unidade_construtiva_orcamento LIKE :unidade ";
            }

            if (!empty($codigoServico)) {
                $sql .= " AND o.codigo_servicos_composicao_orcamento = :codigo_servico ";
            }

            // $sql .= " ORDER BY o.referencia_orcamento_reserva, i.tipo_insumo_reserva ";

            $sql .= " ORDER BY o.referencia_orcamento, i.tipo_insumo ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);

            if ($unidadeAtual !== 'Sem unidade definida') {
                $stmt->bindValue(':unidade', "%$unidadeAtual%", PDO::PARAM_STR);
            }

            if (!empty($codigoServico)) {
                $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
            }

            $stmt->execute();
            $res2 = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($res2) $dadosUnidade = array_merge($dadosUnidade, $res2);

            $dadosPorUnidade[$unidadeAtual] = $dadosUnidade;
        }


        // Verifica se achou algo
        $temDados = false;
        foreach ($dadosPorUnidade as $d) {
            if (!empty($d)) {
                $temDados = true;
                break;
            }
        }
        if (!$temDados) {
            throw new Exception("Nenhum dado encontrado.");
        }

        // ------------------------------------------------------
        // 4) Processar e montar HTML por unidade
        // ------------------------------------------------------
        $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
        $logoBase64 = $logoPath && file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        $logoDataUri = $logoBase64 ? 'data:image/jpeg;base64,' . $logoBase64 : '';

        $html = "
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: right; }
        th { background-color: #eee; font-weight: bold; }
        td.desc, th.desc { text-align: left; }
        th.group-header { text-align: center; background-color: #ccc; font-weight: bold; }
        h2, h3, h4 { margin: 5px 0; font-weight: bold; }
        .highlight-row { background-color: #ccc; font-weight: bold; }
    </style>
    <table>
        <tr>
            <td style='width: 150px;'>" . ($logoDataUri ? "<img src='$logoDataUri' alt='Logo' width='140'>" : "") . "</td>
            <td style='text-align: center; font-size: 20px; font-weight: bold;'>Composições de Serviços da Obra</td>
        </tr>
    </table>
    <table>
        <tr>
            <td class='desc'><strong>Obra:</strong> {$codigoObra}</td>
            <td class='desc'><strong>Unidade:</strong> " . ($nomeUnidade ?: 'Todas') . "</td>
            <td class='desc'><strong>Serviço:</strong> " . ($codigoServico ?: 'Todos') . "</td>
        </tr>
    </table>
    ";

        // Para cada unidade, agrupar e desenhar
        foreach ($dadosPorUnidade as $unidade => $dados) {

            // Cabeçalho da unidade
            $html .= "<h3>Unidade Construtiva: " . htmlspecialchars($unidade) . "</h3>";

            // Agrupar por etapa/subetapa/serviço
            $etapas = [];

            foreach ($dados as $item) {
                // Garantir chaves vindas das queries (mesmas aliases)
                $refServico = $item['referencia'] ?? '';
                if ($refServico === '') continue;

                $refSubetapa = substr($refServico, 0, 10);
                $refEtapa = substr($refServico, 0, 6);

                // Carregar descrição da etapa (procurando na tabela ORCAMENTO e ORCAMENTO_RESERVA conforme necessário)
                if (!isset($etapas[$refEtapa])) {
                    // Tenta buscar descrição primeiro em orcamento (LENGTH=6)
                    $stmtEtapa = $pdo->prepare("
                    SELECT descricao_orcamento FROM orcamento
                    WHERE referencia_orcamento = :ref AND LENGTH(referencia_orcamento) = 6
                    LIMIT 1
                ");
                    $stmtEtapa->bindValue(':ref', $refEtapa);
                    $stmtEtapa->execute();
                    $descEtapa = $stmtEtapa->fetchColumn();

                    if (!$descEtapa) {
                        // tenta em reserva
                        $stmtEtapaR = $pdo->prepare("
                        SELECT descricao_orcamento_reserva FROM orcamento_reserva
                        WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 6
                        LIMIT 1
                    ");
                        $stmtEtapaR->bindValue(':ref', $refEtapa);
                        $stmtEtapaR->execute();
                        $descEtapa = $stmtEtapaR->fetchColumn();
                    }

                    $etapas[$refEtapa] = [
                        'descricao' => $descEtapa ?: 'Etapa sem descrição',
                        'subetapas' => []
                    ];
                }

                if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa])) {
                    // buscar descrição da subetapa
                    $stmtSub = $pdo->prepare("
                    SELECT descricao_orcamento FROM orcamento
                    WHERE referencia_orcamento = :ref AND LENGTH(referencia_orcamento) = 10
                    LIMIT 1
                ");
                    $stmtSub->bindValue(':ref', $refSubetapa);
                    $stmtSub->execute();
                    $descSub = $stmtSub->fetchColumn();

                    if (!$descSub) {
                        $stmtSubR = $pdo->prepare("
                        SELECT descricao_orcamento_reserva FROM orcamento_reserva
                        WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 10
                        LIMIT 1
                    ");
                        $stmtSubR->bindValue(':ref', $refSubetapa);
                        $stmtSubR->execute();
                        $descSub = $stmtSubR->fetchColumn();
                    }

                    $etapas[$refEtapa]['subetapas'][$refSubetapa] = [
                        'descricao' => $descSub ?: 'Subetapa sem descrição',
                        'composicoes' => []
                    ];
                }

                // Converter tipo para rótulo legível
                $tipoRaw = $item['tipo'] ?? 'nao_definido';
                switch (strtolower(trim($tipoRaw))) {
                    case 'mao_de_obra':
                    case 'mão_de_obra':
                    case 'mao de obra':
                        $tipo = 'Mão de Obra';
                        break;
                    case 'material':
                    case 'materiais':
                        $tipo = 'Materiais';
                        break;
                    case 'equipamento_de_obra':
                    case 'equipamentos_de_obra':
                    case 'equipamentos':
                        $tipo = 'Equipamentos de Obra';
                        break;
                    case 'verba':
                    case 'verbas':
                        $tipo = 'Verbas';
                        break;
                    default:
                        $tipo = 'Outros';
                }

                if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico])) {
                    $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico] = [
                        'descricao' => $item['descricao_orcamento'] ?? '',
                        'quantidade' => 0,
                        'unidade' => $item['unidade_composicao'] ?? '',
                        'preco_unitario' => 0,
                        'preco_total' => 0,
                        'itens' => [],
                        'totais_tipo' => [],
                    ];
                }

                $codigoInsumo = $item['codigo'] ?? ('cod_' . md5(json_encode($item)));

                // Adiciona/agrupa itens
                if (isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo])) {
                    $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo]['quantidade'] += (float)($item['quantidade_composicao'] ?? 0);
                    $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo]['total_insumo'] += (float)($item['preco_total_composicao'] ?? 0);
                } else {
                    $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][$codigoInsumo] = [
                        'codigo' => $codigoInsumo,
                        'descricao' => $item['descricao_insumo'] ?? '',
                        'unidade' => $item['unidade'] ?? ($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['unidade'] ?? ''),
                        'quantidade' => (float)($item['quantidade_composicao'] ?? 0),
                        'preco_unitario' => (float)($item['preco_unitario_composicao'] ?? 0),
                        'total_insumo' => (float)($item['preco_total_composicao'] ?? 0),
                    ];
                }

                // Totais por tipo
                if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo])) {
                    $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo] = 0;
                }
                $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['totais_tipo'][$tipo] += (float)($item['preco_total_composicao'] ?? 0);

                // Soma quantidade e preço total do serviço
                $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['quantidade'] += (float)($item['quantidade_composicao'] ?? 0);
                $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['preco_total'] += (float)($item['preco_total_composicao'] ?? 0);
            }

            // ------------------------------------------------------
            // 5) Montar HTML para esta unidade
            // ------------------------------------------------------
            foreach ($etapas as $refEtapa => $etapa) {
                foreach ($etapa['subetapas'] as $refSubetapa => $subetapa) {
                    foreach ($subetapa['composicoes'] as $refComp => $comp) {

                        $html .= "
                    <table style='width:100%; border-collapse: collapse; margin-top:8px;'>
                        <tr style='background:#d9d9d9; font-weight: bold;'>
                            <td colspan='9' style='text-align:left; border:1px solid #000;'>Etapa: $refEtapa - " . htmlspecialchars($etapa['descricao']) . "</td>
                        </tr>
                        <tr style='background:#d9d9d9; font-weight: bold;'>
                            <td colspan='9' style='text-align:left; border:1px solid #000;'>Subetapa: $refSubetapa - " . htmlspecialchars($subetapa['descricao']) . "</td>
                        </tr>
                        <tr style='background:#d9d9d9; font-weight: bold;'>
                            <td colspan='9' style='text-align:left; border:1px solid #000;'>Serviço: $refComp - " . htmlspecialchars($comp['descricao']) . "</td>
                        </tr>
                        <tr>
                            <th colspan='5'></th>
                            <th colspan='4' class='group-header'>Preço Total por Grupo</th>
                        </tr>
                        <tr>
                            <th class='desc'>Código</th>
                            <th class='desc'>Descrição</th>
                            <th>Unidade</th>
                            <th>Quantidade</th>
                            <th>Preço Unit.</th>
                            <th>Mão de Obra</th>
                            <th>Materiais</th>
                            <th>Equipamentos de Obra</th>
                            <th>Verbas</th>
                        </tr>";

                        $totaisTipo = ['Mão de Obra' => 0, 'Materiais' => 0, 'Equipamentos de Obra' => 0, 'Verbas' => 0];

                        foreach ($comp['itens'] as $tipo => $itens) {
                            foreach ($itens as $item) {
                                $valor = (float)$item['total_insumo'];
                                $mao = ($tipo === 'Mão de Obra') ? $valor : 0;
                                $mat = ($tipo === 'Materiais') ? $valor : 0;
                                $equip = ($tipo === 'Equipamentos de Obra') ? $valor : 0;
                                $verba = ($tipo === 'Verbas') ? $valor : 0;

                                $totaisTipo['Mão de Obra'] += $mao;
                                $totaisTipo['Materiais'] += $mat;
                                $totaisTipo['Equipamentos de Obra'] += $equip;
                                $totaisTipo['Verbas'] += $verba;

                                $html .= "<tr>
                                <td class='desc'>" . htmlspecialchars($item['codigo']) . "</td>
                                <td class='desc'>" . htmlspecialchars($item['descricao']) . "</td>
                                <td>" . htmlspecialchars($item['unidade']) . "</td>
                                <td>" . number_format($item['quantidade'], 4, ',', '.') . "</td>
                                <td>" . number_format($item['preco_unitario'], 4, ',', '.') . "</td>
                                <td>" . ($mao > 0 ? 'R$ ' . number_format($mao, 2, ',', '.') : '-') . "</td>
                                <td>" . ($mat > 0 ? 'R$ ' . number_format($mat, 2, ',', '.') : '-') . "</td>
                                <td>" . ($equip > 0 ? 'R$ ' . number_format($equip, 2, ',', '.') : '-') . "</td>
                                <td>" . ($verba > 0 ? 'R$ ' . number_format($verba, 2, ',', '.') : '-') . "</td>
                            </tr>";
                            }
                        }

                        $totalGeral = array_sum($totaisTipo);

                        $html .= "<tr style='font-weight:bold; background:#f2f2f2'>
                        <td colspan='5'>Total do Serviço:</td>
                        <td>" . number_format($totaisTipo['Mão de Obra'], 2, ',', '.') . "</td>
                        <td>" . number_format($totaisTipo['Materiais'], 2, ',', '.') . "</td>
                        <td>" . number_format($totaisTipo['Equipamentos de Obra'], 2, ',', '.') . "</td>
                        <td>" . number_format($totaisTipo['Verbas'], 2, ',', '.') . "</td>
                    </tr>";

                        $html .= "<tr style='font-weight:bold; background:#d9edf7'>
                        <td colspan='5'>Percentual por grupo:</td>
                        <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Mão de Obra'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
                        <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Materiais'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
                        <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Equipamentos de Obra'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
                        <td>" . ($totalGeral > 0 ? number_format(($totaisTipo['Verbas'] / $totalGeral) * 100, 4, ',', '') . '%' : '0,0000%') . "</td>
                    </tr>
                    </table><br><br>";
                    }
                }
            }
        }

        // ------------------------------------------------------
        // 6) Gerar PDF com Dompdf
        // ------------------------------------------------------
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("relatorio_composicoes_servicos_obra.pdf", ["Attachment" => false]);
    }


    // public function gerar_relatorio_composicoes_servicos_obra_excel()
    // {
    //     $codigoObra = trim($this->getCodigo_Obra());
    //     $nomeUnidade = trim($this->getNome_Unidade_Construtiva());
    //     $codigoServico = trim($this->getCodigo_Servico());

    //     if (!$codigoObra) {
    //         throw new Exception("Código da obra obrigatório.");
    //     }

    //     if ($nomeUnidade === 'undefined' || $nomeUnidade === 'null') {
    //         $nomeUnidade = '';
    //     }
    //     if ($codigoServico === 'undefined' || $codigoServico === 'null') {
    //         $codigoServico = '';
    //     }

    //     $pdo = Conexao::Obtem();

    //     $whereExtras = '';
    //     if (!empty($nomeUnidade)) {
    //         $whereExtras .= " AND o.nome_unidade_construtiva_orcamento LIKE :nome_unidade";
    //     }
    //     if (!empty($codigoServico)) {
    //         $whereExtras .= " AND o.codigo_servicos_composicao_orcamento = :codigo_servico";
    //     }

    //     $sql = "
    //     SELECT 
    //         o.referencia_orcamento AS referencia,
    //         o.descricao_orcamento AS descricao_orcamento,
    //         o.quantidade_orcada_orcamento AS quantidade_composicao,
    //         o.unidade_orcamento AS unidade_composicao,
    //         o.preco_unitario_orcamento AS preco_unitario_composicao,
    //         o.preco_total_orcamento AS preco_total_composicao,
    //         i.tipo_do_insumo AS tipo,
    //         i.codigo_insumos_formulario AS codigo,
    //         i.descricao_insumo AS descricao_insumo,
    //         i.sigla_unidade_medida_insumo AS unidade
    //     FROM orcamento o
    //     INNER JOIN composicao c ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
    //     INNER JOIN insumos i ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
    //     WHERE o.codigo_obra_orcamento = :codigo_obra
    //       AND LENGTH(o.referencia_orcamento) = 14
    //       $whereExtras
    //     ORDER BY o.referencia_orcamento, i.tipo_do_insumo
    // ";

    //     $stmt = $pdo->prepare($sql);
    //     $stmt->bindValue(':codigo_obra', $codigoObra, PDO::PARAM_INT);
    //     if (!empty($nomeUnidade)) {
    //         $stmt->bindValue(':nome_unidade', "%$nomeUnidade%", PDO::PARAM_STR);
    //     }
    //     if (!empty($codigoServico)) {
    //         $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
    //     }
    //     $stmt->execute();
    //     $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     if (!$dados) {
    //         throw new Exception("Nenhum dado encontrado.");
    //     }

    //     // --- AGRUPAMENTO EM PHP (mesmo que no HTML) ---
    //     $etapas = [];
    //     foreach ($dados as $item) {
    //         $refServico = $item['referencia'];
    //         $refSubetapa = substr($refServico, 0, 10);
    //         $refEtapa = substr($refServico, 0, 6);

    //         if (!isset($etapas[$refEtapa])) {
    //             $stmtEtapa = $pdo->prepare("SELECT descricao_orcamento FROM orcamento WHERE referencia_orcamento = :ref AND LENGTH(referencia_orcamento) = 6 LIMIT 1");
    //             $stmtEtapa->bindValue(':ref', $refEtapa);
    //             $stmtEtapa->execute();
    //             $etapas[$refEtapa] = [
    //                 'descricao' => $stmtEtapa->fetchColumn() ?: 'Etapa sem descrição',
    //                 'subetapas' => []
    //             ];
    //         }

    //         if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa])) {
    //             $stmtSub = $pdo->prepare("SELECT descricao_orcamento FROM orcamento WHERE referencia_orcamento = :ref AND LENGTH(referencia_orcamento) = 10 LIMIT 1");
    //             $stmtSub->bindValue(':ref', $refSubetapa);
    //             $stmtSub->execute();
    //             $etapas[$refEtapa]['subetapas'][$refSubetapa] = [
    //                 'descricao' => $stmtSub->fetchColumn() ?: 'Subetapa sem descrição',
    //                 'composicoes' => []
    //             ];
    //         }

    //         $tipoRaw = $item['tipo'] ?? 'nao_definido';
    //         $tipo = match ($tipoRaw) {
    //             'mao_de_obra' => 'Mão de Obra',
    //             'material' => 'Materiais',
    //             'equipamento_de_obra' => 'Equipamentos de Obra',
    //             'verba' => 'Verbas',
    //             default => 'Outros'
    //         };

    //         if (!isset($etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico])) {
    //             $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico] = [
    //                 'descricao' => $item['descricao_orcamento'] ?? '',
    //                 'itens' => [],
    //                 'totais_tipo' => [],
    //             ];
    //         }

    //         $etapas[$refEtapa]['subetapas'][$refSubetapa]['composicoes'][$refServico]['itens'][$tipo][] = [
    //             'codigo' => $item['codigo'],
    //             'descricao' => $item['descricao_insumo'],
    //             'unidade' => $item['unidade'],
    //             'quantidade' => $item['quantidade_composicao'],
    //             'preco_unitario' => $item['preco_unitario_composicao'],
    //             'total_insumo' => $item['preco_total_composicao'],
    //         ];
    //     }

    //     // --- CRIA PLANILHA ---
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $sheet->setTitle('Composições da Obra');

    //     // Logo
    //     $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');
    //     if ($logoPath) {
    //         $drawing = new Drawing();
    //         $drawing->setPath($logoPath);
    //         $drawing->setHeight(80);
    //         $drawing->setCoordinates('A1');
    //         $drawing->setWorksheet($sheet);
    //     }
    //     $sheet->mergeCells('B1:H2');
    //     $sheet->setCellValue('B1', 'Composições de Serviços da Obra');
    //     $sheet->getStyle('B1')->getFont()->setSize(16)->setBold(true);
    //     $sheet->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    //     $row = 4;
    //     foreach ($etapas as $refEtapa => $etapa) {
    //         foreach ($etapa['subetapas'] as $refSubetapa => $subetapa) {
    //             foreach ($subetapa['composicoes'] as $refComp => $comp) {
    //                 // Cabeçalho de etapa/subetapa/serviço
    //                 $sheet->mergeCells("A{$row}:I{$row}");
    //                 $sheet->setCellValue("A{$row}", "Etapa: $refEtapa - {$etapa['descricao']}");
    //                 $sheet->getStyle("A{$row}")->getFont()->setBold(true);
    //                 $row++;

    //                 $sheet->mergeCells("A{$row}:I{$row}");
    //                 $sheet->setCellValue("A{$row}", "Subetapa: $refSubetapa - {$subetapa['descricao']}");
    //                 $sheet->getStyle("A{$row}")->getFont()->setBold(true);
    //                 $row++;

    //                 $sheet->mergeCells("A{$row}:I{$row}");
    //                 $sheet->setCellValue("A{$row}", "Serviço: $refComp - {$comp['descricao']}");
    //                 $sheet->getStyle("A{$row}")->getFont()->setBold(true);
    //                 $row++;

    //                 // Cabeçalho de colunas
    //                 $sheet->fromArray(
    //                     ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unit.', 'Mão de Obra', 'Materiais', 'Equipamentos', 'Verbas'],
    //                     NULL,
    //                     "A{$row}"
    //                 );
    //                 $sheet->getStyle("A{$row}:I{$row}")->getFont()->setBold(true);
    //                 $sheet->getStyle("A{$row}:I{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
    //                 $row++;

    //                 // Linhas de itens
    //                 $totaisTipo = ['Mão de Obra' => 0, 'Materiais' => 0, 'Equipamentos de Obra' => 0, 'Verbas' => 0];
    //                 foreach ($comp['itens'] as $tipo => $itens) {
    //                     foreach ($itens as $item) {
    //                         $mao = $tipo === 'Mão de Obra' ? $item['total_insumo'] : 0;
    //                         $mat = $tipo === 'Materiais' ? $item['total_insumo'] : 0;
    //                         $equip = $tipo === 'Equipamentos de Obra' ? $item['total_insumo'] : 0;
    //                         $verba = $tipo === 'Verbas' ? $item['total_insumo'] : 0;

    //                         $sheet->fromArray([
    //                             $item['codigo'],
    //                             $item['descricao'],
    //                             $item['unidade'],
    //                             $item['quantidade'],
    //                             $item['preco_unitario'],
    //                             $mao ?: '',
    //                             $mat ?: '',
    //                             $equip ?: '',
    //                             $verba ?: ''
    //                         ], NULL, "A{$row}");

    //                         $totaisTipo['Mão de Obra'] += $mao;
    //                         $totaisTipo['Materiais'] += $mat;
    //                         $totaisTipo['Equipamentos de Obra'] += $equip;
    //                         $totaisTipo['Verbas'] += $verba;
    //                         $row++;
    //                     }
    //                 }

    //                 // Total
    //                 $sheet->setCellValue("A{$row}", "Total do Serviço");
    //                 $sheet->mergeCells("A{$row}:E{$row}");
    //                 $sheet->fromArray([
    //                     $totaisTipo['Mão de Obra'],
    //                     $totaisTipo['Materiais'],
    //                     $totaisTipo['Equipamentos de Obra'],
    //                     $totaisTipo['Verbas'],
    //                 ], NULL, "F{$row}");
    //                 $sheet->getStyle("A{$row}:I{$row}")->getFont()->setBold(true);
    //                 $sheet->getStyle("A{$row}:I{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
    //                 $row += 2;
    //             }
    //         }
    //     }

    //     // Ajusta largura automática
    //     foreach (range('A', 'I') as $col) {
    //         $sheet->getColumnDimension($col)->setAutoSize(true);
    //     }

    //     // Gera o download
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment;filename="relatorio_composicoes_servicos_obra.xlsx"');
    //     header('Cache-Control: max-age=0');
    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save('php://output');
    //     exit;
    // }

    public function gerar_relatorio_composicoes_servicos_obra_excel()
    {
        $codigoObra = trim($this->getCodigo_Obra());
        $nomeUnidade = trim($this->getNome_Unidade_Construtiva());
        $codigoServico = trim($this->getCodigo_Servico());

        if (!$codigoObra) {
            throw new Exception("Código da obra obrigatório.");
        }

        if ($nomeUnidade === 'undefined' || $nomeUnidade === 'null') {
            $nomeUnidade = '';
        }
        if ($codigoServico === 'undefined' || $codigoServico === 'null') {
            $codigoServico = '';
        }

        $pdo = Conexao::Obtem();

        // ------------------------------------------------
        // 1) Obter lista de unidades (quando não informado)
        // ------------------------------------------------
        if (empty($nomeUnidade)) {
            //     $stmtU = $pdo->prepare("
            //     SELECT DISTINCT NULLIF(TRIM(nome_unidade_construtiva_orcamento_reserva),'') AS unidade
            //     FROM orcamento_reserva
            //     WHERE codigo_obra_orcamento_reserva = :obra
            //     ORDER BY unidade
            // ");

            $stmtU = $pdo->prepare("
            SELECT DISTINCT NULLIF(TRIM(nome_unidade_construtiva_orcamento), '') AS unidade
FROM orcamento
WHERE codigo_obra = :obra
ORDER BY unidade

        ");

            $stmtU->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            $stmtU->execute();
            $lista = $stmtU->fetchAll(PDO::FETCH_COLUMN);

            $listaFinal = [];
            foreach ($lista as $u) {
                $listaFinal[] = ($u === null || $u === '') ? 'Sem unidade definida' : $u;
            }
            if (empty($listaFinal)) $listaFinal = ['Sem unidade definida'];
            // remover duplicatas e reindexar
            $listaUnidades = array_values(array_unique($listaFinal));
        } else {
            $listaUnidades = [$nomeUnidade];
        }

        // ------------------------------------------------
        // 2) SQL base (apenas RESERVA)
        // ------------------------------------------------
        //     $sqlReserva = "
        //     SELECT 
        //         o.referencia_orcamento_reserva AS referencia,
        //         o.descricao_orcamento_reserva AS descricao_orcamento,
        //         o.quantidade_orcada_orcamento_reserva AS quantidade_composicao,
        //         o.unidade_orcamento_reserva AS unidade_composicao,
        //         o.preco_unitario_orcamento_reserva AS preco_unitario_composicao,
        //         o.preco_total_orcamento_reserva AS preco_total_composicao,
        //         i.tipo_insumo_reserva AS tipo,
        //         i.codigo_insumo_reserva_formulario AS codigo,
        //         i.descricao_insumo_reserva AS descricao_insumo,
        //         i.sigla_unidade_medida_insumo_reserva AS unidade
        //     FROM orcamento_reserva o
        //     INNER JOIN composicao_reserva c 
        //         ON c.codigo_servicos_reserva = o.codigo_servicos_composicao_orcamento_reserva
        //     INNER JOIN insumos_reserva i 
        //         ON i.codigo_insumo_reserva_formulario = c.codigo_composicao_insumos_reserva
        //     WHERE o.codigo_obra_orcamento_reserva = :obra
        //       AND LENGTH(o.referencia_orcamento_reserva) = 14
        // ";

        $sqlReserva =
            "SELECT 
    o.referencia_orcamento AS referencia,
    o.descricao_orcamento AS descricao_orcamento,
    o.quantidade_orcada_orcamento AS quantidade_composicao,
    o.unidade_orcamento AS unidade_composicao,
    o.preco_unitario_orcamento AS preco_unitario_composicao,
    o.preco_total_orcamento AS preco_total_composicao,

    i.tipo_insumo AS tipo,
    i.codigo_insumos_formulario AS codigo,
    i.descricao_insumo AS descricao_insumo,
    i.sigla_unidade_medida_insumo AS unidade
FROM orcamento o
INNER JOIN composicao c
    ON c.codigo_servicos = o.codigo_servicos_composicao_orcamento
INNER JOIN insumos i
    ON i.codigo_insumos_formulario = c.codigo_composicao_insumos
WHERE o.codigo_obra = :obra
  AND LENGTH(o.referencia_orcamento) = 14
";

        // ------------------------------------------------
        // 3) Buscar dados e agrupar por unidade
        // ------------------------------------------------
        $dadosPorUnidade = [];
        foreach ($listaUnidades as $u) {

            $sql = $sqlReserva;

            // if ($u === 'Sem unidade definida') {
            //     $sql .= " AND (o.nome_unidade_construtiva_orcamento_reserva IS NULL OR TRIM(o.nome_unidade_construtiva_orcamento_reserva) = '') ";
            // } else {
            //     $sql .= " AND o.nome_unidade_construtiva_orcamento_reserva LIKE :unidade ";
            // }

            // if (!empty($codigoServico)) {
            //     $sql .= " AND o.codigo_servicos_composicao_orcamento_reserva = :codigo_servico ";
            // }

            // $sql .= " ORDER BY o.referencia_orcamento_reserva, i.tipo_insumo_reserva ";

            if ($u === 'Sem unidade definida') {
                $sql .= " AND (o.	nome_unidade_construtiva_orcamento IS NULL OR TRIM(o.	nome_unidade_construtiva_orcamento) = '') ";
            } else {
                $sql .= " AND o.	nome_unidade_construtiva_orcamento LIKE :unidade ";
            }

            if (!empty($codigoServico)) {
                $sql .= " AND o.codigo_servicos_composicao_orcamento = :codigo_servico ";
            }

            $sql .= " ORDER BY o.referencia_orcamento, i.tipo_insumo ";

            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':obra', $codigoObra, PDO::PARAM_INT);
            if ($u !== 'Sem unidade definida') {
                $stmt->bindValue(':unidade', "%$u%", PDO::PARAM_STR);
            }
            if (!empty($codigoServico)) {
                $stmt->bindValue(':codigo_servico', $codigoServico, PDO::PARAM_INT);
            }
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $dadosPorUnidade[$u] = $rows ?: [];
        }

        // verifica se tem algo
        $temDados = false;
        foreach ($dadosPorUnidade as $arr) {
            if (!empty($arr)) {
                $temDados = true;
                break;
            }
        }
        if (!$temDados) {
            throw new Exception("Nenhum dado encontrado nas tabelas de reserva.");
        }

        // ------------------------------------------------
        // Função auxiliar: normalizar tipo_insumo_reserva
        // ------------------------------------------------
        $normalizarTipo = function ($tipoRaw) {
            if ($tipoRaw === null) return 'Outros';
            $t = strtolower(trim($tipoRaw));
            $t = str_replace(['_', '-', '  '], [' ', ' ', ' '], $t);
            switch ($t) {
                case 'mao de obra':
                case 'mão de obra':
                case 'mao_de_obra':
                    return 'Mão de Obra';
                case 'material':
                case 'materiais':
                    return 'Materiais';
                case 'equipamento de obra':
                case 'equipamento_de_obra':
                case 'equipamentos':
                    return 'Equipamentos de Obra';
                case 'verba':
                case 'verbas':
                    return 'Verbas';
                default:
                    // tudo que não for os casos acima é tratado como Material por default
                    // se preferir manter 'Outros' troque a linha abaixo
                    return 'Materiais';
            }
        };

        // ------------------------------------------------
        // 4) Preparar Spreadsheet (uma aba por unidade)
        // ------------------------------------------------
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $firstSheet = true;
        $usedSheetNames = [];

        // função para sanitizar nome da aba (remover caracteres inválidos e limitar 31 chars)
        $sanitizeSheetName = function ($name) use (&$usedSheetNames) {
            // caracteres inválidos: : \ / ? * [ ]
            $bad = [':', '\\', '/', '?', '*', '[', ']'];
            $s = str_replace($bad, ' ', (string)$name);
            $s = trim(\Normalizer::normalize($s, \Normalizer::FORM_C)); // mantém acentos
            if ($s === '') $s = 'Unidade';
            // limitar a 31 caracteres
            if (mb_strlen($s) > 31) $s = mb_substr($s, 0, 31);
            $original = $s;
            $i = 1;
            while (in_array($s, $usedSheetNames)) {
                // adicionar sufixo para nomes duplicados
                $suffix = "_{$i}";
                $maxBase = 31 - strlen($suffix);
                $base = mb_substr($original, 0, max(0, $maxBase));
                $s = $base . $suffix;
                $i++;
            }
            $usedSheetNames[] = $s;
            return $s;
        };

        // caminho do logo (para cada aba)
        $logoPath = realpath('../visao/template/imagens/logo_rd_construcoes_engenharia.jpg');

        foreach ($dadosPorUnidade as $unidade => $rows) {

            // criar/usar planilha
            if ($firstSheet) {
                $sheet = $spreadsheet->getActiveSheet();
                $firstSheet = false;
            } else {
                $sheet = $spreadsheet->createSheet();
            }

            // definir nome da aba sanitizado
            $sheetName = $sanitizeSheetName($unidade);
            $sheet->setTitle($sheetName);

            // colocar logo se existir
            if ($logoPath && file_exists($logoPath)) {
                $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                $drawing->setPath($logoPath);
                $drawing->setHeight(80);
                $drawing->setCoordinates('A1');
                $drawing->setWorksheet($sheet);
            }

            // título no topo
            $sheet->mergeCells('B1:H2');
            $sheet->setCellValue('B1', 'Composições de Serviços da Obra (RESERVA)');
            $sheet->getStyle('B1')->getFont()->setSize(14)->setBold(true);
            $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // informações da obra/unidade/serviço
            $sheet->setCellValue('A4', 'Obra:');
            $sheet->setCellValue('B4', $codigoObra);
            $sheet->setCellValue('A5', 'Unidade:');
            $sheet->setCellValue('B5', $unidade);
            $sheet->setCellValue('A6', 'Serviço:');
            $sheet->setCellValue('B6', $codigoServico ?: 'Todos');

            // --- Agrupar por etapa/subetapa/serviço ---
            $etapas = [];

            foreach ($rows as $item) {
                $refServico = $item['referencia'] ?? '';
                if ($refServico === '') continue;
                $refSub = substr($refServico, 0, 10);
                $refEta = substr($refServico, 0, 6);

                if (!isset($etapas[$refEta])) {
                    // buscar descrição preferencialmente na reserva
                    $stmtEt = $pdo->prepare("SELECT descricao_orcamento_reserva FROM orcamento_reserva WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 6 LIMIT 1");
                    $stmtEt->bindValue(':ref', $refEta);
                    $stmtEt->execute();
                    $descEt = $stmtEt->fetchColumn() ?: 'Etapa sem descrição';
                    $etapas[$refEta] = ['descricao' => $descEt, 'subetapas' => []];
                }

                if (!isset($etapas[$refEta]['subetapas'][$refSub])) {
                    $stmtSu = $pdo->prepare("SELECT descricao_orcamento_reserva FROM orcamento_reserva WHERE referencia_orcamento_reserva = :ref AND LENGTH(referencia_orcamento_reserva) = 10 LIMIT 1");
                    $stmtSu->bindValue(':ref', $refSub);
                    $stmtSu->execute();
                    $descSu = $stmtSu->fetchColumn() ?: 'Subetapa sem descrição';
                    $etapas[$refEta]['subetapas'][$refSub] = ['descricao' => $descSu, 'composicoes' => []];
                }

                if (!isset($etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico])) {
                    $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico] = [
                        'descricao' => $item['descricao_orcamento'] ?? '',
                        'itens' => [],
                        'totais' => [
                            'Mão de Obra' => 0.0,
                            'Materiais' => 0.0,
                            'Equipamentos de Obra' => 0.0,
                            'Verbas' => 0.0
                        ]
                    ];
                }

                $tipo = $normalizarTipo($item['tipo'] ?? null);
                $cod = $item['codigo'] ?? ('SEM_' . substr(md5(json_encode($item)), 0, 6));

                if (!isset($etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo])) {
                    $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo] = [];
                }
                if (!isset($etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo][$cod])) {
                    $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo][$cod] = [
                        'codigo' => $cod,
                        'descricao' => $item['descricao_insumo'] ?? '',
                        'unidade' => $item['unidade'] ?? ($item['unidade_composicao'] ?? ''),
                        'quantidade' => 0.0,
                        'preco_unitario' => 0.0,
                        'total' => 0.0
                    ];
                }

                $q = isset($item['quantidade_composicao']) ? (float)$item['quantidade_composicao'] : 0.0;
                $pu = isset($item['preco_unitario_composicao']) ? (float)$item['preco_unitario_composicao'] : 0.0;
                $pt = isset($item['preco_total_composicao']) ? (float)$item['preco_total_composicao'] : 0.0;

                $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo][$cod]['quantidade'] += $q;
                $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo][$cod]['preco_unitario'] = $pu;
                $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['itens'][$tipo][$cod]['total'] += $pt;

                $etapas[$refEta]['subetapas'][$refSub]['composicoes'][$refServico]['totais'][$tipo] += $pt;
            }

            // ------------------------------------------------
            // 5) Preencher planilha desta unidade
            // ------------------------------------------------
            $startRow = 8;
            $row = $startRow;

            foreach ($etapas as $refEtapa => $etapa) {
                foreach ($etapa['subetapas'] as $refSub => $sub) {
                    foreach ($sub['composicoes'] as $refComp => $comp) {

                        // cabeçalhos
                        $sheet->mergeCells("A{$row}:I{$row}");
                        $sheet->setCellValue("A{$row}", "Etapa: {$refEtapa} - {$etapa['descricao']}");
                        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                        $row++;

                        $sheet->mergeCells("A{$row}:I{$row}");
                        $sheet->setCellValue("A{$row}", "Subetapa: {$refSub} - {$sub['descricao']}");
                        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                        $row++;

                        $sheet->mergeCells("A{$row}:I{$row}");
                        $sheet->setCellValue("A{$row}", "Serviço: {$refComp} - {$comp['descricao']}");
                        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                        $row++;

                        // colunas
                        $sheet->fromArray(
                            ['Código', 'Descrição', 'Unidade', 'Quantidade', 'Preço Unit.', 'Mão de Obra', 'Materiais', 'Equipamentos', 'Verbas'],
                            NULL,
                            "A{$row}"
                        );
                        $sheet->getStyle("A{$row}:I{$row}")->getFont()->setBold(true);
                        $sheet->getStyle("A{$row}:I{$row}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFD9D9D9');
                        $row++;

                        // itens
                        $totaisTipo = ['Mão de Obra' => 0.0, 'Materiais' => 0.0, 'Equipamentos de Obra' => 0.0, 'Verbas' => 0.0];
                        foreach ($comp['itens'] as $tipo => $lista) {
                            foreach ($lista as $insumo) {
                                $mao = $tipo === 'Mão de Obra' ? $insumo['total'] : 0.0;
                                $mat = $tipo === 'Materiais' ? $insumo['total'] : 0.0;
                                $eq = $tipo === 'Equipamentos de Obra' ? $insumo['total'] : 0.0;
                                $vb = $tipo === 'Verbas' ? $insumo['total'] : 0.0;

                                $sheet->fromArray([
                                    $insumo['codigo'],
                                    $insumo['descricao'],
                                    $insumo['unidade'],
                                    $insumo['quantidade'],
                                    $insumo['preco_unitario'],
                                    $mao ?: '',
                                    $mat ?: '',
                                    $eq ?: '',
                                    $vb ?: ''
                                ], NULL, "A{$row}");

                                $totaisTipo['Mão de Obra'] += $mao;
                                $totaisTipo['Materiais'] += $mat;
                                $totaisTipo['Equipamentos de Obra'] += $eq;
                                $totaisTipo['Verbas'] += $vb;
                                $row++;
                            }
                        }

                        // Totais
                        $sheet->setCellValue("A{$row}", "Total do Serviço");
                        $sheet->mergeCells("A{$row}:E{$row}");
                        $sheet->setCellValue("F{$row}", $totaisTipo['Mão de Obra']);
                        $sheet->setCellValue("G{$row}", $totaisTipo['Materiais']);
                        $sheet->setCellValue("H{$row}", $totaisTipo['Equipamentos de Obra']);
                        $sheet->setCellValue("I{$row}", $totaisTipo['Verbas']);

                        $sheet->getStyle("A{$row}:I{$row}")->getFont()->setBold(true);
                        $sheet->getStyle("A{$row}:I{$row}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFF2F2F2');

                        $row += 2;
                    }
                }
            }

            // ajustar colunas
            foreach (range('A', 'I') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // ------------------------------------------------
        // 6) Enviar para o cliente (download)
        // ------------------------------------------------
        // Forçar primeira aba como ativa
        $spreadsheet->setActiveSheetIndex(0);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="relatorio_composicoes_servicos_obra_reserva.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
?>