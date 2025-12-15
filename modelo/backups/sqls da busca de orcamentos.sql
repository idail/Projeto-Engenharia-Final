//$instrucaoBuscaOrcamentos = "select * from orcamento where descricao_orcamento like :recebe_descricao_orcamento and codigo_obra = :recebe_codigo_obra";


                // $instrucaoBuscaOrcamentos = "SELECT o.codigo_orcamento AS codigo, o.nivel_orcamento AS nivel, o.referencia_orcamento AS referencia, 
                // o.descricao_orcamento AS descricao, o.quantidade_orcada_orcamento AS quantidade, o.unidade_orcamento AS unidade, 
                // o.preco_unitario_orcamento AS preco_unitario, o.preco_total_orcamento AS preco_total, o.codigo_servicos_composicao_orcamento AS codigo_servico FROM 
                // orcamento AS o WHERE 
                // o.codigo_obra = :recebe_codigo_obra_orcamento_principal 
                // and o.nome_unidade_construtiva_orcamento like :recebe_nome_unidade_construtiva_orcamento_principal 
                // UNION ALL SELECT r.codigo_orcamento_reserva AS codigo_reserva, r.nivel_orcamento_reserva AS nivel_reserva,r.referencia_orcamento_reserva 
                // AS referencia_reserva, r.descricao_orcamento_reserva AS descricao_reserva,
                //  r.quantidade_orcada_orcamento_reserva AS quantidade_reserva, r.unidade_orcamento_reserva AS unidade_reserva,
                //   r.preco_unitario_orcamento_reserva AS preco_unitario_reserva, r.preco_total_orcamento_reserva AS preco_total_reserva, r.codigo_servicos_composicao_orcamento_reserva as codigo_servico
                //  FROM 
                //   orcamento_reserva AS r WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva and r.nome_unidade_construtiva_orcamento_reserva 
                //   like :recebe_nome_unidade_construtiva_orcamento_reserva";


                //esse sql mostra perfeitamente os filhos dos registros colados ou recortados

                // $instrucaoBuscaOrcamentos = 
                // "SELECT 
                // o.codigo_orcamento AS codigo,
                // o.nivel_orcamento AS nivel,
                // o.referencia_orcamento AS referencia,
                // o.descricao_orcamento AS descricao,
                // o.quantidade_orcada_orcamento AS quantidade,
                // o.unidade_orcamento AS unidade,
                // o.preco_unitario_orcamento AS preco_unitario,
                // o.preco_total_orcamento AS preco_total,
                // o.codigo_servicos_composicao_orcamento AS codigo_servico,
                // o.codigo_obra,
                // o.nome_unidade_construtiva_orcamento,
                // NULL AS registro_colado,
                // 0 AS ordenacao_base,
                // o.codigo_orcamento AS ordenacao_detalhe

                // FROM orcamento o
                // WHERE 
                // o.codigo_obra = :recebe_codigo_obra_orcamento_principal 
                // AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                // UNION ALL

                // SELECT 
                // r.codigo_orcamento_reserva AS codigo,
                // r.nivel_orcamento_reserva AS nivel,
                // r.referencia_orcamento_reserva AS referencia,
                // r.descricao_orcamento_reserva AS descricao,
                // r.quantidade_orcada_orcamento_reserva AS quantidade,
                // r.unidade_orcamento_reserva AS unidade,
                // r.preco_unitario_orcamento_reserva AS preco_unitario,
                // r.preco_total_orcamento_reserva AS preco_total,
                // r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                // r.codigo_obra_orcamento_reserva AS codigo_obra,
                // r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                // r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                // 1 AS ordenacao_base,

                // CASE 
                //     WHEN r.codigo_pai_colado_orcamento_reserva = 0 
                //         OR r.codigo_orcamento_reserva = r.codigo_pai_colado_orcamento_reserva
                //     THEN CAST(r.codigo_orcamento_reserva AS FLOAT)
                    
                //     ELSE CAST(r.codigo_pai_colado_orcamento_reserva AS FLOAT) 
                //         + 0.001 * ROW_NUMBER() OVER (
                //             PARTITION BY r.codigo_pai_colado_orcamento_reserva
                //             ORDER BY r.codigo_orcamento_reserva
                //         )
                // END AS ordenacao_detalhe

                // FROM orcamento_reserva r
                // WHERE 
                // r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva 
                // AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva

                // ORDER BY 
                // ordenacao_base,
                // ordenacao_detalhe;
                // ";

                //esse sql mostra corretamente filhos selecionados

                // $instrucaoBuscaOrcamentos = 
                // "SELECT 
                //     o.codigo_orcamento AS codigo,
                //     o.nivel_orcamento AS nivel,
                //     o.referencia_orcamento AS referencia,
                //     o.descricao_orcamento AS descricao,
                //     o.quantidade_orcada_orcamento AS quantidade,
                //     o.unidade_orcamento AS unidade,
                //     o.preco_unitario_orcamento AS preco_unitario,
                //     o.preco_total_orcamento AS preco_total,
                //     o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //     o.codigo_obra,
                //     o.nome_unidade_construtiva_orcamento,
                //     NULL AS registro_colado,
                //     0 AS ordenacao_base,
                //     o.codigo_orcamento AS ordenacao_detalhe

                // FROM orcamento o
                // WHERE 
                //     o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //     AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                // UNION ALL

                // SELECT 
                //     r.codigo_orcamento_reserva AS codigo,
                //     r.nivel_orcamento_reserva AS nivel,
                //     r.referencia_orcamento_reserva AS referencia,
                //     r.descricao_orcamento_reserva AS descricao,
                //     r.quantidade_orcada_orcamento_reserva AS quantidade,
                //     r.unidade_orcamento_reserva AS unidade,
                //     r.preco_unitario_orcamento_reserva AS preco_unitario,
                //     r.preco_total_orcamento_reserva AS preco_total,
                //     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //     r.codigo_obra_orcamento_reserva AS codigo_obra,
                //     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //     r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                //     1 AS ordenacao_base,

                //     CASE 
                //         -- Se não for colado nem filho de registro selecionado
                //         WHEN r.codigo_pai_colado_orcamento_reserva = 0 
                //             AND r.codigo_pai_registro_selecionado_orcamento_reserva = 0
                //         THEN CAST(r.codigo_orcamento_reserva AS FLOAT)

                //         -- Filhos de colado
                //         WHEN r.codigo_pai_colado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_colado_orcamento_reserva AS FLOAT) 
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_colado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )

                //         -- Filhos de registro selecionado
                //         WHEN r.codigo_pai_registro_selecionado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_registro_selecionado_orcamento_reserva AS FLOAT)
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_registro_selecionado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )

                //         ELSE CAST(r.codigo_orcamento_reserva AS FLOAT)
                //     END AS ordenacao_detalhe

                // FROM orcamento_reserva r
                // WHERE 
                //     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //     AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva

                // ORDER BY 
                //     ordenacao_base,
                //     ordenacao_detalhe;";

                //esse daqui nao funciona corretamente

                // "SELECT 
                //     o.codigo_orcamento AS codigo,
                //     o.nivel_orcamento AS nivel,
                //     o.referencia_orcamento AS referencia,
                //     o.descricao_orcamento AS descricao,
                //     o.quantidade_orcada_orcamento AS quantidade,
                //     o.unidade_orcamento AS unidade,
                //     o.preco_unitario_orcamento AS preco_unitario,
                //     o.preco_total_orcamento AS preco_total,
                //     o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //     o.codigo_obra,
                //     o.nome_unidade_construtiva_orcamento,
                //     NULL AS registro_colado,
                //     0 AS ordenacao_base,

                //     CASE 
                        
                //         WHEN o.codigo_pai_registro_selecionado_orcamento = 0
                //         THEN CAST(o.codigo_orcamento AS FLOAT)

                        
                //         ELSE CAST(o.codigo_pai_registro_selecionado_orcamento AS FLOAT)
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY o.codigo_pai_registro_selecionado_orcamento
                //                 ORDER BY o.codigo_orcamento
                //             )
                //     END AS ordenacao_detalhe

                // FROM orcamento o
                // WHERE 
                //     o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //     AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal


                // UNION ALL


                // SELECT 
                //     r.codigo_orcamento_reserva AS codigo,
                //     r.nivel_orcamento_reserva AS nivel,
                //     r.referencia_orcamento_reserva AS referencia,
                //     r.descricao_orcamento_reserva AS descricao,
                //     r.quantidade_orcada_orcamento_reserva AS quantidade,
                //     r.unidade_orcamento_reserva AS unidade,
                //     r.preco_unitario_orcamento_reserva AS preco_unitario,
                //     r.preco_total_orcamento_reserva AS preco_total,
                //     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //     r.codigo_obra_orcamento_reserva AS codigo_obra,
                //     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //     r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                //     1 AS ordenacao_base,

                //     CASE 
                        
                //         WHEN r.codigo_pai_colado_orcamento_reserva = 0 AND r.codigo_pai_registro_selecionado_orcamento_reserva = 0
                //         THEN CAST(r.codigo_orcamento_reserva AS FLOAT)

                        
                //         WHEN r.codigo_pai_colado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_colado_orcamento_reserva AS FLOAT) 
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_colado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )

                        
                //         WHEN r.codigo_pai_registro_selecionado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_registro_selecionado_orcamento_reserva AS FLOAT)
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_registro_selecionado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )

                //         ELSE CAST(r.codigo_orcamento_reserva AS FLOAT)
                //     END AS ordenacao_detalhe

                // FROM orcamento_reserva r
                // WHERE 
                //     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //     AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                // ORDER BY `referencia` ASC;";

                //funcionou parcialmente

