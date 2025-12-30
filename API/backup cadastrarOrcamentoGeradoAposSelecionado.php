public function cadastrarOrcamentoGeradoAposSelecionado()
    {
        if ($this->getGravacao_Registros_Reserva()) {
            $tabela = "orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $descricao = "descricao_orcamento_reserva";
            $quantidade = "quantidade_orcada_orcamento_reserva";
            $unidade = "unidade_orcamento_reserva";
            $preco_unitario = "preco_unitario_orcamento_reserva";
            $preco_total = "preco_total_orcamento_reserva";
            $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
            $codigo_obra = "codigo_obra_orcamento_reserva";
            $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
            $registro_colado = "registro_colado_orcamento_reserva";
            $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
            $registro_selecionado = "registro_selecionado_orcamento_reserva";
            $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
            $codigo_usuario = "codigo_usuario_orcamento_reserva";
            // $this->setVerifica_Nome_Tabela_Orcamento("orcamento_reserva");
            $verifica = "entrou aqui pois e para gravar reserva 1";
        } else if ($this->getGravacao_Registros_Reserva() === false) {
            $tabela = "orcamento";
            $codigo = "codigo_orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $descricao = "descricao_orcamento";
            $quantidade = "quantidade_orcada_orcamento";
            $unidade = "unidade_orcamento";
            $preco_unitario = "preco_unitario_orcamento";
            $preco_total = "preco_total_orcamento";
            $codigo_servico = "codigo_servicos_composicao_orcamento";
            $codigo_obra = "codigo_obra";
            $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento";
            $registro_colado = "registro_colado_orcamento";
            $codigo_pai_colado = "codigo_pai_colado_orcamento";
            $registro_selecionado = "registro_selecionado_orcamento";
            $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento";
            $codigo_usuario = "codigo_usuario_orcamento";
            // $this->setVerifica_Nome_Tabela_Orcamento("orcamento");
            $verifica = "entrou aqui pois e para gravar principal";
        }
        // else if ($this->getGravacao_Registros_Reserva() === false && $this->getNivel_Grupo() === "servico") {
        //     $tabela = "orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $descricao = "descricao_orcamento_reserva";
        //     $quantidade = "quantidade_orcada_orcamento_reserva";
        //     $unidade = "unidade_orcamento_reserva";
        //     $preco_unitario = "preco_unitario_orcamento_reserva";
        //     $preco_total = "preco_total_orcamento_reserva";
        //     $codigo_servico = "codigo_servicos_composicao_orcamento_reserva";
        //     $codigo_obra = "codigo_obra_orcamento_reserva";
        //     $nome_unidade_construtiva = "nome_unidade_construtiva_orcamento_reserva";
        //     $registro_colado = "registro_colado_orcamento_reserva";
        //     $codigo_pai_colado = "codigo_pai_colado_orcamento_reserva";
        //     $registro_selecionado = "registro_selecionado_orcamento_reserva";
        //     $codigo_pai_selecionado = "codigo_pai_registro_selecionado_orcamento_reserva";
        //     $codigo_usuario = "codigo_usuario_orcamento_reserva";
        //     $verifica = "entrou aqui pois e para gravar reserva 2";
        // }

        if ($this->getNivel_Grupo() === "celula_construtiva") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "etapa") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "subetapa") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao},
                {$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado},{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,
                :recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        } else if ($this->getNivel_Grupo() === "servico") {
            for ($i = 0; $i < count($this->registros_reorganizar_orcamento_selecionado); $i++) {
                $instrucao_cadastra_orcamento_gerado_apos_selecionado = "insert into {$tabela} ({$nivel},{$referencia},{$descricao}
                ,{$quantidade},{$unidade},{$preco_unitario},{$preco_total},{$codigo_servico},{$codigo_obra},{$nome_unidade_construtiva},{$registro_selecionado},{$codigo_pai_selecionado}
                ,{$codigo_usuario})values(:recebe_nivel,:recebe_referencia,:recebe_descricao,:recebe_quantidade,:recebe_unidade,:recebe_preco_unitario,:recebe_preco_total,
                :recebe_codigo_servico,:recebe_codigo_obra,:recebe_nome_unidade_construtiva,:recebe_registro_selecionado,:recebe_pai_selecionado,:recebe_codigo_usuario)";
                $comando_cadastra_orcamento_gerado_apos_selecionado = Conexao::Obtem()->prepare($instrucao_cadastra_orcamento_gerado_apos_selecionado);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nivel", $this->registros_reorganizar_orcamento_selecionado[$i]["nivel"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_referencia", $this->registros_reorganizar_orcamento_selecionado[$i]["referencia"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_descricao", $this->registros_reorganizar_orcamento_selecionado[$i]["descricao"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_quantidade", $this->registros_reorganizar_orcamento_selecionado[$i]["quantidade"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_unidade", $this->registros_reorganizar_orcamento_selecionado[$i]["unidade"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_preco_unitario", $this->registros_reorganizar_orcamento_selecionado[$i]["preco_unitario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_preco_total", $this->registros_reorganizar_orcamento_selecionado[$i]["preco_total"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_servico", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_servico"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_obra", $this->registros_reorganizar_orcamento_selecionado[$i]["codigo_obra"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_nome_unidade_construtiva", $this->registros_reorganizar_orcamento_selecionado[$i]["nome_unidade_construtiva"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_registro_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["registro_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_pai_selecionado", $this->registros_reorganizar_orcamento_selecionado[$i]["pai_selecionado"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->bindValue(":recebe_codigo_usuario", $_SESSION["codigo_usuario"]);
                $comando_cadastra_orcamento_gerado_apos_selecionado->execute();
                $resultado_cadastra_orcamento_gerado_apos_selecionado[] = Conexao::Obtem()->lastInsertId();
            }
        }

        return $resultado_cadastra_orcamento_gerado_apos_selecionado;
    }