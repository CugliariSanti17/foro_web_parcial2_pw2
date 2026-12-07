<?php 
    session_start();

    if(!isset($_SESSION['usuario_actual'])){
        header("Location: ./login.php"); 
        exit();
    }

    require_once '../conexion.php';
    
    require_once '../componentes/select_temas_comentarios_usuario.php';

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
    <title>Mi perfil | El tintero </title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/formularios.css">
    <link rel="stylesheet" href="../css/perfil.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>
<body>
    <?php 
        include_once '../componentes/nav.php';
    ?>

    <div class="page-header header-formularios">
        <div class="page-header-content">
            <h1>Mi Perfil</h1>
        </div>
    </div>

    <main class="container perfil-contenedor">

        <section class="perfil-card perfil-resumen">
            <div class="perfil-identidad">
                <div class="perfil-avatar" style="background-color: <?= $color_fondo ?>;">
                    <?= strtoupper(substr($_SESSION['usuario_actual']['username'], 0, 1)) ?>
                </div>
                <div>
                    <h2 class="perfil-nombre"><?= htmlspecialchars($_SESSION['usuario_actual']['username']) ?></h2>
                    <p class="perfil-email"><?= htmlspecialchars($_SESSION['usuario_actual']['email']) ?></p>
                </div>
            </div>
            <span class="badge <?= $_SESSION['usuario_actual']['rol'] == 'admin' ? 'badge-admin' : 'badge-usuario' ?>">
                <?= htmlspecialchars(ucfirst($_SESSION['usuario_actual']['rol'])) ?>
            </span>
        </section>

        <section class="perfil-stats">
            <article class="stat-card">
                <span class="stat-numero"><?=$total_temas?></span>
                <span class="stat-label">Temas creados</span>
            </article>

            <article class="stat-card">
                <span class="stat-numero"><?=$total_comentarios?></span>
                <span class="stat-label">Comentarios</span>
            </article>

            <article class="stat-card">
                <span class="stat-numero"><?=htmlspecialchars(date('Y-m-d', strtotime($_SESSION['usuario_actual']['fecha_registro'])))?></span>
                <span class="stat-label">Miembro desde</span>
            </article>
        </section>

        <section class="form-card w-100">
            <h2 class="perfil-seccion-titulo">Editar nombre de usuario</h2>

            <form action="../actualizar_username.php" method="POST" class="formulario-brutal">
                
                <?php 
                    if(isset($_SESSION['errores']['general'])){
                    ?>
                        <p class="msj-error"><?= $_SESSION['errores']['general'] ?></p>
                    <?php
                    }
                 ?>

                <?php 
                    if(isset($_SESSION['exito'])){
                    ?>
                        <p class="msj-exito"><?= $_SESSION['exito'] ?></p>
                    <?php
                    }
                 ?>

                <div class="form-group">
                    <label for="username">Nombre de usuario</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($_SESSION['datos']['username'] ?? $_SESSION['usuario_actual']['username']) ?>" required>

                    <?php 
                    if(isset($_SESSION['errores']['username'])){
                    ?>
                        <p class="msj-error"><?= $_SESSION['errores']['username'] ?></p>
                    <?php
                    }
                 ?>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email"  id="email" value="<?= htmlspecialchars($_SESSION['usuario_actual']['email']) ?>" disabled>
                    <small class="campo-ayuda">El correo electrónico no se puede modificar.</small>
                </div>

                <div class="form-acciones">
                    <button type="submit" class="btn btn-solid">Guardar cambios</button>
                </div>

            </form>
        </section>

        <section class="form-card w-100" id="formContrasenia">
            <h2 class="perfil-seccion-titulo">Cambiar contraseña</h2>

            <form action="../actualizar_contrasenia.php" method="POST" class="formulario-brutal">

                <?php 
                    if(isset($_SESSION['errores_password']['general'])){
                        ?>
                        <p class="msj-error"><?= $_SESSION['errores_password']['general'] ?></p>
                        <?php
                    }
                    ?>

                <?php 
                    if(isset($_SESSION['exito_password'])){
                        ?>
                        <p class="msj-exito"><?= $_SESSION['exito_password']?></p>
                        <?php
                    }
                ?>

                <div class="form-group">
                    <label for="password_actual">Contraseña actual</label>
                    <input type="password" id="password_actual" name="password_actual" required>

                    <?php 
                    if(isset($_SESSION['errores_password']['password_actual'])){
                        ?>
                        <p class="msj-error"><?= $_SESSION['errores_password']['password_actual'] ?></p>
                        <?php
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label for="password_nueva">Nueva contraseña</label>
                    <input type="password" id="password_nueva" name="password_nueva" required>

                    <?php 
                    if(isset($_SESSION['errores_password']['password_nueva'])){
                        ?>
                        <p class="msj-error"><?= $_SESSION['errores_password']['password_nueva'] ?></p>
                        <?php
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label for="password_confirmar">Repetir nueva contraseña</label>
                    <input type="password" id="password_confirmar" name="password_confirmar" required>

                    <?php 
                    if(isset($_SESSION['errores_password']['password_confirmar'])){
                        ?>
                        <p class="msj-error"><?= $_SESSION['errores_password']['password_confirmar'] ?></p>
                        <?php
                    }
                    ?>
                </div>

                <div class="form-acciones">
                    <button type="submit" class="btn btn-solid">Actualizar contraseña</button>
                </div>

            </form>
        </section>
    </main>

    <?php 
        include_once '../componentes/footer.php';

        unset($_SESSION['errores']);
        unset($_SESSION['errores_password']);
        unset($_SESSION['datos']);
        unset($_SESSION['exito']);
        unset($_SESSION['exito_password']);
    ?>
</body>
</html>