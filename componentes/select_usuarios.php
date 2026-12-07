<?php 
    require_once __DIR__ . '/./verificar_baneo.php';
    require_once __DIR__ . '/../conexion.php';

    $busqueda = trim($_GET['busqueda'] ?? '');

    if(!empty($busqueda)){
        $sql_usuarios = "SELECT 
            id_usuario, username, email, rol, esta_baneado, fecha_registro 
            FROM usuarios 
            WHERE username LIKE ? OR email LIKE ?
            ORDER BY id_usuario DESC"
        ;

        $stmt = mysqli_prepare($conexion, $sql_usuarios);
        $termino = "%" . $busqueda . "%";
        mysqli_stmt_bind_param($stmt, 'ss', $termino, $termino);
    }else{
        $sql_usuarios = "SELECT id_usuario, username, email, rol, esta_baneado, fecha_registro FROM usuarios ORDER BY id_usuario DESC";
        $stmt = mysqli_prepare($conexion, $sql_usuarios);
    }

    if($stmt){
        mysqli_stmt_execute($stmt);
        $usuarios = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
    }
?>