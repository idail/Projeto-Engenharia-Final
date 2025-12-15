<!-- Modal para EXIBIR Tabelas de Insumos -->
<div id="modal-exibe-detalhes-insumo-composicao" class="modal fade" tabindex="0" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Detalhe</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Detalhes</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Informe o detalhe" id="valor-busca-detalhe-insumo-composicao">
                    </div>
                    <div class="form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-detalhes-insumo-composicao">
                            <option value="todos_detalhes">Todos</option>
                            <option value="codigo_auxiliar_detalhes">Codigo Auxiliar</option>
                            <option value="descricao_detalhes">Descricao Detalhe</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" data-dismiss="modal" id="limpar-filtros-detalhes">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-detalhes-insumo-composicao">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Código</th>
                            <th scope="col">Descrição</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-detalhes-composicao">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-busca-detalhes-insumo" role="alert">
                <span id="corpo-mensagem-falha-busca-detalhes-insumo"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-busca-detalhes-insumo" role="alert">
                <span id="corpo-mensagem-campo-vazio-busca-detalhes-insumo"></span>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="selecao-detalhes-insumo-composicao">Selecionar</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->