<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar usuario | El tintero</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/formularios.css">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
</head>

<body>
    <?php 
        include_once '../componentes/nav.php';
    ?>

    <div class="page-header header-formularios">
        <div class="page-header-content">
            <h1>Crear Cuenta</h1> 
        </div>
    </div>

    <div class="container contenedor-centrado">
        <main class="form-card w-100">
            
            <form action="../registrar_usuario.php" method="POST" class="formulario-brutal">
                
                <?php 
                    if(isset($_SESSION['errores']['general'])){
                ?>
                        <p class="msj-error"><?=$_SESSION['errores']['general']?></p>
                <?php
                    }
                ?>

                <div class="form-group">
                    <label for="username">Nombre de usuario</label>
                    <input type="text" id="username" name="username" placeholder="Ej: santi_dev" value="<?= htmlspecialchars($_SESSION['datos']['username'] ?? '') ?>" required>

                    <?php 
                        if(isset($_SESSION['errores']['username'])){
                    ?>
                            <p class="msj-error"><?=$_SESSION['errores']['username']?></p>
                    <?php
                        }
                    ?>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tuemail@ejemplo.com" value="<?= htmlspecialchars($_SESSION['datos']['email'] ?? '') ?>" required>

                    <?php 
                        if(isset($_SESSION['errores']['email'])){
                    ?>
                            <p class="msj-error"><?=$_SESSION['errores']['email']?></p>
                    <?php
                        }
                    ?>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>

                    <?php 
                        if(isset($_SESSION['errores']['password'])){
                    ?>
                            <p class="msj-error"><?=$_SESSION['errores']['password']?></p>
                    <?php
                        }
                    ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Repetir contraseña</label>
                    <input type="password" id="confirm_password" name="confirmar_password" placeholder="••••••••" required>

                    <?php 
                        if(isset($_SESSION['errores']['confirmar_password'])){
                    ?>
                            <p class="msj-error"><?=$_SESSION['errores']['confirmar_password']?></p>
                    <?php
                        }
                    ?>
                </div>

                <div class="form-acciones">
                    <button type="submit" class="btn btn-solid">Registrarse</button>
                </div>

                <p class="tema-meta">
                    ¿Ya tenés cuenta? <a href="../paginas/login.php">Iniciá sesión acá</a>
                </p>

            </form>
        </main>
    </div>

    <?php 
        include_once '../componentes/footer.php';
        unset($_SESSION['errores']);
        unset($_SESSION['datos']);
    ?>
</body>
</html>