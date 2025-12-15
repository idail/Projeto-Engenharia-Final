<?php
require("../modelo/UnidadeConstrutiva.php");
class UnidadeConstrutivaControladora{
    private $unidade_construtiva;

    public function __construct()
    {
        $this->unidade_construtiva = new UnidadeConstrutiva();
    }

    public function cadastrarUnidadeConstrutiva($recebe_nome_unidade_construtiva,$recebe_numero_repeticoes_unidade_construtiva,$recebe_sigla_unidade_medida_unidade_construtiva,$recebe_unidade_medida_unidade_construtiva,$recebe_codigo_obra)
    {
        $this->unidade_construtiva->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $this->unidade_construtiva->setNumero_Repeticoes_Unidade_Construtiva($recebe_numero_repeticoes_unidade_construtiva);
        $this->unidade_construtiva->setSigla_Unidade_Medida_Unidade_Construtiva($recebe_sigla_unidade_medida_unidade_construtiva);
        $this->unidade_construtiva->setUnidade_Medida_Unidade_Construtiva($recebe_unidade_medida_unidade_construtiva);
        $this->unidade_construtiva->setCodigo_Obra($recebe_codigo_obra);
        $resultadoCadastrarUnidadeConstrutiva = $this->unidade_construtiva->cadastrarUnidadeConstrutiva();
        return $resultadoCadastrarUnidadeConstrutiva;
    }

    public function verificaDuplicidadeRegistroUnidadeConstrutiva($recebe_nome_unidade_construtiva)
    {
        $this->unidade_construtiva->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        $resultadoVerificaDuplicidadeUnidadeConstrutiva = $this->unidade_construtiva->verificaDuplicidadeRegistroUnidadeConstrutiva();
        return $resultadoVerificaDuplicidadeUnidadeConstrutiva;
    }

    public function buscarUnidadesContrutivas($recebe_codigo_obra,$recebe_filtro_unidade_construtiva,$recebe_valor_filtro_unidade_construtiva)
    {
        $this->unidade_construtiva->setCodigo_Obra($recebe_codigo_obra);
        $this->unidade_construtiva->setFiltro_Unidade_Construtiva($recebe_filtro_unidade_construtiva);
        $this->unidade_construtiva->setValor_Filtro_Unidade_Construtiva($recebe_valor_filtro_unidade_construtiva);
        return $this->unidade_construtiva->buscarUnidadeConstrutivas();
    }

    public function buscarUnidadeConstrutivaObra($recebe_codigo_obra,$recebe_nome_unidade_construtiva,$recebe_nome_obra)
    {
        $this->unidade_construtiva->setCodigo_Obra($recebe_codigo_obra);
        $this->unidade_construtiva->setNome_Unidade_Construtiva($recebe_nome_unidade_construtiva);
        //setei no valor_filtro_unidade_construtiva para nao 
        //ter necessidade de criar atribudo privado nome da obra e tambem pois e um filtro
        $this->unidade_construtiva->setValor_Filtro_Unidade_Construtiva($recebe_nome_obra); 
        return $this->unidade_construtiva->buscarUnidadeConstrutivaObra();
    }

    public function buscarUnidadeConstrutivaCadastramentoUnidadeConstrutivaReserva($recebe_codigo_unidade_construtiva)
    {
        $this->unidade_construtiva->setCodigo_Unidade_Construtiva($recebe_codigo_unidade_construtiva);
        return $this->unidade_construtiva->buscarUnidadeConstrutivaCadastramentoUnidadeConstrutivaReserva();
    }
}
?>