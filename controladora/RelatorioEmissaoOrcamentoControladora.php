<?php
require("../modelo/RelatorioEmissaoOrcamento.php");
class RelatorioEmissaoOrcamentoControladora{
    private $relatorio_emissao_orcamento;

    public function __construct()
    {
        $this->relatorio_emissao_orcamento = new Relatorio_Emissao_Orcamento();
    }

    public function gerar_relatorio_emissao_orcamento_analitico($recebe_codigo_obra,$recebe_unidade_construtiva,$recebe_data_hora)
    {
        $this->relatorio_emissao_orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_emissao_orcamento->setNome_Unidade_Construtiva($recebe_unidade_construtiva);
        $this->relatorio_emissao_orcamento->setData_Hora($recebe_data_hora);
        $this->relatorio_emissao_orcamento->gerar_relatorio_emissao_orcamento_analitico();
    }

    public function gerar_relatorio_emissao_orcamento_analitico_xls($recebe_codigo_obra,$recebe_unidade_construtiva,$recebe_data_hora)
    {
        $this->relatorio_emissao_orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_emissao_orcamento->setNome_Unidade_Construtiva($recebe_unidade_construtiva);
        $this->relatorio_emissao_orcamento->setData_Hora($recebe_data_hora);
        $this->relatorio_emissao_orcamento->gerar_relatorio_emissao_orcamento_analitico_xls();
    }

    public function gerar_relatorio_emissao_orcamento_sintetico($recebe_codigo_obra,$recebe_unidade_construtiva,$recebe_data_hora)
    {
        $this->relatorio_emissao_orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_emissao_orcamento->setNome_Unidade_Construtiva($recebe_unidade_construtiva);
        $this->relatorio_emissao_orcamento->setData_Hora($recebe_data_hora);
        $this->relatorio_emissao_orcamento->gerar_relatorio_emissao_orcamento_sintetico();
    }

    public function gerar_relatorio_emissao_orcamento_sintetico_xls($recebe_codigo_obra,$recebe_unidade_construtiva,$recebe_data_hora)
    {
        $this->relatorio_emissao_orcamento->setCodigo_Obra($recebe_codigo_obra);
        $this->relatorio_emissao_orcamento->setNome_Unidade_Construtiva($recebe_unidade_construtiva);
        $this->relatorio_emissao_orcamento->setData_Hora($recebe_data_hora);
        $this->relatorio_emissao_orcamento->gerar_relatorio_emissao_orcamento_sintetico_xls();
    }
}
?>