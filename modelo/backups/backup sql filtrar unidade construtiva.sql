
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
        LEFT JOIN composicao cmp 
            ON cmp.codigo_servicos = ore.codigo_servicos_composicao_orcamento_reserva
        INNER JOIN controle_registro_reserva cr 
            ON cr.codigo_obra_registro_reserva = ore.codigo_obra_orcamento_reserva
        WHERE ore.codigo_obra_orcamento_reserva = :obra
    ";

            if ($unidadeConstrutiva) {
                // Ajuste: filtro agora usando o campo correto da tabela orcamento_reserva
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
        ORDER BY
            codigo_pai, referencia
    ";