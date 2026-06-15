<?php

session_start();

if(!isset($_SESSION['id'])){

    header("Location: login.php");
}

if($_SESSION['rol'] != 'admin'){

    echo "Acceso denegado";
    exit;
}

require_once "../../vendor/autoload.php";
require_once "../models/Reporte.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$modelo = new Reporte();

$inicio = $_GET['inicio'];
$fin = $_GET['fin'];

$citas = $modelo->reporteCitas($inicio, $fin);
$ingresos = $modelo->reporteIngresos($inicio, $fin);

$total = 0;

foreach($ingresos as $i){

    $total += $i['monto'];
}

/* HTML DEL PDF */

$html = '

<h1 style="text-align:center;color:#d4af37;">
Reporte Administrativo
</h1>

<h3>
Desde: '.$inicio.' | Hasta: '.$fin.'
</h3>

<hr>

<h2>
Reporte de Citas
</h2>

<table
width="100%"
border="1"
cellspacing="0"
cellpadding="8"
>

<tr style="background:#d4af37;">

<th>ID</th>
<th>Cliente</th>
<th>Servicio</th>
<th>Barbero</th>
<th>Fecha</th>
<th>Hora</th>
<th>Estado</th>

</tr>

';

foreach($citas as $c){

    $html .= '

    <tr>

    <td>'.$c['id'].'</td>
    <td>'.$c['cliente'].'</td>
    <td>'.$c['servicio'].'</td>
    <td>'.$c['barbero'].'</td>
    <td>'.$c['fecha'].'</td>
    <td>'.$c['hora_inicio'].'</td>
    <td>'.$c['estado'].'</td>

    </tr>

    ';
}

$html .= '

</table>

<br><br>

<h2>
Reporte de Ingresos
</h2>

<table
width="100%"
border="1"
cellspacing="0"
cellpadding="8"
>

<tr style="background:#d4af37;">

<th>ID</th>
<th>Servicio</th>
<th>Método</th>
<th>Monto</th>
<th>Transacción</th>
<th>Fecha</th>

</tr>

';

foreach($ingresos as $i){

    $html .= '

    <tr>

    <td>'.$i['id'].'</td>
    <td>'.$i['servicio'].'</td>
    <td>'.$i['metodo_pago'].'</td>
    <td>Bs. '.$i['monto'].'</td>
    <td>'.$i['transaccion'].'</td>
    <td>'.$i['fecha_pago'].'</td>

    </tr>

    ';
}

$html .= '

</table>

<br><br>

<h2>
Ingresos Totales:
Bs. '.$total.'
</h2>

';

/* GENERAR PDF */

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'landscape');

$dompdf->render();

$dompdf->stream(
    "reporte.pdf",
    array("Attachment" => true)
);