<?php
if (!isset($_SESSION)) {
    session_start();
}
require("Conexao.php");
class InsumosReserva
{
    private $codigo_insumo_reserva;
    private $codigo_tabela_insumo_reserva;
    private $nome_tabela_insumo_reserva;
    private $descricao_insumo_reserva;
    private $sinonimo_insumo_reserva;
    private $grupo_insumo_reserva;
    private $tipo_insumo_reserva;
    private $sigla_unidade_medida_insumo_reserva;
    private $descricao_unidade_medida_insumo_reserva;
    private $preco_insumo_reserva;
    private $codigo_insumo_reserva_formulario;
    private $registros_insumos_tabela_principal;
    private $filtro_insumos_reerva;
    private $valor_filtro_insumos_reserva;
    private $valor_ordenacao_insumos_reserva;

    public function setCodigo_Insumo_Reserva($codigo_insumo_reserva)
    {
        $this->codigo_insumo_reserva = $codigo_insumo_reserva;
    }

    public function getCodigo_Insumo_Reserva()
    {
        return $this->codigo_insumo_reserva;
    }

    public function setCodigo_Tabela_Insumo_Reserva($codigo_tabela_insumo_reserva)
    {
        $this->codigo_tabela_insumo_reserva = $codigo_tabela_insumo_reserva;
    }

    public function getCodigo_Tabela_Insumo_Reserva()
    {
        return $this->codigo_tabela_insumo_reserva;
    }

    public function setNome_Tabela_Insumo_Reserva($nome_tabela_insumo_reserva)
    {
        $this->nome_tabela_insumo_reserva = $nome_tabela_insumo_reserva;
    }

    public function getNome_Tabela_Insumo_Reserva()
    {
        return $this->nome_tabela_insumo_reserva;
    }

    public function setDescricao_Insumo_Reserva($descricao_insumo_reserva)
    {
        $this->descricao_insumo_reserva = $descricao_insumo_reserva;
    }

    public function getDescricao_Insumo_Reserva()
    {
        return $this->descricao_insumo_reserva;
    }

    public function setSinonimo_Insumo_Reserva($sinonimo_insumo_reserva)
    {
        $this->sinonimo_insumo_reserva = $sinonimo_insumo_reserva;
    }

    public function getSinonimo_Insumo_Reserva()
    {
        return $this->sinonimo_insumo_reserva;
    }

    public function setGrupo_Insumo_Reserva($grupo_insumo_reserva)
    {
        $this->grupo_insumo_reserva = $grupo_insumo_reserva;
    }

    public function getGrupo_Insumo_Reserva()
    {
        return $this->grupo_insumo_reserva;
    }

    public function setTipo_Insumo_Reserva($tipo_insumo_reserva)
    {
        $this->tipo_insumo_reserva = $tipo_insumo_reserva;
    }

    public function getTipo_Insumo_Reserva()
    {
        return $this->tipo_insumo_reserva;
    }

    public function setSigla_Unidade_Medida_Insumo_Reserva($sigla_unidade_medida_insumo_reserva)
    {
        $this->sigla_unidade_medida_insumo_reserva = $sigla_unidade_medida_insumo_reserva;
    }

    public function getSigla_Unidade_Medida_Insumo_Reserva()
    {
        return $this->sigla_unidade_medida_insumo_reserva;
    }

    public function setDescricao_Unidade_Medida_Insumo_Reserva($descricao_unidade_medida_insumo_reserva)
    {
        $this->descricao_unidade_medida_insumo_reserva = $descricao_unidade_medida_insumo_reserva;
    }

    public function getDescricao_Unidade_Medida_Insumo_Reserva()
    {
        return $this->descricao_unidade_medida_insumo_reserva;
    }

    public function setPreco_Insumo_Reserva($preco_insumo_reserva)
    {
        $this->preco_insumo_reserva = $preco_insumo_reserva;
    }

    public function getPreco_Insumo_Reserva()
    {
        return $this->preco_insumo_reserva;
    }

