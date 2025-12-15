<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Inicio da página cadastro de obra -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Identificação</h4>
                    <form class="mt-4" id="formulario-cadastro-obra">

                        <h6 class="card-subtitle">Código</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6" style="margin-bottom: 10px;">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="codigo_obra" class="form-control" id="codigo-obra" disabled require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Nome</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="nome_obra" class="form-control" placeholder="Nome obra" id="nome-obra" required />
                                    </div>
                                </div>
                                <small class="error-message" style="display:none;"></small>
                            </div>
                        </div>


                        <h6 class="card-subtitle">Nome Comercial</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="nome_comercial_obra" class="form-control" placeholder="Nome comercial" id="nome-comercial-obra" require />
                                    </div>
                                </div>
                                <small class="error-message" style="display:none;"></small>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Data de cadastro</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="date" class="form-control" name="data_cadastro_obra" id="data-cadastro-obra">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle mt-2">Tipo de registro</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="tipo_registro_obra" class="form-control" placeholder="Tipo registro" id="tipo-registro-obra" require value="obra" disabled />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                    <h4 class="card-title">Endereço</h4>
                    <form class="mt-4" id="formulario-cadastro-obra">

                        <h6 class="card-subtitle">Endereço</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="endereco_obra" class="form-control" placeholder="Endereço obra" id="endereco-obra" require />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">

                                        <input type="text" name="numero_obra" class="form-control" placeholder="Número obra" id="numero-obra" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Endereço Fiscal</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="endereco_fiscal" class="form-control" placeholder="Endereço obra" id="endereco-fiscal" require />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">

                                        <input type="text" name="numero_endereco_fiscal" class="form-control" placeholder="Número obra" id="numero-endereco-fiscal" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Complemento</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="complemento_obra" class="form-control" placeholder="Complemento obra" id="complemento-obra" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Bairro</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="bairro_obra" class="form-control" placeholder="Bairro obra" id="bairro-obra" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Município</h6>
                        <div class="row">
                            <div class="col-md-12 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="municipio_obra" class="form-control" placeholder="Município obra" id="municipio-obra" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">CEP</h6>
                        <div class="row">
                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="cep_endereco" class="form-control" placeholder="CEP Endereço" id="cep-endereco" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                    <h4 class="card-title">Contato</h4>
                    <form class="mt-4" id="formulario-cadastro-obra">

                        <h6 class="card-subtitle">Responsavel</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="contato_responsavel" class="form-control" placeholder="Contato responsável" id="contato-responsavel" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">CPF do responsavel</h6>
                        <div class="row">
                            <div class="col-md-5 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="cpf_responsavel" class="form-control" placeholder="CPF responsável" id="cpf-responsavel" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Telefone</h6>
                        <div class="row">
                            <div class="col-md-5 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="telefone_responsavel" class="form-control" placeholder="Telefone responsável" id="telefone-responsavel" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Celular</h6>
                        <div class="row">
                            <div class="col-md-5 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="celular_responsavel" class="form-control" placeholder="Celular responsável" id="celular-responsavel" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">E-mail</h6>
                        <div class="row">
                            <div class="col-md-7 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="email_responsavel" class="form-control" placeholder="E-mail responsável" id="email-responsavel" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                    <h4 class="card-title">Informações complementares</h4>
                    <form class="mt-4" id="formulario-cadastro-obra">

                        <h6 class="card-subtitle">CNPJ</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="cnpj" class="form-control" placeholder="CNPJ" id="cnpj" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Inscrição estadual</h6>
                        <div class="row">
                            <div class="col-md-5 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="inscricao_estadual" class="form-control" placeholder="Inscrição estadual" id="inscricao-estadual" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Observação</h6>
                        <div class="row">
                            <div class="col-md-5 col-6 col-sm-6">
                                <div class="form-group">
                                    <textarea class="form-control" rows="3" placeholder="Observação" id="observacao" require></textarea>
                                    <!-- <small class="text-danger"></small> -->
                                </div>
                            </div>
                        </div>


                        <div class="form-actions">
                            <div class="text-right">
                                <button type="button" class="btn btn-info" id="cadastrar-obra" name="botao_cadastrar">Cadastrar</button>
                                <button type="reset" class="btn btn-dark" id="botao-limpar-formulario" name="botao-limpar-formulario">Limpar</button>
                            </div>
                        </div>


                        <div class="alert alert-success" role="alert" id="exibi-mensagem-obra-quando-inserida">
                            <span id="mensagem-obra-inserida"></span>
                        </div>



                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-erro-inserir-obra">
                            <span id="mensagem-erro-ao-inserir-obra"></span>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>