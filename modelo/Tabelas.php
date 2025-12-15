<?php
//importado a classe de conexao que contem a conexao com o banco de dados
require("Conexao.php");
//importado a interface tabelasinterface que contem a definição dos metodos a serem implementados
require("TabelasInterface.php");
//declarada a classe tabelas e informado o implements para implementar os metodos definidos na interface tabelasinterface
class Tabelas implements TabelasInterface{
    //declarada os variaveis conforme campos da tabela tabelas
    private $codigo_tabela;
    private $numero_tabela;
    private $nome_tabela;
    private $valor_filtro_tabelas;
    private $filtro_tabelas;

    //declarados os getters e setters
    public function setCodigo_Tabela($codigo_tabela)
    {
        $this->codigo_tabela = $codigo_tabela;
    }

    public function getCodigo_Tabela()
    {
        return $this->codigo_tabela;
    }

    public function setNumero_Tabela($numero_tabela)
    {
        $this->numero_tabela = $numero_tabela;
    }

    public function getNumero_Tabela()
    {
        return $this->numero_tabela;
    }

    public function setNome_Tabela($nome_tabela)
    {
        $this->nome_tabela = $nome_tabela;
    }

    public function getNome_Tabela()
    {
        return $this->nome_tabela;
    }

    public function setValor_Filtro_Tabelas($valor_filtro_tabelas)
    {
        $this->valor_filtro_tabelas = $valor_filtro_tabelas;
    }

    public function getValor_Filtro_Tabelas()
    {
        return $this->valor_filtro_tabelas;
    }

    public function setFiltro_Tabelas($filtro_tabelas)
    {
        $this->filtro_tabelas = $filtro_tabelas;
    }

    public function getFiltro_Tabelas()
    {
        return $this->filtro_tabelas;
    }

