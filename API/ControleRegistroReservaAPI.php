<?php
//é importado a classe unidademedidacontroladora.php
require("../controladora/ControleRegistroReservaControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET");

$controle_registro_reserva_controladora = new ControleRegistroReservaControladora();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $processo_controle_registro_reserva = $_POST["processo_controle_registro_reserva"];

    $recebe_gravar_registros_tabela_reserva = $_POST["valor_gravacao_registros_reserva"];

    $recebe_gravacao_registros_reserva_convertido_booleana = filter_var($recebe_gravar_registros_tabela_reserva, FILTER_VALIDATE_BOOL);

    if ($recebe_gravacao_registros_reserva_convertido_booleana === false) {
        if ($processo_controle_registro_reserva === "inserir_controle_registro_reserva") {
            $recebe_codigo_obra_orcamento_registro_reserva = $_POST["valor_codigo_obra_orcamento"];

            $recebe_tipo_nivel_registro_reserva = $_POST["valor_tipo_nivel_orcamento"];

            $recebe_codigo_unidade_construtiva_registro_reserva = $_POST["valor_codigo_unidade_construtiva_registro_reserva"];

            $recebe_nome_unidade_construtiva_registro_reserva = $_POST["valor_nome_unidade_construtiva_registro_reserva"];

            $recebe_gravacao_registros_reserva_convertido_booleana = true;

            $resultado_cadastro_registro_reserva =
                $controle_registro_reserva_controladora->cadastroControleRegistroReserva(
                    $recebe_gravacao_registros_reserva_convertido_booleana,
                    $recebe_codigo_obra_orcamento_registro_reserva,
                    $recebe_codigo_unidade_construtiva_registro_reserva,
                    $recebe_tipo_nivel_registro_reserva,
                    $recebe_nome_unidade_construtiva_registro_reserva
                );

            echo json_encode($resultado_cadastro_registro_reserva);
        }
    } else {
        if ($processo_controle_registro_reserva === "atualizar_controle_registro_reserva_apos_atualizar_orcamento") {
            // $recebe_codigo_obra_atualizar_registro_reserva = $_POST["valor_codigo_obra_atualizar_registro_reserva"];

            // $recebe_codigo_unidade_construtiva_atualizar_registro_reserva = $_POST["valor_codigo_unidade_construtiva_atualizar_registro_reserva"];

            // $resultado_atualizar_registro_reserva_apos_atualizar_orcamento =
            //     $controle_registro_reserva_controladora->atualizaRegistroReserva(0, $recebe_codigo_obra_atualizar_registro_reserva, $recebe_codigo_unidade_construtiva_atualizar_registro_reserva);
            // echo json_encode($resultado_atualizar_registro_reserva_apos_atualizar_orcamento);

            // 🔹 Código da obra (escala)
            if (!isset($_POST["valor_codigo_obra_atualizar_registro_reserva"])) {
                echo json_encode(false);
                exit;
            }

            $recebe_codigo_obra_atualizar_registro_reserva =
                (int) $_POST["valor_codigo_obra_atualizar_registro_reserva"];

            // 🔹 Códigos das unidades construtivas (array)
            if (!isset($_POST["valor_codigo_unidade_construtiva_atualizar_registro_reserva"])) {
                echo json_encode(false);
                exit;
            }

            $recebe_codigo_unidade_construtiva_atualizar_registro_reserva =
                $_POST["valor_codigo_unidade_construtiva_atualizar_registro_reserva"];

            // Garante array
            if (!is_array($recebe_codigo_unidade_construtiva_atualizar_registro_reserva)) {
                $recebe_codigo_unidade_construtiva_atualizar_registro_reserva = [
                    $recebe_codigo_unidade_construtiva_atualizar_registro_reserva
                ];
            }

            if(isset($_POST["valor_acao"])){
                $recebe_valor_acao = $_POST["valor_acao"];
            }

            // Força inteiro nos códigos
            $recebe_codigo_unidade_construtiva_atualizar_registro_reserva =
                array_map('intval', $recebe_codigo_unidade_construtiva_atualizar_registro_reserva);

            // 🔹 Controle (0 ou 1)
            // $recebe_controle_registro_reserva = 0;

            $recebe_gravacao_registro_reserva = $_POST["valor_gravacao_registros_reserva"];

            // $recebe_gravacao_registros_reserva_convertido_booleana = filter_var($recebe_gravacao_registro_reserva, FILTER_VALIDATE_BOOL);

            // $recebe_gravacao_registros_reserva_convertido_booleana = false;

            if($recebe_valor_acao === "atualizacao_orcamento_final")
            {
                $recebe_gravacao_registros_reserva_convertido_booleana = false;
            }else{
                $recebe_gravacao_registros_reserva_convertido_booleana = true;
            }

            $resultado =
                $controle_registro_reserva_controladora
                ->atualizaRegistroReserva(
                    $recebe_gravacao_registros_reserva_convertido_booleana,
                    $recebe_codigo_obra_atualizar_registro_reserva,
                    $recebe_codigo_unidade_construtiva_atualizar_registro_reserva
                );

            echo json_encode($resultado);
        }
    }
} else if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $processo_controle_registro_reserva = $_GET["processo_controle_registro_reserva"];

    if ($processo_controle_registro_reserva === "controle_registro_reserva") {
        $recebe_codigo_obra_orcamento_registro_reserva = $_GET["valor_codigo_obra_orcamento_registro_reserva"];

        $recebe_codigo_unidade_construtiva_registro_reserva = $_GET["valor_codigo_unidade_construtiva_registro_reserva"];

        $recebe_nome_unidade_construtiva_registro_reserva = $_GET["valor_nome_unidade_construtiva_registro_reserva"];

        $resultado_controle_registro_reserva = $controle_registro_reserva_controladora->controleRegistroReserva(
            $recebe_codigo_obra_orcamento_registro_reserva,
            $recebe_codigo_unidade_construtiva_registro_reserva,
            $recebe_nome_unidade_construtiva_registro_reserva
        );

        echo json_encode($resultado_controle_registro_reserva);
    } else if ($processo_controle_registro_reserva === "controle_registro_reserva_lote") {
        $codigoObra = $_GET["valor_codigo_obra_orcamento_registro_reserva"];

        // Arrays vindos do frontend
        $codigosUnidades = $_GET["valor_codigo_unidade_construtiva_registro_reserva"] ?? [];
        $nomesUnidades   = $_GET["valor_nome_unidade_construtiva_registro_reserva"] ?? [];

        if (!is_array($codigosUnidades) || !is_array($nomesUnidades)) {
            echo json_encode([
                "erro" => "Parâmetros de unidades construtivas inválidos"
            ]);
            exit;
        }

        $resultado = $controle_registro_reserva_controladora
            ->controleRegistroReservaLote(
                $codigoObra,
                $codigosUnidades,
                $nomesUnidades
            );

        echo json_encode($resultado);
    }
}
?>