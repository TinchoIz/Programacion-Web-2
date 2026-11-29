<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$idUsuario = (int) $_SESSION["usuario_id"];

$sql = "SELECT id, usuario, email, rol FROM usuarios WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "i", $idUsuario);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$usuarioPerfil = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

if (!$usuarioPerfil) {
    header("Location: " . BASE_URL . "/Paginas/logout.php");
    exit;
}

$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["usuario"])) {
        $usuario = trim($_POST["usuario"]);

        if ($usuario === "") {
            $errores[] = "El nombre de usuario no puede estar vacío.";
        } elseif (strlen($usuario) > 50) {
            $errores[] = "El nombre de usuario no puede superar los 50 caracteres.";
        }

        $usuarioPerfil["usuario"] = $usuario;
    } else {
        $errores[] = "No se recibió el nombre de usuario.";
    }

    if (isset($_POST["email"])) {
        $email = trim($_POST["email"]);

        if ($email === "") {
            $errores[] = "El correo electrónico no puede estar vacío.";
        } elseif (strlen($email) > 120) {
            $errores[] = "El correo electrónico no puede superar los 120 caracteres.";
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = "El correo electrónico no tiene un formato válido.";
        }

        $usuarioPerfil["email"] = $email;
    } else {
        $errores[] = "No se recibió el correo electrónico.";
    }

    if (empty($errores)) {
        $sql = "SELECT id FROM usuarios WHERE usuario = ? AND id != ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "si", $usuario, $idUsuario);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) > 0) {
        $errores[] = "El nombre de usuario ya está registrado.";
        }

        mysqli_stmt_close($consulta);

        $sql = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "si", $email, $idUsuario);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if (mysqli_stmt_num_rows($consulta) > 0) {
            $errores[] = "El correo electrónico ya está registrado.";
        }

        mysqli_stmt_close($consulta);
    }

    if (empty($errores)) {
        $sql = "UPDATE usuarios SET usuario = ?, email = ? WHERE id = ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "ssi",
            $usuario,
            $email,
            $idUsuario
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        $_SESSION["usuario"] = $usuario;

        $_SESSION["mensaje_perfil"] = "Tus datos se actualizaron correctamente.";

        header("Location: " . BASE_URL . "/Paginas/perfil.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi perfil - Holocron</title>

    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">MI PERFIL</h1>

            <p class="texto-introduccion-pagina">
                Consultá y actualizá los datos de tu cuenta.
            </p>
        </section>

        <?php 
        if (isset($_SESSION["mensaje_perfil"])) { ?>
            <p class="texto-introduccion-pagina">
                <?php echo htmlspecialchars($_SESSION["mensaje_perfil"]); ?>
            </p>

        <?php unset($_SESSION["mensaje_perfil"]); ?>
        <?php } 
        ?>

        <section class="section-contacto">
            <form action="./perfil.php" method="post"
                  class="formulario-contacto">

                <?php foreach ($errores as $error) { ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php } ?>

                <div class="campo-formulario">
                    <label for="usuario">Nombre de usuario</label>

                    <input type="text" id="usuario" name="usuario"
                           maxlength="50"
                           value="<?php echo htmlspecialchars($usuarioPerfil["usuario"]); ?>"
                           required>
                </div>

                <div class="campo-formulario">
                    <label for="email">Correo electrónico</label>

                    <input type="email" id="email" name="email"
                           maxlength="120"
                           value="<?php echo htmlspecialchars($usuarioPerfil["email"]); ?>"
                           required>
                </div>

                <button type="submit" class="boton-contacto">
                    Guardar cambios
                </button>

                <a href="./cambiar-password.php">Cambiar mi contraseña</a>
                
            </form>
        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>
</body>
</html>