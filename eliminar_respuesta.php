<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $id_respuesta = (int) $_POST['id_respuesta'];
        $id_tema = (int) $_POST['id_tema'];
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];
        $es_admin = ($_SESSION['usuario_actual']['rol'] == 'admin');

        if($es_admin){
            $sql_eliminar_respuesta = 'DELETE FROM respuestas WHERE id_respuesta = ?';
            $stmt = mysqli_prepare($conexion, $sql_eliminar_respuesta);
            if($stmt){
                mysqli_stmt_bind_param($stmt, 'i', $id_respuesta);
            }
        }else{
            $sql_eliminar_respuesta = 'DELETE FROM respuestas WHERE id_respuesta = ? AND id_usuario = ?';
            $stmt = mysqli_prepare($conexion, $sql_eliminar_respuesta);
            if($stmt){
                mysqli_stmt_bind_param($stmt, 'ii', $id_respuesta, $id_usuario_actual);
            }
        }

        if($stmt){
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                header("Location: paginas/tema.php?id=" . $id_tema);
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al borrar comentario");
            }
        }else{
            die("Error preparando la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>