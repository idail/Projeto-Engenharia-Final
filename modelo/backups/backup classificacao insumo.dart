// -----------------------------
        // FUNÇÃO PARA CLASSIFICAR TIPO DO INSUMO
        // -----------------------------
        // $classificarTipoInsumo = function ($item) use ($normalizar) {

        //     $descricao = $normalizar($item["descricao"]);
        //     $unidade   = $normalizar($item["unidade"]);
        //     $tipoBruto = $normalizar($item["tipo_insumo"]); // vem do arquivo SINAPI

        //     // 1) VERIFICAÇÃO DIRETA DO SINAPI (SE VIER CORRETO)
        //     if (in_array($tipoBruto, ["material", "mão de obra", "equipamento", "serviço"])) {
        //         return $tipoBruto;
        //     }

        //     // 2) MÃO DE OBRA (por unidade)
        //     if (in_array($unidade, ["h", "hh", "hora", "diaria", "dia", "mes"])) {
        //         return "mão de obra";
        //     }

        //     $descricao = $normalizar($item["descricao"]);

        //     // 2.1 MÃO DE OBRA (por nome)
        //     $palavrasMaoObra = [
        //         "pedreiro",
        //         "servente",
        //         "vigia",
        //         "carpinteiro",
        //         "pintor",
        //         "operador",
        //         "mestre",
        //         "ajudante",
        //         "auxiliar",
        //         "encarregado",
        //         "almoxarife",
        //         "engenheiro",
        //         "técnico",
        //         "armador",
        //         "soldador"
        //     ];
        //     foreach ($palavrasMaoObra as $p) {
        //         if (strpos($descricao, $p) !== false) {
        //             return "mão de obra";
        //         }
        //     }

        //     // 3) EQUIPAMENTO / EQUIPAMENTO DE OBRA
        //     $palavrasEquip = ["betoneira", "rompedor", "guindaste", "plataforma", "escavadeira", "compactador"];
        //     foreach ($palavrasEquip as $p) {
        //         if (strpos($descricao, $p) !== false) {
        //             return "equipamento de obra";
        //         }
        //     }

        //     // caso seja locação
        //     if (strpos($descricao, "locação") !== false || strpos($descricao, "aluguel") !== false) {
        //         return "equipamento de obra";
        //     }

        //     // 4) SERVIÇO
        //     if (
        //         strpos($descricao, "execução") !== false ||
        //         strpos($descricao, "fornecimento e aplicação") !== false ||
        //         strpos($descricao, "serviço") !== false
        //     ) {
        //         return "serviço";
        //     }

        //     // 5) PADRÃO → MATERIAL
        //     return "material";
        // };