// "SELECT 
//                     o.codigo_orcamento AS codigo,
//                     o.nivel_orcamento AS nivel,
//                     o.referencia_orcamento AS referencia,
//                     o.descricao_orcamento AS descricao,
//                     o.quantidade_orcada_orcamento AS quantidade,
//                     o.unidade_orcamento AS unidade,
//                     o.preco_unitario_orcamento AS preco_unitario,
//                     o.preco_total_orcamento AS preco_total,
//                     o.codigo_servicos_composicao_orcamento AS codigo_servico,
//                     o.codigo_obra,
//                     o.nome_unidade_construtiva_orcamento,
//                     NULL AS registro_colado,
//                     0 AS ordenacao_base,

//                     CASE 
//                         WHEN o.codigo_pai_registro_selecionado_orcamento = 0
//                         THEN CAST(o.codigo_orcamento AS FLOAT)
//                         ELSE CAST(o.codigo_pai_registro_selecionado_orcamento AS FLOAT)
//                             + 0.001 * ROW_NUMBER() OVER (
//                                 PARTITION BY o.codigo_pai_registro_selecionado_orcamento
//                                 ORDER BY o.codigo_orcamento
//                             )
//                     END AS ordenacao_detalhe

//                 FROM orcamento o
//                 WHERE 
//                     o.codigo_obra = :recebe_codigo_obra_orcamento_principal
//                     AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

