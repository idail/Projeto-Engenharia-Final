<?php
require("../modelo/GruposServicosPrincipaisReserva.php");
require("../modelo/GruposServicosSecundariosReserva.php");
class GrupoServicosReservaControladora{
    private $grupos_servicos_principais_reserva;
    private $grupos_servicos_secundarios_reserva;

    public function __construct()
    {
        $this->grupos_servicos_principais_reserva = new GruposServicosPrincipaisReserva();
        $this->grupos_servicos_secundarios_reserva = new GruposServicosSecundariosReserva();
    }

    public function buscarRegistrosIguaisGruposServicosPrincipais()
    {
        return $this->grupos_servicos_principais_reserva->buscarRegistrosIguaisGruposServicosPrincipais();
    }

    public function cadastrarGruposServicosPrincipaisReserva($recebe_registros_grupos_servicos_principais_reserva)
    {
        $this->grupos_servicos_principais_reserva->setRegistros_Grupos_Servicos_Principais_Reserva($recebe_registros_grupos_servicos_principais_reserva);
        return $this->grupos_servicos_principais_reserva->cadastrarGruposServicosPrincipaisReserva();
    }

    public function buscarRegistrosIguaisGruposServicosSecundarios()
    {
        return $this->grupos_servicos_secundarios_reserva->buscarRegistrosIguaisGruposSecundariosPrincipal();
    }

    public function cadastrarGruposServicosSecundariosReserva($recebe_registros_grupos_servicos_secundarios_reserva)
    {
        $this->grupos_servicos_secundarios_reserva->setRegistros_Grupos_Servicos_Secundarios_Reserva($recebe_registros_grupos_servicos_secundarios_reserva);
        return $this->grupos_servicos_secundarios_reserva->cadastrarGruposServicosSecundariosReserva();
    }

    public function BuscarGruposPrincipaisSecundariosServicosReserva($recebeFiltroBuscaGPSS,$recebeValorFiltroBuscaGPSS)
    {
        $this->grupos_servicos_principais_reserva->setFiltro_Grupo_Principal_Servicos_Reserva($recebeFiltroBuscaGPSS);
        $this->grupos_servicos_principais_reserva->setValor_Filtro_Grupo_Principal_Servicos_Reserva($recebeValorFiltroBuscaGPSS);

        return $this->grupos_servicos_principais_reserva->BuscarGruposPrincipaisSecundariosServicosReserva();
    }

    public function BuscarTodosGruposPrincipaisServicosReserva()
    {
        $resultadoBuscarTodosGruposPrincipaisServicos = $this->grupos_servicos_principais_reserva->BuscarTodosGruposPrincipaisServicosReserva();

        return $resultadoBuscarTodosGruposPrincipaisServicos;
    }

    public function BuscaNumeroGruposServicosPrincipaisReserva()
    {
        $resultadoBuscaNumeroGrupoServicosPrincipais = $this->grupos_servicos_principais_reserva->BuscaNumeroGruposServicosPrincipaisReserva();

        return $resultadoBuscaNumeroGrupoServicosPrincipais;
    }

    public function VerificaRegistroDuplicadoGrupoServicosPricipaisReserva($recebeNumeroGrupoServicosPrincipais,$recebeNomeGrupoServicosPrincipais)
    {
        
        $this->grupos_servicos_principais_reserva->setNumero_Grupo_Principal_Servicos_Reserva($recebeNumeroGrupoServicosPrincipais);
        
        $this->grupos_servicos_principais_reserva->setNome_Grupo_Principal_Servicos_Reserva($recebeNomeGrupoServicosPrincipais);
        
        $resultadoVerificaRegistroDuplicadoGruposServicosPrincipais = $this->grupos_servicos_principais_reserva->VerificaRegistroDuplicadoGruposServicosPrincipalReserva();
        

        return $resultadoVerificaRegistroDuplicadoGruposServicosPrincipais;
    }

