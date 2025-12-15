<div class="container-fluid" id="informacoes-composicoes-servico-especifico">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form class="mt-4" id="">
                        <div class="">
                            <div class="card">
                                <div class="card-body">

                                    <ul class="nav nav-tabs nav-justified nav-bordered mb-3">
                                        <li class="nav-item">
                                            <a href="#home-b2" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                                <i class="mdi mdi-home-variant d-lg-none d-block mr-1"></i>
                                                <span class="d-none d-lg-block">Composição</span>
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content">
                                        <h4 class="card-title mb-5"><b>Serviços</b></h4>
                                        <div class="tab-pane show active" id="home-b2">

                                            <h6 class="card-subtitle mb-3"><b>Tabela:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servicos" value="1">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servicos">
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-codigo-servicos">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-descricao-servicos">
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-sigla-um-servicos">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-um-servicos">
                                                    </div>
                                                </div>
                                            </div>

                                            <h4><b>Composição</b></h4>
                                            <p> </p>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">
                                                        <div class="table-responsive">
                                                            <table class="table" id="tabela-registros-composicao">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" class="" style="width:5%;">Codigo</th>
                                                                        <th scope="col" class="" style="width:20%;">Descrição</th>
                                                                        <th scope="col" class="" style="width:10%;">Unidade</th>
                                                                        <th scope="col" class="" style="width:10%;">Quantidade</th>
                                                                        <th scope="col" class="" style="width:20%;">Preço Unitario (R$)</th>
                                                                        <th scope="col" class="" style="width:20%;">Valor Total</th>
                                                                        
                                                                    </tr>
                                                                </thead>
                                                                <!-- <tbody id="registros-composicoes">
                                                                </tbody> -->
                                                            </table>
                                                        </div>

                                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                                            <div class="row">
                                                                <div class="col-md-10">
                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-registros-composicao"></h4>
                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-composicao"></h4>
                                                                </div>
                                                                <div class="col-md-1">
                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-insumos-composicao">Insumo</button>

                                                                </div>
                                                                <div class="col-md-1">
                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-servico-composicao">Serviço</button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        

                                                        <!-- detalhes-precos -->

                                                        <!-- mensagem ao efetuar a exclusao de precos e detalhes -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-inserida-modal-servico">
                                                            <span id="corpo-mensagem-composicao-inserida-modal-servico"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-excluida-modal-servico">
                                                            <span id="corpo-mensagem-composicao-excluida-modal-servico"></span>
                                                        </div>

                                                        <!-- mensagem com falha ao excluir precos e detalhes -->
                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-composicao-modal-servico">
                                                            <span id="corpo-mensagem-falha-ao-excluir-composicao-modal-servico"></span>
                                                        </div>
                                                        <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                                        <!-- mensagem ao efetuar o registro de preços -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-alterada-modal-servico">
                                                            <span id="corpo-mensagem-composicao-alterada-modal-servico"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar o registro de preços -->

                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-composicao-alterada-modal-servico">
                                                            <span id="corpo-mensagem-falha-composicao-alterada-modal-servico"></span>
                                                        </div>

                                                        <!-- mensagem ao efetuar a alteração de detalhes e preços -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-inserir-composicao-modal-servico">
                                                            <span id="corpo-mensagem-falha-inserir-composicao-modal-servico"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar a alteração de detalhes e preços -->

                                                        <!-- mensagem com falha ao registrar preços -->
                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-composicao-modal-servico">
                                                            <span id="corpo-mensagem-falha-ao-buscar-composicao-modal-servico"></span>
                                                        </div>
                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-modal-servico">
                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-modal-servico"></span>
                                                        </div>

                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico">
                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico"></span>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
        </div><!-- /.modal-content -->
    </div>
</div>