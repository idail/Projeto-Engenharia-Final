<?php
require("../modelo/UnidadeConstrutivaReserva.php");
class UnidadeConstrutivaReservaControladora{
    private $unidade_construtiva_reserva;

    public function __construct()
    {
        $this->unidade_construtiva_reserva = new UnidadeConstrutivaReserva();
    }

    public function cadastrarUnidadeConstrutivaReserva($recebe_nome_unidade_construtiva_reserva,$recebe_numero_repeticoes_unidade_construtiva_reserva,$recebe_sigla_unidade_medida_unidade_construtiva_reserva,
    $recebe_unidade_medida_unidade_construtiva_reserva,$recebe_codigo_obra_reserva)
    {
        $this->unidade_construtiva_reserva->setNome_Unidade_Construtiva_Reserva($recebe_nome_unidade_construtiva_reserva);
        $this->unidade_construtiva_reserva->setNumero_Repeticoes_Unidade_Construtiva_Reserva($recebe_numero_repeticoes_unidade_construtiva_reserva);
        $this->unidade_construtiva_reserva->setSigla_Unidade_Medida_Unidade_Construtiva_Reserva($recebe_sigla_unidade_medida_unidade_construtiva_reserva);
        $this->unidade_construtiva_reserva->setUnidade_Medida_Unidade_Construtiva_Reserva($recebe_unidade_medida_unidade_construtiva_reserva);
        $this->unidade_construtiva_reserva->setCodigo_Obra_Reserva($recebe_codigo_obra_reserva);
        return $this->unidade_construtiva_reserva->cadastrarUnidadeConstrutivaReserva();
    }

    public function verificaDuplicidadeRegistroUnidadeConstrutivaReserva($recebe_nome_unidade_construtiva_reserva)
    {
        $this->unidade_construtiva_reserva->setNome_Unidade_Construtiva_Reserva($recebe_nome_unidade_construtiva_reserva);
        return $this->unidade_construtiva_reserva->verificaDuplicidadeRegistroUnidadeConstrutivaReserva();
    }
}
?>