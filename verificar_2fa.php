<?PHP
session_start();
require 'vendor/autoload.php';
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
include("clases/CsrfToken.php");
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

// Solo entra quien superó la FASE 1 (usuario + contraseña)
$usuario = isset($_SESSION['pre_2fa_usuario']) ? $_SESSION['pre_2fa_usuario'] : null;
if (!$usuario) { header('Location: login.php'); exit; }

$db = new mod_db();
$secret = $db->obtenerSecret2fa($usuario);
if (empty($secret) || !SanitizarEntrada::esSecretoValido($secret)) { header('Location: activar_2fa.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'];

    if (!CsrfToken::validar(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $msg = '⚠️ El formulario expiró. Inténtalo de nuevo.';
    } else {
        $g = new GoogleAuthenticator();
        $codigo = SanitizarEntrada::limpiarCodigo2FA(isset($_POST['codigo_2fa']) ? $_POST['codigo_2fa'] : '');

        if (strlen($codigo) === 6 && $g->checkCode($secret, $codigo)) {
            // FASE 2 CORRECTA: se crea la SEGUNDA sesión que confirma el código
            $db->insertSeguro("intentos_login", array("Usuario" => $usuario, "ipRemoto" => $ip, "deteccion_anomalia" => 1));
            session_regenerate_id(true);
            $_SESSION['autenticado']     = "SI";            // sesión del login
            $_SESSION['Usuario']         = $usuario;
            $_SESSION['doble_factor_ok'] = true;            // sesión: código 2FA confirmado
            $_SESSION['doble_factor_hora'] = date('Y-m-d H:i:s');
            unset($_SESSION['pre_2fa_usuario'], $_SESSION['qr_visible'], $_SESSION['desde_registro']);
            CsrfToken::renovar();
            header('Location: formularios/PanelControl.php');
            exit;
        }
        // Código inválido: se registra el fallo y se niega el acceso
        $db->insertSeguro("intentos_login", array("Usuario" => $usuario, "ipRemoto" => $ip, "deteccion_anomalia" => 0));
        $msg = '❌ Código incorrecto';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Verificación 2FA</title>
</head>
<body>
  <div class="card">
    <div class="icono">🛡️</div>
    <h2>Verificación en dos pasos</h2>
    <p class="sub">Escribe el código de 6 dígitos de Google Authenticator</p>

    <form method="post">
      <?= CsrfToken::campoHidden() ?>
      <input class="codigo" name="codigo_2fa" maxlength="6" inputmode="numeric" pattern="\d{6}" autocomplete="one-time-code" placeholder="000000" autofocus required>
      <button>Verificar</button>
    </form>

    <?PHP if ($msg) { ?><div class="alerta error"><?= SanitizarEntrada::escaparHTML($msg) ?></div><?PHP } ?>
    <p class="enlaces"><a href="login.php">Cancelar y volver</a></p>
  </div>
</body>
</html>
