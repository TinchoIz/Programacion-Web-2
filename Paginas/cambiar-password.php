<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $passwordActual = $_POST["password_actual"] ?? "";
    $passwordNueva = $_POST["password_nueva"] ?? "";
    $passwordConfirmacion = $_POST["password_confirmacion"] ?? "";

    if ($passwordActual === "") {
        $errores[] = "Ingresá tu contraseña actual.";
    }

    if ($passwordNueva === "") {
        $errores[] = "Ingresá una nueva contraseña.";
    }

    if ($passwordConfirmacion === "") {
        $errores[] = "Repetí la nueva contraseña.";
    }

    if (
        $passwordNueva !== "" &&
        $passwordConfirmacion !== "" &&
        $passwordNueva !== $passwordConfirmacion
    ) {
        $errores[] = "La nueva contraseña y su repetición no coinciden.";
    }

try {
if (empty($errores)) {
    $idUsuario = (int) $_SESSION["usuario_id"];

    $sql = "SELECT password FROM usuarios WHERE id = ?";
    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($consulta, "i", $idUsuario);
    mysqli_stmt_execute($consulta);

    $resultado = mysqli_stmt_get_result($consulta);
    $cuenta = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($consulta);

    if (!$cuenta) {
        $errores[] = "No se pudo encontrar tu cuenta.";
    
        } elseif (!password_verify($passwordActual, $cuenta["password"])) {
        $errores[] = "La contraseña actual es incorrecta.";
    }
    if (empty($errores)) {
        $passwordHash = password_hash($passwordNueva, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET password = ? WHERE id = ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "si",
            $passwordHash,
            $idUsuario
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        session_regenerate_id(true);

        $_SESSION["mensaje_perfil"] = "Tu contraseña se actualizó correctamente.";

        header("Location: " . BASE_URL . "/Paginas/perfil.php");
        exit;
    }
}

} catch (mysqli_sql_exception $error) {
    $errores[] = "No se pudo procesar el cambio de contraseña. Intentá nuevamente más tarde.";
}

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cambiar contraseña - Holocron</title>

    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">
                CAMBIAR CONTRASEÑA
            </h1>

            <p class="texto-introduccion-pagina">
                Ingresá tu contraseña actual y elegí una nueva.
            </p>
        </section>

        <section class="section-contacto">
            <form action="./cambiar-password.php" method="post"
                  class="formulario-contacto">

                <?php 
                foreach ($errores as $error) { ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php } 
                ?>

                <div class="campo-formulario">
                    <label for="password_actual">Contraseña actual</label>
                    <input type="password" id="password_actual" name="password_actual" autocomplete="current-password" required>
                </div>

                <div class="campo-formulario">
                    <label for="password_nueva">Nueva contraseña</label>
                    <input type="password" id="password_nueva" name="password_nueva" autocomplete="new-password" required>
                </div>

                <div class="campo-formulario">
                    <label for="password_confirmacion">Repetí la nueva contraseña</label>
                    <input type="password" id="password_confirmacion" name="password_confirmacion" autocomplete="new-password" required>
                </div>

                <button type="submit" class="boton-contacto">Cambiar contraseña</button>

                <a href="./perfil.php">Volver a mi perfil</a>
            </form>
        </section>
    </main>

        <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>
