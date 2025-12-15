<div id="modal-busca-insumo-composicao" class="modal fade" tabindex="0" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Insumo</h4>
                <!-- Corrigido -->
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Insumos</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-insumo-composicao">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-insumo-composicao">
                            <option value="todos_insumo_composicao">Todos</option>
                            <option value="codigo_auxiliar_insumo_composicao">Código Auxiliar</option>
                            <option value="descricao_insumo_composicao">Descrição</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-insumo-composicao">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-insumo-composicao">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Código Auxiliar</th>
                            <th scope="col">Descrição</th>
                            <th scope="col">Unidade Medida</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-insumo-composicao">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-insumo-composicao" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-insumo-composicao"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-insumo-composicao" role="alert">
                <span id="corpo-mensagem-campo-vazio-insumo-composicao"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-insumo-composicao">Selecionar</button>
            </div>
        </div>
    </div>
</div>