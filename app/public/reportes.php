<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

if($_SESSION['rol'] != 'admin'){

    echo "Acceso denegado";
    exit;
}

require_once "../models/Reporte.php";

$modelo = new Reporte();

$citas = [];
$ingresos = [];

$inicio = "";
$fin = "";

if(isset($_POST['buscar'])){

    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];

    $citas =
    $modelo->reporteCitas(
        $inicio,
        $fin
    );

    $ingresos =
    $modelo->reporteIngresos(
        $inicio,
        $fin
    );
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reportes Administrativos</title>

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

    background:
    linear-gradient(
        rgba(0,0,0,0.88),
        rgba(0,0,0,0.88)
    ),
    url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    min-height:100vh;

    padding:30px;

    color:white;
}

/* CONTENEDOR */

.container{

    width:100%;
    max-width:1400px;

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

/* FILTRO */

.filter-box{

    background:rgba(20,20,20,0.95);

    padding:30px;

    border-radius:20px;

    margin-bottom:35px;

    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

.filter-box h2{

    color:#d4af37;

    margin-bottom:25px;

    font-size:30px;
}

.form-grid{

    display:grid;

    grid-template-columns:1fr 1fr auto;

    gap:20px;

    align-items:end;
}

.input-group{

    display:flex;
    flex-direction:column;
}

.input-group label{

    margin-bottom:10px;

    color:#ddd;

    font-weight:bold;
}

.input-group input{

    padding:14px;

    border:none;

    border-radius:10px;

    background:#2a2a2a;

    color:white;

    outline:none;

    transition:0.3s;
}

.input-group input:focus{

    border:1px solid #d4af37;

    box-shadow:0 0 10px rgba(212,175,55,0.3);
}

.btn{

    background:#d4af37;

    color:#111;

    border:none;

    padding:15px 25px;

    border-radius:12px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;

    text-decoration:none;

    display:inline-flex;

    align-items:center;

    gap:10px;
}

.btn:hover{

    background:#f1c94a;

    transform:scale(1.03);
}

/* CARDS */

.stats{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:20px;

    margin-bottom:35px;
}

.stat-card{

    background:rgba(20,20,20,0.95);

    padding:25px;

    border-radius:18px;

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.3);
}

.stat-card i{

    font-size:40px;

    color:#d4af37;

    margin-bottom:15px;
}

.stat-card h3{

    font-size:30px;

    color:white;

    margin-bottom:8px;
}

.stat-card p{

    color:#bbb;
}

/* TABLAS */

.table-box{

    background:rgba(20,20,20,0.95);

    padding:30px;

    border-radius:20px;

    margin-bottom:35px;

    overflow-x:auto;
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

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;

    font-weight:bold;
}

.completado{

    background:#2e7d32;
    color:white;
}

.pendiente{

    background:#f9a825;
    color:#111;
}

/* RESPONSIVE */

@media(max-width:900px){

    .form-grid{

        grid-template-columns:1fr;
    }

}

@media(max-width:650px){

    .header{

        flex-direction:column;
        gap:20px;

        text-align:center;
    }

    .title h1{

        font-size:30px;
    }

    .filter-box,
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

            <i class="fa-solid fa-chart-column"></i>

            <h1>
                Reportes Administrativos
            </h1>

        </div>

        <a
        href="admin.php"
        class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Volver

        </a>

    </div>

    <!-- FILTRO -->

    <div class="filter-box">

        <h2>
            Generar Reportes
        </h2>

        <form method="POST">

            <div class="form-grid">

                <!-- FECHA INICIO -->

                <div class="input-group">

                    <label>
                        Fecha Inicio
                    </label>

                    <input
                    type="date"
                    name="inicio"
                    required
                    value="<?php echo $inicio; ?>"
                    >

                </div>

                <!-- FECHA FIN -->

                <div class="input-group">

                    <label>
                        Fecha Fin
                    </label>

                    <input
                    type="date"
                    name="fin"
                    required
                    value="<?php echo $fin; ?>"
                    >

                </div>

                <!-- BOTONES -->

                <div
                style="
                display:flex;
                gap:15px;
                flex-wrap:wrap;
                "
                >

                    <!-- GENERAR -->

                    <button
                    type="submit"
                    name="buscar"
                    class="btn"
                    >

                        <i class="fa-solid fa-magnifying-glass"></i>

                        Generar

                    </button>

                    <!-- PDF -->

                    <?php if(isset($_POST['buscar'])){ ?>

                    <a
                    href="pdf_reportes.php?inicio=<?php echo $inicio; ?>&fin=<?php echo $fin; ?>"
                    class="btn"
                    target="_blank"
                    >

                        <i class="fa-solid fa-file-pdf"></i>

                        Descargar PDF

                    </a>

                    <?php } ?>

                </div>

            </div>

        </form>

    </div>

    <!-- ESTADISTICAS -->

    <div class="stats">

        <div class="stat-card">

            <i class="fa-solid fa-calendar-check"></i>

            <h3>
                <?php echo count($citas); ?>
            </h3>

            <p>
                Total de Citas
            </p>

        </div>

        <div class="stat-card">

            <i class="fa-solid fa-money-bill-wave"></i>

            <h3>

                Bs.
                <?php

                $total = 0;

                foreach($ingresos as $i){

                    $total += $i['monto'];
                }

                echo $total;

                ?>

            </h3>

            <p>
                Ingresos Totales
            </p>

        </div>

        <div class="stat-card">

            <i class="fa-solid fa-user-tie"></i>

            <h3>
                <?php echo count($ingresos); ?>
            </h3>

            <p>
                Pagos Registrados
            </p>

        </div>

    </div>

    <!-- REPORTE CITAS -->

    <div class="table-box">

        <h2>
            Reporte de Citas
        </h2>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Barbero</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($citas as $cita){ ?>

                <tr>

                    <td>
                        <?php echo $cita['id']; ?>
                    </td>

                    <td>
                        <?php echo $cita['cliente']; ?>
                    </td>

                    <td>
                        <?php echo $cita['servicio']; ?>
                    </td>

                    <td>
                        <?php echo $cita['barbero']; ?>
                    </td>

                    <td>
                        <?php echo $cita['fecha']; ?>
                    </td>

                    <td>
                        <?php echo $cita['hora_inicio']; ?>
                    </td>

                    <td>

                        <span class="badge <?php echo strtolower($cita['estado']); ?>">

                            <?php echo $cita['estado']; ?>

                        </span>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <!-- REPORTE INGRESOS -->

    <div class="table-box">

        <h2>
            Reporte de Ingresos
        </h2>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Transacción</th>
                    <th>Fecha</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($ingresos as $ingreso){ ?>

                <tr>

                    <td>
                        <?php echo $ingreso['id']; ?>
                    </td>

                    <td>
                        <?php echo $ingreso['servicio']; ?>
                    </td>

                    <td>
                        <?php echo $ingreso['metodo_pago']; ?>
                    </td>

                    <td>

                        Bs.
                        <?php echo $ingreso['monto']; ?>

                    </td>

                    <td>
                        <?php echo $ingreso['transaccion']; ?>
                    </td>

                    <td>
                        <?php echo $ingreso['fecha_pago']; ?>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>