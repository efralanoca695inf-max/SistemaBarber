<?php

require_once "../models/Pago.php";
require_once "../models/Reserva.php";

class PagoController {

    public function pagar(){

        if(isset($_POST['pagar'])){

            $transaccion =
            "PAY-" . time();

            $pago = new Pago();

            $guardar =
            $pago->guardar(
                $_POST['reserva'],
                $_POST['metodo'],
                $_POST['monto'],
                $transaccion
            );

            if($guardar){

                $reserva = new Reserva();

                $reserva->confirmarReserva(
                    $_POST['reserva']
                );

                echo "Pago realizado correctamente";
            }
        }
    }
}
?>