<?php

require_once "../models/Servicio.php";
require_once "../models/Barbero.php";

$servicioModel = new Servicio();
$barberoModel = new Barbero();

$servicios = $servicioModel->listar();
$barberos = $barberoModel->listar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Barbería EL GALÁN</title>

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
    background:#111;
    color:white;
}

/* HERO */

.hero{

    height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.75),
        rgba(0,0,0,0.75)
    ),
    url('https://images.unsplash.com/photo-1622286342621-4bd786c2447c?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    text-align:center;
    padding:20px;
}

.hero-content h1{

    font-size:60px;
    color:#d4af37;
    margin-bottom:15px;
    font-style: italic;
    font-family: "Georgia", serif;
}

.hero-content p{

    font-size:22px;
    color:#ddd;
    margin-bottom:30px;
}

.hero-buttons a{

    text-decoration:none;

    padding:15px 28px;

    border-radius:10px;

    margin:10px;

    display:inline-block;

    font-weight:bold;

    transition:0.3s;
}

.btn-login{

    background:#d4af37;
    color:#111;
}

.btn-login:hover{

    background:#f1c94a;
    transform:scale(1.05);
}

.btn-register{

    border:2px solid #d4af37;
    color:#d4af37;
}

.btn-register:hover{

    background:#d4af37;
    color:#111;
}

/* TITULOS */

.section-title{

    text-align:center;

    font-size:40px;

    color:#d4af37;

    margin-top:70px;
    margin-bottom:40px;

    font-style: italic;
    font-family: "Georgia", serif;
}
/* SERVICIOS */

.container{

    width:90%;
    max-width:1200px;

    margin:auto;
}

.cards{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:30px;
}

.card{

    background:#1b1b1b;

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 0 15px rgba(0,0,0,0.4);

    transition:0.3s;
}

.card:hover{

    transform:translateY(-8px);
}

.card img{

    width:100%;
    height:250px;

    object-fit:cover;
}

.card-content{

    padding:20px;
}

.card-content h3{

    color:#d4af37;
    margin-bottom:12px;
}

.card-content p{

    color:#ddd;
    margin-bottom:10px;

    line-height:1.5;
}

.price{

    font-size:22px;
    color:#4caf50;
    font-weight:bold;
}

.duration{

    color:#aaa;
}

/* GALERIA */

.gallery{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;

    margin-top:30px;
}

.gallery img{

    width:100%;
    height:300px;

    object-fit:cover;

    border-radius:15px;

    transition:0.3s;
}

.gallery img:hover{

    transform:scale(1.03);
}

/* BARBEROS */

.barbers{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:30px;
}

.barber-card{

    background:#1b1b1b;

    border-radius:18px;

    overflow:hidden;

    text-align:center;

    box-shadow:0 0 15px rgba(0,0,0,0.4);

    transition:0.3s;
}

.barber-card:hover{

    transform:translateY(-8px);
}

.barber-card img{

    width:100%;
    height:300px;

    object-fit:cover;
}

.barber-info{

    padding:20px;
}

.barber-info h3{

    color:#d4af37;
    margin-bottom:10px;
}

.barber-info p{

    color:#ddd;
    margin-bottom:8px;
}

/* FOOTER */

footer{

    margin-top:80px;

    background:#0b0b0b;

    padding:40px 20px;

    text-align:center;
}

footer h2{

    color:#d4af37;
    margin-bottom:10px;
}

footer p{

    color:#ccc;
    margin-bottom:8px;
}

.socials{

    margin-top:20px;
}

.socials i{

    font-size:22px;

    margin:0 10px;

    color:#d4af37;

    cursor:pointer;

    transition:0.3s;
}

.socials i:hover{

    transform:scale(1.2);
}

/* RESPONSIVE */

@media(max-width:768px){

    .hero-content h1{
        font-size:45px;
    }

    .hero-content p{
        font-size:18px;
    }

    .section-title{
        font-size:32px;
    }

}

</style>

</head>

<body>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <h1>
            BARBERÍA EL GALÁN
        </h1>

        <p>
            Estilo, elegancia y cortes profesionales
        </p>

        <div class="hero-buttons">

            <a
            href="login.php"
            class="btn-login"
            >
                Iniciar Sesión
            </a>

            <a
            href="index.php"
            class="btn-register"
            >
                Registrarse
            </a>

        </div>

    </div>

</section>

<!-- SERVICIOS -->

<div class="container">

    <h2 class="section-title">
        Nuestros Servicios
    </h2>

    <div class="cards">

    <?php foreach($servicios as $servicio){ ?>

        <div class="card">

            <?php if($servicio['foto'] != ""){ ?>

            <img
            src="img/servicios/<?php echo $servicio['foto']; ?>"
            >

            <?php } ?>

            <div class="card-content">

                <h3>
                    <?php echo $servicio['nombre']; ?>
                </h3>

                <p>
                    <?php echo $servicio['descripcion']; ?>
                </p>

                <p class="price">

                    Bs.
                    <?php echo $servicio['precio']; ?>

                </p>

                <p class="duration">

                    <i class="fa-regular fa-clock"></i>

                    <?php echo $servicio['duracion']; ?>
                    min

                </p>

            </div>

        </div>

    <?php } ?>

    </div>

</div>

<!-- GALERIA -->

<div class="container">

    <h2 class="section-title">
        Ambiente Acogedor
    </h2>

    <div class="gallery">

        <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=900&auto=format&fit=crop">

        <img src="https://images.unsplash.com/photo-1517832606299-7ae9b720a186?q=80&w=900&auto=format&fit=crop">

        <img src="https://images.unsplash.com/photo-1622287162716-f311baa1a2b8?q=80&w=900&auto=format&fit=crop">

        <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?q=80&w=900&auto=format&fit=crop">

    </div>

</div>

<!-- BARBEROS -->

<div class="container">

    <h2 class="section-title">
        Nuestros Barberos
    </h2>

    <div class="barbers">

    <?php foreach($barberos as $barbero){ ?>

        <div class="barber-card">

            <?php if($barbero['foto'] != ""){ ?>

            <img
            src="img/barberos/<?php echo $barbero['foto']; ?>"
            >

            <?php } ?>

            <div class="barber-info">

                <h3>
                    <?php echo $barbero['nombre']; ?>
                </h3>

                <p>

                    <i class="fa-solid fa-star"></i>

                    <?php echo $barbero['especialidad']; ?>

                </p>

                <p>

                    <i class="fa-solid fa-phone"></i>

                    <?php echo $barbero['telefono']; ?>

                </p>

            </div>

        </div>

    <?php } ?>

    </div>

</div>

<!-- FOOTER -->

<footer>

    <h2>
        Barbería EL GALÁN
    </h2>

    <p>
        Cortes modernos • Barba • Estilo profesional
    </p>

    <p>
        Atención de lunes a sábado
    </p>

    <div class="socials">

        <i class="fa-brands fa-facebook"></i>

        <i class="fa-brands fa-instagram"></i>

        <i class="fa-brands fa-whatsapp"></i>

    </div>

</footer>

</body>

</html>