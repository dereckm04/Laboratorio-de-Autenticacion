<?PHP
/**
 * Implementación de IHash con bcrypt (el mismo algoritmo y costo que usa el repositorio).
 */
class HashBcrypt implements IHash {

    private $opciones;

    public function __construct($costo = 13) {
        $this->opciones = array('cost' => $costo);
    }

    public function generar($clave) {
        return password_hash($clave, PASSWORD_BCRYPT, $this->opciones);
    }

    public function verificar($clave, $hash) {
        return password_verify($clave, $hash);
    }

    public function necesitaRehash($hash) {
        return password_needs_rehash($hash, PASSWORD_BCRYPT, $this->opciones);
    }
}
