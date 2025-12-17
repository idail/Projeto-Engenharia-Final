<?php
require("Conexao.php");

class ControleRegistroReserva
{
    private $codigo_registro_reserva;
    private $controle_registro_reserva;
    private $codigo_obra_registro_reserva;
    private $codigo_unidade_construtiva_registro_reserva;
    private $nivel_registro_reserva;
    private $nome_unidade_construtiva_registro_reserva;
    private $codigo_unidade_construtiva_atualiza_orcamento = [];
    private $nome_unidade_construtiva_atualiza_orcamento = [];

    public function setCodigo_Registro_Reserva($codigo_registro_reserva)
    {
        $this->codigo_registro_reserva = $codigo_registro_reserva;
    }

    public function getCodigo_Registro_Reserva()
    {
        return $this->codigo_registro_reserva;
    }

    public function setControle_Registro_Reserva($controle_registro_reserva)
    {
        $this->controle_registro_reserva = $controle_registro_reserva;
    }

    public function getControle_Registro_Reserva()
    {
        return $this->controle_registro_reserva;
    }

    public function setCodigo_Obra_Registro_Reserva($codigo_obra_registro_reserva)
    {
        $this->codigo_obra_registro_reserva = $codigo_obra_registro_reserva;
    }

    public function getCodigo_Obra_Registro_Reserva()
    {
        return $this->codigo_obra_registro_reserva;
    }

    public function setCodigo_Unidade_Construtiva_Registro_Reserva($codigo_unidade_construtiva_registro_reserva)
    {
        $this->codigo_unidade_construtiva_registro_reserva = $codigo_unidade_construtiva_registro_reserva;
    }

    public function getCodigo_Unidade_Construtiva_Registro_Reserva()
    {
        return $this->codigo_unidade_construtiva_registro_reserva;
    }

    public function setNivel_Registro_Reserva($nivel_registro_reserva)
    {
        $this->nivel_registro_reserva = $nivel_registro_reserva;
    }

    public function getNivel_Registro_Reserva()
    {
        return $this->nivel_registro_reserva;
    }

    public function setNome_Unidade_Construtiva_Registro_Reserva($nome_unidade_construtiva_registro_reserva)
    {
        $this->nome_unidade_construtiva_registro_reserva = $nome_unidade_construtiva_registro_reserva;
    }

    public function getNome_Unidade_Construtiva_Registro_Reserva()
    {
        return $this->nome_unidade_construtiva_registro_reserva;
    }

    public function setCodigo_Unidade_Construtiva_Atualiza_Orcamento(array $codigo_unidade_construtiva_atualiza_orcamento)
    {
        $this->codigo_unidade_construtiva_atualiza_orcamento = $codigo_unidade_construtiva_atualiza_orcamento;
    }

    public function getCodigo_Unidade_Construtiva_Atualiza_Orcamento()
    {
        return $this->codigo_unidade_construtiva_atualiza_orcamento;
    }

    public function setNome_Unidade_Construtiva_Atualiza_Orcamento(array $nome_unidade_construtiva_atualiza_orcamento)
    {
        $this->nome_unidade_construtiva_atualiza_orcamento = $nome_unidade_construtiva_atualiza_orcamento;
    }

    public function getNome_Unidade_Construtiva_Atualiza_Orcamento()
    {
        return $this->nome_unidade_construtiva_atualiza_orcamento;
    }

