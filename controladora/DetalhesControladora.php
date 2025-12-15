<?php
//e verificado se a sessao nao existe e caso nao exista e inicializada
if(!isset($_SESSION))
{
    session_start();
}
//é importado a classe detalhes.php
require("../modelo/Detalhes.php");
//e declarada a classe detalhescontroladora
class DetalhesControladora{
    //e declarada a variavel privada detalhes que quando ocorrer a instancia da classe detalhescontroladora ira receber a instancia da classe modelo detalhes
    private $detalhes;

    //e declarado o metodo construtor da classe detalhescontroladora que em todo momento que ocorrer o instanciamento da classe detalhescontroladora primeiramente ira atribuir a variavel
    //privada detalhes o objeto instanciado de detalhes
    public function __construct()
    {
        $this->detalhes = new Detalhes();
    }

    //e declarado o metodo cadastrarDetalhes que recebe como parametro os campos do formulario de detalhes para cadastro
    public function cadastrarDetalhesPrecos($recebe_CodigosAuxDetalhes,$recebe_DescDetalhes,$recebe_MemDescritivo,$recebe_PrecoUnit,$recebe_DataPreco,$codigos_insumos_registrado)
    {
        //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo codigo auxiliar detalhes o valor informado
        $this->detalhes->setCodigo_Auxiliar($recebe_CodigosAuxDetalhes);
        //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo descricao detalhes o valor informado
        $this->detalhes->setDescricao_Detalhe($recebe_DescDetalhes);

        $this->detalhes->setMemorial_Descritivo($recebe_MemDescritivo);

        $this->detalhes->setPreco_Unitario($recebe_PrecoUnit);

        $this->detalhes->setData_Preco($recebe_DataPreco);

        //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo codigo insumos detalhes o valor informado
        $this->detalhes->setCodigo_Insumos_Detalhes_Precos($codigos_insumos_registrado);
        // $objeto_detalhes->setStatus_Detalhe($registros_StatusDetalhes);
        // $objeto_detalhes->setCodigo_Tabela_Detalhes($registros_CodTabela);
        $resultado_InserirDetalhes = $this->detalhes->cadastrarDetalhesPrecos();
        return $resultado_InserirDetalhes;
    }

    public function cadastrarDetalhesPrecosNovoAlteracao($recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao,$recebeDescricaoDetalhesPrecosNovoAlteracao,$recebeMemorialDescritivoDetalhesPrecosNovoAlteracao
    ,$recebePrecoUnitarioDetalhesPrecosNovoAlteracao,$recebeDataDetalhesPrecosNovoAlteracao,$recebeCodigoInsumosNovoAlteracao)
    {
        $this->detalhes->setCodigo_Auxiliar($recebeCodigoAuxiliarDetalhesPrecosNovoAlteracao);
        $this->detalhes->setDescricao_Detalhe($recebeDescricaoDetalhesPrecosNovoAlteracao);
        $this->detalhes->setMemorial_Descritivo($recebeMemorialDescritivoDetalhesPrecosNovoAlteracao);
        $this->detalhes->setPreco_Unitario($recebePrecoUnitarioDetalhesPrecosNovoAlteracao);
        $this->detalhes->setData_Preco($recebeDataDetalhesPrecosNovoAlteracao);
        $this->detalhes->setCodigo_Insumos_Detalhes_Precos($recebeCodigoInsumosNovoAlteracao);

        $resultadoInserirDetalhesPrecosNovoAlteracao = $this->detalhes->cadastrarDetalhesPrecosNovoAlteracao();

        return $resultadoInserirDetalhesPrecosNovoAlteracao;
    }

    //declarado o metodo buscaCodAux que ira sempre buscar o ultimo codigo auxiliar de detalhes e retornar a requisição ajax
    public function buscaCodAux($recebe_codigo_insumo_registrado)
    {
        $this->detalhes->setCodigo_Insumos_Detalhes_Precos($recebe_codigo_insumo_registrado);
        $resultado_BuscaraCodAx = $this->detalhes->buscar_CodigoAuxiliar();
        return $resultado_BuscaraCodAx;
    }

