```php
<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

require_once "../models/Reserva.php";
require_once "../controllers/ReservaController.php";

$modelo = new Reserva();

$reserva = $modelo->obtener($_GET['id']);

$barberos = $modelo->listarBarberos();

$horarios = $modelo->listarHorarios();

$controlador = new ReservaController();

$controlador->reprogramar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reprogramar Reserva</title>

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
    url('https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px;
}

.container{

    width:100%;
    max-width:1000px;

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:35px;
}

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

    font-size:42px;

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
.input-group select{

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

.input-group input:focus,
.input-group select:focus{

    border:1px solid #d4af37;

    box-shadow:0 0 10px rgba(212,175,55,0.4);
}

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

        font-size:32px;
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

        <i class="fa-solid fa-calendar-check"></i>

        <h1>
            Reprogramar Reserva
        </h1>

        <p>
            Actualiza la fecha, horario o barbero asignado
            para reorganizar las citas de los clientes de
            forma rápida y sencilla.
        </p>

        <div class="info-box">

            <strong>ID Reserva:</strong>
            <?php echo $reserva['id']; ?>

        </div>

        <div class="info-box">

            <strong>Fecha Actual:</strong>
            <?php echo $reserva['fecha']; ?>

        </div>

        <div class="info-box">

            <strong>Estado:</strong>
            Reserva Programada

        </div>

    </div>

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Actualizar Reserva
        </h2>

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $reserva['id']; ?>"
            >

            <div class="input-group">

                <label>
                    Barbero
                </label>

                <select
                name="barbero"
                required
                >

                    <?php foreach($barberos as $barbero){ ?>

                    <option
                    value="<?php echo $barbero['id']; ?>"

                    <?php
                    if($barbero['id'] == $reserva['barbero_id']){
                        echo "selected";
                    }
                    ?>

                    >

                        <?php echo $barbero['nombre']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="input-group">

                <label>
                    Nueva Fecha
                </label>

                <input
                type="date"
                name="fecha"
                value="<?php echo $reserva['fecha']; ?>"
                required
                >

            </div>

            <div class="input-group">

                <label>
                    Horario
                </label>

                <select
                name="horario"
                required
                >

                    <?php foreach($horarios as $horario){ ?>

                    <option
                    value="<?php echo $horario['id']; ?>"

                    <?php
                    if($horario['id'] == $reserva['horario_id']){
                        echo "selected";
                    }
                    ?>

                    >

                        <?php echo $horario['hora_inicio']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <button
            type="submit"
            name="reprogramar"
            class="btn"
            >

                <i class="fa-solid fa-calendar-days"></i>

                Actualizar Reserva

            </button>

        </form>

    </div>

</div>

</body>

</html>
```
