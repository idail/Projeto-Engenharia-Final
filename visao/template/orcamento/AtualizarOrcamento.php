<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações Gerais</h4>
                    <div class="mt-4" id="formulario-atualiza-orcamento">
                        <form>

                            <?php require("modal/Modal_Obra_Atualiza_Orcamento.php"); ?>

                            <h6 class="card-subtitle">Obra</h6>
                            <div class="row">
                                <div class="col-md-2 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="search-lupa">
                                            <input type="text" name="numero_obra" class="form-control" placeholder="Número obra" id="codigo-obra-atualiza-orcamento" require />
                                            <!-- <i class="lupa" id="exibe-modal-unidade-construtiva" data-feather="search" name="exibe_modal_unidade_construtiva"></i> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-10 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="icon-adicionar">
                                            <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra-atualiza-orcamento" require>
                                            <i class="lupa" id="modal-obra-atualiza-orcamento" data-feather="search" name="exibe_modal_obra"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php require("modal/Modal_Unidade_Construtiva_Atualiza_Orcamento.php"); ?>

                            <h6 class="card-subtitle">Unidades Construtivas</h6>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <select
                                            class="form-control"
                                            name="unidades_construtivas[]"
                                            id="unidades-construtivas-atualiza-orcamento"
                                            multiple
                                            size="8"
                                            required>
                                            <option value="">Selecione a obra primeiro</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            Segure <strong>Ctrl</strong> (ou <strong>Cmd</strong> no Mac) para selecionar múltiplas unidades.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <h6 class="card-subtitle">Orçamentos</h6>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <select
                                            class="form-control"
                                            name="orcamentos[]"
                                            id="orcamentos-atualiza-orcamento"
                                            multiple
                                            size="8"
                                            required
                                            disabled>
                                            <option value="">Selecione a(s) unidade(s) construtiva(s)</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            É possível selecionar um ou vários orçamentos para atualização.
                                        </small>
                                    </div>
                                </div>
                            </div>


                            <input type="hidden" name="codigo-insumo-alteracao" id="codigo-insumo-alteracao">

                            <?php require("modal/Modal_Atualiza_Orcamento.php"); ?>

                            <div class="form-actions">
                                <div class="text-right">
                                    <button type="button" class="btn btn-info" id="botao-atualiza-orcamento" name="botao_cadastrar">Atualizar</button>
                                    <button type="reset" class="btn btn-dark" id="limpar-formulario-atualiza-orcamento" name="limpar_formulario_atualiza_orcamento">Limpar</button>
                                </div>
                            </div>

                            <!-- mensagem ao efetuar o registro do insumo -->
                            <div class="alert alert-success" role="alert" id="exibi-mensagem-orcamento-atualizado">
                                <span id="mensagem-orcamento-atualizado"></span>
                            </div>
                            <!-- fim mensagem ao efetuar o registro do insumo -->

                            <!-- mensagem de erro ao nao cadastrar insumo -->
                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-orcamento-atualizado">
                                <span id="mensagem-erro-orcamento-atualizado"></span>
                            </div>
                            <!-- fim mensagem de erro ao nao cadastrar insumo -->

                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-buscar-orcamento-atualizar">
                                <span id="mensagem-erro-buscar-orcamento-atualizar"></span>
                            </div>

                            <div class="alert alert-danger" id="mensagem-falha-campo-vazio-busca-unidade-construtiva-atualiza-orcamento" role="alert">
                                <span id="corpo-mensagem-campo-vazio-busca-unidade-construtiva-atualiza-orcamento"></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>