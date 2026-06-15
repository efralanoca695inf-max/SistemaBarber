<?php

require_once "../models/Barbero.php";

class BarberoController {

    public function guardar(){

        if(isset($_POST['guardar'])){

            $foto = "";

            if($_FILES['foto']['name'] != ""){

                $foto = time() . "_" .
                $_FILES['foto']['name'];

                move_uploaded_file(
                    $_FILES['foto']['tmp_name'],
                    "img/barberos/" . $foto
                );
            }

            $modelo = new Barbero();

            $modelo->guardar(
                $_POST['nombre'],
                $_POST['especialidad'],
                $_POST['telefono'],
                $foto
            );

            header("Location: barberos.php");
        }
    }

    public function actualizar(){

        if(isset($_POST['actualizar'])){

            $modelo = new Barbero();

            $barberoActual =
            $modelo->obtener($_POST['id']);

            $foto = $barberoActual['foto'];

            if($_FILES['foto']['name'] != ""){

                $foto = time() . "_" .
                $_FILES['foto']['name'];

                move_uploaded_file(
                    $_FILES['foto']['tmp_name'],
                    "img/barberos/" . $foto
                );
            }

            $modelo->actualizar(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['especialidad'],
                $_POST['telefono'],
                $foto
            );

            header("Location: barberos.php");
        }
    }

    public function eliminar(){

        if(isset($_GET['eliminar'])){

            $modelo = new Barbero();

            $modelo->eliminar($_GET['eliminar']);

            header("Location: barberos.php");
        }
    }
}
?>