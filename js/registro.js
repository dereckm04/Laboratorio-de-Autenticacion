// Validaciones del lado del cliente para el formulario de registro
(function () {
  var form = document.getElementById('formRegistro');
  var campos = {
    usuario:   document.getElementById('usuario'),
    correo:    document.getElementById('correo'),
    password:  document.getElementById('password'),
    password2: document.getElementById('password2')
  };
  var hints = {
    usuario:   document.getElementById('h-usuario'),
    correo:    document.getElementById('h-correo'),
    password:  document.getElementById('h-password'),
    password2: document.getElementById('h-password2')
  };
  var estado = { usuario: true, correo: true };   // false = duplicado
  var textoInicial = hints.usuario.textContent;

  function marcar(input, hint, ok, msg) {
    input.classList.toggle('valido', ok === true);
    input.classList.toggle('invalido', ok === false);
    hint.className = 'hint' + (ok === true ? ' ok' : ok === false ? ' error' : '');
    if (msg !== undefined) { hint.textContent = msg; }
  }

  function debounce(fn, ms) {
    var t;
    return function () { clearTimeout(t); t = setTimeout(fn, ms); };
  }

  // ---- Disponibilidad de usuario y correo (consulta al servidor) ----
  function revisar(nombre, formatoValido, msgFormato) {
    var input = campos[nombre], hint = hints[nombre], valor = input.value.trim();
    if (valor === '') { estado[nombre] = true; marcar(input, hint, null, nombre === 'usuario' ? textoInicial : ''); return; }
    if (!formatoValido(valor)) { estado[nombre] = false; marcar(input, hint, false, msgFormato); return; }
    marcar(input, hint, null, 'Comprobando…');
    fetch('verificar_duplicado.php?campo=' + nombre + '&valor=' + encodeURIComponent(valor))
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (input.value.trim() !== valor) { return; }   // el usuario siguió escribiendo
        if (d.ok && d.existe) {
          estado[nombre] = false;
          marcar(input, hint, false, nombre === 'usuario' ? '❌ Ese usuario ya está en uso' : '❌ Ese correo ya está registrado');
        } else {
          estado[nombre] = true;
          marcar(input, hint, true, '✅ Disponible');
        }
      })
      .catch(function () { estado[nombre] = true; marcar(input, hint, null, ''); });
  }

  var okUsuario = function (v) { return /^[A-Za-z0-9._-]{4,30}$/.test(v); };
  var okCorreo  = function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); };

  campos.usuario.addEventListener('input', debounce(function () {
    revisar('usuario', okUsuario, '❌ 4 a 30 caracteres: letras, números, . _ -');
  }, 400));
  campos.correo.addEventListener('input', debounce(function () {
    revisar('correo', okCorreo, '❌ Escribe un correo válido');
  }, 400));

  // ---- Fortaleza de la contraseña ----
  var barra = document.getElementById('barra');
  campos.password.addEventListener('input', function () {
    var p = campos.password.value, puntos = 0;
    if (p.length >= 8) puntos++;
    if (p.length >= 12) puntos++;
    if (/[a-z]/.test(p) && /[A-Z]/.test(p)) puntos++;
    if (/\d/.test(p)) puntos++;
    if (/[^A-Za-z0-9]/.test(p)) puntos++;
    var niveles = [
      ['0%', '#e5e7eb', 'Mínimo 8 caracteres'],
      ['25%', '#dc2626', 'Muy débil'],
      ['45%', '#f97316', 'Débil'],
      ['65%', '#eab308', 'Aceptable'],
      ['85%', '#22c55e', 'Fuerte'],
      ['100%', '#16a34a', 'Muy fuerte']
    ];
    if (p === '') puntos = 0; else if (puntos === 0) puntos = 1;
    barra.style.width = niveles[puntos][0];
    barra.style.background = niveles[puntos][1];
    hints.password.textContent = niveles[puntos][2];
    coinciden();
  });

  // ---- Contraseñas coincidentes ----
  function coinciden() {
    var a = campos.password.value, b = campos.password2.value;
    if (b === '') { marcar(campos.password2, hints.password2, null, ''); return true; }
    var ok = (a === b);
    marcar(campos.password2, hints.password2, ok, ok ? '✅ Coinciden' : '❌ Las contraseñas no coinciden');
    return ok;
  }
  campos.password2.addEventListener('input', coinciden);

  // ---- Mostrar / ocultar contraseña ----
  Array.prototype.forEach.call(document.querySelectorAll('.ojo'), function (b) {
    b.addEventListener('click', function () {
      var i = document.getElementById(b.getAttribute('data-objetivo'));
      i.type = (i.type === 'password') ? 'text' : 'password';
    });
  });

  // ---- Bloquear el envío si algo no cumple ----
  form.addEventListener('submit', function (ev) {
    var problema = null;
    if (!form.checkValidity()) { problema = form.querySelector(':invalid'); }
    else if (!estado.usuario) { problema = campos.usuario; }
    else if (!estado.correo) { problema = campos.correo; }
    else if (!coinciden()) { problema = campos.password2; }
    if (problema) { ev.preventDefault(); problema.focus(); if (problema.reportValidity) problema.reportValidity(); }
  });
})();
