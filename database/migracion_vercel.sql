-- Ejecutar DESPUÉS de schema.sql y migracion_usuarios_permisos.sql (en Clever Cloud: sin CREATE DATABASE / USE).
-- Sesiones PHP en BD (Vercel no tiene disco persistente)
CREATE TABLE IF NOT EXISTS sesiones (
  id VARCHAR(128) NOT NULL PRIMARY KEY,
  datos MEDIUMTEXT NOT NULL,
  expira DATETIME NOT NULL,
  KEY idx_expira (expira)
) ENGINE=InnoDB;

-- Fotos de pacientes en BD (almacenamiento persistente)
ALTER TABLE pacientes
  ADD COLUMN foto_data MEDIUMBLOB NULL,
  ADD COLUMN foto_mime VARCHAR(40) NULL;
