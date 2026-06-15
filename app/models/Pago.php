<?php

require_once "../config/database.php";

class Pago {

    private $conexion;

    public function __construct(){

        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function guardar(
        $reserva,
        $metodo,
        $monto,
        $transaccion
    ){

        $sql = "INSERT INTO pagos(
                    reserva_id,
                    metodo_pago,
                    monto,
                    estado,
                    transaccion
                )
                VALUES(
                    ?,
                    ?,
                    ?,
                    'pagado',
                    ?
                )";

        $query = $this->conexion->prepare($sql);

        return $query->execute([
            $reserva,
            $metodo,
            $monto,
            $transaccion
        ]);
    }

    public function historial($usuario){

        $sql = "SELECT
                p.*,
                s.nombre AS servicio

                FROM pagos p

                INNER JOIN reservas r
                ON p.reserva_id = r.id

                INNER JOIN servicios s
                ON r.servicio_id = s.id

                WHERE r.usuario_id = ?

                ORDER BY p.fecha_pago DESC";

        $query = $this->conexion->prepare($sql);

        $query->execute([$usuario]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>