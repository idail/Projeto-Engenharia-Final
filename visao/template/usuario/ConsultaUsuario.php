<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações de Consulta</h4>
                    <form class="mt-4">

                        <h6 class="card-subtitle">Login</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Login usuário" id="login-usuario">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Nome</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" class="form-control" placeholder="Nome usuário" id="nome-usuario">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button" class="btn waves-effect waves-light btn-primary" id="filtrar-usuario-consulta">Pesquisar</button>
                                    <button type="reset" class="btn btn-dark">Limpar</button>
                                </div>
                            </div>
                        </div>

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-preencher-campo-vazio-busca-usuario">
                            <span id="corpo-mensagem-preencher-campo-vazio-busca-usuario"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->
                    </form>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-responsive-lg">
                        <thead>
                            <tr>
                                <th scope="col">Código Usuário</th>
                                <th scope="col">Login Usuário</th>
                                <th scope="col">Senha Usuário</th>
                                <th scope="col">Nome Usuário</th>
                                <th scope="col">E-mail Usuário</th>
                                <th scope="col">Permissão Usuário</th>
                                <th scope="col" colspan="3" class="text-center">Opções</th>
                            </tr>
                        </thead>
                        <tbody id="registros-usuarios">
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-success" role="alert" id="usuario-excluido">
                    <span id="mensagem-usuario-excluido"></span>
                </div>

                <div class="alert alert-danger" role="alert" id="falha-excluir-usuario">
                    <span id="mensagem-falha-excluir-usuario"></span>
                </div>
            </div>
        </div>
    </div>
</div>