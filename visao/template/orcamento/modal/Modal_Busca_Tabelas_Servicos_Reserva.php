<!-- Modal para EXIBIR Tabelas de Insumos -->
<div id="modal-exibi-tabela-servico-reserva" class="modal fade" tabindex="0" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Tabelas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Tabelas</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Nome da Tabela" id="filtro-tabela-servico-reserva">
                    </div>
                    <div class="form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-tabela-servico-reserva">
                            <option value="Todos">Todos</option>
                            <option value="Numero">Número</option>
                            <option value="Nome">Nome Tabela</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="reset" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-tabelas">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-tabelas-servico-reserva">Pesquisar</button>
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
                    <tbody id="exibi-tabelas-servico-reserva">

                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="selecao-tabela-servico-reserva" name="selecao_tabela_servico">Selecionar</button>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-busca-tabelas-servico-reserva" role="alert">
                <span id="corpo-mensagem-falha-busca-tabelas-servico-reserva"></span>
            </div>
            <!-- fim mensagem de erro ao nao cadastrar insumo -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->