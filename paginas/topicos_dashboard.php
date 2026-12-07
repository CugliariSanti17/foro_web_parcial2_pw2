<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
        header("Location: ./login.php"); 
        exit();
    }

    require_once '../conexion.php';
    require_once '../componentes/select_topicos_panel.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - Categorias | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/topicos_panel.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>

    <?php 
        require_once '../componentes/nav.php';
    ?>

    <main class="dashboard-container">
        <section class="categorias-section">
            <div class="categorias-header">
                <h1>Gestión de Categorías</h1>
                <a href="./formularioTopicos.php" class="btn-agregar">+ Agregar categoría</a>
            </div>

            <?php 
                if(isset($_SESSION['exito'])){
                ?>
                <p class="msj-exito">Categoría eliminada correctamente.</p>
                <?php
                }

                if(isset($_SESSION['error'])){
                ?>
                <p class="msj-error">No se puede eliminar una categoría que tiene temas asociados.</p>
                <?php
                }
            ?>

            <form action="" method="GET" class="buscador-categorias">
                <input type="text" name="busqueda" placeholder="Buscar categoría por nombre..." aria-label="Buscar categoría" value="<?= htmlspecialchars($_GET['busqueda'] ?? '')?>">
                <button type="submit" class="btn-buscar">Buscar</button>
            </form>

            <div class="tabla-contenedor">
                <table class="tabla-categorias">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripcion</th>
                            <th>Etiqueta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Filas de ejemplo (después las reemplazás con el foreach de PHP) -->
                        <?php 
                           if(isset($resultado_categorias)){
                                if(mysqli_num_rows($resultado_categorias) > 0){
                                    while($categoria = mysqli_fetch_assoc($resultado_categorias)){
                                        ?>
                                            <tr>
                                                <td class="celda-id"><?=$categoria['id_categoria']?></td>
                                                <td class="celda-nombre"><?=trim($categoria['nombre'])?></td>
                                                <td class="celda-descripcion">
                                                    <?=trim($categoria['descripcion'])?>
                                                <td>
                                                    <div class="color-preview">
                                                        <span class="badge-categoria <?=trim($categoria['color_etiqueta'])?>"><?=trim($categoria['nombre'])?></span>
                                                    </div>
                                                </td>
                                                <td class="celda-acciones">
                                                    <form action="../eliminar_topicos.php" method="POST" onsubmit="return confirm('¿Seguro que querés eliminar esta categoría?');">
                                                        <input type="hidden" name="id_categoria" value="<?=$categoria['id_categoria']?>">
                                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                    <p class="sin-resultados">No se encontraron categorías.</p>
                                    <?php
                                }
                            } 
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php 
        require_once '../componentes/footer.php';

        unset($_SESSION['exito']);
        unset($_SESSION['error']);
    ?>
</body>
</html>