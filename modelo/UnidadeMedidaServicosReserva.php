<?php
require("Conexao.php");
class UnidadeMedidaServicosReserva{
    private $codigo_unidade_medida_servicos_reserva;
    private $sigla_unidade_medida_servicos_reserva;
    private $descricao_unidade_medida_servicos;
    private $registros_unidade_medida_servicos_reserva;

    public function setCodigo_Unidade_Medida_Servicos_Reserva($codigo_unidade_medida_servicos_reserva)
    {
        $this->codigo_unidade_medida_servicos_reserva = $codigo_unidade_medida_servicos_reserva;
    }

    public function getCodigo_Unidade_Medida_Servicos_Reserva()
    {
        return $this->codigo_unidade_medida_servicos_reserva;
    }

    public function setSigla_Unidade_Medida_Servicos_Reserva($sigla_unidade_medida_servicos_reserva)
    {
        $this->sigla_unidade_medida_servicos_reserva = $sigla_unidade_medida_servicos_reserva;
    }

    public function getSigla_Unidade_Medida_Servicos_Reserva()
    {
        return $this->sigla_unidade_medida_servicos_reserva;
    }

    public function setDescricao_Unidade_Medida_Servicos_Reserva($descricao_unidade_medida_servicos)
    {
        $this->descricao_unidade_medida_servicos = $descricao_unidade_medida_servicos;
    }

    public function getDescricao_Unidade_Medida_Servicos_Reserva()
    {
        return $this->descricao_unidade_medida_servicos;
    }

    public function setRegistros_Unidade_Medida_Servicos_Reserva($registros_unidade_medida_servicos_reserva)
    {
        $this->registros_unidade_medida_servicos_reserva = $registros_unidade_medida_servicos_reserva;
    }

    public function getRegistros_Unidade_Medida_Servicos_Reserva()
    {
        return $this->registros_unidade_medida_servicos_reserva;
    }

    public function cadastrarUnidadeMedidaServicosPrincipaisReserva()
    {
        try{
            for ($i=0; $i < count($this->getRegistros_Unidade_Medida_Servicos_Reserva()); $i++)
            { 
                $unidade_medida_servicos_principais_reserva = $this->getRegistros_Unidade_Medida_Servicos_Reserva()[$i];
                $instrucao_cadastrar_unidade_medida_servicos_principais_reserva = "insert into unidade_medida_servicos_reserva(sigla_unidade_medida_servicos_reserva,descricao_unidade_medida_servicos)
                values(:recebe_sigla_unidade_medida_servicos_reserva,:recebe_descricao_unidade_medida_servicos_reserva)";
                $comando_cadastrar_unidade_medida_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_cadastrar_unidade_medida_servicos_principais_reserva);
                $comando_cadastrar_unidade_medida_servicos_principais_reserva->bindValue(":recebe_sigla_unidade_medida_servicos_reserva",$unidade_medida_servicos_principais_reserva["sigla_unidade_medida_servicos"]);
                $comando_cadastrar_unidade_medida_servicos_principais_reserva->bindValue(":recebe_descricao_unidade_medida_servicos_reserva",$unidade_medida_servicos_principais_reserva["descricao_unidade_medida_servicos"]);
                $comando_cadastrar_unidade_medida_servicos_principais_reserva->execute();

                $recebe_ultimo_codigo_registrado_unidade_medida_servicos_principais_reserva = Conexao::Obtem()->lastInsertId();
            }

            return $recebe_ultimo_codigo_registrado_unidade_medida_servicos_principais_reserva;
        }catch (PDOException $exception) {
            return $exception->getMessage();
        } catch (Exception $excecao) {
            return $excecao->getMessage();
        }
    }

    public function buscarRegistrosIguaisUnidadeMedidaServicosPrincipais():array
    {
        $registros_unidade_medida_servicos_principais_reserva = array();
        try{
            $instrucao_busca_unida_medida_servicos_principais_reserva = "select * from  unidade_medida_servicos_reserva";
            $comando_busca_unida_medida_servicos_principais_reserva = Conexao::Obtem()->prepare($instrucao_busca_unida_medida_servicos_principais_reserva);
            $comando_busca_unida_medida_servicos_principais_reserva->execute();
            $registros_unidade_medida_servicos_principais_reserva = $comando_busca_unida_medida_servicos_principais_reserva->fetchAll(PDO::FETCH_ASSOC);
            return $registros_unidade_medida_servicos_principais_reserva;
        }catch (PDOException $exception) {
            array_push($registros_unidade_medida_servicos_principais_reserva,$exception->getMessage());
            return $registros_unidade_medida_servicos_principais_reserva;
        } catch (Exception $excecao) {
            array_push($registros_unidade_medida_servicos_principais_reserva,$excecao->getMessage());
            return $registros_unidade_medida_servicos_principais_reserva;
        }
    }
}
?>