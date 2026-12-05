<?php 
    require_once __DIR__ . '/../conexion.php';

    $sql_usuarios = "SELECT * from usuarios";

    $stmt = mysqli_prepare($conexion, $sql_usuarios);

    mysqli_stmt_execute($stmt);
    $usuarios = mysqli_stmt_get_result($stmt);
?>