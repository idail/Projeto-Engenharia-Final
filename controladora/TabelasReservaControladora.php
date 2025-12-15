<?php
require("../modelo/TabelaReserva.php");
class TabelasReservaControladora{
    private $tabela_reserva;

    public function __construct()
    {
        $this->tabela_reserva = new TabelaReserva();
    }

    public function cadastrarTabelaReserva($registros_tabela_reserva_cadastro)
    {
        $this->tabela_reserva->setRegistros_Tabela_Reserva($registros_tabela_reserva_cadastro);
        return $this->tabela_reserva->cadastrarTabelaReserva();
    }

    public function buscarTabelasReserva($recebe_filtro_tabela_reserva,$recebe_valor_filtro_tabela_reserva)
    {
        $this->tabela_reserva->setFiltro_Tabela_Reserva($recebe_filtro_tabela_reserva);
        $this->tabela_reserva->setValor_Filtro_Tabela_Reserva($recebe_valor_filtro_tabela_reserva);
        return $this->tabela_reserva->buscarTabelasReserva();
    }

    public function buscar_TabelasReservaComposicaoOrcamento($filtrotb,$buscatb)
    {
        $this->tabela_reserva->setFiltro_Tabela_Reserva($filtrotb);
        $this->tabela_reserva->setValor_Filtro_Tabela_Reserva($buscatb);
        return $this->tabela_reserva->buscar_TabelasReservaComposicaoOrcamento();
    }

    //e declarado o metodo verificaRDT para efetuar a busca no banco de dados e verificar se o numero da tabela e a tabela que sera cadastrada ja nao consta no banco de dados e caso conste nao ira cadastrar
    public function verificaRegistroDuplicadoTabelaReserva($recebe_numero_tabela,$recebe_nome_tabela)
    {
        //e atribuido ao atributo numero da tabela o valor recebido por parametro
        $this->tabela_reserva->setNumero_Tabela_Reserva($recebe_numero_tabela);
        //e atribuido ao atribuido nome tabela o valor recebido por parametro
        $this->tabela_reserva->setNome_Tabela_Reserva($recebe_nome_tabela);
        //e declarada a variavel $resultado_VerificaRegistroDuplicadoT que ira receber o valor do metodo verificaRegistroDuplicado
        $resultado_VerificaRegistroDuplicadoT = $this->tabela_reserva->verificaRegistroDuplicadoReserva();
        // retornado o valor da variavel $resultado_VerificadoRegistroDuplicadoT
        return $resultado_VerificaRegistroDuplicadoT;
    }

    public function inserir_tabelas_reserva($recebe_ntabela,$recebe_dtabela)
    {
        //como acima ja foi inicializada a instancia da classe tabelas e atribuido o objeto a variavel privada tabelas e setado no atributo numero de tabelas o valor informado
        $this->tabela_reserva->setNumero_Tabela_Reserva($recebe_ntabela);
        //como acima ja foi inicializada a instancia da classe tabelas e atribuido o objeto a variavel privada tabelas e setado no atributo nome de tabelas o valor informado
        $this->tabela_reserva->setNome_Tabela_Reserva($recebe_dtabela);
        //e declarada a variavel $resultado_InserirTabelas que recebera o retorno do metodo cadastrar_Tabelas
        $resultado_InserirTabelas = $this->tabela_reserva->cadastrar_tabelas_reserva();
        
        //e verificado se a variavel $resultado_InserirTabelas e diferente de null e sendo entrara no if
        if($resultado_InserirTabelas != null)
        //ira ser retornado o valor da variavel $resultado_InserirTabelas
            return $resultado_InserirTabelas;
    }
}
?>