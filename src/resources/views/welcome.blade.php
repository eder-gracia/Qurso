<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qurso</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>

    <header>
        <button class="boton boton--inicio">Iniciar sesión</button>
        <button class="boton boton--registro">Registrate →</button>
    </header>

    <main class="principal">
        <p class="mensaje mensaje--comentario">// aprende programando</p>
        <br>

        <h1 class="titulo">Qurso.</h1>
        <br>

        <p class="mensaje mensaje--negrita">Practica programación y recibe la corrección al instante.</p>
        <br>

        <p class="mensaje mensaje--gris">No comparamos texto, ejecutamos tu código</p>
        <br>

        <button class="boton">Empezar un curso</button>

        <br>
        <button class="boton boton--secundario">Ver cómo funciona</button>

        <br>

        <div class="imagen imagen--codigo">Aqui va la imagen codigo</div>
    </main>

    <div class="diferencia">
        <h3>Hacemos algo mas que un test</h3>
        <div class="diferencia__info">Corregimos lo que hace tu codigo</div>
        <br>
        <div class="diferencia__info">Sumas puntos, rachas y ranking</div>
        <br>
        <div class="diferencia__info">Ejercicios de menos a mas</div>
        <br>
        <div class="diferencia__info">Tambien pensamos en los profesores</div>
    </div>

    <div class="como">
        <h3>Asi lo hacemos: 3 pasos</h3>
        <div class="como__info">01. Tu eliges un ejercicio</div>
        <div class="como__info">02. Escribes tu codigo</div>
        <div class="como__info">03. Ejecutamos para probarlo</div>
    </div>

    <div class="quien">
        <h3>Lo hacemos para estudiantes de programación</h3>
        <br>

        <div class="quien__info">DAW</div>
        <br>
        <div class="quien__info">DAM</div>
        <br>
        <p class="mensaje mensaje--gris">Empezamos con JavaScript y añadiremos mas lenguajes</p>
        <br>
    </div>

    <div class="propuesta">
        <h2>¿Practicamos?</h2>
        <button class="boton boton--empezar">Empezar mi primer ejercicio</button>
    </div>

    <footer class="pie">
        <p class="mensaje mensaje--pie">Somos Eder Gracia y Arturo Moya, estudiantes de 2º de DAW en CPIFP Los Enlaces.
            Qurso es
            nuestro TFG</p>
        <a class="link__ayuda">Ayuda</a>
        <a class="link__contacto">Contacto</a>
    </footer>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
</body>

</html>
