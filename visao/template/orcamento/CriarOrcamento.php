<style>
    /* Quando for celular (até 768px) */
    @media (max-width: 768px) {
        .card-body {
            padding: 17px;
        }
    }
</style>
<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Consulta de Serviços -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Orçamento</h4>
                    <form class="mt-4">

                        <?php
                        require("modal/ModalObra.php");
                        require("modal/Modal_Unidade_Medida_Orcamento_Geracao_Unidade_Construtiva.php");
                        ?>


                        <h6 class="card-subtitle">Consulta Obra</h6>
                        <div class="row">

                            <div class="col-md-1 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="icon-adicionar">
                                        <input type="text" name="nome_tabela" class="form-control" placeholder="Código obra" id="codigo-obra-localizada" require>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-11 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="search-lupa">
                                        <input type="text" name="obra_localizada" class="form-control" placeholder="Obra" id="obra-localizada" require />
                                        <i class="lupa" id="exibe-modal-localiza-obra" data-feather="search" name="exibe_modal_obra"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="table-responsive">
                                        <table class="table" id="tabela-geracao-unidade-construtiva">
                                            <thead>
                                                <tr>
                                                    <th scope="col" colspan="7">Unidade Construtiva</th>
                                                    <th scope="col" colspan="1">Número Repetições</th>
                                                    <th scope="col" colspan="1">Sigla unidade medida</th>
                                                    <th scope="col" colspan="1">Unidade de medida da área</th>
                                                    <th scope="col" style="width: 1%;">Opção</th> <!-- Coluna de opção -->
                                                </tr>
                                            </thead>
                                            <tbody id="registros-geracao-unidade-construtiva">
                                                <!-- Linhas serão geradas aqui via JavaScript -->
                                            </tbody>
                                        </table>

                                    </div>

                                    <div class="container-fluid-edit mt-3 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between" style="background-color:#084d6e; padding: 10px;">

                                        <div class="flex-grow-1 text-white me-3" style="min-width: 0;">
                                            <h4 class="card-title-modificado mb-0" id="total-registros-unidade-construtiva">
                                                Total Unidades Construtivas: 0
                                            </h4>
                                        </div>

                                        <div class="mt-2 mt-md-0">
                                            <button type="button" class="btn btn-info" name="adicionar_orcamento" id="adicionar-unidade-construtiva">
                                                Nova Unidade Construtiva
                                            </button>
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
                                    <div class="alert alert-success" role="alert" id="exibi-mensagem-unidade-construtiva-gravada">
                                        <span id="corpo-mensagem--unidade-construtiva-gravada"></span>
                                    </div>
                                    <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                    <!-- mensagem com falha ao excluir precos e detalhes -->
                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-campo-vazio-gerar-unidade-construtiva">
                                        <span id="corpo-mensagem-falha-campo-vazio-gerar-unidade-construtiva"></span>
                                    </div>
                                    <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                    <!-- mensagem com falha ao excluir precos e detalhes -->
                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-gerar-unidade-construtiva">
                                        <span id="corpo-mensagem-falha-gerar-unidade-construtiva"></span>
                                    </div>
                                    <!-- fim mensagem com falha ao excluir precos e detalhes -->

                                    <!-- mensagem com falha ao excluir precos e detalhes -->
                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-buscar-unidades-construtivas">
                                        <span id="corpo-mensagem-falha-buscar-unidades-construtivas"></span>
                                    </div>
                                    <!-- fim mensagem com falha ao excluir precos e detalhes -->


                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>