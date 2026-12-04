<?php 
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $_SESSION = [];

        session_destroy();

        header("Location: /Cugliari_Santiago_2doParcial_PW2/paginas/login.php");
        exit();
    }else{
       die("Acceso denegado.");
    }

?>