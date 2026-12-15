<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }
    require_once './componentes/verificar_baneo.php';
    require_once './conexion.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $contrasenia_actual = trim($_POST['password_actual']);
        $contrasenia_nueva = trim($_POST['password_nueva']);
        $confirmar_contrasenia_nueva = trim($_POST['password_confirmar']);

        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];

        $errores_password = [];

        if(empty($contrasenia_actual) || empty($contrasenia_nueva) || empty($confirmar_contrasenia_nueva)){
            $errores_password['general'] = "Todos los campos deben estar completos";
        }

        if(strlen($contrasenia_nueva) < 8){
            $errores_password['password_nueva'] = "La contraseña nueva debe tener 8 o más caracteres";
        }

        if($confirmar_contrasenia_nueva != $contrasenia_nueva){
            $errores_password['password_confirmar'] = "Las contraseñas deben coincidir";
        }

        if(count($errores_password) == 0){
            $sql_verificar_contrasenia = "SELECT contraseña FROM usuarios WHERE id_usuario = ?";
            $stmt_verificar_contrasenia = mysqli_prepare($conexion, $sql_verificar_contrasenia);
            mysqli_stmt_bind_param($stmt_verificar_contrasenia, 'i', $id_usuario_actual);
            mysqli_stmt_execute($stmt_verificar_contrasenia);
            $resultado_contrasenia = mysqli_stmt_get_result($stmt_verificar_contrasenia);
            $dato_contrasenia = mysqli_fetch_assoc($resultado_contrasenia);
            mysqli_stmt_close($stmt_verificar_contrasenia);


            if($dato_contrasenia){
                if(!password_verify($contrasenia_actual, $dato_contrasenia['contraseña'])){
                    $errores_password['password_actual'] = "La contraseña ingresada no coincide con la actual";
                }
            }
        }
        
        if(count($errores_password) > 0){
            $_SESSION['errores_password'] = $errores_password;

            header("Location: paginas/miPerfil.php#formContrasenia");
            exit();
        }

        $contrasenia_nueva_hasheada = password_hash($contrasenia_nueva, PASSWORD_DEFAULT);

        $sql_actualizar_contrasenia = "UPDATE usuarios SET contraseña = ? WHERE id_usuario = ?";
        $stmt_actualizar_contrasenia = mysqli_prepare($conexion, $sql_actualizar_contrasenia);

        if($stmt_actualizar_contrasenia){
            mysqli_stmt_bind_param($stmt_actualizar_contrasenia, 'si', $contrasenia_nueva_hasheada, $id_usuario_actual);

            if(mysqli_stmt_execute($stmt_actualizar_contrasenia)){
                mysqli_stmt_close($stmt_actualizar_contrasenia);
                $_SESSION['exito_password'] = "Contraseña cambiada con éxito";
                session_regenerate_id(true);
                header("Location: paginas/miPerfil.php#formContrasenia");
                exit();
            }else{
                mysqli_stmt_close($stmt_actualizar_contrasenia);
                die("Error al actualizar la contraseña");
            }
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>