<style>
    .lupa_localiza_obra {
        /* display: flex;
        align-items: center;
        justify-content: center; */
        width: 3%;
        height: 100%;
        margin-right: 1%;
        /* Ajuste conforme necessário */
    }

    .lupa_localiza_unidade_construtiva {
        /* display: flex;
        align-items: center;
        justify-content: center; */
        width: 3%;
        height: 100%;
        margin-right: 1%;
        /* Ajuste conforme necessário */
    }

    .lupa-descricao-obra {
        width: 8%;
        height: 100%;
        margin-right: 1%;
        /* font-size: 20% !important; */
        margin-left: -3%;
    }

    .modal-dialog {
        max-height: 95vh;
        /* Limita a altura da modal */
        display: flex;
        flex-direction: column;
    }

    .modal-content {
        max-height: 95vh;
        overflow: hidden;
    }

    .modal-body {
        overflow-y: auto;
        max-height: 85vh;
        /* Define uma altura fixa para a área do conteúdo */
    }

    .tabela_orcamentos_planilha_obra {
        max-height: 40vh;
        /* Define um limite de altura para a tabela */
        overflow-y: auto;
        /* Adiciona rolagem vertical na tabela */
    }

    .lupa_localiza_obra {
        cursor: pointer;
        height: 100%;
        margin-left: 0px;
        /* faz a lupa entrar no input como o de baixo */
    }
</style>

