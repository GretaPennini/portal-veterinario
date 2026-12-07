# Registro de camios

En este documento se registrarán los cambios importantes realizados durante el desarrollo del proyecto.

## En desarrollo

### 07/12/2026
- Actualización de las páginas de la Wiki para reflejar los avances realizados durante la P2.
- Actualización de la documentación sobre objetivos y alcance, metodología, arquitectura, tecnologías, base de datos, instalación, funcionalidades, seguridad, accesibilidad, pruebas y despliegue.
- Actualización del registro de cambios del proyecto.

### 06/12/2026

- Incorporación del diagrama de despliegue e infraestructura.
- Integración de los avances realizados en la rama `develop`.
- Documentación de las medidas de seguridad y los requisitos de accesibilidad previstos.
- Elaboración del plan inicial de pruebas y validación.
- Actualización del README con las tecnologías seleccionadas, la estructura del repositorio y las instrucciones de instalación y puesta en marcha.

### 05/12/2026

- Incorporación del diagrama de casos de uso en formato editable Draw.io.
- Incorporación del diagrama de casos de uso en formato PNG para facilitar su visualización desde GitHub.
- Integración de ambos archivos en la rama `develop` mediante Pull Requests.

### 04/12/2026

Configuración básica de docker y PHP.

Archivos:
- docker-compose.yml
- .dockerignore
- Carpeta docker con Dockerfile y php.ini
- .env.example
- index.html muy simple en public para comprobar que funciona la base de datos.

Diagrama de clases:
- Incorporación del diagrama de clases en formato PNG.
- Incorporación de los recursos CSS y JavaScript de Bootstrap.

### 30/11/2026

- Diseño del modelo entidad-relación de la base de datos.
- Definición de 21 tablas y 33 claves foráneas.
- Incorporación del diagrama entidad-relación en formato PNG y DBML editable.
- Creación del script SQL para la generación de la base de datos.
- Validación del script en un contenedor Docker con MariaDB 10.11.
- Verificación de la creaciión de las 21 tablas y 33 claves foráneas sin errores.
- Eliminación de los archivos .gitkeep de los directorios que ya contienen archivos.
- Detección de una incidencia en el flujo de trabajo de Git al fusionar por error la rama feature/estructura-inicial con main en lugar de develop, sin pérdida de información.
- Corrección del error anterior cambiando a la rama develop y realizando una fusión de avance rápido (fast-forward) con main. Como develop no había sufrido cambios, se ha podido actualizar sin conflictos ni pérdida de información.
- Subida de los cambios a GitHub y comprobación de que ambas ramas apuntan al mismo commit.
- Actualización de la rama feature/base-de-datos mediante git merge origin/develop para continuar trabajando con los últimos cambios.

### 29/11/2026

- Creación y clasificación de 18 etiquetas para las Issues.
- Creación del milestone correspondiente a la entrega P2.
- Creación de 12 Issues para organizar las tareas iniciales del proyecto.
- Creación de la Wiki con 15 páginas de documentación.
- Incorporación de un índice, menú lateral y pie de página común.
- Vinculación de las páginas de la Wiki con sus Issues correspondientes.
- Definición de las normas iniciales de mantenimiento de la documentación.

### 28/11/2026

- README inicial con la descripción del proyecto.
- Archivo .gitignore.
- Rama develop para la integración del desarrollo.
- Ramas de trabajo organizadas por funcionalidades.
- Guía de contribución al repositorio.
- Registro de cambios del proyecto.
- Creación de la estructura provisional de directorios.
- Creación de los archivos de configuración del entorno Docker, pendientes de completar tras acordar las tecnologías del proyecto.
- Incorporación de archivos .gitkeep para conservar la estructura de directorios vacíos en el repositorio.