    //e declarado o metodo buscar_Detalhes que ira buscar os detalhes
    public function buscar_Detalhes($filtro_D,$busca_D)
    {
        //e verificado se a sessao de insumo e diferente de vazio e sendo entrara no if
        if(!empty($_SESSION["codigo_insumo_inserido"]))
        {
            //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo filtro o valor informado
            $this->detalhes->setFiltro_Detalhes($filtro_D);
            //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo valor filtro o valor informado
            $this->detalhes->setValor_Filtro_Detalhes($busca_D);
            //como acima ja foi inicializada a instancia da classe detalhes e atribuido o objeto a variavel privada detalhes e setado no atributo codigo insumos detalhes a sessao codigo insumo
            $this->detalhes->setCodigo_Insumos_Detalhes_Precos($_SESSION["codigo_insumo_inserido"]);
            //e declarada a variavel $registros_Detalhes que ira receber o retorno da busca localizada
            $registros_Detalhes = $this->detalhes->buscar_Detalhes();

            //e verificado se a variavel $registros_Detalhes e igual ao valor informado e caso seja será retornada a mensagem abaixo
            if($registros_Detalhes == "SQLSTATE[HY093]: Invalid parameter number: parameter was not defined")
                return "Nenhum registro localizado";
            //senao sera retornado os registros da busca
            else
                return $registros_Detalhes;
        }else
        {
            //echo json_encode("nenhuma sessao ainda");
        }
    }

    public function buscarDetalhesEspecificosAlteracao($recebe_codigo_detalhes_insumos)
    {
        $this->detalhes->setCodigo_Insumos_Detalhes_Precos($recebe_codigo_detalhes_insumos);

        $registros_DetalhesEspecificoAlteracao = $this->detalhes->buscarDetalhesEspecificoAlteracao();

        return $registros_DetalhesEspecificoAlteracao;
    }

    public function excluirDetalheEspecifico($rece_codigo_detalhe_excluir_especifo)
    {
        $this->detalhes->setCodigo_Detalhes($rece_codigo_detalhe_excluir_especifo);
        $resultadoExcluirDetalheEspecifico = $this->detalhes->excluirDetalheEspecifico();
        return $resultadoExcluirDetalheEspecifico;
    }

    public function alterarDetalhePrecoEspecifico($recebeDescricaoDetalhePrecoAlterar,$recebeMemorialDescritivoDetalhePrecoAlterar,
    $recebePrecoUnitarioDetalhePrecoAlterar,$recebeDataDetalhePrecoAlterar,$recebeCodigoDetalhePrecoAlterar)
    {
        $this->detalhes->setDescricao_Detalhe($recebeDescricaoDetalhePrecoAlterar);
        $this->detalhes->setMemorial_Descritivo($recebeMemorialDescritivoDetalhePrecoAlterar);
        $this->detalhes->setPreco_Unitario($recebePrecoUnitarioDetalhePrecoAlterar);
        $this->detalhes->setData_Preco($recebeDataDetalhePrecoAlterar);
        $this->detalhes->setCodigo_Detalhes($recebeCodigoDetalhePrecoAlterar);

        $resultadoDetalhePrecoAlterarEspecifico = $this->detalhes->alterarDetalheEspecifico();

        return $resultadoDetalhePrecoAlterarEspecifico;
    }

    public function BuscarDetalhesInsumoComposicao($recebeCodigoIDC,$recebeFiltroBDIC,$recebeValorFBDIC)
    {
        $this->detalhes->setCodigo_Insumos_Detalhes_Precos($recebeCodigoIDC);
        $this->detalhes->setFiltro_Detalhes($recebeFiltroBDIC);
        $this->detalhes->setValor_Filtro_Detalhes($recebeValorFBDIC);

        $resultadoBuscaDIC = $this->detalhes->BuscarDetalhesInsumoComposicao();

        return $resultadoBuscaDIC;
    }

    public function BuscarPrecoDetalheInsumosComposicao($recebeCodigoBPUIC)
    {
        $this->detalhes->setCodigo_Detalhes($recebeCodigoBPUIC);

        $resultadoBuscaPUIC = $this->detalhes->BuscarPrecoDetalheInsumosComposicao();

        return $resultadoBuscaPUIC;
    }

    public function buscarDetalhesInsumosPrincipaisCadastramentoDetalhesPrincipaisReserva()
    {
        return $this->detalhes->buscarDetalhesInsumosPrincipaisCadastramentoDetalhesPrincipaisReserva();
    }
}
?>