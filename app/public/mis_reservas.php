<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
    exit();
}

require_once "../models/Reserva.php";
require_once "../controllers/ReservaController.php";

$modelo = new Reserva();

$reservas =
$modelo->misReservas($_SESSION['id']);

$controlador = new ReservaController();

$controlador->cancelar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Mis Reservas</title>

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
    url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    padding:30px;

    color:white;
}

.container{

    width:100%;
    max-width:1300px;

    margin:auto;
}

.header{

    display:flex;
    justify-content:space-between;
    align-items:center;

    flex-wrap:wrap;

    margin-bottom:35px;
}

.title{

    display:flex;
    align-items:center;
    gap:15px;
}

.title i{

    font-size:50px;

    color:#d4af37;
}

.title h1{

    font-size:40px;

    color:#d4af37;
}

.back-btn{

    text-decoration:none;

    background:#d4af37;

    color:#111;

    padding:12px 22px;

    border-radius:10px;

    font-weight:bold;

    transition:0.3s;
}

.back-btn:hover{

    background:#f1c94a;
}

.table-box{

    background:rgba(20,20,20,0.95);

    padding:30px;

    border-radius:20px;

    overflow-x:auto;

    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

table{

    width:100%;

    border-collapse:collapse;
}

table thead{

    background:#d4af37;

    color:#111;
}

table th,
table td{

    padding:16px;

    text-align:center;
}

table tbody tr{

    border-bottom:
    1px solid rgba(255,255,255,0.08);
}

table tbody tr:hover{

    background:
    rgba(255,255,255,0.04);
}

.estado{

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:bold;

    color:white;
}

.pendiente{

    background:#f57c00;
}

.confirmada{

    background:#2e7d32;
}

.cancelada{

    background:#c62828;
}

.btn{

    text-decoration:none;

    padding:8px 14px;

    border-radius:8px;

    font-size:13px;

    font-weight:bold;

    color:white;

    margin:3px;

    display:inline-block;

    transition:0.3s;
}

.btn:hover{

    transform:scale(1.05);
}

.editar{

    background:#1976d2;
}

.pagar{

    background:#2e7d32;
}

.cancelar{

    background:#c62828;
}

@media(max-width:700px){

    .header{

        flex-direction:column;

        gap:20px;

        text-align:center;
    }

    .title h1{

        font-size:30px;
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="header">

        <div class="title">

            <i class="fa-solid fa-calendar-check"></i>

            <h1>
                Mis Reservas
            </h1>

        </div>

        <a
        href="cliente.php"
        class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Volver

        </a>

    </div>

    <div class="table-box">

        <table>

            <thead>

                <tr>

                    <th>Servicio</th>
                    <th>Barbero</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Comprobante</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($reservas as $reserva){ ?>

                <tr>

                    <td>

                        <?php echo $reserva['servicio']; ?>

                    </td>

                    <td>

                        <?php echo $reserva['barbero']; ?>

                    </td>

                    <td>

                        <?php echo $reserva['fecha']; ?>

                    </td>

                    <td>

                        <?php echo $reserva['hora_inicio']; ?>

                    </td>

                    <td>

                        <span
                        class="estado <?php echo $reserva['estado']; ?>"
                        >

                            <?php echo $reserva['estado']; ?>

                        </span>

                    </td>

                    <td>

                        <?php echo $reserva['comprobante']; ?>

                    </td>

                    <td>

                    <?php if($reserva['estado'] != 'cancelada'){ ?>

                        <a
                        href="editar_reserva.php?id=<?php echo $reserva['id']; ?>"
                        class="btn editar"
                        >
                            Reprogramar
                        </a>

                        <a
                        href="pagar.php?id=<?php echo $reserva['id']; ?>"
                        class="btn pagar"
                        >
                            Pagar
                        </a>

                        <a
                        href="mis_reservas.php?cancelar=<?php echo $reserva['id']; ?>"
                        class="btn cancelar"
                        >
                            Cancelar
                        </a>

                    <?php } ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>