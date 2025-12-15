<?php
//é importado a classe insumoscontroladora.php
require("../controladora/ComposicaoControladora.php");
//O valor diz aos navegadores para permitir que o código de solicitação de qualquer origem acesse o recurso
header('Access-Control-Allow-Origin: *');
//Especifica um ou mais métodos permitidos ao acessar um recurso em resposta a uma solicitação de comprovação
header("Access-Control-Allow-Methods: POST , GET , DELETE");
//e verificado se o parametro processo_acao existe e caso existe sera entrado no if
$composicao_controladora = new ComposicaoControladora();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recebe o JSON enviado pelo fetch / AJAX
    $json = file_get_contents('php://input');

    // Decodifica para array associativo
    $dados = json_decode($json, true);

    if (!$dados) {
        echo json_encode([
            'status' => 'erro',
            'mensagem' => 'Não foi possível decodificar o JSON.'
        ]);
        exit;
    }

    // Verifica se o processo é o esperado
    if (isset($dados['processo_importar_revit']) && $dados['processo_importar_revit'] === 'importar_quantitativos_revit') {

        $quantitativos = $dados['dados_quantitativos'] ?? [];

        // Aqui você pode iterar e imprimir os dados para teste
        foreach ($quantitativos as $item) {
            // Exemplo de acesso: $item['codigo'], $item['descricao'], $item['quantidade']
            // Para teste, podemos imprimir no log ou retornar como JSON
        }

        // Retorna o que recebeu para teste
        echo json_encode([
            'status' => 'sucesso',
            'mensagem' => 'JSON recebido com sucesso.',
            'quantitativos' => $quantitativos
        ]);
        exit;
    } else {
        echo json_encode([
            'status' => 'erro',
            'mensagem' => 'Parâmetro processo_importar_revit inválido.'
        ]);
        exit;
    }
}
?>