    public function setCodigo_Insumo_Reserva_Formulario($codigo_insumo_reserva_formulario)
    {
        $this->codigo_insumo_reserva_formulario = $codigo_insumo_reserva_formulario;
    }

    public function getCodigo_Insumo_Reserva_Formulario()
    {
        return $this->codigo_insumo_reserva_formulario;
    }

    public function setRegistros_Insumos_Tabela_Principal($registros_insumos_tabela_principal)
    {
        $this->registros_insumos_tabela_principal = $registros_insumos_tabela_principal;
    }

    public function getRegistros_Insumos_Tabela_Principal()
    {
        return $this->registros_insumos_tabela_principal;
    }

    public function setFiltro_Insumos_Reserva($filtro_insumos_reerva)
    {
        $this->filtro_insumos_reerva = $filtro_insumos_reerva;
    }

    public function getFiltro_Insumos_Reserva()
    {
        return $this->filtro_insumos_reerva;
    }

    public function setValor_Filtro_Insumos_Reserva($valor_filtro_insumos_reserva)
    {
        $this->valor_filtro_insumos_reserva = $valor_filtro_insumos_reserva;
    }

    public function getValor_Filtro_Insumos_Reserva()
    {
        return $this->valor_filtro_insumos_reserva;
    }

    public function setValor_Ordenacao_Insumos_Reserva($valor_ordenacao_insumos_reserva)
    {
        $this->valor_ordenacao_insumos_reserva = $valor_ordenacao_insumos_reserva;
    }

    public function getValor_Ordenacao_Insumos_Reserva()
    {
        return $this->valor_ordenacao_insumos_reserva;
    }

