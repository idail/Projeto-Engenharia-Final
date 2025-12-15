<!-- Modal para ADICIONAR Grupos de Insumos -->
<div id="modal-add-grupos-servicos-reserva" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark">
                <h4 class="modal-title" id="dark-header-modalLabel">Cadastrar Tipos de Grupos</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <h5 class="mt-0 mb-4">Adicionar Grupos</h5>
                <div class="row">

                    <div class="col-xl-12 col-12">
                        <div class="card">
                            <div class="card-body">

                                <ul class="nav nav-tabs mb-3">
                                    <li class="nav-item">
                                        <a href="#grupo-principal" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                            <i class="mdi mdi-home-variant d-lg-none d-block mr-1"></i>
                                            <span class="d-lg-block">Grupos Principais</span>
                                        </a>
                                    </li>
                                    <li class="nav-item" id="tab-grupo-secundario-servicos-reserva">
                                        <a href="#grupo-secundario-reserva" data-toggle="tab" aria-expanded="true" class="nav-link">
                                            <i class="mdi mdi-account-circle d-lg-none d-block mr-1"></i>
                                            <span class="d-lg-block">Grupos Secundarios</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane show active" id="grupo-principal">


                                        <div class="custom-control custom-checkbox mt-4 mb-4">
                                            <input type="checkbox" class="custom-control-input" id="marcacao-grupo-principal-servicos-reserva">
                                            <label class="custom-control-label" for="marcacao-grupo-principal-servicos-reserva">Grupo Principal</label>
                                        </div>

                                        <div class="">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Número</h6>
                                                <input type="number" class="form-control" disabled placeholder="01,02,03" id="numero-do-grupo-principal-secundario-servicos-reserva">
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Descrição</h6>
                                                <input type="text" class="form-control" placeholder="Mão de Obra, Materiais..." id="descricao-do-grupo-principal-secundario-servicos-reserva">
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                                            <button type="button" class="btn btn-dark" id="inserir-grupo-de-servicos-principais-reserva">Criar</button>
                                        </div>

                                    </div>




                                    <div class="tab-pane" id="grupo-secundario-reserva">

                                        <form class="mt-4">
                                            <div class="form-group mb-4">
                                                <h6 class="card-subtitle" for="exampleFormControlSelect1">Grupos Principais</h6>
                                                <select class="form-control" id="lista-grupos-principais-servicos-reserva">
                                                </select>
                                            </div>
                                        </form>

                                        <div class="">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Número</h6>
                                                <input type="text" class="form-control" disabled placeholder="01,02,03"  id="numero-do-grupo-secundario-servicos-reserva">
                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Descrição</h6>
                                                <input type="text" class="form-control" placeholder="Mão de Obra, Materiais..." id="descricao-do-grupo-secundario-servicos-reserva">
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-dismiss="modal">Fechar</button>
                                            <button type="button" class="btn btn-dark" id="inserir-grupo-de-servicos-secundarios-reserva">Criar</button>
                                        </div>

                                    </div>


                                </div>

                                <div class="alert alert-success" role="alert" id="exibi-mensagem-grupo-principal-servicos-inserido-reserva">
                                    <span id="corpo-mensagem-grupo-principal-servicos-inserido-reserva"></span>
                                </div>

                                <div class="alert alert-success" role="alert" id="exibi-mensagem-grupo-secundario-servicos-inserido-reserva">
                                    <span id="corpo-mensagem-grupo-secundario-servicos-inserido-reserva"></span>
                                </div>

                                <div class="alert alert-danger" id="exibi-mensagem-erro-inserir-grupo-servicos-principais-reserva" role="alert">
                                    <span id="corpo-mensagem-erro-inserir-grupos-servicos-principais-reserva"></span>
                                </div>

                                <div class="alert alert-danger" id="exibi-mensagem-erro-inserir-grupo-servicos-secundarios-reserva" role="alert">
                                    <span id="corpo-mensagem-erro-inserir-servicos-secundarios-reserva"></span>
                                </div>

                                <div class="alert alert-danger" id="exibi-mensagem-erro-buscar-grupo-servicos-principais-reserva" role="alert">
                                    <span id="corpo-mensagem-erro-buscar-grupos-servicos-principais-reserva"></span>
                                </div>

                                <div class="alert alert-info bg-info text-white border-0" role="alert" id="exibi-oculta-mensagens-grupo-servicos-reserva">
                                    <span id="mensagem-valida-campo-grupos-servicos-reserva"></span>
                                </div>

                                <!-- <div class="alert alert-info bg-info text-white border-0" role="alert" id="exibi-oculta-mensagens-grupo-servicos-s">
                                    <span id="mensagem-valida-campo-grupos-servicos-s"></span>
                                </div> -->
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                    </div> <!-- end col -->
                    <!-- <div class="col-lg-12">
                        <div id="accordion" class="custom-accordion mb-4">

                            <div class="card mb-0">
                                <div class="card-header" id="headingOne">
                                    <h5 class="m-0">
                                        <a class="custom-accordion-title d-block pt-2 pb-2" data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Grupos Principais <span class="float-right"><i class="mdi mdi-chevron-down accordion-arrow"></i></span>
                                        </a>
                                    </h5>
                                </div>
                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                    <div class="card-body" id="grupo-principal">

                                        <div class="custom-control custom-checkbox mt-4">
                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                            <label class="custom-control-label" for="customCheck1">Grupo Principal</label>
                                        </div>

                                        <div class="col-md-2 col-lg-2 col-2 col-xl-2">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Número</h6>
                                                <input type="number" class="form-control" placeholder="01,02,03" id="numero_do_grupo">
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-6 col-4 col-xl-7">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Descrição</h6>
                                                <input type="text" class="form-control" placeholder="Mão de Obra, Materiais..." id="descricao_do_grupo">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-0">
                                <div class="card-header" id="headingTwo">
                                    <h5 class="m-0">
                                        <a class="custom-accordion-title collapsed d-block pt-2 pb-2" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Grupos Secundarios <span class="float-right"><i class="mdi mdi-chevron-down accordion-arrow"></i></span>
                                        </a>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body" id="grupo-secundario">
                                        <form class="mt-4">
                                            <div class="form-group mb-4">
                                                <h6 class="card-subtitle" for="exampleFormControlSelect1">Grupos Principais</h6>
                                                <select class="form-control" id="exampleFormControlSelect1">
                                                    <option>1</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                </select>
                                            </div>
                                        </form>

                                        <div class="col-md-2 col-lg-2 col-2 col-xl-2">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Número</h6>
                                                <input type="number" class="form-control" placeholder="01,02,03" id="numero_do_grupo">
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-6 col-4 col-xl-7">
                                            <div class="form-group">
                                                <h6 class="card-subtitle">Descrição</h6>
                                                <input type="text" class="form-control" placeholder="Mão de Obra, Materiais..." id="descricao_do_grupo">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
            <!-- mensagem exibida ao efetuar o registro do grupo do insumo -->
            <!-- fim da mensagem ao efetuar o registro do grupo -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->