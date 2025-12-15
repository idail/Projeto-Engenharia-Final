<style>
    #modal-busca-servico-composicao-orcamento-especifico-rapido {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-busca-servico-composicao-orcamento-especifico-rapido .modal-backdrop {
        z-index: 1055;
        /* Garante que o backdrop fique abaixo da modal filha */
    }

    #modal-informacoes-servico-composicao-orcamento-especifico {
        z-index: 1050;
        /* Modal principal */
    }

    #modal-informacoes-servico-composicao-orcamento-especifico .modal-backdrop {
        z-index: 1045;
        /* Backdrop da modal principal */
    }
</style>

<!-- Nova Modal Sobreposta -->
<div id="modal-busca-servico-composicao-orcamento-especifico-rapido" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Serviço</h4>
                <button type="button" class="close" onclick="$('#modal-busca-servico-composicao-orcamento-especifico-rapido').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Serviços</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="valor-busca-servico-composicao-orcamento-especifico">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-servico-composicao-orcamento-especifico">
                            <option value="todos_servico_composicao_orcamento">Todos</option>
                            <option value="codigo_auxiliar_servico_composicao_orcamento">Código Auxiliar</option>
                            <option value="descricao_servico_composicao_orcamento">Descrição</option>
                            <option value="unidade_medida_servico_composicao_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-servico-composicao-orcamento-especifico">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-servico-composicao-orcamento-especifico">Pesquisar</button>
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
                    <tbody id="exibi-servico-composicao-orcamentos-especifico">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-servico-composicao-orcamento-especifico" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-orcmento-especifico"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-servico-composicao-orcamento" role="alert">
                <span id="corpo-mensagem-campo-vazio-servico-orcamento"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-busca-servico-composicao-orcamento-especifico-rapido').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-composicao-orcamento-especifico">Selecionar</button>
            </div>
        </div>
    </div>
</div>