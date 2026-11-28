<?php
    require_once __DIR__ . '/../Configuracion/sesion.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Curiosidades</title>
    <meta name="description"
        content="Curiosidades y datos interesantes sobre la producción, los personajes y la historia del universo Star Wars.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/curiosidades.css">
</head>

<body>


    <?php 
    include_once '../Componentes/header.php';
    ?>

    <section class="section-audio-sitio">
    <aside class="tarjeta-audio">
        <h2>Ambientá tu recorrido</h2>
        <p>Activá el audio para acompañar esta sección.</p>

        <audio controls class="reproductor-audio">
            <source src="../Recursos/Audio/The Return of the Jedi.mp3" type="audio/mpeg">
            Tu navegador no soporta el elemento de audio.
        </audio>
    </aside>
</section>

    <main>
        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">CURIOSIDADES</h1>
            <p class="texto-introduccion-pagina">
                El universo de Star Wars no solo está compuesto por historias épicas, personajes memorables y batallas
                inolvidables, sino también por una enorme cantidad de detalles curiosos que se esconden detrás de cada
                película. Desde decisiones improvisadas en el set hasta pequeños errores que terminaron convirtiéndose
                en parte del canon, la saga está llena de momentos inesperados que enriquecen aún más su
                historia.</p>
            <p class="texto-introduccion-pagina">
                A lo largo de los años, fans y creadores han descubierto datos sorprendentes sobre la producción, los
                personajes y el desarrollo de la franquicia. A continuación, repasamos algunas de las curiosidades más
                interesantes que ayudan a entender por qué Star Wars sigue siendo un fenómeno único en la historia del
                cine.
            </p>
        </section>

        <section class="section-curiosidades">
            <h2 class="h2-curiosidades">Curiosidades destacadas:</h2>

            <ol class="lista-curiosidades">
                <li class="item-curiosidad">Yoda iba a llamarse "Minch": Originalmente, el maestro Jedi se llamaría
                    Minch Yoda, hasta que decidieron acortarlo. Además, su rostro fue inspirado en el escultor de la
                    máscara y en Albert Einstein.</li>
                <li class="item-curiosidad">Harrison Ford no era la primera opción: Lucas no quería actores de su
                    película anterior, American Graffiti, pero la química de Ford con Mark Hamill y Carrie Fisher lo
                    convenció.</li>
                <li class="item-curiosidad">Chewbacca basado en una mascota: George Lucas se inspiró en su perro, un
                    Malamute de Alaska llamado Indiana, para crear al fiel compañero Wookiee.</li>
                <li class="item-curiosidad">Sables de luz y sonido: El característico sonido de los sables de luz se
                    creó combinando el zumbido de un proyector de cine viejo y la interferencia de un televisor.</li>
                <li class="item-curiosidad">Cameos de Lucas: George Lucas aparece como el Barón Papanoida en el Episodio
                    III (La Venganza de los Sith).</li>
                <li class="item-curiosidad">E.T. en el Senado: En el Episodio I (La Amenaza Fantasma), se puede ver a
                    miembros de la raza de E.T. en el Senado Galáctico, un homenaje de Lucas a Steven Spielberg.</li>
                <li class="item-curiosidad">Uniformes nazis: Para crear la estética del Imperio, se inspiraron en
                    uniformes militares de la Alemania nazi para resaltar la sensación de autoridad autoritaria.</li>
                <li class="item-curiosidad">La apuesta de Spielberg: Steven Spielberg apostó con George Lucas que Star
                    Wars no tendría éxito. Lucas le prometió el 2.5% de las ganancias a Spielberg, quien ha ganado
                    millones gracias a esa apuesta.</li>
                <li class="item-curiosidad">Actualidad de Locaciones: Muchas de las casas construidas en el desierto de
                    Túnez para caracterizar a Tatooine, el planeta de Luke, siguen en pie y son utilizadas por los
                    pobladores de la zona.</li>
                <li class="item-curiosidad">Greedo, el hombre verde al que Han Solo dispara en un bar en Episodio IV,
                    habla en quechua.</li>
            </ol>
        </section>
    </main>

    <?php 
    include_once '../Componentes/footer.php';
    ?>


</body>

</html>