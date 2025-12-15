<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Inicio da página cadastro de insumos -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Relatorio de emissão de orçamentos</h4>
                    <div class="mt-4" id="formulario-cadastro-insumos">

                        <?php require("modal/Modal_Obra_Relatorio_Emissao_Orcamento.php"); ?>

                        <?php  require("modal/Modal_Unidade_Construtiva_Relatorio_Emissao_Orcamento.php"); ?>

                        <h6 class="card-subtitle">Obra</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_obra" class="form-control" placeholder="Código obra" id="codigo-obra-relatorio-emissao-orcamento" require />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra-relatorio-emissao-orcamento" require>
                                        <i class="lupa" id="exibe-modal-busca-obra-relatorio-emissao-orcamento" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Unidade Construtiva</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_unidade_construtiva" class="form-control" placeholder="Código unidade construtiva" id="codigo-unidade-construtiva-relatorio-emissao-orcamento" require />

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_unidade_construtiva" class="form-control" placeholder="Nome unidade construtiva" id="nome-unidade-construtiva-relatorio-emissao-orcamento" require>
                                        <i class="lupa" id="exibe-modal-busca-unidade-construtiva-obra-relatorio-emissao-orcamento" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-6 col-sm-6">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>Tipo de relatorio</h6>
                                    </label>
                                    <select class="form-control" id="tipo-relatorio-emissao-orcamentos">
                                        <option value="selecione">Selecione</option>
                                        <option value="sintetico">Sintetico</option>
                                        <option value="analitico">Analitico</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-6 col-sm-6">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>BDI</h6>
                                    </label>
                                    <select class="form-control" id="bdi-relaotiro-emissao-orcamentos">
                                        <option value="selecione">Selecione</option>
                                        <option value="aplicar">Aplicar</option>
                                        <option value="nao aplicar">Não aplicar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-6 col-sm-6">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>Formato Relatorio</h6>
                                    </label>
                                    <select class="form-control" id="formato-relatorio-emissao-orcamentos">
                                        <option value="selecione">Selecione</option>
                                        <option value="pdf">PDF</option>
                                        <option value="xls">XLS</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="gerar-relatorio-emissao-orcamento" name="botao_cadastrar">Visualizar</button>
                                <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-insumo" name="limpar_formulario_cadastro_insumo">Limpar</button>
                            </div>
                        </div>

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-quando-inserido">
                            <span id="mensagem-insumo-inserido"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-quando-alterado">
                            <span id="mensagem-insumo-alterado"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-insumo">
                            <span id="mensagem-erro-ao-inserir-insumo"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-buscar-insumo-alteracao">
                            <span id="mensagem-erro-buscar-insumo-alteracao"></span>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>