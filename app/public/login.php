<?php

require_once "../models/Usuario.php";
require_once "../controllers/AuthController.php";

$auth = new AuthController();
$errores = $auth->login() ?? [];

require_once "../views/login.php";