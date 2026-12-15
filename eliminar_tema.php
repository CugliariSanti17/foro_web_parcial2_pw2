<?php 
    session_start();
    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id_tema = $_POST['id_tema'];
        $id_usuario_actual = $_SESSION['usuario_actual']['id'];
        $es_admin = ($_SESSION['usuario_actual']['rol'] == 'admin');

        //verificacion
        if(!$es_admin){
            $sql_verificar = "SELECT id_tema FROM temas WHERE id_tema = ? AND id_usuario = ? LIMIT 1";
            $stmt_verificar = mysqli_prepare($conexion, $sql_verificar);
            mysqli_stmt_bind_param($stmt_verificar, 'ii', $id_tema, $id_usuario_actual);
            mysqli_stmt_execute($stmt_verificar);
            $resultado_verificar = mysqli_stmt_get_result($stmt_verificar);
            mysqli_stmt_close($stmt_verificar);

            if(mysqli_num_rows($resultado_verificar) == 0){
                die("No tenés permiso para eliminar este tema.");
            }
        }

        //eliminar respuestas
        $sql_eliminar_respuesta = "DELETE FROM respuestas WHERE id_tema = ?";
        $stmt_respuestas = mysqli_prepare($conexion, $sql_eliminar_respuesta);
        
        if($stmt_respuestas){
            mysqli_stmt_bind_param($stmt_respuestas, 'i', $id_tema);
            mysqli_stmt_execute($stmt_respuestas);
            mysqli_stmt_close($stmt_respuestas);
        }else{
            die("Error al preparar la consulta");
        }

        //eliminar tema
        $sql_eliminar_tema = "DELETE FROM temas WHERE id_tema = ?";
        $stmt_tema = mysqli_prepare($conexion, $sql_eliminar_tema);

        if($stmt_tema){
            mysqli_stmt_bind_param($stmt_tema, 'i', $id_tema);

            if (mysqli_stmt_execute($stmt_tema)){
                header("Location: paginas/discusiones.php");
                exit();
            }else{
                die("Error al borrar tema");
            }

            mysqli_stmt_close($stmt_tema);
        }else{
            die("Error al preparar la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>