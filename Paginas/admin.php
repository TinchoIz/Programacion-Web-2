<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';


if($_SESSION["rol"] !== "admin") {
    header("Location: ./bienvenida.php");
    exit;
}

require_once '../Configuracion/conexion.php';

try {
$sql = "SELECT id, usuario, email, rol, activo FROM usuarios ORDER BY id";
$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cargar la lista de usuarios. Intentá nuevamente más tarde.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración - Star Wars Fan Page</title>
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/admin.css">
</head>
<body>

    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">
                PANEL DE ADMINISTRACIÓN
            </h1>

            <p class="texto-introduccion-pagina">
                Administrá los usuarios y las categorías del foro.
            </p>
               
            <p class="texto-introduccion-pagina">
                <a href="./admin-tematicas.php">Administrar categorías del foro</a>
            </p>
        </section>

        <?php
        if(isset($_SESSION["mensaje_exito"])) {
            echo '<p class="texto-introduccion-pagina">' . htmlspecialchars($_SESSION["mensaje_exito"]) . '</p>';

            unset($_SESSION["mensaje_exito"]);
        }
        ?>

        <section class="section-administracion"> 
        <h2>Usuarios registrados</h2>
        
        <table class="tabla-usuarios">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Correo electrónico</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            
            <tbody>
                <?php

                while($fila = mysqli_fetch_assoc($resultado)) {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila["usuario"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["email"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["rol"]); ?></td>

                        <td>
                            <?php
                            if($fila["activo"] == 1) {
                                echo "Activo";
                            
                                } else {
                                    echo "Inactivo";
                                }
                                ?>
                        </td>
                                <td>
                                    <a href="./editar-usuario.php?id=<?php echo (int)$fila["id"]; ?>">Editar</a>

                                    <?php
                                    if($fila["activo"] == 1 && $fila["id"] != $_SESSION["usuario_id"]) {
                                    ?>

                                    <form action="./baja-usuario.php" method="post">
                                        <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">

                                        <button type="submit">Dar de baja</button>
                                    </form>
                                <?php
                                } else if ($fila["activo"] == 0) {
                                ?>
                                    <form action="./reactivar-usuario.php" method="post">
                                        <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">

                                        <button type="submit">Reactivar</button>
                                    </form>
                                <?php    
                                }
                                ?>    
                        </td>
                    </tr>
                    <?php    
                }
                mysqli_stmt_close($consulta);
                ?>

            </tbody>
        </table>

        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>

</body>
</html>