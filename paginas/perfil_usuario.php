<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual'])){
        header("Location: login.php"); 
        exit();
    }

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])){
        die("Error: Tema no encontrado o URL inválida.");
    }

    require_once '../conexion.php';  
    require_once '../componentes/selec_temas_usuario.php';
    require_once '../componentes/select_temas_respuestas.php';
    require_once '../componentes/select_perfil_usuario.php';

    $colores = [
        '#fff3b0',
        '#fef08a', 
        '#fde68a', 
        '#f3f0e6', 
        '#ffd6a5', 
        '#fed7aa', 
        '#fecaca', 
        '#ffadad', 
        '#fbcfe8',
        '#fecdd3',
        '#e4c1f9', 
        '#ddd6fe', 
        '#e9d5ff', 
        '#d8e2ff', 
        '#bfdbfe',
        '#bae6fd', 
        '#a5f3fc',
        '#caffbf', 
        '#bbf7d0',
        '#d9f99d',
    ];

    $color_fondo = $colores[array_rand($colores)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($usuario_perfil['username'])?> | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/perfil_usuario.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>
    <?php 
        include_once '../componentes/nav.php'; 
    ?>

    <main class="perfil-container">
        <a href="./discusiones.php" class="btn-volver">&larr; Volver al foro</a>

        <section class="perfil-card">
            <div class="perfil-identidad">
                <div class="perfil-avatar" style="background-color: <?= $color_fondo ?>;">
                    <?= strtoupper(substr($usuario_perfil['username'], 0, 1)) ?>
                </div>
                <div class="perfil-info">
                    <div class="perfil-nombre-linea">
                        <h1><?=$usuario_perfil['username']?></h1>
                        <span class="badge-rol rol-<?=htmlspecialchars($usuario_perfil['rol']) == 'usuario' ? 'usuario' : 'admin'?>"><?=htmlspecialchars($usuario_perfil['rol'])?></span>
                    </div>
                    <p class="perfil-subtitulo">Miembro de la comunidad de El Tintero</p>
                </div>
            </div>

            <div class="perfil-stats">
                <div class="stat-box stat-discusiones">
                    <span class="stat-valor"><?=mysqli_num_rows($resultado_temas)?></span>
                    <span class="stat-label">Discusiones creadas</span>
                </div>
                <div class="stat-box stat-comentarios">
                    <span class="stat-valor"><?=mysqli_num_rows($resultado_respuestas_perfil)?></span>
                    <span class="stat-label">Comentarios</span>
                </div>
                <div class="stat-box stat-fecha">
                    <span class="stat-valor"><?=date('Y-m-d', strtotime($usuario_perfil['fecha_registro']))?></span>
                    <span class="stat-label">Fecha de registro</span>
                </div>
            </div>
        </section>

        <section class="perfil-discusiones">
            <div class="discusiones-header">
                <h2>Discusiones creadas</h2>
                <span class="contador-temas"><?=mysqli_num_rows($resultado_temas)?> temas</span>
            </div>

            <div class="lista-discusiones">
                <?php 
                    if($resultado_temas){
                        if(mysqli_num_rows($resultado_temas) > 0){
                            while($tema = mysqli_fetch_assoc($resultado_temas)){
                            ?>
                            <article class="discusion-item">
                                <div class="discusion-meta">
                                    <span class="badge-categoria <?=htmlspecialchars($tema['color_etiqueta'])?>"><?=htmlspecialchars($tema['nombre_categoria'])?></span>
                                    <span class="discusion-fecha"><?=$tema['fecha_creacion']?></span>
                                </div>
                                <h3 class="discusion-titulo">
                                    <a href="./tema.php?id=<?=$tema['id_tema']?>"><?=htmlspecialchars($tema['titulo'])?></a>
                                </h3>
                                <div class="discusion-footer">
                                    <span class="discusion-respuestas"><?=mysqli_num_rows($resultado_respuestas)?> comentarios</span>
                                    <a href="./tema.php?id=<?=$tema['id_tema']?>" class="btn-ver-tema">Ver discusión &rarr;</a>
                                </div>
                            </article>
                            <?php
                            }
                        }else{
                            ?>
                            <p class="sin-discusiones">Este usuario todavía no creó ninguna discusión.</p>
                            <?php
                        }
                    }
                ?>
            </div>
        </section>
    </main>

    <?php 
        include_once '../componentes/footer.php'; 
    ?>
</body>
</html>