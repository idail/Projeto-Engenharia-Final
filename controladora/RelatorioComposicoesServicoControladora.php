<?php
require("../modelo/RelatorioComposicoesServico.php");
class RelatorioComposicoesServicoControladora{
    private $relatorio_composicoes_servico;

    public function __construct()
    {
        $this->relatorio_composicoes_servico = new RelatorioComposicoesServico();
    }

    public function gerar_relatorio_composicoes_servicos_obra($recebe_codigo_obra,$recebe_nome_unidade_construtiva,$recebe_codigo_servico)
    {
        $this->relatorio_composicoes_servico->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_composicoes_servico->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->relatorio_composicoes_servico->setCodigo_Servico($recebe_codigo_servico);
        $this->relatorio_composicoes_servico->gerar_relatorio_composicoes_servicos_obra();
    }
}
?>