<?php
require("../modelo/RelatorioCurvaABCInsumo.php");
class RelatorioCurvaABCInsumoControladora{
    private $relatorio_curva_abc_insumo;

    public function __construct()
    {
        $this->relatorio_curva_abc_insumo = new RelatorioCurvaABCInsumo();
    }

    public function gerar_relatori_curva_abc_insumos($recebe_codigo_obra,$recebe_nome_unidade_construtiva)
    {
        $this->relatorio_curva_abc_insumo->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_curva_abc_insumo->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->relatorio_curva_abc_insumo->gerar_relatori_curva_abc_insumos();
    }

    public function gerar_relatori_curva_abc_insumos_excel($recebe_codigo_obra,$recebe_nome_unidade_construtiva)
    {
        $this->relatorio_curva_abc_insumo->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_curva_abc_insumo->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->relatorio_curva_abc_insumo->gerar_relatori_curva_abc_insumos_excel();
    }
}
?>