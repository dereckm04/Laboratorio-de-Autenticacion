<?PHP
session_start();
include("clases/mysql.inc.php");
$db = new mod_db();

include("clases/SanitizarEntrada.php");
include("comunes/loginfunciones.php");
include("clases/IHash.php");
include("clases/HashBcrypt.php");
include("clases/CsrfToken.php");
include("clases/objLoginAdmin.php");

$tolog = false;
if (isset($_POST["tolog"]))
    $tolog = $_POST["tolog"];

if (isset($tolog) && ($tolog == "true") && ($_SERVER['REQUEST_METHOD'] === 'POST')) {

    // ---- Protección Anti-CSRF: el token del formulario debe coincidir con el de la sesión ----
    if (!CsrfToken::validar(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $_SESSION["emsg"] = 2;
        redireccionar("login.php");
        exit;
    }

    $Usuario  = $_POST['usuario'];
    $ClaveKey = $_POST['contrasena'];
    $ipRemoto = $_SERVER['REMOTE_ADDR'];

    $Logearme = new ValidacionLogin($Usuario, $ClaveKey, $ipRemoto, $db);

    if ($Logearme->logger()) {
        $Logearme->autenticar();

        if ($Logearme->getIntentoLogin()) {
            // FASE 1 CORRECTA (usuario + contraseña). TODAVÍA NO hay acceso:
            // se guarda una sesión temporal y se pasa a la fase del código 2FA.
            $Logearme->registrarIntentos();
            $_SESSION['pre_2fa_usuario'] = $Logearme->getUsuario();

            $secret = $db->obtenerSecret2fa($Logearme->getUsuario());
            redireccionar(empty($secret) ? "activar_2fa.php" : "verificar_2fa.php");
        } else {
            $Logearme->registrarIntentos();
            $_SESSION["emsg"] = 1;
            redireccionar("login.php");
        }
    } else {
        // Usuario inexistente: también se deja constancia del intento
        $db->insertSeguro("intentos_login", array(
            "Usuario"            => mb_substr($Logearme->getUsuario(), 0, 190),
            "ipRemoto"           => $ipRemoto,
            "deteccion_anomalia" => 0
        ));
        $_SESSION["emsg"] = 1;
        redireccionar("login.php");
    }

} else {
    redireccionar("login.php");
}
?>
