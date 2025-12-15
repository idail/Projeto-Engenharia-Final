<style>
    #modal-servico .modal-body {
        /* overflow-y: auto;
        max-height: 80vh; */
        /* ou ajuste conforme necessário */
    }
</style>
<div id="modal-busca-servico-especifico-reserva" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Alterar Composição</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <?php require("Modal_Busca_Insumo_Composicao_Especifica_Reserva_Orcamento.php"); ?>
                <?php require("Modal_Busca_Servico_Composicao_Especifica_Reserva_Orcamento.php"); ?>
                <?php require("Modal_Busca_Unidade_Medida_Composicao_Especifica_Reserva_Orcamento.php"); ?>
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
                                                                <span class="d-none d-lg-block">Composição 1</span>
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
                                                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servicos-servico-especifico-reserva" value="1">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servicos-servico-especifico-reserva">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-codigo-servicos-servico-especifico-reserva">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-descricao-servicos-servico-especifico-reserva">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-sigla-um-servicos-servico-especifico-reserva">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-um-servicos-servico-especifico-reserva">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h4><b>Composição</b></h4>
                                                            <p> </p>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="card">
                                                                        <div class="table-responsive">
                                                                            <table class="table" id="tabela-registros-composicao-servico-especifico-reserva">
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
                                                                                <tbody id="registros-composicoes-servico-especifico-reserva">
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                                                            <div class="row">
                                                                                <div class="col-md-10">
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-registros-composicao-servico-especifico-reserva"></h4>
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-composicao-servico-especifico-reserva"></h4>
                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-insumos-composicao-servico-especifico-reserva">Insumo</button>

                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-servico-composicao-servico-especifico-reserva">Serviço</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>



                                                                        <!-- detalhes-precos -->

                                                                        <!-- mensagem ao efetuar a exclusao de precos e detalhes -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-inserida-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-composicao-inserida-modal-servico-reserva"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-excluida-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-composicao-excluida-modal-servico-reserva"></span>
                                                                        </div>

                                                                        <!-- mensagem com falha ao excluir precos e detalhes -->
                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-ao-excluir-composicao-modal-servico-reserva"></span>
                                                                        </div>
                                                                        <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                                                        <!-- mensagem ao efetuar o registro de preços -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-alterada-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-composicao-alterada-modal-servico-reserva"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar o registro de preços -->

                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-composicao-alterada-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-composicao-alterada-modal-servico-reserva"></span>
                                                                        </div>

                                                                        <!-- mensagem ao efetuar a alteração de detalhes e preços -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-inserir-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-inserir-composicao-modal-servico-reserva"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar a alteração de detalhes e preços -->

                                                                        <!-- mensagem com falha ao registrar preços -->
                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-composicao-modal-servico-reserva"></span>
                                                                        </div>
                                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-para-composicao-modal-servico-reserva"></span>
                                                                        </div>

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"></span>
                                                                        </div>

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-modal-servico-reserva"></span>
                                                                        </div>

                                                                        <!-- <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-servico-para-composicao-modal-servico"></span>
                                                                        </div> -->


                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div id="informacoes-insumo-servico-especifico-reserva">
                                                                <h6 class="card-subtitle">Insumo</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Codigo insumo preenchido" id="codigo-insumo-preenchido-composicao-servico-especifico-reserva" name="codigo_insumo_preenchido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descricão insumo" id="nome-insumo-composicao-servico-especifico-reserva" name="nome_insumo_composicao" require>
                                                                                <i class="lupa" id="busca-insumo-composicao-especifico-rapido-reserva" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <?php //require("modals/Modal_Detalhes_Composicao.php"); 
                                                                ?>

                                                                <!-- <h6 class="card-subtitle" id="titulo-informacoes-detalhes-insumo-composicao">Detalhes</h6>
                                                <div class="row" id="informacoes-detalhes-insumo-composicao">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Codigo detalhe" id="codigo-detalhe-insumo-composicao" name="codigo_detalhe_insumo_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descricão detalhe" id="descricao-detalhe-insumo-composicao" name="descricao_detalhe_insumo_composicao" require>
                                                                <i class="lupa" id="exibe-modal-detalhes-insumo-composicao" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->

                                                                <h6 class="card-subtitle">Unidade de Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Sigla unidade de medida insumo" disabled id="sigla-um-insumo-composicao-servico-especifico-reserva" name="sigla_um_insumo_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida insumo" disabled id="descricao-um-insumo-composicao-servico-especifico-reserva" name="descricao_um_insumo_composicao" require>
                                                                                <!-- <i class="lupa" id="exibe-modal-tabela-servicos" data-feather="search"></i> -->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Quantidade</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Quantidade de insumos" id="quantidade-insumos-composicao-servico-especifico-reserva" name="quantidade_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Preco Unitario</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Preço unitario insumos" id="pu-insumos-composicao-servico-especifico-reserva" name="pu_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Data Preço</h6>
                                                                                <input type="date" class="form-control" placeholder="Data preço insumos" id="dp-insumos-composicao-servico-especifico-reserva" name="dt_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_composicao_insumo_alterar" id="codigo-servico-composicao-insumo-servico-especifico-alterar-reserva">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                                                <button type="button" class="btn btn-info" name="gravar_composicoes_insumo_servico_especifico_reserva" id="gravar-composicoes-insumo-servico-especifico-reserva">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_insumo" id="limpar-composioes-insumo-servico-especifico-reserva">Limpar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- <h6 class="card-subtitle">Serviço</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="campo1" id="" name="" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="campo1" id="" name="" require>
                                                                <i class="lupa" id="exibe-modal-tabela-servicos" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->

                                                            </div>

                                                            <div id="informacoes-servico-servico-especifico-reserva">

                                                                <h6 class="card-subtitle">Serviço</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Código serviço" id="codigo-servico-preenchido-composicao-servico-especifico-reserva" name="codigo_servico_preechido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição serviço" id="nome-servico-composicao-servico-especifico-reserva" name="nome_servico_composicao" require>
                                                                                <i class="lupa" id="busca-servico-composicao-especifica-reserva-orcamento" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Unidade Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Unidade de medida serviço" disabled id="sigla-um-servico-composicao-servico-especifico-reserva" name="sigla_um_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida serviço" disabled id="descricao-um-servico-composicao-servico-especifico-reserva" name="descricao-um-servico-composicao" require>
                                                                                <i class="lupa" id="busca-unidade-medida-composicao-especifica-reserva-orcamento" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Quantidade</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Quantidade serviços" id="quantidade-servico-composicao-servico-especifico-reserva" name="quantidade_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Preço Unitario</h6>
                                                                                <input type="text" class="form-control" placeholder="Preço unitario serviço" disabled id="pu-servico-composicao-servico-especifico-reserva" name="pu_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_servico_composicao_alterar" id="codigo-servico-composicao-servico-especifico-alterar-reserva">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-detalhes-preco" id="inserir-composicoes-servico">Incluir</button> -->
                                                                                <!-- <button type="button" class="btn btn-info" name="cadastrar-detalhes-preco" id="gravar-composicoes-servico">Gravar</button> -->
                                                                                <button type="button" class="btn btn-info" name="gravar_composicoes_servico_especifico_reserva" id="gravar-composicoes-servico-especifico-reserva">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_servico" id="limpar-composicoes-servico-reserva">Limpar</button>
                                                                            </div>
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
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
    </div>
</div>