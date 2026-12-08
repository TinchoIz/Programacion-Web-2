<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

$idUsuario = (int) $_SESSION["usuario_id"];

try {
    $sql = "SELECT id, usuario, email, rol, bando FROM usuarios WHERE id = ?";
    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($consulta, "i", $idUsuario);
    mysqli_stmt_execute($consulta);

    $resultado = mysqli_stmt_get_result($consulta);
    $usuarioPerfil = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cargar el perfil. Intentá nuevamente más tarde.");
}

if (!$usuarioPerfil) {
    header("Location: " . BASE_URL . "/Paginas/logout.php");
    exit;
}

if($usuarioPerfil["bando"] === "oscuro") {
    $claseBando = "perfil-oscuro";
} else{
    $claseBando = "perfil-rebeldes";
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

    $bando = $_POST["bando"] ?? "";

    if ($bando !== "oscuro" && $bando !== "rebeldes") {
        $errores[] = "Seleccioná un bando válido.";

        } else {
            $usuarioPerfil["bando"] = $bando;
    }
try {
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
        $sql = "UPDATE usuarios SET usuario = ?, email = ?, bando = ? WHERE id = ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "sssi",
            $usuario,
            $email,
            $bando,
            $idUsuario
        );

        mysqli_stmt_execute($consulta);
        mysqli_stmt_close($consulta);

        $_SESSION["usuario"] = $usuario;

        $_SESSION["mensaje_perfil"] = "Tus datos se actualizaron correctamente.";

        header("Location: " . BASE_URL . "/Paginas/perfil.php");
        exit;
    }
    } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudieron guardar los cambios. Intentá nuevamente más tarde.";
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
    <link rel="stylesheet" href="../Estilos/perfil.css">
</head>

<body>
    <?php include_once '../Componentes/header.php'; ?>

    <main class="<?php echo $claseBando; ?>">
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

                <fieldset class="selector-bando">
                    <legend>Elegí tu bando</legend>

                    <input type="hidden" id="bando" name="bando" value="<?php echo htmlspecialchars($usuarioPerfil["bando"]); ?>">

                    <div class="opciones-bando">
                        <div class="opcion-bando">
                            <button type="button" id="boton-oscuro" class="boton-bando"><img src="../Recursos/Imagenes/Bandos/imperio-generado.png"
                            alt="Elegir el lado oscuro" width="80" height="80">
                            </button>

                            <span>Lado oscuro</span>

                    </div>

                        <div class="opcion-bando">
                            <button type="button" id="boton-rebeldes" class="boton-bando"><img src="../Recursos/Imagenes/Bandos/rebeldes-generado.png"
                            alt="Elegir a los rebeldes" width="80" height="80">
                            </button>

                            <span>Rebeldes</span>
                        </div>
                    </div>

                    <p id="mensaje-bando">
                        Bando elegido:
                        <?php

                        if ($usuarioPerfil["bando"] === "oscuro") {
                            echo "Lado oscuro";
                        } else {
                            echo "Rebeldes";
                        }
                        ?>
                    </p>
                </fieldset>

                <button type="submit" class="boton-contacto">
                    Guardar cambios
                </button>

                <a href="./cambiar-password.php">Cambiar mi contraseña</a>

                <p>
                    <a href="./bienvenida.php">Volver a mi cuenta</a>
                </p>

            </form>
        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>


        <script>
            const campoBando = document.getElementById("bando");
            const botonOscuro = document.getElementById("boton-oscuro");
            const botonRebeldes = document.getElementById("boton-rebeldes");
            const mensajeBando = document.getElementById("mensaje-bando");

        botonOscuro.addEventListener("click", function () {
            campoBando.value = "oscuro";
            mensajeBando.textContent = "Bando elegido: Lado oscuro";
        });

        botonRebeldes.addEventListener("click", function () {
            campoBando.value = "rebeldes";
            mensajeBando.textContent = "Bando elegido: Rebeldes";
        });
        </script>
</body>
</html>