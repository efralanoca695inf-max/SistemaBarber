<?php

require_once "../controllers/AuthController.php";

$auth = new AuthController();
$auth->registro();

require_once "../views/register.php";