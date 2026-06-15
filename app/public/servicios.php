<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

if($_SESSION['rol'] != 'admin'){

    echo "Acceso denegado";
    exit;
}

require_once "../models/Servicio.php";
require_once "../controllers/ServicioController.php";

$modelo = new Servicio();

$servicios = $modelo->listar();

$controlador = new ServicioController();

$controlador->guardar();
$controlador->eliminar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gestión de Servicios</title>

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
        rgba(0,0,0,0.85),
        rgba(0,0,0,0.85)
    ),
    url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?q=80&w=1400&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    min-height:100vh;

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

/* FORMULARIO */

.form-box{

    background:rgba(20,20,20,0.95);

    padding:35px;

    border-radius:20px;

    margin-bottom:40px;

    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

.form-box h2{

    color:#d4af37;

    margin-bottom:25px;

    font-size:30px;
}

.form-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:20px;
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

.input-group input,
.input-group textarea{

    padding:14px;

    border:none;

    border-radius:10px;

    background:#2a2a2a;

    color:white;

    outline:none;

    transition:0.3s;
}

.input-group textarea{

    resize:none;
    height:120px;
}

.input-group input:focus,
.input-group textarea:focus{

    border:1px solid #d4af37;

    box-shadow:0 0 10px rgba(212,175,55,0.3);
}

.full{

    grid-column:1/3;
}

.btn{

    margin-top:25px;

    background:#d4af37;

    color:#111;

    border:none;

    padding:15px 30px;

    border-radius:12px;

    font-size:16px;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{

    background:#f1c94a;

    transform:scale(1.03);
}

/* TABLA */

.table-box{

    background:rgba(20,20,20,0.95);

    padding:30px;

    border-radius:20px;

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

table img{

    width:100px;
    height:90px;

    object-fit:cover;

    border-radius:10px;
}

/* BOTONES */

.actions{

    display:flex;
    justify-content:center;
    gap:10px;
}

.edit-btn,
.delete-btn{

    text-decoration:none;

    padding:10px 15px;

    border-radius:8px;

    font-size:14px;

    font-weight:bold;

    transition:0.3s;
}

.edit-btn{

    background:#2196f3;
    color:white;
}

.edit-btn:hover{

    background:#42a5f5;
}

.delete-btn{

    background:#c62828;
    color:white;
}

.delete-btn:hover{

    background:#e53935;
}

/* RESPONSIVE */

@media(max-width:850px){

    .form-grid{

        grid-template-columns:1fr;
    }

    .full{

        grid-column:1;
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

    .form-box,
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

            <i class="fa-solid fa-scissors"></i>

            <h1>
                Gestión de Servicios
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

    <!-- FORMULARIO -->

    <div class="form-box">

        <h2>
            Registrar Servicio
        </h2>

        <form
        method="POST"
        enctype="multipart/form-data"
        >

            <div class="form-grid">

                <div class="input-group">

                    <label>
                        Nombre del Servicio
                    </label>

                    <input
                    type="text"
                    name="nombre"
                    placeholder="Ej: Corte Fade"
                    required
                    >

                </div>

                <div class="input-group">

                    <label>
                        Precio
                    </label>

                    <input
                    type="number"
                    step="0.01"
                    name="precio"
                    placeholder="Bs. 50"
                    required
                    >

                </div>

                <div class="input-group full">

                    <label>
                        Descripción
                    </label>

                    <textarea
                    name="descripcion"
                    placeholder="Descripción del servicio..."
                    ></textarea>

                </div>

                <div class="input-group">

                    <label>
                        Duración
                    </label>

                    <input
                    type="number"
                    name="duracion"
                    placeholder="Duración en minutos"
                    required
                    >

                </div>

                <div class="input-group">

                    <label>
                        Imagen del Servicio
                    </label>

                    <input
                    type="file"
                    name="foto"
                    >

                </div>

            </div>

            <button
            type="submit"
            name="guardar"
            class="btn"
            >

                <i class="fa-solid fa-floppy-disk"></i>

                Guardar Servicio

            </button>

        </form>

    </div>

    <!-- TABLA -->

    <div class="table-box">

        <h2>
            Lista de Servicios
        </h2>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Duración</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($servicios as $servicio){ ?>

                <tr>

                    <td>
                        <?php echo $servicio['id']; ?>
                    </td>

                    <td>

                    <?php if($servicio['foto'] != ""){ ?>

                    <img
                    src="img/servicios/<?php echo $servicio['foto']; ?>"
                    >

                    <?php } ?>

                    </td>

                    <td>
                        <?php echo $servicio['nombre']; ?>
                    </td>

                    <td>
                        <?php echo $servicio['descripcion']; ?>
                    </td>

                    <td>

                        Bs.
                        <?php echo $servicio['precio']; ?>

                    </td>

                    <td>

                        <?php echo $servicio['duracion']; ?>
                        min

                    </td>

                    <td>

                        <div class="actions">

                            <a
                            href="editar_servicio.php?id=<?php echo $servicio['id']; ?>"
                            class="edit-btn"
                            >

                                <i class="fa-solid fa-pen"></i>

                                Editar

                            </a>

                            <a
                            href="servicios.php?eliminar=<?php echo $servicio['id']; ?>"
                            class="delete-btn"
                            >

                                <i class="fa-solid fa-trash"></i>

                                Eliminar

                            </a>

                        </div>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>