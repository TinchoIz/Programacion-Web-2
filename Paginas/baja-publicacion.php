<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./foro.php");
    exit;
}

$idPublicacion = (int) ($_POST["publicacion_id"] ?? 0);
$usuarioId = (int) $_SESSION["usuario_id"];

try {
$sql = "SELECT usuario_id
        FROM publicaciones
        WHERE id = ? AND activo = 1";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $idPublicacion);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$publicacion = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

if (!$publicacion) {
    header("Location: ./foro.php");
    exit;
}

if ((int) $publicacion["usuario_id"] !== $usuarioId
    && $_SESSION["rol"] !== "admin") {

    header("Location: ./publicacion.php?id=" . $idPublicacion);
    exit;
}

$sql = "UPDATE publicaciones SET activo = 0 WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "i", $idPublicacion);
mysqli_stmt_execute($consulta);

mysqli_stmt_close($consulta);

header("Location: ./foro.php");
exit;

} catch (mysqli_sql_exception $error) {
    exit("No se pudo procesar el borrado de la publicación. Intentá nuevamente más tarde.");
}