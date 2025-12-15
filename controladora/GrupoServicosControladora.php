<?php
//é importado a classe grupo insumos principais.php
require("../modelo/GruposServicosPrincipais.php");
//é importado a classe grupo insumos secundarios.php
require("../modelo/GruposServicosSecundarios.php");
//e declarada a classe grupo insumos controladora
class GrupoServicosControladora{
    private $grupo_servicos_principal;

    private $grupo_servicos_secundarios;

    public function __construct()
    {
        $this->grupo_servicos_principal = new GruposServicosPrincipais();
        $this->grupo_servicos_secundarios = new GruposServicosSecundarios();
    }

    public function CadastrarGruposServicosPrincipais($recebeNumeroGrupoServicosPrincipais,$recebeNomeGrupoServicosPrincipais,$recebeMarcacaoGrupoServicosPrincipais)
    {
        $this->grupo_servicos_principal->setNumero_Grupo_Principal_Servicos($recebeNumeroGrupoServicosPrincipais);
        $this->grupo_servicos_principal->setNome_Grupo_Principal_Servicos($recebeNomeGrupoServicosPrincipais);
        $this->grupo_servicos_principal->setMarcacao_Grupo_Principal_Servicos($recebeMarcacaoGrupoServicosPrincipais);

        $resultadoCadastrarGruposServicosPrincipais = $this->grupo_servicos_principal->CadastrarGruposServicosPrincipal();

        return $resultadoCadastrarGruposServicosPrincipais;
    }

    public function VerificaRegistroDuplicadoGrupoServicosPricipais($recebeNumeroGrupoServicosPrincipais,$recebeNomeGrupoServicosPrincipais)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo numero grupo principal o valor informado
        $this->grupo_servicos_principal->setNumero_Grupo_Principal_Servicos($recebeNumeroGrupoServicosPrincipais);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo nome grupo principal o valor informado
        $this->grupo_servicos_principal->setNome_Grupo_Principal_Servicos($recebeNomeGrupoServicosPrincipais);
        //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGP
        $resultadoVerificaRegistroDuplicadoGruposServicosPrincipais = $this->grupo_servicos_principal->VerificaRegistroDuplicadoGruposServicosPrincipal();
        //e verificado se o valor da variavel $resultado_verificaRDGIP e diferente de vazio e sendo entrara no if
        
        // if(!empty($resultadoVerificaRegistroDuplicadoGruposServicosPrincipais))
        // //e retornado o valor da variavel $resultado_verificaRDGIP a api grupoinsumosapi
        //     return $resultadoVerificaRegistroDuplicadoGruposServicosPrincipais;

        return $resultadoVerificaRegistroDuplicadoGruposServicosPrincipais;
    }

    public function CadastrarGruposServicosSecundarios($recebeNumeroGruposServicosSecundarios,$recebeNomeGruposServicosSecundarios,$recebeCodigoGrupoPrincipalServicos)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupo_servicos_secundarios->setNumero_Grupo_Secundario_Servicos($recebeNumeroGruposServicosSecundarios);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupo_servicos_secundarios->setNome_Grupo_Secundario_Servicos($recebeNomeGruposServicosSecundarios);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo codigo grupo principal o valor informado
        $this->grupo_servicos_secundarios->setCodigo_Grupo_Principal_Servicos($recebeCodigoGrupoPrincipalServicos);
        //e declarada a variavel $resultado_inserir_grupos_secundarios_i que recebera o retorno do metodo cadastrar_GruposIS
        $resultadoCadastrarGruposServicosSecundarios = $this->grupo_servicos_secundarios->CadastrarGruposServicosSecundarios();
        //e verificado se a variavel $resultado_inseri_grupos_secundarios_i e diferente de vazia e sendo entrara no if
        if(!empty($resultadoCadastrarGruposServicosSecundarios))
        //e retornado o valor da variavel $resultado_inserir_grupos_secundarios_i para grupoinsumosapi
            return $resultadoCadastrarGruposServicosSecundarios;
    }

    public function VerificaRegistroDuplicadoGruposServicosSecundarios($recebeNomeGrupoServicosSecundarios)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupo_servicos_secundarios->setNome_Grupo_Secundario_Servicos($recebeNomeGrupoServicosSecundarios);
        //e declarada a variavel $resultado_verificaRDGIS que recebera o retorno do metodo verificaRDGIPS
        $resultadoVerificaRegistroDuplicadoGruposServicosSecundarios = $this->grupo_servicos_secundarios->VerificaRegistroDuplicadoGruposServicosSecundarios();
        //e verificado se o valor da variavel $resultado_verificaDGIS e diferente de vazio e sendo entrara no if
        if(!empty($resultadoVerificaRegistroDuplicadoGruposServicosSecundarios))
        //e retorno o valor da variavel $resultado_verificaRDGIS para grupoinsumosapi
            return $resultadoVerificaRegistroDuplicadoGruposServicosSecundarios;
    }

    public function BuscaNumeroGruposServicosPrincipais()
    {
        $resultadoBuscaNumeroGrupoServicosPrincipais = $this->grupo_servicos_principal->BuscaNumeroGruposServicosPrincipais();

        return $resultadoBuscaNumeroGrupoServicosPrincipais;
    }

    public function BuscarTodosGruposPrincipaisServicos()
    {
        $resultadoBuscarTodosGruposPrincipaisServicos = $this->grupo_servicos_principal->BuscarTodosGruposPrincipaisServicos();

        return $resultadoBuscarTodosGruposPrincipaisServicos;
    }

    public function BuscaNumeroGruposSecundariosServicos($recebeCodigoGrupoPrincipalServicos)
    {
        $this->grupo_servicos_secundarios->setCodigo_Grupo_Principal_Servicos($recebeCodigoGrupoPrincipalServicos);

        $resultadoNumeroGrupoSecundariosServicos = $this->grupo_servicos_secundarios->RetornaNumeroGrupoSecundarioServicos();

        return $resultadoNumeroGrupoSecundariosServicos;
    }

    public function BuscarGruposPrincipaisSecundariosServicos($recebeFiltroBuscaGPSS,$recebeValorFiltroBuscaGPSS)
    {
        $this->grupo_servicos_principal->setFiltro_Grupo_Principal_Servicos($recebeFiltroBuscaGPSS);
        $this->grupo_servicos_principal->setValor_Filtro_Grupo_Principal_Servicos($recebeValorFiltroBuscaGPSS);

        return $this->grupo_servicos_principal->BuscarGruposPrincipaisSecundariosServicos();
    }

    public function buscarGruposServicosPrincipaisCadastramentoGruposServicosPrincipaisReserva()
    {
        return $this->grupo_servicos_principal->buscarGruposServicosPrincipaisCadastramentoGruposServicosPrincipaisReserva();
    }

    public function buscarGruposServicosSecundariosCadastramentoGruposServicosSecundariosReserva()
    {
        return $this->grupo_servicos_secundarios->buscarGruposServicosSecundariosCadastramentoGruposServicosSecundariosReserva();
    }
}
?>