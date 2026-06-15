<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

if($_SESSION['rol'] != 'admin'){

    echo "Acceso denegado";
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panel Administrador</title>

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
    url('https://images.unsplash.com/photo-1512690459411-b0fdacec10fd?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:25px;
}

/* CONTENEDOR */

.admin-panel{

    width:100%;
    max-width:1000px;

    background:rgba(20,20,20,0.94);

    border-radius:25px;

    padding:45px;

    box-shadow:0 0 30px rgba(0,0,0,0.5);

    backdrop-filter:blur(6px);

    border:1px solid rgba(255,255,255,0.08);
}

/* HEADER */

.header{

    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:40px;

    flex-wrap:wrap;
}

.logo{

    display:flex;
    align-items:center;
    gap:15px;
}

.logo i{

    font-size:55px;
    color:#d4af37;
}

.logo h1{

    color:#d4af37;
    font-size:38px;
}

.user{

    color:white;
    font-size:18px;
}

.user span{

    color:#d4af37;
    font-weight:bold;
}

/* CARDS */

.cards{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:25px;
}

.card{

    background:#1f1f1f;

    border-radius:20px;

    padding:35px 25px;

    text-align:center;

    transition:0.3s;

    border:1px solid rgba(255,255,255,0.05);
}

.card:hover{

    transform:translateY(-8px);

    box-shadow:0 0 20px rgba(212,175,55,0.2);
}

.card i{

    font-size:55px;

    color:#d4af37;

    margin-bottom:20px;
}

.card h2{

    color:white;

    margin-bottom:15px;

    font-size:24px;
}

.card p{

    color:#bbb;

    margin-bottom:25px;

    line-height:1.6;
}

.card a{

    text-decoration:none;

    background:#d4af37;

    color:#111;

    padding:12px 22px;

    border-radius:10px;

    font-weight:bold;

    display:inline-block;

    transition:0.3s;
}

.card a:hover{

    background:#f1c94a;

    transform:scale(1.05);
}

/* ESTADISTICAS */

.stats{

    margin-top:45px;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(180px,1fr));

    gap:20px;
}

.stat-box{

    background:#1b1b1b;

    padding:25px;

    border-radius:15px;

    text-align:center;
}

.stat-box h3{

    color:#d4af37;

    font-size:35px;

    margin-bottom:10px;
}

.stat-box p{

    color:#ccc;
}

/* LOGOUT */

.logout{

    margin-top:45px;

    text-align:center;
}

.logout a{

    text-decoration:none;

    background:#b22222;

    color:white;

    padding:15px 28px;

    border-radius:12px;

    display:inline-block;

    font-weight:bold;

    transition:0.3s;
}

.logout a:hover{

    background:#e63946;

    transform:scale(1.05);
}

/* RESPONSIVE */

@media(max-width:700px){

    .header{

        flex-direction:column;
        gap:20px;

        text-align:center;
    }

    .logo h1{

        font-size:30px;
    }

}

</style>

</head>

<body>

<div class="admin-panel">

    <!-- HEADER -->

    <div class="header">

        <div class="logo">

            <i class="fa-solid fa-scissors"></i>

            <h1>
                Panel Admin
            </h1>

        </div>

        <div class="user">

            Bienvenido:
            <span>

                <?php echo $_SESSION['nombre']; ?>

            </span>

        </div>

    </div>

    <!-- OPCIONES -->

    <div class="cards">

        <!-- SERVICIOS -->

        <div class="card">

            <i class="fa-solid fa-scissors"></i>

            <h2>
                Servicios
            </h2>

            <p>
                Administra cortes, precios,
                descripciones y servicios
                de la barbería.
            </p>

            <a href="servicios.php">
                Gestionar
            </a>

        </div>

        <!-- BARBEROS -->

        <div class="card">

            <i class="fa-solid fa-user-tie"></i>

            <h2>
                Barberos
            </h2>

            <p>
                Gestiona información,
                especialidades y datos
                del personal.
            </p>

            <a href="barberos.php">
                Gestionar
            </a>

        </div>

        <!-- REPORTES -->

        <div class="card">

            <i class="fa-solid fa-chart-column"></i>

            <h2>
                Reportes
            </h2>

            <p>
                Visualiza estadísticas,
                reservas y reportes
                administrativos.
            </p>

            <a href="reportes.php">
                Ver Reportes
            </a>

        </div>

    </div>

    <!-- ESTADISTICAS -->

    <div class="stats">

        <div class="stat-box">

            <h3>
                +100
            </h3>

            <p>
                Clientes
            </p>

        </div>

        <div class="stat-box">

            <h3>
                +250
            </h3>

            <p>
                Reservas
            </p>

        </div>

        <div class="stat-box">

            <h3>
                5★
            </h3>

            <p>
                Atención Premium
            </p>

        </div>

    </div>

    <!-- CERRAR SESION -->

    <div class="logout">

        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar sesión

        </a>

    </div>

</div>

</body>

</html>