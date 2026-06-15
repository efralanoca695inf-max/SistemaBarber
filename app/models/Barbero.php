<?php

require_once "../config/database.php";

class Barbero {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function listar(){

        $sql = "SELECT * FROM barberos
                WHERE estado = 1";

        $query = $this->conexion->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar(
        $nombre,
        $especialidad,
        $telefono,
        $foto
    ){

        $sql = "INSERT INTO barberos(
                    nombre,
                    especialidad,
                    telefono,
                    foto
                )
                VALUES(?,?,?,?)";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $nombre,
            $especialidad,
            $telefono,
            $foto
        ]);
    }

    public function obtener($id){

        $sql = "SELECT * FROM barberos
                WHERE id=?";

        $query = $this->conexion->prepare($sql);

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(
        $id,
        $nombre,
        $especialidad,
        $telefono,
        $foto
    ){

        $sql = "UPDATE barberos
                SET
                    nombre=?,
                    especialidad=?,
                    telefono=?,
                    foto=?
                WHERE id=?";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $nombre,
            $especialidad,
            $telefono,
            $foto,
            $id
        ]);
    }

    public function eliminar($id){

        $sql = "UPDATE barberos
                SET estado=0
                WHERE id=?";

        $query = $this->conexion->prepare($sql);

        return $query->execute([$id]);
    }
}
?>