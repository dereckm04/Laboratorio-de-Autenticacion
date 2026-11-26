<?PHP
/**
 * Clase con métodos ESTÁTICOS para sanitizar y validar los datos que llegan del usuario.
 * Cada método tiene una sola responsabilidad.
 */
class SanitizarEntrada {

    // Quita espacios y etiquetas HTML (método original del repositorio)
    public static function limpiarCadena($cadena) {
        return trim(strip_tags($cadena));
    }

    // Nombre/Apellido: solo letras (con tildes), espacios, apóstrofes y guiones
    public static function limpiarNombre($texto) {
        $texto = trim(strip_tags((string)$texto));
        $texto = preg_replace('/[^\p{L}\s\'\-]/u', '', $texto);
        if ($texto === null) { return ''; }
        $texto = preg_replace('/\s+/u', ' ', $texto);
        return $texto === null ? '' : trim($texto);
    }

    // Usuario: solo letras, números, punto, guion y guion bajo
    public static function limpiarUsuario($texto) {
        return preg_replace('/[^A-Za-z0-9._-]/', '', trim((string)$texto));
    }

    // Correo: elimina caracteres no válidos y lo pasa a minúsculas
    public static function limpiarCorreo($correo) {
        $limpio = filter_var(trim((string)$correo), FILTER_SANITIZE_EMAIL);
        return strtolower($limpio === false ? '' : $limpio);
    }

    // Valida el formato del correo
    public static function esCorreoValido($correo) {
        return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Sexo: solo "M" o "F" (valor fijo); cualquier otra cosa queda vacía
    public static function limpiarSexo($valor) {
        $valor = strtoupper(trim((string)$valor));
        return in_array($valor, array('M', 'F'), true) ? $valor : '';
    }

    // Código 2FA: solo dígitos, máximo 6
    public static function limpiarCodigo2FA($codigo) {
        return substr(preg_replace('/\D/', '', (string)$codigo), 0, 6);
    }

    // Secreto 2FA: debe ser base32 (A-Z, 2-7 y "=")
    public static function esSecretoValido($secret) {
        return (bool) preg_match('/^[A-Z2-7=]+$/', (string)$secret);
    }

    // Para imprimir datos en pantalla sin permitir HTML/JS
    public static function escaparHTML($texto) {
        return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
    }
}
