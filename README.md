# Qurso

Plataforma web para mejorar tu aprendizaje en programación con ejercicios, puntos y rachas. Trabajo de Fin de Grado de 2º DAW (CPIFP Los Enlaces).

## ¿Qué es Qurso?

Una web donde los estudiantes de ciclos formativos de informática (DAW, DAM, ASIR, SMR) practican con ejercicios de dificultad progresiva. Cada ejercicio se corrige automáticamente y da puntos, para que practicar sea más motivador.

## ¿Cómo funciona?

1. El alumno se registra e inicia sesión.  
2. Elige un módulo (de momento, Programación) y un ejercicio.  
3. Escribe su código en JavaScript y lo envía.  
4. Qurso lo ejecuta con unas pruebas y comprueba si **funciona** (no solo si el texto es igual).  
5. Le muestra el resultado (correcto, incorrecto o error), le da puntos y actualiza su racha.  
6. El profesor puede crear ejercicios y sus pruebas.

## Primera versión (MVP)

- Registro, inicio y cierre de sesión.  
- Módulo de Programación con ejercicios por dificultad.  
- Corrección automática de código JavaScript.  
- Puntos y racha diaria.  
- Rol de profesor para gestionar ejercicios.

Quedan para más adelante: nivel, progreso por módulo, otros módulos y otros lenguajes.

## Tecnologías

Laravel (PHP), MySQL, HTML/CSS y Docker.

## Cómo ponerlo en marcha

Necesitas tener instalado Docker Desktop y Git.

```sh
git clone https://github.com/eder-gracia/Qurso.git
cd Qurso

docker compose up -d
```

Web: [http\://localhost:8080](http://localhost:8080)

- phpMyAdmin: [http\://localhost:8081](http://localhost:8081)

Más detalle en [docs/docker.md](http://docs/docker.md).

## Estado

En desarrollo. Hecho: análisis de requisitos, diagrama E-R, modelo lógico, diagrama de clases y entorno Docker. En marcha: la web (HTML/CSS) y las funciones del MVP.

## Equipo

- Eder Gracia Carmona  
- Arturo Moya Millán  
- Tutor: Oscar Ariño