    public function cadastrarInsumoReserva()
    {
        try {
            for ($i = 0; $i < count($this->getRegistros_Insumos_Tabela_Principal()); $i++) {
                $insumo = $this->getRegistros_Insumos_Tabela_Principal()[$i];
                $instrucao_cadastra_insumo_reserva = "insert into insumos_reserva(codigo_tabela_insumo_reserva,nome_tabela_insumo_reserva,
                descricao_insumo_reserva,sinonimo_insumo_reserva,grupo_insumo_reserva,tipo_insumo_reserva,preco_insumo_reserva,tipo_do_insumo_reserva,sigla_unidade_medida_insumo_reserva,descricao_unidade_medida_insumo_reserva,codigo_insumo_reserva_formulario)
                values(:recebe_codigo_tabela_insumo_reserva,:recebe_nome_tabela_insumo_reserva,:recebe_descricao_insumo_reserva,:recebe_recebe_sinonimo_insumo_reserva,:recebe_grupo_insumo_reserva,
                :recebe_tipo_insumo_reserva,:recebe_preco_insumo_reserva,:recebe_tipo_do_insumo_reserva,:recebe_sigla_unidade_medida_insumo_reserva,:recebe_descricao_unidade_medida_insumo_reserva,:recebe_codigo_insumo_reserva_formulario)";
                $comando_cadastro_insumo_reserva = Conexao::Obtem()->prepare($instrucao_cadastra_insumo_reserva);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_codigo_tabela_insumo_reserva", $insumo['codigo_tabela_insumos']);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_nome_tabela_insumo_reserva", $insumo["nome_tabela_insumos"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_descricao_insumo_reserva", $insumo["descricao_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_recebe_sinonimo_insumo_reserva", $insumo["sinonimo_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_grupo_insumo_reserva", $insumo["grupo_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_tipo_insumo_reserva", $insumo["tipo_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_preco_insumo_reserva", $insumo["preco_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_tipo_do_insumo_reserva", $insumo["tipo_do_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_sigla_unidade_medida_insumo_reserva", $insumo["sigla_unidade_medida_insumo"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_descricao_unidade_medida_insumo_reserva", $insumo["descricao_unidade_medida"]);
                $comando_cadastro_insumo_reserva->bindValue(":recebe_codigo_insumo_reserva_formulario", $insumo["codigo_insumos_formulario"]);
                $comando_cadastro_insumo_reserva->execute();

                $recebe_ultimo_codigo_registrado_insumo_reserva = Conexao::Obtem()->lastInsertId();
            }

            return (int)$recebe_ultimo_codigo_registrado_insumo_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function cadastrarInsumosReserva()
    {
        if (isset($_SESSION["codigo_insumo_inserido_reserva"]))
            unset($_SESSION["codigo_insumo_inserido_reserva"]);
        else
            $retorno = "nada ainda";

        try {
            $sql_InserirInsumos = "insert into insumos_reserva(codigo_tabela_insumo_reserva,nome_tabela_insumo_reserva,descricao_insumo_reserva,sinonimo_insumo_reserva,grupo_insumo_reserva,tipo_insumo_reserva,preco_insumo_reserva,
            sigla_unidade_medida_insumo_reserva,descricao_unidade_medida_insumo_reserva,codigo_insumo_reserva_formulario)values(:codigo_tabela_insumos,:nome_tabela_insumos,:descricao_insumo,:sinonimo_insumo,:grupo_insumo,:tipo_insumo,
            :recebe_preco_insumo_reserva,:sigla_unidade_medida_insumo,:descricao_unidade_medida,:codigo_insumos_formulario)";
            $comando_InsercaoInsumos = Conexao::Obtem()->prepare($sql_InserirInsumos);
            $comando_InsercaoInsumos->bindValue(":codigo_tabela_insumos", $this->getCodigo_Tabela_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":nome_tabela_insumos", $this->getNome_Tabela_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":descricao_insumo", $this->getDescricao_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":sinonimo_insumo", $this->getSinonimo_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":grupo_insumo", $this->getGrupo_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":tipo_insumo", $this->getTipo_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":recebe_preco_insumo_reserva", $this->getPreco_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":sigla_unidade_medida_insumo", $this->getSigla_Unidade_Medida_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":descricao_unidade_medida", $this->getDescricao_Unidade_Medida_Insumo_Reserva());
            $comando_InsercaoInsumos->bindValue(":codigo_insumos_formulario", $this->getCodigo_Insumo_Reserva_Formulario());
            $resultado_InsercaoInsumos = $comando_InsercaoInsumos->execute();

            $ultimo_RegistroInsumos = Conexao::Obtem()->lastInsertId();

            $_SESSION["codigo_insumo_inserido_reserva"] = $this->getCodigo_Insumo_Reserva_Formulario();
            if (!empty($resultado_InsercaoInsumos))
                return $ultimo_RegistroInsumos;
            else
                return 0;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarInsumosReserva()
    {
        $registros_insumos = array();
        try {
            if ($this->getFiltro_Insumos_Reserva() == "nome_tabela" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where nome_tabela_insumos_reserva like :recebe_nome_tabela order by codigo_insumo_reserva asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_nome_tabela", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos_Reserva() == "grupo_insumos" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where tipo_insumo_reserva like :recebe_tipo_insumo order by codigo_insumo_reserva asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_tipo_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos_Reserva() == "descricao_insumos" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "crescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where descricao_insumo_reserva like :recebe_descricao_insumo order by codigo_insumo_reserva asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_descricao_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Insumos_Reserva() === "codigo_insumo_auxiliar" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() === "crescente") {
                $sql_BuscaI = "select * from insumos_reserva where codigo_insumo_reserva_formulario = :recebe_codigo_insumo_formulario order by codigo_insumo_reserva asc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_codigo_insumo_formulario", $this->getValor_Filtro_Insumos_Reserva());
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos_Reserva() == "nome_tabela" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where nome_tabela_insumos_reserva like :recebe_nome_tabela order by codigo_insumo_reserva desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_nome_tabela", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos_Reserva() == "grupo_insumos" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where tipo_insumo_reserva like :recebe_tipo_insumo order by codigo_insumo_reserva desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_tipo_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($this->getFiltro_Insumos_Reserva() == "descricao_insumos" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() == "decrescente") {
                $valor_BuscaFI = $this->getValor_Filtro_Insumos_Reserva();
                $sql_BuscaI = "select * from insumos_reserva where descricao_insumo_reserva like :recebe_descricao_insumo order by codigo_insumo_reserva desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_descricao_insumo", "%$valor_BuscaFI%");
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            } else if ($this->getFiltro_Insumos_Reserva() === "codigo_insumo_auxiliar" && $this->getValor_Filtro_Insumos_Reserva() != "" && $this->getValor_Ordenacao_Insumos_Reserva() === "decrescente") {
                $sql_BuscaI = "select * from insumos_reserva where codigo_insumos_reserva_formulario = :recebe_codigo_insumo_formulario order by codigo_insumo_reserva desc";
                $comando_BuscaI = Conexao::Obtem()->prepare($sql_BuscaI);
                $comando_BuscaI->bindValue(":recebe_codigo_insumo_formulario", $this->getValor_Filtro_Insumos_Reserva());
                $comando_BuscaI->execute();
                $registros_insumos = $comando_BuscaI->fetchAll(PDO::FETCH_ASSOC);
            }

            return $registros_insumos;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function visualizaInformacoesInsumoReserva()
    {
        $registro_insumo = array();
        try {
            $sql_VisualizaInformacoesInsumo = "select * from insumos_reserva where codigo_insumo_reserva = :recebe_codigo_insumo";
            $comando_VisualizaInformacoesInsumo = Conexao::Obtem()->prepare($sql_VisualizaInformacoesInsumo);
            $comando_VisualizaInformacoesInsumo->bindValue(":recebe_codigo_insumo", $this->getCodigo_Insumo_Reserva());
            $comando_VisualizaInformacoesInsumo->execute();
            $registro_insumo = $comando_VisualizaInformacoesInsumo->fetch(PDO::FETCH_ASSOC);
            return $registro_insumo;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function verificaDuplicidadeRegistroInsumoReserva(): bool
    {
        try {
            $registros_insumos = array();
            $registro_verificado = false;

            $sql_VerificaDRI = "SELECT codigo_insumos_reserva_formulario FROM insumos_reserva";
            $comando_VerificaDRI = Conexao::Obtem()->prepare($sql_VerificaDRI);
            $comando_VerificaDRI->execute();

            $registros_insumos = $comando_VerificaDRI->fetchAll(PDO::FETCH_ASSOC);

            // valor procurado sempre tratado corretamente
            $codigoProcurado = trim((string)$this->getCodigo_Insumo_Reserva_Formulario());

            foreach ($registros_insumos as $indice => $valor) {

                // valor vindo do banco também tratado
                $codigoBanco = trim((string)$valor["codigo_insumos_reserva_formulario"]);

                // comparação segura
                if ($codigoBanco === $codigoProcurado) {
                    return true;  // encontrou → já retorna
                }
            }

            return false; // só retorna false se percorreu tudo e não achou

        } catch (PDOException $exception) {
            return false;
        } catch (Exception $excecao) {
            return false;
        }
    }


    public function buscaRegistrosIguaisInsumosPrincipal()
    {
        $registros_insumo_reserva = array();

        try {
            $instrucao_busca_insumo_reserva = "select * from insumos_reserva";
            $comando_busca_insumo_reserva = Conexao::Obtem()->prepare($instrucao_busca_insumo_reserva);
            $comando_busca_insumo_reserva->execute();
            $registros_insumo_reserva = $comando_busca_insumo_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_insumo_reserva;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function BuscarInsumoComposicaoOrcamentoReserva(): array
    {
        $registroInsumoC = array();
        try {
            if ($this->getFiltro_Insumos_Reserva() === "codigo_auxiliar_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos_Reserva())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos_Reserva();
                $instrucaoBuscarInsumoC = "SELECT * From insumos_reserva as ir where ir.codigo_insumo_reserva_formulario like :recebe_codigo_insumos_formulario";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_codigo_insumos_formulario", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                // if ($registro === false) {
                //     $registroInsumoC = array();
                // } else {
                //     array_push($registroInsumoC, $registro);
                // }
            } else if ($this->getFiltro_Insumos_Reserva() === "descricao_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos_Reserva())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos_Reserva();
                $instrucaoBuscarInsumoC = "SELECT * From insumos_reserva as ir where ir.descricao_insumo_reserva like :recebe_descricao_insumo";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_descricao_insumo", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                // if ($registro === false) {
                //     $registroInsumoC = array();
                // } else {
                //     array_push($registroInsumoC, $registro);
                // }
            } else if ($this->getFiltro_Insumos_Reserva() === "unidade_medida_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos_Reserva())) {
                $recebe_valor_busca_insumo_orcamento_composicao = $this->getValor_Filtro_Insumos_Reserva();
                $instrucaoBuscarInsumoC = "SELECT * From insumos_reserva as ir where ir.sigla_unidade_medida_insumo_reserva like :recebe_sigla_insumo";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->bindValue(":recebe_sigla_insumo", "%$recebe_valor_busca_insumo_orcamento_composicao%");
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                // if ($registro === false) {
                //     $registroInsumoC = array();
                // } else {
                //     array_push($registroInsumoC, $registro);
                // }
            } else if ($this->getFiltro_Insumos_Reserva() === "todos_insumo_composicao_orcamento" && !empty($this->getValor_Filtro_Insumos_Reserva())) {
                $instrucaoBuscarInsumoC = "SELECT * From insumos_reserva";
                $comandoBuscarInsumoC = Conexao::Obtem()->prepare($instrucaoBuscarInsumoC);
                $comandoBuscarInsumoC->execute();
                $registro = $comandoBuscarInsumoC->fetchAll(PDO::FETCH_ASSOC);

                // if ($registro === false) {
                //     $registroInsumoC = array();
                // } else {
                //     array_push($registroInsumoC, $registro);
                // }
            }
            return $registro;
        } catch (PDOException $exception) {
            //$registroInsumoC = $exception->getMessage();
            array_push($registroInsumoC, $exception->getMessage());
            return $registroInsumoC;
            //caso ocorre algum erro na execução do try de exceção será retornado a mensagem de erro
        } catch (Exception $excecao) {
            //$registroInsumoC = $excecao->getMessage();
            array_push($registroInsumoC, $excecao->getMessage());
            return $registroInsumoC;
        }
    }

    public function excluirInsumoReserva()
    {
        try {

            $instrucao_busca_insumo_composicao = "
            SELECT EXISTS (
                SELECT 1 
                FROM composicao_reserva c 
                JOIN insumos_reserva i ON c.codigo_composicao_insumos_reserva = i.codigo_insumo_reserva_formulario 
                WHERE i.codigo_insumo_reserva = :codigo_insumo_excluido
            ) AS existe";

            $comando_busca_insumo_composicao = Conexao::Obtem()->prepare($instrucao_busca_insumo_composicao);
            $comando_busca_insumo_composicao->bindValue(":codigo_insumo_excluido", $this->getCodigo_Insumo_Reserva());
            $comando_busca_insumo_composicao->execute();
            $resultado_busca_insumo_composicao = $comando_busca_insumo_composicao->fetch(PDO::FETCH_ASSOC);
            $verifica_busca_insumo_composicao = (int)$resultado_busca_insumo_composicao["existe"];

            if ($verifica_busca_insumo_composicao === 1) {
                return "insumo em composicao";
            } else {
                // SQL para excluir o insumo começando pelo campo menos importante (codigo_insumos_formulario)
                $sql = "DELETE FROM insumos_reserva WHERE codigo_insumo_reserva = :codigo_insumo_excluido";
                $comando = Conexao::Obtem()->prepare($sql);
                $comando->bindValue(":codigo_insumo_excluido", $this->getCodigo_Insumo_Reserva());
                $resultado = $comando->execute();

                // Verifique se a exclusão foi bem-sucedida
                if ($resultado) {
                    return true;
                } else {
                    return false;
                }
            }

            // // Continue excluindo com base nos campos mais importantes
            // // $camposMaisImportantes = ["descricao_unidade_medida", "sigla_unidade_medida_insumo", "tipo_insumo", "grupo_insumo", "sinonimo_insumo", "descricao_insumo", "nome_tabela_insumos", "codigo_tabela_insumos", "codigo_insumo"];
            // // foreach ($camposMaisImportantes as $campo) {
            // //     $sql = "DELETE FROM insumos WHERE " . $campo . " = :valor";
            // //     $comando = Conexao::Obtem()->prepare($sql);
            // //     $comando->bindValue(":valor", $this->$campo);
            // //     $resultado = $comando->execute();
            // // }
        } catch (PDOException $exception) {
            return false;
        } catch (Exception $excecao) {
            return false;
        }
    }

    public function buscaInsumoEspecificoAlteracaoReserva()
    {
        $registro_insumo = array();
        try {
            $sql_BuscaInsumoAlteracao = "SELECT * from insumos_reserva as i where i.codigo_insumo_reserva_formulario = :recebe_codigo_insumo_alteracao";
            $comando_BuscaInsumoAlteracao = Conexao::Obtem()->prepare($sql_BuscaInsumoAlteracao);
            $comando_BuscaInsumoAlteracao->bindValue(":recebe_codigo_insumo_alteracao", $this->getCodigo_Insumo_Reserva_Formulario());
            $comando_BuscaInsumoAlteracao->execute();
            $registro_insumo = $comando_BuscaInsumoAlteracao->fetch(PDO::FETCH_ASSOC);
            return $registro_insumo;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function alterarInsumoReserva()
    {
        try {
            $sqlAlterarInsumo = "update insumos_reserva set codigo_tabela_insumo_reserva = :recebe_codigo_tabela_insumos, nome_tabela_insumo_reserva = :recebe_nome_tabela_insumos,descricao_insumo_reserva = :recebe_descricao_insumo,
            sinonimo_insumo_reserva = :recebe_sinonimo_insumo, grupo_insumo_reserva = :recebe_grupo_insumo, tipo_insumo_reserva = :recebe_tipo_insumo,preco_insumo_reserva = :recebe_preco_insumo,sigla_unidade_medida_insumo_reserva = :recebe_sigla_unidade_medida_insumo,
            descricao_unidade_medida_insumo_reserva = :recebe_descricao_unidade_medida_insumo, codigo_insumo_reserva_formulario = :recebe_codigo_insumos_formulario where codigo_insumo_reserva = :recebe_codigo_insumo";
            $comandoAlterarInsumo = Conexao::Obtem()->prepare($sqlAlterarInsumo);
            $comandoAlterarInsumo->bindValue(":recebe_codigo_tabela_insumos", $this->getCodigo_Tabela_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_nome_tabela_insumos", $this->getNome_Tabela_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_descricao_insumo", $this->getDescricao_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_sinonimo_insumo", $this->getSinonimo_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_grupo_insumo", $this->getGrupo_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_tipo_insumo", $this->getTipo_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_preco_insumo", $this->getPreco_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_sigla_unidade_medida_insumo", $this->getSigla_Unidade_Medida_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_descricao_unidade_medida_insumo", $this->getDescricao_Unidade_Medida_Insumo_Reserva());
            $comandoAlterarInsumo->bindValue(":recebe_codigo_insumos_formulario", $this->getCodigo_Insumo_Reserva_Formulario());
            $comandoAlterarInsumo->bindValue(":recebe_codigo_insumo", $this->getCodigo_Insumo_Reserva());

            $resultadoAlterarInsumo = $comandoAlterarInsumo->execute();

            return $resultadoAlterarInsumo;
            // if ($resultadoAlterarInsumo)
            //     return true;
            // else
            //     return false;
        } catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>