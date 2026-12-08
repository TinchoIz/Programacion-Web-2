<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./foro.php");
    exit;
}

$idComentario = (int) ($_POST["comentario_id"] ?? 0);
$usuarioId = (int) $_SESSION["usuario_id"];

try {
$sql = "SELECT usuario_id, publicacion_id
        FROM comentarios
        WHERE id = ? AND activo = 1";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $idComentario);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);
$comentario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($consulta);

if (!$comentario) {
    header("Location: ./foro.php");
    exit;
}

$idPublicacion = (int) $comentario["publicacion_id"];

if ((int) $comentario["usuario_id"] !== $usuarioId
    && $_SESSION["rol"] !== "admin") {

    header("Location: ./publicacion.php?id=" . $idPublicacion);
    exit;
}
 
$sql = "UPDATE comentarios SET activo = 0 WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "i", $idComentario);
mysqli_stmt_execute($consulta);

mysqli_stmt_close($consulta);

header("Location: ./publicacion.php?id=" . $idPublicacion);
exit;

} catch (mysqli_sql_exception $error) {
    exit("No se pudo procesar el borrado del comentario. Intentá nuevamente más tarde.");
}