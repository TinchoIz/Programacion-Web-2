<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SESSION["rol"] !== "admin") {
    header("Location: ./foro.php");
    exit;
}
try {
$sql = "SELECT id, nombre, descripcion, activo
        FROM tematicas
        ORDER BY nombre";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_execute($consulta);

$resultadoTematicas = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudieron cargar las categorías. Intentá nuevamente más tarde.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar categorías - Holocron</title>

    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/admin.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">
                Administrar categorías
            </h1>

            <p class="texto-introduccion-pagina">
                Consultá las categorías disponibles en el foro.
            </p>

            <p class="texto-introduccion-pagina">
                <a href="./admin.php">Volver a administración</a>
            </p>
        </section>

        <section class="contenedor-tematicas">
            <p>
                <a href="./crear-tematica.php">Crear categoría</a>
            </p>
            <table class="tabla-tematicas">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($tematica = mysqli_fetch_assoc($resultadoTematicas)) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($tematica["nombre"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($tematica["descripcion"]); ?>
                            </td>

                            <td>
                                <?php
                                if ((int) $tematica["activo"] === 1) {
                                    echo "Activa";
                                } else {
                                    echo "Inactiva";
                                }
                                ?>
                            </td>
                            <td>
                                <a href="./editar-tematica.php?id=<?php echo (int) $tematica["id"]; ?>">
                                    Editar
                                </a>

                            <form action="./cambiar-estado-tematica.php" method="post">
                                <input type="hidden" name="tematica_id" value="<?php echo (int) $tematica["id"]; ?>">

                            <?php if ((int) $tematica["activo"] === 1) { ?><input type="hidden" name="estado" value="0">

                            <button type="submit" class="boton-estado-tematica">Dar de baja</button>
                            <?php } else { ?>
                                    <input type="hidden" name="estado" value="1">

                                    <button type="submit" class="boton-estado-tematica">Reactivar</button>
                                <?php } ?>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>