<nav class="site-nav">
    <div class="nav-brand">
        <a href="/Cugliari_Santiago_2doParcial_PW2/index.php">ElTintero_</a>
    </div>
    
    <div class="nav-links">
        <a href="/Cugliari_Santiago_2doParcial_PW2/index.php" class="nav-item">Inicio</a>
        <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/discusiones.php" class="nav-item">Discusiones</a>
        <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/reglas.php" class="nav-item">Reglas</a>
        <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/sugerencias.php" class="nav-item">Sugerencias</a>
    </div>

    
    <div class="nav-acciones user-menu">
        <?php 
            if(isset($_SESSION['usuario_actual'])){
                ?>
                <span class="saludo-usuario">Hola, <?=htmlspecialchars($_SESSION['usuario_actual']['username'])?></span>
            <?php
            }
        ?>

        <div class="dropdown">
            <button class="btn btn-ghost">Opciones ⋮</button>
            <div class="dropdown-contenido">
                <a href="#">Mi perfil</a>
                <?php 
                    if($_SESSION['usuario_actual']['rol'] == "admin"){
                        ?>
                        <a href="#">Ver usuarios</a>
                        <a href="#">Ver temas</a>
                    <?php
                    }
                ?>                
                <hr>
                <a href="#" class="logout-link">Cerrar sesion</a>
            </div>
        </div>
    </div>
</nav>