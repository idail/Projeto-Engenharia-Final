public function atualizarRegistrosServicosOrcamentosAbaixoRegistroSelecionado()
    {
        // if ($this->getVerifica_Nome_Tabela_Orcamento() === "orcamento") {
        //     $tabela = "orcamento";
        //     $nivel = "nivel_orcamento";
        //     $referencia = "referencia_orcamento";
        //     $codigo = "codigo_orcamento";
        //     $codigo_pai = "codigo_pai_colado_orcamento";
        // } else {
        //     $tabela = "orcamento_reserva";
        //     $nivel = "nivel_orcamento_reserva";
        //     $referencia = "referencia_orcamento_reserva";
        //     $codigo = "codigo_orcamento_reserva";
        //     $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        // }

        if ($this->getGravacao_Registros_Reserva()) {
            $tabela = "orcamento_reserva";
            $nivel = "nivel_orcamento_reserva";
            $referencia = "referencia_orcamento_reserva";
            $codigo = "codigo_orcamento_reserva";
            $codigo_pai = "codigo_pai_colado_orcamento_reserva";
        } else {
            $tabela = "orcamento";
            $nivel = "nivel_orcamento";
            $referencia = "referencia_orcamento";
            $codigo = "codigo_orcamento";
            $codigo_pai = "codigo_pai_colado_orcamento";
        }

        try {
            $valores = array();
            for ($i = 0; $i < count($this->getRegistros_Copiados_Recortados()); $i++) {
                $recebe_registro_atualizar = $this->getRegistros_Copiados_Recortados()[$i];
                array_push($valores, $recebe_registro_atualizar);
                $atualizar_orcamentos_reorganizados_colados =
                    "update {$tabela} set {$nivel} = :recebe_nivel_orcamento,
                {$referencia} = :recebe_referencia_orcamento where {$codigo} = :recebe_codigo_orcamento";
                $comando_atualizar_orcamentos_reorganizados_colados = Conexao::Obtem()->prepare($atualizar_orcamentos_reorganizados_colados);


                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_nivel_orcamento", $recebe_registro_atualizar["novo_nivel_servico_atualizado_abaixo_selecionado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_referencia_orcamento", $recebe_registro_atualizar["referencia_servico_atualizado_abaixo_selecionado"]);
                $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_orcamento", $recebe_registro_atualizar["codigo_servico_atualizado_abaixo_selecionado"]);
                // $comando_atualizar_orcamentos_reorganizados_colados->bindValue(":recebe_codigo_pai_colado_orcamento_reserva", $recebe_registro_atualizar["codigo_servico_colado_gravado"]);
                $resultado_atualizar_orcamentos_reorganizados_colados[] = $comando_atualizar_orcamentos_reorganizados_colados->execute();
            }
            return $resultado_atualizar_orcamentos_reorganizados_colados;
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }