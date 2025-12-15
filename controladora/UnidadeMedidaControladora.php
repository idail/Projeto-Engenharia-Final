<?php 
//é importado a classe unidademedida.php
require("../modelo/UnidadeMedida.php");
//é declarada a classe unidademedidacontroladora
class UnidadeMedidaControladora{
    //e declarada a variavel privada unidade_medida que quando ocorrer a instancia da classe unidademedidacontroladora ira receber a instancia da classe modelo unidademedida
    private $unidade_medida;

    //e declarado o metodo construtor da classe unidademedidacontroladora que em todo momento que ocorrer o instanciamento da classe unidademedidacontroladora primeiramente ira atribuir a variavel
    //privada unidade_medida o objeto instanciado de unidademedida
    public function __construct()
    {
        $this->unidade_medida = new UnidadeMedida();
    }

    //e declarado o metodo inserir_UM que recebe como parametro os valores do formulario de unidade de medidas para cadastro
    public function inserir_UM($siglaum,$descum)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo sigla unidade de medida o valor informado
        $this->unidade_medida->setSigla_Unidade_Medida($siglaum);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo descricao unidade de medida o valor informado
        $this->unidade_medida->setDescricao_Unidade_Medida($descum);
        //e declarada a variavel $retorno_InserirUM que ira receber o retorno do cadastro da unidade de medida do metodo cadastrar_UnidadeMedida
        $retorno_InserirUM = $this->unidade_medida->cadastrar_UnidadeMedida();
        //e verificado se a variavel $retorno_InserirUM e diferente de vazio e sendo entrara no if
        if(!empty($retorno_InserirUM))
        //e retornado o valor da variavel $retorno_InserirUM para a unidademedidaapi
            return $retorno_InserirUM;
    }

    //e declarado o metodo buscar_UM que recebe como parametro os valores para pesquisa de unidade de medidas
    public function buscar_UM($filtro_selecionado_um,$busca_um_insumos)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo filtro unidade de medida o valor informado
        $this->unidade_medida->setFiltro_Unidade_Medida($filtro_selecionado_um);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo valor filtro unidade de medida o valor informado
        $this->unidade_medida->setValor_Filtro_Unidade_Medida($busca_um_insumos);
        //e declarada a variavel $registros_UMInsumos que ira receber o retorno da busca de unidade de medidas do metodo buscar_UnidadeMedida
        return $this->unidade_medida->buscar_UnidadeMedida();
        //e verificado se o valor da variavel $registros_UMInsumos e diferente de vazio e sendo entrara no if
        // if(!empty($registros_UMInsumos))
        // //e retornado o valor da variavel $registros_UMInsumos para a unidademedidaapi
        //     return $registros_UMInsumos;
    }

    //e declarado o metodo verificaRDUM para efetuar a busca no banco de dados e verificar se o a unidade de medida e a descricao da unidade de medida que sera cadastrada ja nao consta no banco de dados e caso conste nao ira cadastrar
    public function verificaRDUM($recebe_unidade_medida,$recebe_descricao_unidade_medida)
    {
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo sigla unidade de medida o valor informado
        $this->unidade_medida->setSigla_Unidade_Medida($recebe_unidade_medida);
        //como acima ja foi inicializada a instancia da classe unidade de medidas e atribuido o objeto a variavel privada unidade de medidas e setado no atributo descricao unidade de medida o valor informado
        $this->unidade_medida->setDescricao_Unidade_Medida($recebe_descricao_unidade_medida);
        //declarada a variavel $resultado_VerificaRDUM que ira receber o valor do metodo verificaRDUM
        $resultado_VerificaRDUM = $this->unidade_medida->verificaRDUM();
        //retornado o valor da variavel $resultado_VerificaRDUM
        return $resultado_VerificaRDUM;
    }

    public function buscarUnidadeMedidaInsumosPrincipaisCadastramentoUnidadeMedidaInsumosPrincipaisReserva()
    {
        return $this->unidade_medida->buscarUnidadeMedidaInsumosPrincipaisCadastramentoUnidadeMedidaInsumosPrincipaisReserva();
    }
    
}
?>