<style>
    #modal-informacoes-servico-composicao-orcamento-especifico .modal-dialog {
        max-height: 95vh;
    }

    #modal-informacoes-servico-composicao-orcamento-especifico .modal-content {
        max-height: 95vh;
        display: flex;
        flex-direction: column;
    }

    #modal-informacoes-servico-composicao-orcamento-especifico .modal-body {
        overflow-y: auto !important;
        flex: 1 1 auto;
    }
</style>
<div id="modal-informacoes-servico-composicao-orcamento-especifico" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Composição Especifica</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">

                <?php require("Modal_Tabelas_Servico_Composicao_Orcamento_Especifico.php"); ?>
                <?php require("Modal_Grupos_Servico_Composicao_Orcamento_Especifico.php"); ?>
                <?php require("Modal_Unidade_Medida_Servico_Composicao_Orcamento_Especifico.php"); ?>
                <?php require("Modal_Busca_Insumos_Composicao_Orcamento_Especifico.php"); ?>
                <?php require("Modal_Busca_Servicos_Composicao_Orcamento_Especifico.php"); ?>
                <?php require("Modal_Busca_Unidade_Medida_Composicao_Orcamento_Especifico.php"); ?>
                <div class="container-fluid">
                    <!-- ============================================================== -->
                    <!-- Cadastro de Serviços -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Serviços</h4>
                                    <form class="mt-4">

                                        <!-- Modal para EXIBIR Tabelas-->
                                        <?php //require("modals/Modal_Tabelas_Servicos.php"); 
                                        ?>

                                        <h6 class="card-subtitle">Obra</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa">
                                                        <input type="text" class="form-control" disabled placeholder="Número Obra" id="numero-obra-servicos-composicao-orcamento-especifico" name="numero_tabela_servicos" require>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" disabled class="form-control" placeholder="Nome da Obra" id="nome-obra-servicos-composicao-orcamento-especifico" name="nome_tabela_servicos" require>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Tabela</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa">
                                                        <input type="text" class="form-control" placeholder="Número Tabela" id="numero-tabela-servicos-composicao-orcamento-especifico" name="numero_tabela_servicos" require>
                                                        <i class="lupa" id="exibe-modal-tabela-servico-composicao-orcamento-especifico" data-feather="search"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Nome da tabela" id="nome-tabela-servicos-composicao-orcamento-especifico" name="nome_tabela_servicos" require>
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-tabela"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descrição</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Areia, cimento, etc;" id="descricao-servicos-composicao-orcamento-especifico" require>
                                        </div>


                                        <h6 class="card-subtitle">Complemento</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="complemento-servicos-composicao-orcamento-especifico" placeholder="informações da obra" require>
                                        </div>

                                        <h6 class="card-subtitle">Sinônimo</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="sinonimo-servicos-composicao-orcamento-especifico" placeholder="informações da obra sinônimo" require>
                                        </div>


                                        <!-- Modal EXIBIR Grupos Serviços -->
                                        <?php //require("modals/Modal_Grupos_Servicos.php"); 
                                        ?>
                                        <!-- Modal CADASTRAR Grupos de Serviços -->
                                        <?php //require("modals/Modal_Add_Grupos_Servicos.php"); 
                                        ?>

                                        <h6 class="card-subtitle">Grupos</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa">
                                                        <input type="number" class="form-control" placeholder="Número" require id="numero-grupo-servicos-composicao-orcamento-especifico">
                                                        <!-- <i class="lupa" id="exibe-modal-grupos-servicos" data-feather="search"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-servicos-composicao-orcamento-especifico">
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-grupos-servicos"></i> -->
                                                        <i class="lupa" id="exibe-modal-grupos-servico-composicao-orcamento-especifico" data-feather="search"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Unidade de Medida</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa">
                                                        <input type="text" class="form-control" placeholder="Unidade de Medida" id="sigla-unidade-medida-servicos-composicao-orcamento-especifico" name="sigla_unidade_medida_servicos" require>
                                                        <!-- <i class="lupa" id="exibe-modal-umedida-servicos" data-feather="search" name="exibe-modal-unidade-medida-servicos"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Descrição da Unidade de Medida" id="descricao-unidade-medida-servicos-composicao-orcamento-especifico" require>
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-umedida-servicos"></i> -->
                                                        <i class="lupa" id="exibe-modal-umedida-servico-composicao-orcamento-especifico" data-feather="search" name="exibe-modal-unidade-medida-servicos"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descritivo do Serviço</h6>
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" placeholder="Descrição de analise do serviço" id="descritivo-servicos-composicao-orcamento-especifico"></textarea>
                                        </div>


                                        <h6 class="card-subtitle">Memorial executivo do Serviço</h6>
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" placeholder="Descrição de como ser executado" id="memorial-executivo-servicos-composicao-orcamento-especifico"></textarea>
                                        </div>



                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <h6 class="card-subtitle"><label>Código Auxiliar</label></h6>
                                                    <input type="text" id="codigo-auxiliar-servicos-composicao-orcamento-especifico" class="form-control" placeholder="Digite o código auxiliar" required>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="codigo_servico_alteracao" id="codigo-servico-composicao-orcamento-especifico-alteracao">


                                        <div class="form-actions">
                                            <div class="text-right">
                                                <button class="btn btn-info" id="alterar-servico-composicao-orcamento-especifico" name="botao_alterar_servico_especifico_em_outro_servico">Editar</button>
                                                <button type="reset" id="limpar-servico-composicao-orcamento-especifico" class="btn btn-dark">Limpar</button>
                                            </div>
                                        </div>

                                        <div class="alert alert-success mt-3" role="alert" id="exibi-mensagem-servico-composicao-orcamento-especifico-alterado">
                                            <span id="corpo-mensagem-servico-composicao-orcamento-especifico-alterado"></span>
                                        </div>

                                        <div class="alert alert-danger mt-3" role="alert" id="exibi-mensagem-erro-servico-composicao-orcamento-especifico-alterado">
                                            <span id="corpo-mensagem-erro-servico-composicao-orcamento-especifico-alterado"></span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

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
                                                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-codigo-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-descricao-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-sigla-um-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-um-servicos-composicao-orcamento-especifico">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h4><b>Composição</b></h4>
                                                            <p> </p>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="card">
                                                                        <div class="table-responsive">
                                                                            <table class="table" id="tabela-registros-composicao-orcamento-especifico">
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
                                                                                <tbody id="registros-composicoes-orcamento-especifico">
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                                                            <div class="row">
                                                                                <div class="col-md-10">
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-registros-composicao-orcamento-especifico"></h4>
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-composicao-orcamento-especifico"></h4>
                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-insumos-composicao-orcamento-especifico">Insumo</button>

                                                                                </div>
                                                                                <div class="col-md-1">
                                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-servico-composicao-orcamento-especifico">Serviço</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>



                                                                        <!-- detalhes-precos -->

                                                                        <!-- mensagem ao efetuar a exclusao de precos e detalhes -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-especifico-inserida-modal-servico">
                                                                            <span id="corpo-mensagem-composicao-especifico-inserida-modal-servico"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-especifico-excluida-modal-servico">
                                                                            <span id="corpo-mensagem-composicao-especifico-excluida-modal-servico"></span>
                                                                        </div>

                                                                        <!-- mensagem com falha ao excluir precos e detalhes -->
                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-excluir-composicao-especifico-modal-servico"></span>
                                                                        </div>
                                                                        <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                                                        <!-- mensagem ao efetuar o registro de preços -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-especifico-alterada-modal-servico">
                                                                            <span id="corpo-mensagem-composicao-especifico-alterada-modal-servico"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar o registro de preços -->

                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-composicao-especifico-alterada-modal-servico">
                                                                            <span id="corpo-mensagem-falha-composicao-especifico-alterada-modal-servico"></span>
                                                                        </div>

                                                                        <!-- mensagem ao efetuar a alteração de detalhes e preços -->
                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-inserir-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-inserir-composicao-especifico-modal-servico"></span>
                                                                        </div>
                                                                        <!-- fim mensagem ao efetuar a alteração de detalhes e preços -->

                                                                        <!-- mensagem com falha ao registrar preços -->
                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-composicao-especifico-modal-servico"></span>
                                                                        </div>
                                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-especifico-modal-servico"></span>
                                                                        </div>

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-especifico-modal-servico"></span>
                                                                        </div>

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-servico-para-composicao-especifico-modal-servico">
                                                                            <span id="corpo-mensagem-falha-ao-buscar-servico-para-composicao-especifico-modal-servico"></span>
                                                                        </div>


                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div id="informacoes-insumo-composicao-orcamento-especifico">
                                                                <h6 class="card-subtitle">Insumo</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Codigo insumo preenchido" id="codigo-insumo-preenchido-orcamento-composicao-servico-especifico" name="codigo_insumo_preenchido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descricão insumo" id="nome-insumo-orcamento-composicao-servico-especifico" name="nome_insumo_composicao" require>
                                                                                <i class="lupa" id="busca-insumo-composicao-orcamento-especifico-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Unidade de Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Sigla unidade de medida insumo" disabled id="sigla-um-insumo-orcamento-composicao-servico-especifico" name="sigla_um_insumo_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida insumo" disabled id="descricao-um-insumo-orcamento-composicao-servico-especifico" name="descricao_um_insumo_composicao" require>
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

                                                                                <input type="text" class="form-control" placeholder="Quantidade de insumos" id="quantidade-insumos-orcamento-composicao-servico-especifico" name="quantidade_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Preco Unitario</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Preço unitario insumos" id="pu-insumos-orcamento-composicao-servico-especifico" name="pu_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Data Preço</h6>
                                                                                <input type="date" class="form-control" placeholder="Data preço insumos" id="dp-insumos-orcamento-composicao-servico-especifico" name="dt_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_composicao_insumo_alterar" id="codigo-servico-composicao-insumo-orcamento-composicao-servico-especifico-alterar">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                                                <button type="button" class="btn btn-info" name="gravar_insumo_composicao_orcamento_especifico" id="gravar-insumo-composicao-orcamento-especifico">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_insumo" id="limpar-composioes-insumo-servico-especifico">Limpar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-insumo-orcamento-nao-localizado-especifico">
                                                                <span id="corpo-mensagem-erro-insumo-orcamento-nao-localizado-especifico"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-composicao-orcamento-especifico-inserido">
                                                                <span id="corpo-mensagem-insumo-composicao-orcamento-especifico-inserido"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-inserir-insumo-composicao-orcamento-especifico">
                                                                <span id="corpo-mensagem-falha-inserir-insumo-composicao-orcamento-especifico"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-composicao-orcamento-especifico-alterado">
                                                                <span id="corpo-mensagem-insumo-composicao-orcamento-especifico-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-alterar-insumo-composicao-orcamento-especifico">
                                                                <span id="corpo-mensagem-falha-alterar-insumo-composicao-orcamento-especifico"></span>
                                                            </div>

                                                            <div id="informacoes-servico-composicao-orcamento-especifico">

                                                                <h6 class="card-subtitle">Serviço</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Código serviço" id="codigo-servico-preenchido-composicao-orcamento-servico-especifico" name="codigo_servico_preechido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição serviço" id="nome-servico-composicao-orcamento-servico-especifico" name="nome_servico_composicao" require>
                                                                                <i class="lupa" id="busca-servico-composicao-orcamento-especifico-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Unidade Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Unidade de medida serviço" disabled id="sigla-um-servico-composicao-orcamento-servico-especifico" name="sigla_um_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida serviço" disabled id="descricao-um-servico-composicao-orcamento-servico-especifico" name="descricao-um-servico-composicao" require>
                                                                                <i class="lupa" id="busca-um-servico-composicao-orcamento-especifico-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Quantidade</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Quantidade serviços" id="quantidade-servico-composicao-orcamento-servico-especifico" name="quantidade_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Preço Unitario</h6>
                                                                                <input type="text" class="form-control" placeholder="Preço unitario serviço" disabled id="pu-servico-composicao-orcamento-servico-especifico" name="pu_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_servico_composicao_alterar" id="codigo-servico-composicao-orcamento-servico-especifico-alterar">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-detalhes-preco" id="inserir-composicoes-servico">Incluir</button> -->
                                                                                <!-- <button type="button" class="btn btn-info" name="cadastrar-detalhes-preco" id="gravar-composicoes-servico">Gravar</button> -->
                                                                                <button type="button" class="btn btn-info" name="gravar_servico_composicao_orcamento_especifico_orcamento" id="gravar-servico-composicao-orcamento-especifico-orcamento">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_servico" id="limpar-composicoes-servico">Limpar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-servico-orcamento-nao-localizado-especifico">
                                                                <span id="corpo-mensagem-erro-servico-orcamento-nao-localizado-especifico"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-composicao-orcamento-especifico-inserido">
                                                                <span id="corpo-mensagem-servico-composicao-orcamento-especifico-inserido"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-inserir-servico-composicao-orcamento-especifico">
                                                                <span id="corpo-mensagem-falha-inserir-servico-composicao-orcamento-especifico"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-da-composicao-orcamento-especifico-alterado">
                                                                <span id="corpo-mensagem-servico-da-composicao-orcamento-especifico-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-alterar-servico-composicao-orcamento-especifico">
                                                                <span id="corpo-mensagem-falha-alterar-servico-composicao-orcamento-especifico"></span>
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