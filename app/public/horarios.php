<?php

require_once "../models/Reserva.php";

$modelo = new Reserva();

$horarios =
$modelo->listarHorarios();

$ocupados =
$modelo->horariosOcupados(
    $_GET['barbero'],
    $_GET['fecha']
);

foreach($horarios as $horario){

    $ocupado =
    in_array(
        $horario['id'],
        $ocupados
    );

    ?>

    <option
    value="<?php
    echo $horario['id'];
    ?>"
    
    <?php
    if($ocupado){
        echo "disabled";
    }
    ?>
    >

    <?php
    echo $horario['hora_inicio'];
    ?>

    -

    <?php
    echo $horario['hora_fin'];
    ?>

    <?php
    if($ocupado){
        echo " ❌ Ocupado";
    }else{
        echo " ✅ Disponible";
    }
    ?>

    </option>

    <?php
}
?>