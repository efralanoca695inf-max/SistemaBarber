<?php

require_once "../config/database.php";

class Reporte {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function reporteCitas(
        $inicio,
        $fin
    ){

        $sql = "SELECT

                r.id,
                u.nombre AS cliente,
                s.nombre AS servicio,
                b.nombre AS barbero,
                r.fecha,
                h.hora_inicio,
                r.estado

                FROM reservas r

                INNER JOIN usuarios u
                ON r.usuario_id = u.id

                INNER JOIN servicios s
                ON r.servicio_id = s.id

                INNER JOIN barberos b
                ON r.barbero_id = b.id

                INNER JOIN horarios h
                ON r.horario_id = h.id

                WHERE r.fecha
                BETWEEN ? AND ?

                ORDER BY r.fecha ASC";

        $query = $this->conexion->prepare($sql);

        $query->execute([
            $inicio,
            $fin
        ]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reporteIngresos(
        $inicio,
        $fin
    ){

        $sql = "SELECT

                p.id,
                s.nombre AS servicio,
                p.metodo_pago,
                p.monto,
                p.transaccion,
                p.fecha_pago

                FROM pagos p

                INNER JOIN reservas r
                ON p.reserva_id = r.id

                INNER JOIN servicios s
                ON r.servicio_id = s.id

                WHERE DATE(p.fecha_pago)
                BETWEEN ? AND ?

                ORDER BY p.fecha_pago DESC";

        $query = $this->conexion->prepare($sql);

        $query->execute([
            $inicio,
            $fin
        ]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>