    public function CadastrarGruposPrincipaisServicosReserva($recebeNumeroGrupoServicosPrincipais,$recebeNomeGrupoServicosPrincipais,$recebeMarcacaoGrupoServicosPrincipais)
    {
        $this->grupos_servicos_principais_reserva->setNumero_Grupo_Principal_Servicos_Reserva($recebeNumeroGrupoServicosPrincipais);
        $this->grupos_servicos_principais_reserva->setNome_Grupo_Principal_Servicos_Reserva($recebeNomeGrupoServicosPrincipais);
        $this->grupos_servicos_principais_reserva->setMarcacao_Grupo_Principal_Servicos_Reserva($recebeMarcacaoGrupoServicosPrincipais);

        $resultadoCadastrarGruposServicosPrincipais = $this->grupos_servicos_principais_reserva->CadastrarGruposServicosPrincipalReserva();

        return $resultadoCadastrarGruposServicosPrincipais;
    }

    public function BuscaNumeroGruposSecundariosServicosReserva($recebeCodigoGrupoPrincipalServicos)
    {
        $this->grupos_servicos_secundarios_reserva->setCodigo_Grupo_Principal_Servicos_Reserva($recebeCodigoGrupoPrincipalServicos);

        $resultadoNumeroGrupoSecundariosServicos = $this->grupos_servicos_secundarios_reserva->RetornaNumeroGrupoSecundarioServicosReserva();

        return $resultadoNumeroGrupoSecundariosServicos;
    }

    public function VerificaRegistroDuplicadoGruposServicosSecundariosReserva($recebeNomeGrupoServicosSecundarios)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupos_servicos_secundarios_reserva->setNome_Grupo_Secundario_Servicos_Reserva($recebeNomeGrupoServicosSecundarios);
        //e declarada a variavel $resultado_verificaRDGIS que recebera o retorno do metodo verificaRDGIPS
        $resultadoVerificaRegistroDuplicadoGruposServicosSecundarios = $this->grupos_servicos_secundarios_reserva->VerificaRegistroDuplicadoGruposServicosSecundariosReserva();
        //e verificado se o valor da variavel $resultado_verificaDGIS e diferente de vazio e sendo entrara no if
        if(!empty($resultadoVerificaRegistroDuplicadoGruposServicosSecundarios))
        //e retorno o valor da variavel $resultado_verificaRDGIS para grupoinsumosapi
            return $resultadoVerificaRegistroDuplicadoGruposServicosSecundarios;
    }

    public function CadastrarGruposSecundariosServicosReserva($recebeNumeroGruposServicosSecundarios,$recebeNomeGruposServicosSecundarios,$recebeCodigoGrupoPrincipalServicos)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupos_servicos_secundarios_reserva->setNumero_Grupo_Secundario_Servicos_Reserva($recebeNumeroGruposServicosSecundarios);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupos_servicos_secundarios_reserva->setNome_Grupo_Secundario_Servicos_Reserva($recebeNomeGruposServicosSecundarios);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo codigo grupo principal o valor informado
        $this->grupos_servicos_secundarios_reserva->setCodigo_Grupo_Principal_Servicos_Reserva($recebeCodigoGrupoPrincipalServicos);
        //e declarada a variavel $resultado_inserir_grupos_secundarios_i que recebera o retorno do metodo cadastrar_GruposIS
        $resultadoCadastrarGruposServicosSecundarios = $this->grupos_servicos_secundarios_reserva->CadastrarGruposSecundariosServicosReserva();
        //e verificado se a variavel $resultado_inseri_grupos_secundarios_i e diferente de vazia e sendo entrara no if
        if(!empty($resultadoCadastrarGruposServicosSecundarios))
        //e retornado o valor da variavel $resultado_inserir_grupos_secundarios_i para grupoinsumosapi
            return $resultadoCadastrarGruposServicosSecundarios;
    }
}
?>