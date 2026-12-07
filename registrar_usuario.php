<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = trim($_POST['username']);
        $email = strtolower(trim($_POST['email']));
        $contrasenia = trim($_POST['password']);
        $confirmar_contrasenia = trim($_POST['confirmar_password']);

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
            $_SESSION['datos'] = [
                'username' => $username,
                'email' => $email
            ];

            header("Location: paginas/signin.php"); 
            exit();
        }

        $contrasenia_hasheada = password_hash($contrasenia, PASSWORD_DEFAULT);

        $sql_creacion_usuarios = "INSERT INTO usuarios (username, email, contraseña, fecha_registro) VALUES  (?, ?, ?, NOW())";

        $stmt = mysqli_prepare($conexion, $sql_creacion_usuarios);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'sss', $username, $email, $contrasenia_hasheada);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                header("Location: paginas/login.php");
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al crear el usuario");
            }
        }else{
            die("Error al ejecutar la consulta");
        }
    }else{
        die("Acceso denegado.");
    }
?>