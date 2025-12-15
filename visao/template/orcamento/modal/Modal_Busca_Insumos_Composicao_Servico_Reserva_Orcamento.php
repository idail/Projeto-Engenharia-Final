<style>
    /* CONTAINER DA TABELA: rolagem vertical + horizontal */
.table-responsive-scroll {
    max-height: 600px;          /* Aumenta a altura da área visível */
    overflow-y: auto;           /* scroll vertical */
    overflow-x: auto;           /* scroll horizontal */
    border: 1px solid #dee2e6;
    width: 100%;
    background: #fff;
}

/* Mantém a tabela dentro do tamanho ao rolar */
.table-responsive-scroll table {
    min-width: 800px;           /* garante scroll horizontal quando necessário */
}

</style>
<!-- Nova Modal Sobreposta -->
<div id="modal-busca-insumo-composicao-orcamento-rapido-reserva" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Insumo</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Insumos</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-insumo-composicao-orcamento-reserva">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-insumo-composicao-orcamento-reserva">
                            <option value="todos_insumo_composicao_orcamento">Todos</option>
                            <option value="codigo_auxiliar_insumo_composicao_orcamento">Código Auxiliar</option>
                            <option value="descricao_insumo_composicao_orcamento">Descrição</option>
                            <option value="unidade_medida_insumo_composicao_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-insumo-orcamento-reserva">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-insumo-composicao-orcamento-reserva">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive-scroll mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Código Auxiliar</th>
                            <th>Descrição</th>
                            <th>Unidade Medida</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-insumo-composicao-orcamentos-reserva">
                    </tbody>
                </table>
            </div>



            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-insumo-composicao-orcamento-reserva"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-insumo-composicao-orcamento-reserva" role="alert">
                <span id="corpo-mensagem-campo-vazio-insumo-composicao-orcamento-reserva"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-insumo-composicao-orcamento-reserva">Selecionar</button>
            </div>
        </div>
    </div>
</div>