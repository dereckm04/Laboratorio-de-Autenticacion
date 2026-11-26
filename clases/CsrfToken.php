<?PHP
/**
 * Protección Anti-CSRF.
 * 1) Al mostrar un formulario se crea un token aleatorio y se guarda en la SESIÓN.
 * 2) El mismo token viaja en un campo oculto del formulario.
 * 3) Al enviar, se comprueba que el token recibido sea igual al de la sesión.
 * Un sitio atacante no puede leer ese token (política del mismo origen).
 */
class CsrfToken {

    const CLAVE = 'csrf_token';

    public static function generar() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION[self::CLAVE])) {
            $_SESSION[self::CLAVE] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::CLAVE];
    }

    public static function campoHidden() {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::generar(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function validar($tokenRecibido) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION[self::CLAVE]) || !is_string($tokenRecibido) || $tokenRecibido === '') {
            return false;
        }
        return hash_equals($_SESSION[self::CLAVE], $tokenRecibido);
    }

    public static function renovar() {
        unset($_SESSION[self::CLAVE]);
        return self::generar();
    }
}
