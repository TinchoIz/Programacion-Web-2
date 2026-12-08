<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$buscar = trim($_GET["buscar"] ?? "");
$tematicaId = (int) ($_GET["tematica_id"] ?? 0);

if ($tematicaId < 0) {
    $tematicaId = 0;
}

$buscarLike = "%" . $buscar . "%";

try {
$sql = "SELECT id, nombre, descripcion
        FROM tematicas
        WHERE activo = 1
        ORDER BY nombre";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_execute($consulta);

$resultadoTematicas = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

$sql = "SELECT publicaciones.id,
               publicaciones.titulo,
               publicaciones.fecha_creacion,
               usuarios.usuario,
               tematicas.nombre AS tematica
        FROM publicaciones
        INNER JOIN usuarios ON publicaciones.usuario_id = usuarios.id
        INNER JOIN tematicas ON publicaciones.tematica_id = tematicas.id
        WHERE publicaciones.activo = 1
          AND tematicas.activo = 1
          AND publicaciones.titulo LIKE ?
          AND (? = 0 OR publicaciones.tematica_id = ?)
        ORDER BY publicaciones.fecha_creacion DESC, publicaciones.id DESC";

$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $consulta,
    "sii",
    $buscarLike,
    $tematicaId,
    $tematicaId
);

mysqli_stmt_execute($consulta);

$resultadoPublicaciones = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

$sqlCategorias = "SELECT id, nombre
                              FROM tematicas
                              WHERE activo = 1
                              ORDER BY nombre";

            $consultaCategorias = mysqli_prepare($conexion, $sqlCategorias);
            mysqli_stmt_execute($consultaCategorias);

            $resultadoCategorias = mysqli_stmt_get_result($consultaCategorias);
            mysqli_stmt_close($consultaCategorias);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cargar el foro. Intentá nuevamente más tarde.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro - Holocron</title>
    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/foro.css">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>
<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">FORO HOLOCRON</h1>

            <p class="texto-introduccion-pagina">
                Compartí tus ideas y debatí con otros fans de Star Wars.
            </p>

            <p class="texto-introduccion-pagina">
                <a href="./bienvenida.php">Volver a mi cuenta</a>
            </p>
        </section>

        <section class="categorias-foro">
            <h2>Categorías del foro</h2>

            <?php if (mysqli_num_rows($resultadoTematicas) === 0) { ?>
                <p>Todavía no hay categorías disponibles.</p>
            <?php 
            } else { ?>

            <?php while ($tematica = mysqli_fetch_assoc($resultadoTematicas)) { ?>
                <article class="categoria-foro">
                    <h3>
                        <a href="./foro.php?tematica_id=<?php echo (int) $tematica["id"]; ?>">
                            <?php echo htmlspecialchars($tematica["nombre"]); ?>
                        </a>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($tematica["descripcion"]); ?>
                    </p>
                </article>
            <?php 
            } ?>

            <?php } ?>
        </section>
        
        <section class="categorias-foro">
            <h2>Publicaciones recientes</h2>

    <form action="./foro.php" method="get" class="formulario-contacto">
        <div class="campo-formulario">
            <label for="buscar">Buscar por título</label>
            <input type="text" id="buscar" name="buscar" maxlength="150" value="<?php echo htmlspecialchars($buscar); ?>">
        </div>

        <div class="campo-formulario">
            <label for="tematica_id">Categoría</label>

        <select id="tematica_id" name="tematica_id">
            <option value="0">Todas las categorías</option>

            <?php

            while ($categoria = mysqli_fetch_assoc($resultadoCategorias)) {
            ?>
                <option value="<?php echo (int) $categoria["id"]; ?>"
                    <?php if ($tematicaId === (int) $categoria["id"]) { echo "selected"; } ?>>
                    <?php echo htmlspecialchars($categoria["nombre"]); ?>
                </option>
            <?php } ?>
        </select>
        </div>

        <button type="submit" class="boton-contacto">Buscar</button>

        <p>
            <a href="./foro.php">Limpiar búsqueda</a>
        </p>
    </form>

            <a href="./crear-publicacion.php" class="boton-contacto enlace-perfil">
                Crear publicación
            </a>

            <?php if (mysqli_num_rows($resultadoPublicaciones) === 0) { ?>
                <p>No se encontraron publicaciones para esta búsqueda.</p>
            <?php 
            } else { ?>

                <?php while ($publicacion = mysqli_fetch_assoc($resultadoPublicaciones)) { ?>
                    <article class="categoria-foro">
                        <h3>
                            <a href="./publicacion.php?id=<?php echo (int) $publicacion["id"]; ?>">
                                <?php echo htmlspecialchars($publicacion["titulo"]); ?>
                            </a>
                        </h3>

                        <p>
                            Por <?php echo htmlspecialchars($publicacion["usuario"]); ?>
                            · Categoría:
                            <?php echo htmlspecialchars($publicacion["tematica"]); ?>
                        </p>

                        <p>
                            Fecha:
                            <?php echo htmlspecialchars($publicacion["fecha_creacion"]); ?>
                        </p>
                    </article>
                    <?php 
                } ?>

            <?php  
            } ?>
        </section>

    </main>
    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>