<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual']) || $_SESSION['usuario_actual']['rol'] != 'admin'){
        header("Location: ../index.php");
        exit();
    }
    
    require_once '../conexion.php';
    require_once '../componentes/select_usuarios.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel admin - Usuarios | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/usuarios.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>

<body>
    <?php 
        require_once '../componentes/nav.php';
    ?> 

    <main class="admin-contenedor">
        <div class="admin-encabezado">
            <div>
                <h1>Gestión de usuarios</h1>
                <p class="admin-subtitulo">Listado de cuentas registradas en la plataforma</p>
            </div>
            <span class="admin-contador">Total: <?=mysqli_num_rows($usuarios)?></span>
        </div>

        <form action="" method="GET" class="admin-buscador">
            <input type="text" name="busqueda" placeholder="Buscar por usuario o email..." value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
            <button type="submit" class="btn btn-solid">Buscar</button>
        </form>

        <div class="tabla-wrapper">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        if(isset($usuarios)){
                            if(mysqli_num_rows($usuarios) > 0){
                                while($resultado_usuarios = mysqli_fetch_assoc($usuarios)){
                                    ?>
                                    <tr>
                                        <td><?=htmlspecialchars($resultado_usuarios['id_usuario'])?></td>
                                        <td class="col-usuario"><?=htmlspecialchars($resultado_usuarios['username'])?></td>
                                        <td><?=htmlspecialchars($resultado_usuarios['email'])?></td>
                                        <td><span class="badge badge-admin"><?=htmlspecialchars(ucfirst($resultado_usuarios['rol']))?></span></td>
                                        <?php 
                                            if($resultado_usuarios['esta_baneado'] == 0){
                                            ?>
                                                <td><span class="badge badge-activo">Activo</span></td>
                                                <?php
                                            }else{
                                                ?>
                                                <td><span class="badge badge-baneado">Baneado</span></td>
                                            <?php
                                            }
                                        ?>
                                        <td class="col-fecha"><?=htmlspecialchars($resultado_usuarios['fecha_registro'])?></td>
                                        <td class="col-acciones">
                                            <form action="../banear_desbanear_usuario.php" method="POST">
                                                <input type="hidden" name="id_usuario" value="<?=$resultado_usuarios['id_usuario']?>">
                                                <?php 
                                                    if($resultado_usuarios['esta_baneado'] == 0){
                                                    ?>
                                                        <button type="submit" class="btn-accion btn-banear">Banear</button>
                                                    <?php
                                                    }else{
                                                    ?>
                                                        <button type="submit" class="btn-accion btn-desbanear">Desbanear</button>
                                                    <?php
                                                    }
                                                ?>
                                            </form>

                                            <form action="../dar_quitar_admin.php" method="POST">
                                                <input type="hidden" name="id_usuario" value="<?=$resultado_usuarios['id_usuario']?>">
                                                <?php 
                                                if($resultado_usuarios['rol'] == 'admin'){
                                                    ?>
                                                    <button type="submit" class="btn-accion btn-quitar-admin">Quitar admin</button>
                                                <?php
                                                }else{
                                                ?>
                                                    <button type="submit" class="btn-accion btn-hacer-admin">Hacer admin</button>
                                                <?php
                                                }
                                                ?>                                       
                                            </form>
                                        </td>
                                    </tr>
                                    <?php 
                                        if(isset($_SESSION['errores_baneo']['id'])){
                                            ?>
                                                <p class="msj-error"><?=$_SESSION['errores_baneo']['id']?></p>
                                            <?php
                                        }
                                    ?>
                                    <?php 
                                        if(isset($_SESSION['errores_admin']['id'])){
                                            ?>
                                                <p class="msj-error"><?=$_SESSION['errores_admin']['id']?></p>
                                            <?php
                                        }
                                    ?>
                                <?php
                                }
                            }else {
                                ?>
                                <tr>
                                    <td colspan="7">No se encontraron usuarios.</td>
                                </tr>
                                <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php 
        require_once '../componentes/footer.php';

        unset($_SESSION['errores_baneo']);
        unset($_SESSION['errores_admin']);
    ?> 
</body>
</html>