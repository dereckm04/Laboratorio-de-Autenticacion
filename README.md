# Laboratorio: Login con Autenticación de Dos Factores (2FA)

Desarrollo Web — Universidad Tecnológica de Panamá.
Sistema de login en PHP + MySQL con doble factor (TOTP / Google Authenticator).

## Requisitos
PHP 8+, MySQL 8 (WAMP/XAMPP), Composer y la app Google Authenticator.

## Instalación
1. Copiar el proyecto a `www/PruebaLogin` (WAMP) o `htdocs/PruebaLogin` (XAMPP).
2. En phpMyAdmin (como root) ejecutar `sql/base_datos_company_info.sql`.
3. En la carpeta del proyecto: `composer install`
   (o `composer require sonata-project/google-authenticator` si no existe `composer.json`).
4. Abrir `http://localhost/PruebaLogin/registro.php`.

## Flujo
1. **Registro** (`registro.php`): valida, sanitiza y guarda; al terminar genera el secreto 2FA y muestra el **QR**.
2. **Login** (`login.php` → `index.php`): usuario + contraseña (fase 1, sesión `pre_2fa_usuario`).
3. **Código 2FA** (`verificar_2fa.php`): al validar el código se crea la segunda sesión `doble_factor_ok` (fase 2).
4. **Panel** (`formularios/PanelControl.php`): solo accesible con ambas sesiones.

## Criterios de la rúbrica → dónde está
| Criterio | Archivo |
|---|---|
| Usuarios con privilegios mínimos + SHOW GRANTS en pantalla | `sql/*.sql`, `privilegios.php` |
| Formulario de registro con validaciones | `registro.php`, `js/registro.js` |
| Duplicados de correo y usuario (servidor + frontend) | `clases/RegistroUsuario.php`, `verificar_duplicado.php` |
| Clase del formulario de registro | `clases/RegistroUsuario.php` |
| Clase con métodos estáticos de sanitización | `clases/SanitizarEntrada.php` |
| Código QR | `activar_2fa.php` (TCPDF, generado localmente) |
| Login y luego código 2FA | `index.php`, `verificar_2fa.php` |
| Segunda sesión de confirmación | `$_SESSION['doble_factor_ok']`, `comunes/bloque_Seguridad.php` |
| Interfaz de hash (POO) | `clases/IHash.php`, `clases/HashBcrypt.php`, `hash_demo.php` |
| Token Anti-CSRF | `clases/CsrfToken.php` |
| Tablas que registran datos | `tablas.php` |

## Base de datos
Tablas: `usuarios` e `intentos_login`.
Cuentas MySQL (sin superusuario): `lab2fa_user` (aplicación) y `lab2fa_reportes` (solo lectura).
Las credenciales incluidas son solo para el laboratorio.

Base: https://github.com/Salomon2514/EjemploLogin
