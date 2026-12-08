<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$idPublicacion = (int) ($_GET["id"] ?? 0);

try {
$sql = "SELECT publicaciones.id,
               publicaciones.usuario_id,
               publicaciones.titulo,
               publicaciones.contenido,
               publicaciones.fecha_creacion,
               usuarios.usuario,
               tematicas.nombre AS tematica
        FROM publicaciones
        INNER JOIN usuarios ON publicaciones.usuario_id = usuarios.id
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
    exit("No se pudo cargar la publicación. Intentá nuevamente más tarde.");
}

if (!$publicacion) {
    header("Location: ./foro.php");
    exit;
}

$erroresComentario = [];
$textoComentario = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $textoComentario = trim($_POST["comentario"] ?? "");

    if ($textoComentario === "") {
        $erroresComentario[] = "El comentario no puede estar vacío.";
    } elseif (strlen($textoComentario) > 10000) {
        $erroresComentario[] = "El comentario es demasiado largo. Escribí una respuesta más breve.";
    }
try {
    if (empty($erroresComentario)) {
        $usuarioId = (int) $_SESSION["usuario_id"];

        $sql = "INSERT INTO comentarios
                (publicacion_id, usuario_id, contenido)
                VALUES (?, ?, ?)";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "iis",
            $idPublicacion,
            $usuarioId,
            $textoComentario
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        header("Location: ./publicacion.php?id=" . $idPublicacion);
        exit;
    }
     } catch (mysqli_sql_exception $error) {
        $erroresComentario[] = "No se pudo guardar el comentario. Intentá nuevamente más tarde.";
    }
}
try {
$sql = "SELECT comentarios.id,
               comentarios.usuario_id,
               comentarios.contenido,
               comentarios.fecha_creacion,
               usuarios.usuario
        FROM comentarios
        INNER JOIN usuarios ON comentarios.usuario_id = usuarios.id
        WHERE comentarios.publicacion_id = ?
          AND comentarios.activo = 1
        ORDER BY comentarios.fecha_creacion ASC, comentarios.id ASC";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $idPublicacion);
mysqli_stmt_execute($consulta);

$resultadoComentarios = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudieron cargar los comentarios. Intentá nuevamente más tarde.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Publicación - Holocron</title>

    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/foro.css">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">
                <?php echo htmlspecialchars($publicacion["titulo"]); ?>
            </h1>

            <p class="texto-introduccion-pagina">
                <a href="./foro.php">Volver al foro</a>
            </p>
        </section>

        <section class="categorias-foro">
            <article class="categoria-foro">
                <p>
                    Por <?php echo htmlspecialchars($publicacion["usuario"]); ?>
                    · Categoría:
                    <?php echo htmlspecialchars($publicacion["tematica"]); ?>
                </p>

                <p>
                    Fecha:
                    <?php echo htmlspecialchars($publicacion["fecha_creacion"]); ?>
                </p>

                <div class="contenido-publicacion"><?php echo htmlspecialchars($publicacion["contenido"]); ?></div>

                <?php
                if ((int) $publicacion["usuario_id"] === (int) $_SESSION["usuario_id"] || $_SESSION["rol"] === "admin") {
                    ?>
                        <p>
                            <a href="./editar-publicacion.php?id=<?php echo (int) $publicacion["id"]; ?>" class="boton-contacto enlace-perfil">
                                Editar publicación
                            </a>
                        </p>

                        <form action="./baja-publicacion.php" method="post">
                            <input type="hidden" name="publicacion_id" value="<?php echo (int) $publicacion["id"]; ?>">
                                <button type="submit" class="boton-contacto boton-borrar-publicacion">
                                    Borrar publicación
                                </button>
                        </form>
                    <?php } 
                ?>
            </article>
        </section>

        <section class="categorias-foro">
        <h2>Comentarios</h2>

        <?php if (mysqli_num_rows($resultadoComentarios) === 0) { ?>
            <p>Todavía no hay comentarios.</p>
        <?php } else { ?>

            <?php while ($comentario = mysqli_fetch_assoc($resultadoComentarios)) { ?>
                <article class="categoria-foro">
                    <h3>
                        <?php echo htmlspecialchars($comentario["usuario"]); ?>
                    </h3>

                    <p>
                        Fecha:
                        <?php echo htmlspecialchars($comentario["fecha_creacion"]); ?>
                    </p>

                    <div class="contenido-publicacion"><?php echo htmlspecialchars($comentario["contenido"]); ?></div>

                    <?php
                        if ((int) $comentario["usuario_id"] === (int) $_SESSION["usuario_id"]
                            || $_SESSION["rol"] === "admin") {
                        ?>
                        <form action="./baja-comentario.php" method="post">
                            <input type="hidden" name="comentario_id" value="<?php echo (int) $comentario["id"]; ?>">

                    <button type="submit" class="boton-contacto">Borrar comentario</button>
                    </form>
                <?php } 
                    ?>

                </article>
            <?php } ?>

        <?php } ?>
    </section>

    <section class="section-contacto">
        <form action="./publicacion.php?id=<?php echo (int) $idPublicacion; ?>"
            method="post"
            class="formulario-contacto">

            <?php foreach ($erroresComentario as $error) { ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php 
            } ?>

            <div class="campo-formulario">
                <label for="comentario">Escribí un comentario</label>

                <textarea id="comentario" name="comentario" rows="5" required><?php echo htmlspecialchars($textoComentario); ?></textarea>
            </div>

            <button type="submit" class="boton-contacto">Enviar comentario</button>
        </form>
    </section>

    </main>

    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>