    //e declarado o metodo cadastrar_Tabelas , e decladara a variavel $sql_InserirTabelas que recebe o sql para inserir a tabela no banco de dados e contem os parametros :recebe_numero_tabela e :recebe_nome_tabela,
    //que receberam pelos getters dos atributos os valores informados no formulario para insercao de tabelas, e executado o sql e após e retornado o ultimo codigo inserido na tabela tabelas para a API que retorna
    //ao jquery para verificação, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function cadastrar_Tabelas()
    {
        try{
            $sql_InserirTabelas = "insert into tabelas(numero_tabela,nome_tabela)values(:recebe_numero_tabela,:recebe_nome_tabela)";
            $comando_InsercaoTabelas = Conexao::Obtem()->prepare($sql_InserirTabelas);
            $comando_InsercaoTabelas->bindValue(":recebe_numero_tabela",$this->getNumero_Tabela());
            $comando_InsercaoTabelas->bindValue(":recebe_nome_tabela",$this->getNome_Tabela());
            $comando_InsercaoTabelas = $comando_InsercaoTabelas->execute();
            $ultimo_RegistroTabelas = Conexao::Obtem()->lastInsertId();
            return $ultimo_RegistroTabelas;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    //e declarado o metodo buscar_Tabelas , e declarada a variavel $registros_Tabelas que ira receber os valores da pesquisa, e declarada a variavel $valor_BuscaTabelas que recebe oque o usuario esta pesquisando,
    //e declarado a variavel $sql_BuscaTabelas que tera o sql junto da condição para efetuar a busca no banco de dados, e setado o valor no parametro pelo bindValue, e executado o sql e após e atribuido ao array criado os valores
    //e retornado a api o array que codifica em json para o ajax, e implementado o codigo dentro dos blocos try catch pois caso ocorre algum erro ira cair no catch
    public function buscar_Tabelas()
    {
        $registros_Tabelas = array();
        try{
            if($this->getFiltro_Tabelas() == "numero")
            {
                $valor_BuscaTabelas = $this->getValor_Filtro_Tabelas();
                $sql_BuscaTabelas = "select * from tabelas where numero_tabela like :recebe_numero_tabela";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
                $comando_BuscaTabelas->bindValue(":recebe_numero_tabela","%$valor_BuscaTabelas%");
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }elseif($this->getFiltro_Tabelas() == "nome")
            {
                $valor_BuscaTabelas = $this->getValor_Filtro_Tabelas();
                $sql_BuscaTabelas = "select * from tabelas where nome_tabela like :recebe_nome_tabela";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($sql_BuscaTabelas);
                $comando_BuscaTabelas->bindValue(":recebe_nome_tabela","%$valor_BuscaTabelas%");
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }elseif($this->getFiltro_Tabelas() == "todos" && $this->getValor_Filtro_Tabelas() == "todos")
            {
                $valor_BuscaTabelas = "select * from tabelas";
                $comando_BuscaTabelas = Conexao::Obtem()->prepare($valor_BuscaTabelas);
                $comando_BuscaTabelas->execute();
                $registros_Tabelas = $comando_BuscaTabelas->fetchAll(PDO::FETCH_ASSOC);
                return $registros_Tabelas;
            }
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    //e declarado o metodo verificaRegistroDuplicado que ira verificar se existe no banco de dados em tabelas valor igual ao informado ja
    public function verificaRegistroDuplicado():bool
    {
        //e declarada o array $registros_tabelas que ira receber os registros da consulta
        $registros_tabelas = array();
        //e declarada a variavel $registro_verificado que ira recebe no inicio false informando que nao foi localizado registro no banco de dados
        $registro_verificado = false;
        try{
            //e declarada a variavel $sql_VerificaRDT que ira receber a consulta sql a ser executada
            $sql_VerificaRDT = "select numero_tabela,nome_tabela from tabelas";
            //e declarada a variavel $comando_VerificaRDT que ira receber o preparo do sql
            $comando_VerificaRDT = Conexao::Obtem()->prepare($sql_VerificaRDT);
            //e executado
            $comando_VerificaRDT->execute();
            //e atribuido ao array $registros_tabelas o valor associativo da consulta
            $registros_tabelas = $comando_VerificaRDT->fetchAll(PDO::FETCH_ASSOC);
            //e percorrido o array com foreach
            foreach($registros_tabelas as $indice=>$valores)
            {
                //e verificado se o valor do indice atual e igual ao valor informado no cadastro da tabela e sendo a variavel $registro_verificado ira receber true
                if($valores["numero_tabela"] === $this->getNumero_Tabela() && $valores["nome_tabela"] === $this->getNome_Tabela())
                {
                    $registro_verificado = true;
                }
            }
            //e retornado o valor da variavel $registro_verificado
            return $registro_verificado;
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function buscarCodigoInsumoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva()
    {
        $registro_tabela_reserva_insumo = array();

        try{
            $instrucao_busca_tabela_reserva_insumo = "SELECT DISTINCT c.codigo_composicao_insumos FROM composicao c INNER JOIN orcamento_reserva o 
            ON o.codigo_servicos_composicao_orcamento_reserva = c.codigo_servicos WHERE c.codigo_composicao_insumos IS NOT NULL ORDER BY c.codigo_composicao_insumos";
            $comando_busca_tabela_reserva_insumo = Conexao::Obtem()->prepare($instrucao_busca_tabela_reserva_insumo);
            $comando_busca_tabela_reserva_insumo->execute();
            $registro_tabela_reserva_insumo = $comando_busca_tabela_reserva_insumo->fetchAll(PDO::FETCH_ASSOC);
            return $registro_tabela_reserva_insumo;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }

    public function buscarCodigoServicoAuxiliarParaBuscaTabelaCadastramentoTabelaReserva()
    {
        $registro_tabela_reserva_servico = array();

        try{
            $instrucao_busca_tabela_reserva_servico = "SELECT DISTINCT c.codigo_composicao_servicos 
            FROM composicao c 
            INNER JOIN orcamento_reserva o 
            ON o.codigo_servicos_composicao_orcamento_reserva = c.codigo_servicos 
            WHERE c.codigo_composicao_servicos IS NOT NULL 
            ORDER BY c.codigo_composicao_servicos;";
            $comando_busca_tabela_reserva_servico = Conexao::Obtem()->prepare($instrucao_busca_tabela_reserva_servico);
            $comando_busca_tabela_reserva_servico->execute();
            $registro_tabela_reserva_servico = $comando_busca_tabela_reserva_servico->fetchAll(PDO::FETCH_ASSOC);
            return $registro_tabela_reserva_servico;
        }catch(PDOException $exception)
        {
            return $exception->getMessage();
        }
        //caso ocorre algum erro o catch ira retornar a mensagem abaixo
        catch(Exception $excecao)
        {
            return $excecao->getMessage();
        }
    }
}
?>