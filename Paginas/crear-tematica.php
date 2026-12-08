<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SESSION["rol"] !== "admin") {
    header("Location: ./foro.php");
    exit;
}

$errores = [];
$nombre = "";
$descripcion = "";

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
        $sql = "SELECT id FROM tematicas WHERE nombre = ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "s", $nombre);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) > 0) {
            $errores[] = "Ya existe una categoría con ese nombre.";
        }

        mysqli_stmt_close($consulta);
    }

    if (empty($errores)) {
        $sql = "INSERT INTO tematicas (nombre, descripcion)
                VALUES (?, ?)";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "ss",
            $nombre,
            $descripcion
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        header("Location: ./admin-tematicas.php");
        exit;
    }

    } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudo crear la categoría. Intentá nuevamente más tarde.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear categoría - Holocron</title>

    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">Crear categoría</h1>

            <p class="texto-introduccion-pagina">
                Agregá una temática para organizar las publicaciones del foro.
            </p>
        </section>

        <section class="section-contacto">
            <form action="./crear-tematica.php"
                  method="post"
                  class="formulario-contacto">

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
                    Crear categoría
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