```php
<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

require_once "../models/Reserva.php";
require_once "../controllers/PagoController.php";

$modelo = new Reserva();

$reserva = $modelo->obtener($_GET['id']);

$controlador = new PagoController();

$controlador->pagar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Pagar Reserva</title>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    min-height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.85),
        rgba(0,0,0,0.85)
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
    max-width:1100px;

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

.preview i.main-icon{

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

.estado{

    background:#ff9800;

    padding:12px;

    border-radius:12px;

    text-align:center;

    font-weight:bold;

    margin-top:10px;
}

.precio-box{

    text-align:center;

    font-size:45px;

    font-weight:bold;

    color:#d4af37;

    margin:25px 0;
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

.qr-card{

    background:white;

    border-radius:15px;

    padding:20px;

    text-align:center;

    margin-bottom:20px;
}

.qr-card h3{

    color:#111;

    margin-bottom:15px;
}

.qr-card img{

    max-width:220px;
}

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#2e7d32;

    color:white;

    font-size:17px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{

    background:#3d9442;

    transform:translateY(-3px);

    box-shadow:0 10px 20px rgba(46,125,50,.4);
}

.back{

    display:block;

    text-align:center;

    margin-top:20px;

    padding:14px;

    text-decoration:none;

    background:#d4af37;

    color:#111;

    border-radius:12px;

    font-weight:bold;

    transition:0.3s;
}

.back:hover{

    background:#f1c94a;
}

@media(max-width:900px){

    .container{

        grid-template-columns:1fr;
    }

    .preview{

        text-align:center;
    }
}
.metodos-pago{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:15px;

    margin-bottom:25px;
}

.metodo{

    background:#2b2b2b;

    border:2px solid transparent;

    border-radius:15px;

    padding:20px;

    text-align:center;

    cursor:pointer;

    transition:.3s;

    color:white;
}

.metodo input{

    display:none;
}

.metodo i{

    display:block;

    font-size:35px;

    color:#d4af37;

    margin-bottom:10px;
}

.metodo:hover{

    border-color:#d4af37;

    transform:translateY(-3px);
}

.metodo:has(input:checked){

    border-color:#d4af37;

    background:#3a3120;

    box-shadow:0 0 15px rgba(212,175,55,.4);
}

.detalle-pago{

    background:white;

    color:#111;

    border-radius:15px;

    padding:20px;

    text-align:center;

    margin-bottom:20px;

    min-height:200px;
}

.detalle-pago img{

    max-width:220px;
}

@media(max-width:600px){

    .metodos-pago{

        grid-template-columns:1fr;
    }
}

</style>


</head>

<body>

<div class="container">

    <!-- PANEL IZQUIERDO -->

    <div class="preview">

        <i class="fa-solid fa-credit-card main-icon"></i>

        <h1>
            Pago de Reserva
        </h1>

        <p>
            Complete el proceso de pago para confirmar
            definitivamente la reserva en la barbería.
        </p>

        <div class="info-box">

            <strong>
                <i class="fa-solid fa-receipt"></i>
                Comprobante:
            </strong>

            <br>

            <?php echo $reserva['comprobante']; ?>

        </div>
        <div class="info-box">

            <strong>
                <i class="fa-solid fa-scissors"></i>
                Servicio:
            </strong>

            <br>

            <?php echo $reserva['servicio']; ?>

        </div>

        <div class="info-box">

            <strong>
                <i class="fa-solid fa-calendar"></i>
                Fecha:
            </strong>

            <br>

            <?php echo $reserva['fecha']; ?>

        </div>

        <div class="precio-box">

        Bs. <?php echo number_format($reserva['precio'],2); ?>

    </div>

    </div>

    <!-- PANEL DERECHO -->

    <div class="form-box">

        <h2>
            Confirmar Pago
        </h2>

        <form method="POST">

            <input
            type="hidden"
            name="reserva"
            value="<?php echo $reserva['id']; ?>"
            >

            <div class="input-group">

                <label>
                    Método de Pago
                </label>

                <div class="metodos-pago">

    <label class="metodo">

        <input
        type="radio"
        name="metodo"
        value="efectivo"
        required
        >

        <i class="fa-solid fa-money-bill-wave"></i>

        <span>Efectivo</span>

    </label>

        <label class="metodo">

            <input
            type="radio"
            name="metodo"
            value="qr"
            >

            <i class="fa-solid fa-qrcode"></i>

            <span>QR</span>

        </label>

        <label class="metodo">

            <input
            type="radio"
            name="metodo"
            value="transferencia"
            >

            <i class="fa-solid fa-building-columns"></i>

            <span>Transferencia</span>

        </label>

        <label class="metodo">

            <input
            type="radio"
            name="metodo"
            value="debito"
            >

            <i class="fa-solid fa-credit-card"></i>

            <span>Tarjeta Débito</span>

        </label>

    </div>

            </div>

            <div class="input-group">

            <label>
                Monto a Pagar
            </label>

            <input
            type="number"
            step="0.01"
            name="monto"
            value="<?php echo $reserva['precio']; ?>"
            readonly
            required
            >

        </div>

            <div
            id="detallePago"
            class="detalle-pago"
            >

                Seleccione un método de pago.

            </div>

            <button
            type="submit"
            name="pagar"
            class="btn"
            >

                <i class="fa-solid fa-check"></i>

                Confirmar Pago

            </button>

        </form>

        <a
        href="mis_reservas.php"
        class="back"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Volver a Mis Reservas

        </a>

    </div>

</div>
<script>

const metodos =
document.querySelectorAll(
'input[name="metodo"]'
);

const detalle =
document.getElementById(
'detallePago'
);

metodos.forEach(metodo=>{

    metodo.addEventListener(
    'change',
    function(){

        if(this.value=="efectivo"){

            detalle.innerHTML = `
                <h3>💵 Pago en Efectivo</h3>

                <p>
                    El pago se realizará directamente
                    en la barbería al momento de
                    asistir a la cita.
                </p>
            `;
        }

        if(this.value=="qr"){

            detalle.innerHTML = `
                <h3> Pago mediante QR</h3>

                <img
                src="img/qr.png"
                alt="QR"
                >

                <p>
                    Escanee el código QR para
                    completar el pago.
                </p>
            `;
        }

        if(this.value=="transferencia"){

            detalle.innerHTML = `
                <h3>🏦 Transferencia Bancaria</h3>

                <p>

                    Banco Unión

                    <br><br>

                    Cuenta:
                    123456789

                    <br>

                    Titular:
                    Barbería El Galán

                </p>
            `;
        }

        if(this.value=="debito"){

            detalle.innerHTML = `
                <h3>💳 Tarjeta de Débito</h3>

                <p>
                    El pago se realizará mediante
                    terminal POS disponible en
                    la barbería.
                </p>
            `;
        }

    });
});

</script>
</body>

</html>
```
