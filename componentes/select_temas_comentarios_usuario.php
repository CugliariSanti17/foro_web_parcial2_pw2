<?php 
    require_once __DIR__ . '/./verificar_baneo.php';
    require_once __DIR__ . '/../conexion.php';

    if(isset($_SESSION['usuario_actual'])){
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];

        $sql_estadisticas = "SELECT 
        (SELECT COUNT(*) FROM temas WHERE temas.id_usuario = usuarios.id_usuario) as total_temas,
        (SELECT COUNT(*) FROM respuestas WHERE respuestas.id_usuario = usuarios.id_usuario) as total_comentarios
        FROM usuarios WHERE id_usuario = ?";

        $stmt_estadisticas = mysqli_prepare($conexion, $sql_estadisticas);
        mysqli_stmt_bind_param($stmt_estadisticas, 'i', $id_usuario_actual);
        mysqli_stmt_execute($stmt_estadisticas);
        $resultado_estadisticas = mysqli_stmt_get_result($stmt_estadisticas);
        $datos_estadisticas = mysqli_fetch_assoc($resultado_estadisticas);
        mysqli_stmt_close($stmt_estadisticas);

        $total_temas = $datos_estadisticas['total_temas'];
        $total_comentarios = $datos_estadisticas['total_comentarios'];
    }else{
        die("Acceso denegado");
    }
?>