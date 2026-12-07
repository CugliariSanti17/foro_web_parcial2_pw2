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

    <?php 
    if(isset($_SESSION['usuario_actual'])){
        ?>
        <div class="nav-acciones user-menu">
            <span class="saludo-usuario">Hola, <?=htmlspecialchars($_SESSION['usuario_actual']['username'])?></span>
            
            <div class="dropdown">
                <button class="btn btn-ghost">Opciones ⋮</button>
                <div class="dropdown-contenido">
                    <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/miPerfil.php">Mi perfil</a>
                    <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/misTemas.php">Mis temas</a>
                    <?php 
                        if($_SESSION['usuario_actual']['rol'] == "admin"){
                            ?>
                            <hr>
                            <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/usuarios_dashboard.php">Ver usuarios</a>
                            <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/topicos_dashboard.php">Ver tópicos</a>
                            <a href="/Cugliari_Santiago_2doParcial_PW2/paginas/sugerencias_dashboard.php">Ver sugerencias</a>
                        <?php
                        }
                    ?>                
                    <hr>
                    <form action="/Cugliari_Santiago_2doParcial_PW2/logout.php" method="POST">
                        <button class="logout-link" type="submit">Cerrar sesion</button>
                    </form>
                </div>
            </div>
        </div>
        <?php
    } 
    ?>
</nav>