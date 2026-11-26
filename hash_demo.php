<?PHP
include("comunes/bloque_Seguridad.php");
include("clases/SanitizarEntrada.php");
include("clases/IHash.php");
include("clases/HashBcrypt.php");
include("clases/CsrfToken.php");

$hasher = new HashBcrypt();       // implementa la interfaz IHash
$e = 'SanitizarEntrada::escaparHTML';
$hashGenerado = '';
$resultado = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!CsrfToken::validar(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '')) {
        $error = 'Token CSRF inválido.';
    } else {
        $accion = isset($_POST['accion']) ? $_POST['accion'] : '';
        $texto  = SanitizarEntrada::limpiarCadena(isset($_POST['texto']) ? $_POST['texto'] : '');

        if ($accion === 'generar' && $texto !== '') {
            $hashGenerado = $hasher->generar($texto);
        } elseif ($accion === 'validar' && $texto !== '') {
            $hash = trim(isset($_POST['hash']) ? $_POST['hash'] : '');
            $resultado = $hasher->verificar($texto, $hash) ? 'ok' : 'mal';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Generar y validar hash</title>
</head>
<body>
  <div class="card ancha">
    <?PHP include("comunes/menu_2fa.php"); ?>
    <div class="icono">#️⃣</div>
    <h2>Generar y validar un hash</h2>
    <p class="sub">Clase <code>HashBcrypt</code> que implementa la interfaz <code>IHash</code> (bcrypt, cost 13)</p>

    <form method="post">
      <?= CsrfToken::campoHidden() ?>
      <input type="hidden" name="accion" value="generar">
      <label for="t1">Texto a convertir en hash</label>
      <input id="t1" name="texto" required>
      <button type="submit">Generar hash</button>
    </form>
    <?PHP if ($hashGenerado) { ?><pre class="sql"><?= $e($hashGenerado) ?></pre><?PHP } ?>

    <form method="post">
      <?= CsrfToken::campoHidden() ?>
      <input type="hidden" name="accion" value="validar">
      <label for="t2">Texto original</label>
      <input id="t2" name="texto" required>
      <label for="h2">Hash a comparar</label>
      <input id="h2" name="hash" placeholder="$2y$13$..." required>
      <button type="submit" class="secundario boton">Validar hash</button>
    </form>

    <?PHP if ($resultado === 'ok') { ?><div class="alerta ok">✅ El texto coincide con el hash</div><?PHP } ?>
    <?PHP if ($resultado === 'mal') { ?><div class="alerta error">❌ El texto NO coincide con el hash</div><?PHP } ?>
    <?PHP if ($error) { ?><div class="alerta error"><?= $e($error) ?></div><?PHP } ?>
  </div>
</body>
</html>
