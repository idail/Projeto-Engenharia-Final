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

    #modal-busca-insumo-composicao-especifica-reserva-orcamento {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-busca-insumo-composicao-especifica-reserva-orcamento .modal-backdrop {
        z-index: 1055;
        /* Garante que o backdrop fique abaixo da modal filha */
    }

    #modal-busca-servico-especifico-reserva {
        z-index: 1050;
        /* Modal principal */
    }

    #modal-busca-servico-especifico-reserva .modal-backdrop {
        z-index: 1045;
        /* Backdrop da modal principal */
    }

    /* .modal-backdrop.show {   
        z-index: 1055 !important;
    } */
</style>

<!-- Nova Modal Sobreposta -->
<div id="modal-busca-insumo-composicao-especifica-reserva-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Insumo</h4>
                <!-- Corrigido -->
                <button type="button" class="close" onclick="$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Insumos</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-insumo-composicao-especifica-reserva-orcamento">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-insumo-composicao-especifica-reserva-orcamento">
                            <option value="todos_insumo_composicao_orcamento">Todos</option>
                            <option value="codigo_auxiliar_insumo_composicao_orcamento">Código Auxiliar</option>
                            <option value="descricao_insumo_composicao_orcamento">Descrição</option>
                            <option value="unidade_medida_insumo_composicao_orcamento">Unidade Medida</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="reset" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" data-dismiss="modal" id="limpar-filtros-insumo-composicao-especifico-reserva-orcamento">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-insumo-composicao-especifico-reserva-orcamento">Pesquisar</button>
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
                    <tbody id="exibi-insumo-composicao-especifica-reserva-orcamento">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-insumo-composicao-especifica-reserva-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-insumo-composicao-especifica-reserva-orcamento"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-insumo-composicao-composicao-especifica-reserva-orcamento" role="alert">
                <span id="corpo-mensagem-campo-vazio-insumo-composicao-especifica-reserva-orcamento"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-busca-insumo-composicao-especifica-reserva-orcamento').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-insumo-composicao-especifica-reserva-orcamento">Selecionar</button>
            </div>
        </div>
    </div>
</div>