<?php
//é importado a classe tabelas.php
require("../modelo/Tabelas.php");
//e declarada a classe tabelascontroladora
class TabelasControladora{
    //e declarada a variavel privada tabelas que quando ocorrer a instancia da classe tabelascontroladora ira receber a instancia da classe modelo tabelas
    private $tabelas;

    //e declarado o metodo construtor da classe tabelascontroladora que em todo momento que ocorrer o instanciamento da classe tabelascontroladora primeiramente ira atribuir a variavel
    //privada detalhes o objeto instanciado de detalhes
    public function __construct()
    {
        $this->tabelas = new Tabelas();
    }

    //e declarado o metodo inserir_Tabelas para inserção da tabela no banco de dados, recebendo os parametros informados
    public function inserir_Tabelas($recebe_ntabela,$recebe_dtabela)
    {
        //como acima ja foi inicializada a instancia da classe tabelas e atribuido o objeto a variavel privada tabelas e setado no atributo numero de tabelas o valor informado
        $this->tabelas->setNumero_Tabela($recebe_ntabela);
        //como acima ja foi inicializada a instancia da classe tabelas e atribuido o objeto a variavel privada tabelas e setado no atributo nome de tabelas o valor informado
        $this->tabelas->setNome_Tabela($recebe_dtabela);
        //e declarada a variavel $resultado_InserirTabelas que recebera o retorno do metodo cadastrar_Tabelas
        $resultado_InserirTabelas = $this->tabelas->cadastrar_Tabelas();
        
        //e verificado se a variavel $resultado_InserirTabelas e diferente de null e sendo entrara no if
        if($resultado_InserirTabelas != null)
        //ira ser retornado o valor da variavel $resultado_InserirTabelas
            return $resultado_InserirTabelas;
    }

    //e declarado o metodo busca_Tabelas para efetuar a busca do registro de tabelas no banco de dados, recebendo os parametros informados
    function busca_Tabelas($filtro_TB,$busca_TB)
    {
        $this->tabelas->setFiltro_Tabelas($filtro_TB);
        $this->tabelas->setValor_Filtro_Tabelas($busca_TB);
        return $this->tabelas->buscar_Tabelas();
    }

    //e declarado o metodo verificaRDT para efetuar a busca no banco de dados e verificar se o numero da tabela e a tabela que sera cadastrada ja nao consta no banco de dados e caso conste nao ira cadastrar
    public function verificaRDT($recebe_numero_tabela,$recebe_nome_tabela)
    {
        //e atribuido ao atributo numero da tabela o valor recebido por parametro
        $this->tabelas->setNumero_Tabela($recebe_numero_tabela);
        //e atribuido ao atribuido nome tabela o valor recebido por parametro
        $this->tabelas->setNome_Tabela($recebe_nome_tabela);
        //e declarada a variavel $resultado_VerificaRegistroDuplicadoT que ira receber o valor do metodo verificaRegistroDuplicado
        $resultado_VerificaRegistroDuplicadoT = $this->tabelas->verificaRegistroDuplicado();
        // retornado o valor da variavel $resultado_VerificadoRegistroDuplicadoT
        return $resultado_VerificaRegistroDuplicadoT;
    }

    public function buscarCodigoInsumoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva()
    {
        return $this->tabelas->buscarCodigoInsumoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva();
    }

    public function buscarCodigoServicoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva()
    {
        return $this->tabelas->buscarCodigoServicoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva();
    }
}
?>