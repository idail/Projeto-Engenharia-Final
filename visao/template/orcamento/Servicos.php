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

                        <?php require("modal/Modal_Busca_Tabelas_Servicos_Reserva.php"); ?>

                        <h6 class="card-subtitle">Tabela</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Número Tabela" id="numero-tabela-servicos-reserva" name="numero_tabela_servicos" require>
                                        <i class="lupa" id="exibe-modal-tabela-servicos-reserva" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome da tabela" id="nome-tabela-servicos-reserva" name="nome_tabela_servicos" require>
                                        <!-- <i class="icon-plus" id="modal-cadastrar-tabela"></i> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Descrição</h6>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Areia, cimento, etc;" id="descricao-servicos-reserva" require>
                        </div>


                        <h6 class="card-subtitle">Complemento</h6>
                        <div class="form-group">
                            <input type="text" class="form-control" id="complemento-servicos-reserva" placeholder="informações da obra" require>
                        </div>

                        <h6 class="card-subtitle">Sinônimo</h6>
                        <div class="form-group">
                            <input type="text" class="form-control" id="sinonimo-servicos-reserva" placeholder="informações da obra sinônimo" require>
                        </div>

                        <?php require("modal/Modal_Busca_Grupos_Servicos_Reserva.php"); ?>

                        <?php require("modal/Modal_Add_Grupos_Servicos_Reserva.php"); ?>

                       <h6 class="card-subtitle">Grupos</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="number" class="form-control" placeholder="Número" require id="numero-grupo-servicos-reserva">
                                        <i class="lupa" id="exibe-modal-grupos-servicos-reserva" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-servicos-reserva">
                                        <i class="icon-plus" id="modal-cadastrar-grupos-servicos-reserva"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php require("modal/Modal_Busca_Unidade_Medida_Servicos_Reserva_Orcamento.php"); ?>

                        <?php require("modal/Modal_Add_Unidade_Medida_Servicos_Reserva_Orcamento.php"); ?>

                        <h6 class="card-subtitle">Unidade de Medida</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Unidade de Medida" id="sigla-unidade-medida-cadastrar-servicos-reserva" name="sigla_unidade_medida_servicos" require>
                                        <i class="lupa" id="exibe-modal-umedida-servicos-reserva" data-feather="search" name="exibe-modal-unidade-medida-servicos-reserva"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Descrição da Unidade de Medida" id="descricao-unidade-medida-cadastrar-servicos-reserva" require>
                                        <i class="icon-plus" id="modal-cadastrar-umedida-servicos-reserva"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Descritivo do Serviço</h6>
                        <div class="form-group">
                            <textarea class="form-control" rows="3" placeholder="Descrição de analise do serviço" id="descritivo-servicos-reserva"></textarea>
                        </div>


                        <h6 class="card-subtitle">Memorial executivo do Serviço</h6>
                        <div class="form-group">
                            <textarea class="form-control" rows="3" placeholder="Descrição de como ser executado" id="memorial-executivo-servicos-reserva"></textarea>
                        </div>



                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <h6 class="card-subtitle"><label>Código Auxiliar</label></h6>
                                    <input type="text" id="codigo-auxiliar-servicos-reserva" class="form-control" placeholder="Digite o código auxiliar" required>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="codigo_servico_alteracao" id="codigo-servico-alteracao">


                        <div class="form-actions">
                            <div class="text-right">
                                <button class="btn btn-info" id="cadastrar-servicos-reserva" name="botao_cadastrar_servico">Cadastrar</button>
                                <button type="reset" id="limpar-servicos-reserva" class="btn btn-dark">Limpar</button>
                            </div>
                        </div>

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-quando-inserido-reserva">
                            <span id="corpo-mensagem-servicos-reserva-inserido"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-quando-alterado">
                            <span id="corpo-mensagem-servicos-reserva-alterado"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-servico-reserva">
                            <span id="corpo-mensagem-erro-ao-inserir-servico-reserva"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-alterar-servico-reserva">
                            <span id="corpo-mensagem-erro-ao-alterar-servico-reserva"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-ao-buscar-servico-reserva">
                            <span id="corpo-mensagem-erro-ao-alterar-ao-buscar-servico-reserva"></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require("modal/Modal_Busca_Servico_Especifico_Reserva_Orcamento.php"); ?>
