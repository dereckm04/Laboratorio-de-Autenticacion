<?PHP
include("comunes/bloque_Seguridad.php");
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
include("clases/cuentas_bd.php");

// Esta pantalla usa la cuenta de SOLO LECTURA (no ve hashes ni secretos 2FA)
$lector = $CUENTAS_BD[1];
$db = new mod_db($lector['usuario'], $lector['clave']);
$e = 'SanitizarEntrada::escaparHTML';

$usuarios = $db->listarUsuariosSeguro();
$intentos = $db->listarIntentos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Tablas de la base de datos</title>
</head>
<body>
  <div class="card ancha">
    <?PHP include("comunes/menu_2fa.php"); ?>
    <div class="icono">🗄️</div>
    <h2>Datos registrados</h2>
    <p class="sub">Consulta hecha con la cuenta <code><?= $e($lector['usuario']) ?></code> (solo lectura). Se muestran los últimos 50 registros.</p>

    <h3 class="subtitulo">Tabla <code>usuarios</code> — <?= (int)$db->contarFilas('usuarios') ?> registro(s)</h3>
    <div class="tabla-wrap">
      <table class="datos">
        <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Usuario</th><th>Correo</th><th>Sexo</th><th>Fecha del sistema</th></tr>
        <?PHP foreach ($usuarios as $f) { ?>
          <tr>
            <td><?= (int)$f['id'] ?></td><td><?= $e($f['Nombre']) ?></td><td><?= $e($f['Apellido']) ?></td>
            <td><?= $e($f['Usuario']) ?></td><td><?= $e($f['Correo']) ?></td><td><?= $e($f['Sexo']) ?></td>
            <td><?= $e($f['FechaDelSistema']) ?></td>
          </tr>
        <?PHP } if (!$usuarios) { echo '<tr><td colspan="7">Sin registros</td></tr>'; } ?>
      </table>
    </div>
    <p class="nota">Las columnas <code>HashMagic</code> y <code>secret_2fa</code> no se muestran: esta cuenta no tiene permiso para leerlas.</p>

    <h3 class="subtitulo">Tabla <code>intentos_login</code> — <?= (int)$db->contarFilas('intentos_login') ?> registro(s)</h3>
    <div class="tabla-wrap">
      <table class="datos">
        <tr><th>ID</th><th>Usuario</th><th>IP remota</th><th>Resultado</th><th>Fecha</th></tr>
        <?PHP foreach ($intentos as $f) { ?>
          <tr>
            <td><?= (int)$f['id'] ?></td><td><?= $e($f['Usuario']) ?></td><td><?= $e($f['ipRemoto']) ?></td>
            <td><?= $f['deteccion_anomalia'] ? '✅ Exitoso' : '❌ Fallido' ?></td><td><?= $e($f['fecha']) ?></td>
          </tr>
        <?PHP } if (!$intentos) { echo '<tr><td colspan="5">Sin registros</td></tr>'; } ?>
      </table>
    </div>
  </div>
</body>
</html>
