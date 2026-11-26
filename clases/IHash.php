<?PHP
/**
 * Interfaz (contrato) para cualquier clase que genere y valide hashes de contraseña.
 */
interface IHash {
    public function generar($clave);            // devuelve el hash de la clave
    public function verificar($clave, $hash);   // true si la clave corresponde al hash
    public function necesitaRehash($hash);      // true si el hash quedó con un costo antiguo
}