//                 UNION ALL

//                 SELECT 
//                     r.codigo_orcamento_reserva AS codigo,
//                     r.nivel_orcamento_reserva AS nivel,
//                     r.referencia_orcamento_reserva AS referencia,
//                     r.descricao_orcamento_reserva AS descricao,
//                     r.quantidade_orcada_orcamento_reserva AS quantidade,
//                     r.unidade_orcamento_reserva AS unidade,
//                     r.preco_unitario_orcamento_reserva AS preco_unitario,
//                     r.preco_total_orcamento_reserva AS preco_total,
//                     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
//                     r.codigo_obra_orcamento_reserva AS codigo_obra,
//                     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
//                     r.codigo_pai_colado_orcamento_reserva AS registro_colado,
//                     1 AS ordenacao_base,

//                     CASE 
//                         WHEN r.codigo_pai_colado_orcamento_reserva = 0 AND r.codigo_pai_registro_selecionado_orcamento_reserva = 0
//                         THEN CAST(r.codigo_orcamento_reserva AS FLOAT)
//                         WHEN r.codigo_pai_colado_orcamento_reserva > 0
//                         THEN CAST(r.codigo_pai_colado_orcamento_reserva AS FLOAT) 
//                             + 0.001 * ROW_NUMBER() OVER (
//                                 PARTITION BY r.codigo_pai_colado_orcamento_reserva
//                                 ORDER BY r.codigo_orcamento_reserva
//                             )
//                         WHEN r.codigo_pai_registro_selecionado_orcamento_reserva > 0
//                         THEN CAST(r.codigo_pai_registro_selecionado_orcamento_reserva AS FLOAT)
//                             + 0.001 * ROW_NUMBER() OVER (
//                                 PARTITION BY r.codigo_pai_registro_selecionado_orcamento_reserva
//                                 ORDER BY r.codigo_orcamento_reserva
//                             )
//                         ELSE CAST(r.codigo_orcamento_reserva AS FLOAT)
//                     END AS ordenacao_detalhe

