<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';


if($_SESSION["rol"] !== "admin") {
    header("Location: ./bienvenida.php");
    exit;
}

if(!isset($_GET["id"])) {
    header("Location: ./admin.php");
    exit;
}

$id = (int) $_GET["id"];

if($id <= 0) {
    header("Location: ./admin.php");
    exit;
}

require_once '../Configuracion/conexion.php';

try {
$sql = "SELECT id, usuario, email, rol, activo FROM usuarios WHERE id = ?";

$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "i", $id);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$usuarioEditar = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudieron cargar los datos del usuario. Intentá nuevamente más tarde.");
}

if(!$usuarioEditar) {
    header("Location: ./admin.php");
    exit;
}

$errores = [];

if($_SERVER["REQUEST_METHOD"] == "POST") {

    if(isset($_POST["usuario"])) {
        $usuario = trim($_POST["usuario"]);

        if($usuario === "") {
            $errores[] = "El nombre de usuario no puede estar vacío."; 
        } elseif (strlen($usuario) > 50) {
            $errores[] = "El nombre de usuario no puede superar los 50 caracteres.";
        }
    } else {
        $errores[] = "No se recibió el nombre de usuario.";
    }

    if(isset($_POST["email"])) {
        $email = trim($_POST["email"]);

        if($email === "") {
            $errores[] = "El correo electrónico no puede estar vacío.";
        } elseif(strlen($email) > 120) {
            $errores[] = "El correo electrónico no puede superar los 120 caracteres.";
        } elseif(filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = "El correo electrónico no tiene un formato válido.";
        }
    } else {
        $errores[] = "No se recibió el correo electrónico.";
    }

    $rol = $usuarioEditar["rol"];

    if ($id == $_SESSION["usuario_id"]) {

        if (isset($_POST["rol"]) && $_POST["rol"] !== $rol) {
        $errores[] = "No podés modificar el rol de tu propia cuenta.";
        }
    } else {
        if (
         isset($_POST["rol"]) &&
            ($_POST["rol"] === "usuario" || $_POST["rol"] === "admin")
        ) {
            $rol = $_POST["rol"];
        } else {
            $errores[] = "Seleccioná un rol válido.";
        }
    }

    $usuarioEditar["rol"] = $rol;

    if(isset($usuario)) {
        $usuarioEditar["usuario"] = $usuario;
        }

    if(isset($email)) {
        $usuarioEditar["email"] = $email;
        }

    try {
        if (empty($errores)) {

        $sql = "SELECT id FROM usuarios WHERE usuario = ? AND id !=?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "si", $usuario, $id);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if(mysqli_stmt_num_rows($consulta) > 0) {
            $errores[] = "El nombre de usuario ya esta registrado.";
        }

        mysqli_stmt_close($consulta);

        $sql = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($consulta, "si", $email, $id);
        mysqli_stmt_execute($consulta);
        mysqli_stmt_store_result($consulta);

        if(mysqli_stmt_num_rows($consulta) > 0) {
            $errores[] = "El correo electrónico ya esta registrado.";
        }

        mysqli_stmt_close($consulta);
        
        if(empty($errores)) {
            $sql = "UPDATE usuarios SET usuario = ?, email = ?, rol = ? WHERE id = ?";
            $consulta = mysqli_prepare($conexion, $sql);

            mysqli_stmt_bind_param($consulta, "sssi", $usuario, $email, $rol, $id);
            mysqli_stmt_execute($consulta);

            mysqli_stmt_close($consulta);

            if($id == $_SESSION["usuario_id"]) {
                $_SESSION["usuario"] = $usuario;
            }

            $_SESSION["mensaje_exito"] = "Los datos del usuario se actualizaron correctamente.";

            header("Location: ./admin.php");
            exit;
        }

        }

        } catch (mysqli_sql_exception $error) {
        $errores[] = "No se pudieron guardar los datos del usuario. Intentá nuevamente más tarde.";
    }
    
    }

?>

<!DOCTYPE html>
<html lang="es">

    <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Iniciar Sesión</title>
    <meta name="description"
        content="Acceso de usuarios a Star Wars Fan Page.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>
<body>

    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">EDITAR USUARIO</h1>
            <p class="texto-introduccion-pagina">
               Modificá los datos de la cuenta seleccionada.
            </p>
           
        </section>

        <section class="section-contacto">
        <form action="./editar-usuario.php?id=<?php echo $id; ?>" method="post" class="formulario-contacto">
         
        <?php
        foreach ($errores as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }
        ?>

        <div class="campo-formulario">
                <label for="usuario">Nombre de usuario</label>
                <input type="text" id="usuario" name="usuario" maxlength="50" 
                value="<?php echo htmlspecialchars($usuarioEditar["usuario"]); ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="email">Correo eletrónico</label>
                <input type="email" id="email" name="email" maxlength="120" 
                value="<?php echo htmlspecialchars($usuarioEditar["email"]); ?>" required>
            </div>

        <?php if ($id != $_SESSION["usuario_id"]) { ?>
            <div class="campo-formulario">
                <label for="rol">Rol de la cuenta</label>

                <select id="rol" name="rol" required>
                <option value="usuario"
                    <?php if ($usuarioEditar["rol"] === "usuario") {
                        echo "selected";
                    } ?>>
                    Usuario
                </option>

                <option value="admin"
                    <?php if ($usuarioEditar["rol"] === "admin") {
                        echo "selected";
                    } ?>>
                    Administrador
                </option>
                 </select>
            </div>

        <?php } else { ?>

            <p>No podés modificar el rol de tu propia cuenta.</p>

        <?php } ?>

            <button type="submit" class="boton-contacto">Guardar cambios</button>
        </form>
        </section>

    </main>

    <?php include_once '../Componentes/footer.php'; ?>

</body>
</html>