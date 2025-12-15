<style>
    #modal-unidade-medida-servicos-composicao-orcamento {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-unidade-medida-servicos-composicao-orcamento .modal-backdrop {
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
<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<div id="modal-unidade-medida-servicos-composicao-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-mb">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Unidade de Medida</h4>
                <button type="button" class="close" onclick="$('#modal-unidade-medida-servicos-composicao-orcamento').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Unidades de Medidas</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-um-servicos-composicao-orcamento">
                    </div>
                    <div class="form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-um-servicos-composicao-orcamento">
                            <option value="todos">Todos</option>
                            <option value="sigla">Sigla</option>
                            <option value="descricao">Descrição</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-um-servicos-composicao-orcamento">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-um-servicos-composicao-orcamento">Pesquisar</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-responsive-lg">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">Sigla</th>
                            <th scope="col">Descrição</th>
                        </tr>
                    </thead>
                    <tbody id="exibi-um-servicos-composicao-orcamento">
                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-ao-buscar-unidade-medida-servicos-composicao-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-composicao-orcamento"></span>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-campo-vazio-unidade-medida-servicos" role="alert">
                <span id="corpo-mensagem-campo-vazio-unidade-medida-servicos"></span>
            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-unidade-medida-servicos-composicao-orcamento').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-um-servicos-composicao-orcamento">Selecionar</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->