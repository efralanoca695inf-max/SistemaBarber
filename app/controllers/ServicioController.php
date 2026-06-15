<?php

require_once "../models/Servicio.php";

class ServicioController {

    public function guardar(){

    if(isset($_POST['guardar'])){

        $foto = "";

        if($_FILES['foto']['name'] != ""){

            $foto = time() . "_" .
            $_FILES['foto']['name'];

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                "img/servicios/" . $foto
            );
        }

        $modelo = new Servicio();

        $modelo->guardar(
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['duracion'],
            $foto
        );

        header("Location: servicios.php");
    }
}

    public function actualizar(){

    if(isset($_POST['actualizar'])){

        $modelo = new Servicio();

        $servicioActual =
        $modelo->obtener($_POST['id']);
        

        $foto = $servicioActual['foto'];

        if($_FILES['foto']['name'] != ""){

            $foto = time() . "_" .
            $_FILES['foto']['name'];

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                "img/servicios/" . $foto
            );
        }

        $modelo->actualizar(
            $_POST['id'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['duracion'],
            $foto
        );

        header("Location: servicios.php");
    }
}

    public function eliminar(){

        if(isset($_GET['eliminar'])){

            $modelo = new Servicio();

            $modelo->eliminar($_GET['eliminar']);

            header("Location: servicios.php");
        }
    }
}
?>