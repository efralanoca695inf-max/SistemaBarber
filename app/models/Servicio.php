<?php

require_once "../config/database.php";

class Servicio {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function listar(){

        $sql = "SELECT * FROM servicios
                WHERE estado = 1";

        $query = $this->conexion->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre,$descripcion,$precio,$duracion,$foto){

        $sql = "INSERT INTO servicios(
                    nombre,
                    descripcion,
                    precio,
                    duracion,
                    foto
                )
                VALUES(?,?,?,?,?)";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $nombre,
            $descripcion,
            $precio,
            $duracion,
            $foto

        ]);
    }

    public function obtener($id){

        $sql = "SELECT * FROM servicios
                WHERE id = ?";

        $query = $this->conexion->prepare($sql);

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(
        $id,
        $nombre,
        $descripcion,
        $precio,
        $duracion,
        $foto
    ){

        $sql = "UPDATE servicios
                SET
                    nombre=?,
                    descripcion=?,
                    precio=?,
                    duracion=?,
                    foto=?
                WHERE id=?";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $nombre,
            $descripcion,
            $precio,
            $duracion,
            $foto,
            $id
        ]);
    }

    public function eliminar($id){

        $sql = "UPDATE servicios
                SET estado = 0
                WHERE id = ?";

        $query = $this->conexion->prepare($sql);

        return $query->execute([$id]);
    }
}
?>