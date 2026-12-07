<?php 
    require_once __DIR__ . '/./verificar_baneo.php';
    require_once __DIR__ . '/../conexion.php';

    $id_usuario_actual = $_SESSION['usuario_actual']['id'];

    $id_tema = "";
    $titulo = "";
    $contenido = "";
    $id_categoria_actual = "";
    $es_edicion = false;
    $titulo_pagina = "Crear nuevo tema";
    $url_form = "../guardar_tema.php";

    if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $id_tema = (int) $_GET['id'];

        $sql_cargar_form = "SELECT * FROM temas WHERE id_tema = ?";
        $stmt = mysqli_prepare($conexion, $sql_cargar_form);

        $errores = [];

        if($stmt){
            mysqli_stmt_bind_param($stmt, 'i', $id_tema);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
            $tema = mysqli_fetch_assoc($resultado);
            mysqli_stmt_close($stmt);

            if($tema){
                if($tema['id_usuario'] != $id_usuario_actual){
                    $errores['usuario'] = 'No tenes permiso para editar este tema';
                }
                
                $tiempo_creacion = strtotime($tema['fecha_creacion']);
                $limite_tiempo = strtotime('-24 hours'); // 24 horas

                if($tiempo_creacion < $limite_tiempo){
                    $errores['tiempo'] = 'El plazo límite de 24hs para editar la publicación ya expiro.';
                }
                
                if(count($errores) > 0){
                    $_SESSION['errores'] = $errores;

                    header("Location: paginas/formularioDiscusion.php"); 
                    exit();
                }

                $titulo = $tema['titulo'];
                $contenido = $tema['contenido'];
                $id_categoria_actual = $tema['id_categoria'];
                $es_edicion = true;
                $titulo_pagina = "Editar tema";
                $url_form = "../editar_tema.php";
            }else{
                die("El tema solicitado no existe");
            }
        }
    }
?>