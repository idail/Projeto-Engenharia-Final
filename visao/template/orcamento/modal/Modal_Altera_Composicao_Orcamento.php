<style>
    #modal-busca-servico-composicao-orcamento .modal-body {
        max-height: calc(100vh - 180px) !important;
        overflow-y: auto !important;
    }

    /* Impede que o container interno destrua o scroll */
    #modal-busca-servico-composicao-orcamento .container-fluid {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }
</style>
<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<div id="modal-busca-servico-composicao-orcamento" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Alterar Composição</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                 <div class="p-2">
                    <!-- ============================================================== -->
                    <!-- Cadastro de Serviços -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Serviços</h4>
                                    <form class="mt-4 form-servico-composicao">

                                        <!-- Modal para EXIBIR Tabelas-->
                                        <?php //require("modals/Modal_Tabelas_Servicos.php"); 
                                        ?>

                                        <h6 class="card-subtitle">Obra</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group mb-3">
                                                    <div class="search-lupa">
                                                        <input type="text" class="form-control" disabled placeholder="Número Obra" id="numero-obra-servico-composicao-orcamento" name="numero_tabela_servicos" require>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" disabled placeholder="Nome da Obra" id="nome-obra-servico-composicao-orcamento" name="nome_tabela_servicos" require>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Tabela</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">


                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="numero-tabela-servico-composicao-orcamento" name="numero_tabela_servicos">
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-grupos-servicos"></i> -->
                                                        <i class="lupa" id="exibe-modal-tabela-servico-composicao-orcamento" data-feather="search"></i>
                                                    </div>

                                                    <!-- <div class="search-lupa">
                                                        <input type="text" class="form-control" placeholder="Número Tabela" id="numero-tabela-servico-composicao-orcamento" name="numero_tabela_servicos" require>
                                                        <i class="lupa" id="exibe-modal-tabela-servico-composicao-orcamento" data-feather="search"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Nome da tabela" id="nome-tabela-servico-composicao-orcamento" name="nome_tabela_servicos" require>
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-tabela"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descrição</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Areia, cimento, etc;" id="descricao-servico-composicao-orcamento" require>
                                        </div>


                                        <h6 class="card-subtitle">Complemento</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="complemento-servico-composicao-orcamento" placeholder="informações da obra" require>
                                        </div>

                                        <h6 class="card-subtitle">Sinônimo</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="sinonimo-servico-composicao-orcamento" placeholder="informações da obra sinônimo" require>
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
                                                        <input type="number" class="form-control" placeholder="Número" require id="numero-grupo-servico-composicao-orcamento">
                                                        <!-- <i class="lupa" id="exibe-modal-grupos-servicos" data-feather="search"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-servico-composicao-orcamento">
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-grupos-servicos"></i> -->
                                                        <i class="lupa" id="exibe-modal-grupos-servico-composicao-orcamento" data-feather="search"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Unidade de Medida</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa">
                                                        <input type="text" class="form-control" placeholder="Unidade de Medida" id="sigla-unidade-medida-servico-composicao-orcamento" name="sigla_unidade_medida_servicos" require>
                                                        <!-- <i class="lupa" id="exibe-modal-umedida-servicos" data-feather="search" name="exibe-modal-unidade-medida-servicos"></i> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="icon-adicionar">
                                                        <input type="text" class="form-control" placeholder="Descrição da Unidade de Medida" id="descricao-unidade-medida-servico-composicao-orcamento" require>
                                                        <!-- <i class="icon-plus" id="modal-cadastrar-umedida-servicos"></i> -->
                                                        <i class="lupa" id="exibe-modal-umedida-servico-composicao-orcamento" data-feather="search" name="exibe-modal-unidade-medida-servicos"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descritivo do Serviço</h6>
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" placeholder="Descrição de analise do serviço" id="descritivo-servico-composicao-orcamento"></textarea>
                                        </div>


                                        <h6 class="card-subtitle">Memorial executivo do Serviço</h6>
                                        <div class="form-group">
                                            <textarea class="form-control" rows="3" placeholder="Descrição de como ser executado" id="memorial-executivo-servico-composicao-orcamento"></textarea>
                                        </div>



                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <h6 class="card-subtitle"><label>Código Auxiliar</label></h6>
                                                    <input type="text" id="codigo-auxiliar-servico-composicao-orcamento" class="form-control" placeholder="Digite o código auxiliar" required>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="codigo_servico_alteracao" id="codigo-servico-composicao-orcamento-alteracao">


                                        <div class="form-actions">
                                            <div class="text-right">
                                                <button class="btn btn-info" id="editar-servico-composicao-orcamento" name="botao_cadastrar_servico">Editar</button>
                                                <button type="reset" id="limpar-servicos" class="btn btn-dark">Limpar</button>
                                            </div>
                                        </div>


                                        <div class="alert alert-success mt-3" role="alert" id="exibi-mensagem-servico-composicao-orcamento-alterado">
                                            <span id="corpo-mensagem-servico-composicao-orcamento-alterado"></span>
                                        </div>

                                        <div class="alert alert-danger mt-3" role="alert" id="exibi-mensagem-erro-servico-composicao-orcamento-alterado">
                                            <span id="corpo-mensagem-erro-servico-composicao-orcamento-alterado"></span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="container-fluid" id="informacoes-composicoes">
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
                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-codigo-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-descricao-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                                            <div class="row">
                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-sigla-um-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-6 col-sm-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" id="exibicao-um-servico-composicao-orcamento">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h4><b>Composição</b></h4>
                                                            <p> </p>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="card">
                                                                        <div class="table-responsive">
                                                                            <table class="table" id="tabela-registros-composicao-orcamento">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th scope="col" class="" style="width:5%;">Codigo</th>
                                                                                        <th scope="col" class="" style="width:20%;">Descrição</th>
                                                                                        <th scope="col" class="" style="width:10%;">Unidade</th>
                                                                                        <th scope="col" class="" style="width:10%;">Quantidade</th>
                                                                                        <th scope="col" class="" style="width:20%;">Preço Unitario (R$)</th>
                                                                                        <th scope="col" class="" style="width:20%;">Valor Total</th>
                                                                                        <!-- <th scope="col" class="" style="width:5%;">Opções</th> -->
                                                                                        <!-- <th scope="col" class="col-1 col-md-1 col-sm-1">Opção</th> -->
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody id="registros-composicoes-orcamento">


                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                        <style>
                                                                            /* --- MOBILE --- */
                                                                            @media (max-width: 767px) {
                                                                                .botoes-composicao {
                                                                                    width: 100%;
                                                                                    margin-top: 10px;
                                                                                    display: flex;
                                                                                    flex-direction: column !important;
                                                                                    /* força um embaixo do outro */
                                                                                    align-items: center;
                                                                                    justify-content: center;
                                                                                }

                                                                                .botoes-composicao .btn {
                                                                                    width: 80%;
                                                                                    /* aumenta largura */
                                                                                    margin: 6px 0;
                                                                                    /* espaço entre eles */
                                                                                    text-align: center;
                                                                                }
                                                                            }

                                                                            /* --- DESKTOP --- */
                                                                            @media (min-width: 768px) {
                                                                                .botoes-composicao {
                                                                                    /* display: flex;
        flex-direction: row !important; 
        justify-content: flex-end;
        align-items: center; */

                                                                                    flex-wrap: nowrap !important;
                                                                                }

                                                                                .botoes-composicao .btn {
                                                                                    width: auto;
                                                                                    /* largura normal */
                                                                                    margin: 0 4px;
                                                                                    /* espaçamento lateral */
                                                                                }
                                                                            }
                                                                        </style>

                                                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                                                            <div class="row">
                                                                                <div class="col-md-10">
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-registros-composicao-orcamento"></h4>
                                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-composicao-orcamento"></h4>
                                                                                </div>
                                                                                <div class="col-md-2 botoes-composicao d-flex justify-content-md-end flex-wrap">
                                                                                    <button type="button" class="btn btn-info me-2"
                                                                                        id="adicionar-linhas-colunas-insumos-composicao-orcamento">
                                                                                        Insumo
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-info"
                                                                                        id="adicionar-linhas-colunas-servico-composicao-orcamento">
                                                                                        Serviço
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                        <!-- <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-orcamento-composicao-inserido">
                                                                            <span id="corpo-mensagem-insumo-orcamento-composicao-inserido"></span>
                                                                        </div> -->

                                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-busca-composicoes">
                                                                            <span id="corpo-mensagem-erro-busca-composicoes"></span>
                                                                        </div>

                                                                        <!-- detalhes-precos -->

                                                                        <!-- <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-orcamento-alterado">
                                                                            <span id="corpo-mensagem-composicao-orcamento-alterado"></span>
                                                                        </div>

                                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-composicao-orcamento-alterada">
                                                                            <span id="corpo-mensagem-falha-composicao-orcamento-alterada"></span>
                                                                        </div> -->

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="informacoes-insumo-composicao-orcamento">
                                                                <h6 class="card-subtitle">Insumo</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Codigo insumo preenchido" id="codigo-insumo-preenchido-composicao-orcamento" name="codigo_insumo_preenchido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descricão insumo" id="nome-insumo-composicao-orcamento" name="nome_insumo_composicao" require>
                                                                                <i class="lupa" id="busca-insumo-composicao-orcamento-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <?php //require("modals/Modal_Detalhes_Composicao.php"); 
                                                                ?>



                                                                <h6 class="card-subtitle">Unidade de Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Sigla unidade de medida insumo" disabled id="sigla-um-insumo-composicao-orcamento" name="sigla_um_insumo_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida insumo" disabled id="descricao-um-insumo-composicao-orcamento" name="descricao_um_insumo_composicao" require>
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

                                                                                <input type="text" class="form-control" placeholder="Quantidade de insumos" id="quantidade-insumos-composicao-orcamento" name="quantidade_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Preco Unitario</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Preço unitario insumos" id="pu-insumos-composicao-orcamento" name="pu_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Data Preço</h6>
                                                                                <input type="date" class="form-control" placeholder="Data preço insumos" id="dp-insumos-composicao-orcamento" name="dt_insumos_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_composicao_insumo_orcamento_alterar" id="codigo-composicao-insumo-orcamento-alterar">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                                                <button type="button" class="btn btn-info" name="cadastrar_composicoes_insumo_servico_orcamento" id="gravar-composicoes-insumo-orcamento">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_insumo" id="limpar-composioes-insumo-orcamento">Limpar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-orcamento-composicao-inserido">
                                                                <span id="corpo-mensagem-insumo-orcamento-composicao-inserido"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-insumo-orcamento-composicao-inserir">
                                                                <span id="corpo-mensagem-erro-insumo-orcamento-composicao-inserir"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-orcamento-composicao-alterado">
                                                                <span id="corpo-mensagem-insumo-orcamento-composicao-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-insumo-orcamento-composicao-alterado">
                                                                <span id="corpo-mensagem-erro-insumo-orcamento-composicao-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-insumo-orcamento-nao-localizado">
                                                                <span id="corpo-mensagem-erro-insumo-orcamento-nao-localizado"></span>
                                                            </div>

                                                            <div class="alert alert-info" role="alert" id="exibi-mensagem-erro-excluir-registro-orcamento-composicao">
                                                                <span id="corpo-mensagem-erro-excluir-registro-orcamento-composicao"></span>
                                                            </div>


                                                            <div id="informacoes-servico-composicao-orcamento">

                                                                <h6 class="card-subtitle">Serviço</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Código serviço" id="codigo-servico-preenchido-composicao-orcamento" name="codigo_servico_preechido_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição serviço" id="nome-servico-composicao-orcamento" name="nome_servico_composicao" require>
                                                                                <i class="lupa" id="busca-servico-composicao-orcamento-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Unidade Medida</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Unidade de medida serviço" disabled id="sigla-um-servico-composicao-orcamento" name="sigla_um_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-6 col-6 col-sm-6">
                                                                        <div class="form-group">
                                                                            <div class="search-lupa">
                                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida serviço" disabled id="descricao-um-servico-composicao-orcamento" name="descricao-um-servico-composicao" require>
                                                                                <i class="lupa" id="busca-um-servico-composicao-orcamento-rapido" data-feather="search"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="card-subtitle">Quantidade</h6>
                                                                <div class="row">



                                                                    <div class="col-md-6 col-6 col-sm-6">

                                                                        <div class="form-group">

                                                                            <div>

                                                                                <input type="text" class="form-control" placeholder="Quantidade serviços" id="quantidade-servico-composicao-orcamento" name="quantidade_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>



                                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                                        <div class="form-group">
                                                                            <div class="">
                                                                                <h6 class="card-subtitle">Preço Unitario</h6>
                                                                                <input type="text" class="form-control" placeholder="Preço unitario serviço" disabled id="pu-servico-composicao-orcamento" name="pu_servico_composicao" require>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="codigo_servico_composicao_alterar" id="codigo-servico-composicao-orcamento-alterar">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="container-fluid mt-3">
                                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                            <div class="text-right mt-2">
                                                                                <!-- <button type="button" class="btn btn-info" name="inserir-detalhes-preco" id="inserir-composicoes-servico">Incluir</button> -->
                                                                                <!-- <button type="button" class="btn btn-info" name="cadastrar-detalhes-preco" id="gravar-composicoes-servico">Gravar</button> -->
                                                                                <button type="button" class="btn btn-info" name="cadastrar_composicoes_servico_orcamento" id="gravar-composicoes-servico-orcamento">Gravar</button>
                                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_servico" id="limpar-composicoes-servico-orcamento">Limpar</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-orcamento-composicao-inserido">
                                                                <span id="corpo-mensagem-servico-orcamento-composicao-inserido"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-servico-orcamento-composicao-inserir">
                                                                <span id="corpo-mensagem-erro-servico-orcamento-composicao-inserir"></span>
                                                            </div>

                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-orcamento-composicao-alterado">
                                                                <span id="corpo-mensagem-servico-orcamento-composicao-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-servico-orcamento-composicao-alterado">
                                                                <span id="corpo-mensagem-erro-servico-orcamento-composicao-alterado"></span>
                                                            </div>

                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-servico-orcamento-nao-localizado">
                                                                <span id="corpo-mensagem-erro-servico-orcamento-nao-localizado"></span>
                                                            </div>

                                                            <!-- mensagem para preencher campo -->
                                                            <div class="alert alert-primary" role="alert" id="exibi-mensagem-preencher-campo-preco">
                                                                <span id="corpo-mensagem-preencher-campo-preco"></span>
                                                            </div>
                                                            <!-- fim mensagem para preencher campo -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <?php require("Modal_Busca_Servicos_Composicao_Orcamento.php"); ?>
            <?php require("Modal_Busca_Insumos_Composisao_Orcamento.php"); ?>
            <?php require("Modal_Tabelas_Composicao_Orcamento.php"); ?>
            <?php require("Modal_Grupos_Composicao_Orcamento.php"); ?>
            <?php require("Modal_Unidade_Medida_Composicao_Orcamento.php"); ?>
            <?php require("Modal_Unidade_Medida_Composicao_Servico_Orcamento.php"); ?>
            <?php require("Modal_Confirmacao_Exclui_Insumo_Composicao_Orcamento.php"); ?>
            <?php require("Modal_Confirmacao_Exclui_Servico_Composicao_Orcamento.php"); ?>
        </div>
    </div>
</div>