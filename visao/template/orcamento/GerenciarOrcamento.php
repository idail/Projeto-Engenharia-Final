<style>
    .custom-input-wrapper {
        display: flex;
        justify-content: flex-end;
        /* Alinha tudo à direita */
        align-items: center;
        /* Garante que títulos e inputs fiquem alinhados verticalmente */
        gap: 10px;
        /* Espaço entre os títulos e os inputs */
        margin-bottom: 8px;
        /* Espaçamento entre as linhas */
    }

    .custom-input-wrapper h6 {
        margin-bottom: 0;
        /* Remove margem inferior do título */
        font-size: 14px;
        /* Ajusta o tamanho da fonte para o título */
        text-align: right;
        /* Garante que o texto do título fique alinhado à direita */
        white-space: nowrap;
        /* Evita quebra de linha no título */
    }

    .custom-input-wrapper .form-control {
        text-align: right;
        /* Alinha o texto dentro do input à direita */
        padding: 5px;
        /* Ajusta o espaçamento interno do input */
        height: auto;
        /* Define altura automática */
        max-width: 200px;
        /* Define largura máxima dos inputs (ajuste conforme necessário) */
    }

    @media (max-width: 768px) {
        .custom-input-wrapper {
            flex-direction: column;
            /* Organiza verticalmente em telas menores */
            align-items: flex-end;
            /* Alinha tudo à direita em dispositivos pequenos */
        }

        .custom-input-wrapper h6,
        .custom-input-wrapper .form-control {
            width: 100%;
            /* Ocupa a largura total em telas menores */
            text-align: right;
            /* Mantém alinhamento à direita */
        }


    }

    /* Centralização do formulário */
    .custom-form-container {
        display: flex;
        justify-content: center;
        /* Centraliza horizontalmente */
        align-items: center;
        /* Alinha verticalmente */
        margin-bottom: 20px;
        /* Espaçamento abaixo do formulário */
    }

    /* Ações do formulário */
    .custom-form-actions {
        width: 100%;
        display: flex;
        justify-content: center;
        /* Centraliza o conteúdo */
    }

    /* Agrupamento do input e botão */
    .custom-form-group {
        display: flex;
        align-items: center;
        /* Alinha os itens verticalmente */
    }

    /* Input específico */
    .custom-input {
        max-width: 300px;
        /* Define largura máxima do input */
    }

    /* Botão específico */
    .custom-btn {
        margin-left: 10px;
        /* Espaçamento entre o input e o botão */
        background-color: #007bff;
        /* Cor de fundo do botão */
        color: #fff;
        /* Cor do texto */
        border: none;
        /* Remove bordas padrão */
        padding: 6px 12px;
        /* Espaçamento interno */
        border-radius: 4px;
        /* Bordas arredondadas */
        cursor: pointer;
        /* Cursor de ponteiro ao passar sobre o botão */
    }

    /* Botão ao passar o mouse */
    .custom-btn:hover {
        background-color: #0056b3;
        /* Cor de fundo ao passar o mouse */
    }

    /* Ações do formulário dentro da tabela */
    .custom-form-header {
        text-align: center;
        /* Centraliza o conteúdo horizontalmente */
        padding: 10px 0;
        /* Espaçamento interno para o formulário */
        background-color: #f8f9fa;
        /* Cor de fundo do cabeçalho do formulário */
    }

    /* Centraliza o grupo de formulário */
    .custom-form-actions {
        display: inline-flex;
        /* Exibe input e botão lado a lado */
        align-items: center;
        /* Alinha verticalmente */
        justify-content: center;
        /* Centraliza o conteúdo */
        gap: 10px;
        /* Espaçamento entre input e botão */
    }

    /* Input específico */
    .custom-input {
        max-width: 300px;
        /* Largura máxima do input */
        padding: 6px 12px;
        /* Espaçamento interno do input */
        border: 1px solid #ced4da;
        /* Bordas padrão */
        border-radius: 4px;
        /* Bordas arredondadas */
    }

    /* Botão específico */
    .custom-btn {
        background-color: #007bff;
        /* Cor de fundo do botão */
        color: #fff;
        /* Cor do texto */
        border: none;
        /* Remove bordas padrão */
        padding: 6px 12px;
        /* Espaçamento interno */
        border-radius: 4px;
        /* Bordas arredondadas */
        cursor: pointer;
        /* Cursor de ponteiro ao passar sobre o botão */
    }

    /* Botão ao passar o mouse */
    .custom-btn:hover {
        background-color: #0056b3;
        /* Cor de fundo ao passar o mouse */
    }

    /* Linhas alternadas: branco e cinza claro */
    #tabela-registros-orcamentos tbody tr:nth-child(odd) {
        background-color: #f2f2f2;
        /* cinza claro */
    }

    #tabela-registros-orcamentos tbody tr:nth-child(even) {
        background-color: #ffffff;
        /* branco */
    }

    /* Para destacar quando o mouse passa por cima */
    #tabela-registros-orcamentos tbody tr:hover {
        background-color: #d9edf7;
        /* azul clarinho opcional */
        cursor: pointer;
    }
