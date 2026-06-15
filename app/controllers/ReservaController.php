<?php

require_once "../models/Reserva.php";

class ReservaController {

    public function guardar(){

        if(isset($_POST['reservar'])){

            session_start();

            $modelo = new Reserva();

            $disponible =
            $modelo->horarioDisponible(
                $_POST['barbero'],
                $_POST['fecha'],
                $_POST['horario']
            );

            if(!$disponible){

                echo "Horario no disponible";
                return;
            }

            $comprobante =
            "RES-" . time();

            $guardar =
            $modelo->guardar(
                $_SESSION['id'],
                $_POST['servicio'],
                $_POST['barbero'],
                $_POST['horario'],
                $_POST['fecha'],
                $comprobante
            );

            if($guardar){

                echo "Reserva realizada correctamente";
            }
        }
    }
    public function cancelar(){

    if(isset($_GET['cancelar'])){

        $modelo = new Reserva();

        $modelo->cancelar($_GET['cancelar']);

        header("Location: mis_reservas.php");
    }
}

public function reprogramar(){

    if(isset($_POST['reprogramar'])){

        $modelo = new Reserva();

        $disponible =
        $modelo->horarioDisponible(
            $_POST['barbero'],
            $_POST['fecha'],
            $_POST['horario']
        );

        if(!$disponible){

            echo "Horario ocupado";
            return;
        }

        $modelo->reprogramar(
            $_POST['id'],
            $_POST['barbero'],
            $_POST['horario'],
            $_POST['fecha']
        );

        header("Location: mis_reservas.php");
    }
}
}
?>