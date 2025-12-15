<?php
class Conexao{
    public static $conexao;

    public static function Obtem()
    {
        if(self::$conexao === null)
        {
            try{
                self::$conexao = new PDO("mysql:dbname=idailneto04;host=mysql.idailneto.com.br","idailneto04","BatmanI19910612");
                self::$conexao->exec('SET CHARACTER SET utf8');//Define o charset como UTF-8
                return self::$conexao;
            }catch(PDOException $exception)
            {
                return $exception->getMessage();
            }catch(Exception $excecao)
            {
                return $excecao->getMessage();
            }
        }else{
            return self::$conexao;
        }
    }
}
?>