<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$idPublicacion = (int) ($_GET["id"] ?? 0);
$usuarioId = (int) $_SESSION["usuario_id"];

try {
$sql = "SELECT publicaciones.id,
               publicaciones.usuario_id,
               publicaciones.tematica_id,
               publicaciones.titulo,
               publicaciones.contenido
        FROM publicaciones
        INNER JOIN tematicas ON publicaciones.tematica_id = tematicas.id
        WHERE publicaciones.id = ?
          AND publicaciones.activo = 1
          AND tematicas.activo = 1";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $idPublicacion);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$publicacion = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cargar la publicación para editarla. Intentá nuevamente más tarde.");
}

if (!$publicacion) {
    header("Location: ./foro.php");
    exit;
}

if ((int) $publicacion["usuario_id"] !== $usuarioId
    && $_SESSION["rol"] !== "admin") {

    header("Location: ./publicacion.php?id=" . $idPublicacion);
    exit;
}

$errores = [];
$tematicaId = (int) $publicacion["tematica_id"];
$titulo = $publicacion["titulo"];
$contenido = $publicacion["contenido"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tematicaId = (int) ($_POST["tematica_id"] ?? 0);
    $titulo = trim($_POST["titulo"] ?? "");
    $contenido = trim($_POST["contenido"] ?? "");

    if ($tematicaId <= 0) {
        $errores[] = "Seleccioná una categoría.";
    }

    if ($titulo === "") {
        $errores[] = "El título no puede estar vacío.";
    } elseif (strlen($titulo) > 150) {
        $errores[] = "El título no puede superar los 150 caracteres.";
    }

    if ($contenido === "") {
        $errores[] = "El contenido no puede estar vacío.";
    } elseif (strlen($contenido) > 10000) {
        $errores[] = "El contenido es demasiado largo. Escribí un texto más breve.";
    }

 try {
    if (empty($errores)) {
        $sql = "SELECT id FROM tematicas WHERE id = ? AND activo = 1";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "i", $tematicaId);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) === 0) {
            $errores[] = "La categoría seleccionada no está disponible.";
        }

        mysqli_stmt_close($consulta);
    }

    if (empty($errores)) {
        $sql = "UPDATE publicaciones
                SET tematica_id = ?, titulo = ?, contenido = ?
                WHERE id = ?";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "issi",
            $tematicaId,
            $titulo,
            $contenido,
            $idPublicacion
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        header("Location: ./publicacion.php?id=" . $idPublicacion);
        exit;
    }
    } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudieron guardar los cambios de la publicación. Intentá nuevamente más tarde.";
    }
}
try {
$sql = "SELECT id, nombre
        FROM tematicas
        WHERE activo = 1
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
    <title>Editar publicación - Holocron</title>

    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
    <link rel="stylesheet" href="../Estilos/foro.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">Editar publicación</h1>
        </section>

        <section class="section-contacto">
            <form action="./editar-publicacion.php?id=<?php echo (int) $idPublicacion; ?>"
                  method="post"
                  class="formulario-contacto">

                <?php foreach ($errores as $error) { ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php } ?>

                <div class="campo-formulario">
                    <label for="tematica_id">Categoría</label>

                    <select id="tematica_id" name="tematica_id" required>
                        <option value="">Seleccioná una categoría</option>

                        <?php while ($tematica = mysqli_fetch_assoc($resultadoTematicas)) { ?>
                            <option value="<?php echo (int) $tematica["id"]; ?>"
                                <?php if ($tematicaId === (int) $tematica["id"]) { echo "selected"; } ?>>
                                <?php echo htmlspecialchars($tematica["nombre"]); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo"
                           maxlength="150"
                           value="<?php echo htmlspecialchars($titulo); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="contenido">Contenido</label>
                    <textarea id="contenido" name="contenido"
                              rows="8" required><?php echo htmlspecialchars($contenido); ?></textarea>
                </div>

                <button type="submit" class="boton-contacto">
                    Guardar cambios
                </button>

                <p>
                    <a href="./publicacion.php?id=<?php echo (int) $idPublicacion; ?>">
                        Volver a la publicación
                    </a>
                </p>
            </form>
        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>