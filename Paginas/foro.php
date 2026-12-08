<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$sql = "SELECT id, nombre, descripcion
        FROM tematicas
        WHERE activo = 1
        ORDER BY nombre";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_execute($consulta);

$resultadoTematicas = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

$sql = "SELECT  publicaciones.id,
                publicaciones.titulo,
                publicaciones.fecha_creacion,
                usuarios.usuario,
                tematicas.nombre AS tematica
    FROM publicaciones
    INNER JOIN usuarios ON publicaciones.usuario_id = usuarios.id
    INNER JOIN tematicas ON publicaciones.tematica_id = tematicas.id
    WHERE publicaciones.activo = 1
    AND tematicas.activo = 1
    ORDER BY publicaciones.fecha_creacion DESC, publicaciones.id DESC";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_execute($consulta);

$resultadoPublicaciones = mysqli_stmt_get_result($consulta);
mysqli_stmt_close($consulta);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro - Holocorn</title>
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
                        <?php echo htmlspecialchars($tematica["nombre"]); ?>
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

            <a href="./crear-publicacion.php" class="boton-contacto enlace-perfil">
                Crear publicación
            </a>

            <?php if (mysqli_num_rows($resultadoPublicaciones) === 0) { ?>
                <p>Todavía no hay publicaciones. ¡Pronto podrás crear la primera!</p>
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