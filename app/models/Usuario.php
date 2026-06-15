<?php

require_once "../config/database.php";

class Usuario {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function registrar(
        $nombre,
        $correo,
        $telefono,
        $password
    ){

        $sql = "INSERT INTO usuarios(
                    nombre,
                    correo,
                    telefono,
                    password
                )
                VALUES(?,?,?,?)";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $nombre,
            $correo,
            $telefono,
            password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    public function verificarCorreo($correo){

        $sql = "SELECT * FROM usuarios
                WHERE correo = ?";

        $query = $this->conexion->prepare($sql);

        $query->execute([$correo]);

        return $query->rowCount() > 0;
    }

    public function login($correo){

    $sql = "SELECT * FROM usuarios
            WHERE correo = ?";

    $query = $this->conexion->prepare($sql);

    $query->execute([$correo]);

    return $query->fetch(PDO::FETCH_ASSOC);
    }
}
?>