# 🔐 Laboratorio de Autenticación – Login con doble factor (2FA)

**Universidad Tecnológica de Panamá (UTP)**  
**Asignatura:** Desarrollo Web  
**Autores:** Dereck Moreno y Marcos Navarro

---

## 📑 Contenido

1. [Introducción y objetivo](#1--introducción-y-objetivo)
2. [Tecnologías y requisitos](#2--tecnologías-y-requisitos)
3. [Funcionalidades implementadas](#3--funcionalidades-implementadas)
4. [Instalación y configuración](#4--instalación-y-configuración)
5. [Base de datos y privilegios](#5--base-de-datos-y-privilegios)
6. [Evidencias del funcionamiento](#6--evidencias-del-funcionamiento)
7. [Organización del código](#7--organización-del-código)
8. [Autores](#8--autores)

---

## 1. 📘 Introducción y objetivo

Este laboratorio consiste en desarrollar un sistema de registro e inicio de sesión en PHP con autenticación de dos factores (2FA). Además de validar las credenciales tradicionales, el sistema solicita un código temporal generado mediante una aplicación de autenticación, como Google Authenticator.

El objetivo es aplicar medidas de seguridad en una aplicación web, incluyendo el almacenamiento seguro de contraseñas, validación y sanitización de datos, protección contra solicitudes CSRF y separación de privilegios para las cuentas que acceden a la base de datos.

## 2. 🧰 Tecnologías y requisitos

| Tecnología | Uso |
|---|---|
| PHP | Lógica del sistema y procesamiento de formularios |
| MySQL | Almacenamiento de usuarios e intentos de inicio de sesión |
| WampServer | Entorno local de Apache y MySQL |
| phpMyAdmin | Administración y consulta de la base de datos |
| HTML y CSS | Estructura y presentación de las pantallas |
| JavaScript | Comportamiento de elementos de la interfaz |
| Google Authenticator | Generación de códigos temporales para 2FA |
| Visual Studio Code | Edición del proyecto |

**Requisitos para ejecutarlo:** Windows, WampServer con Apache y MySQL activos, PHP habilitado y un navegador web. Para completar la activación del segundo factor se necesita una aplicación compatible con códigos TOTP, como Google Authenticator.

## 3. 🛡️ Funcionalidades implementadas

- Registro de usuarios con validación de campos obligatorios y formato de los datos.
- Comprobación de disponibilidad para evitar usuarios y correos duplicados.
- Sanitización de los datos recibidos desde los formularios.
- Almacenamiento de contraseñas mediante `password_hash()` con BCrypt y verificación con `password_verify()`.
- Activación del segundo factor mediante un código QR compatible con una aplicación de autenticación.
- Verificación del código temporal antes de permitir el acceso.
- Protección CSRF en formularios mediante tokens de sesión y comparación segura.
- Registro de intentos de inicio de sesión en la tabla `intentos_login`.
- Separación de permisos entre la cuenta de la aplicación y la cuenta destinada a consultas de reportes.

## 4. ⚙️ Instalación y configuración

### 4.1. Colocar el proyecto en WampServer

1. Instalar e iniciar WampServer.
2. Copiar la carpeta del proyecto dentro de:

   ```text
   C:\wamp64\www\
   ```

3. Verificar que Apache y MySQL estén activos.
4. Abrir el proyecto desde el navegador, usando la ruta local correspondiente. Por ejemplo:

   ```text
   http://localhost/PruebaLogin/
   ```

### 4.2. Preparar la base de datos

La aplicación utiliza una base de datos MySQL llamada `company_info`. En phpMyAdmin, crear o importar la estructura SQL del laboratorio y comprobar que existan las tablas:

- `usuarios`
- `intentos_login`

No ejecutar nuevamente un script que elimine la base de datos si ya contiene información que se desea conservar.

### 4.3. Configurar la conexión

Revisar la configuración de conexión utilizada por el proyecto, en `clases/mysql.inc.php`, y colocar los datos correspondientes al entorno local:

- Nombre de la base de datos: `company_info`
- Usuario de aplicación: `lab2fa_user`
- Contraseña: configurar la credencial local correspondiente

Las credenciales reales no deben publicarse en este repositorio. Si se trabaja en otra computadora, se deben configurar las credenciales de ese entorno.

### 4.4. Acceder al sistema

Con Apache y MySQL activos y la base de datos configurada, abrir el proyecto en el navegador. Desde la pantalla de registro se puede crear una cuenta y continuar con la activación del segundo factor.

## 5. 🗄️ Base de datos y privilegios

La base de datos `company_info` utiliza dos tablas principales:

| Tabla | Propósito |
|---|---|
| `usuarios` | Guarda los datos de las cuentas, el hash de la contraseña y el secreto asociado al segundo factor |
| `intentos_login` | Guarda información de los intentos de inicio de sesión para su revisión |

Se configuraron dos cuentas con funciones diferentes:

- **`lab2fa_user`:** cuenta utilizada por la aplicación para las operaciones necesarias durante el registro y la autenticación.
- **`lab2fa_reportes`:** cuenta de consulta con acceso limitado a los campos autorizados para reportes. No debe tener acceso a los campos sensibles de autenticación.

Esta separación aplica el principio de mínimo privilegio: cada cuenta recibe solamente los permisos que necesita para su función.

## 6. 🖼️ Evidencias del funcionamiento

Las siguientes capturas documentan las pruebas y partes principales del laboratorio. Se organizaron por tema para que sea más sencillo revisar el proceso.

### 6.1. Privilegios de las cuentas MySQL

Se muestran los permisos asignados a las cuentas de aplicación y reportes.

![Permisos de lab2fa_user](img/evidencias-2fa/01-permisos-lab2fa-user.png)

*Figura 1. Privilegios asignados a la cuenta `lab2fa_user`.*

![Permisos de lab2fa_reportes](img/evidencias-2fa/02-permisos-lab2fa-reportes.png)

*Figura 2. Privilegios limitados de la cuenta `lab2fa_reportes`.*

### 6.2. Registro y validación de datos

La primera evidencia muestra la validación cuando faltan campos obligatorios. La siguiente muestra el formulario completado con datos de prueba y las indicaciones de disponibilidad.

![Validación de campos obligatorios](img/evidencias-2fa/03-validacion-campos-obligatorios.png)

*Figura 3. El formulario indica los campos obligatorios que faltan.*

![Registro de cuenta](img/evidencias-2fa/04-registro-cuenta-valida.png)

*Figura 4. Formulario de registro completado con datos de prueba.*

También se probó el rechazo de un nombre de usuario y un correo que ya estaban registrados.

![Validación de duplicados](img/evidencias-2fa/08-validacion-usuarios-duplicados.png)

*Figura 5. El sistema informa que el usuario y el correo ya están en uso.*

### 6.3. Activación y verificación del segundo factor

Después del registro, el sistema presenta la pantalla para vincular la cuenta con una aplicación de autenticación. Por seguridad, el código QR y la clave manual de la captura se ocultaron en la versión publicada de esta evidencia.

![Activación 2FA](img/evidencias-2fa/05-activacion-2fa-qr.png)

*Figura 6. Pantalla de activación del segundo factor mediante código QR.*

Luego se presenta el formulario donde se introduce el código temporal de seis dígitos.

![Verificación 2FA](img/evidencias-2fa/06-verificacion-codigo-2fa.png)

*Figura 7. Formulario de verificación del código de autenticación.*

### 6.4. Acceso después de la autenticación

La captura muestra la pantalla a la que se llega después de completar el flujo de autenticación.

![Pantalla posterior al acceso](img/evidencias-2fa/07-acceso-panel-principal.png)

*Figura 8. Pantalla principal mostrada después del acceso.*

### 6.5. Clases y manejo de contraseñas

Se incluyen evidencias de la clase encargada del registro, la sanitización de datos, la interfaz de hash y su implementación con BCrypt.

![Clase RegistroUsuario](img/evidencias-2fa/09-clase-registro-usuario.png)

*Figura 9. Clase `RegistroUsuario` y sus métodos de validación y registro.*

![Clase SanitizarEntrada](img/evidencias-2fa/10-clase-sanitizar-entrada.png)

*Figura 10. Métodos de sanitización y validación de entradas.*

![Interfaz IHash](img/evidencias-2fa/11-interfaz-ihash.png)

*Figura 11. Interfaz `IHash`, que define las operaciones de hash.*

![Implementación HashBcrypt](img/evidencias-2fa/12-implementacion-hash-bcrypt.png)

*Figura 12. Implementación de `IHash` utilizando BCrypt.*

La siguiente prueba muestra la generación del hash y la comprobación de contraseñas correctas e incorrectas.

![Prueba BCrypt](img/evidencias-2fa/13-prueba-hash-bcrypt.png)

*Figura 13. Resultado de las pruebas de generación y verificación del hash.*

### 6.6. Protección CSRF y registros en la base de datos

La captura muestra el mensaje presentado al enviar el formulario con un token CSRF no válido.

![Rechazo CSRF](img/evidencias-2fa/15-rechazo-token-csrf-invalido.png)

*Figura 14. El sistema rechaza el formulario cuando el token CSRF no es válido.*

Por último, se muestran consultas realizadas en phpMyAdmin para revisar los datos de usuarios y los intentos de inicio de sesión.

![Consulta de usuarios](img/evidencias-2fa/14-consulta-registros-usuarios.png)

*Figura 15. Consulta de los registros almacenados en la tabla de usuarios.*

![Tabla usuarios](img/evidencias-2fa/16-tabla-usuarios.png)

*Figura 16. Registros de usuarios almacenados en MySQL.*

![Tabla intentos_login](img/evidencias-2fa/17-tabla-intentos-login.png)

*Figura 17. Registros almacenados en la tabla `intentos_login`.*

## 7. 🧩 Organización del código

El proyecto está organizado en archivos PHP y carpetas que separan las tareas de conexión, validación, autenticación y presentación. Entre los componentes documentados en las evidencias se encuentran:

| Archivo o componente | Responsabilidad |
|---|---|
| `clases/mysql.inc.php` | Configuración de conexión con MySQL |
| `RegistroUsuario` | Procesamiento y validación del registro |
| `SanitizarEntrada` | Limpieza y validación de datos recibidos |
| `IHash` | Define las operaciones de generación y verificación de hashes |
| `HashBcrypt` | Implementa el hash de contraseñas con BCrypt |
| `CsrfToken` | Generación y validación de tokens CSRF |
| `registro.php` | Formulario y procesamiento del registro |
| `activar_2fa.php` | Pantalla de activación del segundo factor |
| `verificar_2fa.php` | Formulario de verificación del código 2FA |

La estructura exacta puede consultarse directamente en las carpetas y archivos del repositorio.

## 8. 🎓 Autores

**Dereck Moreno**  
**Marcos Navarro**

Universidad Tecnológica de Panamá  
Desarrollo Web
