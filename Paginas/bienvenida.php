<?php
require_once __DIR__ . '/../Configuracion/validar-sesion.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenida - Star Wars Fan Page</title>
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/contacto.css">
</head>
<body>

    <?php include_once '../Componentes/header.php'; ?>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">
                Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>
            </h1>

            <p class="texto-introduccion-pagina">
                Ya ingresaste al Cuartel General.
            </p>

            <a href="./perfil.php" class="boton-contacto enlace-perfil">Editar mi perfil</a>

            <a href="./foro.php" class="boton-contacto enlace-perfil">Entrar al foro</a>

            <form action="./logout.php" method="post">
            <button type="submit" class="boton-contacto">
                Cerrar sesión
            </button>
            </form>

        </section>
    </main>

    <?php include_once '../Componentes/footer.php'; ?>

</body>
</html>