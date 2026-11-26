<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="patria/5564844.png">
  <link rel="stylesheet" href="Estilos/2fa.css">
  <title>Ejemplo de Prueba del Login</title>
</head>
<body>
  <div class="card">
    <div class="icono">🔐</div>
    <h2>Iniciar sesión</h2>
    <p class="sub">Desarrollo de Software VII | UTP</p>

    <form method="post" action="index.php" id="deteccionUser" name="deteccionUser">
      <?= CsrfToken::campoHidden() ?>

      <label for="usuario">Usuario</label>
      <input id="usuario" name="usuario" type="text" minlength="4" autocomplete="username" autofocus required>

      <label for="contrasena">Contraseña</label>
      <div class="campo-clave">
        <input id="contrasena" name="contrasena" type="password" autocomplete="current-password" required>
        <button type="button" class="ojo" id="verClave" aria-label="Mostrar contraseña">👁</button>
      </div>

      <input type="hidden" name="tolog" id="tolog" value="true">
      <button type="submit">Entrar</button>
    </form>

    <?PHP if (isset($_SESSION["emsg"])) { ?>
      <div class="alerta error">
        <?PHP echo ($_SESSION["emsg"] == 2)
            ? "⚠️ La sesión del formulario expiró. Inténtalo de nuevo."
            : "❌ Usuario y password incorrectos, vuelva a digitar la info."; ?>
      </div>
      <?PHP unset($_SESSION["emsg"]); ?>
    <?PHP } ?>

    <p class="enlaces">🛡️ Acceso protegido con doble factor (2FA)<br>
      ¿No tienes cuenta? <a href="registro.php">Crear cuenta</a></p>
  </div>

  <script>
    document.getElementById('verClave').addEventListener('click', function () {
      var c = document.getElementById('contrasena');
      c.type = (c.type === 'password') ? 'text' : 'password';
    });
  </script>
</body>
</html>
