# Portal del paciente veterinario

Proyecto Intermodular - 2º CFGS Desarrollo de Aplicaciones Web
Curso 2026/2027

## Equipo de desarrollo

- Andrés Rabal
- Greta Penini
- Mari Piñero

Colaborador durante la fase inicial del proyecto: Juanma Amate

# Descripción del proyecto

Aplicación web orientada a la gestión veterinaria que permitirá centralizar la información sanitaria de las mascotas y facilitar la comunicación entre sus propietarios y las clínicas veterinarias.

El sistema permitirá compartir el historial entre distintas clínicas veterinarias mediante la autorización previa del propietario de la mascota.

# Funcionalidades previstas

- Registro e inicio de sesión.
- Gestión de usuarios, roles y permisos.
- Gestión de mascotas y clínicas veterinarias.
- Historial clínico.
- Cartilla digital de vacunación.
- Control de desparasitaciones y tratamientos.
- Gestión de citas veterinarias.
- Autorización de acceso al historial entre clínicas.
- Registro de accesos al historial clínico.
- Tienda online con categorías, precios y stock.

## Tecnologías 

- Frontend: HTML5, CSS3, JavaScript y Bootstrap.
- Backend: PHP.
- Acceso a la base de datos: PDO.
- Base de datos: MariaDB.
- Sevidor: Apache
- Entorno de desarrollo y despliegue: Docker y Docker Compose.
- Control de versiones: Git y GitHub.

## Organización del repositorio

| Ruta | Descripción |
|---|---|
| `app/controllers/` | Controladores de la aplicación. |
| `app/models/` | Modelos y lógica de acceso a los datos. |
| `app/views/` | Vistas de la aplicación. |
| `config/` | Directorio reservado para archivos de configuración. |
| `database/` | Script SQL de creación de la base de datos. |
| `docker/` | Configuración del entorno Docker y PHP. |
| `docs/diagramas/` | Diagramas de diseño del proyecto. |
| `public/` | Punto de entrada y recursos públicos de la aplicación. |
| `tests/` | Directorio reservado para las pruebas. |
| `docker-compose.yml` | Configuración de los servicios del entorno. |
| `.env.example` | Plantilla de variables de entorno. |
| `CONTRIBUTING.md` | Normas de colaboración en el repositorio. |
| `CHANGELOG.md` | Registro de cambios del proyecto. |

## Base de datos

La base de datos está formada por 21 tablas y 33 claves foráneas.

- [Diagrama entidad-relación](docs/diagramas/entidad-relacion.png)
- [Modelo editable DBML](docs/diagramas/entidad-relacion.dbml)
- [Script SQL de creación](database/creacion_base_datos.sql)

## Diagramas del proyecto

- [Diagrama de casos de uso](docs/diagramas/DiagramaDeCasosDeUso.png)
- [Diagrama entidad-relación](docs/diagramas/entidad-relacion.png)
- [Diagrama de clases](docs/diagramas/portal-diagrama_clases.png)
- [Diagrama de despliegue](docs/diagramas/diagrama-despliegue.png)

## Puesta en marcha del entorno

1. Clonar el repositorio.
2. Crear un archivo `.env` a partir de `.env.example` y configurar las variables de entorno.
3. Ejecutar desde el directorio raíz del proyecto:

   `docker compose up -d --build`

### Servicios disponibles

| Servicio | Dirección |
|---|---|
| Aplicación web | http://localhost:8100 |
| phpMyAdmin | http://localhost:8101 |
| MariaDB | localhost:3307 |

## Metodología de trabajo

- Rama `main`: versiones estables del proyecto.
- Rama `develop`: integración de los cambios realizados durante el desarrollo.
- Ramas `feature/`: desarrollo de funcionalidades y tareas específicas.
- Issues y milestones: organización y seguimiento de tareas.
- Pull requests: integración de cambios.
- Wiki: documentación técnica del proyecto.

## Estado del proyecto

Actualmente se encuentra en la fase de diseño y planificación correspondiente a la P2.

Se dispone de la estructura inicial del repositorio, el entorno Docker, el diseño de la base de datos, el script SQL y los diagramas del proyecto.

El desarrollo de las funcionalidades de la aplicación se realizará durante las siguientes fases.
