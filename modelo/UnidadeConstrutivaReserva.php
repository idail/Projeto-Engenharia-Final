<?php
require("Conexao.php");
class UnidadeConstrutivaReserva{
    private $codigo_unidade_construtiva_reserva;
    private $nome_unidade_construtiva_reserva;
    private $numero_repeticoes_unidade_construtiva;
    private $sigla_unidade_medida_unidade_construtiva_reserva;
    private $unidade_medida_unidade_construtiva_reserva;
    private $codigo_obra_reserva;

    public function setCodigo_Unidade_Construtiva_Reserva($codigo_unidade_construtiva_reserva)
    {
        $this->codigo_unidade_construtiva_reserva = $codigo_unidade_construtiva_reserva;
    }

    public function getCodigo_Unidade_Construtiva_Reserva()
    {
        return $this->codigo_unidade_construtiva_reserva;
    }

    public function setNome_Unidade_Construtiva_Reserva($nome_unidade_construtiva_reserva)
    {
        $this->nome_unidade_construtiva_reserva = $nome_unidade_construtiva_reserva;
    }

    public function getNome_Unidade_Construtiva_Reserva()
    {
        return $this->nome_unidade_construtiva_reserva;
    }

    public function setNumero_Repeticoes_Unidade_Construtiva_Reserva($numero_repeticoes_unidade_construtiva)
    {
        $this->numero_repeticoes_unidade_construtiva = $numero_repeticoes_unidade_construtiva;
    }

    public function getNumero_Repeticoes_Unidade_Construtiva_Reserva()
    {
        return $this->numero_repeticoes_unidade_construtiva;
    }

    public function setSigla_Unidade_Medida_Unidade_Construtiva_Reserva($sigla_unidade_medida_unidade_construtiva_reserva)
    {
        $this->sigla_unidade_medida_unidade_construtiva_reserva = $sigla_unidade_medida_unidade_construtiva_reserva;
    }

    public function getSigla_Unidade_Medida_Unidade_Construtiva_Reserva()
    {
        return $this->sigla_unidade_medida_unidade_construtiva_reserva;
    }

    public function setUnidade_Medida_Unidade_Construtiva_Reserva($unidade_medida_unidade_construtiva_reserva)
    {
        $this->unidade_medida_unidade_construtiva_reserva = $unidade_medida_unidade_construtiva_reserva;
    }

    public function getUnidade_Medida_Unidade_Construtiva_Reserva()
    {
        return $this->unidade_medida_unidade_construtiva_reserva;
    }

    public function setCodigo_Obra_Reserva($codigo_obra_reserva)
    {
        $this->codigo_obra_reserva = $codigo_obra_reserva;
    }

    public function getCodigo_Obra_Reserva()
    {
        return $this->codigo_obra_reserva;
    }

    public function cadastrarUnidadeConstrutivaReserva()
    {
        try{
            $instrucao_cadastrar_unidade_constutiva_reserva = "insert into unidade_construtiva_reserva(nome_unidade_construtiva_reserva,numero_repeticoes_unidade_construtiva_reserva,sigla_unidade_medida_unidade_construtiva_reserva,
            unidade_medida_unidade_construtiva_reserva,codigo_obra_reserva)values(:recebe_nome_unidade_construtiva_reserta,:recebe_numero_repeticoes_unidade_construtiva_reserva,:recebe_sigla_unidade_medida_unidade_construtiva_reserva,
            :recebe_unidade_medida_unidade_construtiva_reserva,:recebe_codigo_obra_reserva)";
            $comando_cadastrar_unidade_construtiva_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_unidade_constutiva_reserva);
            $comando_cadastrar_unidade_construtiva_reserva->bindValue(":recebe_nome_unidade_construtiva_reserta",$this->getNome_Unidade_Construtiva_Reserva());
            $comando_cadastrar_unidade_construtiva_reserva->bindValue(":recebe_numero_repeticoes_unidade_construtiva_reserva",$this->getNumero_Repeticoes_Unidade_Construtiva_Reserva());
            $comando_cadastrar_unidade_construtiva_reserva->bindValue(":recebe_sigla_unidade_medida_unidade_construtiva_reserva",$this->getSigla_Unidade_Medida_Unidade_Construtiva_Reserva());
            $comando_cadastrar_unidade_construtiva_reserva->bindValue(":recebe_unidade_medida_unidade_construtiva_reserva",$this->getUnidade_Medida_Unidade_Construtiva_Reserva());
            $comando_cadastrar_unidade_construtiva_reserva->bindValue(":recebe_codigo_obra_reserva",$this->getCodigo_Obra_Reserva());
            $comando_cadastrar_unidade_construtiva_reserva->execute();
            $recebe_ultimo_codigo_cadastrado_unidade_construtiva_reserva = Conexao::Obtem()->lastInsertId();

            return $recebe_ultimo_codigo_cadastrado_unidade_construtiva_reserva;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function verificaDuplicidadeRegistroUnidadeConstrutivaReserva()
    {
        $registro_unidade_construtiva_reserva = array();

        try{
            $instrucao_verifica_duplicidade_unidade_construtiva_reserva = "select nome_unidade_construtiva_reserva from unidade_construtiva_reserva where nome_unidade_construtiva_reserva = :recebe_nome_unidade_construtiva_reserva";
            $comando_verifica_duplicidade_unidade_construtiva_reserva = Conexao::Obtem()->prepare($instrucao_verifica_duplicidade_unidade_construtiva_reserva);
            $comando_verifica_duplicidade_unidade_construtiva_reserva->bindValue(":recebe_nome_unidade_construtiva_reserva",$this->getNome_Unidade_Construtiva_Reserva());
            $comando_verifica_duplicidade_unidade_construtiva_reserva->execute();
            $registro_unidade_construtiva_reserva = $comando_verifica_duplicidade_unidade_construtiva_reserva->fetch(PDO::FETCH_ASSOC);

            if(!empty($registro_unidade_construtiva_reserva))
                return "localizado";
            else
                return "nao localizado";
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }
}
?>