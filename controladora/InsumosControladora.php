<?php
//é importado a classe insumos.php
require("../modelo/Insumos.php");
//e declarada a classe insumoscontroladora
class InsumosControladora{
    //e declarada a variavel privada insumos que quando ocorrer a instancia da classe insumoscontroladora ira receber a instancia da classe modelo insumos
    private $insumos;

    //e declarado o metodo construtor da classe insumoscontroladora que em todo momento que ocorrer o instanciamento da classe insumoscontroladora primeiramente ira atribuir a variavel
    //privada insumos o objeto instanciado de insumos
    public function __construct()
    {
        $this->insumos = new Insumos();
    }

    //e declarado o metodo cadastrarInsumos que recebe como parametro os campos do formulario de insumos para cadastro
    public function cadastrarInsumos($recebe_NInsumos,$recebe_DTabela,$recebe_CodigoInsumoFormulario,$recebe_DescInsumo,$recebe_SinonimoInsumo,$recebe_NumeroGInsumo,$recebe_NomeGInsumo,$recebe_SiglaUM,$recebe_DescUMInsumo,$recebePrecoInsumo,$recebe_tipo_do_insumo)
    {
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo codigo tabela insumos o valor informado
        $this->insumos->setCodigo_Tabela_Insumos($recebe_NInsumos);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo nome tabela insumos o valor informado
        $this->insumos->setNome_Tabela_Insumos($recebe_DTabela);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo codigo insumos formulario o valor informado
        $this->insumos->setCodigo_Insumo_Formulario($recebe_CodigoInsumoFormulario);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo descricao insumos o valor informado
        $this->insumos->setDescricao_Insumo($recebe_DescInsumo);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo sinonimo insumos o valor informado
        $this->insumos->setSinonimo_Insumo($recebe_SinonimoInsumo);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo grupo insumos o valor informado
        $this->insumos->setGrupo_Insumo($recebe_NumeroGInsumo);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo tipo insumos o valor informado
        $this->insumos->setTipo_Insumo($recebe_NomeGInsumo);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo sigla unidade medida o valor informado
        $this->insumos->setSigla_Unidade_Medida($recebe_SiglaUM);
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo descricao unidade medida o valor informado
        $this->insumos->setDescricao_Unidade_Medida($recebe_DescUMInsumo);
        
        $this->insumos->setPreco_Insumo($recebePrecoInsumo);

        $this->insumos->setTipo_Do_Insumo($recebe_tipo_do_insumo);
        //e declarada a variavel $resultado_InserirInsumo que ira receber o valor de retorno do metodo cadastrarInsumos
        $resultado_InserirInsumo = $this->insumos->cadastrarInsumos();
        //e retornado o valor da variavel $resultado_InserirInsumos
        return $resultado_InserirInsumo;
    }

    public function alterarInsumos($recebeCodigoTabelaInsumos,$recebeNomeTabelaInsumos,$recebeDescricaoInsumos,$recebeSinonimoInsumos,$recebeNumeroGrupoInsumos,$recebeNomeGrupoInsumos,
    $recebeSiglaUMInsumos,$recebeDescricaoUMInsumos,$recebePrecoInsumo,$recebeTipoDoInsumo,$recebeCodigoInsumosFormulario,$recebeCodigoInsumo)
    {
        $this->insumos->setCodigo_Tabela_Insumos($recebeCodigoTabelaInsumos);
        $this->insumos->setNome_Tabela_Insumos($recebeNomeTabelaInsumos);
        $this->insumos->setDescricao_Insumo($recebeDescricaoInsumos);
        $this->insumos->setSinonimo_Insumo($recebeSinonimoInsumos);
        $this->insumos->setGrupo_Insumo($recebeNumeroGrupoInsumos);
        $this->insumos->setTipo_Insumo($recebeNomeGrupoInsumos);
        $this->insumos->setSigla_Unidade_Medida($recebeSiglaUMInsumos);
        $this->insumos->setDescricao_Unidade_Medida($recebeDescricaoUMInsumos);
        $this->insumos->setPreco_Insumo($recebePrecoInsumo);
        $this->insumos->setTipo_Do_Insumo($recebeTipoDoInsumo);
        $this->insumos->setCodigo_Insumo_Formulario($recebeCodigoInsumosFormulario);
        $this->insumos->setCodigo_Insumo($recebeCodigoInsumo);

        $resultadoAlterarInsumo = $this->insumos->alterarInsumo();

        return $resultadoAlterarInsumo;
    }