//                 FROM orcamento_reserva r
//                 WHERE 
//                     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
//                     AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva

//                 -- Ordenação final ajustada para referencia hierárquica
//                 ORDER BY 
//                 CAST(SUBSTRING_INDEX(referencia, '.', 1) AS UNSIGNED),
//                 CAST(COALESCE(NULLIF(SUBSTRING_INDEX(referencia, '.', -1), referencia), '0') AS UNSIGNED),
//                 nivel,
//                 ordenacao_base,
//                 ordenacao_detalhe;"























                // $instrucaoBuscaOrcamentos = 
                // "SELECT 
                //     o.codigo_orcamento AS codigo,
                //     o.nivel_orcamento AS nivel,
                //     o.referencia_orcamento AS referencia,
                //     o.descricao_orcamento AS descricao,
                //     o.quantidade_orcada_orcamento AS quantidade,
                //     o.unidade_orcamento AS unidade,
                //     o.preco_unitario_orcamento AS preco_unitario,
                //     o.preco_total_orcamento AS preco_total,
                //     o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //     o.codigo_obra,
                //     o.nome_unidade_construtiva_orcamento,
                //     NULL AS registro_colado,
                //     0 AS ordenacao_base,

                //     CASE 
                //         WHEN o.codigo_pai_registro_selecionado_orcamento = 0
                //         THEN CAST(o.codigo_orcamento AS FLOAT)
                //         ELSE CAST(o.codigo_pai_registro_selecionado_orcamento AS FLOAT)
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY o.codigo_pai_registro_selecionado_orcamento
                //                 ORDER BY o.codigo_orcamento
                //             )
                //     END AS ordenacao_detalhe

                // FROM orcamento o
                // WHERE 
                //     o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //     AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                // UNION ALL

                // SELECT 
                //     r.codigo_orcamento_reserva AS codigo,
                //     r.nivel_orcamento_reserva AS nivel,
                //     r.referencia_orcamento_reserva AS referencia,
                //     r.descricao_orcamento_reserva AS descricao,
                //     r.quantidade_orcada_orcamento_reserva AS quantidade,
                //     r.unidade_orcamento_reserva AS unidade,
                //     r.preco_unitario_orcamento_reserva AS preco_unitario,
                //     r.preco_total_orcamento_reserva AS preco_total,
                //     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //     r.codigo_obra_orcamento_reserva AS codigo_obra,
                //     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //     r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                //     1 AS ordenacao_base,

                //     CASE 
                //         WHEN r.codigo_pai_colado_orcamento_reserva = 0 AND r.codigo_pai_registro_selecionado_orcamento_reserva = 0
                //         THEN CAST(r.codigo_orcamento_reserva AS FLOAT)
                //         WHEN r.codigo_pai_colado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_colado_orcamento_reserva AS FLOAT) 
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_colado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )
                //         WHEN r.codigo_pai_registro_selecionado_orcamento_reserva > 0
                //         THEN CAST(r.codigo_pai_registro_selecionado_orcamento_reserva AS FLOAT)
                //             + 0.001 * ROW_NUMBER() OVER (
                //                 PARTITION BY r.codigo_pai_registro_selecionado_orcamento_reserva
                //                 ORDER BY r.codigo_orcamento_reserva
                //             )
                //         ELSE CAST(r.codigo_orcamento_reserva AS FLOAT)
                //     END AS ordenacao_detalhe

                // FROM orcamento_reserva r
                // WHERE 
                //     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //     AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva

                // ORDER BY
                // CAST(SUBSTRING_INDEX(referencia, '.', 1) AS UNSIGNED),
                // CAST(
                //     CASE 
                //         WHEN referencia LIKE '%.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 2), '.', -1)
                //         ELSE '0'
                //     END AS UNSIGNED
                // ),
                // CAST(
                //     CASE 
                //         WHEN referencia LIKE '%.%.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 3), '.', -1)
                //         ELSE '0'
                //     END AS UNSIGNED
                // ),
                // CAST(
                //     CASE 
                //         WHEN referencia LIKE '%.%.%.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 4), '.', -1)
                //         ELSE '0'
                //     END AS UNSIGNED
                // ),
                // CAST(
                //     CASE 
                //         WHEN referencia LIKE '%.%.%.%.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 5), '.', -1)
                //         ELSE '0'
                //     END AS UNSIGNED
                // ),
                // nivel,
                // ordenacao_base,
                // ordenacao_detalhe;
                // ";

                // $instrucaoBuscaOrcamentos = 
                // "SELECT 
                //     o.codigo_orcamento AS codigo,
                //     o.nivel_orcamento AS nivel,
                //     o.referencia_orcamento AS referencia,
                //     o.descricao_orcamento AS descricao,
                //     o.quantidade_orcada_orcamento AS quantidade,
                //     o.unidade_orcamento AS unidade,
                //     o.preco_unitario_orcamento AS preco_unitario,
                //     o.preco_total_orcamento AS preco_total,
                //     o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //     o.codigo_obra,
                //     o.nome_unidade_construtiva_orcamento,
                //     NULL AS registro_colado,
                //     0 AS ordenacao_base,

                //     CAST(o.codigo_orcamento AS FLOAT)
                //     + CASE 
                //         WHEN o.codigo_pai_registro_selecionado_orcamento > 0 
                //         THEN 0.001 * ROW_NUMBER() OVER (
                //             PARTITION BY o.codigo_pai_registro_selecionado_orcamento
                //             ORDER BY o.codigo_orcamento
                //         )
                //         ELSE 0
                //     END AS ordenacao_detalhe

                // FROM orcamento o
                // WHERE 
                //     o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //     AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                // UNION ALL

                // SELECT 
                //     r.codigo_orcamento_reserva AS codigo,
                //     r.nivel_orcamento_reserva AS nivel,
                //     r.referencia_orcamento_reserva AS referencia,
                //     r.descricao_orcamento_reserva AS descricao,
                //     r.quantidade_orcada_orcamento_reserva AS quantidade,
                //     r.unidade_orcamento_reserva AS unidade,
                //     r.preco_unitario_orcamento_reserva AS preco_unitario,
                //     r.preco_total_orcamento_reserva AS preco_total,
                //     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //     r.codigo_obra_orcamento_reserva AS codigo_obra,
                //     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //     r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                //     1 AS ordenacao_base,

                //     CAST(COALESCE(NULLIF(r.codigo_pai_colado_orcamento_reserva, 0), r.codigo_orcamento_reserva) AS FLOAT)
                //     + CASE 
                //         WHEN r.codigo_pai_colado_orcamento_reserva > 0 
                //         THEN 0.001 * ROW_NUMBER() OVER (
                //             PARTITION BY r.codigo_pai_colado_orcamento_reserva
                //             ORDER BY r.codigo_orcamento_reserva
                //         )
                //         WHEN r.codigo_pai_registro_selecionado_orcamento_reserva > 0
                //         THEN 0.001 * ROW_NUMBER() OVER (
                //             PARTITION BY r.codigo_pai_registro_selecionado_orcamento_reserva
                //             ORDER BY r.codigo_orcamento_reserva
                //         )
                //         ELSE 0
                //     END AS ordenacao_detalhe

                // FROM orcamento_reserva r
                // WHERE 
                //     r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //     AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva

                // ORDER BY
                //     ordenacao_base,
                //     ordenacao_detalhe;";

                // $instrucaoBuscaOrcamentos = 
                // "SELECT 
                //     codigo,
                //     nivel,
                //     referencia,
                //     descricao,
                //     quantidade,
                //     unidade,
                //     preco_unitario,
                //     preco_total,
                //     codigo_servico,
                //     codigo_obra,
                //     nome_unidade_construtiva_orcamento,
                //     registro_colado,
                //     ordenacao_base,
                //     referencia AS ordenacao_final

                // FROM (
                //     SELECT 
                //         o.codigo_orcamento AS codigo,
                //         o.nivel_orcamento AS nivel,
                //         o.referencia_orcamento AS referencia,
                //         o.descricao_orcamento AS descricao,
                //         o.quantidade_orcada_orcamento AS quantidade,
                //         o.unidade_orcamento AS unidade,
                //         o.preco_unitario_orcamento AS preco_unitario,
                //         o.preco_total_orcamento AS preco_total,
                //         o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //         o.codigo_obra,
                //         o.nome_unidade_construtiva_orcamento,
                //         NULL AS registro_colado,
                //         0 AS ordenacao_base
                //     FROM orcamento o
                //     WHERE 
                //         o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //         AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                //     UNION ALL

                //     SELECT 
                //         r.codigo_orcamento_reserva AS codigo,
                //         r.nivel_orcamento_reserva AS nivel,
                //         r.referencia_orcamento_reserva AS referencia,
                //         r.descricao_orcamento_reserva AS descricao,
                //         r.quantidade_orcada_orcamento_reserva AS quantidade,
                //         r.unidade_orcamento_reserva AS unidade,
                //         r.preco_unitario_orcamento_reserva AS preco_unitario,
                //         r.preco_total_orcamento_reserva AS preco_total,
                //         r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //         r.codigo_obra_orcamento_reserva AS codigo_obra,
                //         r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //         r.codigo_pai_colado_orcamento_reserva AS registro_colado,
                //         1 AS ordenacao_base
                //     FROM orcamento_reserva r
                //     WHERE 
                //         r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //         AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                // ) AS todos_registros

                // ORDER BY 
                //     ordenacao_base,
                //     referencia;";

                $instrucaoBuscaOrcamentos = 
            //     "SELECT 
            //     o.codigo_orcamento AS codigo,
            //     o.nivel_orcamento AS nivel,
            //     o.referencia_orcamento AS referencia,
            //     o.descricao_orcamento AS descricao,
            //     o.quantidade_orcada_orcamento AS quantidade,
            //     o.unidade_orcamento AS unidade,
            //     o.preco_unitario_orcamento AS preco_unitario,
            //     o.preco_total_orcamento AS preco_total,
            //     o.codigo_servicos_composicao_orcamento AS codigo_servico,
            //     o.codigo_obra AS codigo_obra,
            //     o.nome_unidade_construtiva_orcamento AS nome_unidade_construtiva_orcamento,
            //     NULL AS registro_colado,
            //     0 AS ordenacao_base,
            //     SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS referencia_pai
            // FROM orcamento AS o
            // WHERE o.codigo_obra = :recebe_codigo_obra_orcamento_principal

            // UNION ALL

            // SELECT 
            //     r.codigo_orcamento_reserva AS codigo,
            //     r.nivel_orcamento_reserva AS nivel,
            //     r.referencia_orcamento_reserva AS referencia,
            //     r.descricao_orcamento_reserva AS descricao,
            //     r.quantidade_orcada_orcamento_reserva AS quantidade,
            //     r.unidade_orcamento_reserva AS unidade,
            //     r.preco_unitario_orcamento_reserva AS preco_unitario,
            //     r.preco_total_orcamento_reserva AS preco_total,
            //     r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
            //     r.codigo_obra_orcamento_reserva AS codigo_obra,
            //     r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
            //     r.registro_colado_orcamento_reserva AS registro_colado,
            //     1 AS ordenacao_base,
            //     SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai
            // FROM orcamento_reserva AS r
            // WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva

            // ORDER BY 
            //     CAST(referencia_pai AS UNSIGNED),
            //     CASE 
            //         WHEN nivel = 1 THEN 1
            //         WHEN nivel = 4 THEN 2
            //         WHEN nivel = 2 THEN 3
            //         WHEN nivel = 3 THEN 4
            //         ELSE 5
            //     END,
            //     CAST(SUBSTRING_INDEX(referencia, '.', 1) AS UNSIGNED),
            //     CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 2), '.', -1) AS UNSIGNED),
            //     CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(referencia, '.', 3), '.', -1) AS UNSIGNED);";

