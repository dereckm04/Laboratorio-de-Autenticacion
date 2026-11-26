<?PHP
/**
 * Clase del formulario de Registro.
 * Cada método hace UNA sola cosa:
 *   cargarDatos()        -> recibe y sanitiza
 *   validar*()           -> cada uno valida un grupo de campos
 *   validarDuplicados()  -> consulta la BD
 *   guardar()            -> inserta
 *   procesar()           -> solo coordina los pasos anteriores
 */
class RegistroUsuario
{
    private $db;
    private $hash;
    private $datos = array();
    private $claveOriginal = '';
    private $errores = array();

    public function __construct(mod_db $db, IHash $hash)
    {
        $this->db   = $db;
        $this->hash = $hash;
    }

    public function cargarDatos(array $post)
    {
        $this->claveOriginal = isset($post['password']) ? (string)$post['password'] : '';
        $this->datos = array(
            'nombre'   => SanitizarEntrada::limpiarNombre(isset($post['nombre']) ? $post['nombre'] : ''),
            'apellido' => SanitizarEntrada::limpiarNombre(isset($post['apellido']) ? $post['apellido'] : ''),
            'usuario'  => SanitizarEntrada::limpiarUsuario(isset($post['usuario']) ? $post['usuario'] : ''),
            'correo'   => SanitizarEntrada::limpiarCorreo(isset($post['correo']) ? $post['correo'] : ''),
            'sexo'     => SanitizarEntrada::limpiarSexo(isset($post['sexo']) ? $post['sexo'] : ''),
            'clave'    => SanitizarEntrada::limpiarCadena($this->claveOriginal),
            'clave2'   => SanitizarEntrada::limpiarCadena(isset($post['password2']) ? $post['password2'] : '')
        );
    }

    private function agregarError($campo, $mensaje)
    {
        $this->errores[$campo] = $mensaje;
    }

    public function validarRequeridos()
    {
        $etiquetas = array('nombre' => 'Nombre', 'apellido' => 'Apellido', 'usuario' => 'Usuario',
                           'correo' => 'Correo', 'sexo' => 'Sexo', 'clave' => 'Contraseña');
        foreach ($etiquetas as $campo => $etiqueta) {
            if ($this->datos[$campo] === '') {
                $this->agregarError($campo, "El campo $etiqueta es obligatorio.");
            }
        }
    }

    public function validarNombres()
    {
        foreach (array('nombre' => 'Nombre', 'apellido' => 'Apellido') as $campo => $etiqueta) {
            $largo = mb_strlen($this->datos[$campo], 'UTF-8');
            if ($this->datos[$campo] !== '' && ($largo < 2 || $largo > 100)) {
                $this->agregarError($campo, "$etiqueta debe tener entre 2 y 100 letras.");
            }
        }
    }

    public function validarUsuario()
    {
        if ($this->datos['usuario'] !== '' && !preg_match('/^[A-Za-z0-9._-]{4,30}$/', $this->datos['usuario'])) {
            $this->agregarError('usuario', 'Usuario: 4 a 30 caracteres (letras, números, . _ -).');
        }
    }

    public function validarCorreo()
    {
        if ($this->datos['correo'] !== '' && !SanitizarEntrada::esCorreoValido($this->datos['correo'])) {
            $this->agregarError('correo', 'El correo electrónico no es válido.');
        }
    }

    public function validarSexo()
    {
        if ($this->datos['sexo'] === '' && !isset($this->errores['sexo'])) {
            $this->agregarError('sexo', 'Selecciona M o F.');
        }
    }

    public function validarClaves()
    {
        if ($this->datos['clave'] === '') {
            return; // ya lo reporta validarRequeridos()
        }
        if ($this->claveOriginal !== $this->datos['clave']) {
            $this->agregarError('clave', 'La contraseña no puede tener < > ni espacios al inicio o al final.');
        } elseif (strlen($this->datos['clave']) < 8) {
            $this->agregarError('clave', 'La contraseña debe tener al menos 8 caracteres.');
        } elseif ($this->datos['clave'] !== $this->datos['clave2']) {
            $this->agregarError('clave2', 'Las contraseñas no coinciden.');
        }
    }

    public function validarDuplicados()
    {
        if (!isset($this->errores['usuario']) && $this->datos['usuario'] !== ''
            && $this->db->existeEnUsuarios('Usuario', $this->datos['usuario'])) {
            $this->agregarError('usuario', 'Ese nombre de usuario ya está en uso.');
        }
        if (!isset($this->errores['correo']) && $this->datos['correo'] !== ''
            && $this->db->existeEnUsuarios('Correo', $this->datos['correo'])) {
            $this->agregarError('correo', 'Ese correo ya está registrado.');
        }
    }

    public function esValido()
    {
        return count($this->errores) === 0;
    }

    public function guardar()
    {
        $hash = $this->hash->generar($this->datos['clave']);   // la clave nunca se guarda en texto plano
        return $this->db->insertSeguro("usuarios", array(
            "Nombre"    => $this->datos['nombre'],
            "Apellido"  => $this->datos['apellido'],
            "Usuario"   => $this->datos['usuario'],
            "Correo"    => $this->datos['correo'],
            "HashMagic" => $hash,
            "Sexo"      => $this->datos['sexo']
            // secret_2fa se genera después; FechaDelSistema la pone la BD
        ));
    }

    public function procesar(array $post)
    {
        $this->cargarDatos($post);
        $this->validarRequeridos();
        $this->validarNombres();
        $this->validarUsuario();
        $this->validarCorreo();
        $this->validarSexo();
        $this->validarClaves();
        $this->validarDuplicados();

        if (!$this->esValido()) {
            return false;
        }
        if (!$this->guardar()) {
            $this->agregarError('general', 'No se pudo guardar el registro. Inténtalo de nuevo.');
            return false;
        }
        return true;
    }

    public function getErrores()
    {
        return $this->errores;
    }

    // Datos para volver a llenar el formulario (nunca las contraseñas)
    public function getDatosPublicos()
    {
        return array(
            'nombre'   => isset($this->datos['nombre']) ? $this->datos['nombre'] : '',
            'apellido' => isset($this->datos['apellido']) ? $this->datos['apellido'] : '',
            'usuario'  => isset($this->datos['usuario']) ? $this->datos['usuario'] : '',
            'correo'   => isset($this->datos['correo']) ? $this->datos['correo'] : '',
            'sexo'     => isset($this->datos['sexo']) ? $this->datos['sexo'] : ''
        );
    }

    public function getUsuario()
    {
        return $this->datos['usuario'];
    }
}
