<?php 
    require_once './conexion.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = trim($_POST['username']);
        $id_usuario_actual = $_SESSION['usuario_actual']['id'];
        $errores = [];
        $exito = [];

        if(empty($username)){
            $errores['username'] = "Todos los campos deben estar completos";
        }

        if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
            die("Acceso denegado");
        }

        $sql_modificar_usuario = "UPDATE usuarios SET username = ? WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conexion, $sql_modificar_usuario);

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'si', $username, $id_usuario_actual);

            if(mysqli_stmt_execute($stmt)){
                
            }
        }else{
            die("Error al preparar la consulta");
        }   
    }else{
        die("Acceso denegado");
    }
    
?>