    public function cadastrarRegistroReserva()
    {
        try {
            if ($this->getNivel_Registro_Reserva() === "servico") {
                $instrucao_cadastra_registro_reserva = "insert into controle_registro_reserva(controle_registro_reserva,codigo_obra_registro_reserva,
                codigo_unidade_construtiva_registro_reserva,nome_unidade_construtiva_registro_reserva)
                value(:recebe_controle_registro_reserva,:recebe_codigo_orcamento_registro_reserva,
                :recebe_codigo_unidade_construtiva_registro_reserva,:recebe_nome_unidade_construtiva_registro_reserva)";
                $comando_cadastra_registro_reserva = Conexao::Obtem()->prepare($instrucao_cadastra_registro_reserva);
                $comando_cadastra_registro_reserva->bindValue(":recebe_controle_registro_reserva", $this->getControle_Registro_Reserva());
                $comando_cadastra_registro_reserva->bindValue(":recebe_codigo_orcamento_registro_reserva", $this->getCodigo_Obra_Registro_Reserva());
                $comando_cadastra_registro_reserva->bindValue(":recebe_codigo_unidade_construtiva_registro_reserva", $this->getCodigo_Unidade_Construtiva_Registro_Reserva());
                $comando_cadastra_registro_reserva->bindValue(":recebe_nome_unidade_construtiva_registro_reserva", $this->getNome_Unidade_Construtiva_Registro_Reserva());
                $resultado_cadastra_registro_reserva = $comando_cadastra_registro_reserva->execute();

                $recebe_ultimo_registro_reserva = Conexao::Obtem()->lastInsertId();
                return $recebe_ultimo_registro_reserva;
            }
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    // public function atualizaRegistroReserva()
    // {
    //     try {
    //         $instrucao_atualiza_registro_reserva = "update controle_registro_reserva set controle_registro_reserva = :recebe_controle_registro_reserva where
    //     codigo_obra_registro_reserva = :recebe_obra_registro_reserva and codigo_unidade_construtiva_registro_reserva = :recebe_codigo_unidade_construtiva_registro_reserva";
    //         $comando_atualiza_registro_reserva = Conexao::Obtem()->prepare($instrucao_atualiza_registro_reserva);
    //         $comando_atualiza_registro_reserva->bindValue(":recebe_controle_registro_reserva", $this->getControle_Registro_Reserva());
    //         $comando_atualiza_registro_reserva->bindValue(":recebe_obra_registro_reserva", $this->getCodigo_Obra_Registro_Reserva());
    //         $comando_atualiza_registro_reserva->bindValue(":recebe_codigo_unidade_construtiva_registro_reserva", $this->getCodigo_Unidade_Construtiva_Registro_Reserva());
    //         $resultado_atualiza_registro_reserva = $comando_atualiza_registro_reserva->execute();
    //         return $resultado_atualiza_registro_reserva;
    //     } catch (PDOException $exception) {
    //         return $exception->getMessage();
    //     } catch (Exception $excecao) {
    //         return $excecao->getMessage();
    //     } finally {
    //         Conexao::$conexao = null;
    //     }
    // }

    public function atualizaRegistroReserva()
    {
        try {

            // Array de códigos das unidades construtivas
            $codigosUnidades = $this->getCodigo_Unidade_Construtiva_Registro_Reserva(); // array
            $codigoObra      = $this->getCodigo_Obra_Registro_Reserva();
            $controle        = $this->getControle_Registro_Reserva();

            if (empty($codigosUnidades) || !is_array($codigosUnidades)) {
                return false;
            }

            // Cria ?, ?, ?
            $placeholders = implode(',', array_fill(0, count($codigosUnidades), '?'));

            $sql = "
            UPDATE controle_registro_reserva
            SET controle_registro_reserva = ?
            WHERE codigo_obra_registro_reserva = ?
            AND codigo_unidade_construtiva_registro_reserva IN ($placeholders)
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // ordem: controle, obra, unidades[]
            $params = array_merge(
                [$controle, $codigoObra],
                array_map('intval', $codigosUnidades)
            );

            return $stmt->execute($params);
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        } finally {
            Conexao::$conexao = null;
        }
    }


    public function controleRegistroReserva()
    {
        $registro_reserva = array();
        try {
            $instrucao_busca_registro_reserva = "select controle_registro_reserva from controle_registro_reserva where
            codigo_obra_registro_reserva = :recebe_codigo_obra_registro_reserva and 
            codigo_unidade_construtiva_registro_reserva = :recebe_codigo_unidade_construtiva_registro_reserva and
            nome_unidade_construtiva_registro_reserva = :recebe_nome_unidade_construtiva_registro_reserva";
            $comando_busca_registro_reserva = Conexao::Obtem()->prepare($instrucao_busca_registro_reserva);
            $comando_busca_registro_reserva->bindValue(":recebe_codigo_obra_registro_reserva", $this->getCodigo_Obra_Registro_Reserva());
            $comando_busca_registro_reserva->bindValue(":recebe_codigo_unidade_construtiva_registro_reserva", $this->getCodigo_Unidade_Construtiva_Registro_Reserva());
            $comando_busca_registro_reserva->bindValue(":recebe_nome_unidade_construtiva_registro_reserva", $this->getNome_Unidade_Construtiva_Registro_Reserva());
            $comando_busca_registro_reserva->execute();
            $registro_reserva = $comando_busca_registro_reserva->fetch(PDO::FETCH_ASSOC);
            return $registro_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function controleRegistroReservaLote()
    {
        try {

            $codigos = $this->getCodigo_Unidade_Construtiva_Atualiza_Orcamento();
            $nomes   = $this->getNome_Unidade_Construtiva_Atualiza_Orcamento();

            if (empty($codigos) || empty($nomes)) {
                return [];
            }

            // Monta os placeholders (codigo + nome)
            $placeholders = [];
            foreach ($codigos as $i => $codigo) {
                $placeholders[] = "(:codigo_$i, :nome_$i)";
            }

            $sql = "
            SELECT
                codigo_unidade_construtiva_registro_reserva,
                nome_unidade_construtiva_registro_reserva,
                codigo_obra_registro_reserva,
                controle_registro_reserva
            FROM controle_registro_reserva
            WHERE codigo_obra_registro_reserva = :codigo_obra
              AND (codigo_unidade_construtiva_registro_reserva,
                   nome_unidade_construtiva_registro_reserva)
                  IN (" . implode(',', $placeholders) . ")
              AND controle_registro_reserva = 1
        ";

            $stmt = Conexao::Obtem()->prepare($sql);

            // Código da obra
            $stmt->bindValue(
                ":codigo_obra",
                $this->getCodigo_Obra_Registro_Reserva(),
                PDO::PARAM_INT
            );

            // Bind dinâmico dos pares
            foreach ($codigos as $i => $codigo) {
                $stmt->bindValue(":codigo_$i", $codigo, PDO::PARAM_INT);
                $stmt->bindValue(":nome_$i", $nomes[$i], PDO::PARAM_STR);
            }

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return $e->getMessage();
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
?>