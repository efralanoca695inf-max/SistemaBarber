<?php

class Database {

    private $host = "localhost";
    private $dbname = "barberia_el_galan";
    private $user = "root";
    private $password = "";

    public function conectar(){

        try{

            $conexion = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->dbname,
                $this->user,
                $this->password
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conexion;

        }catch(PDOException $e){

            die("Error: ".$e->getMessage());
        }
    }
}
?>