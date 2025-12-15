<?php 
//e verificado se a sessao nao existe e caso nao exista e inicializada
if(!isset($_SESSION))
{
    session_start();
}
//é importado a classe precos.php
require("../modelo/Precos.php");
//e declarada a classe precoscontroladora
class PrecosControladora{
    //e declarada a variavel privada precos que quando ocorrer a instancia da classe precoscontroladora ira receber a instancia da classe modelo precos
    private $precos;
    
    //e declarado o metodo construtor da classe precoscontroladora que em todo momento que ocorrer o instanciamento da classe precoscontroladora primeiramente ira atribuir a variavel
    //privada precos o objeto instanciado de precos
    public function __construct()
    {
        $this->precos = new Precos();
    }

    //e declarado o metodo inserirPreco que recebe como parametro os campos do formulario de precos para cadastro
    public function inserirPreco($recebe_CodT,$recebe_CodAuxiliarP,$recebe_DescDP,$recebe_MD,$recebe_PU,$recebe_DataP,$recebe_CodIN)
    {
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo codigo tabela precos o valor informado
        $this->precos->setCodigo_Tabela_Precos($recebe_CodT);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo codigo auxiliar precos o valor informado
        $this->precos->setCodigo_Auxiliar_Precos($recebe_CodAuxiliarP);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo descricao detalhes o valor informado
        $this->precos->setDescricao_Detalhe($recebe_DescDP);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo memorial descritivo o valor informado
        $this->precos->setMemorial_Descritivo($recebe_MD);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo preco unitario o valor informado
        $this->precos->setPreco_Unitario($recebe_PU);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo preco unitario o valor informado
        $this->precos->setData_Preco($recebe_DataP);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo data preco o valor informado
        $this->precos->setCodigo_Insumos_Precos($recebe_CodIN);
        
        //return $this->precos->getPreco_Unitario();
        //e declarado a variavel $resultado_InserirPreco que ira receber o retorno da insercao de precos do metodo inserirPrecos
        $resultado_InserirPreco = $this->precos->inserirPrecos();
        //e verificado se a variavel $resultado_InserirPreco e diferente de vazia e sendo entrara no if
        if(!empty($resultado_InserirPreco))
        //sera retornado o valor da variavel $resultado_InserirPreco
            return $resultado_InserirPreco;
    }

    //e declarado o metodo buscaPrecos que recebe como parametro p filtro desejado para buscar os precos
    public function buscaPrecos($valor_FBP,$valor_BP)
    {
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo filtro precos o valor informado
        $this->precos->setFiltro_Precos($valor_FBP);
        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo valor do filtro precos o valor informado
        $this->precos->setValor_Filtro_Precos($valor_BP);

        //após implementar a busca de insumos troca o nome da sessao pois essa e usada no cadastro nao na busca
        $recebe_valor_CodI = $_SESSION["codigo_insumo_inserido"];

        //como acima ja foi inicializada a instancia da classe precos e atribuido o objeto a variavel privada precos e setado no atributo codigo insumos precos o valor informado
        $this->precos->setCodigo_Insumos_Precos($recebe_valor_CodI);

        //e declarada a variavel $registros_Precos que ira receber os registros do metodo buscaPrecos
        $registros_Precos = $this->precos->buscaPrecos();
        //e verificado se a variavel $registros_Precos e diferente de vazia e sendo entrara no if
        if(!empty($registros_Precos))
        //e retornado o valor da variavel $registros_Precos
            return $registros_Precos;
    }

    public function visualizaInformacoesDetalhesPrecos($recebe_codigo_insumos_detalhes_precos)
    {
        $this->precos->setCodigo_Insumos_Precos($recebe_codigo_insumos_detalhes_precos);
        $registros_DetalhesPrecos = $this->precos->buscaDetalhesPrecos();
        return $registros_DetalhesPrecos;
    }
}
?>