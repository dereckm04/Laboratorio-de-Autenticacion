-- =====================================================================
--  ACTUALIZACIÓN (ya tenías company_info con la versión anterior)
--  Ejecutar como root en phpMyAdmin > pestaña SQL
-- =====================================================================
USE company_info;

-- 1) Nuevas columnas: Correo (separado del Usuario) y fecha del sistema
ALTER TABLE usuarios ADD Correo VARCHAR(190) NULL UNIQUE AFTER Usuario;
ALTER TABLE usuarios ADD FechaDelSistema DATETIME DEFAULT CURRENT_TIMESTAMP;

-- 2) Los usuarios de prueba anteriores usaban el correo como Usuario: se copia
UPDATE usuarios SET Correo = Usuario WHERE Correo IS NULL AND Usuario LIKE '%@%';

-- 3) (Opcional) Base de datos limpia: borra los datos de prueba
-- DELETE FROM intentos_login;
-- DELETE FROM usuarios;

-- 4) Privilegios: se quita el permiso amplio anterior y se dan solo los necesarios
REVOKE SELECT, INSERT, UPDATE ON company_info.* FROM 'lab2fa_user'@'localhost';

CREATE USER IF NOT EXISTS 'lab2fa_reportes'@'localhost'
    IDENTIFIED WITH caching_sha2_password BY 'Reportes_Clave123';

GRANT SELECT, INSERT          ON company_info.usuarios       TO 'lab2fa_user'@'localhost';
GRANT UPDATE (secret_2fa)     ON company_info.usuarios       TO 'lab2fa_user'@'localhost';
GRANT INSERT                  ON company_info.intentos_login TO 'lab2fa_user'@'localhost';

GRANT SELECT (id, Nombre, Apellido, Usuario, Correo, Sexo, FechaDelSistema)
                              ON company_info.usuarios       TO 'lab2fa_reportes'@'localhost';
GRANT SELECT                  ON company_info.intentos_login TO 'lab2fa_reportes'@'localhost';
FLUSH PRIVILEGES;

SHOW GRANTS FOR 'lab2fa_user'@'localhost';
SHOW GRANTS FOR 'lab2fa_reportes'@'localhost';
