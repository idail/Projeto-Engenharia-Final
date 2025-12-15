<!-- Modal para EXIBIR Tabelas de Insumos -->
<div id="modal-exibi-unidade-construtiva-atualiza-quantitativos-revit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Unidade Construtiva</h4>
                <!-- Usando um atributo personalizado para fechar a modal -->
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">

                <h5 class="mt-0 mb-4">Lista de Unidade Construtivas</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Nome da obra" id="valor-filtro-unidade-construtiva-atualiza-quantitativos">
                    </div>
                    <div class="form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-unidade-construtiva-atualiza-quantitativos">
                            <option value="selecione">Selecione</option>
                            <option value="todos">Todos</option>
                            <option value="nome_unidade_construtiva">Nome</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="reset" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" data-dismiss="modal" id="limpar-filtros-unidade-construtiva-planilha-obra">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-unidade-construtiva-atualiza-quantitativos">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Código</th>
                            <th scope="col">Nome</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-unidade-construtiva-atualiza-quantitativos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-busca-unidade-construtiva-atualiza-quantitativos" role="alert">
                <span id="corpo-mensagem-falha-busca-unidade-construtiva-atualiza-quantitativos"></span>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="selecao-unidade-construtiva-atualiza-quantitativos">Selecionar</button>
            </div>
        </div>
    </div>
</div>