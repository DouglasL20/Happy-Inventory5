-- SQL: Base de datos para SPA (Happy Inventory)
-- Crea la base de datos `spa_texts_db` y una tabla `spa_texts` para almacenar claves y valores JSON

CREATE DATABASE IF NOT EXISTS `spa_texts_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `spa_texts_db`;

-- Tabla para almacenar un único registro con el JSON completo (fácil de mantener)
CREATE TABLE IF NOT EXISTS `spa_texts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `key_name` VARCHAR(150) NOT NULL DEFAULT 'default',
  `texts` JSON NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_key_name` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar un registro por defecto (ejemplo)
INSERT INTO `spa_texts` (`key_name`, `texts`) VALUES
('default', JSON_OBJECT(
  'spa.title', 'HAPPY INVENTORY',
  'spa.hero_title', 'Gestión Inteligente para tu Inventario',
  'spa.hero_span', 'Inventario',
  'spa.intro.h3_1', 'La Solución',
  'spa.intro.p_1', 'Modernizamos la operación eliminando la dependencia de controles manuales para ofrecer datos precisos.',
  'spa.intro.h3_2', 'Eficiencia Operativa',
  'spa.intro.p_2', 'Garantizamos la máxima eficiencia operativa con información fiable en tiempo real.',
  'spa.button_demo', 'Solicitar Demo',
  'spa.feature_1.title', 'Datos en Tiempo Real',
  'spa.feature_1.desc', 'Eliminamos los controles manuales para ofrecer datos precisos y fiables al instante, garantizando la máxima eficiencia operativa.',
  'spa.feature_2.title', 'Panel Ejecutivo',
  'spa.feature_2.desc', 'Visión integral del rendimiento. Monitorea ventas totales, inventario general e identifica productos que requieren reposición inmediata.',
  'spa.feature_3.title', 'Inventario Centralizado',
  'spa.feature_3.desc', 'Registro ágil de productos, control detallado de existencias (edición/eliminación) y registro de ventas sin esfuerzo.',
  'spa.feature_4.title', 'Seguridad y Roles',
  'spa.feature_4.desc', 'Sistema robusto que limita funciones según el rol: Gerentes (acceso total/reportes) y Empleados (ventas/consultas).',
  'spa.demo.title','Solicita tu Demo',
  'spa.demo.desc','Prueba la plataforma de gestión inteligente.',
  'spa.demo.button','ENVIAR SOLICITUD',
  'spa.login.title','Acceso al Sistema',
  'spa.login.desc','Ingresa a Happy Inventory.',
  'spa.login.button','IR AL INICIO DE SESIÓN',
  'spa.footer.title','Happy Inventory',
  'spa.footer.company','Centro de Comunicaciones Bolívar C.A.',
  'spa.footer.copyright','© 2025 Happy Inventory. Todos los derechos reservados.'
));

-- Tabla para versiones / snapshots
CREATE TABLE IF NOT EXISTS `spa_texts_versions` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `spa_texts_id` INT NOT NULL,
  `texts` JSON NOT NULL,
  `saved_by` VARCHAR(150) DEFAULT NULL,
  `saved_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_spa_texts_id` (`spa_texts_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar snapshot inicial a partir del registro predeterminado (si existe id=1)
INSERT INTO `spa_texts_versions` (`spa_texts_id`, `texts`, `saved_by`)
SELECT id, texts, 'initial_import' FROM spa_texts WHERE key_name = 'default' LIMIT 1;