</style>
<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Inicio da página gerenciamento de orçamentos -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Planilha de Orçamentos</h4><br>
                    <h4 class="card-title">Informações da Planilha</h4>
                    <hr>
                    <form class="mt-4" id="formulario-cadastro-insumos">

                        <h6 class="card-subtitle">Obra</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="">
                                        <input type="text" name="numero_obra" disabled class="form-control" id="numero-obra" require />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="">
                                        <input type="text" name="nome_obra" disabled class="form-control" id="nome-obra" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">Unidade Construtiva</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="">
                                        <input type="text" name="codigo_unidade_construtiva" disabled class="form-control" id="codigo-unidade-construtiva" require />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="">

                                        <input type="text" name="nome_unidade_construtiva" disabled class="form-control" id="nome-unidade-construtiva" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="card-subtitle">N° de repetições</h6>
                        <div class="row">
                            <div class="col-md-10 col-6 col-sm-6">
                                <div class="form-group">
                                    <div class="">
                                        <input type="text" name="numero_repeticao_unidade_construtiva" disabled class="form-control" id="numero-repeticao-unidade-construtiva" require />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-buscar-unidade-construtiva-obra">
                            <span id="corpo-mensagem-falha-buscar-unidade-construtiva-obra"></span>
                        </div>
                    </form>

                    <h4 class="card-title mb-3">Itens do orçamento</h4>


                    <!-- <ul class="nav nav-tabs nav-justified nav-bordered mb-3">
                        <li class="nav-item">
                            <a href="#home-b2" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                <i class="mdi mdi-home-variant d-lg-none d-block mr-1"></i>
                                <span class="d-none d-lg-block">Composição</span>
                            </a>
                        </li>
                    </ul> -->

                    <div class="tab-content">
                        <!-- <h4 class="card-title mb-5"><b>Serviços</b></h4> -->
                        <div class="tab-pane show active" id="home-b2">

                            <!-- <h6 class="card-subtitle mb-3"><b>Tabela:</b></h6>
                            <div class="row">
                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-numero-tabela-servicos" value="1">
                                    </div>
                                </div>

                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-nome-tabela-servicos">
                                    </div>
                                </div>
                            </div>

                            <h6 class="card-subtitle mb-3"><b>Serviço:</b></h6>
                            <div class="row">
                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-codigo-servicos">
                                    </div>
                                </div>

                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-descricao-servicos">
                                    </div>
                                </div>
                            </div>

                            <h6 class="card-subtitle mb-3"><b>Unidade de Medida:</b></h6>
                            <div class="row">
                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-sigla-um-servicos">
                                    </div>
                                </div>

                                <div class="col-md-3 col-3 col-sm-3">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="exibicao-um-servicos">
                                    </div>
                                </div>
                            </div> -->

                            <!-- <h4><b>Composição</b></h4> -->
                            <p> </p>


                            <style>
                                /* --- MOBILE --- */
                                @media (max-width: 767.98px) {
                                    .search-lupa {
                                        flex-direction: column !important;
                                        align-items: center !important;
                                        width: 100% !important;
                                    }

                                    .search-lupa input {
                                        width: 100% !important;
                                        margin-right: 0 !important;
                                    }

                                    .search-lupa .lupa {
                                        margin-top: 8px;
                                        width: 100% !important;
                                        text-align: center;
                                        font-size: 26px;
                                    }

                                    .col-md-10.d-flex.justify-content-center.align-items-center {
                                        width: 100% !important;
                                    }

                                    .form-group.d-flex.align-items-center {
                                        width: 100% !important;
                                    }
                                }

                                /* --- DESKTOP --- */
                                /* @media (min-width: 768px) {
                                    .search-lupa {
                                        flex-direction: row !important;
                                        align-items: center !important;
                                        width: auto !important;
                                    }

                                    .search-lupa input {
                                        width: auto !important;
                                        margin-right: 10px !important;
                                        flex: 1;
                                    }

                                    .search-lupa .lupa {
                                        margin-top: 0 !important;
                                        width: auto !important;
                                        text-align: center;
                                    }

                                    .col-md-10.d-flex.justify-content-center.align-items-center {
                                        width: auto !important;
                                        
                                    }

                                    .form-group.d-flex.align-items-center {
                                        width: 39% !important;
                                        
                                    }
                                }

                                @media (min-width: 768px) {
                                    .search-lupa.w-100 {
                                        width: 100% !important;
                                        
                                    }

                                    .search-lupa {
                                        flex-direction: row !important;
                                        align-items: center !important;
                                    }
                                } */
                            </style>


                            <div class="row justify-content-center align-items-center mb-3">
                                <!-- Botões -->
                                <div class="col-12 col-md-auto d-flex flex-wrap justify-content-center justify-content-md-start mb-3 mb-md-0">
                                    <button type="button" class="btn btn-icon btn-outline-primary me-2 mb-2 mb-md-0"
                                        id="marcar-intervalo-registros-orcamentos" title="Marcar intervalo de registros" style="margin-inline-end: 6px;">
                                        <i class="fa fa-list"></i>
                                    </button>
                                    <button type="button" class="btn btn-icon btn-outline-secondary me-2 mb-2 mb-md-0"
                                        id="desmarcar-registros-selecionados-orcamentos" title="Desmarcar todos os registros" style="margin-inline-end: 6px;">
                                        <i class="fa fa-bars"></i>
                                    </button>
                                    <button type="button" class="btn btn-icon btn-outline-secondary me-2 mb-2 mb-md-0"
                                        id="recortar-registros-selecionados-orcamentos" title="Recortar" style="margin-inline-end: 6px;">
                                        <i class="fa fa-scissors"></i>
                                    </button>
                                    <button type="button" class="btn btn-icon btn-outline-secondary me-2 mb-2 mb-md-0"
                                        id="copiar-registros-selecionados-orcamentos" title="Copiar" style="margin-inline-end: 6px;">
                                        <i class="fa fa-clipboard"></i>
                                    </button>
                                    <button type="button" class="btn btn-icon btn-outline-secondary mb-2 mb-md-0"
                                        id="colar-registros-orcamentos" title="Colar" style="margin-inline-end: 6px;">
                                        <i class="fas fa-paste"></i>
                                    </button>
                                </div>

                                <div class="col-md-10 d-flex justify-content-center align-items-center">
                                    <div class="form-group d-flex align-items-center" style="width: 39%;">
                                        <div class="search-lupa d-flex align-items-center w-100">
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="Informe a descrição que deseja pesquisar"
                                                id="filtro-descricao-orcamento"
                                                name="numero_tabela_servicos"
                                                required
                                                style="height: 40px;" />
                                            <div class="lupa">
                                                <i data-feather="search" id="busca-descricao-orcamento"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>



                            <?php require("modal/Modal_Confirmacao_Exclui_Registro_Orcamento.php"); ?>


                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <!-- <div class="table-responsive" style="max-height: 400px; overflow-y: auto;"> -->
                                        <div class="table-responsive">
                                            <table class="table" id="tabela-registros-orcamentos">
                                                <thead>
                                                    <tr>
                                                        <th scope="col" style="width:1%;"></th>
                                                        <th scope="col" style="width:9%;">Nível</th>
                                                        <th scope="col" style="width:10%;">Referência</th>
                                                        <th scope="col" style="width:10%;">Descrição</th>
                                                        <th scope="col" style="width:20%;">Quantidade orçada</th>
                                                        <th scope="col" style="width:10%;">Unidade</th>
                                                        <th scope="col" style="width:20%;">Preço Unitário</th>
                                                        <th scope="col" style="width:20%;">Preço total</th>
                                                        <th scope="col" style="width:20%;">Opções</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="registros-orcamentos">
                                                    <!-- Linhas da tabela aqui -->
                                                </tbody>
                                            </table>
                                        </div>




                                        <style>
                                            /* Espaçamento lateral só em telas >= 768px */
                                            @media (min-width: 768px) {
                                                .btn-ajustado {
                                                    margin-inline-end: 70px;
                                                    /* ajuste o valor que preferir */
                                                }
                                            }
                                        </style>


                                        <div class="container-fluid mt-3" style="background-color:#084d6e;">
                                            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center text-white">

                                                <!-- Quantidade de registros -->
                                                <div class="d-flex align-items-center me-3 mb-2 mb-md-0" style="width: 20%;">
                                                    <span>Quantidade de registros:&nbsp;</span>
                                                    <span id="quantidade-registros-orcamentos"></span>
                                                </div>

                                                <div class="row flex-grow-1 w-100">
                                                    <!-- Totais -->
                                                    <div class="col-12 col-md-8 d-flex align-items-center mb-2 mb-md-0">
                                                        <h4 class="card-title-modificado me-3 mb-0" id="total-registros-orcamento"></h4>
                                                        <h4 class="card-title-modificado mb-0" id="total-orcamento"></h4>
                                                    </div>

                                                    <!-- Botões -->
                                                    <div class="col-12 col-md-4 d-flex flex-column flex-md-row">
                                                        <button type="button" class="btn btn-info btn-ajustado mb-2 mb-md-0 w-100 w-md-auto"
                                                            id="adicionar-linhas-colunas-novo-grupo-orcamento">Novo Grupo</button>

                                                        <button type="button" class="btn btn-info btn-ajustado mb-2 mb-md-0 w-100 w-md-auto"
                                                            id="adicionar-linhas-colunas-servico-composicao">Serviço por Código</button>

                                                        <button type="button" class="btn btn-info btn-ajustado w-100 w-md-auto"
                                                            id="adicionar-linhas-colunas-planilha-orcamento">Planilha de Obras</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>





                                        <div class="container-fluid mt-3">
                                            <div id="informacoes-novo-grupo-orcamento">
                                                <!-- <h6 class="card-subtitle">Nivel</h6> -->
                                                <div class="row">

                                                    <div class="col-md-2 col-3 col-sm-3">
                                                        <h6 class="card-subtitle">Nível</h6>
                                                        <div class="form-group">
                                                            <select class="form-control" id="nivel-orcamento">
                                                                <option value="selecione">Selecione</option>
                                                                <option value="celula_construtiva">Célula Construtiva</option>
                                                                <option value="etapa">Etapa</option>
                                                                <option value="subetapa">Subetapa</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-10 col-6 col-sm-6">
                                                        <h6 class="card-subtitle">Descrição</h6>
                                                        <div class="form-group">
                                                            <div class="icon-adicionar">
                                                                <input type="text" class="form-control" placeholder="Descrição nível orçamento" id="descricao-nivel-orcamento" name="descricao_nivel_orcamento">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="container-fluid mt-3">
                                                        <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                            <div class="text-right mt-2">
                                                                <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                                <button type="button" class="btn btn-info" name="inserir_nivel_orcamento" id="inserir-nivel-orcamento">Inserir</button>
                                                                <button type="button" class="btn btn-dark" name="limpar_campos_informacoes_oracmento" id="limpar-campos-informacoes-orcamento">Limpar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <?php require("modal/Modal_Busca_Servicos_Composicao_Orcamento.php"); ?>

                                        <?php require("modal/Modal_Busca_Insumos_Composisao_Orcamento.php"); ?>

                                        <?php require("modal/Modal_Planilha_Obra.php"); ?>

                                        <?php require("modal/Modal_Altera_Composicao_Orcamento.php"); ?>

                                        <?php require("modal/Modal_Servico_Composicao_Orcamento.php"); ?>

                                        <?php require("modal/Modal_Busca_Servico_Para_Orcamento.php"); ?>

                                        <div class="container-fluid mt-3">
                                            <div id="informacoes-servico-orcamento">
                                                <h6 class="card-subtitle">Serviço</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Código serviço" id="codigo-servico-preenchido-orcamento" name="codigo_servico_preechido_orcamento" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descrição serviço" id="nome-servico-orcamento" name="nome_servico_orcamento" require>
                                                                <i class="lupa" id="busca-servico-orcamento-rapido" data-feather="search"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle">Unidade Medida</h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Unidade de medida serviço" disabled id="sigla-um-servico-orcamento" name="sigla_um_servico_orcamento" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-6 col-6 col-sm-6">
                                                        <div class="form-group">
                                                            <div class="search-lupa">
                                                                <input type="text" class="form-control" placeholder="Descrição unidade de medida serviço" disabled id="descricao-um-servico-orcamento" name="descricao-um-servico-orcamento" require>
                                                                <!-- <i class="lupa" id="busca-um-servico-composicao-rapido" data-feather="search"></i> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="card-subtitle"><b>Quantidade Orçada</b></h6>
                                                <div class="row">



                                                    <div class="col-md-6 col-6 col-sm-6">

                                                        <div class="form-group">

                                                            <div>

                                                                <input type="text" class="form-control" placeholder="Quantidade serviços" id="quantidade-orcada-servico-orcamento" name="quantidade_orcada_servico_orcamento" require>

                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-2 col-2 col-sm-2" style="margin-top: -21px;">
                                                        <div class="form-group">
                                                            <div class="">
                                                                <h6 class="card-subtitle">Preço Unitario</h6>
                                                                <input type="text" class="form-control" placeholder="Preço unitario serviço" disabled id="pu-servico-orcamento" name="pu_servico_orcamento" require>

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <input type="hidden" name="codigo_servico_orcamento_obra" id="codigo-servico-orcamento-obra">

                                                <div class="container-fluid mt-3">
                                                    <div class="col-md-12 col-12 col-sm-12" style="float: right;">
                                                        <div class="text-right mt-2">
                                                            <!-- <button type="button" class="btn btn-info" name="inserir-composicoes-insumo" id="inserir-composicoes-insumo">Incluir</button> -->
                                                            <button type="button" class="btn btn-info" name="inserir_servico_orcamento" id="inserir-servico-orcamento">Inserir</button>
                                                            <button type="button" class="btn btn-dark" name="limpar_campos_servico_orcamento" id="limpar-campos-servico-orcamento">Limpar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="container-fluid mt-3">
                                        <div class="form-actions mt-4">
                                            <div class="text-right">

                                                <div class="row custom-input-wrapper">
                                                    <h6 class="card-subtitle">Total orçado da unidade construtiva</h6>
                                                    <div class="form-group">
                                                        <input type="text" name="total_orcado_planilha_orcamento_atual-obra" disabled class="form-control custom-input" id="total-orcado-planilha-orcamento-atual-obra" required />
                                                    </div>
                                                </div>

                                                <div class="row custom-input-wrapper">
                                                    <h6 class="card-subtitle">Total orçado da obra</h6>
                                                    <div class="form-group">
                                                        <input type="text" name="total_orcado_planilhas_orcamento_obra" disabled class="form-control custom-input" id="total-orcado-planilhas-orcamento-obra" required />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-orcamento-cadastrado">
                                        <span id="corpo-mensagem-servico-orcamento-cadastrado"></span>
                                    </div>

                                    <div class="alert alert-success" role="alert" id="exibi-mensagem-orcamento-cadastrado">
                                        <span id="corpo-mensagem-orcamento-cadastrado"></span>
                                    </div>

                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-cadastrar-orcamento">
                                        <span id="corpo-mensagem-falha-ao-cadastrar-orcamento"></span>
                                    </div>

                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-campo-vazio-orcamento">
                                        <span id="corpo-mensagem-falha-campo-vazio-orcamento"></span>
                                    </div>

                                    <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-busca-orcamento">
                                        <span id="corpo-mensagem-falha-falha-busca-orcamento"></span>
                                    </div>

                                    <div class="alert alert-success" role="alert" id="exibi-mensagem-servico-copiado-orcamento">
                                        <span id="corpo-mensagem-servico-copiado-orcamento"></span>
                                    </div>

                                    <div class="alert alert-info" role="alert" id="exibi-mensagem-falha-ao-excluir-registro">
                                        <span id="corpo-mensagem-falha-ao-excluir-registro"></span>
                                    </div>

                                    <div class="alert alert-success" role="alert" id="exibi-mensagem-registro-excluido-orcamento">
                                        <span id="corpo-mensagem-registro-excluido-orcamento"></span>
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
                                    <!-- <div class="alert alert-success" role="alert" id="exibi-mensagem-composicao-inserida">
                                            <span id="corpo-mensagem-composicao-inserida"></span>
                                        </div> -->
                                    <!-- fim mensagem ao efetuar a exclusao de precos e detalhes -->

                                    <!-- mensagem com falha ao excluir precos e detalhes -->
                                    <!-- <div class="alert alert-danger" role="alert" id="exibi-mensagem-falha-ao-excluir-composicao">
                                            <span id="corpo-mensagem-falha-ao-excluir-composicao"></span>
                                        </div> -->
                                    <!-- fim mensagem com falha ao excluir precos e detalhes -->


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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <div class="container-fluid" id="informacoes-composicoes">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form class="mt-4" id="">
                        <div class="">
                            <div class="card">
                                <div class="card-body">


                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->