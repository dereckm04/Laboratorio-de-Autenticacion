<?PHP
include("comunes/bloque_Seguridad.php");
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
include("clases/cuentas_bd.php");
$e = 'SanitizarEntrada::escaparHTML';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Privilegios de la base de datos</title>
</head>
<body>
  <div class="card ancha">
    <?PHP include("comunes/menu_2fa.php"); ?>
    <div class="icono">🗝️</div>
    <h2>Usuarios de MySQL y sus privilegios</h2>
    <p class="sub">Principio de privilegio mínimo: ninguna cuenta de la aplicación es <code>root</code> (superusuario).</p>

    <h3 class="subtitulo">Comando que muestra los privilegios concedidos</h3>
    <pre class="sql">SHOW GRANTS FOR 'nombre_usuario'@'localhost';
SHOW GRANTS FOR CURRENT_USER();   -- lo que ejecuta esta pantalla con cada cuenta</pre>

    <?PHP foreach ($CUENTAS_BD as $c) {
        $conn = new mod_db($c['usuario'], $c['clave']);
        $esRoot = (stripos($conn->usuarioActual(), 'root@') === 0);
    ?>
      <div class="bloque">
        <h3 class="subtitulo">👤 <?= $e($c['usuario']) ?>
          <span class="badge <?= $esRoot ? 'mal' : 'bien' ?>"><?= $esRoot ? 'SUPERUSUARIO' : 'privilegios mínimos' ?></span></h3>
        <p class="nota"><?= $e($c['uso']) ?><br>Cuenta activa en MySQL: <code><?= $e($conn->usuarioActual()) ?></code></p>
        <pre class="sql">SHOW GRANTS FOR '<?= $e($c['usuario']) ?>'@'localhost';

<?PHP foreach ($conn->obtenerPrivilegios() as $linea) { echo $e($linea) . "\n"; } ?></pre>
      </div>
    <?PHP } ?>
  </div>
</body>
</html>
