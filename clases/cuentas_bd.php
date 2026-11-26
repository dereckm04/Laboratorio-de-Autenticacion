<?PHP
// Cuentas de MySQL del laboratorio (ninguna es root / superusuario)
$CUENTAS_BD = array(
    array('usuario' => 'lab2fa_user',     'clave' => 'Lab2fa_Clave123',
          'uso' => 'Aplicación: login, registro y 2FA (lectura/escritura mínima)'),
    array('usuario' => 'lab2fa_reportes', 'clave' => 'Reportes_Clave123',
          'uso' => 'Reportes: solo lectura, sin ver hashes ni secretos 2FA'),
);
