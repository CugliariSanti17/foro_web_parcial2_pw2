<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
            die("Acceso denegado");
        }

        $id_usuario = (int) $_POST['id_usuario'];

        $errores = [];

        if($id_usuario == $_SESSION['usuario_actual']['id']){
            $errores['id'] = "No podes banearte a vos mismo";
        }

        if(count($errores) > 0){
            $_SESSION['errores'] = $errores;
            header("Location: paginas/usuarios_dashboard.php");
            exit();
        }

        $sql_banear_desbanear = "UPDATE usuarios set esta_baneado = IF(esta_baneado = 1, 0, 1) WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql_banear_desbanear);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'i', $id_usuario);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                header("Location: paginas/usuarios_dashboard.php");
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al actualizar el estado del usuario");
            }
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado.");
    }
?>