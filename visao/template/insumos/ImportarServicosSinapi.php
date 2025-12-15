<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações Gerais</h4>
                    <div class="mt-4" id="formulario-importar-servicos">

                        <div class="form-actions">
                            <div class="text-left">
                                <input type="file" name="arquivo" id="arquivo-servico-sinapi" accept=".csv">
                                <button type="button" class="btn btn-info" id="importar-servicos-sinapi" name="botao_cadastrar">Importar Serviço</button>
                                <!-- <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-insumo" name="limpar_formulario_cadastro_insumo">Limpar</button> -->
                            </div>
                        </div>
                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-quando-inserido">
                            <span id="mensagem-insumo-inserido"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->
                        

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-insumo">
                            <span id="mensagem-erro-ao-inserir-insumo"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>