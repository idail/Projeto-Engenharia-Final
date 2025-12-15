<!-- <div id="modal-busca-servico-para-orcamento-rapido" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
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
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="valor-busca-servico-orcamento">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-servico-orcamento">
                            <option value="todos">Todos</option>
                            <option value="codigo_auxiliar_servico_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-servico-orcamento">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-servico-orcamento">Pesquisar</button>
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
                    <tbody id="exibi-servico-orcamentos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-servico-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-orcmento"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-orcamento">Selecionar</button>
            </div>
        </div>
    </div>
</div> -->

<style>
    .modal-body {
        overflow-y: initial !important;
        max-height: 89vh;
    }
</style>



<div id="modal-busca-servico-para-orcamento-rapido" class="modal fade" tabindex="0" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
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
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="valor-busca-servico-orcamento">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-servico-orcamento">
                            <option value="todos">Todos</option>
                            <option value="codigo_auxiliar_servico_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-servico-orcamento">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-servico-orcamento">Pesquisar</button>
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
                    <tbody id="exibi-servico-orcamentos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-servico-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-orcmento"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-servico-composicao" role="alert">
                <span id="corpo-mensagem-campo-vazio-servico"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-orcamento">Selecionar</button>
            </div>
        </div>
    </div>
</div>