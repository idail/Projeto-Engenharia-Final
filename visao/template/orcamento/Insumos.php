<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Inicio da página cadastro de insumos -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações Gerais</h4>
                    <div class="mt-4" id="formulario-cadastro-insumos-reserva">

                        <?php require("modal/Modal_Busca_Tabelas_Insumos_Reserva.php"); ?>

                        <?php require("modal/Modal_Add_Tabelas_Reserva.php"); ?>
                        <h6 class="card-subtitle">Tabela</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="numero_tb" class="form-control" placeholder="Número Tabela" id="numero-tb-insumo-reserva" require />
                                        <i class="lupa" id="exibe-modal-tabela-reserva" data-feather="search" name="exibe_modal_tabela"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_tabela" class="form-control" placeholder="Nome da tabela" id="descricao-tb-insumo-reserva" require>
                                        <i class="icon-plus" id="modal-cadastrar-tabela-reserva"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Descrição</h6>
                        <div class="form-group">
                            <input type="text" name="descricao_insumo" class="form-control" placeholder="Areia, Cimento, etc;" id="descricao-insumo-reserva" require>
                        </div>

                        <h6 class="card-subtitle">Sinônimo</h6>
                        <div class="form-group">
                            <input type="text" name="sinonimo_insumo" class="form-control" placeholder="Cimento Portland composto com pozolana" id="sinonimo-insumo-reserva" require>
                        </div>


                        <?php require("modal/Modal_Busca_Grupos_Insumos_Reserva.php"); ?>

                        <?php require("modal/Modal_Add_Grupos_Insumos_Reserva.php"); ?>
                        
                        <h6 class="card-subtitle">Grupos</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="numero_grupo_insumo" class="form-control" placeholder="Número Grupo" id="numero-grupo-insumo-reserva" require>
                                        <i class="lupa" id="exibe-modal-grupos-reserva" data-feather="search" name="exibe_modal_grupoinsumo"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_grupo_insumo" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-insumo-reserva" require>
                                        <i class="icon-plus" id="modal-cadastrar-grupos-reserva" name="modal_cadastrar_grupos"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php require("modal/Modal_Busca_Unidade_Medida_Insumos_Reserva_Orcamento.php"); ?>

                        <?php require("modal/Modal_Add_Unidade_Medida_Insumos_Reserva.php"); ?>
                        
                        <h6 class="card-subtitle">Unidade de Medida</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Unidade de Medida" id="sigla-um-reserva" name="sigla_um" require>
                                        <i class="lupa" id="exibe-modal-umedida-reserva" data-feather="search" name="exibe_modal_unidademedida"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Descrição da Unidade de Medida" id="descricao-um-reserva" name="descricao_um" require>
                                        <i class="icon-plus" id="modal-cadastrar-umedida-reserva" name="modal_cadastrar_umedida"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Preço</h6>
                        <div class="row mb-4">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Preço" id="preco-insumo-reserva" name="preco_insumo" require>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Tipo de Insumo</h6>
                        <div class="row mb-4">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <select class="form-control" name="tipo_do_insumo" id="tipo-do-insumo-reserva">
                                        <option value="selecione">Selecione</option>
                                        <option value="mao_de_obra">Mão de Obra</option>
                                        <option value="material">Material</option>
                                        <option value="equipamento_de_obra">Equipamento de Obra</option>
                                        <option value="verba">Verba</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <h6 class="card-subtitle">Código</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Código do Insumo" id="codigo-insumo-formulario-reserva" name="codigo_insumo_formulario" require>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="codigo-insumo-alteracao" id="codigo-insumo-alteracao">

                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="botao-cadastrar-reserva" name="botao_cadastrar">Cadastrar</button>
                                <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-insumo-reserva" name="limpar_formulario_cadastro_insumo">Limpar</button>
                            </div>
                        </div>
                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-quando-inserido-reserva">
                            <span id="mensagem-insumo-inserido-reserva"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-quando-alterado-reserva">
                            <span id="mensagem-insumo-alterado-reserva"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-insumo-reserva">
                            <span id="mensagem-erro-ao-inserir-insumo-reserva"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-buscar-insumo-alteracao-reserva">
                            <span id="mensagem-erro-buscar-insumo-alteracao-reserva"></span>
                        </div>

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <!-- <div class="alert alert-success" role="alert" id="exibi-mensagem-insumo-validar-campos">
                            <span id="corpo-mensagem-valida-campos"></span>
                        </div> -->
                        <!-- fim mensagem ao efetuar o registro do insumo -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- campos de precos de detalhes -->

    <div class="container-fluid" id="informacoes-preco-detalhes-reserva">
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
                                                    <span class="d-none d-lg-block">Detalhes de insumos</span>
                                                </a>
                                            </li>

                                            <!-- <li class="nav-item">
                                            <a href="#profile-b2" data-toggle="tab" aria-expanded="true" class="nav-link">
                                                <i class="mdi mdi-account-circle d-lg-none d-block mr-1"></i>
                                                <span class="d-none d-lg-block">Detalhes</span>
                                            </a>
                                        </li> -->
                                        </ul>

                                        <div class="tab-content">
                                            <h4 class="card-title mb-5"><b>Insumos</b></h4>
                                            <div class="tab-pane show active" id="home-b2">

                                                <h6 class="card-subtitle mb-3"><b>Tabela:</b></h6>
                                                <div class="row">
                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-numero-tabela-precos-reserva" value="1">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-nome-tabela-precos-reserva">
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle mb-3"><b>Material de Consumo:</b></h6>
                                                <div class="row">
                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-codigo-formulario-precos-reserva">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-nome-insumo-precos-reserva">
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                                <div class="row">
                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-sigla-um-precos-reserva">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 col-3 col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" id="exibicao-um-precos-reserva">
                                                        </div>
                                                    </div>
                                                </div>

                                                <h4><b>Preços</b></h4>
                                                <p> </p>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="card">
                                                            <div class="table-responsive">
                                                                <table class="table" id="tabela-detalhes-precos-reserva">
                                                                    <thead>
                                                                        <tr>
                                                                            <th scope="col" class="" style="width:5%;">Codigo</th>
                                                                            <th scope="col" class="" style="width:29%;">Descrição</th>
                                                                            <th scope="col" class="" style="width:25%;">Memorial Descritivo</th>
                                                                            <th scope="col" class="" style="width:15%;">Preço Unitario (R$)</th>
                                                                            <th scope="col" class="" style="width:10%;">Data Preço</th>
                                                                            <!-- <th scope="col" class="col-1 col-md-1 col-sm-1">Opção</th> -->
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="registros-detalhes-precos-reserva">

                                                                        <!-- SEMPRE E SO DESCOMENTAR ESSA PARTE DO CODIGO HTML SEU CODIGO 546. -->
                                                                        <!-- <tr>
                                                                        <th scope="row">1</th>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td>
                                                                        <td><input type="text" id="preco-unitario" name=campo-preco-unitario placeholder="50,00"></td>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td>
                                                                    </tr> -->

                                                                        <!-- SEMPRE E SO DESCOMENTAR ESSA PARTE DO CODIGO HTML SEU CODIGO 546. -->

                                                                        <!-- <tr>
                                                                        <th scope="row">2</th>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th scope="row">3</th>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td>
                                                                        <td>Cell</td> -->
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div class="container-fluid-edit mt-3" style="background-color:#084d6e;">

                                                                <div class="col-md-10">
                                                                    <h4 class="card-title-modificado" id="total-registros-detalhes-reserva"></h4>
                                                                </div>
                                                                <div class="#">
                                                                    <div class="text-right">
                                                                        <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-tabela-precos-detalhes-reserva">Adicionar</button>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <!-- <div class="container-fluid mt-3" style="background-color:darkgray;">
                                                            <div class="row">
                                                                <div class="col-md-11 col-11 col-sm-11">
                                                                    <h4 class="card-title" style="margin-top:5px;" id="total-registros-precos">Quantidade registros:</h4>
                                                                </div> -->
                                                            <!-- <div class="col-md-1 col-1 col-sm-1">
                                                                    <button type="button" class="btn waves-effect waves-light btn-secondary" id="mostrar-funcao-externa" style="padding: 6px 16px;">Chamar função externa</button>
                                                                </div> -->
                                                            <!-- </div>
                                                        </div> -->

                                                            <!-- <div class="container-fluid mt-3">
                                                            <div class="row">
                                                                <div class="col-md-12 col-12 col-sm-12">
                                                                    <div class="text-right mt-2">
                                                                        <button type="button" class="btn btn-info" name="inserir-detalhes-preco" id="inserir-detalhes-precos">Cadastrar</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> -->

                                                            <!-- detalhes-precos -->

                                                            <!-- mensagem ao efetuar a exclusao de precos e detalhes -->
                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-detalhe-preco-quando-excluido-reserva">
                                                                <span id="mensagem-detalhe-preco-excluido-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                                            <!-- mensagem com falha ao excluir precos e detalhes -->
                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-precos-detalhes-reserva">
                                                                <span id="corpo-mensagem-falha-ao-excluir-precos-detalhes-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                                            <!-- mensagem ao efetuar o registro de preços -->
                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-detalhe-preco-quando-inserido-reserva">
                                                                <span id="corpo-mensagem-detalhe-preco-inserido-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem ao efetuar o registro de preços -->

                                                            <!-- mensagem ao efetuar a alteração de detalhes e preços -->
                                                            <div class="alert alert-success" role="alert" id="exibi-mensagem-detalhe-preco-quando-alterado-reserva">
                                                                <span id="corpo-mensagem-detalhe-preco-alterado-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem ao efetuar a alteração de detalhes e preços -->

                                                            <!-- mensagem com falha ao registrar preços -->
                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-alterar-detalhes-precos-reserva">
                                                                <span id="corpo-mensagem-falha-ao-alterar-detalhes-precos-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem com falha ao registrar preços -->

                                                            <!-- mensagem com falha ao registrar preços -->
                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-inserir-detalhes-precos-reserva">
                                                                <span id="corpo-mensagem-falha-ao-inserir-detalhes-precos-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem com falha ao registrar preços -->

                                                            <!-- mensagem com falha ao registrar preços -->
                                                            <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-detalhes-precos-reserva">
                                                                <span id="corpo-mensagem-falha-ao-buscar-detalhes-precos-reserva"></span>
                                                            </div>
                                                            <!-- fim mensagem com falha ao registrar preços -->

                                                        </div>
                                                    </div>
                                                </div>







                                                <!-- mensagem para preencher campo -->
                                                <div class="alert alert-primary" role="alert" id="exibi-mensagem-preencher-campo-preco-reserva">
                                                    <span id="corpo-mensagem-preencher-campo-preco-reserva"></span>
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
    <!-- fim campos de precos de detalhes -->