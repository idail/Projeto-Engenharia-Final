<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Relatorio de Composições de Serviço da Obra</h4>
                    <div class="mt-4" id="formulario-cadastro-insumos">

                    <?php require("modal/Modal_Obra_Relatorio_Composicao_Servico.php"); ?>

                    <?php require("modal/Modal_Servico_Relatorio_Composicao_Servico.php"); ?>

                        <h6 class="card-subtitle">Obra</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_obra" class="form-control" placeholder="Código obra" id="codigo-obra-relatorio-composicao-servico" require />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra-relatorio-composicao-servico" require>
                                        <i class="lupa" id="exibe-modal-busca-obra-relatorio-composicao-servico" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Unidade Construtiva</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_unidade_construtiva" class="form-control" placeholder="Código unidade construtiva" id="codigo-unidade-construtiva-relatorio-composicao-servico" require />

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_unidade_construtiva" class="form-control" placeholder="Nome unidade construtiva" id="nome-unidade-construtiva-relatorio-composicao-servico" require>
                                        <i class="lupa" id="exibe-modal-busca-unidade-construtiva-obra-relatorio-composicao-servico" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <h6 class="card-subtitle">Serviço</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_servico_relatorio_composicao_servico" class="form-control" placeholder="Código unidade construtiva" id="codigo-servico-relatorio-composicao-servico" require />

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_servico_relatorio_composicao_servico" class="form-control" placeholder="Nome unidade construtiva" id="nome-servico-relatorio-composicao-servico" require>
                                        <i class="lupa" id="exibe-modal-servico-relatorio-composicao-servico" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- <div class="row">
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
                        </div> -->

                        <div class="row">
                            <div class="col-md-3 col-6 col-sm-6">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>BDI</h6>
                                    </label>
                                    <select class="form-control" id="bdi-relatorio-composicao-servico">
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
                                    <select class="form-control" id="formato-relatorio-composicao-servico">
                                        <option value="selecione">Selecione</option>
                                        <option value="pdf">PDF</option>
                                        <option value="xls">XLS</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="gerar-relatorio-composicao-servico" name="botao_cadastrar">Visualizar</button>
                                <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-insumo" name="limpar_formulario_cadastro_insumo">Limpar</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>