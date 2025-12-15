<!-- Modal para Cadastrar Unidades de Medidas de Insumos -->
<div id="modal-add-unidade-medida-reserva" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Cadastrar Unidade de Medida</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Adicionar Unidade de Medida</h5>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <h6 class="card-subtitle">Sigla</h6>
                            <input type="text" class="form-control" placeholder="m²,kg" id="sigla-unidade-medida-reserva">
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group">
                            <h6 class="card-subtitle">Descrição</h6>
                            <input type="text" class="form-control" placeholder="Metro Quadrado, Quilograma" id="descricao-unidade-medida-reserva">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="inserir-unidade-medida-insumos-reserva">Criar</button>
            </div>

            <!-- mensagem ao efetuar o registro de unidade de medida -->
            <div class="alert alert-success" role="alert" id="mensagem-umi-insumo-inserido-reserva">
                <span id="corpo-mensagem-um-insumos-inserido-reserva"></span>
            </div>
            <!-- fim mensagem ao efetuar o registro de unidade de medida -->


            <div class="alert alert-danger" id="mensagem-falha-inserir-umi-reserva" role="alert">
                <span id="corpo-mensagem-falha-inserir-umi-reserva"></span>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->