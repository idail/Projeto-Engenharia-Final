<?php
ini_set('memory_limit', '2G'); // ou 2G

set_time_limit(300); // 5 minutos
require "../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
//é importado a classe insumoscontroladora.php
require("../controladora/ImportacaoSINAPIControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if

header("Content-Type: application/json; charset=utf-8");
$importacao_sinapi_controladora = new ImportacaoSINAPIControladora();
//com a variavel super global $_SERVER e verificado qual metodo de requisição e utilizado para acessar a API insumosapi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($_POST["acao"] === "importar_insumo") {
        function parse_price($valor)
        {
            if ($valor === null || $valor === '') return 0.0;

            // Remove espaços, R$, etc
            $valor = trim(preg_replace('/[^\d,\.]/', '', $valor));

            // Corrige formatos tipo "3,6" ou "1.234,56"
            if (preg_match('/\d+,\d{1,2}$/', $valor)) {
                $valor = str_replace('.', '', $valor);
                $valor = str_replace(',', '.', $valor);
            } else {
                $valor = str_replace(',', '.', $valor);
            }

            return is_numeric($valor) ? floatval($valor) : 0.0;
        }

        try {
            if (!isset($_FILES['arquivo'])) {
                echo json_encode(["success" => false, "message" => "Nenhum arquivo enviado"]);
                exit;
            }

            $arquivo = $_FILES['arquivo']['tmp_name'];
            $spreadsheet = IOFactory::load($arquivo);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray(null, true, true, true);

            // Localiza a linha onde começam os cabeçalhos (CÓDIGO)
            $startRow = null;
            foreach ($data as $index => $row) {
                if (isset($row['A']) && preg_match('/^C[ÓO]DIGO/i', trim($row['A']))) {
                    $startRow = $index + 1;
                    break;
                }
            }

            if (!$startRow) {
                die("Não foi possível localizar a linha de início dos dados.");
            }

            // Função: classificar tabela
            function classificarTabela($descricao)
            {
                $descricao = mb_strtolower($descricao, 'UTF-8');
                $mapa = [
                    'obra' => ['cimento', 'bloco', 'tijolo', 'concreto', 'ferro'],
                    'engenharia' => ['topografia', 'projeto', 'engenheiro'],
                    'pintura' => ['tinta', 'pincel', 'rolo', 'pintura'],
                    'reforma' => ['demolição', 'remoção', 'reforma'],
                    'hidráulica' => ['tubo', 'válvula', 'caixa d’água', 'bomba'],
                    'estrutura' => ['viga', 'pilar', 'laje', 'armadura', 'servente'],
                    'fundação' => ['estaca', 'sapata', 'bloco de fundação'],
                    'instalação elétrica' => ['fio', 'tomada', 'disjuntor', 'cabo'],
                    'acabamento' => ['azulejo', 'piso', 'revestimento'],
                    'paisagismo' => ['grama', 'terra vegetal', 'árvore']
                ];

                foreach ($mapa as $tabela => $palavras) {
                    foreach ($palavras as $palavra) {
                        if (str_contains($descricao, $palavra)) {
                            return $tabela;
                        }
                    }
                }
                return 'obra';
            }

            // Função: classificar grupo
            function classificarGrupo($descricao)
            {
                $descricao = mb_strtolower($descricao, 'UTF-8');
                $grupos = [
                    'estrutura' => ['alvenaria', 'concreto', 'laje', 'viga', 'pilar'],
                    'acabamento' => ['piso', 'revestimento', 'azulejo', 'tinta'],
                    'hidráulica' => ['tubo', 'caixa d’água', 'válvula'],
                    'elétrica' => ['fio', 'tomada', 'disjuntor', 'cabo', 'abraçadeira'],
                    'fundação' => ['sapata', 'bloco de fundação']
                ];

                foreach ($grupos as $grupo => $palavras) {
                    foreach ($palavras as $palavra) {
                        if (str_contains($descricao, $palavra)) {
                            return $grupo;
                        }
                    }
                }
                return 'estrutura';
            }

            // Função: classificar tipo
            function classificarTipo($descricao)
            {
                $descricao = mb_strtolower($descricao, 'UTF-8');

                if (preg_match('/(servi[cç]o|m[oã]o de obra|aplicação|execução)/i', $descricao)) {
                    return 'mão de obra';
                } elseif (preg_match('/(aluguel|loca[cç][aã]o|equipamento|máquina)/i', $descricao)) {
                    return 'equipamento de obra';
                }
                return 'material';
            }

            // 🧩 Função: classificar unidade
            function classificarUnidade($unidade)
            {
                $unidade = strtolower(trim($unidade));

                $mapa = [
                    'kg' => 'Quilograma',
                    'm' => 'Metro',
                    'm2' => 'Metro quadrado',
                    'm3' => 'Metro cúbico',
                    'l' => 'Litro',
                    'un' => 'Unidade',
                    'h' => 'Hora',
                    'mm' => 'Milímetro',
                    'cm' => 'Centímetro',
                    'dam' => 'Decâmetro',
                    'pç' => 'Peça',
                    'mes' => 'Mensalista',
                    'par' => 'Par',
                    'jg' => 'Jogo'
                ];

                return $mapa[$unidade] ?? 'Unidade desconhecida';
            }

            // Monta o array de retorno
            $resultados = [];

            for ($i = $startRow; $i <= count($data); $i++) {
                $codigo     = trim($data[$i]['A'] ?? '');
                $descricao  = trim($data[$i]['B'] ?? '');
                $unidade    = trim($data[$i]['C'] ?? '');
                $origem     = trim($data[$i]['D'] ?? '');
                $preco      = parse_price($data[$i]['E'] ?? '');

                if (!$codigo || !$descricao) continue;
                if ($preco == 0) continue;

                $tabela_sugerida = classificarTabela($descricao);
                $grupo_sugerido  = classificarGrupo($descricao);
                $tipo_insumo     = classificarTipo($descricao);
                $unidade_nome    = classificarUnidade($unidade);

                $resultados[] = [
                    'codigo' => $codigo,
                    'descricao' => $descricao,
                    'unidade' => $unidade,
                    'unidade_nome' => $unidade_nome,
                    'origem' => $origem,
                    'preco' => $preco,
                    'tabela_sugerida' => $tabela_sugerida,
                    'grupo_sugerido' => $grupo_sugerido,
                    'tipo_insumo' => $tipo_insumo
                ];
            }

            // Retorna em JSON
            //header('Content-Type: application/json; charset=utf-8');
            //echo json_encode($resultados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            $resultado = $importacao_sinapi_controladora->inserirDadosInsumoSinapi($resultados);
            echo json_encode($resultado);
        } catch (Exception $e) {
            echo json_encode([
                "success" => false,
                "message" => "Erro ao processar arquivo",
                "error" => $e->getMessage()
            ]);
        }
    } else if ($_POST["acao"] === "importar_servico") {

        // ------------------------------
        // Helpers
        // ------------------------------
        function normalize_header($s)
        {
            $s = trim($s);
            // remove BOM
            $s = preg_replace('/^\x{FEFF}/u', '', $s);
            // lower
            $s = mb_strtolower($s, 'UTF-8');
            // replace accents
            $trans = array(
                'á' => 'a',
                'à' => 'a',
                'ã' => 'a',
                'â' => 'a',
                'ä' => 'a',
                'é' => 'e',
                'è' => 'e',
                'ê' => 'e',
                'ë' => 'e',
                'í' => 'i',
                'ì' => 'i',
                'î' => 'i',
                'ï' => 'i',
                'ó' => 'o',
                'ò' => 'o',
                'õ' => 'o',
                'ô' => 'o',
                'ö' => 'o',
                'ú' => 'u',
                'ù' => 'u',
                'û' => 'u',
                'ü' => 'u',
                'ç' => 'c',
                'ñ' => 'n'
            );
            $s = strtr($s, $trans);
            // only keep alnum and spaces
            $s = preg_replace('/[^a-z0-9 ]+/', ' ', $s);
            $s = preg_replace('/\s+/', ' ', $s);
            $s = str_replace(' ', '_', trim($s));
            return $s;
        }

        function parse_number($val)
        {
            $val = trim((string)$val);
            if ($val === '') return 0.0;
            // remove non numeric except , and .
            $val = preg_replace('/[^\d\.,\-]/u', '', $val);
            // if contains comma and dot, assume dot thousands, comma decimals: 1.234,56
            if (strpos($val, ',') !== false && strpos($val, '.') !== false) {
                $val = str_replace('.', '', $val);
                $val = str_replace(',', '.', $val);
            } else {
                // replace comma with dot
                $val = str_replace(',', '.', $val);
            }
            return is_numeric($val) ? (float)$val : 0.0;
        }

        // ------------------------------
        // Classificação (retorna grupo_id, grupo_nome, subgrupo, unidade)
        // ------------------------------
        function classificarServicoSinapi($descricao, $unidade)
        {
            $descricao = mb_strtolower(trim($descricao), 'UTF-8');
            $unidade = mb_strtolower(trim($unidade), 'UTF-8');

            $gruposTabela = [
                1 => "obra",
                2 => "engenharia",
                3 => "pintura",
                4 => "reforma",
                5 => "hidráulica",
                6 => "estrutura",
                7 => "fundação",
                8 => "instalação elétrica",
                9 => "acabamento",
                10 => "paisagismo"
            ];

            $grupos = [
                "impermeabiliz" => 1,
                "cobertura" => 1,
                "telha" => 1,
                "obra" => 1,
                "concreto" => 2,
                "engenharia" => 2,
                "execução" => 2,
                "pintura" => 3,
                "tinta" => 3,
                "verniz" => 3,
                "demoli" => 4,
                "reforma" => 4,
                "remoção" => 4,
                "hidráulica" => 5,
                "água" => 5,
                "esgoto" => 5,
                "tubul" => 5,
                "tubo" => 5,
                "estrut" => 6,
                "viga" => 6,
                "laje" => 6,
                "pilar" => 6,
                "fundação" => 7,
                "estaca" => 7,
                "sapata" => 7,
                "elétr" => 8,
                "eletric" => 8,
                "cabo" => 8,
                "fio" => 8,
                "tomada" => 8,
                "disjuntor" => 8,
                "revest" => 9,
                "gesso" => 9,
                "forro" => 9,
                "porcelanato" => 9,
                "granito" => 9,
                "marmore" => 9,
                "paisag" => 10,
                "grama" => 10,
                "jardim" => 10
            ];

            $subgrupos = [
                1 => ["laje" => "1.1", "fundação" => "1.2", "asfalt" => "1.3"],
                3 => ["acrílica" => "3.1", "esmalte" => "3.2", "pva" => "3.3"],
                5 => ["pvc" => "5.1", "pead" => "5.2", "ppr" => "5.3"],
                8 => ["cobre" => "8.1", "pvc" => "8.2"]
            ];

            $mapaUnidade = [
                "m²" => "m2",
                "m3" => "m3",
                "m³" => "m3",
                "m2" => "m2",
                "m" => "m",
                "kg" => "kg",
                "l" => "l",
                "un" => "un",
                "und" => "un",
                "pç" => "un",
                "pc" => "un",
                "h" => "h",
                "hr" => "h",
                "dia" => "dia",
                "par" => "par",
                "jg" => "jg",
                "chp" => "chp",
                "chi" => "chi"
            ];

            // normalize unidade
            $unidadeNorm = $unidade;
            if (isset($mapaUnidade[$unidadeNorm])) {
                $unidadeNorm = $mapaUnidade[$unidadeNorm];
            } else {
                if (mb_strpos($unidadeNorm, 'm2') !== false) $unidadeNorm = 'm2';
                elseif (mb_strpos($unidadeNorm, 'm3') !== false) $unidadeNorm = 'm3';
                elseif (mb_strpos($unidadeNorm, 'chp') !== false) $unidadeNorm = 'chp';
                elseif (mb_strpos($unidadeNorm, 'chi') !== false) $unidadeNorm = 'chi';
                elseif (mb_strpos($unidadeNorm, 'h') !== false) $unidadeNorm = 'h';
                elseif (mb_strpos($unidadeNorm, 'un') !== false) $unidadeNorm = 'un';
                else $unidadeNorm = 'un';
            }

            // detecta grupo
            $grupoId = 1; // padrão
            foreach ($grupos as $pal => $id) {
                if (mb_strpos($descricao, $pal) !== false) {
                    $grupoId = $id;
                    break;
                }
            }

            $subgrupoCode = "0";
            if (isset($subgrupos[$grupoId])) {
                foreach ($subgrupos[$grupoId] as $pal => $cod) {
                    if (mb_strpos($descricao, $pal) !== false) {
                        $subgrupoCode = $cod;
                        break;
                    }
                }
            }

            return [
                'grupo_id' => $grupoId,
                'grupo_nome' => $gruposTabela[$grupoId] ?? 'obra',
                'subgrupo' => $subgrupoCode,
                'unidade' => $unidadeNorm
            ];
        }

        // ------------------------------
        // Recebe arquivo CSV (campo 'arquivo')
        // ------------------------------
        if (!isset($_FILES['arquivo']) || !is_uploaded_file($_FILES['arquivo']['tmp_name'])) {
            echo json_encode(['success' => false, 'msg' => 'Nenhum arquivo CSV enviado (campo "arquivo")']);
            exit;
        }

        $csvFile = $_FILES['arquivo']['tmp_name'];
        $csvName = $_FILES['arquivo']['name'] ?? 'uploaded.csv';

        // Tentativa automática de detectar delimitador (primeiras linhas)
        $firstBytes = fopen($csvFile, 'r');
        $firstLine = fgets($firstBytes);
        fseek($firstBytes, 0);
        fclose($firstBytes);

        $delimitador = ';';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimitador = ';';
        } else {
            $delimitador = ',';
        }

        // Abrir para leitura
        if (($handle = fopen($csvFile, 'r')) === false) {
            echo json_encode(['success' => false, 'msg' => 'Falha ao abrir arquivo CSV']);
            exit;
        }

        $headerFound = false;
        $headers = [];
        $mapHeaders = []; // normalized -> index
        $composicoes = [];
        $linha = 0;
        $currentCodigo = null;

        while (($row = fgetcsv($handle, 0, $delimitador)) !== false) {
            $linha++;

            // skip empty rows
            $allEmpty = true;
            foreach ($row as $c) {
                if (trim($c) !== '') {
                    $allEmpty = false;
                    break;
                }
            }
            if ($allEmpty) continue;

            // localizar cabeçalho: linha que contém "DESCRICAO DA CLASSE" ou "DESCRICAO DA COMPOSICAO"
            if (!$headerFound) {
                $concat = mb_strtolower(implode(' ', $row), 'UTF-8');
                if (mb_strpos($concat, 'descricao da classe') !== false || mb_strpos($concat, 'descricao da composicao') !== false || mb_strpos($concat, 'descricao da composição') !== false) {
                    $headerFound = true;
                    // construir map de headers
                    foreach ($row as $i => $h) {
                        $norm = normalize_header($h);
                        $mapHeaders[$norm] = $i;
                        $headers[$i] = $h;
                    }
                    continue; // prossiga para próxima linha
                } else {
                    continue;
                }
            }

            // Temos o header mapeado, agora extrair campos por nomes possíveis
            // tenta nomes normalizados prováveis:
            $idx_codigo_composicao = $mapHeaders['codigo_da_composicao'] ?? ($mapHeaders['codigo_da_composição'] ?? ($mapHeaders['codigo_da_composicao'] ?? null));
            $idx_descricao_composicao = $mapHeaders['descricao_da_composicao'] ?? ($mapHeaders['descricao_da_composição'] ?? null);
            $idx_unidade_composicao = $mapHeaders['unidade'] ?? null;
            $idx_tipo_item = $mapHeaders['tipo_item'] ?? null;
            $idx_codigo_item = $mapHeaders['codigo_item'] ?? ($mapHeaders['codigo_do_item'] ?? null);
            $idx_descricao_item = $mapHeaders['descricao_item'] ?? ($mapHeaders['descricao_item'] ?? null);
            $idx_unidade_item = $mapHeaders['unidade_item'] ?? null;
            $idx_coeficiente = $mapHeaders['coeficiente'] ?? null;
            $idx_preco_unitario = $mapHeaders['preco_unitario'] ?? ($mapHeaders['preco_unitario'] ?? null);

            // Se nenhum índice encontrado (mapHeader vazio), tente acesso por posições comuns (backup)
            if ($idx_descricao_composicao === null) {
                // backup: sample shows composition code at col 6 (0-based) and description at 7
                $idx_codigo_composicao = $idx_codigo_composicao ?? 6;
                $idx_descricao_composicao = $idx_descricao_composicao ?? 7;
                $idx_unidade_composicao = $idx_unidade_composicao ?? 8;
                $idx_tipo_item = $idx_tipo_item ?? 11;
                $idx_codigo_item = $idx_codigo_item ?? 12;
                $idx_descricao_item = $idx_descricao_item ?? 13;
                $idx_unidade_item = $idx_unidade_item ?? 14;
                $idx_coeficiente = $idx_coeficiente ?? 16;
                $idx_preco_unitario = $idx_preco_unitario ?? 17;
            }

            // read fields safely
            $codigoComposicao = isset($row[$idx_codigo_composicao]) ? trim($row[$idx_codigo_composicao]) : '';
            $descricaoComposicao = isset($row[$idx_descricao_composicao]) ? trim($row[$idx_descricao_composicao]) : '';
            $unidadeComposicao = isset($row[$idx_unidade_composicao]) ? trim($row[$idx_unidade_composicao]) : '';
            $tipoItem = isset($row[$idx_tipo_item]) ? trim($row[$idx_tipo_item]) : '';
            $codigoItem = isset($row[$idx_codigo_item]) ? trim($row[$idx_codigo_item]) : '';
            $descricaoItem = isset($row[$idx_descricao_item]) ? trim($row[$idx_descricao_item]) : '';
            $unidadeItem = isset($row[$idx_unidade_item]) ? trim($row[$idx_unidade_item]) : '';
            $coeficiente = isset($row[$idx_coeficiente]) ? trim($row[$idx_coeficiente]) : '';
            $precoUnitario = isset($row[$idx_preco_unitario]) ? trim($row[$idx_preco_unitario]) : '';

            // Se linha marca uma nova composição (tem código e descrição e tipoItem vazio)
            if ($codigoComposicao !== '' && $descricaoComposicao !== '' && ($tipoItem === '' || strtolower($tipoItem) === '')) {
                $currentCodigo = $codigoComposicao;
                $classComp = classificarServicoSinapi($descricaoComposicao, $unidadeComposicao);
                // inicializa composição caso não exista
                if (!isset($composicoes[$currentCodigo])) {
                    $composicoes[$currentCodigo] = [
                        'codigo' => $currentCodigo,
                        'descricao' => $descricaoComposicao,
                        'unidade' => $classComp['unidade'],
                        'grupo_id' => $classComp['grupo_id'],
                        'grupo_nome' => $classComp['grupo_nome'],
                        'subgrupo' => $classComp['subgrupo'],
                        'itens' => []
                    ];
                } else {
                    // possibilidade de atualizar descrição/unidade/classificação
                    $composicoes[$currentCodigo]['descricao'] = $descricaoComposicao;
                    $composicoes[$currentCodigo]['unidade'] = $classComp['unidade'];
                    $composicoes[$currentCodigo]['grupo_id'] = $classComp['grupo_id'];
                    $composicoes[$currentCodigo]['grupo_nome'] = $classComp['grupo_nome'];
                    $composicoes[$currentCodigo]['subgrupo'] = $classComp['subgrupo'];
                }
                continue;
            }

            // Se não veio código da composição mas temos currentCodigo e existe item (codigoItem ou tipoItem)
            if (($codigoComposicao === '' || $codigoComposicao === null) && $currentCodigo !== null && ($codigoItem !== '' || $tipoItem !== '')) {
                // use currentCodigo
            }

            // Adicionar item se existe composition context
            if ($currentCodigo !== null && ($codigoItem !== '' || $descricaoItem !== '')) {
                $classItem = classificarServicoSinapi($descricaoItem ?: $descricaoComposicao, $unidadeItem ?: $unidadeComposicao);

                $item = [
                    'tipo' => $tipoItem ?: 'INSUMO',
                    'codigo' => $codigoItem ?: '',
                    'descricao' => $descricaoItem ?: '',
                    'unidade' => $classItem['unidade'],
                    'coeficiente' => parse_number($coeficiente),
                    'preco_unitario' => parse_number($precoUnitario),
                    'grupo_id' => $classItem['grupo_id'],
                    'grupo_nome' => $classItem['grupo_nome'],
                    'subgrupo' => $classItem['subgrupo']
                ];

                $composicoes[$currentCodigo]['itens'][] = $item;
            }
        }

        // fim leitura
        fclose($handle);

        // -------------------------------------------
        // Preparar composicoes
        // -------------------------------------------
        $total = count($composicoes);
        $compsArray = array_values($composicoes);

        // ✅ Limitar a 50 composições para debug
        $limite = 50000000;
        $compsArray = array_slice($compsArray,0,$limite);

        // -------------------------------------------
        // Mapear para estrutura do seu MySQL
        // -------------------------------------------
        $servicos_final = [];

        // ✅ Função para extrair complemento da descrição
        function extrair_complemento($descricao)
        {
            // Divide pela primeira vírgula
            $partes = explode(',', $descricao, 2);

            // Se houver complemento, retorna limpo
            if (count($partes) > 1) {
                return trim($partes[1]);
            }

            return ""; // sem complemento
        }

        foreach ($compsArray as $comp) {

            $codigo = $comp['codigo'];
            $descricao = $comp['descricao'];
            $unidade = $comp['unidade'];

            $grupo_id = $comp['grupo_id'];
            $grupo_nome = $comp['grupo_nome'];

            $servico = [
                "codigo_servicos_formulario"        => $codigo,
                "nome_tabela_servicos"              => $descricao,
                "descricao_servicos"                => $descricao,
                "complemento_servicos"              => extrair_complemento($descricao), // ✅ AQUI,
                "sinonimo_servicos"                 => $descricao,
                "sigla_unidade_medida_servicos"     => $unidade,
                "descricao_unidade_medida_servicos" => $unidade,
                "grupo_servicos"                    => $grupo_id,
                "grupo_tipo_servicos"               => $grupo_nome,
                "descritivo_servico"                => $descricao,
                "memorial_executivo_servico"        => "Execução conforme SINAPI",
                "composicoes"                       => []
            ];

            foreach ($comp['itens'] as $item) {

                $quant = $item['coeficiente'];
                $preco = $item['preco_unitario'];
                $total_calc = $quant * $preco;

                $servico["composicoes"][] = [
                    "descricao_composicao"        => $item['descricao'],
                    "unidade_composicao"          => $item['unidade'],
                    "quantidade_composicao"       => $quant,
                    "preco_unitario_composicao"   => $preco,
                    "total_composicao"            => $total_calc,
                    "data_composicao"             => date("Y-m-d"),
                    "codigo_composicao_insumos"   => $item['codigo'],
                    "codigo_composicao_servicos"  => $codigo,
                    "codigo_servicos"             => $codigo,
                ];
            }

            $servicos_final[] = $servico;
        }

        // ✅ Resposta JSON dev | evitando estouro de memória
        $response = [
            'success' => true,
            'arquivo' => $csvName,
            'total_composicoes_no_arquivo' => $total,
            'mostrando' => count($compsArray),
            'servicos' => $servicos_final,
        ];

        $resultado = $importacao_sinapi_controladora->inserirDadosServicosSinapi($response);
        echo json_encode($resultado);

        // echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
}
?>