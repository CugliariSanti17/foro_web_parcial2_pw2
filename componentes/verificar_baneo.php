<?php 
    require_once __DIR__ . '/../conexion.php';

    if(isset($_SESSION['usuario_actual'])){
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];

        $sql_verificar_baneo = "SELECT esta_baneado, rol FROM usuarios WHERE id_usuario = ?";
        $stmt_verificar_baneo = mysqli_prepare($conexion, $sql_verificar_baneo);
        mysqli_stmt_bind_param($stmt_verificar_baneo, 'i', $id_usuario_actual);
        mysqli_stmt_execute($stmt_verificar_baneo);
        $resultado_baneo = mysqli_stmt_get_result($stmt_verificar_baneo);
        $datos_baneo = mysqli_fetch_assoc($resultado_baneo);
        mysqli_stmt_close($stmt_verificar_baneo);

        if(!$datos_baneo || $datos_baneo['esta_baneado'] == 1){
            session_unset();
            session_destroy();
            header("Location: /Cugliari_Santiago_2doParcial_PW2/paginas/login.php");
            exit();
        }

        $_SESSION['usuario_actual']['rol'] = $datos_baneo['rol'];
    }
?>