<?php

require_once "../models/Usuario.php";

class AuthController {

    public function registro(){

        if($_POST){

            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $telefono = $_POST['telefono'];
            $password = $_POST['password'];

            $usuario = new Usuario();

            if($usuario->verificarCorreo($correo)){

                echo "Correo ya registrado";
                return;
            }

            $guardar = $usuario->registrar(
                $nombre,
                $correo,
                $telefono,
                $password
            );

            if($guardar){

                echo "Registro exitoso";

            }else{

                echo "Error al registrar";
            }
        }
    }

public function login(){

    $errores = [];

    if(isset($_POST['login'])){

        $correo = trim($_POST['correo']);
        $password = trim($_POST['password']);

        $usuario = new Usuario();

        $datos = $usuario->login($correo);

        if(!$datos){

            $errores['correo'] =
            "Correo no registrado";

        }else{

            if(!password_verify(
                $password,
                $datos['password']
            )){

                $errores['password'] =
                "Contraseña incorrecta";

            }else{

                session_start();

                $_SESSION['id'] =
                $datos['id'];

                $_SESSION['nombre'] =
                $datos['nombre'];

                $_SESSION['rol'] =
                $datos['rol'];

                $_SESSION['success'] =
                "Acceso permitido";

                if($datos['rol'] == 'admin'){

                    header("Location: admin.php");

                }else{

                    header("Location: cliente.php");
                }

                exit;
            }
        }
    }

    return $errores;
}
}
?>