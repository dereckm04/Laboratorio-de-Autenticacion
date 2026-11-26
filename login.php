<?PHP
session_start();
include("clases/CsrfToken.php");

// Antes se hacía session_destroy(); ahora se limpia la sesión y se crea una nueva
// (así sigue cerrándose cualquier sesión previa, pero el token CSRF del formulario
// sí queda guardado en la sesión nueva).
$emsg = isset($_SESSION["emsg"]) ? $_SESSION["emsg"] : null;
session_unset();
session_regenerate_id(true);
if ($emsg !== null) { $_SESSION["emsg"] = $emsg; }

include("login_form.php");
?>
