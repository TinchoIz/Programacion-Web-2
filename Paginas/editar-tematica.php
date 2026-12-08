<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SESSION["rol"] !== "admin") {
    header("Location: ./foro.php");
    exit;
}

$idTematica = (int) ($_GET["id"] ?? 0);

try {
$sql = "SELECT id, nombre, descripcion
        FROM tematicas
        WHERE id = ?";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $idTematica);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$tematica = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cargar la categoría para editarla. Intentá nuevamente más tarde.");
}

if (!$tematica) {
    header("Location: ./admin-tematicas.php");
    exit;
}

$errores = [];
$nombre = $tematica["nombre"];
$descripcion = $tematica["descripcion"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");

    if ($nombre === "") {
        $errores[] = "El nombre no puede estar vacío.";
    } elseif (strlen($nombre) > 100) {
        $errores[] = "El nombre es demasiado largo.";
    }

    if ($descripcion === "") {
        $errores[] = "La descripción no puede estar vacía.";
    } elseif (strlen($descripcion) > 255) {
        $errores[] = "La descripción es demasiado larga.";
    }

try {
    if (empty($errores)) {
        $sql = "SELECT id FROM tematicas
                WHERE nombre = ? AND id != ?";

        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "si", $nombre, $idTematica);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) > 0) {
            $errores[] = "Ya existe otra categoría con ese nombre.";
        }

        mysqli_stmt_close($consulta);
    }

    if (empty($errores)) {
        $sql = "UPDATE tematicas
                SET nombre = ?, descripcion = ?
                WHERE id = ?";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "ssi",
            $nombre,
            $descripcion,
            $idTematica
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        header("Location: ./admin-tematicas.php");
        exit;
    }
    } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudieron guardar los cambios de la categoría. Intentá nuevamente más tarde.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar categoría - Holocron</title>

    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">Editar categoría</h1>

            <p class="texto-introduccion-pagina">
                Actualizá el nombre y la descripción de la categoría.
            </p>
        </section>

        <section class="section-contacto">
            <form action="./editar-tematica.php?id=<?php echo (int) $idTematica; ?>" method="post" class="formulario-contacto">

                <?php foreach ($errores as $error) { ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php } ?>

                <div class="campo-formulario">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($nombre); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion"
                              rows="4" maxlength="255"
                              required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <button type="submit" class="boton-contacto">
                    Guardar cambios
                </button>

                <p>
                    <a href="./admin-tematicas.php">Volver a categorías</a>
                </p>
            </form>
        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>