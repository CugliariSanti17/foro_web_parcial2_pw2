<?php 
    require_once __DIR__ . '/../conexion.php';

    require_once __DIR__ . '/./verificar_baneo.php';

    $motivos_validos = [
        'falta_temas'   => 'Faltan categorías',
        'mejora_visual' => 'Diseño / Visual',
        'reporte_error' => 'Error técnico',
        'desbaneo'      => 'Desbaneo',
        'otro'          => 'Otras'
    ];

    $filtro = trim($_GET['motivo'] ?? '');

    if (!array_key_exists($filtro, $motivos_validos)) {
        $filtro = '';
    }

    if(!empty($filtro)){
        $sql_sugerencias = "SELECT * FROM sugerencias WHERE motivo = ? ORDER BY fecha_envio DESC";
        $stmt = mysqli_prepare($conexion, $sql_sugerencias);
        mysqli_stmt_bind_param($stmt, 's', $filtro);
    }else{
        $sql_sugerencias = "SELECT * FROM sugerencias ORDER BY fecha_envio DESC";
        $stmt = mysqli_prepare($conexion, $sql_sugerencias);
    }

    if($stmt){
        mysqli_stmt_execute($stmt);
        $resultado_sugerencias = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
    }
?>