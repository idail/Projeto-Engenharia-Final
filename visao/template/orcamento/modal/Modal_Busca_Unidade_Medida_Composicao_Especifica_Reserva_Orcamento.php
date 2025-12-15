<style>
    #modal-busca-unidade-medida-composicao-especifica-reserva-orcamento {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-busca-unidade-medida-composicao-especifica-reserva-orcamento .modal-backdrop {
        z-index: 1055;
    }


    #modal-busca-servico-especifico-reserva {
        z-index: 1050;
        /* Modal principal */
    }

    #modal-busca-servico-especifico-reserva .modal-backdrop {
        z-index: 1045;
        /* Backdrop da modal principal */
    }
</style>
<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<div id="modal-busca-unidade-medida-composicao-especifica-reserva-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-mb">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Unidade de Medida</h4>
                <button type="button" class="close" onclick="$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').modal('hide');" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Unidades de Medidas</h5>
                <div class="row">
                    <div class="form-group col-lg-8 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Digite oque deseja pesquisar" id="busca-um-composicao-especifica-reserva-orcamento">
                    </div>
                    <div class=" form-group mb-4 col-lg-4 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-um-composicao-especifica-reserva-orcamento">
                            <option value="todos">Todos</option>
                            <option value="sigla">Sigla</option>
                            <option value="descricao">Descrição</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="reset" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtros-um-composicao-especifica">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-um-composicao-especifica-reserva-orcamento">Pesquisar</button>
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
                    <tbody id="exibi-um-composicao-especifica-reserva-orcamento">

                    </tbody>
                </table>
            </div>

            <div class="alert alert-danger" id="mensagem-falha-ao-buscar-unidade-medida-composicao-especifica-reserva-orcamento" role="alert">
                <span id="corpo-mensagem-falha-ao-buscar-unidade-medida-servicos-reserva-orcamento"></span>
            </div>

            <!-- <div class="alert alert-danger" id="mensagem-campo-vazio-unidade-medida-composicao-servico-orcamento" role="alert">
                <span id="corpo-mensagem-campo-vazio-unidade-medida-composicao-servico-orcamento"></span>
            </div> -->


            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-busca-unidade-medida-composicao-especifica-reserva-orcamento').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-um-composicao-especifica-reserva-orcamento">Selecionar</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->