// "SELECT 
                //     codigo,
                //     nivel,
                //     referencia,
                //     descricao,
                //     quantidade,
                //     unidade,
                //     preco_unitario,
                //     preco_total,
                //     codigo_servico,
                //     codigo_obra,
                //     nome_unidade_construtiva_orcamento,
                //     registro_colado,
                //     ordenacao_base,
                //     referencia_pai,
                //     caminho
                // FROM (
                //     SELECT 
                //         o.codigo_orcamento AS codigo,
                //         o.nivel_orcamento AS nivel,
                //         o.referencia_orcamento AS referencia,
                //         o.descricao_orcamento AS descricao,
                //         o.quantidade_orcada_orcamento AS quantidade,
                //         o.unidade_orcamento AS unidade,
                //         o.preco_unitario_orcamento AS preco_unitario,
                //         o.preco_total_orcamento AS preco_total,
                //         o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //         o.codigo_obra AS codigo_obra,
                //         o.nome_unidade_construtiva_orcamento AS nome_unidade_construtiva_orcamento,
                //         NULL AS registro_colado,
                //         0 AS ordenacao_base,
                //         SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS referencia_pai,
                //         o.referencia_orcamento AS caminho
                //     FROM orcamento o
                //     WHERE 
                //         o.codigo_obra = :recebe_codigo_obra_orcamento_principal
                //         AND o.nome_unidade_construtiva_orcamento = :recebe_nome_unidade_construtiva_orcamento_principal

                //     UNION ALL

                //     SELECT 
                //         r.codigo_orcamento_reserva AS codigo,
                //         r.nivel_orcamento_reserva AS nivel,
                //         r.referencia_orcamento_reserva AS referencia,
                //         r.descricao_orcamento_reserva AS descricao,
                //         r.quantidade_orcada_orcamento_reserva AS quantidade,
                //         r.unidade_orcamento_reserva AS unidade,
                //         r.preco_unitario_orcamento_reserva AS preco_unitario,
                //         r.preco_total_orcamento_reserva AS preco_total,
                //         r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //         r.codigo_obra_orcamento_reserva AS codigo_obra,
                //         r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //         r.registro_colado_orcamento_reserva AS registro_colado,
                //         1 AS ordenacao_base,
                //         SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
                //         r.referencia_orcamento_reserva AS caminho
                //     FROM orcamento_reserva r
                //     WHERE 
                //         r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                //         AND r.nome_unidade_construtiva_orcamento_reserva = :recebe_nome_unidade_construtiva_orcamento_reserva
                // ) AS dados
                // ORDER BY 
                //     caminho;
                // ";

                //esse sql funciona perfeitamente porém faltava o filtro pelo nome da unidade construtiva

                // "SELECT 
                //     codigo,
                //     nivel,
                //     referencia,
                //     descricao,
                //     quantidade,
                //     unidade,
                //     preco_unitario,
                //     preco_total,
                //     codigo_servico,
                //     codigo_obra,
                //     nome_unidade_construtiva_orcamento,
                //     registro_colado,
                //     ordenacao_base,
                //     referencia_pai,
                //     caminho
                // FROM (
                //     SELECT 
                //         o.codigo_orcamento AS codigo,
                //         o.nivel_orcamento AS nivel,
                //         o.referencia_orcamento AS referencia,
                //         o.descricao_orcamento AS descricao,
                //         o.quantidade_orcada_orcamento AS quantidade,
                //         o.unidade_orcamento AS unidade,
                //         o.preco_unitario_orcamento AS preco_unitario,
                //         o.preco_total_orcamento AS preco_total,
                //         o.codigo_servicos_composicao_orcamento AS codigo_servico,
                //         o.codigo_obra AS codigo_obra,
                //         o.nome_unidade_construtiva_orcamento AS nome_unidade_construtiva_orcamento,
                //         NULL AS registro_colado,
                //         0 AS ordenacao_base,
                //         SUBSTRING_INDEX(o.referencia_orcamento, '.', 1) AS referencia_pai,
                //         o.referencia_orcamento AS caminho
                //     FROM orcamento o
                //     WHERE o.codigo_obra = :recebe_codigo_obra_orcamento_principal

                //     UNION ALL

                //     SELECT 
                //         r.codigo_orcamento_reserva AS codigo,
                //         r.nivel_orcamento_reserva AS nivel,
                //         r.referencia_orcamento_reserva AS referencia,
                //         r.descricao_orcamento_reserva AS descricao,
                //         r.quantidade_orcada_orcamento_reserva AS quantidade,
                //         r.unidade_orcamento_reserva AS unidade,
                //         r.preco_unitario_orcamento_reserva AS preco_unitario,
                //         r.preco_total_orcamento_reserva AS preco_total,
                //         r.codigo_servicos_composicao_orcamento_reserva AS codigo_servico,
                //         r.codigo_obra_orcamento_reserva AS codigo_obra,
                //         r.nome_unidade_construtiva_orcamento_reserva AS nome_unidade_construtiva_orcamento,
                //         r.registro_colado_orcamento_reserva AS registro_colado,
                //         1 AS ordenacao_base,
                //         SUBSTRING_INDEX(r.referencia_orcamento_reserva, '.', 1) AS referencia_pai,
                //         r.referencia_orcamento_reserva AS caminho
                //     FROM orcamento_reserva r
                //     WHERE r.codigo_obra_orcamento_reserva = :recebe_codigo_obra_orcamento_reserva
                // ) AS dados
                // ORDER BY 
                //     caminho;";