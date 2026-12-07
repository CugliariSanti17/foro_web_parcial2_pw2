<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual'])){
        header("Location: ./login.php"); 
        exit();
    }

    require_once '../conexion.php';

    require_once '../componentes/selec_temas_usuario.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - Temas | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/temas_panel.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>
    <?php 
        require_once '../componentes/nav.php';
    ?>

    <section class="mis-temas-section">
        <div class="mis-temas-header">
            <h2>Mis temas creados</h2>
            <a href="./formularioDiscusion.php" class="btn-agregar">+ Agregar</a>
        </div>

        <?php 
                if(isset($_SESSION['error'])){
                    ?>
                    <p class="msj-error">Ocurrió un error al eliminar la sugerencia</p>
                    <?php
                }

                if(isset($_SESSION['exito'])){
                    ?>
                    <p class="msj-exito">Sugerencia eliminada correctamente</p>
                    <?php
                }
            ?>
        
        <form action="" method="GET" class="buscador-temas">
            <input type="text" name="busqueda" id="busqueda" placeholder="Buscar tema por título..." aria-label="Buscar tema" value="<?= htmlspecialchars($_GET['busqueda'] ?? '')?>">
            <button type="submit" class="btn-buscar">Buscar</button>
        </form>

        <div class="tabla-contenedor">
            <table class="tabla-temas">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                        <?php 
                            if($resultado_temas){
                                if(mysqli_num_rows($resultado_temas) > 0){
                                    while($tema = mysqli_fetch_assoc($resultado_temas)){
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="./tema.php?id=<?=$tema['id_tema']?>" class="link-tema"><?=htmlspecialchars($tema['titulo'])?></a>
                                        </td>
                                        <td><span class="badge-categoria <?=htmlspecialchars($tema['color_etiqueta'])?>"><?=htmlspecialchars($tema['nombre_categoria'])?></span></td>
                                        <td><?=htmlspecialchars($tema['fecha_creacion'])?></td>
                                        <td class="celda-acciones">
                                            <form action="../eliminar_misTemas.php" method="POST" onsubmit="return confirm('¿Seguro que querés eliminar este tema?');">
                                                <input type="hidden" name="id_tema" value="<?=$tema['id_tema']?>">
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                }else{
                                    ?>
                                    <p class="sin-resultados">No se encontraron temas creados.</p>
                                    <?php
                                }
                            }
                        ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php 
        require_once '../componentes/footer.php';
        unset($_SESSION['error']);
        unset($_SESSION['exito']);
    ?>
</body>
</html>