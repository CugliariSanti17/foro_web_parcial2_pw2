<?php 
    require_once __DIR__ . '/./verificar_baneo.php';
    require_once __DIR__ . '/../conexion.php';

    $id_usuario = (int) $_GET['id'];

    if(isset($id_usuario)){
        $sql_usuario = "SELECT username, rol, fecha_registro FROM usuarios WHERE id_usuario = ?";
        $stmt_usuario = mysqli_prepare($conexion, $sql_usuario);
        mysqli_stmt_bind_param($stmt_usuario, 'i', $id_usuario);
        mysqli_stmt_execute($stmt_usuario);
        $resultado_usuario_perfil = mysqli_stmt_get_result($stmt_usuario);
        $usuario_perfil = mysqli_fetch_assoc($resultado_usuario_perfil);
        mysqli_stmt_close($stmt_usuario);

        $sql_respuestas = "SELECT id_respuesta FROM respuestas where id_usuario = ?";
        $stmt_respuestas = mysqli_prepare($conexion, $sql_respuestas);
        mysqli_stmt_bind_param($stmt_respuestas, 'i', $id_usuario);
        mysqli_stmt_execute($stmt_respuestas);
        $resultado_respuestas_perfil = mysqli_stmt_get_result($stmt_respuestas);
        mysqli_stmt_close($stmt_respuestas);
    }else{
        die("Error: Tema no encontrado o URL inválida.");
    }
?>