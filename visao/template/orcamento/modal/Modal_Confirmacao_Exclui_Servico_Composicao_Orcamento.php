<style>
    #modal-exclusao-registro-servico-orcamento {
        z-index: 1060;
        /* Maior que a modal principal */
    }

    #modal-exclusao-registro-servico-orcamento .modal-backdrop {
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
<!-- Modal de Confirmação de Exclusão (para cada linha da tabela) -->
<!-- Danger Filled Modal -->
<div id="modal-exclusao-registro-servico-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="fill-danger-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-filled bg-danger">
            <div class="modal-header">
                <h4 class="modal-title" id="fill-danger-modalLabel">Exclusão
                </h4>
                <button type="button" class="close" onclick="$('#modal-exclusao-registro-servico-orcamento').modal('hide');" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="codigo-insumo-servico">
                <p>Tem certeza que deseja excluir?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="$('#modal-exclusao-registro-servico-orcamento').modal('hide');">Fechar</button>
                <button type="button" class="btn btn-outline-light" id="exclusao-registro-servico-composicao-orcamento">Excluir</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->