<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

require_once "../models/Reserva.php";
require_once "../controllers/ReservaController.php";

$modelo = new Reserva();

$servicios = $modelo->listarServicios();
$barberos = $modelo->listarBarberos();
$horarios = $modelo->listarHorarios();

$controlador = new ReservaController();

$controlador->guardar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reservar Cita</title>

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
    url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:30px;
}

.container{

    width:100%;
    max-width:1100px;

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:40px;
}

/* PANEL IZQUIERDO */

.info{

    color:white;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.logo{

    margin-bottom:20px;
}

.logo i{

    font-size:60px;
    color:#d4af37;
}

.info h1{

    font-size:55px;
    color:#d4af37;

    margin-bottom:20px;
}

.info p{

    font-size:18px;
    color:#ddd;

    line-height:1.7;

    margin-bottom:25px;
}

.features{

    display:flex;
    flex-direction:column;
    gap:15px;
}

.features div{

    background:rgba(255,255,255,0.06);

    padding:15px;

    border-radius:12px;

    border:1px solid rgba(255,255,255,0.08);
}

.features i{

    color:#d4af37;
    margin-right:10px;
}

/* FORMULARIO */

.form-box{

    background:rgba(20,20,20,0.94);

    padding:40px;

    border-radius:20px;

    box-shadow:0 0 25px rgba(0,0,0,0.4);

    backdrop-filter:blur(6px);
}

.form-box h2{

    color:#d4af37;

    text-align:center;

    margin-bottom:30px;

    font-size:32px;
}

.input-group{

    margin-bottom:22px;
}

.input-group label{

    display:block;

    margin-bottom:10px;

    color:white;

    font-weight:bold;
}

.input-group select,
.input-group input{

    width:100%;

    padding:14px;

    border:none;

    border-radius:10px;

    background:#2b2b2b;

    color:white;

    font-size:15px;

    outline:none;

    transition:0.3s;
}

.input-group select:focus,
.input-group input:focus{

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

/* CARDS */

.preview{

    margin-top:30px;

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:15px;
}

.preview-card{

    background:rgba(255,255,255,0.05);

    padding:15px;

    border-radius:12px;

    text-align:center;
}

.preview-card i{

    font-size:30px;

    color:#d4af37;

    margin-bottom:10px;
}

.preview-card h3{

    color:white;
    margin-bottom:5px;
}

.preview-card p{

    color:#ccc;
    font-size:14px;
}

/* RESPONSIVE */

@media(max-width:900px){

    .container{

        grid-template-columns:1fr;
    }

    .info{

        text-align:center;
    }

    .info h1{

        font-size:42px;
    }

}

@media(max-width:500px){

    .form-box{

        padding:25px;
    }

    .preview{

        grid-template-columns:1fr;
    }

    .info h1{

        font-size:34px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- INFORMACION -->

    <div class="info">

        <div class="logo">

            <i class="fa-solid fa-scissors"></i>

        </div>

        <h1>
            Reserva Tu Estilo
        </h1>

        <p>
            Agenda tu cita en Barbería EL GALÁN y disfruta
            de cortes modernos, afeitados profesionales
            y atención personalizada.
        </p>

        <div class="features">

            <div>
                <i class="fa-solid fa-star"></i>
                Barberos profesionales
            </div>

            <div>
                <i class="fa-solid fa-clock"></i>
                Horarios cómodos y rápidos
            </div>

            <div>
                <i class="fa-solid fa-fire"></i>
                Cortes modernos y clásicos
            </div>

        </div>

        <div class="preview">

            <div class="preview-card">

                <i class="fa-solid fa-user"></i>

                <h3>Corte Clásico</h3>

                <p>Elegancia y estilo profesional</p>

            </div>

            <div class="preview-card">

                <i class="fa-solid fa-crown"></i>

                <h3>Premium</h3>

                <p>Atención exclusiva y detallada</p>

            </div>

        </div>

    </div>

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Reservar Cita
        </h2>

        <form method="POST">

            <div class="input-group">

                <label>
                    <i class="fa-solid fa-scissors"></i>
                    Servicio
                </label>

                <select
                name="servicio"
                required
                >

                    <option value="">
                        Seleccione
                    </option>

                    <?php foreach($servicios as $servicio){ ?>

                    <option
                    value="<?php echo $servicio['id']; ?>"
                    >

                        <?php
                        echo $servicio['nombre'];
                        ?>

                        -

                        Bs.
                        <?php
                        echo $servicio['precio'];
                        ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="input-group">

                <label>
                    <i class="fa-solid fa-user"></i>
                    Barbero
                </label>

                <select
                name="barbero"
                id="barbero"
                required
                >

                    <option value="">
                        Seleccione
                    </option>

                    <?php foreach($barberos as $barbero){ ?>

                    <option
                    value="<?php echo $barbero['id']; ?>"
                    >

                        <?php
                        echo $barbero['nombre'];
                        ?>

                        -

                        <?php
                        echo $barbero['especialidad'];
                        ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="input-group">

                <label>
                    <i class="fa-solid fa-calendar"></i>
                    Fecha
                </label>

                <input
                type="date"
                name="fecha"
                id="fecha"
                required
                >

            </div>

            <div class="input-group">

                <label>Horario</label>

                <br>

                <select
                name="horario"
                id="horario"
                required
                >

                <option value="">
                Seleccione barbero y fecha
                </option>

                </select>

            </div>

            <button
            type="submit"
            name="reservar"
            class="btn"
            >

                <i class="fa-solid fa-calendar-check"></i>

                Reservar Ahora

            </button>

        </form>

    </div>

</div>
<script>

const barbero =
document.getElementById("barbero");

const fecha =
document.getElementById("fecha");

const horario =
document.getElementById("horario");

function cargarHorarios(){

    if(
        barbero.value != ""
        &&
        fecha.value != ""
    ){

        fetch(
        "horarios.php?barbero="
        + barbero.value
        + "&fecha="
        + fecha.value
        )

        .then(response =>
            response.text()
        )

        .then(data => {

            horario.innerHTML = data;
        });
    }
}

barbero.addEventListener(
    "change",
    cargarHorarios
);

fecha.addEventListener(
    "change",
    cargarHorarios
);

</script>

</body>

</html>