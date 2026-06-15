<?php

session_start();

require_once "../models/Servicio.php";
require_once "../controllers/ServicioController.php";

$modelo = new Servicio();

$servicio = $modelo->obtener($_GET['id']);

$controlador = new ServicioController();

$controlador->actualizar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Servicio</title>

<!-- ICONOS -->
<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{

    min-height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.82),
        rgba(0,0,0,0.82)
    ),
    url('https://images.unsplash.com/photo-1622287162716-f311baa1a2b8?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px;
}

/* CONTENEDOR */

.container{

    width:100%;
    max-width:1000px;

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:35px;
}

/* PANEL IZQUIERDO */

.preview{

    background:rgba(20,20,20,0.93);

    border-radius:25px;

    padding:35px;

    color:white;

    box-shadow:0 0 25px rgba(0,0,0,0.4);

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.preview i{

    font-size:65px;

    color:#d4af37;

    margin-bottom:20px;
}

.preview h1{

    color:#d4af37;

    font-size:45px;

    margin-bottom:20px;
}

.preview p{

    color:#ccc;

    line-height:1.8;

    margin-bottom:25px;

    font-size:17px;
}

.info-box{

    background:rgba(255,255,255,0.05);

    padding:18px;

    border-radius:12px;

    margin-bottom:15px;
}

.info-box strong{

    color:#d4af37;
}

/* FORMULARIO */

.form-box{

    background:rgba(20,20,20,0.95);

    border-radius:25px;

    padding:40px;

    box-shadow:0 0 25px rgba(0,0,0,0.5);
}

.form-box h2{

    color:#d4af37;

    text-align:center;

    margin-bottom:30px;

    font-size:35px;
}

.input-group{

    margin-bottom:22px;
}

.input-group label{

    display:block;

    margin-bottom:10px;

    color:#ddd;

    font-weight:bold;
}

.input-group input,
.input-group textarea{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#2b2b2b;

    color:white;

    outline:none;

    font-size:15px;

    transition:0.3s;
}

.input-group textarea{

    resize:none;

    height:130px;
}

.input-group input:focus,
.input-group textarea:focus{

    border:1px solid #d4af37;

    box-shadow:0 0 10px rgba(212,175,55,0.4);
}

/* BOTON */

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#d4af37;

    color:#111;

    font-size:17px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{

    background:#f1c94a;

    transform:scale(1.03);
}

/* RESPONSIVE */

@media(max-width:900px){

    .container{

        grid-template-columns:1fr;
    }

    .preview{

        text-align:center;
    }

}

@media(max-width:500px){

    .preview h1{

        font-size:35px;
    }

    .form-box{

        padding:25px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- PANEL IZQUIERDO -->

    <div class="preview">

        <i class="fa-solid fa-scissors"></i>

        <h1>
            Editar Servicio
        </h1>

        <p>
            Modifica la información del servicio,
            ajusta precios, duración o descripción
            para mantener actualizado el catálogo
            de la barbería.
        </p>

        <div class="info-box">

            <strong>Servicio:</strong>
            <?php echo $servicio['nombre']; ?>

        </div>

        <div class="info-box">

            <strong>Precio:</strong>
            Bs. <?php echo $servicio['precio']; ?>

        </div>

        <div class="info-box">

            <strong>Duración:</strong>
            <?php echo $servicio['duracion']; ?>
            min

        </div>

    </div>

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Actualizar Datos
        </h2>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $servicio['id']; ?>"
            >

            <div class="input-group">

                <label>
                    Nombre del Servicio
                </label>

                <input
                type="text"
                name="nombre"
                value="<?php echo $servicio['nombre']; ?>"
                >

            </div>

            <div class="input-group">

                <label>
                    Descripción
                </label>

                <textarea
                name="descripcion"
                ><?php echo $servicio['descripcion']; ?></textarea>

            </div>

            <div class="input-group">

                <label>
                    Precio
                </label>

                <input
                type="number"
                step="0.01"
                name="precio"
                value="<?php echo $servicio['precio']; ?>"
                >

            </div>

            <div class="input-group">

                <label>
                    Duración
                </label>

                <input
                type="number"
                name="duracion"
                value="<?php echo $servicio['duracion']; ?>"
                >

            </div>

            <button
            type="submit"
            name="actualizar"
            class="btn"
            >

                <i class="fa-solid fa-floppy-disk"></i>

                Actualizar Servicio

            </button>

        </form>

    </div>

</div>

</body>

</html>