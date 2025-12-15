<?php
require("../modelo/GrupoInsumosPrincipaisReserva.php");
require("../modelo/GruposInsumosSecundariosReserva.php");
class GrupoInsumosReservaControladora{
    private $grupos_insumos_principais_reserva;
    private $grupos_insumos_secundarios_reserva;

    public function __construct()
    {
        $this->grupos_insumos_principais_reserva = new GrupoInsumosPrincipaisReserva();
        $this->grupos_insumos_secundarios_reserva = new GruposInsumosSecundariosReserva();
    }

    public function buscarRegistrosIguaisGruposInsumosPrincipais()
    {
        return $this->grupos_insumos_principais_reserva->buscarRegistrosIguaisGruposInsumosPrincipais();
    }

    public function cadastrarGruposInsumosPrincipaisReserva($recebe_registros_grupos_insumos_principais_reserva)
    {
        $this->grupos_insumos_principais_reserva->setRegistros_Grupos_Insumos_Principais_Reserva($recebe_registros_grupos_insumos_principais_reserva);
        return $this->grupos_insumos_principais_reserva->cadastrarGruposInsumosPrincipaisReserva();
    }

    public function buscarRegistrosIguaisGruposInsumosSecundarios()
    {
        return $this->grupos_insumos_secundarios_reserva->buscarRegistrosIguaisGruposSecundariosPrincipal();
    }

    public function cadastrarGruposInsumosSecundariosReserva($recebe_registros_grupos_insumos_secundarios_reserva)
    {
        $this->grupos_insumos_secundarios_reserva->setRegistros_Grupos_Insumos_Secundarios_Reserva($recebe_registros_grupos_insumos_secundarios_reserva);
        return $this->grupos_insumos_secundarios_reserva->cadastrarGruposInsumosSecundariosReserva();
    }

