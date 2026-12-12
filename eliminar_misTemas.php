<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];
        $id_tema = (int) $_POST['id_tema'];

        //eliminar respuestas del tema
        $sql_eliminar_respuesta = "DELETE respuestas FROM respuestas INNER JOIN temas ON respuestas.id_tema = temas.id_tema WHERE respuestas.id_tema = ? AND temas.id_usuario = ?";
        $stmt_respuestas = mysqli_prepare($conexion, $sql_eliminar_respuesta);
        
        if($stmt_respuestas){
            mysqli_stmt_bind_param($stmt_respuestas, 'ii', $id_tema, $id_usuario_actual);
            mysqli_stmt_execute($stmt_respuestas);
            mysqli_stmt_close($stmt_respuestas);
        }else{
            die("Error al preparar la consulta");
        }

        //eliminar tema
        $sql_eliminar_tema = "DELETE FROM temas WHERE id_tema = ? AND id_usuario = ?";
        $stmt_eliminar = mysqli_prepare($conexion, $sql_eliminar_tema);

        if($stmt_eliminar){
            mysqli_stmt_bind_param($stmt_eliminar, 'ii', $id_tema, $id_usuario_actual);

            if(mysqli_stmt_execute($stmt_eliminar)){
                mysqli_stmt_close($stmt_eliminar);
                $_SESSION['exito'] = "El tema se eliminó correctamente";
                header("Location: paginas/misTemas.php");
                exit();
            }else{
                mysqli_stmt_close($stmt_eliminar);
                $_SESSION['error'] = "Error al eliminar el tema";
                header("Location: paginas/misTemas.php");
                exit();
            }
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado");
    }

?>