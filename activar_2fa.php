<?PHP
session_start();
require 'vendor/autoload.php';
require_once 'TCPDF-main/tcpdf_barcodes_2d.php';   // generador de QR incluido en el repositorio
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

// Solo entra quien ya tiene la fase 1 (o acaba de registrarse)
$usuario = isset($_SESSION['pre_2fa_usuario']) ? $_SESSION['pre_2fa_usuario'] : null;
if (!$usuario) { header('Location: login.php'); exit; }

$db = new mod_db();
$g  = new GoogleAuthenticator();
$secret = $db->obtenerSecret2fa($usuario);

if (empty($secret)) {
    // Se genera el secreto de ESTE usuario y se guarda en la BD
    $secret = $g->generateSecret();
    $db->guardarSecret2fa($usuario, $secret);
    $_SESSION['qr_visible'] = true;
} elseif (empty($_SESSION['qr_visible'])) {
    // Ya tenía 2FA activado: el QR no se vuelve a mostrar
    header('Location: verificar_2fa.php'); exit;
}

if (!SanitizarEntrada::esSecretoValido($secret)) {
    die('El secreto 2FA guardado no es válido.');
}

// La cuenta que verá el usuario en Google Authenticator es su CORREO (queda vinculado al 2FA)
$correo = $db->obtenerCorreo($usuario);
$cuenta = !empty($correo) ? $correo : $usuario;

$app = 'MiSistema';
$otpauth = 'otpauth://totp/' . rawurlencode($app . ':' . $cuenta)
         . '?secret=' . $secret . '&issuer=' . rawurlencode($app);

// QR generado LOCALMENTE (el secreto no sale del servidor hacia ningún sitio externo)
$qr  = new TCPDF2DBarcode($otpauth, 'QRCODE,M');
$svg = $qr->getBarcodeSVGcode(5, 5, '#111827');
$qr_src = 'data:image/svg+xml;base64,' . base64_encode($svg);

$desdeRegistro = !empty($_SESSION['desde_registro']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Activar 2FA</title>
</head>
<body>
  <div class="card">
    <div class="icono">📱</div>
    <h2><?= $desdeRegistro ? '¡Cuenta creada! Activa tu 2FA' : 'Activa tu doble factor' ?></h2>
    <p class="sub">Cuenta vinculada: <strong><?= SanitizarEntrada::escaparHTML($cuenta) ?></strong></p>

    <ol class="pasos">
      <li>Abre Google Authenticator en tu celular</li>
      <li>Toca "+" y elige "Escanear código QR"</li>
      <li>Escanea el código de abajo</li>
    </ol>

    <div class="qr">
      <img src="<?= $qr_src ?>" width="220" height="220" alt="Escanea este QR con Google Authenticator">
    </div>
    <div class="clave">¿No puedes escanear? Clave manual:<br><code><?= SanitizarEntrada::escaparHTML($secret) ?></code></div>

    <?PHP if ($desdeRegistro) { ?>
      <a class="boton" href="login.php">Ya lo escaneé, ir a iniciar sesión</a>
    <?PHP } else { ?>
      <a class="boton" href="verificar_2fa.php">Ya lo escaneé, continuar</a>
    <?PHP } ?>
  </div>
</body>
</html>
