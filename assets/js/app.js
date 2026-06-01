/* ============================================================
   assets/js/app.js  -  Interacciones generales
   ============================================================ */

// Menú lateral en móvil
document.addEventListener('click', function (ev) {
  if (ev.target && ev.target.id === 'btnMenu') {
    document.getElementById('sidebar').classList.toggle('open');
  }
});

// Auto-ocultar mensaje flash
const flash = document.getElementById('flash');
if (flash) {
  setTimeout(() => {
    flash.style.transition = 'opacity .4s';
    flash.style.opacity = '0';
    setTimeout(() => flash.remove(), 400);
  }, 4000);
}

/* ------------------------------------------------------------
   Medidor de fortaleza de contraseña.
   Se activa en cualquier input[data-pw] y refleja las reglas
   del módulo de seguridad (8-11 chars, May, min, num, especial)
   ------------------------------------------------------------ */
function initPwMeter(input) {
  const bar  = document.querySelector(input.dataset.bar);
  const rules = {
    len:  document.querySelector('[data-rule="len"]'),
    may:  document.querySelector('[data-rule="may"]'),
    min:  document.querySelector('[data-rule="min"]'),
    num:  document.querySelector('[data-rule="num"]'),
    esp:  document.querySelector('[data-rule="esp"]'),
  };
  input.addEventListener('input', () => {
    const v = input.value;
    const checks = {
      len: v.length >= 8 && v.length <= 11,
      may: /[A-Z]/.test(v),
      min: /[a-z]/.test(v),
      num: /[0-9]/.test(v),
      esp: /[^A-Za-z0-9]/.test(v),
    };
    let score = 0;
    for (const k in checks) {
      if (rules[k]) rules[k].classList.toggle('ok', checks[k]);
      if (checks[k]) score++;
    }
    if (bar) {
      const pct = (score / 5) * 100;
      bar.style.width = pct + '%';
      bar.style.background = score <= 2 ? '#e04848' : score <= 4 ? '#f0a500' : '#0fae7e';
    }
  });
}
document.querySelectorAll('input[data-pw]').forEach(initPwMeter);
