<?php

class Connect{

    private static $instance = null;
    private $connection;
    private $ht = '127.0.0.1';
    private $usr = 'root';
    private $pss = '';
    private $db = 'sena';

    private function __construct(){

        try{

            $this->connection = new PDO(
                "mysql:host=$this->ht;dbname=$this->db",
                $this->usr,
                $this->pss,
                [
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => true
                ]
            );
            
        }catch(PDOException $e){
            error_log("Error con la conexion a la base de datos: " . $e->getMessage());
            die(htmlspecialchars(trim("Error con la conexion")));

        }

    }

    public static function ObtainInstance(){
        if(!self::$instance){
            self::$instance = new Connect();
        }
        return self::$instance->connection;
    }

}

?>