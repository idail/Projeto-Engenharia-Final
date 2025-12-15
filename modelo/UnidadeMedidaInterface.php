<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface UnidadeMedidaInterface{
    public function cadastrar_UnidadeMedida();
    public function buscar_UnidadeMedida();
    public function verificaRDUM():bool;
}
?>

