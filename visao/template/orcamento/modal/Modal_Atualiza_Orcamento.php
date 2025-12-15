<!-- Modal de Confirmação de Exclusão (para cada linha da tabela) -->
<!-- Info Filled Modal -->
<div id="modal-confirma-atualiza-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="fill-info-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-filled bg-info">
            <div class="modal-header">
                <h4 class="modal-title" id="fill-info-modalLabel">Atualização</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="codigo-insumo-exclusao">
                <p>Tem certeza que atualizar o orçamento?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-outline-light" id="atualiza-orcamento">Atualizar</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
