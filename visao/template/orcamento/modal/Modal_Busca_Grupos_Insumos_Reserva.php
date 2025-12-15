<!-- Modal para EXIBIR Grupos de Insumos -->
<div id="modal-grupos-insumos-reserva" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Grupo</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Grupos de Insumos</h5>
                <div class="row">
                    <div class="form-group col-lg-6 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Mão de Obra, Materiais" id="filtro-grupos-reserva">
                    </div>
                    <div class="form-group mb-4 col-lg-6 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-grupos-reserva">
                            <option value="todos">Todos</option>
                            <option value="numero_gp">Número Grupo Principal</option>
                            <option value="numero_gs">Número Grupo Secundario</option>
                            <option value="nome_gp">Nome Grupo Principal</option>
                            <option value="nome_gs">Nome Grupo Secundario</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="reset" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtro-grupos">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-grupos-insumos-reserva">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Número</th>
                            <th scope="col">Descrição</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-grupos-insumos-reserva">

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-grupo-reserva" name="seleciona_grupo_insumo">Selecionar</button>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-busca-grupos-insumos-reserva" role="alert">
                <span id="corpo-mensagem-falha-busca-grupos-insumos-reserva"></span>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->