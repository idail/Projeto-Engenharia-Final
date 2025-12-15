<style>
    #modal-exibi-grupos-servico-composicao-orcamento-especifico {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #mmodal-exibi-grupos-servico-composicao-orcamento-especifico .modal-backdrop {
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
<!-- Modal para EXIBIR Grupos de Insumos -->
<div id="modal-exibi-grupos-servico-composicao-orcamento-especifico" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="nova-modal-label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Selecionar Grupo</h4>
                <button type="button" class="close" onclick="$('#modal-exibi-grupos-servico-composicao-orcamento-especifico').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Lista de Grupos de Insumos</h5>
                <div class="row">
                    <div class="form-group col-lg-6 col-12">
                        <label for="exampleFormControlSelect1" class="mt-0">Informe a pesquisa:</label>
                        <input type="text" class="form-control" placeholder="Mão de Obra, Materiais" id="valor-busca-grupos-servico-composicao-orcamento-especifico">
                    </div>
                    <div class="form-group mb-4 col-lg-6 col-5">
                        <label for="exampleFormControlSelect1" class="mt-0">Filtrar por:</label>
                        <select class="form-control" id="filtro-selecionado-grupos-servico-composicao-orcamento-especifico">
                            <option value="todos">Todos</option>
                            <option value="numero_grupo_principal_servicos">Número Grupo Principal</option>
                            <option value="numero_grupo_secundario_servicos">Número Grupo Secundario</option>
                            <option value="nome_grupo_principal_servicos">Nome Grupo Principal</option>
                            <option value="nome_grupo_secundario_servicos">Nome Grupo Secundario</option>
                        </select>
                    </div>
                    <div class="form-group ml-4 col-lg-11 col-11">
                        <button type="button" class="btn btn-light ml-2 alinha-botoes-pesquisa-modais" id="limpar-filtro-grupos-servico-composicao-orcamento-especifico">Limpar</button>
                        <button type="button" class="btn btn-dark alinha-botoes-pesquisa-modais" id="filtrar-grupos-servico-composicao-orcamento-especifico">Pesquisar</button>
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
                    <tbody id="exibi-grupos-servico-composicao-orcamento-especifico">

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-exibi-grupos-servico-composicao-orcamento-especifico').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-dark" id="seleciona-grupo-servico-composicao-orcamento-especifico">Selecionar</button>
            </div>

            <div class="alert alert-danger" id="exibi-mensagem-falha-busca-grupos-servico-composicao-orcamento-especifico" role="alert">
                <span id="corpo-mensagem-falha-busca-grupos-servico-composicao-orcamento-especifico"></span>
            </div>

            <!-- <div class="alert alert-danger" id="exibi-mensagem-campo-vazio-busca-grupos-servico-composicao-orcamento-especifico" role="alert">
                <span id="corpo-mensagem-campo-vazio-busca-grupos-servico-composicao-orcamento-especifico"></span>
            </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->