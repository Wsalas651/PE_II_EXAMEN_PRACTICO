-- Script para crear la tabla matriz_came si no existe
CREATE TABLE IF NOT EXISTS `matriz_came` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_empresa` int(11) NOT NULL,
  `acciones_c` text COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Acciones para corregir debilidades',
  `acciones_a` text COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Acciones para afrontar amenazas',
  `acciones_m` text COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Acciones para mantener fortalezas',
  `acciones_e` text COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Acciones para explotar oportunidades',
  `fecha_creacion` datetime NOT NULL,
  `fecha_actualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_empresa` (`id_empresa`),
  CONSTRAINT `matriz_came_ibfk_1` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;