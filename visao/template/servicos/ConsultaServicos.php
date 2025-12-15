<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Consulta de Serviços -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Serviços</h4>
                    <form class="mt-4">

                        <!-- Modal para EXIBIR Tabelas de Serviços-->
                        <?php require("modals/Modal_Tabelas_Servicos.php"); ?>
                        <!-- Modal para CRIAR Tabelas de Serviços -->
                        <?php /*require("modals/Modal_Add_Tabelas_Insumos.php");*/ ?>

                        <h6 class="card-subtitle">Tabela</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="number" class="form-control" placeholder="Número Tabela" id="numero-tabela-servicos" name="numero_tabela_servicos" require>
                                        <i class="lupa" id="exibe-modal-tabela-servicos" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome da tabela" id="nome-tabela-servicos" name="nome_tabela_servicos">
                                        <!-- <i class="icon-plus" id="modal-cadastrar-tabela"></i> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Descrição</h6>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Areia, cimento, etc;" require id="descricao-servicos" name="descricao_servicos">
                        </div>


                        <!-- Modal EXIBIR Grupos Serviços -->
                        <?php require("modals/Modal_Grupos_Servicos.php"); ?>
                        <!-- Modal CADASTRAR Grupos de Serviços -->
                        <?php /* require("");*/ ?>

                        <h6 class="card-subtitle">Grupos</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="number" class="form-control" placeholder="Número" require id="numero-grupo-servicos" name="numero_grupo_servicos">
                                        <i class="lupa" id="exibe-modal-grupos-servicos" data-feather="search"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome do Grupo" id="nome-grupo-servicos" name="nome_grupo_servicos">
                                        <!-- <i class="icon-plus" id="modal-cadastrar-grupos"></i> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-3 col-sm-3">
                                <div class="form-group">
                                    <label for="campo-ordenacao" class="card-subtitle">
                                        <h6>Tipo de Ordenação</h6>
                                    </label>
                                    <select class="form-control" id="campo-ordenacao-servicos">
                                        <option value="crescente">Crescente</option>
                                        <option value="decrescente">Decrescente</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <h6 class="card-subtitle">Código do Serviço</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Número Código" require id="codigo-servicos" name="codigo_s_consulta">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button" class="btn waves-effect waves-light btn-primary" id="servicos-consulta">Pesquisar</button>
                                    <button type="reset" class="btn btn-dark">Limpar</button>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="servicos-consulta">Pesquisar</button>
                                <button type="reset" class="btn btn-dark">Limpar</button>
                            </div>
                        </div> -->
                    </form>
                </div>

                <?php require("modals/Modal_Confirmacao_Exclui_Servico.php"); ?>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-responsive-lg">
                        <thead>
                            <tr>
                                <th scope="col">Código Serviço</th>
                                <th scope="col">Código Tabela Serviço</th>
                                <th scope="col">Nome Tabela Serviço</th>
                                <th scope="col">Descrição Serviço</th>
                                <th scope="col">Grupo Serviço</th>
                                <th scope="col">Tipo Serviço</th>
                                <th scope="col">Sigla Unidade Medida Serviços</th>
                                <th scope="col">Descrição Unidade Medida</th>
                                <th scope="col" colspan="3" class="text-center">Opções</th>
                            </tr>
                        </thead>
                        <tbody id="registros-servicos">
                        </tbody>
                    </table>

                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-ao-buscar-servico">
                        <span id="corpo-mensagem-erro-ao-alterar-ao-buscar-servico"></span>
                    </div>

                    <div class="alert alert-success" role="alert" id="servico-excluido">
                        <span id="mensagem-servico-excluido"></span>
                    </div>

                    <div class="alert alert-danger" role="alert" id="falha-excluir-servico">
                        <span id="mensagem-falha-excluir-servico"></span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>