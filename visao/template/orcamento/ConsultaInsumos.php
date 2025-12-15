<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Inicio da página consulta insumos -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações de Consulta</h4>
                    <form class="mt-4">
                        <?php require("modal/Modal_Busca_Tabelas_Insumos_Reserva.php"); ?>
                        
                        <h6 class="card-subtitle">Tabela</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Número Tabela" id="numero-tb-insumo-reserva" require>
                                        <i class="lupa" id="exibe-modal-tabela-reserva" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome da tabela" id="descricao-tb-insumo-reserva">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php require("modal/Modal_Busca_Grupos_Insumos_Reserva.php"); ?>
                        <h6 class="card-subtitle">Grupos de Insumos</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" class="form-control" placeholder="Número Grupo" id="numero-grupo-insumo-reserva">
                                        <i class="lupa" id="exibe-modal-grupos-reserva" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-insumo-reserva">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Descrição ou Sinônimo</h6>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Areia, Cimento, etc;" id="descricao-sinonimo-reserva">
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-6 col-sm-6">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>Tipo de Ordenação</h6>
                                    </label>
                                    <select class="form-control" id="campo-ordenacao-reserva">
                                        <option value="crescente">Crescente</option>
                                        <option value="decrescente">Decrescente</option>
                                        <!-- <option value="data">Data</option> -->
                                    </select>
                                </div>
                            </div>

                            <!-- <div class="col-md-2 col-2 col-sm-2" id="filtro-data-cadastro-insumo">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>Informe a data para filtro</h6>
                                    </label>
                                    <input type="date" class="form-control" id="data-cadastro">
                                </div>
                            </div> -->
                        </div>

                        <h6 class="card-subtitle">Código do Insumo</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Código do Insumo" id="codigo-insumo-auxiliar-reserva" name="codigo_insumo_auxiliar">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button" class="btn waves-effect waves-light btn-primary" id="filtrar-insumos-consulta-reserva">Pesquisar</button>
                                    <button type="reset" class="btn btn-dark">Limpar</button>
                                </div>
                            </div>
                        </div>

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-preencher-campo-vazio-busca-insumos-reserva">
                            <span id="corpo-mensagem-preencher-campo-vazio-busca-insumos-reserva"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->
                    </form>
                </div>

                <?php require("modal/Modal_Exclui_Insumos_Reserva.php"); ?>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-responsive-lg">
                        <thead>
                            <tr>
                                <th scope="col">Código Insumo</th>
                                <th scope="col">Código Tabela Insumo</th>
                                <th scope="col">Nome Tabela Insumo</th>
                                <th scope="col">Descrição Insumo</th>
                                <th scope="col">Grupo Insumo</th>
                                <th scope="col">Tipo Insumo</th>
                                <th scope="col">Sigla Unidade Medida Insumo</th>
                                <th scope="col">Descrição Unidade Medida</th>
                                <th scope="col" colspan="3" class="text-center">Opções</th>
                            </tr>
                        </thead>
                        <tbody id="registros-insumos-reserva">
                            <!-- <tr>
                                <th scope="row">1</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                            </tr> -->
                            <!-- <tr>
                                <th scope="row">2</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                            </tr> -->


                        </tbody>
                    </table>
                </div>

                <div class="alert alert-success" role="alert" id="insumo-excluido-reserva">
                    <span id="mensagem-insumo-excluido-reserva"></span>
                </div>

                <div class="alert alert-danger" role="alert" id="falha-excluir-insumo-reserva">
                    <span id="mensagem-falha-excluir-insumos-reserva"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Full width modal content -->
<div id="visualiza-informacoes-insumo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="fullWidthModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-full-width">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="fullWidthModalLabel">Insumo</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <!-- ============================================================== -->
                    <!-- Inicio da Modal Vizualizar Insumos -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Informações Gerais</h4>
                                    <form class="mt-4" id="formulario-cadastro-insumos">

                                        <h6 class="card-subtitle">Tabela</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="numero-tabela-insumos-visualizar-reserva" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" disabled id="nome-tabela-insumos-visualizar-reserva" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Descrição</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="descricao-insumo-visualizar-reserva" disabled>
                                        </div>

                                        <h6 class="card-subtitle">Sinônimo</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="sinonimo-insumo-visualizar-reserva" disabled>
                                        </div>

                                        <h6 class="card-subtitle">Grupos</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="numero-grupo-insumo-visualizar-reserva" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="nome-grupo-insumo-visualizar-reserva" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Unidade de Medida</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="sigla-um-visualizar-reserva" name="sigla-um-visualizar-reserva" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-10 col-6 col-sm-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="descricao-um-visualizar-reserva" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="card-subtitle">Código</h6>
                                        <div class="row">
                                            <div class="col-md-2 col-6 col-sm-6">

                                                <div class="form-group">
                                                    <input type="text" class="form-control" id="codigo-insumo-formulario-reserva" name="codigo-insumo-visualizar-reserva" disabled require>
                                                </div>
                                            </div>
                                        </div>


                                        <!-- Campos de Detalhes -->
                                        <div class="row">
                                            <div class="col-md-12 col-12 col-sm-12">
                                                <div class="card">
                                                    <div class="table-responsive">
                                                        <table class="table" id="tabela-preços-detalhes-reserva">
                                                            <thead>
                                                                <tr>
                                                                    <th>Código</th>
                                                                    <th>Descrição Detalhada</th>
                                                                    <th>Memorial Descritivo</th>
                                                                    <th>Preço Unitário</th>
                                                                    <th>Data do Preço</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="registro-precos-detalhes-reserva">

                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <div class="container-fluid mt-3">
                                                        <div class="row">
                                                            <div class="col-md-12 col-12 col-sm-12">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Fim Campos de Detalhes -->
                                    </form>
                                </div>

                                <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-insumo-reserva">
                                    <span id="corpo-mensagem-falha-ao-buscar-insumo-reserva"></span>
                                </div>

                                <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-buscar-detalhes-insumo-reserva">
                                    <span id="corpo-mensagem-falha-ao-buscar-detalhes-insumo-reserva"></span>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- Fim da Modal Vizualizar Insumos -->
            <!-- ============================================================== -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->