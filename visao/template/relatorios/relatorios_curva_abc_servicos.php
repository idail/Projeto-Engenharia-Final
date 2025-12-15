<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Relatorio de curva abc de servicos</h4>
                    <div class="mt-4" id="formulario-cadastro-servicos">

                        <?php require("modal/Modal_Obra_Relatorio_Curva_ABC_servicos.php"); ?>

                        <?php require("modal/Modal_Unidade_Construtiva_Relatorio_Curva_ABC_servicos.php"); ?>

                        <h6 class="card-subtitle">Obra</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_obra" class="form-control" placeholder="Código obra" id="codigo-obra-relatorio-curva-abc-servico" require />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra-relatorio-curva-abc-servico" require>
                                        <i class="lupa" id="exibe-modal-busca-obra-relatorio-curva-abc-servico" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Unidade Construtiva</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_unidade_construtiva" class="form-control" placeholder="Código unidade construtiva" id="codigo-unidade-construtiva-relatorio-curva-abc-servico" require />

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_unidade_construtiva" class="form-control" placeholder="Nome unidade construtiva" id="nome-unidade-construtiva-relatorio-curva-abc-servico" require>
                                        <i class="lupa" id="exibe-modal-busca-unidade-construtiva-obra-relatorio-curva-abc-servico" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                    <select class="form-control" id="formato-relatorio-curva-abc-servico">
                                        <option value="selecione">Selecione</option>
                                        <option value="pdf">PDF</option>
                                        <option value="xls">XLS</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="gerar-relatorio-curva-abc-servico" name="botao_cadastrar">Visualizar</button>
                                <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-servico" name="limpar_formulario_cadastro_servico">Limpar</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>