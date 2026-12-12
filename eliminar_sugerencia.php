<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
        header("Location: index.php");
        exit();
    }
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id_sugerencia = (int) $_POST['id_sugerencia'];

        $sql_eliminar_sugerencia = "DELETE FROM sugerencias WHERE id_sugerencia = ?";
        $stmt = mysqli_prepare($conexion, $sql_eliminar_sugerencia);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'i', $id_sugerencia);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                $_SESSION['exito'] = "La sugerencia se eliminó correctamente.";
                header("Location: paginas/sugerencias_dashboard.php");
                exit();
            }else{
                mysqli_stmt_close($stmt_eliminar);
                $_SESSION['error'] = "Error al eliminar la sugerencia.";
                header("Location: paginas/sugerencias_dashboard.php");
                exit();
            }
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>