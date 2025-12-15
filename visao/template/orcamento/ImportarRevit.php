<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações Gerais</h4>
                    <div class="mt-4" id="formulario-importar-revit">
                        <form>
                            <?php require("modal/Modal_Obra_Atualiza_Quantitativos_Revit.php"); ?>
                            <h6 class="card-subtitle">Obra</h6>
                            <div class="row">
                                <div class="col-md-2 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="search-lupa">
                                            <input type="text" name="numero_obra" class="form-control" placeholder="Número obra" id="codigo-obra-importar-revit" require />
                                            <!-- <i class="lupa" id="exibe-modal-unidade-construtiva" data-feather="search" name="exibe_modal_unidade_construtiva"></i> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-10 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="icon-adicionar">
                                            <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra-importar-revit" require>
                                            <i class="lupa" id="modal-obra-importar-revit" data-feather="search" name="exibe_modal_obra"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php require("modal/Modal_Unidade_Construtiva_Atualiza_Quantitativos_Revit.php"); ?>
                            <h6 class="card-subtitle">Unidade Construtiva</h6>
                            <div class="row">
                                <div class="col-md-2 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="search-lupa">
                                            <input type="text" name="codigo_unidade_construtiva" class="form-control" placeholder="Número Tabela" id="codigo-unidade-construtiva-importar-revit" require />
                                            <!-- <i class="lupa" id="exibe-modal-unidade-construtiva" data-feather="search" name="exibe_modal_unidade_construtiva"></i> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-10 col-6 col-sm-6">
                                    <div class="form-group">
                                        <div class="icon-adicionar">
                                            <input type="text" name="nome_unidade_construtiva" class="form-control" placeholder="Nome da tabela" id="nome-unidade-construtiva-importar-revit" require>
                                            <i class="lupa" id="modal-unidade-construtiva-importar-revit" data-feather="search" name="modal_unidade_construtiva_atualiza_orcamento"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="arquivo-revit">Arquivo Revit</label>
                                <input type="file"
                                    class="form-control-file"
                                    id="arquivo-revit"
                                    name="arquivo_revit"
                                    accept=".txt,.csv">
                            </div>


                            <!-- <h6 class="card-subtitle">Atualizar Orçamento</h6>
                            <div class="row mb-4">
                                <div class="col-md-2 col-6 col-sm-6">
                                    <div class="form-group">
                                        <select class="form-control" name="atualiza_orcamento" id="atualiza-orcamento">
                                            <option value="selecione">Selecione</option>
                                            <option value="sim">Sim</option>
                                            <option value="nao">Não</option>
                                        </select>
                                    </div>
                                </div>
                            </div> -->

                            <input type="hidden" name="codigo-insumo-alteracao" id="codigo-insumo-alteracao">

                            <div class="form-actions">
                                <div class="text-right">
                                    <button type="button" class="btn btn-info" id="botao-importar-revit" name="botao_cadastrar">Atualizar</button>
                                    <button type="reset" class="btn btn-dark" id="limpar-formulario-atualiza-orcamento" name="limpar_formulario_atualiza_orcamento">Limpar</button>
                                </div>
                            </div>
                            <!-- mensagem ao efetuar o registro do insumo -->
                            <div class="alert alert-success" role="alert" id="exibi-mensagem-importacao-revit-realizada">
                                <span id="mensagem-importacao-revit-realizada"></span>
                            </div>
                            <!-- fim mensagem ao efetuar o registro do insumo -->

                            <!-- mensagem de erro ao nao cadastrar insumo -->
                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-importacao-revit">
                                <span id="mensagem-erro-importacao-revit"></span>
                            </div>
                            <!-- fim mensagem de erro ao nao cadastrar insumo -->

                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-buscar-orcamento-importacao-revit">
                                <span id="mensagem-erro-buscar-orcamento-importacao-revit"></span>
                            </div>

                            <div class="alert alert-danger" id="mensagem-falha-campo-vazio-busca-unidade-construtiva-orcamento-importar-revit" role="alert">
                                <span id="corpo-mensagem-campo-vazio-busca-unidade-construtiva-orcamento-importar-revit"></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>