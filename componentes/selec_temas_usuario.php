<?php 
    require_once __DIR__ . '/./verificar_baneo.php';
    require_once __DIR__ . '/../conexion.php';

    if(isset($_SESSION['usuario_actual'])){
        $id_usuario_actual = (int) $_SESSION['usuario_actual']['id'];
        $id_usuario = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $busqueda = trim($_GET['busqueda']  ?? '');

        if(!empty($busqueda)){
            $sql_temas = "SELECT 
            temas.*,
            categorias.nombre as nombre_categoria, 
            categorias.color_etiqueta
            FROM temas
            INNER JOIN categorias ON temas.id_categoria = categorias.id_categoria
            WHERE temas.id_usuario = ? AND temas.titulo LIKE ?
            ORDER BY temas.fecha_creacion DESC";

            $stmt_temas = mysqli_prepare($conexion, $sql_temas);
            $termino = "%" . $busqueda . "%";
            mysqli_stmt_bind_param($stmt_temas, 'is', $id_usuario_actual, $termino);
        }else{
            $sql_temas = "SELECT 
            temas.*,
            categorias.nombre as nombre_categoria, 
            categorias.color_etiqueta
            FROM temas
            INNER JOIN categorias ON temas.id_categoria = categorias.id_categoria
            WHERE temas.id_usuario = ?
            ORDER BY temas.fecha_creacion DESC";
            
            $stmt_temas = mysqli_prepare($conexion, $sql_temas);

            if($id_usuario !== null){
                mysqli_stmt_bind_param($stmt_temas, 'i', $id_usuario);
            }else{
                mysqli_stmt_bind_param($stmt_temas, 'i', $id_usuario_actual);
            }
        }
        
        if($stmt_temas){
            mysqli_stmt_execute($stmt_temas);
            $resultado_temas = mysqli_stmt_get_result($stmt_temas);
            mysqli_stmt_close($stmt_temas);
        }
    }else{
        die("Acceso denegado");
    }
?>