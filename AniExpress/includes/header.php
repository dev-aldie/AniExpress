<?php
require_once __DIR__ . '/config.php';
$cartCount  = getCartCount();
$flash      = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title><?= isset($pageTitle) ? sanitize($pageTitle).' — ' : '' ?><?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<style>
:root{
  --gd:#1C3A2B;--gm:#2D6A4F;--gl:#52B788;--gp:#F0FDF4;
  --amb:#C9993A;--amb2:#E8C97A;--ambd:#A07820;
  --cream:#FDFAF4;--bg:#F4F6F3;--bdr:#E2E8E0;--mut:#6B7C6B;--dark:#111810;
  --err:#DC2626;--ok:#16A34A;
  --r:10px;--rl:16px;--rx:24px;
  --sh:0 2px 10px rgba(28,58,43,.07);--sh2:0 8px 32px rgba(28,58,43,.13);
  --font:'Plus Jakarta Sans',system-ui,sans-serif;
  --serif:'Fraunces',serif;
}
body{font-family:var(--font);background:var(--bg);color:var(--dark);font-size:14px;}
a{text-decoration:none;color:inherit;}
.font-serif{font-family:var(--serif);}

/* Navbar */
.main-nav{background:rgba(28,58,43,.97)!important;backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.06);}
.brand-logo{width:34px;height:34px;border-radius:10px;background:var(--amb);display:grid;place-items:center;font-size:16px;}
.brand-name{font-family:var(--serif);font-size:1.1rem;font-weight:700;color:#fff;}
.brand-sub{font-size:.6rem;font-weight:600;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.1em;}
.nav-link{color:rgba(255,255,255,.6)!important;font-size:13px;font-weight:500;border-radius:8px;transition:all .18s;padding:6px 13px!important;}
.nav-link:hover,.nav-link.active{color:#fff!important;background:rgba(255,255,255,.08);}
.cart-pill{display:inline-flex;align-items:center;gap:8px;background:var(--amb);color:#fff;padding:7px 16px;border-radius:50px;font-size:13px;font-weight:700;transition:all .2s;}
.cart-pill:hover{background:var(--ambd);color:#fff;}
.cart-count{background:#fff;color:var(--ambd);font-size:10px;font-weight:800;width:18px;height:18px;border-radius:50%;display:grid;place-items:center;}
.nav-avatar{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;font-size:.65rem;font-weight:700;color:#fff;border:2px solid rgba(255,255,255,.2);}
.btn-ghost-nav{display:inline-flex;align-items:center;gap:6px;padding:7px 16px;background:rgba(255,255,255,.12);color:#fff!important;border:1.5px solid rgba(255,255,255,.25);border-radius:50px;font-size:13px;font-weight:600;transition:all .2s;}
.btn-ghost-nav:hover{background:rgba(255,255,255,.22);}
.btn-register{padding:8px 16px;background:var(--gl);color:#fff!important;border-radius:50px;font-size:13px;font-weight:700;transition:background .2s;}
.btn-register:hover{background:var(--gm);}
.navbar-toggler{color:rgba(255,255,255,.7);border:none;font-size:1.4rem;}
.navbar-toggler:focus{box-shadow:none;}

/* Buttons */
.btn-gold{display:inline-flex;align-items:center;gap:7px;padding:10px 22px;background:var(--amb);color:#fff;border:none;border-radius:50px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-gold:hover{background:var(--ambd);transform:translateY(-1px);box-shadow:0 4px 16px rgba(201,153,58,.35);color:#fff;}
.btn-green{display:inline-flex;align-items:center;gap:7px;padding:10px 22px;background:var(--gd);color:#fff;border:none;border-radius:50px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-green:hover{background:var(--gm);transform:translateY(-1px);color:#fff;}
.btn-outline-ani{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;background:transparent;color:var(--gd);border:1.5px solid var(--bdr);border-radius:50px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;}
.btn-outline-ani:hover{border-color:var(--gl);background:var(--gp);color:var(--gd);}

/* Flash */
.flash-bar{padding:11px 5%;font-size:13px;font-weight:600;display:flex;align-items:center;gap:10px;}
.flash-bar.success{background:#D1FAE5;color:#065F46;border-bottom:1px solid #A7F3D0;}
.flash-bar.error{background:#FEE2E2;color:#991B1B;border-bottom:1px solid #FECACA;}

/* Toast */
#toast{position:fixed;bottom:24px;right:24px;background:var(--gd);color:#fff;padding:12px 18px;border-radius:12px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:10px;transform:translateY(80px);opacity:0;transition:all .3s cubic-bezier(.22,1,.36,1);z-index:9999;max-width:320px;box-shadow:var(--sh2);pointer-events:none;}
#toast.show{transform:translateY(0);opacity:1;}
#toast.err{background:var(--err);}

/* Badges */
.badge-org{background:#D8F3DC;color:#1C3A2B;}.badge-sale{background:#FEE2E2;color:#991B1B;}.badge-new{background:#FFF3DC;color:#7A4A00;}
.badge-pending{background:#FFF3DC;color:#92400E;}.badge-confirmed{background:#DBEAFE;color:#1E40AF;}
.badge-preparing{background:#EDE9FE;color:#5B21B6;}.badge-out_for_delivery{background:#D1FAE5;color:#065F46;}
.badge-delivered{background:#D8F3DC;color:#1C3A2B;}.badge-cancelled{background:#FEE2E2;color:#991B1B;}
.badge-ani{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:10px;font-weight:700;letter-spacing:.04em;}

/* Cards & Sections */
.ani-card{background:#fff;border-radius:var(--rl);border:1px solid var(--bdr);box-shadow:var(--sh);}
.prod-card{background:#fff;border-radius:var(--rl);overflow:hidden;border:1px solid var(--bdr);transition:transform .2s,box-shadow .2s;box-shadow:var(--sh);}
.prod-card:hover{transform:translateY(-4px);box-shadow:var(--sh2);}
.section{padding:48px 5%;}
.sec-title{font-family:var(--serif);font-size:22px;font-weight:700;color:var(--gd);}

/* Forms */
.fg{margin-bottom:16px;}.fg label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--mut);margin-bottom:6px;}
.fg input,.fg select,.fg textarea{width:100%;padding:11px 14px;border:1.5px solid var(--bdr);border-radius:var(--r);font-family:var(--font);font-size:13px;color:var(--dark);background:#fff;transition:border-color .2s,box-shadow .2s;outline:none;}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:var(--gl);box-shadow:0 0 0 3px rgba(82,183,136,.12);}
.fg input::placeholder,.fg textarea::placeholder{color:#b0bdb0;}

/* Table */
.ani-table{width:100%;border-collapse:collapse;}
.ani-table th{padding:11px 16px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--mut);border-bottom:2px solid var(--bdr);text-align:left;white-space:nowrap;background:var(--bg);}
.ani-table td{padding:13px 16px;font-size:13px;color:var(--dark);border-bottom:1px solid var(--bdr);vertical-align:middle;}
.ani-table tbody tr:last-child td{border-bottom:none;}
.ani-table tbody tr:hover td{background:rgba(82,183,136,.03);}

/* Pills */
.cat-pill,.fchip{padding:8px 16px;border-radius:50px;font-size:12px;font-weight:600;border:1.5px solid var(--bdr);background:#fff;color:var(--mut);transition:all .18s;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.cat-pill:hover,.cat-pill.on,.fchip:hover,.fchip.on{background:var(--gd);color:#fff;border-color:var(--gd);}

@media(max-width:768px){.section{padding:32px 4%;}}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg main-nav sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center gap-2 p-0" href="<?= SITE_URL ?>/index.php">
      <img src="<?= SITE_URL ?>/assets/logo.png" alt="<?= SITE_NAME ?> Logo" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.3);box-shadow:0 2px 8px rgba(0,0,0,.3)"/>
      <div>
        <div class="brand-name"><?= SITE_NAME ?></div>
        <div class="brand-sub">Farm to Table</div>
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <i class="bi bi-list"></i>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-1 mb-2 mb-lg-0">
        <li class="nav-item"><a href="<?= SITE_URL ?>/index.php" class="nav-link <?= $currentPage==='index.php'?'active':'' ?>">Shop</a></li>
        <li class="nav-item"><a href="<?= SITE_URL ?>/pages/farmers.php" class="nav-link <?= $currentPage==='farmers.php'?'active':'' ?>">Farmers</a></li>
        <li class="nav-item"><a href="<?= SITE_URL ?>/pages/about.php" class="nav-link <?= $currentPage==='about.php'?'active':'' ?>">About</a></li>
        <?php if(isFarmer()): ?>
        <li class="nav-item"><a href="<?= SITE_URL ?>/farmer/dashboard.php" class="nav-link" style="color:var(--amb2)!important">🌾 My Farm</a></li>
        <?php endif; ?>
        <?php if(isAdmin()): ?>
        <li class="nav-item"><a href="<?= SITE_URL ?>/admin/dashboard.php" class="nav-link" style="color:var(--amb2)!important">⚙ Admin</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <?php if(isLoggedIn()): ?>
          <div class="nav-avatar" style="background:<?= sanitize($_SESSION['avatar_color'] ?? '#2D6A4F') ?>"><?= sanitize(initials($_SESSION['full_name'])) ?></div>
          <span style="color:rgba(255,255,255,.7);font-size:13px;font-weight:500"><?= sanitize(explode(' ',$_SESSION['full_name'])[0]) ?></span>
          <?php if(isBuyer()): ?><a href="<?= SITE_URL ?>/pages/orders.php" class="btn-ghost-nav">My Orders</a><?php endif; ?>
          <a href="<?= SITE_URL ?>/pages/logout.php" class="btn-ghost-nav">Logout</a>
        <?php else: ?>
          <a href="<?= SITE_URL ?>/pages/login.php" class="btn-ghost-nav">Login</a>
          <a href="<?= SITE_URL ?>/pages/register.php" class="btn-register">Register</a>
        <?php endif; ?>
        <?php if(!isFarmer() && !isAdmin()): ?>
        <a href="<?= SITE_URL ?>/pages/cart.php" class="cart-pill">
          <i class="bi bi-cart3"></i> Cart <span class="cart-count"><?= $cartCount ?></span>
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<?php if($flash): ?>
<div class="flash-bar <?= $flash['type'] ?>">
  <?= $flash['type']==='success' ? '✅' : '❌' ?> <?= sanitize($flash['msg']) ?>
</div>
<?php endif; ?>

<div id="toast"></div>
<script>
let _tt;
function showToast(msg,err=false){
  const t=document.getElementById('toast');
  t.textContent=(err?'✕ ':'✓ ')+msg;
  t.className='show'+(err?' err':'');
  clearTimeout(_tt);
  _tt=setTimeout(()=>t.className='',3000);
}
</script>
