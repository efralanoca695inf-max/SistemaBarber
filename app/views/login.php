<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barbería El Galán</title>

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
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            background:
            linear-gradient(
                rgba(0,0,0,0.75),
                rgba(0,0,0,0.75)
            ),
            url('https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=1200&auto=format&fit=crop');

            background-size: cover;
            background-position: center;
        }

        .login-container{

            width: 380px;
            padding: 40px;

            background: rgba(20,20,20,0.92);

            border-radius: 20px;

            box-shadow:
            0 0 25px rgba(0,0,0,0.5);

            backdrop-filter: blur(5px);

            border: 1px solid rgba(255,255,255,0.1);
        }

        .logo{
            text-align: center;
            margin-bottom: 25px;
        }

        .logo i{
            font-size: 55px;
            color: #d4af37;
            margin-bottom: 10px;
        }

        .logo h1{
            color: white;
            font-size: 28px;
            letter-spacing: 2px;
        }

        .logo p{
            color: #c7c7c7;
            font-size: 14px;
            margin-top: 5px;
        }

        .input-group{
            position: relative;
            margin-bottom: 22px;
        }

        .input-group i{
            position: absolute;
            left: 15px;
            top: 15px;
            color: #d4af37;
        }

        .input-group input{

            width: 100%;
            padding: 14px 14px 14px 45px;

            border: none;
            outline: none;

            border-radius: 10px;

            background: #2b2b2b;

            color: white;
            font-size: 15px;

            transition: 0.3s;
        }

        .input-group input:focus{

            border: 1px solid #d4af37;

            box-shadow:
            0 0 10px rgba(212,175,55,0.4);
        }

        .input-group input::placeholder{
            color: #aaa;
        }

        .btn-login{

            width: 100%;
            padding: 14px;

            border: none;
            border-radius: 10px;

            background: #d4af37;

            color: #111;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .btn-login:hover{

            background: #f1c94a;

            transform: scale(1.03);
        }

        .extra{
            text-align: center;
            margin-top: 18px;
        }

        .extra a{
            color: #d4af37;
            text-decoration: none;
            font-size: 14px;
        }

        .extra a:hover{
            text-decoration: underline;
        }

        @media(max-width: 420px){

            .login-container{
                width: 90%;
                padding: 30px;
            }

        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="logo">

            <i class="fa-solid fa-scissors"></i>

            <h1>BARBERÍA</h1>

            <p>El Galán</p>

        </div>
        

        <form method="POST">

            <div class="input-group">

                <i class="fa-solid fa-envelope"></i>

                <input
                    type="email"
                    name="correo"
                    placeholder="Correo electrónico"
                    required

                    value="<?php
                    echo $_POST['correo']
                    ?? '';
                    ?>"

                    style="<?php

                    if(isset($errores['correo'])){

                        echo '
                        border:1px solid #ff4d4d;
                        ';
                    }

                    ?>"
                >
                <?php if(isset($errores['correo'])){ ?>

                <p
                style="
                color:#ff4d4d;
                font-size:13px;
                margin-top:8px;
                "
                >

                <?php
                echo $errores['correo'];
                ?>

                </p>

                <?php } ?>
            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input
                    type="password"
                    name="password"
                    placeholder="Contraseña"
                    required

                    style="<?php

                    if(isset($errores['password'])){

                        echo '
                        border:1px solid #ff4d4d;
                        ';
                    }

                    ?>"
                >
                <?php if(isset($errores['password'])){ ?>

                <p
                style="
                color:#ff4d4d;
                font-size:13px;
                margin-top:8px;
                "
                >

                <?php
                echo $errores['password'];
                ?>

                </p>

                <?php } ?>

            </div>

            <button
                type="submit"
                name="login"
                class="btn-login"
            >
                <i class="fa-solid fa-right-to-bracket"></i>
                Ingresar
            </button>

        </form>

        <div class="extra">

            <a href="#">
                ¿Olvidaste tu contraseña?
            </a>

        </div>

    </div>

</body>

</html>