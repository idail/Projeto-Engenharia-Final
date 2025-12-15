<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<div id="modal-unidade-medida-unidade-construtiva-gerada-orcamento" class="modal fade" tabindex="0" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-mb">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Unidade de Medida</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Unidades de Medidas</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-um-orcamento-geracao-unidade-construtiva">
                    </div>
                    <div class="form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-um-orcamento-geracao-unidade-construtiva">
                            <option value="todos">Todos</option>
                            <option value="sigla">Sigla</option>
                            <option value="descricao">Descrição</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-um-orcamento-geracao-unidade-construtiva">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-um-orcamento-geracao-unidade-construtiva">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Sigla</th>
                            <th scope="col">Descrição</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-unidade-medida-orcamentos-geracao-unidade-construtiva">
                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-unidade-medida-orcamento-geracao-unidade-construtiva" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-unidade-medida-orcamento-geracao-unidade-construtiva"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-unidade-medida-composicao-especifica" role="alert">
                <span id="corpo-mensagem-campo-vazio-unidade-medida-composicao-especifica"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-um-orcamento-geracao-unidade-construtiva">Selecionar</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->