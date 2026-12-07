<?php 
    require_once __DIR__ . '/../conexion.php';

    require_once __DIR__ . '/./verificar_baneo.php';

    $busqueda = trim($_GET['busqueda'] ?? '');

     if(!empty($busqueda)){
        $sql_topicos = "SELECT * FROM categorias WHERE nombre LIKE ? OR descripcion LIKE ?";
        $stmt = mysqli_prepare($conexion, $sql_topicos);
        $termino = "%" . $busqueda . "%";
        mysqli_stmt_bind_param($stmt, 'ss', $termino, $termino);
     }else{
        $sql_topicos = "SELECT * FROM categorias";
        $stmt = mysqli_prepare($conexion, $sql_topicos);
     }

     if($stmt){
        mysqli_stmt_execute($stmt);
        $resultado_categorias = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
     }
?>