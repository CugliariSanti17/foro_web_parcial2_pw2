<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email = trim($_POST['email']);
        $contrasenia = trim($_POST['password']);

        $errores = [];

        if(empty($email) || empty($contrasenia)){
            $errores['general'] = "Todos los campos deben ser completados";
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errores['email'] = 'El formato del email es incorrecto';
        }

        if(strlen($contrasenia) < 8){
            $errores['password'] = "La contraseña debe tener mas de 7 caracteres";
        }

        if(count($errores) > 0){
            $_SESSION['errores'] = $errores;
            $_SESSION['datos'] = $_POST;

            header("Location: paginas/login.php"); 
            exit();
        }
    }
?>