<?php
require("../modelo/ImportacaoSINAPI.php");
class ImportacaoSINAPIControladora{
    private $importacao_sinapi;

    public function __construct()
    {
        $this->importacao_sinapi = new ImportacaoSINAPI();
    }

    public function inserirDadosInsumoSinapi($dados_insumos_sinapi)
    {
        $this->importacao_sinapi->setDados_Insumo_Sinapi($dados_insumos_sinapi);
        return $this->importacao_sinapi->inserirDadosInsumosSinapi();
    }

    public function inserirDadosServicosSinapi($dados_servicos_sinapi)
    {
        $this->importacao_sinapi->setDados_Servicos_Sinapi($dados_servicos_sinapi);
        return $this->importacao_sinapi->inserirDadosServicosSinapi();
    }
}
?>