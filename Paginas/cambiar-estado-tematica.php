<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

if ($_SESSION["rol"] !== "admin") {
    header("Location: ./foro.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./admin-tematicas.php");
    exit;
}

$idTematica = (int) ($_POST["tematica_id"] ?? 0);
$estado = $_POST["estado"] ?? "";

if ($idTematica <= 0 || ($estado !== "0" && $estado !== "1")) {
    header("Location: ./admin-tematicas.php");
    exit;
}

$activo = (int) $estado;

try {
$sql = "UPDATE tematicas SET activo = ? WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "ii", $activo, $idTematica);
mysqli_stmt_execute($consulta);

mysqli_stmt_close($consulta);

header("Location: ./admin-tematicas.php");
exit;

} catch (mysqli_sql_exception $error) {
    exit("No se pudo cambiar el estado de la categoría. Intentá nuevamente más tarde.");
}