<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
        die("Acceso denegado");
    }
        
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id_categoria = (int) $_POST['id_categoria'];

        //verificamos si la categoria tiene temas enlazados
        $sql_verificar = "SELECT id_tema FROM temas WHERE id_categoria = ? LIMIT 1";
        $stmt_verificar = mysqli_prepare($conexion, $sql_verificar);

        if($stmt_verificar){
            mysqli_stmt_bind_param($stmt_verificar, 'i', $id_categoria);
            mysqli_stmt_execute($stmt_verificar);
            $resultado_verificar = mysqli_stmt_get_result($stmt_verificar);
            mysqli_stmt_close($stmt_verificar);

            if(mysqli_num_rows($resultado_verificar) > 0){
                $_SESSION['error'] = "No se puede eliminar la categoría porque tiene temas asociados.";
                header("Location: paginas/topicos_dashboard.php");
                exit();
            }
        }else{
            die("Error al verificar la categoría.");
        }

        //eliminamos categoria
        $sql_eliminar_categoria = "DELETE FROM categorias WHERE id_categoria = ?";
        $stmt = mysqli_prepare($conexion, $sql_eliminar_categoria);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'i', $id_categoria);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                $_SESSION['exito'] = "La categoria se elimino correctamente";
                header("Location: paginas/topicos_dashboard.php");
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al eliminar la categoria");
            }
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>  