    public function verificaDRI($recebe_codigo_insumos_formulario)
    {
        //como acima ja foi inicializada a instancia da classe insumos e atribuido o objeto a variavel privada insumos e setado no atributo codigo insumos formulario o valor informado
        $this->insumos->setCodigo_Insumo_Formulario($recebe_codigo_insumos_formulario);
        //e declarada a variavel $resultado_VerificaDRI que ira receber o retorno do metodo verificaDRI
        $resultado_VerificaDRI = $this->insumos->verificaDRI();
        //e retornado o valor da variavel $resultado_VerificaDRI para a api insumosapi
        return $resultado_VerificaDRI;
    }
    
    public function consultarInsumos($recebe_filtro_selecionado_insumo,$recebe_valor_filtro_selecionado_insumo,$recebe_ordenacao_insumo)
    {
        $this->insumos->setFiltro_Insumos($recebe_filtro_selecionado_insumo);
        $this->insumos->setValor_Filtro_Insumos($recebe_valor_filtro_selecionado_insumo);
        $this->insumos->setValor_Ordenacao_Insumos($recebe_ordenacao_insumo);

        $resultado_ConsultarInsumos = $this->insumos->buscarInsumos();
        return $resultado_ConsultarInsumos;
    }

    public function visualizaInformacoesInsumo($recebe_codigo_insumo)
    {
        $this->insumos->setCodigo_Insumo($recebe_codigo_insumo);
        $resultado_VisualizaInformacoesInsumo = $this->insumos->visualizaInformacoesInsumo();

        return $resultado_VisualizaInformacoesInsumo;
    }

    public function buscaInsumoEspecificoBuscaInsumoAlteracao($recebe_CodigoBuscaInsumoAlteracao)
    {
        $this->insumos->setCodigo_Insumo($recebe_CodigoBuscaInsumoAlteracao);
        $resultado_BuscaInsumoEspecificoAlteracao = $this->insumos->buscaInsumoEspecificoAlteracao();

        return $resultado_BuscaInsumoEspecificoAlteracao;
    }
    
    public function excluirInsumos($recebe_codigo_insumo_excluir)
    {
        $this->insumos->setCodigo_Insumo($recebe_codigo_insumo_excluir);
        $resultado_ExcluirInsumo = $this->insumos->excluirInsumo();

        return $resultado_ExcluirInsumo;
    }

    public function BuscarInsumoComposicaoOrcamento($recebe_filtro_busca_insumo_composicao_orcamento,$recebe_valor_busca_insumo_composicao_orcamento)
    {
        // if(!empty($recebeCodigoIF))
        //     $this->insumos->setCodigo_Insumo_Formulario($recebeCodigoIF);
        // else
        //     $this->insumos->setDescricao_Insumo($recebeDescricaoInsumos);

        $this->insumos->setFiltro_Insumos($recebe_filtro_busca_insumo_composicao_orcamento);
        $this->insumos->setValor_Filtro_Insumos($recebe_valor_busca_insumo_composicao_orcamento);

        return $this->insumos->BuscarInsumoComposicaoOrcamento();
    }

    public function buscarInsumoComposicao($recebe_filtro_busca_insumo_composicao,$recebe_valor_busca_insumo_composicao)
    {
        $this->insumos->setFiltro_Insumos($recebe_filtro_busca_insumo_composicao);
        $this->insumos->setValor_Filtro_Insumos($recebe_valor_busca_insumo_composicao);

        return $this->insumos->buscarInsumoComposicao();
    }

