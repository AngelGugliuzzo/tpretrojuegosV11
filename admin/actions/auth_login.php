<?php

require_once "../../functions/autoload.php";

$postData = $_POST;

$login = (new Autenticacion())->log_in($postData['username'],$postData['pass'] );

if($login){
    (new Alerta())->add_alerta('success', "Bienvenido {$postData['username']}");
    header('location: ../index.php?sec=dashboard');
}else {
    header('location: ../index.php?sec=login');
}



?>