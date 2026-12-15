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
    require_once '../componentes/select_temas_respuestas.php';

    if (!isset($_SESSION['temas_vistos'])) {
        $_SESSION['temas_vistos'] = [];
    }   
    
    if(!in_array($id_tema, $_SESSION['temas_vistos'])){
        $sql_vistas = "UPDATE temas SET vistas = vistas + 1 WHERE id_tema = ?";
        $stmt_vistas = mysqli_prepare($conexion, $sql_vistas);
        mysqli_stmt_bind_param($stmt_vistas, 'i', $id_tema);
        mysqli_stmt_execute($stmt_vistas);
        mysqli_stmt_close($stmt_vistas);

        $_SESSION['temas_vistos'][] = $id_tema;
    }

    $id_usuario_actual = $_SESSION['usuario_actual']['id'];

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
    <title><?=htmlspecialchars($tema['titulo'])?> | El Tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/tema.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>

<body>

    <?php 
        include_once '../componentes/nav.php'
    ?>

    <div class="container contenedor-tema">
        <main class="tema-principal">
            <div class="tema-detalle-card">
                <div class="tema-cabecera">
                    <span class="etiqueta <?=htmlspecialchars($tema['color_etiqueta'])?>">
                        <?=htmlspecialchars($tema['nombre_categoria'])?>
                    </span>
                    <h1>
                        <?=htmlspecialchars($tema['titulo'])?>
                    </h1>
                    <div class="tema-autor-meta">
                        <div class="perfil-avatar" style="background-color: <?= $color_fondo ?>;">
                            <?= strtoupper(substr($tema['username'], 0, 1)) ?>
                        </div>
                        <div class="meta-info">
                            <a href="<?=htmlspecialchars($tema['username']) == htmlspecialchars($_SESSION['usuario_actual']['username']) ? "./miPerfil.php" : "./perfil_usuario.php?id=" . $tema['id_usuario']?>"><strong><?=htmlspecialchars($tema['username'])?></strong></a>
                            <span>Publicado el
                                <?=date('d/m/Y H:i', strtotime($tema['fecha_creacion']))?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="tema-cuerpo">
                    <p>
                        <?=nl2br(htmlspecialchars($tema['contenido']))?>
                    </p>
                </div>

                <div class="tema-acciones">
                    <form action="../dar_like_tema.php" method="POST">
                        <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">
                        <button class="btn btn-ghost">👍<?=$tema['likes']?> Likes</button>
                    </form>
                    <!--<button class="btn btn-ghost">Compartir</button>!-->
                </div>
                <?php 
                    $tiempo_creacion = strtotime($tema['fecha_creacion']);
                    $limiteTiempo = strtotime('-24 hours');
                    $esta_en_tiempo = ($tiempo_creacion >= $limiteTiempo);

                    if($tema['id_usuario'] == $id_usuario_actual && $esta_en_tiempo){
                    ?>
                        <form action="../editar_tema.php" method="POST" class="tema-acciones">
                            <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">

                            <a href="./formularioDiscusion.php?id=<?=$tema['id_tema']?>" class="btn btn-ghost">Editar</a>
                        </form>
                    <?php
                    } 
                    
                    if($tema['id_usuario'] == $id_usuario_actual || $_SESSION['usuario_actual']['rol'] == 'admin'){
                        ?>
                        <form action="../eliminar_tema.php" class="tema-acciones" method="POST">
                            <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">

                            <button class="btn btn-solid btn-eliminar" onclick="return confirm('¿Estás seguro de que quieres borrar el tema?')">Eliminar</button>
                        </form>
                        <?php
                    }
                ?>
                
            </div>

            <!-- respuestas -->
            <section class="seccion-respuestas">
                <h2>Respuestas (<?=mysqli_num_rows($resultado_respuestas)?>)</h2>
                <?php 
                    if(mysqli_num_rows($resultado_respuestas) == 0){
                        echo "<p>El tema no posee comentarios por el momento.</p>";
                    }else{
                        while($respuesta = mysqli_fetch_assoc($resultado_respuestas)){
                            ?>
                            <article class="comentario-card">
                                <div class="comentario-votos">
                                    <form action="../dar_like_respuesta.php" method="POST">
                                        <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">
                                        <input type="hidden" name="id_respuesta" value="<?=$respuesta['id_respuesta']?>">
                                        <button class="btn-voto">👍</button>
                                    </form>
                                    <span>
                                        <?=$respuesta['likes'] ?> Likes
                                    </span>
                                </div>
                                <div class="comentario-contenido">
                                    <div class="comentario-meta">
                                        <a href="<?=htmlspecialchars($respuesta['username']) == htmlspecialchars($_SESSION['usuario_actual']['username']) ? "./miPerfil.php" : "./perfil_usuario.php?id=" . $respuesta['id_usuario']?>"><strong>@
                                            <?=htmlspecialchars($respuesta['username'])?>
                                        </strong></a> <span>•
                                            <?=date('d/m/Y H:i', strtotime($respuesta['fecha_creacion']))?>
                                        </span>
                                    </div>
                                    <p>
                                        <?=nl2br(htmlspecialchars($respuesta['contenido']))?>
                                    </p>

                                    <?php 
                                        if($respuesta['id_usuario'] == $id_usuario_actual || $_SESSION['usuario_actual']['rol'] == 'admin'){
                                        ?>
                                            <form action="../eliminar_respuesta.php" method="POST" class="form-eliminar">
                                                <input type="hidden" name="id_respuesta" value="<?=$respuesta['id_respuesta']?>">
                                                <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>"> 
            
                                                <button type="submit" class="btn btn-solid btn-eliminar" onclick="return confirm('¿Estás seguro de que quieres borrar tu respuesta?')">
                                                    Eliminar
                                                </button>
                                            </form>      
                                            <?php                                  
                                        }
                                    ?>
                                </div>
                            </article>
                            <?php
                        }
                    }
                    ?>
            </section>

            <!-- formulario para responder -->
            <section class="caja-respuesta">
                <h3>Dejar una respuesta</h3>
                <form action="../guardar_respuesta.php" method="POST">
                    <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">

                    <textarea placeholder="Escribe tu respuesta aquí... Sé respetuoso y aporta valor." rows="5"
                        class="input-textarea" name="contenido" required></textarea>

                        <?php 
                            if(isset($_SESSION['errores']['contenido'])){
                                ?>
                                <p class="msj-error"><?=$_SESSION['errores']['contenido']?></p>
                            <?php
                            }
                        ?>
                    <button type="submit" class="btn btn-solid">Publicar respuesta</button>
                </form>
            </section>
        </main>

        <!-- información -->
        <aside class="foro-sidebar">
            <div class="card-sidebar">
                <h3>Acerca de este tema</h3>
                <p><strong>Categoría:</strong> <?=htmlspecialchars($tema['nombre_categoria'])?></p>
                <p><strong>Vistas:</strong> <?=$tema['vistas']?></p>
                <p><strong>Respuestas:</strong> <?=mysqli_num_rows($resultado_respuestas)?></p>
                <a href="../paginas/discusiones.php" class="btn btn-ghost btn-full">← Volver al listado</a>
            </div>
        </aside>
    </div>

    <?php 
        include_once '../componentes/footer.php';
        
        unset($_SESSION['errores']);
    ?>
</body>

</html>