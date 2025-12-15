<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface TabelasInterface{
    public function cadastrar_Tabelas();
    public function buscar_Tabelas();
    public function verificaRegistroDuplicado():bool;
}
?>