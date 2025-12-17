<?php
require("../modelo/ControleRegistroReserva.php");
class ControleRegistroReservaControladora
{
    private $controle_registro_reserva;

    public function __construct()
    {
        $this->controle_registro_reserva = new ControleRegistroReserva();
    }

    public function cadastroControleRegistroReserva(
        $recebe_controle_registro_reserva,
        $recebe_codigo_obra_registro_reserva,
        $recebe_codigo_unidade_construtiva_registro_reserva,
        $recebe_tipo_nivel_registro_reserva,
        $recebe_nome_unidade_construtiva_registro_reserva
    ) {
        $this->controle_registro_reserva->setControle_Registro_Reserva($recebe_controle_registro_reserva);
        $this->controle_registro_reserva->setCodigo_Obra_Registro_Reserva($recebe_codigo_obra_registro_reserva);
        $this->controle_registro_reserva->setCodigo_Unidade_Construtiva_Registro_Reserva($recebe_codigo_unidade_construtiva_registro_reserva);
        $this->controle_registro_reserva->setNivel_Registro_Reserva($recebe_tipo_nivel_registro_reserva);
        $this->controle_registro_reserva->setNome_Unidade_Construtiva_Registro_Reserva($recebe_nome_unidade_construtiva_registro_reserva);
        return $this->controle_registro_reserva->cadastrarRegistroReserva();
    }

    // public function atualizaRegistroReserva($recebe_controle_registro_reserva, $recebe_codigo_obra_registro_reserva, $recebe_codigo_unidade_construtiva_registro_reserva)
    // {
    //     $this->controle_registro_reserva->setControle_Registro_Reserva($recebe_controle_registro_reserva);
    //     $this->controle_registro_reserva->setCodigo_Obra_Registro_Reserva($recebe_codigo_obra_registro_reserva);
    //     $this->controle_registro_reserva->setCodigo_Unidade_Construtiva_Registro_Reserva($recebe_codigo_unidade_construtiva_registro_reserva);
    //     return $this->controle_registro_reserva->atualizaRegistroReserva();
    // }

    public function atualizaRegistroReserva(
        $recebe_controle_registro_reserva,
        $recebe_codigo_obra_registro_reserva,
        array $recebe_codigo_unidade_construtiva_registro_reserva
    ) {
        $this->controle_registro_reserva->setControle_Registro_Reserva($recebe_controle_registro_reserva);
        $this->controle_registro_reserva->setCodigo_Obra_Registro_Reserva($recebe_codigo_obra_registro_reserva);
        $this->controle_registro_reserva
            ->setCodigo_Unidade_Construtiva_Registro_Reserva($recebe_codigo_unidade_construtiva_registro_reserva);

        return $this->controle_registro_reserva->atualizaRegistroReserva();
    }


    public function controleRegistroReserva(
        $recebe_codigo_obra_registro_reserva,
        $recebe_codigo_unidade_construtiva_registro_reserva,
        $recebe_nome_unidade_construtiva_registro_reserva
    ) {
        $this->controle_registro_reserva->setCodigo_Obra_Registro_Reserva($recebe_codigo_obra_registro_reserva);
        $this->controle_registro_reserva->setCodigo_Unidade_Construtiva_Registro_Reserva($recebe_codigo_unidade_construtiva_registro_reserva);
        $this->controle_registro_reserva->setNome_Unidade_Construtiva_Registro_Reserva($recebe_nome_unidade_construtiva_registro_reserva);
        return $this->controle_registro_reserva->controleRegistroReserva();
    }

    public function controleRegistroReservaLote(
        $codigoObra,
        array $codigosUnidades,
        array $nomesUnidades
    ) {
        $this->controle_registro_reserva->setCodigo_Obra_Registro_Reserva($codigoObra);
        $this->controle_registro_reserva->setCodigo_Unidade_Construtiva_Atualiza_Orcamento($codigosUnidades);
        $this->controle_registro_reserva->setNome_Unidade_Construtiva_Atualiza_Orcamento($nomesUnidades);

        return $this->controle_registro_reserva->controleRegistroReservaLote();
    }
}
?>