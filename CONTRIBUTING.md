# Guía de contribución

## Organización de las ramas

- `main`: versión estable del proyecto y entregas.
- `develop`: integración y pruebas del desarrollo.
- `feature/estructura-inicial`: configuración inicial del proyecto.
- `feature/autenticacion`: registro e inicio de sesión.
- `feature/mascotas`: gestión de mascotas.
- `feature/clinicas`: gestión de clínicas y permisos.
- `feature/historial`: historial clínico, vacunas y tratamientos.
- `feature/citas`: gestión de citas veterinarias.
- `feature/tienda`: productos, categorías, precios y stock.

## Normas de trabajo

- Actualizar la rama antes de comenzar a trabajar.
- Trabajar en la rama correspondiente a cada funcionalidad.
- Evitar realizar cambios directamente en main.
- Realizar commits pequeños y descriptivos.
- Comprobar el funcionamiento del código antes de integrarlo.
- Revisar los cambios antes de fusionar las ramas.
- No subir contraseñas, credenciales ni datos personales reales.
- Documentar los cambios importantes en CHANGELOG.md.

## Archivos .gitkeep

Se han añadido archivos .gitkeep en las carpetas vacías de la estructura inicial del proyecto, ya que Git no permite registrar directorios vacíos.

Estos archivos son temporales y no contienen código ni afectan al funcionamiento de la aplicación.

Cuando se añadan archivos de código o documentación a una carpeta, se podrá eliminar su archivo .gitkeep, puesto que ya no será necesario.

## Nomenclatura de commits

- feat: nueva funcionalidad.
- fix: correción de errores.
- docs: cambios en la documentación.
- style: cambios de formato del código.
- refactor: reorganización del código.
- test: incorporación o modificación de pruebas.
- chore: tareas de configuración y mantenimiento.

## Estado del documento
Propuesta inicial de organización pendiente de revisión y aprobación por todos los integrantes del equipo.