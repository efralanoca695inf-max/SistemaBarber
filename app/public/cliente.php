<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Cliente</title>

    <!-- ICONOS -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{

            min-height: 100vh;

            background:
            linear-gradient(
                rgba(0,0,0,0.8),
                rgba(0,0,0,0.8)
            ),
            url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=1200&auto=format&fit=crop');

            background-size: cover;
            background-position: center;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .panel{

            width: 420px;

            background: rgba(20,20,20,0.92);

            padding: 40px;

            border-radius: 20px;

            box-shadow:
            0 0 25px rgba(0,0,0,0.5);

            backdrop-filter: blur(5px);

            border: 1px solid rgba(255,255,255,0.1);

            text-align: center;
        }

        .logo i{

            font-size: 60px;
            color: #d4af37;

            margin-bottom: 15px;
        }

        .panel h1{

            color: white;

            font-size: 28px;

            margin-bottom: 10px;
        }

        .panel h1 span{

            color: #d4af37;
        }

        .linea{

            width: 100%;
            height: 1px;

            background: rgba(255,255,255,0.1);

            margin: 25px 0;
        }

        .menu{

            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .menu a{

            text-decoration: none;

            background: #2b2b2b;

            color: white;

            padding: 15px;

            border-radius: 12px;

            font-size: 16px;

            transition: 0.3s;

            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu a i{

            color: #d4af37;
            font-size: 18px;
        }

        .menu a:hover{

            background: #d4af37;

            color: #111;

            transform: translateY(-3px);
        }

        .menu a:hover i{
            color: #111;
        }

        .logout{

            margin-top: 25px;
        }

        .logout a{

            text-decoration: none;

            background: #b22222;

            color: white;

            padding: 14px;

            border-radius: 12px;

            display: block;

            transition: 0.3s;
        }

        .logout a:hover{

            background: #e63946;

            transform: scale(1.03);
        }

        @media(max-width: 480px){

            .panel{
                width: 100%;
                padding: 30px;
            }

            .panel h1{
                font-size: 22px;
            }

        }

    </style>

</head>

<body>

    <div class="panel">

        <div class="logo">

            <i class="fa-solid fa-scissors"></i>

        </div>

        <h1>

            Bienvenido
            <br>

            <span>
                <?php echo $_SESSION['nombre']; ?>
            </span>

        </h1>

        <div class="linea"></div>

        <div class="menu">

            <a href="reservar.php">

                <i class="fa-solid fa-calendar-check"></i>

                Reservar cita

            </a>

            <a href="mis_reservas.php">

                <i class="fa-solid fa-book"></i>

                Mis reservas

            </a>

            <a href="pagos.php">

                <i class="fa-solid fa-credit-card"></i>

                Mis pagos

            </a>

        </div>

        <div class="logout">

            <a href="logout.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                Cerrar sesión

            </a>

        </div>

    </div>

</body>

</html>