<?php
// views/partials/mensaje.php
if(isset($_SESSION['mensaje'])){
    $mensaje = $_SESSION['mensaje'];
    $tipo = $_SESSION['tipo_mensaje'];
    $color = ($tipo == 'exito') ? '#4CAF50' : '#f44336';
    $icono = ($tipo == 'exito') ? 'fa-check-circle' : 'fa-exclamation-circle';
    ?>
    <div style="background: <?= $color ?>; 
                color: white; 
                padding: 12px; 
                border-radius: 8px; 
                margin-bottom: 20px; 
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;">
        <i class="fa-solid <?= $icono ?>"></i>
        <span><?= htmlspecialchars($mensaje) ?></span>
    </div>
    <?php
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>