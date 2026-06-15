<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

require_once "../models/Pago.php";

$modelo = new Pago();

$pagos =
$modelo->historial($_SESSION['id']);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Historial de Pagos</title>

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
    url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    padding:30px;

    color:white;
}

/* CONTENEDOR */

.container{

    width:100%;
    max-width:1300px;

    margin:auto;
}

/* HEADER */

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

    font-size:55px;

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

    transform:scale(1.05);
}

/* TARJETAS */

.stats{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:20px;

    margin-bottom:35px;
}

.card{

    background:rgba(20,20,20,0.95);

    padding:25px;

    border-radius:18px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.3);
}

.card i{

    font-size:40px;

    color:#d4af37;

    margin-bottom:15px;
}

.card h2{

    font-size:30px;

    margin-bottom:10px;
}

.card p{

    color:#bbb;
}

/* TABLA */

.table-box{

    background:rgba(20,20,20,0.95);

    padding:30px;

    border-radius:20px;

    overflow-x:auto;

    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

.table-box h2{

    color:#d4af37;

    margin-bottom:25px;

    font-size:30px;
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

    border-bottom:1px solid rgba(255,255,255,0.08);

    transition:0.3s;
}

table tbody tr:hover{

    background:rgba(255,255,255,0.04);
}

/* BADGES */

.badge{

    background:#2e7d32;

    color:white;

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:bold;
}

/* RESPONSIVE */

@media(max-width:700px){

    .header{

        flex-direction:column;

        gap:20px;

        text-align:center;
    }

    .title h1{

        font-size:30px;
    }

    .table-box{

        padding:20px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div class="title">

            <i class="fa-solid fa-wallet"></i>

            <h1>
                Historial de Pagos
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

    <!-- ESTADISTICAS -->

    <div class="stats">

        <div class="card">

            <i class="fa-solid fa-money-bill-wave"></i>

            <h2>

                Bs.
                <?php

                $total = 0;

                foreach($pagos as $p){

                    $total += $p['monto'];
                }

                echo $total;

                ?>

            </h2>

            <p>
                Total Pagado
            </p>

        </div>

        <div class="card">

            <i class="fa-solid fa-receipt"></i>

            <h2>

                <?php echo count($pagos); ?>

            </h2>

            <p>
                Pagos Registrados
            </p>

        </div>

        <div class="card">

            <i class="fa-solid fa-circle-check"></i>

            <h2>
                100%
            </h2>

            <p>
                Pagos Confirmados
            </p>

        </div>

    </div>

    <!-- TABLA -->

    <div class="table-box">

        <h2>
            Detalle de Pagos
        </h2>

        <table>

            <thead>

                <tr>

                    <th>Servicio</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Transacción</th>
                    <th>Estado</th>
                    <th>Fecha</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($pagos as $pago){ ?>

                <tr>

                    <td>

                        <?php echo $pago['servicio']; ?>

                    </td>

                    <td>

                        <?php echo $pago['metodo_pago']; ?>

                    </td>

                    <td>

                        Bs.
                        <?php echo $pago['monto']; ?>

                    </td>

                    <td>

                        <?php echo $pago['transaccion']; ?>

                    </td>

                    <td>

                        <span class="badge">

                            Confirmado

                        </span>

                    </td>

                    <td>

                        <?php echo $pago['fecha_pago']; ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>