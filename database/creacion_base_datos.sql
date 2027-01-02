CREATE DATABASE IF NOT EXISTS portal_veterinario
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE portal_veterinario;

CREATE TABLE `roles` (
  `id_rol` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(30) UNIQUE NOT NULL,
  `descripcion` varchar(150)
);

CREATE TABLE `usuarios` (
  `id_usuario` int PRIMARY KEY AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(150) UNIQUE NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `telefono` varchar(20),
  `direccion` varchar(200),
  `fotografia` varchar(255),
  `fecha_registro` datetime DEFAULT (CURRENT_TIMESTAMP),
  `activo` boolean NOT NULL DEFAULT true,
  `remember_token` varchar(100)
);

CREATE TABLE `clinicas` (
  `id_clinica` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `cif` varchar(15) UNIQUE,
  `direccion` varchar(200) NOT NULL,
  `localidad` varchar(100),
  `codigo_postal` varchar(10),
  `telefono` varchar(20),
  `email` varchar(150),
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `personal_clinica` (
  `id_personal` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_clinica` int NOT NULL,
  `cargo` varchar(50) NOT NULL,
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `veterinarios` (
  `id_veterinario` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int UNIQUE NOT NULL,
  `id_clinica` int NOT NULL,
  `numero_colegiado` varchar(30) UNIQUE NOT NULL,
  `especialidad` varchar(100),
  `por_defecto` boolean NOT NULL DEFAULT false,
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `especies` (
  `id_especie` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(50) UNIQUE NOT NULL
);

CREATE TABLE `razas` (
  `id_raza` int PRIMARY KEY AUTO_INCREMENT,
  `id_especie` int NOT NULL,
  `nombre` varchar(80) NOT NULL
);

CREATE TABLE `mascotas` (
  `id_mascota` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_raza` int NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `sexo` ENUM ('Macho', 'Hembra', 'Desconocido'),
  `fecha_nacimiento` date,
  `numero_microchip` varchar(30) UNIQUE,
  `peso` decimal(6,2),
  `esterilizado` boolean DEFAULT false,
  `fotografia` varchar(255),
  `observaciones` text,
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `permisos_clinicas` (
  `id_permiso` int PRIMARY KEY AUTO_INCREMENT,
  `id_mascota` int NOT NULL,
  `id_clinica` int NOT NULL,
  `otorgado_por` int,
  `fecha_solicitud` datetime DEFAULT (CURRENT_TIMESTAMP),
  `fecha_autorizacion` datetime,
  `fecha_caducidad` datetime,
  `fecha_revocacion` datetime,
  `estado` ENUM ('Pendiente', 'Autorizado', 'Revocado', 'Rechazado') NOT NULL DEFAULT 'Pendiente'
);

CREATE TABLE `citas` (
  `id_cita` int PRIMARY KEY AUTO_INCREMENT,
  `id_mascota` int NOT NULL,
  `id_clinica` int NOT NULL,
  `id_veterinario` int NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `estado` ENUM ('Pendiente', 'Confirmada', 'Realizada', 'Cancelada') NOT NULL DEFAULT 'Pendiente',
  `observaciones` text
);

CREATE TABLE `historial_clinico` (
  `id_historial` int PRIMARY KEY AUTO_INCREMENT,
  `id_mascota` int NOT NULL,
  `id_veterinario` int NOT NULL,
  `id_clinica` int NOT NULL,
  `id_cita` int UNIQUE,
  `fecha` datetime NOT NULL,
  `motivo_consulta` varchar(255),
  `diagnostico` text,
  `observaciones` text,
  `peso` decimal(6,2)
);

CREATE TABLE `vacunas_catalogo` (
  `id_vacuna_catalogo` int PRIMARY KEY AUTO_INCREMENT,
  `id_especie` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `intervalo_dias` int,
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `vacunas` (
  `id_vacuna` int PRIMARY KEY AUTO_INCREMENT,
  `id_historial` int NOT NULL,
  `id_vacuna_catalogo` int NOT NULL,
  `laboratorio` varchar(100),
  `numero_lote` varchar(50),
  `fecha_administracion` date NOT NULL,
  `proxima_dosis` date,
  `observaciones` text
);

CREATE TABLE `desparasitaciones` (
  `id_desparasitacion` int PRIMARY KEY AUTO_INCREMENT,
  `id_historial` int NOT NULL,
  `producto` varchar(100) NOT NULL,
  `tipo` ENUM ('Interna', 'Externa', 'Ambas'),
  `dosis` varchar(100),
  `fecha_administracion` date NOT NULL,
  `proxima_dosis` date,
  `observaciones` text
);

CREATE TABLE `tratamientos` (
  `id_tratamiento` int PRIMARY KEY AUTO_INCREMENT,
  `id_historial` int NOT NULL,
  `medicamento` varchar(100) NOT NULL,
  `dosis` varchar(100),
  `frecuencia` varchar(100),
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date,
  `instrucciones` text,
  `estado` ENUM ('Activo', 'Finalizado', 'Suspendido') NOT NULL DEFAULT 'Activo'
);

CREATE TABLE `notificaciones` (
  `id_notificacion` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_mascota` int,
  `tipo` ENUM ('Cita', 'Vacuna', 'Desparasitacion', 'Tratamiento', 'Pedido', 'General') NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_creacion` datetime DEFAULT (CURRENT_TIMESTAMP),
  `fecha_programada` datetime,
  `fecha_envio` datetime,
  `enviada` boolean NOT NULL DEFAULT false,
  `leida` boolean NOT NULL DEFAULT false
);

CREATE TABLE `preferencias_notificaciones` (
  `id_preferencia` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `tipo` varchar(40) NOT NULL,
  `antelacion_horas` smallint unsigned NOT NULL DEFAULT 0,
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `log_accesos` (
  `id_log` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_clinica` int,
  `id_mascota` int,
  `id_historial` int,
  `accion` ENUM ('Consulta', 'Creacion', 'Modificacion', 'Eliminacion', 'Acceso_denegado') NOT NULL,
  `fecha` datetime DEFAULT (CURRENT_TIMESTAMP),
  `direccion_ip` varchar(45),
  `descripcion` varchar(255)
);

CREATE TABLE `categorias` (
  `id_categoria` int PRIMARY KEY AUTO_INCREMENT,
  `nombre` varchar(80) UNIQUE NOT NULL,
  `descripcion` text
);

CREATE TABLE `productos` (
  `id_producto` int PRIMARY KEY AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `id_clinica` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT 0,
  `imagen` varchar(255),
  `activo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `pedidos` (
  `id_pedido` int PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_clinica` int NOT NULL,
  `fecha_pedido` datetime DEFAULT (CURRENT_TIMESTAMP),
  `total` decimal(10,2) NOT NULL,
  `direccion_envio` varchar(255),
  `estado` ENUM ('Pendiente', 'Confirmado', 'Preparando', 'Enviado', 'Entregado', 'Cancelado') NOT NULL DEFAULT 'Pendiente'
);

CREATE TABLE `detalles_pedido` (
  `id_detalle` int PRIMARY KEY AUTO_INCREMENT,
  `id_pedido` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
);

CREATE UNIQUE INDEX `personal_clinica_index_0` ON `personal_clinica` (`id_usuario`, `id_clinica`);

CREATE UNIQUE INDEX `razas_index_1` ON `razas` (`id_especie`, `nombre`);

CREATE UNIQUE INDEX `permisos_clinicas_index_2` ON `permisos_clinicas` (`id_mascota`, `id_clinica`);

CREATE INDEX `citas_index_3` ON `citas` (`id_veterinario`, `fecha_hora`);

CREATE UNIQUE INDEX `detalles_pedido_index_4` ON `detalles_pedido` (`id_pedido`, `id_producto`);

CREATE UNIQUE INDEX `uq_preferencias_usuario_tipo_horas` ON `preferencias_notificaciones` (`id_usuario`, `tipo`, `antelacion_horas`);

ALTER TABLE `usuarios` ADD FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

ALTER TABLE `personal_clinica` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `personal_clinica` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `veterinarios` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `veterinarios` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `razas` ADD FOREIGN KEY (`id_especie`) REFERENCES `especies` (`id_especie`);

ALTER TABLE `mascotas` ADD FOREIGN KEY (`id_raza`) REFERENCES `razas` (`id_raza`);

ALTER TABLE `mascotas` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `permisos_clinicas` ADD FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

ALTER TABLE `permisos_clinicas` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `permisos_clinicas` ADD FOREIGN KEY (`otorgado_por`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `citas` ADD FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

ALTER TABLE `citas` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `citas` ADD FOREIGN KEY (`id_veterinario`) REFERENCES `veterinarios` (`id_veterinario`);

ALTER TABLE `historial_clinico` ADD FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

ALTER TABLE `historial_clinico` ADD FOREIGN KEY (`id_veterinario`) REFERENCES `veterinarios` (`id_veterinario`);

ALTER TABLE `historial_clinico` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `historial_clinico` ADD FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`);

ALTER TABLE `vacunas_catalogo` ADD FOREIGN KEY (`id_especie`) REFERENCES `especies` (`id_especie`);

ALTER TABLE `vacunas` ADD FOREIGN KEY (`id_vacuna_catalogo`) REFERENCES `vacunas_catalogo` (`id_vacuna_catalogo`);

ALTER TABLE `vacunas` ADD FOREIGN KEY (`id_historial`) REFERENCES `historial_clinico` (`id_historial`);

ALTER TABLE `desparasitaciones` ADD FOREIGN KEY (`id_historial`) REFERENCES `historial_clinico` (`id_historial`);

ALTER TABLE `tratamientos` ADD FOREIGN KEY (`id_historial`) REFERENCES `historial_clinico` (`id_historial`);

ALTER TABLE `notificaciones` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `notificaciones` ADD FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

ALTER TABLE `log_accesos` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `log_accesos` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `log_accesos` ADD FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`);

ALTER TABLE `log_accesos` ADD FOREIGN KEY (`id_historial`) REFERENCES `historial_clinico` (`id_historial`);

ALTER TABLE `productos` ADD FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

ALTER TABLE `productos` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `pedidos` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `pedidos` ADD FOREIGN KEY (`id_clinica`) REFERENCES `clinicas` (`id_clinica`);

ALTER TABLE `detalles_pedido` ADD FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`);

ALTER TABLE `detalles_pedido` ADD FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

ALTER TABLE `preferencias_notificaciones` ADD FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;
