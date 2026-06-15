<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registro de Clientes</title>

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

    padding:25px;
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

.info-panel{

    background:rgba(20,20,20,0.94);

    border-radius:25px;

    padding:45px;

    color:white;

    display:flex;
    flex-direction:column;
    justify-content:center;

    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

.logo{

    display:flex;
    align-items:center;
    gap:15px;

    margin-bottom:25px;
}

.logo i{

    font-size:60px;

    color:#d4af37;
}

.logo h1{

    font-size:42px;

    color:#d4af37;
}

.info-panel p{

    color:#ccc;

    line-height:1.9;

    margin-bottom:30px;

    font-size:16px;
}

/* BENEFICIOS */

.features{

    display:flex;
    flex-direction:column;

    gap:18px;
}

.feature{

    display:flex;
    align-items:center;

    gap:15px;

    background:rgba(255,255,255,0.05);

    padding:15px;

    border-radius:12px;
}

.feature i{

    color:#d4af37;

    font-size:22px;
}

/* FORMULARIO */

.form-box{

    background:rgba(20,20,20,0.96);

    border-radius:25px;

    padding:45px;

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

    position:relative;
}

.input-group i{

    position:absolute;

    left:15px;
    top:18px;

    color:#d4af37;
}

.input-group input{

    width:100%;

    padding:15px 15px 15px 48px;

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

/* LOGIN */

.login-link{

    text-align:center;

    margin-top:25px;

    color:#ccc;
}

.login-link a{

    color:#d4af37;

    text-decoration:none;

    font-weight:bold;
}

.login-link a:hover{

    text-decoration:underline;
}

/* RESPONSIVE */

@media(max-width:950px){

    .container{

        grid-template-columns:1fr;
    }

    .info-panel{

        text-align:center;
    }

    .logo{

        justify-content:center;
    }

}

@media(max-width:500px){

    .logo h1{

        font-size:34px;
    }

    .form-box,
    .info-panel{

        padding:28px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- PANEL IZQUIERDO -->

    <div class="info-panel">

        <div class="logo">

            <i class="fa-solid fa-scissors"></i>

            <h1>
                EL GALÁN
            </h1>

        </div>

        <p>
            Regístrate y disfruta de una experiencia
            premium en nuestra barbería. Reserva citas,
            visualiza tus servicios y mantén el control
            de tus cortes favoritos.
        </p>

        <div class="features">

            <div class="feature">

                <i class="fa-solid fa-calendar-check"></i>

                <span>
                    Reserva citas online fácilmente
                </span>

            </div>

            <div class="feature">

                <i class="fa-solid fa-star"></i>

                <span>
                    Atención profesional y moderna
                </span>

            </div>

            <div class="feature">

                <i class="fa-solid fa-user-tie"></i>

                <span>
                    Barberos especializados
                </span>

            </div>

        </div>

    </div>

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Crear Cuenta
        </h2>

        <form method="POST">

            <div class="input-group">

                <i class="fa-solid fa-user"></i>

                <input
                type="text"
                name="nombre"
                placeholder="Nombre completo"
                required
                >

            </div>

            <div class="input-group">

                <i class="fa-solid fa-envelope"></i>

                <input
                type="email"
                name="correo"
                placeholder="Correo electrónico"
                required
                >

            </div>

            <div class="input-group">

                <i class="fa-solid fa-phone"></i>

                <input
                type="text"
                name="telefono"
                placeholder="Número de teléfono"
                required
                >

            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input
                type="password"
                name="password"
                placeholder="Contraseña"
                required
                >

            </div>

            <button type="submit" class="btn">

                <i class="fa-solid fa-user-plus"></i>

                Registrarse

            </button>

        </form>

        <div class="login-link">

            ¿Ya tienes cuenta?

            <a href="login.php">
                Iniciar sesión
            </a>

        </div>

    </div>

</div>

</body>

</html>