<?php
//definição dos metodos que precisaram ser implementados na classe modelo
interface InsumosInterface{
    public function cadastrarInsumos();
    public function buscarInsumos();
    public function verificaDRI():bool;
}