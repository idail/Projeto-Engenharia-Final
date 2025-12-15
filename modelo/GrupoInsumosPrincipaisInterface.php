<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface GruposInsumosPrincipaisInterface{
    public function cadastrar_GruposIP();
    public function buscar_GruposIP();
    public function verificaRDGP():bool;
}
?>