<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$errores = [];
$tematicaId = 0;
$titulo = "";
$contenido = "";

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
        $errores[] = "El contenido no puede superar los 10000 bytes.";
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
        $usuarioId = (int) $_SESSION["usuario_id"];

        $sql = "INSERT INTO publicaciones
                (usuario_id, tematica_id, titulo, contenido)
                VALUES (?, ?, ?, ?)";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "iiss",
            $usuarioId,
            $tematicaId,
            $titulo,
            $contenido
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        header("Location: ./foro.php");
        exit;
    }

    } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudo crear la publicación. Intentá nuevamente más tarde.";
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear publicación - Holocron</title>

    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
    <link rel="stylesheet" href="../Estilos/foro.css">
    
    <?php include_once '../Componentes/header.php'; ?>
</head>
    
    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">Crear publicación</h1>

            <p class="texto-introduccion-pagina">
                Elegí una categoría y compartí tu tema con la comunidad.
            </p>
        </section>

        <section class="section-contacto">
            <form action="./crear-publicacion.php"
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
                    <input type="text" id="titulo" name="titulo" maxlength="150" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>

                <div class="campo-formulario">
                    <label for="contenido">Contenido</label>
                    <textarea id="contenido" name="contenido" rows="8" required><?php echo htmlspecialchars($contenido); ?></textarea>
                </div>

                <button type="submit" class="boton-contacto">Publicar</button>

                <p>
                    <a href="./foro.php">Volver al foro</a>
                </p>
            </form>
        </section>
    </main>
        <?php include_once '../Componentes/footer.php'; ?>
<body>
    
</body>
</html>