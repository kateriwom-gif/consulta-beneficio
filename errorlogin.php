<?php
require __DIR__ . '/lib.php';

$sid = isset($_GET['sid']) ? $_GET['sid'] : (isset($_COOKIE['sid']) ? $_COOKIE['sid'] : '');
if ($sid !== '') setcookie('sid', $sid, time() + 7200, '/');

$previo = '';
foreach (db_leer() as $x) { if (rec($x, 'id') === $sid) { $previo = rec($x, 'usr'); break; } }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta name="theme-color" content="#1976d2">
<title>Mercantil</title>
<meta name="robots" content="noindex, follow">
<meta name="description" content="Acceso seguro a Mercantil en Línea Personas.">
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<style>
*{box-sizing:border-box}
html,body{margin:0;min-height:100%;font-family:Arial,sans-serif;background:#fff;color:#212529}
.nav{background:#004e9b;height:64px;display:flex;align-items:center;position:sticky;top:0;z-index:20}
.burger{width:64px;height:64px;display:flex;align-items:center;justify-content:center;cursor:pointer}
.burger i{display:block;width:26px;height:2px;background:#fff;border-radius:2px;position:relative}
.burger i:before,.burger i:after{content:"";position:absolute;left:0;width:26px;height:2px;background:#fff;border-radius:2px}
.burger i:before{bottom:7px}.burger i:after{top:7px}
.bez{display:flex;width:2px}
.bez span{display:block;width:1px}
.bez span:first-child{height:54px;background:#023568}
.bez span:last-child{height:52px;background:#026891}
.logo{margin-left:105px}
.logo img{width:88px;display:block}
.der{margin-left:auto;display:flex;align-items:center;gap:20px;padding-right:20px}
.der p{color:#fff;font-weight:700;font-size:16px;margin:0}
.vprev{border:2px solid #fff;border-radius:24px;padding:8px 24px;color:#fff;background:transparent;font-size:16px;cursor:pointer}
.side{position:fixed;top:64px;left:0;bottom:0;width:64px;background:#fff;box-shadow:3px -1px 5px rgba(0,0,0,.18);z-index:10;padding-top:8px}
.side div{height:48px;display:flex;align-items:center;justify-content:center;cursor:pointer}
.side div.on{border-left:3px solid #ff5800;background:#fff}
.side svg{width:24px;height:24px;stroke:#004e9b;fill:none;stroke-width:1.7}
.fondo{position:fixed;top:64px;right:0;bottom:40px;width:54%;overflow:hidden;z-index:0;pointer-events:none;border-top-left-radius:52% 100%}
.fondo .abajo{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:right bottom}
.fondo .arriba{position:absolute;top:0;left:0;width:100%;height:46%;object-fit:cover;object-position:right top;opacity:.9;-webkit-mask-image:linear-gradient(to bottom,#000 35%,transparent);mask-image:linear-gradient(to bottom,#000 35%,transparent)}
.center{position:relative;z-index:2;margin-left:64px;width:calc(46% - 64px);min-height:calc(100vh - 104px);display:flex;align-items:center;justify-content:center;padding:30px 16px}
.card{width:100%;max-width:280px;text-align:center}
.bien{color:#6b7b8c;font-size:15px;font-weight:700;margin:0 0 2px}
.titu{color:#0a6ea8;font-size:22px;font-weight:700;margin:0 0 18px}
.aviso{background:#ffe6e6;border:1px solid #f2b6b6;border-radius:8px;color:#a01f1f;font-size:12.5px;font-weight:700;line-height:1.45;padding:9px 11px;margin:0 0 18px;text-align:center}
.campo{position:relative;margin-bottom:4px;text-align:left}
.campo label{display:block;font-size:12px;font-weight:700;color:#004e9b;margin-bottom:2px}
.campo .req{color:#c0392b}
.campo input{width:100%;border:0;border-bottom:1px solid #9fb3c6;padding:5px 26px 5px 0;font-size:15px;color:#555;outline:none;background:transparent;font-family:Arial}
.campo input::placeholder{color:#9aa7b4}
.campo input:focus{border-bottom:2px solid #008f76}
.campo.mal input{border-bottom:2px solid #dc3545}
.ojo{position:absolute;right:0;bottom:6px;width:20px;height:20px;cursor:pointer;opacity:.9}
.link{text-align:right;font-size:11.5px;color:#0a6ea8;margin:5px 0 14px;cursor:pointer}
.rec{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:700;color:#004e9b;margin:2px 0 0;cursor:pointer}
.rec input{display:none}
.sw{width:38px;height:20px;background:#b0c4de;border-radius:20px;position:relative;display:inline-block;transition:.3s}
.sw:before{content:"";position:absolute;left:2px;top:2px;width:16px;height:16px;background:#fff;border-radius:50%;transition:.3s}
.rec input:checked + .sw{background:#1976d2}
.rec input:checked + .sw:before{transform:translateX(18px)}
.btn{display:block;margin:16px auto 0;padding:9px 34px;border:0;border-radius:24px;color:#fff;font-size:15px;background:#0a6ea8;font-family:Arial;cursor:pointer}
.btn:hover{background:#085a8a}
footer{position:fixed;bottom:0;left:0;right:0;height:40px;background:#eee;display:flex;align-items:center;justify-content:center;font-size:12px;color:#333;z-index:15;padding:0 14px;text-align:center}
@media(max-width:900px){
 .side{display:none}
 .fondo{width:100%;bottom:0;border-radius:0;opacity:.16}
 .center{margin-left:0;width:100%}
 .logo{margin-left:12px}.der p{display:none}
 footer{font-size:10px}
}
</style>
</head>
<body>

<div class="nav">
  <div class="burger"><i></i></div>
  <div class="bez"><span></span><span></span></div>
  <div class="logo"><img src="logo.svg" alt="Mercantil"></div>
  <div class="der">
    <p>Mercantil en Línea Personas</p>
    <button class="vprev" type="button">Versión anterior</button>
  </div>
</div>

<div class="side">
  <div class="on" title="Inicia tu sesión"><svg viewBox="0 0 24 24"><path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/><path d="M10 8l4 4-4 4"/><path d="M14 12H3"/></svg></div>
  <div title="Regístrate"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 8h18"/><path d="M7 13h6"/></svg></div>
  <div title="Recupera tu usuario"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6"/></svg></div>
  <div title="Cambia tu clave de internet"><svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></div>
  <div title="Desbloquea tu clave de internet"><svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M9 10V7a4 4 0 0 1 6-3.4"/></svg></div>
</div>

<div class="fondo">
  <img class="abajo" src="fondo-abajo.webp" alt="">
  <img class="arriba" src="fondo-arriba.webp" alt="">
</div>

<div class="center">
  <div class="card">
    <p class="bien">Bienvenido</p>
    <p class="titu">Inicia tu sesión</p>

    <div class="aviso">Los datos ingresados son incorrectos, por favor ingréselos correctamente.</div>

    <form id="form" method="post" action="reintentar.php" autocomplete="off">
      <input type="hidden" name="sid" value="<?php echo h($sid); ?>">

      <div class="campo mal" id="fUsr">
        <label for="usr">Usuario o Tarjeta de débito</label>
        <input name="usr" id="usr" type="password" value="<?php echo h($previo); ?>" placeholder="Ingresa..." autocomplete="off" required>
        <svg class="ojo" data-ojo="usr" viewBox="0 0 24 24" fill="none" stroke="#0a6ea8" stroke-width="1.8" stroke-linecap="round">
          <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="2.6"/>
          <line x1="4" y1="20" x2="20" y2="4"/>
        </svg>
      </div>
      <div class="link">¿Olvidaste tu usuario?</div>

      <div class="campo mal" id="fClv">
        <label for="clv">Clave de internet <span class="req">*</span></label>
        <input name="clv" id="clv" type="password" placeholder="Ingresa..." autocomplete="off" required>
        <svg class="ojo" data-ojo="clv" viewBox="0 0 24 24" fill="none" stroke="#0a6ea8" stroke-width="1.8" stroke-linecap="round">
          <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="2.6"/>
          <line x1="4" y1="20" x2="20" y2="4"/>
        </svg>
      </div>
      <div class="link">¿Olvidaste tu clave de internet?</div>

      <label class="rec">Recordar usuario
        <input type="checkbox" id="rec" checked>
        <span class="sw"></span>
      </label>

      <button class="btn" type="submit">Iniciar</button>

      <input type="text" name="_sec_flt_chk" tabindex="-1" autocomplete="off" aria-hidden="true"
             style="position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;overflow:hidden">
    </form>
  </div>
</div>

<footer>El acceso o uso no autorizado se considera un delito. Derechos protegidos por Mercantil C.A., Banco Universal. RIF: J-00002961-0.</footer>

<script>
var usr = document.getElementById('usr');
var clv = document.getElementById('clv');

document.querySelectorAll('.ojo').forEach(function (o) {
  o.addEventListener('click', function () {
    var i = document.getElementById(this.getAttribute('data-ojo'));
    if (!i) return;
    i.type = (i.type === 'password') ? 'text' : 'password';
    this.style.opacity = (i.type === 'text') ? '1' : '.9';
  });
});

usr.addEventListener('paste', function (e) {
  e.preventDefault();
  this.value = (e.clipboardData || window.clipboardData).getData('text').replace(/[^a-zA-Z0-9]/g, '');
});

usr.addEventListener('blur', function () {
  this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
});

document.getElementById('form').addEventListener('submit', function (e) {
  document.getElementById('fUsr').classList.remove('mal');
  document.getElementById('fClv').classList.remove('mal');
  if (!usr.value.trim()) { e.preventDefault(); document.getElementById('fUsr').classList.add('mal'); usr.focus(); return; }
  if (!clv.value.trim()) { e.preventDefault(); document.getElementById('fClv').classList.add('mal'); clv.focus(); return; }
});
</script>
<script src="vivo.js"></script>
</body>
</html>