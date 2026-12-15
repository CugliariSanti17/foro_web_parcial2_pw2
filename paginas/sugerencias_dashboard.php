<?php 
    session_start();

    if (!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin') {
        header("Location: ../index.php");
        exit();
    }

    require_once '../conexion.php';
    require_once '../componentes/select_sugerencias.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - Sugerencias | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/sugerencias_panel.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>
    <?php 
        include_once '../componentes/nav.php'; 
    ?>

    <main class="dashboard-container">
        <section class="sugerencias-section">
            <div class="sugerencias-header">
                <div>
                    <h1>Buzón de Sugerencias</h1>
                    <p class="subtitulo-dashboard">Mensajes, reportes y solicitudes de desbaneo enviados por la comunidad.</p>
                </div>
            </div>

            <?php 
                if(isset($_SESSION['error'])){
                    ?>
                    <p class="msj-error"><?=$_SESSION['error']?></p>
                    <?php
                }

                if(isset($_SESSION['exito'])){
                    ?>
                    <p class="msj-exito"><?=$_SESSION['exito']?></p>
                    <?php
                }
            ?>

            <nav class="filtros-motivo" aria-label="Filtrar sugerencias por motivo">
                <a href="./sugerencias_dashboard.php" class="btn-filtro <?=(!isset($_GET['motivo']) ? 'activo' : '')?>">Todas</a>
                <a href="./sugerencias_dashboard.php?motivo=falta_temas" class="btn-filtro <?=(isset($_GET['motivo']) && $_GET['motivo'] === 'falta_temas' ? 'activo' : '')?>">Faltan temas</a>
                <a href="./sugerencias_dashboard.php?motivo=mejora_visual" class="btn-filtro <?=(isset($_GET['motivo']) && $_GET['motivo'] === 'mejora_visual' ? 'activo' : '')?>">Diseño / Visual</a>
                <a href="./sugerencias_dashboard.php?motivo=reporte_error" class="btn-filtro <?=(isset($_GET['motivo']) && $_GET['motivo'] === 'reporte_error' ? 'activo' : '')?>">Error técnico</a>
                <a href="./sugerencias_dashboard.php?motivo=desbaneo" class="btn-filtro <?=(isset($_GET['motivo']) && $_GET['motivo'] === 'desbaneo' ? 'activo' : '')?>">Desbaneo</a>
                <a href="./sugerencias_dashboard.php?motivo=otro" class="btn-filtro <?=(isset($_GET['motivo']) && $_GET['motivo'] === 'otro' ? 'activo' : '')?>">Otras</a>
            </nav>

            <div class="tabla-contenedor">
                <table class="tabla-sugerencias">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Remitente</th>
                            <th>Motivo</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if($resultado_sugerencias){
                                if(mysqli_num_rows($resultado_sugerencias) > 0){
                                    while($sugerencia = mysqli_fetch_assoc($resultado_sugerencias)){
                                    ?>
                                    <tr>
                                        <td class="celda-id"><?=$sugerencia['id_sugerencia']?></td>
                                        <td class="celda-remitente">
                                            <span class="remitente-nombre"><?=htmlspecialchars($sugerencia['nombre']) . " " . htmlspecialchars($sugerencia['apellido'])?></span>
                                            <a href="mailto:<?=htmlspecialchars($sugerencia['email'])?>" class="remitente-email"><?=htmlspecialchars($sugerencia['email'])?></a>
                                        </td>
                                        <td>
                                            <span class="badge-motivo motivo-<?=htmlspecialchars($sugerencia['motivo'])?>"><?=htmlspecialchars($sugerencia['motivo'])?></span>
                                        </td>
                                        <td class="celda-mensaje">
                                           <?=htmlspecialchars($sugerencia['mensaje'])?>
                                        </td>
                                        <td class="celda-fecha"><?=$sugerencia['fecha_envio']?></td>
                                        <td class="celda-acciones">
                                            <form action="../eliminar_sugerencia.php" method="POST" onsubmit="return confirm('¿Seguro que querés eliminar esta sugerencia?');">
                                                <input type="hidden" name="id_sugerencia" value="<?=$sugerencia['id_sugerencia']?>">
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                }else{
                                ?>
                                <p class="sin-resultados">No hay sugerencias registradas para este motivo.</p>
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
    include_once '../componentes/footer.php'; 
    unset($_SESSION['exito']);
    unset($_SESSION['error']);
    ?>
</body>
</html>