<?php

require_once "../config/database.php";

class Reserva {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function listarServicios(){

        $sql = "SELECT * FROM servicios
                WHERE estado = 1";

        $query = $this->conexion->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarBarberos(){

        $sql = "SELECT * FROM barberos
                WHERE estado = 1";

        $query = $this->conexion->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarHorarios(){

        $sql = "SELECT * FROM horarios";

        $query = $this->conexion->prepare($sql);

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function horarioDisponible(
        $barbero,
        $fecha,
        $horario
    ){

        $sql = "SELECT * FROM reservas
                WHERE
                barbero_id = ?
                AND fecha = ?
                AND horario_id = ?
                AND estado != 'cancelada'";

        $query = $this->conexion->prepare($sql);

        $query->execute([
            $barbero,
            $fecha,
            $horario
        ]);

        return $query->rowCount() == 0;
    }

    public function guardar(
        $usuario,
        $servicio,
        $barbero,
        $horario,
        $fecha,
        $comprobante
    ){

        $sql = "INSERT INTO reservas(
                    usuario_id,
                    servicio_id,
                    barbero_id,
                    horario_id,
                    fecha,
                    comprobante
                )
                VALUES(?,?,?,?,?,?)";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $usuario,
            $servicio,
            $barbero,
            $horario,
            $fecha,
            $comprobante
        ]);
    }

    public function misReservas($usuario){

        $sql = "SELECT
                r.*,
                s.nombre AS servicio,
                b.nombre AS barbero,
                h.hora_inicio
                FROM reservas r

                INNER JOIN servicios s
                ON r.servicio_id = s.id

                INNER JOIN barberos b
                ON r.barbero_id = b.id

                INNER JOIN horarios h
                ON r.horario_id = h.id

                WHERE usuario_id = ?

                ORDER BY fecha DESC";

        $query = $this->conexion->prepare($sql);

        $query->execute([$usuario]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    public function cancelar($id){

    $sql = "UPDATE reservas
            SET estado='cancelada'
            WHERE id=?";

    $query = $this->conexion->prepare($sql);

    return $query->execute([$id]);
}

public function obtener($id){

    $sql = "SELECT
            r.*,
            s.nombre AS servicio,
            s.precio
            FROM reservas r

            INNER JOIN servicios s
            ON r.servicio_id = s.id

            WHERE r.id=?";

    $query = $this->conexion->prepare($sql);

    $query->execute([$id]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

public function reprogramar(
    $id,
    $barbero,
    $horario,
    $fecha
){

    $sql = "UPDATE reservas
            SET
                barbero_id=?,
                horario_id=?,
                fecha=?
            WHERE id=?";

    $query = $this->conexion->prepare($sql);

    return $query->execute([
        $barbero,
        $horario,
        $fecha,
        $id
    ]);
}
public function confirmarReserva($id){

    $sql = "UPDATE reservas
            SET estado='confirmada'
            WHERE id=?";

    $query = $this->conexion->prepare($sql);

    return $query->execute([$id]);
}
public function horariosOcupados(
    $barbero,
    $fecha
){

    $sql = "SELECT horario_id
            FROM reservas
            WHERE
            barbero_id = ?
            AND fecha = ?
            AND estado != 'cancelada'";

    $query = $this->conexion->prepare($sql);

    $query->execute([
        $barbero,
        $fecha
    ]);

    return $query->fetchAll(PDO::FETCH_COLUMN);
}
    
}
?>