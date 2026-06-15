<?php

require_once "../config/database.php";

$db = new Database();
$conexion = $db->conectar();

$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(
            nombre,
            correo,
            telefono,
            password,
            rol
        )
        VALUES(
            'Administrador',
            'admin@gmail.com',
            '77777777',
            ?,
            'admin'
        )";

$query = $conexion->prepare($sql);

$query->execute([$password]);

echo "Administrador creado";