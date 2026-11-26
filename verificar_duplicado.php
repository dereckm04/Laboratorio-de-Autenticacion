<?PHP
// Responde en JSON si un usuario o correo ya existe (validación en tiempo real del formulario)
header('Content-Type: application/json; charset=utf-8');
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");

$campo = isset($_GET['campo']) ? $_GET['campo'] : '';
$valor = isset($_GET['valor']) ? $_GET['valor'] : '';

if ($campo === 'usuario') {
    $columna = 'Usuario';
    $valor   = SanitizarEntrada::limpiarUsuario($valor);
} elseif ($campo === 'correo') {
    $columna = 'Correo';
    $valor   = SanitizarEntrada::limpiarCorreo($valor);
} else {
    echo json_encode(array('ok' => false));
    exit;
}

if ($valor === '') {
    echo json_encode(array('ok' => true, 'existe' => false));
    exit;
}

$db = new mod_db();
echo json_encode(array('ok' => true, 'existe' => $db->existeEnUsuarios($columna, $valor)));