    public function buscarInsumoComposicaoEspecifica($recebe_filtro_busca_insumo_composicao_especifica,$recebe_busca_insumo_composicao_especifica)
    {
        $this->insumos->setFiltro_Insumos($recebe_filtro_busca_insumo_composicao_especifica);
        $this->insumos->setValor_Filtro_Insumos($recebe_busca_insumo_composicao_especifica);
        return $this->insumos->buscarInsumoComposicaoEspecifica();
    }

    public function buscaInsumoCadastramentoInsumoReserva()
    {
        // $codigos_insumo_cadastramento_insumo_reserva = array();
        // $registros_insumo_cadastramento_insumo_reserva =  $this->insumos->buscaInsumoCadastramentoInsumoReserva();
        // array_push($codigos_insumo_cadastramento_insumo_reserva,$registros_insumo_cadastramento_insumo_reserva);
        // $this->insumos->setCodigos_Insumo_Reserva($registros_insumo_cadastramento_insumo_reserva);

        // $codigos_insumo_cadastramento_insumo_reserva = array();
        // $registros_insumo_cadastramento_insumo_reserva =  $this->insumos->buscaInsumoCadastramentoInsumoReserva();

        // Se o retorno de buscaInsumoCadastramentoInsumoReserva for um array de arrays, 
        // use a chave correta para extrair os valores necessários.
        // if (is_array($registros_insumo_cadastramento_insumo_reserva)) {
        //     foreach ($registros_insumo_cadastramento_insumo_reserva as $registro) {
        //         array_push($codigos_insumo_cadastramento_insumo_reserva, $registro["codigo_composicao_insumos"]); // Ajuste conforme necessário
        //     }
        // }

        // $this->insumos->setCodigos_Insumo_Reserva($codigos_insumo_cadastramento_insumo_reserva);
        //return $this->insumos->buscaDadosInsumoCadastramentoReserva();
        //return $registros_insumo_cadastramento_insumo_reserva;

        // Array para armazenar os códigos de insumos
        $codigos_insumo_cadastramento_insumo_reserva = array();

        // Obtém os registros de insumos
        $codigos_insumo_cadastramento_insumo_reserva = $this->insumos->buscaInsumoCadastramentoInsumoReserva();

        // Verifica se o retorno é um array de objetos ou um array associativo, utilizar o codigo abaixo caso queira recuperar os insumos que estão em composicao ja cadastradas
        // if (is_array($registros_insumo_cadastramento_insumo_reserva)) {
        //     // Caso seja um array de objetos
        //     foreach ($registros_insumo_cadastramento_insumo_reserva as $registro) {
        //         // Se for objeto, acessa a propriedade usando '->'
        //         if (is_object($registro)) {
        //             //array_push($codigos_insumo_cadastramento_insumo_reserva, $registro->codigo_composicao_insumos);
        //         } 
        //         // Caso seja um array associativo
        //         elseif (is_array($registro)) {
        //             array_push($codigos_insumo_cadastramento_insumo_reserva, $registro['codigo_composicao_insumos']);
        //         }
        //     }
        // }

        // Seta os códigos de insumo na classe , utilizado para buscar os insumos que fazem parte de composicao ja
        //$this->insumos->setCodigos_Insumo_Reserva($codigos_insumo_cadastramento_insumo_reserva);

        // Retorna a execução da função de busca de dados do insumo de cadastramento
        
        
        //return $this->insumos->buscaDadosInsumoCadastramentoReserva(); busca insumos cadastrados desde que sejam iguais aos codigo_composicoes_insumos recuperados
        return $codigos_insumo_cadastramento_insumo_reserva;
    }

    //usar essa funcao caso precise recuperar os dados de tabelas especificos de insumos
    // public function buscarTabelaInsumoCadastramentoTabelaReserva($recebe_codigo_insumos_formulario)
    // {
    //     $this->insumos->setCodigo_Insumo_Formulario($recebe_codigo_insumos_formulario);
    //     return $this->insumos->buscarTabelaInsumoCadastramentoTabelaReserva();
    // }
}
?>