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
            $errores['confirmar_password'] = "Las contraseñas deben coincidir";
        }

        if(count($errores) == 0){
            $sql_verificar_username = "SELECT id_usuario from usuarios where username = ? LIMIT 1";
            $stmt_verificar_username = mysqli_prepare($conexion, $sql_verificar_username);

            if($stmt_verificar_username) {
                mysqli_stmt_bind_param($stmt_verificar_username, 's', $username);
                mysqli_stmt_execute($stmt_verificar_username);
                $resultado_usuarios = mysqli_stmt_get_result($stmt_verificar_username);
                mysqli_stmt_close($stmt_verificar_username);

                if (mysqli_num_rows($resultado_usuarios) > 0) {
                    $errores['username'] = "Ese username ya está registrado.";
                }
            }

            $sql_verificar_email = "SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1";
            $stmt_verificar_email = mysqli_prepare($conexion, $sql_verificar_email);

            if ($stmt_verificar_email) {
                mysqli_stmt_bind_param($stmt_verificar_email, 's', $email);
                mysqli_stmt_execute($stmt_verificar_email);
                $resultado_emails = mysqli_stmt_get_result($stmt_verificar_email);
                mysqli_stmt_close($stmt_verificar_email);

                if (mysqli_num_rows($resultado_emails) > 0) {
                    $errores['email'] = "Ese correo electrónico ya está registrado.";
                }
            }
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