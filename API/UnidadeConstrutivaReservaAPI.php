<?php
require("../controladora/UnidadeConstrutivaReservaControladora.php");

header('Access-Control-Allow-Origin: *');

header("Access-Control-Allow-Methods: POST , GET , DELETE");

$unidade_construtiva_reserva_controladora = new UnidadeConstrutivaReservaControladora();

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $processo_unidade_construtiva_reserva = $_POST["processo_unidade_construtiva_reserva"];

    if($processo_unidade_construtiva_reserva === "inserir_unidade_construtiva_reserva")
    {
        $recebe_nome_unidade_construtiva_reserva = $_POST["valor_nome_unidade_construtiva_reserva"];

        $recebe_numero_repeticoes_unidade_construtiva_reserva = $_POST["valor_numero_repeticoes_unidade_construtiva_reserva"];

        $recebe_sigla_unidade_medida_unidade_construtiva_reserva = $_POST["valor_sigla_unidade_medida_unidade_construtiva_reserva"];

        $recebe_descricao_unidade_medida_unidade_construtiva_reserva = $_POST["valor_descricao_unidade_medida_unidade_construtiva_reserva"];

        $recebe_codigo_cobra_unidade_construtiva_reserva = $_POST["valor_codigo_obra_unidade_construtiva_reserva"];

        if(!empty($recebe_nome_unidade_construtiva_reserva) && !empty($recebe_numero_repeticoes_unidade_construtiva_reserva) && !empty($recebe_sigla_unidade_medida_unidade_construtiva_reserva)
        && !empty($recebe_descricao_unidade_medida_unidade_construtiva_reserva) && !empty($recebe_codigo_cobra_unidade_construtiva_reserva))
        {
            $resultado_verifica_duplicidade_unidade_construtiva_reserva = $unidade_construtiva_reserva_controladora->verificaDuplicidadeRegistroUnidadeConstrutivaReserva($recebe_nome_unidade_construtiva_reserva);

            if($resultado_verifica_duplicidade_unidade_construtiva_reserva === "nao localizado")
            {
                $resultado_cadastro_unidade_construtiva_reserva = $unidade_construtiva_reserva_controladora->cadastrarUnidadeConstrutivaReserva($recebe_nome_unidade_construtiva_reserva,$recebe_numero_repeticoes_unidade_construtiva_reserva,
                $recebe_sigla_unidade_medida_unidade_construtiva_reserva,$recebe_descricao_unidade_medida_unidade_construtiva_reserva,$recebe_codigo_cobra_unidade_construtiva_reserva);

                echo json_encode($resultado_cadastro_unidade_construtiva_reserva);
            }else{
                echo json_encode("Unidade construtiva já cadastrada");
            }
        }else{
            echo json_encode("Favor verificar o preenchimento dos campos");
        }
    }
}else if($_SERVER["REQUEST_METHOD"] === "GET")
{

}
?>