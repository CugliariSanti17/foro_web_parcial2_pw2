<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $contrasenia = trim($_POST['password']);
        $confirmar_contrasenia = trim($POST['confirmar_password']);

        $errores = [];

        if(empty($username) || empty($email) || empty($contrasenia) || empty($confirmar_contrasenia)){
            $errores['general'] = "Todos los campos deben ser completados";
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errores['email'] = 'El formato del email es incorrecto';
        }

        if(strlen($contrasenia) < 8){
            $errores['password'] = "La contraseña debe tener mas de 7 caracteres";
        }

        if($contrasenia != $confirmar_contrasenia){
            $errores['general'] = "Las contraseñas deben coincidir";
        }

        if(count($errores) > 0){
            $_SESSION['errores'] = $errores;
            $_SESSION['datos'] = $_POST;

            header("Location: paginas/signin.php"); 
            exit();
        }
    }
?>