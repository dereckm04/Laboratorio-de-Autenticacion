<?PHP
session_start();
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
include("clases/IHash.php");
include("clases/HashBcrypt.php");
include("clases/CsrfToken.php");
include("clases/RegistroUsuario.php");

$db = new mod_db();
$errores = array();
$v = array('nombre' => '', 'apellido' => '', 'usuario' => '', 'correo' => '', 'sexo' => 'M');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!CsrfToken::validar(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $errores['general'] = 'El formulario expiró o no es válido. Recarga la página e inténtalo de nuevo.';
    } else {
        $registro = new RegistroUsuario($db, new HashBcrypt());

        if ($registro->procesar($_POST)) {
            // Registro creado -> se genera el 2FA en este mismo momento (QR)
            session_regenerate_id(true);
            $_SESSION['pre_2fa_usuario']  = $registro->getUsuario();
            $_SESSION['desde_registro']   = true;
            header('Location: activar_2fa.php');
            exit;
        }
        $errores = $registro->getErrores();
        $v = array_merge($v, $registro->getDatosPublicos());
    }
}
$e = 'SanitizarEntrada::escaparHTML';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Registro</title>
</head>
<body>
  <div class="card">
    <div class="icono">📝</div>
    <h2>Crear cuenta</h2>
    <p class="sub">Al registrarte activarás tu doble factor (2FA)</p>

    <form method="post" id="formRegistro" novalidate>
      <?= CsrfToken::campoHidden() ?>

      <div class="fila">
        <div>
          <label for="nombre">Nombre</label>
          <input id="nombre" name="nombre" value="<?= $e($v['nombre']) ?>" minlength="2" maxlength="100" required>
        </div>
        <div>
          <label for="apellido">Apellido</label>
          <input id="apellido" name="apellido" value="<?= $e($v['apellido']) ?>" minlength="2" maxlength="100" required>
        </div>
      </div>

      <label for="usuario">Usuario</label>
      <input id="usuario" name="usuario" value="<?= $e($v['usuario']) ?>" pattern="[A-Za-z0-9._\-]{4,30}" minlength="4" maxlength="30" autocomplete="username" required>
      <small class="hint" id="h-usuario">4 a 30 caracteres: letras, números, . _ -</small>

      <label for="correo">Correo electrónico</label>
      <input id="correo" type="email" name="correo" value="<?= $e($v['correo']) ?>" placeholder="tucorreo@ejemplo.com" maxlength="190" autocomplete="email" required>
      <small class="hint" id="h-correo"></small>

      <label for="password">Contraseña</label>
      <div class="campo-clave">
        <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
        <button type="button" class="ojo" data-objetivo="password" aria-label="Mostrar contraseña">👁</button>
      </div>
      <div class="fuerza"><span id="barra"></span></div>
      <small class="hint" id="h-password">Mínimo 8 caracteres</small>

      <label for="password2">Confirmar contraseña</label>
      <div class="campo-clave">
        <input id="password2" type="password" name="password2" minlength="8" autocomplete="new-password" required>
        <button type="button" class="ojo" data-objetivo="password2" aria-label="Mostrar contraseña">👁</button>
      </div>
      <small class="hint" id="h-password2"></small>

      <label for="sexo">Sexo</label>
      <select id="sexo" name="sexo" required>
        <option value="M" <?= $v['sexo'] === 'M' ? 'selected' : '' ?>>Masculino (M)</option>
        <option value="F" <?= $v['sexo'] === 'F' ? 'selected' : '' ?>>Femenino (F)</option>
      </select>

      <button type="submit">Registrarme</button>
    </form>

    <?PHP if (!empty($errores)) { ?>
      <div class="alerta error">
        <strong>Revisa los datos:</strong>
        <ul>
          <?PHP foreach ($errores as $msg) { echo '<li>' . $e($msg) . '</li>'; } ?>
        </ul>
      </div>
    <?PHP } ?>

    <p class="enlaces">¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
  </div>
  <script src="js/registro.js"></script>
</body>
</html>