<!-- Modal para EXIBIR Unidades de Medidas de Insumos -->
<div id="modal-planilha-obra" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Planilha de Orçamentos</h4>
                <!-- Usando um atributo personalizado para fechar a modal -->
                <!-- <button type="button" class="close" data-close-modal="true" aria-hidden="true">×</button> -->
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">

                <?php require("Modal_Obra_Planilha_Obra.php"); ?>
                <?php require("Modal_Unidade_Construtiva_Planilha_Obra.php"); ?>

                <div class="container-fluid">
                    <!-- ============================================================== -->
                    <!-- Inicio da página gerenciamento de orçamentos -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <!-- <h4 class="card-title">Planilha de Orçamentos</h4><br> -->
                                    <h4 class="card-title">Informações da consulta</h4>
                                    <hr>
                                    <form class="mt-4" id="formulario-cadastro-insumos">

                                        <h6 class="card-subtitle">Obra</h6>
                                        <div class="row">
                                            <!-- Campo pequeno para código -->
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" name="codigo_obra_localizada_planilha_obra"
                                                        class="form-control"
                                                        id="codigo-obra-localizada-planilha-obra"
                                                        required />
                                                </div>
                                            </div>

                                            <!-- Campo grande para nome + lupa ocupando toda largura -->
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa d-flex align-items-center w-100">
                                                        <input type="text"
                                                            class="form-control"
                                                            id="obra-localizada-planilha-obra"
                                                            name="obra_localizada_planilha_obra"
                                                            required
                                                            style="height: 40px; margin-right: 10px; width: 100%;" />
                                                        <i class="lupa_localiza_obra"
                                                            id="exibe-modal-localiza-obra-planilha-obra"
                                                            data-feather="search"
                                                            name="exibe_modal_obra"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <h6 class="card-subtitle">Unidade Construtiva</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="">
                                                        <input type="text" name="codigo_unidade_construtiva_planilha_obra" class="form-control" id="codigo-unidade-construtiva-planilha-obra" require />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="search-lupa d-flex align-items-center w-100">

                                                        <input type="text" name="nome_unidade_construtiva_planilha_obra" class="form-control" id="nome-unidade-construtiva-planilha-obra" require style="height: 40px; margin-right: 10px; width: 100%;" />
                                                        <i class="lupa_localiza_unidade_construtiva" id="exibe-modal-localiza-unidade-construtiva" data-feather="search" name="exibe_modal_localiza_unidade_construtiva"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descrição</h6>
                                        <div class="row">
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <div class="">
                                                        <input type="text" name="numero_repeticao_unidade_construtiva" class="form-control" id="numero-repeticao-unidade-construtiva" require />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="container-fluid mt-3">
                                                <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                    <div class="text-right mt-2">

                                                        <button type="button" class="btn btn-info" name="inserir_nivel_orcamento" id="buscar-orcamentos-planilha-obra">Buscar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-busca-campo-vazio-planilha-obra-orcamento">
                                            <span id="corpo-mensagem-falha-falha-busca-campo-vazio-planilha-obra-orcamento"></span>
                                        </div>

                                        <!-- <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-buscar-unidade-construtiva-obra-planilha-obra">
                                            <span id="corpo-mensagem-falha-buscar-unidade-construtiva-obra"></span>
                                        </div> -->


                                    </form>

                                    <h4 class="card-title">Itens do orçamento</h4>


                                    <div class="tab-content">
                                        <!-- <h4 class="card-title mb-5"><b>Serviços</b></h4> -->
                                        <div class="tab-pane show active" id="home-b2">

                                            <!-- <h4><b>Composição</b></h4> -->
                                            <p> </p>



                                            <div class="row justify-content-center align-items-center" style="margin-bottom: 20px;">
                                                <!-- Botões ajustados -->
                                                <div class="col-auto d-flex align-items-center" style="width: auto;margin-top: -25px;">
                                                    <button type="button" class="btn btn-icon btn-outline-primary me-2" id="marcar-intervalo-registros-orcamentos-planilha-obra" title="Marcar intervalo de registros"
                                                        style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; margin-right: 10px;">
                                                        <i class="fa fa-list" aria-hidden="true"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-icon btn-outline-secondary me-2" id="desmarcar-registros-selecionados-orcamentos-planilha-obra" title="Desmarcar todos os registros"
                                                        style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; margin-right: 10px;">
                                                        <i class="fa fa-bars" aria-hidden="true"></i>
                                                    </button>
                                                </div>

                                                <!-- Input de texto -->
                                                <div class="col-md-10 d-flex justify-content-center align-items-center">
                                                    <div class="form-group d-flex align-items-center" style="width: 50%;">
                                                        <label style="margin-right: 5px;">Pesquisar</label>
                                                        <input type="text" name="valor_busca_planilha_obra" class="form-control" id="valor-busca-planilha-obra" placeholder="Informa oque deseja pesquisar" require style="height: 40px; margin-right: 10px; width: 100%;" />
                                                        <!-- <div class="search-lupa d-flex align-items-center w-100">
                                                            
                                                            <i class="lupa lupa-descricao-obra" id="busca-orcamento-planilha-obra" data-feather="search" name="busca_orcamento_planilha_obra"></i>
                                                        </div> -->
                                                    </div>
                                                </div>
                                            </div>





                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">
                                                        <div class="table-responsive tabela_orcamentos_planilha_obra">
                                                            <table class="table" id="tabela-registros-orcamentos">
                                                                <thead>
                                                                    <tr>
                                                                        <!-- <th scope="col" style="width:5%;">Inf</th> -->
                                                                        <th scope="col" style="width:1%;"></th>
                                                                        <th scope="col" style="width:9%;">Nível</th>
                                                                        <th scope="col" style="width:10%;">Referência</th>
                                                                        <th scope="col" style="width:10%;">Descrição</th>
                                                                        <th scope="col" style="width:20%;">Quantidade orçada</th>
                                                                        <th scope="col" style="width:20%;">Unidade</th>
                                                                        <!-- <th scope="col" style="width:10%;">Unidade</th>
                                                                        <th scope="col" style="width:20%;">Preço Unitário</th>
                                                                        <th scope="col" style="width:20%;">Preço total</th>
                                                                        <th scope="col" style="width:20%;">Opções</th> -->
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="registros-orcamentos-planilha-obra">
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="container-fluid mt-3">
                                                        <div class="form-actions mt-4">


                                                            <div class="container-fluid mt-3">
                                                                <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                                    <div class="text-right mt-2">

                                                                        <button type="button" class="btn btn-info" name="inserir_nivel_orcamento" id="copiar-orcamentos-planilha-obra">Copiar</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-busca-orcamento-planilha-obra">
                                                        <span id="corpo-mensagem-falha-falha-busca-orcamento-planilha-obra"></span>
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


            </div>


        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->