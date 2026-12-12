<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email_ingresado = strtolower(trim($_POST['email']));
        $contrasenia_ingresada = trim($_POST['password']);

        $errores = [];

        if(empty($email_ingresado) || empty($contrasenia_ingresada)){
            $errores['general'] = 'Todos los campos deben estar completos';
        }

        if(!filter_var($email_ingresado, FILTER_VALIDATE_EMAIL)){
            $errores['email'] = 'El formato del email es incorrecto';
        }

        if(count($errores) == 0){
            $sql_validar_usuarios = "SELECT id_usuario, username, email, contraseña, rol, esta_baneado, fecha_registro FROM usuarios WHERE email = ?"; 
            $stmt = mysqli_prepare($conexion, $sql_validar_usuarios);
            mysqli_stmt_bind_param($stmt, "s", $email_ingresado);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);

            if(mysqli_num_rows($resultado) == 1){
                $usuario = mysqli_fetch_assoc($resultado);

                $id_usuario = $usuario['id_usuario'];
                $username_usuario = $usuario['username'];
                $email_usuario = $usuario['email'];
                $contrasenia_usuario = $usuario['contraseña'];
                $rol_usuario = $usuario['rol'];
                $esta_baneado = $usuario['esta_baneado'];
                $fecha_registro = $usuario['fecha_registro'];
                
                if(password_verify($contrasenia_ingresada, $contrasenia_usuario)){

                    if($esta_baneado == 1){
                        $errores['general'] = "Estas suspendido. Dirigite a la sección de sugerencias para pedir el desbaneo";
                    }else{
                        session_regenerate_id(true);

                        $_SESSION['usuario_actual'] = [
                            'id' => $id_usuario,
                            'username' => $username_usuario,
                            'email' => $email_usuario,
                            'rol' => $rol_usuario,
                            'esta_baneado' => $esta_baneado,
                            'fecha_registro' => $fecha_registro
                        ];

                        header("Location: index.php");
                        exit();
                    }
                }else{
                    $errores['password'] = 'Contraseña incorrecta. Intente nuevamente.';
                }
            }else{
                $errores['general'] = 'Email o contraseña incorrecta. Intente nuevamente';
            }
        }

        if(count($errores) > 0){
            $_SESSION['errores'] = $errores;
            $_SESSION['datos'] = [
                'email' => $email_ingresado
            ];

            header("Location: paginas/login.php"); 
            exit();
        }
    }else{
        die("Acceso denegado.");
    }
?>