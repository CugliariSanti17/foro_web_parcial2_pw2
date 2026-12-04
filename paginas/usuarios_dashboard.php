<?php 
    session_start();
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
            <span class="admin-contador">Total: 3 usuarios</span>
        </div>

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
                    <tr>
                        <td>1</td>
                        <td class="col-usuario">santi_admin</td>
                        <td>santi@eltintero.com</td>
                        <td><span class="badge badge-admin">Admin</span></td>
                        <td><span class="badge badge-activo">Activo</span></td>
                        <td class="col-fecha">12/03/2026</td>
                        <td class="col-acciones">
                            <button type="button" class="btn-accion btn-banear">Banear</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td class="col-usuario">ana_lectora</td>
                        <td>ana@correo.com</td>
                        <td><span class="badge badge-usuario">Usuario</span></td>
                        <td><span class="badge badge-activo">Activo</span></td>
                        <td class="col-fecha">12/03/2026</td>
                        <td class="col-acciones">
                            <button type="button" class="btn-accion btn-banear">Banear</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td class="col-usuario">carlos_99</td>
                        <td>carlos99@correo.com</td>
                        <td><span class="badge badge-usuario">Usuario</span></td>
                        <td><span class="badge badge-baneado">Baneado</span></td>
                        <td class="col-fecha">12/03/2026</td>
                        <td class="col-acciones">
                            <button type="button" class="btn-accion btn-desbanear">Desbanear</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <?php 
        require_once '../componentes/footer.php';
    ?> 
</body>
</html>