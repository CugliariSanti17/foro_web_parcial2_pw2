<?php 
    session_start();

    require_once './conexion.php';
    require_once './componentes/verificar_baneo.php';
    
    if(!isset($_SESSION['usuario_actual'])){
        die("Acceso denegado");
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        if(!isset($_POST['id_tema'])){
            die("Error: No se recibió el id del tema.");
        }

        $id_tema = (int) $_POST['id_tema'];
        $id_respuesta = (int) $_POST['id_respuesta'];

        $sql_likes = "UPDATE respuestas SET likes = likes + 1 WHERE id_respuesta = ?";
        
        $stmt = mysqli_prepare($conexion, $sql_likes);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'i', $id_respuesta);

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_close($stmt);
                header("Location: paginas/tema.php?id=" . $id_tema);
                exit();
            }else{
                mysqli_stmt_close($stmt);
                die("Error al dar like");
            }
        }else{
            die("Error preparando la consulta");
        }
    }else{
        die("Acceso denegado");
    }
?>