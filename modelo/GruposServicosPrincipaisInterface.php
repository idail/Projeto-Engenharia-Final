<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface GruposServicosPrincipaisInterface{
    public function CadastrarGruposServicosPrincipal():int;
    public function BuscarGruposServicosPrincipal():array;
    public function VerificaRegistroDuplicadoGruposServicosPrincipal():bool;
}
?>