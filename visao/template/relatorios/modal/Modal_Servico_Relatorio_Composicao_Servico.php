<div id="modal-busca-servico-relatorio-composicao-servico-rapido" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Serviço</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Serviços</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="valor-busca-relatorio-servico-composicao-servico">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-relatorio-composicao-servico">
                            <option value="todos">Todos</option>
                            <option value="codigo_auxiliar_servico_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-relatorio-composicao-servico">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-relatorio-composicao-servico">Pesquisar</button>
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
                    <tbody id="exibi-relatorio-composicao-servicos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-relatorio-composicao-servico" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-relatorio-composicao-servico"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-relatorio-composicao-servico" role="alert">
                <span id="corpo-mensagem-campo-vazio-relatorio-composicao-servico"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-relatorio-composicao-servico">Selecionar</button>
            </div>
        </div>
    </div>
</div>