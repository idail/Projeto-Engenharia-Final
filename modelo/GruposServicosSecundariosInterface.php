<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface GruposServicosSecundariosInterface{
    public function CadastrarGruposServicosSecundarios():int;
    public function RetornaNumeroGrupoSecundarioServicos();
    public function VerificaRegistroDuplicadoGruposServicosSecundarios():bool;
}
?>