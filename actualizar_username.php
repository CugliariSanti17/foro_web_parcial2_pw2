<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = trim($_POST['username']);
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id']; 
        $errores = [];

        if(empty($username)){
            $errores['general'] = "Todos los campos deben estar completos";
        }else if(strlen($username) <= 3){
            $errores['username'] = "El campo username debe tener más de 3 caracteres";
        }

        //se verifica que el username no este en uso
        if(count($errores) == 0){
            $sql_verificar_username = "SELECT id_usuario FROM usuarios WHERE username = ? AND id_usuario != ?";
            $stmt_verificar_username = mysqli_prepare($conexion, $sql_verificar_username);
            mysqli_stmt_bind_param($stmt_verificar_username, 'si', $username, $id_usuario_actual);
            mysqli_stmt_execute($stmt_verificar_username);
            $resultado = mysqli_stmt_get_result($stmt_verificar_username);
            
            if(mysqli_num_rows($resultado) > 0){
                $errores['username'] = "El username ingresado ya esta en uso";
            }

            mysqli_stmt_close($stmt_verificar_username);
        }

        if(count($errores) > 0){
            $_SESSION['errores'] = $errores;
            $_SESSION['datos'] = $_POST;

            header("Location: paginas/miPerfil.php");
            exit();
        }

        $sql_modificar_usuario = "UPDATE usuarios SET username = ? WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql_modificar_usuario);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'si', $username, $id_usuario_actual);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                $_SESSION['exito'] = "Username cambiado con éxito";
                $_SESSION['usuario_actual']['username'] = $username;
                header("Location: paginas/miPerfil.php");
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al cambiar el username");
            }
        }else{
            die("Error al preparar la consulta");
        }   
    }else{
        die("Acceso denegado");
    }
    
?>