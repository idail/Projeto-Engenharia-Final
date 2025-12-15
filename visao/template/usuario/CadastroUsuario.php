<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Informações Gerais</h4>
                    <div class="mt-4" id="formulario-cadastro-usuario">

                        <h6 class="card-subtitle">Login</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="login_usuario" class="form-control" placeholder="Login usuário" id="login-usuario" require>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Senha</h6>
                        <div class="form-group">
                            <input type="text" name="senha_usuario" class="form-control" placeholder="Senha usuário" id="senha-usuario" require>
                        </div>

                        <h6 class="card-subtitle">Nome</h6>
                        <div class="form-group">
                            <input type="text" name="nome_usuario" class="form-control" placeholder="Nome usuário" id="nome-usuario" require>
                        </div>

                        <h6 class="card-subtitle">E-mail</h6>
                        <div class="form-group">
                            <input type="text" name="email_usuario" class="form-control" placeholder="E-mail usuário" id="email-usuario" require>
                        </div>
                        
                        <h6 class="card-subtitle">Permissão do usuário</h6>
                        <div class="row mb-4">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <select class="form-control" name="permissao_usuario" id="permissao-usuario">
                                        <option value="administrador">Selecione</option>
                                        <option value="administrador">administrador</option>
                                        <option value="operador">operador</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="codigo-insumo-alteracao" id="codigo-insumo-alteracao">

                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="botao-cadastrar-usuario" name="botao_cadastrar">Cadastrar</button>
                                <button type="button" class="btn btn-dark" id="limpar-formulario-cadastro-usuario" name="limpar_formulario_cadastro_usuario">Limpar</button>
                            </div>
                        </div>
                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-usuario-quando-inserido">
                            <span id="mensagem-usuario-inserido"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem ao efetuar o registro do insumo -->
                        <div class="alert alert-success" role="alert" id="exibi-mensagem-usuario-quando-alterado">
                            <span id="mensagem-usuario-alterado"></span>
                        </div>
                        <!-- fim mensagem ao efetuar o registro do insumo -->

                        <!-- mensagem de erro ao nao cadastrar insumo -->
                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-usuario">
                            <span id="mensagem-erro-ao-inserir-usuario"></span>
                        </div>
                        <!-- fim mensagem de erro ao nao cadastrar insumo -->

                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-buscar-usuario-alteracao">
                            <span id="mensagem-erro-buscar-usuario-alteracao"></span>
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