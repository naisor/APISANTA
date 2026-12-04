-- Migración aplicada a la base de datos (idempotente).
-- Ejecutarla solo si la tabla no existe aún.

CREATE TABLE IF NOT EXISTS `años` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `usuario_id` INT NOT NULL,
    `anio` SMALLINT UNSIGNED NOT NULL,
    `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `tipo` VARCHAR(20) NOT NULL DEFAULT 'debito',
    `monto` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `saldo_anterior` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `saldo_nuevo` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `lugar` VARCHAR(120) DEFAULT NULL,
    `descripcion` VARCHAR(255) DEFAULT NULL,
    `comentario` VARCHAR(255) DEFAULT NULL,
    `foto` LONGBLOB DEFAULT NULL,
    `foto_tipo` VARCHAR(60) DEFAULT NULL,
    `foto_comentario` VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_usuario_anio` (`usuario_id`, `anio`),
    CONSTRAINT `fk_anios_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `snaisor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `snaisor`
    ADD COLUMN `anio` SMALLINT UNSIGNED NOT NULL DEFAULT 2026;
-- Si la columna ya existe, MySQL devolverá un error "Duplicate column";
-- en ese caso ignorar este error, la migración ya está aplicada.
