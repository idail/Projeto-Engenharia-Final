<style>
    /* Mantém a modal pai com um z-index padrão */
    /* #modal-busca-servico-composicao-orcamento {
        z-index: 1050;
    } */

    /* Ajusta a modal filha para ficar sobre a modal pai */
    /* #modal-busca-servico-composicao-orcamento-rapido {
        z-index: 1065 !important;
    } */

    /* Garante que o backdrop da segunda modal não cubra a primeira */
    /* #modal-busca-servico-composicao-orcamento-rapido~.modal-backdrop {
        z-index: 1060 !important;
    } */
</style>

<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<!-- <div id="modal-busca-servico-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-mb">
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
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-servico-orcamento">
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
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" data-dismiss="modal" id="limpar-filtros-servico-orcamento">Limpar</button>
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
                            <th scope="col">Grupo</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-servico-orcamentos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-servico-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-orcmento"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-servico-orcamento" role="alert">
                <span id="corpo-mensagem-campo-vazio-servico-orcamento"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-orcamento">Selecionar</button>
            </div>
        </div>
    </div>
</div> -->


<style>
    /* .modal-dialog {
        max-height: 95vh;
        display: flex;
        flex-direction: column;
    }

    .modal-content {
        max-height: 95vh;
        overflow: hidden;
    }

    .modal-body {
        overflow-y: auto;
        max-height: 85vh;
    }

    .tabela_orcamentos {
        max-height: 40vh;
        overflow-y: auto;
    } */

    #modal-busca-servico-composicao-orcamento-rapido {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-busca-servico-composicao-orcamento-rapido .modal-backdrop {
        z-index: 1055;
        /* Garante que o backdrop fique abaixo da modal filha */
    }

    #modal-busca-servico-composicao-orcamento {
        z-index: 1050;
        /* Modal principal */
    }

    #modal-busca-servico-composicao-orcamento .modal-backdrop {
        z-index: 1045;
        /* Backdrop da modal principal */
    }
</style>

<!-- Nova Modal Sobreposta -->
<div id="modal-busca-servico-composicao-orcamento-rapido" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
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
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="valor-busca-servico-composicao-orcamento">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-servico-composicao-orcamento">
                            <!-- <option value="todos_servico_composicao_orcamento">Todos</option>
                            <option value="codigo_auxiliar_servico_composicao_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_composicao_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_composicao_orcamento">Unidade Medida</option> -->

                            <option value="todos">Todos</option>
                            <option value="codigo_auxiliar_servico_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-servico-composicao-orcamento">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-servico-composicao-orcamento">Pesquisar</button>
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
                    <tbody id="exibi-servico-composicao-orcamentos">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-servico-composicao-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-orcmento"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-servico-composicao-orcamento" role="alert">
                <span id="corpo-mensagem-campo-vazio-servico-orcamento"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-composicao-orcamento">Selecionar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Secundária -->
<!-- <div id="modal-secundaria" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="secundaria-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-secondary">
                <h4 class="modal-title" id="secundaria-modal-label">Modal Secundária</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Esta é a segunda modal sobreposta à principal.</p>
            </div>
        </div>
    </div>
</div> -->