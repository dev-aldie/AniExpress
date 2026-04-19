<?php
// farmer_layout.php — shared Bootstrap layout for farmer panel pages

function farmerHead(string $title): void {
    require_once __DIR__ . '/config.php';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title><?= sanitize($title) ?> — <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,700&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<style>
:root{
  --gd:#1C3A2B;--gm:#2D6A4F;--gl:#52B788;--gp:#F0FDF4;
  --amb:#C9993A;--ambd:#A07820;
  --bg:#F4F6F3;--bdr:#E2E8E0;--mut:#6B7C6B;--dark:#111810;
  --err:#DC2626;--ok:#16A34A;
  --r:10px;--rl:16px;--sh:0 2px 10px rgba(28,58,43,.07);
  --font:'Plus Jakarta Sans',system-ui,sans-serif;
  --serif:'Fraunces',serif;
  --sb:220px;
}
html,body{font-family:var(--font);background:var(--bg);color:var(--dark);font-size:14px;min-height:100vh;}
a{text-decoration:none;color:inherit;}.font-serif{font-family:var(--serif);}

.sidebar{width:var(--sb);background:var(--gd);position:fixed;top:0;left:0;height:100%;display:flex;flex-direction:column;z-index:200;}
.sb-brand{padding:22px 20px 16px;border-bottom:1px solid rgba(255,255,255,.07);}
.sb-logo-ic{width:34px;height:34px;border-radius:10px;background:var(--amb);display:grid;place-items:center;font-size:16px;}
.sb-brand-name{font-family:var(--serif);font-size:1rem;font-weight:700;color:#fff;}
.sb-brand-sub{font-size:.6rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.08em;}
.sb-nav{flex:1;padding:12px 0;overflow-y:auto;}
.sb-section{font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.3);padding:12px 20px 6px;}
.sb-link{display:flex;align-items:center;gap:11px;padding:10px 20px;color:rgba(255,255,255,.55);font-size:13px;font-weight:500;border-left:3px solid transparent;transition:all .18s;}
.sb-link:hover,.sb-link.active{color:#fff;background:rgba(255,255,255,.07);border-left-color:var(--amb);}
.sb-badge{margin-left:auto;background:var(--amb);color:#fff;font-size:.6rem;font-weight:700;padding:2px 7px;border-radius:20px;}
.sb-footer{padding:14px 20px 20px;border-top:1px solid rgba(255,255,255,.07);}

.main-area{margin-left:var(--sb);display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:#fff;border-bottom:1px solid var(--bdr);padding:0 28px;height:62px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}

.ani-card{background:#fff;border-radius:var(--rl);border:1px solid var(--bdr);box-shadow:var(--sh);}
.ani-table{width:100%;border-collapse:collapse;}
.ani-table th{padding:10px 14px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--mut);border-bottom:2px solid var(--bdr);text-align:left;white-space:nowrap;background:var(--bg);}
.ani-table td{padding:12px 14px;font-size:13px;border-bottom:1px solid var(--bdr);vertical-align:middle;}
.ani-table tbody tr:last-child td{border-bottom:none;}
.ani-table tbody tr:hover td{background:rgba(82,183,136,.03);}

.badge-ani{display:inline-flex;align-items:center;padding:3px 9px;border-radius:50px;font-size:10px;font-weight:700;}
.b-pending{background:#FFF3DC;color:#92400E;}.b-confirmed{background:#DBEAFE;color:#1E40AF;}
.b-preparing{background:#EDE9FE;color:#5B21B6;}.b-out_for_delivery{background:#D1FAE5;color:#065F46;}
.b-delivered{background:#D8F3DC;color:#1C3A2B;}.b-cancelled{background:#FEE2E2;color:#991B1B;}

.btn-ani{display:inline-flex;align-items:center;gap:6px;padding:7px 16px;background:var(--gd);color:#fff;border:none;border-radius:50px;font-family:var(--font);font-size:.78rem;font-weight:700;cursor:pointer;transition:all .18s;text-decoration:none;}
.btn-ani:hover{background:var(--gm);color:#fff;}
.btn-ani-out{background:transparent;color:var(--gd);border:1.5px solid var(--bdr);}
.btn-ani-out:hover{border-color:var(--gl);background:var(--gp);}
.btn-ani-amber{background:var(--amb);}.btn-ani-amber:hover{background:var(--ambd);}
.btn-ani-red{background:var(--err);}.btn-ani-red:hover{background:#b91c1c;}
.btn-ani-sm{padding:5px 12px;font-size:.75rem;border-radius:8px;}

.flash-bar{padding:10px 28px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;}
.flash-bar.success{background:#D1FAE5;color:#065F46;border-bottom:1px solid #A7F3D0;}
.flash-bar.error{background:#FEE2E2;color:#991B1B;border-bottom:1px solid #FECACA;}

.fg{margin-bottom:14px;}.fg label{display:block;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--mut);margin-bottom:5px;}
.fg input,.fg select,.fg textarea{width:100%;padding:10px 13px;border:1.5px solid var(--bdr);border-radius:var(--r);font-family:var(--font);font-size:13px;color:var(--dark);background:#fff;outline:none;transition:border-color .2s;}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:var(--gl);}

@media(max-width:991px){.sidebar{display:none;}.main-area{margin-left:0;}}
</style>
    <?php
}

function farmerSidebar(string $active, array $links, array $fp): void {
    require_once __DIR__ . '/config.php';
    ?>
<nav class="sidebar">
  <div class="sb-brand d-flex align-items-center gap-2">
    <img src="<?= SITE_URL ?>/assets/logo.png" alt="<?= SITE_NAME ?>" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.25);flex-shrink:0"/>
    <div>
      <div class="sb-brand-name"><?= SITE_NAME ?></div>
      <div class="sb-brand-sub">Farmer Portal</div>
    </div>
  </div>
  <div class="sb-nav">
    <?php foreach($links as $item):
      if(isset($item['section'])): ?>
      <div class="sb-section"><?= htmlspecialchars($item['section']) ?></div>
      <?php else: ?>
      <a href="<?= $item['href'] ?>" class="sb-link <?= $active===$item['key']?'active':'' ?>">
        <i class="bi <?= $item['icon'] ?>"></i>
        <span><?= htmlspecialchars($item['label']) ?></span>
        <?php if(!empty($item['badge'])): ?><span class="sb-badge"><?= (int)$item['badge'] ?></span><?php endif; ?>
      </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <div class="sb-footer d-flex align-items-center gap-2">
    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 fw-bold text-white" style="width:34px;height:34px;background:<?= sanitize($fp['avatar_color']) ?>;font-size:.7rem"><?= sanitize($fp['initials']) ?></div>
    <div class="overflow-hidden">
      <div class="fw-semibold text-white text-truncate" style="font-size:.8rem"><?= sanitize($fp['farm_name']?:($_SESSION['full_name']??'')) ?></div>
      <div style="font-size:.65rem;color:rgba(255,255,255,.4)"><?= sanitize($fp['municipality']) ?></div>
    </div>
  </div>
</nav>
    <?php
}

function farmerTopbar(string $title, string $sub = '', string $rightHtml = ''): void {
    $flash = getFlash();
    ?>
<div class="main-area">
  <div class="topbar">
    <div>
      <div class="fw-bold" style="font-size:1rem"><?= htmlspecialchars($title) ?></div>
      <?php if($sub): ?><div style="font-size:.72rem;color:var(--mut)"><?= $sub ?></div><?php endif; ?>
    </div>
    <?php if($rightHtml): ?><div><?= $rightHtml ?></div><?php endif; ?>
  </div>
  <?php if($flash): ?><div class="flash-bar <?= $flash['type'] ?>"><?= $flash['type']==='success'?'✅':'❌' ?> <?= sanitize($flash['msg']) ?></div><?php endif; ?>
  <div class="flex-grow-1 p-4">
    <?php
}

function farmerClose(): void {
    ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <?php
}
