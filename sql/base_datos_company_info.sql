-- =====================================================================
--  INSTALACIÓN NUEVA  (ejecutar como root en phpMyAdmin > pestaña SQL)
--  Si ya habías ejecutado la versión anterior, usa en cambio:
--  actualizar_desde_version_anterior.sql
-- =====================================================================
CREATE DATABASE IF NOT EXISTS company_info CHARACTER SET utf8mb4;
USE company_info;

CREATE TABLE IF NOT EXISTS usuarios (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    Nombre          VARCHAR(100) NOT NULL,
    Apellido        VARCHAR(100) NOT NULL,
    Usuario         VARCHAR(50)  NOT NULL UNIQUE,
    Correo          VARCHAR(190) NOT NULL UNIQUE,
    HashMagic       VARCHAR(255) NOT NULL,
    secret_2fa      VARCHAR(255) NULL,
    Sexo            ENUM('M','F') NOT NULL,
    FechaDelSistema DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS intentos_login (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    Usuario            VARCHAR(190),
    ipRemoto           VARCHAR(45),
    deteccion_anomalia TINYINT(1),          -- 1 = exitoso, 0 = fallido
    fecha              TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Usuarios con PRIVILEGIOS MÍNIMOS (ninguno es root)
-- ---------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'lab2fa_user'@'localhost'
    IDENTIFIED WITH caching_sha2_password BY 'Lab2fa_Clave123';
CREATE USER IF NOT EXISTS 'lab2fa_reportes'@'localhost'
    IDENTIFIED WITH caching_sha2_password BY 'Reportes_Clave123';

-- Aplicación: leer/insertar usuarios, actualizar SOLO la columna secret_2fa,
-- e insertar intentos. No puede borrar ni alterar tablas.
GRANT SELECT, INSERT          ON company_info.usuarios       TO 'lab2fa_user'@'localhost';
GRANT UPDATE (secret_2fa)     ON company_info.usuarios       TO 'lab2fa_user'@'localhost';
GRANT INSERT                  ON company_info.intentos_login TO 'lab2fa_user'@'localhost';

-- Reportes: solo lectura y sin ver HashMagic ni secret_2fa
GRANT SELECT (id, Nombre, Apellido, Usuario, Correo, Sexo, FechaDelSistema)
                              ON company_info.usuarios       TO 'lab2fa_reportes'@'localhost';
GRANT SELECT                  ON company_info.intentos_login TO 'lab2fa_reportes'@'localhost';
FLUSH PRIVILEGES;

-- Comando para ver los privilegios concedidos:
SHOW GRANTS FOR 'lab2fa_user'@'localhost';
SHOW GRANTS FOR 'lab2fa_reportes'@'localhost';