    public function buscarGruposInsumosPrincipaisSecundariosReserva($filtro_GPI,$busca_GPI)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo filtro grupos insumos o valor informado
        $this->grupos_insumos_principais_reserva->setFiltro_Grupos_Insumos_Reserva($filtro_GPI);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo valor filtro grupos insumos o valor informado
        $this->grupos_insumos_principais_reserva->setValor_Filtro_Grupos_Insumos_Reserva($busca_GPI);
        //e declarada a variavel $resultado_grupospsi que recebera o retorno da busca do metodo buscar_GruposIPS
        return  $this->grupos_insumos_principais_reserva->buscar_GruposIPSReserva();
        //e verificado se a variavel $resultado_grupospsi e diferente de vazio e sendo entrara no if
        // if(!empty($resultado_grupospsi))
        // //e retornado o valor da variavel $resultado_grupospsi para gruposinsumosapi
        //     return $resultado_grupospsi;
    }

    public function buscar_GruposIPTotaisReserva()
    {
        $resultado_GruposInsumosTotais = $this->grupos_insumos_principais_reserva->buscar_GruposIPTotaisReserva();
        return $resultado_GruposInsumosTotais;
    }

    public function buscar_RegistrosGPInsumosReserva()
    {
        //e declarado a variavel $registros_gp_insumos que ira receber os registros do metodo buscar_GruposIP
        $registros_gp_insumos_reserva = $this->grupos_insumos_principais_reserva->buscar_GruposIPReserva();
        
        //e verificado se a variavel $registros_gp_insumos e diferente de vazia e sendo entrara no if
        if(!empty($registros_gp_insumos_reserva))
            return $registros_gp_insumos_reserva;
        else
            return $registros_gp_insumos_reserva;
        //e retorno o valor da variavel $registros_gp_insumos para gruposinsumosapi
            
    }

    public function verifica_registro_duplicado_grupos_principal_insumos_reserva($recebe_NumeroGPI,$recebe_NomeGPI)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo numero grupo principal o valor informado
        $this->grupos_insumos_principais_reserva->setNumero_Grupo_Principal_Insumos_Reserva($recebe_NumeroGPI);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo nome grupo principal o valor informado
        $this->grupos_insumos_principais_reserva->setNome_Grupo_Principal_Insumos_Reserva($recebe_NomeGPI);
        //e declarada a variavel $resultado_verificaRDGIP que ira receber o retorno do metodo verificaRDGP
        $resultado_verificaRDGIP = $this->grupos_insumos_principais_reserva->verifica_registro_duplicado_grupo_principal_insumos_reserva();
        //e verificado se o valor da variavel $resultado_verificaRDGIP e diferente de vazio e sendo entrara no if
        if(!empty($resultado_verificaRDGIP))
        //e retornado o valor da variavel $resultado_verificaRDGIP a api grupoinsumosapi
            return $resultado_verificaRDGIP;
    }

    public function inserir_grupo_principal_insumos_reserva($recebe_NGP,$recebe_NomeGP,$recebe_MarcacaoGP)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo numero grupo principal o valor informado
        $this->grupos_insumos_principais_reserva->setNumero_Grupo_Principal_Insumos_Reserva($recebe_NGP);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo nome grupo principal o valor informado
        $this->grupos_insumos_principais_reserva->setNome_Grupo_Principal_Insumos_Reserva($recebe_NomeGP);
        //como acima ja foi inicializada a instancia da classe grupo insumos principais e atribuido o objeto a variavel privada grupo insumos principais e setado no atributo marcacao grupo principal o valor informado
        $this->grupos_insumos_principais_reserva->setMarcacao_Grupo_Principal_Insumos_Reserva($recebe_MarcacaoGP);
        //e declarada a variavel $resultado_inserir_grupo_principais_i que recebera o retorno do metodo cadastrar_GruposIP
        $resultado_inserir_grupos_principais_i = $this->grupos_insumos_principais_reserva->cadastrar_grupos_insumos_principais_reserva();
        //e verificado se o valor da variavel $resultado_inserir_grupos_principais_i e diferente de vazio e sendo entrara no if
        if(!empty($resultado_inserir_grupos_principais_i))
        //sera retornado o valor da variavel $resultado_inserir_grupos_principais_i a api grupoinsumosapi
            return $resultado_inserir_grupos_principais_i;
    }

    public function verifica_registro_duplicado_grupos_secundarios_insumos_reserva($recebe_NumeroGIS,$recebe_NomeGIS)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupos_insumos_secundarios_reserva->setNumero_Grupo_Secundario_Reserva($recebe_NumeroGIS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupos_insumos_secundarios_reserva->setNome_Grupo_Secundario_Reserva($recebe_NomeGIS);
        //e declarada a variavel $resultado_verificaRDGIS que recebera o retorno do metodo verificaRDGIPS
        $resultado_verificaRDGIS = $this->grupos_insumos_secundarios_reserva->verifica_registro_duplicado_grupos_insumos_secundarios_reserva();
        //e verificado se o valor da variavel $resultado_verificaDGIS e diferente de vazio e sendo entrara no if
        if(!empty($resultado_verificaRDGIS))
        //e retorno o valor da variavel $resultado_verificaRDGIS para grupoinsumosapi
            return $resultado_verificaRDGIS;
    }

    public function inserir_grupos_insumos_secundarios_reserva($recebe_NGS,$recebe_NomeGS,$recebe_CodigoGP)
    {
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo numero grupo secundario o valor informado
        $this->grupos_insumos_secundarios_reserva->setNumero_Grupo_Secundario_Reserva($recebe_NGS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo nome grupo secundario o valor informado
        $this->grupos_insumos_secundarios_reserva->setNome_Grupo_Secundario_Reserva($recebe_NomeGS);
        //como acima ja foi inicializada a instancia da classe grupo insumos secundarios e atribuido o objeto a variavel privada grupo insumos secundarios e setado no atributo codigo grupo principal o valor informado
        $this->grupos_insumos_secundarios_reserva->setCodigo_Grupo_Principal_Reserva($recebe_CodigoGP);
        //e declarada a variavel $resultado_inserir_grupos_secundarios_i que recebera o retorno do metodo cadastrar_GruposIS
        $resultado_inserir_grupos_secundarios_i = $this->grupos_insumos_secundarios_reserva->cadastrar_grupos_insumos_secundarios_reserva();
        //e verificado se a variavel $resultado_inseri_grupos_secundarios_i e diferente de vazia e sendo entrara no if
        if(!empty($resultado_inserir_grupos_secundarios_i))
        //e retornado o valor da variavel $resultado_inserir_grupos_secundarios_i para grupoinsumosapi
            return $resultado_inserir_grupos_secundarios_i;
    }

    public function busca_numero_principal_grupo_insumos_secundario_reserva($numero_gip)
    {
        $this->grupos_insumos_secundarios_reserva->setCodigo_Grupo_Principal_Reserva($numero_gip);
        $resultado_ngip = $this->grupos_insumos_secundarios_reserva->retornaNPGISReserva();
        return $resultado_ngip;
    }
}
?>