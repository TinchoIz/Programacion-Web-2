<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/config.php';

if(!isset($_SESSION["usuario_id"])) {
    header("Location: " . BASE_URL . "/Paginas/login.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$idUsuario = (int) $_SESSION["usuario_id"];

try {
    $sql = "SELECT id, usuario, rol, activo FROM usuarios WHERE id = ?";
    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($consulta, "i", $idUsuario);
    mysqli_stmt_execute($consulta);

    $resultado = mysqli_stmt_get_result($consulta);
    $usuarioActual = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($consulta);

} catch (mysqli_sql_exception $error) {
    exit("No se pudo verificar tu cuenta. Intentá nuevamente más tarde.");
}

if (!$usuarioActual || (int) $usuarioActual["activo"] !== 1) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            [
                "expires" => time() - 3600,
                "path" => $parametros["path"],
                "domain" => $parametros["domain"],
                "secure" => $parametros["secure"],
                "httponly" => $parametros["httponly"],
                "samesite" => $parametros["samesite"]
            ]
        );
    }

    session_destroy();

    header("Location: " . BASE_URL ."/Paginas/login.php");
    exit;

}

$_SESSION["usuario"] = $usuarioActual["usuario"];
$_SESSION["rol"] = $usuarioActual["rol"];