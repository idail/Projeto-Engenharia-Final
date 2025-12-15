<?php
require("../modelo/RelatorioCurvaABCServico.php");
class RelatorioCurvaABCServicoControladora{
    private $relatorio_curva_abc_servico;

    public function __construct()
    {
        $this->relatorio_curva_abc_servico = new RelatorioCurvaABCServico();
    }

    public function gerar_relatorio_curva_abc_servicos($recebe_codigo_obra,$recebe_nome_unidade_construtiva)
    {
        $this->relatorio_curva_abc_servico->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_curva_abc_servico->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->relatorio_curva_abc_servico->gerar_relatorio_curva_abc_servicos();
    }

    public function gerar_relatorio_curva_abc_servicos_excel($recebe_codigo_obra,$recebe_nome_unidade_construtiva)
    {
        $this->relatorio_curva_abc_servico->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_curva_abc_servico->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->relatorio_curva_abc_servico->gerar_relatorio_curva_abc_servicos_excel();
    }
}
?>