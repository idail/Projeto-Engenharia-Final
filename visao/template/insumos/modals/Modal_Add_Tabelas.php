<!-- Modal para Cadastrar Insumos em Tabelas -->
<div id="modal-add-tabela" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Cadastrar Nova Tabela</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Adicionar Tabela</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <h6 class="card-subtitle">Número da Tabela</h6>
                            <input type="number" class="form-control" placeholder="01,02,03" id="numero-tabela-insumo">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <h6 class="card-subtitle">Título da Tabela</h6>
                            <input type="text" class="form-control" placeholder="Tabela RD Engenharia" id="descricao-tabela-insumo">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-dark" id="inserir-tabela">Criar</button>
            </div>

            <!-- mensagem ao efetuar o registro da tabela -->
            <div class="alert alert-success" role="alert" id="exibi-oculta-mensagem-tabela-inserida">
                <span id="mensagem_tabela_inserida"></span>
            </div>
            <!-- fim mensagem ao efetuar o registro da tabela -->

            <!-- mensagem ao deixar de preencher algum campo -->
            <div class="alert alert-info bg-info text-white border-0" role="alert" id="exibi-oculta-mensagem-tabelas">
                <span id="mensagem-valida-campos"></span>
            </div>
            <!-- fim mensagem ao deixar de preencher algum campo -->

            <!-- mensagem erro ao registrar tabela -->
            <div class="alert alert-danger" id="exibi-mensagem-falha-registrar-tabela" role="alert">
                <span id="corpo-mensagem-falha-registrar-tabela"></span>
            </div>
            <!-- fim mensagem erro ao registrar tabela -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->

</div><!-- /.modal -->