<?php

session_start();

require_once "../models/Barbero.php";
require_once "../controllers/BarberoController.php";

$modelo = new Barbero();

$barbero = $modelo->obtener($_GET['id']);

$controlador = new BarberoController();

$controlador->actualizar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Barbero</title>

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
        rgba(0,0,0,0.85),
        rgba(0,0,0,0.85)
    ),
    url('https://images.unsplash.com/photo-1512690459411-b0fdacec10fd?q=80&w=1400&auto=format&fit=crop');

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
    max-width:1100px;

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:35px;
}

/* PANEL IZQUIERDO */

.preview{

    background:rgba(20,20,20,0.94);

    border-radius:25px;

    padding:40px;

    color:white;

    box-shadow:0 0 25px rgba(0,0,0,0.4);

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    text-align:center;
}

.preview i{

    font-size:65px;

    color:#d4af37;

    margin-bottom:20px;
}

.preview h1{

    color:#d4af37;

    font-size:42px;

    margin-bottom:18px;
}

.preview p{

    color:#ccc;

    line-height:1.8;

    margin-bottom:25px;

    font-size:16px;
}

.preview img{

    width:180px;
    height:180px;

    object-fit:cover;

    border-radius:50%;

    border:4px solid #d4af37;

    margin-bottom:25px;

    box-shadow:0 0 20px rgba(212,175,55,0.3);
}

.badge{

    background:#d4af37;

    color:#111;

    padding:10px 18px;

    border-radius:25px;

    font-weight:bold;

    margin-top:10px;
}

/* FORMULARIO */

.form-box{

    background:rgba(20,20,20,0.96);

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

.input-group input{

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

.input-group input:focus{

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

}

@media(max-width:500px){

    .preview h1{

        font-size:34px;
    }

    .preview img{

        width:140px;
        height:140px;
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

        <i class="fa-solid fa-user-tie"></i>

        <h1>
            Editar Barbero
        </h1>

        <p>
            Actualiza los datos del barbero,
            cambia especialidades, teléfono
            o fotografía del personal de la barbería.
        </p>

        <?php if($barbero['foto'] != ""){ ?>

        <img
        src="img/barberos/<?php echo $barbero['foto']; ?>"
        >

        <?php } ?>

        <h2>

            <?php echo $barbero['nombre']; ?>

        </h2>

        <div class="badge">

            <?php echo $barbero['especialidad']; ?>

        </div>

    </div>

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Actualizar Información
        </h2>

        <form
        method="POST"
        enctype="multipart/form-data"
        >

            <input
            type="hidden"
            name="id"
            value="<?php echo $barbero['id']; ?>"
            >

            <div class="input-group">

                <label>
                    Nombre Completo
                </label>

                <input
                type="text"
                name="nombre"
                value="<?php echo $barbero['nombre']; ?>"
                >

            </div>

            <div class="input-group">

                <label>
                    Especialidad
                </label>

                <input
                type="text"
                name="especialidad"
                value="<?php echo $barbero['especialidad']; ?>"
                >

            </div>

            <div class="input-group">

                <label>
                    Teléfono
                </label>

                <input
                type="text"
                name="telefono"
                value="<?php echo $barbero['telefono']; ?>"
                >

            </div>

            <div class="input-group">

                <label>
                    Nueva Foto
                </label>

                <input
                type="file"
                name="foto"
                >

            </div>

            <button
            type="submit"
            name="actualizar"
            class="btn"
            >

                <i class="fa-solid fa-floppy-disk"></i>

                Actualizar Barbero

            </button>

        </form>

    </div>

</div>

</body>

</html>