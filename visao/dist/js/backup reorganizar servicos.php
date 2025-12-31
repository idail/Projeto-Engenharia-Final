// if($recebe_nivel_orcamento_pai >= 4)
            // {
            //     $busca_registros_reorganizar =
            //         "SELECT 
            //     {$coluna['codigo_obra']}, 
            //     {$coluna['referencia_orcamento']}, 
            //     {$coluna['nivel']}, 
            //     {$coluna['codigo_orcamento']}, 
            //     {$coluna['descricao_orcamento']},
            //     {$coluna['quantidade_orcamento']},
            //     {$coluna['unidade_orcamento']},
            //     {$coluna['preco_unitario_orcamento']},
            //     {$coluna['preco_total_orcamento']},
            //     {$coluna['codigo_servicos']}
            //     FROM {$tabela} where {$coluna['codigo_obra']} = :codigo_obra
            //     and {$coluna['nome_unidade']} = :nome_unidade and {$coluna['nivel']} = :nivel_pai
            //     and {$coluna['codigo_orcamento']} > :codigo_orcamento_pai order by {$coluna['nivel']},{$coluna['referencia_orcamento']}";
            //     $comando_busca_registros_reorganizar = Conexao::Obtem()->prepare($busca_registros_reorganizar);
            //     $comando_busca_registros_reorganizar->bindValue(":codigo_obra", $resultado_pai["codigo_obra_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":nome_unidade", $resultado_pai["nome_unidade_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":nivel_pai", $resultado_pai["nivel_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":codigo_orcamento_pai", $resultado_pai["codigo_orcamento_pai"]);
            //     // $comando_busca_registros_reorganizar->bindValue(":referencia_pai", $resultado_pai["referencia_pai"]);
            //     $comando_busca_registros_reorganizar->execute();
            //     $resultado_busca_registros_reorganizar = $comando_busca_registros_reorganizar->fetchAll(PDO::FETCH_ASSOC);
            // }else{
            // $busca_registros_reorganizar =
            //         "SELECT 
            //     {$coluna['codigo_obra']}, 
            //     {$coluna['referencia_orcamento']}, 
            //     {$coluna['nivel']}, 
            //     {$coluna['codigo_orcamento']}, 
            //     {$coluna['descricao_orcamento']},
            //     {$coluna['quantidade_orcamento']},
            //     {$coluna['unidade_orcamento']},
            //     {$coluna['preco_unitario_orcamento']},
            //     {$coluna['preco_total_orcamento']},
            //     {$coluna['codigo_servicos']}
            //     FROM {$tabela}
            //     WHERE {$coluna['codigo_obra']} = :codigo_obra
            //     AND {$coluna['nome_unidade']} = :nome_unidade
            //     AND (
            //             {$coluna['nivel']} > :nivel_pai
            //             OR 
            //             ({$coluna['nivel']} > :nivel_pai AND {$coluna['referencia_orcamento']} >= :referencia_pai)
            //         )
            //     ORDER BY {$coluna['nivel']}, {$coluna['referencia_orcamento']}";
            //     $comando_busca_registros_reorganizar = Conexao::Obtem()->prepare($busca_registros_reorganizar);
            //     $comando_busca_registros_reorganizar->bindValue(":codigo_obra", $resultado_pai["codigo_obra_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":nome_unidade", $resultado_pai["nome_unidade_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":nivel_pai", $resultado_pai["nivel_pai"]);
            //     $comando_busca_registros_reorganizar->bindValue(":referencia_pai", $resultado_pai["referencia_pai"]);
            //     $comando_busca_registros_reorganizar->execute();
            //     $resultado_busca_registros_reorganizar = $comando_busca_registros_reorganizar->fetchAll(PDO::FETCH_ASSOC);
            // }