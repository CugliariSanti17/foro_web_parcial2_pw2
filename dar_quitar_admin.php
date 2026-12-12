<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
        die("Acceso denegado");
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id_usuario = (int) $_POST['id_usuario'];

        $errores_admin = [];

        if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
            die("Acceso denegado");
        }

         if($id_usuario == $_SESSION['usuario_actual']['id']){
            $errores_admin['id'] = "No podes sacarte el admin a vos mismo";
        }

        if(count($errores_admin) > 0){
            $_SESSION['errores_admin'] = $errores_admin;
            header("Location: paginas/usuarios_dashboard.php");
            exit();
        }

        $sql_dar_quitar_admin = "UPDATE usuarios SET rol = IF(rol = 'admin', 'usuario', 'admin') WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql_dar_quitar_admin);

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
        die("Acceso denegado");
    }
?>