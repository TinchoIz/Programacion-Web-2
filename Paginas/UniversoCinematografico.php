<?php
    require_once __DIR__ . '/../Configuracion/sesion.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Universo Cinematográfico</title>
    <meta name="description"
        content="Guía del universo cinematográfico de Star Wars con órdenes recomendados para ver películas, series y próximos estrenos.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../Recursos/Iconos/favicon-vader-pixel.ico">
    <link rel="stylesheet" href="../Estilos/general.css?v=2">
    <link rel="stylesheet" href="../Estilos/universo.css">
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
            <source src="../Recursos/Audio/The Mandalorian.mp3" type="audio/mpeg">
            Tu navegador no soporta el elemento de audio.
        </audio>
    </aside>
</section>

    <main class="main-universo">

        <section class="section-introduccion-pagina">
            <h1 class="titulo-introduccion-pagina">UNIVERSO CINEMATOGRAFICO</h1>
            <p class="texto-introduccion-pagina">
                Con las tres trilogías oficiales de 'Star Wars' terminadas y una nueva resurrección de la saga en forma
                de series en Disney+, siempre es un gran momento para volver a ver toda la franquicia y tratar de
                encajar todas esas nuevas producciones de camino. Hay algunas formas de volver a visitarlas y hay pros y
                contras en todos los diferentes modos. Además, cuando George Lucas lanzó su trilogía de precuelas, el
                debate entre los fans sobre el orden en que ver esta serie se ha hecho épico.
            </p>
            <p class="texto-introduccion-pagina">
                Ahora, con la cantidad de spin-offs animados y de acción real, la forma "adecuada" de ver la saga es aún
                más complicada. Con todo eso en mente, trataremos de plantear algunos órdenes de visualización útiles ya
                seas un fan de toda la vida que quiera volver a ver las películas o un recién llegado en busca de un
                curso intensivo de Star Wars.
            </p>
            <p class="texto-introduccion-pagina">
                Además, hay que tener en cuenta todas las producciones que hay en marcha y que recopilaremos al final
                del post.
            </p>
        </section>

        <section class="section-universo">
            <article class="contenedor-universo">
                <h2 class="h2-titulo-section">Orden Cronológico Ligero</h2>
                <img src="../Recursos/Imagenes/Universo_OrdenCronologico.jpg" alt="Orden Cronologico Ligero"
                    class="imagen-articulo-universo">

                <p>
                    Aunque la película original se tituló originalmente simplemente 'La guerra de las galaxias' (Star
                    Wars,
                    1977) más tarde se modificó para ser conocida como 'Star Wars: Episodio IV - Una nueva esperanza'.
                    Lo
                    que significa que el orden en que se estrenaron las películas no es el orden en que suceden los
                    eventos
                    representados en la galaxia. Y ahí empiezan los dilemas.
                </p>
                <p>
                    Ver las películas en orden numérico alinea las películas cronológicamente y, como se puede uno
                    imaginar,
                    es el orden preferido del creador de la serie George Lucas. Puede ser la opción más obvia, pero no
                    es
                    tan divertido, porque arruina el mayor giro de la serie al revelar prematuramente la identidad del
                    padre
                    de Luke, un momento icónico de Star Wars. Desde luego, es solo una opción para más veteranos. Con
                    solo
                    las series y películas Canon iría así. (la opción más ligera, por supuesto quitando las series
                    animadas).
                </p>
                <div class="lista-universo">
                    <h3>Alzamiento del Imperio</h3>
                    <ul>
                        <li>The Acolyte</li>
                        <li>Star Wars: Las crónicas Jedi (Tales of the Jedi, 2022) (serie)</li>
                        <li>Star Wars Episodio I: La amenaza fantasma</li>
                        <li>Star Wars Episodio II: El ataque de los clones</li>
                        <li>Star Wars: The clone wars (Serie)</li>
                    </ul>

                    <h3>Star Wars: Crónicas del Imperio (Tales of the Empire, 2024) (serie)</h3>
                    <ul>
                        <li>La Remesa Mala T1 (Serie)</li>
                        <li>Star Wars Episodio III: La venganza de los sith</li>
                        <li>Obi-Wan Kenobi (Serie live-action, 2022)</li>
                        <li>Han Solo: Una historia de Star Wars</li>
                        <li>Star Wars: Rebels (Serie)</li>
                        <li>Andor (2022)</li>
                        <li>Rogue One: Una historia de Star Wars'</li>
                    </ul>
                    <h3>La rebelión</h3>
                    <ul>
                        <li>Star Wars Episodio IV: Una nueva esperanza</li>
                        <li>Star Wars Episodio V: El imperio contraataca</li>
                        <li>Star Wars Episodio VI: El retorno del jedi</li>
                    </ul>
                    <h3>Nueva república y Primera Orden</h3>
                    <ul>
                        <li>Star Wars: Tripulación perdida (serie)</li>
                        <li>The Mandalorian (Serie)</li>
                        <li>Ashoka (Serie)</li>
                        <li>El libro de Boba Fett (2021)</li>
                        <li>Star Wars: Resistance (Serie)</li>
                        <li>Star Wars Episodio VII: El despertar de la fuerza</li>
                        <li>Star Wars Episodio VIII: Los últimos Jedi</li>
                        <li>Star Wars Episodio IX': el ascenso de Skywalker</li>
                    </ul>
                </div>
            </article>
        </section>

        <section class="section-universo">
            <article class="contenedor-universo">
                <h2 class="h2-titulo-section">Orden Estreno</h2>
                <img src="../Recursos/Imagenes/Universo_OrdenEstreno.jpg" alt="Orden Estreno"
                    class="imagen-articulo-universo">
                <p>
                    Este es el orden en el que se lanzaron las películas en el cine. El más recomendable a todos los
                    efectos, por la sencilla razón de que las originales son las culpables de la starwarsmanía, con lo
                    que
                    todo lo demás son productos que tratan de rescatar parte de esa magia. Si bien mantiene intacto el
                    giro
                    del padre de Luke, la historia general queda raro, puesto que las precuelas quedan en segundo lugar
                    para
                    volver a saltar al final de la historia, quizá los niños neófitos en Star Wars se hagan algo de lío.
                </p>
                <p>
                    Las nuevas películas spin off como 'Rogue One' (2016) y 'Han Solo' (2018) quedan descolgados por
                    tener
                    lugar entre los originales y las precuelas, pero sirven como anexos para saciar el interés, al igual
                    que
                    las series que no tiene mucho sentido colocar en esta lista dado el carácter de largo recorrido de
                    todas
                    ellas. El estreno de unas y otras películas podía tener que ver en el momento en el que salieron,
                    ahora
                    son un poco intercambiables, pero siempre después o mientras las precuelas.
                </p>
                <div class="lista-universo">
                    <ul>
                        <li>Episodio IV: Una nueva esperanza (1977)</li>
                        <li>Episodio V: El imperio contraataca (1980)</li>
                        <li>Episodio VI: El regreso del Jedi (1983)</li>
                        <li>Episodio I: La amenaza fantasma (1999)</li>
                        <li>Episodio II: El ataque de los clones (2002)</li>
                        <li>Episodio III: La venganza de los Sith (2005)</li>
                        <li>Episodio VII: El despertar de la fuerza (2015)</li>
                        <li>Rogue One (2016)</li>
                        <li>Episodio VIII: Los últimos Jedi (2017)</li>
                        <li>Han Solo (2018)</li>
                        <li>Episodio IX: El ascenso de Skywalker (2019)</li>
                    </ul>
                </div>
            </article>
        </section>
        <section class="section-universo">
            <article class="contenedor-universo">
                <h2 class="h2-titulo-section">El orden completo de la saga Star Wars</h2>
                <img src="../Recursos/Imagenes/Universo_OrdenCronologicoCompleto.jpeg"
                    alt="Orden completo saga Star Wars" class="imagen-articulo-universo">
                <p>
                    Es es el orden para enfermos de la franquicia o para gente con mucho tiempo libre. Abarca todo, con
                    todas las películas y series o especiales de la saga 'Star Wars' en orden cronológico pero sin
                    seguir el canon actual. Esto es, la saga comenzó en 1977, y desde entonces, se han agregado nuevas
                    trilogías, así como innumerables spin-off en distintos formatos. Cuando Disney compró Lucasfilm
                    quiso eliminar 30 años de Universo Expandido, con lo que esta es una lista para la verdadera
                    resistencia.
                </p>
                <div class="lista-universo">
                    <ul>
                        <li>The Acolyte 2024</li>
                        <li>Star Wars: Las crónicas Jedi (2022)</li>
                        <li>Episodio I: La amenaza fantasma (1999)</li>
                        <li>Episodio II: El ataque de los clones (2002)</li>
                        <li>Lego Star Wars: The Yoda Chronicles (2013 a 2014)</li>
                        <li>Lego Star Wars: La amenaza de Padawan (2011)</li>
                        <li>The Clone Wars (2008 a 2014)</li>
                        <li>Star Wars: The Clone Wars (2002)- no canon</li>
                        <li>Star Wars: Crónicas del Imperio (2024)</li>
                        <li>La Remesa Mala T1 (2021)</li>
                        <li>Episodio III: La venganza de los Sith (2005)</li>
                        <li>Obi-Wan Kenobi (Serie live-action, 2022)</li>
                        <li>Han Solo (2018)</li>
                        <li>Star Wars Rebels (2014 a 2018)</li>
                        <li>Andor(2022-2025)</li>
                        <li>Rogue One (2016)</li>
                        <li>Star Wars: Droides (1985 a 1986) - No canon</li>
                        <li>Episodio IV: Una nueva esperanza (1977)</li>
                        <li>Star Wars: Especial de vacaciones (1978) - no canon</li>
                        <li>Lego Star Wars: The Empire Strikes Out (2012)</li>
                        <li>Ewoks (1985 a 1986) - No Canon</li>
                        <li>Episodio V: El imperio contraataca (1980)</li>
                        <li>La aventura de los ewoks (1984) - No canon</li>
                        <li>La batalla del planeta de los Ewoks (1985) - No Canon</li>
                        <li>Episodio VI: El retorno del Jedi (1983)</li>
                        <li>Lego Star Wars: The Freemaker Adventures (2016 a 2017)</li>
                        <li>Lego Star Wars: Droid Tales (2015)</li>
                        <li>Star Wars: Tripulación perdida (2024)</li>
                        <li>The Mandalorian (2019)</li>
                        <li>Ashoka (2023-)</li>
                        <li>El libro de Boba Fett (2021)</li>
                        <li>Star Wars: Resistance (2018)</li>
                        <li>Lego Star Wars: The Resistance Rises (2016)</li>
                        <li>Episodio VII: El despertar de la fuerza (2016)</li>
                        <li>Episodio VIII: Los últimos Jedi (2017)</li>
                        <li>Episodio IX: El ascenso de Skywalker (2019)</li>
                        <li>Star Wars: Forces of Destiny (2017)</li>
                        <li>Star Wars: Visions (2021-) - antología, alterna cronología</li>
                    </ul>
                </div>
            </article>
        </section>
        <section class="section-universo">
            <article class="contenedor-universo">
                <h2 class="h2-titulo-section">Próximos estrenos del universo Star Wars</h2>
                <img src="../Recursos/Imagenes/Universo_ProximosEstrenos.jpg" alt="Proximos Estrenos"
                    class="imagen-articulo-universo">
                <p>
                    Tras unos años centrada en la televisión, la saga galáctica prepara su regreso triunfal al cine en
                    2026, marcando una nueva etapa para Lucasfilm y los fans. Será con 'The Mandalorian and Grogu', la
                    continuación de la serie en forma de película, que se estrenará el 26 de mayo de 2026. Después se
                    estrenará también 'Star Wars: Starfighter', el filme situado cinco años después de los
                    acontecimientos de 'El ascenso de Skywalker' que protagoniza Ryan Gosling y que veremos en mayo de
                    2027.
                </p>
                <p>
                    Estos son todos los próximos estrenos que ya han sido anunciados de forma oficial por Lucasfilm y
                    Disney:
                </p>
                <div class="lista-universo">
                    <ul>
                        <li>'The Mandalorian and Grogu' (Película, 26 de mayo 2026)</li>
                        <li>'Star Wars: Starfighter' (Película, 28 de mayo 2027)</li>
                        <li>Nueva trilogía de películas creada por Simon Kinberg (estreno por confirmar)</li>
                        <li>Película centrada en Rey (estreno por confirmar)</li>
                        <li>Película de James Mangold (estreno por confirmar)</li>
                        <li>Película de Dave Filoni (estreno por confirmar)</li>
                        <li>Película de Taika Waititi (estreno por confirmar)</li>
                        <li>Lando (película) (estreno por confirmar)</li>
                        <li>Maul - Shadow Lord (estreno por confirmar)</li>
                        <li>Ahsoka, temporada 2 (estreno por confirmar)</li>
                        <li>A Droid Story (estreno por confirmar)</li>
                    </ul>
                </div>
            </article>
        </section>
    </main>

    <?php 
    include_once '../Componentes/footer.php';
    ?>

</body>

</html>