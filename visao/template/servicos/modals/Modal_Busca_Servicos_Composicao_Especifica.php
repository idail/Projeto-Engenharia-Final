<style>

    #modal-busca-servico-composicao-especifica {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-busca-servico-composicao-especifica .modal-backdrop {
        z-index: 1055;
        /* Garante que o backdrop fique abaixo da modal filha */
    }

    #modal-servico {
        z-index: 1050;
        /* Modal principal */
    }

    #modal-servico .modal-backdrop {
        z-index: 1045;
        /* Backdrop da modal principal */
    }
</style>

<!-- Nova Modal Sobreposta -->
<div id="modal-busca-servico-composicao-especifica" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Serviço</h4>
                <button type="button" class="close" onclick="$('#modal-busca-servico-composicao-especifica').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Serviços</h5>
                <div class="row">
                    <div class="form-group col-lg-7 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-servico-composicao-especifica">
                    </div>
                    <div class="form-group mb-4 col-lg-5 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-servico-composicao-especifica">
                            <option value="todos_servico_composicao_especifica">Todos</option>
                            <option value="codigo_auxiliar_servico_composicao_especifica">Código Auxiliar</option>
                            <option value="descricao_servico_composicao_especifica">Descrição</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" data-dismiss="modal" id="limpar-filtros-servico-composicao-especifica">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-servico-composicao-especifica">Pesquisar</button>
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
                    <tbody id="exibi-servico-composicao-especifica">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-servico-composicao-especifica" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-servico-especifica"></span>
            </div>

            <div class="alert alert-danger" id="mensagem-campo-vazio-servico-composicao-especifica" role="alert">
                <span id="corpo-mensagem-campo-vazio-servico-especifica"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-busca-servico-composicao-especifica').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-servico-composicao-especifica">Selecionar</button>
            </div>
        </div>
    </div>
</div>