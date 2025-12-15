<?php
//é importado a classe grupo insumos principais.php
require("../modelo/GruposInsumosPrincipais.php");
//é importado a classe grupo insumos secundarios.php
require("../modelo/GruposInsumosSecundarios.php");
//e declarada a classe grupo insumos controladora
class GrupoInsumosControladora{
    //e declarada a variavel privada grupo_insumos_principais que quando ocorrer a instancia da classe grupo insumos controladora ira receber a instancia da classe modelo grupo insumos principais
    private $grupo_insumos_principais;
    //e declarada a variavel privada grupo_insumos_secundarios que quando ocorrer a instancia da classe grupo insumos controladora ira receber a instancia da classe modelo grupo insumos secundarios
    private $grupo_insumos_secundarios;

    //e declarado o metodo construtor da classe grupo insumos controladora que em todo momento que ocorrer o instanciamento da classe grupo insumos controladora primeiramente ira atribuir as variaveis
    //privadas grupo insumos principais e grupo insumos secundarios os objetos instanciados de grupo insumos principais e grupo insumos secundarios
    public function __construct()
    {
        $this->grupo_insumos_principais = new GruposInsumosPrincipais();
        $this->grupo_insumos_secundarios = new GruposInsumosSecundarios();
    }

   
    //e declarado o metodo inserir_GPInsumos que ira efetuar o cadastro dos grupo de insumos principais, recebendo os parametros esperados
    public function inserir_GPInsumos($recebe_NGP,$recebe_NomeGP,$recebe_MarcacaoGP)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo numero grupo principal o valor informado
        $this->grupo_insumos_principais->setNumero_Grupo_Principal($recebe_NGP);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo nome grupo principal o valor informado
        $this->grupo_insumos_principais->setNome_Grupo_Principal($recebe_NomeGP);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo marcacao grupo principal o valor informado
        $this->grupo_insumos_principais->setMarcacao_Grupo_Principal($recebe_MarcacaoGP);
        //e declarada a variavel $resultado_inserir_grupo_principais_i que recebera o retorno do metodo cadastrar_GruposIP
        $resultado_inserir_grupos_principais_i = $this->grupo_insumos_principais->cadastrar_GruposIP();
        //e verificado se o valor da variavel $resultado_inserir_grupos_principais_i e diferente de vazio e sendo entrara no if
        if(!empty($resultado_inserir_grupos_principais_i))
        //sera retornado o valor da variavel $resultado_inserir_grupos_principais_i a api grupoinsumosapi
            return $resultado_inserir_grupos_principais_i;
    }

    //e declarado o metodo verificaRDGIP que ira efetuar a busca e verificar se o numero do grupo principal e o nome do grupo principal ja nao existe
    public function verificaRDGIP($recebe_NumeroGPI,$recebe_NomeGPI)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo numero grupo principal o valor informado
        $this->grupo_insumos_principais->setNumero_Grupo_Principal($recebe_NumeroGPI);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo nome grupo principal o valor informado
        $this->grupo_insumos_principais->setNome_Grupo_Principal($recebe_NomeGPI);
        //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGP
        $resultado_verificaRDGIP = $this->grupo_insumos_principais->verificaRDGP();
        //e verificado se o valor da variavel $resultado_verificaRDGIP e diferente de vazio e sendo entrara no if
        if(!empty($resultado_verificaRDGIP))
        //e retornado o valor da variavel $resultado_verificaRDGIP a api grupoinsumosapi
            return $resultado_verificaRDGIP;
    }

    //e declarado o metodo inserir_GSinsumos que ira efetuar o cadastro dos grupo de insumos secundarios, recebendo os parametros esperados
    public function inserir_GSInsumos($recebe_NGS,$recebe_NomeGS,$recebe_CodigoGP)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupo_insumos_secundarios->setNumero_Grupo_Secundario($recebe_NGS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupo_insumos_secundarios->setNome_Grupo_Secundario($recebe_NomeGS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo codigo grupo principal o valor informado
        $this->grupo_insumos_secundarios->setCodigo_Grupo_Principal($recebe_CodigoGP);
        //e declarada a variavel $resultado_inserir_grupos_secundarios_i que recebera o retorno do metodo cadastrar_GruposIS
        $resultado_inserir_grupos_secundarios_i = $this->grupo_insumos_secundarios->cadastrar_GruposIS();
        //e verificado se a variavel $resultado_inseri_grupos_secundarios_i e diferente de vazia e sendo entrara no if
        if(!empty($resultado_inserir_grupos_secundarios_i))
        //e retornado o valor da variavel $resultado_inserir_grupos_secundarios_i para grupoinsumosapi
            return $resultado_inserir_grupos_secundarios_i;
    }

    //e declarado o metodo verificaRDGIS que ira efetuar a busca e verificar se o numero do grupo secundario e o nome do grupo secundario ja nao existe
    public function verificaRDGIS($recebe_NumeroGIS,$recebe_NomeGIS)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupo_insumos_secundarios->setNumero_Grupo_Secundario($recebe_NumeroGIS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupo_insumos_secundarios->setNome_Grupo_Secundario($recebe_NomeGIS);
        //e declarada a variavel $resultado_verificaRDGIS que recebera o retorno do metodo verificaRDGIPS
        $resultado_verificaRDGIS = $this->grupo_insumos_secundarios->verificaRDGIPS();
        //e verificado se o valor da variavel $resultado_verificaDGIS e diferente de vazio e sendo entrara no if
        if(!empty($resultado_verificaRDGIS))
        //e retorno o valor da variavel $resultado_verificaRDGIS para grupoinsumosapi
            return $resultado_verificaRDGIS;
    }

    //e declarado o metodo buscar_RegistrosGPInsumos que ira efetuar a busca de grupos principais de insumos
    public function buscar_RegistrosGPInsumos()
    {
        //e declarado a variavel $registros_gp_insumos que ira receber os registros do metodo buscar_GruposIP
        $registros_gp_insumos = $this->grupo_insumos_principais->buscar_GruposIP();
        
        //e verificado se a variavel $registros_gp_insumos e diferente de vazia e sendo entrara no if
        if(!empty($registros_gp_insumos))
            return $registros_gp_insumos;
        else
            return $registros_gp_insumos;
        //e retorno o valor da variavel $registros_gp_insumos para gruposinsumosapi
            
    }

    //e declarado o metodo buscar_GruposIPS que ira efetuar a busca dos grupos insumos principais secundarios, recebendo os parametros esperados
    public function buscar_GruposIPS($filtro_GPI,$busca_GPI)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo filtro grupos insumos o valor informado
        $this->grupo_insumos_principais->setFiltro_Grupos_Insumos($filtro_GPI);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo valor filtro grupos insumos o valor informado
        $this->grupo_insumos_principais->setValor_Filtro_Grupos_Insumos($busca_GPI);
        //e declarada a variavel $resultado_grupospsi que recebera o retorno da busca do metodo buscar_GruposIPS
        return  $this->grupo_insumos_principais->buscar_GruposIPS();
        //e verificado se a variavel $resultado_grupospsi e diferente de vazio e sendo entrara no if
        // if(!empty($resultado_grupospsi))
        // //e retornado o valor da variavel $resultado_grupospsi para gruposinsumosapi
        //     return $resultado_grupospsi;
    }

    public function buscar_GruposIPTotais()
    {
        $resultado_GruposInsumosTotais = $this->grupo_insumos_principais->buscar_GruposIPTotais();
        return $resultado_GruposInsumosTotais;
    }

    public function busca_NPGIS($numero_gip)
    {
        $this->grupo_insumos_secundarios->setCodigo_Grupo_Principal($numero_gip);
        $resultado_ngip = $this->grupo_insumos_secundarios->retornaNPGIS();
        return $resultado_ngip;
    }

    public function buscarGruposInsumosPrincipaisCadastramentoGruposInsumosPrincipaisReserva()
    {
        return $this->grupo_insumos_principais->buscarGruposInsumosPrincipaisCadastramentoGruposInsumosPrincipaisReserva();
    }

    public function buscarGruposInsumosSecundariosCadastramentoGruposInsumosSecundariosReserva()
    {
        return $this->grupo_insumos_secundarios->buscarGruposInsumosSecundariosCadastramentoGruposInsumosSecundariosReserva();
    }

    // public function buscaNGPIGeraFilho($numeroGPI)
    // {
    //     $this->grupo_insumos_secundarios->setCodigo_Grupo_Principal($numeroGPI);
    //     $resultadoNGPI = $this->grupo_insumos_secundarios->retornaNGPI();
    //     return $resultadoNGPI;
    // }
}
?>