<div class="container-fluid" id="informacoes-composicoes-reserva">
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

                                        <!-- <li class="nav-item">
                                            <a href="#profile-b2" data-toggle="tab" aria-expanded="true" class="nav-link">
                                                <i class="mdi mdi-account-circle d-lg-none d-block mr-1"></i>
                                                <span class="d-none d-lg-block">Detalhes</span>
                                            </a>
                                        </li> -->
                                    </ul>

                                    <div class="tab-content">
                                        <h4 class="card-title mb-5"><b>Serviços</b></h4>
                                        <div class="tab-pane show active" id="home-b2">

                                            <h6 class="card-subtitle mb-3"><b>Tabela:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servicos-reserva" value="1">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servicos-reserva">
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-codigo-servicos-reserva">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-descricao-servicos-reserva">
                                                    </div>
                                                </div>
                                            </div>

                                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                                            <div class="row">
                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-sigla-um-servicos-reserva">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 col-3 col-sm-3">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" id="exibicao-um-servicos-reserva">
                                                    </div>
                                                </div>
                                            </div>

                                            <h4><b>Composição</b></h4>
                                            <p> </p>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card">
                                                        <div class="table-responsive">
                                                            <table class="table" id="tabela-registros-composicao-reserva">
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
                                                                <tbody id="registros-composicoes-reserva">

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

                                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                                            <div class="row">
                                                                <div class="col-md-10">
                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-registros-composicao-reserva"></h4>
                                                                    <h4 class="card-title-modificado" style="margin-top:5px;" id="total-composicao-reserva"></h4>
                                                                </div>
                                                                <div class="col-md-1">
                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-insumos-composicao-reserva">Insumo</button>

                                                                </div>
                                                                <div class="col-md-1">
                                                                    <button type="button" class="btn btn-info" name="adicionar-linhas-colunas-tabela-detalhes" id="adicionar-linhas-colunas-servico-composicao-reserva">Serviço</button>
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






                                                        <!-- detalhes-precos -->

                                                        <!-- mensagem ao efetuar a exclusao de precos e detalhes -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-inserida-reserva">
                                                            <span id="corpo-mensagem-composicao-inserida-reserva"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-excluida-reserva">
                                                            <span id="corpo-mensagem-composicao-excluida-reserva"></span>
                                                        </div>

                                                        <!-- mensagem com falha ao excluir precos e detalhes -->
                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-composicao-reserva">
                                                            <span id="corpo-mensagem-falha-ao-excluir-composicao-reserva"></span>
                                                        </div>
                                                        <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                                        <!-- mensagem ao efetuar o registro de preços -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-alterada-reserva">
                                                            <span id="corpo-mensagem-composicao-alterada-reserva"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar o registro de preços -->

                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-composicao-alterada-reserva">
                                                            <span id="corpo-mensagem-falha-composicao-alterada-reserva"></span>
                                                        </div>

                                                        <!-- mensagem ao efetuar a alteração de detalhes e preços -->
                                                        <div class="alert alert-success" role="alert" id="exibi-mensagem-falha-inserir-composicao-reserva">
                                                            <span id="corpo-mensagem-falha-inserir-composicao-reserva"></span>
                                                        </div>
                                                        <!-- fim mensagem ao efetuar a alteração de detalhes e preços -->

                                                        <!-- mensagem com falha ao registrar preços -->
                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-composicao-reserva">
                                                            <span id="corpo-mensagem-falha-ao-buscar-composicao-reserva"></span>
                                                        </div>
                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva">
                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-composicao-reserva"></span>
                                                        </div>

                                                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva">
                                                            <span id="corpo-mensagem-falha-ao-buscar-insumo-servico-para-alteracao-composicao-reserva"></span>
                                                        </div>

                                                        <!-- mensagem com falha ao registrar preços -->
                                                        <!-- <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-inserir-detalhes-precos">
                                                            <span id="corpo-mensagem-falha-ao-inserir-detalhes-precos"></span>
                                                        </div> -->
                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                        <!-- mensagem com falha ao registrar preços -->
                                                        <!-- <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-detalhes-precos">
                                                            <span id="corpo-mensagem-falha-ao-buscar-detalhes-precos"></span>
                                                        </div> -->
                                                        <!-- fim mensagem com falha ao registrar preços -->

                                                    </div>
                                                </div>
                                            </div>

                                            <div id="informacoes-insumo-servico-reserva">
                                                <h6 class="card-subtitle">Insumo</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Codigo insumo preenchido" id="codigo-insumo-preenchido-composicao-reserva" name="codigo_insumo_preenchido_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php require("modal/Modal_Busca_Insumos_Composicao_Servico_Reserva_Orcamento.php"); ?>

                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descricão insumo" id="nome-insumo-composicao-reserva" name="nome_insumo_composicao" require>
                                                                <i class="lupa" id="busca-insumo-composicao-rapido-reserva" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                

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

                                                                <input type="text" class="form-control" placeholder="Sigla unidade de medida insumo" disabled id="sigla-um-insumo-composicao-reserva" name="sigla_um_insumo_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="">
                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida insumo" disabled id="descricao-um-insumo-composicao-reserva" name="descricao_um_insumo_composicao" require>
                                                                <!-- <i class="lupa" id="exibe-modal-tabela-servicos-reserva" data-feather="search"></i> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle">Quantidade</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Quantidade de insumos" id="quantidade-insumos-composicao-reserva" name="quantidade_insumos_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle">Preco Unitario</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Preço unitario insumos" id="pu-insumos-composicao-reserva" name="pu_insumos_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                        <div class="form-group">
                                                            <div class="">
                                                                <h6 class="card-subtitle">Data Preço</h6>
                                                                <input type="date" class="form-control" placeholder="Data preço insumos" id="dp-insumos-composicao-reserva" name="dt_insumos_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="codigo_composicao_insumo_alterar" id="codigo-composicao-insumo-alterar-reserva">

                                                </div>

                                                <div class="row">
                                                    <div class="container-fluid mt-3">
                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                            <div class="text-right mt-2">
                                                                <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                                <button type="button" class="btn btn-info" name="cadastrar_composicoes_insumo" id="gravar-composicoes-insumo-reserva">Gravar</button>
                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_insumo" id="limpar-campos-cadastro-insumo-composicao-reserva">Limpar</button>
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
                                                                <i class="lupa" id="exibe-modal-tabela-servicos-reserva" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->

                                            </div>

                                            <div id="informacoes-servico-reserva">

                                                <h6 class="card-subtitle">Serviço</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Código serviço" id="codigo-servico-preenchido-composicao-reserva" name="codigo_servico_preechido_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php require("modal/Modal_Busca_Servico_Composicao_Reserva_Orcamento.php"); ?>

                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descrição serviço" id="nome-servico-composicao-reserva" name="nome_servico_composicao" require>
                                                                <i class="lupa" id="busca-servico-composicao-rapido-reserva" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <?php require("modal/Modal_Busca_Unidade_Medida_Servico_Reserva.php"); ?>

                                                <h6 class="card-subtitle">Unidade Medida</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Unidade de medida serviço" disabled id="sigla-um-servico-composicao-reserva" name="sigla_um_servico_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida serviço" disabled id="descricao-um-servico-composicao-reserva" name="descricao-um-servico-composicao" require>
                                                                <i class="lupa" id="busca-um-servico-composicao-rapido-reserva" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle">Quantidade</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Quantidade serviços" id="quantidade-servico-composicao-reserva" name="quantidade_servico_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                        <div class="form-group">
                                                            <div class="">
                                                                <h6 class="card-subtitle">Preço Unitario</h6>
                                                                <input type="text" class="form-control" placeholder="Preço unitario serviço" disabled id="pu-servico-composicao-reserva" name="pu_servico_composicao" require>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="codigo_servico_composicao_alterar" id="codigo-servico-composicao-alterar-reserva">

                                                </div>

                                                <div class="row">
                                                    <div class="container-fluid mt-3">
                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                            <div class="text-right mt-2">
                                                                <!-- <button type="button" class="btn btn-info" name="inserir-detalhes-preco" id="inserir-composicoes-servico">Incluir</button> -->
                                                                <!-- <button type="button" class="btn btn-info" name="cadastrar-detalhes-preco" id="gravar-composicoes-servico">Gravar</button> -->
                                                                <button type="button" class="btn btn-info" name="cadastrar_composicoes_servico" id="gravar-composicoes-servico-reserva">Gravar</button>
                                                                <button type="button" class="btn btn-info" name="limpar_composicoes_servico" id="limpar-campos-cadastro-servico-composicao-reserva">Limpar</button>
                                                            </div>
                                                        </div>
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